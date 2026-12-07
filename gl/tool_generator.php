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
 * Strings for component 'tool_generator', language 'gl', version '4.5'.
 *
 * @package     tool_generator
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['additionalmodules'] = 'Actividades adicionais';
$string['additionalmodules_help'] = 'Seleccione máis actividades que implementen a función course_backend_generator_create_activity para incluílas no curso de proba.';
$string['bigfile'] = 'Ficheiro grande {$a}';
$string['courseexplanation'] = 'Esta ferramenta crea cursos de proba estándar que inclúen moitas
seccións, actividades e ficheiros.

Pretende ofrecer unha medida estandarizada para comprobar a fiabilidade e o rendemento
de varios compoñentes do sistema (como a copia de seguranza e a restauración).

Esta proba é importante porque houbo moitos casos nos que, ante casos de uso reais
(por exemplo, un curso con 1.000 actividades), o sistema non funcionaba.

Os cursos creados con esta función poden ocupar moito espazo na base de datos e no
sistema de ficheiros (decenas de gigabytes). Terá que eliminar os cursos
(e agardar a varias execucións da limpeza) para liberar de novo ese espazo.

**Non use esta función nun sistema en produción**. Úsea só nun servidor de desenvolvemento.
(Para evitar usala por accidente, esta función está desactivada se non selecciona tamén
o nivel de depuración DEVELOPER.)';
$string['coursesize_0'] = 'XS (~10KB; crear en ~1 segundo)';
$string['coursesize_1'] = 'S (~10MB; crear en ~30 segundos)';
$string['coursesize_2'] = 'M (~100MB; crear en ~2 minutos)';
$string['coursesize_3'] = 'L (~1GB; crear en ~30 minutos)';
$string['coursesize_4'] = 'XL (~10GB; crear en ~2 horas)';
$string['coursesize_5'] = 'XXL (~20GB; crear en ~4 horas)';
$string['coursewithoutusers'] = 'O curso seleccionado non ten usuarios';
$string['createcourse'] = 'Crear curso';
$string['createtestplan'] = 'Crear plan de proba';
$string['creating'] = 'Creando o curso';
$string['done'] = 'feito ({$a}s)';
$string['downloadtestplan'] = 'Descargar plan de proba';
$string['downloadusersfile'] = 'Descargar ficheiro de usuarios';
$string['error_nocourses'] = 'Non hai cursos para xerar o plan de probas';
$string['error_noforumdiscussions'] = 'O curso seleccionado non contén debate no foro';
$string['error_noforuminstances'] = 'O curso seleccionado non contén as instancias do módulo do foro';
$string['error_noforumreplies'] = 'O curso seleccionado non contén respostas no foro';
$string['error_nonexistingcourse'] = 'O curso especificado non existe';
$string['error_nopageinstances'] = 'O curso seleccionado non contén as instancias do módulo de páxina';
$string['error_notdebugging'] = 'Non está dispoñíbel neste servidor porque a depuración non está configurada como DEVELOPER';
$string['error_nouserspassword'] = 'Debe estabelecer $CFG->tool_generator_users_password en config.php para xerar o plan de proba';
$string['execute'] = 'Executar';
$string['execute_cleanup'] = 'Escenarios de limpeza';
$string['execute_scenarios'] = 'Escenarios de proba';
$string['fullname'] = 'Probar curso: {$a->size}';
$string['maketestcourse'] = 'Facer curso de proba';
$string['maketestplan'] = 'Facer un plan de proba JMeter';
$string['notenoughusers'] = 'O curso seleccionado non ten usuarios abondo';
$string['pluginname'] = 'Xerador de datos de desenvolvemento';
$string['privacy:metadata'] = 'O complemento de Xerador de datos de desenvolvemento non almacena ningún dato persoal.';
$string['progress_checkaccounts'] = 'Verificando contas de usuario ({$a})';
$string['progress_coursecompleted'] = 'Curso completado ({$a}s)';
$string['progress_createaccounts'] = 'Creando contas de usuarios ({$a->from} - {$a->to})';
$string['progress_createassignments'] = 'Creando tarefas ({$a})';
$string['progress_createbigfiles'] = 'Creando ficheiros grandes ({$a})';
$string['progress_createcourse'] = 'Creando o curso {$a}';
$string['progress_createforum'] = 'Creando foro ({$a} publicacións)';
$string['progress_createpages'] = 'Creando páxinas ({$a})';
$string['progress_createsmallfiles'] = 'Creando ficheiros pequenos ({$a})';
$string['progress_createusers'] = 'Creando as contas de usuario ({$a})';
$string['progress_enrol'] = 'Matriculando usuarios no curso ({$a})';
$string['progress_sitecompleted'] = 'Sitio completado ({$a}s)';
$string['shortsize_0'] = 'XS';
$string['shortsize_1'] = 'S';
$string['shortsize_2'] = 'M';
$string['shortsize_3'] = 'L';
$string['shortsize_4'] = 'XL';
$string['shortsize_5'] = 'XXL';
$string['sitesize_0'] = 'XS (~10MB; 3 cursos, creados en ~30 segundos)';
$string['sitesize_1'] = 'S (~50MB; 8 cursos, creados en ~2 minutos)';
$string['sitesize_2'] = 'M (~200MB; 73 cursos, creados en ~10 minutos)';
$string['sitesize_3'] = 'L (~1,5GB; 277 cursos, creados en ~1,5 horas)';
$string['sitesize_4'] = 'XL (~10GB; 1065 cursos, creados en ~5 horas)';
$string['sitesize_5'] = 'XXL (~20GB; 4177 cursos, creados en ~10 horas)';
$string['size'] = 'Tamaño do curso';
$string['smallfiles'] = 'Ficheiros pequenos';
$string['step_example'] = 'Exemplo de paso:';
$string['targetcourse'] = 'Probar curso destino';
$string['testplanexplanation'] = 'Esta ferramenta crea un ficheiro de plan de proba de JMeter xunto co ficheiro de credenciais de usuario.

