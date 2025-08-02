<?php
require_once __DIR__ . '/../models/Guestbook.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../helpers/Flash.php';

class GuestbookController {
    private $model;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->model = new Guestbook($db);
    }

    public function form() {
        include './views/guest/form.php';
    }

    public function submit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $message = trim($_POST['message'] ?? '');

            if (empty($name) || empty($email) || empty($message)) {
                Flash::set('error', 'Semua field wajib diisi!');
                header("Location: index.php?page=guest_form");
                exit;
            }

            if ($this->model->insert($name, $email, $message)) {
                Flash::set('success', 'Pesan Anda berhasil dikirim!');
            } else {
                Flash::set('error', 'Gagal mengirim pesan.');
            }

            header("Location: index.php?page=guest_list");
            exit;
        }
    }

    public function submitFromHome() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $message = trim($_POST['message'] ?? '');

            if (empty($name) || empty($email) || empty($message)) {
                Flash::set('error', 'Semua field wajib diisi!');
                header("Location: index.php?page=home");
                exit;
            }

            if ($this->model->insert($name, $email, $message)) {
                Flash::set('success', 'Pesan berhasil dikirim!');
            } else {
                Flash::set('error', 'Terjadi kesalahan saat menyimpan pesan.');
            }

            header("Location: index.php?page=guest_list");
            exit;
        }
    }

    public function list() {
        $data = $this->model->getAll();
        include './views/guest/list.php';
    }
}
