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
 * Strings for component 'factor_webauthn', language 'lt', version '4.5'.
 *
 * @package     factor_webauthn
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action:manage'] = 'Tvarkyti saugumo raktą';
$string['action:revoke'] = 'Pašalinti saugumo raktą';
$string['authenticator:ble'] = 'BLE';
$string['authenticator:hybrid'] = 'Hibridinis';
$string['authenticator:internal'] = 'Vidinis';
$string['authenticator:nfc'] = 'NFC';
$string['authenticator:usb'] = 'USB';
$string['authenticatorname'] = 'Saugos rakto pavadinimas';
$string['error'] = 'Nepavyko autentifikuoti';
$string['error:alreadyregistered'] = 'Ši saugumo rakto paslaptis jau užregistruota.';
$string['info'] = 'Naudokite fizinį saugumo raktą arba pirštų atspaudų skaitytuvą.';
$string['logindesc'] = 'Spustelėkite Tęsti, jei norite naudoti saugumo raktą.';
$string['loginoption'] = 'Naudoti saugumo raktą';
$string['loginskip'] = 'Neturiu savo saugos rakto';
$string['loginsubmit'] = 'Tęsti';
$string['logintitle'] = 'Patvirtinkite, kad tai jūs, naudodami saugumo raktą';
$string['managefactor'] = 'Tvarkyti saugumo raktą';
$string['managefactorbutton'] = 'Tvarkyti';
$string['manageinfo'] = 'Autentifikavimui naudojate „{$a}“.';
$string['pluginname'] = 'Saugos raktas';
$string['privacy:metadata'] = 'Saugumo rakto faktoriaus papildinys nesaugo jokių asmens duomenų.';
$string['register'] = 'Registruoti saugumo raktą';
$string['replacefactor'] = 'Pakeisti saugumo raktą';
$string['replacefactorconfirmation'] = 'Pakeisti „{$a}“ saugumo raktą?';
$string['revokefactorconfirmation'] = 'Pašalinti „{$a}“ saugumo raktą?';
$string['settings:authenticatortypes'] = 'Autentifikatoriaus tipai';
$string['settings:authenticatortypes_help'] = 'Tam tikrų tipų autentifikatorių perjungimas';
$string['settings:userverification'] = 'Naudotojo patikra';
$string['settings:userverification_help'] = 'Taip užtikrinama, kad autentiškumą patvirtinantis asmuo iš tikrųjų yra tas, kuo sakosi esąs. Naudotojo patvirtinimas gali būti įvairių formų, pvz., slaptažodis, PIN kodas, piršto atspaudas ir kt.';
$string['setupfactor'] = 'Nustatyti saugumo raktą';
$string['setupfactor:instructionsregistersecuritykey'] = '2. Užregistruokite saugumo raktą.';
$string['setupfactor:instructionssecuritykeyname'] = '1. Suteikite raktui pavadinimą.';
$string['setupfactor:intro'] = 'Saugumo raktas – tai fizinis įrenginys, kurį galite naudoti autentifikuodamiesi. Saugumo raktai gali būti USB raktai, Bluetooth įrenginiai ar net integruoti pirštų atspaudų skaitytuvai jūsų telefone ar kompiuteryje.';
$string['setupfactor:securitykeyinfo'] = 'Tai padeda nustatyti, kokį saugumo raktą naudojate.';
$string['setupfactorbutton'] = 'Nustatyti';
$string['setupfactorbuttonadditional'] = 'Pridėti saugumo raktą';
$string['summarycondition'] = 'naudojant WebAuthn palaikantį autentifikatorių';
$string['userverification:discouraged'] = 'Naudotojo tapatybės patvirtinimas neturėtų būti naudojamas, pvz., kad naudotojui reikėtų atlikti kuo mažiau veiksmų';
$string['userverification:preferred'] = 'Pageidautina, kad naudotojo patvirtinimas būtų atliktas, tačiau autentiškumo nustatymas nepavyksta, jei nėra naudotojo patvirtinimo.';
$string['userverification:required'] = 'Reikalingas naudotojo tapatybės patvirtinimas (pvz., PIN kodu). Autentifikacija nepavyksta, jei raktas neturi naudotojo patvirtinimo';
