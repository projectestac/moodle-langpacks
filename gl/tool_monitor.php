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
 * Strings for component 'tool_monitor', language 'gl', version '4.5'.
 *
 * @package     tool_monitor
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addrule'] = 'Engadir unha regra nova';
$string['allevents'] = 'Todos os eventos';
$string['allmodules'] = 'Todas as instancias';
$string['area'] = 'Área';
$string['areatomonitor'] = 'Área que monitorizar';
$string['cachedef_eventsubscriptions'] = 'Garda a lista de subscricións a eventos de cada curso';
$string['contactadmin'] = 'Póñase en contacto co administrador para que a active.';
$string['core'] = 'Núcleo';
$string['coresubsystem'] = 'Subsistema ({$a})';
$string['currentsubscriptions'] = 'As súas subscricións actuais';
$string['defaultmessagetemplate'] = 'Nome da regra: {rulename}<br />Descrición: {description}<br />Nome do evento: {eventname}';
$string['deleterule'] = 'Eliminar a regra';
$string['deletesubscription'] = 'Eliminar a subscrición';
$string['description'] = 'Descrición:';
$string['disablefieldswarning'] = 'Algúns campos non se poden editar porque esta regra xa ten subscricións.';
$string['duplicaterule'] = 'Duplicar a regra';
$string['editrule'] = 'Editar a regra';
$string['enablehelp'] = 'Activar/desactivar a monitorización de eventos';
$string['enablehelp_help'] = 'Hai que activar a monitorización de eventos antes de poder crear regras e subscribirse a elas. Teña en conta que activar a monitorización de eventos pode afectar ao rendemento do sitio.';
$string['errorincorrectevent'] = 'Seleccione un evento relacionado co complemento seleccionado';
$string['event'] = 'Evento';
$string['eventnotfound'] = 'Non se atopou o evento';
$string['eventrulecreated'] = 'Regra creada';
$string['eventruledeleted'] = 'Regra eliminada';
$string['eventruleupdated'] = 'Regra actualizada';
$string['eventsubcreated'] = 'Subscrición creada';
$string['eventsubcriteriamet'] = 'Cumpríronse os criterios da subscrición';
$string['eventsubdeleted'] = 'Subscrición eliminada';
$string['freqdesc'] = '{$a->freq} veces en {$a->mins} minutos';
$string['frequency'] = 'Limiar de notificación';
$string['frequency_help'] = 'O número de eventos nun período de tempo determinado necesario para que se envíe unha mensaxe de notificación.';
$string['inminutes'] = 'en minutos';
$string['invalidmodule'] = 'Módulo non válido';
$string['manage'] = 'Xestionar';
$string['managerules'] = 'Regras de monitorización de eventos';
$string['manageruleslink'] = 'Pode xestionar as regras dende a páxina {$a}.';
$string['managesubscriptions'] = 'Monitorización de eventos';
$string['managesubscriptionslink'] = 'Pode subscribirse ás regras dende a páxina {$a}.';
$string['messageprovider:notification'] = 'Notificacións das subscricións ás regras';
$string['messagetemplate'] = 'Mensaxe de notificación';
$string['messagetemplate_help'] = 'Cando se chega ao limiar de notificación, envíase unha mensaxe de notificación aos subscritores. Pode incluír algúns ou todos os marcadores seguintes:

