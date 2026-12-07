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
 * Strings for component 'ltiservice_gradebookservices', language 'ro', version '4.5'.
 *
 * @package     ltiservice_gradebookservices
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['alwaysgs'] = 'Utilizați acest serviciu pentru sincronizarea notelor și gestionarea coloanelor';
$string['grade_synchronization'] = 'Servicii de evaluare și notare IMS LTI';
$string['grade_synchronization_help'] = 'Dacă utilizați serviciile de evaluare și notare IMS LTI pentru a sincroniza notele în locul serviciului de rezultate de bază.

* ** Nu utilizați acest serviciu ** - vor fi utilizate caracteristicile și configurarea rezultatelor de bază
* ** Utilizați acest serviciu doar pentru sincronizarea notelor ** - Serviciul va completa notele într-o coloană deja existentă a catalogului de note, dar nu va putea crea coloane noi
* ** Utilizați acest serviciu pentru sincronizarea notelor și gestionarea coloanelor ** - Serviciul va putea crea și actualiza coloane din catalogul de note și gestiona note.';
$string['ltiservice_gradebookservices'] = 'Servicii de evaluare și notare IMS LTI';
$string['modulename'] = 'Note LTI';
$string['nevergs'] = 'Nu utilizați acest serviciu';
$string['partialgs'] = 'Utilizați acest serviciu numai pentru sincronizarea notelor';
$string['pluginname'] = 'Servicii de evaluare și notare LTI';
$string['privacy:metadata:externalpurpose'] = 'Aceste informații sunt trimise către un furnizor extern LTI.';
$string['privacy:metadata:feedback'] = 'Feedback-ul pe care utilizatorul l-a primit pentru această activitate LTI.';
$string['privacy:metadata:grade'] = 'Nota pe care utilizatorul a primit-o în Moodle pentru această activitate LTI.';
$string['privacy:metadata:maxgrade'] = 'Nota maximă care poate fi obținută pentru această activitate';
$string['privacy:metadata:timemodified'] = 'Ultima dată când nota a fost actualizată';
$string['privacy:metadata:userid'] = 'ID-ul utilizatorului care utilizează consumatorul LTI.';
$string['taskcleanup'] = 'Curățarea tabelelor LTI Evaluare și Servicii de note';
