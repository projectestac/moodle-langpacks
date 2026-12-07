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
 * Strings for component 'tool_task', language 'gl', version '4.5'.
 *
 * @package     tool_task
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['adhoc'] = 'Ad hoc';
$string['adhocempty'] = 'A cola de tarefas ad hoc está baleira';
$string['adhocqueueold'] = 'A tarefa máis antiga sen procesar ten {$a->age}, máis de {$a->max}';
$string['adhocqueuesize'] = 'A cola de tarefas ad hoc ten {$a} tarefas';
$string['adhoctaskid'] = 'ID da tarefa ad hoc: {$a}';
$string['adhoctaskrun'] = 'Iniciouse a execución da tarefa ad hoc';
$string['adhoctasks'] = 'Tarefas ad hoc';
$string['adhoctasksdue'] = 'Tarefas ad hoc pendentes';
$string['adhoctasksfailed'] = 'Tarefas ad hoc fallidas';
$string['adhoctasksfuture'] = 'Tarefas ad hoc futuras';
$string['adhoctasksrunning'] = 'Tarefas ad hoc en execución';
$string['asap'] = 'Canto antes';
$string['backtoadhoctasks'] = 'Volver ás tarefas ad hoc';
$string['backtoscheduledtasks'] = 'Volver ás tarefas programadas';
$string['blocking'] = 'Bloqueante';
$string['cannotfindthepathtothecli'] = 'Non se atopa a ruta ao executábel de PHP CLI, así que se interrompeu a execución da tarefa. Defina o axuste «Ruta a PHP CLI» en Administración do sitio / Servidor / Rutas do sistema.';
$string['checkadhocqueue'] = 'Cola de tarefas ad hoc';
$string['checkcronrunning'] = 'Cron en execución';
$string['checklongrunningtaskcount'] = 'Tarefas de longa duración: {$a}';
$string['checklongrunningtasks'] = 'Tarefas de longa duración';
$string['checkmaxfaildelay'] = 'Atraso máximo por fallo das tarefas';
$string['classname'] = 'Nome da clase';
$string['clearfaildelay_confirm'] = 'Seguro que quere borrar o atraso por fallo da tarefa «{$a}»? Despois de borralo, a tarefa executarase segundo a súa programación habitual.';
$string['component'] = 'Compoñente';
$string['corecomponent'] = 'Núcleo';
$string['crondisabled'] = 'O cron está desactivado. Non se iniciará ningunha tarefa nova. O sistema non funcionará correctamente ata que se volva activar.';
$string['cronok'] = 'O cron execútase con frecuencia';
$string['default'] = 'Predeterminado';
$string['defaultx'] = 'Predeterminado: {$a}';
$string['disabled'] = 'Desactivada';
$string['disabled_help'] = 'As tarefas programadas desactivadas non se executan dende o cron, pero aínda se poden executar manualmente coa ferramenta CLI.';
$string['edittaskschedule'] = 'Editar a programación da tarefa: {$a}';
$string['enablerunnow'] = 'Permitir «Executar agora» nas tarefas programadas';
$string['enablerunnow_desc'] = 'Permite que os administradores executen unha tarefa programada de inmediato, en vez de agardar a que se execute segundo a programación. Esta función require que estea definido o axuste «Ruta a PHP CLI» (pathtophp) en Rutas do sistema. A tarefa execútase no servidor web, así que pode convirlle desactivar esta función para evitar posíbeis problemas de rendemento.';
$string['faildelay'] = 'Atraso por fallo';
$string['failed'] = 'Fallida';
$string['fromcomponent'] = 'Do compoñente: {$a}';
$string['hostname'] = 'Nome do servidor';
$string['lastcronstart'] = 'Tempo dende a última execución do cron: {$a}';
$string['lastruntime'] = 'Última execución';
$string['lastupdated'] = 'Última actualización: {$a}.';
$string['nextruntime'] = 'Seguinte execución';
$string['noclassname'] = 'Non se indicou o nome da clase';
$string['notasks'] = 'Non hai tarefas que executar';
$string['payload'] = 'Carga útil';
$string['pid'] = 'PID';
$string['plugindisabled'] = 'Complemento desactivado';
$string['pluginname'] = 'Configuración das tarefas programadas';
$string['privacy:metadata'] = 'O complemento Configuración das tarefas programadas non almacena ningún dato persoal.';
$string['resettasktodefaults'] = 'Restabelecer a programación predeterminada da tarefa';
$string['resettasktodefaults_help'] = 'Isto descartará os cambios locais e devolverá a programación desta tarefa aos seus axustes orixinais.';
$string['run_adhoctasks'] = 'Executar tarefas ad hoc';
$string['runadhoc'] = 'Executar agora as tarefas ad hoc?';
$string['runadhoc_confirm'] = 'As tarefas executaranse no servidor web e poden tardar un tempo en completarse.';
$string['runadhoctask'] = 'Executar a tarefa «{$a->task}» co ID {$a->taskid}';
$string['runadhoctasks'] = 'Executar todas as tarefas «{$a}»';
$string['runadhoctasksfailed'] = 'Executar as tarefas «{$a}» fallidas';
$string['runagain'] = 'Executar de novo';
$string['runclassname'] = 'Executar todas';
$string['runclassnamefailedonly'] = 'Executar todas as fallidas';
$string['runningalltasks'] = 'Executando todas as tarefas';
$string['runningfailedtasks'] = 'Executando as tarefas fallidas';
$string['runningtasks'] = 'Tarefas en execución agora';
$string['runnow'] = 'Executar agora';
$string['runnow_confirm'] = 'Seguro que quere executar agora a tarefa «{$a}»? A tarefa executarase no servidor web e pode tardar un tempo en completarse.';
$string['runpattern'] = 'Patrón de execución';
$string['scheduled'] = 'Programada';
$string['scheduledtaskchangesdisabled'] = 'A configuración de Moodle impide modificar a lista de tarefas programadas';
$string['scheduledtasks'] = 'Tarefas programadas';
$string['showall'] = 'Amosar todas';
$string['showfailedonly'] = 'Amosar só as fallidas';
$string['showsummary'] = 'Amosar o resumo das tarefas ad hoc';
$string['slowtask'] = 'A tarefa leva en execución máis de {$a}';
$string['started'] = 'Iniciada';
$string['taskage'] = 'Tempo de execución';
$string['taskdetails'] = 'Tarefas en execución durante máis de {$a->time} (máximo {$a->maxtime}): {$a->count}';
$string['taskdisabled'] = 'Tarefa desactivada';
$string['taskfailures'] = '{$a} tarefa(s) con fallos';
$string['taskid'] = 'ID da tarefa';
$string['tasklogs'] = 'Rexistros das tarefas';
$string['tasknofailures'] = 'Non hai tarefas con fallos';
$string['taskrunningtime'] = 'A tarefa leva {$a} en execución';
$string['taskscheduleday'] = 'Día';
$string['taskscheduleday_help'] = 'Campo do día do mes na programación da tarefa. O campo usa o mesmo formato ca o cron de Unix. Algúns exemplos:

