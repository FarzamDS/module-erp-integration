/**
 * SubmitOrder.php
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

    /**
     * SubmitOrder class
     *
     * @extends AbstractHelper
     */
class SubmitOrder extends AbstractHelper
{
    const ERP_CUSTOMER_POST_ORDER_ACTION = 'createorder';
    private $erpObject;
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
        try {
            $data['action'] = self::ERP_CUSTOMER_POST_ORDER_ACTION;
            $formattedData = $this->formatData($data); // Set variable value
            $response = $this->erpObject->call($formattedData, ServiceInterface::CONS_METHOD_POST); // Set variable value
            return $response;
        } catch (\Exception $e) {
            return [];
        }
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
}
