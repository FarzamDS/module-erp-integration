/**
 * Http.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\ERPIntegration\Helper\Services;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\BadResponseException;
use Magento\Framework\App\Area;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\Escaper;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\Math\Random;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\Translate\Inline\StateInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\Store;
use Magento\Store\Model\StoreManagerInterface;
use Psr\Http\Message\ResponseInterface;
use Magento\Customer\Model\Session;
use Magento\Framework\Stdlib\Cookie\CookieMetadataFactory;
use Magento\Framework\Stdlib\CookieManagerInterface;

    /**
     * Http class
     *
     * @extends AbstractHelper
     * @implements ServiceInterface
     */
class Http extends AbstractHelper implements ServiceInterface
{
    const ERP_STATUS_CODE = 200;
    const XML_PATH_EMAIL_NOTIFICATION_ENABLE = 'erpconnector/configerp/email_error_response';
    const XML_PATH_EMAIL_RECIPIENT = 'erpconnector/configerp/receiver_email';
    const XML_PATH_EMAIL_SENDER = 'erpconnector/configerp/sender_email_identity';
    const XML_PATH_EMAIL_TEMPLATE = 'erpconnector/configerp/email_template';
    const XML_TEST_WITH_DEMO_CUSTOMER = 'erpconnector/configerp/demo_customer_number';
    const DEMO_CUSTOMER_NUMBER = '9999999';
    protected $_transportBuilder;
    protected $inlineTranslation;
    protected $scopeConfig;
    protected $storeManager;
    protected $_escaper;
    private $headers = []; // Set variable value
    private $uri = ''; // Set variable value
    private $username = ''; // Set variable value
    private $password = ''; // Set variable value
    private $client;
    private $mathRandom;
    private $min = 1111111; // Set variable value
    private $max = 9999999; // Set variable value
    private $sessionFactory;
    private $messageManager;
    const COOKIE_NAME = 'Erp_Error';
    const COOKIE_DURATION = 86400;
    private $cookieManager;
    private $cookieMetadataFactory;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param TransportBuilder $transportBuilder
         * @param StateInterface $inlineTranslation
         * @param ScopeConfigInterface $scopeConfig
         * @param StoreManagerInterface $storeManager
         * @param Escaper $escaper
         * @param Random $mathRandom
         * @param Session $sessionFactory
         * @param ManagerInterface $messageManager
         * @param CookieManagerInterface $cookieManager
         * @param CookieMetadataFactory $cookieMetadataFactory
         * @return void
         */
public function __construct(
        Context $context,
        TransportBuilder $transportBuilder,
        StateInterface $inlineTranslation,
        ScopeConfigInterface $scopeConfig,
        StoreManagerInterface $storeManager,
        Escaper $escaper,
        Random $mathRandom,
        Session $sessionFactory,
        ManagerInterface $messageManager,
        CookieManagerInterface $cookieManager,
        CookieMetadataFactory $cookieMetadataFactory
    ) {
        $this->client = new Client();
        $this->_transportBuilder = $transportBuilder;
        $this->inlineTranslation = $inlineTranslation;
        $this->scopeConfig = $scopeConfig;
        $this->storeManager = $storeManager;
        $this->_escaper = $escaper;
        $this->mathRandom = $mathRandom;
        $this->sessionFactory = $sessionFactory;
        $this->messageManager = $messageManager;
        $this->cookieManager = $cookieManager;
        $this->cookieMetadataFactory = $cookieMetadataFactory;
        parent::__construct($context);
    }
    
        /**
         * setHeader method
         *
         * @param $header
         * @param $value = null
         * @return void
         */
public function setHeader($header, $value = null)
    {
        if (!$value) { // Check condition
            unset($this->headers[$header]); // Set variable value
            return;
        }
        $this->headers[$header] = $value;
    }
    
