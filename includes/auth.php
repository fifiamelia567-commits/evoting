
<?php

require_once __DIR__ . '/functions.php';

function require_admin()
{
    if (empty($_SESSION['admin_id'])) {
        set_flash('error', 'Silakan login sebagai admin terlebih dahulu.');
        redirect('login_admin.php');
    }
}

function require_voter()
{
    if (empty($_SESSION['voter_id'])) {
        set_flash('error', 'Silakan login sebagai pemilih terlebih dahulu.');
        redirect('login_pemilih.php');
    }
}
