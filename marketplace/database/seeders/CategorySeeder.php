<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Engine Parts',          'icon' => '🔧', 'children' => ['Engine Blocks', 'Cylinder Heads', 'Pistons & Rings', 'Timing Belts & Chains']],
            ['name' => 'Brakes & Braking',      'icon' => '🛑', 'children' => ['Brake Discs & Pads', 'Brake Calipers', 'ABS Pumps', 'Brake Lines']],
            ['name' => 'Body Parts',             'icon' => '🚗', 'children' => ['Panels & Doors', 'Bumpers', 'Bonnets & Boots', 'Mirrors & Glass']],
            ['name' => 'Electrical & Lights',   'icon' => '⚡', 'children' => ['Headlights & Taillights', 'Alternators & Starters', 'Sensors & ECUs', 'Wiring & Cables']],
            ['name' => 'Wheels & Tyres',        'icon' => '🛞', 'children' => ['Alloy Wheels', 'Steel Wheels', 'Tyres', 'Wheel Bolts & Accessories']],
            ['name' => 'Interior',              'icon' => '💺', 'children' => ['Seats & Upholstery', 'Dashboard & Trim', 'Steering Wheels', 'Carpets & Mats']],
            ['name' => 'Transmission',          'icon' => '⚙️', 'children' => ['Gearboxes', 'Clutch Kits', 'Driveshafts', 'Differentials']],
            ['name' => 'Suspension & Steering', 'icon' => '🔩', 'children' => ['Shock Absorbers', 'Control Arms', 'Tie Rods', 'Power Steering']],
            ['name' => 'Exhaust & Emissions',   'icon' => '💨', 'children' => ['Exhaust Systems', 'Catalytic Converters', 'DPF Filters', 'EGR Valves']],
            ['name' => 'Cooling System',        'icon' => '🌡️', 'children' => ['Radiators', 'Water Pumps', 'Intercoolers', 'Thermostats']],
            ['name' => 'Fuel System',           'icon' => '⛽', 'children' => ['Fuel Injectors', 'Fuel Pumps', 'Fuel Rails', 'Throttle Bodies']],
            ['name' => 'Air Conditioning',      'icon' => '❄️', 'children' => ['AC Compressors', 'Condensers', 'Evaporators', 'AC Pipes']],
        ];

        foreach ($categories as $i => $cat) {
            $parent = Category::create([
                'name'       => $cat['name'],
                'slug'       => Str::slug($cat['name']),
                'icon'       => $cat['icon'],
                'sort_order' => $i,
                'parent_id'  => null,
            ]);

            foreach ($cat['children'] as $j => $child) {
                Category::create([
                    'name'       => $child,
                    'slug'       => Str::slug($parent->slug . '-' . $child),
                    'parent_id'  => $parent->id,
                    'sort_order' => $j,
                ]);
            }
        }
    }
}
