<?php

require_once 'config/Database.php';

class Proposal {
    private $conn;
    private $table_name = "proposals";

    public $id;
    public $freelancer_id;
    public $category_id;
    public $subcategory_id;
    public $title;
    public $description;
    public $price;
    public $delivery_time;
    public $status;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . "
                  SET freelancer_id=:freelancer_id, category_id=:category_id, subcategory_id=:subcategory_id,
                      title=:title, description=:description, price=:price, delivery_time=:delivery_time, status=:status";

        $stmt = $this->conn->prepare($query);

        $this->freelancer_id = htmlspecialchars(strip_tags($this->freelancer_id));
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));
        $this->subcategory_id = htmlspecialchars(strip_tags($this->subcategory_id));
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->delivery_time = htmlspecialchars(strip_tags($this->delivery_time));
        $this->status = htmlspecialchars(strip_tags($this->status));

        $stmt->bindParam(":freelancer_id", $this->freelancer_id);
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":subcategory_id", $this->subcategory_id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":delivery_time", $this->delivery_time);
        $stmt->bindParam(":status", $this->status);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function getAll() {
        $query = "SELECT p.*, u.first_name, u.last_name, u.username, c.name as category_name, s.name as subcategory_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN users u ON p.freelancer_id = u.id
                  LEFT JOIN categories c ON p.category_id = c.id
                  LEFT JOIN subcategories s ON p.subcategory_id = s.id
                  WHERE p.status = 'active'
                  ORDER BY p.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT p.*, u.first_name, u.last_name, u.username, c.name as category_name, s.name as subcategory_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN users u ON p.freelancer_id = u.id
                  LEFT JOIN categories c ON p.category_id = c.id
                  LEFT JOIN subcategories s ON p.subcategory_id = s.id
                  WHERE p.id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->freelancer_id = $row['freelancer_id'];
            $this->category_id = $row['category_id'];
            $this->subcategory_id = $row['subcategory_id'];
            $this->title = $row['title'];
            $this->description = $row['description'];
            $this->price = $row['price'];
            $this->delivery_time = $row['delivery_time'];
            $this->status = $row['status'];
            $this->created_at = $row['created_at'];
            return $row;
        }
        return false;
    }

    public function getByFreelancerId($freelancer_id) {
        $query = "SELECT p.*, c.name as category_name, s.name as subcategory_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN categories c ON p.category_id = c.id
                  LEFT JOIN subcategories s ON p.subcategory_id = s.id
                  WHERE p.freelancer_id = :freelancer_id
                  ORDER BY p.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":freelancer_id", $freelancer_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByCategoryId($category_id) {
        $query = "SELECT p.*, u.first_name, u.last_name, u.username, c.name as category_name, s.name as subcategory_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN users u ON p.freelancer_id = u.id
                  LEFT JOIN categories c ON p.category_id = c.id
                  LEFT JOIN subcategories s ON p.subcategory_id = s.id
                  WHERE p.category_id = :category_id AND p.status = 'active'
                  ORDER BY p.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":category_id", $category_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBySubcategoryId($subcategory_id) {
        $query = "SELECT p.*, u.first_name, u.last_name, u.username, c.name as category_name, s.name as subcategory_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN users u ON p.freelancer_id = u.id
                  LEFT JOIN categories c ON p.category_id = c.id
                  LEFT JOIN subcategories s ON p.subcategory_id = s.id
                  WHERE p.subcategory_id = :subcategory_id AND p.status = 'active'
                  ORDER BY p.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":subcategory_id", $subcategory_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
