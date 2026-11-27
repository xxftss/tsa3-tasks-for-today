<?php
if (PHP_SAPI !== 'cli') { exit("Run: php tools/setup.php\n"); }
$root = dirname(__DIR__); chdir($root);
function stopSetup(string $message): never { fwrite(STDERR, $message.PHP_EOL); exit(1); }
if (version_compare(PHP_VERSION, '8.2', '<')) { stopSetup('PHP 8.2 or newer is required.'); }
foreach (['mbstring', 'openssl', 'pdo_sqlite', 'dom', 'xml'] as $ext) {
 if (! extension_loaded($ext)) { stopSetup('Enable PHP extension '.$ext.' before setup.'); }
}
if (! is_file($root.'/vendor/autoload.php')) { stopSetup('Run composer install first.'); }
if (! is_file($root.'/.env') && ! copy($root.'/.env.example', $root.'/.env')) { stopSetup('Cannot create .env.'); }
$environment = file_get_contents($root.'/.env');
if (preg_match('/^APP_ENV=production\s*$/m', $environment)) { stopSetup('Run setup locally before creating the separate hosting copy.'); }
if (! preg_match('/^DB_CONNECTION=(?!sqlite\s*$)\S+/m', $environment) && ! preg_match('/^DB_DATABASE=/m', $environment)) {
 if (! is_file($root.'/database/database.sqlite') && ! touch($root.'/database/database.sqlite')) { stopSetup('Cannot create SQLite file.'); }
}
function artisan(string $args): void {
 passthru(escapeshellarg(PHP_BINARY).' artisan '.$args, $status);
 if ($status !== 0) { stopSetup('Fix the Artisan error above before continuing.'); }
}
if (! preg_match('/^APP_KEY=.?base64:/m', $environment)) { artisan('key:generate --force'); }
artisan('optimize:clear'); artisan('migrate --seed');
echo "TSA3 setup complete: migrations, eight dated demo tasks and one profile user on a fresh database.\nNext: php artisan test, then serve on port 8002.\n";
