<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IVS | Identity Verification System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
</head>

<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="auth-logo" style="margin-bottom: 0;">SCHOOL.ACCESS</a>
            <div>
                <a href="login.php"
                    style="text-decoration: none; color: var(--primary); font-weight: 700; margin-right: 20px;">LOGIN</a>
                <a href="register.php" class="btn btn-primary" style="padding: 10px 20px;">GET STARTED</a>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="hero-box">
            <h1>SCHOOL <br> ACCESS CONTROL</h1>
            <p>Secure identity verification for Students, Teachers, and Staff. Ensuring a safe learning environment.</p>
            <div style="display: flex; gap: 20px; justify-content: center;">
                <a href="register.php" class="btn btn-white">REGISTER NOW</a>
                <a href="login.php" class="btn btn-outline-white">LOGIN</a>
            </div>
        </div>
    </header>

    <section style="background: white; padding: 100px 20px; text-align: center;">
        <div
            style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px;">
            <div>
                <h3 style="font-weight: 900; color: var(--primary); margin-bottom: 15px;">CAMPUS SECURITY</h3>
                <p style="color: var(--text-light);">Verified access control for all campus facilities and resources.
                </p>
            </div>
            <div>
                <h3 style="font-weight: 900; color: var(--primary); margin-bottom: 15px;">ROLE BASED ACCESS</h3>
                <p style="color: var(--text-light);">Tailored permissions for Students, Faculty, and Admin staff.</p>
            </div>
            <div>
                <h3 style="font-weight: 900; color: var(--primary); margin-bottom: 15px;">DIGITAL ID</h3>
                <p style="color: var(--text-light);">Next-generation digital identification for the modern campus.</p>
            </div>
        </div>
    </section>

    <footer
        style="padding: 40px; text-align: center; border-top: 1px solid var(--border); background: var(--bg-light);">
        <p style="font-weight: 700; font-size: 0.8rem; letter-spacing: 2px; color: var(--text-light);">© 2026 IDENTITY
            VERIFICATION SYSTEM</p>
    </footer>
</body>

</html>