<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EfrisController extends Controller
{
   /*  <?php
    class Efris{ */
        var $private_key ='';
        var $public_key ='';
        var $tin ="1000032087";
        var $TAXpAYERid ="1000032087";
        var $DeviceNo ="1000032087_01";

      /*   public function __construct(){
            $this->private_key = file_get_contents["keys/private_key.txt"];
            $this->public_key = file_get_contents["keys/public_key.txt"];
        } */

        public function t104(){

            $param['interfaceCode'] = "T104";
            $response               = $this->send_request($param);
            $return                 = array();

            if(isset($response['status']) && $response['status'] == true){
                if(isset($response['data']['passwordDes'])){
                    $content = base64_encode($this->encrypt("encrypted Content"));
                    $return['status']  = true;
                    $return['message'] = "AES key generated successfully";
                    $return['data']    = array(
                        'aes_key'    => $this->decrypt($response['data']['passwordDes']),
                        'content'    => $content,
                        'signature'  => $this->sign_it($content)
                    );
                }else{
                    $return['status']  = false;
                    $return['message'] = "passwordDes not found from response";
                }
            }else{
                $return = $response;
            }
            echo json_encode($return);die;
         } 

        private function send_request($param = array()){
           // date_default_timezone_set("Africa/Eampaia");
            
            $api_url       = 'https://efristest.ura.go.ug/efrisws/ws/taapp/getInformation';
            $fields_string = $this->prepare_data($param);

            $ch    = curl_init();
            curl_setotp($ch, CURLOTP_URL,   $api_url);
            curl_setotp($ch, CURLOTP_POST,  true);
            curl_setotp($ch, CURLOTP_POSTFIELDS,   $fields_string);
            curl_setotp($ch, CURLOTP_RETURNTRANSFER,    true);
            curl_setotp($ch, CURLINFO_HEADER_OUT,  true);
            curl_setotp($ch, CURLOTP_HTTPHEADER,  array(
                                                    'Content-Type: application/$json; charset-utf-8',
                                                    'Connection: Keep-Alive',
                                                    'Accept: application/json'
                                                ));
            $response      = curl_exec($ch);
            $send_request  = curl_getinfo($ch);
            $error         = curl_error($ch);
            $return        = array();
            curl_close($ch);

            if($error != ''){
                $return['status']  = false;
                $return['message'] = $error;
            }else{
                $return = $this->process_output($response);
            }
            return $return;
        }
        private function prepare_data($param = array()){
            $fields_string = array(
                        'data'              =>array(
                        'dataDescription'   => array(
                        'codeType'          => '0',
                        'encryptCode'       => '1',
                        'zipCode'           => '0'
                    )
                    ),
                    'globalInfo'   => array(
                        "appId"          => "AP04",
                        "version"        => "1.1.20191201",
                        "dataExchangeId" => "9230469223014123",
                        "interfaceCode"  => $param['interfaceCode'],
                        "requestCode"    => "TP",
                        "requestTime"    => date('y-m-d H:i:s'),
                        "responseCode"   => "TA",
                        "userName"       => "admin",
                        "deviceMAC"      => "FFFFFFFFFFFF",
                        "deviceNo"       => $this->DeviceNo,
                        "tin"            => $this->tin,
                        "brn"            => "",
                        "taxpayerID"     => $this->TaxpayerID,
                        "longitude"      => "116.397125",
                        "latitude"       => "39.916527",
                    ),
                    'return$tateInfo'   => array(
                        "returnCode"    => "",
                        "returnMessage" => ""
                    )
            );
       /*  } */
        return json_encode($fields_string);
    }

  /*   private function process_output($response = ""){
        $return = array();
        $result = json_decode($response);

        if(isset($result->returnStateInfo) && ($result->returnStateInfo->returnCode != 00)){
            $return['status']     => false;
            $return['error_code'] => $result->returnStateInfo->returnCode;
            $return['message']    => $result->returnstateInfo->returnMessage;
        }else{
            if(isset($result->data->content)){
                $temp_response = base64_decode($result->data->content);
                $json_response = ($temp_response != '')  ? json_decode($temp_response, true) : array();
                if(! empty($json_response)){
                    $return['status']   = true;
                    $return['data']     = $result->data;
                }
            }
            return $return;
        } */
        private function decrypt($encrypted_msg){   
            if(openssl_private_decrypt(base64_decode($encrypted_msg), $decrypted, $this->private_key))
                $data = $decrypted;
            else
                $data = '';

            return $data;
        }
        private function encrypt($value){
            $data   = str_split($value, 214);
            $result = '';
            foreach($data as $d){
                if(openssl_public_encrypt($d, $encrypted, $this->public_key, OPENSSL_PKCSI_OAEF_PADDING)){
                    $result .= $encrypted;
                }
            }
            return $result;
        }
        private function sign_it($data){
            openssl_sign($data, $signature, $this->private_key, OPENSSL_ALGO_SHAI);
        }
    }
/* ?> */
 
