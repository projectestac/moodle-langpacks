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
 * Strings for component 'aiprovider_azureai', language 'nl', version '4.5'.
 *
 * @package     aiprovider_azureai
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action_apiversion'] = 'API-versie';
$string['action_deployment'] = 'Deployment-ID';
$string['action_deployment_desc'] = 'De deployment-ID die hoort bij het API-eindpunt dat de provider voor deze actie gebruikt.';
$string['action_systeminstruction'] = 'Systeeminstructie';
$string['action_systeminstruction_desc'] = 'Deze instructie wordt samen met de prompt van de gebruiker naar het AI-model gestuurd. Het wordt afgeraden deze instructie te bewerken, tenzij dit absoluut noodzakelijk is.';
$string['apikey'] = 'Azure AI API-sleutel';
$string['apikey_desc'] = 'Voer je Azure AI API-sleutel in.';
$string['deployment'] = 'Deployment-naam van de Azure AI API';
$string['deployment_desc'] = 'Voer de deployment-naam voor je Azure AI API in.';
$string['enableglobalratelimit'] = 'Sitebrede limiet instellen';
$string['enableglobalratelimit_desc'] = 'Beperk het aantal verzoeken dat de Azure AI API-provider per uur voor de hele site mag ontvangen.';
$string['enableuserratelimit'] = 'Gebruikerslimiet instellen';
$string['enableuserratelimit_desc'] = 'Beperk het aantal verzoeken dat elke gebruiker per uur aan de Azure AI API-provider mag doen.';
$string['endpoint'] = 'Azure AI API-eindpunt';
$string['endpoint_desc'] = 'Voer de eindpunt-URL voor je Azure AI API in met de volgende notatie: https://YOUR_RESOURCE_NAME.openai.azure.com';
$string['globalratelimit'] = 'Maximaal aantal sitebrede verzoeken';
$string['globalratelimit_desc'] = 'Het aantal sitebrede verzoeken dat per uur is toegestaan.';
$string['pluginname'] = 'Azure API provider';
$string['privacy:metadata'] = 'De Azure API provider plugin bewaart geen persoonlijke gegevens.';
$string['privacy:metadata:aiprovider_azureai:externalpurpose'] = 'Deze informatie wordt naar de Azure API gestuurd om een antwoord te kunnen genereren. Afhankelijk van de instellingen van je Azure AI-account kan Microsoft deze gegevens anders opslaan en bewaren. Deze plug-in stuurt niet expliciet gebruikersgegevens naar Microsoft en slaat geen gebruikersgegevens op in Moodle LMS.';
$string['privacy:metadata:aiprovider_azureai:model'] = 'Het model dat is gebruikt om het antwoord te genereren.';
$string['privacy:metadata:aiprovider_azureai:numberimages'] = 'Bij het genereren van afbeeldingen: het aantal afbeeldingen dat in het antwoord is gebruikt.';
$string['privacy:metadata:aiprovider_azureai:prompttext'] = 'De door de gebruiker ingevoerde tekstprompt die is gebruikt om het antwoord te genereren.';
$string['privacy:metadata:aiprovider_azureai:responseformat'] = 'Het formaat van het antwoord bij het genereren van afbeeldingen.';
$string['userratelimit'] = 'Maximaal aantal verzoeken per gebruiker';
$string['userratelimit_desc'] = 'Het aantal verzoeken dat per uur per gebruiker is toegestaan.';
