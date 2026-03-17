<?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        // echo "<pre>";var_dump($_SERVER);
        $correctUsername = "admin";
        $correctPassword = sha1("Test1234");
        

        if(!isset($_POST['username'])){
            echo "Username not setted";
            exit();
        }

        if(empty($_POST['username'])){
            echo "Username is empty";
            exit();
        }

         if(!isset($_POST['password'])){
            echo "Password not setted";
            exit();
        }

        if(empty($_POST['password'])){
            echo "Password is empty";
            exit();
        }

        $username = strip_tags($_POST["username"]);
        $password = sha1($_POST["password"]);

        if($username == $correctUsername && $password == $correctPassword){
            echo "Succesfully logged in!";
        } else echo "Wrong credentials! Please try again.";
    }
?>