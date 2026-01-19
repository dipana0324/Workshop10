<?php
require 'session.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Welcome</h2>

<p>Email:
    <?php echo htmlspecialchars($_SESSION['email']); ?>
</p>

<form method="post">
    <button name="logout">Logout</button>
</form>

</body>
</html>
