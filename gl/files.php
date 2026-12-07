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
 * Strings for component 'files', language 'gl', version '4.5'.
 *
 * @package     files
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['contenthash'] = 'Resumo criptográfico do contido:';
$string['eventfileaddedtodraftarea'] = 'Ficheiro engadido á área de borrador';
$string['eventfiledeletedfromdraftarea'] = 'Ficheiro eliminado da área de borrador';
$string['privacy:metadata:core_userkey'] = 'Xérase e almacena un testemuño privado. Este testemuño pode usarse para acceder aos ficheiros de Moodle sen necesidade de iniciar sesión.';
$string['privacy:metadata:file_conversion:usermodified'] = 'O usuario que iniciou a conversión do ficheiro.';
$string['privacy:metadata:file_conversions'] = 'Un rexistro das conversións de ficheiros realizadas por un usuario.';
$string['privacy:metadata:files'] = 'Un rexistro dos ficheiros enviados ou compartidos por usuarios';
$string['privacy:metadata:files:author'] = 'O autor do contido do ficheiro';
$string['privacy:metadata:files:contenthash'] = 'Un resumo criptográfico do contido do ficheiro';
$string['privacy:metadata:files:filename'] = 'O nome do ficheiro na súa área de ficheiros';
$string['privacy:metadata:files:filepath'] = 'A ruta do ficheiro na súa área de ficheiros';
$string['privacy:metadata:files:filesize'] = 'O tamaño do ficheiro';
$string['privacy:metadata:files:license'] = 'A licenza do contido do ficheiro';
$string['privacy:metadata:files:mimetype'] = 'O tipo MIME do ficheiro';
$string['privacy:metadata:files:source'] = 'A orixe do ficheiro';
$string['privacy:metadata:files:timecreated'] = 'A hora na que foi creado o ficheiro';
$string['privacy:metadata:files:timemodified'] = 'A hora na que foi modificado o ficheiro';
$string['privacy:metadata:files:userid'] = 'O usuario que creou o ficheiro';
$string['redactor'] = 'Anonimización de ficheiros';
$string['redactor:exifremover'] = 'Eliminador de EXIF';
$string['redactor:exifremover:emptyremovetags'] = 'As etiquetas que se eliminan non poden estar baleiras!';
$string['redactor:exifremover:enabled'] = 'Activar o eliminador de EXIF';
$string['redactor:exifremover:enabled_desc'] = 'De forma predeterminada, o eliminador de EXIF só admite ficheiros JPG, con PHP GD ou con ExifTool se está configurado.
Usar PHP GD con este fin pode reducir a calidade da imaxe.

Para mellorar o rendemento do eliminador de EXIF, configure os axustes de ExifTool que hai a continuación.

Pode atopar máis información sobre como instalar ExifTool en {$a->link}';
$string['redactor:exifremover:failedprocessexiftool'] = 'Fallou a anonimización: non se puido procesar o ficheiro con ExifTool!';
$string['redactor:exifremover:failedprocessgd'] = 'Fallou a anonimización: non se puido procesar o ficheiro con PHP GD!';
$string['redactor:exifremover:heading'] = 'ExifTool';
$string['redactor:exifremover:mimetype'] = 'Tipos MIME admitidos';
$string['redactor:exifremover:mimetype_desc'] = 'Para engadir tipos MIME novos, asegúrese de que están incluídos en <a href="./tool/filetypes/index.php">Tipos de ficheiro</a>.';
$string['redactor:exifremover:removetags'] = 'Etiquetas EXIF que se eliminarán';
$string['redactor:exifremover:removetags_desc'] = 'As etiquetas EXIF que hai que eliminar.';
$string['redactor:exifremover:tag:all'] = 'Todas';
$string['redactor:exifremover:tag:gps'] = 'Só GPS';
$string['redactor:exifremover:tooldoesnotexist'] = 'Fallou a anonimización: ExifTool non existe!';
$string['redactor:exifremover:toolpath'] = 'Ruta a ExifTool';
$string['redactor:exifremover:toolpath_desc'] = 'Para usar ExifTool, indique a ruta ao executábel de ExifTool.
Nos sistemas Unix/Linux, a ruta adoita ser /usr/bin/exiftool.';
