<?php

declare(strict_types=1);
use App\Models\ExaminationAttempt;
use App\Models\StudentRecord;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__).'/vendor/autoload.php';
$app = require dirname(__DIR__).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
$errors = [];
$require = static function (bool $valid, string $message) use (&$errors): void {
    if (! $valid) {
        $errors[] = $message;
    }
};
$require(PHP_VERSION_ID >= 80401, 'Locked dependencies require PHP 8.4.1+; use a supported PHP 8.5 runtime where available.');
foreach (['ctype', 'curl', 'dom', 'fileinfo', 'filter', 'hash', 'iconv', 'mbstring', 'openssl', 'pcre', 'PDO', 'pdo_mysql', 'session', 'tokenizer', 'xml', 'zip'] as $extension) {
    $require(extension_loaded($extension), 'Required extension missing: '.$extension);
}
$require(in_array(app()->environment(), ['production', 'staging'], true), 'Use an explicit production or staging environment.');
$require(config('app.debug') === false, 'APP_DEBUG must be false.');
$require(is_string(config('app.key')) && strlen(config('app.key')) > 30, 'Generate a unique key on this server.');
$require(str_starts_with((string) config('app.url'), 'https://'), 'APP_URL must use the verified HTTPS origin.');
$require(config('release.public_only') === true, 'Release 0 must retain RELEASE_PUBLIC_ONLY=true.');
$require(config('inertia.ssr.enabled') === false, 'Stellar Release 0 uses the existing client-rendered Inertia pages, without a Node daemon.');
$require(config('session.secure') === true && config('session.encrypt') === true, 'Require encrypted, secure session cookies.');
$require(is_writable(storage_path()) && is_writable(base_path('bootstrap/cache')), 'Web/CLI owner needs write access to private runtime/cache directories.');
$require(! file_exists(public_path('storage')), 'Do not expose a broad public storage symlink in Release 0.');
$require(! file_exists(public_path('hot')), 'Development Vite hot-file must not be present.');
$require(file_exists(public_path('build/manifest.json')), 'Compiled public/build/manifest.json is required.');
$require(in_array(config('database.default'), ['mysql', 'mariadb'], true), 'Use a separately provisioned production database, never a QA SQLite file.');
if (app()->environment('staging')) {
    $require(config('release.noindex') === true, 'Staging requires RELEASE_NOINDEX=true plus server access protection.');
}
if (in_array(config('database.default'), ['mysql', 'mariadb'], true)) {
    try {
        DB::connection()->getPdo();
        $require(StudentRecord::query()->count() === 0 && ExaminationAttempt::query()->count() === 0, 'Initial public-release database must not contain school/test student or attempt records.');
        $require(! User::query()->where('email', 'like', '%.test')->orWhere('email', 'test@example.com')->exists(), 'Synthetic test accounts must not be present.');
    } catch (Throwable) {
        $errors[] = 'Database connection/schema check failed; inspect private server logs without exposing credentials.';
    }
}
foreach ($errors as $error) {
    fwrite(STDERR, 'BLOCKED: '.$error.PHP_EOL);
}
if ($errors !== []) {
    exit(1);
}
echo 'Local server preflight passed. HTTPS, document-root isolation, backups, staging access protection, media delivery and owner acceptance still require external verification.'.PHP_EOL;
