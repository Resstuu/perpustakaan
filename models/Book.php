<?php
require_once 'Model.php';

class Book extends Model
{
    public static function getAllWithCategory()
    {
        $model = new Model();
        $pdo = $model->connect();
        
        $sql = "SELECT b.*, c.category_name 
                FROM books b 
                JOIN categories c ON b.categori_id = c.id 
                ORDER BY b.id DESC";
        
        try {
            $stmt = $pdo->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }
    
    public static function getById($id)
    {
        $model = new Model();
        $pdo = $model->connect();
        
        $sql = "SELECT b.*, c.category_name 
                FROM books b 
                JOIN categories c ON b.categori_id = c.id 
                WHERE b.id = ?";
        
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }
    
    public static function create($data)
    {
        $model = new Model();
        $pdo = $model->connect();
        
        $sql = "INSERT INTO books (title, author, year, qty, categori_id) 
                VALUES (?, ?, ?, ?, ?)";
        
        try {
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([
                $data['title'],
                $data['author'],
                $data['year'],
                $data['qty'],
                $data['category_id']
            ]);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }
    
    public static function update($id, $data)
    {
        $model = new Model();
        $pdo = $model->connect();
        
        $sql = "UPDATE books 
                SET title = ?, author = ?, year = ?, qty = ?, categori_id = ? 
                WHERE id = ?";
        
        try {
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([
                $data['title'],
                $data['author'],
                $data['year'],
                $data['qty'],
                $data['category_id'],
                $id
            ]);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }
    
    public static function delete($id)
    {
        $model = new Model();
        $pdo = $model->connect();
        
        $sql = "DELETE FROM books WHERE id = ?";
        
        try {
            $stmt = $pdo->prepare($sql);
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }
}