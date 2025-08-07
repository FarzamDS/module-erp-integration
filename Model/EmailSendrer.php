/**
 * EmailSendrer.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\ERPIntegration\Model;
use Magento\Framework\App\Area;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\Exception\MailException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\Translate\Inline\StateInterface;
use DS\ERPIntegration\Model\ModuleConfig;

    /**
     * EmailSendrer class
     */
class EmailSendrer
{
    private $inlineTranslation;
    private $transportBuilder;
    private $storeManager;
    protected $moduleConfig;
    
        /**
         * __construct method
         *
         * @param StoreManagerInterface $storeManager
         * @param TransportBuilder $transportBuilder
         * @param StateInterface $inlineTranslation
         * @param ModuleConfig $moduleConfig
         * @return void
         */
public function __construct(
        StoreManagerInterface $storeManager,
        TransportBuilder $transportBuilder,
        StateInterface $inlineTranslation,
        ModuleConfig $moduleConfig
    ) {
        $this->storeManager = $storeManager;
        $this->transportBuilder = $transportBuilder;
        $this->inlineTranslation = $inlineTranslation;
        $this->moduleConfig = $moduleConfig;
    }
    
        /**
         * sendEmail method
         *
         * @param $templateVars
         * @return void
         */
public function sendEmail($templateVars)
    {
        $template = $this->moduleConfig->getEmailTemplate(); // Set variable value
        $sender = $this->moduleConfig->getEmailSendrer(); // Set variable value
        $adminEmails = $this->moduleConfig->getAdminEmails(); // Set variable value
        $adminEmails = explode (",", $adminEmails); // Set variable value
        $this->inlineTranslation->suspend();
        $transport = $this->transportBuilder->setTemplateIdentifier($template)
            ->setTemplateOptions(['area' => Area::AREA_FRONTEND, 'store' => $this->getStoreId()])
            ->setTemplateVars($templateVars)
            ->setFromByScope($sender)
            ->addTo($adminEmails[0])
            ->addBcc($adminEmails)
            ->getTransport(); // Set variable value
        try {
            $transport->sendMessage();
        } catch(MailException $e) {
            throw new \Exception(__($e->getMessage()));
        } catch (\Exception $e) {
            throw new \Exception(__($e->getMessage()));
        }
        $this->inlineTranslation->resume();
    }
    
        /**
         * getStoreId method
         * @return void
         */
public function getStoreId()
    {
        return $this->storeManager->getStore()->getId();
    }
