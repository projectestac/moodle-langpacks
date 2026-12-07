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
 * Strings for component 'qtype_multichoice', language 'gl', version '4.5'.
 *
 * @package     qtype_multichoice
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['answerhowmany'] = 'Unha ou varias respostas?';
$string['answerhowmany_desc'] = 'Se o valor predeterminado debe ser unha resposta (é dicir, botóns de opción) ou varias respostas (isto é, caixas de selección).';
$string['answernumbering'] = 'Numerar as opcións?';
$string['answernumbering123'] = '1., 2., 3., ...';
$string['answernumberingABCD'] = 'A., B., C., ...';
$string['answernumberingIIII'] = 'I., II., III., ...';
$string['answernumbering_desc'] = 'O estilo de numeración predeterminado.';
$string['answernumberingabc'] = 'a., b., c., ...';
$string['answernumberingiii'] = 'i., ii., iii., ...';
$string['answernumberingnone'] = 'Sen numeración';
$string['answersingleno'] = 'Múltiples respostas permitidas';
$string['answersingleyes'] = 'Só unha resposta';
$string['choiceno'] = 'Escolla {$a}';
$string['choices'] = 'Escollas dispoñíbeis';
$string['clearchoice'] = 'Limpar a miña escolla';
$string['clozeaid'] = 'Introduza a palabra que falta';
$string['correctansweris'] = 'A resposta correcta é: {$a}';
$string['correctanswersare'] = 'As respostas correctas son: {$a}';
$string['correctfeedback'] = 'Para calquera resposta correcta';
$string['deletedchoice'] = 'Esta escolla foi eliminada despois de iniciar o intento.';
$string['errfractionsaddwrong'] = 'As cualificacións positivas que escolleu non suman 100%<br />senón {$a}%';
$string['errfractionsnomax'] = 'Unha das respostas ten que ser 100% para <br />poder obter unha cualificación total nesta pregunta.';
$string['errgradesetanswerblank'] = 'Estabeleceuse cualificación, mais a resposta está en branco';
$string['feedback'] = 'Comentarios';
$string['fillouttwochoices'] = 'Debe cubrir polo menos dúas opcións. As opcións que se deixen en branco non se usarán.';
$string['fractionsaddwrong'] = 'As cualificacións positivas que escolleu non suman 100%<br />senón, {$a}%<br />Desexa volver atrás e corrixir esta pregunta?';
$string['fractionsnomax'] = 'Unha das respostas ten que ser 100% para <br />poder obter unha cualificación total nesta pregunta.<br />Desexa volver atrás e corrixir esta pregunta?';
$string['incorrectfeedback'] = 'Para calquera resposta incorrecta';
$string['notenoughanswers'] = 'Este tipo de pregunta require polo menos {$a} opcións';
$string['overallcorrectfeedback'] = 'Comentarios para calquera resposta correcta';
$string['overallfeedback'] = 'Comentarios xerais';
$string['overallincorrectfeedback'] = 'Comentarios para calquera resposta incorrecta';
$string['overallpartiallycorrectfeedback'] = 'Comentarios para calquera resposta parcialmente correcta';
$string['partiallycorrectfeedback'] = 'Para calquera resposta parcialmente correcta';
$string['pleaseselectananswer'] = 'Seleccione unha resposta.';
$string['pleaseselectatleastoneanswer'] = 'Seleccione polo menos unha resposta.';
$string['pluginname'] = 'Escolla múltiple';
$string['pluginname_help'] = 'En resposta a unha pregunta (que pode incluír unha imaxe), a persoa que responde escolle entre varias respostas. Unha pregunta de escolla múltiple pode ter unha ou varias respostas correctas.';
$string['pluginname_link'] = 'question/type/multichoice';
$string['pluginnameadding'] = 'Engadindo unha pregunta de escolla múltiple';
$string['pluginnameediting'] = 'Editando unha pregunta de escolla múltiple';
$string['pluginnamesummary'] = 'Permite seleccionar unha ou varias respostas dunha lista predefinida.';
$string['privacy:metadata'] = 'O complemento de tipo de pregunta de escolla múltiple permite aos autores de preguntas estabelecer opcións predeterminadas como preferencias do usuario.';
$string['privacy:preference:answernumbering'] = 'Que estilo de numeración se debe utilizar («1, 2, 3, …», «a, b, c, …» etc.).';
$string['privacy:preference:defaultmark'] = 'A puntuación predeterminada estabelecida para unha pregunta.';
$string['privacy:preference:penalty'] = 'A penalización por cada intento incorrecto cando se executan preguntas mediante o comportamento «Interactivo con intentos múltiples» ou «Modo adaptativo».';
$string['privacy:preference:showstandardinstruction'] = 'Indica se se amosan as instrucións estándar.';
$string['privacy:preference:shuffleanswers'] = 'Se as respostas se deben mesturar automaticamente.';
$string['privacy:preference:single'] = 'Se a resposta é única con botóns de opción ou múltiple con caixas de selección.';
$string['regradeissuenumchoiceschanged'] = 'O número de opcións na pregunta cambiou.';
$string['selectmulti'] = 'Seleccione unha ou máis:';
$string['selectone'] = 'Seleccione unha:';
$string['showstandardinstruction'] = 'Amosar as instrucións estándar';
$string['showstandardinstruction_desc'] = 'Indica se amosar as instrucións «Seleccione unha:» ou «Seleccione unha ou máis:» antes das respostas de opción múltiple.';
$string['showstandardinstruction_help'] = 'Indica se se deben amosar as instrucións «Seleccione unha:» ou «Seleccione unha ou máis:» antes das respostas de escolla múltiple. Alternativamente, pode incluír instrucións no texto da pregunta.';
$string['shuffleanswers'] = 'Mesturar as opcións?';
$string['shuffleanswers_desc'] = 'Se as opcións se deben mesturar aleatoriamente en cada intento de xeito predeterminado.';
$string['shuffleanswers_help'] = 'Se está activado, a orde das respostas mestúrase aleatoriamente en cada intento, sempre que tamén estea activado «Mesturar dentro das preguntas» nos axustes da actividade.';
$string['singleanswer'] = 'Escolla unha resposta.';
$string['toomanyselected'] = 'Seleccionou demasiadas opcións.';
