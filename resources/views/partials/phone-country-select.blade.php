@php
    $phoneSelectId = $phoneSelectId ?? 'country_code';
    $selectedCountryCode = old('country_code', '91');
@endphp
<div id="{{ $phoneSelectId }}" class="relative shrink-0" data-phone-country-picker data-preserve-selection="{{ old('country_code') !== null ? 'true' : 'false' }}">
    <input type="hidden" name="country_code" value="{{ $selectedCountryCode }}">
    <button type="button" data-phone-country-button
            class="flex h-[46px] cursor-pointer items-center gap-1.5 border-0 border-r border-slate-200 bg-slate-50 px-2.5 outline-none"
            aria-haspopup="listbox" aria-expanded="false">
        <img data-phone-flag src="https://flagcdn.com/w40/in.png" alt="" width="24" height="18" class="h-[18px] w-6 rounded-[2px] object-cover shadow-sm">
        <span data-phone-code class="text-xs font-medium text-slate-700">+91</span>
        <svg class="h-3 w-3 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/></svg>
    </button>
    <div data-phone-menu role="listbox"
         class="absolute left-0 top-[calc(100%+.35rem)] z-[90] hidden max-h-72 w-72 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-xl">
        <div class="border-b border-slate-100 p-2">
            <input type="search" data-country-search placeholder="Search country..." autocomplete="off"
                   class="h-9 w-full rounded-md border border-slate-200 px-3 text-sm outline-none focus:border-saffron-500 focus:ring-2 focus:ring-saffron-100">
        </div>
        <div data-country-options class="max-h-60 overflow-y-auto p-1">
        @foreach ([
            '93' => ['AF','Afghanistan'], '355' => ['AL','Albania'], '213' => ['DZ','Algeria'], '1684' => ['AS','American Samoa'],
            '376' => ['AD','Andorra'], '244' => ['AO','Angola'], '1264' => ['AI','Anguilla'], '672' => ['AQ','Antarctica'],
            '1268' => ['AG','Antigua and Barbuda'], '54' => ['AR','Argentina'], '374' => ['AM','Armenia'], '297' => ['AW','Aruba'],
            '61' => ['AU','Australia'], '43' => ['AT','Austria'], '994' => ['AZ','Azerbaijan'], '1242' => ['BS','Bahamas'],
            '973' => ['BH','Bahrain'], '880' => ['BD','Bangladesh'], '1246' => ['BB','Barbados'], '375' => ['BY','Belarus'],
            '32' => ['BE','Belgium'], '501' => ['BZ','Belize'], '229' => ['BJ','Benin'], '1441' => ['BM','Bermuda'],
            '975' => ['BT','Bhutan'], '591' => ['BO','Bolivia'], '387' => ['BA','Bosnia and Herzegovina'], '267' => ['BW','Botswana'],
            '55' => ['BR','Brazil'], '1284' => ['VG','British Virgin Islands'], '673' => ['BN','Brunei'], '359' => ['BG','Bulgaria'],
            '226' => ['BF','Burkina Faso'], '257' => ['BI','Burundi'], '855' => ['KH','Cambodia'], '237' => ['CM','Cameroon'],
            '1-CA' => ['CA','Canada'], '238' => ['CV','Cape Verde'], '1345' => ['KY','Cayman Islands'], '236' => ['CF','Central African Republic'],
            '235' => ['TD','Chad'], '56' => ['CL','Chile'], '86' => ['CN','China'], '57' => ['CO','Colombia'], '269' => ['KM','Comoros'],
            '242' => ['CG','Congo'], '243' => ['CD','Congo (DRC)'], '682' => ['CK','Cook Islands'], '506' => ['CR','Costa Rica'],
            '225' => ['CI','Cote d’Ivoire'], '385' => ['HR','Croatia'], '53' => ['CU','Cuba'], '599' => ['CW','Curacao'],
            '357' => ['CY','Cyprus'], '420' => ['CZ','Czechia'], '45' => ['DK','Denmark'], '253' => ['DJ','Djibouti'],
            '1767' => ['DM','Dominica'], '1809' => ['DO','Dominican Republic'], '593' => ['EC','Ecuador'], '20' => ['EG','Egypt'],
            '503' => ['SV','El Salvador'], '240' => ['GQ','Equatorial Guinea'], '291' => ['ER','Eritrea'], '372' => ['EE','Estonia'],
            '268' => ['SZ','Eswatini'], '251' => ['ET','Ethiopia'], '500' => ['FK','Falkland Islands'], '298' => ['FO','Faroe Islands'],
            '679' => ['FJ','Fiji'], '358' => ['FI','Finland'], '33' => ['FR','France'], '594' => ['GF','French Guiana'],
            '689' => ['PF','French Polynesia'], '241' => ['GA','Gabon'], '220' => ['GM','Gambia'], '995' => ['GE','Georgia'],
            '49' => ['DE','Germany'], '233' => ['GH','Ghana'], '350' => ['GI','Gibraltar'], '30' => ['GR','Greece'],
            '299' => ['GL','Greenland'], '1473' => ['GD','Grenada'], '590' => ['GP','Guadeloupe'], '1671' => ['GU','Guam'],
            '502' => ['GT','Guatemala'], '44-gg' => ['GG','Guernsey'], '224' => ['GN','Guinea'], '245' => ['GW','Guinea-Bissau'],
            '592' => ['GY','Guyana'], '509' => ['HT','Haiti'], '504' => ['HN','Honduras'], '852' => ['HK','Hong Kong'],
            '36' => ['HU','Hungary'], '354' => ['IS','Iceland'], '91' => ['IN','India'], '62' => ['ID','Indonesia'],
            '98' => ['IR','Iran'], '964' => ['IQ','Iraq'], '353' => ['IE','Ireland'], '44-im' => ['IM','Isle of Man'],
            '972' => ['IL','Israel'], '39' => ['IT','Italy'], '1876' => ['JM','Jamaica'], '81' => ['JP','Japan'],
            '44-je' => ['JE','Jersey'], '962' => ['JO','Jordan'], '7' => ['KZ','Kazakhstan'], '254' => ['KE','Kenya'],
            '686' => ['KI','Kiribati'], '383' => ['XK','Kosovo'], '965' => ['KW','Kuwait'], '996' => ['KG','Kyrgyzstan'],
            '856' => ['LA','Laos'], '371' => ['LV','Latvia'], '961' => ['LB','Lebanon'], '266' => ['LS','Lesotho'],
            '231' => ['LR','Liberia'], '218' => ['LY','Libya'], '423' => ['LI','Liechtenstein'], '370' => ['LT','Lithuania'],
            '352' => ['LU','Luxembourg'], '853' => ['MO','Macao'], '261' => ['MG','Madagascar'], '265' => ['MW','Malawi'],
            '60' => ['MY','Malaysia'], '960' => ['MV','Maldives'], '223' => ['ML','Mali'], '356' => ['MT','Malta'],
            '692' => ['MH','Marshall Islands'], '596' => ['MQ','Martinique'], '222' => ['MR','Mauritania'], '230' => ['MU','Mauritius'],
            '262' => ['YT','Mayotte'], '52' => ['MX','Mexico'], '691' => ['FM','Micronesia'], '373' => ['MD','Moldova'],
            '377' => ['MC','Monaco'], '976' => ['MN','Mongolia'], '382' => ['ME','Montenegro'], '1664' => ['MS','Montserrat'],
            '212' => ['MA','Morocco'], '258' => ['MZ','Mozambique'], '95' => ['MM','Myanmar'], '264' => ['NA','Namibia'],
            '674' => ['NR','Nauru'], '977' => ['NP','Nepal'], '31' => ['NL','Netherlands'], '599' => ['BQ','Bonaire'],
            '687' => ['NC','New Caledonia'], '64' => ['NZ','New Zealand'], '505' => ['NI','Nicaragua'], '227' => ['NE','Niger'],
            '234' => ['NG','Nigeria'], '683' => ['NU','Niue'], '850' => ['KP','North Korea'], '389' => ['MK','North Macedonia'],
            '1670' => ['MP','Northern Mariana Islands'], '47' => ['NO','Norway'], '968' => ['OM','Oman'], '92' => ['PK','Pakistan'],
            '680' => ['PW','Palau'], '970' => ['PS','Palestine'], '507' => ['PA','Panama'], '675' => ['PG','Papua New Guinea'],
            '595' => ['PY','Paraguay'], '51' => ['PE','Peru'], '63' => ['PH','Philippines'], '48' => ['PL','Poland'],
            '351' => ['PT','Portugal'], '1787' => ['PR','Puerto Rico'], '974' => ['QA','Qatar'], '262-re' => ['RE','Reunion'],
            '40' => ['RO','Romania'], '7' => ['RU','Russia'], '250' => ['RW','Rwanda'], '590-bl' => ['BL','Saint Barthelemy'],
            '290' => ['SH','Saint Helena'], '1869' => ['KN','Saint Kitts and Nevis'], '1758' => ['LC','Saint Lucia'],
            '590-mf' => ['MF','Saint Martin'], '508' => ['PM','Saint Pierre and Miquelon'], '1784' => ['VC','Saint Vincent and the Grenadines'],
            '685' => ['WS','Samoa'], '378' => ['SM','San Marino'], '239' => ['ST','Sao Tome and Principe'], '966' => ['SA','Saudi Arabia'],
            '221' => ['SN','Senegal'], '381' => ['RS','Serbia'], '248' => ['SC','Seychelles'], '232' => ['SL','Sierra Leone'],
            '65' => ['SG','Singapore'], '1721' => ['SX','Sint Maarten'], '421' => ['SK','Slovakia'], '386' => ['SI','Slovenia'],
            '677' => ['SB','Solomon Islands'], '252' => ['SO','Somalia'], '27' => ['ZA','South Africa'], '82' => ['KR','South Korea'],
            '211' => ['SS','South Sudan'], '34' => ['ES','Spain'], '94' => ['LK','Sri Lanka'], '249' => ['SD','Sudan'],
            '597' => ['SR','Suriname'], '47-sj' => ['SJ','Svalbard and Jan Mayen'], '46' => ['SE','Sweden'], '41' => ['CH','Switzerland'],
            '963' => ['SY','Syria'], '886' => ['TW','Taiwan'], '992' => ['TJ','Tajikistan'], '255' => ['TZ','Tanzania'],
            '66' => ['TH','Thailand'], '670' => ['TL','Timor-Leste'], '228' => ['TG','Togo'], '690' => ['TK','Tokelau'],
            '676' => ['TO','Tonga'], '1868' => ['TT','Trinidad and Tobago'], '216' => ['TN','Tunisia'], '90' => ['TR','Turkey'],
            '993' => ['TM','Turkmenistan'], '1649' => ['TC','Turks and Caicos Islands'], '688' => ['TV','Tuvalu'],
            '256' => ['UG','Uganda'], '380' => ['UA','Ukraine'], '971' => ['AE','United Arab Emirates'], '44' => ['GB','United Kingdom'],
            '1-US' => ['US','United States'], '598' => ['UY','Uruguay'], '998' => ['UZ','Uzbekistan'], '678' => ['VU','Vanuatu'],
            '379' => ['VA','Vatican City'], '58' => ['VE','Venezuela'], '84' => ['VN','Vietnam'], '1340' => ['VI','US Virgin Islands'],
            '681' => ['WF','Wallis and Futuna'], '212-eh' => ['EH','Western Sahara'], '967' => ['YE','Yemen'], '260' => ['ZM','Zambia'], '263' => ['ZW','Zimbabwe']
        ] as $code => $country)
            @php
                $dialCode = explode('-', $code)[0];
                $countryCode = $country[0];
            @endphp
            <button type="button" role="option"
                    data-country="{{ $countryCode }}" data-dial-code="{{ $dialCode }}"
                    class="flex w-full items-center gap-2 rounded-md px-3 py-2 text-left text-sm text-slate-700 hover:bg-slate-100">
                <img src="https://flagcdn.com/w40/{{ strtolower($countryCode) }}.png" alt="" width="24" height="18" class="h-[18px] w-6 shrink-0 rounded-[2px] object-cover shadow-sm">
                <span class="flex-1">{{ $country[1] }}</span>
                <span class="text-slate-500">+{{ $dialCode }}</span>
            </button>
        @endforeach
    </div>
</div>
</div>
