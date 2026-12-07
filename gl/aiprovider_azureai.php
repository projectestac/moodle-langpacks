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
 * Strings for component 'aiprovider_azureai', language 'gl', version '4.5'.
 *
 * @package     aiprovider_azureai
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action_apiversion'] = 'Versión da API';
$string['action_deployment'] = 'ID da implantación';
$string['action_deployment_desc'] = 'O ID da implantación correspondente ao punto de acceso da API que usa o provedor para esta acción.';
$string['action_systeminstruction'] = 'Instrución do sistema';
$string['action_systeminstruction_desc'] = 'Esta instrución envíase ao modelo de IA xunto coa indicación do usuario. Non se recomenda editala salvo que sexa imprescindíbel.';
$string['apikey'] = 'Chave da API de Azure AI';
$string['apikey_desc'] = 'Introduza a súa chave da API de Azure AI.';
$string['deployment'] = 'Nome da implantación da API de Azure AI';
$string['deployment_desc'] = 'Introduza o nome da implantación da súa API de Azure AI.';
$string['enableglobalratelimit'] = 'Estabelecer un límite de solicitudes para todo o sitio';
$string['enableglobalratelimit_desc'] = 'Limita o número de solicitudes que pode recibir o provedor da API de Azure AI en todo o sitio cada hora.';
$string['enableuserratelimit'] = 'Estabelecer un límite de solicitudes por usuario';
$string['enableuserratelimit_desc'] = 'Limita o número de solicitudes que cada usuario pode facer ao provedor da API de Azure AI cada hora.';
$string['endpoint'] = 'Punto de acceso da API de Azure AI';
$string['endpoint_desc'] = 'Introduza o URL do punto de acceso da súa API de Azure AI co seguinte formato: https://YOUR_RESOURCE_NAME.openai.azure.com';
$string['globalratelimit'] = 'Número máximo de solicitudes en todo o sitio';
$string['globalratelimit_desc'] = 'O número de solicitudes permitidas por hora en todo o sitio.';
$string['pluginname'] = 'Provedor da API de Azure AI';
$string['privacy:metadata'] = 'O complemento do provedor da API de Azure AI non almacena ningún dato persoal.';
$string['privacy:metadata:aiprovider_azureai:externalpurpose'] = 'Esta información envíase á API de Azure para xerar unha resposta. Os axustes da súa conta de Azure AI poden cambiar como almacena e conserva Microsoft estes datos. Este complemento non envía explicitamente ningún dato dos usuarios a Microsoft nin o almacena en Moodle LMS.';
$string['privacy:metadata:aiprovider_azureai:model'] = 'O modelo usado para xerar a resposta.';
$string['privacy:metadata:aiprovider_azureai:numberimages'] = 'Ao xerar imaxes, o número de imaxes usadas na resposta.';
$string['privacy:metadata:aiprovider_azureai:prompttext'] = 'A indicación de texto que introduciu o usuario para xerar a resposta.';
$string['privacy:metadata:aiprovider_azureai:responseformat'] = 'O formato da resposta ao xerar imaxes.';
$string['userratelimit'] = 'Número máximo de solicitudes por usuario';
$string['userratelimit_desc'] = 'O número de solicitudes permitidas por hora e por usuario.';
