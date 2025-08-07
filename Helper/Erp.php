/**
 * Erp.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\ERPIntegration\Helper;
use DS\ERPIntegration\Helper\Erp\Shims;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;

    /**
     * Erp class
     *
     * @extends AbstractHelper
     */
class Erp extends AbstractHelper
{
    const ACTIVE_ERP = 'Shims';
    protected $shimsErp;
    private $activeErp;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param Shims $shimsErp
         * @return void
         */
public function __construct(
        Context $context,
        Shims $shimsErp
    ) {
        $this->shimsErp = $shimsErp;
        parent::__construct($context);
    }
    
        /**
         * getErp method
         * @return void
         */
public function getErp()
    {
        $activeErp = self::ACTIVE_ERP; // Set variable value
        switch ($activeErp) {
            case self::ACTIVE_ERP :
                $this->activeErp = $this->shimsErp;
                break;
            default :
                $this->activeErp = $this->shimsErp;
                break;
        }
        return $this->activeErp;
    }
}
