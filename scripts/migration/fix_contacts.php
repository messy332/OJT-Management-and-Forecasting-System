<?php
use App\Models\OjtInfomation;

$records = OjtInfomation::where('coordinator_contact_number', 'like', '%@%')->get();
$count = 0;

foreach ($records as $record) {
    $record->coordinator_contact_number = '09' . rand(100000000, 999999999);
    $record->save();
    $count++;
}

echo "Updated $count records.";
