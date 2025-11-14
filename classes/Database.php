<?php
class Database{
    private $host = "localhost";
    private $db_name = "the_company";
    private $username = "root";
    private $password = "root";

    protected $conn;

    //__construct is automatically callingzz
    public function __construct(){
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);

        if($this->conn->connect_error){
            die("Connection failed: " . $this->conn->connect_error);
        }else{
            return $this->conn;
        }
    }
}







?>