<?php

namespace Database\Seeders;

use App\Models\User;
use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::factory()->create([
            'name' => 'System Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('Abcd@1234'),
            'is_admin' => true,
        ]);

        $this->call(MenuItemsTableSeeder::class);
        $this->call(ManagementCategoriesSeeder::class);
        $this->call(GmsTableSeeder::class);
        $this->call(SgmsTableSeeder::class);
        $this->call(BoardsTableSeeder::class);
        $this->call(CapacityInfosTableSeeder::class);
        $this->call(BlacklistedFirmsTableSeeder::class);
        $this->call(MediaTableSeeder::class);
        $this->call(FinancialReportsTableSeeder::class);
        $this->call(DocumentSectionsTableSeeder::class);
        $this->call(CompanyOfficesTableSeeder::class);
        $this->call(MediaCategoriesTableSeeder::class);
        $this->call(MediaPostsTableSeeder::class);
        $this->call(PopupsTableSeeder::class);
        $this->call(DividendRecordsTableSeeder::class);
        $this->call(UnclaimedSharesTableSeeder::class);
        $this->call(HeroSlidesTableSeeder::class);
    }
}
