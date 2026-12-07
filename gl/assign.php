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
 * Strings for component 'assign', language 'gl', version '4.5'.
 *
 * @package     assign
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['activityattachments'] = 'Anexos da actividade de tarefa';
$string['activitydate:submissionsdue'] = 'Vence:';
$string['activitydate:submissionsopen'] = 'Ábrese:';
$string['activitydate:submissionsopened'] = 'Abriuse:';
$string['activityeditor'] = 'Instrucións da actividade';
$string['activityeditor_help'] = 'As accións que quere que o alumno complete nesta tarefa. Isto só se amosa na páxina de entrega, onde o alumno edita e entrega a súa tarefa.';
$string['activityoverview'] = 'Ten tarefas que requiren a súa atención';
$string['addattempt'] = 'Permitir outro intento';
$string['addnewattempt'] = 'Engadir un novo intento';
$string['addnewattempt_help'] = 'Isto creará unha nova entrega baleira para que poida traballar nela.';
$string['addnewattemptfromprevious'] = 'Engadir un novo intento baseado nunha entrega anterior';
$string['addnewattemptfromprevious_help'] = 'Isto copiará o contido da súa entrega anterior nunha nova entrega para que poida traballar nela.';
$string['addnewgroupoverride'] = 'Engadir excepción de grupo';
$string['addnewuseroverride'] = 'Engadir excepción de usuario';
$string['addsubmission'] = 'Engadir entrega';
$string['addsubmission_help'] = 'Vostede aínda non fixo ningunha entrega.';
$string['allocatedmarker'] = 'Corrector asignado';
$string['allocatedmarker_help'] = 'Corrector asignado a esta entrega.';
$string['allowsubmissions'] = 'Permitir que o usuario continúe facendo entregas nesta tarefa.';
$string['allowsubmissionsfromdate'] = 'Permitir entregas dende';
$string['allowsubmissionsfromdate_help'] = 'Se está activado, o alumnado non poderá facer entregas antes desta data. Se está desactivado, o alumnado poderá comezar a facer entregas de inmediato.';
$string['allowsubmissionsshort'] = 'Permitir cambios na entrega';
$string['alwaysshowdescription'] = 'Amosar sempre a descrición';
$string['alwaysshowdescription_help'] = 'Se está desactivado, a descrición da tarefa de enriba só será visíbel para o alumnado a partir da data «Permitir entregas dende».';
$string['applytoteam'] = 'Aplicar cualificacións e comentarios a todo o grupo';
$string['assign:addinstance'] = 'Engadir unha nova tarefa';
$string['assign:editothersubmission'] = 'Editar a entrega doutro alumno';
$string['assign:exportownsubmission'] = 'Exportar a propia entrega';
$string['assign:grade'] = 'Cualificar a tarefa';
$string['assign:grantextension'] = 'Conceder prórrogas';
$string['assign:manageallocations'] = 'Xestionar os correctores asignados ás entregas';
$string['assign:managegrades'] = 'Revisar e publicar as cualificacións';
$string['assign:manageoverrides'] = 'Xestionar as excepcións da tarefa';
$string['assign:receivegradernotifications'] = 'Recibir as notificacións de entregas para cualificadores';
$string['assign:releasegrades'] = 'Publicar as cualificacións';
$string['assign:revealidentities'] = 'Revelar a identidade do alumnado';
$string['assign:reviewgrades'] = 'Revisar as cualificacións';
$string['assign:showhiddengrader'] = 'Ver a identidade dun cualificador agochado';
$string['assign:submit'] = 'Entregar a tarefa';
$string['assign:view'] = 'Ver a tarefa';
$string['assign:viewblinddetails'] = 'Ver a identidade do alumnado cando as entregas anónimas están activadas';
$string['assign:viewgrades'] = 'Ver as cualificacións';
$string['assign:viewownsubmissionsummary'] = 'Ver o resumo da propia entrega';
$string['assignfeedback'] = 'Complemento de comentarios';
$string['assignfeedbackpluginname'] = 'Complemento de comentarios';
$string['assignmentduedigesthtml'] = '<p>Ola, {$a->firstname}:</p>
<p>As seguintes tarefas vencen o <strong>{$a->duedate}</strong>.</p>
{$a->digest}';
$string['assignmentduedigestitem'] = '<strong>{$a->assignmentname}</strong> no curso {$a->coursename}<br/>
<strong>Vence: {$a->duetime}</strong><br/>
<a href="{$a->url}" aria-label="Ir a {$a->assignmentname}">Ir á actividade</a>';
$string['assignmentduedigestsubject'] = 'Ten tarefas que vencen dentro de 7 días';
$string['assignmentduesoonhtml'] = '<p>Ola, {$a->firstname}:</p>
<p>A tarefa <strong>{$a->assignmentname}</strong> do curso {$a->coursename} vence en breve.</p>
<p><strong>Vence: {$a->duedate}</strong></p>
<p><a href="{$a->url}">Ir á actividade</a></p>';
$string['assignmentduesoonsubject'] = 'Vence o {$a->duedate}: {$a->assignmentname}';
$string['assignmentisdue'] = 'A tarefa venceu';
$string['assignmentmail'] = '{$a->grader} publicou comentarios sobre a súa
entrega da tarefa «{$a->assignment}»

Pode velos xunto á súa entrega da tarefa:

    {$a->url}';
$string['assignmentmailhtml'] = 'O cualificador {$a->grader} fixo algúns comentarios
na entrega da súa tarefa «<i>{$a->assignment}</i>»<br /><br />
Pode velos anexos á entrega <a href="{$a->url}">da tarefa</a>.';
$string['assignmentmailsmall'] = '{$a->grader} publicou comentarios sobre a súa
entrega da tarefa «{$a->assignment}». Pode velos xunto á súa entrega';
$string['assignmentname'] = 'Nome da tarefa';
$string['assignmentoverduehtml'] = '<p>Ola, {$a->firstname}:</p>
<p><strong>{$a->assignmentname}</strong> do curso {$a->coursename} vencía o <strong>{$a->duedate}</strong>.</p>
<p>É posíbel que aínda poida entregar a súa tarefa{$a->cutoffsnippet}, mais a entrega marcarase como atrasada.</p>
<p><a href="{$a->url}">Ir á actividade</a></p>';
$string['assignmentoverduehtmlcutoffsnippet'] = '<strong>ata o {$a->cutoffdate}</strong>';
$string['assignmentoverduesubject'] = 'Atrasada: {$a->assignmentname}';
$string['assignmentplugins'] = 'Complementos de tarefa';
$string['assignmentsperpage'] = 'Tarefas por páxina';
$string['assignsubmission'] = 'Complemento de entrega';
$string['assignsubmissionpluginname'] = 'Complemento de entrega';
$string['assigntimeleft'] = 'Tempo restante';
$string['attemptheading'] = 'Intento {$a->attemptnumber}: {$a->submissionsummary}';
$string['attempthistory'] = 'Intentos anteriores';
$string['attemptnumber'] = 'Número do intento';
$string['attemptreopenmethod'] = 'Conceder intentos';
$string['attemptreopenmethod_automatic'] = 'Automaticamente';
$string['attemptreopenmethod_automatic_help'] = 'Despois de cada intento, concédese automaticamente o seguinte despois da cualificación.';
$string['attemptreopenmethod_help'] = 'Este axuste controla como se lle conceden intentos ao alumnado nesta tarefa. En cada intento gárdanse a cualificación e os comentarios, que poden ver o profesorado e o alumno. As opcións son:

