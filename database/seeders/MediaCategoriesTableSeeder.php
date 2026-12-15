<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MediaCategoriesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('media_categories')->delete();
        
        \DB::table('media_categories')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Flame Magazine',
                'slug' => 'flame-magazine',
                'status' => 'active',
                'created_at' => '2026-11-27 15:47:03',
                'updated_at' => '2026-11-27 15:47:03',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'Advertisements',
                'slug' => 'advertisements',
                'status' => 'active',
                'created_at' => '2026-11-27 15:47:03',
                'updated_at' => '2026-11-27 15:47:03',
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'Social Media',
                'slug' => 'social-media',
                'status' => 'active',
                'created_at' => '2026-11-27 15:47:03',
                'updated_at' => '2026-11-27 15:47:03',
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'Press Releases',
                'slug' => 'press-releases',
                'status' => 'active',
                'created_at' => '2026-11-27 15:47:03',
                'updated_at' => '2026-11-27 15:47:03',
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'Events',
                'slug' => 'events',
                'status' => 'active',
                'created_at' => '2026-11-27 15:47:03',
                'updated_at' => '2026-11-27 15:47:03',
            ),
            5 => 
            array (
                'id' => 6,
                'name' => 'News',
                'slug' => 'news',
                'status' => 'active',
                'created_at' => '2026-11-27 15:47:03',
                'updated_at' => '2026-11-27 15:47:03',
            ),
            6 => 
            array (
                'id' => 7,
                'name' => 'Operation Grift Updates',
                'slug' => 'operation-grift-updates',
                'status' => 'active',
                'created_at' => '2026-11-27 15:47:03',
                'updated_at' => '2026-11-27 15:47:03',
            ),
        ));
        
        
    }
}