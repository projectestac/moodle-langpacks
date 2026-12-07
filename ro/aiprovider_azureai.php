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
 * Strings for component 'aiprovider_azureai', language 'ro', version '4.5'.
 *
 * @package     aiprovider_azureai
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action_apiversion'] = 'Versiune API';
$string['action_deployment'] = 'Deployment ID';
$string['action_deployment_desc'] = 'ID-ul implementării care face legătura cu endpoint-ul API folosit de furnizor pentru această acțiune.';
$string['action_systeminstruction'] = 'Instrucțiuni sistem';
$string['action_systeminstruction_desc'] = 'Această instrucțiune este trimisă modelului AI împreună cu promptul utilizatorului. Editarea acestei instrucțiuni este nerecomandată, cu excepția cazului în care este absolut necesară.';
$string['apikey'] = 'Azure AI API key';
$string['apikey_desc'] = 'Inserați Azure AI API key.';
$string['deployment'] = 'Denumirea API-ului AI Azure implementat';
$string['deployment_desc'] = 'Introduceți denumirea API-ului AI Azure';
$string['enableglobalratelimit'] = 'Setați limita în întreg site-ul';
$string['enableglobalratelimit_desc'] = 'Limitează numărul de cereri pe care furnizorul  de API Azure AI le poate primi în tot site-ul în fiecare oră.';
$string['enableuserratelimit'] = 'Setați limita de solicitări trimise de către utilizator.';
$string['enableuserratelimit_desc'] = 'Limitează numărul de cereri pe care fiecare utilizator la poate face către furnizorul API Azure AI în fiecare oră.';
$string['endpoint'] = 'Azure AI API endpoint';
$string['endpoint_desc'] = 'Introduceți adresa URL a endpoint-ului pentru Azure AI API în următorul format:  https://YOUR_RESOURCE_NAME.openai.azure.com';
$string['globalratelimit'] = 'Număr maxim de solicitări în întreg site-ul';
$string['globalratelimit_desc'] = 'Numărul de solicitări permise per oră.';
$string['pluginname'] = 'Azure AI API provider';
$string['privacy:metadata'] = 'Plugin-ul Azure Ai API provider nu stochează date personale.';
$string['privacy:metadata:aiprovider_azureai:externalpurpose'] = 'Această informație este trimisă la API Azure pentru a se genera un răspuns. Setările contului tău Azure AI pot schimba modul în care Microsoft stochează și reține aceste date. Datele utilizatorului nu sunt trimise în mod explicit către Microsoft sau stocate în Moodle LMS de către acest plugin.';
$string['privacy:metadata:aiprovider_azureai:model'] = 'Modelul folosit pentru generarea răspunsului.';
$string['privacy:metadata:aiprovider_azureai:numberimages'] = 'Când se generează imagini numărul de imagini folosite în răspuns.';
$string['privacy:metadata:aiprovider_azureai:prompttext'] = 'Promptul introdus de utilizator folosit pentru a genera răspunsul.';
$string['privacy:metadata:aiprovider_azureai:responseformat'] = 'Când se generează imagini formatul răspunsului.';
$string['userratelimit'] = 'Număr maxim de solicitări per utilizator';
$string['userratelimit_desc'] = 'Numărul de solicitări permise pe oră, pe utilizator.';
