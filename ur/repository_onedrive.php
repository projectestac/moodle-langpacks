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
 * Strings for component 'repository_onedrive', language 'ur', version '4.5'.
 *
 * @package     repository_onedrive
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['access'] = 'رسائی';
$string['both'] = 'اندرونی اور بیرونی';
$string['cachedef_folder'] = 'سسٹم اکاؤنٹ میں فولڈرز کے لیے OneDrive فائل آئی ڈی';
$string['configplugin'] = 'OneDrive پلگ ان کو ترتیب دیں';
$string['confirmimportskydrive'] = 'کیا آپ واقعی Microsoft SkyDrive ریپوزٹری سے Microsoft OneDrive ریپوزٹری میں تمام فائلیں درآمد کرنا چاہتے ہیں؟ مائیکروسافٹ OneDrive ریپوزٹری کو پہلے کی طرح کام جاری رکھنے کے لیے درآمد شدہ فائلوں کے لیے کنفیگر اور کام کرنا چاہیے۔ انتباہ: اس کارروائی کو کالعدم نہیں کیا جا سکتا!';
$string['defaultreturntype'] = 'ڈیفالٹ واپسی کی قسم';
$string['external'] = 'بیرونی (صرف لنکس موڈل میں محفوظ ہیں)';
$string['fileoptions'] = 'واپس کی گئی فائلوں کی اقسام اور ڈیفالٹس یہاں قابل ترتیب ہیں۔ نوٹ کریں کہ بیرونی طور پر منسلک تمام فائلوں کو اپ ڈیٹ کیا جائے گا تاکہ مالک موڈل سسٹم اکاؤنٹ ہو۔';
$string['importskydrivefiles'] = 'مائیکروسافٹ اسکائی ڈرائیو ریپوزٹری سے فائلیں درآمد کریں';
$string['internal'] = 'اندرونی (موڈل میں محفوظ فائلیں)';
$string['issuer'] = 'OAuth 2 سروس';
$string['issuer_help'] = 'OAuth 2 سروس کو منتخب کریں جو OneDrive API سے بات کرنے کے لیے کنفیگر کی گئی ہے۔ اگر سروس ابھی تک موجود نہیں ہے، تو آپ کو اسے بنانے کی ضرورت ہوگی۔';
$string['mysitenotfound'] = 'آپ نے پہلے کبھی OneDrive میں لاگ ان نہیں کیا ہے۔ OneDrive کو موڈل کے ساتھ استعمال کرنے سے پہلے آپ کو کم از کم ایک بار لاگ ان کرنا چاہیے۔';
$string['oauth2serviceslink'] = '<a href="{$a}" title="Link to OAuth 2 services configuration">OAuth 2 سروسز کنفیگریشن</a>';
$string['onedrive:view'] = 'OneDrive ریپوزٹری دیکھیں';
$string['owner'] = 'زیر ملکیت: {$a}';
$string['pluginname'] = 'مائیکروسافٹ OneDrive';
$string['privacy:metadata:repository_onedrive'] = 'مائیکروسافٹ ون ڈرائیو ریپوزٹری عارضی رسائی گرانٹس کو اسٹور کرتی ہے، اور صارف کے ڈیٹا کو موڈل سے ریموٹ سسٹم میں منتقل کرتی ہے۔';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:itemid'] = 'Microsoft OneDrive ایک عارضی رسائی گرانٹ آئٹم آئی ڈی کے ساتھ۔';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:permissionid'] = 'مائیکروسافٹ OneDrive عارضی رسائی گرانٹ کی اجازت آئی ڈی۔';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:timecreated'] = 'مائیکروسافٹ OneDrive عارضی رسائی گرانٹ تخلیق کی تاریخ/وقت۔';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:timemodified'] = 'مائیکروسافٹ OneDrive عارضی رسائی گرانٹ ترمیم کی تاریخ/وقت۔';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:usermodified'] = 'Microsoft OneDrive کی عارضی رسائی گرانٹ میں ترمیم کرنے والے صارف کی آئی ڈی۔';
$string['privacy:metadata:repository_onedrive:searchtext'] = 'مائیکروسافٹ OneDrive ریپوزٹری صارف کی تلاش کے متن کا استفسار۔';
$string['removetempaccesstask'] = 'کنٹرول شدہ لنکس سے عارضی تحریری رسائی کو ہٹا دیں';
$string['searchfor'] = 'تلاش کریں {$a}';
$string['servicenotenabled'] = 'رسائی کنفیگر نہیں ہے۔';
$string['skydrivefilesexist'] = 'مائیکروسافٹ اسکائی ڈرائیو ریپوزٹری میں فائلیں پائی گئیں۔ اس ذخیرہ کو مائیکروسافٹ نے فرسودہ کر دیا ہے، تاہم فائلیں مائیکروسافٹ OneDrive ریپوزٹری میں درآمد کی جا سکتی ہیں۔';
$string['skydrivefilesimported'] = 'تمام فائلیں مائیکروسافٹ SkyDrive ذخیرہ سے درآمد کی گئی تھیں۔';
$string['skydrivefilesnotimported'] = 'مائیکروسافٹ اسکائی ڈرائیو ریپوزٹری سے کچھ فائلیں درآمد نہیں کی جا سکتیں۔';
$string['supportedreturntypes'] = 'تائید شدہ فائلیں';
