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
 * Strings for component 'factor_capability', language 'ro', version '4.5'.
 *
 * @package     factor_capability
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['capability:cannotpassfactor'] = 'OPREȘTE ca un rol să treacă factorul de capabilitate al utilizatorului MFA.';
$string['pluginname'] = 'Capabilitatea utilizatorului';
$string['privacy:metadata'] = 'Pluginul Factor de capabilitate utilizator nu stochează date personale.';
$string['settings:adminpasses'] = 'Administratorii site-ului pot trece de acest factor';
$string['settings:adminpasses_help'] = 'În mod implicit, administratorii trec toate verificările de capabilitate (permisiuni), inclusiv aceasta care folosește „factor/capability:cannotpassfactor”, ceea ce înseamnă că nu vor trece acest factor.
     Dacă este bifat, atunci toți administratorii site-ului vor trece acest factor dacă nu au această capacitate dintr-un alt rol.
     Dacă nu este bifat, administratorii site-ului nu vor trece acest factor.';
$string['summarycondition'] = 'NU are capabilitatea factor/capability:cannotpassfactor în niciun rol, inclusiv administrator de site.';
