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
 * Strings for component 'customfield_number', language 'ro', version '4.5'.
 *
 * @package     customfield_number
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['activitytypes'] = 'Tipuri de activitate';
$string['automaticallypopulated'] = 'Populat automat';
$string['crontaskname'] = 'Popularea automată cu numere a cîmpurilor particularizate';
$string['decimalplaces'] = 'Puncte zecimale';
$string['defaultvalueconfigerror'] = 'Valoarea implicită trebuie să fie între minim și maxim';
$string['display'] = 'Afișează șablon';
$string['display_help'] = 'Cum să se afișeze valoarea câmpului. Utilizați următorii substituenți:

* **{value}** - afișarea valorii în format general (număr real cu zecimale configurat în câmpul personalizat)
* **$ {value}** - prețul în dolari
* **{value} hrs** - durata în ore';
$string['displayvalueconfigerror'] = 'Subsititutul nu este valid';
$string['displaywhenzero'] = 'Se afișează când e zero';
$string['displaywhenzero_help'] = 'Cum să fie afișată valoarea câmpului când valoarea este "0". De exemplu, în cazul unui preț, puteți afișa cuvântul „Liber”, dar în cazul duratei se poate să îl lăsați necompletat, înseamnând că durata nu a fost estimată.

Lăsați necompletat, dacă nu doriți să afișați nimic când valoarea este setată la „0”.';
$string['fieldtype'] = 'Tip câmp';
$string['fieldtype_help'] = 'Selectați tipul câmpului numeric care trebuie setat. Unele opțiuni necesită introducere manuală în pagina de setări a cursului, în timp ce altele vor completa automat valori, cum ar fi numărul de activități specificate într-un curs.';
$string['genericfield'] = 'Câmp generic pentru orice date numerice';
$string['headerdisplaysettings'] = 'Formatul afișării';
$string['invalidprovider'] = 'Furnizor greșit';
$string['manualinput'] = 'Introducere manuală';
$string['maximumvalue'] = 'Valoare maximă';
$string['maximumvalueerror'] = 'Valoarea trebuie să fie mai mică sau egală cu {$a}';
$string['minimumvalue'] = 'Valoare minimă';
$string['minimumvalueconfigerror'] = 'Valoarea minimă trebuie să fie mai mică decât cea maximă';
$string['minimumvalueerror'] = 'Valoarea trebuie să fie mai mare sau egală cu {$a}';
$string['missingrequired'] = 'Lipsește ID-ul instanței sau ID-ul câmpului';
$string['nofactivities'] = 'Numărul de activități în curs';
$string['pluginname'] = 'Număr';
$string['privacy:metadata'] = 'Plugin-ul Câmp personalizat de tip număr nu stochează date persobale';
$string['specificsettings'] = 'Setările câmpului număr';
