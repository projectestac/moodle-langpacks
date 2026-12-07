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
 * Strings for component 'tool_analytics', language 'gl', version '4.5'.
 *
 * @package     tool_analytics
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accuracy'] = 'Exactitude';
$string['actionexecutedgroupedusefulness'] = 'Accións agrupadas';
$string['actions'] = 'Accións';
$string['actionsexecutedbyusers'] = 'Accións executadas polos usuarios';
$string['actionsexecutedbyusersfor'] = 'Accións executadas polos usuarios para o modelo «{$a}»';
$string['allpredictions'] = 'Todas as predicións';
$string['alltimesplittingmethods'] = 'Todos os intervalos de análise';
$string['analysingsitedata'] = 'Analizando o sitio';
$string['analysis'] = 'Análise';
$string['analyticmodels'] = 'Modelos analíticos';
$string['bettercli'] = 'Avaliar modelos e xerar predicións pode supoñer un procesamento pesado. Recoméndase executar estas accións dende a liña de ordes.';
$string['cantguessenddate'] = 'Non é posíbel adiviñar a data de remate';
$string['cantguessstartdate'] = 'Non é posíbel adiviñar a data de comezo';
$string['classdoesnotexist'] = 'A clase {$a} non existe';
$string['clearmodelpredictions'] = 'Confirma que quere borrar todas as predicións de «{$a}»?';
$string['clearpredictions'] = 'Borrar as predicións';
$string['clienablemodel'] = 'Pode activar o modelo seleccionando un intervalo de análise polo seu ID. Teña en conta que tamén pode activalo máis tarde dende a interface web («none» para saír).';
$string['clievaluationandpredictions'] = 'Unha tarefa programada percorre os modelos activados e obtén as predicións. A avaliación de modelos dende a interface web está desactivada. Pode permitir executar estes procesos manualmente dende a interface web desactivando a opción de analítica <a href="{$a}">«onlycli»</a>.';
$string['clievaluationandpredictionsnoadmin'] = 'Unha tarefa programada percorre os modelos activados e obtén as predicións. A avaliación de modelos dende a interface web está desactivada. Pode activala un administrador do sitio.';
$string['component'] = 'Compoñente';
$string['componentcore'] = 'Núcleo';
$string['componentselect'] = 'Seleccionar todos os modelos fornecidos polo compoñente «{$a}»';
$string['componentselectnone'] = 'Desmarcar todo';
$string['contexts'] = 'Contextos';
$string['contexts_help'] = 'O modelo limitarase a este conxunto de contextos. Se non se selecciona ningún contexto, non se aplicará ningunha restrición de contexto.';
$string['createmodel'] = 'Crear un modelo';
$string['currenttimesplitting'] = 'Intervalo de análise actual';
$string['delete'] = 'Eliminar';
$string['deletemodelconfirmation'] = 'Confirma que quere eliminar «{$a}»? Estes cambios non se poden desfacer.';
$string['disabled'] = 'Desactivado';
$string['editmodel'] = 'Editar o modelo «{$a}»';
$string['edittrainedwarning'] = 'Este modelo xa está adestrado. Teña en conta que se cambia os seus indicadores ou o seu intervalo de análise, eliminaranse as predicións anteriores e comezarán a xerarse predicións novas.';
$string['enabled'] = 'Activado';
$string['errorcantenablenotimesplitting'] = 'Ten que seleccionar un intervalo de análise antes de activar o modelo';
$string['errornoenabledandtrainedmodels'] = 'Non hai modelos activados e adestrados cos que predicir.';
$string['errornoenabledmodels'] = 'Non hai modelos activados que adestrar.';
$string['errornoexport'] = 'Só se poden exportar os modelos adestrados';
$string['errornostaticevaluated'] = 'Os modelos baseados en suposicións non se poden avaliar. Sempre son 100 % correctos segundo como se definiron.';
$string['errornostaticlog'] = 'Os modelos baseados en suposicións non se poden avaliar porque non hai rexistro de rendemento.';
$string['erroronlycli'] = 'Só se permite a execución dende a liña de ordes';
$string['errortrainingdataexport'] = 'Non foi posíbel exportar os datos de adestramento do modelo';
$string['evaluate'] = 'Avaliar';
$string['evaluatemodel'] = 'Avaliar o modelo';
$string['evaluationinbatches'] = 'Os contidos do sitio calcúlanse e gárdanse por lotes. O proceso de avaliación pódese deter en calquera momento. A próxima vez que se execute, continuará dende o punto en que se detivo.';
$string['evaluationmode'] = 'Modo de avaliación';
$string['evaluationmode_help'] = 'Hai dous modos de avaliación:

