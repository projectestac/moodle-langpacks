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
 * Strings for component 'tool_mobile', language 'gl', version '4.5'.
 *
 * @package     tool_mobile
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['adodbdebugwarning'] = 'A depuración de ADOdb está activada. Debería desactivarse nos axustes do complemento de autenticación con base de datos externa ou do de matriculación con base de datos externa.';
$string['androidappid'] = 'Identificador único da aplicación de Android';
$string['androidappid_desc'] = 'Este axuste pode deixarse co valor predeterminado, a menos que teña unha aplicación de Android personalizada.';
$string['apppolicy'] = 'URL da política da aplicación';
$string['apppolicy_help'] = 'O URL dunha política para os usuarios da aplicación, que aparece na páxina «Acerca de» da aplicación. Se o campo se deixa baleiro, usarase no seu lugar o URL da política do sitio.';
$string['apprequired'] = 'Esta funcionalidade só está dispoñíbel cando se accede dende a aplicación móbil ou de escritorio de Moodle.';
$string['autologinkeygenerationlockout'] = 'A xeración de chaves de acceso automático está bloqueada. Ten que agardar {$a} minutos entre solicitudes.';
$string['autologinmintimebetweenreq'] = 'Tempo mínimo entre solicitudes de acceso automático';
$string['autologinmintimebetweenreq_desc'] = 'O tempo mínimo entre as solicitudes de acceso automático dende a aplicación móbil. Se aos usuarios da aplicación se lles pide a miúdo que introduzan as súas credenciais ao ver contido incorporado do sitio, defina un valor máis baixo.';
$string['autologinnotallowedtoadmins'] = 'O acceso automático non está permitido para os administradores do sitio.';
$string['autologout'] = 'Obrigar os usuarios a saír automaticamente';
$string['autologout_desc'] = 'Por motivos de seguranza, pode obrigar os usuarios a saír automaticamente cando abandonen ou pechen a aplicación, ou cando esta pase a segundo plano. Os usuarios terán que acceder de novo cando volvan á aplicación.';
$string['autologoutcustom'] = 'Tempo personalizado despois de que os usuarios abandonen ou pechen a aplicación';
$string['autologoutinmediate'] = 'Inmediatamente despois de que os usuarios abandonen ou pechen a aplicación';
$string['autologouttime'] = 'Temporizador da saída automática';
$string['cachedef_plugininfo'] = 'Garda a lista de complementos con extensións para a aplicación móbil';
$string['cachedef_subscriptiondata'] = 'Isto almacena a información de subscrición da aplicación de Moodle.';
$string['clickheretolaunchtheapp'] = 'Prema aquí se a aplicación non se abre automaticamente.';
$string['configmobilecssurl'] = 'Un ficheiro CSS para personalizar a interface da aplicación móbil.';
$string['customlangstrings'] = 'Cadeas de idioma personalizadas';
$string['customlangstrings_desc'] = 'Aquí pódense personalizar as palabras e frases que se amosan na aplicación. Introduza cada cadea de idioma personalizada nunha liña nova co formato: identificador da cadea, cadea de idioma personalizada e código do idioma, separados por barras verticais. Por exemplo:
<pre>
mm.user.student|Learner|en
mm.user.student|Alumno|gl
</pre>
Para ver a lista completa de identificadores de cadeas, consulte a documentación.';
$string['custommenuitems'] = 'Elementos do menú personalizados';
$string['custommenuitems_desc'] = 'Aquí pódense engadir elementos adicionais ao menú principal da aplicación. Introduza cada elemento do menú personalizado nunha liña nova co formato: texto do elemento, URL da ligazón, método de apertura da ligazón e código do idioma (opcional, para amosar o elemento só aos usuarios dese idioma), separados por barras verticais.

Os métodos de apertura das ligazóns son: app (para ligar a unha actividade compatíbel coa aplicación), inappbrowser (para abrir a ligazón nun navegador sen saír da aplicación), browser (para abrir a ligazón no navegador predeterminado do dispositivo, fóra da aplicación) e embedded (para amosar a ligazón nun iframe nunha páxina nova da aplicación).

Se un elemento non ten tradución para un idioma, usará outros idiomas como alternativa, a menos que se engada «_only» ao código do idioma.

