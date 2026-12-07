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
 * Strings for component 'factor_iprange', language 'nl', version '4.5'.
 *
 * @package     factor_iprange
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allowedipsempty'] = 'Niemand kan voorbij deze factor! Je kunt je eigen IP-adres toevoegen (<i>{$a->ip}</i>)';
$string['allowedipshasmyip'] = 'Je IP (<i>{$a->ip}</i>) staat in de lijst en je kunt  voorbij deze factor.';
$string['allowedipshasntmyip'] = 'Je IP (<i>{$a->ip}</i>) staat niet in de lijst en je kunt niet voorbij deze factor.';
$string['pluginname'] = 'IP-bereik';
$string['privacy:metadata'] = 'De IP-bereikfactor-plug-in slaat geen persoonlijke gegevens op';
$string['settings:safeips'] = 'Veilige IP-bereiken';
$string['settings:safeips_help'] = 'Voer een lijst met IP-adressen of subnetten in die als veilige factor gelden. Als het leeg is, zal niemand voorbij deze factor kunnen. {$a->info} {$a->syntax}';
$string['summarycondition'] = 'bevindt zich op een beveiligd netwerk';
