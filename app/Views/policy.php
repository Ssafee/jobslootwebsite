<?= $this->extend('site_layout') ?>
<?= $this->section('content') ?>
<main id="main" class="wrap policy-page">
    <a class="back-link" href="/">JobsLoot home</a>
    <h1><?= esc(\Config\Website::POLICIES[$activePage]) ?></h1>
    <?= view('policies/' . $activePage) ?>
</main>
<?= $this->endSection() ?>
