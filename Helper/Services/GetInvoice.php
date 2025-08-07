/**
 * GetInvoice.php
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
     * GetInvoice class
     *
     * @extends AbstractHelper
     */
class GetInvoice extends AbstractHelper
{
    const ERP_CUSTOMER_INVOICE_ACTION = 'getinvoices';
    const XML_PATH_INVOICE_ENABLED = 'invoice/invoice_general_settings/enabled';
    const XML_PATH_INVOICE_PAGINATION = 'invoice/invoice_general_settings/pagination';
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
        $data['action'] = self::ERP_CUSTOMER_INVOICE_ACTION;
        $formatData = $this->formatData($data); // Set variable value
        $response = $this->erpObject->call($formatData, ServiceInterface::CONS_METHOD_POST); // Set variable value
        return $response;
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
