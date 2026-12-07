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
 * Strings for component 'search_solr', language 'gl', version '4.5'.
 *
 * @package     search_solr
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['connectionerror'] = 'O servidor Solr indicado non está dispoñíbel ou o índice indicado non existe';
$string['connectionsettings'] = 'Axustes da conexión';
$string['errorcreatingschema'] = 'Produciuse un erro ao crear o esquema de Solr: {$a}';
$string['errorsolr'] = 'O motor de busca Solr informou dun erro: {$a}';
$string['errorvalidatingschema'] = 'Produciuse un erro ao validar o esquema de Solr: o campo {$a->fieldname} non existe. <a href="{$a->setupurl}">Siga esta ligazón</a> para configurar os campos necesarios.';
$string['extensionerror'] = 'A extensión de PHP para Apache Solr non está instalada. Consulte a documentación.';
$string['fileindexing'] = 'Activar a indexación de ficheiros';
$string['fileindexing_help'] = 'Se a súa instalación de Solr o admite, esta función permite que Moodle envíe ficheiros para indexalos.<br/>
Despois de activar esta opción, terá que volver indexar todo o contido do sitio para que se engadan todos os ficheiros.';
$string['fileindexsettings'] = 'Axustes da indexación de ficheiros';
$string['maxindexfilekb'] = 'Tamaño máximo dos ficheiros que se indexan (kB)';
$string['maxindexfilekb_help'] = 'Os ficheiros de máis deste número de kilobytes non se incluirán na indexación da busca. Se se indica cero, indexaranse os ficheiros de calquera tamaño.';
$string['minimumsolr4'] = 'Moodle require como mínimo a versión 4.0 de Solr';
$string['missingconfig'] = 'O seu servidor Apache Solr aínda non está configurado en Moodle.';
$string['multivaluedfield'] = 'O campo «{$a}» devolveu unha matriz en vez dun valor escalar. Elimine o índice actual, cree un novo e execute setup_schema.php antes de indexar datos en Solr.';
$string['nodatafromserver'] = 'Non hai datos do servidor';
$string['pluginname'] = 'Solr';
$string['privacy:metadata'] = 'Este complemento envía datos a un motor de busca Solr ligado. Non almacena datos localmente.';
$string['privacy:metadata:data'] = 'Datos persoais que chegan dende o subsistema de busca.';
$string['schemafieldautocreated'] = 'O campo «{$a}» xa existe no esquema de Solr. Probabelmente esqueceu executar este script antes de indexar os datos e Solr creou os campos automaticamente. Elimine o índice actual, cree un novo e execute de novo setup_schema.php antes de indexar datos en Solr.';
$string['schemasetupfromsolr5'] = 'A versión do seu servidor Solr é anterior á 5.0. Este script só pode configurar o esquema se a versión de Solr é a 5.0 ou posterior. Terá que configurar manualmente os campos do esquema segundo \\search_solr\\document::get_default_fields_definition().';
$string['searchinfo'] = 'Consultas de busca';
$string['searchinfo_help'] = 'Pódese indicar o campo no que se busca poñendo diante da consulta o prefixo «title:», «content:», «name:» ou «intro:». Por exemplo, ao buscar «title:noticias» obteranse os resultados que teñan a palabra «noticias» no título.

Pódense usar os operadores booleanos («AND», «OR», «NOT») para combinar ou excluír palabras clave.

Pódense usar caracteres comodín («*» ou «?») para representar caracteres na consulta de busca.';
$string['setupok'] = 'O esquema está listo para usarse.';
$string['solrauthpassword'] = 'Contrasinal da autenticación HTTP';
$string['solrauthuser'] = 'Nome de usuario da autenticación HTTP';
$string['solrhttpconnectionport'] = 'Porto';
$string['solrhttpconnectiontimeout'] = 'Tempo de espera';
$string['solrhttpconnectiontimeout_desc'] = 'O tempo de espera da conexión HTTP é o tempo máximo, en segundos, permitido para a transferencia de datos por HTTP.';
$string['solrindexname'] = 'Nome do índice';
$string['solrinfo'] = 'Solr';
$string['solrnotselected'] = 'Solr non é o motor de busca configurado';
$string['solrsecuremode'] = 'Modo seguro';
$string['solrserverhostname'] = 'Nome do servidor';
$string['solrserverhostname_desc'] = 'O nome de dominio do servidor Solr.';
$string['solrsetting'] = 'Axustes de Solr';
$string['solrsslcainfo'] = 'Nome dos certificados SSL da CA';
$string['solrsslcainfo_desc'] = 'O nome do ficheiro que contén un ou máis certificados da CA cos que verificar o par';
$string['solrsslcapath'] = 'Ruta dos certificados SSL da CA';
$string['solrsslcapath_desc'] = 'A ruta do directorio que contén varios certificados da CA cos que verificar o par';
$string['solrsslcert'] = 'Certificado SSL';
$string['solrsslcert_desc'] = 'O nome do ficheiro dun certificado privado en formato PEM';
$string['solrsslkey'] = 'Chave SSL';
$string['solrsslkey_desc'] = 'O nome do ficheiro dunha chave privada en formato PEM';
$string['solrsslkeypassword'] = 'Contrasinal da chave SSL';
$string['solrsslkeypassword_desc'] = 'O contrasinal do ficheiro da chave privada en formato PEM';
