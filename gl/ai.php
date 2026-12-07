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
 * Strings for component 'ai', language 'gl', version '4.5'.
 *
 * @package     ai
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['acceptai'] = 'Aceptar e continuar';
$string['action'] = 'Acción';
$string['action_generate_image'] = 'Xerar unha imaxe';
$string['action_generate_image_desc'] = 'Xera unha imaxe a partir dunha indicación de texto.';
$string['action_generate_text'] = 'Xerar texto';
$string['action_generate_text_desc'] = 'Xera texto a partir dunha indicación de texto.';
$string['action_generate_text_instruction'] = 'Recibirá un texto do usuario. A súa tarefa é xerar texto segundo o que pida. Siga estas instrucións importantes:
    1. Devolva o resumo só en texto simple.
    2. Non inclúa formato markdown, saúdos nin frases feitas.';
$string['action_summarise_text'] = 'Resumir o texto';
$string['action_summarise_text_desc'] = 'Resume o contido de texto dunha páxina do curso.';
$string['action_summarise_text_instruction'] = 'Recibirá un texto do usuario. A súa tarefa é resumir o texto fornecido. Siga estas pautas:
    1. Condense: reduza os fragmentos longos ás ideas clave.
    2. Simplifique: faga que a información complexa sexa máis doada de entender, sobre todo para o alumnado.

Instrucións importantes:
    1. Devolva o resumo só en texto simple.
    2. Non inclúa formato markdown, saúdos nin frases feitas.
    3. Céntrese na claridade, a concisión e a accesibilidade.

