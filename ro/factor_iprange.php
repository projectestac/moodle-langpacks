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
 * Strings for component 'factor_iprange', language 'ro', version '4.5'.
 *
 * @package     factor_iprange
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allowedipsempty'] = 'Nimeni nu va trece momentan de acest factor! Puteți adăuga propria adresă IP (<i>{$a->ip}</i>)';
$string['allowedipshasmyip'] = 'IP-ul tău (<i>{$a->ip}</i>) este în listă și vei trece de acest factor de autentificare.';
$string['allowedipshasntmyip'] = 'IP-ul tău (<i>{$a->ip}</i>) nu este în listă și nu vei trece de acest factor de autentificare.';
$string['pluginname'] = 'Interval IP-uri';
$string['privacy:metadata'] = 'Pluginul IP range factor nu stochează date personale.';
$string['settings:safeips'] = 'Interval de IP-uri recunoscute';
$string['settings:safeips_help'] = 'Introduceți o listă de adrese IP sau subrețele care vor fi considerate ca factor de trecere. Dacă este necompletat, nimeni nu va trece de acest factor. {$a->info} {$a->syntax}';
$string['summarycondition'] = 'este într-o rețea sigură';
