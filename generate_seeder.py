import json
import random

cities = [
    ("Casablanca", 33.5731, -7.5898), ("Rabat", 34.0209, -6.8416), ("Marrakech", 31.6295, -7.9811),
    ("Fes", 34.0331, -5.0003), ("Tangier", 35.7595, -5.8340), ("Agadir", 30.4278, -9.5981),
    ("Meknes", 33.8925, -5.5586), ("Oujda", 34.6814, -1.9086), ("Kenitra", 34.2610, -6.5802),
    ("Tetouan", 35.5785, -5.3684), ("Safi", 32.2994, -9.2372), ("Mohammedia", 33.6853, -7.3847),
    ("Khouribga", 32.8805, -6.9063), ("Beni Mellal", 32.3373, -6.3498), ("El Jadida", 33.2311, -8.5007),
    ("Taza", 34.2100, -4.0100), ("Nador", 35.1667, -2.9333), ("Settat", 33.0010, -7.6166),
    ("Ksar El Kebir", 35.0000, -5.9000), ("Larache", 35.1833, -6.1500), ("Khemisset", 33.8167, -6.0667),
    ("Guelmim", 28.9833, -10.0667), ("Berrechid", 33.2667, -7.5833), ("Oued Zem", 32.8667, -6.5667),
    ("Fkih Ben Salah", 32.5000, -6.7000), ("Taourirt", 34.4000, -2.8833), ("Berkane", 34.9167, -2.3167),
    ("Sidi Slimane", 34.2667, -5.9333), ("Sidi Qacem", 34.2167, -5.7000), ("Khenifra", 32.9333, -5.6667),
    ("Taroudant", 30.4667, -8.8667), ("Essaouira", 31.5167, -9.7667), ("Tiznit", 29.7000, -9.7333),
    ("Ouarzazate", 30.9167, -6.8833), ("Boujdour", 26.1333, -14.4833), ("Tantan", 28.4333, -11.1000),
    ("Midelt", 32.6833, -4.7333), ("Azrou", 33.4333, -5.2167), ("Chefchaouen", 35.1667, -5.2667),
    ("Ifrane", 33.5333, -5.1000), ("Asilah", 35.4667, -6.0333), ("Erfoud", 31.4333, -4.2333),
    ("Merzouga", 31.0969, -4.0125), ("Zagora", 30.3333, -5.8333), ("Tinghir", 31.5167, -5.5333),
    ("Dakhla", 23.6833, -15.9333), ("Laayoune", 27.1500, -13.2000), ("Ait Ben Haddou", 31.0470, -7.1320),
    ("Al Hoceima", 35.2472, -3.9317), ("Oualidia", 32.7303, -9.0416)
]

seeder_code = """<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
"""
for c in cities:
    seeder_code += f"            ['name' => '{c[0]}', 'lat' => {c[1]}, 'lng' => {c[2]}, 'image' => 'https://source.unsplash.com/400x300/?{c[0].replace(' ', '')},morocco', 'created_at' => now(), 'updated_at' => now()],\n"

seeder_code += """        ];
        DB::table('cities')->insert($cities);
    }
}
"""

with open('/mnt/Royma/TAWADA/database/seeders/CitySeeder.php', 'w') as f:
    f.write(seeder_code)

print("CitySeeder created")
