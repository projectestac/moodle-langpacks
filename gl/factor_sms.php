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
 * Strings for component 'factor_sms', language 'gl', version '4.5'.
 *
 * @package     factor_sms
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action:manage'] = 'Xestionar o número de teléfono móbil';
$string['action:revoke'] = 'Eliminar o número de teléfono móbil';
$string['addnumber'] = 'Número de móbil';
$string['clientnotfound'] = 'Non se atopou o cliente do servizo AWS. O cliente ten que ser un nome de clase completo, p. ex. \\Aws\\S3\\S3Client.';
$string['editphonenumber'] = 'Editar o número de teléfono';
$string['editphonenumberinfo'] = 'Se non recibiu o código ou introduciu un número incorrecto, edite o número e ténteo de novo.';
$string['error:emptyverification'] = 'Código baleiro. Ténteo de novo.';
$string['error:wrongphonenumber'] = 'O número de teléfono que indicou non ten un formato válido.';
$string['error:wrongverification'] = 'Código incorrecto. Ténteo de novo.';
$string['errorawsconection'] = 'Produciuse un erro ao conectar co servidor de AWS: {$a}';
$string['errorsmssent'] = 'Produciuse un erro ao enviar a mensaxe SMS co seu código de verificación.';
$string['event:smssent'] = 'Enviouse a mensaxe SMS.';
$string['event:smssentdescription'] = 'Enviouse un código de verificación por SMS ao usuario co ID {$a->userid}. Información: {$a->debuginfo}';
$string['info'] = 'Reciba un código de verificación no número de móbil que escolla.';
$string['logindesc'] = 'Enviouse unha mensaxe SMS cun código de 6 díxitos ao número de móbil {$a}';
$string['loginoption'] = 'Recibir un código no teléfono móbil';
$string['loginskip'] = 'Non recibín ningún código';
$string['loginsubmit'] = 'Continuar';
$string['logintitle'] = 'Introduza o código de verificación enviado ao seu móbil';
$string['managefactor'] = 'Xestionar o SMS';
$string['managefactorbutton'] = 'Xestionar';
$string['manageinfo'] = 'Está a usar «{$a}» para autenticarse.';
$string['notification:smsgatewaymigration'] = 'A configuración de SMS cambiou de sitio';
$string['notification:smsgatewaymigrationinfo'] = 'Hai un novo subsistema de SMS para xestionar e configurar todas as funcións relacionadas cos SMS. A súa configuración de SMS migrou á páxina <a href="{$a}">Pasarelas de SMS</a>.';
$string['phonehelp'] = 'Introduza o seu número de móbil (co prefixo do país) para recibir un código de verificación.';
$string['pluginname'] = 'SMS ao teléfono móbil';
$string['privacy:metadata'] = 'O complemento do factor SMS ao teléfono móbil non almacena ningún dato persoal.';
$string['revokefactorconfirmation'] = 'Eliminar o SMS «{$a}»?';
$string['settings:aws'] = 'AWS SNS';
$string['settings:aws:key'] = 'Chave';
$string['settings:aws:key_help'] = 'Credencial da chave da API de Amazon.';
$string['settings:aws:region'] = 'Rexión';
$string['settings:aws:region_help'] = 'Rexión da pasarela da API de Amazon.';
$string['settings:aws:secret'] = 'Segredo';
$string['settings:aws:secret_help'] = 'Credencial secreta da API de Amazon.';
$string['settings:aws:usecredchain'] = 'Buscar as credenciais de AWS coa cadea predeterminada de provedores de credenciais';
$string['settings:countrycode'] = 'Prefixo telefónico do país';
$string['settings:countrycode_help'] = 'O prefixo telefónico sen o + inicial, que se usa de xeito predeterminado se os usuarios non introducen un número internacional co prefixo +.

Nesta ligazón hai unha lista de prefixos telefónicos: {$a}';
$string['settings:duration'] = 'Duración da validez';
$string['settings:duration_help'] = 'O tempo durante o que é válido o código.';
$string['settings:gateway'] = 'Pasarela de SMS';
$string['settings:gateway_help'] = 'O provedor de SMS polo que quere enviar as mensaxes';
$string['settings:heading'] = 'Os usuarios recibirán ao acceder un SMS cun código de 6 díxitos, que teñen que introducir para completar o acceso.

Primeiro os usuarios terán que rexistrar o seu número de teléfono móbil.';
$string['settings:setupdesc'] = 'Para usar o SMS como factor de autenticación, primeiro ten que <a href="{$a}">configurar unha pasarela de SMS</a>.';
$string['settings:smsgateway'] = 'Pasarela de SMS';
$string['settings:smsgateway_help'] = 'Seleccione unha pasarela da lista ou <a href="{$a}">cree unha nova</a>.';
$string['setupfactor'] = 'Configurar o SMS';
$string['setupfactorbutton'] = 'Configurar';
$string['setupsubmitcode'] = 'Gardar';
$string['setupsubmitphone'] = 'Enviar o código';
$string['smsstring'] = '{$a->code} é o seu código de seguranza dun só uso de {$a->fullname}.

@{$a->url} #{$a->code}';
$string['summarycondition'] = 'Usando un código de seguranza dun só uso por SMS';
