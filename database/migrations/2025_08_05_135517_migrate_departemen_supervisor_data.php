<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Models\DepartemenSupervisor;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $areaData = [
            ['id' => 1, 'name' => 'Manufaktur', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'QC', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'Warehouse', 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('areas')->insert($areaData);

        $penanggungjawabData = [
            ['id' => 1, 'area_id' => 1, 'station' => 'LV Assembly', 'name' => 'Aris Setiawan', 'email' => 'sirjotaro666@gmail.com', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'area_id' => 1, 'station' => 'LV Box', 'name' => 'Rachmad Haryono', 'email' => 'sirjotaro666@gmail.com', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'area_id' => 1, 'station' => 'LV Module', 'name' => 'Hadi Djohansyah', 'email' => 'sirjotaro666@gmail.com', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'area_id' => 1, 'station' => 'MV Assembly', 'name' => 'Helmy Sundani', 'email' => 'sirjotaro666@gmail.com', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'area_id' => 1, 'station' => 'Prefabrication', 'name' => 'Sarifudin Raysan', 'email' => 'sirjotaro666@gmail.com', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'area_id' => 1, 'station' => 'Packing', 'name' => 'Bayu Putra Trianto', 'email' => 'sirjotaro666@gmail.com', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7, 'area_id' => 1, 'station' => 'Tool Store', 'name' => 'Joni Rahman', 'email' => 'sirjotaro666@gmail.com', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 8, 'area_id' => 1, 'station' => 'General', 'name' => 'Tri Widardi', 'email' => 'sirjotaro666@gmail.com', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 9, 'area_id' => 1, 'station' => 'General', 'name' => 'Asept Surachaman', 'email' => 'sirjotaro666@gmail.com', 'created_at' => now(), 'updated_at' => now()],
            
            ['id' => 10, 'area_id' => 2, 'station' => 'QC LV', 'name' => 'Ishak Marthen', 'email' => 'sirjotaro666@gmail.com', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 11, 'area_id' => 2, 'station' => 'QC MV', 'name' => 'Sirad Nova Mihardi', 'email' => 'sirjotaro666@gmail.com', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 12, 'area_id' => 2, 'station' => 'IQC', 'name' => 'Abduh Al Agani', 'email' => 'sirjotaro666@gmail.com', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 13, 'area_id' => 2, 'station' => 'General', 'name' => 'Arif Hadi Rizali', 'email' => 'sirjotaro666@gmail.com', 'created_at' => now(), 'updated_at' => now()],
            
            ['id' => 14, 'area_id' => 3, 'station' => 'Warehouse', 'name' => 'Suhendra', 'email' => 'sirjotaro666@gmail.com', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 15, 'area_id' => 3, 'station' => 'Warehouse', 'name' => 'Wahyu Wahyudin', 'email' => 'sirjotaro666@gmail.com', 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('penanggung_jawab')->insert($penanggungjawabData);

        $mapping = [
            1 => ['area_id' => 1, 'penanggung_jawab_id' => null], 
            2 => ['area_id' => 2, 'penanggung_jawab_id' => null], 
            3 => ['area_id' => 3, 'penanggung_jawab_id' => null], 
            
            4 => ['area_id' => 1, 'penanggung_jawab_id' => 1],  
            5 => ['area_id' => 1, 'penanggung_jawab_id' => 2],  
            6 => ['area_id' => 1, 'penanggung_jawab_id' => 3],  
            7 => ['area_id' => 1, 'penanggung_jawab_id' => 4],  
            8 => ['area_id' => 1, 'penanggung_jawab_id' => 5],  
            9 => ['area_id' => 1, 'penanggung_jawab_id' => 6],  
            10 => ['area_id' => 1, 'penanggung_jawab_id' => 7], 
            11 => ['area_id' => 2, 'penanggung_jawab_id' => 10], 
            12 => ['area_id' => 2, 'penanggung_jawab_id' => 11], 
            13 => ['area_id' => 2, 'penanggung_jawab_id' => 12], 
        ];

        foreach ($mapping as $old_id => $new_ids) {
            DB::table('laporan')
                ->where('departemen_supervisor_id', $old_id)
                ->update([
                    'area_id' => $new_ids['area_id'],
                    'penanggung_jawab_id' => $new_ids['penanggung_jawab_id']
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('laporan')
            ->whereNotNull('area_id')
            ->orWhereNotNull('penanggung_jawab_id')
            ->update([
                'area_id' => null,
                'penanggung_jawab_id' => null
            ]);
            
        DB::table('penanggung_jawab')->truncate();
        DB::table('areas')->truncate();
    }
};
