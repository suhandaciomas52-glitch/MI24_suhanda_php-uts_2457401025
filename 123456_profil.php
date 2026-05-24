<?php
/**
 * NIM   : 2457401025
 * Nama  : SUHANDA
 * Kelas : MI24
 */

$nim_mahasiswa  = "245741025";
$nama_mahasiswa = "SUHANDA";

$data   = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = [
        "NIM"              => htmlspecialchars($_POST["nim"]      ?? ""),
        "Nama"             => htmlspecialchars($_POST["nama"]     ?? ""),
        "Kelas"            => htmlspecialchars($_POST["kelas"]    ?? ""),
        "Email"            => htmlspecialchars($_POST["email"]    ?? ""),
        "Nomor Handphone"  => htmlspecialchars($_POST["nohp"]     ?? ""),
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Profil</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; }
        .container {
            width: 420px; margin: 60px auto;
            background: #fff; padding: 24px;
            border: 1px solid #ccc; border-radius: 4px;
        }
        label { display: block; margin-top: 12px; font-size: 14px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="tel"] {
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
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th, table td {
            border: 1px solid #ccc; padding: 8px 10px;
            font-size: 14px; text-align: left;
        }
        table th { background: #e0e0e0; width: 40%; }
        .footer { text-align: center; margin-top: 12px; font-size: 13px; color: #555; }
    </style>
</head>
<body>
<div class="container">
    <form method="POST" action="">
        <label>NIM
            <input type="text" name="nim"
                   value="<?= $data ? $data['NIM'] : '' ?>">
        </label>
        <label>Nama
            <input type="text" name="nama"
                   value="<?= $data ? $data['Nama'] : '' ?>">
        </label>
        <label>Kelas
            <input type="text" name="kelas"
                   value="<?= $data ? $data['Kelas'] : '' ?>">
        </label>
        <label>Email
            <input type="email" name="email"
                   value="<?= $data ? $data['Email'] : '' ?>">
        </label>
        <label>Nomor HP
            <input type="tel" name="nohp"
                   value="<?= $data ? $data['Nomor Handphone'] : '' ?>">
        </label>
        <button type="submit">Simpan</button>
    </form>

    <?php if ($data): ?>
    <table>
        <?php foreach ($data as $key => $val): ?>
        <tr>
            <th><?= $key ?></th>
            <td><?= $val ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <p class="footer">
        Dibuat oleh : <?= $nama_mahasiswa ?> (<?= $nim_mahasiswa ?>)
    </p>
    <?php endif; ?>
</div>
</body>
</html>
