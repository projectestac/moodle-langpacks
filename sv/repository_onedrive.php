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
 * Strings for component 'repository_onedrive', language 'sv', version '4.5'.
 *
 * @package     repository_onedrive
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['access'] = 'Åtkomst';
$string['both'] = 'Interna och externa';
$string['cachedef_folder'] = 'OneDrive fil-id:n för kataloger under systemkontot';
$string['configplugin'] = 'Konfigurera OneDrive-plugin';
$string['confirmimportskydrive'] = 'Vill du importera alla filer från Microsoft SkyDrive till Microsoft OneDrive? Microsoft OneDrive måste konfigureras och fungera för att importerade filer ska fortsätta fungera som tidigare. Varning: Den här åtgärden kan inte ångras!';
$string['defaultreturntype'] = 'Standardreturtyp';
$string['external'] = 'Externa (endast länkar sparade i Moodle)';
$string['fileoptions'] = 'Typerna och standardvärdena för returnerade filer kan konfigureras här. Observera att alla filer som länkas externt kommer att uppdateras så att ägaren är Moodle-systemkontot.';
$string['importskydrivefiles'] = 'Importera filer från Microsoft SkyDrive';
$string['internal'] = 'Interna (filer lagrade i Moodle)';
$string['issuer'] = 'OAuth 2-tjänst';
$string['issuer_help'] = 'Välj OAuth 2-tjänsten som är konfigurerad för att kommunicera med OneDrive-API:t. Om tjänsten inte finns ännu måste du skapa den.';
$string['mysitenotfound'] = 'Du har aldrig loggat in på OneDrive tidigare. Du måste logga in på OneDrive minst en gång innan den kan användas med Moodle.';
$string['oauth2serviceslink'] = '<a href="{$a}" title="Länk till OAuth 2-tjänstekonfiguration">OAuth 2-tjänstekonfiguration</a>';
$string['onedrive:view'] = 'Visa innehåll i OneDrive';
$string['owner'] = 'Ägs av: {$a}';
$string['pluginname'] = 'Microsoft OneDrive';
$string['privacy:metadata:repository_onedrive'] = 'Pluginmodulen Microsoft OneDrive lagrar ingen personinformation, men överför användardata från Moodle till fjärrsystemet.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:itemid'] = 'Microsoft OneDrive med ett tillfälligt beviljat behörighets-ID.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:permissionid'] = 'Det tillfälligt beviljade OneDrive behörighets-ID:t.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:timecreated'] = 'Skapandetidpunkt för det tillfälligt beviljade OneDrive behörighets-ID:t.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:timemodified'] = 'Ändringstidpunkt för det tillfälligt beviljade OneDrive behörighets-ID:t.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:usermodified'] = 'ID för användaren som ändrar det tillfälligt beviljade OneDrive behörighets-ID:t.';
$string['privacy:metadata:repository_onedrive:searchtext'] = 'Sökfrågetexten i användarens sökning i OneDrive.';
$string['removetempaccesstask'] = 'Ta bort tillfällig skrivbehörighet från kontrollerade länkar';
$string['searchfor'] = 'Sök efter {$a}';
$string['servicenotenabled'] = 'Åtkomst ej konfigurerad.';
$string['skydrivefilesexist'] = 'Microsoft SkyDrive-lagring är aktiverad men stöds inte längre. Om du planerar att migrera från SkyDrive till en annan lagring måste du göra detta <strong>innan</strong> uppgradering till Moodle 4.4. Efter denna version kommer det inte längre vara möjligt att importera dem och de kommer då gå förlorade.';
$string['skydrivefilesimported'] = 'Alla filerna importerades från Microsoft SkyDrive.';
$string['skydrivefilesnotimported'] = 'Några av filerna kunde inte importeras från Microsoft SkyDrive.';
$string['supportedreturntypes'] = 'Filer som stöds';
