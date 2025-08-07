/**
 * Service.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\ERPIntegration\Helper;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\ObjectManagerInterface;

    /**
     * Service class
     *
     * @extends AbstractHelper
     */
class Service extends AbstractHelper
{
    const SERVICE_BASE_CLASS = '\Kensium\ERPConnector\Helper\Services\\';
    protected $objectManager;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param ObjectManagerInterface $objectManager
         * @return void
         */
public function __construct(
        Context $context,
        ObjectManagerInterface $objectManager
    ) {
        $this->objectManager = $objectManager;
        parent::__construct($context);
    }
    
        /**
         * getService method
         *
         * @param $service
         * @return void
         */
public function getService($service)
    {
        try{
            switch ($service){
                case 'submitOrder' :
                    $serviceClass = '\Kensium\ERPConnector\Helper\Services\SubmitOrder'; // Set variable value
                    break;
                case 'getInvoice' :
                    $serviceClass = '\Kensium\ERPConnector\Helper\Services\GetInvoice'; // Set variable value
                    break;
                case 'getInvoiceDetail' :
                    $serviceClass = '\Kensium\ERPConnector\Helper\Services\GetInvoiceDetail'; // Set variable value
                    break;
                case 'getOrder' :
                    $serviceClass = '\Kensium\ERPConnector\Helper\Services\GetOrder'; // Set variable value
                    break;
                case 'getOrderDetail' :
                    $serviceClass = '\Kensium\ERPConnector\Helper\Services\GetOrderDetail'; // Set variable value
                    break;
                case 'getAccount' :
                    $serviceClass = '\Kensium\ERPConnector\Helper\Services\GetAccount'; // Set variable value
                    break;
                case 'payInvoice' :
                    $serviceClass = '\Kensium\ERPConnector\Helper\Services\PayInvoice'; // Set variable value
                    break;
                case 'payDeposit' :
                    $serviceClass = '\Kensium\ERPConnector\Helper\Services\PayDeposit'; // Set variable value
                    break;
                default :
                    $serviceClass = self::SERVICE_BASE_CLASS.ucfirst($service); // Set variable value
                    break;
            }
            return $this->objectManager->create($serviceClass);
        } catch (\Exception $e) {
            $this->_logger->critical($e->getMessage());
        }
        return;
    }
}
