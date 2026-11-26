<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CountryDialCodeSeeder extends Seeder
{
    public function run(): void
    {
        collect($this->countries())->each(function (array $country): void {
            Country::withTrashed()->updateOrCreate(
                ['slug' => Str::slug($country['name'])],
                [
                    'name' => $country['name'],
                    'dial_code' => $country['dial_code'],
                    'currency_code' => $country['currency_code'],
                    'currency_symbol' => $this->currencySymbol($country['currency_code']),
                    'deleted_at' => null,
                ]
            );
        });
    }

    private function countries(): array
    {
        $rows = <<<'CSV'
Afghanistan,+93,AFN
Albania,+355,ALL
Algeria,+213,DZD
American Samoa,+1-684,USD
Andorra,+376,EUR
Angola,+244,AOA
Anguilla,+1-264,XCD
Antigua and Barbuda,+1-268,XCD
Argentina,+54,ARS
Armenia,+374,AMD
Aruba,+297,AWG
Australia,+61,AUD
Austria,+43,EUR
Azerbaijan,+994,AZN
Bahamas,+1-242,BSD
Bahrain,+973,BHD
Bangladesh,+880,BDT
Barbados,+1-246,BBD
Belarus,+375,BYN
Belgium,+32,EUR
Belize,+501,BZD
Benin,+229,XOF
Bermuda,+1-441,BMD
Bhutan,+975,BTN
Bolivia,+591,BOB
Bosnia and Herzegovina,+387,BAM
Botswana,+267,BWP
Brazil,+55,BRL
British Indian Ocean Territory,+246,USD
British Virgin Islands,+1-284,USD
Brunei,+673,BND
Bulgaria,+359,EUR
Burkina Faso,+226,XOF
Burundi,+257,BIF
Cambodia,+855,KHR
Cameroon,+237,XAF
Canada,+1,CAD
Cape Verde,+238,CVE
Cayman Islands,+1-345,KYD
Central African Republic,+236,XAF
Chad,+235,XAF
Chile,+56,CLP
China,+86,CNY
Christmas Island,+61,AUD
Cocos Islands,+61,AUD
Colombia,+57,COP
Comoros,+269,KMF
Congo,+242,XAF
Cook Islands,+682,NZD
Costa Rica,+506,CRC
Croatia,+385,EUR
Cuba,+53,CUP
Curacao,+599,XCG
Cyprus,+357,EUR
Czech Republic,+420,CZK
Democratic Republic of the Congo,+243,CDF
Denmark,+45,DKK
Djibouti,+253,DJF
Dominica,+1-767,XCD
Dominican Republic,+1-809,DOP
Ecuador,+593,USD
Egypt,+20,EGP
El Salvador,+503,USD
Equatorial Guinea,+240,XAF
Eritrea,+291,ERN
Estonia,+372,EUR
Eswatini,+268,SZL
Ethiopia,+251,ETB
Falkland Islands,+500,FKP
Faroe Islands,+298,DKK
Fiji,+679,FJD
Finland,+358,EUR
France,+33,EUR
French Polynesia,+689,XPF
Gabon,+241,XAF
Gambia,+220,GMD
Georgia,+995,GEL
Germany,+49,EUR
Ghana,+233,GHS
Gibraltar,+350,GIP
Greece,+30,EUR
Greenland,+299,DKK
Grenada,+1-473,XCD
Guam,+1-671,USD
Guatemala,+502,GTQ
Guernsey,+44-1481,GBP
Guinea,+224,GNF
Guinea-Bissau,+245,XOF
Guyana,+592,GYD
Haiti,+509,HTG
Honduras,+504,HNL
Hong Kong,+852,HKD
Hungary,+36,HUF
Iceland,+354,ISK
India,+91,INR
Indonesia,+62,IDR
Iran,+98,IRR
Iraq,+964,IQD
Ireland,+353,EUR
Isle of Man,+44-1624,GBP
Israel,+972,ILS
Italy,+39,EUR
Ivory Coast,+225,XOF
Jamaica,+1-876,JMD
Japan,+81,JPY
Jersey,+44-1534,GBP
Jordan,+962,JOD
Kazakhstan,+7,KZT
Kenya,+254,KES
Kiribati,+686,AUD
Kosovo,+383,EUR
Kuwait,+965,KWD
Kyrgyzstan,+996,KGS
Laos,+856,LAK
Latvia,+371,EUR
Lebanon,+961,LBP
Lesotho,+266,LSL
Liberia,+231,LRD
Libya,+218,LYD
Liechtenstein,+423,CHF
Lithuania,+370,EUR
Luxembourg,+352,EUR
Macau,+853,MOP
Madagascar,+261,MGA
Malawi,+265,MWK
Malaysia,+60,MYR
Maldives,+960,MVR
Mali,+223,XOF
Malta,+356,EUR
Marshall Islands,+692,USD
Mauritania,+222,MRU
Mauritius,+230,MUR
Mayotte,+262,EUR
Mexico,+52,MXN
Micronesia,+691,USD
Moldova,+373,MDL
Monaco,+377,EUR
Mongolia,+976,MNT
Montenegro,+382,EUR
Montserrat,+1-664,XCD
Morocco,+212,MAD
Mozambique,+258,MZN
Myanmar,+95,MMK
Namibia,+264,NAD
Nauru,+674,AUD
Nepal,+977,NPR
Netherlands,+31,EUR
New Caledonia,+687,XPF
New Zealand,+64,NZD
Nicaragua,+505,NIO
Niger,+227,XOF
Nigeria,+234,NGN
Niue,+683,NZD
North Korea,+850,KPW
North Macedonia,+389,MKD
Northern Mariana Islands,+1-670,USD
Norway,+47,NOK
Oman,+968,OMR
Pakistan,+92,PKR
Palau,+680,USD
Palestine,+970,ILS
Panama,+507,PAB
Papua New Guinea,+675,PGK
Paraguay,+595,PYG
Peru,+51,PEN
Philippines,+63,PHP
Pitcairn,+64,NZD
Poland,+48,PLN
Portugal,+351,EUR
Puerto Rico,+1-787,USD
Qatar,+974,QAR
Reunion,+262,EUR
Romania,+40,RON
Russia,+7,RUB
Rwanda,+250,RWF
Saint Barthelemy,+590,EUR
Saint Helena,+290,SHP
Saint Kitts and Nevis,+1-869,XCD
Saint Lucia,+1-758,XCD
Saint Martin,+590,EUR
Saint Pierre and Miquelon,+508,EUR
Saint Vincent and the Grenadines,+1-784,XCD
Samoa,+685,WST
San Marino,+378,EUR
Sao Tome and Principe,+239,STN
Saudi Arabia,+966,SAR
Senegal,+221,XOF
Serbia,+381,RSD
Seychelles,+248,SCR
Sierra Leone,+232,SLE
Singapore,+65,SGD
Sint Maarten,+1-721,XCG
Slovakia,+421,EUR
Slovenia,+386,EUR
Solomon Islands,+677,SBD
Somalia,+252,SOS
South Africa,+27,ZAR
South Korea,+82,KRW
South Sudan,+211,SSP
Spain,+34,EUR
Sri Lanka,+94,LKR
Sudan,+249,SDG
Suriname,+597,SRD
Svalbard and Jan Mayen,+47,NOK
Sweden,+46,SEK
Switzerland,+41,CHF
Syria,+963,SYP
Taiwan,+886,TWD
Tajikistan,+992,TJS
Tanzania,+255,TZS
Thailand,+66,THB
Timor-Leste,+670,USD
Togo,+228,XOF
Tokelau,+690,NZD
Tonga,+676,TOP
Trinidad and Tobago,+1-868,TTD
Tunisia,+216,TND
Turkey,+90,TRY
Turkmenistan,+993,TMT
Turks and Caicos Islands,+1-649,USD
Tuvalu,+688,AUD
U.S. Virgin Islands,+1-340,USD
Uganda,+256,UGX
Ukraine,+380,UAH
United Arab Emirates,+971,AED
United Kingdom,+44,GBP
United States,+1,USD
Uruguay,+598,UYU
Uzbekistan,+998,UZS
Vanuatu,+678,VUV
Vatican,+379,EUR
Venezuela,+58,VES
Vietnam,+84,VND
Wallis and Futuna,+681,XPF
Western Sahara,+212,MAD
Yemen,+967,YER
Zambia,+260,ZMW
Zimbabwe,+263,ZWG
CSV;

        return collect(explode("\n", trim($rows)))
            ->map(function (string $row): array {
                [$name, $dialCode, $currencyCode] = str_getcsv($row);

                return [
                    'name' => $name,
                    'dial_code' => $dialCode,
                    'currency_code' => $currencyCode,
                ];
            })
            ->all();
    }

    private function currencySymbol(string $currencyCode): string
    {
        $formatter = new \NumberFormatter('en', \NumberFormatter::CURRENCY);
        $formatter->setTextAttribute(\NumberFormatter::CURRENCY_CODE, $currencyCode);

        $symbol = $formatter->getSymbol(\NumberFormatter::CURRENCY_SYMBOL);

        return $symbol ?: $currencyCode;
    }
}
