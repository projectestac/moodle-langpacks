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
 * Strings for component 'enrol_lti', language 'gl', version '4.5'.
 *
 * @package     enrol_lti
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addcontent'] = 'Engadir contido';
$string['adddeployment:deploymentid'] = 'ID da implantación';
$string['adddeployment:deploymentid_help'] = 'Cada implantación da ferramenta (este sitio) nunha plataforma recibe un ID de implantación único dentro do rexistro. O ID de implantación ten que rexistrarse na ferramenta (este sitio) antes de que se permitan os inicios dende esa implantación da ferramenta.';
$string['adddeployment:invaliddeploymentiderror'] = 'ID de implantación non válido. Este ID de implantación xa existe para este rexistro da aplicación.';
$string['adddeployment:name'] = 'Nome da implantación';
$string['addtocourse'] = 'Engadir ao curso';
$string['addtogradebook'] = 'Engadir ao libro de cualificacións';
$string['allowframeembedding'] = 'Nota: recoméndase activar o axuste da administración do sitio «Permitir a incrustación en marcos», para que as ferramentas se amosen dentro dun marco e non nunha xanela nova.';
$string['authltimustbeenabled'] = 'Nota: este complemento tamén require que estea activado o complemento de autenticación LTI.';
$string['cartridgeurl'] = 'URL do cartucho';
$string['cookiesarerequired'] = 'O seu navegador está a bloquear as cookies';
$string['cookiesarerequiredinfo'] = 'Non se pode iniciar esta ferramenta porque parece que o seu navegador está a bloquear as cookies de terceiros.
<br><br>
Para usar esta ferramenta, probe a cambiar a configuración de cookies do navegador ou use outro navegador.';
$string['copiedtoclipboard'] = '{$a} copiado no portapapeis';
$string['copytoclipboard'] = 'Copiar no portapapeis';
$string['couldnotestablishproxy'] = 'Non foi posíbel estabelecer o proxy co consumidor.';
$string['customproperties'] = 'Propiedades personalizadas';
$string['deeplinkingurl'] = 'URL da ligazón profunda';
$string['deletedactivity'] = 'Actividade eliminada';
$string['deletedactivityalt'] = 'Eliminouse a actividade que compartía esta instancia';
$string['deletedactivitydescription'] = 'Eliminouse a actividade que compartía esta instancia. Pode seleccionar outra actividade para compartir editando a instancia ou, se xa non a necesita, simplemente eliminar a instancia. Ao eliminar a instancia eliminaranse tamén as matrículas de usuarios asociadas.';
$string['deploymentadd'] = 'Engadir unha implantación';
$string['deploymentaddnotice'] = 'Implantación engadida';
$string['deploymentdelete'] = 'Eliminar a implantación';
$string['deploymentdeleteconfirm'] = 'Aviso: se elimina unha implantación, os usuarios que sigan ligazóns a recursos vinculadas a esta implantación da ferramenta na plataforma perderán o acceso. Tamén se eliminarán os servizos de sincronización de membros e de cualificacións destes recursos. Confirma que quere eliminar a implantación co ID «{$a}»?';
$string['deploymentdeletenotice'] = 'Implantación eliminada';
$string['deploymentid'] = 'ID da implantación';
$string['deployments'] = 'Implantacións';
$string['deploymentsinfo'] = 'A plataforma xera un ID de implantación cando a ferramenta se pon a disposición nun contexto. Isto pode ocorrer no momento do rexistro ou máis tarde, cando a ferramenta se pon a disposición dun curso ou dunha categoría concretos. Hai que introducir aquí o ID de implantación antes de que se permitan os inicios dende esa implantación da ferramenta.';
$string['details'] = 'Detalles';
$string['editplatformdetails'] = 'Editar os detalles da plataforma';
$string['endpointltiversionnotice'] = 'Os puntos de acceso da ferramenta que aparecen embaixo só son para a configuración manual de LTI 1.3. Para as versións anteriores (1.1/2.0), os detalles para os consumidores están na páxina «Publicado como ferramentas LTI», á que se chega dende a navegación do curso.';
$string['enrolenddate'] = 'Data de remate';
$string['enrolenddate_help'] = 'Se se activa, os usuarios só poderán acceder ata esta data.';
$string['enrolenddateerror'] = 'A data de remate da matrícula non pode ser anterior á data de comezo';
$string['enrolisdisabled'] = 'O complemento «Publicar como ferramenta LTI» está desactivado.';
$string['enrolltiversionincorrect'] = 'O recurso non está configurado para usarse con LTI antigo (versións 1.1/2.0). Póñase en contacto co administrador desta ferramenta.';
$string['enrolmentfinished'] = 'Rematou a matrícula.';
$string['enrolmentnotstarted'] = 'Aínda non comezou a matrícula.';
$string['enrolperiod'] = 'Duración da matrícula';
$string['enrolperiod_help'] = 'Tempo durante o que a matrícula é válida, contado dende o momento en que o usuario se matricula a si mesmo dende o sistema remoto. Se se desactiva, a duración da matrícula será ilimitada.';
$string['enrolstartdate'] = 'Data de comezo';
$string['enrolstartdate_help'] = 'Se se activa, os usuarios só poderán acceder a partir desta data.';
$string['existingregistrationerror'] = 'Xa existe un rexistro para este emisor e este ID do cliente.';
$string['failedrequest'] = 'Fallou a solicitude. Motivo: {$a->reason}';
$string['frameembeddingnotenabled'] = 'Para acceder á ferramenta, siga a ligazón de embaixo.';
$string['gradesync'] = 'Sincronización das cualificacións';
$string['gradesync_help'] = 'Indica se as cualificacións da ferramenta se envían ao sistema remoto (consumidor LTI).';
$string['incorrecttoken'] = 'O testemuño non era correcto. Comprobe o URL e ténteo de novo, ou póñase en contacto co administrador desta ferramenta.';
$string['invalidexpiredregistrationurl'] = 'O URL de rexistro non é válido ou caducou. Comprobe o URL e ténteo de novo.';
$string['invalidrequest'] = 'Solicitude non válida';
$string['invalidtoolconsumer'] = 'Consumidor da ferramenta non válido.';
$string['jwksurl'] = 'URL do JWKS';
$string['launchdetails'] = 'Detalles do inicio';
$string['launchdetails_help'] = 'Para configurar a ferramenta é necesario un URL do cartucho (tamén chamado URL de configuración) e un segredo, ou ben un URL de inicio.';
$string['launchurl'] = 'URL de inicio';
$string['loginurl'] = 'URL para iniciar o acceso';
$string['lti13'] = 'LTI Advantage';
$string['lti13launchdetails'] = 'Detalles do inicio';
$string['lti13launchdetails_help'] = 'O URL de inicio e as propiedades personalizadas só son necesarios cando se configura manualmente unha ligazón a un recurso na plataforma. Sempre que sexa posíbel, o profesorado debería usar o proceso de selección de contido (ligazón profunda) para crear as ligazóns aos recursos.';
$string['lti:config'] = 'Configurar as instancias de «Publicar como ferramenta LTI»';
$string['lti:unenrol'] = 'Dar de baixa usuarios do curso';
$string['ltiadvdynregerror:invalidopenidconfigjson'] = 'Houbo un problema ao obter da plataforma a configuración de OpenID. O resultado non era un JSON válido. Isto tamén pode deberse á configuración de servidores bloqueados. Comprobe que o sitio está configurado para conectarse ao dominio da plataforma e ténteo de novo cun URL de rexistro novo.';
$string['ltiadvlauncherror:invaliddeployment'] = 'Datos de inicio ou configuración da ferramenta non válidos. Non se atopou a implantación (ID da implantación: {$a}).';
$string['ltiadvlauncherror:invalidid'] = 'Datos de inicio non válidos. O recurso «{$a}» non está dispoñíbel ou non existe.';
$string['ltiadvlauncherror:invalidregistration'] = 'Datos de inicio ou configuración da ferramenta non válidos. Non se atopou o rexistro da plataforma (emisor: {$a->platform}, ID do cliente: {$a->clientid}).';
$string['ltiadvlauncherror:missingid'] = 'Datos de inicio non válidos. O campo de declaración personalizada «id» é necesario para iniciar unha actividade ou un recurso con LTI Advantage.';
$string['ltilegacy'] = 'LTI antigo (1.1/2.0)';
$string['ltilegacydeprecatednotice'] = 'As ferramentas de LTI antigo (1.1/2.0) están obsoletas. Agora o contido debería compartirse con LTI Advantage.';
$string['ltiversion'] = 'Versión de LTI';
$string['ltiversion_help'] = 'A versión de LTI que se usará para acceder ao contido publicado.

