<?php
session_start();
include "db.php";

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username='$username'");

    if($result->num_rows > 0)
    {
        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password']))
        {
            $_SESSION['user'] = $username;
$_SESSION['role'] = $user['role'];

echo "Login Successful";
        }
        else
        {
            echo "Wrong Password";
        }
    }
    else
    {
        echo "User Not Found";
    }
}
?>

<h2>Login</h2>

<form method="POST">
    Username:
    <input type="text" name="username" required>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>

    <button type="submit" name="login">
        Login
    </button>
</form>