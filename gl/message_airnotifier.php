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
 * Strings for component 'message_airnotifier', language 'gl', version '4.5'.
 *
 * @package     message_airnotifier
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['airnotifier:managedevice'] = 'Xestionar os dispositivos';
$string['airnotifieraccesskey'] = 'Chave de acceso Airnotifier';
$string['airnotifierappname'] = 'Nome de app Airnotifier';
$string['airnotifierfielderror'] = 'Quite os espazos en branco ou os caracteres innecesarios do seguinte campo: {$a}';
$string['airnotifiermobileappname'] = 'Nome da apli móbil';
$string['airnotifierport'] = 'Porto Airnotifier';
$string['airnotifierurl'] = 'URL Airnotifier';
$string['checkconfiguration'] = 'Comprobar e probar a configuración das notificacións automáticas';
$string['configairnotifieraccesskey'] = 'A chave de acceso para conectarse ao servidor de Airnotifier. Pode obter unha chave de acceso premendo na ligazón «Solicitar unha chave de acceso» aquí abaixo (só sitios rexistrados) ou creando unha conta no <a href="https://apps.moodle.com">Portal de aplicacións de Moodle</a>.';
$string['configairnotifierappname'] = 'O identificador de nome de app en Airnotifier';
$string['configairnotifiermobileappname'] = 'O identificado único de app móbil (usualmente algo como como.moodle.moodlemobile).';
$string['configairnotifierport'] = 'O porto que se utilizará para conectar co servidor airnotifier.';
$string['configairnotifierurl'] = 'O URL do servidor para conectarse para enviar notificacións «push».';
$string['configured'] = 'Configurado';
$string['deletecheckdevicename'] = 'Eliminar o seu dispositivo: {$a->name}';
$string['deletedevice'] = 'Elimina o dispositivo. Teña en conta que unha aplicación pode rexistrar o dispositivo de novo. Se o dispositivo continúa reaparecendo, desactíveo.';
$string['devicetoken'] = 'Testemuña do dispositivo';
$string['donotsendnotification'] = 'Non enviar ningunha notificación';
$string['enableprocessor'] = 'Activar as notificacións no móbil';
$string['encryptnotifications'] = 'Cifrar as notificacións';
$string['encryptnotifications_help'] = 'Activar o cifrado de extremo a extremo das notificacións da aplicación. Pódense quitar algúns datos das notificacións se non se poden cifrar.';
$string['encryptprocessing'] = 'Para os dispositivos que non admiten cifrado';
$string['encryptprocessing_desc'] = 'As notificacións cifradas requiren polo menos Android 8 ou iOS 13 e a aplicación Moodle 4.2 ou posterior.';
$string['errorretrievingkey'] = 'Produciuse un erro ao recuperar a chave de acceso. O seu sitio debe estar rexistrado para usar este servizo. Se o seu sitio xa está rexistrado, tente actualizar o seu rexistro.';
$string['keyretrievedsuccessfully'] = 'Recuperouse a chave correctamente';
$string['messageprovidersempty'] = 'Non hai ningunha notificación no móbil activada nas preferencias de notificación predeterminadas.';
$string['messageproviderslow'] = 'Só hai unhas poucas notificacións no móbil activadas nas preferencias de notificación predeterminadas.';
$string['moodleappsportallimitswarning'] = 'Teña en conta que o número de dispositivos dos usuarios que poden recibir notificacións depende da súa subscrición á aplicación Moodle. Para obter máis información, visite o <a href="{$a}" target="_blank">Portal de aplicacións de Moodle</a>.';
$string['nodevices'] = 'Non hai dispositivos rexistrados. Os dispositivos aparecerán automaticamente despois de instalar a aplicación Moodle Mobile e engadir este sitio.';
$string['noemailevernotset'] = '$CFG->noemailever desactivado';
$string['noemaileverset'] = '$CFG->noemailever está activado en config.php. Ten que poñer este axuste a false ou quitalo.';
$string['nopermissiontomanagedevices'] = 'Non ten permiso para administrar os dispositivos.';
$string['notconfigured'] = 'O servidor de Airnotifier non está configurado, así que non se poden enviar notificacións automáticas.';
$string['notificationsserverconfiguration'] = 'Configuración do servidor de notificacións (Airnotifier)';
$string['pluginname'] = 'Móbil';
$string['privacy:appiddescription'] = 'Este é un identificador da aplicación que se está a usar.';
$string['privacy:enableddescription'] = 'Se este dispositivo está habilitado para o airnotifier.';
$string['privacy:metadata:date'] = 'A data na que se enviou a mensaxe.';
$string['privacy:metadata:enabled'] = 'Indica se o dispositivo airnotifier está activado.';
$string['privacy:metadata:externalpurpose'] = 'Esta información é enviada a un sitio externo para ser entregada finalmente ao dispositivo móbil do usuario.';
$string['privacy:metadata:fullmessage'] = 'A mensaxe completa';
$string['privacy:metadata:notification'] = 'Se esta mensaxe é unha notificación.';
$string['privacy:metadata:smallmessage'] = 'Unha sección da mensaxe';
$string['privacy:metadata:subject'] = 'A liña de asunto da mensaxe.';
$string['privacy:metadata:tableexplanation'] = 'A información do dispositivo de Airnotifier gárdase aquí.';
$string['privacy:metadata:userdeviceid'] = 'O ID que liga ao dispositivo móbil do usuario';
$string['privacy:metadata:userfromfullname'] = 'O nome completo do usuario que enviou a mensaxe';
$string['privacy:metadata:userfromid'] = 'O ID de usuario do autor da mensaxe.';
$string['privacy:metadata:userid'] = 'O ID do usuario que enviou a mensaxe.';
$string['privacy:metadata:username'] = 'O nome de usuario do usuario.';
$string['privacy:metadata:usersubsystem'] = 'Este complemento está conectado ao subsistema do usuario.';
$string['privacy:subcontext'] = 'Mensaxe de Airnotifier';
$string['requestaccesskey'] = 'Solicitar chave de acceso';
$string['sendnotificationnotenc'] = 'Enviar as notificacións sen cifrar';
$string['sendtest'] = 'Enviar unha notificación automática de proba aos meus dispositivos';
$string['sendtestconfirmation'] = 'Enviarase unha notificación automática de proba aos dispositivos cos que se conecta a este sitio. Asegúrese de que os dispositivos están conectados a Internet e de que a aplicación móbil non está aberta (as notificacións automáticas só se amosan cando se reciben en segundo plano).';
$string['serverconnectivityerror'] = 'Este sitio non se pode conectar ao servidor de notificacións {$a}';
$string['showhide'] = 'Activar/desactivar o dispositivo.';
$string['sitemustberegistered'] = 'Para usar a instancia pública de Airnotifier, o seu sitio ten que estar rexistrado. Tamén pode obter unha chave de acceso creando unha conta no <a href="https://apps.moodle.com">Portal de aplicacións de Moodle</a>.';
$string['unknowndevice'] = 'Dispositivo descoñecido';
$string['userdevices'] = 'Dispositivos dos usuarios';
$string['view_notification'] = 'Toque para ver';
