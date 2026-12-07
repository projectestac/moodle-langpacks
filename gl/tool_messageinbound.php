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
 * Strings for component 'tool_messageinbound', language 'gl', version '4.5'.
 *
 * @package     tool_messageinbound
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['classname'] = 'Nome da clase';
$string['component'] = 'Compoñente';
$string['configmessageinboundhost'] = 'O enderezo do servidor no que Moodle debe comprobar o correo. Para indicar un porto distinto do predeterminado, use [servidor]:[porto], por exemplo mail.example.com:993. Se non se indica ningún porto, usarase o porto predeterminado para o tipo de servidor de correo.';
$string['defaultexpiration'] = 'Período de caducidade predeterminado dos enderezos';
$string['defaultexpiration_help'] = 'Cando o xestor xera un enderezo de correo, pódese configurar para que caduque automaticamente despois dun tempo, de xeito que xa non se poida usar. É recomendábel definir un período de caducidade.';
$string['description'] = 'Descrición';
$string['domain'] = 'Dominio do correo';
$string['edit'] = 'Editar';
$string['edithandler'] = 'Editar os axustes do xestor {$a}';
$string['editinghandler'] = 'Editando {$a}';
$string['enabled'] = 'Activado';
$string['fixedenabled_help'] = 'Non pode cambiar o estado deste xestor. Pode deberse a que outros xestores necesitan este.';
$string['fixedvalidateaddress'] = 'Validar o enderezo do remitente';
$string['fixedvalidateaddress_help'] = 'Non pode cambiar a validación de enderezos deste xestor. Pode deberse a que o xestor require un axuste concreto.';
$string['handlerdisabled'] = 'O xestor de correo co que intentou contactar está desactivado. Neste momento non é posíbel procesar a mensaxe.';
$string['incomingmailconfiguration'] = 'Configuración do correo entrante';
$string['incomingmailserversettings'] = 'Axustes do servidor de correo entrante';
$string['incomingmailserversettings_desc'] = 'Moodle pode conectarse a servidores IMAP configurados axeitadamente. Aquí pode indicar os axustes para conectarse ao seu servidor IMAP.';
$string['invalid_recipient_handler'] = 'Se se recibe unha mensaxe válida pero non se pode autenticar o remitente, a mensaxe gárdase no servidor de correo e contáctase co usuario no enderezo de correo do seu perfil. O usuario ten a posibilidade de responder para confirmar a autenticidade da mensaxe orixinal.

Este xestor procesa esas respostas.

Non se pode desactivar a verificación do remitente neste xestor, porque o usuario podería responder dende un enderezo de correo incorrecto se o seu cliente de correo está mal configurado.';
$string['invalid_recipient_handler_name'] = 'Xestor de remitentes non válidos';
$string['invalidrecipientdescription'] = 'Non foi posíbel autenticar a mensaxe «{$a->subject}» porque se enviou dende un enderezo de correo distinto do do seu perfil de usuario. Para autenticar a mensaxe, ten que responder a esta mensaxe.';
$string['invalidrecipientdescriptionhtml'] = 'Non foi posíbel autenticar a mensaxe «{$a->subject}» porque se enviou dende un enderezo de correo distinto do do seu perfil de usuario. Para autenticar a mensaxe, ten que responder a esta mensaxe.';
$string['invalidrecipientfinal'] = 'Non foi posíbel autenticar a mensaxe «{$a->subject}». Comprobe que envía a mensaxe dende o mesmo enderezo de correo que ten no seu perfil.';
$string['mailbox'] = 'Nome da caixa de correo';
$string['mailboxconfiguration'] = 'Configuración da caixa de correo';
$string['mailboxdescription'] = '[mailbox]+subenderezo@[domain]';
$string['mailsettings'] = 'Axustes do correo';
$string['message_handlers'] = 'Xestores de mensaxes';
$string['messageinbound'] = 'Mensaxes entrantes';
$string['messageinboundenabled'] = 'Activar o procesamento do correo entrante';
$string['messageinboundenabled_desc'] = 'Hai que activar o procesamento do correo entrante para que as mensaxes se envíen coa información axeitada.';
$string['messageinboundgeneralconfiguration'] = 'Configuración xeral';
$string['messageinboundgeneralconfiguration_desc'] = 'O procesamento das mensaxes entrantes permite recibir e procesar correo en Moodle. Serve, por exemplo, para responder por correo ás publicacións dos foros ou para engadir ficheiros aos ficheiros privados dun usuario.';
$string['messageinboundhost'] = 'Servidor de correo entrante';
$string['messageinboundhostoauth_help'] = 'Servizo OAuth 2 que se usará para acceder ao servidor IMAP coa autenticación XOAUTH2. Se o servizo aínda non existe, terá que crealo.';
$string['messageinboundhostpass'] = 'Contrasinal';
$string['messageinboundhostpass_desc'] = 'O contrasinal que lle facilitou o seu provedor de servizo para acceder á súa conta de correo.';
$string['messageinboundhostssl'] = 'Usar SSL';
$string['messageinboundhostssl_desc'] = 'Algúns servidores de correo admiten un nivel adicional de seguranza cifrando a comunicación entre Moodle e o seu servidor. Recomendámoslle usar este cifrado SSL se o seu servidor o admite.';
$string['messageinboundhosttype'] = 'Tipo de servidor';
$string['messageinboundhostuser'] = 'Nome de usuario';
$string['messageinboundhostuser_desc'] = 'O nome de usuario que lle facilitou o seu provedor de servizo para acceder á súa conta de correo.';
$string['messageinboundmailboxconfiguration_desc'] = 'Cando se envían mensaxes, teñen o formato enderezo+datos@example.com. Para que Moodle xere os enderezos de xeito fiábel, indique por separado a parte do enderezo que adoita usar antes do signo @ e o dominio despois do @. No exemplo, o nome da caixa de correo sería «enderezo» e o dominio do correo, «example.com». Debería usar unha conta de correo dedicada só a isto.';
$string['messageprocessingerror'] = 'Hai pouco enviou un correo, «{$a->subject}», pero, por desgraza, non se puido procesar.

