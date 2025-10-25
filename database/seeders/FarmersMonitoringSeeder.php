<?php

namespace Database\Seeders;

use App\Models\Farmer;
use App\Models\Crop;
use App\Models\ProgressLog;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class FarmersMonitoringSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating 10,000 farmers...');
        
        // Create 10,000 farmers in batches
        $batchSize = 1000;
        $totalFarmers = 10000;
        
        for ($batch = 0; $batch < $totalFarmers / $batchSize; $batch++) {
            $farmers = [];
            
            for ($i = 0; $i < $batchSize; $i++) {
                $farmerNumber = ($batch * $batchSize) + $i + 1;
                $gender = collect(['male', 'female'])->random();
                $age = rand(25, 70); // Farmers typically between 25-70 years old
                $birthdate = Carbon::now()->subYears($age)->subDays(rand(0, 365));
                
                $farmers[] = [
                    'name' => $this->generateFarmerName($gender),
                    'email' => "farmer{$farmerNumber}@farmtrack.com",
                    'phone' => $this->generatePhoneNumber(),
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

    private function generateFarmerName(string $gender): string
    {
        $maleFirstNames = ['Juan', 'Pedro', 'Jose', 'Miguel', 'Antonio', 'Carlos', 'Luis', 'Fernando', 'Roberto', 'Ricardo', 'Eduardo', 'Manuel', 'Francisco', 'Alejandro', 'Diego'];
        $femaleFirstNames = ['Maria', 'Ana', 'Carmen', 'Rosa', 'Elena', 'Sofia', 'Isabel', 'Patricia', 'Luz', 'Gloria', 'Esperanza', 'Remedios', 'Cristina', 'Josefina', 'Angelica'];
        $lastNames = ['Santos', 'Reyes', 'Cruz', 'Bautista', 'Villanueva', 'Gonzales', 'Rodriguez', 'Fernandez', 'Lopez', 'Martinez', 'Garcia', 'Perez', 'Torres', 'Flores', 'Rivera'];
        
        $firstNames = $gender === 'male' ? $maleFirstNames : $femaleFirstNames;
        
        return collect($firstNames)->random() . ' ' . collect($lastNames)->random();
    }

    private function generatePhoneNumber(): string
    {
        return '+639' . rand(10, 99) . rand(1000000, 9999999);
    }

    private function generateAddress(): string
    {
        $barangays = ['San Jose', 'Poblacion', 'Maligaya', 'Santa Cruz', 'San Antonio', 'Bagong Silang', 'Riverside', 'Central', 'East', 'West'];
        $cities = ['Nueva Ecija', 'Laguna', 'Bulacan', 'Pampanga', 'Tarlac', 'Bataan', 'Zambales', 'Pangasinan', 'Cabanatuan', 'San Jose'];
        
        return 'Barangay ' . collect($barangays)->random() . ', ' . collect($cities)->random();
    }


}