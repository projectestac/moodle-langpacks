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
 * Strings for component 'factor_iprange', language 'lt', version '4.5'.
 *
 * @package     factor_iprange
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allowedipsempty'] = 'Šiuo metu šio faktoriaus niekas negalės įvykdyti! Galite įtraukti savo IP adresą (<i>{$a->ip}</i>)';
$string['allowedipshasmyip'] = 'Jūsų IP (<i>{$a->ip}</i>) yra sąraše, ir jūs praeisite šį faktorių.';
$string['allowedipshasntmyip'] = 'Jūsų IP (<i>{$a->ip}</i>) nėra sąraše, todėl šio faktoriaus nepraeisite.';
$string['pluginname'] = 'IP diapazonas';
$string['privacy:metadata'] = 'IP diapazono faktoriaus papildinys nesaugo jokių asmens duomenų.';
$string['settings:safeips'] = 'Saugūs IP diapazonai';
$string['settings:safeips_help'] = 'Įveskite IP adresų arba potinklių, kuriems šis faktorius bus laikomas įvykdytu, sąrašą. Jei paliksite tuščią, šio faktoriaus niekas negalės įvykdyti. {$a->info} {$a->syntax}';
$string['summarycondition'] = 'yra apsaugotame tinkle';
