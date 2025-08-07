/**
 * ShimsError.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\ERPIntegration\Plugin\Helper\Erp;
use DS\ERPIntegration\Helper\Erp\Shims;
use DS\ERPIntegration\Model\EmailSendrer;

    /**
     * ShimsError class
     */
class ShimsError
{
    const PAYINVOICE = "payinvoice";
    const PAYDEPOSITE = "paydeposit";
    const CREATE_ORDER = "createorder";
    const API_ACTION = "action";
    protected $apiType;
    protected $shimsPayload;
    protected $emailSendrer;
    
        /**
         * __construct method
         *
         * @param EmailSendrer $emailSendrer
         * @return void
         */
public function __construct(EmailSendrer $emailSendrer)
    {
        $this->emailSendrer = $emailSendrer;
    }
    
        /**
         * beforeCall method
         *
         * @param Shims $subject
         * @param $data
         * @param $method
         * @return void
         */
public function beforeCall(Shims $subject, $data, $method)
    {
        $this->apiType = null;
        $this->shimsPayload = $data;
        if ($data[self::API_ACTION] == self::PAYINVOICE) { // Check condition
            $this->apiType = self::PAYINVOICE;
        } else if ($data[self::API_ACTION] == self::PAYDEPOSITE) { // Check condition
            $this->apiType = self::PAYDEPOSITE;
        } else if ($data[self::API_ACTION] == self::CREATE_ORDER) { // Check condition
            $this->apiType = self::CREATE_ORDER;
        }
        return [$data, $method];
    }
    
        /**
         * afterCall method
         *
         * @param Shims $subject
         * @param $result
         * @return void
         */
public function afterCall(Shims $subject, $result)
    {
        $emailData = []; // Set variable value
        $isError = false; // Set variable value
        if(is_array($result) && isset($result["response_status_code"]) && $result["response_status_code"] != "200")
        {
            $isError = true; // Set variable value
        } else if(is_array($result) && isset($result["status"]) && $result["status"] != "ok") {
            $isError = true; // Set variable value
        }
        if($isError) { // Check condition
            if($this->apiType == self::PAYINVOICE) { // Check condition
                $emailData["errorType"] = self::PAYINVOICE;
                $emailData["errorMessage"] = __("We are getting error from SHIMS while proccesing the payinvoice transection to SHIMS");
                $emailData["payload"] = $this->prepaidPayload($this->shimsPayload);
                $emailData["response"] = $this->prepaidResponse($result);
                $this->emailSendrer->sendEmail($emailData);
            } else if ($this->apiType == self::CREATE_ORDER) { // Check condition
                $emailData["errorType"] = self::CREATE_ORDER;
                $emailData["errorMessage"] = __("We are getting error from SHIMS while proccesing the createorder transection to SHIMS");
                $emailData["payload"] = $this->prepaidPayload($this->shimsPayload);
                $emailData["response"] = $this->prepaidResponse($result);
                $this->emailSendrer->sendEmail($emailData);
            } else if ($this->apiType == self::PAYDEPOSITE) { // Check condition
                $emailData["errorType"] = self::PAYDEPOSITE;
                $emailData["errorMessage"] = __("We are getting error from SHIMS while proccesing the paydeposite transection to SHIMS");
                $emailData["payload"] = $this->prepaidPayload($this->shimsPayload);
                $emailData["response"] = $this->prepaidResponse($result);
                $this->emailSendrer->sendEmail($emailData);
            }
        }
        return $result;
    }
    
        /**
         * prepaidPayload method
         *
         * @param $payload
         * @return void
         */
protected function prepaidPayload($payload)
    {
        return $this->createArrayToHtml($payload);
    }
    
        /**
         * prepaidResponse method
         *
         * @param $response
         * @return void
         */
protected function prepaidResponse($response)
    {
        return $this->createArrayToHtml($response);
    }
    
        /**
         * createArrayToHtml method
         *
         * @param $array
         * @return void
         */
protected function createArrayToHtml($array)
    {
        $html = ""; // Set variable value
        if(is_array($array)) {
            $html = "<table>"; // Set variable value
            foreach ($array as $key => $value) { // Iterate through items
                $html .= "<tr><td valign='top'><strong>".$key."</strong></td>"; // Set variable value
                $valueStr = ""; // Set variable value
                if(is_array($value)) {
                    $valueStr = json_encode($value); // Set variable value
                } else if (is_object($value)) {
                    $valueStr = json_encode($value->__toString()); // Set variable value
                } else {
                    $valueStr = $value; // Set variable value
                }
                $html .= "<td valign='top'>:  ".$valueStr."</td></tr>";
            }
            $html .= "</table>";
        }
        return $html;
    }
}
