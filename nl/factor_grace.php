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
 * Strings for component 'factor_grace', language 'nl', version '4.5'.
 *
 * @package     factor_grace
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['info'] = 'Maakt inloggen mogelijk zonder andere factor gedurende een bepaalde periode.';
$string['pluginname'] = 'Respijtperiode';
$string['preferences'] = 'Gebruiker voorkeuren';
$string['privacy:metadata'] = 'De plug-in voor de respijtperiodefactor slaat geen persoonlijke gegevens op';
$string['redirectsetup'] = 'Je moet de installatie voor meervoudige authenticatie voltooien voordat je verder kunt gaan.';
$string['revokeexpiredfactors'] = 'Verlopen respijtmodus-factoren intrekken';
$string['settings:customwarning'] = 'Waarschuwingsbannerinhoud';
$string['settings:customwarning_help'] = 'Voeg hier inhoud toe om de waarschuwingsmelding te vervangen door aangepaste HTML-inhoud. Als je {timeremaining} in de tekst toevoegt, wordt deze vervangen door de huidige respijtperiode voor de gebruiker, en wordt {setuplink} vervangen door de URL van de instellingenpagina voor de gebruiker.';
$string['settings:forcesetup'] = 'Verplicht tweede factor';
$string['settings:forcesetup_help'] = 'Dwingt een gebruiker naar de voorkeurenpagina om multi-factorauthenticatie in te stellen wanneer de respijt-periode verloopt. Als dit is uitgeschakeld, kunnen gebruikers zich niet verifiëren wanneer de respijtperiode is verstreken.';
$string['settings:graceperiod'] = 'Respijtperiode';
$string['settings:graceperiod_help'] = 'Periode waarin gebruikers toegang hebben tot Moodle zonder geconfigureerde en ingeschakelde factoren';
$string['settings:ignorelist'] = 'Genegeerde factoren';
$string['settings:ignorelist_help'] = 'Respijt geeft geen punten als er andere factoren zijn die gebruikers kunnen gebruiken om zich te authenticeren met multifactor-authenticatie. Eventuele factoren hier worden niet meegeteld bij de beslissing of er punten moeten worden toegekend. Hierdoor kan respijt authenticatie toestaan als een andere factor, zoals e-mail, te kampen heeft met configuratie- of systeemproblemen.';
$string['setupfactors'] = 'Je bevindt je momenteel in de respijtmodus en hebt mogelijk niet genoeg factoren ingesteld om in te loggen zodra de respijtperiode voorbij is.  Ga naar {$a->url} om uw authenticatiestatus te controleren en meer authenticatiefactoren in te stellen. Jouw respijtperiode verloopt over {$a->time}.';
$string['summarycondition'] = 'valt binnen de respijtperiode';
