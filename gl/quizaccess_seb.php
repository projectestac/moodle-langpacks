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
 * Strings for component 'quizaccess_seb', language 'gl', version '4.5'.
 *
 * @package     quizaccess_seb
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addtemplate'] = 'Engadir un novo modelo';
$string['allowedbrowserkeysdistinct'] = 'Todas as teclas deben ser diferentes.';
$string['allowedbrowserkeyssyntax'] = 'Unha chave debe ser unha cadea hex de 64 caracteres.';
$string['cachedef_config'] = 'Caché de configuración do SEB';
$string['cachedef_configkey'] = 'Caché de chaves de configuración do SEB';
$string['cachedef_quizsettings'] = 'Caché dos axustes de SEB das probas';
$string['cantdelete'] = 'Non se pode eliminar o modelo porque se usou nunha ou máis probas';
$string['cantedit'] = 'Non se pode editar o modelo porque se usou nunha ou máis probas';
$string['checkingaccess'] = 'Comprobando o acceso ao Navegador de exame seguro (Safe Exam Browser)…';
$string['clientrequiresseb'] = 'Esta proba está configurada para usar o Navegador de exame seguro coa configuración do cliente.';
$string['confirmtemplateremovalquestion'] = 'Confirma que quere retirar este modelo?';
$string['confirmtemplateremovaltitle'] = 'Confirma a retirada do modelo?';
$string['conflictingsettings'] = 'Non ten permiso para actualizar os axustes do Navegador de exame seguro existente.';
$string['content'] = 'Modelo';
$string['description'] = 'Descrición';
$string['disabledsettings'] = 'Axustes desactivados.';
$string['disabledsettings_help'] = 'Os axustes do Navegador de exame seguro non se poden cambiar se xa hai intentos na proba. Para cambiar un axuste, primeiro hai que eliminar todos os intentos da proba.';
$string['downloadsebconfig'] = 'Descargar o ficheiro de configuración SEB';
$string['duplicatetemplate'] = 'Xa existe un modelo co mesmo nome.';
$string['edittemplate'] = 'Editar o modelo';
$string['enabled'] = 'Activado';
$string['error:ws:nokeyprovided'] = 'Debe fornecerse polo menos unha chave de Navegador de exame seguro.';
$string['error:ws:quiznotexists'] = 'Non se atopou ningunha proba que coincida co ID do módulo do curso: {$a}';
$string['event:accessprevented'] = 'Impediuse o acceso á proba';
$string['event:templatecreated'] = 'Creouse o modelo do SEB';
$string['event:templatedeleted'] = 'Eliminouse o modelo do SEB';
$string['event:templatedisabled'] = 'Desactivouse o modelo do SEB';
$string['event:templateenabled'] = 'Activouse o modelo do SEB';
$string['event:templateupdated'] = 'Actualizouse o modelo do SEB';
$string['exitsebbutton'] = 'Saír do Navegador de exame seguro';
$string['filemanager_sebconfigfile'] = 'Enviar un ficheiro de configuración do Navegador de exame seguro';
$string['filemanager_sebconfigfile_help'] = 'Envíe o seu propio ficheiro de configuración do Navegador de exame seguro para esta proba.';
$string['filenotpresent'] = 'Envíe un ficheiro de configuración do SEB.';
$string['fileparsefailed'] = 'Non foi posíbel gardar o ficheiro enviado como ficheiro de configuración do SEB.';
$string['httplinkbutton'] = 'Descargar configuración';
$string['invalid_browser_key'] = 'Chave do navegador do SEB non válida';
$string['invalid_config_key'] = 'Chave de configuración do SEB non válida';
$string['invalidkeys'] = 'Non se puideron validar as chaves do Navegador de exame seguro. Comprobe que está a usar o Navegador de exame seguro co ficheiro de configuración correcto.';
$string['invalidtemplate'] = 'Modelo de configuración do SEB non válido';
$string['manage_templates'] = 'Modelos de Navegador de exame seguro';
$string['managetemplates'] = 'Xestionar modelos';
$string['missingrequiredsettings'] = 'Faltan algúns axustes  necesarios na configuración';
$string['name'] = 'Nome';
$string['newtemplate'] = 'Novo modelo';
$string['noconfigfilefound'] = 'Non foi posíbel atopar ningún ficheiro de configuración de SEB enviado para a proba co cmid: {$a}';
$string['noconfigfound'] = 'Non foi posíbel atopar ningunha configuración de SEB para a proba co cmid: {$a}';
$string['not_seb'] = 'Non se usa ningún Navegador de exame seguro.';
$string['notemplate'] = 'Sen modelo';
$string['passwordnotset'] = 'Os axustes actuais requiren que as probas que usan o Navegador de exame seguro teñan definido un contrasinal da proba.';
$string['pluginname'] = 'Regras de acceso ao Navegador de exame seguro';
$string['privacy:metadata:quizaccess_seb_quizsettings'] = 'Os axustes do Navegador de exame seguro dunha proba. Isto inclúe o ID do último usuario que creou ou modificou os axustes.';
$string['privacy:metadata:quizaccess_seb_quizsettings:quizid'] = 'O ID da proba á que corresponden os axustes.';
$string['privacy:metadata:quizaccess_seb_quizsettings:timecreated'] = 'Hora Unix na que se crearon os axustes.';
$string['privacy:metadata:quizaccess_seb_quizsettings:timemodified'] = 'Hora Unix que na que se modificaron por última vez os axustes.';
$string['privacy:metadata:quizaccess_seb_quizsettings:usermodified'] = 'ID do usuario que creou ou modificou os axustes por última vez.';
$string['privacy:metadata:quizaccess_seb_template'] = 'Axustes modelo do Navegador de exame seguro. Isto inclúe o ID do último usuario que creou ou modificou o modelo.';
$string['privacy:metadata:quizaccess_seb_template:timecreated'] = 'Hora Unix na que se creou o modelo.';
$string['privacy:metadata:quizaccess_seb_template:timemodified'] = 'Hora Unix que na que se modificou por última vez o modelo.';
$string['privacy:metadata:quizaccess_seb_template:usermodified'] = 'ID do usuario que creou ou modificou o modelo por última vez.';
$string['quizsettings'] = 'Configuración da proba';
$string['restoredfrom'] = '{$a->name} (restaurado mediante o cmid {$a->cmid})';
$string['seb'] = 'Navegador de exame seguro';
$string['seb:bypassseb'] = 'Omitir o requisito de ver a proba no Navegador de exame seguro.';
$string['seb:manage_filemanager_sebconfigfile'] = 'Cambiar o axuste de SEB da proba: Escoller o ficheiro de configuración de SEB';
$string['seb:manage_seb_activateurlfiltering'] = 'Cambiar o axuste de SEB da proba: Activar o filtrado de URL';
$string['seb:manage_seb_allowcapturecamera'] = 'Cambiar o axuste de SEB da proba: Permitir que o navegador acceda á cámara';
$string['seb:manage_seb_allowcapturemicrophone'] = 'Cambiar o axuste de SEB da proba: Permitir que o navegador acceda ao micrófono';
$string['seb:manage_seb_allowedbrowserexamkeys'] = 'Cambiar o axuste de SEB da proba: Chaves de exame do navegador permitidas';
$string['seb:manage_seb_allowreloadinexam'] = 'Cambiar o axuste de SEB da proba: Permitir a recarga';
$string['seb:manage_seb_allowspellchecking'] = 'Cambiar o axuste de SEB da proba: Activar a corrección ortográfica';
$string['seb:manage_seb_allowuserquitseb'] = 'Cambiar o axuste de SEB da proba: Permitir saír';
$string['seb:manage_seb_configuremanually'] = 'Cambiar o axuste de SEB da proba: Seleccionar a configuración manual';
$string['seb:manage_seb_enableaudiocontrol'] = 'Cambiar o axuste de SEB da proba: Activar o control do son';
$string['seb:manage_seb_expressionsallowed'] = 'Cambiar o axuste de SEB da proba: Permitir as expresións simples';
$string['seb:manage_seb_expressionsblocked'] = 'Cambiar o axuste de SEB da proba: Bloquear as expresións simples';
$string['seb:manage_seb_filterembeddedcontent'] = 'Cambiar o axuste de SEB da proba: Filtrar o contido incrustado';
$string['seb:manage_seb_linkquitseb'] = 'Cambiar o axuste de SEB da proba: Ligazón para saír';
$string['seb:manage_seb_muteonstartup'] = 'Cambiar o axuste de SEB da proba: Silenciar ao iniciar';
$string['seb:manage_seb_quitpassword'] = 'Cambiar o axuste de SEB da proba: Contrasinal para saír';
$string['seb:manage_seb_regexallowed'] = 'Cambiar o axuste de SEB da proba: Permitir as expresións regulares';
$string['seb:manage_seb_regexblocked'] = 'Cambiar o axuste de SEB da proba: Bloquear as expresións regulares';
$string['seb:manage_seb_requiresafeexambrowser'] = 'Cambiar o axuste de SEB da proba: Requirir o Navegador de exame seguro';
$string['seb:manage_seb_showkeyboardlayout'] = 'Cambiar o axuste de SEB da proba: Amosar a disposición do teclado';
$string['seb:manage_seb_showreloadbutton'] = 'Cambiar o axuste de SEB da proba: Amosar o botón de recarga';
$string['seb:manage_seb_showsebdownloadlink'] = 'Cambiar o axuste de SEB da proba: Amosar a ligazón de descarga';
$string['seb:manage_seb_showsebtaskbar'] = 'Cambiar o axuste de SEB da proba: Amosar a barra de tarefas';
$string['seb:manage_seb_showtime'] = 'Cambiar o axuste de SEB da proba: Amosar a hora';
$string['seb:manage_seb_showwificontrol'] = 'Cambiar o axuste de SEB da proba: Amosar o control da wifi';
$string['seb:manage_seb_templateid'] = 'Cambiar o axuste de SEB da proba: Escoller o modelo de SEB';
$string['seb:manage_seb_userconfirmquit'] = 'Cambiar o axuste de SEB da proba: Confirmar a saída';
$string['seb:manage_seb_usesebclientconfig'] = 'Cambiar o axuste de SEB da proba: Usar a configuración do cliente SEB';
$string['seb:managetemplates'] = 'Xestionar modelos de configuración do SEB';
$string['seb_activateurlfiltering'] = 'Activar o filtrado de URL';
$string['seb_activateurlfiltering_help'] = 'Se está activado, os URL filtraranse ao cargar páxinas web. O conxunto de filtros ten que definirse a continuación.';
$string['seb_allowcapturecamera'] = 'Permitir que o navegador acceda á cámara';
$string['seb_allowcapturecamera_help'] = 'Se se activa, pediráselles aos usuarios que permitan que SEB acceda á cámara antes de comezar a sesión do exame. En macOS 12/iOS 15 ou posterior, se se desactiva este axuste, as aplicacións web non poden acceder á cámara, é dicir, non será posíbel gravar vídeo mediante WebRTC.';
$string['seb_allowcapturemicrophone'] = 'Permitir que o navegador acceda ao micrófono';
$string['seb_allowcapturemicrophone_help'] = 'Se se activa, pediráselles aos usuarios que permitan que SEB acceda ao micrófono antes de comezar a sesión do exame. En macOS 12/iOS 15 ou posterior, se se desactiva este axuste, as aplicacións web non poden acceder ao micrófono, é dicir, non será posíbel gravar son mediante WebRTC.';
$string['seb_allowedbrowserexamkeys'] = 'Chaves de exame do navegador permitidas';
$string['seb_allowedbrowserexamkeys_help'] = 'Neste campo pode introducir as chaves de exame do navegador permitidas para as versións do Navegador de exame seguro que poden acceder a esta proba. Se non se introduce ningunha chave, non se verifican as chaves de exame do navegador.';
$string['seb_allowreloadinexam'] = 'Activar a recarga no exame';
$string['seb_allowreloadinexam_help'] = 'Se está activado, permítese a recarga de páxinas (botón de recarga na barra de tarefas do SEB, barra de ferramentas do navegador, menú esvarante lateral de iOS, atallo de teclado F5/cmd+R). Teña en conta que o almacenamento en caché fóra de liña pode rachar se un usuario tenta recargar unha páxina sen conexión á Internet.';
$string['seb_allowspellchecking'] = 'Activar a corrección ortográfica';
$string['seb_allowspellchecking_help'] = 'Se está activado, permítese a corrección ortográfica no navegador SEB.';
$string['seb_allowuserquitseb'] = 'Activar o abandono do SEB';
$string['seb_allowuserquitseb_help'] = 'Se está activado, os usuarios poden abandonar o SEB co botón «Saír» na barra de tarefas do SEB, premendo as teclas Ctrl-Q ou premendo o botón de peche da xanela principal do navegador.';
$string['seb_enableaudiocontrol'] = 'Activar os controis de son';
$string['seb_enableaudiocontrol_help'] = 'Se está activado, a icona de control de son amósase na barra de tarefas do SEB.';
$string['seb_expressionsallowed'] = 'Expresións permitidas';
$string['seb_expressionsallowed_help'] = 'Un campo de texto que contén as expresións de filtrado permitidas para os URL permitidos. É posíbel o uso do comodín «\\*». Exemplos para expresións: «exemplo.com» ou «exemplo.com/algo/\\*». «exemplo.com» coincide con «exemplo.com», «www.exemplo.com» e «www.correo.exemplo.com». «exemple.com/algo/\\*» coincide con todas as solicitudes a calquera subdominio de «exemplo.com» que teñan «algo» como primeiro segmento do camiño.';
$string['seb_expressionsblocked'] = 'Expresións bloqueadas';
$string['seb_expressionsblocked_help'] = 'Un campo de texto que contén as expresións de filtrado bloqueadas para os URL bloqueados. É posíbel o uso do comodín «\\*». Exemplos para expresións: «exemplo.com» ou «exemplo.com/algo/\\*». «exemplo.com» coincide con «exemplo.com», «www.exemplo.com» e «www.correo.exemplo.com». «exemple.com/algo/\\*» coincide con todas as solicitudes a calquera subdominio de «exemplo.com» que teñan «algo» como primeiro segmento do camiño.';
$string['seb_filterembeddedcontent'] = 'Filtrar tamén o contido incrustado';
$string['seb_filterembeddedcontent_help'] = 'Se está activado, os recursos incrustados tamén se filtrarán usando o conxunto de filtros.';
$string['seb_help'] = 'Configurar a proba para usar o Navegador de exame seguro';
$string['seb_linkquitseb'] = 'Amosar o botón Saír do Navegador de exame seguro, configurado con esta ligazón de saída';
$string['seb_linkquitseb_help'] = 'Neste campo pode introducir a ligazón para saír do SEB. Utilizarase nun botón «Saír do Navegador de exame seguro» na páxina que aparece despois da entrega do exame. Ao premer no botón ou na ligazón colocada onde queira poñela, é posíbel abandonar o SEB sen ter que introducir un contrasinal de saída. Se non se introduce ningunha ligazón, entón non aparece o botón «Saír do Navegador de exame seguro» e non hai ningunha ligazón definida para saír do SEB.';
$string['seb_managetemplates'] = 'Xestionar modelos  do Navegador de exame seguro';
$string['seb_muteonstartup'] = 'Silenciar ao iniciar';
$string['seb_muteonstartup_help'] = 'Se está activado, o son é inicialmente silenciado ao iniciar SEB.';
$string['seb_quitpassword'] = 'Contrasinal de saída';
$string['seb_quitpassword_help'] = 'Este contrasinal solicitase cando os usuarios tentan saír do SEB co botón «Saír», con Ctrl-Q ou o co botón de peche na xanela principal do navegador. Se non se define ningún contrasinal de saída, entón o SEB só indica «Confirma que quere abandonar o SEB?».';
$string['seb_regexallowed'] = 'Expresións regulares permitidas';
$string['seb_regexallowed_help'] = 'Un campo de texto que contén as expresións de filtrado do URL permitidos nun formato de expresión regular (Regex).';
$string['seb_regexblocked'] = 'Expresións regulares bloqueadas';
$string['seb_regexblocked_help'] = 'Un campo de texto que contén as expresións de filtrado do URL bloqueados nun formato de expresión regular (Regex).';
$string['seb_requiresafeexambrowser'] = 'Requirir o emprego de navegador seguro de exame';
$string['seb_requiresafeexambrowser_help'] = 'Se se activa, o alumnado só pode facer a proba co Navegador de exame seguro.
As opcións dispoñíbeis son:

