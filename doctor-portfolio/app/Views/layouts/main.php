<?php
/** @var string $title */
/** @var string $metaDescription */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($title ?? 'Dr. Jane Doe, MD') ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDescription ?? 'General Medicine physician providing compassionate, evidence-based care.') ?>" />
    <link rel="stylesheet" href="/assets/css/style.css" />
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="brand">
                <a href="/">Dr. Jane Doe, MD</a>
                <span class="tagline">General Medicine</span>
            </div>
            <nav class="nav">
                <a href="/">Home</a>
                <a href="/about">About</a>
                <a href="/services">Services</a>
                <a href="/contact">Contact</a>
            </nav>
        </div>
    </header>
    <main class="container">
        <?php echo $content ?? ''; ?>
    </main>
    <footer class="site-footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Dr. Jane Doe, MD — General Medicine</p>
        </div>
    </footer>
</body>
</html>