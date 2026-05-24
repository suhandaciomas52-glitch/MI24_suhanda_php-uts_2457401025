<?php
/**
 * NIM   : 2457401025
 * Nama  : SUHANDA
 * Kelas : MI24
 */

$nama_mahasiswa = "SUHANDA";

$teks   = "";
$jumlah = 1;
$hasil  = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $teks   = $_POST["teks"] ?? "";
    $jumlah = (int)($_POST["jumlah"] ?? 1);
    if ($jumlah < 1) $jumlah = 1;

    for ($i = 1; $i <= $jumlah; $i++) {
        $hasil[] = "$i - " . htmlspecialchars($teks) . " ($nama_mahasiswa)";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Perulangan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; }
        .container {
            width: 480px; margin: 60px auto;
            background: #fff; padding: 24px;
            border: 1px solid #ccc; border-radius: 4px;
        }
        h2 { margin-top: 0; }
        label { display: block; margin-top: 12px; font-size: 14px; font-weight: bold; }
        input[type="text"], input[type="number"] {
            width: 100%; padding: 6px 8px;
            margin-top: 4px; box-sizing: border-box;
            border: 1px solid #aaa; border-radius: 3px;
        }
        button {
            margin-top: 16px; padding: 8px 20px;
            background: #4a7c2f; color: #fff;
            border: none; border-radius: 3px; cursor: pointer;
        }
        button:hover { background: #3a6020; }
        .hasil { margin-top: 16px; font-size: 14px; line-height: 1.8; }
    </style>
</head>
<body>
<div class="container">
    <h2>Form Perulangan</h2>
    <form method="POST" action="">
        <label>Teks
            <input type="text" name="teks"
                   value="<?= htmlspecialchars($teks) ?>">
        </label>
        <label>Jumlah Perulangan
            <input type="number" name="jumlah" min="1"
                   value="<?= htmlspecialchars($jumlah) ?>">
        </label>
        <button type="submit">Cetak</button>
    </form>

    <?php if (!empty($hasil)): ?>
    <div class="hasil">
        <?php foreach ($hasil as $baris): ?>
            <?= $baris ?><br>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
</body>
</html>
