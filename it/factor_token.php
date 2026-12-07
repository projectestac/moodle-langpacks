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
 * Strings for component 'factor_token', language 'it', version '4.5'.
 *
 * @package     factor_token
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['event:token_created'] = 'Creazione token MFA,';
$string['form:trust'] = 'Fidati di questo dispositivo per {$a}.';
$string['pluginname'] = 'Dispositivo affidabile';
$string['privacy:metadata'] = 'Il plugin fattore Dispositivo affidabile non memorizza dati personali.';
$string['settings:expireovernight'] = 'Scadenza della fiducia durante la notte';
$string['settings:expireovernight_help'] = 'Impone la scadenza dei token durante la notte, evitando interruzioni a metà giornata. Agli utenti verrà richiesta l\'autenticazione a più fattori all\'inizio del giorno successivo.';
$string['settings:expiry'] = 'Durata della fiducia';
$string['settings:expiry_help'] = 'La durata dell\'attendibilità di un dispositivo prima di richiedere una nuova autenticazione a più fattori.';
$string['summarycondition'] = 'l\'utente ha precedentemente considerato attendibile questo dispositivo';
$string['tokenstoredindevice'] = 'L\'utente con ID {$a->userid} ha un token di autenticazione a più fattori memorizzato sul proprio dispositivo. <br> Informazioni: {$a->string}.';
