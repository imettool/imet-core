<?php

declare(strict_types=1);

/*
 * Copyright (C) 2026 European Union
 * This program is free software: you can redistribute it and/or modify it under the terms of the
 * EUROPEAN UNION PUBLIC LICENCE v. 1.2 as published by the European Union.
 * This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied
 * warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the EUROPEAN UNION PUBLIC LICENCE v. 1.2 for
 * further details. You should have received a copy of the EUROPEAN UNION PUBLIC LICENCE v. 1.2. along with this program.
 * If not, see <https://joinup.ec.europa.eu/collection/eupl/eupl-text-eupl-12 >.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use ImetCore\Helpers\Database;

return new class extends Migration
{
    private const array CURRENCIES = [
        'ADP' => 'Peseta andorrana',
        'AED' => 'Dirham degli Emirati Arabi Uniti',
        'AFA' => 'Afgani (1927–2002)',
        'AFN' => 'Afgani',
        'ALK' => 'Lek albanese (1946–1965)',
        'ALL' => 'Lek albanese',
        'AMD' => 'Dram armeno',
        'ANG' => 'Fiorino delle Antille olandesi',
        'AOA' => 'Kwanza angolano',
        'AOK' => 'Kwanza angolano (1977–1991)',
        'AON' => 'Nuovo kwanza angolano (1990–2000)',
        'AOR' => 'Kwanza riadeguato angolano (1995–1999)',
        'ARA' => 'Austral argentino',
        'ARL' => 'Peso ley argentino (1970–1983)',
        'ARM' => 'Peso argentino (1881–1970)',
        'ARP' => 'Peso argentino (1983–1985)',
        'ARS' => 'Peso argentino',
        'ATS' => 'Scellino austriaco',
        'AUD' => 'Dollaro australiano',
        'AWG' => 'Fiorino di Aruba',
        'AZM' => 'Manat azero (1993–2006)',
        'AZN' => 'Manat azero',
        'BAD' => 'Dinaro della Bosnia-Erzegovina (1992–1994)',
        'BAM' => 'Marco convertibile della Bosnia-Erzegovina',
        'BAN' => 'Nuovo dinaro della Bosnia-Erzegovina (1994–1997)',
        'BBD' => 'Dollaro di Barbados',
        'BDT' => 'Taka bengalese',
        'BEC' => 'Franco belga (convertibile)',
        'BEF' => 'Franco belga',
        'BEL' => 'Franco belga (finanziario)',
        'BGL' => 'Lev forte bulgaro',
        'BGM' => 'Lev socialista bulgaro',
        'BGN' => 'Lev bulgaro',
        'BGO' => 'Lev bulgaro (1879–1952)',
        'BHD' => 'Dinaro del Bahrein',
        'BIF' => 'Franco del Burundi',
        'BMD' => 'Dollaro delle Bermuda',
        'BND' => 'Dollaro del Brunei',
        'BOB' => 'Boliviano',
        'BOL' => 'Boliviano (1863–1963)',
        'BOP' => 'Peso boliviano',
        'BOV' => 'Mvdol boliviano',
        'BRB' => 'Cruzeiro novo brasiliano (1967–1986)',
        'BRC' => 'Cruzado brasiliano (1986–1989)',
        'BRE' => 'Cruzeiro brasiliano (1990–1993)',
        'BRL' => 'Real brasiliano',
        'BRN' => 'Cruzado novo brasiliano (1989–1990)',
        'BRR' => 'Cruzeiro brasiliano (1993–1994)',
        'BRZ' => 'Cruzeiro brasiliano (1942–1967)',
        'BSD' => 'Dollaro delle Bahamas',
        'BTN' => 'Ngultrum bhutanese',
        'BUK' => 'Kyat birmano',
        'BWP' => 'Pula del Botswana',
        'BYB' => 'Rublo bielorusso (1994–1999)',
        'BYN' => 'Rublo bielorusso',
        'BYR' => 'Rublo bielorusso (2000–2016)',
        'BZD' => 'Dollaro del Belize',
        'CAD' => 'Dollaro canadese',
        'CDF' => 'Franco congolese',
        'CHE' => 'Euro WIR',
        'CHF' => 'Franco svizzero',
        'CHW' => 'Franco WIR',
        'CLE' => 'Escudo cileno',
        'CLF' => 'Unità di conto cilena (UF)',
        'CLP' => 'Peso cileno',
        'CNX' => 'Dollaro della Banca popolare cinese',
        'CNY' => 'Yuan cinese',
        'COP' => 'Peso colombiano',
        'COU' => 'Unità di valore reale colombiana',
        'CRC' => 'Colón costaricano',
        'CSD' => 'Dinaro serbo (2002–2006)',
        'CSK' => 'Corona forte cecoslovacca',
        'CUC' => 'Peso cubano convertibile',
        'CUP' => 'Peso cubano',
        'CVE' => 'Escudo capoverdiano',
        'CYP' => 'Sterlina cipriota',
        'CZK' => 'Corona ceca',
        'DDM' => 'Marco della Germania Est',
        'DEM' => 'Marco tedesco',
        'DJF' => 'Franco di Gibuti',
        'DKK' => 'Corona danese',
        'DOP' => 'Peso dominicano',
        'DZD' => 'Dinaro algerino',
        'ECS' => 'Sucre ecuadoriano',
        'ECV' => 'Unità di valore costante ecuadoriana',
        'EEK' => 'Corona estone',
        'EGP' => 'Sterlina egiziana',
        'ERN' => 'Nakfa eritreo',
        'ESA' => 'Peseta spagnola (conto A)',
        'ESB' => 'Peseta spagnola (conto convertibile)',
        'ESP' => 'Peseta spagnola',
        'ETB' => 'Birr etiope',
        'EUR' => 'Euro',
        'FIM' => 'Marco finlandese',
        'FJD' => 'Dollaro delle Figi',
        'FKP' => 'Sterlina delle Falkland',
        'FRF' => 'Franco francese',
        'GBP' => 'Sterlina britannica',
        'GEK' => 'Kupon larit georgiano',
        'GEL' => 'Lari georgiano',
        'GHC' => 'Cedi ghanese (1979–2007)',
        'GHS' => 'Cedi ghanese',
        'GIP' => 'Sterlina di Gibilterra',
        'GMD' => 'Dalasi gambiano',
        'GNF' => 'Franco guineano',
        'GNS' => 'Syli guineano',
        'GQE' => 'Ekwele della Guinea Equatoriale',
        'GRD' => 'Dracma greca',
        'GTQ' => 'Quetzal guatemalteco',
        'GWE' => 'Escudo della Guinea portoghese',
        'GWP' => 'Peso della Guinea-Bissau',
        'GYD' => 'Dollaro della Guyana',
        'HKD' => 'Dollaro di Hong Kong',
        'HNL' => 'Lempira honduregna',
        'HRD' => 'Dinaro croato',
        'HRK' => 'Kuna croata',
        'HTG' => 'Gourde haitiano',
        'HUF' => 'Fiorino ungherese',
        'IDR' => 'Rupia indonesiana',
        'IEP' => 'Sterlina irlandese',
        'ILP' => 'Sterlina israeliana',
        'ILR' => 'Shekel israeliano (1980–1985)',
        'ILS' => 'Nuovo shekel israeliano',
        'INR' => 'Rupia indiana',
        'IQD' => 'Dinaro iracheno',
        'IRR' => 'Rial iraniano',
        'ISJ' => 'Corona islandese (1918–1981)',
        'ISK' => 'Corona islandese',
        'ITL' => 'Lira italiana',
        'JMD' => 'Dollaro giamaicano',
        'JOD' => 'Dinaro giordano',
        'JPY' => 'Yen giapponese',
        'KES' => 'Scellino keniota',
        'KGS' => 'Som kirghiso',
        'KHR' => 'Riel cambogiano',
        'KMF' => 'Franco comoriano',
        'KPW' => 'Won nordcoreano',
        'KRH' => 'Hwan sudcoreano (1953–1962)',
        'KRO' => 'Won sudcoreano (1945–1953)',
        'KRW' => 'Won sudcoreano',
        'KWD' => 'Dinaro kuwaitiano',
        'KYD' => 'Dollaro delle Isole Cayman',
        'KZT' => 'Tenge kazako',
        'LAK' => 'Kip laotiano',
        'LBP' => 'Lira libanese',
        'LKR' => 'Rupia dello Sri Lanka',
        'LRD' => 'Dollaro liberiano',
        'LSL' => 'Loti del Lesotho',
        'LTL' => 'Litas lituano',
        'LTT' => 'Talonas lituano',
        'LUC' => 'Franco convertibile lussemburghese',
        'LUF' => 'Franco lussemburghese',
        'LUL' => 'Franco finanziario lussemburghese',
        'LVL' => 'Lats lettone',
        'LVR' => 'Rublo lettone',
        'LYD' => 'Dinaro libico',
        'MAD' => 'Dirham marocchino',
        'MAF' => 'Franco marocchino',
        'MCF' => 'Franco monegasco',
        'MDC' => 'Cupon moldavo',
        'MDL' => 'Leu moldavo',
        'MGA' => 'Ariary malgascio',
        'MGF' => 'Franco malgascio',
        'MKD' => 'Dinaro macedone',
        'MKN' => 'Dinaro macedone (1992–1993)',
        'MLF' => 'Franco maliano',
        'MMK' => 'Kyat del Myanmar',
        'MNT' => 'Tugrik mongolo',
        'MOP' => 'Pataca di Macao',
        'MRO' => 'Ouguiya mauritana',
        'MTL' => 'Lira maltese',
        'MTP' => 'Sterlina maltese',
        'MUR' => 'Rupia mauriziana',
        'MVP' => 'Rupia maldiviana (1947–1981)',
        'MVR' => 'Rufiyaa maldiviana',
        'MWK' => 'Kwacha malawiano',
        'MXN' => 'Peso messicano',
        'MXP' => "Peso messicano d'argento (1861–1992)",
        'MXV' => 'Unità di investimento messicana',
        'MYR' => 'Ringgit malese',
        'MZE' => 'Escudo mozambicano',
        'MZM' => 'Metical mozambicano (1980–2006)',
        'MZN' => 'Metical mozambicano',
        'NAD' => 'Dollaro namibiano',
        'NGN' => 'Naira nigeriana',
        'NIC' => 'Córdoba nicaraguense (1988–1991)',
        'NIO' => 'Córdoba nicaraguense',
        'NLG' => 'Fiorino olandese',
        'NOK' => 'Corona norvegese',
        'NPR' => 'Rupia nepalese',
        'NZD' => 'Dollaro neozelandese',
        'OMR' => "Rial dell'Oman",
        'PAB' => 'Balboa panamense',
        'PEI' => 'Inti peruviano',
        'PEN' => 'Sol peruviano',
        'PES' => 'Sol peruviano (1863–1965)',
        'PGK' => 'Kina papuana',
        'PHP' => 'Peso filippino',
        'PKR' => 'Rupia pakistana',
        'PLN' => 'Złoty polacco',
        'PLZ' => 'Złoty polacco (1950–1995)',
        'PTE' => 'Escudo portoghese',
        'PYG' => 'Guaraní paraguayano',
        'QAR' => 'Rial del Qatar',
        'RHD' => 'Dollaro rhodesiano',
        'ROL' => 'Leu rumeno (1952–2006)',
        'RON' => 'Leu rumeno',
        'RSD' => 'Dinaro serbo',
        'RUB' => 'Rublo russo',
        'RUR' => 'Rublo russo (1991–1998)',
        'RWF' => 'Franco ruandese',
        'SAR' => 'Riyal saudita',
        'SBD' => 'Dollaro delle Isole Salomone',
        'SCR' => 'Rupia delle Seychelles',
        'SDD' => 'Dinaro sudanese (1992–2007)',
        'SDG' => 'Sterlina sudanese',
        'SDP' => 'Sterlina sudanese (1957–1998)',
        'SEK' => 'Corona svedese',
        'SGD' => 'Dollaro di Singapore',
        'SHP' => "Sterlina di Sant'Elena",
        'SIT' => 'Tallero sloveno',
        'SKK' => 'Corona slovacca',
        'SLL' => 'Leone della Sierra Leone',
        'SOS' => 'Scellino somalo',
        'SRD' => 'Dollaro del Suriname',
        'SRG' => 'Fiorino del Suriname',
        'SSP' => 'Sterlina sudsudanese',
        'STD' => 'Dobra di São Tomé e Príncipe',
        'SUR' => 'Rublo sovietico',
        'SVC' => 'Colón salvadoregno',
        'SYP' => 'Lira siriana',
        'SZL' => 'Lilangeni dello Swaziland',
        'THB' => 'Baht thailandese',
        'TJR' => 'Rublo tagiko',
        'TJS' => 'Somoni tagiko',
        'TMM' => 'Manat turkmeno (1993–2009)',
        'TMT' => 'Manat turkmeno',
        'TND' => 'Dinaro tunisino',
        'TOP' => 'Paʻanga tongano',
        'TPE' => 'Escudo timorese',
        'TRL' => 'Lira turca (1922–2005)',
        'TRY' => 'Lira turca',
        'TTD' => 'Dollaro di Trinidad e Tobago',
        'TWD' => 'Nuovo dollaro taiwanese',
        'TZS' => 'Scellino della Tanzania',
        'UAH' => 'Grivnia ucraina',
        'UAK' => 'Karbovanets ucraino',
        'UGS' => 'Scellino ugandese (1966–1987)',
        'UGX' => 'Scellino ugandese',
        'USD' => 'Dollaro statunitense',
        'USN' => 'Dollaro statunitense (giorno successivo)',
        'USS' => 'Dollaro statunitense (stesso giorno)',
        'UYI' => 'Peso uruguaiano (unità indicizzate)',
        'UYP' => 'Peso uruguaiano (1975–1993)',
        'UYU' => 'Peso uruguaiano',
        'UZS' => 'Som uzbeko',
        'VEB' => 'Bolívar venezuelano (1871–2008)',
        'VEF' => 'Bolívar venezuelano',
        'VND' => 'Dong vietnamita',
        'VNN' => 'Dong vietnamita (1978–1985)',
        'VUV' => 'Vatu di Vanuatu',
        'WST' => 'Tala samoano',
        'XAF' => "Franco CFA dell'Africa centrale",
        'XCD' => 'Dollaro dei Caraibi orientali',
        'XEU' => 'Unità di conto europea (ECU)',
        'XFO' => 'Franco oro francese',
        'XFU' => 'Franco UIC francese',
        'XOF' => "Franco CFA dell'Africa occidentale",
        'XPF' => 'Franco CFP',
        'XRE' => 'Fondi RINET',
        'YDD' => 'Dinaro yemenita',
        'YER' => 'Rial yemenita',
        'YUD' => 'Dinaro forte jugoslavo (1966–1990)',
        'YUM' => 'Nuovo dinaro jugoslavo (1994–2002)',
        'YUN' => 'Dinaro convertibile jugoslavo (1990–1992)',
        'YUR' => 'Dinaro riformato jugoslavo (1992–1993)',
        'ZAL' => 'Rand sudafricano (finanziario)',
        'ZAR' => 'Rand sudafricano',
        'ZMK' => 'Kwacha zambiano (1968–2012)',
        'ZMW' => 'Kwacha zambiano',
        'ZRN' => 'Nuovo zaire dello Zaire (1993–1998)',
        'ZRZ' => 'Zaire dello Zaire (1971–1993)',
        'ZWD' => 'Dollaro dello Zimbabwe (1980–2008)',
        'ZWL' => 'Dollaro dello Zimbabwe (2009)',
        'ZWR' => 'Dollaro dello Zimbabwe (2008)',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->addNames('countries', 'iso3', $this->countries());
        $this->addNames('currencies', 'iso', self::CURRENCIES);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['countries', 'currencies'] as $table) {
            Schema::table(Database::getTable(Database::COMMON_SCHEMA, $table), function (Blueprint $table): void {
                $table->dropColumn('name_it');
            });
        }
    }

    /**
     * Add the "name_it" column to the table and fill it
     *
     * @param  array<string, string>  $names
     */
    private function addNames(string $table, string $key, array $names): void
    {
        $table = Database::getTable(Database::COMMON_SCHEMA, $table);

        Schema::table($table, function (Blueprint $table): void {
            $table->text('name_it')->nullable();
        });

        foreach ($names as $code => $name) {
            DB::table($table)->where($key, $code)->update(['name_it' => $name]);
        }
    }

    /**
     * Read the Italian names from the same CSV used to insert the countries
     *
     * @return array<string, string>
     */
    private function countries(): array
    {
        $names = ['AWY' => 'Molto Molto Lontano'];    // fake country

        $file = new SplFileObject(__DIR__.'/countries.csv');
        $file->setFlags(SplFileObject::READ_CSV | SplFileObject::READ_AHEAD | SplFileObject::SKIP_EMPTY);
        $file->setCsvControl(escape: '\\');

        $header = null;
        foreach ($file as $row) {
            if ($header === null) {
                $header = $row;

                continue;
            }

            $country = array_combine($header, $row);
            $names[Str::upper($country['alpha3'])] = $country['it'];
        }

        return $names;
    }
};
