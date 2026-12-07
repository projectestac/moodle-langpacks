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
 * Strings for component 'factor_email', language 'ro', version '4.5'.
 *
 * @package     factor_email
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['email:accident'] = 'Dacă nu ai solicitat email-ul, dă click pe Continuă pentru a invalida încercarea de conectare. Dacă ai dat click pe link din greșealaă, dă click pe Anulează și nu se va executa nicio acțiune.';
$string['email:browseragent'] = 'Detaliile browser-ului pentru această cerere sunt:\'{$a}\'';
$string['email:geoinfo'] = 'Această solicitare pare să provină aproximativ din:';
$string['email:greeting'] = 'Bună {$a} 👋';
$string['email:ipinfo'] = 'Detalii cerere de autentificare:';
$string['email:link'] = 'link de verificare';
$string['email:loginlink'] = 'Sau, dacă ești pe același dispozitiv, utilizează acest {$a}.';
$string['email:message'] = 'Aici este codul tău de verificare pentru {$a->sitename} ({$a->siteurl}).';
$string['email:originatingip'] = 'Cererea de logare s-a făcut din \'{$a}\'';
$string['email:revokelink'] = 'Dacă nu ai fost tu, poți să {$a}.';
$string['email:revokesuccess'] = 'Acest cod a fost revocat cu succes. Toate sesiunile pentru {$a} au fost încheiate.
  Email-ul nu va fi folosit ca factor până când securitatea contului nu va fi verificată.';
$string['email:stoploginlink'] = 'oprește această încercare de autentificare';
$string['email:subject'] = 'Acesta este codul tău de verificare';
$string['email:uadescription'] = 'Identitatea browser-ului pentru această cerere:';
$string['email:validity'] = 'Codul poate fi folosit doar o singură dată și este valid {$a}.';
$string['error:badcode'] = 'Codul nu a fost găsit. Se poate să fie un link vechi, un cod nou poate a fost trimis prin e-mail sau încercarea de autentificare cu acest cod a reușit.';
$string['error:parameters'] = 'Parametri incorecți ai paginii.';
$string['error:wrongverification'] = 'Cod greșit. Încearcă din nou.';
$string['event:unauthemail'] = 'Email neautorizat primit';
$string['info'] = 'Folosiți email-ul {$a} pentru autentificare. Aceasta este configurarea făcută de administratorul site-ului.';
$string['logindesc'] = 'Ți-am trimis codul de 6 cifre pe email: {$a}';
$string['loginoption'] = 'Primești un cod prin e-mail';
$string['loginskip'] = 'Nu am primit un cod';
$string['loginsubmit'] = 'Continuă';
$string['logintitle'] = 'Verificarea identității tale prin email';
$string['managefactor'] = 'Administrare email';
$string['manageinfo'] = '\'{$a}\' este folosit pentru autentificare. Este configurarea făcută de administrator.';
$string['pluginname'] = 'Email';
$string['privacy:metadata'] = 'Pluginul Factor de e-mail nu stochează date personale';
$string['settings:duration'] = 'Durata de valabilitate';
$string['settings:duration_help'] = 'Cât timp este codul valid.';
$string['settings:suspend'] = 'Suspendare conturi neautorizate';
$string['settings:suspend_help'] = 'Bifați această opțiune pentru a suspenda conturile de utilizator dacă se primește o verificare neautorizată prin e-mail.';
$string['setupfactor'] = 'Configurare de e-mail';
$string['summarycondition'] = 'are o configurație de e-mail validă';
$string['unauthemail'] = 'Email neautorizat';
$string['unauthloginattempt'] = 'Utilizatorul cu ID {$a->userid} a făcut o încercare de conectare neautorizată folosind verificarea prin e-mail de la
IP {$a->ip} cu browserul {$a->useragent}.';
$string['verificationcode'] = 'Inserează codul de verificare pentru confirmare';
$string['verificationcode_help'] = 'Codul de verificare a fost trimis la adresa ta de email.';
