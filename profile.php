<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);

    echo "Username: $username <br>";
    echo "Email: $email <br>";
    echo "Password: $password <br>"; 
}
else{
    echo "Please submit the form using POST method"; 
}
?>
