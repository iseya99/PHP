<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<title>会員一覧表示</title>
</head>
<body>

<h2>会員一覧表示</h2>

<?php
$dbh = new PDO('sqlite:kadai.db');
$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$sql = 'SELECT id,name,email,address FROM member';
$stmt = $dbh->prepare($sql);
$stmt->execute();

while ($rec = $stmt->fetch(PDO::FETCH_ASSOC))
{
    print htmlspecialchars($rec['id']);
    print ' ';

    print htmlspecialchars($rec['name']);
    print ' ';

    print htmlspecialchars($rec['email']);
    print ' ';

    print htmlspecialchars($rec['address']);
    print '<br><br>';
}

$dbh = null;
?>

<br>
<a href="index.php">メニューに戻る</a>

</body>
</html>