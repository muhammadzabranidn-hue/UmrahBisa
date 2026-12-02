<?php
session_start();
require __DIR__ . '/../config.php';
if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));

// Tabel dan field. Nama tabel/kolom hanya diambil dari daftar ini (aman dari SQL injection).
// Field: [kolom, label, tipe, wajib]
$C = [
  'paket' => ['Paket umrah', [
      ['nama', 'Nama paket', 'text', 1], ['kategori', 'Label (mis. Paket Reguler, Paket Plus)', 'text', 0],
      ['harga', 'Harga (Rp, kosongkan jika belum ada)', 'number', 0], ['catatan', 'Catatan harga (mis. DP 5jt, pelunasan H-60)', 'text', 0],
      ['durasi', 'Durasi (hari)', 'number', 0], ['berangkat', 'Tanggal berangkat', 'date', 0],
      ['kuota', 'Kuota (seat)', 'number', 0], ['maskapai', 'Maskapai', 'text', 0],
      ['hotel_makkah', 'Hotel Makkah', 'text', 0], ['hotel_madinah', 'Hotel Madinah', 'text', 0],
      ['deskripsi', 'Deskripsi singkat', 'textarea', 0], ['fasilitas', 'Fasilitas (satu per baris)', 'textarea', 0],
      ['unggulan', 'Jadikan paket unggulan (tampil di beranda)', 'checkbox', 0]],
    ['aktif', 'draft'], 'nama', 'Gambar / brosur paket'],
  'artikel' => ['Artikel', [
      ['judul', 'Judul', 'text', 1], ['kategori', 'Kategori', 'text', 0], ['penulis', 'Penulis', 'text', 0],
      ['tanggal', 'Tanggal (kosong = hari ini)', 'date', 0], ['isi', 'Isi artikel', 'textarea', 1]],
    ['terbit', 'draft'], 'judul', 'Gambar sampul'],
  'galeri' => ['Galeri', [
      ['judul', 'Judul', 'text', 1]],
    null, 'judul', 'Foto'],
];
$t = $_GET['t'] ?? 'paket';
if (!isset($C[$t])) $t = 'paket';
[$judul, $F, $ST, $kt, $lblGambar] = $C[$t];
$err = []; $row = [];
$g = $t === 'galeri'; // galeri: hanya judul + foto, tanpa status

function gambarLama($pdo, $t, $id) { $s = $pdo->prepare("SELECT gambar FROM $t WHERE id=?"); $s->execute([$id]); return $s->fetchColumn(); }
function urlGambar($g) { return preg_match('~^https?://~', (string)$g) ? $g : '../uploads/' . $g; } // mendukung foto dari URL luar
function hapusFile($f) { if ($f && !preg_match('~^https?://~', $f)) @unlink(__DIR__ . '/../uploads/' . basename($f)); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) die('Token tidak valid. Muat ulang halaman.');
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['aksi'] ?? '') === 'hapus') {
        hapusFile(gambarLama($pdo, $t, $id));
        $pdo->prepare("DELETE FROM $t WHERE id=?")->execute([$id]);
        header('Location: ?t=' . $t . '&ok=' . urlencode('Data dihapus')); exit;
    }
    $d = [];
    foreach ($F as [$k, $l, $ty, $req]) {
        if ($ty === 'checkbox') { $d[$k] = isset($_POST[$k]) ? 1 : 0; continue; }
        $v = trim($_POST[$k] ?? '');
        if ($req && $v === '') $err[] = "$l wajib diisi.";
        if ($ty === 'number' && $v !== '' && (!is_numeric($v) || $v < 0)) $err[] = "$l harus berupa angka positif.";
        $d[$k] = $v === '' ? null : $v;
    }
    if (array_key_exists('tanggal', $d) && !$d['tanggal']) $d['tanggal'] = date('Y-m-d');
    if ($ST) $d['status'] = in_array($_POST['status'] ?? '', $ST, true) ? $_POST['status'] : $ST[1];
    $gambar = null;
    if (!empty($_FILES['gambar']['tmp_name'])) {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['gambar']['tmp_name']);
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
        if (!$ext || $_FILES['gambar']['size'] > 2097152) $err[] = 'Gambar harus JPG/PNG/WebP, maksimal 2 MB.';
        else { $gambar = bin2hex(random_bytes(8)) . ".$ext"; move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/../uploads/' . $gambar); }
    }
    if ($g && !$id && empty($_FILES['gambar']['tmp_name'])) $err[] = 'Foto wajib diunggah.';
    if ($err && $gambar) hapusFile($gambar);
    if (!$err) {
        if ($gambar) { $d['gambar'] = $gambar; if ($id) hapusFile(gambarLama($pdo, $t, $id)); }
        if ($id) {
            $set = implode(',', array_map(fn($k) => "$k=?", array_keys($d)));
            $pdo->prepare("UPDATE $t SET $set WHERE id=?")->execute([...array_values($d), $id]);
        } else {
            $cols = implode(',', array_keys($d)); $q = implode(',', array_fill(0, count($d), '?'));
            $pdo->prepare("INSERT INTO $t($cols) VALUES($q)")->execute(array_values($d));
        }
        header('Location: ?t=' . $t . '&ok=' . urlencode('Data tersimpan')); exit;
    }
    $row = $_POST + ['id' => $id];
}
if (isset($_GET['edit'])) { $s = $pdo->prepare("SELECT * FROM $t WHERE id=?"); $s->execute([(int)$_GET['edit']]); $row = $s->fetch() ?: []; }
$rows = $pdo->query("SELECT * FROM $t ORDER BY id DESC")->fetchAll();
$aktif = $ST[0] ?? null;
?><!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin - <?= e($judul) ?> - UmrahBISA</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/base.css"><link rel="stylesheet" href="../css/admin.css"></head>
<body class="admin">
<header class="admin-bar py-3"><div class="container d-flex flex-wrap gap-4 align-items-center">
  <strong class="text-white me-auto">Panel Admin UmrahBISA</strong>
  <a href="?t=paket">Paket umrah</a><a href="?t=artikel">Artikel</a><a href="?t=galeri">Galeri</a>
  <a href="../index.php" target="_blank">Lihat website</a><a href="logout.php">Keluar</a>
