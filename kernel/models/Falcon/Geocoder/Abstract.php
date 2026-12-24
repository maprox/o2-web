<?php

/**
 * Abstract geocoder class
 *
 * @project    Maprox <http://www.maprox.net>
 * @copyright  2009-2011, Maprox LLC
 */
class Falcon_Geocoder_Abstract
{
    protected static $secondary = [];

    /*
     * Base part of the URL
     */
    protected $_baseUrl = '';
    protected $_baseUrlReverse = '';

    /**
     * Request timeout of the provider, seconds (from config).
     * Clamped by the REQUEST_TIMEOUT constant.
     * @var int
     */
    protected $_timeout = 1;

    /**
     * HTTP Headers
     * @var {String[]}
     */
    protected $_headers = [
        'Accept-Language: ru-RU,ru;q=0.8,en-US;q=0.6,en;q=0.4',
        'Accept-Charset: windows-1251,utf-8;q=0.7,*;q=0.3'
    ];

    /*
     * Code wich disables geocoder
     */
    const GEOCODER_DOWN = 4070;

    /*
     * Hard limit of the whole HTTP request, seconds.
     * CURLOPT_CONNECTTIMEOUT limits only the connection phase, so a provider
     * which accepts the connection but never answers keeps the worker blocked
     * forever (packet.receive hang on 2026-12-03).
     */
    const REQUEST_TIMEOUT = 5;

    /*
     * Hard limit of the connection phase, seconds (for every provider)
     */
    const CONNECT_TIMEOUT = 2;

    /*
     * Get server response
     * @param String $url
     */
    protected function getServerResponse($url)
    {
        $result = "";
        try {
            $handler = curl_init();
            curl_setopt($handler, CURLOPT_URL, $url);
            curl_setopt($handler, CURLOPT_HEADER, 0);
            curl_setopt($handler, CURLOPT_RETURNTRANSFER, 1);
            // Providers answer 301 (http -> https), e.g. nominatim; without
            // following the redirect the response body is empty.
            curl_setopt($handler, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($handler, CURLOPT_MAXREDIRS, 3);
            curl_setopt(
                $handler, CURLOPT_CONNECTTIMEOUT, self::CONNECT_TIMEOUT);
            curl_setopt(
                $handler, CURLOPT_TIMEOUT, $this->getRequestTimeout());
            curl_setopt($handler, CURLOPT_HTTPHEADER, $this->_headers);
            $result = curl_exec($handler);
            curl_close($handler);
        } catch (Exception $e) {
            // silent
        }
        return $result;
    }

    /*
     * Request timeout of this provider: the configured value clamped by the
     * hard cap, so no provider can block a worker longer than REQUEST_TIMEOUT
     * @return {int}
     */
    protected function getRequestTimeout()
    {
        return max(1, min(self::REQUEST_TIMEOUT, (int) $this->_timeout));
    }

    /*
     * Prepares url for reverse geocoding
     * @param {String} $lat - Latitude
     * @param {String} $lng - Longitude
     * @return {String}
     */
    protected function formatUrlReverse($lat, $lng)
    {
        throw new Falcon_Exception('Not implemented',
            Falcon_Exception::NOT_IMPLEMENTED);
    }

    /*
     * Prepares url for geocoding
     * @param {String} $address - Address
     * @return {String}
     */
    protected function formatUrl($address)
    {
        throw new Falcon_Exception('Not implemented',
            Falcon_Exception::NOT_IMPLEMENTED);
    }

    /*
     * Performs geocodings
     * @param {String} $address - Address
     * @return {Falcon_Message}
     */
    public function geocode($addr)
    {
        throw new Falcon_Exception('Not implemented',
            Falcon_Exception::NOT_IMPLEMENTED);
    }

    /*
     * Performs reverse geocoding
     * @param {String} $lat - Latitude
     * @param {String} $lng - Longitude
     * @return {Falcon_Message}
     */
    public function revGeocode($lat, $lng)
    {
        throw new Falcon_Exception('Not implemented',
            Falcon_Exception::NOT_IMPLEMENTED);
    }
}
