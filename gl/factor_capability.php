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
 * Strings for component 'factor_capability', language 'gl', version '4.5'.
 *
 * @package     factor_capability
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['capability:cannotpassfactor'] = 'Ten que usar outro factor na MFA para autenticarse';
$string['pluginname'] = 'Capacidade do usuario';
$string['privacy:metadata'] = 'O complemento do factor Capacidade do usuario non almacena ningún dato persoal.';
$string['settings:adminpasses'] = 'Os administradores do sitio poden pasar este factor';
$string['settings:adminpasses_help'] = 'De xeito predeterminado os administradores pasan todas as comprobacións de capacidade, incluíndo esta que usa «factor/capability:cannotpassfactor», o que significa que fallarán neste factor.
    Se está marcado, todos os administradores do sitio pasarán este factor se non teñen esta capacidade doutro rol.
    Se non está marcado, os administradores do sitio fallarán neste factor.';
$string['summarycondition'] = 'NON TEN a capacidade de factor/capability:cannotpassfactor en ningún rol, incluíndo a administración do sitio.';
