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
 * Strings for component 'tool_customlang', language 'gl', version '4.5'.
 *
 * @package     tool_customlang
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['checkin'] = 'Gardar as cadeas no paquete de idioma';
$string['checkout'] = 'Abrir o paquete de idioma para editalo';
$string['checkoutdone'] = 'O paquete de idioma foi cargado';
$string['checkoutinprogress'] = 'Cargando o paquete de idioma';
$string['cliexportfileexists'] = 'O ficheiro de {$a->lang} xa existe; omítese. Se quere sobrescribilo, engada a opción --override=true.';
$string['cliexportfilenotfoundforcomponent'] = 'Non se atopou o ficheiro {$a->filepath} para o idioma {$a->lang}. Omítese este ficheiro.';
$string['cliexportheading'] = 'Comezando a exportar os ficheiros de idioma.';
$string['cliexportnofilefoundforlang'] = 'Non se atopou ningún ficheiro que exportar. Omítese a exportación deste idioma.';
$string['cliexportstartexport'] = 'Exportando o idioma {$a}';
$string['cliexportzipdone'] = 'Creouse o zip: {$a}';
$string['cliexportzipfail'] = 'Non é posíbel crear o zip {$a}';
$string['clifiles'] = 'Ficheiros que se importarán en {$a}';
$string['cliimporting'] = 'Importando as cadeas dos ficheiros (modo {$a})';
$string['climissingfiles'] = 'Faltan ficheiros válidos';
$string['climissinglang'] = 'Falta o idioma';
$string['climissingmode'] = 'Falta o modo ou non é válido (os válidos son all, new ou update)';
$string['climissingsource'] = 'Falta o ficheiro ou o cartafol';
$string['clinolog'] = 'Non hai nada que importar en {$a}';
$string['confirmcheckin'] = 'Está a piques de gardar modificacións ao seu paquete de idioma local. Este proceso exportará as cadeas de texto personalizadas dende o tradutor ata o directorio de datos e Moodle comezará a utilizar as cadeas modificadas. Prema o botón «Continuar» para comezar.';
$string['customlang:edit'] = 'Editar a tradución local';
$string['customlang:export'] = 'Exportar a tradución local';
$string['customlang:view'] = 'Ver a tradución local';
$string['editlangpack'] = 'Editar o paquete de idioma';
$string['export'] = 'Exportar as cadeas personalizadas';
$string['exportfilter'] = 'Seleccione os compoñentes que quere exportar';
$string['exportzipfilename'] = 'customlang-export-{$a->lang}.zip';
$string['filter'] = 'Filtrar cadeas';
$string['filtercomponent'] = 'Amosar as cadeas destes compoñentes';
$string['filtercustomized'] = 'Só as personalizadas';
$string['filtermodified'] = 'Só as modificadas';
$string['filteronlyhelps'] = 'Só a axuda';
$string['filtershowstrings'] = 'Amosar as cadeas';
$string['filterstringid'] = 'Identificador de cadea';
$string['filtersubstring'] = 'Só as cadeas que conteñan';
$string['headingcomponent'] = 'Compoñente';
$string['headinglocal'] = 'Personalización local';
$string['headingstandard'] = 'Texto estándar';
$string['headingstringid'] = 'Cadea';
$string['import'] = 'Importar cadeas personalizadas';
$string['import_all'] = 'Crear ou actualizar todas as cadeas dos compoñentes';
$string['import_mode'] = 'Modo de importación';
$string['import_new'] = 'Crear só as cadeas sen personalización local';
$string['import_update'] = 'Actualizar só as cadeas con personalización local';
$string['importfile'] = 'Importar un ficheiro';
$string['langpack'] = 'Compoñentes do idioma';
$string['markinguptodate'] = 'Marcando a personalización como actualizada';
$string['markinguptodate_help'] = 'A tradución personalizada pode quedar obsoleta se os paquetes co inglés orixinal ou a tradución principal foi modificada posteriormente á personalización do seu sitio. Revise a tradución personalizada; se ve que está actualizada marque a caixiña, En caso contrario, edítea de novo.';
$string['markuptodate'] = 'marcar como actualizada';
$string['modifiedno'] = 'Non hai cadeas modificadas para gardar.';
$string['modifiednum'] = 'Hai {$a} cadeas modificadas. Quere gardar estes cambios no seu paquete de idioma local?';
$string['nolocallang'] = 'Non se atoparon cadeas locais.';
$string['nostringsfound'] = 'Non se atoparon cadeas, modifique os axustes do filtro';
$string['notice_ignorenew'] = 'Omítese a cadea {$a->component}/{$a->stringid} porque non está personalizada.';
$string['notice_ignoreupdate'] = 'Omítese a cadea {$a->component}/{$a->stringid} porque xa está definida.';
$string['notice_inexitentstring'] = 'Non se atopou a cadea {$a->component}/{$a->stringid}.';
$string['notice_missingcomponent'] = 'Falta o compoñente {$a->component}.';
$string['notice_success'] = 'A cadea {$a->component}/{$a->stringid} actualizouse correctamente.';
$string['placeholder'] = 'Marcadores de posición';
$string['placeholder_help'] = 'Os marcadores de posición son expresións especiais, como `{$a}` ou `{$a->something}`, dentro da cadea. Substitúense por un valor cando a cadea se amosa.

É importante copialos exactamente igual ca na cadea orixinal. Non os traduza nin cambie a súa orientación de esquerda a dereita.';
$string['placeholderwarning'] = 'cadeas contendo marcadores de posición';
$string['pluginname'] = 'Personalización do idioma';
$string['privacy:metadata'] = 'O complemento de personalización do idioma non almacena ningún dato persoal.';
$string['savecheckin'] = 'Gardar os cambio no paquete de idioma';
$string['savecontinue'] = 'Aplicar os cambios e continuar editando';
