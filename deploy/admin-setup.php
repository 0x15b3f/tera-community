<?php
/*
 | One-time admin setup for Tera. NOT part of the app.
 |
 | 1) Edit the two blocks below on your own computer (emails + passwords), save.
 | 2) Upload to htdocs/admin-setup.php (the public root, next to index.php).
 | 3) Open https://YOUR-SITE/admin-setup.php and press the green button once.
 | 4) The file deletes itself. Check in File Manager that it is gone, otherwise delete it by hand.
 |
 | Never commit this file with real values. The repo copy keeps the PUT_ placeholders.
 */

$admins = [
    ['name' => 'Admin 1', 'email' => 'PUT_EMAIL_1_HERE', 'password' => 'PUT_PASSWORD_1_HERE'],
    ['name' => 'Admin 2', 'email' => 'PUT_EMAIL_2_HERE', 'password' => 'PUT_PASSWORD_2_HERE'],
];

// ---------------------------------------------------------------------------
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
$e = fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$page = fn ($body) => print('<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><meta name="viewport" content="width=device-width,initial-scale=1"><body dir="rtl" style="font-family:sans-serif;max-width:520px;margin:30px auto;padding:0 16px;line-height:1.8">'.$body);

$problems = [];
foreach ($admins as $i => $a) {
    $n = $i + 1;
    if (str_contains($a['email'], 'PUT_') || str_contains($a['password'], 'PUT_')) {
        $problems[] = "الأدمن $n لسه فيه PUT_ (عدّل الملف الأول).";
        continue;
    }
    if (! filter_var($a['email'], FILTER_VALIDATE_EMAIL)) {
        $problems[] = "إيميل الأدمن $n مش صحيح.";
    }
    if (strlen($a['password']) < 10) {
        $problems[] = "باسورد الأدمن $n أقل من 10 حروف.";
    }
}
if (strtolower($admins[0]['email']) === strtolower($admins[1]['email'])) {
    $problems[] = 'الإيميلين متشابهين.';
}
if ($problems) {
    $page('<h2>الملف مش جاهز</h2><ul><li>'.implode('</li><li>', array_map($e, $problems)).'</li></ul><p>الملف ما اتنفذش ولسه موجود. عدّله وارفعه تاني.</p>');
    exit;
}

$action = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['do'] ?? '') : '';

if ($action === 'delete') {
    $ok = @unlink(__FILE__);
    $page($ok ? '<h2>اتمسح</h2><p>الملف اتمسح ومفيش حاجة اتغيرت.</p>' : '<h2>مقدرتش أمسحه</h2><p>امسح admin-setup.php بإيدك من File Manager.</p>');
    exit;
}

if ($action !== 'run') {
    $list = '';
    foreach ($admins as $a) {
        $list .= '<li>'.$e($a['email']).'</li>';
    }
    $page('<h2>إعداد حسابات الأدمن</h2><p>هيتم ضبط حسابين أدمن (الباسوردات متتعرضش):</p><ol>'.$list.'</ol><p>أي أدمن تاني موجود (زي admin@tera.local) هيتشال منه الأدمن وباسورده هيتبدل بحاجة عشوائية.</p><form method="post"><button name="do" value="run" style="background:#17835B;color:#fff;border:0;padding:12px 22px;border-radius:10px;font-size:16px">نفّذ مرة واحدة</button> <button name="do" value="delete" style="padding:12px 22px;border-radius:10px;font-size:16px">امسح الملف من غير تنفيذ</button></form>');
    exit;
}

// run
try {
    $base = is_file(__DIR__.'/tera_app/vendor/autoload.php') ? __DIR__.'/tera_app' : dirname(__DIR__);
    require $base.'/vendor/autoload.php';
    $app = require $base.'/bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

    $emails = array_map(fn ($a) => strtolower($a['email']), $admins);
    $demoted = 0;

    Illuminate\Support\Facades\DB::transaction(function () use ($admins, $emails, &$demoted) {
        foreach ($admins as $a) {
            $u = App\Models\User::firstOrNew(['email' => strtolower($a['email'])]);
            $u->name = $a['name'] ?: 'Admin';
            $u->password = $a['password'];      // hashed by the model cast
            $u->is_admin = true;
            $u->email_verified_at = $u->email_verified_at ?: now();
            $u->setRememberToken(Illuminate\Support\Str::random(60));
            $u->save();
        }
        foreach (App\Models\User::where('is_admin', true)->whereNotIn('email', $emails)->get() as $old) {
            $old->is_admin = false;
            $old->password = Illuminate\Support\Str::random(48);
            $old->setRememberToken(Illuminate\Support\Str::random(60));
            $old->save();
            $demoted++;
        }
    });

    $count = App\Models\User::where('is_admin', true)->count();
    $deleted = @unlink(__FILE__);
    $page('<h2>تم ✅</h2><p>عدد الأدمن دلوقتي: <b>'.(int) $count.'</b> (أدمن قديم اتشال: '.(int) $demoted.').</p><p>'.($deleted ? 'الملف اتمسح لوحده.' : '<b style="color:#c00">الملف لسه موجود، امسح admin-setup.php بإيدك دلوقتي من File Manager.</b>').'</p><p><a href="/admin/login">ادخل بصفحة الأدمن</a></p>');
} catch (Throwable $ex) {
    $page('<h2>حصل خطأ</h2><p>'.$e(get_class($ex)).': '.$e(substr($ex->getMessage(), 0, 200)).'</p><p>الملف لسه موجود، امسحه لو مش هتحاول تاني.</p>');
}
