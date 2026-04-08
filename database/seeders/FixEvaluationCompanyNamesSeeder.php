<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FixEvaluationCompanyNamesSeeder extends Seeder
{
    private array $companies = [
        ['name' => 'Accenture Philippines', 'address' => 'Cebu IT Park, Cebu City'],
        ['name' => 'Convergys Philippines', 'address' => 'Ayala Center, Cebu City'],
        ['name' => 'Lexmark Research & Development', 'address' => 'Cebu Business Park, Cebu City'],
        ['name' => 'Cebu Pacific Air', 'address' => 'Mactan-Cebu International Airport, Lapu-Lapu City'],
        ['name' => 'SM Prime Holdings', 'address' => 'SM City Cebu, North Reclamation Area, Cebu City'],
        ['name' => 'Globe Telecom', 'address' => 'Ayala Business Park, Cebu City'],
        ['name' => 'BDO Unibank', 'address' => 'Colon Street, Cebu City'],
        ['name' => 'Metrobank', 'address' => 'Osmena Blvd, Cebu City'],
        ['name' => 'PLDT Inc.', 'address' => 'Jakosalem Street, Cebu City'],
        ['name' => 'Jollibee Foods Corporation', 'address' => 'Mandaue City, Cebu'],
        ['name' => 'Cebu Provincial Government', 'address' => 'Capitol Site, Cebu City'],
        ['name' => 'University of San Carlos', 'address' => 'P. del Rosario Street, Cebu City'],
        ['name' => 'Visayas State University', 'address' => 'Baybay City, Leyte'],
        ['name' => 'Department of Information and Communications Technology', 'address' => 'NTC Compound, Cebu City'],
        ['name' => 'Philippine Statistics Authority', 'address' => 'Sudlon, Lahug, Cebu City'],
    ];

    public function run(): void
    {
        $ids = DB::table('supervisor_student_evaluations')->orderBy('id')->pluck('id');

        if ($ids->isEmpty()) {
            $this->command?->warn('No evaluations found.');
            return;
        }

        $companyCount = count($this->companies);
        $now = now();

        // Build per-company batches of IDs then do one UPDATE per company
        $batches = array_fill(0, $companyCount, []);
        foreach ($ids as $index => $id) {
            $batches[$index % $companyCount][] = $id;
        }

        foreach ($batches as $companyIndex => $batchIds) {
            if (empty($batchIds)) {
                continue;
            }
            $company = $this->companies[$companyIndex];
            DB::table('supervisor_student_evaluations')
                ->whereIn('id', $batchIds)
                ->update([
                    'company_name'    => $company['name'],
                    'company_address' => $company['address'],
                    'updated_at'      => $now,
                ]);
        }

        $this->command?->info("Updated {$ids->count()} evaluation(s) across {$companyCount} companies.");
    }
}
