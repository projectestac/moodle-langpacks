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
 * Strings for component 'mlbackend_php', language 'sv', version '4.5'.
 *
 * @package     mlbackend_php
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['datasetsizelimited'] = 'Endast en del av datauppsättningen har utvärderats på grund av dess storlek. Ange <kbd>$CFG->mlbackend_php_no_memory_limit</kbd> om du är säker på att systemet kan hantera en {$a}-datauppsättning.';
$string['errorcantloadmodel'] = 'Modellfilen {$a} finns inte. Modellen måste tränas innan den kan användas för förutsägelser.';
$string['errorlowscore'] = 'Den utvärderade förutsägelse-noggrannheten är inte särskilt hög, så vissa förutsägelser kanske inte är korrekta. Modellpoäng = {$a->score}, lägsta poäng = {$a->minscore}';
$string['errornotenoughdata'] = 'Det finns inte tillräckligt med data för att utvärdera den här modellen med hjälp av det angivna analysintervallet.';
$string['errornotenoughdatadev'] = 'Utvärderingsresultaten varierade för mycket. Vi rekommenderar att mer data samlas in för att säkerställa att modellen är giltig. Standardavvikelse för utvärderingsresultat = {$a->deviation}, maximal rekommenderad standardavvikelse = {$a->accepteddeviation}';
$string['errorphp7required'] = 'PHP maskininlärnings-backend kräver PHP 7';
$string['pluginname'] = 'PHP maskininlärnings-backend';
$string['privacy:metadata'] = 'Pluginmodulen PHP maskininlärnings-backend lagrar ingen personinformation.';