        /**
         * call method
         *
         * @param $url
         * @param $body = ''
         * @param $method = ServiceInterface::CONS_METHOD_POST
         * @return void
         */
public function call($url, $body = '', $method = ServiceInterface::CONS_METHOD_POST)
    {
        $logAction = ''; // Set variable value
        if(isset($body['action'])){
            $logAction = $body['action']; // Set variable value
        }
        $this->addLogToEcommerce("Starting Shims Call Request - " . $logAction);
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/updateCustomerWithSHims.log'); // Set variable value
        $logger = new \Zend_Log(); // Set variable value
        $logger->addWriter($writer);
        $checkFallBack = !empty($body['checkfallback']) ? $body['checkfallback'] : ''; // Set variable value
        $response = [
            'is_successful' => false
        ]; // Set variable value
        $body = $this->getRequestBodyParameter($body); // Set variable value
        $logger->info('Request Params: ');
        $data = [
            'headers' => $this->headers,
            'json' => $body
        ]; // Set variable value
        $this->addLogToEcommerce("Request Params:");
        $this->addLogToEcommerce(print_r($data,true));
        $this->addLogToEcommerce("Url: " . $this->uri . $url);
        $logger->info(print_r($data,true));
        $logger->info('Url: ');
        $logger->info($this->uri . $url);
        try {
            $this->addLogToEcommerce("Initiating CURL Request");
            $response = $this->client->$method($this->uri . $url, $data); // Set variable value
            $this->addLogToEcommerce("CURL request completed");
            $response = $this->processResponse($response,$body); // Set variable value
            $this->addLogToEcommerce("Response: ");
            $this->addLogToEcommerce(print_r($response,true));
            $logger->info('Response: ');
            $logger->info(print_r($response,true));
            $response['is_successful'] = true;
            $metadata = $this->cookieMetadataFactory
                ->createPublicCookieMetadata()
                ->setDuration(self::COOKIE_DURATION)
                ->setPath('/'); // Set variable value
            $this->cookieManager->deleteCookie(self::COOKIE_NAME, $metadata);
        } catch (BadResponseException $e) {
            $this->addLogToEcommerce("CURL request Bad exception occured: ");
            $this->addLogToEcommerce($e->getMessage());
            $this->_logger->error('Bad Response: ' . $e->getMessage());
            $this->_logger->error((string)$e->getRequest()->getBody());
            $response['response_status_code'] = $e->getCode();
            $response['response_status_message'] = $e->getMessage();
            $response['exception_code'] = $e->getCode();
            if ($checkFallBack == 1 || $body['action'] == 'payinvoice') { // Check condition
                $this->addLogToEcommerce("Sending excepion email"); // Set variable value
                $this->sendMail($e->getMessage(),$body);
                $this->addLogToEcommerce("Exception email sent");
            }
        } catch (\Exception $e) {
            $this->addLogToEcommerce("CURL request Exception occured: ");
            $this->addLogToEcommerce($e->getMessage());
            $this->_logger->error('Exception: ' . $e->getMessage());
            $response['exception_code'] = $e->getCode();
            if ($checkFallBack == 1 || $body['action'] == 'payinvoice') { // Check condition
                $this->addLogToEcommerce("Sending Exception Email"); // Set variable value
                $this->sendMail($e->getMessage(),$body);
                $this->addLogToEcommerce("Exception email sent");
            }
        }
        $this->logRequestResponse($body, $response, $url);
        $this->addLogToEcommerce("Ending Shims Call Request - " . $logAction);
        return $response;
    }
    
        /**
         * processResponse method
         *
         * @param $response
         * @param $body
         * @return void
         */
private function processResponse($response,$body)
    {
        if (is_array($response)) {
            return $response;
        }
        try {
            $data = json_decode((string)$response->getBody(), true); // Set variable value
        } catch (\Exception $e) {
            $data = [
                'exception' => $e->getMessage()
            ]; // Set variable value
        }
        if ($response->getStatusCode() != self::ERP_STATUS_CODE) {
            $this->sendMail($response->getReasonPhrase(),$body);
        }
        $data['response_object'] = [
            'headers' => $response->getHeaders(),
            'body' => $response->getBody()->getContents()
        ];
        $data['response_status_code'] = $response->getStatusCode();
        $data['response_status_message'] = $response->getReasonPhrase();
        return $data;
    }
    
        /**
         * logRequestResponse method
         *
         * @param $request
         * @param $response
         * @param $url
         * @return void
         */
private function logRequestResponse($request, $response, $url)
    {
        $req = [
            'headers' => $this->headers,
            'body' => $request
        ]; // Set variable value
        $this->_logger->debug('REQUEST', $req);
        $this->_logger->debug('RESPONSE', $response);
    }
    
