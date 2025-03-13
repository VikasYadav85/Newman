<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\UrlGenerator;
use App\Models\LoginDetailsModels;
use Session;
use Carbon\Carbon;

class EfrisInvoiceController extends Controller
{
    
    
     public function route_invoice_ifris_details($id)
        {  
         $get_data = DB::table('tbl_route_invoice_header') 
        ->select('tbl_route_invoice_header.*') 
        ->where('tbl_route_invoice_header.is_counter','=', '0')
        ->where('tbl_route_invoice_header.id','=', $id)
        ->get()->first();
       
        $get_details = DB::table('tbl_route_invoice_details') 
        ->leftJoin('tbl_route_invoice_header', 'tbl_route_invoice_details.header_id', '=', 'tbl_route_invoice_header.id')
        ->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
        ->leftJoin('tbl_unit_of_measurement', 'tbl_route_invoice_details.uom_id', '=', 'tbl_unit_of_measurement.id')
        ->select('tbl_route_invoice_details.*','tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.unit_notation','tbl_route_invoice_header.id as route_invoice_header_id','tbl_route_invoice_header.invoice_number as invoice_number','tbl_material_master.commodity_goods_id')  
        ->where('tbl_route_invoice_details.header_id','=', $id)
        ->get()->all();
       //  dd($get_details); 

         foreach($get_details as $key=> $value){
                /* $final_vat = round($value->total - $value->total / 1.18 ,2) ; */
                $uom_ura = 0; 
                if($value->uom_id=='1'){
                    $uom_ura = 'CT' ;
                }
                if($value->uom_id=='2'){
                    $uom_ura = 'DZN' ;
                }
                if($value->uom_id=='3'){
                    $uom_ura = 'PP' ; 
                }
                
                
            $itemdetails[] = array(
             "item"=> "$value->material_name","itemCode"=> "$value->mat_code", "qty"=> "$value->quantity","unitOfMeasure"=> $uom_ura,"unitPrice"=> "$value->unite_price","total"=> "$value->total","taxRate"=> "0.18","tax"=> "$final_vat","orderNumber"=> "$key", "discountFlag"=> "2","deemedFlag"=> "2","exciseFlag"=> "2","goodsCategoryId"=> "$value->commodity_goods_id"); 
               
     } 
    
     $header_vat = round($get_data->total_invoice_value - $get_data->total_invoice_value / 1.18 ,2) ;
    
     $net_total = $get_data->total_invoice_value - $header_vat ;
     $taxDetails[] =  array("taxCategoryCode" => "01","netAmount"=> "$net_total","taxRate"=> "0.18", "taxAmount"=> "$header_vat","grossAmount"=> "$get_data->total_invoice_value");
                
     $count = count($itemdetails);
    
     $goodsUpload = array( "sellerDetails" => array("tin" => "1015520022","emailAddress" => "123456@163.com", "placeOfBusiness" => "beijin","referenceNo" => $get_data->invoice_number,"branchName" => "xyz"),
     "basicInformation" => array("deviceNo"=> "1015520022_01", "issuedDate"=> $get_data->invoice_date, "operator"=> "aisino","currency"=> "UGX","invoiceType"=> "1", "invoiceKind"=> "1","dataSource"=> "103", "invoiceIndustryCode" => "101"),
     "buyerDetails" => array("buyerMobilePhone"=> $get_data->customer_name,"buyerType" => "1", "buyerCitizenship" => "Ugandan", "buyerSector"=> "1"), "buyerExtend" => array("district" => $get_data->customer_name),
     "goodsDetails" => $itemdetails,
     "taxDetails" => $taxDetails,
     "summary"=> array( "netAmount"=> "$net_total", "taxAmount"=> "$header_vat","grossAmount"=> "$get_data->total_invoice_value","itemCount"=> "$count","modeCode"=> "0","remarks"=> "This is another remark test.","qrCode"=> ""),
     "payWay"=>array( 0 => array( "paymentMode"=> "101","paymentAmount"=> "$get_data->total_invoice_value","orderNumber"=> "a" )),
     "extend"=>array( "reason" => "testing data" ),"importServicesSeller"=> array( "importInvoiceDate"=> $get_data->invoice_date),
     "edcDetails"=> array( "tankNo"=> "1111","pumpNo"=> "2222","nozzleNo"=> "3333"),"airlineGoodsDetails" => array( 0 => array("item"=> $get_details[0]->material_name,"itemCode"=> "","qty"=> "2","unitOfMeasure"=> "103","unitPrice"=> "150.00", "total"=> "1", "orderNumber"=> "1")),"edcDetails"=> array( "tankNo"=> "1111","pumpNo"=> "2222","nozzleNo"=> "3333") );  
   
        $result =  $this->make_post('T109', $goodsUpload);  
      
                $resp = json_decode($result); 
                
                 if($resp && $resp->{'sellerDetails'}){
                 $string =  $resp->{'sellerDetails'}->{'referenceNo'} ; 
                 DB::table('tbl_route_invoice_header')
                 ->where('invoice_number', $resp->{'sellerDetails'}->{'referenceNo'})
                 ->update([
                     'ura_invoiceId' => $resp->{'basicInformation'}->{'invoiceId'} ,'ura_invoiceNo' => $resp->{'basicInformation'}->{'invoiceNo'} ,'ura_antifakeCode' => $resp->{'basicInformation'}->{'antifakeCode'} ,'ura_qrCode' => $resp->{'summary'}->{'qrCode'}
                     ]);
                    }else
                    {
                        dd($result);
                    } 
                    
    }

