<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../models/Guestbook.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../helpers/Flash.php';

class AdminController extends Controller
{
    private $guestbook;
    private $adminModel;

    public function __construct()
    {
        parent::__construct();
        $db = (new Database())->getConnection();
        $this->guestbook = new Guestbook($db);
        $this->adminModel = new Admin($db);
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');

            $user = $this->adminModel->login($username, $password);

            if ($user) {
                $_SESSION['admin'] = $user;
                Flash::set('success', 'Selamat datang, admin!');
                header("Location: index.php?page=admin_dashboard");
                exit;
            } else {
                $error = "Username atau password salah";
                include './views/auth/login.php';
            }
        } else {
            include './views/auth/login.php';
        }
    }

    public function logout()
    {
        session_destroy();
        header("Location: index.php?page=home");
        exit;
    }

    public function dashboard()
    {
        $this->authCheck();
        $data = $this->guestbook->getAll();
        include './views/admin/dashboard.php';
    }

    public function tambah()
    {
        $this->authCheck();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $message = trim($_POST['message'] ?? '');

            if ($this->guestbook->insert($name, $email, $message)) {
                Flash::set('success', 'Data tamu berhasil ditambahkan!');
            } else {
                Flash::set('error', 'Gagal menambahkan data tamu.');
            }

            header("Location: index.php?page=admin_dashboard");
            exit;
        } else {
            include './views/admin/tambah.php';
        }
    }

    public function edit($id)
    {
        $this->authCheck();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $message = trim($_POST['message'] ?? '');

            if ($this->guestbook->update($id, $name, $email, $message)) {
                Flash::set('success', 'Data tamu berhasil diperbarui!');
            } else {
                Flash::set('error', 'Gagal memperbarui data tamu.');
            }

            header("Location: index.php?page=admin_dashboard");
            exit;
        } else {
            $item = $this->guestbook->getById($id);

            if (!$item) {
                Flash::set('error', 'Data tidak ditemukan.');
                header("Location: index.php?page=admin_dashboard");
                exit;
            }

            include './views/admin/edit.php';
        }
    }

    public function delete($id)
    {
        $this->authCheck();

        if ($this->guestbook->delete($id)) {
            Flash::set('success', 'Data berhasil dihapus.');
        } else {
            Flash::set('error', 'Gagal menghapus data.');
        }

        header("Location: index.php?page=admin_dashboard");
        exit;
    }
}
