
<?php
require_once 'koneksi.php';

unset(
    $_SESSION['admin_id'],
    $_SESSION['admin_username'],
    $_SESSION['voter_id']
);

session_regenerate_id(true);

$_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'Anda berhasil logout.'
];

header('Location: ' . BASE_URL . 'index.php');
exit;
