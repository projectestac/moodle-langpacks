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
 * Strings for component 'cachestore_redis', language 'gl', version '4.5'.
 *
 * @package     cachestore_redis
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['ca_file'] = 'Ruta do ficheiro da CA';
$string['ca_file_help'] = 'A localización do ficheiro da autoridade de certificación no sistema de ficheiros local';
$string['clustermode'] = 'Modo clúster';
$string['clustermode_help'] = 'Ao activar o modo clúster, úsase a función Redis Cluster, que permite que o servidor sirva varios servidores para atender peticións concorrentes simultaneamente.';
$string['clustermodeunavailable'] = 'Redis Cluster non está dispoñíbel neste momento. Comprobe que a extensión Redis de PHP admite a función Redis Cluster.';
$string['compressor_none'] = 'Sen compresión.';
$string['compressor_php_gzip'] = 'Usar a compresión gzip.';
$string['compressor_php_zstd'] = 'Usar a compresión Zstandard.';
$string['connectiontimeout'] = 'Tempo de espera da conexión';
$string['connectiontimeout_help'] = 'Define o tempo de espera ao intentar conectarse ao servidor Redis.';
$string['encrypt_connection'] = 'Usar o cifrado TLS.';
$string['encrypt_connection_help'] = 'Usa TLS para conectarse a Redis. Non use «tls://» no nome do servidor de Redis; use esta opción no seu lugar.';
$string['password'] = 'Contrasinal';
$string['password_help'] = 'Define o contrasinal do servidor Redis.';
$string['pluginname'] = 'Redis';
$string['prefix'] = 'Prefixo das chaves';
$string['prefix_help'] = 'Este prefixo úsase en todos os nomes das chaves do servidor Redis.
* Se só ten unha instancia de Moodle que use este servidor, pode deixar o valor predeterminado.
* Por mor das restricións de lonxitude das chaves, permítense como máximo 5 caracteres.';
$string['prefixinvalid'] = 'O prefixo non é válido. Só pode usar a-z A-Z 0-9-_.';
$string['privacy:metadata:redis'] = 'O complemento de almacén de caché Redis garda datos durante pouco tempo como parte da súa función de caché. Estes datos almacénanse nun servidor Redis no que se eliminan regularmente.';
$string['privacy:metadata:redis:data'] = 'Os diversos datos almacenados na caché';
$string['serializer_igbinary'] = 'Serializador igbinary';
$string['serializer_php'] = 'Serializador predeterminado de PHP';
$string['server'] = 'Servidor(es)';
$string['server_help'] = 'Servidor Redis que se usará para as probas.

Algúns valores de exemplo:

* testredis.abc.com: para conectarse a un servidor Redis polo nome do servidor (porto 6379 de forma predeterminada).
* testredis.abc.com:1234: para conectarse a un servidor Redis polo nome do servidor cun porto concreto.
* 1.2.3.4: para conectarse a un servidor Redis polo enderezo IP (porto 6379 de forma predeterminada).
* 1.2.3.4:1234: para conectarse a un servidor Redis polo enderezo IP cun porto concreto.
* unix:///var/redis.sock: para conectarse a un servidor Redis mediante un socket Unix.
* /var/redis.sock: para conectarse a un servidor Redis mediante un socket Unix (formato alternativo).

Se o modo clúster está activado, indique os servidores separados por saltos de liña, por exemplo:<br>
  172.23.0.11<br>
  172.23.0.12<br>
  172.23.0.13<br>

Para obter máis información, consulte <a href="https://redis.io/docs/reference/clients/#accepting-client-connections">Aceptación de conexións de clientes</a> e <a href="https://redis.io/resources/clients/#php">Clientes PHP de Redis</a>.';
$string['task_ttl'] = 'Liberar a memoria que usan as entradas caducadas das cachés de Redis';
$string['test_clustermode'] = 'Modo clúster';
$string['test_clustermode_desc'] = 'Activar as probas no modo Redis Cluster.';
$string['test_password'] = 'Contrasinal do servidor de probas';
$string['test_password_desc'] = 'O contrasinal do servidor Redis de probas.';
$string['test_serializer'] = 'Serializador';
$string['test_serializer_desc'] = 'O serializador que se usará para as probas.';
$string['test_server'] = 'Servidor de probas';
$string['test_server_desc'] = 'Servidor Redis que se usará para as probas.

Algúns valores de exemplo:

* testredis.abc.com: para conectarse a un servidor Redis polo nome do servidor (porto 6379 de forma predeterminada).
* testredis.abc.com:1234: para conectarse a un servidor Redis polo nome do servidor cun porto concreto.
* 1.2.3.4: para conectarse a un servidor Redis polo enderezo IP (porto 6379 de forma predeterminada).
* 1.2.3.4:1234: para conectarse a un servidor Redis polo enderezo IP cun porto concreto.
* unix:///var/redis.sock: para conectarse a un servidor Redis mediante un socket Unix.
* /var/redis.sock: para conectarse a un servidor Redis mediante un socket Unix (formato alternativo).

Se o modo clúster está activado, indique os servidores separados por saltos de liña, por exemplo:<br>
  172.23.0.11<br>
  172.23.0.12<br>
  172.23.0.13<br>

Para obter máis información, consulte <a href="https://redis.io/docs/reference/clients/#accepting-client-connections">Aceptación de conexións de clientes</a> e <a href="https://redis.io/resources/clients/#php">Clientes PHP de Redis</a>.';
$string['test_ttl'] = 'Probar o TTL';
$string['test_ttl_desc'] = 'Executa a proba de rendemento cunha caché que require TTL (escrituras máis lentas).';
$string['usecompressor'] = 'Usar un compresor';
$string['usecompressor_help'] = 'Indica o compresor que se usará despois da serialización. Faise no nivel da API de caché de Moodle, non no nivel de php-redis.';
$string['useserializer'] = 'Usar un serializador';
$string['useserializer_help'] = 'Indica o serializador que se usará para a serialización.
Os serializadores válidos son Redis::SERIALIZER_PHP e Redis::SERIALIZER_IGBINARY.
O segundo só se admite se phpredis está configurado coa opción --enable-redis-igbinary e a extensión igbinary está cargada.';