* Manualmente: despois de cada intento, pode conceder o seguinte dende a páxina Entregas ou a páxina do cualificador.
* Automaticamente: despois de cada intento, concédese automaticamente o seguinte despois da cualificación.
* Automaticamente ata aprobar: despois de cada intento, concederase automaticamente o seguinte despois da cualificación, ata que o alumno acade a cualificación para aprobar.';
$string['attemptreopenmethod_manual'] = 'Manualmente';
$string['attemptreopenmethod_manual_help'] = 'Despois de cada intento, pode conceder o seguinte dende a páxina Entregas ou a páxina do cualificador.';
$string['attemptreopenmethod_none'] = 'Nunca';
$string['attemptreopenmethod_untilpass'] = 'Automaticamente ata aprobar';
$string['attemptreopenmethod_untilpass_help'] = 'Despois de cada intento, concederase automaticamente o seguinte despois da cualificación, ata que o alumno acade a cualificación para aprobar.';
$string['attemptsettings'] = 'Axustes dos intentos';
$string['availability'] = 'Dispoñibilidade';
$string['back'] = 'Volver';
$string['backtoassignment'] = 'Volver á tarefa';
$string['batchoperationaddattempt'] = 'Conceder un intento';
$string['batchoperationconfirmaddattempt'] = 'Permitir outro intento para as entregas seleccionadas?';
$string['batchoperationconfirmdownloadselected'] = 'Descargar as entregas seleccionadas?';
$string['batchoperationconfirmgrantextension'] = 'Conceder unha prórroga para todas as entregas seleccionadas?';
$string['batchoperationconfirmlock'] = 'Bloquear todas as entregas seleccionadas?';
$string['batchoperationconfirmremovesubmission'] = 'Retirar as entregas seleccionadas?';
$string['batchoperationconfirmreverttodraft'] = 'Reverter as entregas seleccionadas a borrador?';
$string['batchoperationconfirmsetmarkingallocation'] = 'Estabelecer a asignación de correctores para todas as entregas seleccionadas?';
$string['batchoperationconfirmsetmarkingworkflowstate'] = 'Estabelecer o estado do fluxo de traballo de corrección para todas as entregas seleccionadas?';
$string['batchoperationconfirmunlock'] = 'Desbloquear todas as entregas seleccionadas?';
$string['batchoperationdownloadselected'] = 'Descargar';
$string['batchoperationgrantextension'] = 'Prorrogar';
$string['batchoperationlock'] = 'Bloquear';
$string['batchoperationremovesubmission'] = 'Eliminar';
$string['batchoperationreverttodraft'] = 'Reverter a borrador';
$string['batchoperationsdescription'] = 'Cos seleccionados...';
$string['batchoperationsetmarkingallocation'] = 'Asignar corrector';
$string['batchoperationsetmarkingworkflowstate'] = 'Cambiar o estado da corrección';
$string['batchoperationunlock'] = 'Desbloquear';
$string['batchsetallocatedmarker'] = 'Estabelecer o corrector asignado para {$a} usuario(s) seleccionado(s).';
$string['batchsetmarkingworkflowstateforusers'] = 'Estabelecer o estado do fluxo de traballo de corrección para {$a} usuario(s) seleccionado(s).';
$string['beginassignment'] = 'Comezar a tarefa';
$string['blindmarking'] = 'Entregas anónimas';
$string['blindmarking_help'] = 'As entregas anónimas agochan aos correctores a identidade do alumnado. Os axustes de entrega anónima bloquearanse unha vez que se faga unha entrega ou unha cualificación nesta tarefa.';
$string['blindmarkingenabledwarning'] = 'As entregas anónimas están activadas para esta actividade.';
$string['blindmarkingnogradewarning'] = 'As entregas anónimas están activadas para esta actividade. As cualificacións non se engadirán ao libro de cualificacións ata que se revele a identidade do alumnado a través do menú «Accións».';
$string['bulkactionsselection'] = 'Selección para accións masivas';
$string['cachedef_overrides'] = 'Información sobre as excepcións de usuario e de grupo';
$string['calendardue'] = '{$a} vence';
$string['calendarextension'] = '{$a} vence (prórroga)';
$string['calendargradingdue'] = '{$a} debe cualificarse';
$string['caneditsubmission'] = 'Pode editar a súa entrega e entregala despois de que remate o límite de tempo, mais marcarase como atrasada.';
$string['changefilters'] = 'Cambiar os filtros';
$string['changeuser'] = 'Cambiar o usuario';
$string['choosegradingaction'] = 'Acción de cualificación';
$string['choosemarker'] = 'Escolla...';
$string['chooseoperation'] = 'Escoller operación';
$string['clickexpandreviewpanel'] = 'Prema para expandir o panel de revisión';
$string['collapsegradepanel'] = 'Contraer o panel de cualificación';
$string['collapsereviewpanel'] = 'Contraer o panel de revisión';
$string['comment'] = 'Comentario';
$string['completiondetail:submit'] = 'Facer unha entrega';
$string['completionsubmit'] = 'Facer unha entrega';
$string['configshowrecentsubmissions'] = 'Calquera pode ver as notificacións das entregas nos informes de actividade recente.';
$string['confirmbatchgradingoperation'] = 'Confirma que quere {$a->operation} para {$a->count} alumnos?';
$string['confirmstart'] = 'Ten {$a} para completar esta tarefa. Cando comece, o temporizador iniciará a conta atrás e non se poderá deter.';
$string['confirmsubmission'] = 'Confirma que quere entregar o seu traballo para cualificación? Non poderá facerlle máis cambios.';
$string['confirmsubmissionheading'] = 'Confirmar entrega';
$string['conversionexception'] = 'Non foi posíbel converter a tarefa. A excepción foi: {$a}.';
$string['couldnotconvertgrade'] = 'Non foi posíbel converter a cualificación da tarefa do usuario {$a}.';
$string['couldnotconvertsubmission'] = 'Non foi posíbel converter a entrega da tarefa do usuario {$a}.';
$string['couldnotcreatecoursemodule'] = 'Non foi posíbel crear o módulo do curso.';
$string['couldnotcreatenewassignmentinstance'] = 'Non foi posíbel crear unha nova instancia da tarefa.';
$string['couldnotfindassignmenttoupgrade'] = 'Non foi posíbel atopar a instancia de tarefa antiga para anovar.';
$string['crontask'] = 'Procesamento en segundo plano para o módulo de tarefa';
$string['currentassigngrade'] = 'Cualificación actual na tarefa';
$string['currentattempt'] = 'Este é o intento {$a}.';
$string['currentattemptof'] = 'Este é o intento {$a->attemptnumber} ( {$a->maxattempts} intentos permitidos ).';
$string['currentgrade'] = 'Cualificación actual no libro de cualificacións';
$string['cutoffdate'] = 'Data límite';
$string['cutoffdate_help'] = 'Se se estabelece, non se aceptarán entregas despois desta data sen unha prórroga. Se non se estabelece, as entregas aceptaranse sempre.';
$string['cutoffdatecolon'] = 'Data límite: {$a}';
$string['cutoffdatefromdatevalidation'] = 'A data límite non pode ser anterior á data «Permitir entregas dende».';
$string['cutoffdatevalidation'] = 'A data límite non pode ser anterior á data de vencemento.';
$string['defaultgradescale'] = 'Escala de cualificación';
$string['defaultgradescale_help'] = 'A escala de cualificación predeterminada para as novas tarefas. Só están dispoñíbeis as escalas estándar.';
$string['defaultgradetype'] = 'Tipo de cualificación';
$string['defaultgradetype_help'] = 'O tipo de cualificación predeterminado para as novas tarefas.';
$string['defaultlayout'] = 'Restaurar o deseño predeterminado';
$string['defaultsettings'] = 'Axustes predeterminados da tarefa';
$string['defaultsettings_help'] = 'Estes axustes definen os valores predeterminados para todas as novas tarefas.';
$string['defaultteam'] = 'Grupo predeterminado';
$string['deleteallsubmissions'] = 'Todas as entregas';
$string['description'] = 'Descrición';
$string['disabled'] = 'Desactivado';
$string['downloadall'] = 'Descargar todas as entregas';
$string['downloadasfolders'] = 'Descargar as entregas en cartafoles';
$string['downloadasfolders_help'] = 'As entregas das tarefas pódense descargar en cartafoles. Cada entrega colócase entón nun cartafol separado, mantendo a estrutura de cartafoles dos subcartafoles, e os ficheiros non se renomean.';
$string['downloadselectedsubmissions'] = 'Descargar as entregas seleccionadas';
$string['duedate'] = 'Data de vencemento';
$string['duedate_help'] = 'É a data na que vence a tarefa. As entregas seguirán permitíndose despois desta data, mais as tarefas entregadas despois desta data marcaranse como atrasadas. Estabeleza unha data límite da tarefa para impedir entregas despois dunha data determinada.';
$string['duedateaftersubmissionvalidation'] = 'A data de vencemento debe ser posterior á data «Permitir entregas dende».';
$string['duedatecolon'] = 'Data de vencemento: {$a}';
$string['duedatereached'] = 'A data de vencemento desta tarefa xa pasou';
$string['duedatevalidation'] = 'A data de vencemento non pode ser anterior á data «Permitir entregas dende».';
$string['duplicateoverride'] = 'Duplicar a excepción';
$string['editaction'] = 'Accións...';
$string['editattemptfeedback'] = 'Editar a cualificación e os comentarios para o intento número {$a}.';
$string['editingpreviousfeedbackwarning'] = 'Está editando os comentarios para un intento anterior. Este é o intento {$a->attemptnumber} de {$a->totalattempts}.';
$string['editingstatus'] = 'Editando o estado';
$string['editonline'] = 'Editar en liña';
$string['editoverride'] = 'Editar a excepción';
$string['editsubmission'] = 'Editar a entrega';
$string['editsubmission_help'] = 'Aínda pode facer cambios na súa entrega.';
$string['editsubmissionother'] = 'Editar a entrega de {$a}';
$string['enabled'] = 'Activado';
$string['enabletimelimit'] = 'Activar as tarefas cronometradas';
$string['enabletimelimit_help'] = 'Se está activado, pode estabelecer un límite de tempo na páxina de axustes da tarefa.';
$string['errorgradechangessaveddetail'] = 'Non se gardaron os cambios na cualificación e nos comentarios.';
$string['errornosubmissions'] = 'Non hai entregas que descargar';
$string['errorquickgradingvsadvancedgrading'] = 'As cualificacións non se gardaron porque esta tarefa usa actualmente a cualificación avanzada';
$string['errorrecordmodified'] = 'As cualificacións non se gardaron porque alguén modificou un ou máis rexistros despois de que vostede cargase a páxina.';
$string['eventallsubmissionsdownloaded'] = 'Estanse descargando todas as entregas.';
$string['eventassessablesubmitted'] = 'Fíxose unha entrega.';
$string['eventbatchsetmarkerallocationviewed'] = 'Consultouse a asignación de correctores por lotes';
$string['eventbatchsetworkflowstateviewed'] = 'Consultouse o estabelecemento por lotes do estado do fluxo de traballo.';
$string['eventextensiongranted'] = 'Concedeuse unha prórroga.';
$string['eventfeedbackupdated'] = 'Comentarios actualizados';
$string['eventfeedbackviewed'] = 'Comentarios consultados';
$string['eventgradingformviewed'] = 'Consultouse o formulario de cualificación';
$string['eventgradingtableviewed'] = 'Consultouse a táboa de cualificación';
$string['eventidentitiesrevealed'] = 'Reveláronse as identidades.';
$string['eventmarkerupdated'] = 'Actualizouse o corrector asignado.';
$string['eventoverridecreated'] = 'Creouse a excepción da tarefa';
$string['eventoverridedeleted'] = 'Eliminouse a excepción da tarefa';
$string['eventoverrideupdated'] = 'Actualizouse a excepción da tarefa';
$string['eventremovesubmissionformviewed'] = 'Consultouse a confirmación de retirar a entrega.';
$string['eventrevealidentitiesconfirmationpageviewed'] = 'Consultouse a páxina de confirmación de revelar as identidades.';
$string['eventstatementaccepted'] = 'O usuario aceptou a declaración da entrega.';
$string['eventsubmissionconfirmationformviewed'] = 'Consultouse o formulario de confirmación da entrega.';
$string['eventsubmissioncreated'] = 'Entrega creada.';
$string['eventsubmissionduplicated'] = 'O usuario duplicou a súa entrega.';
$string['eventsubmissionformviewed'] = 'Consultouse o formulario da entrega.';
$string['eventsubmissiongraded'] = 'A entrega foi cualificada.';
$string['eventsubmissionlocked'] = 'As entregas foron bloqueadas para un usuario.';
$string['eventsubmissionremoved'] = 'Entrega retirada.';
$string['eventsubmissionstatusupdated'] = 'Actualizouse o estado da entrega.';
$string['eventsubmissionstatusviewed'] = 'Consultouse o estado da entrega.';
$string['eventsubmissionunlocked'] = 'As entregas foron desbloqueadas para un usuario.';
$string['eventsubmissionupdated'] = 'Entrega actualizada.';
$string['eventsubmissionviewed'] = 'Consultouse a entrega.';
$string['eventworkflowstateupdated'] = 'Actualizouse o estado do fluxo de traballo.';
$string['expandreviewpanel'] = 'Expandir o panel de revisión';
$string['extensionduedate'] = 'Data de vencemento da prórroga';
$string['extensionduedatecurrent'] = 'Data de vencemento da prórroga actual';
$string['extensionduedatenone'] = 'Ningunha';
$string['extensionduedaterange'] = 'Varias entre {$a->earliest} e {$a->latest}';
$string['extensionduedatewithout'] = 'Usuarios sen prórroga actual: {$a}';
$string['extensionnotafterduedate'] = 'A data da prórroga debe ser posterior á data de vencemento';
$string['extensionnotafterfromdate'] = 'A data da prórroga debe ser posterior á data «Permitir entregas dende»';
$string['feedback'] = 'Comentarios';
$string['feedbackavailableanonhtml'] = 'Ten un novo comentario sobre a súa
entrega de tarefas para «<i>{$a->assignment}</i>»<br /><br />
Pode velo anexado a súa <a href="{$a->url}">entrega de tarefas</a>.';
$string['feedbackavailableanonsmall'] = 'Novos comentarios na tarefa {$a->assignment}';
$string['feedbackavailableanontext'] = 'Ten novos comentarios na súa
entrega da tarefa «{$a->assignment}»

