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
 * Strings for component 'hotpot', language 'nl', version '4.5'.
 *
 * @package     hotpot
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['abandoned'] = 'verlaten';
$string['abandonhotpot'] = 'Jouw resultaten tot nu toe worden bewaard, maar je kunt deze activiteit later niet vervolgen of opnieuw beginnen.';
$string['activitycloses'] = 'Activiteit sluit';
$string['activitygrade'] = 'Activiteitscijfer';
$string['activityopens'] = 'Activiteit opent';
$string['added'] = 'Toegevoegd';
$string['addquizchain'] = 'Voeg een reeks testen toe';
$string['addquizchain_help'] = 'Moeten alle testen in een testenreeks toegevoegd worden?

**Nee**&nbsp; er wordt slechts één test aan de cursus toegevoegd

**Ja**&nbsp; als het bronbestand een **testbestand** is, wordt het behandeld als het begin van een testenreeks en worden alle testen in de reeks met identieke instellingen aan de cursus toegevoegd. Elke test in de reeks moet een link hebben naar het volgende bestand in de reeks.

Als het bronbestand een **map** is, worden alle herkenbare testen in de map aan de cursus toegevoegd om een testenreeks met identieke instellingen te vormen.

Als het bronbestand een **unitbestand** is, zoals een Hot Potatoes masher-bestand of index.html, worden de testen die in het unitbestand staan aan de cursus toegevoegd als een testenreeks met identieke instellingen.';
$string['allowpaste'] = 'Sta plakken toe';
$string['allowpaste_help'] = 'Als deze instelling is geactiveerd, kunnen studenten tekst kopiëren, plakken en slepen naar tekst-input-boxen.';
$string['allowreview'] = 'Opnieuw bekijken toestaan';
$string['allowreview_help'] = 'Indien ingeschakeld kunnen leerlingen hun testen opnieuw bekijken nadat ze gesloten zijn.';
$string['analysisreport'] = 'Itemanalyse';
$string['attempted'] = 'Geprobeerd';
$string['attemptlimit'] = 'Limiet aantal pogingen';
$string['attemptlimit_help'] = 'Het maximale aantal pogingen die een leerling mag proberen met deze HotPot-activiteit.';
$string['attemptnumber'] = 'Pogingnummer';
$string['attempts'] = 'Pogingen';
$string['attemptscore'] = 'Pogingcijfer';
$string['attemptsunlimited'] = 'Onbeperkt aantal pogingen';
$string['average'] = 'Gemiddelde';
$string['averagescore'] = 'Gemiddeld cijfer';
$string['bodystyles'] = 'Body stijl';
$string['bodystylesbackground'] = 'Achtergrondkleur en afbeelding';
$string['bodystylescolor'] = 'Tekstkleur';
$string['bodystylesfont'] = 'Lettertypegrootte en -familie';
$string['bodystylesmargin'] = 'Linker- en rechtermarge';
$string['cacherecords'] = 'HotPot cache records';
$string['canrestarthotpot'] = 'Jouw resultaten tot nu toe worden bewaard en je kunt "{$a}" later opnieuw beginnen';
$string['canresumehotpot'] = 'Jouw resultaten tot nu toe worden bewaard en je kunt "{$a}" later verder gaan';
$string['checks'] = 'Controles';
$string['checksomeboxes'] = 'Zet vinkjes';
$string['clearcache'] = 'HotPot cache leegmaken';
$string['cleardetails'] = 'HotPot-details verwijderen';
$string['clearedcache'] = 'De HotPot cache is leeggemaakt.';
$string['cleareddetails'] = 'De HotPot-details zijn verwijderd.';
$string['clickreporting'] = 'Schakel klikrapportering in';
$string['clickreporting_help'] = 'Indien ingeschakeld wordt er bijgehouden wanneer er op een een hint-, een aanwijzing- of een controleerknop geklikt wordt. Hierdoor kan de leraar een gedetailleerd rapport krijgen van de status van de test bij elke klik. Anders wordt er slechts één gegeven bijgehouden per testpoging.';
$string['clicktrailreport'] = 'kliksporen';
$string['closed'] = 'Deze activiteit is gesloten.';
$string['clues'] = 'Ideeën';
$string['completed'] = 'Afgewerkt';
$string['completioncompleted'] = 'Voltooide status is vereist';
$string['completiondetail:completed'] = 'Bereik de status "Voltooid"';
$string['completiondetail:mingrade'] = 'Behaal een cijfer van minstens {$a}';
$string['completiondetail:pass'] = 'Behaal een slaagcijfer';
$string['completionmingrade'] = 'Minimaal cijfer is vereist';
$string['completionpass'] = 'Vereist cijfer om te slagen';
$string['completionwarning'] = 'Deze velden zijn uitgeschakeld als het hoogste cijfer voor deze activiteit is "Geen cijfer" of de cijferweging is "Geen weging"';
$string['configbodystyles'] = 'Standaard zullen de Moodle themastijlen de HotPot activiteitsstijlen overschrijven. Je kunt hier opgeven welke HotPot-stijlen voorrang moeten krijgen op de Moodle themastijlen.';
$string['configenablecache'] = 'Een cache van HotPot-testen bijhouden kan de snelheid van het tonen van testen aan leerlingen gevoelig verhogen.';
$string['configenablecron'] = 'Geef de uren in jouw tijdszone wanneer het HotPot cron-script mag lopen.';
$string['configenablemymoodle'] = 'Deze instelling controleert of HotPots op de startpagina getoond mogen worden of niet.';
$string['configenableobfuscate'] = 'Het verdoezelen van de tekst strings en URL\'s in javascript-code, maakt het moeilijker om antwoorden te raden door de bron van de HTML-pagina te bekijken in de browser.';
$string['configenableswf'] = 'Sta inbedding van SWF-bestanden in HotPot activiteiten toe. Als dit is ingeschakeld, overschrijft deze instelling de instelling filter_mediaplugin_enable_swf.';
$string['configfile'] = 'Configuratiebestand';
$string['configframeheight'] = 'Als er een test wordt weergegeven in een frame, dan is deze waarde de hoogte (in pixels) van het frame dat de Moodle navigatiebalk bevat.';
$string['configlocation'] = 'Configuratiebestandslocatie';
$string['configlockframe'] = 'Als deze instelling is ingeschakeld, dan zal het navigatieframe, als het gebruikt wordt, geblokkeerd worden, zodat het niet kan scrollen, niet herschaald kan worden en geen rand heeft.';
$string['configmaxeventlength'] = 'Als een HotPot zowel een open- als een sluitdatum heeft en het verschil tussen de twee groter is dan het aantal dagen hier gespecificeerd, dan worden twee agendapunten toegevoegd aan de cursuskalender. Voor een kortere duur of wanneer er slechts één datum is opgegeven, wordt er slechts één gebeurtenis aan de agenda toegevoegd. Als er geen tijd is opgegeven, dan wordt er geen agenda-item toegevoegd.';
$string['configstoredetails'] = 'Als deze instelling is ingeschakeld, dan zullen de ruwe XML-gegevens van pogingen tot HotPot tests opgeslagen worden in de hotpot_details tabel. Hiermee kunnen testpogingen opnieuw beoordeeld worden met wijzigingen in het HotPot test beoordelingssysteem. Let op, want het inschakelen van deze optie op een drukke site zal ertoe leiden dat de hotpot_details tabel zeer snel groeit.';
$string['confirmdeleteattempts'] = 'Wil je deze pogingen echt verwijderen?';
$string['confirmstop'] = 'Weet je zeker dat je deze pagina wil verlaten?';
$string['correct'] = 'juist';
$string['couldnotinsertsubmissionform'] = 'Kon formulier niet invoegen';
$string['d_index'] = 'Discriminatie-index';
$string['delay1'] = 'Vertraging 1';
$string['delay1_help'] = 'De minimale vertraging tussen de eerste en de tweede poging.';
$string['delay1summary'] = 'Tijd tussen de eerste en de tweede poging.';
$string['delay2'] = 'Vertraging 2';
$string['delay2_help'] = 'De minimale vertraging na de tweede poging.';
$string['delay2summary'] = 'Tijd tussen latere pogingen';
$string['delay3'] = 'Vertraging 3';
$string['delay3_help'] = 'Deze instelling bepaalt de vertraging tussen het beëindigen van de test en het teruggeven van de controle over het scherm aan Moodle.

