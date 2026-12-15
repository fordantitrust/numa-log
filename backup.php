<?php

declare(strict_types=1);

require __DIR__ . '/config.php';
requireAuth();
requireAdmin();

header('Location: settings.php?tab=backup');
exit;
