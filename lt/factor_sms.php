<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Strings for component 'factor_sms', language 'lt', version '4.5'.
 *
 * @package     factor_sms
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action:manage'] = 'Mobiliojo telefono numerio valdymas';
$string['action:revoke'] = 'Pašalinti mobiliojo telefono numerį';
$string['addnumber'] = 'Mobilaus telefono numeris';
$string['clientnotfound'] = 'AWS paslaugos klientas nerastas. Klientas turi būti nurodytas visiškai kvalifikuotu klasės pavadinimu, pvz., \\Aws\\S3\\S3Client.';
$string['editphonenumber'] = 'Redaguoti telefono numerį';
$string['editphonenumberinfo'] = 'Jei negavote kodo arba įvedėte neteisingą skaičių, redaguokite jį ir bandykite dar kartą.';
$string['error:emptyverification'] = 'Tuščias kodas. Bandykite dar kartą.';
$string['error:wrongphonenumber'] = 'Jūsų nurodytas telefono numeris yra netinkamo formato.';
$string['error:wrongverification'] = 'Kodas neteisingas. Bandykite dar kartą.';
$string['errorawsconection'] = 'Klaida jungiantis prie AWS serverio: {$a}';
$string['errorsmssent'] = 'Klaida siunčiant SMS žinutę su jūsų patvirtinimo kodu.';
$string['event:smssent'] = 'Išsiųsta SMS žinutė.';
$string['event:smssentdescription'] = 'Naudotojui, kurio ID {$a->userid}, SMS žinute buvo išsiųstas patvirtinimo kodas. Informacija: {$a->debuginfo}';
$string['info'] = 'Į pasirinktą mobiliojo telefono numerį atsiųskite patvirtinimo kodą.';
$string['logindesc'] = 'SMS žinutė, kurioje yra 6 skaitmenų kodas, išsiųsta mobiliojo telefono numeriu {$a}';
$string['loginoption'] = 'Gauti kodą į mobilųjį telefoną';
$string['loginskip'] = 'Negavau kodo';
$string['loginsubmit'] = 'Tęsti';
$string['logintitle'] = 'Įveskite į mobilųjį telefoną atsiųstą patvirtinimo kodą';
$string['managefactor'] = 'SMS žinučių valdymas';
$string['managefactorbutton'] = 'Tvarkyti';
$string['manageinfo'] = 'Autentifikavimui naudojate „{$a}“.';
$string['notification:smsgatewaymigration'] = 'SMS nustatymai perkelti';
$string['notification:smsgatewaymigrationinfo'] = 'Dabar galima naudoti naują SMS posistemę visoms su SMS susijusioms funkcijoms tvarkyti ir konfigūruoti. Esamos SMS konfigūracijos perkeltos į puslapį <a href="{$a}">SMS tinklų sąsajos</a>.';
$string['phonehelp'] = 'Įveskite savo mobiliojo telefono numerį (įskaitant šalies kodą), kad gautumėte patvirtinimo kodą.';
$string['pluginname'] = 'SMS mobiliuoju telefonu';
$string['privacy:metadata'] = 'SMS mobiliuoju telefonu faktoriaus papildinys nesaugo jokių asmeninių duomenų.';
$string['revokefactorconfirmation'] = 'Pašalinti „{$a}“ SMS?';
$string['settings:aws'] = 'AWS SNS';
$string['settings:aws:key'] = 'Raktas';
$string['settings:aws:key_help'] = '"Amazon" API rakto kredencialas.';
$string['settings:aws:region'] = 'Regionas';
$string['settings:aws:region_help'] = 'Amazon API tinklų sąsajos regionas.';
$string['settings:aws:secret'] = 'Paslaptis';
$string['settings:aws:secret_help'] = 'Amazon API paslapties kredencialas.';
$string['settings:aws:usecredchain'] = 'AWS įgaliojimų paieška naudojant numatytąją įgaliojimų teikėjo grandinę';
$string['settings:countrycode'] = 'Šalies kodas';
$string['settings:countrycode_help'] = 'Telefono kodas be + kaip numatytoji reikšmė, jei naudotojai neįveda tarptautinio numerio su + priekyje.

Telefono kodų sąrašą rasite šioje nuorodoje: {$a}';
$string['settings:duration'] = 'Galiojimo trukmė';
$string['settings:duration_help'] = 'Kodo galiojimo laikotarpis.';
$string['settings:gateway'] = 'SMS tinklų sąsaja';
$string['settings:gateway_help'] = 'SMS paslaugų teikėjas, per kurį norite siųsti žinutes';
$string['settings:setupdesc'] = 'Norėdami naudoti SMS kaip autentifikavimo faktorių, pirmiausia turite <a href="{$a}">nustatyti SMS tinklų sąsają</a>.';
$string['settings:smsgateway'] = 'SMS tinklų sąsaja';
$string['settings:smsgateway_help'] = 'Pasirinkite sąsają iš sąrašo arba <a href="{$a}">sukurkite naują sąsają</a>.';
$string['setupfactor'] = 'SMS nustatymai';
$string['setupfactorbutton'] = 'Nustatyti';
$string['setupsubmitcode'] = 'Išsaugoti';
$string['setupsubmitphone'] = 'Siųsti kodą';
$string['smsstring'] = '{$a->code} yra jūsų „{$a->fullname}“ vienkartinis saugumo kodas.

@{$a->url} #{$a->code}';
$string['summarycondition'] = 'Naudojant vienkartinį SMS saugumo kodą';
