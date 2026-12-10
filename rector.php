<?php

declare(strict_types=1);

use StanislasPoisson\DevTools\Rector;

return Rector::configure(__DIR__, php: '8.4', paths: ['src', 'tests', 'database']);
