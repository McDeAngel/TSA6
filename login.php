<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$user'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($pass, $row['password'])) {
            $_SESSION['userid'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            header("location: home.php");
            exit();
        } else {
            $error = "Invalid username or password";
        }
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login - Welcome Back</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.container {
    background: linear-gradient(135deg, #ffffff 0%, #f0f4ff 100%);
    padding: 50px 40px;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 86, 179, 0.3);
    width: 100%;
    max-width: 450px;
    border-top: 6px solid #0056b3;
}

h2 {
    color: #0056b3;
    text-align: center;
    margin-bottom: 35px;
    font-size: 32px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.form-group {
    margin-bottom: 25px;
}

label {
    display: block;
    color: #003d80;
    font-weight: 600;
    margin-bottom: 10px;
    font-size: 15px;
}

input[type="text"],
input[type="password"] {
    width: 100%;
    padding: 15px 18px;
    border: 2px solid #b3d1ff;
    border-radius: 10px;
    font-size: 16px;
    transition: all 0.3s ease;
    background: #f8fbff;
}

input[type="text"]:focus,
input[type="password"]:focus {
    border-color: #007bff;
    outline: none;
    box-shadow: 0 0 10px rgba(0, 123, 255, 0.2);
    background: #ffffff;
}

input[type="submit"] {
    width: 100%;
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
    padding: 16px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-size: 18px;
    font-weight: 700;
    margin-top: 15px;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
}

input[type="submit"]:hover {
    background: linear-gradient(135deg, #0056b3 0%, #003d80 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 86, 179, 0.4);
}

.error {
    background: #fff3f3;
    color: #d32f2f;
    border: 2px solid #ffcdd2;
    padding: 15px;
    margin-bottom: 25px;
    border-radius: 8px;
    text-align: center;
    font-weight: 600;
}

.nav-link {
    text-align: center;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 2px solid #e3f2fd;
    color: #003d80;
    font-size: 15px;
}

.nav-link a {
    color: #007bff;
    text-decoration: none;
    font-weight: 700;
    margin-left: 8px;
    transition: all 0.3s ease;
}

.nav-link a:hover {
    color: #0056b3;
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="container">
    <h2>Log In Form</h2>
    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
    <form method="POST" action="">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <input type="submit" value="Login">
    </form>
    <div class="nav-link">
        Don't have an account?<a href="register.php">Register Here</a>
    </div>
</div>
</body>
</html>