Pode velos xunto á súa entrega da tarefa:

    {$a->url}';
$string['feedbackavailablehtml'] = 'O usuario {$a->username} fixo algúns comentarios
na entrega da súa tarefa «<i>{$a->assignment}</i>»<br /><br />
Pode velos anexos a entrega <a href="{$a->url}">da tarefa</a>.';
$string['feedbackavailablesmall'] = '{$a->username} deixou comentarios na tarefa {$a->assignment}';
$string['feedbackavailabletext'] = '{$a->username} publicou comentarios sobre a súa
entrega da tarefa «{$a->assignment}»

Pode velos xunto á súa entrega da tarefa:

    {$a->url}';
$string['feedbackplugin'] = 'Complemento de comentarios';
$string['feedbackpluginforgradebook'] = 'Complemento de comentarios que enviará os comentarios ao libro de cualificacións';
$string['feedbackpluginforgradebook_help'] = 'Só un complemento de comentarios da tarefa pode enviar os comentarios ao libro de cualificacións.';
$string['feedbackplugins'] = 'Complementos de comentarios';
$string['feedbacksettings'] = 'Axustes dos comentarios';
$string['feedbacktypes'] = 'Tipos de comentarios';
$string['filesubmissions'] = 'Entregas de ficheiros';
$string['filter'] = 'Filtro';
$string['filterall'] = 'Todas';
$string['filterdraft'] = 'Borrador';
$string['filtergrantedextension'] = 'Prórroga concedida';
$string['filternone'] = 'Sen filtro';
$string['filternotsubmitted'] = 'Non entregada';
$string['filterrequiregrading'] = 'Require cualificación';
$string['filtersubmitted'] = 'Entregada';
$string['fixrescalednullgrades'] = 'Esta tarefa contén algunhas cualificacións trabucadas. Pode <a href="{$a->link}">corrixir automaticamente estas notas</a>. Isto pode afectar os totais do curso.';
$string['fixrescalednullgradesconfirm'] = 'Confirma que quere arranxar cualificacións trabucadas? Eliminaranse todas as notas afectadas. Isto pode afectar os totais do curso.';
$string['fixrescalednullgradesdone'] = 'Cualificacións corrixidas.';
$string['gradeabovemaximum'] = 'A cualificación debe ser menor ou igual que {$a}.';
$string['gradeactions'] = 'Accións de cualificación';
$string['gradebelowzero'] = 'A cualificación debe ser maior ou igual que cero.';
$string['gradebreakdown'] = 'Desagregación da cualificación';
$string['gradecanbechanged'] = 'A cualificación pode cambiarse';
$string['gradechangessaveddetail'] = 'Gardáronse os cambios na cualificación e nos comentarios';
$string['graded'] = 'Cualificado';
$string['gradedby'] = 'Cualificado por';
$string['gradedfollowupsubmit'] = 'Cualificada - entregada de novo';
$string['gradedon'] = 'Cualificado o';
$string['gradeitem:submissions'] = 'Entregas';
$string['gradelocked'] = 'Esta cualificación está bloqueada ou anulada no libro de cualificacións.';
$string['gradeoutof'] = 'Cualificación sobre {$a}';
$string['gradeoutofhelp'] = 'Cualificación';
$string['gradeoutofhelp_help'] = 'Escriba aquí a cualificación da entrega do alumno. Pode incluír decimais.';
$string['gradersubmissionupdatedhtml'] = 'O usuario {$a->username} actualizou a entrega de tarefa
para <i>«{$a->assignment}»  en {$a->timeupdated}</i><br /><br />
Está <a href="{$a->url}">dispoñíbel no sitio web</a>.';
$string['gradersubmissionupdatedsmall'] = '{$a->username} actualizou a súa entrega da tarefa {$a->assignment}.';
$string['gradersubmissionupdatedtext'] = '{$a->username} actualizou a súa entrega da tarefa
«{$a->assignment}» o {$a->timeupdated}

