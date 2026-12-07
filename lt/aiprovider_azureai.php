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
 * Strings for component 'aiprovider_azureai', language 'lt', version '4.5'.
 *
 * @package     aiprovider_azureai
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action_apiversion'] = 'API versija';
$string['action_deployment'] = 'Diegimo ID';
$string['action_deployment_desc'] = 'Diegimo ID, susijęs su API galiniu tašku, kurį paslaugos teikėjas naudoja šiam veiksmui.';
$string['action_systeminstruction'] = 'Sistemos instrukcija';
$string['action_systeminstruction_desc'] = 'Ši instrukcija siunčiama DI modeliui kartu su naudotojo užklausa. Šios instrukcijos redaguoti nerekomenduojama, nebent tai būtina.';
$string['apikey'] = 'Azure AI API raktas';
$string['apikey_desc'] = 'Įveskite Azure AI API raktą.';
$string['deployment'] = '„Azure AI API“ diegimo pavadinimas';
$string['deployment_desc'] = 'Įveskite „Azure AI API“ diegimo pavadinimą.';
$string['enableglobalratelimit'] = 'Nustatyti visos svetainės užklausų dažnio ribą';
$string['enableglobalratelimit_desc'] = 'Apriboti užklausų, kurias „Azure AI API“ teikėjas gali gauti visoje svetainėje per valandą, skaičių.';
$string['enableuserratelimit'] = 'Nustatyti naudotojo užklausų dažnio ribą';
$string['enableuserratelimit_desc'] = 'Apriboti užklausų, kurias kiekvienas naudotojas gali pateikti „Azure AI API“ teikėjui per valandą, skaičių.';
$string['endpoint'] = 'Azure AI API galinis taškas';
$string['endpoint_desc'] = 'Įveskite savo Azure AI API galinio taško URL tokiu formatu: https://YOUR_RESOURCE_NAME.openai.azure.com';
$string['globalratelimit'] = 'Didžiausias visos svetainės užklausų skaičius';
$string['globalratelimit_desc'] = 'Per valandą leidžiamų visos svetainės užklausų skaičius.';
$string['pluginname'] = 'Azure AI API teikėjas';
$string['privacy:metadata'] = 'Azure AI API teikėjo papildinys nesaugo jokių asmens duomenų.';
$string['privacy:metadata:aiprovider_azureai:externalpurpose'] = 'Ši informacija siunčiama į Azure API, kad būtų sugeneruotas atsakymas. Jūsų Azure AI paskyros nustatymai gali turėti įtakos tam, kaip Microsoft saugo ir išlaiko šiuos duomenis. Šis papildinys aiškiai nesiunčia jokių naudotojo duomenų į Microsoft ir jų nesaugo „Moodle LMS“.';
$string['privacy:metadata:aiprovider_azureai:model'] = 'Modelis, pagal kurį gautas atsakymas.';
$string['privacy:metadata:aiprovider_azureai:numberimages'] = 'Atsakyme naudojamų paveiksliukų skaičius generuojant paveiksliukus.';
$string['privacy:metadata:aiprovider_azureai:prompttext'] = 'Naudotojo įvesta teksto užklausa, naudojama atsakymui generuoti.';
$string['userratelimit'] = 'Didžiausias vieno naudotojo užklausų skaičius';
$string['userratelimit_desc'] = 'Per valandą vienam naudotojui leidžiamų užklausų skaičius.';
