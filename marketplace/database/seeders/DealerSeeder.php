<?php

namespace Database\Seeders;

use App\Models\Dealer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DealerSeeder extends Seeder
{
    public function run(): void
    {
        $dealers = [
            [
                'email'         => 'brian@mccarthy-motors.ie',
                'business_name' => 'McCarthy Motors',
                'slug'          => 'mccarthy-motors',
                'description'   => 'Cork\'s leading independent dealer with over 25 years experience in quality used car parts. We specialise in European and Japanese vehicles with a fully stocked warehouse.',
                'address'       => '14 Industrial Estate, Ballincollig, Cork',
                'phone'         => '+353 21 456 7890',
                'county'        => 'Cork',
                'town'          => 'Ballincollig',
                'website'       => 'https://mccarthymotors.ie',
                'opening_hours' => [
                    'Mon–Fri' => '8:30am – 5:30pm',
                    'Saturday' => '9am – 2pm',
                    'Sunday'   => 'Closed',
                ],
            ],
            [
                'email'         => 'sarah@dublincars.ie',
                'business_name' => 'Dublin Car Parts',
                'slug'          => 'dublin-car-parts',
                'description'   => 'Your one-stop shop for quality car parts in Dublin. Specialising in German, Japanese and Korean vehicle parts with fast delivery nationwide.',
                'address'       => '7 Business Park, Tallaght, Dublin 24',
                'phone'         => '+353 1 234 5678',
                'county'        => 'Dublin',
                'town'          => 'Tallaght',
                'website'       => 'https://dublincarparts.ie',
                'opening_hours' => [
                    'Mon–Fri' => '9am – 6pm',
                    'Saturday' => '10am – 4pm',
                    'Sunday'   => 'Closed',
                ],
            ],
            [
                'email'         => 'pat@gallagherautos.ie',
                'business_name' => 'Gallagher Autos',
                'slug'          => 'gallagher-autos',
                'description'   => 'West of Ireland\'s premier car breakers and parts supplier. We have over 200 cars in stock at any time, supplying quality used parts at unbeatable prices.',
                'address'       => 'Claregalway Business Park, Galway',
                'phone'         => '+353 91 567 8901',
                'county'        => 'Galway',
                'town'          => 'Claregalway',
                'website'       => null,
                'opening_hours' => [
                    'Mon–Fri' => '8am – 5pm',
                    'Saturday' => '9am – 1pm',
                    'Sunday'   => 'Closed',
                ],
            ],
        ];

        foreach ($dealers as $data) {
            $user = User::where('email', $data['email'])->first();
            if ($user) {
                unset($data['email']);
                Dealer::create(array_merge($data, ['user_id' => $user->id]));
            }
        }
    }
}