</div></header>
<main class="container py-4">
<?php if (isset($_GET['ok'])): ?><div class="alert alert-success"><?= e($_GET['ok']) ?></div><?php endif; ?>
<?php foreach ($err as $m): ?><div class="alert alert-danger"><?= e($m) ?></div><?php endforeach; ?>

<h2 class="h4"><?= empty($row['id']) ? 'Tambah' : 'Ubah' ?> <?= e(strtolower($judul)) ?></h2>
<form method="post" enctype="multipart/form-data" class="card card-body mb-5">
  <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
  <input type="hidden" name="id" value="<?= (int)($row['id'] ?? 0) ?>">
  <div class="row g-3">
  <?php foreach ($F as [$k, $l, $ty, $req]): $val = $row[$k] ?? ''; $w = in_array($k, ['nama', 'judul']) ? 'col-12' : 'col-md-6'; ?>
    <?php if ($ty === 'checkbox'): ?>
      <div class="col-12"><div class="form-check">
        <input class="form-check-input" type="checkbox" id="f-<?= $k ?>" name="<?= $k ?>" value="1"<?= !empty($row[$k]) ? ' checked' : '' ?>>
        <label class="form-check-label" for="f-<?= $k ?>"><?= e($l) ?></label></div></div>
    <?php elseif ($ty === 'textarea'): ?>
      <div class="col-12"><label class="form-label" for="f-<?= $k ?>"><?= e($l) ?><?= $req ? ' *' : '' ?></label>
        <textarea class="form-control" rows="5" id="f-<?= $k ?>" name="<?= $k ?>"><?= e($val) ?></textarea></div>
    <?php else: ?>
      <div class="<?= $w ?>"><label class="form-label" for="f-<?= $k ?>"><?= e($l) ?><?= $req ? ' *' : '' ?></label>
        <input class="form-control" id="f-<?= $k ?>" name="<?= $k ?>" type="<?= $ty ?>" value="<?= e($val) ?>"<?= $ty === 'number' ? ' min="0"' : '' ?>></div>
    <?php endif; ?>
  <?php endforeach; ?>
    <?php if ($ST): ?>
    <div class="col-md-6"><label class="form-label" for="f-status">Status</label>
      <select class="form-select" id="f-status" name="status">
        <?php foreach ($ST as $s): ?><option value="<?= $s ?>"<?= ($row['status'] ?? $ST[1]) === $s ? ' selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
      </select><div class="form-text">Hanya data berstatus <?= e($aktif) ?> yang tampil di website.</div></div>
    <?php endif; ?>
    <div class="<?= $g ? 'col-12' : 'col-md-6' ?>"><label class="form-label" for="f-gambar"><?= e($lblGambar) ?><?= $g ? ' *' : '' ?> (JPG/PNG/WebP, maks 2 MB)</label>
      <input class="form-control" type="file" id="f-gambar" name="gambar" accept="image/jpeg,image/png,image/webp"<?= $g && empty($row['id']) ? ' required' : '' ?>>
      <?php if (!empty($row['gambar'])): ?><div class="form-text">Saat ini: <img class="thumb" src="<?= e(urlGambar($row['gambar'])) ?>" alt=""> Upload baru untuk mengganti.</div><?php endif; ?></div>
  </div>
  <div class="mt-4"><button class="btn btn-umrah">Simpan</button>
    <?php if (!empty($row['id'])): ?><a class="btn btn-outline-secondary ms-2" href="?t=<?= $t ?>">Batal</a><?php endif; ?></div>
</form>

<h2 class="h4">Daftar <?= e(strtolower($judul)) ?> (<?= count($rows) ?>)</h2>
<div class="table-responsive"><table class="table table-hover align-middle bg-white">
<thead><tr><th></th><th><?= $t === 'paket' ? 'Paket' : 'Judul' ?></th><?php if (!$g): ?><th><?= $t === 'paket' ? 'Harga' : 'Kategori' ?></th><th><?= $t === 'paket' ? 'Berangkat' : 'Tanggal' ?></th><th>Status</th><?php endif; ?><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
  <td><?php if ($r['gambar']): ?><img class="thumb" src="<?= e(urlGambar($r['gambar'])) ?>" alt=""><?php endif; ?></td>
  <td><?= e($r[$kt]) ?><?php if (!empty($r['unggulan'])): ?> <span class="badge text-bg-warning">Unggulan</span><?php endif; ?></td>
  <?php if (!$g): ?>
  <td><?= $t === 'paket' ? ($r['harga'] ? e(rp($r['harga'])) : '-') : e($r['kategori']) ?></td>
  <td><?= e(tglid($t === 'paket' ? $r['berangkat'] : $r['tanggal'])) ?></td>
  <td><span class="badge <?= $r['status'] === $aktif ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= e($r['status']) ?></span></td>
  <?php endif; ?>
  <td class="text-nowrap text-end"><a class="btn btn-sm btn-outline-secondary" href="?t=<?= $t ?>&edit=<?= (int)$r['id'] ?>">Ubah</a>
    <form method="post" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
      <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="aksi" value="hapus">
      <button class="btn btn-sm btn-danger">Hapus</button></form></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php if (!$rows): ?><p class="text-muted">Belum ada data. Isi form di atas untuk menambah.</p><?php endif; ?>
</main></body></html>
