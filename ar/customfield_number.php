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
 * Strings for component 'customfield_number', language 'ar', version '4.5'.
 *
 * @package     customfield_number
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['activitytypes'] = 'أنواع النشاطات';
$string['automaticallypopulated'] = 'تتم تعبئتها تلقائيًا';
$string['crontaskname'] = 'تعبئة الحقول المخصصة للرقم التلقائي';
$string['decimalplaces'] = 'المنازل العشرية';
$string['defaultvalueconfigerror'] = 'القيمة الافتراضية ينبغي أن تكون ما بين القيمتين الصغرى والقصوى';
$string['display'] = 'عرض القالب';
$string['display_help'] = 'كيفية عرض قيمة الحقل. استعمل العناصر النائبة الآتية:

* **{value}** - عرض القيمة بالتنسيق العام (الأرقام ذات الفارزة العائمة مع المراتب العشرية المعرفة في الحقل)
* **$ {value}** - السعر بالدولار
* **{value} hrs** - المدة بالساعات';
$string['displayvalueconfigerror'] = 'العنصر النائب خاطئ';
$string['displaywhenzero'] = 'إعرض عندما يكون صفرًا';
$string['displaywhenzero_help'] = 'كيفية عرض قيمة الحقل عندما تكون "0". على سبيل المثال، في حالة السعر، بإمكانك عرض كلمة "مجانًا" ولكن في حالة المدة، قد ترغب في تركه فارغًا للدلالة على أن المدة غير مقدرة.

أتركه فارغًا إذا لم ترغب بعرض شيء على الإطلاق إذا كانت القيمة "0".';
$string['fieldtype'] = 'نوع الحقل';
$string['fieldtype_help'] = 'إختر نوع الحقل الرقمي المراد ضبطه. بعض الخيارات تتطلب الإدخال يدويًا في صفحة إعدادات المساق، بينما الأخرى تتلقى قيمها تلقائيُا، مثل عدد النشاطات المحددة في المساق.';
$string['genericfield'] = 'حقل عام لأي بيانات رقمية';
$string['headerdisplaysettings'] = 'صيغة العرض';
$string['invalidprovider'] = 'مزود غير صالح';
$string['manualinput'] = 'إدخال يدوي';
$string['maximumvalue'] = 'القيمة القصوى';
$string['maximumvalueerror'] = 'القيمة ينبغي أن تكون أصغر من أو تساوي {$a}';
$string['minimumvalue'] = 'القيمة الصغرى';
$string['minimumvalueconfigerror'] = 'القيمة الصغرى ينبغي أن تكون أصغر من القيمة القصوى';
$string['minimumvalueerror'] = 'القيمة ينبغي أن تكون أكبر من أو تساوي {$a}';
$string['missingrequired'] = 'مُعرَّف العيِّنة أو مُعرَّف الحقل مفقودان';
$string['nofactivities'] = 'عدد النشاطات في المساق';
$string['pluginname'] = 'الرقم';
$string['privacy:metadata'] = 'إن ملحق الحقل المخصص الرقم لا يخزن أي بيانات شخصية.';
$string['specificsettings'] = 'إعدادات حقل الرقم';