Está dispoñíbel aquí:

    {$a->url}';
$string['gradestudent'] = 'Cualificar o alumno: (id={$a->id}, nome completo={$a->fullname}).';
$string['gradeuser'] = 'Cualificar {$a}';
$string['grading'] = 'Cualificación';
$string['gradingchangessaved'] = 'Gardáronse os cambios das cualificacións';
$string['gradingduedate'] = 'Lembrarme cualificar antes do';
$string['gradingduedate_help'] = 'A data prevista na que se debería completar a corrección das entregas. Esta data úsase para dar prioridade ás notificacións do Taboleiro para o profesorado.';
$string['gradingdueduedatevalidation'] = 'A data «Lembrarme cualificar antes do» non pode ser anterior á data de vencemento.';
$string['gradingduefromdatevalidation'] = 'A data «Lembrarme cualificar antes do» non pode ser anterior á data «Permitir entregas dende».';
$string['gradingmethodpreview'] = 'Criterios de cualificación';
$string['gradingoptions'] = 'Opcións';
$string['gradingstatus'] = 'Estado das cualificacións';
$string['gradingstudent'] = 'Cualificando o alumno';
$string['gradingsummary'] = 'Resumo das cualificacións';
$string['grantextension'] = 'Conceder unha prórroga';
$string['grantextensionforusers'] = 'Conceder unha prórroga a {$a} alumnos';
$string['groupoverrides'] = 'Excepcións de grupo';
$string['groupoverridesdeleted'] = 'Elimináronse as excepcións de grupo';
$string['groupsnone'] = 'Non hai grupos aos que vostede poida acceder';
$string['groupsubmissionsettings'] = 'Axustes das entregas en grupo';
$string['hiddenuser'] = 'Participante';
$string['hidegrader'] = 'Agochar ao alumnado a identidade do cualificador';
$string['hidegrader_help'] = 'Se está activado, non se amosa a identidade de ningún usuario que cualifique unha entrega da tarefa, polo que o alumnado non pode ver quen corrixiu o seu traballo.

Teña en conta que este axuste non afecta á caixa de comentarios da páxina de cualificación.';
$string['hideshow'] = 'Agochar/Amosar';
$string['inactiveoverridehelp'] = '* Esta excepción está inactiva porque o acceso do usuario á actividade está restrinxido. Isto pode deberse ás asignacións de grupos ou roles, a outras restricións de acceso ou a que a actividade estea agochada.';
$string['includesuspendedparticipants'] = 'Incluír os participantes suspendidos';
$string['indicator:cognitivedepth'] = 'Tarefa cognitiva';
$string['indicator:cognitivedepth_help'] = 'Este indicador baséase na profundidade cognitiva acadada polo alumno nunha actividade Tarefa.';
$string['indicator:cognitivedepthdef'] = 'Tarefa cognitiva';
$string['indicator:cognitivedepthdef_help'] = 'O participante acadou esta porcentaxe do compromiso cognitivo que ofrecen as actividades Tarefa durante este intervalo de análise (Niveis = Sen vista, Ver, Entregar, Ver os comentarios, Comentar os comentarios, Volver entregar despois de ver os comentarios)';
$string['indicator:cognitivedepthdef_link'] = 'Indicadores_de_aprendizaxe_analítico#Profundidade_cognitiva';
$string['indicator:socialbreadth'] = 'Tarefa social';
$string['indicator:socialbreadth_help'] = 'Este indicador baséase na amplitude social acadada polo alumno nunha actividade Tarefa.';
$string['indicator:socialbreadthdef'] = 'Tarefa social';
$string['indicator:socialbreadthdef_help'] = 'O participante acadou esta porcentaxe do compromiso social que ofrecen as actividades Tarefa durante este intervalo de análise (Niveis = Sen participación, Participante en solitario, Participante con outros)';
$string['indicator:socialbreadthdef_link'] = 'Indicadores_de_aprendizaxe_analítico#Amplitude_social';
$string['instructionfiles'] = 'Ficheiros de instrucións';
$string['introattachments'] = 'Ficheiros adicionais';
$string['introattachments_help'] = 'Pódense engadir ficheiros adicionais para usar na tarefa, como modelos de resposta.';
$string['invalidfloatforgrade'] = 'Non foi posíbel interpretar a cualificación fornecida: {$a}';
$string['invalidgradeforscale'] = 'A cualificación fornecida non é válida para a escala actual';
$string['invalidoverrideid'] = 'O ID da excepción non é válido';
$string['lastmodifiedgrade'] = 'Última modificación (cualificación)';
$string['lastmodifiedsubmission'] = 'Última modificación (entrega)';
$string['latesubmissions'] = 'Entregas atrasadas';
$string['latesubmissionsaccepted'] = 'Permitido ata o {$a}';
$string['loading'] = 'Cargando…';
$string['locksubmissionforstudent'] = 'Impedir máis entregas do alumno: (id={$a->id}, nome completo={$a->fullname}).';
$string['locksubmissions'] = 'Bloquear as entregas';
$string['manageassignfeedbackplugins'] = 'Xestionar os complementos de comentarios das tarefas';
$string['manageassignsubmissionplugins'] = 'Xestionar os complementos de entrega das tarefas';
$string['marker'] = 'Corrector';
$string['markerfilter'] = 'Filtro de corrector';
$string['markerfilternomarker'] = 'Sen corrector';
$string['markingallocation'] = 'Usar a asignación de correctores';
$string['markingallocation_help'] = 'Se se activa xunto co fluxo de traballo de corrección, pódense asignar correctores a alumnos concretos.';
$string['markinganonymous'] = 'Permitir a publicación parcial das cualificacións mentres se corrixe de forma anónima';
$string['markinganonymous_help'] = 'Se se activa xunto coas entregas anónimas e o fluxo de traballo de corrección, permite publicar parcialmente as cualificacións mentres se corrixe de forma anónima.';
$string['markingstate'] = 'Estado da corrección';
$string['markingworkflow'] = 'Usar o fluxo de traballo de corrección';
$string['markingworkflow_help'] = 'Se está activado, as notas pasarán por unha serie de etapas do fluxo de traballo antes de publicarse para o alumnado. Isto permite varias roldas de corrección e publicar as notas para todo o alumnado ao mesmo tempo.';
$string['markingworkflowstate'] = 'Estado do fluxo de traballo de corrección';
$string['markingworkflowstate_help'] = 'Os estados posíbeis do fluxo de traballo poden incluír (segundo os seus permisos):