Asegúrese de que o resumo é doado de ler e transmite ben as ideas principais do texto orixinal.';
$string['action_translate_text'] = 'Traducir o texto';
$string['action_translate_text_desc'] = 'Traduce o texto fornecido dun idioma a outro.';
$string['actionsettingprovider'] = 'Axustes da acción {$a}';
$string['actionsettingprovider_desc'] = 'Estes axustes controlan como realiza {$a->providername} a acción {$a->actionname}.';
$string['ai'] = 'IA';
$string['aiplacements'] = 'Localizacións da IA';
$string['aiproviders'] = 'Provedores de IA';
$string['aiusagepolicy'] = 'Política de uso da IA';
$string['availableplacements'] = 'Escolla onde están dispoñíbeis as accións de IA';
$string['availableplacements_desc'] = 'As localizacións definen como e onde se poden usar as accións de IA no seu sitio. Nos axustes pode escoller que accións están dispoñíbeis en cada localización.';
$string['availableproviders'] = 'Xestione os provedores de IA conectados ao seu LMS';
$string['availableproviders_desc'] = 'Os provedores de IA engaden funcionalidades de IA ao seu sitio mediante «accións», como resumir textos ou xerar imaxes.<br/>
Pode xestionar as accións de cada provedor nos seus axustes.';
$string['contentwatermark'] = 'Xerado por IA';
$string['declineaipolicy'] = 'Rexeitar';
$string['manageaiplacements'] = 'Xestionar as localizacións da IA';
$string['manageaiproviders'] = 'Xestionar os provedores de IA';
$string['noproviders'] = 'Esta acción non está dispoñíbel. Non hai ningún <a href="{$a}">provedor de IA</a> configurado para esta acción.';
$string['placement'] = 'Localización';
$string['placementactionsettings'] = 'Accións';
$string['placementactionsettings_desc'] = 'As accións de IA dispoñíbeis nesta localización.';
$string['placementsettings'] = 'Axustes específicos da localización';
$string['placementsettings_desc'] = 'Estes axustes controlan como se conecta esta localización da IA co servizo de IA e as operacións relacionadas.';
$string['privacy:metadata:ai_action_generate_image'] = 'Unha táboa que almacena as solicitudes de xeración de imaxes feitas polos usuarios.';
$string['privacy:metadata:ai_action_generate_image:aspectratio'] = 'A proporción das imaxes xeradas.';
$string['privacy:metadata:ai_action_generate_image:numberimages'] = 'O número de imaxes xeradas.';
$string['privacy:metadata:ai_action_generate_image:prompt'] = 'A indicación da solicitude de xeración de imaxes.';
$string['privacy:metadata:ai_action_generate_image:quality'] = 'A calidade das imaxes xeradas.';
$string['privacy:metadata:ai_action_generate_image:revisedprompt'] = 'A indicación revisada das imaxes xeradas.';
$string['privacy:metadata:ai_action_generate_image:sourceurl'] = 'O URL de orixe das imaxes xeradas.';
$string['privacy:metadata:ai_action_generate_image:style'] = 'O estilo das imaxes xeradas.';
$string['privacy:metadata:ai_action_generate_text'] = 'Unha táboa que almacena as solicitudes de xeración de texto feitas polos usuarios.';
$string['privacy:metadata:ai_action_generate_text:completiontoken'] = 'Os tokens de resposta usados para xerar o texto.';
$string['privacy:metadata:ai_action_generate_text:fingerprint'] = 'O hash único que representa o estado ou a versión do modelo e do contido.';
$string['privacy:metadata:ai_action_generate_text:generatedcontent'] = 'O texto que xerou o modelo de IA a partir da indicación de entrada.';
$string['privacy:metadata:ai_action_generate_text:prompt'] = 'A indicación da solicitude de xeración de texto.';
$string['privacy:metadata:ai_action_generate_text:prompttokens'] = 'Os tokens da indicación usados para xerar o texto.';
$string['privacy:metadata:ai_action_generate_text:responseid'] = 'O ID da resposta.';
$string['privacy:metadata:ai_action_register'] = 'Unha táboa que almacena as solicitudes de accións feitas polos usuarios.';
$string['privacy:metadata:ai_action_register:actionid'] = 'O ID da solicitude da acción.';
$string['privacy:metadata:ai_action_register:actionname'] = 'O nome da acción da solicitude.';
$string['privacy:metadata:ai_action_register:provider'] = 'O nome do provedor que atendeu a solicitude.';
$string['privacy:metadata:ai_action_register:success'] = 'O estado da solicitude da acción.';
$string['privacy:metadata:ai_action_register:timecompleted'] = 'A hora en que se completou a solicitude.';
$string['privacy:metadata:ai_action_register:timecreated'] = 'A hora en que se creou a solicitude.';
$string['privacy:metadata:ai_action_register:userid'] = 'O ID do usuario que fixo a solicitude.';
$string['privacy:metadata:ai_action_summarise_text'] = 'Unha táboa que almacena as solicitudes de resumo de texto feitas polos usuarios.';
$string['privacy:metadata:ai_action_summarise_text:completiontoken'] = 'Os tokens de resposta usados para resumir o texto.';
$string['privacy:metadata:ai_action_summarise_text:fingerprint'] = 'O hash único que representa o estado ou a versión do modelo e do contido.';
$string['privacy:metadata:ai_action_summarise_text:generatedcontent'] = 'O texto que xerou o modelo de IA a partir da indicación de entrada.';
$string['privacy:metadata:ai_action_summarise_text:prompt'] = 'A indicación da solicitude de resumo de texto.';
$string['privacy:metadata:ai_action_summarise_text:prompttokens'] = 'Os tokens da indicación usados para resumir o texto.';
$string['privacy:metadata:ai_action_summarise_text:responseid'] = 'O ID da resposta.';
$string['privacy:metadata:ai_policy_register'] = 'Unha táboa que almacena o estado da aceptación da política de IA de cada usuario.';
$string['privacy:metadata:ai_policy_register:contextid'] = 'O ID do contexto cuxos datos se gardaron.';
$string['privacy:metadata:ai_policy_register:timeaccepted'] = 'A hora en que o usuario aceptou a política de IA.';
$string['privacy:metadata:ai_policy_register:userid'] = 'O ID do usuario cuxos datos se gardaron.';
$string['provider'] = 'Provedor';
$string['provideractionsettings'] = 'Accións';
$string['provideractionsettings_desc'] = 'Escolla e configure as accións que pode realizar {$a} no seu sitio.';
$string['providers'] = 'Provedores';
$string['providersettings'] = 'Axustes';
$string['userpolicy'] = '<h4><strong>Dámoslle a benvida á nova funcionalidade de IA!</strong></h4>
<p>Esta funcionalidade de intelixencia artificial (IA) baséase unicamente en grandes modelos de linguaxe (LLM) externos para mellorar a súa experiencia de aprendizaxe e de ensino. Antes de comezar a usar estes servizos de IA, lea esta política de uso.</p>
<h4><strong>Exactitude do contido xerado pola IA</strong></h4>
<p>A IA pode dar suxestións e información útiles, pero a súa exactitude pode variar. Debe comprobar sempre a información fornecida para asegurarse de que é exacta, completa e axeitada para a súa situación concreta.</p>
<h4><strong>Como se tratan os seus datos</strong></h4>
<p>Esta funcionalidade de IA usa grandes modelos de linguaxe (LLM) externos. Se a usa, a información ou os datos persoais que comparta trataranse segundo a política de privacidade deses LLM. Recomendámoslle que lea a súa política de privacidade para entender como tratarán os seus datos. Ademais, pode que se garde neste sitio un rexistro das súas interaccións coas funcionalidades de IA.</p>
<p>Se ten preguntas sobre como se tratan os seus datos, consulte co seu profesorado ou coa súa organización educativa.</p>
<p>Se continúa, recoñece que entende e acepta esta política.</p>';
