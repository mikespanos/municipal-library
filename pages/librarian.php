<?php
require_once "../includes/auth.php";

checkRole(2);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Librarian Page</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
    <h1>Librarian Area</h1>
    <nav>
        <a href="../dashboard.php">Dashboard</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<main>
    <section>
        <h2>Manage Books</h2>
        <p>This feature will be added in Part 2.</p>

        <h2>Manage Reservations</h2>
        <p>This feature will be added in Part 2.</p>

        <h2>Manage Loans</h2>
        <p>This feature will be added in Part 2.</p>
    </section>
</main>

</body>
</html>