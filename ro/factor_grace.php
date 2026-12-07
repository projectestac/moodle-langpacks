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
 * Strings for component 'factor_grace', language 'ro', version '4.5'.
 *
 * @package     factor_grace
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['info'] = 'Permite autentificarea fără alt factor pentru o perioadă de timp specificată.';
$string['pluginname'] = 'Perioadă de grație';
$string['preferences'] = 'Preferințele utilizatorului';
$string['privacy:metadata'] = 'Pluginul factor Perioadă de grație nu stochează date personale';
$string['redirectsetup'] = 'Trebuie să completezi configurarea autentificare Multi-factor înainte de a putea fi folosită.';
$string['revokeexpiredfactors'] = 'Revocați factorii perioadei de grație expirate';
$string['settings:customwarning'] = 'Textul banner-ului de avertizare';
$string['settings:customwarning_help'] = 'Adăugați conținut aici pentru a înlocui notificarea de avertizare de grație cu conținut HTML personalizat. Adăugând marcatorul {timeremaining} în text îl va înlocui cu durata actuală de grație pentru utilizator, iar marcatorul {setuplink} va înlocui cu adresa URL a paginii de configurare pentru utilizator.';
$string['settings:forcesetup'] = 'Fortează configurarea factorului';
$string['settings:forcesetup_help'] = 'Forțează un utilizator să acceseze pagina de preferințe pentru a configura autentificarea cu mai mulți factori când expiră Perioada de grație. Dacă nu este bifată, utilizatorii nu se vor putea autentifica când expiră Perioada de grație.';
$string['settings:graceperiod'] = 'Perioadă de grație';
$string['settings:graceperiod_help'] = 'Perioada de timp în care utilizatorii pot accesa site-ul fără factori configurați și activați.';
$string['settings:ignorelist'] = 'Factori ignorați';
$string['settings:ignorelist_help'] = 'Perioada de grație nu va oferi puncte dacă există și alți factori pe care utilizatorii îi pot folosi pentru a se autentifica cu autentificarea cu mai mulți factori. Orice factor de aici nu va fi luat în considerare în perioada de grație atunci când se decide dacă se acordă puncte. Acest lucru poate permite Perioadei de grație să permită autentificarea dacă un alt factor, cum ar fi e-mailul, are probleme de configurare sau de sistem.';
$string['setupfactors'] = 'În prezent vă aflați în perioada de grație și este posibil să nu aveți destui factori configurați pentru a vă conecta odată ce perioada de grație expiră. Accesați {$a->url} pentru a vă verifica starea de autentificare și pentru a configura mai mulți factori de autentificare. Perioada de grație expiră în {$a->time}.';
$string['summarycondition'] = 'este în perioada de grație';
