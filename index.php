<?php
require_once "config.php";
$stmt = $pdo->query("SELECT * FROM kontakty ORDER BY created_at DESC");
$zpravy = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Školní web</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <div class="container nav">
        <div class="logo">Moje škola</div>
        <nav>
            <a href="#home">Domů</a>
            <a href="#about">O škole</a>
            <a href="#contact">Kontakt</a>
        </nav>
    </div>
</header>

<section class="hero" id="home">
    <div class="container hero-inner">
        <div>
            <h1>Moderní školní web</h1>
            <p>Jednoduchá ukázka responzivní stránky s frontendem a backend formulářem.</p>
            <a href="#contact" class="btn">Napište nám</a>
        </div>
    </div>
</section>

<section class="section" id="about">
    <div class="container cards">
        <div class="card">
            <h2>Studium</h2>
            <p>Nabízíme moderní výuku, praxi a odborné zaměření pro studenty.</p>
        </div>
        <div class="card">
            <h2>Technologie</h2>
            <p>Ve výuce využíváme počítače, síťové technologie a vývoj webových aplikací.</p>
        </div>
        <div class="card">
            <h2>Praxe</h2>
            <p>Studenti si osvojují znalosti při praktických úkolech a projektech.</p>
        </div>
    </div>
</section>

<section class="section gray" id="contact">
    <div class="container contact-grid">
        <form action="save.php" method="POST" class="card" id="contactForm">
            <h2>Kontaktní formulář</h2>

            <label>Jméno</label>
            <input type="text" name="jmeno" id="jmeno" required>

            <label>Email</label>
            <input type="email" name="email" id="email" required>

            <label>Zpráva</label>
            <textarea name="zprava" id="zprava" rows="5" required></textarea>

            <button type="submit" class="btn">Odeslat</button>
        </form>

        <div class="card">
            <h2>Přijaté zprávy</h2>
            <?php foreach ($zpravy as $z): ?>
                <div class="message">
                    <h3><?php echo htmlspecialchars($z["jmeno"]); ?></h3>
                    <p><?php echo htmlspecialchars($z["email"]); ?></p>
                    <p><?php echo nl2br(htmlspecialchars($z["zprava"])); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <p>&copy; 2026 Moje škola</p>
    </div>
</footer>

<script src="script.js"></script>
</body>
</html>