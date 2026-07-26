<?php

// Bootstrap Laravel
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Run the scheduler manually
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->call('events:autofinish');

// Get the output from the command
$output = $kernel->output();

// Only log if something changed
if (strpos($output, '✅ 0 event(s)') === false && strpos($output, '✅ 0 volunteer(s)') === false) {
    file_put_contents(__DIR__.'/cronlog.txt', "Cron hit at ".date('Y-m-d H:i:s')."\n".$output."\n", FILE_APPEND);
}
