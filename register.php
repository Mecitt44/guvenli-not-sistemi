<?php
require 'config.php';
$mesaj = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kullanici = trim($_POST['username'] ?? '');
    $parola = $_POST['password'] ?? '';
    if ($kullanici === '' || strlen($parola) < 6) {
        $mesaj = 'Kullanici adi bos olamaz, parola en az 6 karakter olmali.';
    } else {
        $hash = password_hash($parola, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
        $stmt->bind_param('ss', $kullanici, $hash);
        try {
            $stmt->execute();
            $mesaj = 'Kayit basarili. Giris yapabilirsiniz.';
        } catch (mysqli_sql_exception $e) {
            $mesaj = 'Bu kullanici adi zaten alinmis.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Kayit</title></head>
<body>
<h2>Kayit ol</h2>
<p><?= htmlspecialchars($mesaj) ?></p>
<form method="post">
  Kullanici adi: <input name="username"><br><br>
  Parola: <input type="password" name="password"><br><br>
  <button type="submit">Kayit ol</button>
</form>
<p><a href="login.php">Giris sayfasi</a></p>
</body>
</html>
