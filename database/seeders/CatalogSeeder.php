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
            ['name' => 'Kopi Susu Gula Aren', 'category' => 'Kopi & teh', 'description' => 'Espresso, susu segar, dan manis gula aren.', 'price' => 22000, 'image_url' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=900&q=85'],
            ['name' => 'Americano', 'category' => 'Kopi & teh', 'description' => 'Espresso dengan air, nikmat panas atau dingin.', 'price' => 18000, 'image_url' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=900&q=85'],
            ['name' => 'Matcha Latte', 'category' => 'Kopi & teh', 'description' => 'Teh matcha lembut dengan susu segar.', 'price' => 25000, 'image_url' => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?auto=format&fit=crop&w=900&q=85'],
            ['name' => 'Es Teh Lemon', 'category' => 'Minuman dingin', 'description' => 'Teh hitam dingin dengan perasan lemon.', 'price' => 15000, 'image_url' => 'https://images.unsplash.com/photo-1681974913878-1c446bac7cf5?auto=format&fit=crop&w=900&q=85'],
            ['name' => 'Chocolate Frappé', 'category' => 'Minuman dingin', 'description' => 'Cokelat dingin creamy dengan es.', 'price' => 24000, 'image_url' => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?auto=format&fit=crop&w=900&q=85'],
            ['name' => 'Air Mineral', 'category' => 'Minuman dingin', 'description' => 'Air mineral botol 600 ml.', 'price' => 8000, 'image_url' => 'https://images.unsplash.com/photo-1595994195534-d5219f02f99f?auto=format&fit=crop&w=900&q=85'],
            ['name' => 'Croissant Butter', 'category' => 'Camilan', 'description' => 'Pastry renyah berlapis dengan butter.', 'price' => 18000, 'image_url' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=900&q=85'],
            ['name' => 'Pisang Cokelat', 'category' => 'Camilan', 'description' => 'Pisang goreng dengan lelehan cokelat.', 'price' => 16000, 'image_url' => 'https://images.unsplash.com/photo-1693082146711-386d48c6de97?auto=format&fit=crop&w=900&q=85'],
            ['name' => 'Roti Panggang Keju', 'category' => 'Camilan', 'description' => 'Roti panggang hangat dengan keju.', 'price' => 20000, 'image_url' => 'https://images.pexels.com/photos/14941252/pexels-photo-14941252.jpeg?auto=compress&cs=tinysrgb&w=900'],
        ];

        foreach ($menu as $item) {
            \App\Models\MenuItem::updateOrCreate(['name' => $item['name']], $item + ['is_available' => true]);
        }

        $branches = [
            [
                'name' => 'UNJ Rawamangun', 'slug' => 'unj-rawamangun',
                'address' => 'Rawamangun, Jakarta Timur', 'city' => 'Jakarta Timur',
            ],
            [
                'name' => 'UI Depok', 'slug' => 'ui-depok',
                'address' => 'Kawasan Universitas Indonesia, Depok', 'city' => 'Depok',
            ],
            [
                'name' => 'Binus Kemanggisan', 'slug' => 'binus-kemanggisan',
                'address' => 'Kemanggisan, Jakarta Barat', 'city' => 'Jakarta Barat',
            ],
            [
                'name' => 'Trisakti Grogol', 'slug' => 'trisakti-grogol',
                'address' => 'Grogol, Jakarta Barat', 'city' => 'Jakarta Barat',
            ],
            [
                'name' => 'UIN Syarif Hidayatullah', 'slug' => 'uin-syarif-hidayatullah',
                'address' => 'Ciputat, Tangerang Selatan', 'city' => 'Tangerang Selatan',
            ],
            [
                'name' => 'Gunadarma Margonda', 'slug' => 'gunadarma-margonda',
                'address' => 'Margonda Raya, Depok', 'city' => 'Depok',
            ],
            [
                'name' => 'IPB Dramaga', 'slug' => 'ipb-dramaga',
                'address' => 'Dramaga, Bogor', 'city' => 'Bogor',
            ],
            [
                'name' => 'UPN Veteran Jakarta', 'slug' => 'upn-veteran-jakarta',
                'address' => 'Pondok Labu, Jakarta Selatan', 'city' => 'Jakarta Selatan',
            ],
        ];

        foreach ($branches as $branchData) {
            $branch = Branch::updateOrCreate(['slug' => $branchData['slug']], $branchData);
            $rooms = [
                ['Focus Pod', 'focus-pod', 'Bilik kaca akustik privat untuk belajar dengan fokus penuh.', 1, ['Panel akustik', 'Wi-Fi cepat', 'Stop kontak'], 20000, 'https://images.pexels.com/photos/27439927/pexels-photo-27439927.jpeg?auto=compress&cs=tinysrgb&w=1000'],
                ['Study Room', 'study-room', 'Ruang hangat dan tenang untuk belajar mandiri atau berdua.', 2, ['Meja belajar', 'Lampu meja', 'Wi-Fi cepat'], 35000, 'https://images.pexels.com/photos/39974690/pexels-photo-39974690.jpeg?auto=compress&cs=tinysrgb&w=1000'],
                ['Group Meeting Room', 'group-meeting-room', 'Ruang kolaborasi untuk diskusi dan presentasi kelompok.', 6, ['Layar presentasi', 'Whiteboard', 'Kopi & teh'], 75000, 'https://images.pexels.com/photos/18033206/pexels-photo-18033206.jpeg?auto=compress&cs=tinysrgb&w=1000'],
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
                        'image_url' => str_starts_with($photo, 'https://') ? $photo : 'https://images.unsplash.com/'.$photo.'?auto=format&fit=crop&w=1000&q=80',
                        'is_active' => true,
                    ],
                );
            }
        }
    }
}
