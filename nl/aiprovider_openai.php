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
 * Strings for component 'aiprovider_openai', language 'nl', version '4.5'.
 *
 * @package     aiprovider_openai
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action:generate_image:endpoint'] = 'API-eindpunt';
$string['action:generate_image:model'] = 'AI-model';
$string['action:generate_image:model_desc'] = 'Het model dat wordt gebruikt om afbeeldingen te genereren op basis van gebruikersprompts.';
$string['action:generate_text:endpoint'] = 'API-eindpunt';
$string['action:generate_text:model'] = 'AI-model';
$string['action:generate_text:model_desc'] = 'Het model dat wordt gebruikt om het tekstantwoord te genereren.';
$string['action:generate_text:systeminstruction'] = 'Systeeminstructie';
$string['action:generate_text:systeminstruction_desc'] = 'Deze instructie wordt samen met de prompt van de gebruiker naar het AI-model gestuurd. Het wordt afgeraden deze instructie te bewerken, tenzij dit absoluut noodzakelijk is.';
$string['action:summarise_text:endpoint'] = 'API-eindpunt';
$string['action:summarise_text:model'] = 'AI-model';
$string['action:summarise_text:model_desc'] = 'Het model dat wordt gebruikt om de opgegeven tekst samen te vatten.';
$string['action:summarise_text:systeminstruction'] = 'Systeeminstructie';
$string['action:summarise_text:systeminstruction_desc'] = 'Deze instructie wordt samen met de prompt van de gebruiker naar het AI-model gestuurd. Het wordt afgeraden deze instructie te bewerken, tenzij dit absoluut noodzakelijk is.';
$string['apikey'] = 'OpenAI API-sleutel';
$string['apikey_desc'] = 'Haal een sleutel op via <a href="https://platform.openai.com/account/api-keys">API-sleutels op het OpenAI Platform</a>.';
$string['enableglobalratelimit'] = 'Sitebrede limiet instellen';
$string['enableglobalratelimit_desc'] = 'Beperk het aantal verzoeken dat de OpenAI API-provider per uur voor de hele site mag ontvangen.';
$string['enableuserratelimit'] = 'Gebruikerslimiet instellen';
$string['enableuserratelimit_desc'] = 'Beperk het aantal verzoeken dat elke gebruiker per uur aan de OpenAI API-provider mag doen.';
$string['globalratelimit'] = 'Maximaal aantal sitebrede verzoeken';
$string['globalratelimit_desc'] = 'Het aantal sitebrede verzoeken dat per uur is toegestaan.';
$string['orgid'] = 'OpenAI-organisatie-ID';
$string['orgid_desc'] = 'Haal een OpenAI-organisatie-ID op via je <a href="https://platform.openai.com/account/org-settings">OpenAI Platform-account</a>.';
$string['pluginname'] = 'OpenAI API provider';
$string['privacy:metadata'] = 'De OpenAI API-providerplug-in slaat geen persoonsgegevens op.';
$string['privacy:metadata:aiprovider_openai:externalpurpose'] = 'Deze informatie wordt naar de OpenAI API gestuurd om een antwoord te kunnen genereren. Afhankelijk van de instellingen van je OpenAI-account kan OpenAI deze gegevens anders opslaan en bewaren. Deze plug-in stuurt niet expliciet gebruikersgegevens naar OpenAI en slaat geen gebruikersgegevens op in Moodle LMS.';
$string['privacy:metadata:aiprovider_openai:model'] = 'Het model dat is gebruikt om het antwoord te genereren.';
$string['privacy:metadata:aiprovider_openai:numberimages'] = 'Bij het genereren van afbeeldingen: het aantal afbeeldingen dat in het antwoord is gebruikt.';
$string['privacy:metadata:aiprovider_openai:prompttext'] = 'De door de gebruiker ingevoerde tekstprompt die is gebruikt om het antwoord te genereren.';
$string['privacy:metadata:aiprovider_openai:responseformat'] = 'Het formaat van het antwoord bij het genereren van afbeeldingen.';
$string['userratelimit'] = 'Maximaal aantal verzoeken per gebruiker';
$string['userratelimit_desc'] = 'Het aantal verzoeken dat per uur per gebruiker is toegestaan.';