Os detalles do erro aparecen a continuación.

{$a->error}';
$string['messageprocessingerrorhtml'] = '<p>Hai pouco enviou un correo, «{$a->subject}», pero, por desgraza, non se puido procesar.</p>
<p>Os detalles do erro aparecen a continuación.</p>
<p>{$a->error}</p>';
$string['messageprocessingfailed'] = 'Non foi posíbel procesar o correo «{$a->subject}». O erro foi: «{$a->message}».';
$string['messageprocessingfailedunknown'] = 'Non foi posíbel procesar o correo «{$a->subject}». Póñase en contacto co administrador para obter máis información.';
$string['messageprocessingsuccess'] = '{$a->plain}

Se non quere recibir estas notificacións no futuro, pode editar as súas preferencias de mensaxería abrindo {$a->messagepreferencesurl} no navegador.';
$string['messageprocessingsuccesshtml'] = '{$a->html}
<p>Se non quere recibir estas notificacións no futuro, pode <a href="{$a->messagepreferencesurl}">editar as súas preferencias de mensaxería</a>.</p>';
$string['messageprovider:invalidrecipienthandler'] = 'Mensaxe para confirmar que unha mensaxe entrante a enviou vostede';
$string['messageprovider:messageprocessingerror'] = 'Aviso cando non se puido procesar unha mensaxe entrante';
$string['messageprovider:messageprocessingsuccess'] = 'Confirmación de que unha mensaxe se procesou correctamente';
$string['name'] = 'Nome';
$string['noencryption'] = 'Desactivado: sen cifrado';
$string['noexpiry'] = 'Sen caducidade';
$string['oldmessagenotfound'] = 'Intentou autenticar manualmente unha mensaxe, pero non se atopou. Pode ser porque xa se procesou ou porque caducou.';
$string['oneday'] = 'Un día';
$string['onehour'] = 'Unha hora';
$string['oneweek'] = 'Unha semana';
$string['oneyear'] = 'Un ano';
$string['pluginname'] = 'Configuración das mensaxes entrantes';
$string['privacy:metadata:coreuserkey'] = 'Chaves do usuario para validar o correo recibido';
$string['privacy:metadata:messagelist'] = 'Unha lista dos identificadores das mensaxes que non superaron a validación e necesitan unha autorización adicional';
$string['privacy:metadata:messagelist:address'] = 'O enderezo ao que se enviou o correo';
$string['privacy:metadata:messagelist:messageid'] = 'O ID da mensaxe';
$string['privacy:metadata:messagelist:timecreated'] = 'Cando se creou o rexistro';
$string['privacy:metadata:messagelist:userid'] = 'O ID do usuario que ten que aprobar a mensaxe';
$string['replysubjectprefix'] = 'Re:';
$string['requirevalidation'] = 'Validar o enderezo do remitente';
$string['ssl'] = 'SSL (detectar automaticamente a versión de SSL)';
$string['sslv2'] = 'SSLv2 (forzar a versión 2 de SSL)';
$string['sslv3'] = 'SSLv3 (forzar a versión 3 de SSL)';
$string['taskcleanup'] = 'Limpeza do correo entrante sen verificar';
$string['taskpickup'] = 'Recollida do correo entrante';
$string['tls'] = 'TLS (TLS; iniciada mediante negociación no nivel do protocolo nunha canle sen cifrar; é o xeito RECOMENDADO de iniciar unha conexión segura)';
$string['tlsv1'] = 'TLSv1 (conexión directa a un servidor TLS da versión 1.x)';
$string['validateaddress'] = 'Validar o enderezo de correo do remitente';
$string['validateaddress_help'] = 'Cando se recibe unha mensaxe dun usuario, Moodle intenta validala comparando o enderezo de correo do remitente co enderezo de correo do seu perfil de usuario.

Se o remitente non coincide, envíaselle ao usuario unha notificación para que confirme que enviou el o correo.

Se se desactiva este axuste, non se comproba en absoluto o enderezo de correo do remitente.';
