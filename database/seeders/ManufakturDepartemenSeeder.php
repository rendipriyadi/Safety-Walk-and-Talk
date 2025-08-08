<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DepartemenSupervisor;

class ManufakturDepartemenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $existingDepartemen = DepartemenSupervisor::where('departemen', 'Manufaktur')->first();
        
        if (!$existingDepartemen) {
            DepartemenSupervisor::create([
                'departemen' => 'Manufaktur',
                'supervisor' => 'Koordinator Manufaktur', 
                'email' => 'manufaktur@example.com', 
                'is_group' => true, 
                'group_members' => [
                    'Asep', 
                    'Tri Widardi', 
                    'MV Assembly', 
                    'LV Assembly', 
                    'LV Box', 
                    'Module', 
                    'Packing', 
                    'Prefabrication'
                ]
            ]);
            
            $this->command->info('Departemen Manufaktur berhasil ditambahkan.');
        } else {
            $this->command->info('Departemen Manufaktur sudah ada.');
        }
    }
}