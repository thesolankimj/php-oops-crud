<?php
require_once __DIR__ . '/../config/Database.php';

class User {
    private $conn;


    //assign db class and object
    public function __construct() {
        $db = new Database();
        $this->conn = $db->conn;
    }

    //add a new function
    public function create($name, $email) {
        $make = $this->conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
        $make->bind_param("ss", $name, $email);
        return $make->execute();
    }

    //read all function
    public function read() {
        $result = $this->conn->query("SELECT * FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }


    //read one function
    public function readOne($id) {
        $read = $this->conn->prepare("SELECT * FROM users WHERE id=? LIMIT 1");
        $read->bind_param("i", $id);
        $read->execute();
        return $read->get_result()->fetch_assoc();
    }


//modifi function
    public function update($id, $name, $email) {
        $change = $this->conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
        $change->bind_param("ssi", $name, $email, $id);
        return $change->execute();
    }

    //delete 
    public function delete($id) {
        $trash = $this->conn->prepare("DELETE FROM users WHERE id=?");
        $trash->bind_param("i", $id);
        return $trash->execute();
    }
}
