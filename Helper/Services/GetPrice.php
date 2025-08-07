/**
 * GetPrice.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\ERPIntegration\Helper\Services;
use DS\ERPIntegration\Helper\Erp;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Store\Model\ScopeInterface;

    /**
     * GetPrice class
     *
     * @extends AbstractHelper
     */
class GetPrice extends AbstractHelper
{
    const ERP_PRICE_INVENTORY_ACTION = 'getpriceandstock';
    const XML_DEBUG_MODE = 'erpconnector/configerp/enablelog';
    const XML_DEMO_RESPONSE = 'erpconnector/configerp/demopriceresponse';
    private $erpObject;
    private $priceData = []; // Set variable value
    private $json;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param Erp $erpObject
         * @param Json $json
         * @return void
         */
public function __construct(
        Context $context,
        Erp $erpObject,
        Json $json
    ) {
        $this->erpObject = $erpObject->getErp();
        $this->json = $json;
        parent::__construct($context);
    }
    
        /**
         * call method
         *
         * @param $data
         * @return void
         */
public function call($data)
    {
        $price = []; // Set variable value
        $data['action'] = self::ERP_PRICE_INVENTORY_ACTION;
        $formattedData = $this->formatData($data); // Set variable value
        $debug_mode = $this->scopeConfig->getValue(self::XML_DEBUG_MODE,ScopeInterface::SCOPE_STORE); // Set variable value
        $jsonResponse = $this->scopeConfig->getValue(self::XML_DEMO_RESPONSE,ScopeInterface::SCOPE_STORE); // Set variable value
        $this->addLog("
        $this->addLog("Action");
        $this->addLog(print_r($formattedData, true));
        if ($debug_mode) { // Check condition
            $response = $this->json->unserialize($jsonResponse); // Set variable value
        } else {
            $response = $this->erpObject->call($formattedData, ServiceInterface::CONS_METHOD_POST); // Set variable value
        }
        if (isset($response['prices'])) {
            $price = $response['prices']; // Set variable value
        }
        $returnData = $this->formatPriceData($price); // Set variable value
        $returnData['is_successful'] =  $response['is_successful'];
        $this->addLog("
        $this->addLog(print_r($returnData, true));
        return $returnData;
    }
    
        /**
         * formatData method
         *
         * @param $data
         * @return void
         */
public function formatData($data)
    {
        return $data;
    }
    
        /**
         * formatPriceData method
         *
         * @param $price
         * @return void
         */
public function formatPriceData($price)
    {
        if(!empty($price)) {
            foreach ($price as $skuPrice) { // Iterate through items
                if(!empty($skuPrice['sku'])){
                    $this->priceData[$skuPrice['sku']] = $skuPrice;
                }
            }
        }
        return $this->priceData;
    }
    
        /**
         * addLog method
         *
         * @param $msg
         * @return void
         */
public function addLog($msg){
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/GetPrice.log'); // Set variable value
        $logger = new \Zend_Log(); // Set variable value
        $logger->addWriter($writer);
        $logger->info($msg);
    }
}