**Gebruik specifieke vertraging**&nbsp; de controle wordt na de opgegeven vertraging teruggegeven aan Moodle.

**Gebruik instellingen in bron- / sjabloonbestand**&nbsp; de controle wordt teruggegeven aan Moodle na het aantal seconden dat is opgegeven in het bronbestand of de sjabloonbestanden voor deze output-opmaak.

**Wacht tot de leerling op OK klikt**&nbsp; de controle wordt teruggegeven aan Moodle nadat de leerling in het voltooiingsbericht van de test op de knop OK heeft geklikt.

**Ga niet automatisch verder**&nbsp; de controle wordt na het einde van de test niet teruggegeven aan Moodle. De leerling kan vrij weg navigeren van de testpagina.

Let op: de testresultaten worden altijd direct naar Moodle teruggestuurd zodra de test is voltooid of afgebroken, ongeacht deze instelling.';
$string['delay3afterok'] = 'Wacht tot de leerling op OK klikt';
$string['delay3disable'] = 'Ga niet automatisch verder.';
$string['delay3specific'] = 'Gebruik specifieke vertraging';
$string['delay3summary'] = 'Wachttijd aan het eind van de test';
$string['delay3template'] = 'Gebruik instellingen in bron- / sjabloonbestand';
$string['deleteallattempts'] = 'Verwijder alle pogingen';
$string['deleteattempts'] = 'Verwijder pogingen';
$string['detailsrecords'] = 'HotPot-detailrecords';
$string['duration'] = 'Duur';
$string['enablecache'] = 'HotPot cache inschakelen';
$string['enablecron'] = 'HotPot cron inschakelen';
$string['enablemymoodle'] = 'Toon HotPots op Mijn Startpagina';
$string['enableobfuscate'] = 'Verdoezelen van tekst en media-spelers';
$string['enableswf'] = 'Sta emedden van SWF-bestanden in HotPot-activiteiten toe.';
$string['entry_attempts'] = 'Pogingen';
$string['entry_dates'] = 'Data';
$string['entry_grading'] = 'Beoordeling';
$string['entry_title'] = 'Unit naam als titel';
$string['entrycm'] = 'Vorige activiteit';
$string['entrycm_help'] = 'Deze instelling geeft aan een Moodle activiteit een minimumcijfer dat voor die activiteit die moet worden bereikt voordat deze HotPot activiteit kan worden geprobeerd.

De leraar kan een specifieke activiteit kiezen of een van de volgende algemene instellingen:

* Vorige activiteit in deze cursus
* Vorige activiteit in deze sectie
* Vorige HotPot in deze cursus
* Vorige HotPot in deze sectie';
$string['entrycmcourse'] = 'Vorige activiteit in deze cursus';
$string['entrycmsection'] = 'Vorige activiteit in deze cursussectie';
$string['entrycompletionwarning'] = 'Voor je aan deze activiteit begint, moet je naar {$a} kijken.';
$string['entrygrade'] = 'Vorig activiteitscijfer';
$string['entrygradewarning'] = 'Je kunt deze activiteit niet starten voor je cijfer groter is dan {$a->entrygrade}% is voor {$a->entryactivity}. Op dit ogenblik is je cijfer voor die activiteit  {$a->usergrade}%';
$string['entryhotpotcourse'] = 'Vorige HotPot in deze cursus';
$string['entryhotpotsection'] = 'Vorige HotPot in deze cursussectie';
$string['entryoptions'] = 'Opties startpagina';
$string['entryoptions_help'] = 'Met deze selectievakjes schakel je de weergave van items op de startpagina van de HotPot in of uit.

**Unitnaam als titel**&nbsp; indien aangevinkt wordt de unitnaam getoond als titel van de startpagina.

**Beoordeling**&nbsp; indien aangevinkt wordt de beoordelingsinformatie van de HotPot getoond op de startpagina.

**Data**&nbsp; indien aangevinkt worden de open- en sluitdata van de HotPot getoond op de startpagina.

