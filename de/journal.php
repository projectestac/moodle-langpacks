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
 * Strings for component 'journal', language 'de', version '4.5'.
 *
 * @package     journal
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accessdenied'] = 'Kein Zugriff';
$string['allentries'] = 'Alle Einträge';
$string['alwaysopen'] = 'Immer verfügbar';
$string['blankentry'] = 'Leerer Eintrag';
$string['calendarclose'] = '{$a} wird geschlossen';
$string['calendaropen'] = '{$a} wird geöffnet';
$string['changessaved'] = 'Änderungen gespeichert';
$string['closebeforeopen'] = 'Die Schließungszeit muss nach der Öffnungszeit sein.';
$string['completiondetail:completion_create_entry'] = 'Einen Eintrag im Journal erstellen';
$string['couldnotupdatejournal'] = 'Das Journal konnte nicht aktualisiert werden.';
$string['countnotinsertjournalentry'] = 'Der neue Journaleintrag konnte nicht eingefügt werden.';
$string['crontask'] = 'Hintergrundverarbeitung für Journal';
$string['dateasc'] = 'Datum aufsteigend';
$string['datedesc'] = 'Datum absteigend';
$string['daysavailable'] = 'Tage verfügbar';
$string['deadline'] = 'Tage offen';
$string['defaultgrade'] = 'Standard für die maximale Bewertung';
$string['defaultgrade_help'] = 'Die standardmäßige maximale Bewertung für neue Journaleinträge
* Geben Sie **100** (oder eine beliebige andere positive Zahl) ein, um standardmäßig die Punktebewertung zu aktivieren
* Geben Sie **0** ein, um die Bewertung standardmäßig zu deaktivieren';
$string['deleteentry'] = 'Eintrag löschen';
$string['deleteentryconfirm'] = 'Den Eintrag von {$a} wirklich löschen? Feedback und Bewertung werden ebenfalls gelöscht. Diese Aktion kann nicht rückgängig gemacht werden.';
$string['editingended'] = 'Bearbeitungszeitraum ist abgelaufen';
$string['editingends'] = 'Bearbeitungszeitraum läuft ab';
$string['entries'] = 'Einträge';
$string['entry'] = 'Eintrag';
$string['entrydeleted'] = 'Der Eintrag von {$a} wurde gelöscht.';
$string['entryxofy'] = 'Eintrag {$a->index} von {$a->count}';
$string['evententriesviewed'] = 'Journaleinträge angezeigt';
$string['evententrycreated'] = 'Journaleintrag erstellt';
$string['evententrydeleted'] = 'Journaleintrag gelöscht';
$string['evententryupdated'] = 'Journaleintrag aktualisiert';
$string['eventfeedbackupdated'] = 'Feedback für Journal aktualisiert';
$string['eventjournalcreated'] = 'Journal erstellt';
$string['eventjournaldeleted'] = 'Journal gelöscht';
$string['eventjournalviewed'] = 'Journal angezeigt';
$string['failedupdate'] = 'Fehler beim Aktualisieren des Journalfeedbacks für {$a}';
$string['feedback'] = 'Feedback';
$string['feedbackupdated'] = 'Feedback für {$a} Einträge aktualisiert';
$string['feedbackupdatedforuser'] = 'Feedback für {$a} aktualisiert';
$string['firstnameasc'] = 'Vorname aufsteigend';
$string['firstnamedesc'] = 'Vorname absteigend';
$string['grade'] = 'Bewertung';
$string['gradedby'] = 'Bewertet von';
$string['gradeingradebook'] = 'Aktuelle Bewertung in der Bewertungsübersicht';
$string['gradeonebyone'] = 'Einzeln bewerten';
$string['incorrectcmid'] = 'Die Modul-ID ist ungültig.';
$string['incorrectcourseid'] = 'Die Kurs-ID ist ungültig.';
$string['incorrectcoursesectionid'] = 'Der ausgewählte Kursabschnitt ist ungültig.';
$string['incorrectjournalentry'] = 'Der ausgewählte Journaleintrag ist ungültig.';
$string['incorrectjournalid'] = 'Die ausgewählte Journal-ID ist ungültig.';
$string['incorrectuserid'] = 'Die ausgewählte Nutzer-ID ist ungültig.';
$string['journal:addentries'] = 'Journaleinträge hinzufügen';
$string['journal:addinstance'] = 'Journal hinzufügen';
$string['journal:deleteentries'] = 'Journaleinträge löschen';
$string['journal:manageentries'] = 'Journaleinträge verwalten';
$string['journalclosed'] = 'Dieses Journal ist noch nicht für die Bearbeitung geöffnet.';
$string['journalmail'] = 'Hallo {$a->student},

