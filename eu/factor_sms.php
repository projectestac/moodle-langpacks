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
 * Strings for component 'factor_sms', language 'eu', version '4.5'.
 *
 * @package     factor_sms
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action:manage'] = 'Kudeatu telefono zenbakia';
$string['action:revoke'] = 'Kendu telefono zenbakia';
$string['addnumber'] = 'Telefono zenbakia';
$string['clientnotfound'] = 'Ez da aurkitu AWS zerbitzuaren bezeroa. Bezeroa \'fully qualified classname\' izan behar da, esaterako \\Aws\\S3\\S3Client';
$string['editphonenumber'] = 'Editatu telefono zenbakia';
$string['editphonenumberinfo'] = 'Kodea jaso ez baduzu edo zenbaki okerra idatzi bazenuen, editatu ezazu zenbakia eta berriro saiatu zaitez.';
$string['error:emptyverification'] = 'Kodea hutsik dago. Berriro saiatu zaitez.';
$string['error:wrongphonenumber'] = 'Emandako telefono zenbakiak ez du baliozko formatu bat.';
$string['error:wrongverification'] = 'Kode okerra. Berriro saiatu zaitez.';
$string['errorawsconection'] = 'Errorea gertatu da AWS zerbitzarira konektatzean: {$a}';
$string['errorsmssent'] = 'Errorea gertatu da zure egiaztapen-kodea duen SMS mezua bidaltzerakoan.';
$string['event:smssent'] = 'SMS mezua bidalita.';
$string['event:smssentdescription'] = '{$a->userid} IDa duen erabiltzaileari egiaztapen-kodea bidali zaio SMS bidez <br> Informazioa: {$a->debuginfo}';
$string['info'] = 'Zuk aukeratutako telefono zenbakian egiaztapen-kodea jaso.';
$string['logindesc'] = '6 digituko kodea duen SMS mezua bidali da telefono zenbaki honetara: {$a}';
$string['loginoption'] = 'Jaso kodea zure telefonoan.';
$string['loginskip'] = 'Ez dut koderik jaso';
$string['loginsubmit'] = 'Jarraitu';
$string['logintitle'] = 'Idatzi zure telefonoan jasotako egiaztapen-kodea';
$string['managefactor'] = 'Kudeatu SMSa';
$string['managefactorbutton'] = 'Kudeatu';
$string['manageinfo'] = 'Autentifikatzeko \'{$a}\' erabiltzen ari zara.';
$string['notification:smsgatewaymigration'] = 'SMS ezarpenak mugitu dira';
$string['notification:smsgatewaymigrationinfo'] = 'SMS azpisistema berri bat dago eskuragarri SMSekin lotutako funtzioak kudeatu eta konfiguratzeko. Zure lehenagoko SMS ezarpenak <a href="{$a}">SMS Atariak</a> orrira migratuak izan dira.';
$string['phonehelp'] = 'Idatzi zure telefono zenbakia (herrialdearen kodea barne) egiaztapen-kode bat jasotzeko.';
$string['pluginname'] = 'SMS telefonoa';
$string['privacy:metadata'] = 'SMS telefonoa faktore-pluginak ez du datu pertsonalik biltzen.';
$string['revokefactorconfirmation'] = 'Kendu \'{$a}\' SMSa?';
$string['settings:aws'] = 'AWS SNS';
$string['settings:aws:key'] = 'Gakoa';
$string['settings:aws:key_help'] = 'Amazon API gakoaren kredentziala.';
$string['settings:aws:region'] = 'Kokapena';
$string['settings:aws:region_help'] = 'Amazon API atariaren kokapena';
$string['settings:aws:secret'] = 'Sekretua';
$string['settings:aws:secret_help'] = 'Amazon API sekretuaren kredentziala.';
$string['settings:aws:usecredchain'] = 'Aurkitu AWS kredentzialak lehenetsitako kredentzial-hornitzailearen katea erabilita';
$string['settings:countrycode'] = 'Herrialdearen kode-zenbakia';
$string['settings:countrycode_help'] = 'Lehenetsitako aurrizkia telefono zenbakiaren hasieran \'+\' zehazten ez duten erabiltzaileentzat.

Ikusi kodeen zerrenda bat hemen: {$a}';
$string['settings:duration'] = 'Baliozkotasunaren iraupena';
$string['settings:duration_help'] = 'Kodea baliozkoa izango den denbora-epea.';
$string['settings:gateway'] = 'SMS Ataria';
$string['settings:gateway_help'] = 'Mezuak bidaltzeko erabili nahi duzun SMS hornitzailea';
$string['settings:heading'] = 'Erabiltzaileek 6 digituko kodea duen SMS bat jasoko dute saioa hasterakoan, eta saioa hasten amaitu ahal izateko kode hori idatzi beharko dute.

Aurretik erabiltzaileek euren telefono zenbakia erregistratu beharko dute.';
$string['settings:setupdesc'] = 'SMSa autentifikazio-faktore gisa erabili ahal izateko, aurretik <a href="{$a}">SMS atari bat konfiguratu behar duzu</a>.';
$string['settings:smsgateway'] = 'SMS ataria';
$string['settings:smsgateway_help'] = 'Aukeratu zerrendako atari bat, edo <a href="{$a}">atari berri bat sortu ezazu</a>.';
$string['setupfactor'] = 'SMS ezarpenak';
$string['setupfactorbutton'] = 'Ezarpenak';
$string['setupsubmitcode'] = 'Gorde';
$string['setupsubmitphone'] = 'Bidali kodea';
$string['smsstring'] = '{$a->code} da zure {$a->fullname} aldi bakarrerako segurtasun-kodea.

@{$a->url} #{$a->code}';
$string['summarycondition'] = 'SMS bidezko aldi bakarrerako segurtasun-kodea erabiltzen';
