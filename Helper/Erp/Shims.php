/**
 * Shims.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\ERPIntegration\Helper\Erp;
use DS\ERPIntegration\Helper\Services\Http;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\ScopeInterface;

    /**
     * Shims class
     *
     * @extends AbstractHelper
     */
class Shims extends AbstractHelper
{
    const ERP_SERVICE_MODE = 'production';
    const XML_PATH_ENABLED = 'erpconnector/configerp/enabledisable';
    const XML_PATH_ENVIRONMENT = 'erpconnector/configerp/environment';
    const XML_PATH_PROD_URL = 'erpconnector/configerp/productionurl';
    const XML_PATH_PROD_USERNAME = 'erpconnector/configerp/productionusername';
    const XML_PATH_PROD_PASSWORD = 'erpconnector/configerp/productionpassword';
    const XML_PATH_SANDBOX_URL = 'erpconnector/configerp/sandboxurl';
    const XML_PATH_SANDBOX_USERNAME = 'erpconnector/configerp/sandboxusername';
    const XML_PATH_SANDBOX_PASSWORD = 'erpconnector/configerp/sandboxpassword';
    const X_ZGATEWAY_KEY = 'X-ZGATEWAY-KEY';
    const X_ZGATEWAY_PASSWORD = 'X-API-KEY';
    private $configData = null; // Set variable value
    protected $http;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param Http $http
         * @return void
         */
public function __construct(
        Context $context,
        Http $http
    ) {
        parent::__construct($context);
        $this->http = $http;
    }
    
        /**
         * isEnabled method
         * @return void
         */
public function isEnabled()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * getProductionUserName method
         * @return void
         */
public function getProductionUserName()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_PROD_USERNAME,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * getProductionUserPassword method
         * @return void
         */
public function getProductionUserPassword()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_PROD_PASSWORD,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * getProductionUrl method
         * @return void
         */
public function getProductionUrl()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_PROD_URL,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * getSandboxUserName method
         * @return void
         */
public function getSandboxUserName()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_SANDBOX_USERNAME,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * getSandboxUserPassword method
         * @return void
         */
public function getSandboxUserPassword()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_SANDBOX_PASSWORD,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * getSandboxUrl method
         * @return void
         */
public function getSandboxUrl()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_SANDBOX_URL,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * getShimsEnvironment method
         * @return void
         */
public function getShimsEnvironment()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_ENVIRONMENT,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * getAuth method
         * @return void
         */
private function getAuth()
    {
        $environment = $this->getShimsEnvironment(); // Set variable value
        if ($environment == self::ERP_SERVICE_MODE) { // Check condition
            $url = $this->getProductionUrl(); // Set variable value
            $userName = $this->getProductionUserName(); // Set variable value
            $userPassword = $this->getProductionUserPassword(); // Set variable value
            $this->configData['auth'] = [$userName, $userPassword];
            $this->configData['base_url'] = $url;
        } else {
            $url = $this->getSandboxUrl(); // Set variable value
            $userName = $this->getSandboxUserName(); // Set variable value
            $userPassword = $this->getSandboxUserPassword(); // Set variable value
            $this->configData['auth'] = [$userName, $userPassword];
            $this->configData['base_url'] = $url;
        }
        $this->http->connect($userName, $userPassword, $url);
        $this->http->setHeader(self::X_ZGATEWAY_PASSWORD, $userPassword);
        return $this->configData;
    }
    
        /**
         * call method
         *
         * @param $data
         * @param $method
         * @return void
         */
public function call($data, $method)
    {
        $this->getAuth();
        $response = $this->http->call('', $data, $method); // Set variable value
        return $response;
    }
}
