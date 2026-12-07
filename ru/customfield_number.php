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
 * Strings for component 'customfield_number', language 'ru', version '4.5'.
 *
 * @package     customfield_number
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['activitytypes'] = 'Типы активных элементов';
$string['automaticallypopulated'] = 'Заполняется автоматически';
$string['crontaskname'] = 'Автоматическое заполнение числовых настраиваемых полей';
$string['decimalplaces'] = 'Десятичные знаки';
$string['defaultvalueconfigerror'] = 'Значение по умолчанию должно находиться между минимальным и максимальным значением.';
$string['display'] = 'Показать шаблон';
$string['display_help'] = 'Как отобразить значение поля. Используйте следующие заполнители:

* **{value}** - отобразить значение в общем формате (плавающее с десятичными, настроенными в поле)
* **$ {value}** - цена в долларах
* **{value} hrs** - длительность в часах';
$string['displayvalueconfigerror'] = 'Неверный заполнитель';
$string['displaywhenzero'] = 'Отображение при нуле';
$string['displaywhenzero_help'] = 'Что отобразить в поле, если его значение равно «0». Например, в случае цены вы можете отобразить слово «Бесплатно», а в случае продолжительности вы можете оставить его пустым - это означает, что продолжительность не была определена.

Оставьте пустым, если вы вообще не хотите ничего отображать, если значение равно «0».';
$string['fieldtype'] = 'Тип поля';
$string['fieldtype_help'] = 'Выберите тип числового поля, который необходимо задать. Некоторые параметры требуют ручного ввода на странице настроек курса, в то время как другие будут автоматически заполнять значения, например, количество определенных активных элементов в курсе.';
$string['genericfield'] = 'Универсальное поле для любых числовых данных';
$string['headerdisplaysettings'] = 'Формат отображения';
$string['invalidprovider'] = 'Неверный поставщик';
$string['manualinput'] = 'Ввод вручную';
$string['maximumvalue'] = 'Максимальное значение';
$string['maximumvalueerror'] = 'Значение должно быть меньше или равно {$a}';
$string['minimumvalue'] = 'Минимальное значение';
$string['minimumvalueconfigerror'] = 'Минимальное значение должно быть меньше максимального';
$string['minimumvalueerror'] = 'Значение должно быть больше или равно {$a}';
$string['missingrequired'] = 'Отсутствует ID экземпляра или ID поля';
$string['nofactivities'] = 'Количество элементов в курсе';
$string['pluginname'] = 'Число';
$string['privacy:metadata'] = 'Плагин настраиваемого числового поля не хранит никаких персональных данных.';
$string['specificsettings'] = 'Настройки числового поля';
