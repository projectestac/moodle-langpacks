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
 * Strings for component 'factor_grace', language 'lt', version '4.5'.
 *
 * @package     factor_grace
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['info'] = 'Leidžia tam tikrą laiką prisijungti be kitų faktorių.';
$string['pluginname'] = 'Atidėjimo laikotarpis';
$string['preferences'] = 'Naudotojo parinktys';
$string['privacy:metadata'] = 'Atidėjimo laikotarpio faktoriaus papildinys nesaugo jokių asmens duomenų';
$string['redirectsetup'] = 'Norėdami tęsti, turite užbaigti kelių veiksnių autentifikavimo nustatymą.';
$string['revokeexpiredfactors'] = 'Atšaukti pasibaigusius atidėjimo laikotarpio faktorius';
$string['settings:customwarning'] = 'Įspėjamojo skydelio turinys';
$string['settings:customwarning_help'] = 'Įrašykite čia turinį, kuriuo norite pakeisti atidėjimo laikotarpio įspėjimą savo HTML turiniu. Tekste įrašytas {timeremaining} bus pakeistas naudotojo likusiu atidėjimo laikotarpiu, o {setuplink} – naudotojo nustatymų puslapio URL.';
$string['settings:forcesetup'] = 'Priverstinis faktorių nustatymas';
$string['settings:forcesetup_help'] = 'Nustato, kad naudotojas būtų nukreiptas į nuostatų puslapį, kad atliktų kelių veiksnių autentifikavimą, kai baigiasi atidėjimo laikotarpis. Jei parinktis nėra pažymėta, naudotojai negalės autentifikuotis po atidėjimo laikotarpio.';
$string['settings:graceperiod'] = 'Atidėjimo laikotarpis';
$string['settings:graceperiod_help'] = 'Laikotarpis, per kurį naudotojai gali pasiekti svetainę be sukonfigūruotų ir įjungtų faktorių.';
$string['settings:ignorelist'] = 'Ignoruojami faktoriai';
$string['settings:ignorelist_help'] = 'Atidėjimo laikotarpis neskirs taškų, jei naudotojai turi kitų faktorių, kuriuos gali naudoti kelių veiksnių autentifikavimui. Čia nurodyti faktoriai nebus įskaičiuojami, kai atidėjimo laikotarpis sprendžia, ar skirti taškus. Taip atidėjimo laikotarpis gali leisti autentifikuotis, jei kitas faktorius, pvz., el. paštas, turi konfigūracijos ar sistemos problemų.';
$string['setupfactors'] = 'Šiuo metu jums taikomas atidėjimo laikotarpis, ir jam pasibaigus galite neturėti pakankamai nustatytų faktorių, kad prisijungtumėte. Atidarykite puslapį {$a->url}, kad patikrintumėte savo autentifikavimo būseną ir nustatytumėte daugiau autentifikavimo faktorių. Iki atidėjimo laikotarpio pabaigos liko: {$a->time}.';
$string['summarycondition'] = 'yra atidėjimo laikotarpyje';
