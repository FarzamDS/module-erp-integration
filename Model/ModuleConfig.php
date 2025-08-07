/**
 * ModuleConfig.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\ERPIntegration\Model;
use Magento\Checkout\Model\ConfigProviderInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\StoreManagerInterface;

    /**
     * ModuleConfig class
     */
class ModuleConfig
{
    const XML_IS_MODULE_ENABLE = "erpconnector/shimserror/enable";
    const XML_EMAIL_SENDRER = "erpconnector/shimserror/sender";
    const XML_ADMIN_EMAIL_CC = "erpconnector/shimserror/add_cc";
    const XML_PATH_EMAIL_TEMPLATE = "erpconnector/shimserror/email_template";
    const XML_IS_ENABLE_INVOICE = "erpconnector/shimserror/enable_payinvoice";
    const XML_IS_ENABLE_DEPOSITE = "erpconnector/shimserror/enable_paydeposite";
    const XML_IS_ENABLE_CREATE_ORDER = "erpconnector/shimserror/enable_createorder";
    protected $scopeConfig;
    protected $storeManager;
    
        /**
         * __construct method
         *
         * @param ScopeConfigInterface $scopeConfig
         * @param StoreManagerInterface $storeManager
         * @return void
         */
public function __construct(
        ScopeConfigInterface $scopeConfig,
        StoreManagerInterface $storeManager
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->storeManager = $storeManager;
    }
    
        /**
         * getConfigValue method
         *
         * @param $field
         * @return void
         */
public function getConfigValue($field)
    {
        return $this->scopeConfig->getValue(
            $field,
            ScopeInterface::SCOPE_STORE
        );
    }
    
        /**
         * isEnable method
         * @return void
         */
public function isEnable()
    {
        return $this->getConfigValue(self::XML_IS_MODULE_ENABLE);
    }
    
        /**
         * getEmailSendrer method
         * @return void
         */
public function getEmailSendrer()
    {
        return $this->getConfigValue(self::XML_EMAIL_SENDRER);
    }
    
        /**
         * getAdminEmails method
         * @return void
         */
public function getAdminEmails()
    {
        return $this->getConfigValue(self::XML_ADMIN_EMAIL_CC);
    }
    
        /**
         * getEmailTemplate method
         * @return void
         */
public function getEmailTemplate()
    {
        return $this->getConfigValue(self::XML_PATH_EMAIL_TEMPLATE);
    }
    
        /**
         * isEnableInvoiceErrorLog method
         * @return void
         */
public function isEnableInvoiceErrorLog()
    {
        return $this->getConfigValue(self::XML_IS_ENABLE_INVOICE);
    }
    
        /**
         * isEnableOrderCreateErrorLog method
         * @return void
         */
public function isEnableOrderCreateErrorLog()
    {
        return $this->getConfigValue(self::XML_IS_ENABLE_CREATE_ORDER);
    }
    
        /**
         * isEnableDepositeErrorLog method
         * @return void
         */
public function isEnableDepositeErrorLog()
    {
        return $this->getConfigValue(self::XML_IS_ENABLE_DEPOSITE);
    }
