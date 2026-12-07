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
 * Strings for component 'aiprovider_azureai', language 'it', version '4.5'.
 *
 * @package     aiprovider_azureai
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action_apiversion'] = 'Versione API';
$string['action_deployment'] = 'Deployment ID';
$string['action_deployment_desc'] = 'Il Deployment ID correlato all\'endpoint API utilizzato dal provider per questa azione.';
$string['action_systeminstruction'] = 'Istruzioni di sistema';
$string['action_systeminstruction_desc'] = 'Queste istruzioni verranno inviate al modello IA assieme al prompt dell\'utente. Non è consigliabile modificare queste istruzioni, a meno che non sia assolutamente necessario.';
$string['apikey'] = 'Chive API Azure AI';
$string['apikey_desc'] = 'Inserire la chiave API di Azure AI.';
$string['deployment'] = 'Nome distribuzione API Azure AI';
$string['deployment_desc'] = 'Inserire il nome della distribuzione per le API di Azure AI.';
$string['enableglobalratelimit'] = 'Limitazione globale delle richieste';
$string['enableglobalratelimit_desc'] = 'Limita il numero di richieste all\'ora che il provider dell\'API Azure AI può ricevere globalmente dal sito.';
$string['enableuserratelimit'] = 'Limitazione utente delle richieste';
$string['enableuserratelimit_desc'] = 'Limita il numero di richieste all\'ora che ogni utente può effettuare al provider dell\'API Azure AI.';
$string['endpoint'] = 'Endpoint API Azure AI';
$string['endpoint_desc'] = 'Inserire l\'URL dell\'endpoint dell\'API di Azure AI, nel seguenteformato : https://NOME_RISORSA.openai.azure.com';
$string['globalratelimit'] = 'Massimo numero di richieste globali';
$string['globalratelimit_desc'] = 'Numero globale di richieste all\'ora consentite';
$string['pluginname'] = 'Provider API Azure AI';
$string['privacy:metadata'] = 'Il Provider API Azure AI non memorizza dati personali.';
$string['privacy:metadata:aiprovider_azureai:externalpurpose'] = 'Queste informazioni vengono inviate all\'API di Azure per generare una risposta. Le impostazioni dell\'account Azure AI potrebbero modificare il modo in cui Microsoft archivia e conserva questi dati. Nessun dato utente viene inviato esplicitamente a Microsoft o archiviato in Moodle LMS da questo plugin.';
$string['privacy:metadata:aiprovider_azureai:model'] = 'Modello utilizzato per generare la risposta.';
$string['privacy:metadata:aiprovider_azureai:numberimages'] = 'Numero di immagini utilizzate nella risposta durante la generazione di immagini.';
$string['privacy:metadata:aiprovider_azureai:prompttext'] = 'Prompt di testo inserito dall\'utente utilizzato per generare la risposta.';
$string['privacy:metadata:aiprovider_azureai:responseformat'] = 'Formato della risposta. Quando si generano immagini.';
$string['userratelimit'] = 'Massimo numero di richieste utente';
$string['userratelimit_desc'] = 'Il numero di richieste all\'ora consentite per ciascun utente.';