* Sen corrixir: o corrector aínda non comezou
* En corrección: o corrector comezou, mais aínda non rematou
* Corrección completada: o corrector rematou, mais pode ter que volver para comprobacións ou correccións
* En revisión: a corrección está agora no profesor responsábel para o control de calidade
* Listo para publicar: o profesor responsábel está satisfeito coa corrección, mais pode agardar antes de darlle ao alumnado acceso a ela
* Publicado: o alumno pode acceder ás cualificacións e aos comentarios';
$string['markingworkflowstateinmarking'] = 'En corrección';
$string['markingworkflowstateinreview'] = 'En revisión';
$string['markingworkflowstatenotmarked'] = 'Sen corrixir';
$string['markingworkflowstatereadyforrelease'] = 'Listo para publicar';
$string['markingworkflowstatereadyforreview'] = 'Corrección completada';
$string['markingworkflowstatereleased'] = 'Publicado';
$string['maxattempts'] = 'Intentos permitidos';
$string['maxattempts_help'] = 'O número máximo de intentos de entrega que pode facer un alumno. Unha vez acadado este número, a entrega xa non se poderá reabrir.';
$string['maxgrade'] = 'Cualificación máxima';
$string['maxperpage'] = 'Máximo de tarefas por páxina';
$string['maxperpage_help'] = 'O número máximo de tarefas que un cualificador pode amosar na páxina de cualificación da tarefa. Este axuste é útil para evitar que se esgote o tempo de espera en cursos con moitos participantes.';
$string['messageprovider:assign_due_digest'] = 'Notificación de tarefas que vencen dentro de 7 días';
$string['messageprovider:assign_due_soon'] = 'Notificación de tarefa que vence en breve';
$string['messageprovider:assign_notification'] = 'Notificacións das tarefas';
$string['messageprovider:assign_overdue'] = 'Notificación de tarefa atrasada';
$string['modulename'] = 'Tarefa';
$string['modulename_help'] = 'O módulo de actividade da tarefa permítelle a un profesor comunicar tarefas, recoller traballos e fornecer cualificacións e comentarios.

Os alumnos poden enviar calquera contido dixital (ficheiros), tales como documentos tratados co procesador de texto, follas de cálculo, imaxes, ou fragmentos de son ou vídeos. Alternativamente, ou en adición, a tarefa pode requirir que os alumnos escriban texto directamente no editor de texto. Unha tarefa tamén se pode utilizar para lembrarlles aos alumnos do «mundo real» tarefas que deben completar sen estar en conexión, tales como deseños, así como aqueles que non requiren contido dixital. Os alumnos poden enviar, traballar individualmente ou como membros dun grupo.

