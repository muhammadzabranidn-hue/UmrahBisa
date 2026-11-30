<?php
session_start();
require __DIR__ . '/../config.php';
$belumAda = (int)$pdo->query('SELECT COUNT(*) FROM admin')->fetchColumn() === 0;
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['u'] ?? ''); $p = $_POST['p'] ?? '';
    if ($belumAda) {
        if ($u === '' || strlen($p) < 8) $err = 'Username wajib diisi dan password minimal 8 karakter.';
        else {
            $pdo->prepare('INSERT INTO admin(username,password) VALUES(?,?)')->execute([$u, password_hash($p, PASSWORD_DEFAULT)]);
            session_regenerate_id(true); $_SESSION['admin'] = 1; header('Location: index.php'); exit;
        }
    } else {
        $s = $pdo->prepare('SELECT * FROM admin WHERE username=?'); $s->execute([$u]); $a = $s->fetch();
        if ($a && password_verify($p, $a['password'])) { session_regenerate_id(true); $_SESSION['admin'] = 1; header('Location: index.php'); exit; }
        $err = 'Username atau password salah.';
    }
}
?><!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk Admin - UmrahBISA</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/base.css"><link rel="stylesheet" href="../css/admin.css"></head>
<body class="admin"><main class="container py-5" style="max-width:420px">
<div class="text-center mb-4"><img src="../assets/img/LogoUmrahBisa.png" alt="UmrahBISA" style="width:150px"></div>
<h1 class="h4 mb-3">Masuk admin</h1>
<?php if ($belumAda): ?><div class="alert alert-info">Belum ada akun admin. Data yang kamu isi sekarang menjadi akun admin pertama.</div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post" class="card card-body">
  <label class="form-label" for="u">Username</label><input class="form-control mb-3" id="u" name="u" required autofocus>
  <label class="form-label" for="p">Password</label><input class="form-control mb-3" id="p" name="p" type="password" required>
  <button class="btn btn-umrah"><?= $belumAda ? 'Buat akun dan masuk' : 'Masuk' ?></button>
</form></main></body></html>
