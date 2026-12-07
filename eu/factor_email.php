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
 * Strings for component 'factor_email', language 'eu', version '4.5'.
 *
 * @package     factor_email
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['email:accident'] = 'Ez baduzu e-mail hau eskatu, egin klik Jarraitu estekan saio-hasiera saiakera baliogabetzeko.
Estekan honetan nahi gabe klik egin baduzu, egin klik Utzi estekan eta ez da ekintzarik abiaraziko.';
$string['email:browseragent'] = 'Saiakera honen nabigatzailearen xehetasunak hauek dira: \'{$a}\'';
$string['email:geoinfo'] = 'Eskaera hau gutxi gorabehera kokapen honetan sortu zen:';
$string['email:greeting'] = 'Kaixo, {$a} 👋';
$string['email:ipinfo'] = 'Saio-hasiera eskaeraren xehetasunak:';
$string['email:link'] = 'egiaztatze-esteka';
$string['email:loginlink'] = 'Edo, gailu berean bazaude, erabili {$a} hau.';
$string['email:message'] = 'Hau da zure egiaztatze-kodea {$a->sitename} gunerako ({$a->siteurl}).';
$string['email:originatingip'] = 'Saio-hasiera eskaera hau \'{$a}\' jatorritik egin zen';
$string['email:revokelink'] = 'Zu izan ez bazara, {$a} dezakezu.';
$string['email:revokesuccess'] = 'Kode hau ondo baliogabetu da. Erabiltzaile honen saio guztiak amaitu dira.
E-maila ezingo da faktore gisa erabili kontuaren segurtasuna egiaztatua izan arte.';
$string['email:stoploginlink'] = 'gelditu saio-hasiera saiakera hau';
$string['email:subject'] = 'Hemen duzu zure egiaztatze-kodea';
$string['email:uadescription'] = 'Eskaera honen nabigatzailearen identitatea:';
$string['email:validity'] = 'Kodea behin baino ezin da erabili eta {$a}z baino ez da baliozkoa.';
$string['error:badcode'] = 'Kodea ez da aurkitu. Baliteke esteka hau zaharra izatea, baliteke kode berri bat posta elektronikoz bidali izana, edo kode honekin egindako saiakera ondo joan izana.';
$string['error:parameters'] = 'Orri-parametro ezegokiak';
$string['error:wrongverification'] = 'Kode okerra. Saiatu zaitez berriro.';
$string['event:unauthemail'] = 'Baimendu gabeko e-maila jaso da';
$string['info'] = 'Autentifikatzeko {$a} helbide elektronikoa erabiltzen ari zara. Ezarpen hau zure guneko kudeatzaileak konfiguratu du.';
$string['logindesc'] = '6 digituko kodea bidali berri dugu zure helbide elektronikora: {$a}';
$string['loginoption'] = 'Kode bat posta elektronikoz zuri bidaltzea';
$string['loginskip'] = 'Ez dut koderik jaso';
$string['loginsubmit'] = 'Jarraitu';
$string['logintitle'] = 'Egiaztatu zu zarela helbide elektronikoaren bitartez';
$string['managefactor'] = 'Kudeatu helbide elektronikoa';
$string['manageinfo'] = 'Autentifikatzeko \'{$a}\' erabiltzen ari zara. Ezarpen hau zure guneko kudeatzaileak konfiguratu du.';
$string['pluginname'] = 'E-maila';
$string['privacy:metadata'] = 'E-maila faktore-pluginak ez du datu pertsonalik biltzen';
$string['settings:duration'] = 'Baliozkotasunaren iraupena';
$string['settings:duration_help'] = 'Kodea baliozkoa izango den denbora-tartea';
$string['settings:suspend'] = 'Eten baimendu gabeko kontuak';
$string['settings:suspend_help'] = 'Markatu hau baimendu gabeko e-mail egiaztapena jasoz gero erabiltzaileen kontuak bertan behera uzteko.';
$string['setupfactor'] = 'Konfiguratu helbide elektronikoa';
$string['summarycondition'] = 'baliozko e-mail konfigurazioa dauka';
$string['unauthemail'] = 'Baimenduko gabeko e-maila';
$string['unauthloginattempt'] = '{$a->userid} IDa duen erabiltzaileak baimendu gabeko saio-hasiera saiakera egin du e-mail egiaztapena erabilita {$a->ip} IP helbidetik {$a->useragent} nabigatzaile-agentearekin.';
$string['verificationcode'] = 'Idatzi baieztatze-kodea berresteko';
$string['verificationcode_help'] = 'Baieztatze-kodea zure helbide elektronikora bidali da.';
