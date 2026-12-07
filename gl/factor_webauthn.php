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
 * Strings for component 'factor_webauthn', language 'gl', version '4.5'.
 *
 * @package     factor_webauthn
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action:manage'] = 'Xestionar a chave de seguranza';
$string['action:revoke'] = 'Eliminar a chave de seguranza';
$string['authenticator:ble'] = 'BLE';
$string['authenticator:hybrid'] = 'Híbrido';
$string['authenticator:internal'] = 'Interno';
$string['authenticator:nfc'] = 'NFC';
$string['authenticator:usb'] = 'USB';
$string['authenticatorname'] = 'Nome da chave de seguranza';
$string['error'] = 'Produciuse un fallo de autenticación';
$string['error:alreadyregistered'] = 'O segredo desta chave de seguranza xa está rexistrado.';
$string['info'] = 'Use unha chave de seguranza física ou un lector de pegadas dactilares.';
$string['logindesc'] = 'Click continue to use your authenticator token or security key.';
$string['loginoption'] = 'Use authenticator token';
$string['loginskip'] = 'Non teño a miña chave de seguranza';
$string['loginsubmit'] = 'Continuar';
$string['logintitle'] = 'Verifique a súa identidade coa chave de seguranza';
$string['managefactor'] = 'Xestionar a chave de seguranza';
$string['managefactorbutton'] = 'Xestionar';
$string['manageinfo'] = 'Está a usar «{$a}» para autenticarse.';
$string['pluginname'] = 'Chave de seguranza';
$string['privacy:metadata'] = 'O complemento do factor Chave de seguranza non almacena ningún dato persoal.';
$string['register'] = 'Rexistrar a chave de seguranza';
$string['replacefactor'] = 'Substituír a chave de seguranza';
$string['replacefactorconfirmation'] = 'Substituír a chave de seguranza «{$a}»?';
$string['revokefactorconfirmation'] = 'Eliminar a chave de seguranza «{$a}»?';
$string['settings:authenticatortypes'] = 'Tipos de autenticador';
$string['settings:authenticatortypes_help'] = 'Activar ou desactivar determinados tipos de autenticadores';
$string['settings:userverification'] = 'Verificación do usuario';
$string['settings:userverification_help'] = 'Serve para garantir que a persoa que se autentica sexa en realidade quen di ser. A verificación do usuario pode tomar varias formas, como contrasinal, PIN, pegada dactilar, etc.';
$string['setupfactor'] = 'Configurar a chave de seguranza';
$string['setupfactor:instructionsregistersecuritykey'] = '2. Rexistre unha chave de seguranza.';
$string['setupfactor:instructionssecuritykeyname'] = '1. Dea un nome á súa chave.';
$string['setupfactor:intro'] = 'Unha chave de seguranza é un dispositivo físico que pode usar para autenticarse. As chaves de seguranza poden ser dispositivos USB, dispositivos Bluetooth ou mesmo os lectores de pegadas dactilares integrados no seu teléfono ou ordenador.';
$string['setupfactor:securitykeyinfo'] = 'Isto axúdalle a identificar que chave de seguranza está a usar.';
$string['setupfactorbutton'] = 'Configurar';
$string['setupfactorbuttonadditional'] = 'Engadir unha chave de seguranza';
$string['summarycondition'] = 'usando un autenticador compatíbel con WebAuthn';
$string['userverification:discouraged'] = 'Non se debe empregar a verificación do usuario, por exemplo para minimizar a interacción do usuario';
$string['userverification:preferred'] = 'Prefírese a verificación do usuario, a autenticación non fallará se falta a verificación do usuario';
$string['userverification:required'] = 'Requírese a verificación do usuario (p. ex., mediante PIN). A autenticación falla se a chave non ten verificación de usuario';