Ao revisar as tarefas, os profesores poden deixar comentarios e enviar ficheiros, tales como a puntuación de entregas dos alumnos con comentarios ou comentarios orais. As tarefas poden ser cualificadas utilizando unha escala numérica ou un método avanzado de cualificación como unha rúbrica. A cualificación final gárdase no libro de cualificacións.';
$string['modulename_link'] = 'mod/assignment/view';
$string['modulenameplural'] = 'Tarefas';
$string['moreusers'] = '{$a} máis...';
$string['multipleteams'] = 'Membro de máis dun grupo';
$string['multipleteams_desc'] = 'A tarefa require a entrega en grupos. Vostede é membro de máis dun grupo. Para poder facer a entrega, debe ser membro dun só grupo. Póñase en contacto co seu profesorado para cambiar a súa pertenza aos grupos.';
$string['multipleteamsgrader'] = 'Membro de máis dun grupo, polo que non pode facer entregas.';
$string['newsubmissions'] = 'Tarefas entregadas';
$string['nextuser'] = 'Seguinte usuario';
$string['noattempt'] = 'Sen intentos';
$string['noclose'] = 'Sen data de peche';
$string['nofiles'] = 'Sen ficheiros.';
$string['nofilters'] = 'Sen filtros';
$string['nograde'] = 'Sen cualificación.';
$string['nogroupoverrides'] = 'Actualmente non hai excepcións de grupos.';
$string['nomoresubmissionsaccepted'] = 'Só se permite aos participantes aos que se lles concedeu unha prórroga';
$string['none'] = 'Ningún';
$string['noonlinesubmissions'] = 'Esta tarefa non require que entregue nada en liña';
$string['noopen'] = 'Sen data de apertura';
$string['nooverridedata'] = 'Debe definir unha excepción en polo menos un dos axustes da tarefa.';
$string['nosavebutnext'] = 'Seguinte';
$string['nosubmission'] = 'Non se entregou nada nesta tarefa';
$string['nosubmissionyet'] = 'Aínda non se realizaron entregas';
$string['noteam'] = 'Non é membro de ningún grupo';
$string['noteam_desc'] = 'Esta tarefa require a entrega en grupos. Vostede non é membro de ningún grupo, polo que non pode crear unha entrega. Póñase en contacto co seu profesorado para que o engadan a un grupo.';
$string['noteamgrader'] = 'Non é membro de ningún grupo, polo que non pode facer entregas.';
$string['notgraded'] = 'Sen cualificar';
$string['notgradedyet'] = 'Aínda sen cualificar';
$string['notifications'] = 'Notificacións';
$string['notifystudents'] = 'Notificar ao alumnado';
$string['nouseroverrides'] = 'Actualmente non hai excepcións de usuarios.';
$string['nousers'] = 'Sen usuarios';
$string['nousersselected'] = 'Non hai ningún usuario seleccionado';
$string['numberofdraftsubmissions'] = 'Borradores';
$string['numberofparticipants'] = 'Participantes';
$string['numberofsubmissionsneedgrading'] = 'Necesita cualificación';
$string['numberofsubmissionsneedgradinglabel'] = 'Necesita cualificación: {$a}';
$string['numberofsubmittedassignments'] = 'Entregada';
$string['numberofteams'] = 'Grupos';
$string['offline'] = 'Non se requiren entregas en liña';
$string['open'] = 'Aberta';
$string['opensubmissionexists'] = 'Xa existe unha entrega aberta da tarefa.';
$string['outlinegrade'] = 'Cualificación: {$a}';
$string['outof'] = '{$a->current} de {$a->total}';
$string['overdue'] = 'A tarefa está atrasada por: {$a}';
$string['override'] = 'Excepción';
$string['overridedeletegroupsure'] = 'Confirma que quere eliminar a excepción do grupo {$a}?';
$string['overridedeleteusersure'] = 'Confirma que quere eliminar a excepción do usuario {$a}?';
$string['overridegroup'] = 'Grupo ao que se aplica a excepción';
$string['overridegroupeventname'] = '{$a->assign} - {$a->group}';
$string['overrides'] = 'Excepcións';
$string['overrideuser'] = 'Usuario ao que se aplica a excepción';
$string['overrideusereventname'] = '{$a->assign} - Excepción';
$string['page-mod-assign-view'] = 'Páxina principal e de entrega do módulo de tarefa';
$string['page-mod-assign-x'] = 'Calquera páxina do módulo de tarefa';
$string['paramtimeremaining'] = 'Quedan {$a}';
$string['participant'] = 'Participante';
$string['pluginadministration'] = 'Administración de tarefas';
$string['pluginname'] = 'Tarefa';
$string['preventsubmissionnotingroup'] = 'Requirir un grupo para facer a entrega';
$string['preventsubmissionnotingroup_help'] = 'Se está activado, os usuarios que non sexan membros dun grupo non poderán facer entregas.';
$string['preventsubmissions'] = 'Impedir que o usuario faga máis entregas nesta tarefa.';
$string['preventsubmissionsshort'] = 'Impedir cambios na entrega';
$string['previous'] = 'Anterior';
$string['previoususer'] = 'Usuario anterior';
$string['privacy:attemptpath'] = 'intento {$a}';
$string['privacy:blindmarkingidentifier'] = 'O identificador usado para entregas anónimas';
$string['privacy:gradepath'] = 'cualificación';
$string['privacy:metadata:assigndownloadasfolders'] = 'Unha preferencia do usuario sobre se as entregas con varios ficheiros se deben descargar en cartafoles';
$string['privacy:metadata:assignfeedbackpluginsummary'] = 'Datos de comentarios para a tarefa.';
$string['privacy:metadata:assignfilter'] = 'Opcións de filtro como «Entregada», «Non entregada», «Require cualificación» e «Prórroga concedida»';
$string['privacy:metadata:assigngrades'] = 'Almacena as cualificacións dos usuarios na tarefa';
$string['privacy:metadata:assignmarkerfilter'] = 'Filtrar o resumo da tarefa polo corrector asignado.';
$string['privacy:metadata:assignmentid'] = 'ID da tarefa';
$string['privacy:metadata:assignmessageexplanation'] = 'As mensaxes envíanse ao alumnado a través do sistema de mensaxes.';
$string['privacy:metadata:assignoverrides'] = 'Almacena información de excepción para a tarefa';
$string['privacy:metadata:assignperpage'] = 'Número de tarefas amosadas por páxina.';
$string['privacy:metadata:assignquickgrading'] = 'Unha preferencia sobre se se usa ou non unha cualificación rápida.';
$string['privacy:metadata:assignsubmissiondetail'] = 'Almacena a información de entregas do usuario';
$string['privacy:metadata:assignsubmissionpluginsummary'] = 'Datos de entrega para a tarefa.';
$string['privacy:metadata:assignuserflags'] = 'Almacena metadatos do usuario, como as datas das prórrogas';
$string['privacy:metadata:assignusermapping'] = 'A asignación de entregas anónimas';
$string['privacy:metadata:assignworkflowfilter'] = 'Filtrar por diferentes fases do fluxo de traballo.';
$string['privacy:metadata:grade'] = 'A cualificación numérica desta entrega da tarefa. Pode determinarse mediante escalas, formularios de cualificación avanzada, etc., mais sempre se converterá de novo nun número de coma flotante.';
$string['privacy:metadata:grader'] = 'O ID de usuario da persoa que cualifica.';
$string['privacy:metadata:groupid'] = 'O ID do grupo ao que pertence o usuario.';
$string['privacy:metadata:latest'] = 'Simplifica enormemente as consultas que queren obter información só sobre o último intento.';
$string['privacy:metadata:mailed'] = 'Xa se lle enviou o correo a este usuario?';
$string['privacy:metadata:timecreated'] = 'Momento da creación';
$string['privacy:metadata:timestarted'] = 'Momento de inicio';
$string['privacy:metadata:userid'] = 'O ID do usuario';
$string['privacy:studentpath'] = 'entregasdosalumnos';
$string['privacy:submissionpath'] = 'entrega';
$string['quickgrading'] = 'Cualificación rápida';
$string['quickgrading_help'] = 'A cualificación rápida permite asignar cualificacións (e resultados) directamente na táboa de entregas. A cualificación rápida non é compatíbel coa cualificación avanzada e non está recomendada cando hai varios correctores.';
$string['quickgradingchangessaved'] = 'Gardáronse os cambios das cualificacións';
$string['quickgradingresult'] = 'Cualificación rápida';
$string['recordid'] = 'Identificador';
$string['relativedatessubmissiontimeleft'] = 'Calculado para cada alumno';
$string['removeallgroupoverrides'] = 'Todas as excepcións de grupo';
$string['removealluseroverrides'] = 'Todas as excepcións de usuario';
$string['removesubmission'] = 'Retirar a entrega';
$string['removesubmissionconfirm'] = 'Confirma que quere retirar a súa entrega?';
$string['removesubmissionconfirmforstudent'] = 'Confirma que quere retirar a entrega de {$a}?';
$string['removesubmissionconfirmforstudentwithtimelimit'] = 'Confirma que quere retirar a entrega de {$a}? Teña en conta que isto non restabelecerá o límite de tempo do alumno. Pode darlle máis tempo engadindo unha excepción de usuario do límite de tempo.';
$string['removesubmissionconfirmwithtimelimit'] = 'Confirma que quere retirar a súa entrega? Teña en conta que isto non restabelecerá o seu límite de tempo.';
$string['removesubmissionforstudent'] = 'Retirar a entrega do alumno: (id={$a->id}, nome completo={$a->fullname}).';
$string['reopenuntilpassincompatiblewithblindmarking'] = 'A opción de reabrir ata que se aprobe é incompatíbel coas entregas anónimas, porque as cualificacións non se publican no libro de cualificacións ata que se revelan as identidades do alumnado.';
$string['requireallteammemberssubmit'] = 'Requirir que entreguen todos os membros do grupo';
$string['requireallteammemberssubmit_help'] = 'Este axuste debe usarse xunto con «Requirir que o alumnado prema o botón de entrega» nos axustes de entrega.

