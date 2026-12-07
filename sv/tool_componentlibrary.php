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
 * Strings for component 'tool_componentlibrary', language 'sv', version '4.5'.
 *
 * @package     tool_componentlibrary
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['copied'] = 'Kopierad!';
$string['copy'] = 'Kopiera';
$string['copytoclipboard'] = 'Kopiera till urklipp';
$string['installer'] = '<h3>Konfigurera det här komponentbiblioteket</h3>
	<p>Innan du kan se innehållet i komponentbiblioteket måste du ha kommandoradsåtkomst till Moodle-installationen och kunna skriva till mappen <em>/admin/tool/componentlibrary</em> och ha <em>npm</em> installerat på Moodle-servern.</p>
	<p>Om du uppfyller dessa krav kan du gå till din Moodle-rotkatalog och köra:</p>
	<pre>$ npm install</pre>
    <pre>$ npm install grunt</pre>
	<p>Detta hämtar alla nödvändiga paket för att bygga komponentbiblioteksdokumenten.</p>
	<p>När dessa är installerade kan du köra:</p>
	<pre> $ grunt componentlibrary</pre>
    <p>För mer information, se README.md för den här pluginmodulen.</p>';
$string['pluginname'] = 'UI-komponentbibliotek';
$string['privacy:metadata'] = 'Pluginmodulen UI-komponentbibliotek lagrar ingen personinformation.';
$string['runjsdoc'] = 'JavaScript-dokumentation genereras separat till komponentbiblioteket. För att generera det, kör <kbd>"grunt jsdoc"</kbd>';
$string['showboth'] = 'Visa med båda';
$string['showdefault'] = 'Visa standard';
$string['showhelp'] = 'Visa med hjälp';
$string['showmixed'] = 'Visa blandat';
$string['showrequired'] = 'Visa med nödvändiga';
$string['toggleviewinfo'] = 'Växla vy för denna formulärinstans';
