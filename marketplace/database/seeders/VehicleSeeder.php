<?php

namespace Database\Seeders;

use App\Models\VehicleMake;
use App\Models\VehicleModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $makes = [
            'BMW'            => ['1 Series', '2 Series', '3 Series', '4 Series', '5 Series', '7 Series', 'X1', 'X3', 'X5', 'X6', 'M3', 'M5'],
            'Audi'           => ['A1', 'A3', 'A4', 'A5', 'A6', 'A7', 'A8', 'Q3', 'Q5', 'Q7', 'TT', 'R8'],
            'Mercedes-Benz'  => ['A Class', 'B Class', 'C Class', 'E Class', 'S Class', 'GLA', 'GLC', 'GLE', 'GLB', 'CLA'],
            'Volkswagen'     => ['Polo', 'Golf', 'Jetta', 'Passat', 'Tiguan', 'Touareg', 'T-Roc', 'ID.3', 'Caddy', 'Transporter'],
            'Ford'           => ['Fiesta', 'Focus', 'Mondeo', 'Kuga', 'Puma', 'Explorer', 'Galaxy', 'S-MAX', 'Transit', 'Ranger'],
            'Toyota'         => ['Yaris', 'Corolla', 'Camry', 'Auris', 'Avensis', 'RAV4', 'Prius', 'C-HR', 'Land Cruiser', 'Hilux'],
            'Honda'          => ['Jazz', 'Civic', 'Accord', 'CR-V', 'HR-V', 'Legend', 'FR-V'],
            'Opel'           => ['Corsa', 'Astra', 'Insignia', 'Zafira', 'Mokka', 'Crossland', 'Grandland'],
            'Renault'        => ['Clio', 'Megane', 'Laguna', 'Scenic', 'Kadjar', 'Captur', 'Koleos', 'Trafic'],
            'Peugeot'        => ['107', '207', '307', '308', '407', '508', '2008', '3008', '5008', 'Partner'],
            'Nissan'         => ['Micra', 'Note', 'Qashqai', 'Juke', 'X-Trail', 'Pathfinder', 'Navara', 'Leaf'],
            'Skoda'          => ['Fabia', 'Octavia', 'Superb', 'Yeti', 'Kodiaq', 'Karoq', 'Enyaq'],
            'Seat'           => ['Ibiza', 'Leon', 'Toledo', 'Ateca', 'Arona', 'Alhambra', 'Tarraco'],
            'Hyundai'        => ['i10', 'i20', 'i30', 'i40', 'Tucson', 'Santa Fe', 'ix20', 'Ioniq'],
            'Kia'            => ['Picanto', 'Rio', 'Ceed', 'Sportage', 'Sorento', 'Stinger', 'Niro', 'EV6'],
            'Volvo'          => ['V40', 'V50', 'V60', 'V70', 'V90', 'S60', 'XC40', 'XC60', 'XC90'],
            'Mazda'          => ['Mazda2', 'Mazda3', 'Mazda6', 'CX-3', 'CX-5', 'CX-30', 'MX-5'],
            'Land Rover'     => ['Defender', 'Discovery', 'Freelander', 'Range Rover', 'Discovery Sport', 'Evoque'],
            'Fiat'           => ['500', 'Punto', 'Bravo', 'Panda', 'Tipo', 'Doblo', 'Ducato'],
            'Mini'           => ['Cooper', 'One', 'Clubman', 'Countryman', 'Convertible', 'Paceman'],
        ];

        foreach ($makes as $makeName => $models) {
            $make = VehicleMake::create([
                'name' => $makeName,
                'slug' => Str::slug($makeName),
            ]);

            foreach ($models as $modelName) {
                VehicleModel::create([
                    'make_id' => $make->id,
                    'name'    => $modelName,
                    'slug'    => Str::slug($modelName),
                ]);
            }
        }
    }
}
