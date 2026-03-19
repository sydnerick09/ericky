<!DOCTYPE html>
<html>
<head>
<title>Join</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div style="padding:50px;text-align:center;">
    <h2>Create Account</h2>

    <form method="POST" action="backend/db.php">
        <input type="text" name="name" placeholder="Full Name" required><br><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" name="register">Register</button>
    </form>
</div>

</body>
</html>