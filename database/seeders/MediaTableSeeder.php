<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MediaTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('media')->delete();
        
        \DB::table('media')->insert(array (
            0 => 
            array (
                'id' => 1,
                'model_type' => 'App\\Models\\Board',
                'model_id' => 3,
                'uuid' => '404bec07-51c4-40f8-a1a7-d44629fab0fe',
                'collection_name' => 'bod',
                'name' => 'o6P7gy1vdD2doifnCET8TYFFWSRduOyduWon7kJ8',
                'file_name' => 'PIC-05.png',
                'mime_type' => 'image/png',
                'disk' => 'public',
                'conversions_disk' => 'public',
                'size' => 2010656,
                'manipulations' => '[]',
                'custom_properties' => '[]',
                'generated_conversions' => '{"preview":true,"webp":true,"thumb":true}',
                'responsive_images' => '[]',
                'order_column' => 1,
                'created_at' => '2026-11-21 19:04:13',
                'updated_at' => '2026-11-21 19:04:15',
            ),
            1 => 
            array (
                'id' => 2,
                'model_type' => 'App\\Models\\Board',
                'model_id' => 1,
                'uuid' => '427f2fbe-3d43-4b5c-a4af-b8588627acb3',
                'collection_name' => 'bod',
                'name' => 'eWP40hKm9quPx0LIXKKXm7yVtJ7N3Qpia0L3Cnot',
                'file_name' => 'PIC-05.png',
                'mime_type' => 'image/png',
                'disk' => 'media',
                'conversions_disk' => 'media',
                'size' => 2010656,
                'manipulations' => '[]',
                'custom_properties' => '[]',
                'generated_conversions' => '{"preview":true,"webp":true,"thumb":true}',
                'responsive_images' => '[]',
                'order_column' => 1,
                'created_at' => '2026-11-21 19:33:01',
                'updated_at' => '2026-11-21 19:33:03',
            ),
            2 => 
            array (
                'id' => 3,
                'model_type' => 'App\\Models\\Board',
                'model_id' => 2,
                'uuid' => 'cb423fa6-c40b-491a-9f5f-9496d0867ab8',
                'collection_name' => 'bod',
                'name' => 'fY6rmGYjlS5dAfp9hDP0MAt5NLiweaKoaehBiBlT',
                'file_name' => '09.png',
                'mime_type' => 'image/png',
                'disk' => 'media',
                'conversions_disk' => 'media',
                'size' => 1812785,
                'manipulations' => '[]',
                'custom_properties' => '[]',
                'generated_conversions' => '{"preview":true,"webp":true,"thumb":true}',
                'responsive_images' => '[]',
                'order_column' => 1,
                'created_at' => '2026-11-21 19:34:22',
                'updated_at' => '2026-11-21 19:34:23',
            ),
            3 => 
            array (
                'id' => 5,
                'model_type' => 'App\\Models\\Board',
                'model_id' => 4,
                'uuid' => 'c37ab328-1622-42d0-b324-31958072b580',
                'collection_name' => 'bod',
                'name' => 'XTK1Mr8iA1gtQkngiurjRKd5zo7mBZ7unwrOhzpZ',
                'file_name' => 'Pic-02.jpg',
                'mime_type' => 'image/jpeg',
                'disk' => 'media',
                'conversions_disk' => 'media',
                'size' => 690667,
                'manipulations' => '[]',
                'custom_properties' => '[]',
                'generated_conversions' => '{"preview":true,"webp":true,"thumb":true}',
                'responsive_images' => '[]',
                'order_column' => 1,
                'created_at' => '2026-11-21 19:43:05',
                'updated_at' => '2026-11-21 19:43:06',
            ),
            4 => 
            array (
                'id' => 9,
                'model_type' => 'App\\Models\\Gm',
                'model_id' => 1,
                'uuid' => 'b62c7a33-bab8-440a-96bd-7b26d40e0f8b',
                'collection_name' => 'gms',
                'name' => '7eRFDDSPxu7zsLOtxgSASA1YWtnKOfmLiS5VH9Vn',
                'file_name' => '11807.jpg',
                'mime_type' => 'image/jpeg',
                'disk' => 'media',
                'conversions_disk' => 'media',
                'size' => 13584,
                'manipulations' => '[]',
                'custom_properties' => '[]',
                'generated_conversions' => '{"preview":true,"webp":true,"thumb":true}',
                'responsive_images' => '[]',
                'order_column' => 1,
                'created_at' => '2026-11-21 20:13:28',
                'updated_at' => '2026-11-21 20:13:29',
            ),
            5 => 
            array (
                'id' => 10,
                'model_type' => 'App\\Models\\Sgm',
                'model_id' => 1,
                'uuid' => '87610d5b-ae2a-4d9a-930f-a009e00f74e4',
                'collection_name' => 'sgms',
                'name' => 'bwAtS8x4DAwN5kCzcjHNdAmzvRxjaDKCKprIz4jR',
                'file_name' => '12334.jpg',
                'mime_type' => 'image/jpeg',
                'disk' => 'media',
                'conversions_disk' => 'media',
                'size' => 82076,
                'manipulations' => '[]',
                'custom_properties' => '[]',
                'generated_conversions' => '{"preview":true,"webp":true,"thumb":true}',
                'responsive_images' => '[]',
                'order_column' => 1,
                'created_at' => '2026-12-03 16:28:12',
                'updated_at' => '2026-12-03 16:28:13',
            ),
            6 => 
            array (
                'id' => 11,
                'model_type' => 'App\\Models\\Sgm',
                'model_id' => 2,
                'uuid' => '132cae0d-82b5-44a7-8957-6c5d7c57f746',
                'collection_name' => 'sgms',
                'name' => 'JXWcxGK0LqBEoWPmzWofporGxtCASVgJIBazdQiE',
                'file_name' => '9704.jpg',
                'mime_type' => 'image/jpeg',
                'disk' => 'media',
                'conversions_disk' => 'media',
                'size' => 205262,
                'manipulations' => '[]',
                'custom_properties' => '[]',
                'generated_conversions' => '{"preview":true,"webp":true,"thumb":true}',
                'responsive_images' => '[]',
                'order_column' => 1,
                'created_at' => '2026-12-03 16:29:41',
                'updated_at' => '2026-12-03 16:29:42',
            ),
            7 => 
            array (
                'id' => 12,
                'model_type' => 'App\\Models\\Sgm',
                'model_id' => 3,
                'uuid' => 'f79f1705-4acb-4883-bf4b-8dc25774c130',
                'collection_name' => 'sgms',
                'name' => 'i0MdL7inYIrkFO8m09HztQd9MerIkUjGPRaDrsuf',
                'file_name' => '12456.jpg',
                'mime_type' => 'image/jpeg',
                'disk' => 'media',
                'conversions_disk' => 'media',
                'size' => 88308,
                'manipulations' => '[]',
                'custom_properties' => '[]',
                'generated_conversions' => '{"preview":true,"webp":true,"thumb":true}',
                'responsive_images' => '[]',
                'order_column' => 1,
                'created_at' => '2026-12-03 16:31:11',
                'updated_at' => '2026-12-03 16:31:12',
            ),
            8 => 
            array (
                'id' => 13,
                'model_type' => 'App\\Models\\Sgm',
                'model_id' => 4,
                'uuid' => '5f209912-4f60-4a2a-b5c9-2c8702dd8363',
                'collection_name' => 'sgms',
                'name' => 'OnOsfmoBhHzTCgH7ri7NNYYK0Zs0S45u2n6EaGhW',
                'file_name' => '11821.jpg',
                'mime_type' => 'image/jpeg',
                'disk' => 'media',
                'conversions_disk' => 'media',
                'size' => 65312,
                'manipulations' => '[]',
                'custom_properties' => '[]',
                'generated_conversions' => '{"preview":true,"webp":true,"thumb":true}',
                'responsive_images' => '[]',
                'order_column' => 1,
                'created_at' => '2026-12-03 16:33:43',
                'updated_at' => '2026-12-03 16:33:44',
            ),
        ));
        
        
    }
}