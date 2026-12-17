<?php

use App\Models\AdmissionEnquiry;
use App\Models\AdmissionEnquiryActivity;
use App\Models\AdmissionEnquiryNotification;
use App\Models\User;
use App\Services\AdmissionEnquiryDelivery;
use App\Services\AdmissionEnquiryWhatsApp;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

beforeEach(function () {
    config(['admissions.enabled' => true, 'admissions.minimum_form_seconds' => 0,
        'release.public_only' => true, 'fortify.home' => '/admin/admission-enquiries', 'mail.default' => 'array']);
    Http::preventStrayRequests();
});

it('resumes partial notification metadata DDL without losing saved enquiries or notifications', function () {
    Mail::fake();
    $this->postJson('/admissions/enquiry', release01Payload($this))->assertCreated();
    $enquiries = DB::table('admission_enquiries')->count();
    $notifications = DB::table('admission_enquiry_notifications')->count();
    $migration = require database_path('migrations/2026_12_17_000035_add_parts_to_admission_enquiry_notifications.php');
    $migration->down();
    Schema::table('admission_enquiry_notifications', function (Blueprint $table) {
        $table->unsignedSmallInteger('part_index')->default(1);
    });
    $migration->up();
    $migration->up();

    expect(Schema::hasColumn('admission_enquiry_notifications', 'part_count'))->toBeTrue()
        ->and(Schema::hasIndex('admission_enquiry_notifications', 'enquiry_recipient_part_unique'))->toBeTrue()
        ->and(Schema::hasIndex('admission_enquiry_notifications', 'enquiry_notification_recipient_unique'))->toBeFalse()
        ->and(DB::table('admission_enquiries')->count())->toBe($enquiries)
        ->and(DB::table('admission_enquiry_notifications')->count())->toBe($notifications)
        ->and(DB::table('admission_enquiry_notifications')->where('part_index', 1)->where('part_count', 1)->count())->toBe($notifications);
});

function release01Payload(TestCase $test): array
{
    $token = $test->getJson('/admissions/enquiry')->assertOk()->json('submission_token');

    return ['parent_name' => 'Synthetic Enquiry Parent', 'phone' => '08000000001', 'email' => 'synthetic-parent@example.test',
        'intended_grade' => 'Owner-specified intended grade', 'boarding_preference' => 'not_sure',
        'message' => 'Synthetic verification enquiry. No real school records.', 'privacy_acknowledged' => true,
        'website' => '', 'submission_token' => $token];
}

function release01Manager(bool $verified = true): User
{
    return User::factory()->create(['email_verified_at' => $verified ? now() : null, 'can_manage_admission_enquiries' => true]);
}

it('receives an enquiry with a unique reference encrypted contacts and durable notifications', function () {
    $response = $this->postJson('/admissions/enquiry', release01Payload($this))->assertCreated()->assertJson(['received' => true]);
    expect($response->json('reference'))->toMatch('/^KSE-[0-9]{6}-[A-Z0-9]{10}$/');
    $record = AdmissionEnquiry::firstOrFail();
    expect($record->parent_name)->toBe('Synthetic Enquiry Parent');
    expect(DB::table('admission_enquiries')->value('parent_name'))->not->toContain('Synthetic');
    expect(DB::table('admission_enquiries')->value('email'))->not->toContain('example.test');
    $this->assertDatabaseCount('users', 0);
    $this->assertDatabaseCount('admission_enquiry_notifications', 3);
    $this->assertDatabaseHas('admission_enquiry_notifications', ['channel' => 'email', 'status' => 'accepted', 'attempts' => 1]);
    expect(AdmissionEnquiryNotification::where('status', 'manual_required')->count())->toBe(2);
    $this->get('/admissions/enquiry/received')->assertInertia(fn (Assert $page) => $page->component('public/admissions/EnquiryReceived')
        ->where('reference', $record->reference)->missing('enquiry')->missing('email')->missing('message'));
});

