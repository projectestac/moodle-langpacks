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
 * Strings for component 'mlbackend_python', language 'gl', version '4.5'.
 *
 * @package     mlbackend_python
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['errornoconfigdata'] = 'A configuración do servidor non está completa.';
$string['errorserver'] = 'Erro do servidor {$a}';
$string['host'] = 'Servidor';
$string['hostdesc'] = 'Servidor';
$string['packageinstalledshouldbe'] = 'Hai que actualizar o paquete de Python moodlemlbackend. A versión requirida é «{$a->required}» e a instalada é «{$a->installed}».';
$string['packageinstalledtoohigh'] = 'O paquete de Python moodlemlbackend non é compatíbel con esta versión de Moodle. A versión requirida é «{$a->required}» ou superior, sempre que sexa compatíbel coa API. A versión instalada, «{$a->installed}», é demasiado alta.';
$string['password'] = 'Contrasinal';
$string['passworddesc'] = 'A cadea de caracteres que se usa como contrasinal para a comunicación entre o servidor de Moodle e o servidor de Python.';
$string['pluginname'] = 'Backend de aprendizaxe automática de Python';
$string['port'] = 'Porto';
$string['portdesc'] = 'Porto';
$string['privacy:metadata'] = 'O complemento de backend de aprendizaxe automática de Python non almacena ningún dato persoal.';
$string['pythonpackagenotinstalled'] = 'O paquete de Python moodlemlbackend non está instalado ou ten algún problema. Execute «{$a}» dende a interface de liña de ordes para obter máis información.';
$string['pythonpathnotdefined'] = 'Non se definiu a ruta ao executábel de Python. Vaia a «{$a}» para definila.';
$string['secure'] = 'Usar HTTPS';
$string['securedesc'] = 'Se se usa HTTP ou HTTPS.';
$string['serversettingsinfo'] = 'Se se activa «Usar un servidor», amosaranse os axustes do servidor.';
$string['tensorboardinfo'] = 'Inicie TensorBoard dende a liña de ordes escribindo tensorboard --logdir=\'{$a}\' no seu servidor web.';
$string['username'] = 'Nome de usuario';
$string['usernamedesc'] = 'A cadea de caracteres que se usa como nome de usuario para a comunicación entre o servidor de Moodle e o servidor de Python.';
$string['useserver'] = 'Usar un servidor';
$string['useserverdesc'] = 'O paquete Python do backend de aprendizaxe automática non está instalado no servidor web senón nun servidor diferente.';
