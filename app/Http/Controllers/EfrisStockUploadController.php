<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\UrlGenerator;
use App\Models\LoginDetailsModels;
use Session;
use Carbon\Carbon;

class EfrisStockUploadController extends Controller
{
    public function stock_upload_ifris_details($id)
    {  
        $current = Carbon::now()->format('Y-m-d'); 
       

            $warehouse_stock =DB::table('tbl_warehouse_stock')
		 
			->leftJoin('tbl_warehouse', 'tbl_warehouse_stock.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_type', 'tbl_warehouse_stock.material_type', '=', 'tbl_type.id')
			->leftJoin('tbl_material_category', 'tbl_warehouse_stock.material_category_id', '=', 'tbl_material_category.id')
			
			->leftJoin('tbl_material_master', 'tbl_warehouse_stock.material_id', '=', 'tbl_material_master.id')
			 
			->leftJoin('tbl_unit_of_measurement', 'tbl_warehouse_stock.uom_id', '=', 'tbl_unit_of_measurement.id')
				 
			->select(DB::raw('sum(tbl_warehouse_stock.qty) as total_qty'),DB::raw('sum(tbl_warehouse_stock.return_stock) as return_stock'),'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_type.type_code','tbl_type.type','tbl_material_category.category_code','tbl_material_category.category_code','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.uom_code','tbl_unit_of_measurement.uom_name','tbl_material_master.unit_price')
			 
			->groupBy('tbl_warehouse_stock.warehouse_id','tbl_warehouse_stock.material_type','tbl_warehouse_stock.material_category_id','tbl_warehouse_stock.material_id','tbl_warehouse_stock.uom_id')
			
			->where('tbl_warehouse_stock.warehouse_id','=',2)
			->where('tbl_warehouse_stock.material_type','=',3) 
			->get()->all();	
			//dd($warehouse_stock);
            foreach($warehouse_stock as $key=> $value){
            
                $itemdetails[] = array( "commodityGoodsId" => "","goodsCode" => "$value->material_code","measureUnit" => "PP","quantity" => "$value->total_qty","unitPrice" => "$value->unit_price","remarks" => "remark","fuelTankId" => "","lossQuantity" => "10","originalQuantity" => "110");
                }  
              //  dd($itemdetails);
                $count = count($itemdetails);  
        $operationType = 101; 
        $goodsUpload = array("goodsStockIn" => array("operationType" => "101","supplierTin" => "","supplierName" => "demo","adjustType" => "","remarks" => "DEMO","stockInDate" => "$current","stockInType" => "104","productionBatchNo" => "","productionDate" => "","branchId" => "","invoiceNo" => "","isCheckBatchNo" => "0","rollBackIfError" => "0","goodsTypeCode" => "101"),"goodsStockInItem" => $itemdetails ); 
         //dd($goodsUpload);
        $resp_content = $this->make_post("T131", $goodsUpload);		 
        dd($resp_content);
    
    }

    public function make_post($interfaceCode, $content)
    {  
         $deviceNo = "1015520022_01";
         $data =  $this->fetchData();
         $aesKey =  $this->getAESKey();

         $json_content = json_encode($content); //request to get
         // dd( $json_content);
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
       // dd($pkpath);
        $cert_store = file_get_contents($pkpath);
        $isRead = openssl_pkcs12_read($cert_store, $cert_info, "1234");
        return $cert_info['pkey'];
    }
     

//-------------------------------------
}