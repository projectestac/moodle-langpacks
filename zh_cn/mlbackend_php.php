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
 * Strings for component 'mlbackend_php', language 'zh_cn', version '4.5'.
 *
 * @package     mlbackend_php
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['datasetsizelimited'] = '由于数据集的大小，仅对其部分进行了评估。如果您确信您的系统能够处理一个{$a}数据集，请设置$CFG->mlbackend_php_no_memory_limit。';
$string['errorcantloadmodel'] = '模型文件{$a}不存在。在使用该模型进行预测之前，该模型应该经过训练。';
$string['errorlowscore'] = '该评估模型的预测精度不是很高，因此一些预测可能不精确。模型得分={$a->score}，最低得分={$a->minscore}';
$string['errornotenoughdata'] = '没有足够的数据来使用提供的分析区间来评估此模型。';
$string['errornotenoughdatadev'] = '评估结果差异太大。建议收集更多的数据以确保模型是有效的。评估结果标准偏差={$a->deviation}，最大推荐性标准偏差={$a->accepteddeviation}';
$string['errorphp7required'] = 'PHP机器学习后端需要PHP 7';
$string['pluginname'] = '机器学习PHP后端';
$string['privacy:metadata'] = 'PHP机器学习后端插件不存储任何个人数据。';