* Ligazón ao lugar do evento {link}
* Ligazón á área monitorizada {modulelink}
* Nome do módulo do curso {modulename}
* Nome da regra {rulename}
* Descrición {description}
* Evento {eventname}
* Nome completo do curso {coursefullname}
* Nome curto do curso {courseshortname}';
$string['messagetemplate_link'] = 'admin/tool/monitor/managerules';
$string['moduleinstance'] = 'Instancia';
$string['monitor:managerules'] = 'Xestionar as regras do monitor de eventos';
$string['monitor:managetool'] = 'Activar/desactivar a monitorización de eventos';
$string['monitor:subscribe'] = 'Subscribirse ás regras do monitor de eventos';
$string['monitordisabled'] = 'A monitorización de eventos está desactivada neste momento.';
$string['monitorenabled'] = 'A monitorización de eventos está activada neste momento.';
$string['norules'] = 'Non hai regras de monitorización de eventos';
$string['pluginname'] = 'Monitor de eventos';
$string['privacy:createdrules'] = 'Regras do monitor de eventos que creei';
$string['privacy:metadata:description'] = 'Descrición da regra';
$string['privacy:metadata:eventname'] = 'Nome completo do evento';
$string['privacy:metadata:frequency'] = 'Frecuencia das notificacións';
$string['privacy:metadata:historysummary'] = 'Garda o historial das notificacións enviadas';
$string['privacy:metadata:inactivedate'] = 'Período de tempo, en días, despois do que se eliminará por completo unha subscrición inactiva';
$string['privacy:metadata:lastnotificationsent'] = 'Cando se enviou a última notificación desta subscrición.';
$string['privacy:metadata:messagesummary'] = 'As notificacións envíanse ao sistema de mensaxería.';
$string['privacy:metadata:name'] = 'Nome da regra';
$string['privacy:metadata:plugin'] = 'Nome Frankenstyle do complemento';
$string['privacy:metadata:rulessummary'] = 'Garda as regras do monitor.';
$string['privacy:metadata:subscriptionssummary'] = 'Garda as subscricións dos usuarios ás distintas regras';
$string['privacy:metadata:template'] = 'Modelo da mensaxe';
$string['privacy:metadata:timecreatedrule'] = 'Cando se creou esta regra';
$string['privacy:metadata:timecreatedsub'] = 'Cando se creou esta subscrición';
$string['privacy:metadata:timemodifiedrule'] = 'Cando se modificou esta regra por última vez';
$string['privacy:metadata:timesent'] = 'Cando se enviou a mensaxe';
$string['privacy:metadata:timewindow'] = 'Xanela de tempo en segundos';
$string['privacy:metadata:userid'] = 'O ID do usuario que creou a regra.';
$string['privacy:metadata:useridhistory'] = 'O ID do usuario ao que se enviou esta notificación';
$string['privacy:metadata:useridsub'] = 'O ID do subscritor.';
$string['privacy:subscriptions'] = 'As miñas subscricións ao monitor de eventos';
$string['processevents'] = 'Procesar os eventos';
$string['ruleareyousure'] = 'Confirma que quere eliminar a regra «{$a}»?';
$string['ruleareyousureextra'] = 'Hai {$a} subscricións a esta regra que tamén se eliminarán.';
$string['rulecopysuccess'] = 'A regra duplicouse correctamente';
$string['ruledeletesuccess'] = 'A regra eliminouse correctamente';
$string['rulehelp'] = 'Detalles da regra';
$string['rulehelp_help'] = 'Esta regra detecta cando o evento «{$a->eventname}» de «{$a->eventcomponent}» se produciu {$a->frequency} veces en {$a->minutes} minutos.';
$string['rulename'] = 'Nome da regra';
$string['rulenopermission'] = 'Non ten permiso para subscribirse a ningún evento.';
$string['rulenopermissions'] = 'Non ten permisos para «{$a} unha regra»';
$string['rulescansubscribe'] = 'Regras ás que se pode subscribir';
$string['selectacourse'] = 'Seleccione un curso';
$string['selectcourse'] = 'Visite este informe no nivel do curso para obter unha lista dos módulos posíbeis';
$string['subareyousure'] = 'Confirma que quere eliminar a subscrición á regra «{$a}»?';
$string['subcreatesuccess'] = 'A subscrición creouse correctamente';
$string['subdeletesuccess'] = 'A subscrición eliminouse correctamente';
$string['subhelp'] = 'Detalles da subscrición';
$string['subhelp_help'] = 'Esta subscrición detecta cando o evento «{$a->eventname}» se produciu en «{$a->moduleinstance}» {$a->frequency} veces en {$a->minutes} minutos.';
$string['subscribeto'] = 'Subscribirse á regra «{$a}»';
$string['taskchecksubscriptions'] = 'Activar/desactivar as subscricións a regras non válidas';
$string['taskcleanevents'] = 'Limpar os eventos do monitor de eventos';
$string['unsubscribe'] = 'Cancelar a subscrición';
