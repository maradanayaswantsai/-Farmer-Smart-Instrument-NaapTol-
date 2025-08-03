<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tool;

class ToolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tools = [
            // Heavy Machinery
            [
                'name' => 'Modern Tractor',
                'description' => 'High-performance farming tractor with advanced features for efficient field operations. Includes GPS guidance, climate-controlled cabin, and automatic transmission.',
                'price' => 75000.00,
                'stock' => 5,
                'category' => 'Heavy Machinery',
                'image' => 'tractor.jpg',
                'status' => 'available'
            ],
            [
                'name' => 'Smart Harvester',
                'description' => 'Intelligent crop harvester with yield monitoring and automatic adjustments. Features include real-time data analytics and precision cutting systems.',
                'price' => 95000.00,
                'stock' => 3,
                'category' => 'Heavy Machinery',
                'image' => 'harvester.jpg',
                'status' => 'available'
            ],
            // Seeds
            [
                'name' => 'Wheat Seeds',
                'description' => 'Premium wheat seeds for high-yield crops. Suitable for a variety of climates.',
                'price' => 1200.00,
                'stock' => 100,
                'category' => 'Seeds',
                'image' => 'wheat_seeds.jpg',
                'status' => 'available'
            ],
            [
                'name' => 'Rice Seeds',
                'description' => 'High-quality rice seeds for paddy fields. Excellent germination rate.',
                'price' => 1400.00,
                'stock' => 80,
                'category' => 'Seeds',
                'image' => 'rice_seeds.jpg',
                'status' => 'available'
            ],
            [
                'name' => 'Vegetable Seeds',
                'description' => 'Mixed vegetable seeds pack (tomato, brinjal, carrot, and more) for kitchen gardens.',
                'price' => 900.00,
                'stock' => 120,
                'category' => 'Seeds',
                'image' => 'vegetable_seeds.jpg',
                'status' => 'available'
            ],
            [
                'name' => 'Oil Seeds',
                'description' => 'Sunflower, mustard, and groundnut seeds for oil extraction.',
                'price' => 1100.00,
                'stock' => 60,
                'category' => 'Seeds',
                'image' => 'oil_seeds.jpg',
                'status' => 'available'
            ],
            // Fertilizer
            [
                'name' => 'Urea Fertilizer',
                'description' => 'Provides nitrogen for rapid plant growth.',
                'price' => 800.00,
                'stock' => 50,
                'category' => 'Fertilizer',
                'image' => 'urea.jpg',
                'status' => 'available'
            ],
            [
                'name' => 'Organic Compost',
                'description' => 'Eco-friendly organic compost for soil enrichment and plant growth.',
                'price' => 500.00,
                'stock' => 50,
                'category' => 'Fertilizer',
                'image' => 'organic_compost.jpg',
                'status' => 'available'
            ],
            [
                'name' => 'NPK Fertilizer',
                'description' => 'Balanced NPK fertilizer (20-20-20) for all crops.',
                'price' => 800.00,
                'stock' => 40,
                'category' => 'Fertilizer',
                'image' => 'npk_fertilizer.jpg',
                'status' => 'available'
            ],
            // Saplings
            [
                'name' => 'Fruit Sapling',
                'description' => 'Healthy mango sapling for orchards and gardens.',
                'price' => 300.00,
                'stock' => 40,
                'category' => 'Saplings',
                'image' => 'mango_sapling.jpg',
                'status' => 'available'
            ],
            [
                'name' => 'Mango Sapling',
                'description' => 'Healthy mango sapling, ready for plantation.',
                'price' => 150.00,
                'stock' => 30,
                'category' => 'Saplings',
                'image' => 'mango_sapling.jpg',
                'status' => 'available'
            ],
            [
                'name' => 'Neem Sapling',
                'description' => 'Fast-growing neem sapling for shade and medicinal uses.',
                'price' => 100.00,
                'stock' => 25,
                'category' => 'Saplings',
                'image' => 'neem_sapling.jpg',
                'status' => 'available'
            ],
            // Equipment
            [
                'name' => 'Irrigation Pump',
                'description' => 'Delivers water efficiently to fields.',
                'price' => 4500.00,
                'stock' => 10,
                'category' => 'Equipment',
                'image' => 'pump.jpg',
                'status' => 'available'
            ],
            [
                'name' => 'Hand Trowel',
                'description' => 'Durable hand trowel for gardening and planting.',
                'price' => 120.00,
                'stock' => 60,
                'category' => 'Equipment',
                'image' => 'hand_trowel.jpg',
                'status' => 'available'
            ],
            [
                'name' => 'Watering Can',
                'description' => 'Plastic watering can with 5L capacity.',
                'price' => 200.00,
                'stock' => 40,
                'category' => 'Equipment',
                'image' => 'watering_can.jpg',
                'status' => 'available'
            ],
            [
                'name' => 'Precision Planter',
                'description' => 'Advanced seed planting system with individual row control and variable rate technology. Ensures optimal seed spacing and depth.',
                'price' => 45000.00,
                'stock' => 15,
                'category' => 'Heavy Machinery',
                'image' => 'planter.jpg',
                'status' => 'available'
            ],
            [
                'name' => 'Seed Drill',
                'description' => 'Precise seed placement tool with adjustable depth control and row spacing.',
                'price' => 35000.00,
                'stock' => 10,
                'category' => 'Heavy Machinery',
                'image' => 'seeddrill.jpg',
                'status' => 'available'
            ],
            [
                'name' => 'Sprayer',
                'description' => 'Advanced spraying equipment for pesticides and fertilizers with uniform coverage.',
                'price' => 15000.00,
                'stock' => 25,
                'category' => 'Heavy Machinery',
                'image' => 'sprayer.jpg',
                'status' => 'available'
            ]
        ];

        foreach ($tools as $tool) {
            Tool::create($tool);
        }
    }
}
