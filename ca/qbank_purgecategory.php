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
 * Strings for component 'qbank_purgecategory', language 'ca', version '4.5'.
 *
 * @package     qbank_purgecategory
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['confirmmessage'] = 'Ara purgareu la categoria de preguntes. Si continueu, aquesta categoria i totes les seves subcategories i preguntes no utilitzades s\'eliminaran permanentment. Aquesta acció no es pot desfer!';
$string['confirmpurge'] = 'Confirmeu la purga de la categoria de preguntes';
$string['iconfirm'] = 'Confirmo que entenc el que estic fent';
$string['infowithmove'] = 'La categoria \'{$a->name}\' conté {$a->subcategories} subcategories, {$a->unusedquestions} preguntes no utilitzades i {$a->usedquestions} preguntes que no es poden suprimir (preguntes que encara s\'utilitzen en alguns qüestionaris existents). Si us plau, trieu una altra categoria on moure les preguntes que no es poden suprimir.';
$string['infowithoutmove'] = 'La categoria \'{$a->name}\' conté {$a->subcategories} subcategories i {$a->unusedquestions} preguntes no utilitzades.';
$string['pluginname'] = 'Purga categories de preguntes';
$string['privacy:metadata'] = 'Aquest connector no emmagatzema cap dada personal';
$string['purgecategories'] = 'Purga categories';
$string['purgecategory:purgecategory'] = 'Elimina la categoria de preguntes amb totes les seves qüestions i categories';
$string['purgethiscategory'] = 'Purga aquesta categoria';
$string['qbankpurgecategories'] = 'Banc de preguntes: Purga categories';
$string['validationcategory'] = 'Sisplau, seleccioneu una categoria vàlida';
$string['validationconfirm'] = 'Heu de confirmar aquesta acció';