Este plan de proba está deseñado para funcionar xunto con {$a}, o que facilita a execución do plan de probas nun contorno específico de Moodle, recolle información sobre as pistas e compara os resultados, polo que terá que descargar e usar o test_runner.sh ou seguir as instrucións de instalación e uso.

Debe definir un contrasinal para os usuarios do curso en config.php (p. ex. $CFG->tool_generator_users_password = \'moodle\';). There is no default value for this password to prevent unintended usages of the tool. You need to use the update passwords option in case your course users have other passwords or they were generated by tool_generator but without setting a $CFG->tool_generator_users_password value.

It is part of tool_generator so it works well with the courses generated by the courses and the site generators, it can
also be used with any course that contains, at least:

* Enough enrolled users (depends on the test plan size you select) with the password reset to \'moodle\'
* A page module instance
* A forum module instance with at least one discussion and one reply

You might want to consider your servers capacity when running large test plans as the amount to load generated by JMeter
can be specially big. The ramp up period has been adjusted according to the number of threads (users) to reduce this kind
of issues but the load is still huge.

**Do not run the test plan on a live system**. This feature only creates the files to feed JMeter so is not dangerous by
itself, but you should **NEVER** run this test plan in a production site.';
$string['testplansize_0'] = 'XS ({$a->users} usuarios, {$a->loops} bucles e {$a->rampup} período de incremento)';
$string['testplansize_1'] = 'S ({$a->users} usuarios, {$a->loops} bucles e {$a->rampup} período de incremento)';
$string['testplansize_2'] = 'M ({$a->users} usuarios, {$a->loops} bucles e {$a->rampup} período de incremento)';
$string['testplansize_3'] = 'L ({$a->users} usuarios, {$a->loops} bucles e {$a->rampup} período de incremento)';
$string['testplansize_4'] = 'XL ({$a->users} usuarios, {$a->loops} bucles e {$a->rampup} período de incremento)';
$string['testplansize_5'] = 'XXL ({$a->users} usuarios, {$a->loops} bucles e {$a->rampup} período de incremento)';
$string['testscenario'] = 'Crear escenarios de proba';
$string['testscenario_description'] = 'Para crear escenarios de proba úsase unha sintaxe limitada de ficheiros feature, que crea todos os elementos necesarios para facer unha proba manual.';
$string['testscenario_errorparsing'] = 'Produciuse un erro ao analizar o ficheiro feature: {$a}';
$string['testscenario_file'] = 'Ficheiro feature';
$string['testscenario_filedesc'] = 'Os ficheiros feature que se carguen só poden conter escenarios con pasos de core_data_generator ou algúns pasos concretos que non requiran Selenium. Todos os escenarios execútanse dunha vez, agás os que teñen a etiqueta @cleanup.';
$string['testscenario_filedesc_cleanup'] = 'Os escenarios coa etiqueta @cleanup só se executarán se o axuste «Executar»
ten o valor «Escenarios de limpeza». Para executar a limpeza dende a CLI, pode usar a opción --cleanup.';
$string['testscenario_filedesc_list'] = 'Esta é a lista dos pasos que se poden usar no ficheiro feature do escenario de proba:';
$string['testscenario_invalidfile'] = 'O formato do ficheiro non é válido ou contén pasos non válidos.';
$string['testscenario_invalidstep'] = 'Paso descoñecido. «Crear escenarios de proba» só acepta pasos do xerador.';
$string['testscenario_nosteps'] = 'O ficheiro non ten ningún paso que executar.';
$string['testscenario_notready'] = 'Aínda non están instaladas as bibliotecas de Composer e Behat.<br><br>Execute esta orde para activar esta ferramenta: <strong>php admin/tool/generator/cli/runtestscenario.php</strong>';
$string['testscenario_outline'] = 'Non se admiten os esquemas de escenarios (Scenario Outline).';
$string['testscenario_scenarionosteps'] = 'Este escenario non ten ningún paso.';
$string['testscenario_steps'] = 'Pasos do escenario de proba:';
$string['updateuserspassword'] = 'Actualizar o contrasinal dos usuarios do curso';
$string['updateuserspassword_help'] = 'JMeter precisa iniciar sesión como usuario do curso, pode configurar o contrasinal dos usuarios usando $CFG->tool_generator_users_password en config.php; este axuste actualiza o contrasinal dos usuarios do curso segundo $CFG->tool_generator_users_password. Pode ser útil se usa un curso non xerado por tool_generator ou $CFG->tool_generator_users_password ou se non foi estabelecido cando creou os cursos de proba.';
