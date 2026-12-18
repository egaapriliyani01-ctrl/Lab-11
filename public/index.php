<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../app/Models/SiswaRepository.php';

use Lab11\Config\Database;
use Lab11\Models\SiswaRepository;

$repo = new SiswaRepository(new Database());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'create';

    if ($action === 'create') {
        $repo->create($_POST);
    } elseif ($action === 'update') {
        $repo->update((int) ($_POST['id'] ?? 0), $_POST);
    } elseif ($action === 'delete') {
        $repo->delete((int) ($_POST['id'] ?? 0));
    }

    header('Location: index.php');
    exit;
}

$editItem = null;
if (isset($_GET['edit'])) {
    $editItem = $repo->findById((int) $_GET['edit']);
}

$rows = $repo->findAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lab 11 - Daftar &amp; Form Siswa</title>
</head>
<body>
    <h1>Lab 11: PDO Repository CRUD</h1>
    <p>
        <a href="../security/sqli_rentan.php">Uji SQLi Rentan</a> |
        <a href="../security/sqli_aman_pdo.php">Bukti PDO Aman</a>
    </p>

    <form method="post">
        <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'create' ?>">
        <?php if ($editItem): ?>
            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $editItem['id'], ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>

        <label>NIS: <input type="text" name="nis" value="<?= htmlspecialchars($editItem['nis'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required></label>
        <label>Nama: <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($editItem['nama_lengkap'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required></label>
        <label>Kelas: <input type="text" name="kelas" value="<?= htmlspecialchars($editItem['kelas'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required></label>
        <label>Status:
            <select name="status_aktif">
                <?php $st = $editItem['status_aktif'] ?? 'Aktif'; ?>
                <option value="Aktif" <?= $st === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="Nonaktif" <?= $st === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </label>
        <button type="submit"><?= $editItem ? 'Simpan Perubahan' : 'Tambah Data' ?></button>
        <?php if ($editItem): ?>
            <a href="index.php">Batal</a>
        <?php endif; ?>
    </form>

    <table border="1" cellpadding="6" cellspacing="0" style="margin-top:16px;">
        <tr>
            <th>ID</th><th>NIS</th><th>Nama</th><th>Kelas</th><th>Status</th><th>Aksi</th>
        </tr>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= htmlspecialchars((string) $row['id'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['nis'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['nama_lengkap'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['kelas'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['status_aktif'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <a href="index.php?edit=<?= htmlspecialchars((string) $row['id'], ENT_QUOTES, 'UTF-8') ?>">Ubah</a>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= htmlspecialchars((string) $row['id'], ENT_QUOTES, 'UTF-8') ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