Por exemplo:
<pre>
Axuda da aplicación|https://someurl.xyz/help|inappbrowser
My grades|https://someurl.xyz/local/mygrades/index.php|embedded|en
As miñas cualificacións|https://someurl.xyz/local/mygrades/index.php|embedded|gl
Isto só o verá en galego|https://someurl.xyz/galego|browser|gl_only
</pre>';
$string['darkmode'] = 'Modo escuro';
$string['disabledfeatures'] = 'Funcións desactivadas';
$string['disabledfeatures_desc'] = 'Seleccione aquí as funcións que quere desactivar na aplicación móbil para o seu sitio. Teña en conta que algunhas das funcións listadas aquí poden estar xa desactivadas por outros axustes do sitio. Terá que saír e acceder de novo na aplicación para ver os cambios.';
$string['displayerrorswarning'] = 'A opción «Amosar as mensaxes de depuración» (debugdisplay) está activada. Debería estar desactivada.';
$string['downloadcourse'] = 'Descargar o curso';
$string['downloadcourses'] = 'Descargar os cursos';
$string['enablesmartappbanners'] = 'Activar os báneres da aplicación';
$string['enablesmartappbanners_desc'] = 'Se se activa, amosarase un báner que promociona a aplicación móbil cando se acceda ao sitio dende un navegador móbil.';
$string['filetypeexclusionlist'] = 'Lista de tipos de ficheiro excluídos';
$string['filetypeexclusionlist_desc'] = 'Seleccione todos os tipos de ficheiro que non están pensados para usarse nun dispositivo móbil. Estes ficheiros aparecerán no curso, pero se un usuario tenta abrilos, amosarase un aviso de que ese tipo de ficheiro non está pensado para usarse nun dispositivo móbil. O usuario pode cancelar ou ignorar o aviso e abrir o ficheiro igualmente.';
$string['filetypeexclusionlistplaceholder'] = 'Lista de tipos de ficheiro excluídos na aplicación móbil';
$string['forcedurlscheme'] = 'Se quere permitir que só se poida abrir a súa aplicación personalizada coa súa marca dende unha xanela do navegador, indique aquí o seu esquema de URL. Se quere permitir só a aplicación oficial, deixe o valor predeterminado. Deixe o campo baleiro se quere permitir calquera aplicación.';
$string['forcedurlscheme_key'] = 'Esquema de URL';
$string['forcelogout'] = 'Obrigar a pechar a sesión';
$string['forcelogout_desc'] = 'Se se activa, a sesión dos usuarios pecharase sempre por completo, mesmo cando cambien de conta. Terán que introducir de novo o contrasinal a próxima vez que queiran acceder ao sitio.';
$string['getmoodleonyourmobile'] = 'Obter a aplicación móbil';
$string['h5poffline'] = 'Ver o contido H5P sen conexión';
$string['httpsrequired'] = 'É necesario HTTPS';
$string['insecurealgorithmwarning'] = 'Parece que o certificado HTTPS usa un algoritmo de sinatura inseguro (SHA-1). Probe a actualizar o certificado.';
$string['invalidcertificatechainwarning'] = 'Parece que a cadea de certificados non é válida. Este certificado pode funcionar nun navegador, pero non nunha aplicación móbil.';
$string['invalidcertificateexpiredatewarning'] = 'Parece que o certificado HTTPS do sitio caducou.';
$string['invalidcertificatestartdatewarning'] = 'Parece que o certificado HTTPS do sitio aínda non é válido (ten unha data de comezo futura).';
$string['invalidprivatetoken'] = 'O testemuño privado non é válido. O testemuño non pode estar baleiro nin pasarse como parámetro GET.';
$string['invaliduserquotawarning'] = 'A cota de usuario (userquota) ten un número non válido. Hai que definir un número válido (un valor enteiro) nos axustes de seguranza do sitio.';
$string['iosappid'] = 'Identificador único da aplicación de iOS';
$string['iosappid_desc'] = 'Este axuste pode deixarse co valor predeterminado, a menos que teña unha aplicación de iOS personalizada.';
$string['launchviasiteinbrowser'] = 'Iniciar a través do sitio no navegador do sistema';
$string['loginintheapp'] = 'Na aplicación';
$string['logininthebrowser'] = 'Nunha xanela do navegador (para complementos de SSO)';
$string['loginintheembeddedbrowser'] = 'Nun navegador integrado (para complementos de SSO)';
$string['logoutconfirmation'] = 'Confirma que quere pechar a sesión na aplicación móbil dos seus dispositivos móbiles? Se pecha a sesión, terá que introducir de novo o seu nome de usuario e o contrasinal na aplicación móbil en todos os dispositivos nos que a teña instalada.';
$string['mainmenu'] = 'Menú principal';
$string['managefiletypes'] = 'Xestionar os tipos de ficheiro';
$string['minimumversion'] = 'Se se indica unha versión da aplicación (3.8.0 ou superior), pediráselles aos usuarios que teñan unha versión máis antiga que actualicen a aplicación antes de poder acceder ao sitio.';
$string['minimumversion_key'] = 'Versión mínima necesaria da aplicación';
$string['mobileapp'] = 'Aplicación móbil';
$string['mobileappearance'] = 'Aparencia da aplicación móbil';
$string['mobileappenabled'] = 'Este sitio ten activado o acceso coa aplicación móbil.<br /><a href="{$a}">Descargue a aplicación móbil</a>.';
$string['mobileappsubscription'] = 'Subscrición á aplicación Moodle';
$string['mobileauthentication'] = 'Autenticación na aplicación móbil';
$string['mobilecssurl'] = 'CSS';
$string['mobilefeatures'] = 'Funcións da aplicación móbil';
$string['mobilenotificationsdisabledwarning'] = 'As notificacións móbiles non están activadas. Deberían activarse nos axustes das notificacións.';
$string['mobilesettings'] = 'Axustes da aplicación móbil';
$string['moodleappsportalfeatureswarning'] = 'Teña en conta que algunhas funcións poden estar restrinxidas segundo a súa subscrición á aplicación Moodle. Para máis información, visite o <a href="{$a}" target="_blank">Portal de aplicacións de Moodle</a>.';
$string['notifications'] = 'Notificacións';
$string['notificationsactivedevices'] = 'Dispositivos activos';
$string['notificationscurrentactivedevices'] = 'Dispositivos que reciben notificacións este mes';
$string['notificationsignorednotifications'] = 'Notificacións non enviadas';
$string['notificationslimitreached'] = 'Superouse o límite mensual de dispositivos de usuarios activos. Non se enviarán notificacións a algúns usuarios. Recoméndase mellorar o seu plan da aplicación no <a href="{$a}" target="_blank">Portal de aplicacións de Moodle</a>.';
$string['notificationsmissingwarning'] = 'Non foi posíbel obter as estatísticas de notificacións da aplicación Moodle. O máis probábel é que as notificacións móbiles aínda non estean activadas no sitio. Pode activalas en Administración do sitio / Mensaxería / Móbil.';
$string['notificationsnewdevices'] = 'Dispositivos novos';
$string['notificationsseemore'] = 'Nota: as estatísticas de uso da aplicación Moodle non se calculan en tempo real. Para ver estatísticas máis detalladas, incluídos os datos de meses anteriores, acceda ao <a href="{$a}" target="_blank">Portal de aplicacións de Moodle</a>.';
$string['notificationssentnotifications'] = 'Notificacións enviadas';
$string['oauth2identityproviders'] = 'Provedores de identidade OAuth 2';
$string['offlineuse'] = 'Uso sen conexión';
$string['pluginname'] = 'Ferramentas da aplicación Moodle';
$string['pluginnotenabledorconfigured'] = 'O complemento non está activado ou configurado.';
$string['privacy:metadata:core_userkey'] = 'Chaves do usuario usadas para crear a chave de acceso automático do usuario actual.';
$string['privacy:metadata:preference:tool_mobile_autologin_request_last'] = 'A data da última solicitude de chave de acceso automático. Entre solicitudes teñen que pasar 6 minutos.';
$string['qrcodedisabled'] = 'Acceso con código QR desactivado';
$string['qrcodeformobileappaccess'] = 'Código QR para acceder coa aplicación móbil';
$string['qrcodeformobileapploginabout'] = 'Escanee o código QR coa aplicación móbil e accederá automaticamente. O código QR caducará en {$a}.';
$string['qrcodeformobileappurlabout'] = 'Escanee o código QR coa aplicación móbil para encher nela o URL do sitio.';
$string['qrcodetype'] = 'Acceso con código QR';
$string['qrcodetype_desc'] = 'Pódese ofrecer un código QR para que o escaneen os usuarios da aplicación móbil. Pódese usar para encher o URL do sitio ou, se o sitio é seguro (HTTPS), para que o usuario acceda automaticamente sen ter que introducir o nome de usuario e o contrasinal.';
$string['qrcodetypelogin'] = 'Código QR con acceso automático';
$string['qrcodetypeurl'] = 'Código QR co URL do sitio';
$string['qrkeyttl'] = 'Duración da chave de autenticación QR';
$string['qrkeyttl_desc'] = 'O tempo durante o que é válido un código QR para o acceso automático.';
$string['qrsameipcheck'] = 'Comprobar a mesma IP na autenticación QR';
$string['qrsameipcheck_desc'] = 'Indica se os usuarios teñen que usar a mesma rede para xerar e para escanear o código QR de acceso. Desactíveo só se os usuarios informan de problemas co acceso QR.';
$string['qrsiteadminsnotallowed'] = 'Por motivos de seguranza, o acceso con código QR non está permitido para os administradores do sitio nin se accedeu como outro usuario.';
$string['readingthisemailgettheapp'] = 'Está a ler isto nun correo? <a href="{$a}">Descargue a aplicación móbil e reciba as notificacións no seu dispositivo móbil</a>.';
$string['remoteaddons'] = 'Extensións remotas';
$string['responsivemainmenuitems'] = 'Elementos do menú adaptativo';
$string['scanqrcode'] = 'Escanear o código QR';
$string['selfsignedoruntrustedcertificatewarning'] = 'Parece que o certificado HTTPS está autoasinado ou non é de confianza. A aplicación móbil só funciona con sitios de confianza. Use calquera comprobador de SSL en liña para diagnosticar o problema. Se indica que o certificado está ben, pode ignorar este aviso.';
$string['setuplink'] = 'Páxina de descarga da aplicación';
$string['setuplink_desc'] = 'URL da páxina con opcións para descargar a aplicación móbil da App Store e de Google Play. A ligazón á páxina de descarga da aplicación amósase no pé da páxina e no perfil do usuario. Déixeo baleiro para non amosar ningunha ligazón.';
$string['smartappbanners'] = 'Báneres da aplicación';
$string['subscription'] = 'Subscrición';
$string['subscriptioncreated'] = 'Data de comezo';
$string['subscriptionerrorrequest'] = 'Produciuse un erro inesperado ao tentar obter a información da súa subscrición á aplicación Moodle.';
$string['subscriptionexpiration'] = 'Data de caducidade';
$string['subscriptionfeaturenotapplied'] = 'Esta función está configurada no seu sitio, pero non está incluída no seu plan da aplicación Moodle, así que o axuste non terá efecto.';
$string['subscriptionfeatures'] = 'Funcións da subscrición';
$string['subscriptionlimitsurpassed'] = 'Superouse o límite da subscrición';
$string['subscriptionregister'] = 'Para ver os detalles dos distintos plans da aplicación e acceder ás estatísticas de uso da aplicación Moodle, visite o <a href="{$a}" target="_blank">Portal de aplicacións de Moodle</a>.';
$string['subscriptionsseemore'] = 'Nota: a información que se amosa non se actualiza en tempo real. Pode que teña que saír e acceder de novo para ver os cambios. Para informarse sobre como mellorar o seu plan da aplicación, acceda ao <a href="{$a}" target="_blank">Portal de aplicacións de Moodle</a>.';
$string['switchaccount'] = 'Cambiar de conta';
$string['typeoflogin'] = 'Tipo de acceso';
$string['typeoflogin_desc'] = 'Se o sitio usa un método de autenticación SSO, seleccione «Nunha xanela do navegador» ou «Nun navegador integrado». Un navegador integrado ofrece unha mellor experiencia de usuario, aínda que non funciona con todos os complementos de SSO.';
$string['viewqrcode'] = 'Ver o código QR';
