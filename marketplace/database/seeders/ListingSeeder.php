<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Listing;
use App\Models\ListingImage;
use App\Models\ListingVehicleCompatibility;
use App\Models\User;
use App\Models\VehicleMake;
use App\Models\VehicleModel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ListingSeeder extends Seeder
{
    public function run(): void
    {
        $users    = User::all();
        $counties = ['Dublin', 'Cork', 'Galway', 'Limerick', 'Waterford', 'Meath', 'Kildare', 'Louth', 'Wexford', 'Wicklow'];
        $towns    = [
            'Dublin'    => ['Tallaght', 'Clondalkin', 'Finglas', 'Swords', 'Lucan'],
            'Cork'      => ['Ballincollig', 'Mahon', 'Carrigaline', 'Midleton', 'Blarney'],
            'Galway'    => ['Salthill', 'Oranmore', 'Athenry', 'Tuam', 'Loughrea'],
            'Limerick'  => ['Dooradoyle', 'Castletroy', 'Raheen', 'Annacotty'],
            'Waterford' => ['Tramore', 'Dungarvan', 'Kilkenny Road', 'Portlaw'],
            'Meath'     => ['Navan', 'Drogheda', 'Trim', 'Kells', 'Dunshaughlin'],
            'Kildare'   => ['Naas', 'Newbridge', 'Kildare Town', 'Celbridge', 'Maynooth'],
            'Louth'     => ['Dundalk', 'Drogheda', 'Ardee', 'Carlingford'],
            'Wexford'   => ['Enniscorthy', 'New Ross', 'Gorey', 'Wexford Town'],
            'Wicklow'   => ['Bray', 'Wicklow Town', 'Arklow', 'Greystones'],
        ];

        $listings = [
            // ENGINE PARTS
            [
                'title' => 'BMW E46 N42 2.0 Engine Complete — Low Mileage 78k',
                'category' => 'engine-parts', 'make' => 'BMW', 'model' => '3 Series',
                'price' => 850, 'original_price' => 1100, 'condition' => 'used',
                'description' => "Complete N42 2.0 petrol engine removed from a 2003 BMW E46 320i with only 78,000km. Engine was running perfectly before removal. Comes with all ancillaries including alternator, power steering pump, and AC compressor. Ideal for engine swap or parts.\n\nPart Number: N42B20\nEngines codes: N42B20A, N42B20AB\nFits: BMW E46 318i, 320i (1998–2005)",
                'has_warranty' => true, 'warranty_months' => 3, 'has_delivery' => true,
                'is_featured' => true, 'county' => 'Dublin', 'town' => 'Tallaght',
                'seller_type' => 'dealer', 'images' => 5, 'views' => 412,
            ],
            [
                'title' => 'Audi A4 B8 2.0 TDI CJCA Engine 143bhp — Tested',
                'category' => 'engine-parts', 'make' => 'Audi', 'model' => 'A4',
                'price' => 1200, 'condition' => 'used',
                'description' => "2.0 TDI CJCA engine removed from 2012 Audi A4 B8 with 102,000km. Compression tested, all cylinders within spec. Engine starts and runs smoothly. Perfect for an engine swap in A4, A5, or Q5 with the CJCA code.",
                'has_warranty' => true, 'warranty_months' => 3, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Cork', 'town' => 'Ballincollig',
                'seller_type' => 'dealer', 'images' => 4, 'views' => 283,
            ],
            [
                'title' => 'VW Golf Mk6 1.6 TDI CAYC Engine — 65k Miles',
                'category' => 'engine-parts', 'make' => 'Volkswagen', 'model' => 'Golf',
                'price' => 700, 'condition' => 'used',
                'description' => "Complete 1.6 TDI CAYC engine removed from a 2011 VW Golf Mk6. Only 65,000 miles, engine has been compression tested. Fits Golf, Polo, Jetta and other VAG vehicles with the same engine code.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Galway', 'town' => 'Oranmore',
                'seller_type' => 'private', 'images' => 3, 'views' => 167,
            ],
            [
                'title' => 'Ford Focus 1.6 TDCi Engine T1DA — 88k Miles Running',
                'category' => 'engine-parts', 'make' => 'Ford', 'model' => 'Focus',
                'price' => 550, 'condition' => 'used',
                'description' => "1.6 TDCi engine code T1DA removed from 2014 Ford Focus with 88,000 miles. Engine ran well. Comes as seen with injectors and turbo. Sold as seen, no returns on engines.",
                'has_warranty' => false, 'has_delivery' => false,
                'is_featured' => false, 'county' => 'Meath', 'town' => 'Navan',
                'seller_type' => 'private', 'images' => 2, 'views' => 98,
            ],
            [
                'title' => 'Toyota Corolla 1.4 D-4D 1ND Engine — 72k Good Runner',
                'category' => 'engine-parts', 'make' => 'Toyota', 'model' => 'Corolla',
                'price' => 480, 'condition' => 'used',
                'description' => "1.4 D-4D diesel engine code 1ND removed from a 2007 Toyota Corolla with 72,000km. Starts and runs perfectly. Can be tested before purchase. Also fits Auris, Yaris D-4D.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Kildare', 'town' => 'Naas',
                'seller_type' => 'private', 'images' => 3, 'views' => 145,
            ],

            // BRAKES
            [
                'title' => 'BMW 3 Series E90 Front Brake Disc & Pad Set — New OEM Quality',
                'category' => 'brakes', 'make' => 'BMW', 'model' => '3 Series',
                'price' => 89, 'condition' => 'new',
                'description' => "Brand new front brake disc and pad set suitable for BMW 3 Series E90/E91/E92 316i, 318i, 320i, 318d, 320d (2005–2012). OEM equivalent quality. Includes 2 discs (300mm vented) and 1 set of front pads.",
                'has_warranty' => true, 'warranty_months' => 12, 'has_delivery' => true,
                'is_featured' => true, 'county' => 'Dublin', 'town' => 'Swords',
                'seller_type' => 'dealer', 'images' => 3, 'views' => 334,
            ],
            [
                'title' => 'Audi A4 B7 Rear Brake Calipers Pair — Good Condition',
                'category' => 'brakes', 'make' => 'Audi', 'model' => 'A4',
                'price' => 75, 'original_price' => 110, 'condition' => 'used',
                'description' => "Pair of rear brake calipers removed from 2007 Audi A4 B7 2.0 TDI. Both pistons free moving, no leaks. Straightforward bolt-on replacement. Also fits A6, Passat B6.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Cork', 'town' => 'Midleton',
                'seller_type' => 'private', 'images' => 4, 'views' => 89,
            ],
            [
                'title' => 'Ford Focus Mk3 ABS Pump Module — Part No. F1FT-2C405-AB',
                'category' => 'brakes', 'make' => 'Ford', 'model' => 'Focus',
                'price' => 145, 'condition' => 'used',
                'description' => "OEM ABS pump and module removed from 2013 Ford Focus Mk3. Part number F1FT-2C405-AB. Fully tested and working. Supplied with bracket. Will need to be coded to your car.",
                'has_warranty' => true, 'warranty_months' => 1, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Louth', 'town' => 'Dundalk',
                'seller_type' => 'private', 'images' => 2, 'views' => 56,
            ],

            // BODY PARTS
            [
                'title' => 'BMW 5 Series F10 Front Bumper — Mineral White A96',
                'category' => 'body-parts', 'make' => 'BMW', 'model' => '5 Series',
                'price' => 290, 'condition' => 'used',
                'description' => "Front bumper in Mineral White (A96) removed from 2013 BMW 5 Series F10 520d. No cracks, one small scuff on lower lip (see photos). Includes front PDC sensors and fog light trims. Ready to paint or fit as-is.",
                'has_warranty' => false, 'has_delivery' => false,
                'is_featured' => true, 'county' => 'Dublin', 'town' => 'Clondalkin',
                'seller_type' => 'dealer', 'images' => 6, 'views' => 521,
            ],
            [
                'title' => 'Ford Focus Mk2 Facelift Driver\'s Front Door — Blue',
                'category' => 'body-parts', 'make' => 'Ford', 'model' => 'Focus',
                'price' => 120, 'condition' => 'used',
                'description' => "Driver's (right) front door removed from 2010 Ford Focus Mk2.5 facelift in Performance Blue. Comes with window, regulator, locking mechanism and outer handle. No rust, minor surface marks only.",
                'has_warranty' => false, 'has_delivery' => false,
                'is_featured' => false, 'county' => 'Galway', 'town' => 'Salthill',
                'seller_type' => 'private', 'images' => 5, 'views' => 178,
            ],
            [
                'title' => 'Audi A3 8P Sportback Driver Side Front Wing — Ibis White',
                'category' => 'body-parts', 'make' => 'Audi', 'model' => 'A3',
                'price' => 95, 'condition' => 'used',
                'description' => "Genuine driver's side front wing/fender in Ibis White (LY9C) removed from 2008 Audi A3 Sportback. Straight panel, no dents. Genuine OEM Audi part. Suits A3 8P 2003–2012.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Meath', 'town' => 'Drogheda',
                'seller_type' => 'private', 'images' => 4, 'views' => 203,
            ],
            [
                'title' => 'VW Passat B6 Bonnet — Silver LA7W — Straight & Rust Free',
                'category' => 'body-parts', 'make' => 'Volkswagen', 'model' => 'Passat',
                'price' => 150, 'condition' => 'used',
                'description' => "Bonnet from 2009 VW Passat B6 in Silver (LA7W). Completely straight, no rust, original paint in good condition. Fits Passat B6 2005–2010 estate and saloon.",
                'has_warranty' => false, 'has_delivery' => false,
                'is_featured' => false, 'county' => 'Kildare', 'town' => 'Newbridge',
                'seller_type' => 'private', 'images' => 3, 'views' => 112,
            ],
            [
                'title' => 'Toyota RAV4 Mk3 Tailgate Complete — Includes Wiper & Glass',
                'category' => 'body-parts', 'make' => 'Toyota', 'model' => 'RAV4',
                'price' => 280, 'condition' => 'used',
                'description' => "Complete rear tailgate removed from 2009 Toyota RAV4 Mk3. Includes rear wiper, washer jet, rear windscreen, locking mechanism, and all trim. Silver colour. Minor marks from normal use.",
                'has_warranty' => false, 'has_delivery' => false,
                'is_featured' => false, 'county' => 'Wexford', 'town' => 'Gorey',
                'seller_type' => 'private', 'images' => 4, 'views' => 87,
            ],

            // ELECTRICAL
            [
                'title' => 'BMW E90 3 Series Xenon Headlight Left (Driver\'s) — OEM',
                'category' => 'electrical-lights', 'make' => 'BMW', 'model' => '3 Series',
                'price' => 220, 'original_price' => 350, 'condition' => 'used',
                'description' => "Genuine BMW E90 xenon headlight, driver's side (left hand drive). Removed from 2007 320d. Lens is clear, no cracks or condensation. Xenon bulb included. Will need calibration after fitting.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Dublin', 'town' => 'Finglas',
                'seller_type' => 'dealer', 'images' => 3, 'views' => 267,
            ],
            [
                'title' => 'Audi A6 C7 Full LED Headlight Right — 4G0 941 034',
                'category' => 'electrical-lights', 'make' => 'Audi', 'model' => 'A6',
                'price' => 480, 'condition' => 'used',
                'description' => "Full LED headlight (passenger/right side) from 2014 Audi A6 C7 facelift. Part number 4G0 941 034. All LED elements working perfectly. Clear lens. This is the post-facelift version.",
                'has_warranty' => true, 'warranty_months' => 1, 'has_delivery' => true,
                'is_featured' => true, 'county' => 'Cork', 'town' => 'Ballincollig',
                'seller_type' => 'dealer', 'images' => 5, 'views' => 389,
            ],
            [
                'title' => 'VW Golf Mk5 ECU Engine Control Unit — 1.9 TDI BKC',
                'category' => 'electrical-lights', 'make' => 'Volkswagen', 'model' => 'Golf',
                'price' => 85, 'condition' => 'used',
                'description' => "ECU removed from VW Golf Mk5 1.9 TDI BKC engine. Part number 038 906 019 GQ. Will need to be coded/matched to your car. Also fits Jetta, Audi A3, Seat Leon with BKC engine.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Limerick', 'town' => 'Dooradoyle',
                'seller_type' => 'private', 'images' => 2, 'views' => 134,
            ],
            [
                'title' => 'Mercedes C Class W204 Alternator 150A — Bosch Original',
                'category' => 'electrical-lights', 'make' => 'Mercedes-Benz', 'model' => 'C Class',
                'price' => 130, 'condition' => 'used',
                'description' => "Bosch alternator 150A removed from 2010 Mercedes C220 CDI W204. Tested and working, charges at 14.2V. Part number A 006 154 76 02. Fits C-Class W204 and E-Class W212 with 2.2 CDI.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Waterford', 'town' => 'Tramore',
                'seller_type' => 'private', 'images' => 2, 'views' => 78,
            ],

            // WHEELS & TYRES
            [
                'title' => 'BMW M Sport 18" Alloy Wheels Set of 4 — Style 400 Staggered',
                'category' => 'wheels-tyres', 'make' => 'BMW', 'model' => '3 Series',
                'price' => 650, 'original_price' => 900, 'condition' => 'used',
                'description' => "Set of 4 genuine BMW M Sport 18\" alloy wheels in Style 400 (split-spoke). Staggered fitment — fronts 8Jx18 ET30, rears 9Jx18 ET44. No cracks or buckles. Refurbished to a high standard. Tyres have 4–6mm tread remaining. Fits 3, 4, 5 Series.",
                'has_warranty' => false, 'has_delivery' => false,
                'is_featured' => true, 'county' => 'Dublin', 'town' => 'Lucan',
                'seller_type' => 'dealer', 'images' => 7, 'views' => 678,
            ],
            [
                'title' => 'Audi A4 B8 S Line 17" Alloy Wheels Set — 8K0 601 025',
                'category' => 'wheels-tyres', 'make' => 'Audi', 'model' => 'A4',
                'price' => 380, 'condition' => 'used',
                'description' => "Set of 4 genuine Audi S Line 17\" alloy wheels removed from 2011 A4 B8 Avant. 5x112 fitment, ET33. No cracks, all straight. Tyres are worn and will need replacing. Part number 8K0 601 025.",
                'has_warranty' => false, 'has_delivery' => false,
                'is_featured' => false, 'county' => 'Galway', 'town' => 'Athenry',
                'seller_type' => 'private', 'images' => 4, 'views' => 245,
            ],
            [
                'title' => 'Mercedes E Class 18" AMG Alloy Wheels Set — With Tyres',
                'category' => 'wheels-tyres', 'make' => 'Mercedes-Benz', 'model' => 'E Class',
                'price' => 750, 'condition' => 'used',
                'description' => "Set of 4 genuine Mercedes AMG 18\" wheels from 2014 E-Class W212. Includes Continental tyres with 5mm+ tread. 5x112 fitment. All wheels straight, no damage. Will suit C, E, CLK and various other Mercedes models.",
                'has_warranty' => false, 'has_delivery' => false,
                'is_featured' => false, 'county' => 'Cork', 'town' => 'Carrigaline',
                'seller_type' => 'dealer', 'images' => 6, 'views' => 412,
            ],

            // INTERIOR
            [
                'title' => 'BMW 5 Series F10 Leather Front Seats — Dakota Black',
                'category' => 'interior', 'make' => 'BMW', 'model' => '5 Series',
                'price' => 450, 'original_price' => 650, 'condition' => 'used',
                'description' => "Pair of BMW F10 5 Series front seats in Dakota Black leather. Both electrically adjustable, heated, and with memory function. Minor wear on driver's bolster, otherwise excellent condition. Removed from 2013 530d.",
                'has_warranty' => false, 'has_delivery' => false,
                'is_featured' => true, 'county' => 'Dublin', 'town' => 'Swords',
                'seller_type' => 'dealer', 'images' => 5, 'views' => 523,
            ],
            [
                'title' => 'Audi A4 B8 MMI Navigation Screen — 6.5" — Working',
                'category' => 'interior', 'make' => 'Audi', 'model' => 'A4',
                'price' => 180, 'condition' => 'used',
                'description' => "Original Audi MMI navigation screen unit (6.5\") removed from 2010 A4 B8. Touchscreen in full working order, no dead pixels. Part number 8T0 919 603. May need coding to your car.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Meath', 'town' => 'Navan',
                'seller_type' => 'private', 'images' => 3, 'views' => 189,
            ],
            [
                'title' => 'VW Golf Mk7 Leather Multi-function Steering Wheel — DSG Paddles',
                'category' => 'interior', 'make' => 'Volkswagen', 'model' => 'Golf',
                'price' => 195, 'condition' => 'used',
                'description' => "Genuine VW Golf Mk7 flat-bottom leather steering wheel with DSG paddle shifters. Removed from 2015 Golf GTI. Airbag not included. Very good condition. Fits Golf 7, Polo 6C, Passat B8, Tiguan Mk2.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Kildare', 'town' => 'Celbridge',
                'seller_type' => 'private', 'images' => 3, 'views' => 267,
            ],
            [
                'title' => 'Toyota Prius 2015–2018 Climate Control Panel — Part No. 55900-47560',
                'category' => 'interior', 'make' => 'Toyota', 'model' => 'Prius',
                'price' => 85, 'condition' => 'used',
                'description' => "Climate control panel from 2016 Toyota Prius. All buttons function correctly. Part number 55900-47560. Straightforward plug-and-play replacement. Also fits some Auris Hybrid.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Dublin', 'town' => 'Tallaght',
                'seller_type' => 'private', 'images' => 2, 'views' => 67,
            ],

            // TRANSMISSION
            [
                'title' => 'BMW 320d E90 6-Speed Manual Gearbox GS6-17DG — 92k',
                'category' => 'transmission', 'make' => 'BMW', 'model' => '3 Series',
                'price' => 420, 'condition' => 'used',
                'description' => "6-speed manual gearbox GS6-17DG removed from 2008 BMW 320d E90 with 92,000km. Shifts smoothly through all gears, no crunching. Reverse engages cleanly. 3-month warranty from dealer. All ratios correct.",
                'has_warranty' => true, 'warranty_months' => 3, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Cork', 'town' => 'Ballincollig',
                'seller_type' => 'dealer', 'images' => 3, 'views' => 198,
            ],
            [
                'title' => 'Audi A4 2.0 TDI 6-Speed DSG DPM Gearbox — Tested',
                'category' => 'transmission', 'make' => 'Audi', 'model' => 'A4',
                'price' => 650, 'condition' => 'used',
                'description' => "DPM code 6-speed DSG automatic gearbox from 2010 Audi A4 2.0 TDI. Removed with 105,000km. Shifts smoothly in all modes including Sport. Also fits Q5, Golf, Passat with same code.",
                'has_warranty' => true, 'warranty_months' => 3, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Galway', 'town' => 'Oranmore',
                'seller_type' => 'dealer', 'images' => 3, 'views' => 234,
            ],
            [
                'title' => 'Ford Focus Mk3 5-Speed Gearbox M5M — 1.6 TDCi 55k Miles',
                'category' => 'transmission', 'make' => 'Ford', 'model' => 'Focus',
                'price' => 280, 'condition' => 'used',
                'description' => "M5M 5-speed gearbox removed from 2013 Ford Focus Mk3 1.6 TDCi with only 55,000 miles. Excellent condition, shifts well. Fits most Focus Mk3, C-Max, and Galaxy 1.6 TDCi.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Waterford', 'town' => 'Dungarvan',
                'seller_type' => 'private', 'images' => 2, 'views' => 145,
            ],

            // SUSPENSION
            [
                'title' => 'BMW E46 Front Upper & Lower Control Arms Full Kit — Meyle HD',
                'category' => 'suspension-steering', 'make' => 'BMW', 'model' => '3 Series',
                'price' => 165, 'condition' => 'new',
                'description' => "Complete Meyle HD front suspension kit for BMW E46 316i, 318i, 320i, 325i, 330i, 318d, 320d, 330d. Kit includes: 2x upper arms, 2x lower front arms, 2x lower rear arms, all bushes and ball joints. Meyle Heavy Duty — upgraded over OEM.",
                'has_warranty' => true, 'warranty_months' => 36, 'has_delivery' => true,
                'is_featured' => true, 'county' => 'Dublin', 'town' => 'Tallaght',
                'seller_type' => 'dealer', 'images' => 4, 'views' => 445,
            ],
            [
                'title' => 'Audi A4 B8 Air Suspension Compressor & Dryer — 4H0 616 005',
                'category' => 'suspension-steering', 'make' => 'Audi', 'model' => 'A4',
                'price' => 240, 'original_price' => 390, 'condition' => 'used',
                'description' => "Air suspension compressor and dryer unit removed from 2011 Audi A4 B8 Avant. Part number 4H0 616 005. Unit was working when removed. Commonly needed part. Also fits A6 C7 Allroad.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Cork', 'town' => 'Mahon',
                'seller_type' => 'dealer', 'images' => 3, 'views' => 312,
            ],
            [
                'title' => 'VW Golf Mk6 Rear Shock Absorbers Pair — KYB Excel-G New',
                'category' => 'suspension-steering', 'make' => 'Volkswagen', 'model' => 'Golf',
                'price' => 110, 'condition' => 'new',
                'description' => "Brand new pair of KYB Excel-G rear shock absorbers for VW Golf Mk6 (2008–2013). KYB part number: 343423. Direct OEM replacement, no modifications required. Includes top mounts.",
                'has_warranty' => true, 'warranty_months' => 24, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Limerick', 'town' => 'Raheen',
                'seller_type' => 'dealer', 'images' => 2, 'views' => 178,
            ],

            // EXHAUST
            [
                'title' => 'BMW 3 Series E90 320d Stainless Steel Exhaust System — Milltek',
                'category' => 'exhaust-emissions', 'make' => 'BMW', 'model' => '3 Series',
                'price' => 380, 'condition' => 'used',
                'description' => "Milltek stainless steel catback exhaust system removed from 2009 BMW E90 320d. Resonated system — sounds sporty but not antisocial. Good condition, no rust, minor carbon deposits. Genuine Milltek product.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Dublin', 'town' => 'Clondalkin',
                'seller_type' => 'private', 'images' => 3, 'views' => 156,
            ],
            [
                'title' => 'Audi A3 TDI DPF Diesel Particulate Filter — Genuine OEM',
                'category' => 'exhaust-emissions', 'make' => 'Audi', 'model' => 'A3',
                'price' => 195, 'condition' => 'used',
                'description' => "Genuine OEM DPF removed from 2012 Audi A3 2.0 TDI Sportback with 67,000km. Filter has good remaining life, not blocked. Part number 1K0 254 705 AX. Also fits Golf Mk6 2.0 TDI.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Meath', 'town' => 'Trim',
                'seller_type' => 'private', 'images' => 2, 'views' => 89,
            ],
            [
                'title' => 'Ford Focus 1.6 TDCi EGR Valve — Cleaned & Tested',
                'category' => 'exhaust-emissions', 'make' => 'Ford', 'model' => 'Focus',
                'price' => 65, 'condition' => 'used',
                'description' => "EGR valve removed from 2011 Ford Focus 1.6 TDCi. Professionally cleaned and tested. Flows correctly. Part number 1479591. Fits Focus Mk2, Mk2.5, and various other Ford 1.6 TDCi applications.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Kildare', 'town' => 'Maynooth',
                'seller_type' => 'private', 'images' => 2, 'views' => 67,
            ],

            // COOLING
            [
                'title' => 'BMW E90 N46 N52 Radiator Complete with Fan — 320i 325i',
                'category' => 'cooling-system', 'make' => 'BMW', 'model' => '3 Series',
                'price' => 120, 'condition' => 'used',
                'description' => "Complete radiator assembly including electric fan and bracket from 2007 BMW E90 320i N46. No leaks, tested. Part number 17 11 7 519 209. Suits E90/E91 316i, 318i, 320i with N46 or N52 engine.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Galway', 'town' => 'Tuam',
                'seller_type' => 'private', 'images' => 3, 'views' => 134,
            ],
            [
                'title' => 'Audi A4 B8 2.0 TDI Intercooler — OEM Genuine Part',
                'category' => 'cooling-system', 'make' => 'Audi', 'model' => 'A4',
                'price' => 145, 'condition' => 'used',
                'description' => "Genuine Audi intercooler from 2010 A4 B8 2.0 TDI. Removed with 95,000km. No leaks, no damage to fins. Part number 8K0 145 804. Plug and play for A4 B8, A5, and Q5 2.0 TDI.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Cork', 'town' => 'Blarney',
                'seller_type' => 'private', 'images' => 2, 'views' => 98,
            ],
            [
                'title' => 'VW Golf Mk6 Water Pump & Timing Chain Kit — Gates Premium',
                'category' => 'cooling-system', 'make' => 'Volkswagen', 'model' => 'Golf',
                'price' => 185, 'condition' => 'new',
                'description' => "Brand new Gates premium water pump and timing chain kit for VW Golf Mk6 1.4 TSI (2008–2013). Kit includes chain, tensioners, guides, and water pump. Premium quality — better than OEM in durability.",
                'has_warranty' => true, 'warranty_months' => 24, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Dublin', 'town' => 'Tallaght',
                'seller_type' => 'dealer', 'images' => 3, 'views' => 223,
            ],
            [
                'title' => 'Toyota Avensis 2.0 D-4D Turbocharger — CD1 Code Rebuilt',
                'category' => 'cooling-system', 'make' => 'Toyota', 'model' => 'Avensis',
                'price' => 350, 'condition' => 'used',
                'description' => "Reconditioned turbocharger for Toyota Avensis 2.0 D-4D (2003–2008) with CD1 engine code. Professionally rebuilt with new cartridge, compressor and turbine wheels inspected. 6-month warranty included.",
                'has_warranty' => true, 'warranty_months' => 6, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Limerick', 'town' => 'Castletroy',
                'seller_type' => 'dealer', 'images' => 3, 'views' => 167,
            ],

            // FUEL SYSTEM
            [
                'title' => 'Audi A4 2.0 TDI Fuel Injectors Set of 4 — Siemens VDO',
                'category' => 'fuel-system', 'make' => 'Audi', 'model' => 'A4',
                'price' => 320, 'original_price' => 480, 'condition' => 'used',
                'description' => "Set of 4 genuine Siemens VDO injectors from 2009 Audi A4 B8 2.0 TDI 143bhp. All 4 flow tested on Hartridge bench — within 2% of each other. Ready to fit. Part number 03L 130 277.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Cork', 'town' => 'Ballincollig',
                'seller_type' => 'dealer', 'images' => 3, 'views' => 345,
            ],
            [
                'title' => 'BMW 520d N47 High Pressure Fuel Pump — Genuine Bosch',
                'category' => 'fuel-system', 'make' => 'BMW', 'model' => '5 Series',
                'price' => 180, 'condition' => 'used',
                'description' => "Genuine Bosch high pressure fuel pump from 2012 BMW 520d F10 with N47 engine. Part number 0 445 010 506. Tested and working. Also fits 520d E60, 320d E90 with N47 engine.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Wexford', 'town' => 'Enniscorthy',
                'seller_type' => 'private', 'images' => 2, 'views' => 123,
            ],
            [
                'title' => 'Ford Focus 1.6 TDCi Siemens Fuel Injector — 0986435102',
                'category' => 'fuel-system', 'make' => 'Ford', 'model' => 'Focus',
                'price' => 75, 'condition' => 'used',
                'description' => "Single Siemens fuel injector from 2010 Ford Focus 1.6 TDCi. Part number 0986435102. Removed from running engine. Atomises correctly when tested. Also fits Peugeot 207, Citroen C3 with DV6 engine.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Meath', 'town' => 'Kells',
                'seller_type' => 'private', 'images' => 1, 'views' => 45,
            ],

            // AIR CONDITIONING
            [
                'title' => 'BMW 3 Series E90 AC Compressor — Denso 7SEU16C — Tested',
                'category' => 'air-conditioning', 'make' => 'BMW', 'model' => '3 Series',
                'price' => 160, 'condition' => 'used',
                'description' => "Denso 7SEU16C AC compressor removed from 2006 BMW E90 320d. Clutch engages, compressor pumps — tested by specialist before removal. Part number 64 52 6 956 716. Fits most E90/E91/E92 models.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Kildare', 'town' => 'Naas',
                'seller_type' => 'private', 'images' => 2, 'views' => 89,
            ],
            [
                'title' => 'Audi A4 B8 AC Condenser — 8K0 260 401 — No Leaks',
                'category' => 'air-conditioning', 'make' => 'Audi', 'model' => 'A4',
                'price' => 95, 'condition' => 'used',
                'description' => "AC condenser from 2012 Audi A4 B8 2.0 TDI. Part number 8K0 260 401. No leaks, fins in good condition. Straightforward job to replace — fits in an hour. Also fits Q5.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Galway', 'town' => 'Salthill',
                'seller_type' => 'private', 'images' => 2, 'views' => 56,
            ],

            // MORE MIXED
            [
                'title' => 'Honda Civic Type R FN2 K20Z4 Engine — 58k Miles — Complete',
                'category' => 'engine-parts', 'make' => 'Honda', 'model' => 'Civic',
                'price' => 1800, 'original_price' => 2400, 'condition' => 'used',
                'description' => "Complete K20Z4 engine from 2009 Honda Civic Type R FN2 with 58,000 miles. This is the 197bhp VTEC engine. Removed from a car that was written off — engine untouched. Comes with all ancillaries, gearbox available separately.",
                'has_warranty' => true, 'warranty_months' => 3, 'has_delivery' => true,
                'is_featured' => true, 'county' => 'Dublin', 'town' => 'Finglas',
                'seller_type' => 'dealer', 'images' => 6, 'views' => 712,
            ],
            [
                'title' => 'Renault Clio Mk3 1.5 dCi K9K Engine — 62k — Running',
                'category' => 'engine-parts', 'make' => 'Renault', 'model' => 'Clio',
                'price' => 380, 'condition' => 'used',
                'description' => "K9K diesel engine from 2009 Renault Clio Mk3 with 62,000km. Starts and runs well. Removed for a project car swap. Also fits Megane, Kangoo, Nissan Micra with K9K engine code.",
                'has_warranty' => false, 'has_delivery' => false,
                'is_featured' => false, 'county' => 'Wicklow', 'town' => 'Bray',
                'seller_type' => 'private', 'images' => 2, 'views' => 123,
            ],
            [
                'title' => 'Nissan Qashqai J11 Front Bumper — Pearl White QAB',
                'category' => 'body-parts', 'make' => 'Nissan', 'model' => 'Qashqai',
                'price' => 180, 'condition' => 'used',
                'description' => "Front bumper in Pearl White (QAB) from 2016 Nissan Qashqai J11. No cracks, one minor stone chip on the lower section. Includes parking sensors and fog light trims. Ready to fit.",
                'has_warranty' => false, 'has_delivery' => false,
                'is_featured' => false, 'county' => 'Cork', 'town' => 'Mahon',
                'seller_type' => 'private', 'images' => 4, 'views' => 134,
            ],
            [
                'title' => 'Hyundai Tucson 1.7 CRDi D4FD Engine — 2015 — 68k',
                'category' => 'engine-parts', 'make' => 'Hyundai', 'model' => 'Tucson',
                'price' => 950, 'condition' => 'used',
                'description' => "1.7 CRDi D4FD diesel engine from 2015 Hyundai Tucson with 68,000km. Engine runs well, compression tested. Also fits i30, i20 with same engine code. Collection only.",
                'has_warranty' => false, 'has_delivery' => false,
                'is_featured' => false, 'county' => 'Dublin', 'town' => 'Tallaght',
                'seller_type' => 'private', 'images' => 3, 'views' => 167,
            ],
            [
                'title' => 'Skoda Octavia 2.0 TDI DSG Gearbox MQS — 97k',
                'category' => 'transmission', 'make' => 'Skoda', 'model' => 'Octavia',
                'price' => 580, 'condition' => 'used',
                'description' => "MQS 6-speed DSG gearbox from 2013 Skoda Octavia 2.0 TDI with 97,000km. Shifts well, no slipping or faults. Mechatronic unit is in good order. Also fits VW Golf Mk6, Passat B7, Audi A3.",
                'has_warranty' => true, 'warranty_months' => 3, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Limerick', 'town' => 'Annacotty',
                'seller_type' => 'dealer', 'images' => 3, 'views' => 189,
            ],
            [
                'title' => 'Land Rover Discovery 4 3.0 SDV6 306DT Engine — 88k',
                'category' => 'engine-parts', 'make' => 'Land Rover', 'model' => 'Discovery',
                'price' => 2800, 'original_price' => 3500, 'condition' => 'used',
                'description' => "3.0 SDV6 306DT engine from 2012 Land Rover Discovery 4 with 88,000km. Engine was professionally removed and is complete. Comes with injectors, turbos, and all ancillaries. 3-month warranty from our certified workshop.",
                'has_warranty' => true, 'warranty_months' => 3, 'has_delivery' => true,
                'is_featured' => true, 'county' => 'Cork', 'town' => 'Ballincollig',
                'seller_type' => 'franchise', 'images' => 7, 'views' => 823,
            ],
            [
                'title' => 'Kia Sportage 1.6 GDi Engine G4FD — 2014 — 75k — Complete',
                'category' => 'engine-parts', 'make' => 'Kia', 'model' => 'Sportage',
                'price' => 720, 'condition' => 'used',
                'description' => "G4FD 1.6 GDi petrol engine from 2014 Kia Sportage with 75,000km. Starts and runs perfectly. Comes with throttle body and fuel rail. Also fits Hyundai ix35 with same engine code.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Waterford', 'town' => 'Tramore',
                'seller_type' => 'private', 'images' => 3, 'views' => 145,
            ],
            [
                'title' => 'Volvo V70 2.4D5 D5244T Engine — Low 67k Miles — Tested',
                'category' => 'engine-parts', 'make' => 'Volvo', 'model' => 'V70',
                'price' => 890, 'condition' => 'used',
                'description' => "2.4 D5 diesel engine code D5244T from 2007 Volvo V70 with only 67,000 miles. Compression tested and all cylinders within spec. Runs very well. Also fits S80, XC70, XC90 with same code.",
                'has_warranty' => true, 'warranty_months' => 3, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Galway', 'town' => 'Loughrea',
                'seller_type' => 'dealer', 'images' => 4, 'views' => 198,
            ],
            [
                'title' => 'Mercedes E220 CDI W211 Common Rail Injectors Set — Bosch',
                'category' => 'fuel-system', 'make' => 'Mercedes-Benz', 'model' => 'E Class',
                'price' => 450, 'original_price' => 680, 'condition' => 'used',
                'description' => "Set of 4 Bosch common rail injectors from 2007 Mercedes E220 CDI W211. All flow tested on professional bench. Within 3% of each other. Part number 0445115063. Also fits C220 CDI, Sprinter.",
                'has_warranty' => false, 'has_delivery' => true,
                'is_featured' => false, 'county' => 'Dublin', 'town' => 'Lucan',
                'seller_type' => 'dealer', 'images' => 3, 'views' => 312,
            ],
            [
                'title' => 'Peugeot 308 1.6 HDi DV6 Engine 9HX — 59k — Running Well',
                'category' => 'engine-parts', 'make' => 'Peugeot', 'model' => '308',
                'price' => 420, 'condition' => 'used',
                'description' => "1.6 HDi DV6 engine code 9HX from 2009 Peugeot 308. Removed with 59,000km, runs perfectly. Also fits Citroen C4, Berlingo, Partner, and various other PSA group vehicles with DV6.",
                'has_warranty' => false, 'has_delivery' => false,
                'is_featured' => false, 'county' => 'Meath', 'town' => 'Dunshaughlin',
                'seller_type' => 'private', 'images' => 2, 'views' => 89,
            ],
            [
                'title' => 'Mazda 6 GJ 2.2 SHY1 Skyactiv-D Engine — 82k — Clean',
                'category' => 'engine-parts', 'make' => 'Mazda', 'model' => 'Mazda6',
                'price' => 1100, 'condition' => 'used',
                'description' => "Complete Mazda SHY1 2.2 Skyactiv-D diesel engine from 2014 Mazda6 with 82,000km. One of the cleanest diesels available. Runs excellently. Comes with injectors and all ancillaries. Collection preferred.",
                'has_warranty' => false, 'has_delivery' => false,
                'is_featured' => false, 'county' => 'Louth', 'town' => 'Ardee',
                'seller_type' => 'private', 'images' => 3, 'views' => 134,
            ],
        ];

        // Map category slugs to IDs
        $categoryMap = Category::whereNull('parent_id')->pluck('id', 'slug')->toArray();
        // Also include child categories
        $allCategories = Category::pluck('id', 'slug')->toArray();

        // Combine both, prefer parent categories for unknown slugs
        $catLookup = array_merge($categoryMap, $allCategories);

        // Map make names to make IDs
        $makeMap  = VehicleMake::pluck('id', 'name')->toArray();
        $modelMap = VehicleModel::all()->keyBy(fn ($m) => $m->make_id . '_' . $m->name)->map->id->toArray();

        // Get users by seller type
        $privateUsers   = User::where('seller_type', 'private')->get();
        $dealerUsers    = User::where('seller_type', 'dealer')->get();
        $franchiseUsers = User::where('seller_type', 'franchise')->get();
        $allSellers     = User::all();

        foreach ($listings as $i => $data) {
            // Pick seller
            $sellerType = $data['seller_type'] ?? 'private';
            $pool = match ($sellerType) {
                'dealer'    => $dealerUsers->count() ? $dealerUsers : $allSellers,
                'franchise' => $franchiseUsers->count() ? $franchiseUsers : $allSellers,
                default     => $privateUsers->count() ? $privateUsers : $allSellers,
            };
            $seller = $pool->random();

            // Find category
            $catSlug   = $data['category'] ?? 'engine-parts';
            $categoryId = $catLookup[$catSlug] ?? array_values($categoryMap)[0];

            $county = $data['county'] ?? $counties[array_rand($counties)];
            $townList = $towns[$county] ?? ['Town'];
            $town = $data['town'] ?? $townList[array_rand($townList)];

            $title = $data['title'];
            $slug  = Str::slug($title) . '-' . Str::random(5);

            $listing = Listing::create([
                'user_id'        => $seller->id,
                'category_id'    => $categoryId,
                'title'          => $title,
                'slug'           => $slug,
                'description'    => $data['description'] ?? 'Quality used part in good condition.',
                'price'          => $data['price'],
                'original_price' => $data['original_price'] ?? null,
                'condition'      => $data['condition'] ?? 'used',
                'is_featured'    => $data['is_featured'] ?? false,
                'status'         => 'active',
                'county'         => $county,
                'town'           => $town,
                'has_warranty'   => $data['has_warranty'] ?? false,
                'warranty_months' => $data['warranty_months'] ?? null,
                'has_delivery'   => $data['has_delivery'] ?? false,
                'views_count'    => $data['views'] ?? rand(10, 500),
                'published_at'   => now()->subDays(rand(0, 60))->subHours(rand(0, 23)),
            ]);

            // Create images using Picsum (stable seeded images)
            $imageCount = $data['images'] ?? 2;
            for ($j = 0; $j < $imageCount; $j++) {
                $seed = ($i * 10) + $j + 100;
                ListingImage::create([
                    'listing_id' => $listing->id,
                    'path'       => "https://picsum.photos/seed/part{$seed}/800/600",
                    'sort_order' => $j,
                    'is_cover'   => $j === 0,
                ]);
            }

            // Add vehicle compatibility
            $makeName = $data['make'] ?? null;
            if ($makeName && isset($makeMap[$makeName])) {
                $makeId    = $makeMap[$makeName];
                $modelName = $data['model'] ?? null;
                $modelKey  = $makeId . '_' . $modelName;
                $modelId   = isset($modelMap[$modelKey]) ? $modelMap[$modelKey] : null;

                ListingVehicleCompatibility::create([
                    'listing_id' => $listing->id,
                    'make_id'    => $makeId,
                    'model_id'   => $modelId,
                    'year_from'  => rand(2000, 2012),
                    'year_to'    => rand(2013, 2022),
                ]);
            }
        }
    }
}