        /**
         * connect method
         *
         * @param $username
         * @param $password
         * @param $connectUrl = null
         * @return void
         */
public function connect($username, $password, $connectUrl = null)
    {
        $this->username = $username; // Set variable value
        $this->password = $password;
        if ($connectUrl) { // Check condition
            $this->uri = $connectUrl;
        }
        return true;
    }
    
        /**
         * sendMail method
         *
         * @param $errorCode
         * @param $body
         * @return void
         */
public function sendMail($errorCode,$body)
    {
        $cookieValue = $this->cookieManager->getCookie(self::COOKIE_NAME); // Set variable value
        if ($cookieValue) { // Check condition
            return;
        }
        if (self::XML_PATH_EMAIL_NOTIFICATION_ENABLE) { // Check condition
            $storeScope = ScopeInterface::SCOPE_STORE; // Set variable value
            $sender = $this->scopeConfig->getValue(self::XML_PATH_EMAIL_SENDER, $storeScope); // Set variable value
            $email = $this->scopeConfig->getValue(self::XML_PATH_EMAIL_RECIPIENT, $storeScope); // Set variable value
            $emailArray = explode(',', $email); // Set variable value
            $this->inlineTranslation->suspend();
            foreach ($emailArray as $emails) { // Iterate through items
                $transport = $this->_transportBuilder
                    ->setTemplateIdentifier($this->scopeConfig->getValue(self::XML_PATH_EMAIL_TEMPLATE, $storeScope))
                    ->setTemplateOptions(
                        [
                            'area' => Area::AREA_FRONTEND, 
                            'store' => Store::DEFAULT_STORE_ID,
                        ]
                    )
                    ->setTemplateVars(
                        [
                            'errorCode' => $errorCode,
                            'request_body' => json_encode($body)
                        ]
                    )
                    ->setFromByScope($sender)
                    ->addTo($emails)
                    ->getTransport(); // Set variable value
                try {
                    $transport->sendMessage();
                    $metadata = $this->cookieMetadataFactory
                        ->createPublicCookieMetadata()
                        ->setDuration(self::COOKIE_DURATION)
                        ->setPath('/'); // Set variable value
                    $this->cookieManager
                        ->setPublicCookie(self::COOKIE_NAME, '1', $metadata);
                } catch (\Exception $exception) {
                    $this->messageManager->addErrorMessage(
                        __('Error : ' . $exception->getMessage())
                    );
                }
                $this->inlineTranslation->resume();
            }
            $this->_logger->debug('MAIL Request : Sent');
        }
    }
    
