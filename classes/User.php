<?php

require_once "Database.php";

class User extends Database{

    public function register($request){
        // these are data coming from the from (views/sign-up.php)
        $first_name = $request['first_name'];
        $last_name = $request['last_name'];
        $username = $request['username'];
        //password hashing for security　- we cannout read thte passwords inside the database in plain text (password encryption)
        $password = password_hash($request['password'],PASSWORD_DEFAULT);

        //sql code(Instractuns on how to use the data)
        $sql = "INSERT INTO users(first_name, last_name, username, password) VALUES ('$first_name', '$last_name', '$username', '$password')";
        
        //conditional statement to check if the sql code works inside phpmyadmin
        if($this->conn->query($sql)){
            header("location: ../views/sign-in.php");
            exit();
        }else{
            die("Error: " . $this->conn->error);
        }
    }

    public function login($request){
        $username = $request['username'];
        // $password = password_hash($request['password'],PASSWORD_DEFAULT);
        $password = $request['password'];

        $sql = "SELECT * FROM `users` WHERE username = '$username'";

        if($result = $this->conn->query($sql)){
            if($result->num_rows == 1){
                $user = $result->fetch_assoc();
                if(password_verify($password, $user['password'])){
                    //---SESSIONS---
                    session_start();
                    $_SESSION['user_id'] = $user['id'];
                    // $_SESSION['username'] = $user['username'];
                    $_SESSION['full_name'] = $user['first_name'] . " " . $user['last_name'];

                    header("location: ../views/dashboard.php");
                    exit;
                }else{
                    die("Invalid Credentials");
                }

            }else{
                die("Invalid Credentials");
            }
        }else{
        die("Error: " . $this->conn->error);

        }

    }

    public function displayUsers(){
        $sql = "SELECT * FROM users";

        if($result = $this->conn->query($sql)){
            return $result;
        }else{
            die("Error: ". $this->conn->error);
        }
        
    }

    public function getUser($id){
        $sql = "SELECT * FROM users WHERE id = $id";

        if($result = $this->conn->query($sql)){
            return $result->fetch_assoc();
        }else{
            die('Error retrieving the user: ' . $this->conn->error);
        }
    }

    public function update($request, $files){
        $id  = $request['id'];
        $first_name = $request['first_name'];
        $last_name = $request['last_name'];
        $username = $request['username'];
        $photo = $files['photo']['name'];
        $tmp_photo = $files['photo']['tmp_name'];

        //What you can get from a file: 
            //name -- name of the file
            //tmp_name -- path of the file inside the temporary storage in your computer. Usually found in XAMPP/MAMP folder.
            //size -- size of the file in bytes
            //error -- the error code. 0 if there is no error.
        
            $sql = "UPDATE users SET first_name = '$first_name', last_name = '$last_name', username = '$username' WHERE id = $id";

            if($this->conn->query($sql)){
                #Update the session variables.
                session_start();
                $_SESSION['username'] = $username;
                $_SESSION['full_name'] = "$first_name $last_name";

                # If there is an uploded photo, save the filename to the db and save the file to images folder.
                if($photo){
                    $sql = "UPDATE users SET photo = '$photo' WHERE id = $id";
                    $destination = "../assets/images/$photo";

                    //Save the filename to the db
                    if($this->conn->query($sql)){

                        //Save the file to images folder
                        if(move_uploaded_file($tmp_photo,$destination)){
                            header('location: ../views/dashboard.php');
                            exit;

                        }else{
                            die('Error moving the photo.');
                        }
                        
                    }else{
                        die('Error uploading photo: ' . $this->conn->error);
                    }

                }
                header('location: ../views/dashboard.php');


            }else{
                die('Error updating the user: ' . $this->conn->error);
            }


        

    }

    public function delete($id){
        $sql = "DELETE FROM users WHERE id = $id";

        if($this->conn->query($sql)){
            session_start();
            if($_SESSION['user_id'] === $id){
                $this->logout();

            }else{
                header('location: ../views/dashboard.php');
                exit;
            }
        }else{
            die('Error deleting the account: ' . $this->conn->error);
        }
    }

    public function logout(){
        session_start();
        session_unset();
        session_destroy();

        header('location: ../views/sign-in.php');
        exit;
    }

    // public function editUser($request){
    //     session_start();
    //     // echo $_SESSION['user_id'];
    //     // echo $_SESSION['full_name'];

    //     $first_name = $request['first_name'];
    //     $last_name = $request['last_name'];
    //     $username = $request['username'];
    //     $id = $_SESSION['user_id'];

    //     $photo = $_FILES['photo']['name'];
    //     $photo_tmp = $_FILES['photo']['tmp_name'];

    //     $sql = "UPDATE `users` SET `first_name` = '$first_name', `last_name` = '$last_name',`username` = '$username',`photo` = '$photo'  WHERE id = $id";

    //     if($this->conn->query($sql)){
    //         //choose a location to save the phote
    //         $destination = "../assets/images/$photo";
    //         //move the photo
    //         move_uploaded_file($photo_tmp, $destination);

    //         header("location: ../views/dashboard.php");
    //         exit;
    //     }else{
    //         die("Error: " . $this->conn->error);
    //     }
        
    // }
}



?>