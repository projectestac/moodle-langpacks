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
 * Strings for component 'sms', language 'gl', version '4.5'.
 *
 * @package     sms
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['actions'] = 'Accións';
$string['countrycode'] = 'Prefixo do país predeterminado';
$string['countrycode_help'] = 'O prefixo do país que se engadirá aos números de teléfono se os usuarios non indican o seu. Introduza o número sen o símbolo «+» do principio.';
$string['createnewgateway'] = 'Crear unha nova pasarela de SMS';
$string['delete_sms_gateway'] = 'Eliminar a pasarela de SMS';
$string['delete_sms_gateway_confirmation'] = 'Isto eliminará a pasarela de SMS {$a->gateway}.';
$string['edit_sms_gateway'] = 'Editar a pasarela de SMS {$a->gateway}';
$string['gateway'] = 'Pasarela';
$string['gateway_name'] = 'Nome da pasarela';
$string['manage_sms_gateways'] = 'Xestionar as pasarelas de SMS';
$string['phonenumbernotvalid'] = 'Non se recoñece o formato do número de teléfono: {$a->message}';
$string['privacy:metadata:sms_messages'] = 'Garda as mensaxes enviadas por SMS';
$string['privacy:metadata:sms_messages:content'] = 'O texto da mensaxe';
$string['privacy:metadata:sms_messages:id'] = 'O ID da mensaxe';
$string['privacy:metadata:sms_messages:recipient'] = 'O número de teléfono ao que se enviou a mensaxe';
$string['privacy:metadata:sms_messages:recipientuserid'] = 'O usuario ao que se enviou a mensaxe, se se coñece';
$string['privacy:metadata:sms_messages:status'] = 'O estado da mensaxe';
$string['privacy:metadata:sms_messages:timecreated'] = 'O momento no que se creou a mensaxe';
$string['privacy:sms:sensitive_not_shown'] = 'O contido desta mensaxe non se gardou porque estaba marcado como contido confidencial.';
$string['select_sms_gateways'] = 'Provedor da pasarela de SMS';
$string['sms'] = 'SMS';
$string['sms_gateway_delete_failed'] = 'Non é posíbel eliminar a pasarela de SMS {$a->gateway}. A pasarela está en uso ou hai un problema coa base de datos. Comprobe se a pasarela está activa ou póñase en contacto co administrador da base de datos para obter axuda.';
$string['sms_gateway_deleted'] = 'Eliminouse a pasarela de SMS {$a->gateway}';
$string['sms_gateway_disable_failed'] = 'Non é posíbel desactivar a pasarela de SMS. A pasarela está en uso ou hai un problema coa base de datos. Comprobe se a pasarela está activa ou póñase en contacto co administrador da base de datos para obter axuda.';
$string['sms_gateways'] = 'Pasarelas de SMS';
$string['sms_gateways_info'] = 'Cree e xestione as pasarelas de SMS para enviar mensaxes SMS dende o seu sitio.';
$string['status:gateway_failed'] = 'A pasarela non conseguiu enviar a mensaxe';
$string['status:gateway_not_available'] = 'A pasarela non está dispoñíbel para enviar a mensaxe';
$string['status:gateway_queued'] = 'A mensaxe está na cola para que a envíe a pasarela';
$string['status:gateway_rejected'] = 'A pasarela rexeitou a mensaxe';
$string['status:gateway_sent'] = 'A pasarela enviou a mensaxe';
$string['status:message_over_size'] = 'A mensaxe é demasiado grande para que a envíe a pasarela';
$string['status:unknown'] = 'Non é posíbel determinar o estado da mensaxe';
