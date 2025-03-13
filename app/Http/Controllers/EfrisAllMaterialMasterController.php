<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\UrlGenerator;
use App\Models\LoginDetailsModels;
use Session;
use Carbon\Carbon;

class EfrisAllMaterialMasterController extends Controller
{
    public function all_material_ifris_details()
        {   

            $get_data = DB::table('tbl_material_master') 
            ->select('tbl_material_master.*','tbl_material_master.id as material_id',
            'tbl_material_master.material_code',
            'tbl_material_master.material_name',
            'tbl_material_master.unit_price as unit_price',
            'tbl_material_master.uom_id',
            'tbl_material_master.status',
            'tbl_material_master.vat') 
            ->where('tbl_material_master.status','=', 'active')
            ->where('tbl_material_master.efris_posted', '0')
            ->groupBy('tbl_material_master.id')
            ->get()->first();

            $get_details = DB::table('tbl_material_uom') 
            ->leftJoin('tbl_material_master','tbl_material_uom.material_id','=','tbl_material_master.id')
            ->select('tbl_material_uom.*' )  
           // ->where('tbl_material_uom.material_id','=', $id) 
            ->get()->all();
          //  dd( $get_data); 
          $operationType=0;
        if($get_data->efris_posted=='0'){ 
           $operationType='101'; 
         }else{
           $operationType='102'; 
       }

       foreach($get_details as $key=> $value){ 
       // dd($value);
        $mult_price = 0;
        $mult_dzn_price =0;
        $mult_price = round(($get_details[0]->unit_price * $get_details[1]->packing_size),2) ; 
        $mult_dzn_price = round(($get_details[0]->unit_price * $get_details[2]->packing_size),2) ; 
        $goodsUpload = array(0 => array("operationType" => "$operationType", "goodsName" => $get_data->material_name, "goodsCode" =>  $get_data->material_code, "measureUnit" => "PP", "unitPrice" => $get_details[0]->unit_price , "currency" => "101", "commodityCategoryId" => "$get_data->commodity_goods_id", "haveExciseTax" => "102", "stockPrewarning" => "0", "havePieceUnit" => "101","pieceMeasureUnit" => "CT","pieceUnitPrice" => "$mult_price","packageScaledValue" => $get_details[1]->packing_size,"pieceScaledValue" => "1", "haveOtherUnit" => "101", "goodsOtherUnits" => array(array("otherScaled" => "12","otherUnit" => "DZN", "otherPrice" => "$mult_dzn_price", "packageScaled" => "1")))); 

       }
          /*   $get_data = DB::table('tbl_material_master') 
            ->select('tbl_material_master.*','tbl_material_master.id as material_id',
            'tbl_material_master.material_code',
            'tbl_material_master.material_name',
            'tbl_material_master.unit_price as unit_price',
            'tbl_material_master.uom_id',
            'tbl_material_master.status',
            'tbl_material_master.vat') 
            ->where('tbl_material_master.status','=', 'active')
           // ->where('tbl_material_master.id','=', $id)
            ->groupBy('tbl_material_master.id')
            ->get()->first();

            $get_details = DB::table('tbl_material_uom') 
            ->leftJoin('tbl_material_master','tbl_material_uom.material_id','=','tbl_material_master.id')
             ->select('tbl_material_uom.*' )  
             ->where('tbl_material_uom.material_id','=', $id) 
            ->get()->all();
             // dd($get_details); 

             $mult_price = 0;
             $mult_price = round(($get_details[1]->unit_price / $get_details[1]->packing_size),2) ; 
             $goodsUpload = array(0 => array("operationType" => "101", "goodsName" => $get_data->material_name, "goodsCode" =>  $get_data->material_code, "measureUnit" => "CT", "unitPrice" => $get_details[1]->unit_price , "currency" => "101", "commodityCategoryId" => "53131607", "haveExciseTax" => "102", "stockPrewarning" => "0", "havePieceUnit" => "101","pieceMeasureUnit" => "PP","pieceUnitPrice" => $mult_price,"packageScaledValue" => "1","pieceScaledValue" => $get_details[1]->packing_size,"goodsOtherUnits" => array( )));
             //array( "otherScaled"=> "1111","otherUnit" => $get_details[2]->uom,"otherPrice" => $get_details[2]->unit_price,"packageScaled"=> $get_details[2]->packing_size) */
               dd($goodsUpload);
 
             $result =  $this->make_post('T130', $goodsUpload);
            dd($result);
     
         /*    $goodsUpload = array(0 => array("operationType" => "101", "goodsName" => $get_data->material_name, "goodsCode" =>  $get_data->material_code, "measureUnit" => $get_details[1]->uom, "unitPrice" => $get_details[1]->unit_price , "currency" => "101", "commodityCategoryId" => "53131607", "haveExciseTax" => "102", "stockPrewarning" => "0", "havePieceUnit" => "101","packageScaledValue" => "1","pieceScaledValue" => $get_details[1]->packing_size,"pieceMeasureUnit" => $get_details[0]->uom,"pieceUnitPrice" => $get_details[0]->unit_price,"haveOtherUnit" => "101","goodsOtherUnits" => array( "otherScaled"=> "1","otherUnit" => $get_details[2]->uom,"otherPrice" => $get_details[2]->unit_price,"packageScaled"=> $get_details[2]->packing_size)));
               // dd($goodsUpload);
             $result =  $this->make_post('T130', $goodsUpload);
             dd($result); */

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
   // dd($resp);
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
    //  dd($resp);
    $jsonresp = json_decode($resp); 
    $b64content = $jsonresp->{'data'}->{'content'};
    $content = json_decode(base64_decode($b64content, true)); 
    $b64passowrdDes = $content->{'passowrdDes'};
    $passowrdDes = base64_decode($b64passowrdDes); 
    // read private key
    $privKey = $this->getPrivKey(); 
    $isDecrypted = openssl_private_decrypt($passowrdDes, $aesKey, $privKey, OPENSSL_PKCS1_PADDING); 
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
