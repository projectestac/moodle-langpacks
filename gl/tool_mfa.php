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
 * Strings for component 'tool_mfa', language 'gl', version '4.5'.
 *
 * @package     tool_mfa
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['achievedweight'] = 'Peso acadado';
$string['added'] = 'Engadido';
$string['alltime'] = 'Todo o tempo';
$string['areyousure'] = 'Confirma que quere eliminar este factor?';
$string['cancellogin'] = 'Cancelar o acceso';
$string['combination'] = 'Combinación';
$string['confirmationreplace'] = 'Terá que configurar inmediatamente outro «{$a}». Asegúrese de que está en condicións de completar o proceso de configuración.';
$string['confirmationrevoke'] = 'Xa non poderá usar «{$a}» para acceder a este sitio.';
$string['connector'] = 'E';
$string['created'] = 'Creado';
$string['createdfromip'] = 'Creado dende a IP';
$string['debugmode:heading'] = 'Modo de depuración';
$string['devicename'] = 'Dispositivo';
$string['editfactor'] = 'Editar a configuración do factor {$a}';
$string['email:subject'] = 'Non foi posíbel acceder a {$a}';
$string['enablefactor'] = 'Activar o factor';
$string['entercode'] = 'Introduza o código';
$string['error:actionnotfound'] = 'A acción «{$a}» non é compatíbel';
$string['error:couldnotreplace'] = 'Non foi posíbel substituír este factor.';
$string['error:directaccess'] = 'Non se debe acceder directamente a esta páxina';
$string['error:factornotenabled'] = 'O factor de autenticación multifactor «{$a}» non está activado';
$string['error:factornotfound'] = 'Non se atopou o factor de autenticación multifactor «{$a}»';
$string['error:isguestuser'] = 'Os convidados non teñen permiso para estar aquí.';
$string['error:notenoughfactors'] = 'Non foi posíbel autenticalo';
$string['error:reauth'] = 'Non puidemos confirmar a súa identidade o suficiente para cumprir a política de seguranza de autenticación do sitio.<br>Pode deberse a que: <br> 1) Os pasos están bloqueados: agarde uns minutos e ténteo de novo.
     <br> 2) Fallaron pasos: comprobe de novo os datos de cada paso. <br> 3) Omitíronse pasos: recargue esta páxina ou tente acceder de novo.';