{$a->teacher} hat ein Feedback zu Ihrem Eintrag im Journal \'{$a->journal}\' abgegeben.

Kurs: {$a->course_name}
Journal: {$a->journal}
Datum: {$a->date}

Sie können das Feedback als Anhang zu Ihrem Journaleintrag anzeigen:
    {$a->url}';
$string['journalmailhtml'] = '<p>Hallo {$a->student},</p>
<p>{$a->teacher} hat ein Feedback zu Ihrem Eintrag im Journal  \'<strong>{$a->journal}</strong>\' abgegeben.</p>
<p>
    <strong>Kurs:</strong> {$a->course_name}<br />
    <strong>Journal:</strong> {$a->journal}<br />
    <strong>Datum:</strong> {$a->date}
</p>
<p>Sie können das Feedback <a href="{$a->url}">als Anhang zu Ihrem Journaleintrag</a> anzeigen.</p>';
$string['journalname'] = 'Name des Journals';
$string['journalquestion'] = 'Beschreibung';
$string['lastedited'] = 'Zuletzt bearbeitet';
$string['lastnameasc'] = 'Nachname aufsteigend';
$string['lastnamedesc'] = 'Nachname absteigend';
$string['mailbody'] = '{$a->username} hat den Journaleintrag für \'{$a->journalname}\' aktualisiert

Sie können den Eintrag hier anzeigen:
    {$a->url}';
$string['mailbodyhtml'] = '{$a->username} hat den Journaleintrag für \'<i>{$a->journalname}</i>\' aktualisiert. <br><br>
Sie können den <a href="{$a->url}">Eintrag hier anzeigen</a>.';
$string['mailsubject'] = 'Feedback zum Journal';
$string['maxbelowminwords'] = 'Die maximale Anzahl muss mindestens so groß sein wie die minimale Anzahl.';
$string['maxwords'] = 'Maximale Anzahl an Wörtern';
$string['maxwords_help'] = 'Einträge mit mehr Wörtern als hier angegeben können nicht gespeichert werden. In chinesischen und japanischen Einträgen werden Zeichen anstelle von Wörtern gezählt. Wird 0 eingetragen, so gibt es keine Maximalanzahl.';
$string['messageprovider:journal_feedback'] = 'Feedback zum Journal vom Trainer/von der Trainerin';
$string['messageprovider:reminder'] = 'Erinnerung vor';
$string['messageprovider:submission'] = 'Journaleintrag erstellt oder verändert';
$string['minwords'] = 'Minimale Anzahl an Wörtern';
$string['minwords_help'] = 'Einträge mit weniger Wörtern als hier angegeben können nicht gespeichert werden. In chinesischen und japanischen Einträgen werden Zeichen anstelle von Wörtern gezählt. Wird 0 eingetragen, so gibt es keine Minimalanzahl.';
$string['modulename'] = 'Journal';
$string['modulename_help'] = '###### Hauptmerkmale
- Sammeln von Online-Texteinträgen von Teilnehmer/innen zur Überprüfung und Bewertung.
- Die Einträge sind privat zwischen Teilnehmer/innen und Trainer/innen (für andere Teilnehmer/innen nicht sichtbar).
- Unterstützt Feedback in Textform und Bewertung durch Trainer/innen.
- Enthält eine Einstellung für "Verfügbare Tage", um den Einreichungszeitraum zu steuern.
- Zeigt alle Einträge für eine Klasse oder Gruppe auf einer Seite an, um eine effiziente Überprüfung zu ermöglichen.

