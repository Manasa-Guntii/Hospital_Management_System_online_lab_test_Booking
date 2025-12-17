<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Hospital Management System</title>
    <link rel="stylesheet" href="stylees.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>Login</h2>
            <form action="login_process.php" method="POST">
                <div class="textbox">
                    <input type="text" name="name" placeholder="Enter Username" required>
                </div>
                <div class="textbox">
                    <input type="password" name="password" placeholder="Enter Password" required>
                </div>
                <input type="submit" value="Login">
            </form>
        </div>
    </div>
</body>
</html>

