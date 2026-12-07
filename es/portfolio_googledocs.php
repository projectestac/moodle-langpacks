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
 * Strings for component 'portfolio_googledocs', language 'es', version '4.5'.
 *
 * @package     portfolio_googledocs
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['clientid'] = 'ID del cliente';
$string['noauthtoken'] = 'No se ha recibido una ficha de autenticación (token) de Google. Por favor asegúrese de que le ha permitido a Moodle que acceda a su cuenta de Google';
$string['nooauthcredentials'] = 'Se requieren las credenciales de OAuth.';
$string['nooauthcredentials_help'] = 'Para utilizar la extensión de portafolio de Google Drive debe configurar las credenciales OAuth en los ajustes del portafolio.';
$string['nosessiontoken'] = 'No existe ficha de sesión que impida exportar a google.';
$string['oauthinfo'] = '<p>Para utilizar esta extensión, debe registrar su sitio en Google, tal y como se describe en la documentación <a href="{$a->docsurl}">Google OAuth 2.0 setup</a>.</p><p>Como parte del proceso de registro, tendrá que introducir la siguiente URL como \'Authorized Redirect URIs\':</p><p>{$a->callbackurl}</p><p>Una vez registrado, se le proporcionará un ID de cliente y un secreto que se pueden utilizar para configurar todas las extensiones de Google Drive.</p>';
$string['pluginname'] = 'Google Drive';
$string['privacy:metadata'] = 'Esta extensión envía datos externamente a una cuenta de Google vinculada. No almacena datos localmente.';
$string['privacy:metadata:data'] = 'Datos personales enviados a través del subsistema de portafolio.';
$string['secret'] = 'Secreto';
$string['sendfailed'] = 'No se ha podido transferir el archivo {$a} a google';
