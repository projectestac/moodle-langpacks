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
 * Strings for component 'qtype_numerical', language 'gl', version '4.5'.
 *
 * @package     qtype_numerical
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['acceptederror'] = 'Erro aceptado';
$string['addmoreanswerblanks'] = 'Espazos para {no} respostas máis';
$string['addmoreunitblanks'] = 'Espazos para {no} unidades máis';
$string['answercolon'] = 'Resposta:';
$string['answererror'] = 'Erro';
$string['answermustbenumberorstar'] = 'A resposta debe ser un número, por exemplo -1.234 ou 3e8, ou «*».';
$string['answerno'] = 'Resposta {$a}';
$string['decfractionofquestiongrade'] = 'como fracción (0-1) da cualificación da pregunta';
$string['decfractionofresponsegrade'] = 'como fracción (0-1) da cualificación da resposta';
$string['decimalformat'] = 'decimais';
$string['editableunittext'] = 'o elemento de entrada de texto';
$string['errornomultiplier'] = 'Debe especificar un multiplicador para esta unidade.';
$string['errorrepeatedunit'] = 'Non pode ter dúas unidades co mesmo nome.';
$string['geometric'] = 'Xeométrico';
$string['invalidnumber'] = 'Debe introducir un número válido.';
$string['invalidnumbernounit'] = 'Debe introducir un número válido. Non inclúa unha unidade na súa resposta.';
$string['invalidnumericanswer'] = 'Unha das respostas que introduciu non era un número válido.';
$string['invalidnumerictolerance'] = 'Unha das tolerancias que introduciu non era un número válido.';
$string['leftexample'] = 'na esquerda, por exemplo $1.00 ou £1.00';
$string['manynumerical'] = 'As unidades son opcionais. De se introducir unha unidade, utilízase para converter a resposta á unidade 1 antes da cualificación.';
$string['multiplier'] = 'Multiplicador';
$string['nominal'] = 'Nominal';
$string['noneditableunittext'] = 'Texto NON editábel da unidade n.º 1';
$string['nonvalidcharactersinnumber'] = 'Caracteres NON válidos no número';
$string['notenoughanswers'] = 'Introduza polo menos unha resposta.';
$string['nounitdisplay'] = 'Sen cualificación da unidade';
$string['numericalmultiplier'] = 'Multiplicador';
$string['numericalmultiplier_help'] = 'O multiplicador é o factor polo que se multiplicará a resposta numérica correcta.

A primeira unidade (Unidade 1) ten un multiplicador predeterminado de 1. Así, se a resposta numérica correcta é 5500 e estabelece W como unidade na Unidade 1, que ten 1 como multiplicador predeterminado, a resposta correcta é 5500 W.

Se engade a unidade kW cun multiplicador de 0.001, engadirase a resposta correcta 5.5 kW. Isto significa que as respostas 5500W ou 5.5kW se marcarían como correctas.

