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
 * Strings for component 'factor_token', language 'nl', version '4.5'.
 *
 * @package     factor_token
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['event:token_created'] = 'MFA-token gemaakt.';
$string['form:trust'] = 'Vertrouw dit apparaat voor {$a}.';
$string['pluginname'] = 'Vertrouw dit apparaat';
$string['privacy:metadata'] = 'De vertrouw dit apparaatfactor-plug-in slaat geen persoonlijke gegevens op.';
$string['settings:expireovernight'] = 'Vertrouwen vervalt \'s nachts';
$string['settings:expireovernight_help'] = 'Dit zorgt ervoor dat tokens \'s nachts verlopen, waardoor onderbrekingen halverwege de dag voor gebruikers worden voorkomen. In plaats daarvan wordt hen aan het begin van een dag na de vervaldatum gevraagd om multifactor-authenticatie.';
$string['settings:expiry'] = 'Duur van vertrouwen';
$string['settings:expiry_help'] = 'De duur dat een apparaat wordt vertrouwd voordat een nieuwe multifactor-verificatie vereist is.';
$string['summarycondition'] = 'de gebruiker heeft dit apparaat eerder vertrouwd';
$string['tokenstoredindevice'] = 'De gebruiker met id {$a->userid} had een multifactor-authenticatie-token opgeslagen op zijn apparaat. <br> Informatie: {$a->string}.';
