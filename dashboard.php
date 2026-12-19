<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION["username"];
$role_id = $_SESSION["role_id"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Municipal Library</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>Municipal Library</h1>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main>
    <section class="register">

        <h2>Welcome, <?php echo htmlspecialchars($username, ENT_QUOTES, "UTF-8"); ?>!</h2>

        <?php if ($role_id == 1): ?>

            <h3>Member Dashboard</h3>

            <p><a href="pages/member.php">My Books and Reservations</a></p>

        <?php elseif ($role_id == 2): ?>

            <h3>Librarian Dashboard</h3>

            <p><a href="pages/librarian.php">Library Management</a></p>

        <?php else: ?>

            <p>Forbidden Action</p>

        <?php endif; ?>

    </section>
</main>

</body>
</html>