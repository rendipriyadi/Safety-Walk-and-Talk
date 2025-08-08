<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\DepartemenSupervisor;
use Illuminate\Support\Facades\DB;
use App\Models\laporan;

class UpdateDepartmentSupervisorData extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        laporan::query()->update(['departemen_supervisor_id' => null]);
        
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        DepartemenSupervisor::truncate();
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        DepartemenSupervisor::create([
            'id' => 1, 
            'departemen' => 'Manufaktur',
            'supervisor' => 'Manufaktur Team',
            'is_group' => true,
            'group_members' => ['Aris Setiawan', 'Rachmad Haryono', 'Hadi Djohansyah', 'Helmy Sundani', 
                              'Sarifudin Raysan', 'Bayu Putra Trianto', 'Joni Rahman', 'Tri Widardi', 'Asept Surachaman']
        ]);
        
        DepartemenSupervisor::create([
            'id' => 2, 
            'departemen' => 'QC',
            'supervisor' => 'QC Team',
            'is_group' => true,
            'group_members' => ['Ishak Marthen', 'Sirad Nova Mihardi', 'Arif Hadi Rizali']
        ]);
        
        DepartemenSupervisor::create([
            'id' => 3, 
            'departemen' => 'Warehouse',
            'supervisor' => 'Warehouse Team',
            'is_group' => true,
            'group_members' => ['Suhendra', 'Wahyu Wahyudin']
        ]);
        
        $stations = [
            [4, 'LV Assembly', 'Aris Setiawan'],
            [5, 'LV Box', 'Rachmad Haryono'],
            [6, 'LV Module', 'Hadi Djohansyah'],
            [7, 'MV Assembly', 'Helmy Sundani'],
            [8, 'Prefabrication', 'Sarifudin Raysan'],
            [9, 'Packing', 'Bayu Putra Trianto'],
            [10, 'Tool Store', 'Joni Rahman'],
            [11, 'QC LV', 'Ishak Marthen'],
            [12, 'QC MV', 'Sirad Nova Mihardi'],
            [13, 'IQC', 'Abduh Al Agani']
        ];
        
        foreach ($stations as $station) {
            DepartemenSupervisor::create([
                'id' => $station[0],
                'departemen' => $station[1],
                'supervisor' => $station[2],
                'is_group' => false
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        DepartemenSupervisor::truncate();
        
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
};
