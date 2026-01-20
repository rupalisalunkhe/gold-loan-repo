<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

echo "Disabling foreign key checks...\n";
DB::statement('SET FOREIGN_KEY_CHECKS=0;');

echo "Dropping table interest_payments...\n";
Schema::dropIfExists('interest_payments');

echo "Cleaning migrations table...\n";
DB::table('migrations')->where('migration', 'like', '%interest_payments%')->delete();

echo "Enabling foreign key checks...\n";
DB::statement('SET FOREIGN_KEY_CHECKS=1;');

echo "Done.\n";
