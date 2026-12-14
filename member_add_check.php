<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>会員登録確認</title>
</head>
<body>
<?php
$name = htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8');
$pass = $_POST['pass'] ?? '';
$email = htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8');
$address = htmlspecialchars($_POST['address'] ?? '', ENT_QUOTES, 'UTF-8');

if ($name == '') {
    print '会員名が入力されていません。<br>';
}

if ($pass == '') {
    print 'パスワードが入力されていません。<br>';
}

if ($email == '') {
    print 'メールアドレスが入力されていません。<br>';
}

if ($address == '') {
    print '住所が入力されていません。<br>';
}

if ($name != '' && $pass != '' && $email != '' && $address != '') {
    print '会員名：'.$name.'<br>';
    print 'メールアドレス：'.$email.'<br>';
    print '住所：'.$address.'<br>';
    print '入力内容を確認しました。<br>';
}
?>
</body>
</html>