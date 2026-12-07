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
 * Strings for component 'tool_httpsreplace', language 'eu', version '4.5'.
 *
 * @package     tool_httpsreplace
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['complete'] = 'Osatu da';
$string['count'] = 'Enbotatutako edukien elementu kopurua';
$string['disclaimer'] = 'Eragiketa honen arriskuak ulertzen ditut';
$string['doclink'] = 'HTTPS bihurtzeko tresna';
$string['doit'] = 'Egin bihurketa';
$string['domain'] = 'Domeinu problematikoa';
$string['domainexplain'] = 'Gune bat HTTP-tik HTTPS-ra mugitzen denean, enbotatutako HTTP edukiek funtzionatzeari uzten diote. Erreminta honek HTTP edukiak HTTPS-ra automatikoki bihurtzea ahalbidetzen dizu.

Bihurketa egin baino lehen, edukiak aztertuko dira bihurketa egin ondoren funtzionatuko ez duten URLak aurkitzeko. Ziurrenik bakoitza HTTPS bidez eskuragarri dagoen konprobatu nahiko duzu, edo ordezko baliabideak aurkitu.';
$string['domainexplainhelp'] = 'Zure edukietan domeinu hauek aurkitu dira, baina dirudienez ez dute HTTPS edukirik onartzen. HTTPS-ra aldatu ondoren, Moodlen gune hauetatik enbotatutako edukiak ez zaizkie erakutsiko nabigatzaile modernoak dituzten erabiltzaileei. Baliteke ere gune hauek behin-behinean edo behin betiko ez eskuragarri egotea eta horrela bada ez dute funtzionatuko edozein segurtasun-konfigurazio jarrita ere. Aurrera egin soilik emaitza hauek aztertu eta kanpoko eduki hauek funtsezkoak ez direla erabaki ondoren. Oharra: Aurrera egin ez arren eduki hauek ez dira erakutsiko HTTPS-ra mugitu ondoren.';
$string['httpwarning'] = 'Instantzia honek oraindik HTTP erabiltzen du. Halere erreminta hau erabili dezakezu kanpoko edukiak HTTPS-ra aldatzeko, baina barne edukiak HTTP erabiliz bidaltzen jarraituko da. Script hau berriz exekutatu beharko duzu HTTPS-ra aldatu ondoren barne-edukiak HTTPS-ra ere mugitzeko.';
$string['notimplemented'] = 'Sentitzen dugu, funtzio hau ez dago eskuragarri zure datu-basearen kontrolatzailean.';
$string['oktoprocede'] = 'Bilaketak ez du arazorik aurkitu zure edukietan. Eguneratzearekin aurrera egin dezakezu HTTP bidezko edukiak HTTPS erabili dezaten.';
$string['pageheader'] = 'Eguneratu HTTPS-ra kanpoko edukien URLak';
$string['pluginname'] = 'HTTPS bihurtzeko tresna';
$string['privacy:metadata'] = 'HTTPS bihurtzeko tresna pluginak ez du datu pertsonalik biltzen.';
$string['replacing'] = 'HTTP edukia HTTPS-rekin ordezkatzen...';
$string['searching'] = 'Searching {$a}(r)en bila';
$string['takeabackupwarning'] = 'Kontuz: erreminta hau exekutatu ondoren aldaketek ez dute atzera bueltarik. Gunearen segurtasun-kopia bat egitea gomendatzen da aurrera egin baino lehen, edukiaren ordezkatze okerra egoteko arrisku txiki bat dagoelako.';
$string['toolintro'] = 'Zure gunea HTTPS-ra bihurtzeko asmoa baduzu, <a href="{$a}">HTTPS bihurtzeko tresna</a> erabil dezakezu zure enbotatutako edukia ere HTTPS-ra bihurtzeko.';