###### Anwendungsmöglichkeiten
- Kurze Reflexionsaufgaben oder Lernjournale vergeben.
- Das Tool für kontinuierliches Feedback und die iterative Verbesserung der Schülerarbeiten nutzen.
- Die Teilnehmer/innen ermutigen, Unterrichtsinhalte oder Lesestoffe mit eigenen Worten zusammenzufassen.
- Den Fortschritt der Teilnehmer/innen anhand einfacher textbasierter Aufgaben verfolgen.
- Die private Kommunikation zwischen Trainer/in und Teilnehmer/in für formative Bewertungen erleichtern.';
$string['modulename_link'] = 'mod/journal/view';
$string['modulename_summary'] = 'Private Online-Texteinträge von Teilnehmer/innen für Feedback und Bewertung sammeln, mit einer festgelegten Verfügbarkeitsdauer und ohne Datei-Uploads.';
$string['modulenameplural'] = 'Journale';
$string['needsgrading'] = 'Bewertung benötigt';
$string['needsgradingcount'] = 'Bewertung benötigt ({$a})';
$string['needsregrade'] = 'Eintrag wurde verändert, seit dem das letzte Feedback gespeichert wurde.';
$string['negativewords'] = 'Die Anzahl der Wörter kann nicht negativ sein.';
$string['newjournalentries'] = 'Neue Journaleinträge';
$string['nextentry'] = 'Nächster Eintrag';
$string['nodatachanged'] = 'Keine Daten geändert';
$string['nodeadline'] = 'Immer offen';
$string['noentriesmanagers'] = 'Keine Trainer/in eingeschrieben';
$string['noentriesneedgrading'] = 'Kein Eintrag muss bewertet werden';
$string['noentry'] = 'Kein Eintrag';
$string['nograde'] = 'Keine Bewertung';
$string['noratinggiven'] = 'Keine Bewertung abgegeben';
$string['notifystudents'] = 'Teilnehmer/innen benachrichtigen';
$string['notifystudents_default'] = 'Teilnehmer/innen standardmäßig benachrichtigen';
$string['notifystudents_default_help'] = 'Standard-Einstellung für neue Journal-Aktivitäten';
$string['notifystudents_help'] = 'Falls aktiviert, erhalten die Teilnehmer/innen eine Benachrichtigung über die Moodle-Nachrichtenfunktion wenn ein/e Trainer/in ein Feedback zu einem Journaleintrag abgibt.';
$string['notifyteachers'] = 'Trainer/innen benachrichtigen';
$string['notifyteachers_default'] = 'Trainer/innen standardmäßig benachrichtigen';
$string['notifyteachers_default_help'] = 'Standard-Einstellung für neue Journal-Aktivitäten';
$string['notifyteachers_help'] = 'Diese Einstellung regelt, wann Trainer/innen eine Benachrichtigung über die Moodle-Nachrichtenfunktion über Einträge von Teilnehmer/innen erhalten.

