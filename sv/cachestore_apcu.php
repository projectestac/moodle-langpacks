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
 * Strings for component 'cachestore_apcu', language 'sv', version '4.5'.
 *
 * @package     cachestore_apcu
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['clusternotice'] = 'Tänk på att APCu bara är ett lämpligt val för platser eller cacheminnen med en nod som kan lagras lokalt.
Mer information finns i <a href="{$a}">APC-dokumentationen för användarcache</a>.';
$string['notice'] = 'Notis';
$string['pluginname'] = 'APC användarcache (APCu)';
$string['prefix'] = 'Prefix';
$string['prefix_help'] = 'Ovanstående prefix används för alla nycklar som lagras i den här APC-lagringsinstansen. Som standard används databasprefixet.';
$string['prefixinvalid'] = 'Prefixet du har valt är ogiltigt. Du kan bara använda a-z A-Z 0-9-_.';
$string['prefixnotunique'] = 'Prefixet du har valt är inte unikt. Vänligen välj ett unikt prefix.';
$string['privacy:metadata'] = 'APC-användarcachen (APCu) plugin lagrar data helt kort som en del i dess cachelagringsfunktion, men dessa data rensas regelbundet och skickas inte iväg externt på något sätt.';
$string['testperformance'] = 'Kontrollera prestanda';
$string['testperformance_desc'] = 'Om det här alternativet är aktiverat inkluderas APCu-prestanda när du visar sidan Prestanda. Det är inte rekommenderat att det här aktiveras på en produktions-webbplats.';
