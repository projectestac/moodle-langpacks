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
 * Strings for component 'enrol_self', language 'gl', version '4.5'.
 *
 * @package     enrol_self
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['canntenrol'] = 'A matriculación está desactivada ou inactiva';
$string['canntenrolearly'] = 'Aínda non pode matricularse; a matriculación comeza o {$a}.';
$string['canntenrollate'] = 'Xa non pode matricularse, xa que a matriculación rematou o {$a}.';
$string['cohortnonmemberinfo'] = 'Soamente os membros do círculo «{$a}» poden automatricularse.';
$string['cohortonly'] = 'Soamente os membros do círculo';
$string['cohortonly_help'] = 'A automatriculación pódese restrinxir só aos membros dun círculo específico. Teña en conta que cambiar este axuste non afecta ás matriculacións existentes.';
$string['confirmbulkdeleteenrolment'] = 'Confirma que quere eliminar estas matriculacións de usuarios?';
$string['customwelcomemessage'] = 'Mensaxe de benvida personalizada';
$string['customwelcomemessage_help'] = 'Pode engadirse unha mensaxe personalizada de benvida, en formato simple ou en formato automático do Moodle, incluídas as etiquetas HTML e as etiquetas multi-idioma.

Pódense incluír na mensaxe os seguintes marcadores de posición:

* Nome do curso {$a->coursename}
* Ligazón á páxina de perfil do usuario {$a->profileurl}
* Correo do usuario {$a->email}
* Nome completo do usuario {$a->fullname}';
$string['defaultrole'] = 'Asignación de rol predeterminada';
$string['defaultrole_desc'] = 'Seleccione o rol que se debe asignar aos usuarios durante a automatriculación';
$string['deleteselectedusers'] = 'Eliminar as matriculacións dos usuarios seleccionados';
$string['editselectedusers'] = 'Editar as matriculacións dos usuarios seleccionados';
$string['enrolenddate'] = 'Data final';
$string['enrolenddate_help'] = 'De estar activado, os usuarios poden matricularse por si mesmos soamente ata esta data.';
$string['enrolenddaterror'] = 'A data final de matriculación non pode ser anterior á data inicial';
$string['enrolme'] = 'Matricúlame';
$string['enrolperiod'] = 'Duración da matrícula';
$string['enrolperiod_desc'] = 'Duración de tempo predeterminada durante o que a matriculación é válida. De estabelecerse como cero, a duración será ilimitada de modo predeterminado.';
$string['enrolperiod_help'] = 'O tempo durante o que é válida a matrícula, a partir do momento en que o usuario se matricula. Se está desactivado, a duración da matrícula será ilimitada.';
$string['enrolstartdate'] = 'Data de inicio';
$string['enrolstartdate_help'] = 'De estar activado, os usuarios poden matricularse a si mesmos soamente a partir desta data en diante.';
$string['expiredaction'] = 'Acción ao caducar a matrícula';
$string['expiredaction_help'] = 'Seleccione a acción que se realizará cando caduque a matrícula dun usuario. Teña en conta que ao dar de baixa un usuario dun curso elimínanse do curso algúns datos e axustes do usuario.';
$string['expiryinactivemessageenrolledbody'] = 'Ola, {$a->user}:

A súa matrícula no curso {$a->course} caduca o {$a->timeend} porque non accedeu a el nos últimos {$a->inactivetime} días.

Para manter a súa matrícula activa, acceda a <a href="{$a->url}">{$a->course}</a> antes do {$a->timeend}.';
$string['expiryinactivemessageenrolledsubject'] = 'A súa matrícula está a piques de caducar: {$a->course}';
$string['expirymessageenrolledbody'] = 'Estimado/a {$a->user}:

Esta é unha notificación de que a súa matrícula no curso «{$a->course}» caducará o {$a->timeend}.

Se necesita axuda, póñase en contacto con {$a->enroller}.';
$string['expirymessageenrolledsubject'] = 'Notificación de caducidade da automatriculación';
$string['expirymessageenrollerbody'] = 'A automatriculación no curso «{$a->course}» caducará dentro de {$a->threshold} para os seguintes usuarios:

{$a->users}

Para ampliar a súa matrícula, vaia a {$a->extendurl}';
$string['expirymessageenrollersubject'] = 'Notificación de caducidade da automatriculación';
$string['expirynotifyall'] = 'Profesorado e usuario matriculado';
$string['expirynotifyenroller'] = 'Só o profesorado';
$string['groupkey'] = 'Usar chaves de matriculación de grupo';
$string['groupkey_desc'] = 'Usar de xeito predeterminado as chaves de matriculación de grupo.';
$string['groupkey_help'] = 'Ademais de restrinxir o acceso ao curso só a quen coñeza a chave, usar chaves de matriculación de grupo significa que os usuarios se engaden automaticamente aos grupos ao matricularse no curso.

