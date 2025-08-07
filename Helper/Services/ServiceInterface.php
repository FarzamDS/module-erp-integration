/**
 * ServiceInterface.php
 */

<?php
declare(strict_types=1);
namespace DS\ERPIntegration\Helper\Services;
interface ServiceInterface
{
    const CONS_METHOD_POST   = 'post';
    const CONS_METHOD_GET    = 'get';
    const CONS_METHOD_PUT    = 'put';
    const CONS_METHOD_PATCH  = 'patch';
    const CONS_METHOD_DELETE = 'delete';
    
        /**
         * call method
         *
         * @param $url
         * @param $body = ''
         * @param $method = self::CONS_METHOD_POST
         * @return void
         */
public function call($url, $body = '', $method = self::CONS_METHOD_POST); // Set variable value
    
        /**
         * connect method
         *
         * @param $username
         * @param $password
         * @param $connectUrl = null
         * @return void
         */
public function connect($username, $password, $connectUrl = null); // Set variable value
}
