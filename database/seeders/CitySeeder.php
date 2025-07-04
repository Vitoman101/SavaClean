<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            // Western Europe - Germany
            ['name' => 'Berlin', 'country_code' => 'DE', 'sort_order' => 1],
            ['name' => 'Munich', 'country_code' => 'DE', 'sort_order' => 2],
            ['name' => 'Hamburg', 'country_code' => 'DE', 'sort_order' => 3],
            ['name' => 'Frankfurt', 'country_code' => 'DE', 'sort_order' => 4],
            ['name' => 'Cologne', 'country_code' => 'DE', 'sort_order' => 5],
            
            // France
            ['name' => 'Paris', 'country_code' => 'FR', 'sort_order' => 10],
            ['name' => 'Lyon', 'country_code' => 'FR', 'sort_order' => 11],
            ['name' => 'Marseille', 'country_code' => 'FR', 'sort_order' => 12],
            ['name' => 'Nice', 'country_code' => 'FR', 'sort_order' => 13],
            ['name' => 'Toulouse', 'country_code' => 'FR', 'sort_order' => 14],
            
            // United Kingdom
            ['name' => 'London', 'country_code' => 'GB', 'sort_order' => 20],
            ['name' => 'Manchester', 'country_code' => 'GB', 'sort_order' => 21],
            ['name' => 'Birmingham', 'country_code' => 'GB', 'sort_order' => 22],
            ['name' => 'Glasgow', 'country_code' => 'GB', 'sort_order' => 23],
            ['name' => 'Edinburgh', 'country_code' => 'GB', 'sort_order' => 24],
            
            // Spain
            ['name' => 'Madrid', 'country_code' => 'ES', 'sort_order' => 30],
            ['name' => 'Barcelona', 'country_code' => 'ES', 'sort_order' => 31],
            ['name' => 'Valencia', 'country_code' => 'ES', 'sort_order' => 32],
            ['name' => 'Seville', 'country_code' => 'ES', 'sort_order' => 33],
            ['name' => 'Bilbao', 'country_code' => 'ES', 'sort_order' => 34],
            
            // Italy
            ['name' => 'Rome', 'country_code' => 'IT', 'sort_order' => 40],
            ['name' => 'Milan', 'country_code' => 'IT', 'sort_order' => 41],
            ['name' => 'Naples', 'country_code' => 'IT', 'sort_order' => 42],
            ['name' => 'Florence', 'country_code' => 'IT', 'sort_order' => 43],
            ['name' => 'Venice', 'country_code' => 'IT', 'sort_order' => 44],
            
            // Netherlands
            ['name' => 'Amsterdam', 'country_code' => 'NL', 'sort_order' => 50],
            ['name' => 'Rotterdam', 'country_code' => 'NL', 'sort_order' => 51],
            ['name' => 'The Hague', 'country_code' => 'NL', 'sort_order' => 52],
            ['name' => 'Utrecht', 'country_code' => 'NL', 'sort_order' => 53],
            
            // Northern Europe - Sweden
            ['name' => 'Stockholm', 'country_code' => 'SE', 'sort_order' => 60],
            ['name' => 'Gothenburg', 'country_code' => 'SE', 'sort_order' => 61],
            ['name' => 'Malmö', 'country_code' => 'SE', 'sort_order' => 62],
            
            // Norway
            ['name' => 'Oslo', 'country_code' => 'NO', 'sort_order' => 70],
            ['name' => 'Bergen', 'country_code' => 'NO', 'sort_order' => 71],
            ['name' => 'Trondheim', 'country_code' => 'NO', 'sort_order' => 72],
            
            // Denmark
            ['name' => 'Copenhagen', 'country_code' => 'DK', 'sort_order' => 80],
            ['name' => 'Aarhus', 'country_code' => 'DK', 'sort_order' => 81],
            ['name' => 'Odense', 'country_code' => 'DK', 'sort_order' => 82],
            
            // Finland
            ['name' => 'Helsinki', 'country_code' => 'FI', 'sort_order' => 90],
            ['name' => 'Tampere', 'country_code' => 'FI', 'sort_order' => 91],
            ['name' => 'Turku', 'country_code' => 'FI', 'sort_order' => 92],
            
            // Eastern Europe - Poland
            ['name' => 'Warsaw', 'country_code' => 'PL', 'sort_order' => 100],
            ['name' => 'Krakow', 'country_code' => 'PL', 'sort_order' => 101],
            ['name' => 'Gdansk', 'country_code' => 'PL', 'sort_order' => 102],
            ['name' => 'Wroclaw', 'country_code' => 'PL', 'sort_order' => 103],
            
            // Czech Republic
            ['name' => 'Prague', 'country_code' => 'CZ', 'sort_order' => 110],
            ['name' => 'Brno', 'country_code' => 'CZ', 'sort_order' => 111],
            ['name' => 'Ostrava', 'country_code' => 'CZ', 'sort_order' => 112],
            
            // Austria
            ['name' => 'Vienna', 'country_code' => 'AT', 'sort_order' => 120],
            ['name' => 'Salzburg', 'country_code' => 'AT', 'sort_order' => 121],
            ['name' => 'Innsbruck', 'country_code' => 'AT', 'sort_order' => 122],
            
            // Switzerland
            ['name' => 'Zurich', 'country_code' => 'CH', 'sort_order' => 130],
            ['name' => 'Geneva', 'country_code' => 'CH', 'sort_order' => 131],
            ['name' => 'Basel', 'country_code' => 'CH', 'sort_order' => 132],
            ['name' => 'Bern', 'country_code' => 'CH', 'sort_order' => 133],
            
            // Belgium
            ['name' => 'Brussels', 'country_code' => 'BE', 'sort_order' => 140],
            ['name' => 'Antwerp', 'country_code' => 'BE', 'sort_order' => 141],
            ['name' => 'Ghent', 'country_code' => 'BE', 'sort_order' => 142],
            
            // Portugal
            ['name' => 'Lisbon', 'country_code' => 'PT', 'sort_order' => 150],
            ['name' => 'Porto', 'country_code' => 'PT', 'sort_order' => 151],
            ['name' => 'Braga', 'country_code' => 'PT', 'sort_order' => 152],
            
            // Ireland
            ['name' => 'Dublin', 'country_code' => 'IE', 'sort_order' => 160],
            ['name' => 'Cork', 'country_code' => 'IE', 'sort_order' => 161],
            ['name' => 'Galway', 'country_code' => 'IE', 'sort_order' => 162],
            
            // Southern Europe - Greece
            ['name' => 'Athens', 'country_code' => 'GR', 'sort_order' => 170],
            ['name' => 'Thessaloniki', 'country_code' => 'GR', 'sort_order' => 171],
            ['name' => 'Patras', 'country_code' => 'GR', 'sort_order' => 172],
            
            // Hungary
            ['name' => 'Budapest', 'country_code' => 'HU', 'sort_order' => 180],
            ['name' => 'Debrecen', 'country_code' => 'HU', 'sort_order' => 181],
            ['name' => 'Szeged', 'country_code' => 'HU', 'sort_order' => 182],
            
            // Romania
            ['name' => 'Bucharest', 'country_code' => 'RO', 'sort_order' => 190],
            ['name' => 'Cluj-Napoca', 'country_code' => 'RO', 'sort_order' => 191],
            ['name' => 'Timisoara', 'country_code' => 'RO', 'sort_order' => 192],
            
            // Croatia
            ['name' => 'Zagreb', 'country_code' => 'HR', 'sort_order' => 200],
            ['name' => 'Split', 'country_code' => 'HR', 'sort_order' => 201],
            ['name' => 'Rijeka', 'country_code' => 'HR', 'sort_order' => 202],
            
            // Baltic States
            ['name' => 'Vilnius', 'country_code' => 'LT', 'sort_order' => 210],
            ['name' => 'Riga', 'country_code' => 'LV', 'sort_order' => 220],
            ['name' => 'Tallinn', 'country_code' => 'EE', 'sort_order' => 230],
            
            // Iceland
            ['name' => 'Reykjavik', 'country_code' => 'IS', 'sort_order' => 240],
        ];

        foreach ($cities as $city) {
            City::create($city);
        }
    }
}