**Pogingen**&nbsp; indien aangevinkt wordt een tabel getoond met de gegevens van eerdere pogingen van de gebruiker voor deze HotPot. Pogingen die hervat kunnen worden, hebben een knop om te hervatten in de meest rechtse kolom.';
$string['entrypage'] = 'Toon startpagina';
$string['entrypage_help'] = 'Moeten leerlingen een startpagina te zien krijgen voordat ze de HotPot-activiteit beginnen?

**Ja**&nbsp; de leerlingen krijgen een startpagina te zien voordat ze de HotPot beginnen. De inhoud van de startpagina wordt bepaald door de opties voor de startpagina van de HotPot.

**Nee**&nbsp; de leerlingen krijgen geen startpagina te zien en beginnen de HotPot meteen.

Een startpagina wordt altijd getoond aan de leraar, zodat die toegang heeft tot de rapporten en de pagina om testen te bewerken';
$string['entrypagehdr'] = 'Startpagina';
$string['entrytext'] = 'Tekst startpagina';
$string['error_disabledfilter'] = 'Dit mediabestand kan niet worden weergegeven, omdat de instelling "{$a}" op deze site is uitgeschakeld.';
$string['event_attempt_reviewed'] = 'HotPot-poging nagekeken';
$string['event_attempt_reviewed_description'] = 'De gebruiker met ID  "{$a->userid}" heeft een poging nagekeken in de "HotPot"-activiteit met cursus module-ID "{$a->cmid}"';
$string['event_attempt_reviewed_explanation'] = 'Een gebruiker heeft net een poging van een HotPot-activiteit nagekeken';
$string['event_attempt_started'] = 'HotPot-poging gestart';
$string['event_attempt_started_description'] = 'De gebruiker met ID  "{$a->userid}" heeft een poging gestart in de "HotPot"-activiteit met cursus module-ID "{$a->cmid}"';
$string['event_attempt_started_explanation'] = 'Een gebruiker heeft net een poging gestart in een HotPot-activiteit';
$string['event_attempt_submitted'] = 'HotPot-poging ingestuurd';
$string['event_attempt_submitted_description'] = 'De gebruiker met ID  "{$a->userid}" heeft een poging ingestuurd in de "HotPot"-activiteit met cursus module-ID "{$a->cmid}"';
$string['event_attempt_submitted_explanation'] = 'Een gebruiker heeft net een poging ingestuurd in een HotPot-activiteit';
$string['event_base'] = 'HotPot-gebeurtenis gedetecteerd';
$string['event_base_description'] = 'De gebruiker met ID  "{$a->userid}" heeft een gebeurtenis geinitieerd in de "HotPot"-activiteit met cursus module-ID "{$a->cmid}"';
$string['event_base_explanation'] = 'Er is een gebeurtenis gedetecteerd door de HotPot-module';
$string['event_report_viewed'] = 'HotPot-rapport bekeken';
$string['event_report_viewed_description'] = 'De gebruiker met ID  "{$a->userid}" heeft een rapport over pogingen bekeken in de "HotPot"-activiteit met cursus module-ID "{$a->cmid}"';
$string['event_report_viewed_explanation'] = 'Een gebruiker heeft een rapport over pogingen in een HotPot-activiteit bekeken';
$string['exit_areyouok'] = 'Hallo, ben je daar nog?';
$string['exit_attemptscore'] = 'Je cijfer voor die poging was {$a}';
$string['exit_course'] = 'Cursus';
$string['exit_course_text'] = 'Keer terug naar de hoofdpagina van de cursus';
$string['exit_encouragement'] = 'Aanmoediging';
$string['exit_excellent'] = 'Schitterend!';
$string['exit_feedback'] = 'Verlaat pagina-feedback';
$string['exit_feedback_help'] = 'Met deze opties schakel je de weergave van feedbackitems op de verlaatpagina van een HotPot in of uit.

**Unitnaam als titel**&nbsp; indien aangevinkt wordt de unitnaam getoond als titel van de verlaatpagina.

**Aanmoediging**&nbsp; indien aangevinkt wordt wat aanmoediging getoond op de verlaatpagina. De aanmoediging hangt af van het cijfer voor de HotPot:
&nbsp; **&gt; 90%**: Schitterend!
&nbsp; **&gt; 60%**: Goed gedaan
&nbsp; **&gt; 0%**: Goed geprobeerd
&nbsp; **= 0%**: Gaat het?

**Cijfer voor unitpoging**&nbsp; indien aangevinkt wordt het cijfer voor de zojuist voltooide unitpoging getoond op de verlaatpagina.

**Unitcijfer**&nbsp; indien aangevinkt wordt het cijfer voor de HotPot getoond op de verlaatpagina.

Als de beoordelingsmethode voor de unit op hoogste cijfer staat, wordt bovendien een bericht getoond waarin staat of de meest recente poging gelijk was aan of beter dan de vorige.';
$string['exit_goodtry'] = 'Goede poging!';
$string['exit_grades'] = 'Cijfers';
$string['exit_grades_text'] = 'Kijk naar je huidige cijfers voor deze cursus.';
$string['exit_hotpotgrade'] = 'Jouw cijfer voor deze activiteit is {$a}';
$string['exit_hotpotgrade_average'] = 'Je gemiddelde voor deze activiteit tot nu toe is {$a}';
$string['exit_hotpotgrade_highest'] = 'Je hoogste cijfer voor deze activiteit tot nu toe is {$a}';
$string['exit_hotpotgrade_highest_equal'] = 'Je hebt deze activiteit even goed gedaan als de vorige keer!';
$string['exit_hotpotgrade_highest_previous'] = 'Je vorige hoogste cijfer voor deze activiteit was {$a}';
$string['exit_hotpotgrade_highest_zero'] = 'Je hebt voor deze activiteit nog geen hoger cijfer dan {$a}';
$string['exit_index'] = 'Index';
$string['exit_index_text'] = 'Ga naar de activiteitenindex.';
$string['exit_links'] = 'Verlaat-links';
$string['exit_links_help'] = 'Met deze opties schakel je de weergave van bepaalde navigatielinks op de verlaatpagina van een HotPot in of uit.

