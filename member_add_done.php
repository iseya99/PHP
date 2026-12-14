<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<title>会員登録</title>
</head>
<body>
<?php
    $name = $_POST['id'];
    $pass = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $dbh = new PDO('sqlite:kadai.db');
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $dbh->exec('CREATE TABLE IF NOT EXISTS member(
        id INTEGER PRIMARY KEY,
        name TEXT,
        pass TEXT,
        email TEXT,
        address TEXT
    )');

    $sql = 'INSERT INTO member(name,pass,email,address)
            VALUES(:name,:pass,:email,:address)';

    $stmt = $dbh->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':pass' => password_hash($pass, PASSWORD_DEFAULT),
        ':email' => $email,
        ':address' => $address
    ]);

    $dbh = null;

    print htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    print '様<br>';
    print '会員登録が完了しました。<br>';
    print 'メールアドレス：';
    print htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    print '<br>';
    print '住所：';
    print htmlspecialchars($address, ENT_QUOTES, 'UTF-8');
?>
</body>
</html>