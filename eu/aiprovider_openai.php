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
 * Strings for component 'aiprovider_openai', language 'eu', version '4.5'.
 *
 * @package     aiprovider_openai
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action:generate_image:endpoint'] = 'APIaren amaiera-puntua';
$string['action:generate_image:model'] = 'AA eredua';
$string['action:generate_image:model_desc'] = 'Erabiltzaileen testu-sarreretatik irudiak sortzeko erabilitako eredua.';
$string['action:generate_text:endpoint'] = 'APIaren amaiera-puntua';
$string['action:generate_text:model'] = 'AA eredua';
$string['action:generate_text:model_desc'] = 'Testuzko erantzunak sortzeko erabilitako eredua.';
$string['action:generate_text:systeminstruction'] = 'Sistemarentzako agindua';
$string['action:generate_text:systeminstruction_desc'] = 'Agindu hau erabiltzailearen testu-sarrerarekin batera AA ereduari bidaltzen zaio. Agindu hau editatzea ez da gomendagarria ezinbestekoa ez bada.';
$string['action:summarise_text:endpoint'] = 'APIaren amaiera-puntua';
$string['action:summarise_text:model'] = 'AA eredua';
$string['action:summarise_text:model_desc'] = 'Emandako testua laburtzeko erabilitako eredua.';
$string['action:summarise_text:systeminstruction'] = 'Sistemarentzako agindua';
$string['action:summarise_text:systeminstruction_desc'] = 'Agindu hau erabiltzailearen testu-sarrerarekin batera AA ereduari bidaltzen zaio. Agindu hau editatzea ez da gomendagarria ezinbestekoa ez bada.';
$string['apikey'] = 'OpenAI APIaren gakoa';
$string['apikey_desc'] = 'Eskuratu gako bat zure <a href="https://platform.openai.com/account/api-keys">OpenAI API gakoetatik</a>.';
$string['enableglobalratelimit'] = 'Zehaztu gune mailako ratio-muga';
$string['enableglobalratelimit_desc'] = 'Mugatu OpenAI API hornitzaileari gune mailan orduero egin daitekeen eskaera kopurua.';
$string['enableuserratelimit'] = 'Zehaztu erabiltzaileko ratio-muga';
$string['enableuserratelimit_desc'] = 'Mugatu OpenAI API hornitzaileari erabiltzaile bakoitzak orduero egin dezakeen eskaera kopurua.';
$string['globalratelimit'] = 'Gune mailako gehieneko eskaera kopurua';
$string['globalratelimit_desc'] = 'Gune mailan orduero baimendutako gehieneko eskaera kopurua.';
$string['orgid'] = 'OpenAI erakundearen IDa';
$string['orgid_desc'] = 'Eskuratu zure OpenAI erakundearen IDa zure <a href="https://platform.openai.com/account/org-settings">OpenAI kontutik</a>.';
$string['pluginname'] = 'OpenAI API hornitzailea';
$string['privacy:metadata'] = 'OpenAI API Hornitzailea pluginak ez du datu pertsonalik biltzen.';
$string['privacy:metadata:aiprovider_openai:externalpurpose'] = 'Informazio hau OpenAI APIra bidaltzen da erantzun bat sortzeko. Zure OpenAI kontuaren ezarpenek OpenAI-k datu hauek gorde eta mantentzeko irizpideak aldatu dezakete. OpenAI-era ez da erabiltzaile-daturik esplizituki bidaltzen, eta plugin honen bitartez Moodle LMSan gordetzen ere.';
$string['privacy:metadata:aiprovider_openai:model'] = 'Testuzko erantzunak sortzeko erabilitako eredua.';
$string['privacy:metadata:aiprovider_openai:numberimages'] = 'Irudiak sortzerakoan, erantzunean erabilitako irudi kopurua.';
$string['privacy:metadata:aiprovider_openai:prompttext'] = 'Erantzuna sortzeko erabiltzaileak erabilitako testu-sarrera.';
$string['privacy:metadata:aiprovider_openai:responseformat'] = 'Erantzunaren formatua irudiak sortzerakoan.';
$string['userratelimit'] = 'Erabiltzaileko gehieneko eskaera kopurua';
$string['userratelimit_desc'] = 'Erabiltzaileko orduero baimendutako gehieneko eskaera kopurua.';
