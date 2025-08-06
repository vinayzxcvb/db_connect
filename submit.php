<?php

include "db_name.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = htmlspecialchars($_POST['name'], ENT_QUOTES, "UTF-8");
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = htmlspecialchars($_POST['password']);
    $confirm_pass = htmlspecialchars($_POST['confirm_password']);
    $age = htmlspecialchars($_POST['age']);
    $gender=htmlspecialchars($_POST['gender']);

if(empty($name) || empty($email) || empty($email)|| empty($email)|| empty($email) || empty($email)){
echo "please fill";
}elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    echo "Invalid email";
}elseif ($password != $confirm_pass) {
    echo "Passwords do not match";
}else{
    $sql = "INSERT INTO user_details(name, email,password,confirm_password,age,gender) VALUES (?,?,?,?,?,?) ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssis", $name, $email,$password,$confirm_pass,$age,$gender);

    if($stmt->execute()){
        echo "Date submitted success";
    }else{

        echo "Error: ". $conn->error;
    }
    $stmt->close();
}
}
$conn->close();
?>