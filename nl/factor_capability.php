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
 * Strings for component 'factor_capability', language 'nl', version '4.5'.
 *
 * @package     factor_capability
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['capability:cannotpassfactor'] = 'Moet andere factor in MFA gebruiken om te authenticeren';
$string['pluginname'] = 'Gebruikerscapaciteit';
$string['privacy:metadata'] = 'De gebruikersmogelijkheden Factor-plugin slaat geen persoonlijke gegevens op';
$string['settings:adminpasses'] = 'Sitebeheerders kunnen deze factor doorgeven';
$string['settings:adminpasses_help'] = 'Standaard slagen beheerders voor alle capaciteitscontroles, inclusief deze die gebruik maakt van \'factor/capability:cannotpassfactor\', wat betekent dat ze niet slagen voor deze factor.
     Indien aangevinkt, zullen alle sitebeheerders deze factor doorgeven als ze deze mogelijkheid niet vanuit een andere rol hebben.
     Als dit niet is aangevinkt, zullen sitebeheerders deze factor niet halen.';
$string['summarycondition'] = 'heeft NIET de mogelijkheid  factor/capability:cannotpassfacto in welke rol dan ook, inclusief sitebeheerder.';
