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
 * Strings for component 'factor_grace', language 'gl', version '4.5'.
 *
 * @package     factor_grace
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['info'] = 'Permite acceder sen outro factor durante un período de tempo determinado.';
$string['pluginname'] = 'Período de graza';
$string['preferences'] = 'Preferencias do usuario';
$string['privacy:metadata'] = 'O complemento do factor Período de graza non almacena ningún dato persoal';
$string['redirectsetup'] = 'Ten que completar a configuración da autenticación multifactor antes de continuar.';
$string['revokeexpiredfactors'] = 'Revogar os factores de período de graza caducados';
$string['settings:customwarning'] = 'Contido do báner de advertencia';
$string['settings:customwarning_help'] = 'Engada aquí contido HTML personalizado para substituír a notificación de aviso do período de graza. Se pon {timeremaining} no texto, substituirase polo tempo de graza que lle queda ao usuario, e {setuplink} substituirase polo URL da páxina de configuración do usuario.';
$string['settings:forcesetup'] = 'Forzar a configuración do factor';
$string['settings:forcesetup_help'] = 'Leva o usuario á páxina de preferencias para configurar a autenticación multifactor cando remata o período de graza. Se está desmarcado, os usuarios non poderán autenticarse cando remate o período de graza.';
$string['settings:graceperiod'] = 'Período de graza';
$string['settings:graceperiod_help'] = 'Período de tempo no que os usuarios poden acceder ao sitio sen factores configurados e activados.';
$string['settings:ignorelist'] = 'Factores ignorados';
$string['settings:ignorelist_help'] = 'O período de graza non dará puntos se hai outros factores que os usuarios poden usar para autenticarse coa autenticación multifactor. O período de graza non terá en conta os factores indicados aquí ao decidir se dá puntos. Isto permite que o período de graza deixe autenticarse se outro factor, como o correo, ten problemas de configuración ou do sistema.';
$string['setupfactors'] = 'Está no período de graza e pode que non teña factores configurados abondo para acceder cando remate. Vaia a {$a->url} para comprobar o seu estado de autenticación e configurar máis factores de autenticación. O seu período de graza remata en {$a->time}.';
$string['summarycondition'] = 'está dentro do período de graza';
