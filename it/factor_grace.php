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
 * Strings for component 'factor_grace', language 'it', version '4.5'.
 *
 * @package     factor_grace
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['info'] = 'Consente l\'accesso senza altri fattori per un periodo di tempo configurabile.';
$string['pluginname'] = 'Periodo di grazia';
$string['preferences'] = 'Preferenze utente';
$string['privacy:metadata'] = 'Il plugin fattore Periodo di grazia non memorizza dati personali';
$string['redirectsetup'] = 'È necessario completare la configurazione dell\'autenticazione a più fattori prima di poter proseguire.';
$string['revokeexpiredfactors'] = 'Revoca dei fattori con periodi di tolleranza scaduti';
$string['settings:customwarning'] = 'Contenuto del banner di avviso';
$string['settings:customwarning_help'] = 'Consente di aggiungere contenuto per sostituire l\'avviso standard di scadenza del periodo di tolleranza con contenuti HTML personalizzati. Il segnaposto {timeremaining} sarà sostituito  con la durata del periodo di tolleranza configurato per l\'utente e il segnaposto {setuplink} sarà sostituito con l\'URL della pagina di configurazione.';
$string['settings:forcesetup'] = 'Forza l’impostazione del fattore';
$string['settings:forcesetup_help'] = 'Reindirizza un utente alla pagina delle preferenze per configurare l\'autenticazione a più fattori non appena il periodo di grazia sarà scaduto. Se deselezionato, gli utenti non saranno in grado di autenticarsi allo scadere del periodo di grazia.';
$string['settings:graceperiod'] = 'Periodo di grazia';
$string['settings:graceperiod_help'] = 'Periodo di tempo durante il quale gli utenti possono autenticarsi senza fattori configurati e abilitati.';
$string['settings:ignorelist'] = 'Fattori ignorati';
$string['settings:ignorelist_help'] = 'Il periodo di grazia non darà punti se ci sono altri fattori che gli utenti possono utilizzare per autenticarsi con l\'autenticazione a più fattori. Eventuali ulteriori fattori non verranno conteggiati nel periodo di grazia nel momento di decidere se assegnare punti. Questo può consentire l\'autenticazione durante il periodo di grazie se un altro fattore, come l\'email, presenta problemi di configurazione o di sistema.';
$string['setupfactors'] = 'Attualmente ti trovi nel periodo di grazia e potresti non avere abbastanza fattori già impostati per accedere una volta scaduto tale periodo. Vai su {$a->url} per verificare lo stato dell\'autenticazione e impostare più fattori di autenticazione. Il tuo periodo di grazia scade tra {$a->time}.';
$string['summarycondition'] = 'si trova nel periodo di grazia';
