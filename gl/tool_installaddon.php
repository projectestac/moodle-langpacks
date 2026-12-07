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
 * Strings for component 'tool_installaddon', language 'gl', version '4.5'.
 *
 * @package     tool_installaddon
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['acknowledgement'] = 'Recoñecemento';
$string['acknowledgementtext'] = 'Entendo que é responsabilidade miña ter copias de seguranza completas deste sitio antes de instalar complementos adicionais. Acepto e entendo que os complementos (especialmente, pero non só, os que proceden de fontes non oficiais) poden ter fallos de seguranza, facer que o sitio non estea dispoñíbel ou causar fugas ou perdas de datos privados.';
$string['activitychooserfootertext'] = 'Explorar máis actividades en';
$string['featuredisabled'] = 'O instalador de complementos está desactivado neste sitio.';
$string['installaddon'] = 'Instalar o complemento!';
$string['installaddons'] = 'Instalar complementos';
$string['installfromrepo'] = 'Instalar complementos dende o directorio de complementos de Moodle';
$string['installfromrepo_help'] = 'Vai ser redirixido cara ao directorio de complementos de Moodle para buscar e instalar un complemento. Tome nota de que o nome completo do seu sitio, URL e versión principal serán enviados, para facerlle máis sinxelo o proceso de instalación';
$string['installfromzip'] = 'Instalar complemento dende arquivo ZIP';
$string['installfromzip_help'] = 'Unha alternativa a instalar directamente un complemento dende o directorio de complementos de Moodle, é cargar un paquete ZIP do complemento. Este paquete ZIP debería ter a mesma estrutura que un paquete descargado dende o directorio de complementos de Moodle.';
$string['installfromzipfile'] = 'Paquete Zip';
$string['installfromzipfile_help'] = 'O paquete ZIP do complemento debe conter exactamente un directorio que coincida co nome do complemento. O ZIP será extraído cara á localización apropiada para o tipo de complemento. Se o paquete foi descargado dende o directorio de complementos de Moodle, entón terá esta estrutura.';
$string['installfromzipinvalid'] = 'O paquete ZIP do complemento debe conter exactamente un directorio, cun nome que coincida co nome do complemento. O arquivo fornecido non é un paquete ZIP de complemento admitido.';
$string['installfromziprootdir'] = 'Renomear o directorio raíz';
$string['installfromziprootdir_help'] = 'Algúns paquetes ZIP, tales como os xerados por Github, poden conter un nome incorrecto do directorio raíz. Se for así, pode escribir aquí o nome correcto.';
$string['installfromzipsubmit'] = 'Instalar complemento dende o arquivo ZIP';
$string['installfromziptype'] = 'Tipo de complemento';
$string['installfromziptype_help'] = 'Para os complementos que declaran correctamente os nomes dos seus compoñentes, o instalador pode detectar automaticamente o tipo de complemento. Se falla a detección automática, escolla manualmente o tipo correcto de complemento. Advertencia: O proceso de instalación pode fallar se especifica un tipo incorrecto de complemento.';
$string['installfromziptype_link'] = 'Desenvolvemento:Complementos';
$string['marketplaceadminlinktext'] = 'Explorar complementos novos';
$string['marketplacefindplugins'] = 'Buscar complementos en Moodle Marketplace';
$string['marketplacefindplugins_help'] = 'Para instalar un complemento, descargue o seu ficheiro ZIP de Moodle Marketplace e volva aquí para cargalo.';
$string['marketplacefindplugins_link'] = 'https://moodle.atlassian.net/wiki/external/YTI4MmY4MWU2MDQyNDk5MTllZWY4YTBiNjA5ZDRjNWY';
$string['marketplacelink'] = 'Moodle Marketplace';
$string['permcheck'] = 'Asegúrese de que a localización da raíz do tipo de complemento sexa escribíbel polo proceso do servidor web';
$string['permcheckerror'] = 'Produciuse un erro ao revisar os permisos de escritura';
$string['permcheckprogress'] = 'Revisando os permisos de escritura ...';
$string['permcheckrepeat'] = 'Revisar outra vez';
$string['permcheckresultno'] = 'A localización do tipo de complemento <em>{$a->path}</em> non é escribíbel';
$string['permcheckresultyes'] = 'A localización do tipo de complemento <em>{$a->path}</em> é escribíbel';
$string['pluginname'] = 'Instalador de complementos';
$string['privacy:metadata'] = 'O complemento instalador de complementos non almacena ningún dato persoal.';
$string['remoterequestalreadyinstalled'] = 'Hai unha solicitude para instalar o complemento {$a->name} ({$a->component}) versión {$a->version} dende o directorio de complementos de Moodle cara a este sitio. Porén, este complemento <strong>xa está instalado</strong> neste sitio.';
$string['remoterequestconfirm'] = 'Hai unha solicitude para instalar o complemento <strong>{$a->name}</strong> ({$a->component}) versión {$a->version} dende o directorio de complementos de Moodle cara a este sitio. Se continúa, o paquete ZIP do complemento será descargado para validación. Aínda non se instalará nada.';
$string['remoterequestinvalid'] = 'Hai unha solicitude para instalar un complemento dende o directorio de complementos de Moodle cara a este sitio. Desafortunadamente, esta solicitude non é correcta, polo que o complemento non pode ser instalado.';
$string['remoterequestnoninstallable'] = 'Hai unha solicitude para instalar o complemento {$a->name} ({$a->component}) versión {$a->version} dende o directorio de complementos de Moodle cara a este sitio. Porén, fallou a revisión previa á instalación do complemento (código da razón: {$a->reason}).';
$string['remoterequestpermcheck'] = 'Hai unha solicitude para instalar o complemento {$a->name} ({$a->component}) versión {$a->version} dende o directorio de complementos de Moodle cara a este sitio. Porén, a localización do tipo de complemento <strong>{$a->typepath}</strong> é <strong> non escribíbel</strong>. Necesita darlle acceso para escritura ao usuario do servidor web na localización do tipo do complemento. Unha vez que se outorgue o acceso de escritura, prema no botón de continuar para repetir a revisión.';
$string['remoterequestpluginfoexception'] = 'Ouh! ... Produciuse un erro ao tentar obter información sobre o complemento {$a->name} ({$a->component}) versión {$a->version}. Non é posíbel instalar o complemento. Active o modo de depuración para ver os detalles do erro.';
$string['typedetectionfailed'] = 'Non é posíbel detectar o tipo de complemento. Escolla manualmente o tipo de complemento.';
$string['typedetectionmismatch'] = 'O tipo do complemento seleccionado non coincide co tipo declarado polo complemento: {$a}';
