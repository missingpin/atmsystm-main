<?php
require_once './database/config.php';
$is_validate = false;
$database = new Database();
$connection = $database -> GetConnection(); //Getting the "GetConnection" from index.php
    if($_SERVER["REQUEST_METHOD"] === "POST"){
    $checkifExist = sprintf("SELECT * FROM useraccounts WHERE email = '%s'", $connection->real_escape_string($_POST['email'])); //Checks if the account exists in the database
    $result = $connection->query($checkifExist); //Gets the result from "checkifExist"
    $userAccount = $result->fetch_assoc();
        if($userAccount){
            if(password_verify($_POST['password'], $userAccount['password'])){
                session_start();
                session_regenerate_id();
                $_SESSION['user_email'] = $userAccount['email'];
                header("Location: ./dashboard");
                exit;
            }
        }
        $is_validate = true;
    }
?>