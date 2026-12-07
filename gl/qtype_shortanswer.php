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
 * Strings for component 'qtype_shortanswer', language 'gl', version '4.5'.
 *
 * @package     qtype_shortanswer
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addmoreanswerblanks'] = 'Espazos para {no} respostas máis';
$string['answer'] = 'Resposta: {$a}';
$string['answermustbegiven'] = 'Debe introducir unha resposta se hai unha cualificación ou comentarios.';
$string['answerno'] = 'Resposta {$a}';
$string['caseno'] = 'Non, distinguir as maiúsculas das minúsculas non é importante';
$string['casesensitive'] = 'Distinguir maiúsculas de minúsculas';
$string['caseyes'] = 'Si, as maiúsculas e as minúsculas deben coincidir';
$string['correctansweris'] = 'A resposta correcta é: {$a}';
$string['correctanswers'] = 'Respostas correctas';
$string['filloutoneanswer'] = 'Debe fornecer polo menos unha resposta posíbel. As respostas que se deixen en branco non se usarán. Pódese usar «*» como comodín para coincidir con calquera carácter. A primeira resposta coincidente usarase para determinar a puntuación e os comentarios.';
$string['notenoughanswers'] = 'Este tipo de pregunta require cando menos {$a} respostas';
$string['pleaseenterananswer'] = 'Introduza unha resposta.';
$string['pluginname'] = 'Resposta curta';
$string['pluginname_help'] = 'En resposta a unha pregunta (que pode incluír unha imaxe), a persoa que responde escribe unha palabra ou unha frase curta. Pode haber varias respostas correctas posíbeis, cada unha cunha cualificación diferente. Se se selecciona a opción «Distinguir maiúsculas de minúsculas», pódense ter puntuacións diferentes para «Palabra» e «palabra».';
$string['pluginname_link'] = 'question/type/shortanswer';
$string['pluginnameadding'] = 'Engadindo unha pregunta de resposta curta';
$string['pluginnameediting'] = 'Editando unha pregunta de resposta curta';
$string['pluginnamesummary'] = 'Permite unha resposta dunha ou varias palabras que se cualifica comparándoa con varios modelos de resposta, que poden conter comodíns.';
$string['privacy:metadata'] = 'O complemento de tipo de pregunta de resposta curta permite aos autores de preguntas estabelecer opcións predeterminadas como preferencias do usuario.';
$string['privacy:preference:defaultmark'] = 'A puntuación predeterminada estabelecida para unha pregunta.';
$string['privacy:preference:penalty'] = 'A penalización por cada intento incorrecto cando se executan preguntas mediante o comportamento «Interactivo con intentos múltiples» ou «Modo adaptativo».';
$string['privacy:preference:usecase'] = 'Indica se as respostas deben distinguir entre maiúsculas e minúsculas.';