it('makes duplicate submissions idempotent without sending the accepted notification again', function () {
    $payload = release01Payload($this);
    $first = $this->postJson('/admissions/enquiry', $payload)->assertCreated()->json('reference');
    $this->postJson('/admissions/enquiry', $payload)->assertOk()->assertJson(['reference' => $first]);
    $this->assertDatabaseCount('admission_enquiries', 1);
    $this->assertDatabaseCount('admission_enquiry_activities', 1);
    expect(AdmissionEnquiryNotification::where('channel', 'email')->firstOrFail()->attempts)->toBe(1);
});

it('rejects changing an already used submission rather than overwriting the enquiry', function () {
    $payload = release01Payload($this);
    $this->postJson('/admissions/enquiry', $payload)->assertCreated();
    $this->postJson('/admissions/enquiry', [...$payload, 'message' => 'Changed after successful receipt'])->assertConflict();
    expect(AdmissionEnquiry::firstOrFail()->message)->toBe($payload['message']);
});

it('retains a received enquiry when the mail transport fails', function () {
    Mail::shouldReceive('to')->andThrow(new RuntimeException('PRIVATE_TRANSPORT_DIAGNOSTIC'));
    $this->postJson('/admissions/enquiry', release01Payload($this))->assertCreated()->assertDontSee('PRIVATE_TRANSPORT_DIAGNOSTIC');
    $this->assertDatabaseCount('admission_enquiries', 1);
    $this->assertDatabaseHas('admission_enquiry_notifications', ['channel' => 'email', 'status' => 'failed']);
    $this->get('/admissions/enquiry/received')->assertOk();
});

it('never reports production logging or log-fallback mail as real provider acceptance', function (string $mailer) {
    app()->detectEnvironment(fn () => 'production');
    config(['mail.default' => $mailer]);
    $payload = release01Payload($this);
    $this->withSession(['_token' => 'synthetic-csrf-token'])->postJson('/admissions/enquiry', [...$payload, '_token' => 'synthetic-csrf-token'])->assertCreated();
    $this->assertDatabaseCount('admission_enquiries', 1);
    $this->assertDatabaseHas('admission_enquiry_notifications', ['channel' => 'email', 'status' => 'failed']);
})->with(['log', 'array', 'failover']);

it('validates the required fields and never creates accounts from an enquiry', function (string $field, mixed $value) {
    $this->postJson('/admissions/enquiry', [...release01Payload($this), $field => $value])->assertUnprocessable()->assertJsonValidationErrors($field);
    $this->assertDatabaseCount('admission_enquiries', 0);
    $this->assertDatabaseCount('users', 0);
})->with([['parent_name', ''], ['phone', 'student-id'], ['email', 'not-an-email'], ['intended_grade', ''],
    ['boarding_preference', 'automatic_admission'], ['message', str_repeat('x', 4001)], ['privacy_acknowledged', false], ['website', 'https://spam.example.test']]);

it('normalizes common phone formatting and ignores privilege and status injection', function () {
    $this->postJson('/admissions/enquiry', [...release01Payload($this), 'phone' => '0800 000 0001', 'status' => 'resolved', 'can_manage_admission_enquiries' => true])->assertCreated();
    $record = AdmissionEnquiry::firstOrFail();
    expect($record->phone)->toBe('08000000001')->and($record->status)->toBe('new');
    $this->assertDatabaseCount('users', 0);
});

it('rejects tampered expired and cross-session form tokens', function () {
    $payload = release01Payload($this);
    $this->postJson('/admissions/enquiry', [...$payload, 'submission_token' => $payload['submission_token'].'tamper'])->assertJsonValidationErrors('submission_token');
    $this->withSession(['admission_enquiry_owner' => 'different-session'])->postJson('/admissions/enquiry', $payload)->assertJsonValidationErrors('submission_token');
    $payload = release01Payload($this);
    $this->travel(3)->hours();
    $this->postJson('/admissions/enquiry', $payload)->assertJsonValidationErrors('submission_token');
    $this->assertDatabaseCount('admission_enquiries', 0);
});

