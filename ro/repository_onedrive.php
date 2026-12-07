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
 * Strings for component 'repository_onedrive', language 'ro', version '4.5'.
 *
 * @package     repository_onedrive
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['access'] = 'Acces';
$string['both'] = 'Intern și extern';
$string['cachedef_folder'] = 'ID-uri de fișiere OneDrive pentru dosare din contul de sistem';
$string['configplugin'] = 'Configurați plugin-ul OneDrive';
$string['confirmimportskydrive'] = 'Sigur doriți să importați toate fișierele din depozitul Microsoft SkyDrive în depozitul Microsoft OneDrive? Depozitul Microsoft OneDrive trebuie să fie configurat și să funcționeze pentru ca fișierele importate să continue să funcționeze ca înainte. Atenție: această acțiune nu poate fi anulată!';
$string['defaultreturntype'] = 'Tipul de returnare implicit';
$string['external'] = 'Extern (numai link-uri stocate în Moodle)';
$string['fileoptions'] = 'Tipurile și valorile implicite pentru fișierele returnate sunt configurabile aici. Rețineți că toate fișierele legate extern vor fi actualizate astfel încât proprietarul să fie contul de sistem Moodle.';
$string['importskydrivefiles'] = 'Importați fișiere din depozitul Microsoft SkyDrive';
$string['internal'] = 'Intern (fișiere stocate în Moodle)';
$string['issuer'] = 'Serviciu OAuth 2';
$string['issuer_help'] = 'Selectați serviciul OAuth 2 care este configurat pentru a vorbi cu OneDrive API. Dacă serviciul nu există încă, va trebui să-l creați.';
$string['mysitenotfound'] = 'Nu v-ați conectat niciodată la OneDrive. Trebuie să vă conectați la OneDrive cel puțin o dată înainte de a putea fi utilizat cu Moodle.';
$string['oauth2serviceslink'] = '<a href="{$a}" title="Link to OAuth 2 services configuration"> Configurarea serviciilor OAuth 2 </a>';
$string['onedrive:view'] = 'Vezi depozitul OneDrive';
$string['owner'] = 'Deținut de: {$a}';
$string['pluginname'] = 'Microsoft OneDrive';
$string['privacy:metadata:repository_onedrive'] = 'Depozitul Microsoft OneDrive stochează granturile de acces temporar și transmite datele utilizatorului de la Moodle către sistemul de la distanță.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:itemid'] = 'Microsoft OneDrive cu un ID de articol de acordare temporară de acces.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:permissionid'] = 'ID-ul permisiunii de acordare a accesului temporar Microsoft OneDrive.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:timecreated'] = 'Data / ora de creare a grantului de acces temporar Microsoft OneDrive.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:timemodified'] = 'Data / ora modificării acordării temporare a acordului de acces Microsoft OneDrive.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:usermodified'] = 'ID-ul utilizatorului care modifică acordul de acces temporar Microsoft OneDrive.';
$string['privacy:metadata:repository_onedrive:searchtext'] = 'Interogarea textului de căutare a utilizatorului depozitului Microsoft OneDrive.';
$string['removetempaccesstask'] = 'Eliminați accesul de scriere temporar din linkurile controlate';
$string['searchfor'] = 'Caută {$a}';
$string['servicenotenabled'] = 'Accesul nu este configurat.';
$string['skydrivefilesexist'] = 'Depozitul Microsoft SkyDrive este activat, dar a fost depreciat. Asigurați-vă că migrați fișierele din SkyDrive în depozitul OneDrive cât mai curând posibil. În Moodle 4.4 nu va mai fi posibil.';
$string['skydrivefilesimported'] = 'Toate fișierele au fost importate din depozitul Microsoft SkyDrive.';
$string['skydrivefilesnotimported'] = 'Unele fișiere nu au putut fi importate din depozitul Microsoft SkyDrive.';
$string['supportedreturntypes'] = 'Fișiere acceptate';
