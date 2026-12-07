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
 * Strings for component 'enrol_fee', language 'ro', version '4.5'.
 *
 * @package     enrol_fee
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['assignrole'] = 'Atribuie rol';
$string['cost'] = 'Taxă de înscriere';
$string['costerror'] = 'Taxa de înscriere trebuie să fie un număr';
$string['currency'] = 'Valută';
$string['defaultrole'] = 'Atribuire implicită a rolului';
$string['defaultrole_desc'] = 'Selectați rolul de atribuit utilizatorilor după efectuarea unei plăți.';
$string['enrolenddate'] = 'Data de încheiere';
$string['enrolenddate_help'] = 'Dacă este activat, utilizatorii pot fi înscriși numai până la această dată.';
$string['enrolenddaterror'] = 'Data de încheiere a înscrierii nu poate fi anterioară datei de începere.';
$string['enrolperiod'] = 'Durata înscrierii';
$string['enrolperiod_desc'] = 'Durata implicită de validare a înscrierii. Dacă este setată la zero, durata înscrierii va fi nelimitată în mod implicit.';
$string['enrolperiod_help'] = 'Durata de valabilitate a înscrierii, începând cu momentul în care utilizatorul este înscris. Dacă este dezactivat, durata înscrierii va fi nelimitată.';
$string['enrolstartdate'] = 'Data înscrierii';
$string['enrolstartdate_help'] = 'Dacă este activată, utilizatorii pot fi înscriși numai începând cu această dată.';
$string['expiredaction'] = 'Acțiune de expirare a înscrierii';
$string['expiredaction_help'] = 'Selectați acțiunea care trebuie efectuată când expiră înscrierea unui utilizator. Vă rugăm să rețineți că unele date și setări ale utilizatorului sunt șterse atunci când un utilizator este anulat.';
$string['fee:config'] = 'Configurați înscrierea pentru instanțele de înscriere cu plată';
$string['fee:manage'] = 'Gestionați utilizatorii înscriși';
$string['fee:unenrol'] = 'Anulați înscrierea utilizatorilor de la curs';
$string['fee:unenrolself'] = 'Anulați personală a înscrierii de la curs';
$string['nocost'] = 'Înscrierea la acest curs nu are niciun cos!';
$string['paymentaccount'] = 'Cont de plata';
$string['paymentaccount_help'] = 'Taxele de înscriere vor fi plătite în acest cont.';
$string['pluginname'] = 'Înscriere cu plată';
$string['pluginname_desc'] = 'Metoda de înscriere prin plată vă permite să configurați cursuri care necesită o plată. Dacă taxa pentru orice curs este setată la zero, atunci studenților nu li se cere să plătească pentru intrare. Există o taxă la nivel de site pe care o setați aici ca implicit pentru întregul site și apoi o setare a cursului pe care o puteți seta pentru fiecare curs individual. Taxa cursului este mai mare decât taxa site-ului.';
$string['privacy:metadata'] = 'Pluginul de înscriere cu plată nu înregistrează date personale.';
$string['purchasedescription'] = 'Înscriere în curs';
$string['sendpaymentbutton'] = 'Selectați tipul de plată';
$string['status'] = 'Permiteți înscrierea prin înscrierile cu plată';
$string['status_desc'] = 'Permiteți utilizatorilor să efectueze o plată pentru a se înscrie la un curs în mod prestabilit.';