* Modelo adestrado: os datos do sitio úsanse como datos de proba para avaliar a exactitude do modelo adestrado.
* Configuración: os datos do sitio divídense en datos de adestramento e de proba, para adestrar e probar a exactitude da configuración do modelo.

O modelo adestrado só está dispoñíbel se se importou un modelo adestrado no sitio e aínda non se volveu adestrar cos datos do sitio.';
$string['evaluationmodecolconfiguration'] = 'Configuración';
$string['evaluationmodecoltrainedmodel'] = 'Modelo adestrado';
$string['evaluationmodeconfiguration'] = 'Avaliar a configuración do modelo';
$string['evaluationmodeinfo'] = 'Este modelo importouse no sitio. Pode avaliar o rendemento do modelo ou o rendemento da configuración do modelo cos datos do sitio.';
$string['evaluationmodetrainedmodel'] = 'Avaliar o modelo adestrado';
$string['executescheduledanalysis'] = 'Executar a análise programada';
$string['export'] = 'Exportar';
$string['exportincludeweights'] = 'Incluír os pesos do modelo adestrado';
$string['exportmodel'] = 'Exportar a configuración';
$string['exporttrainingdata'] = 'Exportar os datos de adestramento';
$string['extrainfo'] = 'Información';
$string['generalerror'] = 'Erro de avaliación. Código de estado {$a}';
$string['goodmodel'] = 'Este é un bo modelo para obter predicións. Actíveo para comezar a obter predicións.';
$string['ignoreversionmismatches'] = 'Ignorar as diferenzas de versión';
$string['ignoreversionmismatchescheckbox'] = 'Ignorar as diferenzas entre a versión deste sitio e a versión do sitio orixinal.';
$string['importedsuccessfully'] = 'O modelo importouse correctamente.';
$string['importmodel'] = 'Importar un modelo';
$string['indicators'] = 'Indicadores';
$string['indicators_help'] = 'Os indicadores son o que vostede pensa que levará a unha predición exacta do destino.';
$string['indicators_link'] = 'Indicators';
$string['indicatorsnum'] = 'Número de indicadores: {$a}';
$string['info'] = 'Información';
$string['insights'] = 'Estimacións';
$string['insightsreport'] = 'Informe de estimacións';
$string['invalidanalysables'] = 'Elementos do sitio non válidos';
$string['invalidanalysablesinfo'] = 'Esta páxina lista os elementos analizábeis que non pode usar este modelo de predición. Os elementos listados non se poden usar para adestrar o modelo de predición, nin o modelo pode obter predicións para eles.';
$string['invalidanalysablestable'] = 'Táboa de elementos analizábeis do sitio non válidos';
$string['invalidcurrenttimesplitting'] = 'O intervalo de análise actual non é válido para o destino deste modelo. Seleccione outro intervalo.';
$string['invalidindicatorsremoved'] = 'Engadiuse un modelo novo. Elimináronse automaticamente os indicadores que non funcionan co destino seleccionado.';
$string['invalidprediction'] = 'Non válido para obter predicións';
$string['invalidtimesplitting'] = 'O intervalo de análise seleccionado non é válido para o destino seleccionado.';
$string['invalidtimesplittinginmodels'] = 'O intervalo de análise que usan algúns dos modelos non é válido. Seleccione outro intervalo para os seguintes modelos: {$a}';
$string['invalidtraining'] = 'Non válido para adestrar o modelo';
$string['loginfo'] = 'Rexistrar información adicional';
$string['missingmoodleversion'] = 'O ficheiro importado non define un número de versión';
$string['modelid'] = 'ID do modelo';
$string['modelinvalidanalysables'] = 'Elementos analizábeis non válidos para o modelo «{$a}»';
$string['modelname'] = 'Nome do modelo';
$string['modelresults'] = 'Resultados de {$a}';
$string['modeltimesplitting'] = 'Intervalo de análise';
$string['newmodel'] = 'Modelo novo';
$string['nextpage'] = 'Páxina seguinte';
$string['noactionsfound'] = 'Os usuarios non executaron ningunha acción sobre as estimacións xeradas.';
$string['nodatatoevaluate'] = 'Non hai datos para avaliar o modelo';
$string['nodatatopredict'] = 'Non hai elementos novos para os que obter predicións.';
$string['nodatatotrain'] = 'Non hai datos novos que se poidan usar para o adestramento.';
$string['noinvalidanalysables'] = 'Este sitio non contén ningún elemento analizábel non válido.';
$string['notdefined'] = 'Aínda sen definir';
$string['pluginname'] = 'Modelos analíticos';
$string['predictionprocessfinished'] = 'Rematou o proceso de predición';
$string['predictionresults'] = 'Resultados da predición';
$string['predictmodels'] = 'Predicir cos modelos';
$string['predictorresultsin'] = 'O preditor rexistrou información no directorio {$a}';
$string['previouspage'] = 'Páxina anterior';
$string['privacy:metadata'] = 'O complemento Modelos analíticos non almacena ningún dato persoal.';
$string['restoredefault'] = 'Restaurar os modelos predeterminados';
$string['restoredefaultempty'] = 'Seleccione os modelos que quere restaurar.';
$string['restoredefaultinfo'] = 'Estes modelos predeterminados faltan ou cambiaron dende que se instalaron. Pode restaurar os modelos predeterminados que seleccione.';
$string['restoredefaultnone'] = 'Xa se crearon todos os modelos predeterminados fornecidos polo núcleo e polos complementos instalados. Non se atopou ningún modelo novo; non hai nada que restaurar.';
$string['restoredefaultsome'] = 'Creáronse de novo correctamente {$a->count} modelos.';
$string['restoredefaultsubmit'] = 'Restaurar os seleccionados';
$string['sameenddate'] = 'A data de remate actual é correcta';
$string['samestartdate'] = 'A data de comezo actual é correcta';
$string['scheduledanalysisresults'] = 'Resultados co intervalo de análise {$a->name}';
$string['scheduledanalysisresultscli'] = 'Resultados co intervalo de análise {$a->name} (id: {$a->id})';
$string['selecttimesplittingforevaluation'] = 'Seleccione o intervalo de análise que quere usar para avaliar a configuración do modelo.';
$string['target'] = 'Destino';
$string['target_help'] = 'O destino é o que predicirá o modelo.';
$string['target_link'] = 'Targets';
$string['timesplittingnotdefined'] = 'Non hai ningún intervalo de análise definido.';
$string['timesplittingnotdefined_help'] = 'Ten que seleccionar un intervalo de análise antes de activar o modelo.';
$string['trainandpredictmodel'] = 'Adestrando o modelo e calculando as predicións';
$string['trainingprocessfinished'] = 'Rematou o proceso de adestramento';
$string['trainingresults'] = 'Resultados do adestramento';
$string['trainmodels'] = 'Adestrar os modelos';
$string['versionnotsame'] = 'O ficheiro importado é dunha versión ({$a->importedversion}) distinta da actual ({$a->version})';
$string['viewlog'] = 'Rexistro de avaliación';
$string['weeksenddateautomaticallyset'] = 'A data de remate estableceuse automaticamente segundo a data de comezo e o número de seccións';
$string['weeksenddatedefault'] = 'A data de remate calcúlase automaticamente a partir da data de comezo do curso.';
