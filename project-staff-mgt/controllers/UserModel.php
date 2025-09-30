<?php
include("../config/database.php");
    class UserModel{
        private $db;
        //Create a constructor for auto run connection when call this class
        public function __construct($con){
            $this->db = $con;
        }
        //Create a method to select user from database to compare with login form data
        function selectUser($user){
            $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :u");
            $stmt->bindParam(':u', $user);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: false;
            return $rows;
        }

    }
?>