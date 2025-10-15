<?php
require_once "Controllers.php";
require_once "models/Category.php";
require_once "models/Book.php";

class BookController extends Controllers
{
    public static function index()
    {
        $books = Book::getAllWithCategory();
        $categories = Category::getAll();
        
        return self::view("views/book.php", [
            'books' => $books,
            'categories' => $categories,
            'role' => $_SESSION['role'] ?? '',
            'is_login' => isset($_SESSION['is_login']) && $_SESSION['is_login']
        ]);
    }

    public static function create()
    {
        // Cek login dulu
        if (!isset($_SESSION['is_login']) || !$_SESSION['is_login']) {
            header("Location: /auth");
            exit;
        }
        
        // Cek apakah admin
        if ($_SESSION['role'] !== 'admin') {
            $_SESSION['ERROR'] = "Access denied! Admin only.";
            header("Location: /book");
            exit;
        }
        
        $categories = Category::getAll();
        
        // PERBAIKAN: Kirim data categories langsung, bukan dalam array
        return self::view("views/admin/create_book.php", $categories);
    }

    public static function store()
    {
        // Cek login dulu
        if (!isset($_SESSION['is_login']) || !$_SESSION['is_login']) {
            header("Location: /auth");
            exit;
        }
        
        // Cek apakah admin
        if ($_SESSION['role'] !== 'admin') {
            $_SESSION['ERROR'] = "Access denied! Admin only.";
            header("Location: /book");
            exit;
        }
        
        if (
            empty($_POST["title"]) ||
            empty($_POST["author"]) ||
            empty($_POST["year"]) ||
            empty($_POST["qty"]) ||
            empty($_POST["category_id"])
        ) {
            $_SESSION['ERROR'] = "All fields must be filled!";
            header("Location: /create-book");
            exit;
        }

        $result = Book::create([
            'title' => $_POST["title"],
            'author' => $_POST["author"],
            'year' => $_POST["year"],
            'qty' => $_POST["qty"],
            'category_id' => $_POST["category_id"]
        ]);
        
        if ($result) {
            $_SESSION['success'] = "Book created successfully!";
        } else {
            $_SESSION['ERROR'] = "Failed to create book! Database error.";
        }
        
        header("Location: /book");
        exit;
    }

    public static function edit($id)
    {
        // Cek login dulu
        if (!isset($_SESSION['is_login']) || !$_SESSION['is_login']) {
            header("Location: /auth");
            exit;
        }
        
        // Cek apakah admin
        if ($_SESSION['role'] !== 'admin') {
            $_SESSION['ERROR'] = "Access denied! Admin only.";
            header("Location: /book");
            exit;
        }
        
        $book = Book::getById($id);
        $categories = Category::getAll();
        
        if (!$book) {
            $_SESSION['ERROR'] = "Book not found!";
            header("Location: /book");
            exit;
        }
        
        // PERBAIKAN: Kirim data dalam format yang benar
        return self::view("views/admin/update_book.php", [
            'book' => $book,
            'categories' => $categories
        ]);
    }

    public static function update($id)
    {
        // Cek login dulu
        if (!isset($_SESSION['is_login']) || !$_SESSION['is_login']) {
            header("Location: /auth");
            exit;
        }
        
        // Cek apakah admin
        if ($_SESSION['role'] !== 'admin') {
            $_SESSION['ERROR'] = "Access denied! Admin only.";
            header("Location: /book");
            exit;
        }
        
        if (
            empty($_POST["title"]) ||
            empty($_POST["author"]) ||
            empty($_POST["year"]) ||
            empty($_POST["qty"]) ||
            empty($_POST["category_id"])
        ) {
            $_SESSION['ERROR'] = "All fields must be filled!";
            header("Location: /update-book/$id");
            exit;
        }

        $result = Book::update($id, [
            'title' => $_POST["title"],
            'author' => $_POST["author"],
            'year' => $_POST["year"],
            'qty' => $_POST["qty"],
            'category_id' => $_POST["category_id"]
        ]);
        
        if ($result) {
            $_SESSION['success'] = "Book updated successfully!";
        } else {
            $_SESSION['ERROR'] = "Failed to update book! Database error.";
        }
        
        header("Location: /book");
        exit;
    }

    public static function destroy($id)
    {
        // Cek login dulu
        if (!isset($_SESSION['is_login']) || !$_SESSION['is_login']) {
            header("Location: /auth");
            exit;
        }
        
        // Cek apakah admin
        if ($_SESSION['role'] !== 'admin') {
            $_SESSION['ERROR'] = "Access denied! Admin only.";
            header("Location: /book");
            exit;
        }
        
        $result = Book::delete($id);
        
        if ($result) {
            $_SESSION['success'] = "Book deleted successfully!";
        } else {
            $_SESSION['ERROR'] = "Failed to delete book! Database error.";
        }
        
        header("Location: /book");
        exit;
    }
}