$string['error:revoke'] = 'Non é posíbel eliminar o factor';
$string['error:setupfactor'] = 'Non é posíbel configurar o factor';
$string['error:support'] = 'Se segue sen poder acceder, ou cre que isto é un erro, envíe un correo a:';
$string['error:wrongfactorid'] = 'O ID de factor «{$a}» é incorrecto';
$string['event:failfactor'] = 'A autenticación multifactor fallou porque fallou un factor.';
$string['event:faillockout'] = 'A autenticación multifactor fallou por haber demasiados intentos.';
$string['event:failnotenoughfactors'] = 'A autenticación multifactor fallou por non haber factores superados abondo.';
$string['event:userdeletedfactor'] = 'Factor eliminado';
$string['event:userfailedmfa'] = 'O usuario non superou a autenticación multifactor';
$string['event:userpassedmfa'] = 'Verificación superada';
$string['event:userrevokedfactor'] = 'Eliminación de factor';
$string['event:usersetupfactor'] = 'Configuración de factor';
$string['factor'] = 'Factor';
$string['factorreplace'] = 'O factor «{$a}» substituíuse correctamente.';
$string['factorreport'] = 'Informe de todos os factores';
$string['factorreset'] = 'Un administrador do sitio restabeleceu o seu factor de autenticación multifactor «{$a->factor}». Pode que teña que configurar este factor de novo. {$a->url}';
$string['factorresetall'] = 'Un administrador do sitio restabeleceu todos os seus factores de autenticación multifactor. Pode que teña que configurar estes factores de novo. {$a}';
$string['factorrevoked'] = '«{$a}» eliminouse correctamente.';
$string['factorsetup'] = '«{$a}» configurouse correctamente.';
$string['fallback'] = 'Factor de reserva';
$string['fallback_info'] = 'Este factor é unha reserva para cando non hai outros factores configurados. Este factor fallará sempre.';
$string['guidance'] = 'Guía do usuario da autenticación multifactor';
$string['inputrequired'] = 'Entrada do usuario';
$string['ipatcreation'] = 'Enderezo IP ao crear o factor';
$string['lastused'] = 'Último uso';
$string['lastverified'] = 'Última verificación';
$string['locked'] = '{$a} (non dispoñíbel)';
$string['lockedusersforallfactors'] = 'Usuarios bloqueados: todos os factores';
$string['lockedusersforfactor'] = 'Usuarios bloqueados: {$a}';
$string['lockoutnotification'] = 'Quédanlle {$a} intentos.';
$string['managefactor'] = 'Xestionar o factor';
$string['mfa'] = 'Autenticación multifactor';
$string['mfa:intro'] = 'Faga a súa conta máis segura esixindo un método de verificación adicional ao acceder.';
$string['mfa:mfaaccess'] = 'Interactuar coa MFA';
$string['mfareports'] = 'Informes da MFA';
$string['mfasettings'] = 'Xestionar a autenticación multifactor';
$string['na'] = 'n/d';
$string['needhelp'] = 'Necesita axuda?';
$string['nologinusers'] = 'Sen acceder';
$string['nonauthusers'] = 'MFA pendente';
$string['overall'] = 'Total';
$string['pending'] = 'Pendente';
$string['performbulk'] = 'Acción en bloque';
$string['pluginname'] = 'Autenticación multifactor';
$string['preferences:activefactors'] = 'Factores activos';
$string['preferences:availablefactors'] = 'Factores dispoñíbeis';
$string['preferences:header'] = 'Preferencias da autenticación multifactor';
$string['preferenceslink'] = 'Prema aquí para ir ás preferencias do usuario.';
$string['privacy:metadata:tool_mfa'] = 'Datos cos factores de MFA configurados';
$string['privacy:metadata:tool_mfa:createdfromip'] = 'IP dende a que se configurou o factor.';
$string['privacy:metadata:tool_mfa:factor'] = 'Tipo de factor';
$string['privacy:metadata:tool_mfa:id'] = 'ID do rexistro';
$string['privacy:metadata:tool_mfa:label'] = 'Etiqueta da instancia do factor, p. ex. o dispositivo ou o correo.';
$string['privacy:metadata:tool_mfa:lastverified'] = 'Última vez que se verificou o usuario con este factor';
$string['privacy:metadata:tool_mfa:secret'] = 'Calquera dato secreto do factor';
$string['privacy:metadata:tool_mfa:timecreated'] = 'Momento en que se configurou a instancia do factor.';
$string['privacy:metadata:tool_mfa:timemodified'] = 'Última modificación do factor';
$string['privacy:metadata:tool_mfa:userid'] = 'O ID do usuario ao que pertence o factor';
$string['privacy:metadata:tool_mfa_auth'] = 'A última vez que se rexistrou unha autenticación multifactor correcta para un ID de usuario.';
$string['privacy:metadata:tool_mfa_auth:lastverified'] = 'Última vez que se autenticou o usuario';
$string['privacy:metadata:tool_mfa_auth:userid'] = 'O usuario ao que está asociada esta marca de tempo.';
$string['privacy:metadata:tool_mfa_secrets'] = 'Segredos temporais para a autenticación do usuario.';
$string['privacy:metadata:tool_mfa_secrets:factor'] = 'O factor ao que está asociado este segredo.';
$string['privacy:metadata:tool_mfa_secrets:secret'] = 'O código de seguranza secreto.';
$string['privacy:metadata:tool_mfa_secrets:sessionid'] = 'O ID da sesión á que está asociado este segredo.';
$string['privacy:metadata:tool_mfa_secrets:userid'] = 'O usuario ao que está asociado este segredo.';
$string['redirecterrordetected'] = 'Detectouse unha redirección non admitida e detívose a execución do script. Produciuse un erro de redirección entre a MFA e {$a}.';
$string['remove'] = 'Eliminar';
$string['replace'] = 'Substituír';
$string['replacefactor'] = 'Substituír o factor';
$string['resetconfirm'] = 'Restabelecer o factor do usuario';
$string['resetfactor'] = 'Restabelecer os factores de autenticación do usuario';
$string['resetfactorconfirm'] = 'Confirma que quere restabelecer este factor para {$a}?';
$string['resetfactorplaceholder'] = 'Nome de usuario ou correo';
$string['resetsuccess'] = 'O factor «{$a->factor}» restabeleceuse correctamente para o usuario «{$a->username}».';
$string['resetsuccessbulk'] = 'O factor «{$a}» restabeleceuse correctamente para os usuarios indicados.';
$string['resetuser'] = 'Usuario:';
$string['revoke'] = 'Revogar';
$string['revokefactor'] = 'Eliminar o factor';
$string['selectfactor'] = 'Seleccione o factor que quere restabelecer:';
$string['selectperiod'] = 'Seleccione o período cara atrás do informe:';
$string['settings:combinations'] = 'Resumo das condicións válidas para acceder';
$string['settings:debugmode'] = 'Activar o modo de depuración';
$string['settings:debugmode_help'] = 'O modo de depuración amosará un pequeno báner de notificación nas páxinas de administración da MFA, e tamén na páxina de preferencias do usuario,
         con información sobre os factores activados neste momento.';
