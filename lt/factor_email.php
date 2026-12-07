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
 * Strings for component 'factor_email', language 'lt', version '4.5'.
 *
 * @package     factor_email
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['email:accident'] = 'Jei šio el. laiško neprašėte, spustelėkite „Tęsti“, kad prisijungimo bandymas būtų anuliuotas. Jei nuorodą spustelėjote netyčia, spustelėkite „Atšaukti“ ir nieko nebus atlikta.';
$string['email:browseragent'] = 'Šios užklausos naršyklės duomenys yra šie: „{$a}“';
$string['email:geoinfo'] = 'Panašu, kad ši užklausa pateikta maždaug iš:';
$string['email:greeting'] = 'Sveiki, {$a},';
$string['email:ipinfo'] = 'Išsami prisijungimo užklausos informacija:';
$string['email:link'] = 'patvirtinimo nuorodą';
$string['email:loginlink'] = 'Arba, jei naudojate tą patį įrenginį, naudokite šią {$a}.';
$string['email:message'] = 'Toliau pateikiamas jūsų patvirtinimo kodas svetainei „{$a->sitename}“ ({$a->siteurl}).';
$string['email:originatingip'] = 'Ši prisijungimo užklausa pateikta iš IP adreso {$a}';
$string['email:revokelink'] = 'Jei tai buvote ne jūs, galite {$a}.';
$string['email:revokesuccess'] = 'Šis kodas sėkmingai atšauktas. Visi šio naudotojo seansai baigti.
    El. paštas negalės būti naudojamas kaip faktorius, kol nebus patikrintas paskyros saugumas.';
$string['email:stoploginlink'] = 'sustabdyti šį prisijungimo bandymą';
$string['email:subject'] = 'Jūsų patvirtinimo kodas';
$string['email:uadescription'] = 'Šios užklausos naršyklės identifikatorius:';
$string['email:validity'] = 'Kodas gali būti naudojamas tik vieną kartą ir galioja {$a}.';
$string['error:badcode'] = 'Kodas nerastas. Tai gali būti sena nuoroda, el. paštu išsiųstas naujas kodas arba bandymas prisijungti naudojant šį kodą buvo sėkmingas.';
$string['error:parameters'] = 'Neteisingi puslapio parametrai.';
$string['error:wrongverification'] = 'Neteisingas kodas. Bandykite dar kartą.';
$string['event:unauthemail'] = 'Gautas neautorizuotas el. laiškas';
$string['info'] = 'Autentifikavimui naudojate el. pašto adresą {$a}. Jį nustatė jūsų svetainės administratorius.';
$string['logindesc'] = 'Ką tik išsiuntėme 6 skaitmenų kodą jūsų el. pašto adresu: {$a}';
$string['loginoption'] = 'Gauti kodą el. paštu';
$string['loginskip'] = 'Negavau kodo';
$string['loginsubmit'] = 'Tęsti';
$string['logintitle'] = 'Patvirtinkite, kad tai jūs, naudodami el. paštą';
$string['managefactor'] = 'Tvarkyti el. paštą';
$string['manageinfo'] = '„{$a}“ naudojamas autentifikavimui. Tai nustatė jūsų administratorius.';
$string['pluginname'] = 'El. paštas';
$string['privacy:metadata'] = 'El. pašto faktoriaus papildinys nesaugo jokių asmens duomenų';
$string['settings:duration'] = 'Galiojimo trukmė';
$string['settings:duration_help'] = 'Kodo galiojimo laikotarpis.';
$string['settings:suspend'] = 'Sustabdyti neautorizuotų paskyrų galiojimą';
$string['settings:suspend_help'] = 'Pažymėkite šią parinktį, kad sustabdytumėte naudotojų paskyras, jei gaunamas neautorizuotas el. pašto patvirtinimas.';
$string['setupfactor'] = 'El. pašto nustatymai';
$string['summarycondition'] = 'turi galiojantį el. pašto nustatymą.';
$string['unauthemail'] = 'Neautorizuotas el. paštas';
$string['unauthloginattempt'] = 'Naudotojas, kurio ID {$a->userid}, bandė neteisėtai prisijungti naudodamasis el. pašto patvirtinimu iš
IP {$a->ip}, naršyklės agentas: {$a->useragent}.';
$string['verificationcode'] = 'Patvirtinimui įveskite patvirtinimo kodą';
$string['verificationcode_help'] = 'Patvirtinimo kodas buvo išsiųstas jūsų el. paštu.';
