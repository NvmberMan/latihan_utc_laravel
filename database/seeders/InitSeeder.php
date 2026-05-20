<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('payment_methods')->insert([
            ["name" => 'Bank Transfer'],  
            ["name" => 'BTC'],  
            ["name" => 'Credit Card'],
            ["name" => 'Debit Card'],
            ["name" => 'QRIS']
        ]);

        DB::table('events')->insert([
            [
                "event_name" => "LaLaLa Fest 2026",
                "event_location" => "JIExpo Kemayoran",
                "event_date" => '2026-03-15',
                "total_ticket" => 5000
            ],
            [
                "event_name" => "Java Jazz Night",
                "event_location" => "JIExpo Kemayoran",
                "event_date" => '2026-05-10',
                "total_ticket" => 3500
            ],
            [
                "event_name" => "Anime Expo Indonesia",
                "event_location" => "ICE BSD",
                "event_date" => '2026-07-20',
                "total_ticket" => 8000
            ],
            [
                "event_name" => "Startup Summit 2026",
                "event_location" => "The Ritz-Carlton Jakarta",
                "event_date" => '2026-09-05',
                "total_ticket" => 1200
            ],
            [
                "event_name" => "Jakarta Food Festival",
                "event_location" => "Senayan City",
                "event_date" => '2026-11-18',
                "total_ticket" => 4000
            ]
        ]);
    }
}
