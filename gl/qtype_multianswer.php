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
 * Strings for component 'qtype_multianswer', language 'gl', version '4.5'.
 *
 * @package     qtype_multianswer
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['confirmquestionsaveasedited'] = 'Confirmo que quero que a pregunta se garde tal como quedou editada.';
$string['confirmsave'] = 'Confirmar e logo gardar {$a}';
$string['correctanswer'] = 'Resposta correcta';
$string['correctanswerandfeedback'] = 'Resposta correcta e comentarios';
$string['corruptedquestion'] = 'Esta pregunta está estragada e contén subpreguntas que non están presentes no seu sistema.';
$string['decodeverifyquestiontext'] = 'Decodificar e comprobar o texto da pregunta';
$string['invalidmultianswerquestion'] = 'Pregunta de respostas incrustadas (Cloze) non válida ({$a}).';
$string['layout'] = 'Deseño';
$string['layouthorizontal'] = 'Fila horizontal de botóns de opción';
$string['layoutmultiple_horizontal'] = 'Fila horizontal de caixas de selección';
$string['layoutmultiple_vertical'] = 'Columna vertical de caixas de selección';
$string['layoutselectinline'] = 'Menú despregábel en liña no texto';
$string['layoutundefined'] = 'Deseño sen definir';
$string['layoutvertical'] = 'Columna vertical de botóns de opción';
$string['missingsubquestion'] = 'Falta esta subpregunta no seu sistema e non pode amosarse.';
$string['multichoicex'] = 'Escolla múltiple {$a}';
$string['nooptionsforsubquestion'] = 'Non foi posíbel obter as opcións da parte da pregunta n.º {$a->sub} (question->id={$a->id})';
$string['noquestions'] = 'A pregunta Cloze (multianswer) «<strong>{$a}</strong>» non contén ningunha pregunta';
$string['pleaseananswerallparts'] = 'Responda a todas as partes da pregunta.';
$string['pluginname'] = 'Respostas incrustadas (Cloze)';
$string['pluginname_help'] = 'As preguntas de respostas incrustadas (Cloze) consisten nun fragmento de texto con preguntas incrustadas, como as de opción múltiple e as de resposta curta.';
$string['pluginname_link'] = 'question/type/multianswer';
$string['pluginnameadding'] = 'Engadindo unha pregunta de respostas incrustadas (Cloze)';
$string['pluginnameediting'] = 'Editando unha pregunta de respostas incrustadas (Cloze)';
$string['pluginnamesummary'] = 'As preguntas deste tipo son moi flexíbeis, mais só se poden crear introducindo texto que conteña códigos especiais que crean preguntas incrustadas de opción múltiple, de resposta curta e numéricas.';
$string['privacy:metadata'] = 'O complemento de tipo de pregunta de respostas incrustadas (Cloze) non garda ningún dato persoal.';
$string['qtypenotrecognized'] = 'Non se recoñece o tipo de pregunta {$a}';
$string['questiondefinition'] = 'Definición da pregunta';
$string['questiondeleted'] = 'Pregunta eliminada';
$string['questioninquiz'] = '<ul>
  <li>engadir ou eliminar preguntas, </li>
  <li>cambiar a orde das preguntas no texto,</li>
  <li>cambiar o seu tipo de pregunta (numérica, resposta curta, multiescolla). </li></ul>';
$string['questionnotfound'] = 'Non foi posíbel atopar a pregunta da parte da pregunta n.º {$a}';
$string['questionsadded'] = 'Pregunta engadida';
$string['questionsaveasedited'] = 'A pregunta gardarase tal como se editou';
$string['questionsless'] = '{$a} pregunta(s) menos que na pregunta de respostas múltiples gardada na base de datos';
$string['questionsmissing'] = 'O texto da pregunta debe incluír polo menos unha resposta incrustada.';
$string['questionsmore'] = '{$a} pregunta(s) máis que na pregunta de respostas múltiples gardada na base de datos';
$string['questiontypechanged'] = 'Tipo de pregunta cambiado';
$string['questiontypechangedcomment'] = 'Cambiou polo menos un tipo de pregunta.<br />Engadiu, eliminou ou moveu unha pregunta?<br />Revise máis adiante.';
$string['questionusedinquiz'] = 'Esta pregunta úsase en {$a->nb_of_quiz} proba(s); total de intentos: {$a->nb_of_attempts}';
$string['regradeissuenumsubquestionschanged'] = 'O número de subpreguntas incrustadas na pregunta cambiou.';
$string['storedqtype'] = 'Tipo de pregunta gardado {$a}';
$string['subqresponse'] = 'parte {$a->i}: {$a->response}';
$string['unknownquestiontypeofsubquestion'] = 'Tipo de pregunta descoñecido: {$a->type} da parte da pregunta n.º {$a->sub}';
$string['warningquestionmodified'] = '<b>AVISO</b>';
$string['youshouldnot'] = '<b>NON DEBERÍA</b>';
