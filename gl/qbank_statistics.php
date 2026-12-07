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
 * Strings for component 'qbank_statistics', language 'gl', version '4.5'.
 *
 * @package     qbank_statistics
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['discrimination_index'] = 'Hai que revisala?';
$string['discrimination_index_help'] = 'Indícase que é probábel que unha pregunta necesite revisión segundo as estatísticas da pregunta. Por exemplo, se o alumnado obtén unha puntuación baixa na pregunta pero alta na proba enteira, ou alta na pregunta pero baixa na proba enteira, pode haber un problema coa pregunta, como que se marcase como correcta a resposta incorrecta. Porén, as estatísticas non son infalíbeis; isto é só un indicio de que convén revisar a pregunta.';
$string['discriminative_efficiency'] = 'Eficiencia discriminatoria';
$string['discriminative_efficiency_help'] = 'A eficiencia discriminatoria é unha estimación estatística de canto ben avalía a pregunta o alumnado; canto maior sexa o valor, mellor. Un valor especialmente baixo pode indicar un problema coa pregunta. Unha pregunta moi difícil ou moi doada (cun índice de facilidade próximo ao 0 % ou ao 100 %) tamén pode dar un valor baixo.';
$string['discriminative_efficiency_link'] = 'mod/quiz/statistics';
$string['emptyvalue'] = '-';
$string['facility_index'] = 'Índice de facilidade';
$string['facility_index_help'] = 'O índice de facilidade dá a puntuación media (en porcentaxe) obtida na pregunta (todas as versións) en todas as probas nas que se intentou responder. Un valor máis alto adoita indicar unha pregunta máis doada.';
$string['likely'] = 'Probábel';
$string['na'] = 'N/D';
$string['pluginname'] = 'Estatísticas das preguntas';
$string['privacy:metadata'] = 'O complemento do banco de preguntas Estatísticas das preguntas non almacena ningún dato persoal.';
$string['unlikely'] = 'Improbábel';
$string['verylikely'] = 'Moi probábel';
