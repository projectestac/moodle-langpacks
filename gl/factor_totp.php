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
 * Strings for component 'factor_totp', language 'gl', version '4.5'.
 *
 * @package     factor_totp
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action:manage'] = 'Xestionar o autenticador de contrasinal dun só uso baseado no tempo (TOTP)';
$string['action:revoke'] = 'Eliminar o autenticador de contrasinal dun só uso baseado no tempo (TOTP)';
$string['devicename'] = 'Etiqueta do dispositivo';
$string['devicename_help'] = 'Este é o dispositivo no que ten instalada unha aplicación de autenticador. Pode configurar varios dispositivos para que esta etiqueta axude a rastrexar os que se están a usar. Debería configurar cada dispositivo co seu propio código único para que poidan ser revogados por separado.';
$string['devicenameexample'] = 'P. ex. «iPhone 11 do traballo»';
$string['error:alreadyregistered'] = 'Este segredo de contrasinal dun só uso baseado no tempo (TOTP) xa está rexistrado.';
$string['error:codealreadyused'] = 'Este código xa foi usado para autenticarse. Agarde a que se xere un novo código e ténteo de novo.';
$string['error:futurecode'] = 'Este código non é válido. Comprobe que a hora do seu dispositivo autenticador é correcta e ténteo de novo.
    A hora actual do sistema é {$a}.';
$string['error:oldcode'] = 'Este código é demasiado antigo. Comprobe que a hora do seu dispositivo autenticador é correcta e ténteo de novo.
    A hora actual do sistema é {$a}.';
$string['error:wrongverification'] = 'Código de verificación incorrecto.';
$string['factorsetup'] = 'Configurar a aplicación';
$string['info'] = 'Xere un código de verificación cunha aplicación de autenticación.';
$string['logindesc'] = 'Use a aplicación de autenticación do seu dispositivo móbil para xerar un código.';
$string['loginoption'] = 'Usar a aplicación de autenticación';
$string['loginskip'] = 'Non teño o meu dispositivo';
$string['loginsubmit'] = 'Continuar';
$string['logintitle'] = 'Verifique a súa identidade coa aplicación móbil';
$string['managefactor'] = 'Xestionar a aplicación de autenticación';
$string['managefactorbutton'] = 'Xestionar';
$string['manageinfo'] = 'Está a usar «{$a}» para autenticarse.';
$string['pluginname'] = 'Aplicación de autenticación';
$string['privacy:metadata'] = 'O complemento do factor Aplicación de autenticación non almacena ningún dato persoal.';
$string['replacefactor'] = 'Substituír a aplicación de autenticación';
$string['replacefactorconfirmation'] = 'Substituír a aplicación de autenticación «{$a}»?';
$string['revokefactorconfirmation'] = 'Eliminar a aplicación de autenticación «{$a}»?';
$string['settings:totplink'] = 'Amosar a ligazón de configuración da aplicación móbil';
$string['settings:totplink_help'] = 'Se está activado, o usuario verá unha terceira opción de configuración cunha ligazón directa otpauth://';
$string['settings:window'] = 'Xanela de verificación TOTP';
$string['settings:window_help'] = 'A xanela do TOTP actúa como marxe de desfase horario e indica durante canto tempo é válido cada código.
    O período, que é o tempo entre a xeración de códigos novos, é de 30 segundos.
    Se a xanela é 15 (o valor predeterminado) e a marca de tempo actual é 147682209, os OTP que se comproban están entre 147682194 (147682209 - 15), 147682209 e 147682224 (147682209 + 15).
    A xanela ten que ser menor de 30. Por iso, esta comprobación inclúe o OTP anterior pero non o seguinte.
    Pode poñer un valor maior (ata 29) como solución se os reloxos dos dispositivos dos seus usuarios adoitan estar lixeiramente desaxustados.';
$string['setupfactor'] = 'Configurar a aplicación de autenticación';
$string['setupfactor:account'] = 'Conta:';
$string['setupfactor:devicename'] = 'Nome do dispositivo';
$string['setupfactor:devicenameinfo'] = 'Isto axúdalle a identificar que dispositivo recibe o código de verificación.';
$string['setupfactor:enter'] = 'Introducir os datos manualmente';
$string['setupfactor:instructionsdevicename'] = '1. Dea un nome ao seu dispositivo.';
$string['setupfactor:instructionsscan'] = '2. Escanee o código QR coa súa aplicación de autenticación.';
$string['setupfactor:instructionsverification'] = '3. Introduza o código de verificación.';
$string['setupfactor:intro'] = 'Para configurar este método, necesita un dispositivo cunha aplicación de autenticación. Se non ten ningunha, pode descargar unha. Por exemplo, <a href="https://2fas.com/" target="_blank">2FAS Auth</a>, <a href="https://freeotp.github.io/" target="_blank">FreeOTP</a>, Google Authenticator, Microsoft Authenticator ou Twilio Authy.';
$string['setupfactor:key'] = 'Chave segreda:';
$string['setupfactor:link'] = 'Ou introduza os datos manualmente.';
$string['setupfactor:link_help'] = 'Se está nun dispositivo móbil e xa ten instalada unha aplicación de autenticador esta ligazón pode funcionar. Teña en conta que o uso de TOTP no mesmo dispositivo no que se inicia sesión pode debilitar os beneficios da MFA.';
$string['setupfactor:linklabel'] = 'Abrir a aplicación xa instalada neste dispositivo';
$string['setupfactor:mode'] = 'Modo:';
$string['setupfactor:mode:timebased'] = 'Baseada no tempo';
$string['setupfactor:scan'] = 'Escanear o código QR:';
$string['setupfactor:scanfail'] = 'Non se pode escanear?';
$string['setupfactor:scanwithapp'] = 'Escanee o código QR coa aplicación de autenticación que escolleu.';
$string['setupfactor:verificationcode'] = 'Código de verificación';
$string['setupfactorbutton'] = 'Configurar';
$string['summarycondition'] = 'usando unha aplicación TOTP';
$string['systimeformat'] = '%l:%M:%S %P %Z';
$string['verificationcode'] = 'Introduza o seu código de verificación de 6 díxitos';
$string['verificationcode_help'] = 'Abra a súa aplicación de autenticación, como Google Authenticator, e busque o código de 6 díxitos que corresponde a este sitio e a este nome de usuario';
