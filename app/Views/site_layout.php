<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#143a36">
    <title><?= esc($title) ?></title>
    <meta name="description" content="<?= esc($description, 'attr') ?>">
    <link rel="icon" href="/favicon.ico" type="image/x-icon" sizes="16x16 24x24 32x32 48x48 64x64">
    <link rel="stylesheet" href="/assets/landing.css">
</head>
<body id="top">
<a class="skip" href="#main">Skip to content</a>
<header class="wrap mast">
    <a class="brand" href="/" aria-label="JobsLoot home"><img src="/assets/jobsloot.png" alt="">JobsLoot</a>
    <nav aria-label="Main navigation">
        <a href="/#guide">How it works</a>
        <a href="/#community">Community</a>
        <a class="contact-link" href="/#get-jobsloot">Get JobsLoot</a>
    </nav>
</header>
<?= $this->renderSection('content') ?>
<footer class="wrap site-footer">
    <a class="brand" href="/" aria-label="JobsLoot home"><img src="/assets/jobsloot.png" alt="">JobsLoot</a>
    <nav aria-label="Policies and support">
        <?php foreach (\Config\Website::POLICIES as $slug => $label): ?>
            <a href="/<?= esc($slug) ?>/"<?= ($activePage ?? '') === $slug ? ' aria-current="page"' : '' ?>><?= esc($label) ?></a>
        <?php endforeach ?>
        <a href="mailto:support@jobsloot.com">Contact support</a>
    </nav>
    <p class="credit">Developed by <a href="https://360applications.com/" rel="noopener noreferrer">360 Applications</a></p>
</footer>
</body>
</html>