Nota: debe especificarse unha chave de matriculación do curso nos axustes da automatriculación, así como as chaves de matriculación de grupo nos axustes dos grupos.';
$string['keyholder'] = 'Debería ter recibido esta chave de matriculación de:';
$string['longtimenosee'] = 'Dar de baixa os inactivos despois de';
$string['longtimenosee_help'] = 'Se os usuarios non acceden a un curso durante moito tempo, dáselles de baixa automaticamente. Este parámetro indica ese límite de tempo.';
$string['maxenrolled'] = 'Máximo de usuarios matriculados';
$string['maxenrolled_help'] = 'Especifica o número máximo de usuarios que se poden matricular por si mesmos. 0 significa sen límite.';
$string['maxenrolledreached'] = 'Xa se acadou o número máximo de usuarios aos que se lles permite matricularse por si mesmos.';
$string['messageprovider:expiry_notification'] = 'Notificacións de caducidade da automatriculación';
$string['newenrols'] = 'Permitir novas automatriculacións';
$string['newenrols_desc'] = 'Permitirlles aos usuarios matricularse por si mesmos en novos cursos de forma predeterminada.';
$string['newenrols_help'] = 'Este axuste determina se un usuario se pode matricular neste curso.';
$string['nopassword'] = 'Non se require chave de matriculación.';
$string['password'] = 'Chave de matriculación';
$string['password_help'] = 'Unha chave de matriculación permite restrinxir o acceso ao curso só a quen coñeza a chave.

Se o campo se deixa en branco, calquera usuario pode matricularse no curso.

Se se especifica unha chave de matriculación, pediráselle a calquera usuario que tente matricularse no curso. Teña en conta que un usuario só ten que fornecer a chave de matriculación UNHA vez, ao matricularse no curso.';
$string['passwordinvalid'] = 'Chave de matriculación incorrecta, ténteo de novo';
$string['passwordinvalidhint'] = 'Esa chave de matriculación é incorrecta, ténteo de novo<br />
(Unha pista: comeza por «{$a}»)';
$string['passwordmatchesgroupkey'] = 'Esta chave de matriculación xa se usa como chave de matriculación dun grupo.';
$string['pluginname'] = 'Automatriculación';
$string['pluginname_desc'] = 'O complemento de automatriculación permite que os usuarios escollan en que cursos queren participar. Os cursos poden estar protexidos por unha chave de matriculación. Internamente, a matriculación faise mediante o complemento de matriculación manual, que debe estar activado no mesmo curso.';
$string['privacy:metadata'] = 'O complemento de automatriculación non almacena ningún dato persoal.';
$string['requirepassword'] = 'Requirir chave de matriculación';
$string['requirepassword_desc'] = 'Requirir unha chave de matriculación nos novos cursos e impedir que se elimine a chave de matriculación dos cursos existentes.';
$string['role'] = 'Rol asignado predeterminado';
$string['self:config'] = 'Configurar as instancias de automatriculación';
$string['self:enrolself'] = 'Automatricularse no curso';
$string['self:holdkey'] = 'Aparecer como titular da chave de automatriculación';
$string['self:manage'] = 'Xestionar os usuarios matriculados';
$string['self:unenrol'] = 'Dar de baixa usuarios do curso';
$string['self:unenrolself'] = 'Darse de baixa do curso';
$string['sendcoursewelcomemessage'] = 'Enviar mensaxe de benvida do curso';
$string['sendcoursewelcomemessage_help'] = 'Cando un usuario se automatricula no curso, pódeselle enviar unha mensaxe de benvida por correo. Se se envía dende o contacto do curso (de xeito predeterminado, o profesorado) e hai máis dun usuario con ese rol, o correo envíase dende o primeiro usuario ao que se lle asignou o rol.';
$string['sendexpirynotificationstask'] = 'Tarefa de envío de notificacións de caducidade da automatriculación';
$string['showhint'] = 'Amosar unha pista';
$string['showhint_desc'] = 'Amosar a primeira letra da chave de acceso de convidado.';
$string['status'] = 'Manter activas as automatriculacións actuais';
$string['status_desc'] = 'Activar o método de automatriculación nos novos cursos.';
$string['status_help'] = 'Se se estabelece en Non, os participantes que se matricularon a si mesmos no curso xa non terán acceso.';
$string['syncenrolmentstask'] = 'Tarefa de sincronización das automatriculacións';
$string['unenrol'] = 'Dar de baixa o usuario';
$string['unenrolselfconfirm'] = 'Confirma que quere darse de baixa do curso «{$a}»?';
$string['unenroluser'] = 'Confirma que quere dar de baixa a «{$a->user}» do curso «{$a->course}»?';
$string['unenrolusers'] = 'Dar de baixa usuarios';
$string['usepasswordpolicy'] = 'Usar a directiva de contrasinais';
$string['usepasswordpolicy_desc'] = 'Usar a directiva de contrasinais estándar para as chaves de matriculación.';
$string['welcometocourse'] = 'Benvido/a a {$a}';
$string['welcometocoursetext'] = 'Benvido/a ao curso {$a->coursename}!

Se aínda non o fixo, pode editar a súa páxina de perfil no curso para sabermos máis sobre vostede:

  {$a->profileurl}';
