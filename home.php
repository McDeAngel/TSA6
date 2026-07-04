<?php
include 'db.php';
session_start();

if (!isset($_SESSION['userid'])) {
    header("location: login.php");
    exit();
}

$userid = $_SESSION['userid'];
$sql = "SELECT * FROM users WHERE id=$userid";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

$message = "";
$msgType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current_pass = $_POST['current_password'];
    $new_pass = $_POST['new_password'];
    $re_new_pass = $_POST['re_new_password'];

    if (!password_verify($current_pass, $user['password'])) {
        $message = "Current password is not the same with the old password";
        $msgType = "error";
    } elseif ($new_pass !== $re_new_pass) {
        $message = "New password and Re Enter new password should be the same.";
        $msgType = "error";
    } else {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $update = "UPDATE users SET password='$hashed' WHERE id=$userid";
        if ($conn->query($update) === TRUE) {
            $message = "Password updated successfully.";
            $msgType = "success";
            $user['password'] = $hashed; 
        } else {
            $message = "Error updating record: " . $conn->error;
            $msgType = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>User Information</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}
.main-container {
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 650px;
    padding: 40px;
}
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 2px solid #e3f2fd;
}
.header h1 {
    color: #0056b3;
    font-size: 28px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-align: center;
    flex-grow: 1;
}
.logout-btn {
    color: #007bff;
    text-decoration: none;
    font-weight: 700;
    font-size: 14px;
    padding: 8px 16px;
    border: 2px solid #007bff;
    border-radius: 8px;
    transition: all 0.3s ease;
    background: transparent;
    white-space: nowrap;
}
.logout-btn:hover {
    background: #007bff;
    color: white;
}
.user-info-box {
    background: #eef4ff;
    border-left: 5px solid #0056b3;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 30px;
}
.user-info-box p {
    margin: 10px 0;
    color: #003366;
    font-size: 15px;
    font-weight: 500;
}
.user-info-box strong {
    color: #0056b3;
    font-weight: 700;
}
.contact-title {
    margin-top: 20px;
    margin-bottom: 10px;
    color: #0056b3;
    font-size: 18px;
    font-weight: 700;
    border-bottom: 1px solid #b3d1ff;
    padding-bottom: 5px;
}
.reset-box {
    border: 1px solid #d0e1ff;
    border-radius: 15px;
    padding: 30px;
    background: #f8fbff;
}
.reset-box h3 {
    color: #0056b3;
    font-size: 20px;
    font-weight: 800;
    margin-bottom: 25px;
    text-transform: uppercase;
}
.form-group {
    margin-bottom: 20px;
}
.form-group label {
    display: block;
    color: #003366;
    font-weight: 600;
    margin-bottom: 8px;
    font-size: 14px;
}
.form-group input {
    width: 100%;
    padding: 14px;
    border: 1px solid #b3d1ff;
    border-radius: 8px;
    font-size: 15px;
    transition: all 0.3s ease;
    background: #ffffff;
}
.form-group input:focus {
    border-color: #007bff;
    outline: none;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
}
.submit-btn {
    width: 100%;
    background: linear-gradient(90deg, #007bff 0%, #0056b3 100%);
    color: white;
    padding: 16px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 700;
    margin-top: 10px;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
}
.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 86, 179, 0.4);
}
.message {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    text-align: center;
    font-weight: 600;
    font-size: 14px;
}
.error-msg {
    background: #fff3f3;
    color: #d32f2f;
    border: 1px solid #ffcdd2;
}
.success-msg {
    background: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #c8e6c9;
}
</style>
</head>
<body>
<div class="main-container">
    <div class="header">
        <h1>User Information Form</h1>
        <a href="logout.php" class="logout-btn">Log out</a>
    </div>

    <div class="user-info-box">
        <p><strong>Welcome</strong> <?php echo $user['firstname'] . " " . $user['middlename'] . " " . $user['lastname']; ?></p>
        <p><strong>Birthday:</strong> <?php echo $user['birthday']; ?></p>
        <h3 class="contact-title">Contact Details</h3>
        <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
        <p><strong>Contact:</strong> <?php echo $user['contact']; ?></p>
    </div>

    <div class="reset-box">
        <h3>Reset Password</h3>
        <?php 
        if ($message != "") {
            $class = ($msgType == 'success') ? 'success-msg' : 'error-msg';
            echo "<div class='message $class'>$message</div>";
        }
        ?>
        <form method="POST" action="">
            <div class="form-group">
                <label>Enter Current Password:</label>
                <input type="password" name="current_password" required>
            </div>
            <div class="form-group">
                <label>Enter New Password:</label>
                <input type="password" name="new_password" required>
            </div>
            <div class="form-group">
                <label>Re Enter New Password:</label>
                <input type="password" name="re_new_password" required>
            </div>
            <button type="submit" class="submit-btn">Reset Password</button>
        </form>
    </div>
</div>
</body>
</html>