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
 * Strings for component 'factor_email', language 'gl', version '4.5'.
 *
 * @package     factor_email
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['email:accident'] = 'Se non solicitou o correo, prema en Continuar para invalidar o intento de acceso. Se premeu na ligazón por erro, prema en Cancelar e non se fará nada.';
$string['email:browseragent'] = 'Os detalles do navegador para esta solicitude son: «{$a}»';
$string['email:geoinfo'] = 'Esta solicitude semella orixinarse aproximadamente en:';
$string['email:greeting'] = 'Ola {$a} &#128075;';
$string['email:ipinfo'] = 'Detalles da solicitude de acceso:';
$string['email:link'] = 'ligazón de verificación';
$string['email:loginlink'] = 'Ou, se está no mesmo dispositivo, use esta {$a}.';
$string['email:message'] = 'Este é o seu código de verificación para {$a->sitename} ({$a->siteurl}).';
$string['email:originatingip'] = 'Esta solicitude de acceso fíxose dende «{$a}»';
$string['email:revokelink'] = 'Se non foi vostede, pode {$a}.';
$string['email:revokesuccess'] = 'Este código revogouse correctamente. Pecháronse todas as sesións deste usuario.
    O correo non se poderá usar como factor ata que se verifique a seguranza da conta.';
$string['email:stoploginlink'] = 'deter este intento de acceso';
$string['email:subject'] = 'Este é o seu código de verificación';
$string['email:uadescription'] = 'Identidade do navegador para esta solicitude:';
$string['email:validity'] = 'O código só se pode usar unha vez e é válido para {$a}.';
$string['error:badcode'] = 'Non se atopou o código. Pode que se trate dunha ligazón antiga, que se teña enviado un novo código por correo ou o que o intento de acceso con este código fose satisfactorio.';
$string['error:parameters'] = 'Parámetros de páxina incorrectos.';
$string['error:wrongverification'] = 'Código incorrecto. Ténteo de novo.';
$string['event:unauthemail'] = 'Recibiuse un correo-e non autorizado';
$string['info'] = 'Está a usar o correo {$a} para autenticarse. Configurouno o administrador do sitio.';
$string['logindesc'] = 'Acabamos de enviar un código de 6 díxitos ao seu correo: {$a}';
$string['loginoption'] = 'Recibir un código por correo';
$string['loginskip'] = 'Non recibín ningún código';
$string['loginsubmit'] = 'Continuar';
$string['logintitle'] = 'Verifique a súa identidade por correo';
$string['managefactor'] = 'Xestionar o correo';
$string['manageinfo'] = 'Estase a usar «{$a}» para a autenticación. Configurouno o seu administrador.';
$string['pluginname'] = 'Correo-e';
$string['privacy:metadata'] = 'O complemento do factor Correo-e non almacena ningún dato persoal';
$string['settings:duration'] = 'Período de validez';
$string['settings:duration_help'] = 'O tempo durante o que é válido o código.';
$string['settings:suspend'] = 'Suspender as contas non autorizadas';
$string['settings:suspend_help'] = 'Marque esta opción para suspender as contas de usuario se se recibe unha verificación de correo-e non autorizada.';
$string['setupfactor'] = 'Configurar o correo';
$string['summarycondition'] = 'ten configurado un correo-e válido';
$string['unauthemail'] = 'Correo-e non autorizado';
$string['unauthloginattempt'] = 'O usuario co ID {$a->userid} fixo un intento de acceso non autorizado usando a verificación por correo dende
o IP {$a->ip} co axente de navegador {$a->useragent}.';
$string['verificationcode'] = 'Introduza o código de verificación para confirmación';
$string['verificationcode_help'] = 'Enviouse un código de verificación ao seu correo.';
