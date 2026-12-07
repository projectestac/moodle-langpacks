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
 * Strings for component 'aiprovider_openai', language 'lt', version '4.5'.
 *
 * @package     aiprovider_openai
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action:generate_image:endpoint'] = 'API galinis taškas';
$string['action:generate_image:model'] = 'DI modelis';
$string['action:generate_image:model_desc'] = 'Modelis, naudojamas paveikslėliams generuoti pagal naudotojo užklausas.';
$string['action:generate_text:endpoint'] = 'API galinis taškas';
$string['action:generate_text:model'] = 'DI modelis';
$string['action:generate_text:model_desc'] = 'Modelis, naudojamas teksto atsakymui sukurti.';
$string['action:generate_text:systeminstruction'] = 'Sistemos instrukcija';
$string['action:generate_text:systeminstruction_desc'] = 'Ši instrukcija siunčiama DI modeliui kartu su naudotojo užklausa. Šios instrukcijos redaguoti nerekomenduojama, nebent tai būtina.';
$string['action:summarise_text:endpoint'] = 'API galinis taškas';
$string['action:summarise_text:model'] = 'DI modelis';
$string['action:summarise_text:model_desc'] = 'Pateiktam tekstui apibendrinti naudojamas modelis.';
$string['action:summarise_text:systeminstruction'] = 'Sistemos instrukcija';
$string['action:summarise_text:systeminstruction_desc'] = 'Ši instrukcija siunčiama DI modeliui kartu su naudotojo užklausa. Šios instrukcijos redaguoti nerekomenduojama, nebent tai būtina.';
$string['apikey'] = 'OpenAI API raktas';
$string['apikey_desc'] = 'Raktą gaukite <a href="https://platform.openai.com/account/api-keys">OpenAI Platform API raktų</a> puslapyje.';
$string['enableglobalratelimit'] = 'Nustatyti visos svetainės užklausų dažnio ribą';
$string['enableglobalratelimit_desc'] = 'Apriboti užklausų, kurias OpenAI API teikėjas gali gauti visoje svetainėje per valandą, skaičių.';
$string['enableuserratelimit'] = 'Nustatyti naudotojo užklausų dažnio ribą';
$string['enableuserratelimit_desc'] = 'Apriboti užklausų, kurias kiekvienas naudotojas gali pateikti „OpenAI API“ teikėjui per valandą, skaičių.';
$string['globalratelimit'] = 'Didžiausias visos svetainės užklausų skaičius';
$string['globalratelimit_desc'] = 'Per valandą leidžiamų visos svetainės užklausų skaičius.';
$string['orgid'] = '„OpenAI“ organizacijos ID';
$string['orgid_desc'] = 'OpenAI organizacijos ID gaukite savo <a href="https://platform.openai.com/account/org-settings">OpenAI Platform paskyroje</a>.';
$string['pluginname'] = 'OpenAI API teikėjas';
$string['privacy:metadata'] = '„OpenAI API“ teikėjo papildinys nesaugo jokių asmens duomenų.';
$string['privacy:metadata:aiprovider_openai:externalpurpose'] = 'Ši informacija siunčiama į OpenAI API, kad būtų sugeneruotas atsakymas. Jūsų OpenAI paskyros nustatymai gali turėti įtakos tam, kaip OpenAI saugo ir išlaiko šiuos duomenis. Šis papildinys aiškiai nesiunčia jokių naudotojo duomenų į OpenAI ir jų nesaugo „Moodle LMS“.';
$string['privacy:metadata:aiprovider_openai:model'] = 'Modelis, pagal kurį gautas atsakymas.';
$string['privacy:metadata:aiprovider_openai:numberimages'] = 'Atsakyme naudojamų paveiksliukų skaičius generuojant paveiksliukus.';
$string['privacy:metadata:aiprovider_openai:prompttext'] = 'Naudotojo įvesta teksto užklausa, naudojama atsakymui generuoti.';
$string['privacy:metadata:aiprovider_openai:responseformat'] = 'Atsakymo formatas generuojant paveiksliukus.';
$string['userratelimit'] = 'Didžiausias vieno naudotojo užklausų skaičius';
$string['userratelimit_desc'] = 'Per valandą vienam naudotojui leidžiamų užklausų skaičius.';
