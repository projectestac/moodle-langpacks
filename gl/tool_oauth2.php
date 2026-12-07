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
 * Strings for component 'tool_oauth2', language 'gl', version '4.5'.
 *
 * @package     tool_oauth2
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['acceptrisk'] = 'Entendo que desactivar a verificación do correo pode ser un problema de seguranza.';
$string['acceptrisk_help'] = 'Desactivar a verificación do correo pode permitir que un usuario se autentique como outro usuario.';
$string['authconfirm'] = 'Esta acción dará á conta autenticada acceso permanente á API de Moodle. Está pensada para usala como conta do sistema para xestionar os ficheiros que son propiedade de Moodle.';
$string['authconnected'] = 'A conta do sistema está agora conectada para o acceso sen conexión';
$string['authnotconnected'] = 'A conta do sistema non se conectou para o acceso sen conexión';
$string['clever_service'] = 'Clever';
$string['configured'] = 'Configurado';
$string['configuredstatus'] = 'Configurado';
$string['connectsystemaccount'] = 'Conectar a unha conta do sistema';
$string['createfromtemplate'] = 'Crear un servizo OAuth 2 a partir dun modelo';
$string['createfromtemplatedesc'] = 'Escolla un dos modelos de servizo OAuth 2 de embaixo para crear un servizo OAuth cunha configuración válida para un dos tipos de servizo coñecidos. Isto creará o servizo OAuth 2 con todos os puntos de acceso e parámetros correctos necesarios para a autenticación, aínda que terá que introducir o ID e o segredo do cliente do novo servizo antes de poder usalo.';
$string['createnewendpoint'] = 'Crear un punto de acceso novo para o emisor «{$a}»';
$string['createnewservice'] = 'Crear un servizo novo:';
$string['createnewuserfieldmapping'] = 'Crear unha correspondencia de campos de usuario nova para o emisor «{$a}»';
$string['custom_service'] = 'Personalizado';
$string['deleteconfirm'] = 'Confirma que quere eliminar o emisor de identidade «{$a}»? Deixarán de funcionar todos os complementos que dependan deste emisor.';
$string['deleteendpointconfirm'] = 'Confirma que quere eliminar o punto de acceso «{$a->endpoint}» do emisor «{$a->issuer}»? Deixarán de funcionar todos os complementos que dependan deste punto de acceso.';
$string['deleteuserfieldmappingconfirm'] = 'Confirma que quere eliminar a correspondencia de campos de usuario do emisor «{$a}»?';
$string['discovered'] = 'O descubrimento do servizo foi correcto';
$string['discovered_help'] = 'O descubrimento significa que os puntos de acceso OAuth 2 se puideron determinar automaticamente a partir do URL base do servizo OAuth. Non todos os servizos teñen que ser «descubertos», pero se non o son, haberá que introducir manualmente os puntos de acceso e a información de correspondencia dos usuarios.';
$string['discoverystatus'] = 'Descubrimento';
$string['editendpoint'] = 'Editar o punto de acceso {$a->endpoint} do emisor {$a->issuer}';
$string['editendpoints'] = 'Configurar os puntos de acceso';
$string['editissuer'] = 'Editar o emisor de identidade: {$a}';
$string['edituserfieldmapping'] = 'Editar a correspondencia de campos de usuario do emisor {$a}';
$string['edituserfieldmappings'] = 'Configurar as correspondencias de campos de usuario';
$string['endpointdeleted'] = 'Punto de acceso eliminado';
$string['endpointname'] = 'Nome';
$string['endpointname_help'] = 'Chave usada para buscar este punto de acceso. Ten que rematar en «_endpoint».';
$string['endpointsforissuer'] = 'Puntos de acceso do emisor: {$a}';
$string['endpointurl'] = 'URL';
$string['endpointurl_help'] = 'URL deste punto de acceso. Ten que usar o protocolo https://.';
$string['facebook_service'] = 'Facebook';
$string['google_service'] = 'Google';
$string['imsobv2p1_service'] = 'Open Badges';
$string['issueralloweddomains'] = 'Dominios de acceso';
$string['issueralloweddomains_help'] = 'Se se define, esta opción é unha lista separada por comas dos dominios aos que se restrinxirá o acceso cando se use este provedor.';
$string['issueralloweddomains_link'] = 'OAuth_2_login_domains';
$string['issuerbaseurl'] = 'URL base do servizo';
$string['issuerbaseurl_help'] = 'URL base usado para acceder ao servizo.';
$string['issuerclientid'] = 'ID do cliente';
$string['issuerclientid_help'] = 'O ID do cliente OAuth para este emisor.';
$string['issuerclientsecret'] = 'Segredo do cliente';
$string['issuerclientsecret_help'] = 'O segredo do cliente OAuth para este emisor.';
$string['issuerdeleted'] = 'Emisor de identidade eliminado';
$string['issuerdisabled'] = 'Emisor de identidade desactivado';
$string['issuerenabled'] = 'Emisor de identidade activado';
$string['issuerimage'] = 'URL do logotipo';
$string['issuerimage_help'] = 'URL dunha imaxe usada para amosar o logotipo deste emisor. Pode amosarse na páxina de acceso.';
$string['issuerloginpagename'] = 'Nome amosado na páxina de acceso';
$string['issuerloginpagename_help'] = 'Se se indica, este nome substitúe o nome do servizo na páxina de acceso.';
$string['issuerloginparams'] = 'Parámetros adicionais incluídos nunha solicitude de acceso.';
$string['issuerloginparams_help'] = 'Algúns sistemas requiren parámetros adicionais nunha solicitude de acceso para ler o perfil básico do usuario.';
$string['issuerloginparamsoffline'] = 'Parámetros adicionais incluídos nunha solicitude de acceso para o acceso sen conexión.';
$string['issuerloginparamsoffline_help'] = 'Cada sistema OAuth define un xeito distinto de solicitar o acceso sen conexión. P. ex., Google require os parámetros adicionais «access_type=offline&prompt=consent». Estes parámetros teñen que estar en formato de parámetros de consulta de URL.';
$string['issuerloginscopes'] = 'Ámbitos incluídos nunha solicitude de acceso.';
$string['issuerloginscopes_help'] = 'Algúns sistemas requiren ámbitos adicionais nunha solicitude de acceso para ler o perfil básico do usuario. Os ámbitos estándar dun sistema compatíbel con OpenID Connect son «openid profile email».';
$string['issuerloginscopesoffline'] = 'Ámbitos incluídos nunha solicitude de acceso para o acceso sen conexión.';
$string['issuerloginscopesoffline_help'] = 'Cada sistema OAuth define un xeito distinto de solicitar o acceso sen conexión. P. ex., Microsoft require o ámbito adicional «offline_access».';
$string['issuername'] = 'Nome';
$string['issuername_help'] = 'Nome do emisor de identidade. Pode amosarse na páxina de acceso.';
$string['issuerrequireconfirmation'] = 'Requirir a verificación do correo';
$string['issuerrequireconfirmation_help'] = 'Esixir que todos os usuarios verifiquen o seu enderezo de correo antes de poder acceder con OAuth. Aplícase ás contas creadas durante o proceso de acceso, ou cando unha conta de Moodle existente se conecta a un acceso OAuth porque coincide o enderezo de correo.';
$string['issuers'] = 'Emisores';
$string['issuersetup'] = 'Instrucións detalladas para configurar os servizos OAuth 2 habituais';
$string['issuersetuptype'] = 'Instrucións detalladas para configurar o provedor OAuth 2 {$a}';
$string['issuershowonloginpage'] = 'Amosar na páxina de acceso';
$string['issuershowonloginpage_help'] = 'Se o complemento de autenticación OAuth 2 está activado, este emisor aparecerá na páxina de acceso para que os usuarios poidan acceder con contas deste emisor.';
$string['issuersmtpsystememail'] = 'Correo SMTP';
$string['issuersmtpsystememail_help'] = 'Se se indica, este correo usarase para conectar unha conta do sistema para enviar correo por SMTP. Isto é necesario para algúns servizos OAuth 2 (p. ex., Microsoft). Consulte a documentación do seu servizo OAuth 2 para ver se é necesario.';
$string['issuersservicesallow'] = 'Permitir os servizos';
$string['issuersservicesnotallow'] = 'Non permitir os servizos';
$string['issuerusedforinternal'] = 'Servizos internos';
$string['issuerusedforlogin'] = 'Acceso';
$string['issuerusein'] = 'Este servizo usarase';
$string['issuerusein_help'] = 'Os servizos OAuth 2 pódense usar para servizos internos, na páxina de acceso, para SMTP con XOAUTH2 ou, se é necesario, tanto na páxina de acceso coma para servizos internos.';
$string['issueruseineverywhere'] = 'Na páxina de acceso e nos servizos internos';
$string['issueruseininternalonly'] = 'Só nos servizos internos';
$string['issueruseinloginonly'] = 'Só na páxina de acceso';
$string['issueruseinsmtpwithoauth'] = 'Só para SMTP con XOAUTH2';
$string['linkedin_service'] = 'LinkedIn';
$string['logindisplay'] = 'Amosar na páxina de acceso como';
$string['loginissuer'] = 'Permitir o acceso';
$string['microsoft_service'] = 'Microsoft';
$string['moodlenet_service'] = 'MoodleNet';
$string['nextcloud_service'] = 'Nextcloud';
$string['notconfigured'] = 'Sen configurar';
$string['notdiscovered'] = 'O descubrimento do servizo non foi correcto';
$string['notloginissuer'] = 'Non permitir o acceso';
$string['pluginname'] = 'Servizos OAuth 2';
$string['privacy:metadata'] = 'O complemento Servizos OAuth 2 non almacena ningún dato persoal.';
$string['savechanges'] = 'Gardar os cambios';
$string['serviceshelp'] = 'Instrucións de configuración do provedor do servizo.';
$string['systemaccountconnected'] = 'Conta do sistema conectada';
$string['systemaccountconnected_help'] = 'As contas do sistema úsanse para fornecer funcións avanzadas aos complementos. Non son necesarias se só se usa para o acceso, pero outros complementos que usen o servizo OAuth poden ofrecer menos funcións se a conta do sistema non está conectada. Por exemplo, os repositorios non poden admitir «ligazóns controladas» sen unha conta do sistema que faga as operacións cos ficheiros.';
$string['systemaccountnotconnected'] = 'Conta do sistema non conectada';
$string['systemauthstatus'] = 'Conta do sistema conectada';
$string['usebasicauth'] = 'Autenticar as solicitudes de testemuños mediante cabeceiras HTTP';
$string['usebasicauth_help'] = 'Usar o esquema de autenticación HTTP Basic ao enviar o ID do cliente e o contrasinal nunha solicitude de testemuño de actualización. Recoméndao o estándar OAuth 2, pero pode que non estea dispoñíbel con algúns emisores.';
$string['userfieldexternalfield'] = 'Nome do campo externo';
$string['userfieldexternalfield_error'] = 'Este campo non pode conter HTML.';
$string['userfieldexternalfield_help'] = 'Nome do campo que fornece o sistema OAuth externo.';
$string['userfieldinternalfield'] = 'Nome do campo interno';
$string['userfieldinternalfield_help'] = 'Nome do campo de usuario de Moodle que se debe corresponder co campo externo.';
$string['userfieldmappingdeleted'] = 'Correspondencia de campos de usuario eliminada';
$string['userfieldmappingsforissuer'] = 'Correspondencias de campos de usuario do emisor: {$a}';