            public function make_post($interfaceCode, $content)
            {  
                $deviceNo = "1015520022_01";
                $data =  $this->fetchData();
                $aesKey =  $this->getAESKey();

                $json_content = json_encode($content); //request to get
                $isAESEncrypted = openssl_encrypt($json_content, "aes-128-ecb", $aesKey);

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
              //  dd($resp);
                $return_status = $resp->{'returnStateInfo'};
                $data = $resp->{'data'};
                $b64enc_content = $data->{'content'};
                if ($return_status->{'returnCode'} == '00' & $b64enc_content != "") {
                    // decrypt content
                    $content = openssl_decrypt($b64enc_content, "aes-128-ecb", $aesKey);
                    //Log::emergency($content);
                    return $content;
                }
                $content = openssl_decrypt($b64enc_content, "aes-128-ecb", $aesKey);
        
                return $return_status->{'returnMessage'};
        
            }
        
            private function fetchData()
            {
                date_default_timezone_set("Africa/Nairobi");

                return array("data" => array("content" => "", "signature" => "", "dataDescription" => array("codeType" => "0", "encryptCode" => "1", "zipCode" => "0")), "globalInfo" => array("appId" => "AP04", "version" => "1.1.20191201", "dataExchangeId" => "9230489223014123", "interfaceCode" => "T101", "requestTime" => date("Y-m-d H:i:s"), "requestCode" => "TP", "responseCode" => "TA", "userName" => "admin", "deviceMAC" => "FFFFFFFFFFFF", "deviceNo" => "", "tin" => "1015520022", "brn" => "", "taxpayerID" => "1", "longitude" => "116.397128", "latitude" => "39.916527", "extendField" => array("responseDateFormat" => "dd/MM/yyyy", "responseTimeFormat" => "dd/MM/yyyy HH:mm:ss")), "returnStateInfo" => array("returnCode" => "", "returnMessage" => ""));

            }

            private function getAESKey()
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
              //  dd($isDecrypted);
                return  base64_decode($aesKey);
                
            }

            private function guidv4($data = null)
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

            private function postReq($data)
            {
                
                $url = 'https://efristest.ura.go.ug/efrisws/ws/taapp/getInformation';
                    
                $curl = curl_init($url);
                
                curl_setopt_array($curl, array(CURLOPT_URL => $url, CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => '', CURLOPT_MAXREDIRS => 10, CURLOPT_TIMEOUT => 0, CURLOPT_SSL_VERIFYHOST => 0, CURLOPT_SSL_VERIFYPEER => 0, CURLOPT_FOLLOWLOCATION => true, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, CURLOPT_CUSTOMREQUEST => 'POST', CURLOPT_POSTFIELDS => json_encode($data), CURLOPT_HTTPHEADER => array('Content-Type: application/json'),));

                $rst = curl_exec($curl);
                curl_close($curl);

                return $rst;
            }

            private function fetchUrl()
            {
                return "https://efristest.ura.go.ug/efrisws/ws/taapp/getInformation";
            }

            private function getPrivKey()
            { 
                // read private key
                $pkpath= url('')."/../public/ppk_key/ssevdprivkey.p12";

                $cert_store = file_get_contents($pkpath);
                $isRead = openssl_pkcs12_read($cert_store, $cert_info, "1234");
                return $cert_info['pkey'];
            }
            
 
}
