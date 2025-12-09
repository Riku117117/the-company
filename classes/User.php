<?php

require_once "Database.php";

class User extends Database {
    // insert,upgrade,delete,select from users table here

    public function store($request){//$request = $_POST
    $first_name = $request['first_name'];
    $last_name = $request ['last_name'];
    $username = $request ['username'];
    $password = password_hash($request['password'],PASSWORD_DEFAULT);
    $sql = "INSERT INTO users(first_name,last_name,username,password)
            values('$first_name','$last_name','$username','$password')";

    if($this->conn->query($sql)){
        header("location:../views");//go to index or login page
        exit;
    }else{
        die ("Unable to insert user;".$this->conn->error);
    }
    }
    public function login ($request){
        $username = $request['username'];
        $password = $request['password'];

        $sql = "SELECT *FROM users WHERE username = '$username'";
        
        $result = $this-> conn-> query ($sql);
        if($result->num_rows ==1){//if the results has one row; user is
                $user = $result-> fetch_assoc(); //get the 1 row as array
                if(password_verify($password,$user['password'])){
                    // password is correct, so login
                    session_start();
                    $_SESSION['user_id']= $user['id'];
                    $_SESSION['username']= $user['username'];
                    $_SESSION['full_name']= $user['first_name']."".$user['last_name'];

                    header("location:../views/dashboard.php");
                    exit;
                }else{
                    die("Password is incorrect.");
                }
            }else{
                die("User not found");

            }
        }

        // logout

        public function logout(){
            session_start();
            session_unset();
            session_destroy();
            header("location: ../views");
            exit;
        }

        // get list of all users
        public function all (){
            $sql = "SELECT * FROM users";

            if($result = $this-> conn->query($sql)){
                return $result;
            }else{
                die("Error retrieving all users:" .$this->conn->error);
            }
        }

        // GET 1 user
        public function findUser($user_id){
            $sql = "SELECT *FROM users WHERE id = $user_id";

            if($result = $this->conn->query($sql)){
                return $result -> fetch_assoc();
                }else{
                    die("Error finding user: ".$this-> conn->error);
                }
            }
            // update user
            public function update($id,$request){
                $first_name = $request['first_name'];
                $last_name = $request['last_name'];
                $username = $request['username'];
                

$sql = "UPDATE users SET  first_name = '$first_name',
                          last_name = '$last_name',
                          username = '$username'
                                          WHERE id = $id";
            if($this->conn->query($sql)){
                // successful update;check
                session_start();
                if($_SESSION['user_id'] == $id){
                    $_SESSION['username'] = $username;
                    $_SESSION['full_name'] = "$first_name $last_name";}
                    // after updating go to dashboard
                header("location:../views/dashboard.php");
                exit;
                }else{
                    die("Error updating user: ".$this->conn->error);
                }

            }
    // delete user
    public function delete($id){
        $sql = "DELETE FROM users WHERE id = $id";

        if ($this->conn->query($sql)){
            header("location:../views/dashboard.php");
            exit;
        }else{
            die("Error deleting user:".$this->conn->error);
        }
    }
}