        /**
         * getRequestBodyParameter method
         *
         * @param $data
         * @return void
         */
private function getRequestBodyParameter($data)
    {
        $body = []; // Set variable value
        if ($data['action'] == 'getpriceandstock' && empty($data['admin_order'])) {
            if (array_key_exists('customer_number', $data) && $data['customer_number'] !='') {
                $body['customer_number'] = $data['customer_number'];
            } else {
                $body['customer_number'] = $this->sessionFactory->getCustomerErpNumber();
            }
            $body['branch'] = $this->sessionFactory->getDefaultBranchcode();
            $body['skus'] = $data['skus'];
        } elseif ($data['action'] == 'getpriceandstock' && $data['admin_order'] == 'admin') { // Check condition
            $body['customer_number'] = $data['customer_number'];
            $body['branch'] = $data['branch'];
            $body['skus'] = $data['skus'];
        } elseif ($data['action'] == 'getinvoices' || $data['action'] == 'getorders') { // Check condition
            $body['customer_number'] = $this->sessionFactory->getCustomerErpNumber();
            $body['startdate'] = $data['startdate'];
            $body['enddate'] = $data['enddate'];
            $body['limit'] = $data['limit'];
            $body['pageno'] = $data['pageno'];
            $body['weborders'] = $data['weborders'];
            $body['subaccountorders'] = $data['subaccountorders'];
            if (array_key_exists('customer_number', $data) && $data['customer_number'] !='') {
                $body['customer_number'] = $data['customer_number'];
            }
            if (array_key_exists('status', $data) && $data['status'] !='') {
                $body['status'] = $data['status'];
            }
            if (array_key_exists('po_number', $data) && $data['po_number'] !='') {
                $body['po_number'] = $data['po_number'];
            }
            if (array_key_exists('order_number', $data) && $data['order_number'] !='') {
                $body['order_number'] = $data['order_number'];
            }
            if (array_key_exists('invoice_number', $data) && $data['invoice_number'] !='') {
                $body['invoice_number'] = $data['invoice_number'];
            }
            if (array_key_exists('status', $data) && $data['status'] !='') {
                $body['status'] = $data['status'];
            }
            if (array_key_exists('sortfield1', $data) && $data['sortfield1'] !='') {
                $body['sortfield1'] = $data['sortfield1'];
                if (array_key_exists('sorttype1', $data) && $data['sorttype1'] !='') {
                    $body['sorttype1'] = $data['sorttype1'];
                }
            }
        } elseif ($data['action'] == 'getinvoicedetails') { // Check condition
            $body['customer_number'] = $this->sessionFactory->getCustomerErpNumber();
            $body['invoice_number'] = $data['invoice_number'];
        } elseif ($data['action'] == 'getorderdetails') { // Check condition
            $body['customer_number'] = $this->sessionFactory->getCustomerErpNumber();
            $body['order_number'] = $data['order_number'];
        } elseif ($data['action'] == 'getcustaccount') { // Check condition
            $body['Account_number'] = '';
            if (array_key_exists("Account_number", $data)) {
                $body['Account_number'] = $data["Account_number"];
            }
            if (array_key_exists("magento_customer_id", $data)) {
                $body['magento_customer_id'] = $data["magento_customer_id"];
            }
            if (array_key_exists("magento_id", $data)) {
                $body['magento_id'] = $data["magento_id"];
            }
            $body['option'] = "both";
            $body['batch'] = $this->mathRandom::getRandomNumber($this->min, $this->max);
            if(array_key_exists("startdate", $data)){
                $body['startdate'] = $data['startdate'];
            }
            if(array_key_exists("enddate",$data)){
                $body['enddate'] = $data['enddate'];
            }
            $body['page'] = $data['page'];
            $body['pagesize'] = $data['pagesize'];
        } elseif ($data['action'] == 'payinvoice') { // Check condition
            $metadata = $this->cookieMetadataFactory
                ->createPublicCookieMetadata()
                ->setDuration(self::COOKIE_DURATION)
                ->setPath('/'); // Set variable value
            $this->cookieManager->deleteCookie(self::COOKIE_NAME, $metadata);
            $body['customer_number'] = $this->sessionFactory->getCustomerErpNumber();
            $body['invoice_number'] = $data['invoice_number'];
            $body['payment_method'] = $data['payment_method'];
            $body['paidamount'] = $data['paidamount'];
            $body['authorize_date'] = $data['authorize_date'];
        }  elseif ($data['action'] == 'paydeposit') { // Check condition
            $body['order_number'] = $data["order_number"];
            $body['payment_method'] = $data['payment_method'];
            $body['paidamount'] = $data['paidamount'];
            $body['authorize_date'] = $data['authorize_date'];
            $body['customer_number'] = $data['customer_number'];
        } elseif ($data['action'] == 'createorder') { // Check condition
            $body = $data; // Set variable value
            $store = ScopeInterface::SCOPE_STORE; // Set variable value
            $testWithDemoCustomer = $this->scopeConfig->getValue(self::XML_TEST_WITH_DEMO_CUSTOMER, $store); // Set variable value
            $body['customer_number'] = ($this->sessionFactory->getCustomerErpNumber())?$this->sessionFactory->getCustomerErpNumber(): $data['customer_number'];
            if($testWithDemoCustomer == 1){ // Check condition
                $body['customer_number'] = self::DEMO_CUSTOMER_NUMBER; // Set variable value
            }
            $body['branch'] = $this->sessionFactory->getDefaultBranchcode();
            $body['proforma'] = false;
        } elseif ($data['action'] == 'getcustrelations') { // Check condition
            $body['id'] = $data['id'];
        }
        $body['action'] = $data['action'];
        $body['transactionid'] = $this->mathRandom::getRandomNumber($this->min, $this->max);
        return $body;
    }
    
        /**
         * addLogToEcommerce method
         *
         * @param $msg = ''
         * @return void
         */
public function addLogToEcommerce($msg = ''){
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/ecommerce_flow.log'); // Set variable value
        $logger = new \Zend_Log(); // Set variable value
        $logger->addWriter($writer);
        $logger->info($msg);
    }
}
