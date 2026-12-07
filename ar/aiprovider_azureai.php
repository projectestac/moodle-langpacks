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
 * Strings for component 'aiprovider_azureai', language 'ar', version '4.5'.
 *
 * @package     aiprovider_azureai
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action_apiversion'] = 'إصدار واجهة برمجة التطبيق';
$string['action_deployment'] = 'مُعرَّف النشر';
$string['action_deployment_desc'] = 'مُعرَّف النشر ذي الصلة بنقطة نهاية واجهة برمجة التطبيق التي يستعملها المزود لهذا الإجراء.';
$string['action_systeminstruction'] = 'تعليمات النظام';
$string['action_systeminstruction_desc'] = 'يتم إرسال التعليمات إلى وحدة الذكاء الاصطناعي جنبًا إلى جنب مع النص التلقيني الذي يقدمه المستخدم. تعديل هذه التعليمات أمر غير موصى به ما لم يكن ذلك ضروريًا.';
$string['apikey'] = 'مفتاح واجهة برمجة التطبيق للذكاء الاصطناعي من Azure';
$string['apikey_desc'] = 'أدخل مفتاح واجهة برمجة التطبيق للذكاء الاصطناعي من Azure.';
$string['deployment'] = 'اسم النشر لواجهة برمجة التطبيق للذكاء الاصطناعي من Azure';
$string['deployment_desc'] = 'أدخل اسم النشر لواجهة برمجة التطبيق للذكاء الاصطناعي من Azure.';
$string['enableglobalratelimit'] = 'ضبط حد الطلبات على مستوى الموقع';
$string['enableglobalratelimit_desc'] = 'تقييد عدد الطلبات التي يمكن لمزود واجهة برمجة التطبيق للذكاء الاصطناعي من Azure تلقيها في عموم الموقع لكل ساعة.';
$string['enableuserratelimit'] = 'ضبط حد الطلبات على مستوى المستخدم';
$string['enableuserratelimit_desc'] = 'تقييد عدد الطلبات التي يمكن لكل مستخدم لواجهة برمجة التطبيق للذكاء الاصطناعي من Azure إرسالها إلى المزود لكل ساعة.';
$string['endpoint'] = 'نقطة نهاية مفتاح واجهة برمجة التطبيق للذكاء الاصطناعي من Azure';
$string['endpoint_desc'] = 'أدخل رابط نقطة نهاية مفتاح واجهة برمجة التطبيق للذكاء الاصطناعي من Azure بالصيغة الآتية:
https://YOUR_RESOURCE_NAME.openai.azure.com';
$string['globalratelimit'] = 'أقصى عدد من الطلبات على مستوى الموقع';
$string['globalratelimit_desc'] = 'عدد الطلبات على مستوى الموقع المسموح بها في الساعة.';
$string['pluginname'] = 'مزود واجهة برمجة التطبيق للذكاء الاصطناعي من Azure';
$string['privacy:metadata'] = 'إن ملحق مفتاح واجهة برمجة التطبيق للذكاء الاصطناعي من Azure لا يخزن أي بيانات شخصية.';
$string['privacy:metadata:aiprovider_azureai:externalpurpose'] = 'تم إرسال هذه المعلومات إلى واجهة برمجة التطبيق للذكاء الاصطناعي من Azure من أجل توليد الاستجابة. قد تؤثر إعدادات حسابك في واجهة برمجة التطبيق في Azure على كيفية قيام مايكروسوفت بخزن تلك البيانات والاحتفاظ بها. لم يتم إرسال بيانات المستخدم بصراحة إلى مايكروسوفت أو خزنها في نظام إدارة المحتوى التعليمي مودل من قبل هذا الملحق.';
$string['privacy:metadata:aiprovider_azureai:model'] = 'الوحدة المستعملة لتوليد الاستجابة';
$string['privacy:metadata:aiprovider_azureai:numberimages'] = 'عدد الصور المستعملة في الاستجابة عند توليد الصور.';
$string['privacy:metadata:aiprovider_azureai:prompttext'] = 'النص المدخل من قبل المستخدم المستعمل في توليد الاستجابة';
$string['privacy:metadata:aiprovider_azureai:responseformat'] = 'شكل الاستجابة عند توليد الصور.';
$string['userratelimit'] = 'أقصى عدد من الطلبات لكل مستخدم';
$string['userratelimit_desc'] = 'عدد الطلبات المسموح بها لكل مستخدم في الساعة.';
