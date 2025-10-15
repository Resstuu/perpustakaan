<?php
require_once "Model.php";

class Category extends Model
{
    public static function getAll()
    {
        $model = new Model();
        $pdo = $model->connect();
        
        try {
            $data = $pdo->query("SELECT * FROM categories")->fetchAll();
            return $data;
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }
}