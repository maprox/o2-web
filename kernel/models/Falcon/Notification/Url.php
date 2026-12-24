<?php

/**
 * Common group operations notification class
 *
 * @project    Maprox <http://www.maprox.net>
 * @copyright  2009-2012, Maprox LLC
 */
class Falcon_Notification_Url
    extends Falcon_Notification_Abstract
{
    /*
     * Жёсткий лимит установки соединения, сек.
     * По образцу Falcon_Geocoder_Abstract::CONNECT_TIMEOUT. Без него
     * неотвечающий адрес уведомления держит воркер notification.process
     * так же, как висячий геокодер остановил packet.receive.
     */
    const CONNECT_TIMEOUT = 2;

    /*
     * Жёсткий лимит всего HTTP-запроса, сек.
     * Уведомления синхронные, но одноразовые: 5 сек достаточно для
     * внешнего вебхука и при этом не задерживают очередь надолго.
     */
    const REQUEST_TIMEOUT = 5;

    /*
     * Максимум переходов по редиректам (адреса http -> https)
     */
    const MAX_REDIRECTS = 3;

    /**
     * Executes an action
     * @return {Falcon_Sender_Response}
     */
    public function execute()
    {
        $logger = Falcon_Logger::getInstance();

        // Get work
        $work = $this->getWork();

        // Get work params
        $params = $work->get('params');
        $params = json_decode($params, true);

        $method = $params['method'];

        $urlParams = [];
        foreach ($params['params'] as $param) {
            $urlParams[$param['param']] = $param['value'];
        }
        $paramsString = http_build_query($urlParams);

        // Curl handler
        $ch = curl_init();

        if ($method === 'GET') {
            $params['url'] .= '?' . $paramsString;
        }

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $paramsString);
        }

        curl_setopt($ch, CURLOPT_URL, $params['url']);

        // Таймауты: запрос к адресу уведомления обязан завершаться, даже
        // если приёмник молчит (иначе воркер висит на нём бесконечно)
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, self::CONNECT_TIMEOUT);
        curl_setopt($ch, CURLOPT_TIMEOUT, self::REQUEST_TIMEOUT);
        // Пользовательские вебхуки часто редиректят http -> https;
        // переходим, но ограничиваем число переходов, как в
        // Falcon_Geocoder_Abstract
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_MAXREDIRS, self::MAX_REDIRECTS);

        // Receive server response
        //curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $serverOutput = curl_exec($ch);
        curl_close($ch);

        return new Falcon_Sender_Response();
    }
}