**Probeer opnieuw**&nbsp; als er meerdere pogingen zijn toegestaan voor deze HotPot en de leerling nog pogingen over heeft, wordt een link getoond waarmee de leerling de HotPot opnieuw kan proberen

**Index**&nbsp; indien aangevinkt wordt een link naar de indexpagina van de HotPot getoond.

**Cursus**&nbsp; indien aangevinkt wordt een link naar de Moodle-cursuspagina getoond.

**Cijfers**&nbsp; indien aangevinkt wordt een link naar de Moodle-cijferlijst getoond.';
$string['exit_next'] = 'Volgende';
$string['exit_next_text'] = 'Probeer de volgende activiteit';
$string['exit_noscore'] = 'Je hebt deze activiteit met succes voltooid!';
$string['exit_retry'] = 'Probeer opnieuw';
$string['exit_retry_text'] = 'Probeer deze activiteit opnieuw.';
$string['exit_welldone'] = 'Goed gedaan!';
$string['exit_whatnext_0'] = 'Wat zou je nu willen doen?';
$string['exit_whatnext_1'] = 'Kies je bestemming...';
$string['exit_whatnext_default'] = 'Kies één uit het volgende lijstje:';
$string['exitcm'] = 'Volgende activiteit';
$string['exitcm_help'] = 'Deze instelling bepaalt welke Moodle-activiteit moet gebeuren nadat deze HotPot-activiteit is voltooid. Het optionele cijfer is het minimale cijfer voor deze HotPot-activiteit, nodig voordat de volgende activiteit wordt getoond.

De leraar kan een specifieke activiteit kiezen of één van volgende instellingen:

 * Volgende activiteit in deze cursus
* Volgende activiteit in deze sectie
* Volgende HotPot-activiteit in deze cursus
* Volgende HotPot-activiteit in deze sectie

Als andere verlaatpagina-opties zijn uitgeschakeld en de leerling heeft het gewenste cijfer voor deze HotPot-activiteit bereikt, dan zal de volgende activiteit onmiddellijk getoond worden. Anders krijgt de leerling een link naar de volgende activiteit.';
$string['exitcmcourse'] = 'Volgende activiteit in deze cursus';
$string['exitcmsection'] = 'Volgende activiteit in deze cursussectie';
$string['exitgrade'] = 'Volgend cijfer';
$string['exithotpotcourse'] = 'Volgende HotPot in deze cursus';
$string['exithotpotsection'] = 'Volgende HotPot in deze cursussectie';
$string['exitoptions'] = 'Opties verlaatpagina';
$string['exitpage'] = 'Toon verlaatpagina';
$string['exitpage_help'] = 'Moet er een verlaatpagina getoond worden nadat de HotPot-test is voltooid?

**Ja**&nbsp; de leerlingen krijgen een verlaatpagina te zien wanneer de HotPot is voltooid. De inhoud van de verlaatpagina wordt bepaald door de instellingen voor de feedback en de links op de verlaatpagina van de HotPot.

**Nee**&nbsp; de leerlingen krijgen geen verlaatpagina te zien. Ze gaan in plaats daarvan meteen naar de volgende activiteit of keren terug naar de Moodle-cursuspagina.';
$string['exitpagehdr'] = 'Verlaatpagina';
$string['exittext'] = 'Tekst voor de verlaatpagina';
$string['feedbackdiscuss'] = 'Start een discussie over deze test in een forum.';
$string['feedbackformmail'] = 'Feedbackformulier';
$string['feedbackmoodleforum'] = 'Moodleforum';
$string['feedbackmoodlemessaging'] = 'Moodleberichten';
$string['feedbacknone'] = 'Geen';
$string['feedbacksendmessage'] = 'Stuur een bericht naar je leraar.';
$string['feedbackwebpage'] = 'Web pagina';
$string['firstattempt'] = 'Eerste poging';
$string['forceplugins'] = 'Verplicht mediaplugins';
$string['forceplugins_help'] = 'Indien ingeschakeld zullen Moodle-compatibele mediaplayers bestanden zoals avi, mpeg, mp3, mov en wmv afspelen. Anders zal Moodle de instellingen van mediaspelers in de testen niet wijzigen.';
$string['frameheight'] = 'Fame-hoogte';
$string['giveup'] = 'Geef op';
$string['grademethod'] = 'Beoordelingsmethode';
$string['grademethod_help'] = 'Deze instelling bepaalt hoe het cijfer voor de HotPot wordt berekend uit de pogingscores.

**Hoogste score**&nbsp; het cijfer wordt ingesteld op de hoogste score voor een poging bij deze HotPot-activiteit.

**Gemiddelde score**&nbsp; het cijfer wordt ingesteld op de gemiddelde score van de pogingen bij deze HotPot-activiteit.

**Eerste poging**&nbsp; het cijfer wordt ingesteld op de score van de eerste poging bij deze HotPot-activiteit.

**Laatste poging**&nbsp; het cijfer wordt ingesteld op de score van de meest recente poging bij deze HotPot-activiteit.';
$string['gradeweighting'] = 'Cijferwegin';
$string['gradeweighting_help'] = 'Cijfers voor deze HotPot-activiteit zullen geschaald worden naar dit cijfer in het Moodle puntenboek.';
$string['highestscore'] = 'Hoogste score';
$string['hints'] = 'hints';
$string['hotpot:addinstance'] = 'Voeg een nieuwe HotPot-activieteit toe.';
$string['hotpot:attempt'] = 'Probeer een HotPot-activiteit en stuur de resultaten in.';
$string['hotpot:deleteallattempts'] = 'Verwijder pogingen van gebruikers in een HotPot-activiteit.';
$string['hotpot:deletemyattempts'] = 'Verwijder je eigen pogingen in een HotPot-activiteit.';
$string['hotpot:ignoretimelimits'] = 'Negeer tijdslimieten in een HotPot-activiteit.';
$string['hotpot:manage'] = 'Wijzig de instellingen van een HotPot-activiteit.';
$string['hotpot:preview'] = 'Bekijk een HotPot-activiteit';
$string['hotpot:reviewallattempts'] = 'Bekijk gebruikerspogingen van een HotPot-activiteit.';
$string['hotpot:reviewmyattempts'] = 'Bekijk je eigen pogingen van een HotPot-activiteit.';
$string['hotpot:view'] = 'Bekijk de startpagina van een HotPot-activiteit';
$string['hotpotname'] = 'HotPot activieteitsnaam';
$string['ignored'] = 'genegeerd';
$string['inprogress'] = 'lopend';
$string['isgreaterthan'] = 'is groter dan';
$string['islessthan'] = 'is kleiner dan';
$string['lastaccess'] = 'Laatste toegang';
$string['lastattempt'] = 'Laatste poging';
$string['lockframe'] = 'Blokkeer frame';
$string['maxeventlength'] = 'Maximaal aantal dagen voor één kalendergebeurtenis';
$string['mediafilter_hotpot'] = 'HotPot mediafilter';
$string['mediafilter_moodle'] = 'Standaard Moodle mediafilters';
$string['migratingfiles'] = 'Hot Potatoes testbestanden migreren';
$string['migratinglogs'] = 'HotPot logs verplaatsen';
$string['missingsourcetype'] = 'Brontype ontbreekt voor HotPot record';
$string['modulename'] = 'HotPot';
$string['modulename_help'] = 'Met de HotPot-module kunnen leraren via Moodle interactief lesmateriaal aan hun leerlingen geven en rapporten bekijken van de antwoorden en resultaten van hun leerlingen.

