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
 * Strings for component 'tool_httpsreplace', language 'sv', version '4.5'.
 *
 * @package     tool_httpsreplace
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['complete'] = 'Slutförd';
$string['count'] = 'Antal inbäddade innehållsobjekt';
$string['disclaimer'] = 'Jag är införstådd med riskerna i denna åtgärd';
$string['doclink'] = 'Konvertera till HTTPS';
$string['doit'] = 'Genomför konvertering';
$string['domain'] = 'Problematisk domän';
$string['domainexplain'] = 'När en plats konverteras från HTTP till HTTPS kommer allt inbäddat HTTP-innehåll att sluta fungera. Med det här verktyget kan du automatiskt konvertera HTTP-innehåll till HTTPS. Innan konverteringen utförs kommer innehållet att genomsökas för att hitta eventuella webbadresser som kanske inte fungerar efter konverteringen. Du kanske vill kontrollera att var och en har HTTPS tillgängligt, eller i annat fall hitta alternativa resurser.';
$string['domainexplainhelp'] = 'Dessa domäner hittades i ditt innehåll, men verkar inte stödja HTTPS-innehåll. Efter byte till HTTPS kommer innehållet från dessa webbplatser inte längre visas i Moodle för användare med säkra, moderna webbläsare. Det är möjligt att dessa platser är tillfälligt eller permanent otillgängliga och inte kommer att fungera med någon av de båda säkerhetsinställningarna. Fortsätt först efter att ha granskat dessa resultat och avgör om det externa innehållet inte är av vikt för dig.

OBS! Detta innehåll skulle inte längre gå att nå om du ändå bytte till HTTPS trots ovanstående problem.';
$string['httpwarning'] = 'Den här instansen körs fortfarande med HTTP. Du kan fortfarande köra det här verktyget och externt innehåll kommer att ändras till HTTPS. Internt innehåll kommer dock att finnas kvar på HTTP. Du kommer att behöva köra detta skript igen efter byte till HTTPS för att konvertera internt innehåll.';
$string['notimplemented'] = 'Denna funktion stöds inte av databasens drivrutin.';
$string['oktoprocede'] = 'Genomsökningen hittade inga problem med ditt innehåll. Du kan gå vidare och uppdatera eventuellt HTTP-innehåll till HTTPS.';
$string['pageheader'] = 'Uppgradera URL:er till externt placerat innehåll till HTTPS';
$string['pluginname'] = 'Konvertera till HTTPS';
$string['privacy:metadata'] = 'Pluginmodulen Konvertera till HTTPS lagrar ingen personlig information.';
$string['replacing'] = 'Ersätter HTTP-innehåll med HTTPS...';
$string['searching'] = 'Söker igenom {$a}';
$string['takeabackupwarning'] = 'Varning: Efter att ha kört det här verktyget kan ändringar inte återställas. Det rekommenderas att en säkerhetskopia på webbplatsen görs innan du fortsätter eftersom det finns en liten risk för att fel innehåll ersätts.';
$string['toolintro'] = 'Om du planerar att konvertera webbplatsen till HTTPS kan du <a href="{$a}">konvertera till HTTPS</a> för att konvertera det inbäddade innehållet till HTTPS.';
