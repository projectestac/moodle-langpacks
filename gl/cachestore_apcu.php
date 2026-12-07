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
 * Strings for component 'cachestore_apcu', language 'gl', version '4.5'.
 *
 * @package     cachestore_apcu
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['clusternotice'] = 'Teña en conta que APCu só é unha opción axeitada para sitios dun só nodo ou para cachés que se poden gardar localmente.
Para obter máis información, consulte a <a href="{$a}">documentación da caché de usuario de APC</a>.';
$string['notice'] = 'Aviso';
$string['pluginname'] = 'Caché de usuario APC (APCu)';
$string['prefix'] = 'Prefixo';
$string['prefix_help'] = 'O prefixo de enriba úsase para todas as chaves que se gardan nesta instancia do almacén APC. De forma predeterminada úsase o prefixo da base de datos.';
$string['prefixinvalid'] = 'O prefixo seleccionado non é válido. Só pode usar a-z A-Z 0-9-_.';
$string['prefixnotunique'] = 'O prefixo seleccionado non é único. Escolla un prefixo único.';
$string['privacy:metadata'] = 'O complemento Caché de usuario de APC (APCu) garda datos durante pouco tempo como parte da súa función de caché, pero estes datos bórranse regularmente e non se envían ao exterior de ningún xeito.';
$string['testperformance'] = 'Probar o rendemento';
$string['testperformance_desc'] = 'Se se activa, o rendemento de APCu incluirase ao ver a páxina de proba de rendemento. Non se recomenda activalo nun sitio en produción.';
