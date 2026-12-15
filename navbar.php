<?php

declare(strict_types=1);

$navLinks = [
    'dashboard' => ['index.php', 'bi-house', 'nav.dashboard'],
    'items'     => ['items.php', 'bi-list-ul', 'nav.items'],
    'events'    => ['events.php', 'bi-calendar-event', 'nav.events'],
    'report'    => ['report.php', 'bi-bar-chart-line', 'nav.report'],
    'budget'    => ['budget.php', 'bi-piggy-bank', 'nav.budget'],
    'idols'     => ['idols.php', 'bi-people', 'nav.idols'],
    'types'     => ['types.php', 'bi-tags', 'nav.types'],
    'presets'   => ['presets.php', 'bi-lightning-charge', 'presets.title'],
];
$navUser = currentUser();
if (AUTH_ENABLED && ($navUser['role'] ?? '') === 'admin') {
    $navLinks['users'] = ['users.php', 'bi-person-gear', 'nav.users'];
}
if (canManageSettings()) {
    $navLinks['settings'] = ['settings.php', 'bi-gear', 'nav.settings'];
}
$primaryLinks = array_intersect_key($navLinks, array_flip(['dashboard', 'items', 'events', 'report']));
$navSections = [
    'daily'    => ['dashboard', 'items', 'events'],
    'insights' => ['report', 'budget'],
    'data'     => ['idols', 'types', 'presets'],
    'admin'    => ['users', 'settings'],
];
$helpLink = [currentLang() === 'th' ? 'help.php' : 'help_en.php', 'bi-question-circle', 'nav.help'];
$renderNavLink = static function (string $key, array $link) use ($navActive): void {
    [$href, $icon, $label] = $link;
    ?>
    <a class="nl-nav-link" href="<?= $href ?>" <?= $key === $navActive ? 'aria-current="page"' : '' ?>>
        <i class="bi <?= $icon ?>" aria-hidden="true"></i><span><?= t($label) ?></span>
    </a>
    <?php
};
?>
<header class="nl-top">
    <span class="nl-brand"><i class="bi bi-bar-chart-fill" aria-hidden="true"></i> Numa Log</span>
    <span class="nl-current"><?= $navTitle ?></span>
</header>
<aside class="offcanvas-lg offcanvas-bottom nl-sidebar" tabindex="-1" id="nlMenu" aria-labelledby="nlMenuTitle">
    <div class="offcanvas-header">
        <h2 class="offcanvas-title h5" id="nlMenuTitle"><?= t('nav.more') ?></h2>
        <button class="btn-close" type="button" data-bs-dismiss="offcanvas" data-bs-target="#nlMenu" aria-label="<?= t('common.cancel') ?>"></button>
    </div>
    <div class="offcanvas-body">
        <a class="nl-brand d-none d-lg-flex<?= AUTH_ENABLED && $navUser ? ' mb-2' : '' ?>" href="index.php"><i class="bi bi-bar-chart-fill" aria-hidden="true"></i> Numa Log</a>
        <?php if (AUTH_ENABLED && $navUser): ?>
            <div class="d-flex align-items-center gap-2 mb-3 px-2 py-2 small text-break">
                <i class="bi bi-person-circle flex-shrink-0" aria-hidden="true"></i>
                <span><?= htmlspecialchars($navUser['display_name']) ?></span>
            </div>
        <?php endif; ?>
        <nav class="nl-sidebar-links" aria-label="<?= t('nav.more') ?>">
            <?php foreach ($navSections as $section => $keys):
                $links = array_intersect_key($navLinks, array_flip($keys));
                $extra = $section === 'daily' ? ($navExtra ?? '') : '';
                if (!$links && $extra === '') continue;
                $desktopOnly = $extra === '' && !array_diff_key($links, $primaryLinks);
            ?>
                <div class="nl-nav-section<?= $desktopOnly ? ' d-none d-lg-block' : '' ?>" role="group" aria-labelledby="nl-nav-<?= $section ?>">
                    <h2 class="nl-nav-section-title" id="nl-nav-<?= $section ?>"><?= t('nav.section_' . $section) ?></h2>
                    <?php foreach ($links as $key => $link): ?>
                        <div class="<?= isset($primaryLinks[$key]) ? 'd-none d-lg-block' : '' ?>"><?php $renderNavLink($key, $link); ?></div>
                    <?php endforeach; ?>
                    <?= $extra ?>
                </div>
            <?php endforeach; ?>
        </nav>
        <div class="nl-account">
            <?= langSwitcher() ?>
            <?php if (AUTH_ENABLED && $navUser): ?>
                <a class="nl-nav-link text-danger" href="login.php?action=logout"><i class="bi bi-box-arrow-right" aria-hidden="true"></i><?= t('nav.logout') ?></a>
            <?php endif; ?>
            <?php $renderNavLink('help', $helpLink); ?>
            <small class="text-body-secondary">v<?= APP_VERSION ?></small>
        </div>
    </div>
</aside>
<nav class="nl-bottom" aria-label="Numa Log">
    <?php foreach ($primaryLinks as $key => $link) { $renderNavLink($key, $link); } ?>
    <button class="nl-nav-link <?= isset($primaryLinks[$navActive]) ? '' : 'nl-nav-active' ?>" type="button" data-bs-toggle="offcanvas" data-bs-target="#nlMenu" aria-controls="nlMenu">
        <i class="bi bi-three-dots" aria-hidden="true"></i><span><?= t('nav.more') ?></span>
    </button>
</nav>
