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
 * Strings for component 'factor_token', language 'ro', version '4.5'.
 *
 * @package     factor_token
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['event:token_created'] = 'Token MFA creat.';
$string['form:trust'] = 'Ai încredere în acest dispozitiv pentru {$a}.';
$string['pluginname'] = 'Dispozitiv de încredere';
$string['privacy:metadata'] = 'Pluginul Trust this device factor nu stochează date personale.';
$string['settings:expireovernight'] = 'Expiră încrederea peste noapte';
$string['settings:expireovernight_help'] = 'Acest lucru obligă jetoanele să expire peste noapte, prevenind întreruperile din timpul zilei pentru utilizatori. În schimb, li se va cere să se autentifice prin mai mulți factori la începutul unei zile după expirarea jetonului.';
$string['settings:expiry'] = 'Durata încrederii';
$string['settings:expiry_help'] = 'Durata în care un dispozitiv este de încredere înainte de a necesita o nouă autentificare cu mai mulți factori.';
$string['summarycondition'] = 'utilizatorul a avut anterior încredere în acest dispozitiv';
$string['tokenstoredindevice'] = 'Utilizatorul cu ID {$a->userid} are un token de autentificare cu mai mulți factori stocat pe dispozitivul său. <br> Informații: {$a->string}.';