Teña en conta que o erro aceptado tamén se multiplica, de modo que un erro permitido de 100W pasaría a ser un erro de 0.1kW.';
$string['oneunitshown'] = 'A Unidade 1 preséntase automaticamente ao lado da caixa de resposta.';
$string['onlynumerical'] = 'As unidades non se utilizan de ningunha maneira. Soamente se cualifica o valor numérico.';
$string['pleaseenterananswer'] = 'Introduza unha resposta.';
$string['pleaseenteranswerwithoutthousandssep'] = 'Introduza a súa resposta sen usar o separador de millares ({$a}).';
$string['pluginname'] = 'Numérica';
$string['pluginname_help'] = 'Dende a perspectiva do alumno, unha pregunta numérica parece unha pregunta de resposta curta. A diferenza é que nas respostas numéricas se permite un erro aceptado. Isto permite avaliar un intervalo fixo de respostas como unha única resposta. Por exemplo, se a resposta é 10 cun erro aceptado de 2, calquera número entre 8 e 12 aceptarase como correcto.';
$string['pluginname_link'] = 'question/type/numerical';
$string['pluginnameadding'] = 'Engadindo unha pregunta numérica';
$string['pluginnameediting'] = 'Editando unha pregunta numérica';
$string['pluginnamesummary'] = 'Permite unha resposta numérica, posibelmente con unidades, que se cualifica comparando contra varios modelos de respostas, posibelmente con tolerancias.';
$string['privacy:metadata'] = 'O complemento de tipo de pregunta numérica permite aos autores de preguntas estabelecer opcións predeterminadas como preferencias do usuario.';
$string['privacy:preference:defaultmark'] = 'A puntuación predeterminada estabelecida para unha pregunta.';
$string['privacy:preference:multichoicedisplay'] = 'Indica se as unidades se amosan como elemento de entrada de texto, selección de escolla múltiple ou menú despregábel.';
$string['privacy:preference:penalty'] = 'A penalización por cada intento incorrecto cando se executan preguntas mediante o comportamento «Interactivo con intentos múltiples» ou «Modo adaptativo».';
$string['privacy:preference:unitgradingtypes'] = 'Se a penalización da unidade se aplica como fracción (0-1) da cualificación da resposta ou da cualificación da pregunta.';
$string['privacy:preference:unitpenalty'] = 'Que fracción (0-1) da cualificación da resposta ou da cualificación da pregunta se debe aplicar?';
$string['privacy:preference:unitrole'] = 'Se a unidade é esencial, opcional ou non esperada.';
$string['privacy:preference:unitsleft'] = 'Indica se a unidade aparece á esquerda (p. ex., $, £) ou á dereita (por exemplo, kg, km, cm).';
$string['relative'] = 'Relativo';
$string['rightexample'] = 'na dereita, por exemplo 1.00cm ou 1.00km';
$string['selectunit'] = 'Seleccione unha unidade';
$string['selectunits'] = 'Seleccione as unidades';
$string['studentunitanswer'] = 'As unidades introdúcense mediante';
$string['tolerancetype'] = 'Tipo de tolerancia';
$string['unit'] = 'Unidade';
$string['unitappliedpenalty'] = 'Estas puntuacións inclúen unha penalización de {$a} por unidade incorrecta.';
$string['unitchoice'] = 'unha selección de escolla múltiple';
$string['unitedit'] = 'Editar a unidade';
$string['unitgraded'] = 'Debe indicarse a unidade, e cualificarase.';
$string['unithandling'] = 'Manexo da unidade';
$string['unitincorrect'] = 'Non deu a unidade correcta.';
$string['unitmandatory'] = 'Obrigatoria';
$string['unitmandatory_help'] = '* A resposta cualificarase usando a unidade escrita.

* Aplicarase a penalización da unidade se o campo da unidade está baleiro';
$string['unitnotselected'] = 'Debe seleccionar unha unidade.';
$string['unitonerequired'] = 'Debe introducir cando menos unha unidade';
$string['unitoptional'] = 'Unidade opcional';
$string['unitoptional_help'] = '* Se o campo da unidade non está baleiro, a resposta cualificarase usando esta unidade.

* Se a unidade está mal escrita ou é descoñecida, a resposta considerarase non válida.';
$string['unitpenalty'] = 'Penalización da unidade';
$string['unitpenalty_help'] = 'A penalización aplícase se

* se introduce un nome de unidade incorrecto no campo da unidade, ou
* se introduce unha unidade na caixa do valor';
$string['unitposition'] = 'As unidades van';
$string['units'] = 'Unidades';
$string['unitselect'] = 'un menú despregábel';
$string['unitx'] = 'Unidade {no}';
$string['xmustbenumeric'] = '{$a} debe ser un número.';
$string['xmustnotbenumeric'] = '{$a} non pode ser un número.';
$string['youmustenteramultiplierhere'] = 'Introduza aquí un multiplicador.';
