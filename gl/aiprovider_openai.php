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
 * Strings for component 'aiprovider_openai', language 'gl', version '4.5'.
 *
 * @package     aiprovider_openai
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action:generate_image:endpoint'] = 'Punto de acceso da API';
$string['action:generate_image:model'] = 'Modelo de IA';
$string['action:generate_image:model_desc'] = 'O modelo usado para xerar imaxes a partir das indicacións dos usuarios.';
$string['action:generate_text:endpoint'] = 'Punto de acceso da API';
$string['action:generate_text:model'] = 'Modelo de IA';
$string['action:generate_text:model_desc'] = 'O modelo usado para xerar a resposta de texto.';
$string['action:generate_text:systeminstruction'] = 'Instrución do sistema';
$string['action:generate_text:systeminstruction_desc'] = 'Esta instrución envíase ao modelo de IA xunto coa indicación do usuario. Non se recomenda editala salvo que sexa imprescindíbel.';
$string['action:summarise_text:endpoint'] = 'Punto de acceso da API';
$string['action:summarise_text:model'] = 'Modelo de IA';
$string['action:summarise_text:model_desc'] = 'O modelo usado para resumir o texto fornecido.';
$string['action:summarise_text:systeminstruction'] = 'Instrución do sistema';
$string['action:summarise_text:systeminstruction_desc'] = 'Esta instrución envíase ao modelo de IA xunto coa indicación do usuario. Non se recomenda editala salvo que sexa imprescindíbel.';
$string['apikey'] = 'Chave da API de OpenAI';
$string['apikey_desc'] = 'Obteña unha chave en <a href="https://platform.openai.com/account/api-keys">Chaves da API de OpenAI Platform</a>.';
$string['enableglobalratelimit'] = 'Estabelecer un límite de solicitudes para todo o sitio';
$string['enableglobalratelimit_desc'] = 'Limita o número de solicitudes que pode recibir o provedor da API de OpenAI en todo o sitio cada hora.';
$string['enableuserratelimit'] = 'Estabelecer un límite de solicitudes por usuario';
$string['enableuserratelimit_desc'] = 'Limita o número de solicitudes que cada usuario pode facer ao provedor da API de OpenAI cada hora.';
$string['globalratelimit'] = 'Número máximo de solicitudes en todo o sitio';
$string['globalratelimit_desc'] = 'O número de solicitudes permitidas por hora en todo o sitio.';
$string['orgid'] = 'ID da organización de OpenAI';
$string['orgid_desc'] = 'Obteña un ID de organización de OpenAI na súa <a href="https://platform.openai.com/account/org-settings">conta de OpenAI Platform</a>.';
$string['pluginname'] = 'Provedor da API de OpenAI';
$string['privacy:metadata'] = 'O complemento do provedor da API de OpenAI non almacena ningún dato persoal.';
$string['privacy:metadata:aiprovider_openai:externalpurpose'] = 'Esta información envíase á API de OpenAI para xerar unha resposta. Os axustes da súa conta de OpenAI poden cambiar como almacena e conserva OpenAI estes datos. Este complemento non envía explicitamente ningún dato dos usuarios a OpenAI nin o almacena en Moodle LMS.';
$string['privacy:metadata:aiprovider_openai:model'] = 'O modelo usado para xerar a resposta.';
$string['privacy:metadata:aiprovider_openai:numberimages'] = 'Ao xerar imaxes, o número de imaxes usadas na resposta.';
$string['privacy:metadata:aiprovider_openai:prompttext'] = 'A indicación de texto que introduciu o usuario para xerar a resposta.';
$string['privacy:metadata:aiprovider_openai:responseformat'] = 'O formato da resposta ao xerar imaxes.';
$string['userratelimit'] = 'Número máximo de solicitudes por usuario';
$string['userratelimit_desc'] = 'O número de solicitudes permitidas por hora e por usuario.';
