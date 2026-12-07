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
 * Strings for component 'customfield_number', language 'pt', version '4.5'.
 *
 * @package     customfield_number
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['activitytypes'] = 'Tipos de atividade';
$string['automaticallypopulated'] = 'Preenchimento automático';
$string['crontaskname'] = 'Preenchimento automático de campos de número personalizados';
$string['decimalplaces'] = 'Casas decimais';
$string['defaultvalueconfigerror'] = 'O valor predefinido deve estar entre o mínimo e o máximo';
$string['display'] = 'Mostrar modelo';
$string['display_help'] = 'Como exibir o valor do campo. Utilize os seguintes espaços reservados:

* **{value}** - valor de visualização num formato geral (valor com casas decimais configuradas no campo)
* **$ {value}** - preço em dólares
* **{value} hrs** - duração em horas';
$string['displayvalueconfigerror'] = 'Espaço reservado inválido';
$string['displaywhenzero'] = 'Mostrar quando zero';
$string['displaywhenzero_help'] = 'Como exibir o valor do campo quando o valor é "0". Por exemplo, no caso de um preço pode exibir a palavra "Grátis", mas no caso da duração pode querer em branco, uma vez que significa que a duração não foi estimada.

Deixe em branco se não pretender exibir nada quando o valor for definido como "0".';
$string['fieldtype'] = 'Tipo de campo';
$string['fieldtype_help'] = 'Selecione o tipo de campo numérico a definir. Algumas opções requerem a inserção manual na página de configurações da disciplina, enquanto os valores de outras serão preenchidos automaticamente, como o número de atividades especificadas numa disciplina.';
$string['genericfield'] = 'Campo genérico para quaisquer dados numéricos';
$string['headerdisplaysettings'] = 'Mostrar formato';
$string['invalidprovider'] = 'Fornecedor incorreto';
$string['manualinput'] = 'Inserção manual';
$string['maximumvalue'] = 'Valor máximo';
$string['maximumvalueerror'] = 'O valor tem de ser menor ou igual a {$a}';
$string['minimumvalue'] = 'Valor mínimo';
$string['minimumvalueconfigerror'] = 'O valor mínimo tem de ser menor que o valor máximo';
$string['minimumvalueerror'] = 'O valor tem de ser maior ou igual a {$a}';
$string['missingrequired'] = 'Instance ID ou field ID em falta';
$string['nofactivities'] = 'Número de atividades da disciplina';
$string['pluginname'] = 'Número';
$string['privacy:metadata'] = 'O módulo Campo personalizado Número não armazena quaisquer dados pessoais.';
$string['specificsettings'] = 'Configurações do campo número';
