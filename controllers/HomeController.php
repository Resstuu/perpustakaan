<?php
require_once "Controllers.php";

class HomeController extends Controllers
{
    static function index()
    {
        return self::view("views/home.php");
    }

    static function home()
    {
        // Cek login dulu
        if (!isset($_SESSION["is_login"]) || !$_SESSION["is_login"]) {
            header("Location: /auth");
            exit;
        }

        $full_name = $_SESSION["full_name"] ?? '';
        $role = $_SESSION["role"] ?? '';

        if ($role === 'admin') {
            return self::view("views/admin/dashboard.php", [
                'full_name' => $full_name,
                'role' => $role
            ]);
        }

        // Jika member, redirect ke book
        header("Location: /book");
        exit;
    }
}