it('enforces server-controlled minimum form time and rejects future tokens', function () {
    config(['admissions.minimum_form_seconds' => 2]);
    $payload = release01Payload($this);
    $this->postJson('/admissions/enquiry', $payload)->assertJsonValidationErrors('submission_token');
    $this->travel(3)->seconds();
    $this->postJson('/admissions/enquiry', $payload)->assertCreated();
    $future = release01Payload($this);
    $this->travel(-10)->seconds();
    $this->postJson('/admissions/enquiry', $future)->assertJsonValidationErrors('submission_token');
});

it('rate limits repeated form submissions', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->postJson('/admissions/enquiry', [])->assertUnprocessable();
    }
    $this->postJson('/admissions/enquiry', [])->assertTooManyRequests();
    $this->assertDatabaseCount('admission_enquiries', 0);
});

it('never exposes an enquiry receipt from an unrelated session', function () {
    $this->get('/admissions/enquiry/received')->assertRedirect('/admissions/enquiry');
    $this->get('/admissions/enquiry/received?reference=guessed')->assertRedirect('/admissions/enquiry');
});

it('prevents caching and indexing of enquiry and staff responses in production', function () {
    config(['release.noindex' => false]);
    $this->get('/admissions/enquiry')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive')->assertHeaderContains('Cache-Control', 'no-store');
    $this->actingAs(release01Manager())->get('/admin/admission-enquiries')->assertOk()->assertHeaderContains('Cache-Control', 'no-store');
});

it('uses verified default-deny admissions capability for the private register', function () {
    $this->get('/admin/admission-enquiries')->assertRedirect('/login');
    $this->actingAs(User::factory()->create())->get('/admin/admission-enquiries')->assertForbidden();
    $this->actingAs(release01Manager(false))->get('/admin/admission-enquiries')->assertRedirect(route('verification.notice'));
    $this->actingAs(release01Manager())->get('/admin/admission-enquiries')->assertOk();
});

it('records authorized follow-up with an audit trail without changing submitted details', function () {
    $payload = release01Payload($this);
    $this->postJson('/admissions/enquiry', $payload)->assertCreated();
    $enquiry = AdmissionEnquiry::firstOrFail();
    $manager = release01Manager();
    foreach (['contacted', 'follow_up_required', 'resolved', 'new'] as $status) {
        $this->actingAs($manager)->patch('/admin/admission-enquiries/'.$enquiry->id, ['status' => $status, 'note' => 'Synthetic private follow-up', 'message' => 'overwrite'])->assertRedirect();
        expect($enquiry->fresh()->status)->toBe($status);
    }
    expect($enquiry->fresh()->message)->toBe($payload['message']);
    expect(AdmissionEnquiryActivity::where('event', 'status_updated')->count())->toBe(4);
    expect(DB::table('admission_enquiry_activities')->where('event', 'status_updated')->value('note'))->not->toContain('Synthetic');
    $this->get('/admin/admission-enquiries/'.$enquiry->id)->assertOk()->assertInertia(fn (Assert $page) => $page->component('public/admissions/EnquiryRecord')->where('enquiry.reference', $enquiry->reference));
    $this->get('/admin/admission-enquiries?status=resolved')->assertInertia(fn (Assert $page) => $page->where('entries.total', 0));
});

it('rejects unauthorized reads updates and retry requests', function () {
    $this->postJson('/admissions/enquiry', release01Payload($this))->assertCreated();
    $id = AdmissionEnquiry::firstOrFail()->id;
    $this->actingAs(User::factory()->create());
    $this->get('/admin/admission-enquiries/'.$id)->assertForbidden();
    $this->patch('/admin/admission-enquiries/'.$id, ['status' => 'resolved'])->assertForbidden();
    $this->post('/admin/admission-enquiries/'.$id.'/notifications/retry')->assertForbidden();
});

it('allows only admissions-capable password sign-in during the public release', function () {
    $user = User::factory()->create();
    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
    $this->assertGuest();
    $staff = release01Manager();
    $this->post('/login', ['email' => $staff->email, 'password' => 'password'])->assertRedirect('/admin/admission-enquiries');
    $this->assertAuthenticatedAs($staff);
});

