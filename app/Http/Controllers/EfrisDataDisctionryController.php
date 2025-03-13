<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\UrlGenerator;
use App\Models\LoginDetailsModels;
use Session;
use Carbon\Carbon;

class EfrisDataDisctionryController extends Controller
{
   /*  <?php 
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    
        require_once('../includes/config.inc.php');
         */
    
    
     function make_post_zipped($interfaceCode, $content)
        {
    
            $data = $this->fetchData();
            $aesKey = $this->getAESKey();
            $deviceNo = "1015520022_01";
    
            $json_content = json_encode($content);
    
            $isAESEncrypted = openssl_encrypt($json_content, "aes-128-ecb", $aesKey);
            // var_dump("Encrypted Data", $isAESEncrypted); // var_dump
    
            if ($isAESEncrypted) {
                $data['globalInfo']['interfaceCode'] = $interfaceCode;
                $data['globalInfo']['deviceNo'] = $deviceNo;
                $data['data']['content'] = $isAESEncrypted;
                $data['data']['dataDescription']['codeType'] = "1";
                $data['data']['dataDescription']['encryptCode'] = "2";
    
                $privKey = $this->getPrivKey();
                $isSigned = openssl_sign($isAESEncrypted, $signature, $privKey, OPENSSL_ALGO_SHA1);
                if ($isSigned) {
                    $b4signature = base64_encode($signature);
                    // var_dump($b64signature); // var_dump
                    $data['data']['signature'] = $b4signature;
                }
            }
    
            $jsonresp = $this->postReq($data);
            $resp = json_decode($jsonresp);
            $return_status = $resp->{'returnStateInfo'};
            $data = $resp->{'data'};
            $b64enc_content = $data->{'content'};
            if ($return_status->{'returnCode'} == '00' & $b64enc_content != "") {
                //unzip content
                $unzipped = base64_encode(gzdecode(base64_decode($b64enc_content)));
     
                // decrypt content
                $content = openssl_decrypt($unzipped, "aes-128-ecb", $aesKey);
              
                return $content;
            }
            $content = openssl_decrypt($b64enc_content, "aes-128-ecb", $aesKey);
    //        print_r("Content: ".$content);
            //Log::emergency("Content: ".$content);
            return $return_status->{'returnMessage'};
        }
    
        function getAESKey()
        {
            // GET AES KEY
            $data = $this->fetchData();
            $deviceNo = "1015520022_01";
            $tin = "1015520022";
            $brn = "";
            $dataExchangeId = $this->guidv4();
    
            $data['globalInfo']['interfaceCode'] = "T104";
            $data['globalInfo']['dataExchangeId'] = $dataExchangeId;
            $data['globalInfo']['deviceNo'] = $deviceNo;
            $data['globalInfo']['tin'] = $tin;
            $data['globalInfo']['brn'] = $brn;
            $resp = $this->postReq($data);
            $jsonresp = json_decode($resp);
            $b64content = $jsonresp->{'data'}->{'content'};
            $content = json_decode(base64_decode($b64content, true));
            
            $b64passowrdDes = $content->{'passowrdDes'};
            $passowrdDes = base64_decode($b64passowrdDes);
    
            // read private key
            $privKey = $this->getPrivKey();
            $isDecrypted = openssl_private_decrypt($passowrdDes, $aesKey, $privKey, OPENSSL_PKCS1_PADDING);
            return base64_decode($aesKey);
        }
    
        
        private function getPrivKey() 
        { 
            // read private key
            $pkpath= url('')."/../public/ppk_key/ssevdprivkey.p12";
            $cert_store = file_get_contents($pkpath);
            $isRead = openssl_pkcs12_read($cert_store, $cert_info, "1234");
            return $cert_info['pkey'];
        }  
       
        function fetchData()
        {
            date_default_timezone_set("Africa/Nairobi");
    
            return array("data" => array("content" => "", "signature" => "", "dataDescription" => array("codeType" => "0", "encryptCode" => "1", "zipCode" => "0")), "globalInfo" => array("appId" => "AP04", "version" => "1.1.20191201", "dataExchangeId" => "9230489223014123", "interfaceCode" => "T101", "requestTime" => date("Y-m-d H:i:s"), "requestCode" => "TP", "responseCode" => "TA", "userName" => "admin", "deviceMAC" => "FFFFFFFFFFFF", "deviceNo" => "", "tin" => "1015520022", "brn" => "", "taxpayerID" => "1", "longitude" => "116.397128", "latitude" => "39.916527", "extendField" => array("responseDateFormat" => "dd/MM/yyyy", "responseTimeFormat" => "dd/MM/yyyy HH:mm:ss")), "returnStateInfo" => array("returnCode" => "", "returnMessage" => ""));
    
        }
    
