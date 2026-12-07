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
 * Strings for component 'customfield_number', language 'zh_cn', version '4.5'.
 *
 * @package     customfield_number
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['activitytypes'] = '活动类型';
$string['automaticallypopulated'] = '自动填充';
$string['crontaskname'] = '填充自动号码自定义字段';
$string['decimalplaces'] = '小数位数';
$string['defaultvalueconfigerror'] = '默认值必须介于最小值和最大值之间';
$string['display'] = '文本显示方式';
$string['display_help'] = '如何显示字段的值。使用以下占位符：

* **{value}** - 以通用格式显示值（在字段中配置小数的浮点数）
* **$ {value}** - 以美元计算的价格
* **{value} hrs** - 以小时为单位的持续时间';
$string['displaywhenzero_help'] = '如何显示字段值为“0”时的值。例如，在价格的情况下，你可以显示“免费”这个词，但在持续时间的情况下，你可能想让它空着，因为这意味着持续时间没有估计。

如果您不想在值设置为“0”时显示任何内容，则将其保留为空。';
$string['fieldtype'] = '字段类型';
$string['fieldtype_help'] = '选择要设置的数字字段的类型。有些选项需要在课程设置页面中手动输入，而其他选项将自动填充值，例如课程中指定活动的数量。';
$string['genericfield'] = '任何数值数据的通用字段';
$string['headerdisplaysettings'] = '显示格式';
$string['manualinput'] = '手动输入';
$string['maximumvalue'] = '最大值';
$string['maximumvalueerror'] = '值必须小于或等于{$a}';
$string['minimumvalue'] = '最小值';
$string['minimumvalueconfigerror'] = '最小值必须小于最大值';
$string['minimumvalueerror'] = '值必须大于或等于{$a}';
$string['missingrequired'] = '缺少实例ID或字段ID';
$string['nofactivities'] = '课程活动的数量';
$string['pluginname'] = '数字';
$string['privacy:metadata'] = '数字自定义字段插件不存储任何个人数据';
$string['specificsettings'] = '数字字段设置';
