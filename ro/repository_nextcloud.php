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
 * Strings for component 'repository_nextcloud', language 'ro', version '4.5'.
 *
 * @package     repository_nextcloud
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['both'] = 'Intern si extern';
$string['cannotconnect'] = 'Utilizatorul nu a putut fi autentificat. Vă rugăm să vă conectați și apoi să încărcați fișierul.';
$string['chooseissuer'] = 'Emitent';
$string['chooseissuer_help'] = 'Pentru a adăuga un nou emitent, accesați Serviciul administrare site / Server / OAuth 2.';
$string['configplugin'] = 'Configurarea depozitului Nextcloud';
$string['configuration_exception'] = 'A apărut o eroare în configurația clientului OAuth 2: {$a}';
$string['contactadminwith'] = 'Acțiunea solicitată nu a putut fi executată. Dacă acest lucru se întâmplă în mod repetat, vă rugăm să contactați administratorul site-ului cu următoarele informații suplimentare: <br> "<i> {$a} </i>".';
$string['couldnotmove'] = 'Fișierul solicitat nu a putut fi mutat în folderul {$a}.';
$string['defaultreturntype'] = 'Tipul de returnare implicit';
$string['endpointnotdefined'] = 'Punctul final {$a} nu este definit.';
$string['external'] = 'Extern (numai link-uri stocate în Moodle)';
$string['externalpubliclinkwarning'] = 'Avertizare! Acest fișier va deveni public.';
$string['filenotaccessed'] = 'Fișierul solicitat nu a putut fi accesat. Vă rugăm să verificați dacă ați ales un fișier valid și sunteți autentificat cu contul potrivit.';
$string['fileoptions'] = 'Tipurile și valorile implicite pentru fișierele returnate sunt configurabile aici. Rețineți că toate fișierele legate extern vor fi actualizate astfel încât proprietarul să fie contul de sistem Moodle.';
$string['foldername'] = 'Numele folderului creat în spațiul privat al utilizatorilor Nextcloud care deține toate linkurile controlate de acces.';
$string['foldername_help'] = 'Pentru a vă asigura că utilizatorii găsesc fișiere partajate cu aceștia, partajările sunt salvate într-un folder specific.

Această setare determină numele folderului. Este recomandat să alegeți un nume asociat instanței dvs. Moodle.';
$string['internal'] = 'Intern (fișiere stocate în Moodle)';
$string['invalidresponse'] = 'Răspuns server nevalid.';
$string['issuervalidation_invalid'] = 'În prezent, emitentul {$a} este activ, însă nu implementează toate punctele finale necesare. Depozitul nu va funcționa.';
$string['issuervalidation_valid'] = 'În prezent, emitentul {$a} este activ.';
$string['issuervalidation_without'] = 'Nu ați selectat încă un server Nextcloud ca emitent OAuth 2.';
$string['nextcloud'] = 'Nextcloud';
$string['nextcloud:view'] = 'Vezi Nextcloud';
$string['no_right_issuers'] = 'Niciunul dintre emitenții existenți nu implementează toate punctele finale necesare. Vă rugăm să înregistrați un emitent corespunzător.';
$string['noclientconnection'] = 'Clienții OAuth nu au putut fi conectați.';
$string['notauthorized'] = 'Nu sunteți autorizat să executați această solicitare. Vă rugăm să vă asigurați că sunteți autentificat cu contul corect.';
$string['oauth2serviceslink'] = '<a href="{$a}" title="Link to OAuth 2 services configuration"> Configurarea serviciilor OAuth 2 </a>';
$string['pathnotcreated'] = 'Calea folderului {$a} nu a putut fi creată în contul de sistem.';
$string['pluginname'] = 'Nextcloud';
$string['pluginname_help'] = 'Depozit Nextcloud';
$string['privacy:metadata'] = 'Pluginul de depozitare Nextcloud nu stochează niciun fel de date personale și nici nu transmite datele utilizatorului către sistemul de la distanță.';
$string['request_exception'] = 'O solicitare către {$a->instance} a eșuat. {$a->errormessage}';
$string['requestnotexecuted'] = 'Solicitarea nu a putut fi executată. Dacă acest lucru se întâmplă în mod repetat, vă rugăm să contactați administratorul site-ului.';
$string['right_issuers'] = 'Următorii emitenți implementează punctele finale necesare: <br> {$a}';
$string['supportedreturntypes'] = 'Fișiere acceptate';