$string['settings:duration'] = 'Duración da validez do segredo';
$string['settings:duration_help'] = 'O tempo durante o que son válidos os segredos xerados.';
$string['settings:enabled'] = 'Complemento de MFA activado';
$string['settings:enablefactor'] = 'Activar o factor';
$string['settings:enablefactor_help'] = 'Marque este control para permitir usar o factor na autenticación MFA.';
$string['settings:general'] = 'Configuración xeral da MFA';
$string['settings:guidancecheck'] = 'Usar a páxina de guía';
$string['settings:guidancecheck_help'] = 'Engade unha ligazón á páxina de guía nas páxinas de autenticación MFA e na páxina de preferencias da MFA.';
$string['settings:guidancefiles'] = 'Ficheiros da páxina de guía';
$string['settings:guidancefiles_help'] = 'Engada aquí os ficheiros que queira usar na páxina de guía e insíraos na páxina no editor con {{filename}} (ruta resolta) ou {{{filename}}} (ligazón HTML)';
$string['settings:guidancepage'] = 'Contido da páxina de guía';
$string['settings:guidancepage_help'] = 'O HTML que poña aquí amosarase na páxina de guía. Introduza nomes de ficheiro da área de ficheiros para inserir o ficheiro coa ruta resolta {{filename}} ou como ligazón HTML con {{{filename}}}.';
$string['settings:lockout'] = 'Limiar de bloqueo';
$string['settings:lockout_help'] = 'Número de intentos que ten un usuario para responder aos factores de entrada antes de que se lle impida acceder.';
$string['settings:redir_exclusions'] = 'URL que non deben redirixir á comprobación MFA.';
$string['settings:redir_exclusions_help'] = 'Cada liña nova é un URL relativo á raíz do sitio dende o que a comprobación MFA non redirixirá';
$string['settings:weight'] = 'Peso do factor';
$string['settings:weight_help'] = 'O peso deste factor se se supera. Un usuario necesita polo menos 100 puntos para acceder.';
$string['setup'] = 'Configuración';
$string['setupfactor'] = 'Configurar o factor';
$string['setupfactorbuttonadditional'] = 'Engadir outro factor';
$string['setuprequired'] = 'Configuración do usuario';
$string['state:fail'] = 'Fallado';
$string['state:locked'] = 'Bloqueado';
$string['state:neutral'] = 'Neutro';
$string['state:pass'] = 'Superado';
$string['state:unknown'] = 'Descoñecido';
$string['subplugintype_factor'] = 'Tipo de factor';
$string['subplugintype_factor_plural'] = 'Tipos de factores';
$string['totalusers'] = 'Total de usuarios';
$string['totalweight'] = 'Peso total';
$string['userempty'] = 'O usuario non pode estar baleiro.';
$string['userlogs'] = 'Rexistros do usuario';
$string['usernotfound'] = 'Non foi posíbel atopar o usuario.';
$string['usersauthedinperiod'] = 'Accederon';
$string['verification'] = 'Verificación en dous pasos';
$string['verification_desc'] = 'Para manter a súa conta segura, temos que comprobar que é vostede de verdade.';
$string['verificationcode'] = 'Código de verificación';
$string['verificationcode_help'] = 'O código de verificación fornecido polo factor de autenticación actual.';
$string['verifyalt'] = 'Probe outro xeito de verificación:';
$string['weight'] = 'Peso';
$string['yesremove'] = 'Si, eliminar';
$string['yesreplace'] = 'Si, substituír';
