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
 * Strings for component 'tool_httpsreplace', language 'gl', version '4.5'.
 *
 * @package     tool_httpsreplace
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['complete'] = 'Completado';
$string['count'] = 'Número de elementos de contido incrustados';
$string['disclaimer'] = 'Entendo os riscos desta operación';
$string['doclink'] = 'Ferramenta para conversión a HTTPS';
$string['doit'] = 'Realizar a conversión';
$string['domain'] = 'Dominio problemático';
$string['domainexplain'] = 'Cando se move un sitio de HTTP a HTTPS, todo o contido HTTP deixará de funcionar. Esta ferramenta permítelle a vostede converter automaticamente ol contido HTTP a HTTPS.

Antes de realizar a conversión, o contido será escaneado para atopar calquera URL que podería non funcionar despois da conversión. É posíbel que queira comprobar que cada un ten HTTPS dispoñíbel, ou atopar recursos alternativos.';
$string['domainexplainhelp'] = 'Estes dominios atópanse no seu contido, mais non parecen ser compatíbeis co contido HTTPS. Despois de cambiar a HTTPS, o contido incluído nestes sitios deixará de amosarse en Moodle para usuarios con navegadores modernos seguros. É posíbel que estes sitios estean dispoñíbeis temporalmente ou permanentemente e non funcionen con ningun axuste de seguridade. Continúe só despois de revisar estes resultados e determinar se este contido aloxado externamente non é esencial. Nota: Este contido xa non funcionaría cando se cambie a HTTPS.';
$string['httpwarning'] = 'Esta instancia aínda está a executarse en HTTP. Pode executar esta ferramenta e o contido externo cambiarase por HTTPS, mais o contido interno permanecerá en HTTP. Deberá volver executar este script despois de cambiar a HTTPS para converter o contido interno.';
$string['notimplemented'] = 'Vaites, esta característica non está incorporada no seu controlador de bases de datos.';
$string['oktoprocede'] = 'O escaneo non atopa problemas co seu contido. Pode proceder á actualización de calquera contido HTTP para usar HTTPS.';
$string['pageheader'] = 'Actualice o URL de contido aloxado externamente a HTTPS';
$string['pluginname'] = 'Ferramenta para conversión a HTTPSl';
$string['privacy:metadata'] = 'O complemento de conversión a HTTPS non almacena ningún dato persoal.';
$string['replacing'] = 'Substituíndo o contido HTTP con HTTPS...';
$string['searching'] = 'Buscando {$a}';
$string['takeabackupwarning'] = 'Advertencia: Despois de executar esta ferramenta, non se poden reverter os cambios. É recomendábel que faga unha copia de seguridade do sitio antes de continuar, xa que hai un pequeno risco de substituír contido incorrectamente.';
$string['toolintro'] = 'Se vostede está estudando converter o seu sitio a HTTPS, pode empregar a <a href="{$a}">Ferramenta para conversión a HTTPS</a> para converter o seu contido incrustado a HTTPS.';
