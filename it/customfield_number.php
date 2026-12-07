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
 * Strings for component 'customfield_number', language 'it', version '4.5'.
 *
 * @package     customfield_number
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['activitytypes'] = 'Tipi di attività';
$string['automaticallypopulated'] = 'Compilato automaticamente';
$string['crontaskname'] = 'Popolamento automatico dei campi personalizzati numerici';
$string['decimalplaces'] = 'Cifre decimali';
$string['defaultvalueconfigerror'] = 'Il valore di default deve essere compreso tra il minimo ed il massimo';
$string['display'] = 'Visualizza modello';
$string['display_help'] = 'Per visualizzare il valore del campo, utilizzare i seguenti segnaposto:

* **{value}** - visualizza il valore in un formato generale (virgola mobile con decimali configurati nel campo)
* **$ {value}** - prezzo in dollari
* **{value} hrs** - durata in ore';
$string['displayvalueconfigerror'] = 'Il segnaposto non è valido';
$string['displaywhenzero'] = 'Visualizza se zero';
$string['displaywhenzero_help'] = 'La modalità di visualizzazione del campo quando il valore è "0". Ad esempio, nel caso di un prezzo è possibile visualizzare la parola "Gratuito", ma nel caso della durata si potrebbe desiderare  lasciarla vuota poiché significa che la durata non è stata stimata.

Lasciare vuoto se non si desidera visualizzare nulla quando il valore è impostato su "0".';
$string['fieldtype'] = 'Tipo di campo';
$string['fieldtype_help'] = 'Selezionare il tipo di campo numerico da impostare. Alcune opzioni richiedono un input manuale nella pagina delle impostazioni del corso, mentre altre compileranno automaticamente i valori, come il numero di attività specificate in un corso.';
$string['genericfield'] = 'Campo generico per dati numerici';
$string['headerdisplaysettings'] = 'Formato di visualizzazione';
$string['invalidprovider'] = 'Provider non valido';
$string['manualinput'] = 'Input manuale';
$string['maximumvalue'] = 'Valore massimo';
$string['maximumvalueerror'] = 'Il valore deve essere minore o uguale a {$a}';
$string['minimumvalue'] = 'Valore minimo';
$string['minimumvalueconfigerror'] = 'Il valore minimo deve essere minore del massimo';
$string['minimumvalueerror'] = 'Il valore deve essere maggiore o uguale a {$a}';
$string['missingrequired'] = 'L\'ID del campo o dell\'istanza è mancante';
$string['nofactivities'] = 'Numero di attività nel corso';
$string['pluginname'] = 'Numero';
$string['privacy:metadata'] = 'Il plugin campo personalizzato numerico non memorizza dati personali';
$string['specificsettings'] = 'Impostazioni campo numerico';
