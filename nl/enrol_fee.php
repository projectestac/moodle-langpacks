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
 * Strings for component 'enrol_fee', language 'nl', version '4.5'.
 *
 * @package     enrol_fee
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['assignrole'] = 'Wijs rol toe';
$string['cost'] = 'Aanmeldingsprijs';
$string['costerror'] = 'De aanmeldingsprijs moet een getal zijn';
$string['currency'] = 'Munteenheid';
$string['defaultrole'] = 'Standaard roltoewijzing';
$string['defaultrole_desc'] = 'Selecteer de rol die gebruikers krijgen nadat ze betaald hebben.';
$string['enrolenddate'] = 'Einddatum';
$string['enrolenddate_help'] = 'Indien ingeschakeld zullen gebruikers tot deze datum aangemeld kunnen zijn.';
$string['enrolenddaterror'] = 'De einddatum van de aanmelding kan niet vroeger zijn dan de startdatum';
$string['enrolperiod'] = 'Aanmeldingsduur';
$string['enrolperiod_desc'] = 'De standaard geldigheidsduur van een aanmelding. Als dit op nul gezet wordt, dan is de aanmeldingsduur onbeperkt.';
$string['enrolperiod_help'] = 'De geldigheidsduur van een aanmelding, vanaf het ogenblik dat de gebruiker aangemeld is. Indien dit is uitgeschakeld is de aanmeldingsduur onbeperkt.';
$string['enrolstartdate'] = 'Startdatum';
$string['enrolstartdate_help'] = 'Indien ingeschakeld kunnen gebruikers pas vanaf deze datum aanmelden.';
$string['expiredaction'] = 'Actie bij verlopen aanmelding';
$string['expiredaction_help'] = 'Selecteer de actie die uitgevoerd moet worden wanneer de aanmelding van een gebruiker verloopt. Merk op dat sommige gebruikersgegevens verwijderd worden wanneer een gebruiker afgemeld wordt.';
$string['fee:config'] = 'Configureer de opties voor aanmelding na betaling';
$string['fee:manage'] = 'Beheer aangemelde gebruikers';
$string['fee:unenrol'] = 'Gebruikers van cursus afmelden';
$string['fee:unenrolself'] = 'Zichzelf van de cursus afmelden';
$string['nocost'] = 'Aanmelden in deze cursus is gratis!';
$string['paymentaccount'] = 'Betalingsaccount';
$string['paymentaccount_help'] = 'Aanmeldingsbetalingen zullen in deze account betaald worden';
$string['pluginname'] = 'Aanmelding na betaling';
$string['pluginname_desc'] = 'Met de "aanmelding na betaling" aanmeldingsmethode kun je cursussen opzetten waarvoor een betaling vereist is. Als de prijs op nul gezet wordt, dan wordt er geen betaling gevraagd om aan te melden in de cursus. Je kunt een site-brede prijs instellen die als standaard geldt voor de hele site en een instelling voor elke cursus afzonderlijk. De cursusprijs gaat voor op de site-prijs.';
$string['privacy:metadata'] = 'De aanmelding na betaling aanmeldings-plugin bewaart geen persoonlijke gegevens.';
$string['purchasedescription'] = 'Aanmelding in cursus {$a}';
$string['sendpaymentbutton'] = 'Selecteer betaalwijze';
$string['status'] = 'Maakt het mogelijk om gebruikers te laten aanmelden na betaling';
$string['status_desc'] = 'Maakt het mogelijk voor gebruikers om standaard te betalen om aan te melden in een cursus.';
