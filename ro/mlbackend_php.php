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
 * Strings for component 'mlbackend_php', language 'ro', version '4.5'.
 *
 * @package     mlbackend_php
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['datasetsizelimited'] = 'Doar o parte a setului de date a fost evaluată datorită dimensiunii sale. Setați $CFG->mlbackend_php_no_memory_limit dacă sunteți sigur că sistemul dvs. poate face față unui set de date {$a}.';
$string['errorcantloadmodel'] = 'Fișierul model {$a} nu există. Modelul ar trebui antrenat înainte de a-l utiliza pentru a face predicții.';
$string['errorlowscore'] = 'Precizia de predicție a modelului evaluat nu este foarte mare, deci este posibil ca unele predicții să nu fie exacte. Scor model = {$a->score}, scor minim = {$a->minscore}';
$string['errornotenoughdata'] = 'Nu există suficiente date pentru a evalua acest model folosind intervalul de analiză furnizat.';
$string['errornotenoughdatadev'] = 'Rezultatele evaluării au variat prea mult. Se recomandă colectarea mai multor date pentru a vă asigura că modelul este valid. Rezultate evaluare deviație standard = {$a->deviation}, deviație standard maximă recomandată = {$a->accepteddeviation}';
$string['errorphp7required'] = 'Backend-ul de învățare automată PHP necesită PHP 7';
$string['pluginname'] = 'Backend de învățare automată PHP';
$string['privacy:metadata'] = 'Plugin-ul de învățare automată PHP nu stochează date personale.';