it('keeps non-staff password recovery from sending private-portal emails', function () {
    Notification::fake();
    $user = User::factory()->create();
    $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('status');
    Notification::assertNothingSent();
});

it('preserves Fortify MFA and recovery-code sign-in for authorized staff', function () {
    $staff = release01Manager();
    $staff->forceFill(['two_factor_secret' => Crypt::encrypt('JBSWY3DPEHPK3PXP'), 'two_factor_recovery_codes' => Crypt::encrypt(json_encode(['synthetic-recovery-code'])), 'two_factor_confirmed_at' => now()])->save();
    $this->post('/login', ['email' => $staff->email, 'password' => 'password'])->assertRedirect('/two-factor-challenge');
    $this->assertGuest();
    $this->post('/two-factor-challenge', ['recovery_code' => 'synthetic-recovery-code'])->assertRedirect('/admin/admission-enquiries');
    $this->assertAuthenticatedAs($staff);
});

it('keeps all unrelated portals registration and CBT unavailable', function (string $path) {
    $this->get($path)->assertStatus(503);
})->with(['/register', '/student', '/parent', '/teacher', '/staff', '/admin', '/admissions/account', '/student/examinations/attempts/1', '/admin/finance']);

it('prepares official WhatsApp template notifications independently for both approved numbers', function () {
    config(['admissions.whatsapp.mode' => 'cloud_api']);
    config(['admissions.whatsapp.enabled' => true, 'admissions.whatsapp.access_token' => 'synthetic-test-token', 'admissions.whatsapp.phone_number_id' => '123456', 'admissions.whatsapp.template' => 'keystone_enquiry_received']);
    Http::fake(['graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.synthetic']]])]);
    $this->postJson('/admissions/enquiry', release01Payload($this))->assertCreated();
    expect(AdmissionEnquiryNotification::where('channel', 'whatsapp')->where('status', 'accepted')->count())->toBe(2);
    foreach (['2348032200728', '2347072055517'] as $number) {
        Http::assertSent(fn ($request) => $request['to'] === $number && $request['type'] === 'template'
            && $request['template']['components'][0]['parameters'][0]['text'] === AdmissionEnquiry::firstOrFail()->reference
            && $request['template']['components'][0]['parameters'][1]['text'] === '1/1'
            && str_contains($request['template']['components'][0]['parameters'][2]['text'], 'Synthetic Enquiry Parent')
            && str_contains($request['template']['components'][0]['parameters'][2]['text'], '08000000001')
            && str_contains($request['template']['components'][0]['parameters'][2]['text'], 'synthetic-parent@example.test')
            && str_contains($request['template']['components'][0]['parameters'][2]['text'], 'Owner-specified intended grade')
            && str_contains($request['template']['components'][0]['parameters'][2]['text'], 'Not sure yet')
            && str_contains($request['template']['components'][0]['parameters'][2]['text'], 'Synthetic verification enquiry. No real school records.'));
    }
    Http::assertSentCount(2);
});

it('retains email and enquiry success when the WhatsApp provider fails and retries only a bounded batch', function () {
    config(['admissions.whatsapp.mode' => 'cloud_api']);
    config(['admissions.whatsapp.enabled' => true, 'admissions.whatsapp.access_token' => 'synthetic-test-token', 'admissions.whatsapp.phone_number_id' => '123456', 'admissions.whatsapp.template' => 'keystone_enquiry_received']);
    Http::fake(['graph.facebook.com/*' => Http::sequence()
        ->push(['error' => 'synthetic provider outage'], 503)
        ->push(['error' => 'synthetic provider outage'], 503)
        ->push(['messages' => [['id' => 'wamid.retry']]])]);
    $this->postJson('/admissions/enquiry', release01Payload($this))->assertCreated();
    $this->assertDatabaseHas('admission_enquiry_notifications', ['channel' => 'email', 'status' => 'accepted']);
    expect(AdmissionEnquiryNotification::where('status', 'failed')->count())->toBe(2);
    AdmissionEnquiryNotification::where('status', 'failed')->update(['available_at' => now()->subMinute()]);
    $this->artisan('admissions:deliver-notifications', ['--limit' => 1])->assertSuccessful();
    expect(AdmissionEnquiryNotification::where('channel', 'whatsapp')->where('status', 'accepted')->count())->toBe(1);
    expect(AdmissionEnquiryNotification::where('status', 'failed')->count())->toBe(1);
});

