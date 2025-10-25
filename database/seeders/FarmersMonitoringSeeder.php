<?php

namespace Database\Seeders;

use App\Models\Farmer;
use App\Models\Crop;
use App\Models\ProgressLog;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Faker\Factory as Faker;

class FarmersMonitoringSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating farmers...');
        
        // Target volume: 10,000 farmers (batched)
        $batchSize = 1000;
        $totalFarmers = 10000;
        $faker = Faker::create();
        $usedNames = [];
        
        for ($batch = 0; $batch < $totalFarmers / $batchSize; $batch++) {
            $farmers = [];
            
            for ($i = 0; $i < $batchSize; $i++) {
                $farmerNumber = ($batch * $batchSize) + $i + 1;
                $gender = collect(['male', 'female'])->random();
                $age = rand(25, 70); // Farmers typically between 25-70 years old
                $birthdate = Carbon::now()->subYears($age)->subDays(rand(0, 365));
                
                $name = $this->uniqueFarmerName($faker, $gender, $usedNames);
                $farmers[] = [
                    'name' => $name,
                    'email' => "farmer{$farmerNumber}@farmtrack.com",
                    'phone' => $this->generateNumericPhone(),
                    'address' => $this->generateAddress(),
                    'birthdate' => $birthdate,
                    'age' => $age,
                    'gender' => $gender,
                    'farm_size' => round(rand(50, 500) / 100, 2), // 0.5 to 5.0 hectares
                    'farm_type' => collect(['crop', 'livestock', 'mixed'])->random(),
                    'status' => rand(0, 10) > 1 ? 'active' : 'inactive', // 90% active
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            
            Farmer::insert($farmers);
            $this->command->info("Created farmers batch " . ($batch + 1) . " of " . ($totalFarmers / $batchSize));
        }

        $this->command->info('Creating crops for farmers...');
        $this->createCropsInBatches();
        
        $this->command->info('Creating progress logs...');
        $this->createProgressLogsInBatches();
    }

    private function createCropsInBatches(): void
    {
        $cropTypes = [
            ['name' => 'Rice', 'variety' => 'IR64', 'season' => 'wet'],
            ['name' => 'Rice', 'variety' => 'PSB Rc82', 'season' => 'wet'],
            ['name' => 'Corn', 'variety' => 'Yellow Corn', 'season' => 'dry'],
            ['name' => 'Corn', 'variety' => 'White Corn', 'season' => 'dry'],
            ['name' => 'Tomato', 'variety' => 'Cherry Tomato', 'season' => 'year-round'],
            ['name' => 'Tomato', 'variety' => 'Beefsteak', 'season' => 'year-round'],
            ['name' => 'Eggplant', 'variety' => 'Long Purple', 'season' => 'year-round'],
            ['name' => 'Cabbage', 'variety' => 'Green Cabbage', 'season' => 'dry'],
            ['name' => 'Lettuce', 'variety' => 'Iceberg', 'season' => 'year-round'],
            ['name' => 'Carrot', 'variety' => 'Orange Carrot', 'season' => 'dry'],
        ];

        // Target volume: 10,000 crops (batched)
        $batchSize = 1000;
        $totalCrops = 10000;
        $farmerIds = Farmer::pluck('id')->toArray();
        
        for ($batch = 0; $batch < $totalCrops / $batchSize; $batch++) {
            $crops = [];
            
            for ($i = 0; $i < $batchSize; $i++) {
                $cropType = collect($cropTypes)->random();
                $plantingDate = Carbon::now()->subDays(rand(30, 365));
                $expectedHarvestDate = $plantingDate->copy()->addDays(rand(60, 180));
                
                $crops[] = [
                    'farmer_id' => collect($farmerIds)->random(),
                    'crop_name' => $cropType['name'],
                    'variety' => $cropType['variety'],
                    'area_planted' => round(rand(10, 200) / 100, 2), // 0.1 to 2.0 hectares
                    'planting_date' => $plantingDate,
                    'expected_harvest_date' => $expectedHarvestDate,
                    'actual_harvest_date' => rand(0, 10) > 7 ? $expectedHarvestDate->copy()->addDays(rand(-10, 20)) : null,
                    'season' => $cropType['season'],
                    'status' => collect(['planted', 'growing', 'harvested', 'failed'])->random(),
                    'expected_yield' => rand(300, 3000),
                    'actual_yield' => rand(0, 10) > 6 ? rand(250, 2800) : null,
                    'notes' => rand(0, 10) > 7 ? 'Good growth conditions observed' : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            
            Crop::insert($crops);
            $this->command->info("Created crops batch " . ($batch + 1) . " of " . ($totalCrops / $batchSize));
        }
    }

    private function createProgressLogsInBatches(): void
    {
        $activities = [
            'planting' => 'Initial planting and seed preparation',
            'watering' => 'Regular watering and irrigation maintenance',
            'fertilizing' => 'Applied organic fertilizer to boost growth',
            'weeding' => 'Removed weeds around the crop area',
            'pest_control' => 'Applied organic pesticide for pest management',
            'inspection' => 'Regular crop health inspection',
            'pruning' => 'Pruned plants for better growth',
            'harvesting' => 'Harvesting mature crops',
        ];

        $weatherConditions = ['sunny', 'cloudy', 'rainy', 'windy', 'stormy'];
        // Target volume: 10,000 progress logs (batched)
        $batchSize = 1000;
        $totalLogs = 10000;
        $cropIds = Crop::pluck('id')->toArray();
        
        for ($batch = 0; $batch < $totalLogs / $batchSize; $batch++) {
            $logs = [];
            
            for ($i = 0; $i < $batchSize; $i++) {
                $activityType = collect(array_keys($activities))->random();
                $logDate = Carbon::now()->subDays(rand(1, 365));
                
                $logs[] = [
                    'crop_id' => collect($cropIds)->random(),
                    'log_date' => $logDate,
                    'activity_type' => $activityType,
                    'description' => $activities[$activityType],
                    'cost' => rand(0, 10) > 5 ? rand(50, 2000) : null,
                    'weather_condition' => collect($weatherConditions)->random(),
                    'growth_stage' => rand(1, 10),
                    'observations' => rand(0, 10) > 6 ? 'Normal growth progress observed' : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            
            ProgressLog::insert($logs);
            $this->command->info("Created progress logs batch " . ($batch + 1) . " of " . ($totalLogs / $batchSize));
        }
    }

    private function uniqueFarmerName($faker, string $gender, array &$used): string
    {
        // Use faker then sanitize to letters/spaces, capitalize words, enforce single spaces
        $attempts = 0;
        do {
            $raw = $gender === 'male' ? $faker->name('male') : $faker->name('female');
            $name = $this->sanitizeName($raw);
            $attempts++;
            if ($attempts > 10) {
                // fallback: append random number to avoid infinite loop
                $name = $name . ' ' . rand(100, 999);
            }
        } while (isset($used[$name]));
        $used[$name] = true;
        return $name;
    }

    private function sanitizeName(string $raw): string
    {
        // Keep letters and spaces only
        $v = preg_replace('/[^A-Za-z ]+/', ' ', $raw);
        // Collapse spaces
        $v = trim(preg_replace('/\s+/', ' ', $v));
        // Title case words
        $v = implode(' ', array_map(function ($w) {
            return ucfirst(strtolower($w));
        }, array_filter(explode(' ', $v))));
        return $v;
    }

    private function generateNumericPhone(): string
    {
        // Digits only; 11-digit PH mobile-like number (09 + 9 digits)
        return '09' . str_pad((string)rand(0, 999999999), 9, '0', STR_PAD_LEFT);
    }

    private function generateAddress(): string
    {
        $barangays = ['San Jose', 'Poblacion', 'Maligaya', 'Santa Cruz', 'San Antonio', 'Bagong Silang', 'Riverside', 'Central', 'East', 'West'];
        $cities = ['Nueva Ecija', 'Laguna', 'Bulacan', 'Pampanga', 'Tarlac', 'Bataan', 'Zambales', 'Pangasinan', 'Cabanatuan', 'San Jose'];
        
        return 'Barangay ' . collect($barangays)->random() . ', ' . collect($cities)->random();
    }


}