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
 * Strings for component 'mlbackend_php', language 'eu', version '4.5'.
 *
 * @package     mlbackend_php
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['datasetsizelimited'] = 'Datu-multzoaren zati bat baino ez da ebaluatu bere tamaina dela-eta. Zehaztu $CFG->mlbackend_php_no_memory_limit ziur bazaude zure sistemak {$a}-ko datu-multzoa kudea dezakeela.';
$string['errorcantloadmodel'] = '{$a} eredu-fitxategia ez da existitzen. Eredua trebatu behar da aurreikuspenak egiteko erabili baino lehen.';
$string['errorlowscore'] = 'Ebaluatutako ereduaren zehaztasuna ez da oso altua, eta beraz, baliteke aurreikuspenak oso zehatzak ez izatea. Ereduaren emaitza = {$a->score}, gutxieneko emaitza = {$a->minscore}';
$string['errornotenoughdata'] = 'Ez dago eredu hau ebaluatzeko datu nahikorik emandako analisi-tartea erabilita.';
$string['errornotenoughdatadev'] = 'Ebaluazioaren emaitzek desbiderapen handiak dituzte. Datu gehiago eskuratzea gomendatzen da eredua baliozkoa dela bermatzeko. Ebaluazioaren emaitzen desbiderapen estandarra = {$a->deviation}, gomendatutako gehieneko desbiderapen estandarra = {$a->accepteddeviation}';
$string['errorphp7required'] = 'PHP-ko ikaste automatikoaren backend-ak PHP 7 behar du';
$string['pluginname'] = 'PHP-ko ikaste automatikoaren backend-a';
$string['privacy:metadata'] = 'PHP-ko ikaste automatikoaren backend-a pluginak ez du datu pertsonalik biltzen.';
