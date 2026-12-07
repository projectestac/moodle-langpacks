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
 * Strings for component 'paygw_paypal', language 'ru', version '4.5'.
 *
 * @package     paygw_paypal
 * @category    string
 * @copyright   1999 Martin Dougiamas and contributors
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['amountmismatch'] = 'Сумма оплаты не соответствует требуемой. Ваш счет не оприходован.';
$string['authorising'] = 'Авторизация платежа. Подождите...';
$string['brandname'] = 'Бренд';
$string['brandname_help'] = 'Необязательная метка, которая заменяет название компании для счета PayPal на сайте PayPal.';
$string['cannotfetchorderdatails'] = 'Не удалось получить платежные реквизиты из PayPal. Ваш счет не был списан.';
$string['clientid'] = 'ID клиента';
$string['clientid_help'] = 'Идентификатор клиента, созданный PayPal для вашего приложения.';
$string['environment'] = 'Среда';
$string['environment_help'] = 'Вы можете установить для него значение «Песочница», если вы используете учетные записи «песочницы» (только для целей тестирования).';
$string['gatewaydescription'] = 'PayPal является авторизованным поставщиком платежных шлюзов для обработки транзакций по кредитным картам.';
$string['gatewayname'] = 'PayPal';
$string['internalerror'] = 'Произошла внутренняя ошибка. Пожалуйста, свяжитесь с нами.';
$string['live'] = 'Онлайн';
$string['paymentnotcleared'] = 'Платеж не подтвержден PayPal.';
$string['pluginname'] = 'PayPal';
$string['pluginname_desc'] = 'Плагин PayPal позволяет получать платежи через PayPal.';
$string['privacy:metadata'] = 'Плагин PayPal не хранит никаких личных данных.';
$string['repeatedorder'] = 'Этот заказ уже был обработан ранее.';
$string['sandbox'] = 'Песочница';
$string['secret'] = 'Пароль';
$string['secret_help'] = 'Пароль, созданный PayPal для вашего приложения.';
