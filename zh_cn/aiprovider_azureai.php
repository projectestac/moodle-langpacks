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
 * Strings for component 'aiprovider_azureai', language 'zh_cn', version '4.5'.
 *
 * @package     aiprovider_azureai
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action_apiversion'] = 'API 版本';
$string['action_deployment'] = '部署 ID';
$string['action_deployment_desc'] = '用于此操作的 API 终端节点相关的部署 ID。';
$string['action_systeminstruction'] = '系统说明';
$string['action_systeminstruction_desc'] = '此指令与用户的提示一起发送到 AI 模型。除非绝对需要，否则不建议编辑此说明。';
$string['apikey'] = 'Azure AI API 密钥';
$string['apikey_desc'] = '输入您的 Azure AI API 密钥。';
$string['deployment'] = 'Azure AI API 部署名称';
$string['deployment_desc'] = '输入 Azure AI API 的部署名称';
$string['enableglobalratelimit'] = '设置站点范围的速率限制';
$string['enableglobalratelimit_desc'] = '限制 Azure AI API 提供程序每小时可以在整个站点上接收的请求数。';
$string['enableuserratelimit'] = '设置用户速率限制';
$string['enableuserratelimit_desc'] = '限制每个用户每小时可以向 Azure AI API 提供程序发出的请求数。';
$string['endpoint'] = 'Azure AI API 终结点';
$string['endpoint_desc'] = '按以下格式输入 Azure AI API 的终结点 URL：https：//YOUR_RESOURCE_NAME.openai.azure.com';
$string['globalratelimit'] = '站点范围的最大请求数';
$string['globalratelimit_desc'] = '每小时允许的站点范围请求数';
$string['pluginname'] = 'Azure AI API provider';
$string['privacy:metadata'] = 'Azure AI API provider 程序插件不存储任何个人数据。';
$string['privacy:metadata:aiprovider_azureai:externalpurpose'] = '此信息将发送到 Azure API 以生成响应。您的 Azure AI 帐户设置可能会更改 Microsoft 存储和保留此数据的方式。此插件不会将任何用户数据显式发送到 Microsoft 或存储在 Moodle LMS 中。';
$string['privacy:metadata:aiprovider_azureai:model'] = '用于生成回复的模型';
$string['privacy:metadata:aiprovider_azureai:numberimages'] = '生成图像时：回复中使用的图像数。';
$string['privacy:metadata:aiprovider_azureai:prompttext'] = '用户输入了用于生成回复的文本提示。';
$string['privacy:metadata:aiprovider_azureai:responseformat'] = '生成图像的格式';
$string['userratelimit'] = '每个用户的最大请求数';
$string['userratelimit_desc'] = '每个用户每小时允许的请求数';
