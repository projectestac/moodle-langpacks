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
 * Strings for component 'tool_componentlibrary', language 'ro', version '4.5'.
 *
 * @package     tool_componentlibrary
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['copied'] = 'Copiat!';
$string['copy'] = 'Copiază';
$string['copytoclipboard'] = 'Copiază în clipboard';
$string['installer'] = '<h3>Configurarea bibliotecii de componente</h3>
     <p>Înainte de a putea vedea conținutul bibliotecii de componente, va trebui să aveți acces la terminal (shell) al instalării Moodle și să puteți scrie în folderul <b>/admin/tool/componentlibrary</b> și să aveți instalat <b>npm</b> pe serverul Moodle.</p>
     <p>Dacă îndepliniți aceste cerințe, puteți naviga în folderul rădăcină Moodle și să rulați:</p>
     <pre>$ npm install</pre>
     <pre>$ npm install grunt</pre>
     <p>Acest lucru va prelua toate pachetele necesare pentru construirea documentelor bibliotecii de componente.</p>
     <p>Odată ce sunt instalate, puteți rula:</p>
     <pre>$ grunt component library</pre>
     <p>Pentru mai multe informații, consultați fișierul README.md din acest plugin.</p>';
$string['pluginname'] = 'Componentă de bibliotecă a interfeței utilizatorului';
$string['privacy:metadata'] = 'Plugin-ul Component library nu stochează date personale.';
$string['runjsdoc'] = 'Documentația JavaScript este generată separat față de biblioteca componentei. pentru a o rula, vă rugăm să rulați `grunt jsdoc`';
$string['showboth'] = 'Afișează ambele componente';
$string['showdefault'] = 'Afișare implicită';
$string['showhelp'] = 'Afișează cu informații de suport';
$string['showmixed'] = 'Afișare combinată';
$string['showrequired'] = 'Afișează cu componentele obligatorii';
$string['toggleviewinfo'] = 'Schimbă modul de afișare a interfeței';
