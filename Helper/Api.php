/**
 * Api.php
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

    /**
     * Api class
     *
     * @extends AbstractHelper
     */
class Api extends AbstractHelper
{
    protected $service;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param Service $service
         * @return void
         */
public function __construct(
        Context $context,
        Service $service
    ) {
        $this->service = $service;
        parent::__construct($context);
    }
    
        /**
         * service method
         *
         * @param $service
         * @return void
         */
public function service($service){
        return $this->service->getService($service);
    }
}
