<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan ada kategori di DB sebagai fallback
        $defaultCatId = DB::table('categories')->value('id');

        $catDevBoard = DB::table('categories')->where('slug', 'mikrokontroler-dev-board')->value('id') ?? $defaultCatId;
        $catSensor   = DB::table('categories')->where('slug', 'sensor-daya-listrik')->value('id') ?? $defaultCatId;
        $catSmart    = DB::table('categories')->where('slug', 'smart-metering-iot')->value('id') ?? $defaultCatId;
        $catRelay    = DB::table('categories')->where('slug', 'aktuator-modul-kendali')->value('id') ?? $defaultCatId;
        $catWireless = DB::table('categories')->where('slug', 'komunikasi-nirkabel')->value('id') ?? $defaultCatId;

        $items = [
            ['name' => 'ESP32 NodeMCU Wi-Fi + Bluetooth', 'cat' => $catDevBoard, 'price' => 65000, 'weight' => 20],
            ['name' => 'PZEM-004T V3.0 Modul Pengukur Daya AC', 'cat' => $catSensor, 'price' => 125000, 'weight' => 120],
            ['name' => 'INA219 I2C DC Current & Power Monitor', 'cat' => $catSensor, 'price' => 38000, 'weight' => 15],
            ['name' => 'Smart KWh Meter Din Rail WiFi Tuya', 'cat' => $catSmart, 'price' => 215000, 'weight' => 220],
            ['name' => 'Current Transformer Split-Core SCT-013 100A', 'cat' => $catSensor, 'price' => 58000, 'weight' => 95],
            ['name' => 'Raspberry Pi 4 Model B (RAM 4GB)', 'cat' => $catDevBoard, 'price' => 950000, 'weight' => 150],
            ['name' => 'ACS712 30A Current Sensor Module', 'cat' => $catSensor, 'price' => 24000, 'weight' => 15],
            ['name' => 'Relay Module 4 Channel 5V Optocoupler', 'cat' => $catRelay, 'price' => 32000, 'weight' => 80],
            ['name' => 'ZMPT101B Modul Sensor Tegangan AC', 'cat' => $catSensor, 'price' => 28000, 'weight' => 25],
            ['name' => 'LoRa SX1278 433MHz Transceiver Module', 'cat' => $catWireless, 'price' => 78000, 'weight' => 20],
            ['name' => 'Arduino Uno R3 DIP ATmega328P', 'cat' => $catDevBoard, 'price' => 85000, 'weight' => 30],
            ['name' => 'ESP8266 NodeMCU V3 Lolin', 'cat' => $catDevBoard, 'price' => 35000, 'weight' => 15],
            ['name' => 'Modul Voltmeter Amperemeter Digital DC 100V 10A', 'cat' => $catSensor, 'price' => 22000, 'weight' => 20],
            ['name' => 'Solid State Relay SSR-40DA 40A', 'cat' => $catRelay, 'price' => 45000, 'weight' => 105],
            ['name' => 'NRF24L01+ PA LNA Wireless 2.4GHz + Antena', 'cat' => $catWireless, 'price' => 26000, 'weight' => 18],
            ['name' => 'Sonoff Basic WiFi Smart Switch', 'cat' => $catSmart, 'price' => 68000, 'weight' => 60],
            ['name' => 'Step-Down Buck Converter LM2596', 'cat' => $catRelay, 'price' => 12000, 'weight' => 15],
            ['name' => 'Wemos D1 Mini ESP8266', 'cat' => $catDevBoard, 'price' => 29000, 'weight' => 10],
            ['name' => 'HLK-PM01 220V to 5V AC-DC Step Down', 'cat' => $catRelay, 'price' => 25000, 'weight' => 20],
            ['name' => 'Zigbee CC2530 Coordinator Gateway', 'cat' => $catWireless, 'price' => 92000, 'weight' => 25],
        ];

        $products = [];
        for ($i = 0; $i < 20; $i++) {
            $item = $items[$i];
            $products[] = [
                'category_id' => $item['cat'],
                'name'        => $item['name'],
                'slug'        => Str::slug($item['name']) . '-' . Str::random(4),
                'description' => "Modul {$item['name']} kualitas industri untuk kebutuhan riset elektro, otomasi, dan IoT.",
                'price'       => $item['price'],
                'stock'       => rand(15, 120),
                'image'       => 'products/electro-' . ($i + 1) . '.jpg',
                'weight'      => $item['weight'],
                'is_active'   => true,
                'created_at'  => now()->subDays(20 - $i),
                'updated_at'  => now(),
            ];
        }

        DB::table('products')->insert($products);
    }
}