Een enkele HotPot-activiteit bestaat uit een optionele startpagina, een enkele elektronische oefening een een optionele verlaatpagina. De elektronische oefening kan een statische webpagina of een interactieve webpagina zijn, waarop tekst of audio-visuele vragen staan en waarop de antwoorden bijgehouden worden. De elektronische oefening wordt op de computer van de leraar gemaakt met bepaalde software en dan naar Moodle geüpload.

Een HotPot-activiteit kan oefeningen verwerken die gemaakt zijn met volgende software:

* Hot Potatoes (versie 6)
* Qedoc
* Xerte
* iSpring
* elke HTML-editor';
$string['modulename_link'] = 'mod/hotpot/view';
$string['modulenameplural'] = 'HotPots';
$string['nameadd'] = 'Naam';
$string['nameadd_help'] = 'De naam kan een specifieke tekst zijn die de leraar invoert, of hij kan automatisch worden gegenereerd.

**Haal uit bronbestand**&nbsp; de naam wordt uit het bronbestand gehaald.

**Gebruik bronbestandsnaam**&nbsp; de naam van het bronbestand wordt als naam gebruikt.

**Gebruik bronbestandspad**&nbsp; het pad van het bronbestand wordt als naam gebruikt. Schuine strepen in het pad worden vervangen door spaties.

**Specifieke tekst**&nbsp; de specifieke tekst die de leraar invoert, wordt als naam gebruikt.';
$string['nameedit'] = 'Naam';
$string['nameedit_help'] = 'De specifieke tekst die aan de leerlingen getoond wordt.';
$string['navigation'] = 'navigatie';
$string['navigation_embed'] = 'ingebedde webpagina';
$string['navigation_frame'] = 'Moodle-navigatieframe';
$string['navigation_give_up'] = 'Een enkele &quot;Geef op&quot; knop';
$string['navigation_help'] = 'Deze instelling bepaalt de navigatie die in de test wordt gebruikt:

**Moodle-navigatiebalk**&nbsp; de Moodle-navigatiebalk wordt bovenaan de pagina getoond, in hetzelfde venster als de test

**Moodle-navigatieframe**&nbsp; de Moodle-navigatiebalk wordt getoond in een apart frame bovenaan de test

**Ingebedde webpagina**&nbsp; de Moodle-navigatiebalk wordt getoond, met de Hot Potatoes-test ingebed in het venster

**Oorspronkelijke navigatiehulp**&nbsp; de test wordt getoond met de navigatieknoppen die eventueel in de test zijn gedefinieerd

**Een enkele "Geef op" knop**&nbsp; de test wordt getoond met één knop "Geef op" bovenaan de pagina

**Geen**&nbsp; de test wordt getoond zonder navigatiehulp. Als alle vragen juist zijn beantwoord, keert Moodle daarom, afhankelijk van de instelling "Volgende test tonen?", terug naar de cursuspagina of toont het de volgende test';
$string['navigation_moodle'] = 'Standaard Moodle navigatiebalken (bovenkant en zijkant)';
$string['navigation_none'] = 'Geen';
$string['navigation_original'] = 'Oorspronkelijke navigatiehulp';
$string['navigation_topbar'] = 'Moodle navigatie enkel bovenaan (geen zijbalken)';
$string['noactivity'] = 'Geen activiteit';
$string['nohotpots'] = 'Geen HotPots gevonden';
$string['nomoreattempts'] = 'Sorry, maar je mag deze activiteit niet meer proberen.';
$string['noresponses'] = 'Er is geen informatie gevonden over individuele vragen en antwoorden.';
$string['noreview'] = 'Sorry, maar je mag de details van deze testpoging niet zien.';
$string['noreviewafterclose'] = 'Sorry, deze test is gesloten. Je mag de details van deze testpoging niet meer zien.';
$string['noreviewbeforeclose'] = 'Sorry, je mag de details van deze poging niet zien  voor {$a}.';
$string['nosourcefilesettings'] = 'HotPot record ontbreekt in bronbestandsinformatie.';
$string['notattemptedyet'] = 'Nog niet geprobeerd';
$string['notavailable'] = 'Sorry, deze activiteit is nu niet beschikbaar voor jou.';
$string['outputformat'] = 'Output-opmaak';
$string['outputformat_best'] = 'Beste';
$string['outputformat_help'] = 'De output-opmaak bepaalt hoe de inhoud aan de leerling wordt gepresenteerd.

Welke output-opmaken beschikbaar zijn, hangt af van het type bronbestand. Sommige typen bronbestand hebben maar één output-opmaak, andere hebben er meerdere.

