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
 * Strings for component 'mlbackend_php', language 'gl', version '4.5'.
 *
 * @package     mlbackend_php
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['datasetsizelimited'] = 'Só se avaliou unha parte do conxunto de datos por mor do seu tamaño. Defina $CFG->mlbackend_php_no_memory_limit se está seguro de que o seu sistema pode xestionar un conxunto de datos de {$a}.';
$string['errorcantloadmodel'] = 'O ficheiro do modelo {$a} non existe. O modelo debería adestrarse antes de usalo para facer predicións.';
$string['errorlowscore'] = 'A precisión das predicións do modelo avaliado non é moi alta, así que algunhas predicións poden non ser exactas. Puntuación do modelo = {$a->score}, puntuación mínima = {$a->minscore}';
$string['errornotenoughdata'] = 'Non hai datos dabondo para avaliar este modelo co intervalo de análise indicado.';
$string['errornotenoughdatadev'] = 'Os resultados da avaliación variaron demasiado. Recoméndase recoller máis datos para garantir que o modelo é válido. Desviación típica dos resultados da avaliación = {$a->deviation}, desviación típica máxima recomendada = {$a->accepteddeviation}';
$string['errorphp7required'] = 'O backend de aprendizaxe automática de PHP require PHP 7';
$string['pluginname'] = 'Backend de aprendizaxe automática de PHP';
$string['privacy:metadata'] = 'O complemento de backend de aprendizaxe automática de PHP non almacena ningún dato persoal.';
