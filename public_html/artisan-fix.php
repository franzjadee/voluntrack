<?php
// artisan-fix.php
chdir(__DIR__ . '/..'); // Go to Laravel root

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';

// Make a console kernel for artisan commands only
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "🚀 Starting Artisan maintenance...<br>";

// 1️⃣ Clear caches first
$cacheCommands = [
    'config:clear',
    'cache:clear',
    'route:clear',
    'view:clear',
    'optimize:clear',
];

foreach ($cacheCommands as $command) {
    echo "> Running: php artisan {$command}<br>";
    $kernel->call($command);
    echo nl2br($kernel->output()) . "<br>";
}