* Nie: Keine Benachrichtigung an Trainer/innen
* Wenn ein Eintrag bewertet werden muss: Trainer/innen werden benachrichtigt, wenn ein/e Teilnehmer/in einen Eintrag erstellt und bei der ersten Änderung eines bereits bewerteten Eintrags.
* Jedes Mal beim Speichern eines Eintrags: Trainer/innen werden bei jedem erstellten oder geänderten Beitrag benachrichtigt';
$string['notifyteachersalways'] = 'Jedes Mal, wenn ein Eintrag gespeichert wird';
$string['notifyteachersneedsgrading'] = 'Wenn ein Eintrag bewertet werden muss';
$string['notifyteachersnever'] = 'Nie';
$string['notopenuntil'] = 'Das Journal ist verfügbar ab';
$string['notstarted'] = 'Sie haben mit dem Journal noch nicht begonnen';
$string['nousersyet'] = 'Es gibt noch keine Teilnehmer/innen';
$string['numchars'] = '{$a} Zeichen';
$string['overallrating'] = 'Gesamtbewertung';
$string['pluginadministration'] = 'Journal-Administration';
$string['pluginname'] = 'Journal';
$string['previousentry'] = 'Vorheriger Eintrag';
$string['privacy:metadata:journal_entries'] = 'Datensatz zum Journaleintrag';
$string['privacy:metadata:journal_entries:entrycomment'] = 'Empfangener Kommentar von Nutzer/in zum Journal';
$string['privacy:metadata:journal_entries:modified'] = 'Startzeit der Journaleinträge';
$string['privacy:metadata:journal_entries:rating'] = 'Empfangene Wertung von Nutzer/in zum Journal';
$string['privacy:metadata:journal_entries:teacher'] = 'Trainer/in hat ein Feedback für Nutzer/in zum Journal gegeben';
$string['privacy:metadata:journal_entries:text'] = 'Text von Nutzer/in geschrieben';
$string['privacy:metadata:journal_entries:userid'] = 'Nutzer-ID';
$string['rate'] = 'Bewertung';
$string['remindbefore'] = 'Teilnehmer/innen vor der Schließung erinnern';
$string['remindbefore_help'] = 'Teilnehmer/innen, die noch keinen Eintrag verfasst haben, erhalten in diesem Abstand vor der Schließung eine Erinnerung. Wenn die Schließzeit verändert wird, erhalten sie erneut eine Erinnerung.';
$string['reminderbody'] = 'Das Journal "{$a->journal}" in {$a->course} schließt am {$a->timeclose}, und Sie haben bisher noch keinen Eintrag verfasst. Sie können ihren Eintrag hier erstellen: {$a->url}';
$string['reminderbodyhtml'] = '<p>Das Journal <a href="{$a->url}">{$a->journal}</a> in {$a->course} schließt am {$a->timeclose}, und Sie haben bisher noch keinen Eintrag verfasst.</p>';
$string['remindersubject'] = 'Journal schließt bald: {$a}';
$string['remindertask'] = 'Teilnehmer/innen erinnern, bevor das Journal geschlossen wird';
$string['removeentries'] = 'Alle Einträge löschen';
$string['removemessages'] = 'Alle Journaleinträge löschen';
$string['saveallfeedback'] = 'Mein Feedback speichern';
$string['savechanges'] = 'Änderungen speichern';
$string['savefeedback'] = 'Feedback speichern';
$string['savefeedbackandnext'] = 'Speichern und nächsten Eintrag anzeigen';
$string['search:activity'] = 'Journal - Aktivitätsinfo';
$string['search:entry'] = 'Journal - Einträge';
$string['showrecentactivity'] = 'Aktuelle Aktivitäten anzeigen';
$string['started'] = 'Sie haben dieses Journal begonnen.';
$string['startoredit'] = 'Journaleintrag bearbeiten';
$string['timeclose'] = 'Journal schließen';
$string['timeopen'] = 'Journal öffnen';
$string['timeopen_help'] = 'Wenn gesetzt, können Teilnehmer/innen ihre Einträge nur zwischen der Öffnungs- und Schließungszeit bearbeiten. Die Anzahl der Tage für die Verfügbarkeit wird dann nicht angewendet.';
$string['toofewwords'] = 'Ihr Eintrag hat {$a->count} Wörter, benötigt aber mindestens {$a->limit}.';
$string['toomanywords'] = 'Ihr Eintrag hat {$a->count} Wörter, darf aber höchstens {$a->limit} haben.';
$string['userswhocompletedthejournal'] = 'Nutzer/innen, die das Journal abgeschlossen haben';
$string['userswhodidnotcompletedthejournal'] = 'Nutzer/innen, die das Journal nicht abgeschlossen haben';
$string['viewallentries'] = '{$a} Journaleinträge anzeigen';
$string['viewentries'] = 'Journaleinträge anzeigen';
$string['wordlimit'] = 'Anzahl an Wörtern';
$string['wordlimitmax'] = 'Höchstens {$a}';
$string['wordlimitmin'] = 'Mindestens {$a}';
$string['wordlimitrange'] = 'Zwischen {$a->min} und {$a->max}';
