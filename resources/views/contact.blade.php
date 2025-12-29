<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Contact — Online Bookstore</title>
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
        <section class="content">
            <h2>Contact Us</h2>
            <p>If you have questions, fill the form below or email us at <em>support@onlinebookstore.example</em>.</p>


            <form action="/contact_data" method="post" class="form">
                @csrf
                <label>
                    Name<br>
                    <input type="text" name="name" placeholder="Your name" required>
                </label>
                <label>
                    Email<br>
                    <input type="email" name="email" placeholder="you@example.com" required>
                </label>
                <label>
                    Message<br>
                    <textarea name="message" rows="5" placeholder="Write your message here" required></textarea>
                </label>
                <button type="submit">Send Message</button>
            </form>
        </section>
    </main>


    <footer class="site-footer">
        <div class="container">
            <p>&copy; 2025 Online Bookstore</p>
        </div>
    </footer>
</body>

</html>