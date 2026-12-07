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
 * Strings for component 'qtype_ordering', language 'gl', version '4.5'.
 *
 * @package     qtype_ordering
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['absoluteposition'] = 'Posición absoluta';
$string['addmultipleanswers'] = 'Engadir {$a} elementos máis';
$string['addsingleanswer'] = 'Engadir un elemento máis';
$string['allornothing'] = 'Todo ou nada';
$string['answer'] = 'Texto do elemento';
$string['correctitemsnumber'] = 'Elementos correctos: {$a}';
$string['correctorder'] = 'A orde correcta destes elementos é a seguinte:';
$string['defaultanswerformat'] = 'Formato predeterminado das respostas';
$string['defaultquestionname'] = 'Arrastre os seguintes elementos ata a orde correcta.';
$string['draggableitemno'] = 'Elemento arrastrábel {no}';
$string['draggableitems'] = 'Elementos arrastrábeis';
$string['duplicatesnotallowed'] = 'Non se permite repetir elementos arrastrábeis. O texto «{$a->text}» xa se usa en {$a->item}.';
$string['editingordering'] = 'Editando unha pregunta de ordenación';
$string['gradedetails'] = 'Detalles da cualificación';
$string['gradingtype'] = 'Tipo de cualificación';
$string['gradingtype_help'] = '**Todo ou nada**
&nbsp; Se todos os elementos están na posición correcta, obtense a puntuación máxima. Se non, a puntuación é cero.

**Posición absoluta**
&nbsp; Un elemento considérase correcto se está na mesma posición ca na resposta correcta. A puntuación máxima posíbel da pregunta é **igual ao** número de elementos que se lle amosan ao alumno.

**Relativa á posición correcta**
&nbsp; Un elemento considérase correcto se está na mesma posición ca na resposta correcta. Os elementos correctos reciben unha puntuación igual ao número de elementos amosados menos un. Os elementos incorrectos reciben unha puntuación igual ao número de elementos amosados menos un e menos a distancia entre o elemento e a súa posición correcta. Así, se se lle amosan ***n*** elementos ao alumno, cada elemento vale ***(n - 1)*** puntos e a puntuación máxima da pregunta é ***n x (n - 1)***, é dicir, ***(n² - n)***.

**Relativa ao elemento seguinte (sen contar o último)**
&nbsp; Un elemento considérase correcto se vai seguido do mesmo elemento ca na resposta correcta. O elemento da última posición non se comproba. Así, a puntuación máxima posíbel da pregunta é **un menos que** o número de elementos que se lle amosan ao alumno.

**Relativa ao elemento seguinte (contando o último)**
&nbsp; Un elemento considérase correcto se vai seguido do mesmo elemento ca na resposta correcta. Isto inclúe o último elemento, que non debe ir seguido de ningún elemento. Así, a puntuación máxima posíbel da pregunta é **igual ao** número de elementos que se lle amosan ao alumno.

**Relativa aos elementos anterior e seguinte**
&nbsp; Un elemento considérase correcto se tanto o elemento anterior coma o seguinte son os mesmos ca na resposta correcta. O primeiro elemento non debe ter ningún elemento anterior e o último non debe ter ningún seguinte. Así, cada elemento pode valer dous puntos e a puntuación máxima posíbel da pregunta é **o dobre do** número de elementos que se lle amosan ao alumno.

**Relativa a TODOS os elementos anteriores e seguintes**
&nbsp; Un elemento considérase correcto se vai precedido dos mesmos elementos ca na resposta correcta e seguido dos mesmos elementos ca na resposta correcta. Non importa a orde dos elementos anteriores nin a dos seguintes. Así, se se lle amosan ***n*** elementos ao alumno, cada elemento vale ***(n - 1)*** puntos e a puntuación máxima da pregunta é ***n x (n - 1)***, é dicir, ***(n² - n)***.

**Subconxunto ordenado máis longo**
&nbsp; A cualificación é o número de elementos do subconxunto ordenado de elementos máis longo. A cualificación máxima posíbel é igual ao número de elementos amosados. Un subconxunto ten que ter polo menos dous elementos. Os subconxuntos non teñen que comezar no primeiro elemento (aínda que poden) nin teñen que ser consecutivos (aínda que poden selo). Se hai varios subconxuntos da mesma lonxitude, os elementos do primeiro que se atope, buscando de esquerda a dereita, amosaranse como correctos. Os demais elementos marcaranse como incorrectos.

