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
 * Strings for component 'repository_nextcloud', language 'it', version '4.5'.
 *
 * @package     repository_nextcloud
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['both'] = 'Interno ed esterno';
$string['cannotconnect'] = 'Non è stato possibile autenticare l\'utente. Per favore autenticarsi e poi riprovare a caricare il file.';
$string['chooseissuer'] = 'Issuer';
$string['chooseissuer_help'] = 'Per aggiungere un nuovo issuer, andare su Amministrazione sito / Server / Servizi OAuth 2.';
$string['configplugin'] = 'Configurazione repository Nextcloud';
$string['configuration_exception'] = 'Si è verificato un errore nella configurazione del client Oauth2: {$a}';
$string['contactadminwith'] = 'Non è stato possibile svolgere l\'azione richiesta. Se dovesse succedere altre volte, per favore contattare l\'amministratore del sito fornendo le seguenti informazioni: <br>"<i>{$a}</i>".';
$string['couldnotmove'] = 'Non è stato possibile spostare il file nella cartella {$a}.';
$string['defaultreturntype'] = 'Tipo restituito di default';
$string['endpointnotdefined'] = 'L\'endpoint {$a} non è definito';
$string['external'] = 'Esterno (solo link memorizzati in Moodle)';
$string['externalpubliclinkwarning'] = 'Attezione: il file diventerà pubblico.';
$string['filenotaccessed'] = 'Non è stato possibile accedere al file richiesto. Si prega di verificare se è stato scelto un file valido e se si è autenticati con l\'account corretto.';
$string['fileoptions'] = 'È possibile configurare il tipo ed il default dei file restituiti. Da notare che saranno a aggiornati i collegamenti a file esterni in modo che il proprietario diventi l\'account di sistema Moodle.';
$string['foldername'] = 'Nome della cartella creata nello spazio privato degli utenti Nextcloud che contiene tutti i link ad accesso controllato.';
$string['foldername_help'] = 'Per garantire che gli utenti trovino i file condivisi, le condivisioni vengono salvate in una cartella specifica.

Questa impostazione determina il nome della cartella. Si consiglia di scegliere un nome associato all\'istanza di Moodle.';
$string['internal'] = 'Interno (file memorizzati in Moodle)';
$string['invalidresponse'] = 'La risposta del server non è valida.';
$string['issuervalidation_invalid'] = 'Attualmente l\'issuer {$a} è attivo, tuttavia non implementa tutti gli endpoint necessari. Il repository non funzionerà.';
$string['issuervalidation_valid'] = 'Attualmente è attivo l\'issuer {$a}.';
$string['issuervalidation_without'] = 'Non è stato ancora selezionato un server Nextcloud come issuer OAuth 2.';
$string['nextcloud'] = 'Nextcloud';
$string['nextcloud:view'] = 'Visualizzare Nextcloud';
$string['no_right_issuers'] = 'Nessuno degli issuer esistenti implementa tutti gli endpoint richiesti. Registrare un issuer appropriato.';
$string['noclientconnection'] = 'Non è stato possibile connettersi ai client OAuth';
$string['notauthorized'] = 'Non sei autorizzato a eseguire questa richiesta. Assicurarsi di essere autenticato con l\'account corretto.';
$string['oauth2serviceslink'] = '<a href="{$a}" title="Collegamento alla configurazione dei servizi OAuth 2">Configurazione dei servizi OAuth 2</a>';
$string['pathnotcreated'] = 'Non è stato possibile creare il percorso della cartella {$a} nell\'account di sistema.';
$string['pluginname'] = 'Nextcloud';
$string['pluginname_help'] = 'Repository Nextcloud';
$string['privacy:metadata'] = 'Il plugin Repository \'Nextcloud\' non memorizza dati personali, né trasmette dati degli utenti al sistema remoto.';
$string['request_exception'] = 'Una richiesta a {$a->instance} non è andata a buon fine. {$an->errormessage}';
$string['requestnotexecuted'] = 'Non è stato possibile eseguire la richiesta. Se dovesse accadere ripetutamente, contattare l\'amministratore del sito.';
$string['right_issuers'] = 'I seguenti issuer implementano gli endpoint richiesti: <br> {$a}';
$string['supportedreturntypes'] = 'File supportati';
