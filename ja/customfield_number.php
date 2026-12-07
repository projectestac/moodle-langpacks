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
 * Strings for component 'customfield_number', language 'ja', version '4.5'.
 *
 * @package     customfield_number
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['activitytypes'] = '活動タイプ';
$string['automaticallypopulated'] = '自動入力';
$string['crontaskname'] = '自動番号カスタムフィールドに入力する';
$string['decimalplaces'] = '小数位';
$string['defaultvalueconfigerror'] = 'デフォルト値は最小値と最大値の間にする必要があります。';
$string['display'] = 'テンプレートを表示する';
$string['display_help'] = 'フィールドの値の表示方法です。以下のプレースホルダを使用してください:

* **{value}** - 一般的なフォーマットでの表示値 (フィールドで設定される小数点以下の浮動小数点数)
* **$ {value}** - ドル表示
* **{value} hrs** - 継続時間';
$string['displayvalueconfigerror'] = '無効なプレースホルダです。';
$string['displaywhenzero'] = 'ゼロの表示';
$string['displaywhenzero_help'] = 'フィールドの値が「0」の場合、どのように表示しますか? 例えば価格の場合は「Free」と表示されますが、期間の場合は期間が算定されていないことを意味するため、あなたは空白のままにしておくとよいでしょう。

値が「0」のときに何も表示させたくない場合、空白のままにしてください。';
$string['fieldtype'] = 'フィールドタイプ';
$string['fieldtype_help'] = '設定する数値フィールドのタイプを選択してください。コース設定ページで手動入力が必要な一部のオプションもありますが、コース内の指定された活動数等、自動的に値が入力されるオプションもあります。';
$string['genericfield'] = 'あらゆる数値データ用の汎用フィールド';
$string['headerdisplaysettings'] = '表示フォーマット';
$string['invalidprovider'] = '正しくないプロバイダです。';
$string['manualinput'] = '手動入力';
$string['maximumvalue'] = '最大値';
$string['maximumvalueerror'] = '値は {$a} 以下にする必要があります。';
$string['minimumvalue'] = '最小値';
$string['minimumvalueconfigerror'] = '最小値は最大値より小さくする必要があります。';
$string['minimumvalueerror'] = '値は {$a} 以上にする必要があります。';
$string['missingrequired'] = 'インスタンスIDまたはフィールドIDがありません。';
$string['nofactivities'] = 'コース内活動数';
$string['pluginname'] = '数字';
$string['privacy:metadata'] = '数字カスタムフィールドはいかなる個人データも保存しません。';
$string['specificsettings'] = '数字フィールド設定';
