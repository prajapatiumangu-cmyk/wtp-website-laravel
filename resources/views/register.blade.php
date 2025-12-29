<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Register — Online Bookstore</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body>
    <header class="site-header">
        <div class="container">
            <h1 class="logo">Online Bookstore</h1>
            <nav>
                <a href="/home">Home</a>
                <a href="/about">About</a>
                <a href="/service">Services</a>
                <a href="/contact">Contact</a>
                <a href="/login">Login</a>
                <a href="/register">Register</a>
            </nav>
        </div>
    </header>


    <main class="container">
        <section class="content narrow">
            <h2>Create an account</h2>
            <form action="/register_data" method="post" class="form">
                @csrf
                <label>
                    Full name<br>
                    <input type="text" name="name" placeholder="Your name" required>
                </label>
                <label>
                    Email<br>
                    <input type="email" name="email" placeholder="you@example.com" required>
                </label>
                <label>
                    Password<br>
                    <input type="password" name="password" placeholder="Choose a password" required>
                </label>
                <button type="submit">Register</button>
            </form>
            <p>Already have an account? <a href="login.html">Login</a>.</p>
        </section>
    </main>


    <footer class="site-footer">
        <div class="container">
            <p>&copy; 2025 Online Bookstore</p>
        </div>
    </footer>
</body>

</html>