**Subconxunto consecutivo máis longo**
&nbsp; A cualificación é o número de elementos do subconxunto consecutivo de elementos máis longo. A cualificación máxima posíbel é igual ao número de elementos amosados. Un subconxunto ten que ter polo menos dous elementos. Os subconxuntos non teñen que comezar no primeiro elemento (aínda que poden) e TEÑEN QUE SER CONSECUTIVOS. Se hai varios subconxuntos da mesma lonxitude, os elementos do primeiro que se atope, buscando de esquerda a dereita, amosaranse como correctos. Os demais elementos marcaranse como incorrectos.';
$string['highlightresponse'] = 'Destacar a resposta como correcta ou incorrecta';
$string['horizontal'] = 'Horizontal';
$string['incorrectitemsnumber'] = 'Elementos incorrectos: {$a}';
$string['layouttype'] = 'Disposición dos elementos';
$string['layouttype_help'] = 'Escolla se os elementos se amosan en vertical ou en horizontal.';
$string['longestcontiguoussubset'] = 'Subconxunto consecutivo máis longo';
$string['longestorderedsubset'] = 'Subconxunto ordenado máis longo';
$string['moved'] = '{$a->item} moveuse. Nova posición: {$a->position} de {$a->total}.';
$string['moveleft'] = 'Mover á esquerda';
$string['moveright'] = 'Mover á dereita';
$string['noresponsedetails'] = 'Non hai detalles dispoñíbeis da resposta a esta pregunta.';
$string['noscore'] = 'Sen puntuación';
$string['notenoughanswers'] = 'As preguntas de ordenación teñen que ter máis de {$a} respostas.';
$string['notenoughsubsetitems'] = 'Un subconxunto ten que ter polo menos {$a} elementos.';
$string['numberingstyle'] = 'Numerar as opcións?';
$string['numberingstyle123'] = '1., 2., 3., ...';
$string['numberingstyleABCD'] = 'A., B., C., ...';
$string['numberingstyleIIII'] = 'I., II., III., ...';
$string['numberingstyle_desc'] = 'O estilo de numeración predeterminado.';
$string['numberingstyle_help'] = 'Escolla o estilo de numeración dos elementos arrastrábeis desta pregunta.';
$string['numberingstyleabc'] = 'a., b., c., ...';
$string['numberingstyleiii'] = 'i., ii., iii., ...';
$string['numberingstylenone'] = 'Sen numeración';
$string['partialitemsnumber'] = 'Elementos parcialmente correctos: {$a}';
$string['pluginname'] = 'Ordenación';
$string['pluginname_help'] = 'Amósanse varios elementos desordenados. Os elementos pódense arrastrar ata poñelos nunha orde con sentido.';
$string['pluginname_link'] = 'question/type/ordering';
$string['pluginnameadding'] = 'Engadindo unha pregunta de ordenación';
$string['pluginnameediting'] = 'Editando unha pregunta de ordenación';
$string['pluginnamesummary'] = 'Poñer nunha orde con sentido uns elementos desordenados.';
$string['positionx'] = 'Posición {$a}';
$string['privacy:preference:gradingtype'] = 'O tipo de cualificación.';
$string['privacy:preference:layouttype'] = 'A disposición dos elementos.';
$string['privacy:preference:numberingstyle'] = 'O estilo de numeración das opcións.';
$string['privacy:preference:selectcount'] = 'O número de elementos seleccionados.';
$string['privacy:preference:selecttype'] = 'O tipo de selección dos elementos.';
$string['privacy:preference:showgrading'] = 'Se se amosan os detalles da cualificación.';
$string['regradeissuenumitemschanged'] = 'Cambiou o número de elementos arrastrábeis.';
$string['relativeallpreviousandnext'] = 'Relativa a TODOS os elementos anteriores e seguintes';
$string['relativenextexcludelast'] = 'Relativa ao elemento seguinte (sen contar o último)';
$string['relativenextincludelast'] = 'Relativa ao elemento seguinte (contando o último)';
$string['relativeonepreviousandnext'] = 'Relativa aos elementos anterior e seguinte';
$string['relativetocorrect'] = 'Relativa á posición correcta';
$string['removeeditor'] = 'Quitar o editor HTML';
$string['removeitem'] = 'Eliminar o elemento arrastrábel';
$string['scoredetails'] = 'Estas son as puntuacións de cada elemento nesta resposta:';
$string['selectall'] = 'Seleccionar todos os elementos';
$string['selectcontiguous'] = 'Seleccionar un subconxunto consecutivo de elementos';
$string['selectcount'] = 'Tamaño do subconxunto';
$string['selectcount_help'] = 'O número de elementos que se amosarán cando a pregunta apareza nunha proba.';
$string['selectrandom'] = 'Seleccionar un subconxunto aleatorio de elementos';
$string['selecttype'] = 'Tipo de selección dos elementos';
$string['selecttype_help'] = 'Escolla se se amosan todos os elementos ou só un subconxunto.';
$string['showgrading'] = 'Detalles da cualificación';
$string['showgrading_help'] = 'Escolla se se amosan ou se agochan os detalles do cálculo da puntuación cando un alumno revisa unha resposta a esta pregunta de ordenación.';
$string['vertical'] = 'Vertical';
