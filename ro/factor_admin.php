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
 * Strings for component 'factor_admin', language 'ro', version '4.5'.
 *
 * @package     factor_admin
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['info'] = 'Acest factor permite ca a NU fi administrator să conteze ca factor. Scopul său este de a se asigura că administratorii necesită o securitate mai strictă, astfel încât utilizatorii obișnuiți să primească implicit greutatea, în timp ce administratorii trebuie să folosească alți factori.';
$string['pluginname'] = 'Non-administrator';
$string['privacy:metadata'] = 'Plugin-ul Non-administrator factor nu stochează date personale';
$string['settings:weight_help'] = 'Acest factor este acordat utilizatorilor obișnuiți, astfel încât administratorii trebuie să aibă mai mulți factori decât un utilizator obișnuit pe care să îi treacă.';
$string['summarycondition'] = 'nu este un administrator';
