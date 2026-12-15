<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PopupsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('popups')->delete();
        
        \DB::table('popups')->insert(array (
            0 => 
            array (
                'id' => 1,
                'title' => 'Gas Timings',
                'slug' => 'gas-timings',
                'start_date' => '2026-12-10',
                'end_date' => '2027-12-10',
                'is_active' => 1,
                'deleted_at' => NULL,
                'created_at' => '2026-12-10 09:54:23',
                'updated_at' => '2026-12-10 09:54:23',
            ),
        ));
        
        
    }
}