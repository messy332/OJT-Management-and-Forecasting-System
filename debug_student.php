<?php
$p = App\Models\PersonalInformation::with('schoolInformation.ojtInfomation')->find(84);
echo "Personal: " . ($p ? 'Found' : 'Not Found') . "\n";
if ($p) {
    echo "School: " . ($p->schoolInformation ? 'Found' : 'Not Found') . "\n";
    if ($p->schoolInformation) {
        echo "OJT Count: " . $p->schoolInformation->ojtInfomation->count() . "\n";
        foreach($p->schoolInformation->ojtInfomation as $o) {
             echo "OJT ID: {$o->ojt_id}, Start: {$o->ojt_start_date}, HTE Admin: {$o->hte_admin_fname}\n";
        }
    }
}
