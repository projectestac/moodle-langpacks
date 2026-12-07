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
 * Strings for component 'factor_totp', language 'ca', version '4.5'.
 *
 * @package     factor_totp
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['info'] = 'Genera un codi de verificació emprant una aplicació mòbil d\'autenticació.';
$string['settings:totplink'] = 'Mostra l\'enllaç de configuració de l\'aplicació mòbil';
$string['settings:window'] = 'Finestra de verificació TOTP';
$string['setupfactor'] = 'Configuració de l\'aplicació d\'autenticació';
$string['setupfactor:account'] = 'Compte:';
$string['setupfactor:devicename'] = 'Nom del dispositiu';
$string['setupfactor:devicenameinfo'] = 'Això us ajuda a identificar quin dispositiu rep el codi de verificació.';
$string['setupfactor:enter'] = 'Introduïu els detalls manualment';
$string['setupfactor:instructionsdevicename'] = '1. Doneu un nom al vostre dispositiu.';
$string['setupfactor:instructionsscan'] = '2. Escanegeu el codi QR amb la vostra aplicació d\'autenticació.';
$string['setupfactor:instructionsverification'] = '3. Introduïu el codi de verificació.';
$string['setupfactor:intro'] = 'Per configurar aquest mètode, heu de tenir un dispositiu amb una aplicació d\'autenticació. Si no en teniu cap, podeu descarregar-ne una. Per exemple, <a href="https://2fas.com/" target="_blank">2FAS Auth</a>, <a href="https://freeotp.github.io/" target="_blank">FreeOTP</a>, Google Authenticator, Microsoft Authenticator o Twilio Authy.';
$string['setupfactor:key'] = 'Clau secreta:';
$string['setupfactor:link'] = 'O introduïu els detalls manualment.';
$string['setupfactor:link_help'] = 'Si esteu en un dispositiu mòbil i ja teniu instal·lada una aplicació d\'autenticació, aquest enllaç pot funcionar. Tingueu en compte que utilitzar TOTP al mateix dispositiu que inicieu la sessió pot debilitar els avantatges de l\'autentificació multifactor.';
$string['setupfactor:linklabel'] = 'Obriu l\'aplicació ja instal·lada en aquest dispositiu';
$string['setupfactor:mode'] = 'Mode:';
$string['setupfactor:scan'] = 'Escanegeu el codi QR';
$string['setupfactor:scanfail'] = 'No el podeu escanejar?';
$string['setupfactor:scanwithapp'] = 'Escanegeu el codi QR amb l\'aplicació d\'autenticació escollida.';
$string['setupfactor:verificationcode'] = 'Codi de verificació';
$string['setupfactorbutton'] = 'Configura';
$string['summarycondition'] = 'utilitzant una aplicació TOTP';
$string['systimeformat'] = '%l:%M:%S %P %Z';
$string['verificationcode'] = 'Introduïu el vostre codi de verificació de 6 dígits';
$string['verificationcode_help'] = 'Obriu la vostra aplicació d\'autenticació, com ara Google Authenticator, i cerqueu el codi de 6 dígits que coincideixi amb aquest lloc i nom d\'usuari.';