Se está activado, todos os membros do grupo deben premer o botón de entrega para que a entrega do grupo se considere entregada. Se está desactivado, calquera membro do grupo pode premer o botón de entrega.';
$string['requiresubmissionstatement'] = 'Requirir que o alumnado acepte a declaración de entrega';
$string['requiresubmissionstatement_help'] = 'Requirir que o alumnado acepte a declaración de entrega en todas as entregas desta tarefa.';
$string['revealidentities'] = 'Revelar a identidade do alumnado';
$string['revealidentitiesconfirm'] = 'Confirma que quere revelar a identidade do alumnado nesta tarefa? Esta operación non se pode desfacer. Unha vez revelada a identidade do alumnado, as notas publicaranse no libro de cualificacións.';
$string['reverttodefaults'] = 'Volver aos valores predeterminados da tarefa';
$string['reverttodraft'] = 'Reverter a entrega ao estado de borrador';
$string['reverttodraftforgroup'] = 'Reverter a entrega a borrador para o grupo {$a}.';
$string['reverttodraftforstudent'] = 'Reverter a entrega a borrador para o alumno: (id={$a->id}, nome completo={$a->fullname}).';
$string['reverttodraftshort'] = 'Reverter a entrega a borrador';
$string['reviewed'] = 'Revisada';
$string['save'] = 'Gardar';
$string['saveallquickgradingchanges'] = 'Gardar todos os cambios de cualificación rápida';
$string['saveandcontinue'] = 'Gardar e continuar';
$string['savechanges'] = 'Gardar os cambios';
$string['savegradingresult'] = 'Cualificación';
$string['savenext'] = 'Gardar e amosar o seguinte';
$string['saveoverrideandstay'] = 'Gardar e introducir outra excepción';
$string['savingchanges'] = 'Gardando os cambios...';
$string['scale'] = 'Escala';
$string['search:activity'] = 'Tarefa - información da actividade';
$string['selectedusers'] = 'Usuarios seleccionados';
$string['selectlink'] = 'Seleccionar…';
$string['selectuser'] = 'Seleccione {$a}';
$string['sendlatenotifications'] = 'Notificar aos cualificadores as entregas fóra de prazo';
$string['sendlatenotifications_help'] = 'Se está activado, os cualificadores (normalmente o profesorado) reciben unha mensaxe sempre que un alumno entrega unha tarefa fóra de prazo. Os métodos de envío das mensaxes son configurábeis.';
$string['sendnotificationduedatesoon'] = 'Notificar ao usuario que se achega a data de vencemento dunha tarefa';
$string['sendnotificationduedigest'] = 'Notificar ao usuario as tarefas que vencen dentro de 7 días';
$string['sendnotificationoverdue'] = 'Notificar ao usuario unha tarefa atrasada';
$string['sendnotifications'] = 'Notificar aos cualificadores as entregas';
$string['sendnotifications_help'] = 'Se está activado, os cualificadores (normalmente o profesorado) reciben unha mensaxe sempre que un alumno entrega unha tarefa, xa sexa antes de prazo, en prazo ou fóra de prazo. Os métodos de envío das mensaxes son configurábeis.';
$string['sendstudentnotifications'] = 'Notificar ao alumno';
$string['sendstudentnotifications_help'] = 'Marque esta caixa para enviar unha notificación sobre a cualificación ou os comentarios actualizados. Se a tarefa usa un fluxo de traballo de corrección ou as cualificacións están agochadas no informe do cualificador, a notificación non se enviará ata que se publique a cualificación.';
$string['sendstudentnotificationsdefault'] = 'Valor predeterminado para «Notificar ao alumno»';
$string['sendstudentnotificationsdefault_help'] = 'Ao cualificar cada alumno, debería estar marcado de xeito predeterminado «Notificar ao alumno»?';
$string['sendsubmissionreceipts'] = 'Enviar un recibo da entrega ao alumnado';
$string['sendsubmissionreceipts_help'] = 'Este axuste activa os recibos de entrega para o alumnado. O alumnado recibirá unha notificación cada vez que entregue correctamente unha tarefa.';
$string['setmarkerallocationforlog'] = 'Estabelecer a asignación de corrector: (id={$a->id}, fullname={$a->fullname}, marker={$a->marker}).';
$string['setmarkingallocation'] = 'Estabelecer o corrector asignado';
$string['setmarkingworkflowstate'] = 'Estabelecer o estado do fluxo de traballo de corrección';
$string['setmarkingworkflowstateforlog'] = 'Estabelecer o estado do fluxo de traballo de corrección: (id={$a->id}, fullname={$a->fullname}, state={$a->state}).';
$string['settings'] = 'Axustes da tarefa';
$string['showrecentsubmissions'] = 'Amosar as entregas recentes';
$string['status'] = 'Estado';
$string['studentnotificationworkflowstateerror'] = 'O estado do fluxo de traballo de corrección debe ser «Publicado» para notificar ao alumnado.';
$string['submission'] = 'Entrega';
$string['submissionactions'] = 'Accións da entrega';
$string['submissionattachments'] = 'Amosar os ficheiros só durante a entrega';
$string['submissionattachments_help'] = 'Marque a caixa para amosar os ficheiros só na páxina de entregas. En caso contrario, os ficheiros amosaranse tanto na páxina de tarefas como na páxina de entregas.';
$string['submissioncopiedhtml'] = '<p>Fixo unha copia das entregas de tarefas
previas para «<i>{$a->assignment}</i>».</p>
<p> Pode ver o estado da súa <a href="{$a->url}">entrega de tarefa</a>.';
$string['submissioncopiedsmall'] = 'Copiou a súa entrega anterior da tarefa {$a->assignment}';
$string['submissioncopiedtext'] = 'Fixo unha copia das entregas de tarefas
previas para «{$a->assignment}»

Pode ver o estado da entrega da súa tarefa:

    {$a->url}';
$string['submissiondrafts'] = 'Requirir que o alumnado prema o botón de entrega';
$string['submissiondrafts_help'] = 'Debe ter o alumnado un botón de entrega para indicar que rematou de facer cambios na súa entrega e que está lista para cualificar?';
$string['submissioneditable'] = 'O alumno pode editar esta entrega';
$string['submissionempty'] = 'Non se entregou nada';
$string['submissionlog'] = 'Alumno: {$a->fullname}, estado: {$a->status}';
$string['submissionmodified'] = 'Xa existen datos da entrega. Saia desta páxina e ténteo de novo.';
$string['submissionmodifiedgroup'] = 'Outra persoa modificou a entrega. Saia desta páxina e ténteo de novo.';
$string['submissionnotcopiedinvalidstatus'] = 'A entrega non se copiou porque foi editada despois de reabrirse.';
$string['submissionnoteditable'] = 'O alumno non pode editar esta entrega';
$string['submissionnotopen'] = 'Esta tarefa non ten aberto o prazo para entregas';
$string['submissionnotready'] = 'Esta tarefa non está lista para a súa entrega:';
$string['submissionplugins'] = 'Complementos de entrega';
$string['submissionreceipthtml'] = 'Vostede fixo unha entrega para a tarefa «{$a->assignment}»<br /><br />
Pode ver o estado da súa <a href="{$a->url}">entrega de tarefa</a>.';
$string['submissionreceiptotherhtml'] = 'A súa entrega de tarefa para
«<i>{$a->assignment}</i>» foi entregada.<br /><br />
Pode ver o estado da súa <a href="{$a->url}">tarefa entregada</a>.';
$string['submissionreceiptothersmall'] = 'Fíxose a súa entrega da tarefa {$a->assignment}.';
$string['submissionreceiptothertext'] = 'A súa entrega de tarefa para
«{$a->assignment}» foi entregada

Pode ver o estado da súa entrega en:

    {$a->url}';
$string['submissionreceipts'] = 'Enviar os recibos de entrega';
$string['submissionreceiptsmall'] = 'Vostede fixo a súa entrega para a tarefa {$a->assignment}';
$string['submissionreceipttext'] = 'Vostede fixo unha
entrega para a tarefa «{$a->assignment}»

Pode ver o estado da súa entrega en:

    {$a->url}';