it('sends every long enquiry character in bounded numbered parts to both school phones', function (string $message) {
    config(['admissions.whatsapp.mode' => 'cloud_api']);
    config(['admissions.whatsapp.enabled' => true, 'admissions.whatsapp.access_token' => 'synthetic-test-token', 'admissions.whatsapp.phone_number_id' => '123456', 'admissions.whatsapp.template' => 'keystone_admission_enquiry_details']);
    Http::fake(['graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.synthetic-part']]])]);
    $payload = [...release01Payload($this), 'message' => $message];
    $this->post('/admissions/enquiry', $payload)->assertRedirect('/admissions/enquiry/received');
    $enquiry = AdmissionEnquiry::firstOrFail();
    $parts = app(AdmissionEnquiryWhatsApp::class)->parts($enquiry);
    expect(count($parts))->toBeGreaterThan(1);
    foreach (['2348032200728', '2347072055517'] as $number) {
        $requests = Http::recorded(fn ($request) => $request['to'] === $number)->map(fn ($exchange) => $exchange[0]['template']['components'][0]['parameters'])->values();
        expect($requests)->toHaveCount(count($parts));
        expect($requests->map(fn ($parameters) => $parameters[2]['text'])->implode(''))->toBe(implode('', $parts));
        foreach ($requests as $index => $parameters) {
            expect($parameters[0]['text'])->toBe($enquiry->reference);
            expect($parameters[1]['text'])->toBe(($index + 1).'/'.count($parts));
            $body = str_replace(['{{1}}', '{{2}}', '{{3}}'], array_column($parameters, 'text'), AdmissionEnquiryWhatsApp::TEMPLATE_BODY);
            expect(intdiv(strlen(mb_convert_encoding($body, 'UTF-16LE', 'UTF-8')), 2))->toBeLessThanOrEqual(1024);
        }
    }
    expect(implode('', $parts))->toContain('Message: '.$message);
    expect(AdmissionEnquiryNotification::where('channel', 'whatsapp')->where('status', 'accepted')->count())->toBe(2 * count($parts));
    Http::assertSentCount(2 * count($parts));
    $this->postJson('/admissions/enquiry', $payload)->assertOk();
    Http::assertSentCount(2 * count($parts));
})->with([str_repeat('A', 4000), str_repeat('😀', 4000)]);

it('retries only failed WhatsApp parts and preserves the received enquiry', function () {
    config(['admissions.whatsapp.mode' => 'cloud_api']);
    config(['admissions.whatsapp.enabled' => true, 'admissions.whatsapp.access_token' => 'synthetic-test-token', 'admissions.whatsapp.phone_number_id' => '123456', 'admissions.whatsapp.template' => 'keystone_admission_enquiry_details']);
    $calls = [];
    Http::fake(function ($request) use (&$calls) {
        $key = $request['to'].'-'.$request['template']['components'][0]['parameters'][1]['text'];
        $calls[$key] = ($calls[$key] ?? 0) + 1;
        if ($request['to'] === '2348032200728' && str_starts_with($request['template']['components'][0]['parameters'][1]['text'], '2/') && $calls[$key] === 1) {
            return Http::response(['error' => 'Synthetic failure'], 503);
        }

        return Http::response(['messages' => [['id' => 'wamid.synthetic-'.$key]]]);
    });
    $payload = [...release01Payload($this), 'message' => str_repeat('X', 2000)];
    $this->postJson('/admissions/enquiry', $payload)->assertCreated();
    expect(AdmissionEnquiryNotification::where('status', 'failed')->count())->toBe(1);
    $this->assertDatabaseCount('admission_enquiries', 1);
    AdmissionEnquiryNotification::where('status', 'failed')->update(['available_at' => now()->subMinute()]);
    $this->artisan('admissions:deliver-notifications', ['--limit' => 1])->assertSuccessful();
    expect(AdmissionEnquiryNotification::where('status', 'failed')->count())->toBe(0);
    foreach ($calls as $key => $count) {
        expect($count)->toBe(str_starts_with($key, '2348032200728-2/') ? 2 : 1);
    }
    $before = count(Http::recorded());
    $this->postJson('/admissions/enquiry', $payload)->assertOk();
    Http::assertSentCount($before);
});

