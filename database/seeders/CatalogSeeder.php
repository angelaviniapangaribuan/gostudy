<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Room;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $menu = [
            ['name' => 'Kopi Susu Gula Aren', 'category' => 'Kopi & teh', 'description' => 'Espresso, susu segar, dan manis gula aren.', 'price' => 22000],
            ['name' => 'Americano', 'category' => 'Kopi & teh', 'description' => 'Espresso dengan air, nikmat panas atau dingin.', 'price' => 18000],
            ['name' => 'Matcha Latte', 'category' => 'Kopi & teh', 'description' => 'Teh matcha lembut dengan susu segar.', 'price' => 25000],
            ['name' => 'Es Teh Lemon', 'category' => 'Minuman dingin', 'description' => 'Teh hitam dingin dengan perasan lemon.', 'price' => 15000],
            ['name' => 'Chocolate Frappé', 'category' => 'Minuman dingin', 'description' => 'Cokelat dingin creamy dengan es.', 'price' => 24000],
            ['name' => 'Air Mineral', 'category' => 'Minuman dingin', 'description' => 'Air mineral botol 600 ml.', 'price' => 8000],
            ['name' => 'Croissant Butter', 'category' => 'Camilan', 'description' => 'Pastry renyah berlapis dengan butter.', 'price' => 18000],
            ['name' => 'Pisang Cokelat', 'category' => 'Camilan', 'description' => 'Pisang goreng dengan lelehan cokelat.', 'price' => 16000],
            ['name' => 'Roti Panggang Keju', 'category' => 'Camilan', 'description' => 'Roti panggang hangat dengan keju.', 'price' => 20000],
        ];

        foreach ($menu as $item) {
            \App\Models\MenuItem::updateOrCreate(['name' => $item['name']], $item + ['is_available' => true]);
        }

        $branches = [
            [
                'name' => 'UNJ Rawamangun', 'slug' => 'unj-rawamangun',
                'address' => 'Rawamangun, Jakarta Timur', 'city' => 'Jakarta',
            ],
            [
                'name' => 'UI Depok', 'slug' => 'ui-depok',
                'address' => 'Kawasan Universitas Indonesia, Depok', 'city' => 'Depok',
            ],
        ];

        foreach ($branches as $branchData) {
            $branch = Branch::updateOrCreate(['slug' => $branchData['slug']], $branchData);
            $rooms = [
                ['Focus Pod', 'focus-pod', 'Ruang privat untuk belajar dengan fokus penuh.', 1, ['Kedap suara', 'Wi-Fi cepat', 'Stop kontak'], 20000, 'photo-1497366754035-f200968a6e72'],
                ['Study Room', 'study-room', 'Ruang nyaman untuk belajar mandiri atau berdua.', 2, ['Meja ergonomis', 'Whiteboard', 'Wi-Fi cepat'], 35000, 'photo-1497366216548-37526070297c'],
                ['Group Meeting Room', 'group-meeting-room', 'Ruang kolaborasi untuk diskusi dan presentasi kelompok.', 6, ['Layar presentasi', 'Whiteboard', 'Kopi & teh'], 75000, 'photo-1517502884422-41ea4866d71c'],
            ];

            foreach ($rooms as [$name, $slug, $description, $capacity, $facilities, $price, $photo]) {
                Room::updateOrCreate(
                    ['slug' => $slug.'-'.$branch->slug],
                    [
                        'branch_id' => $branch->id,
                        'name' => $name,
                        'description' => $description,
                        'capacity' => $capacity,
                        'facilities' => $facilities,
                        'price_per_hour' => $price,
                        'image_url' => 'https://images.unsplash.com/'.$photo.'?auto=format&fit=crop&w=1000&q=80',
                        'is_active' => true,
                    ],
                );
            }
        }
    }
}
