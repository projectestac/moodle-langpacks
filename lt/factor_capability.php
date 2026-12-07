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
 * Strings for component 'factor_capability', language 'lt', version '4.5'.
 *
 * @package     factor_capability
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['capability:cannotpassfactor'] = 'Autentifikavimui reikia naudoti kitą MFA faktorių';
$string['pluginname'] = 'Naudotojo galimybės';
$string['privacy:metadata'] = 'Naudotojo galimybės faktoriaus papildinys nesaugo jokių asmens duomenų.';
$string['settings:adminpasses'] = 'Svetainės administratoriai gali praleisti šį faktorių';
$string['settings:adminpasses_help'] = 'Pagal numatytuosius nustatymus administratoriai praeina visus galimybių patikrinimus, įskaitant ir šį, kuris naudoja „factor/capability:cannotpassfactor“, todėl jie šio faktoriaus neįvykdo.
    Jei pažymėta, visi svetainės administratoriai įvykdys šį faktorių, jei šios galimybės neturi per kitą vaidmenį.
    Jei nepažymėta, svetainės administratoriai šio faktoriaus neįvykdys.';
