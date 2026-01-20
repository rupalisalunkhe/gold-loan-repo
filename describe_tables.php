<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

function describe($table) {
    echo "--- Table: $table ---\n";
    try {
        foreach(DB::select("DESCRIBE $table") as $c) {
            echo "{$c->Field} | {$c->Type} | {$c->Null} | {$c->Key} | {$c->Default} | {$c->Extra}\n";
        }
    } catch (\Exception $e) {
        echo "Error describing $table: " . $e->getMessage() . "\n";
    }
}

describe('loans');
describe('users');
describe('interest_payments');