* Non
<br/>Non se require o Navegador de exame seguro para facer a proba.
* Si – Usar un modelo existente
<br/>Pódese usar un modelo para a configuración do Navegador de exame seguro. Os modelos xestiónanse na administración do sitio. Os seus axustes manuais substitúen os do modelo.
* Si – Configurar manualmente
<br/>Non se usará ningún modelo para a configuración do Navegador de exame seguro. Pode configurar o Navegador de exame seguro manualmente.
* Si – Enviar a miña propia configuración
<br/>Pode enviar o seu propio ficheiro de configuración do Navegador de exame seguro. Desactivaranse todos os axustes manuais e o uso de modelos.
* Si – Usar a configuración do cliente SEB
<br/>Non hai ningunha configuración do Navegador de exame seguro no lado de Moodle. A proba pódese facer con calquera configuración do Navegador de exame seguro.';
$string['seb_showkeyboardlayout'] = 'Amosar a disposición do teclado';
$string['seb_showkeyboardlayout_help'] = 'Se está activado, a disposición actual do teclado amosase na barra de tarefas do SEB. Permite cambiar a outras disposicións de teclado, que teñan sido activadas no sistema operativo.';
$string['seb_showreloadbutton'] = 'Amosar o botón de recarga';
$string['seb_showreloadbutton_help'] = 'Se está activado, amosase un botón de recarga na barra de tarefas do SEB, o que permite recargar a páxina web actual.';
$string['seb_showsebdownloadlink'] = 'Amosar o botón de descarga do Navegador de exame seguro';
$string['seb_showsebdownloadlink_help'] = 'Se se activa, na páxina de inicio da proba amosarase un botón para descargar o Navegador de exame seguro.';
$string['seb_showsebtaskbar'] = 'Amosar a barra de tarefas do SEB';
$string['seb_showsebtaskbar_help'] = 'Se está activado, aparecerá unha barra de tarefas na parte inferior da xanela do navegador SEB. A barra de tarefas é necesaria para amosar elementos como o control da wifi, o botón de recarga, a hora e a disposición do teclado.';
$string['seb_showtime'] = 'Amosar a hora';
$string['seb_showtime_help'] = 'Se está activado, amosarase a hora actual na barra de tarefas do SEB.';
$string['seb_showwificontrol'] = 'Amosar o control sa wifi';
$string['seb_showwificontrol_help'] = 'Se está activado, aparece un botón de control da wifi na barra de tarefas do SEB. O botón permite aos usuarios volver conectarse a redes wifi que se teña conectado anteriormente.';
$string['seb_templateid'] = 'Modelo de configuración do Navegador de exame seguro';
$string['seb_templateid_help'] = 'Os axustes do modelo de configuración seleccionado usaranse para configurar o Navegador de exame seguro mentres se fai a proba. Pode substituír os axustes do modelo cos seus axustes manuais.';
$string['seb_use_client'] = 'Si – Usar a configuración do cliente SEB';
$string['seb_use_manually'] = 'Si – Configurar manualmente';
$string['seb_use_template'] = 'Si – Usar un modelo existente';
$string['seb_use_upload'] = 'Si – Enviar a miña propia configuración';
$string['seb_userconfirmquit'] = 'Pedir ao usuario que confirme a saída';
$string['seb_userconfirmquit_help'] = 'Se está activado, os usuarios teñen que confirmar a saída do SEB cando se detecta unha ligazón de saída.';
$string['sebdownloadbutton'] = 'Descargar o Navegador de exame seguro';
$string['sebkeysvalidationfailed'] = 'Produciuse un erro ao validar as chaves do SEB';
$string['seblinkbutton'] = 'Iniciar un Navegador de exame seguro';
$string['sebrequired'] = 'Esta proba foi configurada para que só poida tentar resolvela empregando un navegador seguro de exame.';
$string['setting:autoreconfigureseb'] = 'Configurar o SEB automaticamente';
$string['setting:autoreconfigureseb_desc'] = 'Se se activa, os usuarios que vaian á proba co Navegador de exame seguro terán que reconfigurar automaticamente o seu Navegador de exame seguro.';
$string['setting:displayblocksbeforestart'] = 'Amosar os bloques antes de comezar a proba';
$string['setting:displayblocksbeforestart_desc'] = 'Se se activa, os bloques amosaranse antes de que un usuario faga un intento da proba.';
$string['setting:displayblockswhenfinished'] = 'Amosar os bloques despois de rematar a proba';
$string['setting:displayblockswhenfinished_desc'] = 'Se se activa, os bloques amosaranse despois de que un usuario remate o seu intento da proba.';
$string['setting:downloadlink'] = 'Ligazón de descarga do Navegador de exame seguro';
$string['setting:downloadlink_desc'] = 'URL para descargar a aplicación Navegador de exame seguro';
$string['setting:quizpasswordrequired'] = 'Requírese un contrasinal da proba';
$string['setting:quizpasswordrequired_desc'] = 'Se se activa, todas as probas que requiren o Navegador de exame seguro teñen que ter definido un contrasinal da proba.';
$string['setting:showhttplink'] = 'Amosar a ligazón http://';
$string['setting:showseblink'] = 'Amosar a ligazón seb://';
$string['setting:showseblinks'] = 'Amosar as ligazóns de configuración do Navegador de exame seguro';
$string['setting:showseblinks_desc'] = 'Indica se se amosan ligazóns para que o usuario acceda ao ficheiro de configuración do Navegador de exame seguro cando se impide o acceso á proba. Teña en conta que as ligazóns seb:// poden non funcionar en todos os navegadores.';
$string['setting:supportedversions'] = 'Teña en conta que as seguintes versións mínimas do cliente Navegador de exame seguro (Safe Exam Browser) están obrigadas a usar a característica de chave de configuración: macOS - 2.1.5pre2, Windows - 3.0, iOS - 2.1.14.';
$string['settingsfrozen'] = 'Como xa hai polo menos un intento da proba, a configuración do Navegador de exame seguro xa non se pode actualizar.';
$string['unknown_reason'] = 'Motivo descoñecido';
$string['used'] = 'En uso';
