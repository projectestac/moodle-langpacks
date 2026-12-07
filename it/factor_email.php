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
 * Strings for component 'factor_email', language 'it', version '4.5'.
 *
 * @package     factor_email
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['email:accident'] = 'Se non hai richiesto tu l\'email, fai clic su Continua per invalidare il tentativo di accesso. Se hai fatto clic sul collegamento per errore, fai clic su Annulla e non verrà intrapresa alcuna azione.';
$string['email:browseragent'] = 'I dettagli del browser per questa richiesta sono: \'{$a}\'';
$string['email:geoinfo'] = 'La richiesta sembra abbia avuto origine approssimativamente da:';
$string['email:greeting'] = 'Ciao {$a} 👋';
$string['email:ipinfo'] = 'Dettagli della richiesta di autenticazione:';
$string['email:link'] = 'link di verifica';
$string['email:loginlink'] = 'Oppure, se utilizzi lo stesso dispositivo, usa questo {$a}.';
$string['email:message'] = 'Ecco il tuo codice di verifica per {$a->sitename} ({$a->siteurl}).';
$string['email:originatingip'] = 'Questa richiesta di autenticazione è stata effettuata da \'{$a}\'';
$string['email:revokelink'] = 'Se non eri tu, puoi {$a}.';
$string['email:revokesuccess'] = 'Il codice è stato revocato correttamente. Tutte le sessioni dell\'utente sono state terminate. L\'email non sarà utilizzabile come fattore finché la sicurezza dell\'account non sarà stata verificata.';
$string['email:stoploginlink'] = 'interrompi il tentativo di autenticazione';
$string['email:subject'] = 'Di seguito il codice di verifica:';
$string['email:uadescription'] = 'Identità del browser per questa richiesta:';
$string['email:validity'] = 'Il codice può essere utilizzato una sola volta ed è valido per {$a}.';
$string['error:badcode'] = 'Il codice non è stato trovato. Può trattarsi di un vecchio collegamento, Può essere stato inviato un nuovo codice tramite email oppure il tentativo di accesso con questo codice ha avuto esito positivo.';
$string['error:parameters'] = 'Parametri della pagina errati.';
$string['error:wrongverification'] = 'Codice errato. Per favore riprova.';
$string['event:unauthemail'] = 'Ricezione email non autorizzata';
$string['info'] = 'Stai utilizzando l\'e-mail {$a} per l\'autenticazione, come impostato dall\'amministratore del sito.';
$string['logindesc'] = 'È stato inviato un codice a 6 cifre alla tua casella di email: {$a}';
$string['loginoption'] = 'Ricevi un codice via email';
$string['loginskip'] = 'Non ho ricevuto il codice';
$string['loginsubmit'] = 'Prosegui';
$string['logintitle'] = 'Verifica la tua identità tramite email';
$string['managefactor'] = 'Gestione email';
$string['manageinfo'] = '\'{$a}\' viene utilizzato per l\'autenticazione, come impostato dall\'amministratore del sito.';
$string['pluginname'] = 'Email';
$string['privacy:metadata'] = 'Il plugin Fattore Email non memorizza dati personali';
$string['settings:duration'] = 'Durata della validità';
$string['settings:duration_help'] = 'Il periodo di tempo in cui il codice è valido.';
$string['settings:suspend'] = 'Sospendi account non autorizzati';
$string['settings:suspend_help'] = 'Selezionare questa opzione per sospendere gli account utente in caso di ricezione di verifica email non autorizzata.';
$string['setupfactor'] = 'Impostazione email';
$string['summarycondition'] = 'ha una configurazione email valida';
$string['unauthemail'] = 'Email non autorizzata';
$string['unauthloginattempt'] = 'L\'utente con ID {$a->userid} ha effettuato un tentativo di accesso non autorizzato utilizzando la verifica email da
IP {$a->ip} con agente browser {$a->useragent}.';
$string['verificationcode'] = 'Inserisci il codice di verifica per confermare';
$string['verificationcode_help'] = 'Ti è stato recapitato un codice via email';
