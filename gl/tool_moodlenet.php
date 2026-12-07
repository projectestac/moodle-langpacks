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
 * Strings for component 'tool_moodlenet', language 'gl', version '4.5'.
 *
 * @package     tool_moodlenet
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addingaresource'] = 'Engadindo contido dende MoodleNet';
$string['aria:enterprofile'] = 'Introduza o seu ID de perfil de MoodleNet';
$string['aria:footermessage'] = 'Buscar contido en MoodleNet';
$string['autoenablenotification'] = '<p>Dende Moodle 4.0, a integración con <a href="https://moodle.net/">MoodleNet</a> está activada de forma predeterminada en «Características avanzadas». Os usuarios co permiso para crear e xestionar actividades poden explorar MoodleNet dende o selector de actividades e importar recursos de MoodleNet nos seus cursos.</p><p>Se se quere, pódese indicar outra instancia de MoodleNet nos <a href="{$a->settingslink}">axustes de entrada de MoodleNet</a>.</p>';
$string['autoenablenotification_subject'] = 'Cambiou o axuste predeterminado de MoodleNet.';
$string['browsecontentmoodlenet'] = 'Ou busque contido en MoodleNet';
$string['clearsearch'] = 'Limpar a busca';
$string['connectandbrowse'] = 'Conectarse e explorar:';
$string['defaultmoodlenet'] = 'URL de MoodleNet';
$string['defaultmoodlenet_desc'] = 'O URL da instancia de MoodleNet dispoñíbel no selector de actividades.';
$string['defaultmoodlenetname'] = 'Nome da instancia de MoodleNet';
$string['defaultmoodlenetname_desc'] = 'O nome da instancia de MoodleNet dispoñíbel no selector de actividades.';
$string['defaultmoodlenetnamevalue'] = 'MoodleNet Central';
$string['enablemoodlenet'] = 'Activar a integración con MoodleNet (de entrada)';
$string['enablemoodlenet_desc'] = 'Se se activa, un usuario co permiso para crear e xestionar actividades pode explorar MoodleNet dende o selector de actividades e importar recursos de MoodleNet no seu curso. Ademais, un usuario co permiso para restaurar copias de seguranza pode seleccionar un ficheiro de copia de seguranza en MoodleNet e restauralo en Moodle.';
$string['errorduringdownload'] = 'Produciuse un erro ao descargar o ficheiro: {$a}';
$string['footermessage'] = 'Ou busque contido en';
$string['forminfo'] = 'O seu ID de perfil de MoodleNet gardarase automaticamente no seu perfil deste sitio.';
$string['importconfirm'] = 'Vai importar o contido «{$a->resourcename} ({$a->resourcetype})» no curso «{$a->coursename}». Seguro que quere continuar?';
$string['importconfirmnocourse'] = 'Vai importar o contido «{$a->resourcename} ({$a->resourcetype})» no seu sitio. Seguro que quere continuar?';
$string['importformatselectguidingtext'] = 'En que formato quere engadir o contido «{$a->name} ({$a->type})» ao seu curso?';
$string['importformatselectheader'] = 'Escolla o formato no que se amosará o contido';
$string['inputhelp'] = 'Ou, se xa ten unha conta de MoodleNet, copie o ID do seu perfil de MoodleNet e pégueo aquí:';
$string['instancedescription'] = 'MoodleNet é unha plataforma social aberta para docentes, centrada na selección colaborativa de coleccións de recursos abertos.';
$string['instanceplaceholder'] = 'a1b2c3d4e5f6-exemplo@moodle.net';
$string['invalidmoodlenetprofile'] = '$userprofile non ten o formato correcto';
$string['missinginvalidpostdata'] = 'A información do recurso de MoodleNet falta ou ten un formato incorrecto.
Se isto se repite, póñase en contacto co administrador do sitio.';
$string['mnetprofile'] = 'Perfil de MoodleNet';
$string['mnetprofiledesc'] = '<p>Introduza aquí os datos do seu perfil de MoodleNet para que se lle redirixa ao seu perfil cando visite MoodleNet.</p>';
$string['moodlenetnotenabled'] = 'Para poder procesar as importacións de recursos, hai que activar a integración con MoodleNet en «Administración do sitio / MoodleNet».';
$string['moodlenetsettings'] = 'Configuración de entrada de MoodleNet';
$string['notification'] = 'Vai importar o contido «{$a->name} ({$a->type})» no seu sitio. Seleccione o curso no que se debe engadir ou <a href="{$a->cancellink}">cancele</a>.';
$string['pluginname'] = 'MoodleNet';
$string['privacy:metadata'] = 'A ferramenta MoodleNet só facilita a comunicación con MoodleNet. Non garda ningún dato.';
$string['profilevalidationerror'] = 'Houbo un problema ao validar o seu ID de perfil de MoodleNet';
$string['profilevalidationfail'] = 'Introduza un ID de perfil de MoodleNet válido';
$string['profilevalidationpass'] = 'Parece correcto!';
$string['removalwarning_feature'] = 'Se ten que seguir usando MoodleNet, fale co administrador do sitio para configurar unha instancia de MoodleNet de aloxamento propio.';
$string['removalwarning_service'] = 'Despois desa data, xa non poderá explorar nin engadir contido de MoodleNet Central.';
$string['removalwarning_title'] = 'O servizo MoodleNet pecharase o 20 de abril de 2026.';
$string['removedmnetprofilenotification'] = 'Debido a cambios recentes na plataforma MoodleNet, os usuarios que gardasen antes o seu ID de perfil de MoodleNet no sitio terán que introducir un ID de perfil de MoodleNet no formato novo para autenticarse na plataforma MoodleNet.';
$string['removedmnetprofilenotification_subject'] = 'Cambio no formato do ID de perfil de MoodleNet';
$string['saveandgo'] = 'Gardar e ir';
$string['searchcourses'] = 'Buscar cursos';
$string['selectpagetitle'] = 'Seleccionar a páxina';
$string['uploadlimitexceeded'] = 'O tamaño do ficheiro, {$a->filesize}, supera o límite de carga do usuario de {$a->uploadlimit} bytes.';
