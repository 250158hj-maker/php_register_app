<?php
require_once '../app.php';

use App\Models\User;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit;
}

$posts = sanitize($_POST);

$_SESSION[APP_KEY]['regist'] = $posts;

// ユーザが存在するかチェック
$user = new User();
$user_exists = $user->findForExists($posts);
if (!empty($user_exists['id'])) {
    $_SESSION[APP_KEY]['errors']['public'] = 'このアカウント名は既に使用されています。';
    header('Location: input.php');
    exit;
}

// 新しいユーザーをDBへ登録
$user = new User();
$user_id = $user->insert($posts);

if (empty($user_id)) {
    $_SESSION[APP_KEY]['errors']['public'] = 'ユーザ登録に失敗しました。';
    header('Location: input.php');
    exit;
} else {
    header('Location: result.php');
    exit;
}
