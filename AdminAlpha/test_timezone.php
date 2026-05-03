<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$record = \Illuminate\Support\Facades\DB::table('password_resets')->orderBy('created_at', 'desc')->first();
if ($record) {
    echo "Created: " . $record->created_at . "\n";
    echo "Now: " . now() . "\n";
    echo "Diff: " . \Carbon\Carbon::parse($record->created_at)->diffInMinutes(now()) . "\n";
} else {
    echo "No record in password_resets\n";
}
