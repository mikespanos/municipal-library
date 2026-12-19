<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Municipal Library</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>
<body>

    <!-- Header -->
    <header>
        <h1>Municipal Library</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="#about">About</a>
            <a href="#location">Location</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </nav>
    </header>

    <!-- Main content -->
    <main>

        <section class="hero">
            <h2>Welcome to our Library</h2>

            <p>
                A place where everyone can read,
                learn and discover new books.
            </p>

            <a href="register.php" class="btn">Become a Member</a>
        </section>

        <!-- Library information -->
        <section id="about">
            <img src="assets/images/library.jpg"
     alt="Library interior"
     class="library-image">
            <h2>About Our Library</h2>

            <p>
                Our municipal library provides access to books
                and educational resources.

                Members can search for books, make reservations
                and manage their borrowed books.
            </p>
        </section>

        <!-- Library location -->
        <section id="location">
            <h2>Find Us</h2>

            <p>Example location in Athens, Greece.</p>

            <div id="map"></div>
        </section>

    </main>

    <footer>
        <p>Municipal Library 2026</p>
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="assets/js/script.js"></script>

</body>
</html>