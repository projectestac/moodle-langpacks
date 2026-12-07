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
 * Strings for component 'ltiservice_gradebookservices', language 'sv', version '4.5'.
 *
 * @package     ltiservice_gradebookservices
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['alwaysgs'] = 'Använd den här tjänsten för synkronisering av betyg och kolumnhantering';
$string['grade_synchronization'] = 'IMS LTI tilldelnings- och betygstjänster';
$string['grade_synchronization_help'] = 'Om IMS LTI tilldelnings- och betygstjänster ska användas för att synkronisera resultat i stället för tjänsten <em>Grundläggande resultat</em>.

* **Använd inte den här tjänsten** - Grundläggande resultatfunktioner och konfiguration kommer att användas
* **Använd den här tjänsten endast för resultatsynkronisering** - Tjänsten fyller i resultat i en redan befintlig betygsbokskolumn, men den kan inte skapa nya kolumner
* **Använd den här tjänsten för synkronisering av betyg och kolumnhantering** - Tjänsten kommer att kunna skapa och uppdatera betygsbokskolumner och hantera resultat.';
$string['ltiservice_gradebookservices'] = 'IMS LTI tilldelnings- och betygstjänster';
$string['modulename'] = 'LTI-betyg';
$string['nevergs'] = 'Använd inte den här tjänsten';
$string['partialgs'] = 'Använd endast den här tjänsten för att synkronisera betyg';
$string['pluginname'] = 'LTI tilldelnings- och betygstjänster';
$string['privacy:metadata:externalpurpose'] = 'Den här informationen skickas vidare till en extern LTI-tjänsteleverantör.';
$string['privacy:metadata:feedback'] = 'Återkopplingen till användaren för den här LTI-aktiviteten.';
$string['privacy:metadata:grade'] = 'Betyget som erhölls i Moodle för denna LTI-aktivitet.';
$string['privacy:metadata:maxgrade'] = 'Maxbetyg som kan erhållas för denna LTI-aktivitet.';
$string['privacy:metadata:timemodified'] = 'Tidpunkt för senaste betygsuppdatering';
$string['privacy:metadata:userid'] = 'ID för användaren av LTI-konsumenten.';
$string['taskcleanup'] = 'LTI - Rensning av tabeller för tilldelnings- och betygstjänster';
