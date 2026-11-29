<?php
require 'oturum.php';
require 'config.php';
$mesaj = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kullanici = $_POST['username'] ?? '';
    $parola = $_POST['password'] ?? '';
    $stmt = $conn->prepare('SELECT id, password_hash FROM users WHERE username = ?');
    $stmt->bind_param('s', $kullanici);
    $stmt->execute();
    $stmt->bind_result($id, $hash);
    if ($stmt->fetch() && password_verify($parola, $hash)) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $id;
        header('Location: notlar.php');
        exit;
    }
    $mesaj = 'Kullanici adi veya parola hatali.';
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Giris</title></head>
<body>
<h2>Giris yap</h2>
<p><?= htmlspecialchars($mesaj) ?></p>
<form method="post">
  Kullanici adi: <input name="username"><br><br>
  Parola: <input type="password" name="password"><br><br>
  <button type="submit">Giris</button>
</form>
<p><a href="register.php">Kayit ol</a></p>
</body>
</html>
