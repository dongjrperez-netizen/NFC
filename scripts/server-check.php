<?php
/**
 * One-time server diagnostic for the Laravel backend.
 * Upload to htdocs/backend/check.php, open https://<your-site>/backend/check.php,
 * then DELETE IT from the server — it reveals server details.
 */
header('Content-Type: text/html; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', '1');

$base = __DIR__.'/laravel';
$rows = [];
function row($label, $ok, $detail = '') {
    global $rows;
    $rows[] = [$label, $ok, $detail];
}
function h($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }

// 1. PHP
row('PHP version >= 8.2', version_compare(PHP_VERSION, '8.2.0', '>='), PHP_VERSION);
foreach (['pdo_mysql', 'mbstring', 'openssl', 'tokenizer', 'xml', 'ctype', 'fileinfo', 'dom', 'filter', 'session'] as $ext) {
    row("PHP extension: $ext", extension_loaded($ext));
}

// 2. Files (including the ones added for Settings / Badges)
$files = [
    'vendor/autoload.php', 'bootstrap/app.php', 'routes/web.php', 'routes/api.php',
    'app/Models/Profile.php', 'app/Models/SocialLink.php', 'app/Models/Badge.php',
    'app/Http/Controllers/Api/CardController.php',
    'app/Http/Controllers/Admin/AuthController.php', 'app/Http/Controllers/Admin/ProfileController.php',
    'app/Http/Controllers/Admin/SocialLinkController.php', 'app/Http/Controllers/Admin/ShowcaseController.php',
    'app/Http/Controllers/Admin/SettingsController.php', 'app/Http/Controllers/Admin/BadgeController.php',
    'resources/views/admin/layout.blade.php', 'resources/views/admin/settings.blade.php',
    'resources/views/admin/badges/index.blade.php', 'resources/views/admin/badges/form.blade.php',
];
foreach ($files as $f) {
    $p = "$base/$f";
    row("File: laravel/$f", is_file($p), is_file($p) ? filesize($p).' bytes' : 'missing — upload it');
}
$envFile = "$base/.env";
row('laravel/.env exists', is_file($envFile), is_file($envFile) ? filesize($envFile).' bytes' : 'missing — must be named exactly ".env" inside backend/laravel/ (re-uploading the zip does not include it)');

// 3. Writable folders
$dirs = [
    'laravel/storage/logs', 'laravel/storage/framework/sessions', 'laravel/storage/framework/views',
    'laravel/storage/framework/cache', 'laravel/storage/framework/cache/data', 'laravel/bootstrap/cache',
    'storage/profile', 'storage/badges',
];
foreach ($dirs as $d) {
    $p = __DIR__.'/'.$d;
    if (! is_dir($p)) { @mkdir($p, 0755, true); }
    row("Writable: $d", is_dir($p) && is_writable($p), is_dir($p) ? '' : 'folder missing');
}

// 4. .env parse + values
$env = [];
if (is_file($envFile) && is_file("$base/vendor/autoload.php")) {
    require_once "$base/vendor/autoload.php";
    try {
        $env = Dotenv\Dotenv::createArrayBacked($base)->load();
        row('.env parses OK', true);
    } catch (Throwable $e) {
        row('.env parses OK', false, $e->getMessage().' — wrap values with spaces or # in "double quotes"');
    }
}
if ($env) {
    $key = $env['APP_KEY'] ?? '';
    row('APP_KEY set', str_starts_with($key, 'base64:') && strlen($key) > 40, $key ? 'present' : 'empty');
    row('DB_CONNECTION is mysql', ($env['DB_CONNECTION'] ?? '') === 'mysql', $env['DB_CONNECTION'] ?? '(missing)');
    row('APP_URL', true, $env['APP_URL'] ?? '(missing)');
    row('PUBLIC_STORAGE_IN_WEBROOT', ($env['PUBLIC_STORAGE_IN_WEBROOT'] ?? '') === 'true', $env['PUBLIC_STORAGE_IN_WEBROOT'] ?? '(missing)');

    // 5. Database
    try {
        $pdo = new PDO(
            sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $env['DB_HOST'] ?? '', $env['DB_PORT'] ?? 3306, $env['DB_DATABASE'] ?? ''),
            $env['DB_USERNAME'] ?? '', $env['DB_PASSWORD'] ?? '',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5]
        );
        row('Database connection', true, ($env['DB_HOST'] ?? '').' / '.($env['DB_DATABASE'] ?? ''));
        $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        $hints = ['badges' => 'missing — run update-badges.sql in phpMyAdmin'];
        foreach (['profiles', 'social_links', 'badges', 'users', 'sessions', 'cache', 'migrations'] as $t) {
            $ok = in_array($t, $tables, true);
            row("Table: $t", $ok, $ok ? '' : ($hints[$t] ?? 'missing — import database.sql in phpMyAdmin'));
        }
        if (in_array('profiles', $tables, true)) {
            $cols = $pdo->query('SHOW COLUMNS FROM profiles')->fetchAll(PDO::FETCH_COLUMN);
            row('profiles has showcase columns', in_array('showcase_url', $cols, true), in_array('showcase_url', $cols, true) ? '' : 'missing — the showcase migration was not applied');
        }
    } catch (Throwable $e) {
        row('Database connection', false, $e->getMessage());
    }
}

