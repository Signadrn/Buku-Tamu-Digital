<?php
abstract class Controller
{
    public function __construct()
    {
        session_start();
    }

    protected function authCheck()
    {
        if (!isset($_SESSION['admin'])) {
            header("Location: index.php?page=admin_login");
            exit;
        }
    }
}
