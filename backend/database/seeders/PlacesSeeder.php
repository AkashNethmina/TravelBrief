<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PlacesSeeder extends Seeder
{
    public function run(): void
    {
        $places = [

            [
                'name' => 'Alagalla Mountain Range',
                'category_id' => 3,
                'distance_km' => 7.7,
                'description' => 'A major mountain range offering scenic, challenging hiking trails.',
                'latitude' => 7.3167,
                'longitude' => 80.5833,
                'opening_times' => 'Open daily, sunrise to sunset',
                'entry_fee' => 'Free',
                'dress_code' => 'Comfortable hiking attire; sturdy footwear required',
                'trail_difficulty' => 'Challenging',
                'photography_rules' => 'Photography permitted; drone use requires prior permit',
                'travel_tips' => 'Start early in the morning to avoid afternoon heat; carry sufficient water and snacks.',
                'thumbnail_path' => null,
            ],

            [
                'name' => 'Meeyan Ella Waterfall',
                'category_id' => 3,
                'distance_km' => 13.8,
                'description' => 'A serene waterfall located along the railway path.',
                'latitude' => 7.3450,
                'longitude' => 80.6120,
                'opening_times' => 'Open daily, 6:00 AM – 6:00 PM',
                'entry_fee' => 'Free',
                'dress_code' => 'Casual; water-friendly footwear recommended',
                'trail_difficulty' => 'Easy',
                'photography_rules' => 'Photography permitted freely',
                'travel_tips' => 'Best visited after rainfall for a fuller cascade; be cautious on slippery rocks near the base.',
                'thumbnail_path' => null,
            ],

            [
                'name' => 'Royal Botanical Gardens Peradeniya',
                'category_id' => 3,
                'distance_km' => 24.5,
                'description' => 'Expansive botanical gardens renowned for diverse plant species and the Orchid House.',
                'latitude' => 7.2681,
                'longitude' => 80.5966,
                'opening_times' => 'Daily, 7:30 AM – 5:30 PM',
                'entry_fee' => 'LKR 1,500 (adults); LKR 200 (children under 12)',
                'dress_code' => 'Smart casual',
                'trail_difficulty' => 'Easy',
                'photography_rules' => 'Personal photography permitted; commercial shoots require written approval',
                'travel_tips' => 'Allocate at least 2–3 hours. Visit the Orchid House and the giant Javan fig tree. Avoid public holidays as it gets crowded.',
                'thumbnail_path' => null,
            ],

            [
                'name' => 'Pinnawala Elephant Orphanage & Zoo',
                'category_id' => 4,
                'distance_km' => 14.4,
                'description' => 'A conservation facility featuring an open-air zoo and daily elephant bathing.',
                'latitude' => 7.3014,
                'longitude' => 80.3853,
                'opening_times' => 'Daily, 8:30 AM – 5:30 PM; bathing sessions at 10:00 AM and 2:00 PM',
                'entry_fee' => 'LKR 3,000 (adults); LKR 1,500 (children under 12)',
                'dress_code' => 'Casual; closed-toe shoes recommended',
                'trail_difficulty' => 'Easy',
                'photography_rules' => 'Photography permitted; flash photography near elephants is prohibited',
                'travel_tips' => 'Arrive before bathing sessions for the best experience. Do not feed the elephants without authorisation.',
                'thumbnail_path' => null,
            ],

            [
                'name' => 'Nelligala Int. Buddhist Centre',
                'category_id' => 2,
                'distance_km' => 22.8,
                'description' => 'A hilltop Buddhist centre offering panoramic views and religious worship.',
                'latitude' => 7.3378,
                'longitude' => 80.6711,
                'opening_times' => 'Daily, 6:00 AM – 8:00 PM',
                'entry_fee' => 'Free; donations welcome',
                'dress_code' => 'Modest dress required; shoulders and knees must be covered.',
                'trail_difficulty' => 'Moderate',
                'photography_rules' => 'Photography permitted outside the shrine rooms; no photography during active worship',
                'travel_tips' => 'Remove footwear before entering temple premises. The panoramic view from the top is best at sunrise.',
                'thumbnail_path' => null,
            ],

            [
                'name' => 'National Railway Museum',
                'category_id' => 5,
                'distance_km' => 18.0,
                'description' => 'A museum dedicated to the history and evolution of Sri Lanka\'s railways.',
                'latitude' => 7.2906,
                'longitude' => 80.6337,
                'opening_times' => 'Tuesday – Sunday, 9:00 AM – 5:00 PM',
                'entry_fee' => 'LKR 500 (adults); LKR 100 (children)',
                'dress_code' => 'Smart casual',
                'trail_difficulty' => 'Easy',
                'photography_rules' => 'Personal photography permitted; tripods require prior approval',
                'travel_tips' => 'Guided tours are available on weekends.',
                'thumbnail_path' => null,
            ],

            [
                'name' => 'Dawson Tower',
                'category_id' => 5,
                'distance_km' => 18.3,
                'description' => 'A colonial era monument commemorating road construction to Kandy.',
                'latitude' => 7.3250,
                'longitude' => 80.5490,
                'opening_times' => 'Open daily',
                'entry_fee' => 'Free',
                'dress_code' => 'No restrictions',
                'trail_difficulty' => 'Easy',
                'photography_rules' => 'Photography freely permitted',
                'travel_tips' => 'A quick 15-minute stop suitable for all ages.',
                'thumbnail_path' => null,
            ],

            [
                'name' => 'Geragama Tea Factory',
                'category_id' => 6,
                'distance_km' => 19.8,
                'description' => 'A functioning tea factory that provides educational processing tours.',
                'latitude' => 7.3542,
                'longitude' => 80.7023,
                'opening_times' => 'Monday – Saturday, 8:00 AM – 4:00 PM',
                'entry_fee' => 'LKR 800 per person',
                'dress_code' => 'Closed-toe shoes required',
                'trail_difficulty' => 'Easy',
                'photography_rules' => 'Photography permitted in designated areas',
                'travel_tips' => 'Book the tour in advance during peak season.',
                'thumbnail_path' => null,
            ],

            [
                'name' => 'Balana Fort',
                'category_id' => 5,
                'distance_km' => 14.6,
                'description' => 'Historic ruins of a vital Kandyan kingdom stronghold.',
                'latitude' => 7.3089,
                'longitude' => 80.5267,
                'opening_times' => 'Open daily, sunrise to sunset',
                'entry_fee' => 'Free',
                'dress_code' => 'Casual; sturdy footwear recommended',
                'trail_difficulty' => 'Moderate',
                'photography_rules' => 'Photography freely permitted',
                'travel_tips' => 'Watch your footing on old stone walls.',
                'thumbnail_path' => null,
            ],

            [
                'name' => 'Ranawana Purana Rajamaha Viharaya',
                'category_id' => 2,
                'distance_km' => 22.1,
                'description' => 'An ancient and historically significant Buddhist temple.',
                'latitude' => 7.3701,
                'longitude' => 80.6489,
                'opening_times' => 'Daily, 6:00 AM – 9:00 PM',
                'entry_fee' => 'Free',
                'dress_code' => 'Modest dress required',
                'trail_difficulty' => 'Easy',
                'photography_rules' => 'Photography permitted respectfully',
                'travel_tips' => 'Visit on a Poya day to experience ceremonies.',
                'thumbnail_path' => null,
            ],

        ];

        foreach ($places as $place) {
            DB::table('places')->updateOrInsert(
                ['slug' => Str::slug($place['name'])],
                [
                    'category_id' => $place['category_id'],
                    'name' => $place['name'],
                    'slug' => Str::slug($place['name']),
                    'description' => $place['description'],
                    'distance_km' => $place['distance_km'],
                    'latitude' => $place['latitude'],
                    'longitude' => $place['longitude'],
                    'opening_times' => $place['opening_times'],
                    'entry_fee' => $place['entry_fee'],
                    'dress_code' => $place['dress_code'],
                    'trail_difficulty' => $place['trail_difficulty'],
                    'photography_rules' => $place['photography_rules'],
                    'travel_tips' => $place['travel_tips'],
                    'thumbnail_path' => $place['thumbnail_path'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $this->command->info('Places seeded successfully!');
    }
}