Bij de instelling "Beste" wordt de inhoud getoond met de optimale output-opmaak voor de browser van de leerling.';
$string['outputformat_hp_6_jcloze_html'] = 'JCloze (v6) van HP6 html';
$string['outputformat_hp_6_jcloze_html_dropdown'] = 'DropDown van HP6 html';
$string['outputformat_hp_6_jcloze_html_findit_a'] = 'FindIt (a) van HP6 html';
$string['outputformat_hp_6_jcloze_html_findit_b'] = 'FindIt (b) van HP6 html';
$string['outputformat_hp_6_jcloze_html_jgloss'] = 'JGloss van HP6 html';
$string['outputformat_hp_6_jcloze_xml_anctscan'] = 'ANCT-Scan van JCloze xml';
$string['outputformat_hp_6_jcloze_xml_dropdown'] = 'DropDown van JCloze xml';
$string['outputformat_hp_6_jcloze_xml_findit_a'] = 'FindIt (a) van JCloze xml';
$string['outputformat_hp_6_jcloze_xml_findit_b'] = 'FindIt (b) van JCloze xml';
$string['outputformat_hp_6_jcloze_xml_jgloss'] = 'JGloss van JCloze xml';
$string['outputformat_hp_6_jcloze_xml_v6'] = 'JCloze (v6) van xml';
$string['outputformat_hp_6_jcloze_xml_v6_autoadvance'] = 'JCloze (v6) van xml (automatisch verder gaan)';
$string['outputformat_hp_6_jcross_html'] = 'JCross (v6) van HP6 html';
$string['outputformat_hp_6_jcross_xml_v6'] = 'JCross (v6) van xml';
$string['outputformat_hp_6_jmatch_html'] = 'JMatch (v6) van HP6 html';
$string['outputformat_hp_6_jmatch_html_flashcard'] = 'JMatch (flashcard) van HP6 html';
$string['outputformat_hp_6_jmatch_html_intro'] = 'JMatch Intro van HP6 html';
$string['outputformat_hp_6_jmatch_html_jmemori'] = 'JMemori van HP6 html';
$string['outputformat_hp_6_jmatch_html_sort'] = 'JMatch Sort van HP6 html';
$string['outputformat_hp_6_jmatch_xml_flashcard'] = 'JMatch (flashcard) van xml';
$string['outputformat_hp_6_jmatch_xml_jmemori'] = 'JMemori van xml';
$string['outputformat_hp_6_jmatch_xml_sort'] = 'JMatch Sort van xml';
$string['outputformat_hp_6_jmatch_xml_v6'] = 'JMatch (v6) van xml';
$string['outputformat_hp_6_jmatch_xml_v6_plus'] = 'JMatch (v6+) van xml';
$string['outputformat_hp_6_jmix_html'] = 'JMix (v6) van HP6 html';
$string['outputformat_hp_6_jmix_xml_v6'] = 'JMix (v6) van xml';
$string['outputformat_hp_6_jmix_xml_v6_plus'] = 'JMix (v6+) van xml';
$string['outputformat_hp_6_jmix_xml_v6_plus_deluxe'] = 'JMix (v6+ met voorvoegsel, achtervoegsel met afleiders) van xml';
$string['outputformat_hp_6_jmix_xml_v6_plus_keypress'] = 'JMix (v6+ met toetsaanslag) van xml';
$string['outputformat_hp_6_jquiz_html'] = 'JQuiz (v6) van HP6 html';
$string['outputformat_hp_6_jquiz_xml_v6'] = 'JQuiz (v6) van xml';
$string['outputformat_hp_6_jquiz_xml_v6_autoadvance'] = 'JQuiz (v6) van xml (automatisch verder gaan)';
$string['outputformat_hp_6_jquiz_xml_v6_exam'] = 'JQuiz (v6) van xml (Exam)';
$string['outputformat_hp_6_rhubarb_html'] = 'Rhubarb van TexToys (v3) html';
$string['outputformat_hp_6_rhubarb_xml'] = 'Rhubarb van TexToys xml';
$string['outputformat_hp_6_sequitur_html'] = 'Sequitur van TexToys html';
$string['outputformat_hp_6_sequitur_html_incremental'] = 'Sequitur van TexToys (v3) html, incrementele score';
$string['outputformat_hp_6_sequitur_xml'] = 'Sequitur van xml';
$string['outputformat_hp_6_sequitur_xml_incremental'] = 'Sequitur van xml, incrementele score';
$string['outputformat_hp_7_jcloze_html'] = 'JCloze (v7) van HP7 html';
$string['outputformat_hp_7_jcloze_xml_v7'] = 'JCloze (v7) van xml';
$string['outputformat_hp_7_jcross_html'] = 'JCross (v7) van HP7 html';
$string['outputformat_hp_7_jcross_xml_v7'] = 'JCross (v7) van xml';
$string['outputformat_hp_7_jmatch_html'] = 'JMatch (v7) van HP7 html';
$string['outputformat_hp_7_jmatch_html_flashcard'] = 'JMatch (v7 flashcard) van HP7 html';
$string['outputformat_hp_7_jmatch_xml_flashcard'] = 'JMatch (v7 flashcard) van xml';
$string['outputformat_hp_7_jmatch_xml_v7'] = 'JMatch (v7) van xml';
$string['outputformat_hp_7_jmatch_xml_v7_plus'] = 'JMatch (v7+) van xml';
$string['outputformat_hp_7_jmix_html'] = 'JMix (v7) van HP7 html';
$string['outputformat_hp_7_jmix_xml_v7'] = 'JMix (v7) van xml';
$string['outputformat_hp_7_jmix_xml_v7_plus'] = 'JMix (v7+) van xml';
$string['outputformat_hp_7_jquiz_html'] = 'JQuiz (v7) van HP7 html';
$string['outputformat_hp_7_jquiz_xml_v7'] = 'JQuiz (v7) van xml';
$string['outputformat_html_ispring'] = 'iSpring html-bestand';
$string['outputformat_html_xerte'] = 'Xerte html-bestand';
$string['outputformat_html_xhtml'] = 'Standaard html-bestand';
$string['outputformat_qedoc'] = 'Qedoc-bestand';
$string['overviewreport'] = 'Overzicht';
$string['penalties'] = 'straffen';
$string['percent'] = 'Procent';
$string['pluginadministration'] = 'HotPot beheer';
$string['pluginname'] = 'HotPot-module';
$string['pressoktocontinue'] = 'Klik OK om verder te gaan of Annuleer om op de huidig pagina te blijven.';
$string['privacy'] = 'Privacy van resultaten';
$string['privacy:metadata:hotpot_attempts'] = 'Informatie over de pogingen van gebruikers bij HotPot-activiteiten';
$string['privacy:metadata:hotpot_attempts:attempt'] = 'De poging, die het nummer van de poging door de gebruiker aangeeft';
$string['privacy:metadata:hotpot_attempts:clickreportid'] = 'De clickreportid, die het rapport-ID van de klik door de gebruiker aangeeft';
$string['privacy:metadata:hotpot_attempts:endtime'] = 'De endtime, die aangeeft wanneer de poging door de gebruiker is beëindigd';
$string['privacy:metadata:hotpot_attempts:hotpotid'] = 'Het ID van de pogingen bij HotPot-activiteiten';
$string['privacy:metadata:hotpot_attempts:penalties'] = 'De penalties, die de strafpunten aangeven die de gebruiker voor de pogingen heeft gekregen';
$string['privacy:metadata:hotpot_attempts:score'] = 'De score, die de score aangeeft die de gebruiker voor de pogingen heeft gekregen';
$string['privacy:metadata:hotpot_attempts:starttime'] = 'De starttime, die aangeeft wanneer de poging door de gebruiker is gestart';
$string['privacy:metadata:hotpot_attempts:status'] = 'De status, die de status van de pogingen van de gebruiker aangeeft';
$string['privacy:metadata:hotpot_attempts:timefinish'] = 'De timefinish, die aangeeft wanneer de poging door de gebruiker is beëindigd';
$string['privacy:metadata:hotpot_attempts:timemodified'] = 'De timemodified, die aangeeft wanneer de HotPot-poging door de gebruiker is gewijzigd';
$string['privacy:metadata:hotpot_attempts:timestart'] = 'De timestart, die aangeeft wanneer de poging door de gebruiker is gestart';
$string['privacy:metadata:hotpot_attempts:userid'] = 'Het ID van de gebruikerspogingen bij HotPot-activiteiten';
$string['questionshort'] = 'Vr-{$a}';
$string['quizname_help'] = 'helptekst voor Test naam';
$string['quizzes'] = 'Testen';
$string['responses'] = 'Antwoorden';
$string['responsesreport'] = 'Antwoorden';
$string['reviewafterattempt'] = 'Sta opnieuw bekijken toe na een poging';
$string['reviewafterclose'] = 'Sta opnieuw bekijken toe nadat HotPot gesloten is';
$string['reviewduringattempt'] = 'Sta opnieuw bekijken toe tijdens een poging';
$string['reviewoptions'] = 'Opties voor het opnieuw bekijken';
$string['score'] = 'Cijfer';
$string['scoresreport'] = 'Cijfers';
$string['selectattempts'] = 'Selecteer pogingen';
$string['showerrormessage'] = 'HotPot-fout: {$a}';
$string['sourcefile'] = 'Bestandsnaam bron';
$string['sourcefile_help'] = 'Deze instelling bepaalt het bestand met de inhoud die aan de leerlingen wordt getoond.

