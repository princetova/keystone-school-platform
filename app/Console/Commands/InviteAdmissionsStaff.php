<?php

namespace App\Console\Commands;

use App\Models\AdmissionEnquiryActivity;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class InviteAdmissionsStaff extends Command
{
    protected $signature = 'admissions:invite-staff {email} {--name=Keystone Admissions} {--issue-access : Explicitly authorize the narrow enquiry-management capability}';

    protected $description = 'Issue only admissions-enquiry access and email an existing Fortify password-setup link';

    public function handle(): int
    {
        if (! config('admissions.enabled') || ! $this->option('issue-access')) {
            $this->error('Enable admissions and explicitly pass --issue-access for school-authorized staff only.');

            return self::FAILURE;
        }
        $data = Validator::make(['email' => Str::lower((string) $this->argument('email')), 'name' => $this->option('name')], [
            'email' => ['required', 'email:rfc', 'max:254'], 'name' => ['required', 'string', 'max:150'],
        ])->validate();
        $user = User::query()->where('email', $data['email'])->first();
        if ($user !== null && ! $user->can_manage_admission_enquiries) {
            $this->error('An existing account has no admissions capability. Refusing to change an existing identity automatically.');

            return self::FAILURE;
        }
        $user ??= User::query()->create(['email' => $data['email'], 'name' => $data['name'], 'password' => Str::random(64)]);
        $user->forceFill(['can_manage_admission_enquiries' => true])->save();
        AdmissionEnquiryActivity::query()->create(['event' => 'staff_access_issued_by_console', 'note' => 'School-authorized admissions access invitation for '.$user->email]);
        $status = Password::sendResetLink(['email' => $user->email]);
        $this->info($status === Password::RESET_LINK_SENT
            ? 'Password-setup email handed to the configured transport. Email verification and staff sign-in remain required.'
            : 'Access record preserved; password-setup email was not sent. Use the existing password recovery page to retry.');

        return $status === Password::RESET_LINK_SENT ? self::SUCCESS : self::FAILURE;
    }
}