* <strong>*</strong> Todos os días
* <strong>*/2</strong> Cada dous días
* <strong>1</strong> O día un de cada mes
* <strong>1,15</strong> Os días un e quince de cada mes';
$string['taskscheduledayofweek'] = 'Día da semana';
$string['taskscheduledayofweek_help'] = 'Campo do día da semana na programación da tarefa. O campo usa o mesmo formato ca o cron de Unix. Algúns exemplos:

* <strong>*</strong> Todos os días
* <strong>0</strong> Todos os domingos
* <strong>6</strong> Todos os sábados
* <strong>1,5</strong> Todos os luns e venres';
$string['taskschedulehour'] = 'Hora';
$string['taskschedulehour_help'] = 'Campo da hora na programación da tarefa. O campo usa o mesmo formato ca o cron de Unix. Algúns exemplos:

* <strong>*</strong> Cada hora
* <strong>*/2</strong> Cada dúas horas
* <strong>2-10</strong> Cada hora dende as 2:00 ata as 10:00 (incluídas)
* <strong>2,6,9</strong> Ás 2:00, ás 6:00 e ás 9:00';
$string['taskscheduleminute'] = 'Minuto';
$string['taskscheduleminute_help'] = 'Campo do minuto na programación da tarefa. O campo usa o mesmo formato ca o cron de Unix. Algúns exemplos:

* <strong>*</strong> Cada minuto
* <strong>*/5</strong> Cada cinco minutos
* <strong>2-10</strong> Cada minuto entre o 2 e o 10 de cada hora (incluídos)
* <strong>2,6,9</strong> Nos minutos 2, 6 e 9 de cada hora';
$string['taskschedulemonth'] = 'Mes';
$string['taskschedulemonth_help'] = 'Campo do mes na programación da tarefa. O campo usa o mesmo formato ca o cron de Unix. Algúns exemplos:

* <strong>*</strong> Todos os meses
* <strong>*/2</strong> Cada dous meses
* <strong>1</strong> Todos os xaneiros
* <strong>1,5</strong> Todos os xaneiros e maios';
$string['viewlogs'] = 'Ver os rexistros de {$a}';
