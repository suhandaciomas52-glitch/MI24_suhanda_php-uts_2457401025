<?php
/**
 * NIM   : 123456
 * Nama  : Abdullah 'Alim
 * Kelas : MI24
 */

$nim      = "123456";
$pass_nim = substr($nim, -4); // 4 digit terakhir NIM

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    if ($username === $nim && $password === $pass_nim) {
        $pesan = '<p style="color: green;">Login Berhasil</p>';
    } else {
        $pesan = '<p style="color: red;">Username/Password tidak sesuai</p>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; }
        .container {
            width: 320px; margin: 80px auto;
            background: #fff; padding: 24px;
            border: 1px solid #ccc; border-radius: 4px;
        }
        h2 { margin-top: 0; }
        label { display: block; margin-top: 12px; font-size: 14px; }
        input[type="text"], input[type="password"] {
            width: 100%; padding: 6px 8px;
            margin-top: 4px; box-sizing: border-box;
            border: 1px solid #aaa; border-radius: 3px;
        }
        button {
            margin-top: 16px; padding: 8px 20px;
            background: #0000ff; color: #fff;
            border: none; border-radius: 3px; cursor: pointer;
        }
        button:hover { background: #0000cc; }
    </style>
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <form method="POST" action="">
        <label>Username
            <input type="text" name="username" placeholder="username"
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        </label>
        <label>Password
            <input type="password" name="password" placeholder="password">
        </label>
        <button type="submit">Login</button>
    </form>
    <?= $pesan ?>
</div>
</body>
</html>
