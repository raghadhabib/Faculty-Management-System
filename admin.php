<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .welcome { color: #2c3e50; }
        .menu { margin-top: 20px; }
        .menu a { display: inline-block; margin-right: 10px; padding: 8px 15px; 
                  background: #3498db; color: white; text-decoration: none; border-radius: 4px; }
        .menu a:hover { background: #2980b9; }
    </style>
</head>
<body>
    <h1 class="welcome">Welcome Admin, <?php echo $_SESSION['username']; ?>!</h1>

    <div class="menu">
        <a href="manage_users.php">Manage Users</a>
        <a href="view_requests.php">View Leave Requests</a>
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>