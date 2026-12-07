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
 * Strings for component 'factor_iprange', language 'it', version '4.5'.
 *
 * @package     factor_iprange
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['allowedipsempty'] = 'Nessuno supererà questo fattore. Puoi aggiungere il tuo indirizzo IP (<i>{$a->ip}</i>)';
$string['allowedipshasmyip'] = 'Il tuo IP (<i>{$a->ip}</i>) è nell\'elenco e supererai questo fattore.';
$string['allowedipshasntmyip'] = 'Il tuo IP (<i>{$a->ip}</i>) non è nell\'elenco e non supererai questo fattore.';
$string['pluginname'] = 'Intervallo IP';
$string['privacy:metadata'] = 'Il plugin Fattore Intervallo di IP non memorizza dati personali.';
$string['settings:safeips'] = 'Intervallo di IP sicuri';
$string['settings:safeips_help'] = 'Inserire un elenco di indirizzi IP o sotto reti da considerare come fattore valido. Se lasciato vuoto, nessun supererà questo fattore. {$a->info} {$a->syntax}';
$string['summarycondition'] = 'si trova su una rete sicura';
