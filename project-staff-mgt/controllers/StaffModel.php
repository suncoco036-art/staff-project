<?php
include("../config/database.php");
class StaffModel
{
    private $db;
    //Create a constructor for auto run connection when call this class
    public function __construct($con)
    {
        $this->db = $con;
    }
    //Create a method for insert data into Staff
    public function insertStaff($fname, $lname, $gender, $dob, $current_address, $photo, $date_insert){
        $stmt = $this->db->prepare("INSERT INTO staffs(firstname,lastname,gender,dob,current_address,photo,date_create) VALUES(:fn, :ln, :gd, :dob, :ca, :pt, :dc)");
       $stmt->bindParam(':fn', $fname); 
       $stmt->bindParam(':ln', $lname); 
       $stmt->bindParam(':gd', $gender); 
       $stmt->bindParam(':dob', $dob); 
       $stmt->bindParam(':ca', $current_address); 
       $stmt->bindParam(':pt', $photo); 
       $stmt->bindParam(':dc', $date_insert); 
       $stmt->execute();
    }
    //Create a method for select all satffs from database
    public function selectAllStaff(){
        $stmt= $this->db->prepare("SELECT * FROM staffs");
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $rows;
    }
    //Create a method for select a satff from database by ID
    public function selectStaffById($id){
        $stmt= $this->db->prepare("SELECT * FROM staffs WHERE id = :i");
        $stmt->bindParam(':i', $id);
        $stmt->execute();
        $rows = $stmt->fetch(PDO::FETCH_ASSOC);
        return $rows;
    }
    //Create a method for update staff info
    public function updateStaff($id, $fname, $lname, $gender, $dob, $update_address, $photo){
        $stmt=$this->db->prepare("UPDATE staffs SET firstname = :fn, lastname = :ln, gender = :gd, dob = :db, current_address = :ca, photo = :pt WHERE id = :id");
        $stmt->bindParam(':fn', $fname);
        $stmt->bindParam(':ln', $lname);
        $stmt->bindParam(':gd', $gender);
        $stmt->bindParam(':db', $dob);
        $stmt->bindParam(':ca', $update_address);
        $stmt->bindParam(':pt', $photo);
        $stmt->bindParam(':id', $id);
        $row = $stmt->execute();
        return $row;
    }
    //Create a method for delete staff from database
    public function deleteStaff($id){
        $stmt = $this->db->prepare("DELETE FROM staffs WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $result = $stmt->execute();
        return $result;
    }
}