// 6. Boot Laravel and run /api/card + /admin/login with debug output for this request only
$appErrors = [];
if (is_file("$base/vendor/autoload.php") && is_file($envFile)) {
    putenv('APP_DEBUG=true'); $_ENV['APP_DEBUG'] = $_SERVER['APP_DEBUG'] = 'true';
    try {
        $app = require "$base/bootstrap/app.php";
        $app->usePublicPath(__DIR__);
        $kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
        foreach (['/api/card' => 'application/json', '/admin/login' => 'application/json'] as $path => $accept) {
            $req = Illuminate\Http\Request::create($path, 'GET', [], [], [], ['HTTP_ACCEPT' => $accept]);
            $res = $kernel->handle($req);
            $status = $res->getStatusCode();
            if ($status < 400) {
                row("Laravel $path", true, "HTTP $status");
            } else {
                $json = json_decode($res->getContent(), true);
                $appErrors[$path] = $json ? (($json['exception'] ?? '')."\n".($json['message'] ?? '')."\n".($json['file'] ?? '').':'.($json['line'] ?? '')) : substr(strip_tags($res->getContent()), 0, 1500);
                row("Laravel $path", false, "HTTP $status (see error below)");
            }
        }
    } catch (Throwable $e) {
        $appErrors['boot'] = get_class($e)."\n".$e->getMessage()."\n".$e->getFile().':'.$e->getLine();
        row('Laravel boots', false, 'see error below');
    }
}

// 7. Last log entry
$log = "$base/storage/logs/laravel.log";
$lastLog = null;
if (is_file($log)) {
    $content = file_get_contents($log, false, null, max(0, filesize($log) - 20000));
    if (preg_match_all('/^\[\d{4}-\d\d-\d\d[^\]]*\][^\n]*/m', $content, $m)) {
        $lastLog = end($m[0]);
    }
}
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Backend check</title>
<style>
body{font-family:system-ui,sans-serif;max-width:900px;margin:24px auto;padding:0 16px;color:#111}
table{border-collapse:collapse;width:100%}td{padding:6px 8px;border-bottom:1px solid #eee;vertical-align:top}
.ok{color:#15803d;font-weight:700}.bad{color:#dc2626;font-weight:700}pre{background:#fef2f2;padding:12px;white-space:pre-wrap;word-break:break-word;border-radius:8px}
.warn{background:#fef9c3;padding:10px;border-radius:8px}
tr.fail td{background:#fef2f2}
</style></head><body>
<h1>Backend check</h1>
<p class="warn"><strong>Delete check.php after you're done</strong> — it shows server details.</p>
<?php $failed = array_filter($rows, fn ($r) => ! $r[1]); ?>
<p><strong><?= count($failed) ? count($failed).' problem(s) found — shown first:' : 'Everything passed ✔' ?></strong></p>
<table>
<?php foreach (array_merge($failed, array_filter($rows, fn ($r) => $r[1])) as [$label, $ok, $detail]): ?>
<tr class="<?= $ok ? '' : 'fail' ?>"><td class="<?= $ok ? 'ok' : 'bad' ?>"><?= $ok ? '✔' : '✘' ?></td><td><?= h($label) ?></td><td><?= h($detail) ?></td></tr>
<?php endforeach; ?>
</table>
<?php foreach ($appErrors as $where => $err): ?><h2>Laravel error (<?= h($where) ?>)</h2><pre><?= h($err) ?></pre><?php endforeach; ?>
<?php if ($lastLog): ?><h2>Last log entry</h2><pre><?= h(substr($lastLog, 0, 2000)) ?></pre><?php endif; ?>
</body></html>
