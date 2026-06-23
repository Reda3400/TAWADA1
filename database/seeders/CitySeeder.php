<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            ['name' => 'Casablanca', 'lat' => 33.5731, 'lng' => -7.5898, 'image' => 'https://source.unsplash.com/400x300/?Casablanca,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Rabat', 'lat' => 34.0209, 'lng' => -6.8416, 'image' => 'https://source.unsplash.com/400x300/?Rabat,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Marrakech', 'lat' => 31.6295, 'lng' => -7.9811, 'image' => 'https://source.unsplash.com/400x300/?Marrakech,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Fes', 'lat' => 34.0331, 'lng' => -5.0003, 'image' => 'https://source.unsplash.com/400x300/?Fes,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tangier', 'lat' => 35.7595, 'lng' => -5.834, 'image' => 'https://source.unsplash.com/400x300/?Tangier,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Agadir', 'lat' => 30.4278, 'lng' => -9.5981, 'image' => 'https://source.unsplash.com/400x300/?Agadir,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Meknes', 'lat' => 33.8925, 'lng' => -5.5586, 'image' => 'https://source.unsplash.com/400x300/?Meknes,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Oujda', 'lat' => 34.6814, 'lng' => -1.9086, 'image' => 'https://source.unsplash.com/400x300/?Oujda,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Kenitra', 'lat' => 34.261, 'lng' => -6.5802, 'image' => 'https://source.unsplash.com/400x300/?Kenitra,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tetouan', 'lat' => 35.5785, 'lng' => -5.3684, 'image' => 'https://source.unsplash.com/400x300/?Tetouan,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Safi', 'lat' => 32.2994, 'lng' => -9.2372, 'image' => 'https://source.unsplash.com/400x300/?Safi,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Mohammedia', 'lat' => 33.6853, 'lng' => -7.3847, 'image' => 'https://source.unsplash.com/400x300/?Mohammedia,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Khouribga', 'lat' => 32.8805, 'lng' => -6.9063, 'image' => 'https://source.unsplash.com/400x300/?Khouribga,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Beni Mellal', 'lat' => 32.3373, 'lng' => -6.3498, 'image' => 'https://source.unsplash.com/400x300/?BeniMellal,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'El Jadida', 'lat' => 33.2311, 'lng' => -8.5007, 'image' => 'https://source.unsplash.com/400x300/?ElJadida,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Taza', 'lat' => 34.21, 'lng' => -4.01, 'image' => 'https://source.unsplash.com/400x300/?Taza,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Nador', 'lat' => 35.1667, 'lng' => -2.9333, 'image' => 'https://source.unsplash.com/400x300/?Nador,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Settat', 'lat' => 33.001, 'lng' => -7.6166, 'image' => 'https://source.unsplash.com/400x300/?Settat,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ksar El Kebir', 'lat' => 35.0, 'lng' => -5.9, 'image' => 'https://source.unsplash.com/400x300/?KsarElKebir,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Larache', 'lat' => 35.1833, 'lng' => -6.15, 'image' => 'https://source.unsplash.com/400x300/?Larache,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Khemisset', 'lat' => 33.8167, 'lng' => -6.0667, 'image' => 'https://source.unsplash.com/400x300/?Khemisset,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Guelmim', 'lat' => 28.9833, 'lng' => -10.0667, 'image' => 'https://source.unsplash.com/400x300/?Guelmim,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Berrechid', 'lat' => 33.2667, 'lng' => -7.5833, 'image' => 'https://source.unsplash.com/400x300/?Berrechid,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Oued Zem', 'lat' => 32.8667, 'lng' => -6.5667, 'image' => 'https://source.unsplash.com/400x300/?OuedZem,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Fkih Ben Salah', 'lat' => 32.5, 'lng' => -6.7, 'image' => 'https://source.unsplash.com/400x300/?FkihBenSalah,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Taourirt', 'lat' => 34.4, 'lng' => -2.8833, 'image' => 'https://source.unsplash.com/400x300/?Taourirt,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Berkane', 'lat' => 34.9167, 'lng' => -2.3167, 'image' => 'https://source.unsplash.com/400x300/?Berkane,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sidi Slimane', 'lat' => 34.2667, 'lng' => -5.9333, 'image' => 'https://source.unsplash.com/400x300/?SidiSlimane,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sidi Qacem', 'lat' => 34.2167, 'lng' => -5.7, 'image' => 'https://source.unsplash.com/400x300/?SidiQacem,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Khenifra', 'lat' => 32.9333, 'lng' => -5.6667, 'image' => 'https://source.unsplash.com/400x300/?Khenifra,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Taroudant', 'lat' => 30.4667, 'lng' => -8.8667, 'image' => 'https://source.unsplash.com/400x300/?Taroudant,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Essaouira', 'lat' => 31.5167, 'lng' => -9.7667, 'image' => 'https://source.unsplash.com/400x300/?Essaouira,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tiznit', 'lat' => 29.7, 'lng' => -9.7333, 'image' => 'https://source.unsplash.com/400x300/?Tiznit,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ouarzazate', 'lat' => 30.9167, 'lng' => -6.8833, 'image' => 'https://source.unsplash.com/400x300/?Ouarzazate,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Boujdour', 'lat' => 26.1333, 'lng' => -14.4833, 'image' => 'https://source.unsplash.com/400x300/?Boujdour,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tantan', 'lat' => 28.4333, 'lng' => -11.1, 'image' => 'https://source.unsplash.com/400x300/?Tantan,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Midelt', 'lat' => 32.6833, 'lng' => -4.7333, 'image' => 'https://source.unsplash.com/400x300/?Midelt,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Azrou', 'lat' => 33.4333, 'lng' => -5.2167, 'image' => 'https://source.unsplash.com/400x300/?Azrou,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Chefchaouen', 'lat' => 35.1667, 'lng' => -5.2667, 'image' => 'https://source.unsplash.com/400x300/?Chefchaouen,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ifrane', 'lat' => 33.5333, 'lng' => -5.1, 'image' => 'https://source.unsplash.com/400x300/?Ifrane,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Asilah', 'lat' => 35.4667, 'lng' => -6.0333, 'image' => 'https://source.unsplash.com/400x300/?Asilah,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Erfoud', 'lat' => 31.4333, 'lng' => -4.2333, 'image' => 'https://source.unsplash.com/400x300/?Erfoud,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Merzouga', 'lat' => 31.0969, 'lng' => -4.0125, 'image' => 'https://source.unsplash.com/400x300/?Merzouga,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Zagora', 'lat' => 30.3333, 'lng' => -5.8333, 'image' => 'https://source.unsplash.com/400x300/?Zagora,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tinghir', 'lat' => 31.5167, 'lng' => -5.5333, 'image' => 'https://source.unsplash.com/400x300/?Tinghir,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Dakhla', 'lat' => 23.6833, 'lng' => -15.9333, 'image' => 'https://source.unsplash.com/400x300/?Dakhla,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Laayoune', 'lat' => 27.15, 'lng' => -13.2, 'image' => 'https://source.unsplash.com/400x300/?Laayoune,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ait Ben Haddou', 'lat' => 31.047, 'lng' => -7.132, 'image' => 'https://source.unsplash.com/400x300/?AitBenHaddou,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Al Hoceima', 'lat' => 35.2472, 'lng' => -3.9317, 'image' => 'https://source.unsplash.com/400x300/?AlHoceima,morocco', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Oualidia', 'lat' => 32.7303, 'lng' => -9.0416, 'image' => 'https://source.unsplash.com/400x300/?Oualidia,morocco', 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('cities')->insert($cities);
    }
}