        function postReq($data)
        {
            
            $url = 'https://efristest.ura.go.ug/efrisws/ws/taapp/getInformation';
                
            $curl = curl_init($url);
            
            curl_setopt_array($curl, array(CURLOPT_URL => $url, CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => '', CURLOPT_MAXREDIRS => 10, CURLOPT_TIMEOUT => 0, CURLOPT_SSL_VERIFYHOST => 0, CURLOPT_SSL_VERIFYPEER => 0, CURLOPT_FOLLOWLOCATION => true, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, CURLOPT_CUSTOMREQUEST => 'POST', CURLOPT_POSTFIELDS => json_encode($data), CURLOPT_HTTPHEADER => array('Content-Type: application/json'),));
    
            $rst = curl_exec($curl);
            curl_close($curl);
    
            return $rst;
        }
    
        function guidv4($data = null)
        {
            // Generate 16 bytes (128 bits) of random data or use the data passed into the function.
            $data = $data ?? random_bytes(16);
            assert(strlen($data) == 16);
    
            // Set version to 0100
            $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
            // Set bits 6-7 to 10
            $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
    
            // Output the 36 character UUID.
            return vsprintf('%s%s-%s-%s-%s-%s%s', str_split(bin2hex($data), 4));
        }
        public function datadisctionry(){
    
            $resp_content =  $this->make_post_zipped("T115",null);
            //print_r("T115: ".$resp_content);
           // dd($resp_content);
    
            $data = json_decode($resp_content, TRUE);
        
              $ura_dictionary = array( 
                0 => array("name" => "UG-Uganda", "value" => "UG" ,"array_name" => "countryCode"),
                1 => array("name" => "UGX", "value" => "101" ,"array_name" => "currencyType"),
                2 => array("name" => "UG-Uganda", "value" => "UG" ,"array_name" => "format"),
                3 => array("name" => "Shopping/Gift Voucher", "value" => "111" ,"array_name" => "payWay"),
                4 => array("name" => "RTGS", "value" => "109" ,"array_name" => "payWay"),
                5 => array("name" => "POS", "value" => "108" ,"array_name" => "payWay"),
                6 => array("name" => "EFT", "value" => "107" ,"array_name" => "payWay"),
                7 => array("name" => "Swift transfer", "value" => "110" ,"array_name" => "payWay"),
                8 => array("name" => "Visa/Master card", "value" => "106","array_name" => "payWay"),
                9 => array("name" => "Mobile money", "value" => "105" ,"array_name" => "payWay"),
                10 => array("name" => "Demand draft", "value" => "104" ,"array_name" => "payWay"),
                11 => array("name" => "Cheque", "value" => "103","array_name" => "payWay"),
                12 => array("name" => "Credit", "value" => "101","array_name" => "payWay"),
                13 => array("name" => "Cash", "value" => "102","array_name" => "payWay"),
                14 => array("name" => "PP-Piece","value"=>"PP","array_name" => "rateUnit"),
                15 => array("name" => "Box", "value" => "110" ,"array_name" => "rateUnit"),
                16 => array("name" => "DZN-Dozen", "value" => "DZN" ,"array_name" => "rateUnit"),
                17 => array("name" => "CT-Carton", "value" => "CT" ,"array_name" => "rateUnit"),
                18 => array("name" => "Supermarket Industry", "value" => "A" ,"array_name" => "sector"),
                19 => array("name" => "Banking Industry", "value" => "C" ,"array_name" => "sector"),
                20 => array("name" => "Financial industry", "value" => "C04" ,"array_name" => "sector"),
                21 => array("name" => "Insurance", "value" => "C0401" ,"array_name" => "sector"),
                22 => array("name" => "Stock market", "value" => "C0402" ,"array_name" => "sector"),
                23 => array("name" => "Fund", "value" => "C0403" ,"array_name" => "sector"),
                24 => array("name" => "Telecommunications Industry", "value" => "D" ,"array_name" => "sector"),
                25 => array("name" => "Agricultural Industry", "value" => "E" ,"array_name" => "sector"),
                26 => array("name" => "Cotton", "value" => "E01" ,"array_name" => "sector"),
                27 => array("name" => "Pig raising", "value" => "F01" ,"array_name" => "sector"),
                28 => array("name" => "Raising horse", "value" => "F02" ,"array_name" => "sector"),
                29 => array("name" => "Fishery", "value" => "G" ,"array_name" => "sector"),
                30 => array("name" => "Manufacturing", "value" => "H" ,"array_name" => "sector"),
                31 => array("name" => "Manufacturing", "value" => "H01" ,"array_name" => "sector"),
                32 => array("name" => "Manufacturing", "value" => "H01" ,"array_name" => "currencyType"),
               
            );
    
             $date = date('Y-m-d');
             foreach ($ura_dictionary as $key => $value) {
               
                                $data2=array(
                                'name' 	=> $value['name'],
                                
                                'value'           => $value['value'],
                                'array_name'   => $value['array_name'],
                                
                                );
                              //  dd($data2);
                                DB::table('tbl_efris_data_dictionary')->insert($data2);
                 }   
                      
               }
    
            //print_r($data['countryCode'][65]);
           /*  die(); */
                }
        