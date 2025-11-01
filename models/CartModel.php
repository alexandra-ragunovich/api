<?php
class CartModel
{
    private $conn;
    private $table = "carts";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAll()
    {
        $stmt = $this->conn->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        try {
           
            if (!isset($data['session_id'], $data['product_id'], $data['quantity'])) {
                return false; 
            }

            $stmt = $this->conn->prepare(
                "INSERT INTO {$this->table} (session_id, product_id, quantity) VALUES (:session_id, :product_id, :quantity)"
            );

            $stmt->bindParam(":session_id", $data['session_id']);
            $stmt->bindParam(":product_id", $data['product_id']);
            $stmt->bindParam(":quantity", $data['quantity']);

            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return $this->conn->lastInsertId(); 
            }

            return false; 

        } catch (PDOException $e) {
           
            return false;
        }
    }


    public function update($id, $data)
    {
        $stmt = $this->conn->prepare(
            "UPDATE {$this->table} SET session_id = :session_id, product_id = :product_id, quantity = :quantity WHERE id = :id"
        );
        $stmt->bindParam(":session_id", $data['session_id']);
        $stmt->bindParam(":product_id", $data['product_id']);
        $stmt->bindParam(":quantity", $data['quantity']);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }


    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->rowCount() > 0; 
    }

} 
