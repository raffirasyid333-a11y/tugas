<?php
// ====== Konfigurasi database (sesuaikan) ======
$host = 'localhost';
$user = 'root';
$pass = 'root123';
$db   = 'daftar_tugas';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Koneksi gagal: ' . $e->getMessage());
}
// ====== Aksi: tambah, ubah status, hapus ======
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'tambah') {
        $judul = trim($_POST['judul'] ?? '');
        if ($judul !== '') {
            $pdo->prepare('INSERT INTO tugas (judul, mata_kuliah, deadline) VALUES (?, ?, ?)')
                ->execute([
                    $judul,
                    trim($_POST['mata_kuliah'] ?? '') ?: null,
                    ($_POST['deadline'] ?? '') ?: null,
                ]);
        }
    } elseif ($aksi === 'toggle') {
        $pdo->prepare('UPDATE tugas SET selesai = 1 - selesai WHERE id = ?')->execute([(int)$_POST['id']]);
    } elseif ($aksi === 'hapus') {
        $pdo->prepare('DELETE FROM tugas WHERE id = ?')->execute([(int)$_POST['id']]);
    }
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

$belum  = $pdo->query('SELECT * FROM tugas WHERE selesai = 0 ORDER BY deadline IS NULL, deadline ASC, id DESC')->fetchAll();
$sudah  = $pdo->query('SELECT * FROM tugas WHERE selesai = 1 ORDER BY id DESC')->fetchAll();

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function tgl($d) { return $d ? date('d M Y', strtotime($d)) : null; }

function item($t) {
    $telat = !$t['selesai'] && $t['deadline'] && $t['deadline'] < date('Y-m-d');
    ?>
    <li class="item <?= $t['selesai'] ? 'done' : '' ?>">
      <form method="post">
        <input type="hidden" name="aksi" value="toggle">
        <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
        <button class="cek" aria-label="<?= $t['selesai'] ? 'Tandai belum selesai' : 'Tandai selesai' ?>">
          <?= $t['selesai'] ? '✔' : '' ?>
        </button>
      </form>
      <div class="isi">
        <span class="judul"><?= e($t['judul']) ?></span>
        <span class="meta">
          <?= $t['mata_kuliah'] ? e($t['mata_kuliah']) : '' ?>
          <?php if ($t['deadline']): ?>
            <span class="<?= $telat ? 'telat' : '' ?>">Deadline <?= tgl($t['deadline']) ?><?= $telat ? ' (terlambat)' : '' ?></span>
          <?php endif; ?>
        </span>
      </div>
      <form method="post" onsubmit="return confirm('Hapus tugas ini?')">
        <input type="hidden" name="aksi" value="hapus">
        <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
        <button class="hapus" aria-label="Hapus tugas">Hapus</button>
      </form>
    </li>
    <?php
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tugas Kuliah</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700&family=Figtree:wght@400;600&display=swap">
<style>
:root{--bg:#EEF2F8;--kartu:#fff;--ink:#16213E;--muted:#5B6783;--garis:#D5DCEA;--aksen:#3345D1;--ok:#23825F;--telat:#C23B3B}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.5 Figtree,system-ui,sans-serif}
main{max-width:680px;margin:0 auto;padding:40px 20px 80px}
h1{font:700 2.4rem/1.1 'Bricolage Grotesque',sans-serif;margin:0 0 4px}
.sub{color:var(--muted);margin:0 0 28px}
h2{font:700 1.15rem 'Bricolage Grotesque',sans-serif;margin:32px 0 10px}
h2 small{color:var(--muted);font-weight:500}
form.tambah{display:grid;grid-template-columns:1fr 1fr;gap:10px;background:var(--kartu);border:1px solid var(--garis);border-radius:12px;padding:16px}
form.tambah .penuh{grid-column:1/-1}
input{font:inherit;padding:10px 12px;border:1px solid var(--garis);border-radius:8px;width:100%;background:#fff;color:var(--ink)}
input:focus,button:focus-visible{outline:2px solid var(--aksen);outline-offset:2px}
.btn{font:600 1rem Figtree,sans-serif;background:var(--aksen);color:#fff;border:0;border-radius:8px;padding:11px 16px;cursor:pointer}
ul{list-style:none;margin:0;padding:0;border:1px solid var(--garis);border-radius:12px;background:var(--kartu);overflow:hidden}
.item{display:flex;align-items:center;gap:14px;padding:14px 16px;border-bottom:1px solid var(--garis)}
.item:last-child{border-bottom:0}
.item form{margin:0}
.cek{width:28px;height:28px;border-radius:50%;border:2px solid var(--aksen);background:#fff;color:#fff;font-size:15px;cursor:pointer;display:grid;place-items:center;padding:0}
.done .cek{background:var(--ok);border-color:var(--ok)}
.isi{flex:1;display:flex;flex-direction:column;min-width:0}
.judul{font-weight:600}
.done .judul{text-decoration:line-through;color:var(--muted)}
.meta{font-size:.875rem;color:var(--muted);display:flex;gap:12px;flex-wrap:wrap}
.telat{color:var(--telat);font-weight:600}
.hapus{background:none;border:0;color:var(--muted);cursor:pointer;font:inherit;font-size:.875rem;padding:6px}
.hapus:hover{color:var(--telat)}
.kosong{padding:20px 16px;color:var(--muted)}
@media(max-width:520px){form.tambah{grid-template-columns:1fr}}
</style>
</head>
<body>
<main>
  <h1>Tugas Kuliah</h1>
  <p class="sub"><?= count($belum) ?> tugas belum selesai, <?= count($sudah) ?> sudah selesai.</p>

  <form class="tambah" method="post">
    <input type="hidden" name="aksi" value="tambah">
    <input class="penuh" type="text" name="judul" placeholder="Apa tugasnya?" required maxlength="200">
    <input type="text" name="mata_kuliah" placeholder="Mata kuliah" maxlength="100">
    <input type="date" name="deadline" aria-label="Deadline">
    <button class="btn penuh">Tambah tugas</button>
  </form>

  <h2>Belum selesai <small>(<?= count($belum) ?>)</small></h2>
  <ul>
    <?php foreach ($belum as $t) item($t); ?>
    <?php if (!$belum): ?><li class="kosong">Tidak ada tugas yang tertunda. Tambahkan tugas baru di atas.</li><?php endif; ?>
  </ul>

  <h2>Sudah selesai <small>(<?= count($sudah) ?>)</small></h2>
  <ul>
    <?php foreach ($sudah as $t) item($t); ?>
    <?php if (!$sudah): ?><li class="kosong">Belum ada tugas yang selesai.</li><?php endif; ?>
  </ul>
</main>
</body>
</html>