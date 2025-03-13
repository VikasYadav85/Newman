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
use App\Models\ManageCodeModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OutletExpensesReportExport;
use PDF;
 

use Carbon\Carbon;
use App\Models\ReasonTypeModel;
use Session;
class EfrisInvoiceIdListController extends Controller
 {
    
	public function list(Request $request)
	{	 
	        return view('Route_Transaction.efris_invoice_id_list');
		 
	}

	public function list_t108_ifris_details($invoice)
	{   
	  
		$final_data = array();  
        $goodsUpload = array( "invoiceNo"=> "$invoice");
	    $results =  $this->make_post('T108', $goodsUpload);  
	  
	 $resp = json_decode($results);
	  //    dd($resp);
 	  $string =   $resp->{'goodsDetails'};
	 
  $html ="  
  <div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
	 <table class='table table-bordered' id='' style='width:100%;'>
	  <thead> 
		<tr> 
  <td style='min-width:130px; text-align:left; ' class='text-justify font-weight-bold  text-left'>Invoice No.</td>
  <td style='min-width:50px !important; text-align:left;'  class='text-justify font-weight-bold  text-left'>Invoice Date</td>
  <td style='min-width:110px; text-align:left;' class='text-justify font-weight-bold  text-left'>FDN Number</td> 
  <td style='min-width:260px; text-align:left; ' class='text-justify font-weight-bold  text-left'>Outlet Name </td>
  <td style='min-width:130px; text-align:left; ' class='text-justify font-weight-bold  text-left'>Invoice Id</td> 
  <td style='min-width: 80px !important; text-align:right;'  class='text-justify font-weight-bold  text-right'>Tax Amount</td>
  <td style='min-width:110px !important; text-align:left;'  class='text-justify font-weight-bold  text-right'>Net Amount</td>
  <td style='min-width:110px !important; text-align:left;'  class='text-justify font-weight-bold  text-right'>Total Amount</td>
  <td style='min-width:70px !important; text-align:left;'  class='text-justify font-weight-bold  text-right'>Action</td>
 </tr>
	  </thead>   
		 ";
  $count=count($string);	
   
  if($count<1)
  {
  $html .= "<tr style='background-color: #fff;'><td id='no_data'   style='color:red;'>No Data Found </td></tr>";
  }
  else
   
	{ 
	 /*  foreach($final_data['invoiceId'] as $item_id => $expensdate) 
	  { */
		$get_customer = DB::table('tbl_route_invoice_header') 
        ->leftJoin('tbl_customer', 'tbl_route_invoice_header.customer_name', '=', 'tbl_customer.id')
		->select('tbl_route_invoice_header.*','tbl_customer.customer_name as c_name','tbl_customer.customer_code') 
		->where('tbl_route_invoice_header.invoice_number', $resp->{'sellerDetails'}->{'referenceNo'})
        ->get()->first();
		//dd($get_customer->c_name);
		$model  = $details6 = $resp->{'basicInformation'}->{'invoiceNo'}  >  0   ? "modal" : "";
		$data_target  = $details6 = $resp->{'basicInformation'}->{'invoiceNo'}  > 0  ? "#myModal_sales" : "";
		$class= $details6 = $resp->{'basicInformation'}->{'invoiceNo'}  > 0  ? "invoice_value_report_modal" : "";  
	   $html .="<tr> 
	   <td class='font-weight-bold  text-left'>".$details99 = $resp->{'sellerDetails'}->{'referenceNo'}."</td>
	   <td class='font-weight-bold  text-left'>".$details2 =   $resp->{'basicInformation'}->{'issuedDate'}."</td>
	   <td class='font-weight-bold  text-left'>".$details1 =   $resp->{'basicInformation'}->{'invoiceNo'}."</td> 
	   <td class='font-weight-bold  text-left'>".$get_customer->customer_code." - ".$get_customer->c_name."</td>  
	   <td class='font-weight-bold  text-left'>".$details = $resp->{'basicInformation'}->{'invoiceId'}."</td>   
	    <td class='font-weight-bold  text-right'>".$details3 = number_format($resp->{'summary'}->{'taxAmount'},2)."</td> 
	   <td class='font-weight-bold  text-right'>".$details4 = number_format($resp->{'summary'}->{'netAmount'},2)."</td> 
	   <td class='font-weight-bold  text-right'>".$details5 = number_format($resp->{'summary'}->{'grossAmount'},2)."</td>   
	   <td ><button class='btn btn-danger font-weight-bold text-justify text-right  ".$class."' data-toggle=".$model." data-target=".$data_target." data-customer-id=".$details6 = $resp->{'basicInformation'}->{'invoiceNo'}." '>Return   </button></td >
		</tr>";     
	/* } */  
	 $html .=" 
		</tfoot> 
		 
		</table>";
		}  
		$html .="</table> ";

		
		$return['html'] = $html;
		echo json_encode($return);die;
	  //return view('Route_Transaction.efris_invoice_id_list');
	//return view('Route_Transaction.efris_invoice_id_list',compact('string'));
	 
	}
	

	public function efris_route_invoice_return($mat_id)
	{
		//dd($mat_id);
		$final_data = array();  
        $goodsUpload = array( "invoiceNo"=> "$mat_id");
	    $results =  $this->make_post('T108', $goodsUpload);  
	  
	     $resp = json_decode($results);
		 // dd($resp);
		  $string =   $resp->{'goodsDetails'};
		  
		 // dd($string);
		
	  	foreach($string as $key=> $row) 
		{  
			// dd($row);
			if($row->unitOfMeasure=='PP'){
				$get_uom_name = 'PCS' ;
			}
			else if($row->unitOfMeasure=='CT'){
				$get_uom_name = 'CAR' ;
			}
			else if($row->unitOfMeasure=='DZN'){
				$get_uom_name = 'DZN' ;
			}
			
			   if( $row->discountFlag==2 || $row->discountFlag=='1' ){  
			$net_amount = 0 ;
			$net_amount = $row->total - $row->tax ;
			//dd($net_amount);
		   $final_data['item'][$key]  				= 	(isset($row->item) ? $row->item : '' );
		   $final_data['itemCode'] [$key] 			= 	(isset($row->itemCode) ? $row->itemCode : '' );
		   $final_data['unitOfMeasure'] [$key] 		= 	(isset($get_uom_name) ? $get_uom_name : '' );
		   $final_data['storeunitMeasure'] [$key] 		= 	(isset($row->unitOfMeasure) ? $row->unitOfMeasure : '' );
		   $final_data['qty'][$key]  				= 	(isset($row->qty) ? $row->qty : '0' );
		   $final_data['tax'][$key]  		        = 	(isset($row->tax) ? $row->tax : '0' );
		   $final_data['net_amount'][$key] 			=   (isset($net_amount) ? $net_amount : '0' );
		   $final_data['total'][$key] 			    =   (isset($row->total) ? $row->total : '0' );
		   $final_data['unitPrice'][$key]   		= 	(isset($row->unitPrice) ? $row->unitPrice : '0' );
		   $final_data['goodsCategoryId'][$key]   		= 	(isset($row->goodsCategoryId) ? $row->goodsCategoryId : '' );
		   $final_data['discountTotal'][$key] 			    =   (isset($row->discountTotal) ? $row->discountTotal : '0' ); 
		   $final_data['discountFlag'][$key] 			    =   (isset($row->discountFlag) ? $row->discountFlag : '0' );  
		   $final_data['key'][$key]   		= 	(isset($key) ? $key : '' );

		  }  
		 	
	}
		   // dd($final_data); <td style='min-width:50px !important; text-align:right;'  class='text-justify font-weight-bold  text-right'>Action</td>
	 $html ="  
	 <div class='panel panel-footer' >
		<table class='table table-bordered' id='myTable' >
		 <thead> 
		   <tr> 
		   <td style='min-width:130px; text-align:left; ' class='text-justify tfont-weight-bold  text-left'>Material Code</td>
		   <td style='min-width:305px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Material Name</td>
		   <td style='min-width:110px; text-align:left;'  class='text-justify font-weight-bold  text-left'>UOM</td>  
		   <td style='min-width:110px; text-align:left;'  class='text-justify font-weight-bold  text-left'>Qty</td> 
		   <td style='min-width:150px !important; text-align:right;'  class='text-justify font-weight-bold  text-right'>Unit Price</td>
		   <td style='min-width: 150px !important; text-align:right;'  class='text-justify font-weight-bold  text-right'>Tax Amount</td>
		   <td style='min-width:150px !important; text-align:right;'  class='text-justify font-weight-bold  text-right'>Net Amount</td>
		   <td style='min-width:190px !important; text-align:right;'  class='text-justify font-weight-bold  text-right'>Total Amount</td>
		   <td style='min-width:50px !important; text-align:right;'  class='text-justify font-weight-bold  text-right'></td>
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
		$total_credit =0;
		$discount_price =0;
		$unit_price =0;
		$gross_amount =0;
		$net_amount =0; 
		$vat_amount =0; 
		$fgross_totals =0; 
		$fnet_totals =0; 
		$fvat_totals =0; 
		   foreach($final_data['itemCode'] as $item_id => $expensdate) 
		 {  
			$discount_price = abs($final_data['discountTotal'][$item_id]) / $final_data['qty'][$item_id];	
			$unit_price = ($final_data['unitPrice'][$item_id] - $discount_price);
			$gross_amount = $this->truncate_number($unit_price * $final_data['qty'][$item_id],4);
			 $vat_amount = $this->truncate_number($gross_amount - $gross_amount / 1.18,4); 
			 $net_amount = $this->truncate_number($gross_amount - $vat_amount,4); 		   
			 //dd($unit_price,$net_amount,$gross_amount, $vat_amount);
			$fgross_totals += $gross_amount; 
		    $fnet_totals += $net_amount; 
		    $fvat_totals += $vat_amount; 
		  $html .="<tr  id='r_".$final_data['key'][$item_id]."'> 
		  <td class='font-weight-bold  text-left'>".($expensdate)."</td> 
		  <td class='font-weight-bold  text-left'>".$final_data['item'][$item_id]."</td>

		  <td> <input readonly value=".$final_data['unitOfMeasure'][$item_id]."  id='uomaaa_1' type='text' name='uomaaa[]' class='form-control ' autocomplete='off' onkeypress='return /^-?[0-9]*$/.test(this.value+event.key)'>  </td>

		  <td> <input  value=".$final_data['qty'][$item_id]."  id='qty_1' type='text' name='quantity[]' class='form-control validqty quantity' autocomplete='off' onkeypress='return /^-?[0-9]*$/.test(this.value+event.key)'><input  value=".$final_data['qty'][$item_id]."  id='valid_qty_".$final_data['key'][$item_id]."' onblur='amount(".$final_data['key'][$item_id].")' type='hidden' name='check_qty[]' class='form-control valid_hiddenqty' autocomplete='off' onkeypress='return /^-?[0-9]*$/.test(this.value+event.key)'>  </td>

		  <td class='font-weight-bold  text-right uniteprice'>".number_format($unit_price,2)."
		 </td> 

		  <td class='font-weight-bold  text-right vattd'>".number_format($vat_amount,2)." </td> 

		  <td class='font-weight-bold  text-right netamount'>".number_format($net_amount,2)." </td>

		  <td class='font-weight-bold  text-right totalamount'>".number_format($gross_amount,2)." </td>  

		  <td>
		  
		  <input readonly value=".$final_data['storeunitMeasure'][$item_id]."  id='uom_1' type='hidden' name='uom[]' class='form-control ' autocomplete='off' onkeypress='return /^-?[0-9]*$/.test(this.value+event.key)'> 
		  <input  value=".($expensdate)."  id='cc_1' type='hidden' name='mat_code[]' class='form-control' autocomplete='off'>
		  <input  value='".$final_data['item'][$item_id]."'  id='mmm_1' type='hidden' name='mat_name[]' class='form-control ' autocomplete='off'>
		  <input  value=".$final_data['discountFlag'][$item_id]."  id='discountFlag' type='hidden' name='discountFlag[]' class='form-control discountFlag' autocomplete='off'>
		  <input  value=".$unit_price."  id='price_1' type='hidden' name='unite_price[]' class='form-control price' autocomplete='off'>
		  <input  value=".$vat_amount."  id='vat_1' type='hidden' name='vat[]' class='form-control vat' autocomplete='off'>
		  <input  value=".$net_amount."  id='netamount_1' type='hidden' name='net_amount[]' class='form-control net_amount' autocomplete='off'>
		  <input  value=".$gross_amount."  id='total_1' type='hidden' name='total[]' class='form-control totala' autocomplete='off'>
		 
		  <input  value=".$final_data['goodsCategoryId'][$item_id]."  id='goodsCategoryId' type='hidden' name='goodsCategoryId[]' class='form-control ' autocomplete='off'>
		 
		 </td>
		   </tr>  ";  
		//    <button type='button' class='btn btn-danger font-weight-bold'   onclick='deleteRow(this,".$final_data['key'][$item_id].")'>
		//    <i class='fa fa-trash' aria-hidden='true' >
		//    </i>
		//   </button>   
		  
	     }   
		 $html .="   
		 <div class='full-width-box'> 
		 <table class='table  table-bordered float-right auto-width-table'> 
		  <tr> 
		   <td  class='bg-faded'>
			   <strong class='float-left'>Gross Amount: (".($details = $resp->{'basicInformation'}->{'currency'}).")</strong>
		   </td>
		   <td id='' class='bg-white font-weight-bold ml'>   
			<span  class='font-weight-bold ml-1 float-right ' id='gross_amount_total'>".number_format($fgross_totals,2)." </span>
		   </td>
		  
		   </tr>
		  
		  <tr id='tr_vat'>
			<td  class='bg-faded text-left'>
			<strong>VAT Amount:  (".($details = $resp->{'basicInformation'}->{'currency'}).")</strong>
			</td>
								
			<td id='' class='bg-white font-weight-bold text-right'> 
			 <span class='font-weight-bold'  id='vat_amount_total'>".number_format($fvat_totals,2)." </span>
			</td>
			</tr>
   
			<tr id='tr_net'>
			<td class='bg-faded text-left'>
			 <strong>Net Amount:  (".($details = $resp->{'basicInformation'}->{'currency'}).")</strong>
			</td>
							   
			<td id='' class='bg-white font-weight-bold text-right'> 
			 <span class='font-weight-bold' id='net_amount_total'>".number_format($fnet_totals,2)."</span>
			</td>
			</tr>
			
		  <tr>
		   <td class='bg-faded'>
			<strong class='float-left'> Total Amount: (".($details = $resp->{'basicInformation'}->{'currency'}).")</strong></td>
		   <td id='' class='bg-white font-weight-bold ml '>   
		   <span class='font-weight-bold ml-1 float-right '  id='invoice_amount_total'>".number_format($fgross_totals,2)." </span></td>
		  </tr>  
		  

		  <input  value='".$fvat_totals."'  id='vat_amount_totali' type='hidden' name='vat_amount_totals' class='form-control vat_amount_totali' autocomplete='off'> 
		  <input  value='".$fnet_totals."'  id='net_amount_totali' type='hidden' name='net_amount_totals' class='form-control net_amount_totali' autocomplete='off'> 
		  <input  value='".$fgross_totals."' id='invoice_amount_totali' type='hidden' name='invoice_amount_totals' class='form-control invoice_amount_totali' autocomplete='off'> 
 
		  <input  value='".$details70 = $resp->{'basicInformation'}->{'invoiceId'}."' id='' type='hidden' name='invoiceId' class='form-control ' autocomplete='off'>

		  <input  value='".$details71 = $resp->{'basicInformation'}->{'antifakeCode'}."' id='' type='hidden' name='antifakeCode' class='form-control ' autocomplete='off'>

		  <input  value='".$details74 = $resp->{'basicInformation'}->{'invoiceNo'}."' id='' type='hidden' name='invoiceNo' class='form-control ' autocomplete='off'>
		 
		  <input  value='".$details78 = $resp->{'sellerDetails'}->{'referenceNo'}."' id='' type='hidden' name='referenceNo' class='form-control ' autocomplete='off'>
		  <input  value='".$details79 = $resp->{'summary'}->{'qrCode'}."' id='' type='hidden' name='qrCode' class='form-control ' autocomplete='off'>
		
		  <input  value='".$details80 = $resp->{'buyerDetails'}->{'buyerMobilePhone'}."' id='' type='hidden' name='buyerMobilePhone' class='form-control ' autocomplete='off'>

		  <input  value='".(isset($resp->{'buyerDetails'}->{'buyerBusinessName'} ) ? $resp->{'buyerDetails'}->{'buyerBusinessName'} : '') ."' id='' type='hidden' name='buyerBusinessName' class='form-control ' autocomplete='off'>

		  <input  value='".(isset($resp->{'buyerDetails'}->{'buyerEmail'}) ? $resp->{'buyerDetails'}->{'buyerEmail'} : '')."' id='' type='hidden' name='buyerEmail' class='form-control ' autocomplete='off'>

		  <input  value='".(isset($resp->{'buyerDetails'}->{'buyerLegalName'}) ? $resp->{'buyerDetails'}->{'buyerLegalName'} : '')."' id='' type='hidden' name='buyerLegalName' class='form-control ' autocomplete='off'>

		  <input  value='".(isset($resp->{'buyerDetails'}->{'buyerTin'}) ? $resp->{'buyerDetails'}->{'buyerTin'} : '')."' id='' type='hidden' name='buyerTin' class='form-control ' autocomplete='off'>

		  <input  value='".$details804 = $resp->{'buyerDetails'}->{'buyerType'}."' id='' type='hidden' name='buyerType' class='form-control ' autocomplete='off'>

		  
		  ";
		  $html .="</table> ";
		$html .=" 
		   </tfoot> 
		   </tbody>
		   </table>";
		   }  
		   $html .="</table> ";
		    
			//$resp = json_decode($results);
			//$string =   $resp->{'goodsDetails'};
		   $return['html'] = $html;
		    echo json_encode($return);die;
		  // return view('Route_Transaction.efris_invoice_id_list',compact('resp'));
	 //$string =   $resp->{'goodsDetails'}; 
	 // <input  value=".$total_credit."  id='vat_amount_totali' type='hidden' name='vat_amount_totals' class='form-control vat_amount_totali' autocomplete='off'> 
	 // $total_credit += (-$final_data['discountTotal'][$item_id])  ;  
	}
	private function truncate_number( $number, $precision = 2) {
			if ( 0 == (int)$number ) {
				return $number;
			}
			$negative = $number / abs($number);
			$number = abs($number);
			$precision = pow(10, $precision);
			return floor( $number * $precision ) / $precision * $negative;
		}
	

	public function efris_invoice_id_store(Request $request){
	    
		$result = DB::table('tbl_return_sales_header')
		->select('tbl_return_sales_header.*')->where('created_by_salesman', '=', '0')->get()->sortByDesc('id')->first();
		 
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->return_sales_code;
		  }
		else
		  {
			 $getcode = $result->return_number; 
			 $last_code = ++$getcode;
		  }

		$uom = $request->uom;
		$quantity = $request->quantity;
		$mat_code = $request->mat_code;
		$mat_name = $request->mat_name;
		$unite_price = $request->unite_price;
		$vat = $request->vat;
		$net_amount = $request->net_amount;
		$total = $request->total;
		$discount_flags =$request->discountFlag;
		$goodsCategoryId = $request->goodsCategoryId;
		$i=0;
		$final_unit_pr =0;
		$final_total =0;
		 foreach($quantity as $key => $value){
			$final_unit_pr = round($unite_price[$key],2);
			$final_total = round($total[$key],2);
			$final_vat = round($vat[$key],2);
		$goodsDetails[$key] =array("item"=> "$mat_name[$key]","itemCode"=> "$mat_code[$key]","qty"=> "-$quantity[$key]","unitOfMeasure"=> "$uom[$key]","unitPrice"=> "$final_unit_pr","total"=> "-$final_total","taxRate"=> "0.18","tax"=> "-$final_vat","orderNumber"=> "$i","deemedFlag"=> "2","exciseFlag"=> "2","goodsCategoryId"=> "$goodsCategoryId[$key]"); 
		  if($discount_flags[$key]=='1'){
			$i++;
			//dd($i);
		} 		 
		$i++;

		} 
	 	 // dd($goodsDetails);
		 $total =0;
		 $net_total = 0; 
		 $tax_amount = 0;
		 $net_total =round($request->net_amount_totals,2);
		 $tax_amount =round($request->vat_amount_totals,2);
		 $total =round($net_total + $tax_amount,2);
		//dd($total);
		 $taxDetails[] =  array("netAmount"=> "-$net_total","taxRate"=> "0.18","taxAmount"=> "-$tax_amount","grossAmount"=> "-$total","taxCategoryCode"=>"01"); 
		$count = count($goodsDetails);
		 $goodsUpload = array( "oriInvoiceId" => "$request->invoiceId","oriInvoiceNo" => "$request->invoiceNo","reasonCode" => "102","applicationTime" => "2022-12-29 10:02:02","invoiceApplyCategoryCode" => "101","currency" => "UGX","source" => "103","sellersReferenceNo" => "$last_code",
            "goodsDetails" => $goodsDetails, "taxDetails"=> $taxDetails,"summary" => array("netAmount"=> "-$net_total","taxAmount"=> "-$tax_amount","grossAmount"=> "-$total","itemCount"=> "$count","modeCode"=> "0","qrCode"=> "$request->qrCode"),"payWay"=> array( 0 =>array("paymentMode"=> "101","paymentAmount"=> "100.00","orderNumber"=> "a"),1 =>array("paymentMode"=> "101","paymentAmount"=> "100.00","orderNumber"=> "a")), "buyerDetails" => array("buyerTin"=> $request->buyerTin,"buyerMobilePhone"=> $request->buyerMobilePhone,"buyerLegalName"=> $request->buyerLegalName,"buyerBusinessName"=> $request->buyerBusinessName,"buyerEmail"=> $request->buyerEmail,"buyerType" => $request->buyerType, "buyerCitizenship" => "Uganda", "buyerSector"=> "1"),"importServicesSeller"=> array("importInvoiceDate"=> "2022-12-29"),"basicInformation" =>array("operator"=> "aisino","invoiceKind"=> "1","invoiceIndustryCode"=> "102","branchId"=> "207300908813650312"));
		 	//dd($goodsUpload );
			  
		  $result =  $this->make_post('T110', $goodsUpload);  
		   // dd($result);
	      $resp = json_decode($result); 
		   //  dd($resp);
	    	if(empty($resp->{'referenceNo'})=='null') { 
			$error_store=array
			(
			 'enterface_code'     => 'T110',
			 'error_massege'      => $result,
			 'tin_no'             => '1015520022',
			);
			   DB::table('tbl_efris_log_dashboard')->insert($error_store);  
			  return redirect(route('efris_invoice_id_list'))->with('alertMessage', $result);
		   }else
		   {
			DB::table('tbl_route_invoice_header')
		    ->where('ura_invoiceNo', $request->invoiceNo)
		    ->update([
			'efris_return_flag' => $resp->{'referenceNo'} 
			 
			]);
 
				$get_customer = DB::table('tbl_route_invoice_header')
				->select('tbl_route_invoice_header.*')
			    ->where('ura_invoiceNo', $request->invoiceNo)
			    ->get()->first();
		     	// dd($get_customer);  
				$get_region_subregion = DB::table('tbl_customer')
				->select('tbl_customer.id', 'tbl_customer.region','tbl_customer.sub_region')
			   ->where('tbl_customer.id', '=', $get_customer->customer_name)
			   ->get()->first();
			   //   dd($get_region_subregion);
			   $current = Carbon::now();
				
				$user_id=Session::get('user_id'); 
			 
			   $login_user = DB::table('tbl_user')
			  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_user.company_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
			  ->where('tbl_user.id', '=', $user_id)
			  ->get()->first();
			 
			   //  $salesman_id=2;
				 $data3=array
					(
					 'return_number'      =>  $last_code,
					 'currency'      =>   $login_user->currency_id,
					 'warehouse_id'           =>  $get_customer->warehouse_id,
					 'salesman_id'            =>  $get_customer->salesman_id,
					 'invoice_date'        =>  $get_customer->invoice_date,
					 'customer_id'       =>  $get_customer->customer_name,
					  'created_by_salesman'       =>  $get_customer->created_by_salesman,
					 'remark'              =>  $get_customer->remark,
					 'order_type_id'          =>  '1',
					 'region'              =>  $get_region_subregion->region,
					 'subregion'           =>  $get_region_subregion->sub_region, 
					 'route_id'            =>  $get_customer->route_id,
					 'trading_center_id'   =>  $get_customer->trading_center_id,
					 'total_gross'         =>  $request->invoice_amount_totals,
					  'net_total_amount'    =>  $request->net_amount_totals,
					  'total_vat'           =>  $request->vat_amount_totals,
					//   'total_unite_price'   =>  $request->price_amount_totali,
					 'total_invoice_value' =>  $request->invoice_amount_totals,
					  'created_at'         => $current,
					  'created_user'         => $user_id,
					  'company_id'         => $login_user->company_id,
					  'ura_invoice_id'            =>  $get_customer->ura_invoiceId,
					  'ura_invoice_no'            =>  $get_customer->ura_invoiceNo,
					 // 'antiface_code'            =>  $get_customer->ura_antifakeCode,
					//  'ura_qr_code'            =>  $get_customer->ura_qrCode,
					  'return_refrence_no'            =>  $get_customer->efris_return_flag,
					);
					// dd($data3);
					$header_id =DB::table('tbl_return_sales_header')->insertGetId($data3);
	  
				  if(count($request->mat_code)>0)
					{
				   
					   foreach($request['mat_code'] as $key => $n)
						 {
							 $material_details= DB::table('tbl_material_master')
							->select('tbl_material_master.uom_id', 'tbl_material_master.material_category_id',  'tbl_material_master.material_types_id','tbl_material_master.id')
							->where('tbl_material_master.material_code','=',$request->mat_code[$key ])
							->get()->first(); 
	
							$material_header_uom = DB::table('tbl_material_master')
							->select('tbl_material_master.uom_id', 'tbl_material_master.material_category_id',  'tbl_material_master.material_types_id','tbl_material_master.id')
							->where('tbl_material_master.material_code','=',$request->mat_code[$key ])
							->get()->first(); 
							$material_details_uom= DB::table('tbl_material_uom')
							->leftJoin('tbl_material_master', 'tbl_material_uom.material_id', '=', 'tbl_material_master.id')
							->select('tbl_material_uom.*')
							->where('tbl_material_uom.material_id','=',$material_header_uom->id)
							->where('tbl_material_uom.uom','=',$request->uomaaa[$key ])
							->get()->first(); 
						    //	dd( $material_details_uom);
							//dd($request);
						   if($request->quantity[$key ]!='')
							 {
								 $data2=array
								 (
								 'material_id' => $material_details->id,
								 'header_id'           =>$header_id,
								 'uom'           => $material_details_uom->uom_id,
								 'unite_price'   => $request->unite_price[$key ],
								// 'return_type'   => $request->return_type[$key ],
								// 'resion'        => $request->resion[$key ],
								 'gross_total'   => $request->total[$key ],
								 'vat'           => $request->vat[$key ],
								 'total'         => $request->total[$key ],
								 'base_qty'    => $material_details_uom->packing_size,
								 'net_amount'    => $request->net_amount[$key ],
								 'quantity'      => $request->quantity[$key ],
								 'created_at'    => $current,
								 );
								// dd($data2); 
								 DB::table('tbl_return_sales_details')->insert($data2);
								
							} 
						  }		 
					  }
		
			return redirect(route('efris_invoice_id_list'))->with('successMessage','EFRIS Credit Note Saved Successfully');
			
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
