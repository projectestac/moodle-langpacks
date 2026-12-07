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
 * Strings for component 'repository_nextcloud', language 'sv', version '4.5'.
 *
 * @package     repository_nextcloud
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['both'] = 'Internt och externt';
$string['cannotconnect'] = 'Det gick inte att autentisera användaren. Logga in och ladda sedan upp filen.';
$string['chooseissuer'] = 'Utfärdare';
$string['chooseissuer_help'] = 'För att lägga till en ny utfärdare, gå till <em>Hantera webbplats / Server / OAuth 2-tjänster</em>.';
$string['configplugin'] = 'Nextcloud-konfiguration';
$string['configuration_exception'] = 'Ett fel uppstod i konfigurationen av OAuth 2-klienten: {$a}';
$string['contactadminwith'] = 'Det gick inte att köra den begärda åtgärden. Om detta händer upprepade gånger kontaktar du webbplatsadministratören med följande ytterligare information:<br>"<i>{$a}</i>"';
$string['couldnotmove'] = 'Det gick inte att flytta den begärda filen i mappen {$a}.';
$string['defaultreturntype'] = 'Standardreturtyp';
$string['endpointnotdefined'] = 'Ändpunkten {$a} är inte angiven.';
$string['external'] = 'Externt (enbart länkar lagrade i Moodle)';
$string['externalpubliclinkwarning'] = '<strong>Varning!</strong> Den här filen kommer att bli publik.';
$string['filenotaccessed'] = 'Det gick inte att komma åt den begärda filen. Kontrollera om du har valt en giltig fil och du är autentiserad med rätt konto.';
$string['fileoptions'] = 'Typerna och standardvärdena för returnerade filer kan konfigureras här. Observera att alla filer som länkas externt kommer att uppdateras så att ägaren är Moodle-systemkontot.';
$string['foldername'] = 'Namn på mappen som skapats i Nextcloud-användarnas privata utrymme som innehåller alla åtkomststyrda länkar.';
$string['foldername_help'] = 'För att säkerställa att användarna hittar filer som delas med dem sparas resurser i en specifik katalog.

Den här inställningen bestämmer namnet på katalogen. Vi rekommenderar att du väljer ett namn som är associerat med Moodle-instansen.';
$string['internal'] = 'Internt (filer lagrade i Moodle)';
$string['invalidresponse'] = 'Ogiltigt svar från servern.';
$string['issuervalidation_invalid'] = 'För närvarande är {$a}-utfärdaren aktiv, men den implementerar inte alla nödvändiga slutpunkter. Lagringsplatsen kommer inte att gå att använda.';
$string['issuervalidation_valid'] = 'För närvarande är {$a}-utfärdaren aktiv.';
$string['issuervalidation_without'] = 'Du har ännu inte valt en Nextcloud-server som OAuth 2-utfärdare.';
$string['nextcloud'] = 'Nextcloud';
$string['nextcloud:view'] = 'Visa Nextcloud';
$string['no_right_issuers'] = 'Ingen av de befintliga utfärdarna implementerar alla nödvändiga slutpunkter. Registrera en lämplig utfärdare.';
$string['noclientconnection'] = 'OAuth-klienterna kunde inte anslutas.';
$string['notauthorized'] = 'Du har inte behörighet att utföra denna begäran. Se till att du är autentiserad med rätt konto.';
$string['oauth2serviceslink'] = '<a href="{$a}" title="Länk till OAuth 2-tjänstekonfiguration">OAuth 2-tjänstekonfiguration</a>';
$string['pathnotcreated'] = 'Katalogsökvägen {$a} kunde inte skapas i systemkontot.';
$string['pluginname'] = 'Nextcloud';
$string['pluginname_help'] = 'Nextcloud lagring';
$string['privacy:metadata'] = 'Pluginmodulen Nextcloud lagrar ingen personinformation, men överför användardata från Moodle till fjärrsystemet.';
$string['request_exception'] = 'En begäran till {$a->instance} misslyckades. {$a->errormessage}';
$string['requestnotexecuted'] = 'Det gick inte att utföra begäran. Om detta händer upprepade gånger kontaktar du webbplatsadministratören.';
$string['right_issuers'] = 'Följande utfärdare implementerar alla nödvändiga slutpunkter: <br />{$a}';
$string['supportedreturntypes'] = 'Filer som stöds';
