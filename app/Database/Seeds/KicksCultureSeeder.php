<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KicksCultureSeeder extends Seeder
{
    public function run()
    {
        // Seed Counties (All 47 Kenya Counties)
        $counties = [
            ['name' => 'Nairobi', 'delivery_fee_kes' => 0, 'estimated_days' => 1, 'courier_partner' => 'Self-Pickup / Rider'],
            ['name' => 'Mombasa', 'delivery_fee_kes' => 300, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Kisumu', 'delivery_fee_kes' => 350, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Nakuru', 'delivery_fee_kes' => 300, 'estimated_days' => 2, 'courier_partner' => 'G4S'],
            ['name' => 'Uasin Gishu', 'delivery_fee_kes' => 350, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Kiambu', 'delivery_fee_kes' => 200, 'estimated_days' => 1, 'courier_partner' => 'Sendy'],
            ['name' => 'Machakos', 'delivery_fee_kes' => 250, 'estimated_days' => 2, 'courier_partner' => 'Sendy'],
            ['name' => 'Kajiado', 'delivery_fee_kes' => 250, 'estimated_days' => 2, 'courier_partner' => 'Sendy'],
            ['name' => 'Nyeri', 'delivery_fee_kes' => 400, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Meru', 'delivery_fee_kes' => 450, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Kilifi', 'delivery_fee_kes' => 500, 'estimated_days' => 4, 'courier_partner' => 'G4S'],
            ['name' => 'Kwale', 'delivery_fee_kes' => 500, 'estimated_days' => 4, 'courier_partner' => 'G4S'],
            ['name' => 'Laikipia', 'delivery_fee_kes' => 400, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Nyandarua', 'delivery_fee_kes' => 400, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Murang\'a', 'delivery_fee_kes' => 350, 'estimated_days' => 2, 'courier_partner' => 'G4S'],
            ['name' => 'Kirinyaga', 'delivery_fee_kes' => 400, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Embu', 'delivery_fee_kes' => 400, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Tharaka Nithi', 'delivery_fee_kes' => 500, 'estimated_days' => 4, 'courier_partner' => 'G4S'],
            ['name' => 'Isiolo', 'delivery_fee_kes' => 600, 'estimated_days' => 4, 'courier_partner' => 'Wells Fargo'],
            ['name' => 'Marsabit', 'delivery_fee_kes' => 800, 'estimated_days' => 5, 'courier_partner' => 'Wells Fargo'],
            ['name' => 'Samburu', 'delivery_fee_kes' => 700, 'estimated_days' => 5, 'courier_partner' => 'Wells Fargo'],
            ['name' => 'Trans Nzoia', 'delivery_fee_kes' => 400, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'West Pokot', 'delivery_fee_kes' => 600, 'estimated_days' => 4, 'courier_partner' => 'Wells Fargo'],
            ['name' => 'Baringo', 'delivery_fee_kes' => 500, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Elgeyo Marakwet', 'delivery_fee_kes' => 500, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Nandi', 'delivery_fee_kes' => 400, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Kericho', 'delivery_fee_kes' => 400, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Bomet', 'delivery_fee_kes' => 450, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Kakamega', 'delivery_fee_kes' => 400, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Vihiga', 'delivery_fee_kes' => 450, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Bungoma', 'delivery_fee_kes' => 450, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Busia', 'delivery_fee_kes' => 500, 'estimated_days' => 4, 'courier_partner' => 'G4S'],
            ['name' => 'Siaya', 'delivery_fee_kes' => 450, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Homa Bay', 'delivery_fee_kes' => 500, 'estimated_days' => 4, 'courier_partner' => 'G4S'],
            ['name' => 'Migori', 'delivery_fee_kes' => 500, 'estimated_days' => 4, 'courier_partner' => 'G4S'],
            ['name' => 'Kisii', 'delivery_fee_kes' => 400, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Nyamira', 'delivery_fee_kes' => 450, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Narok', 'delivery_fee_kes' => 500, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
            ['name' => 'Turkana', 'delivery_fee_kes' => 800, 'estimated_days' => 5, 'courier_partner' => 'Wells Fargo'],
            ['name' => 'Garissa', 'delivery_fee_kes' => 700, 'estimated_days' => 5, 'courier_partner' => 'Wells Fargo'],
            ['name' => 'Wajir', 'delivery_fee_kes' => 800, 'estimated_days' => 5, 'courier_partner' => 'Wells Fargo'],
            ['name' => 'Mandera', 'delivery_fee_kes' => 800, 'estimated_days' => 5, 'courier_partner' => 'Wells Fargo'],
            ['name' => 'Tana River', 'delivery_fee_kes' => 700, 'estimated_days' => 5, 'courier_partner' => 'Wells Fargo'],
            ['name' => 'Lamu', 'delivery_fee_kes' => 600, 'estimated_days' => 4, 'courier_partner' => 'Wells Fargo'],
            ['name' => 'Taita Taveta', 'delivery_fee_kes' => 500, 'estimated_days' => 4, 'courier_partner' => 'G4S'],
            ['name' => 'Kitui', 'delivery_fee_kes' => 500, 'estimated_days' => 4, 'courier_partner' => 'G4S'],
            ['name' => 'Makueni', 'delivery_fee_kes' => 450, 'estimated_days' => 3, 'courier_partner' => 'G4S'],
        ];

        $this->db->table('counties')->insertBatch($counties);

        // Seed Admin User
        $this->db->table('users')->insert([
            'username'      => 'kickscultureke',
            'email'         => 'admin@kickscultureke.co.ke',
            'phone'         => '254700000000',
            'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
            'role'          => 'admin',
            'county_id'     => 1,
            'kickscore'     => 500,
            'seller_tier'   => 'legend',
            'mpesa_number'  => '254700000000',
            'bio'           => 'Official KicksCultureKE marketplace account',
        ]);

        // Seed Sample Products
        $products = [
            ['seller_id' => 1, 'name' => 'Air Jordan 4 Retro "Military Black"', 'slug' => 'air-jordan-4-military-black', 'brand' => 'Air Jordan', 'colorway' => 'Black/White', 'sku' => 'DH6927-111', 'price_kes' => 24500, 'price_usd' => 189, 'condition_rating' => 'ds', 'sizes_available' => '7,7.5,8,8.5,9,9.5,10,10.5,11,12,13', 'gender' => 'men', 'description' => 'The Air Jordan 4 Military Black features a white leather upper with dark neutral grey and black accents. Clean and versatile colourway perfect for any fit.', 'verified' => 1, 'discount_pct' => 0, 'status' => 'active', 'views' => 1250],
            ['seller_id' => 1, 'name' => 'Nike Dunk Low "Panda"', 'slug' => 'nike-dunk-low-panda', 'brand' => 'Nike', 'colorway' => 'Black/White', 'sku' => 'DD1391-100', 'price_kes' => 14500, 'price_usd' => 112, 'condition_rating' => 'ds', 'sizes_available' => '6,7,8,9,10,11', 'gender' => 'unisex', 'description' => 'The Nike Dunk Low Panda features a black and white leather upper. The most popular Dunk colourway — perfect everyday sneaker.', 'verified' => 1, 'discount_pct' => 10, 'status' => 'active', 'views' => 2100],
            ['seller_id' => 1, 'name' => 'Adidas Yeezy Boost 350 V2 "Zebra"', 'slug' => 'yeezy-350-v2-zebra', 'brand' => 'Adidas', 'colorway' => 'White/Core Black/Red', 'sku' => 'CP9654', 'price_kes' => 28000, 'price_usd' => 216, 'condition_rating' => 'ds', 'sizes_available' => '7,8,9,10,11,12', 'gender' => 'unisex', 'description' => 'The Adidas Yeezy Boost 350 V2 Zebra features a white and black Primeknit upper with SPLY-350 branding and full-length Boost cushioning.', 'verified' => 1, 'discount_pct' => 0, 'status' => 'active', 'views' => 980],
            ['seller_id' => 1, 'name' => 'New Balance 2002R "Protection Pack"', 'slug' => 'nb-2002r-protection-pack', 'brand' => 'New Balance', 'colorway' => 'Rain Cloud', 'sku' => 'M2002RDA', 'price_kes' => 19500, 'price_usd' => 150, 'condition_rating' => 'ds', 'sizes_available' => '7,8,9,10,11', 'gender' => 'men', 'description' => 'The New Balance 2002R Protection Pack in Rain Cloud features a deconstructed mesh and suede upper with N-ERGY cushioning.', 'verified' => 0, 'discount_pct' => 0, 'status' => 'active', 'views' => 650],
            ['seller_id' => 1, 'name' => 'Air Jordan 1 Retro High OG "Chicago"', 'slug' => 'aj1-retro-high-og-chicago', 'brand' => 'Air Jordan', 'colorway' => 'Varsity Red/White/Black', 'sku' => '555088-101', 'price_kes' => 45000, 'price_usd' => 347, 'condition_rating' => 'ds', 'sizes_available' => '8,9,10,11', 'gender' => 'men', 'description' => 'The iconic Air Jordan 1 Chicago — the sneaker that started it all. Red, white, and black leather construction.', 'verified' => 1, 'discount_pct' => 0, 'status' => 'active', 'views' => 3200],
            ['seller_id' => 1, 'name' => 'Nike Air Max 1 "Safari"', 'slug' => 'am1-safari', 'brand' => 'Nike', 'colorway' => 'Safari/Kumquat', 'sku' => 'AR4583-800', 'price_kes' => 18000, 'price_usd' => 139, 'condition_rating' => 'ds', 'sizes_available' => '7.5,8,8.5,9,9.5,10,10.5', 'gender' => 'men', 'description' => 'Nike Air Max 1 Safari featuring the iconic atmos safari print. A collab that changed sneaker culture.', 'verified' => 1, 'discount_pct' => 15, 'status' => 'active', 'views' => 890],
            ['seller_id' => 1, 'name' => 'Adidas Samba OG "Core Black"', 'slug' => 'samba-og-core-black', 'brand' => 'Adidas', 'colorway' => 'Core Black/Cloud White/Gum', 'sku' => 'B75807', 'price_kes' => 15000, 'price_usd' => 116, 'condition_rating' => 'ds', 'sizes_available' => '6,7,8,9,10,11,12', 'gender' => 'unisex', 'description' => 'The Adidas Samba OG in Core Black — timeless indoor soccer style with leather upper and gum sole.', 'verified' => 0, 'discount_pct' => 0, 'status' => 'active', 'views' => 1560],
            ['seller_id' => 1, 'name' => 'ASICS Gel-Kayano 14 "Silver"', 'slug' => 'gel-kayano-14-silver', 'brand' => 'ASICS', 'colorway' => 'White/Pure Silver', 'sku' => '1201A019-104', 'price_kes' => 22000, 'price_usd' => 170, 'condition_rating' => 'ds', 'sizes_available' => '7,8,9,10,11', 'gender' => 'men', 'description' => 'ASICS Gel-Kayano 14 in Silver — futuristic running design with GEL cushioning technology. Y2K vibes.', 'verified' => 1, 'discount_pct' => 0, 'status' => 'active', 'views' => 420],
            ['seller_id' => 1, 'name' => 'Nike Air Force 1 Low "White"', 'slug' => 'af1-low-white', 'brand' => 'Nike', 'colorway' => 'White/White', 'sku' => '315122-111', 'price_kes' => 12500, 'price_usd' => 96, 'condition_rating' => 'ds', 'sizes_available' => '6,7,8,9,10,11,12,13', 'gender' => 'unisex', 'description' => 'The classic Nike Air Force 1 Low in triple white. The most iconic sneaker of all time. A must-have in every collection.', 'verified' => 1, 'discount_pct' => 0, 'status' => 'active', 'views' => 4500],
            ['seller_id' => 1, 'name' => 'Converse Chuck Taylor All Star "Black"', 'slug' => 'converse-chuck-taylor-black', 'brand' => 'Converse', 'colorway' => 'Black/White', 'sku' => 'M9160C', 'price_kes' => 7500, 'price_usd' => 58, 'condition_rating' => 'ds', 'sizes_available' => '6,7,8,9,10,11', 'gender' => 'unisex', 'description' => 'The original Chuck Taylor All Star high-top in classic black canvas. Timeless streetwear essential.', 'verified' => 0, 'discount_pct' => 0, 'status' => 'active', 'views' => 890],
            ['seller_id' => 1, 'name' => 'Jordan 3 Retro "White Cement"', 'slug' => 'jordan-3-white-cement', 'brand' => 'Air Jordan', 'colorway' => 'White/Fire Red/Cement Grey/Black', 'sku' => 'DN3707-100', 'price_kes' => 27000, 'price_usd' => 208, 'condition_rating' => 'ds', 'sizes_available' => '8,9,10,11,12', 'gender' => 'men', 'description' => 'The Air Jordan 3 White Cement Reimagined. Tinker Hatfield\'s masterpiece with elephant print detailing.', 'verified' => 1, 'discount_pct' => 0, 'status' => 'active', 'views' => 1800],
            ['seller_id' => 1, 'name' => 'Puma Suede Classic XXI "Black"', 'slug' => 'puma-suede-classic-black', 'brand' => 'Puma', 'colorway' => 'Puma Black/White', 'sku' => '374915-01', 'price_kes' => 9500, 'price_usd' => 73, 'condition_rating' => 'ds', 'sizes_available' => '7,8,9,10,11', 'gender' => 'unisex', 'description' => 'The Puma Suede Classic — iconic B-boy sneaker since the 80s. Clean suede upper with the formstrip.', 'verified' => 0, 'discount_pct' => 20, 'status' => 'active', 'views' => 320],
        ];

        $this->db->table('products')->insertBatch($products);

        // Seed Drops
        $drops = [
            ['name' => 'Air Jordan 4 Retro "Military Black" 2025', 'slug' => 'aj4-military-black-2025', 'brand' => 'Air Jordan', 'release_date' => date('Y-m-d 09:00:00', strtotime('+3 days')), 'retail_price_kes' => 24500, 'resell_estimate_kes' => 35000, 'hype_level' => 'hot', 'raffle_eligible' => 1],
            ['name' => 'Nike Dunk Low "Panda" 2025 Restock', 'slug' => 'dunk-low-panda-2025', 'brand' => 'Nike', 'release_date' => date('Y-m-d 09:00:00', strtotime('+5 days')), 'retail_price_kes' => 14500, 'resell_estimate_kes' => 18000, 'hype_level' => 'cool', 'raffle_eligible' => 0],
            ['name' => 'Adidas Samba OG "Core Black" Restock', 'slug' => 'samba-og-restock-2025', 'brand' => 'Adidas', 'release_date' => date('Y-m-d 09:00:00', strtotime('+7 days')), 'retail_price_kes' => 15000, 'resell_estimate_kes' => 20000, 'hype_level' => 'hot', 'raffle_eligible' => 0],
            ['name' => 'Air Jordan 1 Retro High OG "Chicago" 2025', 'slug' => 'aj1-chicago-2025', 'brand' => 'Air Jordan', 'release_date' => date('Y-m-d 09:00:00', strtotime('+10 days')), 'retail_price_kes' => 22000, 'resell_estimate_kes' => 55000, 'hype_level' => 'grail', 'raffle_eligible' => 1],
            ['name' => 'New Balance 2002R "Protection Pack" Restock', 'slug' => 'nb-2002r-restock-2025', 'brand' => 'New Balance', 'release_date' => date('Y-m-d 09:00:00', strtotime('+12 days')), 'retail_price_kes' => 19500, 'resell_estimate_kes' => 25000, 'hype_level' => 'electric', 'raffle_eligible' => 1],
            ['name' => 'Nike Air Max 1 "Safari" OG Restock', 'slug' => 'am1-safari-og-2025', 'brand' => 'Nike', 'release_date' => date('Y-m-d 09:00:00', strtotime('+15 days')), 'retail_price_kes' => 18000, 'resell_estimate_kes' => 28000, 'hype_level' => 'electric', 'raffle_eligible' => 0],
        ];

        $this->db->table('drops')->insertBatch($drops);
    }
}
