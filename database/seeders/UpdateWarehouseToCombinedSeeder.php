<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DepartemenSupervisor;

class UpdateWarehouseToCombinedSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $warehouse = DepartemenSupervisor::where('departemen', 'Warehouse')->first();
        
        if ($warehouse) {
            $warehouse->update([
                'is_group' => true,
                'supervisor' => 'Koordinator Warehouse', 
                'group_members' => ['Pa Suhendra', 'Pa Wahyu']
            ]);
            
            $this->command->info('Departemen Warehouse berhasil diubah menjadi departemen gabungan.');
        } else {
            DepartemenSupervisor::create([
                'departemen' => 'Warehouse',
                'supervisor' => 'Koordinator Warehouse',
                'email' => 'warehouse@example.com', 
                'is_group' => true,
                'group_members' => ['Pa Suhendra', 'Pa Wahyu']
            ]);
            
            $this->command->info('Departemen Warehouse berhasil ditambahkan sebagai departemen gabungan.');
        }
    }
}