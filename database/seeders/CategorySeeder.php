<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Mikrokontroler & Dev Board', 'description' => 'ESP32, Arduino, Raspberry Pi, dan modul development'],
            ['name' => 'Sensor Daya & Listrik', 'description' => 'Sensor PZEM, INA219, CT clamp, dan voltmeter/amperemeter'],
            ['name' => 'Smart Metering & IoT', 'description' => 'Modul kWh meter digital, Wi-Fi Tuya, dan gateway komunikasi'],
            ['name' => 'Aktuator & Modul Kendali', 'description' => 'Relay, MOSFET driver, dan modul sakelar otomatis'],
            ['name' => 'Komunikasi Nirkabel', 'description' => 'LoRa, Zigbee, NRF24L01, dan transceiver jarak jauh'],
        ];

        foreach ($categories as $cat) {
            DB::table('categories')->insert([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'description' => $cat['description'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}