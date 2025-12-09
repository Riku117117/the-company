<?php


class Database{
    private $server = "localhost";
    private $user = "root";
    private $password = "";//if you are using Mammp, password = "root"
    private $database = "the_company";
    protected $conn;


    public function __construct(){
        $this -> conn = new mysqli ($this-> server, $this->user, $this-> password,$this-> database);

        if($this->conn->connect_error){
            die ("Unable to connect to database:". $this->conn->connect_error);
        }

    }
}