<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::capture();
$kernel->handle($request);

header('Content-Type: text/plain');

try {
    $count = \App\Models\Lead::count();
    echo "Total Leads: " . $count . "\n";
    if ($count > 0) {
        echo "\nListing Leads:\n";
        $leads = \App\Models\Lead::latest()->take(5)->get();
        foreach ($leads as $lead) {
            echo "- ID: {$lead->id}, Name: {$lead->name}, Phone: {$lead->phone}, Status: {$lead->status}\n";
        }
    } else {
        echo "No leads found in the 'leads' table.\n";
    }
} catch (\Exception $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
}
