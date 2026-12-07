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
 * Strings for component 'repository_onedrive', language 'gl', version '4.5'.
 *
 * @package     repository_onedrive
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['access'] = 'Acceso';
$string['both'] = 'Interno e externo';
$string['cachedef_folder'] = 'ID de ficheiros de OneDrive para cartafoles na conta do sistema';
$string['configplugin'] = 'Configurar o complemento OneDrive';
$string['confirmimportskydrive'] = 'Confirma que quere importar todos os ficheiros do repositorio de Microsoft SkyDrive ao repositorio Microsoft OneDrive? O repositorio de Microsoft OneDrive debe estar configurado e funcionando para que os ficheiros importados continúen funcionando como antes. Advertencia: esta acción non se pode desfacer.';
$string['defaultreturntype'] = 'Tipo de retorno predeterminado';
$string['external'] = 'Externo (só ligazóns almacenadas en Moodle)';
$string['fileoptions'] = 'Os tipos e os valores predeterminados para os ficheiros devoltos son configurábeis aquí. Teña en conta que todos os ficheiros ligados externamente serán actualizados para que o propietario sexa a conta do sistema Moodle.';
$string['importskydrivefiles'] = 'Importar ficheiros do repositorio de Microsoft SkyDrive';
$string['internal'] = 'Interno (ficheiros almacenados en Moodle)';
$string['issuer'] = 'Servizo OAuth 2';
$string['issuer_help'] = 'Seleccione o servizo OAuth 2 que está configurado para falar coa API de OneDrive. Se o servizo aínda non existe, terá que crealo.';
$string['mysitenotfound'] = 'Nunca antes iniciou sesión en OneDrive. Debe iniciar sesión en OneDrive polo menos unha vez antes de que poida usarse con Moodle.';
$string['oauth2serviceslink'] = '<a href="{$a}" title="Link to OAuth 2 services configuration">Configuración de servizos OAuth 2</a>';
$string['onedrive:view'] = 'Ver o repositorio OneDrive';
$string['owner'] = 'Propiedade de: {$a}';
$string['pluginname'] = 'Microsoft OneDrive';
$string['privacy:metadata:repository_onedrive'] = 'O repositorio de Microsoft OneDrive almacena outorgamentos de acceso temporal e transmite os datos do usuario de Moodle ao sistema remoto.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:itemid'] = 'O ID do elemento do outorgamento dun acceso temporal a Microsoft OneDrive.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:permissionid'] = 'O ID do permiso do outorgamento dun acceso temporal a Microsoft OneDrive.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:timecreated'] = 'A data/hora de creación do outorgamento dun acceso temporal a Microsoft OneDrive.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:timemodified'] = 'A data/hora de modificación do outorgamento dun acceso temporal a Microsoft OneDrive.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:usermodified'] = 'O ID do usuario que modificou o acceso temporal a Microsoft OneDrive.';
$string['privacy:metadata:repository_onedrive:searchtext'] = 'A consulta de busca de texto de usuario do repositorio OneDrive.';
$string['removetempaccesstask'] = 'Retira o acceso temporal de escritura dende ligazóns controladas.';
$string['searchfor'] = 'Buscar por: {$a}';
$string['servicenotenabled'] = 'Acceso non configurado.';
$string['skydrivefilesexist'] = 'Atopados ficheiros no repositorio de Microsoft SkyDrive. Este repositorio foi declarado obsoleto por parte de Microsoft, mais os ficheiros poden ser importados ao repositorio Microsoft OneDrive.';
$string['skydrivefilesimported'] = 'Foron importados todos os ficheiros dende o repositorio de Microsoft SkyDrive.';
$string['skydrivefilesnotimported'] = 'Non foi posíbel importar algúns ficheiros do repositorio de Microsoft SkyDrive.';
$string['supportedreturntypes'] = 'Ficheiros admitidos';
