<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Country;
use App\Models\State;
use App\Models\Skill;
use App\Models\Product;
use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Clear tables
        Brand::truncate();
        Product::truncate();
        User::truncate();
        State::truncate();
        Country::truncate();
        Skill::truncate();

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Create countries
        $countries = [
            ['name' => 'India'],
            ['name' => 'USA'],
            ['name' => 'UK'],
            ['name' => 'Canada'],
            ['name' => 'Australia'],
        ];

        foreach ($countries as $country) {
            Country::create($country);
        }

        // Create states for India
        $india = Country::where('name', 'India')->first();
        $indianStates = [
            ['name' => 'Delhi', 'country_id' => $india->id],
            ['name' => 'Maharashtra', 'country_id' => $india->id],
            ['name' => 'Karnataka', 'country_id' => $india->id],
            ['name' => 'Uttar Pradesh', 'country_id' => $india->id],
            ['name' => 'Tamil Nadu', 'country_id' => $india->id],
        ];

        foreach ($indianStates as $state) {
            State::create($state);
        }

        // Create skills
        $skills = [
            ['name' => 'Web Development'],
            ['name' => 'Graphic Design'],
            ['name' => 'Digital Marketing'],
            ['name' => 'Content Writing'],
            ['name' => 'SEO'],
            ['name' => 'Social Media Marketing'],
            ['name' => 'Mobile App Development'],
            ['name' => 'UI/UX Design'],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }

        // Create admin user
        $admin = User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@prominno.com',
            'password' => Hash::make('admin123'),
            'mobile_no' => '9999999999',
            'country_id' => $india->id,
            'state_id' => State::where('name', 'Delhi')->first()->id,
            'role' => 'admin',
            'skills' => json_encode([1, 2, 3]),
        ]);

        // Create seller user
        $seller = User::create([
            'first_name' => 'Seller',
            'last_name' => 'User',
            'email' => 'seller@prominno.com',
            'password' => Hash::make('seller123'),
            'mobile_no' => '8888888888',
            'country_id' => $india->id,
            'state_id' => State::where('name', 'Maharashtra')->first()->id,
            'role' => 'seller',
            'skills' => json_encode([1, 4, 5]),
        ]);

        // Create sample product
        $product = Product::create([
            'seller_id' => $seller->id,
            'product_name' => 'Wireless Mouse',
            'product_description' => 'High precision wireless mouse',
        ]);

        Brand::create([
            'product_id' => $product->id,
            'brand_name' => 'Dell',
            'detail' => 'Dell Wireless Mouse',
            'price' => 1200.00,
        ]);

        Brand::create([
            'product_id' => $product->id,
            'brand_name' => 'HP',
            'detail' => 'HP Wireless Mouse',
            'price' => 1500.00,
        ]);

        $this->command->info(' Database seeded successfully!');
        $this->command->info(' Admin: admin@prominno.com / admin123');
        $this->command->info(' Seller: seller@prominno.com / seller123');
    }
}