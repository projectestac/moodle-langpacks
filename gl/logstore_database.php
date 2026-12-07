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
 * Strings for component 'logstore_database', language 'gl', version '4.5'.
 *
 * @package     logstore_database
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['buffersize'] = 'Tamaño do búfer';
$string['buffersize_help'] = 'O número de entradas do rexistro que se inseren nunha soa operación por lotes na base de datos, o que mellora o rendemento.';
$string['conectexception'] = 'Non é posíbel conectarse á base de datos.';
$string['create'] = 'Creación';
$string['databasecollation'] = 'Intercalación da base de datos';
$string['databasehandlesoptions'] = 'A base de datos xestiona as opcións';
$string['databasehandlesoptions_help'] = 'Indica se a base de datos remota xestiona as súas propias opcións.';
$string['databasepersist'] = 'Conexións persistentes á base de datos';
$string['databaseschema'] = 'Esquema da base de datos';
$string['databasesettings'] = 'Axustes da base de datos';
$string['databasesettings_help'] = 'Os datos de conexión da base de datos externa do rexistro: {$a}';
$string['databasetable'] = 'Táboa da base de datos';
$string['databasetable_help'] = 'O nome da táboa na que se gardarán os rexistros. Esta táboa debe ter unha estrutura idéntica á que usa logstore_standard (mdl_logstore_standard_log).';
$string['filters'] = 'Filtrar os rexistros';
$string['filters_help'] = 'Activa filtros que evitan que se rexistren algunhas accións.';
$string['includeactions'] = 'Incluír as accións destes tipos';
$string['includelevels'] = 'Incluír as accións destes niveis educativos';
$string['jsonformat'] = 'Formato JSON';
$string['jsonformat_desc'] = 'Usar o formato JSON estándar en vez de datos serializados de PHP no campo «other» da base de datos.';
$string['logguests'] = 'Rexistrar as accións dos convidados';
$string['other'] = 'Outro';
$string['participating'] = 'Participando';
$string['pluginname'] = 'Rexistro nunha base de datos externa';
$string['pluginname_desc'] = 'Un complemento de rexistro que garda as entradas do rexistro nunha táboa dunha base de datos externa.';
$string['privacy:metadata:log'] = 'Unha colección de eventos pasados';
$string['privacy:metadata:log:anonymous'] = 'Se o evento se marcou como anónimo';
$string['privacy:metadata:log:eventname'] = 'O nome do evento';
$string['privacy:metadata:log:ip'] = 'O enderezo IP que se usou no momento do evento';
$string['privacy:metadata:log:origin'] = 'A orixe do evento';
$string['privacy:metadata:log:other'] = 'Información adicional sobre o evento';
$string['privacy:metadata:log:realuserid'] = 'O ID do usuario real que está detrás do evento cando se suplanta a outro usuario.';
$string['privacy:metadata:log:relateduserid'] = 'O ID dun usuario relacionado con este evento';
$string['privacy:metadata:log:timecreated'] = 'O momento no que se produciu o evento';
$string['privacy:metadata:log:userid'] = 'O ID do usuario que desencadeou este evento';
$string['read'] = 'Lectura';
$string['tablenotfound'] = 'Non se atopou a táboa indicada';
$string['teaching'] = 'Ensinando';
$string['testingsettings'] = 'Probando os axustes da base de datos...';
$string['testsettings'] = 'Probar a conexión';
$string['update'] = 'Actualización';
