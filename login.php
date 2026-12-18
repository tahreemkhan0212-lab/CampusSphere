<?php
require_once 'config.php';
if (!empty($_SESSION['admin_id'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $stmt = db()->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
        $stmt->execute([trim($_POST['username'] ?? '')]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($_POST['password'] ?? '', $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            header('Location: dashboard.php'); exit;
        }
        $error = 'Username or password is incorrect.';
    } catch (Throwable $ex) { $error = 'Could not connect to database. Check config.php and import database.sql.'; }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin Sign In | CampusSphere</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="auth-bg"><main class="auth-card"><div class="brand-mark">CS</div><p class="eyebrow">CAMPUS MANAGEMENT</p><h1>Welcome back</h1><p class="muted">Sign in to manage your campus workspace.</p>
<?php if($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?>
<form method="post" class="stack"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<label>Username<input type="text" name="username" required autocomplete="username" placeholder="admin"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password" placeholder="Your password"></label>
<button class="btn primary full">Sign In</button></form><p class="auth-foot">CampusSphere administrator sign in</p></main></body></html>
