<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Savora</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; color: #1f2937; }
        header { background: #111827; color: white; padding: 16px 8%; }
        nav { display: flex; justify-content: space-between; align-items: center; }
        nav a { color: white; text-decoration: none; }
        .links a { margin-left: 20px; }
        .hero { text-align: center; padding: 96px 20px; background: #f3f4f6; }
        .hero h1 { margin: 0 0 16px; font-size: 48px; }
        .hero p { margin: 0 auto 28px; max-width: 600px; color: #4b5563; }
        .button { display: inline-block; padding: 12px 20px; background: #2563eb; color: white; text-decoration: none; border-radius: 6px; }
        footer { text-align: center; padding: 24px; color: #6b7280; }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="{{ url('/') }}"><strong>Savora</strong></a>
            <div class="links">
                <a href="{{ url('/') }}">Home</a>
                <a href="#about">About</a>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h1>Welcome to Savora</h1>
            <p>A simple place to get started. Discover what Savora has to offer and explore our website.</p>
            <a class="button" href="#about">Learn More</a>
        </section>
        <section id="about" style="padding: 64px 20px; text-align: center;">
            <h2>About Us</h2>
            <p>Simple, useful, and built with you in mind.</p>
        </section>
    </main>

    <footer>&copy; {{ date('Y') }} Savora</footer>
</body>
</html>
