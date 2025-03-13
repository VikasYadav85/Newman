<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\CustomerModel;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use App\Models\OutletExpenseModel;
use App\Models\ExpenseTypeModel;
use App\Models\MaterialMasterModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OutletExpensesReportExport;
use PDF;
 
use Session;
use Carbon\Carbon;
class EfrisInvoiceListController extends Controller
 {
    
	public function list(Request $request)
	{	 
     
	        return view('Route_Transaction.efris_invoice_list');
		 
	}
	public function list_t107_ifris_details($fromdate,$todate)
	{  
	 // dd($fromdate,$todate);
	 $goodsUpload = array( "invoiceType"=> "1",  "startDate"=> "$fromdate",  "endDate"=> "$todate",  "pageNo"=> "1",  "pageSize"=> "90");
	 $results =  $this->make_post('T107', $goodsUpload);  
	   
	 $resp = json_decode($results); 
	  /*  dd($resp); */
	 $final_data = array();
	 $string =   $resp->{'records'};  
	 // dd($string);
	  foreach($string as $key=> $row) 
	  { 			
		 $get_incovice_code = DB::table('tbl_route_invoice_header')
		 ->leftJoin('tbl_customer', 'tbl_route_invoice_header.customer_name', '=', 'tbl_customer.id') 
		 ->select('tbl_route_invoice_header.invoice_number','tbl_customer.customer_name as c_name','tbl_customer.customer_code')->where('ura_invoiceNo', '=', $row->invoiceNo)->first(); 
	  
		 $final_data['invoice_number'][$key]  			= 	(isset($get_incovice_code->invoice_number) ? $get_incovice_code->invoice_number : '');
		// $final_data['customer_code'][$key]  			= 	$get_incovice_code->customer_code - $get_incovice_code->c_name;
		 $final_data['issuedDate'] [$key] 			= 	$row->issuedDate ;
		 
		 $final_data['invoiceNo'][$key]  			= 	$row->invoiceNo;
		 $final_data['id'] [$key]  		= 	$row->id;
		 $final_data['grossAmount'][$key]  				= 	$row->grossAmount ; 
	  }	
	  
   $html ="  
   <div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
	  <table class='table table-bordered' id='myTable' style='width:100%;'>
	   <thead> 
		 <tr> 
   <td style='min-width:150px; text-align:left; ' class='text-justify tfont-weight-bold  text-left'>System Invoice No.</td>
   <td style='min-width:150px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice Date</td> 
   <td style='min-width:150px; text-align:left;' class='text-justify tfont-weight-bold  text-left'> Outlet Name</td> 
   <td style='min-width:150px; text-align:left; ' class='text-justify tfont-weight-bold  text-left'>FDN Number</td> 
   <td style='min-width:100px !important; text-align:left;'  class='text-justify font-weight-bold  text-left'>Invoice Id</td> 
   <td style='min-width:70px !important; text-align:left;'  class='text-justify font-weight-bold  text-right'>Invoice Amount</td>
  
   
  </tr>
	   </thead>  
		<tbody>
		  ";
   $count=count($string);	
	
   if($count<1)
   {
    $html .= "<tr style='background-color: #fff;'><td id='no_data'   style='color:red;'>No Data Found </td></tr>";
   }
   else
	
	 { 
	   foreach($final_data['invoiceNo'] as $item_id => $expensdate) 
	   { 

		$get_customer = DB::table('tbl_route_invoice_header') 
        ->leftJoin('tbl_customer', 'tbl_route_invoice_header.customer_name', '=', 'tbl_customer.id')
		->select('tbl_route_invoice_header.*','tbl_customer.customer_name as c_name','tbl_customer.customer_code') 
		->where('tbl_route_invoice_header.invoice_number', $final_data['invoice_number'][$item_id])
        ->get()->first();
		$html .="<tr> 
		<td class='font-weight-bold  text-left'>".$final_data['invoice_number'][$item_id]."</td>
		<td class='font-weight-bold  text-left'>".$final_data['issuedDate'][$item_id]."</td>
		<td class='font-weight-bold  text-left'>".(isset($get_customer->customer_code) ? $get_customer->customer_code :'')." - ".(isset($get_customer->c_name) ? $get_customer->c_name : '')."</td>  

		  <td class='font-weight-bold  text-left'>".($expensdate)."</td>  
		<td class='font-weight-bold  text-left'>".$final_data['id'][$item_id]."</td> 
		<td class='font-weight-bold  text-right'>".number_format($final_data['grossAmount'][$item_id],2)."</td>  
		</tr>";   	   
	 }  
	  $html .=" 
		 </tfoot> 
		 </tbody>
		 </table>";
		 }  
		 $html .="</table> ";
		 $return['html'] = $html;
		 echo json_encode($return);die; 
	 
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
