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
 * Strings for component 'factor_email', language 'nl', version '4.5'.
 *
 * @package     factor_email
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['email:accident'] = 'Als je deze e-mail niet hebt aangevraagd, klik dan op "Ga verder" om te proberen de inlogpoging te annuleren. Als je per ongeluk op deze link hebt geklikt, klik dan op Annuleren. Er wordt dan geen actie ondernomen.';
$string['email:browseragent'] = 'De browsergegevens voor dit verzoek zijn: \'{$a}\'';
$string['email:geoinfo'] = 'Dit verzoek lijkt afkomstig te zijn van ongeveer:';
$string['email:greeting'] = 'Hallo {$a} 👋';
$string['email:ipinfo'] = 'Gegevens loginverzoek:';
$string['email:link'] = 'verificatielink';
$string['email:loginlink'] = 'Of gebruik deze {$a} als je op hetzelfde toestel bent.';
$string['email:message'] = 'Hier is je verificatiecode voor {$a->sitename} ({$a->siteurl}).';
$string['email:originatingip'] = 'Dit inlogverzoek is gedaan vanaf \'{$a}\'';
$string['email:revokelink'] = 'Als jij dit niet was, kun je {$a}.';
$string['email:revokesuccess'] = 'Deze code is succesvol ingetrokken. Alle sessies voor deze gebruiker zijn beëindigd.
     E-mail kan pas als accountbeveiliging worden gebruikt als de accountbeveiliging is geverifieerd.';
$string['email:stoploginlink'] = 'stop deze inlogpoging';
$string['email:subject'] = 'Hier is jouw verificatiecode';
$string['email:uadescription'] = 'Browseridentiteit voor dit verzoek:';
$string['email:validity'] = 'De code kan slechts één keer worden gebruikt en is geldig voor {$a}.';
$string['error:badcode'] = 'Code is niet gevonden. Dit kan een oude link zijn, er is mogelijk een nieuwe code per e-mail verzonden of de inlogpoging met deze code is gelukt.';
$string['error:parameters'] = 'Onjuiste paginaparameters.';
$string['error:wrongverification'] = 'Verkeerde code. Probeer het nog eens.';
$string['event:unauthemail'] = 'Ongeautoriseerde e-mail ontvangen';
$string['info'] = 'Je gebruikt e-mail {$a} om te autenticeren. Dit is zo ingesteld door je systeembeheerder.';
$string['logindesc'] = 'We hebben zojuist een 6-cijferige code naar jouw e-mail gestuurd: {$a}';
$string['loginoption'] = 'Laat je een code e-mailen';
$string['loginskip'] = 'Ik heb geen code ontvangen';
$string['loginsubmit'] = 'Doorgaan';
$string['logintitle'] = 'Bevestig per e-mail dat jij het bent';
$string['managefactor'] = 'Beheer e-mail';
$string['manageinfo'] = '\'{$a}\' wordt gebruikt om te authenticeren. Dit is zo ingesteld door je systeembeheerder.';
$string['pluginname'] = 'E-mail';
$string['privacy:metadata'] = 'De E-Mail Factor plugin slaat geen persoonlijke gegevens op';
$string['settings:duration'] = 'Geldigheidsduur';
$string['settings:duration_help'] = 'De periode dat de code geldig is.';
$string['settings:suspend'] = 'Schort ongeautoriseerde accounts op';
$string['settings:suspend_help'] = 'Vink dit aan om gebruikersaccounts op te schorten als er een ongeautoriseerde e-mailverificatie wordt ontvangen.';
$string['setupfactor'] = 'E-mail instellen';
$string['summarycondition'] = 'heeft een geldige e-mailconfiguratie';
$string['unauthemail'] = 'Ongeautoriseerde e-mail';
$string['unauthloginattempt'] = 'De gebruiker met id {$a->userid} heeft een ongeautoriseerde inlogpoging gedaan met behulp van e-mailverificatie van
IP {$a->ip} met browseragent {$a->useragent}';
$string['verificationcode'] = 'Voer de verificatiecode in ter bevestiging';
$string['verificationcode_help'] = 'Er is een verificatiecode naar jouw e-mailadres verzonden';
