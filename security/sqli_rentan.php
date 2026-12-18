<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

use Lab11\Config\Database;

$db = (new Database())->getConnection();
$nisInput = $_GET['nis'] ?? '2026001';

// RENTAN: penggabungan string langsung ke SQL (hanya untuk uji lab)
$sql = "SELECT id, nis, nama_lengkap, kelas FROM siswa WHERE nis = '" . $nisInput . "'";
$stmt = $db->query($sql);
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lab 11 - SQL Injection (Rentan)</title>
</head>
<body>
    <h2>Versi Rentan SQL Injection</h2>
    <p>Query: <code><?= htmlspecialchars($sql, ENT_QUOTES, 'UTF-8') ?></code></p>
    <form method="get">
        <input type="text" name="nis" value="<?= htmlspecialchars($nisInput, ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Uji</button>
    </form>
    <pre><?= htmlspecialchars(json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?></pre>
</body>
</html>
