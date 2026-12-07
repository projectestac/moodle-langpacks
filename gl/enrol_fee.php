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
 * Strings for component 'enrol_fee', language 'gl', version '4.5'.
 *
 * @package     enrol_fee
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['assignrole'] = 'Asignar un rol';
$string['cost'] = 'Taxa de matrícula';
$string['costerror'] = 'A taxa de matrícula ten que ser un número.';
$string['currency'] = 'Moeda';
$string['defaultrole'] = 'Rol asignado de forma predeterminada';
$string['defaultrole_desc'] = 'Seleccione o rol que se lles asignará aos usuarios despois de faceren un pagamento.';
$string['enrolenddate'] = 'Data final';
$string['enrolenddate_help'] = 'Se se activa, os usuarios só se poden matricular ata esta data.';
$string['enrolenddaterror'] = 'A data final da matrícula non pode ser anterior á data de inicio.';
$string['enrolperiod'] = 'Duración da matrícula';
$string['enrolperiod_desc'] = 'O tempo predeterminado durante o que a matrícula é válida. Se se indica cero, a duración da matrícula será ilimitada de forma predeterminada.';
$string['enrolperiod_help'] = 'O tempo durante o que a matrícula é válida, contado dende o momento no que se matricula o usuario. Se se desactiva, a duración da matrícula será ilimitada.';
$string['enrolstartdate'] = 'Data de inicio';
$string['enrolstartdate_help'] = 'Se se activa, os usuarios só se poden matricular a partir desta data.';
$string['expiredaction'] = 'Acción ao caducar a matrícula';
$string['expiredaction_help'] = 'Seleccione a acción que se fará cando caduque a matrícula dun usuario. Teña en conta que, ao dar de baixa un usuario, elimínanse algúns dos seus datos e axustes.';
$string['fee:config'] = 'Configurar as instancias de matrícula con pagamento';
$string['fee:manage'] = 'Xestionar os usuarios matriculados';
$string['fee:unenrol'] = 'Dar de baixa usuarios do curso';
$string['fee:unenrolself'] = 'Darse de baixa do curso';
$string['nocost'] = 'A matrícula neste curso é gratuíta!';
$string['paymentaccount'] = 'Conta de pagamento';
$string['paymentaccount_help'] = 'As taxas de matrícula pagaranse nesta conta.';
$string['pluginname'] = 'Matrícula con pagamento';
$string['pluginname_desc'] = 'O método de matrícula con pagamento permite configurar cursos que requiren un pagamento. Se a taxa dun curso é cero, non se lle pide ao alumnado que pague para entrar. Hai unha taxa para todo o sitio, que se define aquí como valor predeterminado, e un axuste en cada curso que se pode definir individualmente. A taxa do curso ten prioridade sobre a do sitio.';
$string['privacy:metadata'] = 'O complemento de matrícula con pagamento non almacena ningún dato persoal.';
$string['purchasedescription'] = 'Matrícula no curso {$a}';
$string['sendpaymentbutton'] = 'Seleccionar o tipo de pagamento';
$string['status'] = 'Permitir as matrículas con pagamento';
$string['status_desc'] = 'Permitir de forma predeterminada que os usuarios fagan un pagamento para matricularse nun curso.';
