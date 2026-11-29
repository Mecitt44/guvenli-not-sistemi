<?php
require 'oturum.php';
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$uid = (int) $_SESSION['user_id'];
$mesaj = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Gecersiz istek.');
    }
    $ders = trim($_POST['ders'] ?? '');
    $not = filter_var($_POST['not_degeri'] ?? '', FILTER_VALIDATE_INT);
    if ($ders === '' || $not === false || $not < 0 || $not > 100) {
        $mesaj = 'Ders adi bos olamaz, not 0-100 arasi tam sayi olmali.';
    } else {
        $stmt = $conn->prepare('INSERT INTO notlar (user_id, ders, not_degeri) VALUES (?, ?, ?)');
        $stmt->bind_param('isi', $uid, $ders, $not);
        $stmt->execute();
        $mesaj = 'Not eklendi.';
    }
}

$ara = trim($_GET['ara'] ?? '');
$kalip = '%' . $ara . '%';
$stmt = $conn->prepare('SELECT ders, not_degeri FROM notlar WHERE user_id = ? AND ders LIKE ? ORDER BY id DESC');
$stmt->bind_param('is', $uid, $kalip);
$stmt->execute();
$stmt->bind_result($d, $n);
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Notlarim</title></head>
<body>
<h2>Notlarim</h2>
<p><a href="logout.php">Cikis</a></p>
<p><?= htmlspecialchars($mesaj) ?></p>

<h3>Not ekle</h3>
<form method="post">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
  Ders: <input name="ders">
  Not: <input name="not_degeri" size="4">
  <button type="submit">Ekle</button>
</form>

<h3>Ders ara</h3>
<form method="get">
  <input name="ara" value="<?= htmlspecialchars($ara) ?>">
  <button type="submit">Ara</button>
</form>

<h3>Liste</h3>
<table border="1" cellpadding="4">
<tr><th>Ders</th><th>Not</th></tr>
<?php while ($stmt->fetch()): ?>
<tr><td><?= htmlspecialchars($d) ?></td><td><?= (int) $n ?></td></tr>
<?php endwhile; ?>
</table>
</body>
</html>
