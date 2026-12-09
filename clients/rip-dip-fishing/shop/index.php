<?php

declare(strict_types=1);

require dirname(__DIR__) . '/includes/config.php';

header('Location: ' . url(), true, 301);
exit;