it('retains all enquiry text while making provider variables single line', function () {
    $this->postJson('/admissions/enquiry', [...release01Payload($this), 'message' => "First line\nSecond line\tFinal line"])->assertCreated();
    $parts = app(AdmissionEnquiryWhatsApp::class)->parts(AdmissionEnquiry::firstOrFail());
    expect(implode('', $parts))->toContain('First line ↵ Second line ⇥ Final line');
    foreach ($parts as $part) {
        expect($part)->not->toContain("\n", "\r", "\t");
    }
});

it('uses manual WhatsApp handoff without requiring Meta configuration', function () {
    config(['admissions.whatsapp.enabled' => true, 'admissions.whatsapp.access_token' => 'synthetic-test-token', 'admissions.whatsapp.phone_number_id' => '123456', 'admissions.whatsapp.template' => null]);
    $this->post('/admissions/enquiry', release01Payload($this))->assertRedirect('/admissions/enquiry/received');
    expect(AdmissionEnquiryNotification::where('channel', 'whatsapp')->where('status', 'manual_required')->count())->toBe(2);
    Http::assertNothingSent();
});

it('uniquely constrains each notification recipient and message part', function () {
    $this->postJson('/admissions/enquiry', release01Payload($this))->assertCreated();
    $notification = AdmissionEnquiryNotification::where('channel', 'whatsapp')->firstOrFail();
    expect(fn () => $notification->replicate()->save())->toThrow(QueryException::class);
});

it('returns both complete click-to-chat drafts only to the submitting session', function () {
    $payload = [...release01Payload($this), 'message' => "A full enquiry & punctuation?\n第二行 😀 with + and # symbols"];
    $this->post('/admissions/enquiry', $payload)->assertRedirect('/admissions/enquiry/received');
    $record = AdmissionEnquiry::firstOrFail();
    foreach (['1' => '2348032200728', '2' => '2347072055517'] as $line => $phone) {
        $response = $this->get('/admissions/enquiry/whatsapp/'.$line)->assertStatus(303)->assertHeader('Referrer-Policy', 'no-referrer')->assertHeaderContains('Cache-Control', 'no-store');
        $url = $response->headers->get('Location');
        expect(parse_url($url, PHP_URL_SCHEME))->toBe('https');
        expect(parse_url($url, PHP_URL_HOST))->toBe('api.whatsapp.com');
        expect(parse_url($url, PHP_URL_PATH))->toBe('/send');
        parse_str(parse_url($url, PHP_URL_QUERY), $query);
        expect($query['phone'])->toBe($phone);
        expect($query['text'])->toContain($record->reference, $payload['parent_name'], $payload['phone'], $payload['email'], $payload['intended_grade'], 'Not sure yet', $payload['message']);
    }
    $this->flushSession();
    $this->get('/admissions/enquiry/whatsapp/1?reference='.$record->reference)->assertRedirect('/admissions/enquiry');
    $this->get('/admissions/enquiry/received?reference='.$record->reference)->assertRedirect('/admissions/enquiry');
});

it('offers automatic opening only once after a newly saved interactive form', function () {
    $payload = release01Payload($this);
    $this->post('/admissions/enquiry', $payload)->assertRedirect('/admissions/enquiry/received');
    $this->get('/admissions/enquiry/received')->assertInertia(fn (Assert $page) => $page->where('whatsapp.auto_open', true)
        ->where('whatsapp.primary_href', '/admissions/enquiry/whatsapp/1')->where('whatsapp.secondary_href', '/admissions/enquiry/whatsapp/2'));
    $this->get('/admissions/enquiry/received')->assertInertia(fn (Assert $page) => $page->where('whatsapp.auto_open', false));
    $this->post('/admissions/enquiry', $payload)->assertRedirect('/admissions/enquiry/received');
    $this->get('/admissions/enquiry/received')->assertInertia(fn (Assert $page) => $page->where('whatsapp.auto_open', false));
    $this->assertDatabaseCount('admission_enquiries', 1);
    expect(AdmissionEnquiryNotification::where('channel', 'email')->firstOrFail()->attempts)->toBe(1);
});

