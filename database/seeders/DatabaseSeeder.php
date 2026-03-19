<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Room;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /* ===== ADMIN USER ===== */
        User::firstOrCreate(
            ['email' => 'admin@newavenue.com'],
            [
                'name'     => 'Hotel Admin',
                'phone'    => '+1 204 000 0000',
                'password' => Hash::make('admin123456'),
                'role'     => 'admin',
            ]
        );

        /* ===== ROOMS ===== */
        $rooms = [
            [
                'name'                => 'Queen Room',
                'tagline'             => 'Perfect for solo travelers or couples',
                'room_type'           => 'standard',
                'weekday_price'       => 99,
                'weekend_price'       => 130,
                'has_weekend_pricing' => true,
                'has_weekly_pricing'  => false,
                'price_per_night'     => 99,
                'description'         => 'Cozy and modern queen room with all the essentials for a comfortable stay. Newly renovated with fresh furnishings and updated bathroom.',
                'ac'      => true,
                'wifi'    => true,
                'tv'      => true,
                'balcony' => false,
                'bed_count' => 1,
                'is_popular' => true,
                'status' => 'available',
            ],
            [
                'name'                => 'King Room',
                'tagline'             => 'Extra space and comfort',
                'room_type'           => 'standard',
                'weekday_price'       => 109,
                'weekend_price'       => 150,
                'has_weekend_pricing' => true,
                'has_weekly_pricing'  => false,
                'price_per_night'     => 109,
                'description'         => 'Spacious king room for the discerning traveller. Enjoy extra comfort with a king-sized bed, modern décor and all amenities included.',
                'ac'      => true,
                'wifi'    => true,
                'tv'      => true,
                'balcony' => false,
                'bed_count' => 1,
                'is_popular' => false,
                'status' => 'available',
            ],
            [
                'name'                => 'Double Bed Room',
                'tagline'             => 'Ideal for families or groups',
                'room_type'           => 'standard',
                'weekday_price'       => 109,
                'weekend_price'       => 160,
                'has_weekend_pricing' => true,
                'has_weekly_pricing'  => false,
                'price_per_night'     => 109,
                'description'         => 'Generous room with two beds — perfect for families or travelling groups. Modern interiors with everything you need for a relaxing stay.',
                'ac'      => true,
                'wifi'    => true,
                'tv'      => true,
                'balcony' => false,
                'bed_count' => 2,
                'is_popular' => false,
                'status' => 'available',
            ],
            [
                'name'                => 'Queen Kitchenette Room',
                'tagline'             => 'Comfort and convenience for longer stays',
                'room_type'           => 'standard',
                'weekday_price'       => 105,
                'weekend_price'       => 140,
                'has_weekend_pricing' => true,
                'has_weekly_pricing'  => false,
                'price_per_night'     => 105,
                'description'         => 'Enjoy the comforts of home with a private kitchenette. Ideal for extended stays and workers. Save on dining with in-room cooking.',
                'ac'      => true,
                'wifi'    => true,
                'tv'      => true,
                'balcony' => false,
                'bed_count' => 1,
                'is_popular' => false,
                'status' => 'available',
            ],
            [
                'name'                => 'Condo Suite',
                'tagline'             => 'Perfect for extended stays and business travellers',
                'room_type'           => 'suite',
                'weekday_price'       => null,
                'weekend_price'       => null,
                'has_weekend_pricing' => false,
                'has_weekly_pricing'  => true,
                'price_per_night'     => 160,
                'weekly_price'        => 950,
                'description'         => 'Full kitchen, living room, private bedroom, bathroom and patio. The ultimate extended-stay option. Perfect for business travellers and long stays.',
                'ac'      => true,
                'wifi'    => true,
                'tv'      => true,
                'balcony' => true,
                'bed_count' => 1,
                'is_popular' => true,
                'status' => 'available',
            ],
        ];

        foreach ($rooms as $room) {
            Room::firstOrCreate(['name' => $room['name']], $room);
        }

        echo "✅ Seeded: 1 admin user + 5 rooms\n";
        echo "Admin login: admin@newavenue.com / admin123456\n";
    }
}
