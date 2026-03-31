<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\CaseRegistration;

// Delete cases 10-18
$deleted = CaseRegistration::whereIn('id', [10, 11, 12, 13, 14, 15, 16, 17, 18])->delete();

echo "✅ Deleted $deleted case records (IDs 10-18)\n\n";
echo "📊 Remaining cases:\n";

$remaining = CaseRegistration::all();
foreach($remaining as $c) {
    echo "  ID: {$c->id} | Client: {$c->full_name} | Type: {$c->case_type}\n";
}

echo "\n✅ Done! Only cases 1-9 remain.\n";