Meestal is het bronbestand buiten Moodle gemaakt en daarna geüpload naar het bestandsgebied van een Moodle-cursus.

Het kan een html-bestand zijn, of een ander soort bestand dat is gemaakt met auteurssoftware zoals Hot Potatoes of Qedoc.

Het bronbestand kan worden opgegeven als map en bestandspad in het bestandsgebied van de Moodle-cursus, of als url die begint met http:// of https://

Voor Qedoc-materiaal moet het bronbestand de url zijn van een Qedoc-module die naar de Qedoc-server is geüpload.

* bijvoorbeeld http://www.qedoc.net/library/ABCDE_123.zip
* Voor informatie over het uploaden van Qedoc-modules zie: [Qedoc documentation: Uploading_modules](http://www.qedoc.org/en/index.php?title=Uploading_modules)';
$string['sourcefilenotfound'] = 'Bronbestand niet gevonden (of leeg): {$a}';
$string['status'] = 'Status';
$string['stopbutton'] = 'Toon stopknop';
$string['stopbutton_help'] = 'Als deze instelling is ingeschakeld, wordt een stopknop in de test ingevoegd.

Als een leerling op de stopknop klikt, worden de resultaten tot dan toe teruggestuurd naar Moodle en wordt de status van de testpoging ingesteld op afgebroken.

De tekst op de stopknop kan een van de vooraf ingestelde zinnen uit de taalpakketten van Moodle zijn, of de leraar kan zelf een tekst voor de knop opgeven.';
$string['stopbutton_langpack'] = 'Van taalpakket';
$string['stopbutton_specific'] = 'Gebruik specifieke tekst';
$string['stoptext'] = 'Stopknoptekst';
$string['storedetails'] = 'Bewaar de ruwe XML-details van de HotPot testpogingen';
$string['studentfeedback'] = 'Feedback van leerling';
$string['studentfeedback_help'] = 'Als deze instelling is ingeschakeld, wordt een link naar een pop-upvenster voor feedback getoond telkens wanneer de leerling op de knop "Controleer" klikt. Via het feedbackvenster kunnen leerlingen deze test met hun leraar en klasgenoten bespreken op een van de volgende manieren:

**Webpagina**&nbsp; vereist de URL van de webpagina, bijvoorbeeld http://myserver.com/feedbackform.html

**Feedbackformulier**&nbsp; vereist de URL van het formulierscript, bijvoorbeeld http://myserver.com/cgi-bin/formmail.pl

**Moodle-forum**&nbsp; de forumindex van de cursus wordt getoond

**Berichten in Moodle**&nbsp; het venster voor instant messaging van Moodle wordt getoond. Als de cursus meerdere leraren heeft, wordt de leerling gevraagd een leraar te selecteren voordat het berichtenvenster verschijnt.';
$string['submits'] = 'Inzendingen';
$string['subplugintype_hotpotattempt'] = 'Output-opmaak';
$string['subplugintype_hotpotattempt_plural'] = 'Output-opmaak';
$string['subplugintype_hotpotreport'] = 'Rapport';
$string['subplugintype_hotpotreport_plural'] = 'Rapporten';
$string['subplugintype_hotpotsource'] = 'Bronbestand';
$string['subplugintype_hotpotsource_plural'] = 'Bronbestanden';
$string['textsourcefile'] = 'Haal uit bronbestand';
$string['textsourcefilename'] = 'Gebruik oorspronkelijke bestandsnaam';
$string['textsourcefilepath'] = 'Gebruik bronbestandspad';
$string['textsourcequiz'] = 'Haal uit test';
$string['textsourcespecific'] = 'Specifieke test';
$string['timeclose'] = 'Beschikbaar tot';
$string['timedout'] = 'Gepauzeerd';
$string['timelimit'] = 'Tijdslimiet';
$string['timelimit_help'] = 'Deze instelling bepaalt de maximale duur van één poging.

**Gebruik instellingen uit bron- /sjabloonbestand**&nbsp; de tijdslimiet wordt overgenomen uit het bronbestand of de sjabloonbestanden voor deze output-opmaak

**Gebruik specifieke tijd**&nbsp; de tijdslimiet die op de instellingenpagina van de HotPot-test is opgegeven, wordt gebruikt als tijdslimiet voor een poging bij deze test. Deze instelling heeft voorrang op tijdslimieten in het bronbestand, het configuratiebestand of de sjabloonbestanden voor deze output-opmaak.

**Uitschakelen**&nbsp; er wordt geen tijdslimiet ingesteld voor pogingen bij deze test.

Let op: als een poging wordt hervat, loopt de timer door vanaf het punt waar de poging eerder werd onderbroken.';
$string['timelimitexpired'] = 'De tijdslimiet voor deze poging is verlopen.';
$string['timelimitspecific'] = 'Gebruik specifieke tijd';
$string['timelimitsummary'] = 'Tijdslimiet voor één poging';
$string['timelimittemplate'] = 'Gebruik instellingen uit bron- /sjabloonbestand';
$string['timeopen'] = 'Beschikbaar van';
$string['timeopenclose'] = 'Open- en sluittijden';
$string['timeopenclose_help'] = 'Je kunt tijden specificeren wanneer de test kan gedaan worden. Voor de openingstijd en na de sluitingstijd zal te test niet beschikbaar zijn.';
$string['title'] = 'Titel';
$string['title_help'] = 'Deze instelling bepaalt de titel die op de webpagina wordt getoond.

**HotPot-activiteitsnaam**&nbsp; de naam van deze HotPot-activiteit wordt getoond als titel van de webpagina.

**Haal uit bronbestand**&nbsp; de titel die eventueel in het bronbestand is gedefinieerd, wordt gebruikt als titel van de webpagina.

**Gebruik bronbestandsnaam**&nbsp; de naam van het bronbestand, zonder mapnamen, wordt gebruikt als titel van de webpagina.

**Gebruik bronbestandspad**&nbsp; het pad van het bronbestand, inclusief mapnamen, wordt gebruikt als titel van de webpagina.';
$string['toolsindex'] = 'Index van HotPot-hulpmiddelen';
$string['unitname_help'] = 'helptekst voor unitnaam';
$string['unrecognizedsourcefile'] = 'Sorry, de HotPot-module kon het type van het bronbestand niet bepalen: {$a}';
$string['updated'] = 'geüpdatet';
$string['updatinggrades'] = 'HotPot-cijfers aan het updaten';
$string['usefilters'] = 'Gebruik filters';
$string['usefilters_help'] = 'Als deze instelling ingeschakeld is, dan zal de inhoud doorgegeven worden aan de Moodle-filters voor die naar de browser gestuurd wordt.';
$string['useglossary'] = 'Gebruik woordenlijst';
$string['useglossary_help'] = 'Als deze instelling is ingeschakeld, wordt de inhoud door het Moodle-filter Woordenlijst automatisch linken gehaald voordat die naar de browser wordt gestuurd.

Let op: deze instelling heeft voorrang op de instelling in het sitebeheer om het filter Woordenlijst automatisch linken in of uit te schakelen.';
$string['usemediafilter'] = 'Gebruik mediafilter';
$string['usemediafilter_help'] = 'Deze instelling bepaalt welk mediafilter wordt gebruikt.

**Geen**&nbsp; de inhoud wordt niet door een mediafilter gehaald.

**Standaard Moodle mediafilters**&nbsp; de inhoud wordt door de standaard mediafilters van Moodle gehaald. Deze filters zoeken naar links naar gangbare soorten geluids- en filmbestanden en zetten die links om in geschikte mediaspelers.

**HotPot mediafilter**&nbsp; de inhoud wordt door filters gehaald die links, afbeeldingen, geluiden en films herkennen die met een notatie tussen vierkante haken zijn opgegeven.

De notatie tussen vierkante haken heeft de volgende syntaxis:

<code>[url player width height options]</code>

**url**&nbsp; de relatieve of absolute url van het mediabestand

**player** (optioneel)&nbsp; de naam van de in te voegen speler. De standaardwaarde voor deze instelling is "moodle". De standaardversie van de HotPot-module biedt ook de volgende spelers:
&nbsp; **dew**: een mp3-speler
&nbsp; **dyer**: mp3-speler van Bernard Dyer
&nbsp; **hbs**: mp3-speler van Half-Baked Software
&nbsp; **image**: voeg een afbeelding in op de webpagina
&nbsp; **link**: voeg een link naar een andere webpagina in

**width** (optioneel)&nbsp; de gewenste breedte van de speler

**height** (optioneel)&nbsp; de gewenste hoogte van de speler. Als die ontbreekt, wordt deze waarde gelijkgesteld aan de instelling voor de breedte.

**options** (optioneel)&nbsp; een door komma\'s gescheiden lijst met opties die aan de speler worden doorgegeven. Elke optie kan een eenvoudige aan/uit-schakelaar zijn of een naam-waardepaar.
&nbsp; **name=value&nbsp; **name="some value with spaces"';
$string['viewreports'] = 'Bekijk rapporten van {$a} gebruiker(s)';
$string['views'] = 'Bekeken';
$string['weighting'] = 'weging';
$string['wrong'] = 'foutief';
$string['zeroduration'] = 'Geen tijdsduur';
$string['zeroscore'] = 'Geen cijfer';
