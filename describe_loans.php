<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

foreach(DB::select('DESCRIBE loans') as $c) {
    echo "{$c->Field} | {$c->Type}\n";
    if ($c->Field == 'id') continue;
}
