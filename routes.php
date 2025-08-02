<?php
require_once './controllers/GuestbookController.php';
require_once './controllers/AdminController.php';

$guest = new GuestbookController();
$admin = new AdminController();

$page = $_GET['page'] ?? 'home'; 
if (str_starts_with($page, 'admin_')) {
    switch ($page) {
        case 'admin_login':
            $admin->login();
            break;
        case 'admin_dashboard':
            $admin->dashboard();
            break;
        case 'admin_tambah':
            $admin->tambah();
            break;
        case 'admin_edit':
            if (isset($_GET['id'])) {
                $admin->edit($_GET['id']);
            } else {
                echo "ID tidak ditemukan.";
            }
            break;
        case 'admin_delete':
            if (isset($_GET['id'])) {
                $admin->delete($_GET['id']);
            } else {
                echo "ID tidak ditemukan.";
            }
            break;
        case 'admin_logout_and_redirect_home':
                $admin->logout();
                break;
            
        default:
            echo "Halaman admin tidak ditemukan.";
            break;
    }
} else {
    switch ($page) {
        case 'home':
            include './views/home.php';
            break;
        case 'guest_form':
            $guest->form();
            break;
        case 'guest_submit':
            $guest->submit();
            break;
        case 'guest_submit_home':
            $guest->submitFromHome(); 
            break;
        case 'guest_list':
            $guest->list();
            break;
        default:
            echo "Halaman tidak ditemukan.";
            break;
    }
}
