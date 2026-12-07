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
 * Strings for component 'factor_token', language 'lt', version '4.5'.
 *
 * @package     factor_token
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['event:token_created'] = 'DFA raktas sukurtas.';
$string['form:trust'] = 'Pasitikėti šiuo įrenginiu {$a}.';
$string['pluginname'] = 'Pasitikėti šiuo įrenginiu';
$string['privacy:metadata'] = 'Faktoriaus „Pasitikėti šiuo įrenginiu“ papildinys nesaugo jokių asmens duomenų.';
$string['settings:expireovernight'] = 'Pasitikėjimas baigiasi per naktį';
$string['settings:expireovernight_help'] = 'Šis nustatymas priverčia prieigos raktus nustoti galioti per naktį, kad naudotojai nebūtų trukdomi dienos viduryje. Vietoj to, pasibaigus galiojimui, jų bus paprašyta autentifikuotis keliais veiksniais dienos pradžioje.';
$string['settings:expiry'] = 'Pasitikėjimo trukmė';
$string['settings:expiry_help'] = 'Kiek laiko įrenginiu pasitikima, kol vėl pareikalaujama kelių veiksnių autentifikavimo.';
$string['summarycondition'] = 'naudotojas anksčiau pasitikėjo šiuo prietaisu.';
$string['tokenstoredindevice'] = 'Naudotojo, kurio ID {$a->userid}, įrenginyje saugomas kelių veiksnių autentifikavimo prieigos raktas. <br> Informacija: {$a->string}.';
