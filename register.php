<?php
include 'db.php';
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = $_POST['fname'];
    $mname = $_POST['mname'];
    $lname = $_POST['lname'];
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $cpass = $_POST['cpassword'];
    $bday = $_POST['birthday'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];

    if ($pass !== $cpass) {
        $message = "password and confirm password are not the same";
    } else {
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (firstname, middlename, lastname, username, password, birthday, email, contact) 
                VALUES ('$fname', '$mname', '$lname', '$user', '$hashed', '$bday', '$email', '$contact')";
        
        if ($conn->query($sql) === TRUE) {
            $message = "Registration successful. Please login.";
        } else {
            $message = "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Registration - My Personal Information</title>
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
    max-width: 550px;
    border-top: 6px solid #0056b3;
}

h2 {
    color: #0056b3;
    text-align: center;
    margin-bottom: 30px;
    font-size: 32px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
}

.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    color: #003d80;
    font-weight: 600;
    margin-bottom: 8px;
    font-size: 14px;
}

input[type="text"],
input[type="password"],
input[type="email"],
input[type="date"] {
    width: 100%;
    padding: 14px 16px;
    border: 2px solid #b3d1ff;
    border-radius: 10px;
    font-size: 15px;
    transition: all 0.3s ease;
    background: #f8fbff;
}

input[type="text"]:focus,
input[type="password"]:focus,
input[type="email"]:focus,
input[type="date"]:focus {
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
    margin-top: 20px;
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

.message {
    text-align: center;
    padding: 15px;
    margin-bottom: 25px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
}

.error {
    background: #fff3f3;
    color: #d32f2f;
    border: 2px solid #ffcdd2;
}

.success {
    background: #e8f5e9;
    color: #2e7d32;
    border: 2px solid #c8e6c9;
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
    <h2>My Personal Information</h2>
    <?php if ($message != "") echo "<div class='message " . (strpos($message, 'successful') !== false ? 'success' : 'error') . "'>$message</div>"; ?>
    <form method="POST" action="">
        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="fname" required>
        </div>
        <div class="form-group">
            <label>Middle Name</label>
            <input type="text" name="mname">
        </div>
        <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="lname" required>
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="cpassword" required>
        </div>
        <div class="form-group">
            <label>Birthday</label>
            <input type="date" name="birthday" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Contact Number</label>
            <input type="text" name="contact" required>
        </div>
        <input type="submit" value="Submit">
    </form>
    <div class="nav-link">
        Already have an account?<a href="login.php">Login Here</a>
    </div>
</div>
</body>
</html>