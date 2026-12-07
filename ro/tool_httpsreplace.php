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
 * Strings for component 'tool_httpsreplace', language 'ro', version '4.5'.
 *
 * @package     tool_httpsreplace
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['complete'] = 'Efectuat';
$string['count'] = 'Numărul de elemente de conținut încorporat';
$string['disclaimer'] = 'Înțeleg riscurile acestei operațiuni';
$string['doclink'] = 'Instrument de conversie HTTPS';
$string['doit'] = 'Efectuați conversia';
$string['domain'] = 'Domeniul problematic';
$string['domainexplain'] = 'Când un site este mutat de la HTTP la HTTPS, tot conținutul HTTP încorporat nu va mai funcționa. Acest instrument vă permite să convertiți automat conținutul HTTP în HTTPS.

Înainte de a efectua conversia, conținutul va fi scanat pentru a găsi adresele URL care ar putea să nu funcționeze după conversie. Poate doriți să verificați dacă fiecare dintre acestea are HTTPS disponibil sau să găsiți resurse alternative.';
$string['domainexplainhelp'] = 'Aceste domenii se găsesc în conținutul dvs., dar nu par să accepte conținut HTTPS. După trecerea la HTTPS, conținutul inclus de pe aceste site-uri nu va mai fi afișat în Moodle pentru utilizatorii cu browsere moderne și sigure. Este posibil ca aceste site-uri să fie indisponibile temporar sau permanent și să nu funcționeze cu niciuna dintre setările de securitate. Continuați numai după examinarea acestor rezultate și stabilirea dacă acest conținut găzduit extern este neesențial. Notă: Acest conținut nu ar mai funcționa la trecerea oricum la HTTPS.';
$string['httpwarning'] = 'Această instanță rulează în continuare pe HTTP. Puteți rula în continuare acest instrument, iar conținutul extern va fi schimbat în HTTPS, dar conținutul intern va rămâne pe HTTP. Va trebui să rulați din nou acest script după ce ați trecut la HTTPS pentru a converti conținutul intern.';
$string['notimplemented'] = 'Ne pare rău, această caracteristică nu este implementată în driverul bazei de date.';
$string['oktoprocede'] = 'Scanarea nu detectează probleme cu conținutul dvs. Puteți continua să actualizați orice conținut HTTP pentru a utiliza HTTPS.';
$string['pageheader'] = 'Actualizați adresele URL de conținut găzduit extern la HTTPS';
$string['pluginname'] = 'Instrument de conversie HTTPS';
$string['privacy:metadata'] = 'Pluginul instrumentului de conversie HTTPS nu stochează date personale.';
$string['replacing'] = 'Înlocuirea conținutului HTTP cu HTTPS ...';
$string['searching'] = 'Se caută {$a}';
$string['takeabackupwarning'] = 'Avertisment: După rularea acestui instrument, modificările nu pot fi anulate. Este recomandat ca o copie de rezervă a site-ului să fie făcută înainte de a continua, deoarece există un risc mic de înlocuire a conținutului greșit.';
$string['toolintro'] = 'Dacă intenționați să vă convertiți site-ul în HTTPS, puteți utiliza <a href="{$a}"> instrumentul de conversie HTTPS </a> pentru a vă converti conținutul încorporat în HTTPS.';
