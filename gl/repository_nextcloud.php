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
 * Strings for component 'repository_nextcloud', language 'gl', version '4.5'.
 *
 * @package     repository_nextcloud
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['both'] = 'Interno e externo';
$string['cannotconnect'] = 'Non foi posíbel autenticar o usuario. Acceda e despois envíe o ficheiro.';
$string['chooseissuer'] = 'Emisor';
$string['chooseissuer_help'] = 'Para engadir un novo emisor, diríxase aos servizos de Administración do sitio / Servidor / OAuth 2.';
$string['configplugin'] = 'Configuración do repositorio do Nextcloud';
$string['configuration_exception'] = 'Produciuse un erro na configuración do cliente OAuth 2: {$a}';
$string['contactadminwith'] = 'Non foi posíbel executar a acción solicitada. Se isto sucede repetidamente, póñase en contacto co administrador do sitio coa seguinte información adicional:<br>«<i>{$a}</i>».';
$string['couldnotmove'] = 'Non foi posíbel mover o ficheiro solicitado no cartafol {$a}.';
$string['defaultreturntype'] = 'Tipo de retorno predeterminado';
$string['endpointnotdefined'] = 'Punto final {$a} sen definir.';
$string['external'] = 'Externo (só ligazóns almacenadas en Moodle)';
$string['externalpubliclinkwarning'] = 'Advertencia: Este ficheiro pasará a ser público.';
$string['filenotaccessed'] = 'Non foi posíbel acceder ao ficheiro solicitado. Verifique que escolleu un ficheiro válido e se vostede está autenticado coa conta correcta.';
$string['fileoptions'] = 'Os tipos e os valores predeterminados para os ficheiros devoltos son configurábeis aquí. Teña en conta que todos os ficheiros ligados externamente serán actualizados para que o propietario sexa a conta do sistema Moodle.';
$string['foldername'] = 'Nome do cartafol creado no espazo privado do Nextcloud que contén todas as ligazóns de acceso controlado.';
$string['foldername_help'] = 'Para asegurarse de que os usuarios atopen os ficheiros compartidos con eles, as comparticións gárdanse nun cartafol específico.

Este axuste determina o nome do cartafol. Recoméndase escoller un nome asociado coa súa instancia de Moodle.';
$string['internal'] = 'Interno (ficheiros almacenados en Moodle)';
$string['invalidresponse'] = 'Resposta do servidor non válida.';
$string['issuervalidation_invalid'] = 'Actualmente o emisor {$a}está activo; porén, non contempla todos os puntos finais necesarios. O repositorio non funcionará.';
$string['issuervalidation_valid'] = 'Actualmente o emisor {$a}está activo.';
$string['issuervalidation_without'] = 'Aínda non seleccionou un servidor Nextcloud como o emisor OAuth 2.';
$string['nextcloud'] = 'Nextcloud';
$string['nextcloud:view'] = 'Ver o Nextcloud';
$string['no_right_issuers'] = 'Ningún dos emisores existentes contempla todos os puntos finais requiridos. Rexistre un emisor axeitado.';
$string['noclientconnection'] = 'Non foi posíbel conectar os clientes de OAuth.';
$string['notauthorized'] = 'Non está autorizado para executar esta solicitude. Asegúrese de que está autenticado coa conta correcta.';
$string['oauth2serviceslink'] = '<a href="{$a}" title="Link to OAuth 2 services configuration">Configuración de servizos OAuth 2</a>';
$string['pathnotcreated'] = 'A ruta ao cartafol {$a} non puido ser creada na conta do sistema.';
$string['pluginname'] = 'Nextcloud';
$string['pluginname_help'] = 'Repositorio do Nexcloud';
$string['privacy:metadata'] = 'O complemento do repositorio do Nextcloud non almacena ningún dato persoal nin transmite os datos do usuario ao sistema remoto.';
$string['request_exception'] = 'Produciuse un fallo nunha solicitude a {$a->instance}. {$a->errormessage}';
$string['requestnotexecuted'] = 'Non foi posíbel executar a solicitude. Se isto sucede repetidamente, póñase en contacto co administrador do sitio.';
$string['right_issuers'] = 'Os seguintes emisores contemplan todos os puntos finais requiridos: <br> {$a}';
$string['supportedreturntypes'] = 'Ficheiros admitidos';
