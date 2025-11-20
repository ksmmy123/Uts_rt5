<?php
class User {
    private $db;

    public function __construct($db) {
        $this->db = $db->connect();
    }

    public function login($username, $password) {
        $sql = "SELECT * FROM user WHERE username=? AND password=?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
