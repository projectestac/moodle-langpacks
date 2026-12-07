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
 * Strings for component 'tool_lpmigrate', language 'gl', version '4.5'.
 *
 * @package     tool_lpmigrate
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allowedcourses'] = 'Cursos permitidos';
$string['allowedcourses_help'] = 'Seleccione os cursos que se migrarán ao novo marco. Se non se indica ningún curso, migraranse todos.';
$string['continuetoframeworks'] = 'Continuar cara aos marcos';
$string['coursecompetencymigrations'] = 'Migracións das competencias dos cursos';
$string['coursemodulecompetencymigrations'] = 'Migracións das competencias das actividades e recursos do curso';
$string['coursemodulesfound'] = 'Actividades ou recursos do curso atopados';
$string['coursesfound'] = 'Cursos atopados';
$string['coursestartdate'] = 'Data de inicio dos cursos';
$string['coursestartdate_help'] = 'Se se activa, non se migrarán os cursos cunha data de inicio anterior á indicada.';
$string['disallowedcourses'] = 'Cursos excluídos';
$string['disallowedcourses_help'] = 'Seleccione os cursos que NON se deben migrar ao novo marco.';
$string['errorcannotmigratetosameframework'] = 'Non é posíbel migrar dende un marco ao mesmo marco.';
$string['errorcouldnotmapcompetenciesinframework'] = 'Non foi posíbel establecer a correspondencia con ningunha competencia deste marco.';
$string['errors'] = 'Erros';
$string['errorwhilemigratingcoursecompetencywithexception'] = 'Produciuse un erro ao migrar a competencia do curso: {$a}';
$string['errorwhilemigratingmodulecompetencywithexception'] = 'Produciuse un erro ao migrar a competencia da actividade ou recurso: {$a}';
$string['excludethese'] = 'Excluír estes';
$string['explanation'] = 'Esta ferramenta serve para actualizar un marco de competencias a unha versión máis recente. Busca as competencias dos cursos e actividades que usan o marco antigo e actualiza as ligazóns para que apunten ao marco novo.

Non se recomenda editar directamente o conxunto antigo de competencias, porque cambiaría todas as competencias que xa se concederon nos plans de aprendizaxe dos usuarios.

O habitual é importar a nova versión dun marco, agochar o marco antigo e despois usar esta ferramenta para migrar os cursos novos ao marco novo.';
$string['findingcoursecompetencies'] = 'Buscando as competencias dos cursos';
$string['findingmodulecompetencies'] = 'Buscando as competencias das actividades e recursos';
$string['frameworks'] = 'Marcos';
$string['limittothese'] = 'Limitar a estes';
$string['lpmigrate:frameworksmigrate'] = 'Migrar os marcos';
$string['migrateframeworks'] = 'Migrar os marcos';
$string['migratefrom'] = 'Migrar dende';
$string['migratefrom_help'] = 'Seleccione o marco antigo que se usa agora.';
$string['migratemore'] = 'Migrar máis';
$string['migrateto'] = 'Migrar a';
$string['migrateto_help'] = 'Seleccione a versión nova do marco. Só se pode seleccionar un marco que non estea agochado.';
$string['migratingcourses'] = 'Migrando os cursos';
$string['missingmappings'] = 'Faltan correspondencias';
$string['performmigration'] = 'Facer a migración';
$string['pluginname'] = 'Ferramenta de migración de competencias';
$string['privacy:metadata'] = 'O complemento Ferramenta de migración de competencias non almacena ningún dato persoal.';
$string['results'] = 'Resultados';
$string['startdatefrom'] = 'Data de inicio dende';
$string['unmappedin'] = 'Sen correspondencia en {$a}';
$string['warningcouldnotremovecoursecompetency'] = 'Non foi posíbel quitar a competencia do curso.';
$string['warningcouldnotremovemodulecompetency'] = 'Non foi posíbel quitar a competencia da actividade ou recurso.';
$string['warningdestinationcoursecompetencyalreadyexists'] = 'A competencia do curso de destino xa existe.';
$string['warningdestinationmodulecompetencyalreadyexists'] = 'A competencia da actividade ou recurso de destino xa existe.';
$string['warnings'] = 'Avisos';
