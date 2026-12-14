<?php
$website = config(\Config\Website::class);
$platforms = [
    ['Web app', $website->webUrl, 'Open web app', 'Request web access', 'Use JobsLoot in your browser.'],
    ['Android', $website->androidUrl, 'Get it on Google Play', 'Request Android access', 'Find and manage work on your Android phone.'],
    ['iOS', $website->iosUrl, 'Get it on the App Store', 'Request iOS access', 'Take JobsLoot with you on your iPhone.'],
];
?>
<section class="platform-section" id="get-jobsloot" aria-labelledby="get-title">
    <div class="wrap">
        <h2 id="get-title">Get JobsLoot</h2>
        <div class="platforms">
            <?php foreach ($platforms as [$name, $url, $open, $request, $detail]): ?>
                <article>
                    <h3><?= esc($name) ?></h3>
                    <p><?= esc($detail) ?></p>
                    <a class="button" href="<?= esc($url ?: 'mailto:support@jobsloot.com?subject=' . rawurlencode('JobsLoot ' . $name . ' access request'), 'attr') ?>"><?= esc($url ? $open : $request) ?></a>
                    <?php if (! $url): ?><small>Opens an email to JobsLoot support.</small><?php endif ?>
                </article>
            <?php endforeach ?>
        </div>
    </div>
</section>
