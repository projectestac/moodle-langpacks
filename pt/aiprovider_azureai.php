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
 * Strings for component 'aiprovider_azureai', language 'pt', version '4.5'.
 *
 * @package     aiprovider_azureai
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action_apiversion'] = 'Versão da API';
$string['action_deployment'] = 'ID da implementação';
$string['action_deployment_desc'] = 'O ID de implementação relacionado com o endpoint da API que o fornecedor utiliza para esta ação.';
$string['action_systeminstruction'] = 'Instrução do sistema';
$string['action_systeminstruction_desc'] = 'Esta instrução é enviada para o modelo IA juntamente com o pedido do utilizador. A edição desta instrução não é recomendada, a não ser que seja absolutamente necessário.';
$string['apikey'] = 'Chave da API Azure AI';
$string['apikey_desc'] = 'Indique a sua chave da API Azure AI';
$string['deployment'] = 'Nome da implementação da API Azure AI';
$string['deployment_desc'] = 'Indique o nome da implementação da API Azure AI.';
$string['enableglobalratelimit'] = 'Definir limite da taxa para todo o site';
$string['enableglobalratelimit_desc'] = 'Limita o número de pedidos que o fornecedor da API Azure AI pode receber em todo o site a cada hora.';
$string['enableuserratelimit'] = 'Definir limite da taxa do utilizador';
$string['enableuserratelimit_desc'] = 'Limita o número de pedidos que cada utilizador pode fazer ao fornecedor da API Azure AI a cada hora.';
$string['endpoint'] = 'Endpoint da API Azure AI';
$string['endpoint_desc'] = 'Indique o URL do endpoint da API Azure AI, no formato: https://YOUR_RESOURCE_NAME.openai.azure.com';
$string['globalratelimit'] = 'Número máximo de pedidos em todo o site';
$string['globalratelimit_desc'] = 'O número de pedidos permitidos em todo o site por hora.';
$string['pluginname'] = 'Fornecedor da API Azure AI';
$string['privacy:metadata'] = 'O módulo Fornecedor da API Azure AI não armazena quaisquer dados pessoais.';
$string['privacy:metadata:aiprovider_azureai:externalpurpose'] = 'Esta informação é enviada à API Azure para que seja gerada uma resposta. As definições da sua conta Azure AI podem alterar a forma como a Microsoft armazena e retém estes dados. Nenhum dado do utilizador é enviado explicitamente para a Microsoft ou armazenado no Moodle LMS por este módulo.';
$string['privacy:metadata:aiprovider_azureai:model'] = 'O modelo utilizado para gerar a resposta.';
$string['privacy:metadata:aiprovider_azureai:numberimages'] = 'O número de imagens utilizadas na resposta ao gerar imagens.';
$string['privacy:metadata:aiprovider_azureai:prompttext'] = 'A prompt inserida pelo utilizador utilizada para gerar a resposta.';
$string['privacy:metadata:aiprovider_azureai:responseformat'] = 'O formato da resposta ao gerar imagens.';
$string['userratelimit'] = 'Número máximo de pedidos por utilizador';
$string['userratelimit_desc'] = 'O número de pedidos permitidos por hora, por utilizador.';