it('preserves full long Unicode drafts without truncating click-to-chat text', function () {
    $message = str_repeat('😀', 4000);
    $this->postJson('/admissions/enquiry', [...release01Payload($this), 'message' => $message])->assertCreated();
    $response = $this->get('/admissions/enquiry/whatsapp/1')->assertStatus(303);
    expect(parse_url($response->headers->get('Location'), PHP_URL_HOST))->toBe('api.whatsapp.com');
    parse_str(parse_url($response->headers->get('Location'), PHP_URL_QUERY), $query);
    expect($query['text'])->toContain($message);
    expect(mb_substr($query['text'], -4000))->toBe($message);
    expect(AdmissionEnquiryNotification::where('channel', 'whatsapp')->count())->toBe(2);
});

it('ignores arbitrary recipient and redirect query overrides', function () {
    $this->postJson('/admissions/enquiry', release01Payload($this))->assertCreated();
    $response = $this->get('/admissions/enquiry/whatsapp/1?phone=99999999999&url=https://untrusted.example.test')->assertStatus(303);
    expect(parse_url($response->headers->get('Location'), PHP_URL_HOST))->toBe('wa.me');
    expect(parse_url($response->headers->get('Location'), PHP_URL_PATH))->toBe('/2348032200728');
    $this->get('/admissions/enquiry/whatsapp/3')->assertStatus(503);
    $this->post('/admissions/enquiry/whatsapp/1')->assertStatus(503);
});

it('retains a usable full draft and receipt when email fails', function () {
    Mail::shouldReceive('to')->andThrow(new RuntimeException('Synthetic transport failure'));
    $payload = release01Payload($this);
    $this->post('/admissions/enquiry', $payload)->assertRedirect('/admissions/enquiry/received');
    $this->assertDatabaseHas('admission_enquiry_notifications', ['channel' => 'email', 'status' => 'failed']);
    $this->get('/admissions/enquiry/received')->assertInertia(fn (Assert $page) => $page->where('whatsapp.auto_open', true));
    $this->get('/admissions/enquiry/whatsapp/2')->assertStatus(303);
    $this->assertDatabaseCount('admission_enquiries', 1);
});

it('does not call the Meta API or claim delivery in approved click-to-chat mode', function () {
    config(['admissions.whatsapp.enabled' => true, 'admissions.whatsapp.access_token' => 'synthetic-unused-token', 'admissions.whatsapp.phone_number_id' => '123456', 'admissions.whatsapp.template' => 'synthetic_unused_template']);
    $this->postJson('/admissions/enquiry', release01Payload($this))->assertCreated();
    expect(app(AdmissionEnquiryDelivery::class)->whatsappConfigured())->toBeFalse();
    $this->artisan('admissions:deliver-notifications')->assertSuccessful();
    expect(AdmissionEnquiryNotification::where('channel', 'whatsapp')->where('status', 'manual_required')->count())->toBe(2);
    expect(AdmissionEnquiryNotification::where('channel', 'whatsapp')->sum('attempts'))->toBe(0);
    expect(AdmissionEnquiryNotification::where('channel', 'whatsapp')->whereNotNull('accepted_at')->count())->toBe(0);
    Http::assertNothingSent();
});

it('encrypts browser history for the private same-session enquiry draft', function () {
    $this->postJson('/admissions/enquiry', release01Payload($this))->assertCreated();
    $this->get('/admissions/enquiry/received', ['X-Inertia' => 'true', 'X-Inertia-Version' => Inertia::getVersion()])->assertOk()->assertJsonPath('encryptHistory', true)->assertHeaderContains('Cache-Control', 'no-store');
});
