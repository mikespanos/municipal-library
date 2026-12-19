<?php

require_once "config/database.php";

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get form values
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "";
    $code = trim($_POST["code"] ?? "");

    // Registration codes
    $codes = [
        "member" => "MEMB2026",
        "librarian" => "LIBR2026"
    ];

    // Check the form
    if (
        strlen($username) < 3 ||
        strlen($username) > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 150 ||
        strlen($password) < 8 ||
        !array_key_exists($role, $codes)
    ) {
        $message = "Please check your details.";

    } elseif (!hash_equals($codes[$role], $code)) {

        $message = "Invalid registration code.";

    } else {

        // Find the correct role
        $role_id = $role === "member" ? 1 : 2;

        // Hash the password
        $hashed_password = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        try {

            // Save the user
            $sql = "INSERT INTO users
                    (username, email, password, role_id)
                    VALUES (?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $username,
                $email,
                $hashed_password,
                $role_id
            ]);

            $success = true;
            $message = "Registration successful!";

        } catch (PDOException $e) {

            if ($e->getCode() === "23000") {
                $message = "Username or email already exists.";
            } else {
                error_log($e->getMessage());
                $message = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Register - Municipal Library</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <h1>Municipal Library</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
    </nav>
</header>

<main>
    <section class="register">

        <h2>Create Account</h2>

        <?php if ($message !== ""): ?>
            <p role="status">
                <?php echo htmlspecialchars(
                    $message,
                    ENT_QUOTES,
                    "UTF-8"
                ); ?>
            </p>
        <?php endif; ?>

        <?php if ($success): ?>

            <a href="login.php" class="btn">
                Go to Login
            </a>

        <?php else: ?>

            <form method="POST" id="registerForm">

                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    required
                    minlength="3"
                    maxlength="100"
                >

                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    maxlength="150"
                >

                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    minlength="8"
                >

                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <option value="">Choose Role</option>
                    <option value="member">Member</option>
                    <option value="librarian">Librarian</option>
                </select>

                <label for="code">Registration Code</label>
                <input
                    type="text"
                    id="code"
                    name="code"
                    required
                >

                <button type="submit" class="btn">
                    Register
                </button>

            </form>

        <?php endif; ?>

    </section>
</main>
<script src="assets/js/validation.js"></script>

</body>
</html>