$string['submissionsclosed'] = 'Pechadas as entregas';
$string['submissionsettings'] = 'Axustes de entregas';
$string['submissionslocked'] = 'Esta tarefa non acepta entregas';
$string['submissionslockedshort'] = 'Non se permiten cambios nas entregas';
$string['submissionstatement'] = 'Declaración da entrega';
$string['submissionstatement_help'] = 'Declaración que cada alumno debe aceptar para entregar o seu traballo.';
$string['submissionstatementacceptedlog'] = 'Declaración de entrega aceptada polo usuario {$a}';
$string['submissionstatementdefault'] = 'Esta entrega é o meu propio traballo, agás onde recoñecín o uso do traballo doutras persoas.';
$string['submissionstatementrequired'] = 'Debe aceptar esta declaración antes de poder facer a entrega.';
$string['submissionstatementteamsubmission'] = 'Declaración de entregas de grupo';
$string['submissionstatementteamsubmission_help'] = 'Declaración que cada alumno debe aceptar para entregar o traballo do seu grupo.';
$string['submissionstatementteamsubmissionallsubmit'] = 'Declaración de entrega do grupo na que todos os membros do grupo entregan';
$string['submissionstatementteamsubmissionallsubmit_help'] = 'Declaración que cada alumno debe aceptar para entregar o seu traballo como membro do grupo.';
$string['submissionstatementteamsubmissionallsubmitdefault'] = 'Esta entrega é o meu propio traballo como membro do grupo, agás onde recoñecín o uso do traballo doutras persoas.';
$string['submissionstatementteamsubmissiondefault'] = 'Esta entrega é o traballo do meu grupo, agás onde recoñecemos o uso do traballo doutras persoas.';
$string['submissionstatus'] = 'Estado da entrega';
$string['submissionstatus_'] = 'Sen entrega';
$string['submissionstatus_draft'] = 'Borrador (non entregado)';
$string['submissionstatus_marked'] = 'Cualificado';
$string['submissionstatus_new'] = 'Sen entrega';
$string['submissionstatus_reopened'] = 'Reaberta';
$string['submissionstatus_submitted'] = 'Entregado para cualificar';
$string['submissionstatusheading'] = 'Estado da entrega';
$string['submissionsummary'] = '{$a->status}. Última modificación o {$a->timemodified}';
$string['submissionteam'] = 'Grupo';
$string['submissiontypes'] = 'Tipos de entrega';
$string['submitaction'] = 'Entregar';
$string['submitassignment'] = 'Entregar a tarefa';
$string['submitassignment_help'] = 'Unha vez que se entregou a tarefa non poderá facer máis cambios.';
$string['submitforgrading'] = 'Entregar para cualificar';
$string['submitted'] = 'Entregada';
$string['submittedearly'] = 'A tarefa entregouse con {$a} de antelación';
$string['submittedlate'] = 'A tarefa entregouse con {$a} de atraso';
$string['submittedlateshort'] = '{$a} de atraso';
$string['submittedovertime'] = 'A tarefa entregouse {$a} despois do límite de tempo';
$string['submittedundertime'] = 'A tarefa entregouse {$a} antes do límite de tempo';
$string['subpagetitle'] = '{$a->contextname} - {$a->subpage}';
$string['subplugintype_assignfeedback'] = 'Complemento de comentarios';
$string['subplugintype_assignfeedback_plural'] = 'Complementos de comentarios';
$string['subplugintype_assignsubmission'] = 'Complemento de entrega';
$string['subplugintype_assignsubmission_plural'] = 'Complementos de entrega';
$string['teamname'] = 'Grupo: {$a}';
$string['teamsubmission'] = 'O alumnado entrega en grupos';
$string['teamsubmission_help'] = 'Se está activado, o alumnado dividirase en grupos segundo o conxunto de grupos predeterminado ou un agrupamento personalizado. A entrega do grupo compartirase entre os membros do grupo e todos os membros verán os cambios que fagan os demais na entrega. Nota: non pode cambiar este axuste se xa hai entregas.';
$string['teamsubmissiongroupingid'] = 'Agrupamento para os grupos de alumnos';
$string['teamsubmissiongroupingid_help'] = 'Este é o agrupamento que a tarefa usará para atopar os grupos de alumnos. Se non se estabelece, usarase o conxunto de grupos predeterminado.';
$string['textinstructions'] = 'Instrucións da tarefa';
$string['timelimit'] = 'Límite de tempo';
$string['timelimit_help'] = 'Se está activado, o límite de tempo indícase na páxina da tarefa e amósase un temporizador de conta atrás durante a tarefa.';
$string['timelimitnotenabled'] = 'O límite de tempo non está activado para a tarefa.';
$string['timelimitpassed'] = 'Esgotouse o límite de tempo';
$string['timemodified'] = 'Última modificación';
$string['timeremaining'] = 'Tempo restante';
$string['timeremainingcolon'] = 'Tempo restante: {$a}';
$string['togglezoom'] = 'Ampliar/reducir a rexión';
$string['ungroupedusers'] = 'O axuste «Requirir un grupo para facer a entrega» está activado e algúns usuarios non son membros de ningún grupo, ou son membros de máis dun grupo, polo que non poden facer entregas.';
$string['ungroupedusersoptional'] = 'O axuste «O alumnado entrega en grupos» está activado e algúns usuarios non son membros de ningún grupo, ou son membros de máis dun grupo. Teña en conta que estes alumnos farán a entrega como membros do «Grupo predeterminado».';
$string['unlimitedattempts'] = 'Sen límite';
$string['unlimitedattemptsallowed'] = 'Permítense intentos ilimitados.';
$string['unlimitedpages'] = 'Sen límite';
$string['unlocksubmissionforstudent'] = 'Permitir entregas do alumno: (id={$a->id}, nome completo={$a->fullname}).';
$string['unlocksubmissions'] = 'Desbloquear as entregas';
$string['unsavedchanges'] = 'Cambios sen gardar';
$string['unsavedchangesquestion'] = 'Hai cambios sen gardar de cualificacións ou comentarios. Quere gardar os cambios e continuar?';
$string['updategrade'] = 'Actualizar a cualificación';
$string['updatetable'] = 'Gardar e actualizar a táboa';
$string['upgradenotimplemented'] = 'Anovación non implementada no complemento ({$a->type} {$a->subtype})';
$string['userassignmentdefaults'] = 'Valores predeterminados da tarefa do usuario';
$string['userextensiondate'] = 'Concedeuse unha prórroga ata: {$a}';
$string['usergrade'] = 'Cualificación do usuario';
$string['useridlistnotcached'] = 'Os cambios nas cualificacións NON se gardaron, porque non foi posíbel determinar a que entrega correspondían.';
$string['useroverrides'] = 'Excepcións de usuario';
$string['useroverridesdeleted'] = 'Elimináronse as excepcións de usuario';
$string['usersnone'] = 'Ningún alumno ten acceso a esta tarefa.';
$string['usersubmissioncannotberemoved'] = 'Non é posíbel retirar a entrega de {$a}.';
$string['userswhoneedtosubmit'] = 'Usuarios que deben entregar: {$a}';
$string['validmarkingworkflowstates'] = 'Estados válidos do fluxo de traballo de corrección';
$string['viewadifferentattempt'] = 'Ver un intento diferente';
$string['viewbatchmarkingallocation'] = 'Ver a páxina de asignación por lotes dos correctores.';
$string['viewbatchsetmarkingworkflowstate'] = 'Ver a páxina de estabelecemento por lotes do estado do fluxo de traballo de corrección.';
$string['viewfeedback'] = 'Ver os comentarios';
$string['viewfeedbackforuser'] = 'Ver os comentarios do usuario: {$a}';
$string['viewfull'] = 'Ver todo';
$string['viewfullgradingpage'] = 'Abrir a páxina de cualificación completa para dar comentarios';
$string['viewgradebook'] = 'Ver o libro de cualificacións';
$string['viewgrader'] = 'Ver o cualificador';
$string['viewgrading'] = 'Ver todas as entregas';
$string['viewgradingformforstudent'] = 'Ver a páxina de cualificación do alumno: (id={$a->id}, nome completo={$a->fullname}).';
$string['viewownsubmissionform'] = 'Ver a páxina de entrega da propia tarefa.';
$string['viewownsubmissionstatus'] = 'Ver a páxina de estado da propia entrega.';
$string['viewrevealidentitiesconfirm'] = 'Ver a páxina de confirmación para revelar a identidade do alumnado.';
$string['viewsubmission'] = 'Ver a entrega';
$string['viewsubmissionforuser'] = 'Ver a entrega do usuario: {$a}';
$string['viewsubmissiongradingtable'] = 'Ver a táboa de cualificación das entregas.';
$string['viewsummary'] = 'Ver o resumo';
$string['workflowfilter'] = 'Filtro de fluxo de traballo';
$string['xofy'] = '{$a->x} de {$a->y}';
