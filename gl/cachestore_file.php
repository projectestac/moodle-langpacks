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
 * Strings for component 'cachestore_file', language 'gl', version '4.5'.
 *
 * @package     cachestore_file
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['asyncpurge'] = 'Baleirar o directorio de forma asíncrona';
$string['asyncpurge_help'] = 'Se se activa, créase o directorio novo coa revisión da caché e o directorio antigo elimínase de forma asíncrona mediante unha tarefa programada.';
$string['autocreate'] = 'Crear o directorio automaticamente';
$string['autocreate_help'] = 'Se se activa, o directorio indicado na ruta crearase automaticamente se aínda non existe.';
$string['lockwait'] = 'Tempo máximo de espera do bloqueo';
$string['lockwait_help'] = 'O tempo máximo, en segundos, que se agarda por un bloqueo exclusivo antes de ler ou escribir unha chave da caché. Só se usa nas definicións de caché que requiren bloqueo de lectura ou de escritura.';
$string['path'] = 'Ruta da caché';
$string['path_help'] = 'O directorio que se debe usar para gardar os ficheiros deste almacén de caché. Se se deixa baleiro (o predeterminado), crearase automaticamente un directorio en moodledata. Pódese usar para que o almacén de ficheiros apunte a un directorio dunha unidade con mellor rendemento (como unha en memoria).';
$string['pluginname'] = 'Caché de ficheiros';
$string['prescan'] = 'Analizar previamente o directorio';
$string['prescan_help'] = 'Se se activa, o directorio analízase cando se usa a caché por primeira vez e as solicitudes de ficheiros compróbanse primeiro cos datos da análise. Pode axudar se ten un sistema de ficheiros lento e as operacións con ficheiros lle provocan un pescozo de botella.';
$string['privacy:metadata'] = 'O complemento de almacén de caché Caché de ficheiros garda datos durante pouco tempo como parte da súa función de caché, pero estes datos bórranse regularmente.';
$string['singledirectory'] = 'Almacenar nun só directorio';
$string['singledirectory_help'] = 'Se se activa, os ficheiros (elementos da caché) gardaranse nun só directorio en vez de repartirse en varios directorios.

Isto acelera as operacións cos ficheiros, pero aumenta o risco de chegar aos límites do sistema de ficheiros.

Recoméndase activalo só se se cumpre o seguinte:

* Se sabe que o número de elementos da caché vai ser o bastante pequeno para non causar problemas no sistema de ficheiros que usa.
* Os elementos que se gardan na caché non son caros de xerar.';
$string['task_asyncpurge'] = 'Baleirar de forma asíncrona os directorios das revisións antigas da caché do almacén de ficheiros';
