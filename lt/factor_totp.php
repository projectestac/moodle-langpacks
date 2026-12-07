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
 * Strings for component 'factor_totp', language 'lt', version '4.5'.
 *
 * @package     factor_totp
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['action:manage'] = 'Tvarkyti laiku paremto vienkartinių slaptažodžių (TOTP) autentifikatorių';
$string['action:revoke'] = 'Pašalinti laiku paremto vienkartinių slaptažodžių (TOTP) autentifikatorių';
$string['devicename'] = 'Įrenginio žyma';
$string['devicename_help'] = 'Tai įrenginys, kuriame įdiegta autentifikatoriaus programėlė. Galite nustatyti kelis įrenginius, todėl ši žyma padeda atsekti, kurie iš jų naudojami. Kiekvieną įrenginį turėtumėte nustatyti su atskiru unikaliu kodu, kad juos būtų galima atšaukti atskirai.';
$string['devicenameexample'] = 'pvz., „Darbinis iPhone 11“';
$string['error:alreadyregistered'] = 'Šis laikinis vienkartinis slaptažodis (TOTP) jau užregistruotas.';
$string['error:codealreadyused'] = 'Šis kodas jau buvo naudojamas autentiškumui nustatyti. Palaukite, kol bus sugeneruotas naujas kodas, ir bandykite dar kartą.';
$string['error:futurecode'] = 'Šis kodas negalioja. Patikrinkite, ar autentifikatoriaus įrenginyje nurodytas laikas yra teisingas, ir bandykite dar kartą.
    Dabartinis sistemos laikas yra {$a}.';
$string['error:oldcode'] = 'Šis kodas yra per senas. Patikrinkite, ar autentifikatoriaus įrenginyje nurodytas laikas yra teisingas, ir bandykite dar kartą.
    Dabartinis sistemos laikas yra {$a}.';
$string['error:wrongverification'] = 'Neteisingas patvirtinimo kodas.';
$string['factorsetup'] = 'Programėlės nustatymai';
$string['info'] = 'Sugeneruokite patvirtinimo kodą naudodami autentifikatoriaus programėlę.';
$string['logindesc'] = 'Naudokite autentifikavimo programėlę savo mobiliajame įrenginyje, kad sugeneruotumėte kodą.';
$string['loginoption'] = 'Naudokite „Authenticator“ programėlę';
$string['loginskip'] = 'Neturiu savo įrenginio';
$string['loginsubmit'] = 'Tęsti';
$string['logintitle'] = 'Patvirtinkite, kad tai jūs, naudodamiesi mobiliąja programėle';
$string['managefactor'] = 'Autentifikatoriaus programėlės valdymas';
$string['managefactorbutton'] = 'Tvarkyti';
$string['manageinfo'] = 'Autentifikavimui naudojate „{$a}“.';
$string['pluginname'] = '„Authenticator“ programėlė';
$string['privacy:metadata'] = 'Programos „Authenticator“ faktoriaus papildinys nesaugo jokių asmeninių duomenų.';
$string['replacefactor'] = 'Pakeisti autentifikatoriaus programą';
$string['replacefactorconfirmation'] = 'Pakeisti „{$a}“ autentifikatoriaus programą?';
$string['revokefactorconfirmation'] = 'Pašalinti „{$a}“ autentifikatoriaus programą?';
$string['settings:totplink'] = 'Rodyti mobiliosios programėlės nustatymų nuorodą';
$string['settings:totplink_help'] = 'Jei įjungta, naudotojas matys trečią nustatymo parinktį su tiesiogine otpauth:// nuoroda';
$string['settings:window'] = 'TOTP patikros langas';
$string['settings:window_help'] = 'TOTP langas atspindi leistiną laiko nuokrypį ir nurodo, kiek laiko galioja kiekvienas kodas.
    Laikotarpis, t. y. laikas tarp naujai sugeneruojamų kodų, yra 30 sekundžių.
    Jei langas yra 15 (numatytoji reikšmė), o dabartinė laiko žyma yra 147682209, tikrinami OTP, atitinkantys laiko žymas 147682194 (147682209 - 15), 147682209 ir 147682224 (147682209 + 15).
    Langas turi būti mažesnis nei 30. Todėl šis patikrinimas apima ankstesnį OTP, bet ne kitą.
    Jei naudotojų įrenginių laikrodžiai dažnai būna šiek tiek netikslūs, kaip laikiną sprendimą galite nustatyti didesnę reikšmę (iki 29).';
$string['setupfactor'] = 'Autentifikatoriaus programėlės nustatymas';
$string['setupfactor:account'] = 'Paskyra:';
$string['setupfactor:devicename'] = 'Įrenginio pavadinimas';
$string['setupfactor:devicenameinfo'] = 'Tai padeda nustatyti, į kurį įrenginį siunčiamas patvirtinimo kodas.';
$string['setupfactor:enter'] = 'Įveskite informaciją rankiniu būdu';
$string['setupfactor:instructionsdevicename'] = '1. Suteikite savo prietaisui pavadinimą.';
$string['setupfactor:instructionsscan'] = '2. Nuskaitykite QR kodą autentifikatoriaus programėle.';
$string['setupfactor:instructionsverification'] = '3. Įveskite patvirtinimo kodą.';
$string['setupfactor:intro'] = 'Norėdami nustatyti šį metodą, turite turėti įrenginį su autentifikatoriaus programėle. Jei programėlės neturite, galite ją atsisiųsti. Pavyzdžiui, <a href="https://2fas.com/" target="_blank">2FAS Auth</a>, <a href="https://freeotp.github.io/" target="_blank">FreeOTP</a>, Google Authenticator, Microsoft Authenticator arba Twilio Authy.';
$string['setupfactor:key'] = 'Slaptasis raktas:';
$string['setupfactor:link'] = 'Arba įveskite duomenis rankiniu būdu.';
$string['setupfactor:link_help'] = 'Jei naudojate mobilųjį įrenginį, kuriame jau įdiegta autentifikatoriaus programėlė, ši nuoroda gali veikti. Atkreipkite dėmesį, kad naudojant TOTP tame pačiame įrenginyje, kuriuo prisijungiate, KVA nauda gali sumažėti.';
$string['setupfactor:linklabel'] = 'Atidaryti šiame įrenginyje jau įdiegtą programą';
$string['setupfactor:mode'] = 'Režimas:';
$string['setupfactor:mode:timebased'] = 'Laiku pagrįstas';
$string['setupfactor:scan'] = 'Nuskaityti QR kodą';
$string['setupfactor:scanfail'] = 'Nepavyksta nuskaityti?';
$string['setupfactor:scanwithapp'] = 'Nuskaitykite QR kodą naudodami pasirinktą autentifikavimo programą.';
$string['setupfactor:verificationcode'] = 'Patvirtinimo kodas';
$string['setupfactorbutton'] = 'Nustatyti';
$string['summarycondition'] = 'naudojant TOTP programėlę';
$string['systimeformat'] = '%H:%M:%S %Z';
$string['verificationcode'] = 'Įveskite 6 skaitmenų patvirtinimo kodą';
$string['verificationcode_help'] = 'Atidarykite autentifikatoriaus programėlę, pvz., „Google Authenticator“, ir ieškokite 6 skaitmenų kodo, atitinkančio šią svetainę ir naudotojo vardą.';
