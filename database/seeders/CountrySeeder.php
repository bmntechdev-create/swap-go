<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Country;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = [
            ['name' => 'United States', 'code' => 'US', 'phone_code' => '+1'],
            ['name' => 'Canada', 'code' => 'CA', 'phone_code' => '+1'],
            ['name' => 'United Kingdom', 'code' => 'GB', 'phone_code' => '+44'],
            ['name' => 'Germany', 'code' => 'DE', 'phone_code' => '+49'],
            ['name' => 'France', 'code' => 'FR', 'phone_code' => '+33'],
            ['name' => 'Italy', 'code' => 'IT', 'phone_code' => '+39'],
            ['name' => 'Spain', 'code' => 'ES', 'phone_code' => '+34'],
            ['name' => 'Netherlands', 'code' => 'NL', 'phone_code' => '+31'],
            ['name' => 'Belgium', 'code' => 'BE', 'phone_code' => '+32'],
            ['name' => 'Switzerland', 'code' => 'CH', 'phone_code' => '+41'],
            ['name' => 'Austria', 'code' => 'AT', 'phone_code' => '+43'],
            ['name' => 'Sweden', 'code' => 'SE', 'phone_code' => '+46'],
            ['name' => 'Norway', 'code' => 'NO', 'phone_code' => '+47'],
            ['name' => 'Denmark', 'code' => 'DK', 'phone_code' => '+45'],
            ['name' => 'Finland', 'code' => 'FI', 'phone_code' => '+358'],
            ['name' => 'Poland', 'code' => 'PL', 'phone_code' => '+48'],
            ['name' => 'Czech Republic', 'code' => 'CZ', 'phone_code' => '+420'],
            ['name' => 'Hungary', 'code' => 'HU', 'phone_code' => '+36'],
            ['name' => 'Slovakia', 'code' => 'SK', 'phone_code' => '+421'],
            ['name' => 'Slovenia', 'code' => 'SI', 'phone_code' => '+386'],
            ['name' => 'Croatia', 'code' => 'HR', 'phone_code' => '+385'],
            ['name' => 'Bulgaria', 'code' => 'BG', 'phone_code' => '+359'],
            ['name' => 'Romania', 'code' => 'RO', 'phone_code' => '+40'],
            ['name' => 'Greece', 'code' => 'GR', 'phone_code' => '+30'],
            ['name' => 'Portugal', 'code' => 'PT', 'phone_code' => '+351'],
            ['name' => 'Ireland', 'code' => 'IE', 'phone_code' => '+353'],
            ['name' => 'Luxembourg', 'code' => 'LU', 'phone_code' => '+352'],
            ['name' => 'Malta', 'code' => 'MT', 'phone_code' => '+356'],
            ['name' => 'Cyprus', 'code' => 'CY', 'phone_code' => '+357'],
            ['name' => 'Estonia', 'code' => 'EE', 'phone_code' => '+372'],
            ['name' => 'Latvia', 'code' => 'LV', 'phone_code' => '+371'],
            ['name' => 'Lithuania', 'code' => 'LT', 'phone_code' => '+370'],
            ['name' => 'Australia', 'code' => 'AU', 'phone_code' => '+61'],
            ['name' => 'New Zealand', 'code' => 'NZ', 'phone_code' => '+64'],
            ['name' => 'Japan', 'code' => 'JP', 'phone_code' => '+81'],
            ['name' => 'South Korea', 'code' => 'KR', 'phone_code' => '+82'],
            ['name' => 'China', 'code' => 'CN', 'phone_code' => '+86'],
            ['name' => 'India', 'code' => 'IN', 'phone_code' => '+91'],
            ['name' => 'Brazil', 'code' => 'BR', 'phone_code' => '+55'],
            ['name' => 'Argentina', 'code' => 'AR', 'phone_code' => '+54'],
            ['name' => 'Mexico', 'code' => 'MX', 'phone_code' => '+52'],
            ['name' => 'Chile', 'code' => 'CL', 'phone_code' => '+56'],
            ['name' => 'Colombia', 'code' => 'CO', 'phone_code' => '+57'],
            ['name' => 'Peru', 'code' => 'PE', 'phone_code' => '+51'],
            ['name' => 'Venezuela', 'code' => 'VE', 'phone_code' => '+58'],
            ['name' => 'Uruguay', 'code' => 'UY', 'phone_code' => '+598'],
            ['name' => 'Paraguay', 'code' => 'PY', 'phone_code' => '+595'],
            ['name' => 'Bolivia', 'code' => 'BO', 'phone_code' => '+591'],
            ['name' => 'Ecuador', 'code' => 'EC', 'phone_code' => '+593'],
            ['name' => 'Guyana', 'code' => 'GY', 'phone_code' => '+592'],
            ['name' => 'Suriname', 'code' => 'SR', 'phone_code' => '+597'],
            ['name' => 'French Guiana', 'code' => 'GF', 'phone_code' => '+594'],
        ];

        foreach ($countries as $country) {
            Country::create($country);
        }
    }
}