LTI Advantage permite publicar contido en plataformas rexistradas previamente sen ter que facer cambios na plataforma cada vez que se publica contido novo. O contrato de seguranza establécese entre a plataforma e a ferramenta.

As versións antigas (1.1 e 2.0) requiren que se cree un rexistro novo da ferramenta no consumidor para cada contido que se publique, porque cada contido publicado ten o seu propio contrato de seguranza co sitio consumidor e hai que configuralo caso por caso.';
$string['managedeployments'] = 'Xestionar as implantacións';
$string['maxenrolled'] = 'Número máximo de usuarios matriculados';
$string['maxenrolled_help'] = 'O número máximo de usuarios remotos que poden acceder á ferramenta. Se é cero, o número de usuarios matriculados é ilimitado.';
$string['maxenrolledreached'] = 'Xa se chegou ao número máximo de usuarios remotos que poden acceder á ferramenta.';
$string['membersync'] = 'Sincronización dos usuarios';
$string['membersync_help'] = 'Indica se unha tarefa programada sincroniza os usuarios matriculados no sistema remoto coas matrículas deste curso, creando unha conta para cada usuario remoto cando sexa necesario e matriculándoos ou dándoos de baixa segundo corresponda.

Se se escolle «Non», crearase unha conta para cada usuario remoto no momento en que acceda á ferramenta e matricularase automaticamente.';
$string['membersyncmode'] = 'Modo de sincronización dos usuarios';
$string['membersyncmode_help'] = 'Indica se se deben matricular os usuarios remotos neste curso, darlles de baixa ou ambas as cousas.';
$string['membersyncmodeenrolandunenrol'] = 'Matricular os usuarios novos e dar de baixa os que falten';
$string['membersyncmodeenrolnew'] = 'Matricular os usuarios novos';
$string['membersyncmodeunenrolmissing'] = 'Dar de baixa os usuarios que falten';
$string['moodle'] = 'Moodle';
$string['nodeployments'] = 'Non se atopou ningunha implantación da ferramenta';
$string['nopublishedcontent'] = 'Aínda non hai recursos nin actividades publicados';
$string['noregisteredplatforms'] = 'Non hai plataformas rexistradas';
$string['notoolsprovided'] = 'Non se publicou ningunha ferramenta';
$string['opensslconfiginvalid'] = 'LTI 1.3 require que haxa un openssl.cnf válido configurado e dispoñíbel para o servidor web. Póñase en contacto co administrador do sitio para que configure e active openssl neste sitio.';
$string['opentool'] = 'Abrir a ferramenta';
$string['platformdetails'] = 'Detalles da plataforma';
$string['platformdetailsinfo'] = 'Unha vez configurada a ferramenta na plataforma, hai que gardar aquí os detalles da plataforma para completar o rexistro.
<ul>
<li>Nos rexistros dinámicos, esta información xa se terá definido automaticamente e non é necesario facer máis cambios.</li>
<li>Nos rexistros manuais, esta información hai que copiala a man dende a plataforma.</li>
</ul>';
$string['pluginname'] = 'Publicar como ferramenta LTI';
$string['pluginname_desc'] = 'O complemento «Publicar como ferramenta LTI», xunto co complemento de autenticación LTI, permite que os usuarios remotos accedan a cursos e actividades seleccionados. Noutras palabras, Moodle funciona como provedor de ferramentas LTI.';
$string['privacy:metadata:enrol_lti_users'] = 'A lista de usuarios matriculados a través dun provedor LTI';
$string['privacy:metadata:enrol_lti_users:lastaccess'] = 'Cando accedeu o usuario ao curso por última vez';
$string['privacy:metadata:enrol_lti_users:lastgrade'] = 'A última cualificación rexistrada do usuario';
$string['privacy:metadata:enrol_lti_users:timecreated'] = 'Cando se matriculou o usuario';
$string['privacy:metadata:enrol_lti_users:userid'] = 'O ID do usuario';
$string['provisioningmode'] = 'Modo de aprovisionamento';
$string['provisioningmode_help'] = 'Este axuste determina como se xestionan as contas no primeiro inicio. Admítense varios modos:
<ul>
<li>Só contas novas (automático). Créanse automaticamente contas para os usuarios que inician dende a plataforma. É o modo predeterminado para os inicios do alumnado.</li>
<li>Contas existentes e novas (preguntar). O usuario pode escoller que facer: vincular unha conta existente ou que se lle cree unha conta nova. É a opción máis flexíbel e o modo predeterminado para os inicios do profesorado.</li>
<li>Só contas existentes (preguntar). Pídeselle ao usuario que vincule unha conta existente; se non o fai, non pode acceder aos recursos da ferramenta.</li>
</ul>';
$string['provisioningmodestudentlaunch'] = 'Modo de aprovisionamento no primeiro inicio do alumnado';
$string['provisioningmodeteacherlaunch'] = 'Modo de aprovisionamento no primeiro inicio do profesorado';
$string['publishedcontent'] = 'Contido publicado';
$string['publishedcontent_help'] = 'Un recurso ou unha actividade publicados pódense usar nas plataformas rexistradas mediante o proceso de selección de contido (ligazón profunda). Ademais, pódese crear manualmente unha ligazón ao recurso na plataforma co URL de inicio e as propiedades personalizadas que se indican.';
$string['registeredplatforms'] = 'Plataformas rexistradas';
$string['registeredplatformsltiversionnotice'] = 'As plataformas que aparecen embaixo están rexistradas para a comunicación con LTI 1.3. Para as versións anteriores, non é necesario rexistrar o consumidor.';
$string['registerplatform:accesstokenurl'] = 'URL do testemuño de acceso';
$string['registerplatform:accesstokenurl_help'] = 'O URL ao que a ferramenta enviará as solicitudes de testemuños de acceso. Facilítao a plataforma.';
$string['registerplatform:authrequesturl'] = 'URL das solicitudes de autenticación';
$string['registerplatform:authrequesturl_help'] = 'O URL ao que a ferramenta enviará as solicitudes de autenticación de OpenID Connect. Facilítao a plataforma.';
$string['registerplatform:clientid'] = 'ID do cliente';
$string['registerplatform:clientid_help'] = 'Unha cadea que identifica o rexistro da ferramenta na plataforma. Facilítaa a plataforma.';
$string['registerplatform:duplicateregistrationerror'] = 'ID do cliente non válido. Este ID do cliente xa está rexistrado para o ID de plataforma indicado.';
$string['registerplatform:invalidurlerror'] = 'URL non válido. Incluíu http:// ou https://?';
$string['registerplatform:jwksurl'] = 'URL do conxunto de chaves públicas';
$string['registerplatform:jwksurl_help'] = 'O URL do conxunto de chaves públicas (JWKS), que se usa para obter a chave pública da plataforma. Facilítao a plataforma.';
$string['registerplatform:name'] = 'Nome da plataforma';
$string['registerplatform:name_help'] = 'Un nome curto que describa a plataforma. Pódese cambiar en calquera momento.';
$string['registerplatform:platformid'] = 'ID da plataforma (emisor)';
$string['registerplatform:platformid_help'] = 'O URL que identifica a plataforma de aprendizaxe externa. Facilítao a plataforma.';
$string['registerplatformadd'] = 'Rexistrar unha plataforma';
$string['registerplatformaddnotice'] = 'Engadiuse o rexistro da plataforma';
$string['registerplatformdelete'] = 'Eliminar o rexistro da plataforma';
$string['registerplatformdeleteconfirm'] = 'Confirma que quere eliminar o rexistro da plataforma «{$a}»? Tamén se eliminarán todas as implantacións da ferramenta gardadas para este rexistro.';
$string['registerplatformdeletenotice'] = 'Eliminouse o rexistro da plataforma';
$string['registerplatformedit'] = 'Editar o rexistro';
$string['registerplatformeditnotice'] = 'Actualizouse o rexistro da plataforma';
$string['registration'] = 'Rexistro da ferramenta publicada';
$string['registrationdeeplinklabel'] = 'Engadir contido de {$a}';
$string['registrationdynamic'] = 'Rexistro dinámico';
$string['registrationmanual'] = 'Rexistro manual';
$string['registrationresourcelinklabel'] = 'Iniciar contido de {$a}';
$string['registrationstatus'] = 'Estado';
$string['registrationstatusactive'] = 'Activo';
$string['registrationstatuspending'] = 'Pendente';
$string['registrationurl'] = 'URL de rexistro';
$string['registrationurl_help'] = 'Se se usa un URL de rexistro (tamén chamado URL do proxy), a ferramenta configúrase automaticamente.';
$string['registrationurlinfomessage'] = 'Se a plataforma admite o rexistro dinámico, use o URL de rexistro de embaixo. Para máis información sobre o rexistro dinámico, consulte a documentación <a href="{$a}">Publicar como ferramenta LTI</a>.';
$string['remotesystem'] = 'Sistema remoto';
$string['requirecompletion'] = 'Requirir que se complete o curso ou a actividade antes de sincronizar as cualificacións';
$string['returnurlnotset'] = 'Non se definiu o URL de retorno.';
$string['roleinstructor'] = 'Rol para o profesorado';
$string['roleinstructor_help'] = 'O rol que se lle asigna na ferramenta ao profesor remoto.';
$string['rolelearner'] = 'Rol para o alumnado';
$string['rolelearner_help'] = 'O rol que se lle asigna na ferramenta ao alumno remoto.';
$string['secret'] = 'Segredo';
$string['secret_help'] = 'Unha cadea de caracteres que se comparte co sistema remoto (consumidor LTI) para darlle acceso á ferramenta.';
$string['sharedexternaltools'] = 'Publicado como ferramentas LTI';
$string['successfulregistration'] = 'O rexistro foi correcto';
$string['tasksyncgrades'] = 'Sincronización de cualificacións de «Publicar como ferramenta LTI»';
$string['tasksyncmembers'] = 'Sincronización de usuarios de «Publicar como ferramenta LTI»';
$string['tooldetails'] = 'Detalles da ferramenta';
$string['toolsprovided'] = 'Ferramentas publicadas';
$string['toolsprovided_help'] = 'Pódese compartir unha ferramenta con outro sitio facilitando os detalles do inicio ou un URL de rexistro.';
$string['tooltobeprovided'] = 'Ferramenta que se vai publicar';
$string['toolurl'] = 'URL da ferramenta';
$string['userdefaultvalues'] = 'Valores predeterminados dos usuarios';
$string['viewplatformdetails'] = 'Ver os detalles da plataforma';
$string['viewtoolendpoints'] = 'Ver os puntos de acceso da ferramenta';
