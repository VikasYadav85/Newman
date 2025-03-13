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
use Carbon\Carbon;
use Session;
use QrCode;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
class EfrisCreditNoteController extends Controller
 {
    
	public function list(Request $request)
	     {	      
	        return view('Route_Transaction.efris_credit_note_list');
	     }
	public function crdit_note_t111_ifris_details($fromdate,$todate)
	   {   
	 $goodsUpload = array( "queryType"=> "1",  "startDate"=> "$fromdate",  "endDate"=> "$todate",  "pageNo"=> "1",  "pageSize"=> "20");
	
	 $results =  $this->make_post('T111', $goodsUpload); 
	
	 $resp = json_decode($results); 
	   //    dd($resp);
	 $final_data = array();
	 $string =   $resp->{'records'}; 
	   // dd($string);
	  foreach($string as $key=> $row) 
	  {

		$approveStatus = 0;
		if($row->approveStatus=='101'){
			$approveStatus = 'Approved';
		}
		else if($row->approveStatus=='102'){
			$approveStatus = 'Pending';
		}
		else if($row->approveStatus=='103'){
			$approveStatus = 'Rejected';
		}
		else if($row->approveStatus=='104'){
			$approveStatus = 'Voided';
		}
 
		$final_data['referenceNo'][$key]  			= 	$row->referenceNo ; 
		 $final_data['invoiceNo'][$key]  			=   (isset($row->invoiceNo) ? $row->invoiceNo : '' );
		 $final_data['oriInvoiceNo'][$key]  		=   (isset($row->oriInvoiceNo) ? $row->oriInvoiceNo : '' );
		   $final_data['id'][$key]  				    = 	$row->id ;  
		 $final_data['applicationTime'][$key]  		= 	$row->applicationTime;
		 $final_data['applicationTime'][$key]  		= 	$row->applicationTime;
		 $final_data['totalAmount'] [$key]  		= 	abs($row->totalAmount);
		 $final_data['approveStatus'] [$key]  		= 	$approveStatus;
		 $final_data['approveS'] [$key]  			= 	$row->approveStatus;
		 
	  }	
	  /* <td style='min-width:100px !important; text-align:left;'  class='text-justify font-weight-bold  text-left'>Return No</td> */
   $html ="  
   <div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
	  <table class='table table-bordered' id='myTable' style='width:100%;'>
	   <thead> 
		 <tr> 
		 <td style='min-width:110px !important; text-align:left;'  class='text-justify font-weight-bold  text-left'>Reference No</td>
		 <td style='min-width:110px !important; text-align:left;'  class='text-justify font-weight-bold  text-left'>FDN Credit Note</td>
		 <td style='min-width:110px !important; text-align:left;'  class='text-justify font-weight-bold  text-left'>FDN Invoice</td>
	
   <td style='min-width:140px; text-align:left; ' class='text-justify tfont-weight-bold  text-left'>Creation Time</td>
 
   <td style='min-width:90px !important; text-align:left;'  class='text-justify font-weight-bold  text-left'>CN Value</td>
   <td style='min-width:110px !important; text-align:left;'  class='text-justify font-weight-bold  text-left'>Status</td> 
   <td style='min-width:110px !important; text-align:left;'  class='text-justify font-weight-bold  text-left'>Action</td> 
  
   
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
	   foreach($final_data['referenceNo'] as $item_id => $expensdate) 
	   { 
		 
		$model  =  $expensdate  >  0   ? "modal" : "";
		$data_target  = $expensdate  > 0  ? "#myModal_sales" : "";
		$class= $expensdate  > 0  ? "invoice_value_report_modal" : "";  
		 
		   $approveS = '' ;
		 if($final_data['approveS'][$item_id]=='101'){
			
		 }
		 else if($final_data['approveS'][$item_id]=='102'){
			  $approveS = 'Cancel'; 
		 }
		 else if($final_data['approveS'][$item_id]=='103'){
			  
		 } 
		 else if($final_data['approveS'][$item_id]=='104'){
			
		} 
		/* <td class='font-weight-bold  text-left'>".$final_data['id'][$item_id]."</td> */
		$html .="<tr> 
		<td class='font-weight-bold  text-left'>".($expensdate)."</td>  
		<td class='font-weight-bold  text-left'>".$final_data['invoiceNo'][$item_id]."</td> 
		<td class='font-weight-bold  text-left'>".$final_data['oriInvoiceNo'][$item_id]."</td>  
	
		<td class='font-weight-bold  text-left'>".$final_data['applicationTime'][$item_id]."</td> 
		<td class='font-weight-bold  text-right'>".number_format($final_data['totalAmount'][$item_id],2)."</td> 
		<td class='font-weight-bold  text-left'>".$final_data['approveStatus'][$item_id]."</td>  
		<td ><div class='dropdown'><button type='button' aria-haspopup='true' aria-expanded='false' data-toggle='dropdown' class='mb-2 mr-2 btn btn-outline-primary '><i class='fas fa-ellipsis-v'>
		</i></button> <ul class='dropdown-menu ' style='min-width: 0px;' aria-labelledby='dropdownMenuButton1'> <a class='dropdown-item btn  font-weight-bold ".$class."' style='font-size: 14px; text-align:center; padding: 0px 0px 0px 21px;' data-toggle=".$model." data-target=".$data_target." data-customer-id='".$expensdate."'  data-c-id='".$final_data['id'][$item_id]." '>".($approveS)."   </a> <a class='dropdown-item' href='efris_credit_note_pdf/".$expensdate."'><i class='fas fa-download'  aria-hidden='true'> PDF</i> </a><a class='dropdown-item' href='efris_credit_note_view/".$expensdate."'><i class='fas fa-eye'  aria-hidden='true'> View</i> </a>";
		
		$get_datas =DB::table('tbl_return_sales_header') 
		->select('tbl_return_sales_header.*')
		->where('tbl_return_sales_header.return_refrence_no', '=', $expensdate)
		->get();
		
		if(isset($get_datas[0]->stock_sync) && $get_datas[0]->stock_sync=='0' ){
		if($final_data['approveS'][$item_id]=='101'){
			$html .="	<a class='dropdown-item' href='stock_sync_and_finance/".$expensdate."/".$final_data['invoiceNo'][$item_id]."'><i class='fas fa-sync'  aria-hidden='true'>  Stock Sync</i> </a>";
		}
	}
		$html .="</td >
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

	 
	public function crdit_note_t114_ifris_details($mat_id, $orinvoice)
	{  
	   //dd($mat_id , $orinvoice);
	  $goodsUpload = array( "businessKey"=> "$orinvoice",  "referenceNo"=> "$mat_id");
	 //  dd($goodsUpload);
	  $result =  $this->make_post('T120', $goodsUpload);  
	     //  dd($result); 
		 $resp = json_decode($result); 
		 //  dd($resp);  
	    if($result=='false'){
		 		 echo 'Cancel Success fully';
		 }    else 
		    { 
			
			   $error_store=array
			  (
			   'enterface_code'     => 'T120',
			   'error_massege'      => $result,
			   'tin_no'             => '1015520022',
			  );
				 DB::table('tbl_efris_log_dashboard')->insert($error_store); 
		 
			 echo ' ';  
	 	 } 
	   }

	   public function efris_credit_note_view($id)
	   {   
		  $user_id=Session::get('user_id');
		  $get_data =DB::table('tbl_return_sales_header')
		 ->leftJoin('tbl_trading_center', 'tbl_return_sales_header.trading_center_id', '=', 'tbl_trading_center.id')
		 ->leftJoin('tbl_route', 'tbl_return_sales_header.route_id', '=', 'tbl_route.id')
		 ->leftJoin('tbl_customer', 'tbl_return_sales_header.customer_id', '=', 'tbl_customer.id')
		 ->leftJoin('tbl_warehouse', 'tbl_return_sales_header.warehouse_id', '=', 'tbl_warehouse.id')
		 ->leftJoin('tbl_salesman', 'tbl_return_sales_header.salesman_id', '=', 'tbl_salesman.id')
		 ->leftJoin('tbl_currency_type', 'tbl_return_sales_header.currency', '=', 'tbl_currency_type.id') 
		 ->leftJoin('tbl_user', 'tbl_return_sales_header.created_user', '=', 'tbl_user.id')
		 ->leftJoin('tbl_user as u', 'tbl_return_sales_header.cancel_by', '=', 'u.id')
		 ->leftJoin('tbl_user as us', 'tbl_return_sales_header.approved_by', '=', 'us.id')          
		  ->select('tbl_return_sales_header.*', 'tbl_trading_center.trading_name', 'tbl_trading_center.trading_center_code', 'tbl_route.route_name','tbl_route.route_code','tbl_customer.customer_name','tbl_customer.customer_code','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_salesman.salesman_name','tbl_salesman.salesman_code','tbl_currency_type.currency_notation','tbl_user.first_name','u.first_name as uname','us.first_name as usname')->where('tbl_return_sales_header.return_refrence_no', '=',$id)->get()->first();		
		  $get_data_details =DB::table('tbl_return_sales_details')
 
		   ->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id')
		   ->leftJoin('tbl_unit_of_measurement', 'tbl_return_sales_details.uom', '=', 'tbl_unit_of_measurement.id')
		   ->leftJoin('tbl_reason_type', 'tbl_return_sales_details.resion', '=', 'tbl_reason_type.id')
   
		   ->select('tbl_return_sales_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_reason_type.reasion_type as reason_name','tbl_unit_of_measurement.unit_notation')->where('tbl_return_sales_details.header_id', '=', $get_data->id)->get()->all();
 		 	 
		 return view('Route_Transaction.efris_credit_note_view',compact('get_data','get_data_details'));
		 
	   }

 public function efris_credit_note_pdf($id)
 {
	// dd($id); 
	$get_data =DB::table('tbl_return_sales_header')
		->leftJoin('tbl_trading_center', 'tbl_return_sales_header.trading_center_id', '=', 'tbl_trading_center.id')
		->leftJoin('tbl_route', 'tbl_return_sales_header.route_id', '=', 'tbl_route.id')
		->leftJoin('tbl_customer', 'tbl_return_sales_header.customer_id', '=', 'tbl_customer.id')
		->leftJoin('tbl_city as city', 'tbl_customer.city_id', '=', 'city.id')
		->leftJoin('tbl_country as country', 'tbl_customer.country_id', '=', 'country.id')
		->leftJoin('tbl_payment_term', 'tbl_customer.payment_term', '=', 'tbl_payment_term.id')
    	->leftJoin('tbl_warehouse', 'tbl_return_sales_header.warehouse_id', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_salesman', 'tbl_return_sales_header.salesman_id', '=', 'tbl_salesman.id')
		->leftJoin('tbl_currency_type', 'tbl_return_sales_header.currency', '=', 'tbl_currency_type.id') 
		->leftJoin('tbl_company', 'tbl_return_sales_header.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_user', 'tbl_return_sales_header.created_user', '=', 'tbl_user.id')
		->select('tbl_return_sales_header.*','tbl_company.company_name','tbl_company.address as com_address','tbl_company.email_id as com_email','tbl_company.contact_no as com_contact','tbl_company.company_tin_no as tin','tbl_return_sales_header.created_at as return_date','tbl_trading_center.trading_name', 'tbl_trading_center.trading_center_code', 'tbl_route.route_name','tbl_route.route_code','tbl_customer.tin_no','tbl_customer.address','tbl_customer.email','tbl_customer.contact_no','tbl_customer.customer_name','tbl_customer.customer_code','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_salesman.salesman_name','tbl_salesman.salesman_code','tbl_currency_type.currency_notation','tbl_user.first_name','city.city_name','country.country_name','tbl_payment_term.payment_term')->where('tbl_return_sales_header.return_refrence_no',$id)->get()->first();	
 
	$get_data_details =DB::table('tbl_return_sales_details')

	 ->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id')
	 ->leftJoin('tbl_unit_of_measurement', 'tbl_return_sales_details.uom', '=', 'tbl_unit_of_measurement.id')
	 ->leftJoin('tbl_reason_type', 'tbl_return_sales_details.resion', '=', 'tbl_reason_type.id')

	 ->select('tbl_return_sales_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_reason_type.reasion_type as reason_name','tbl_unit_of_measurement.unit_notation')->where('tbl_return_sales_details.header_id', '=', $get_data->id)->get()->all();
	// dd($get_data_details);

 
		if(isset($get_data->ura_qr_code)){
			$image = QrCode::format('png')->size(200)->errorCorrection('H')->generate("$get_data->ura_qr_code");

		}else{
			$image = QrCode::format('png')->size(200)->errorCorrection('H')->generate("null");

		}  
		$path="qrimage/";
		
		$file_path = $path . time() .'.png';
	 
		 Storage::disk('public')->put($file_path, $image);
	  
	  $pdf=PDF::loadView('export.pdf.efris_credit_note_pdf', compact('get_data','get_data_details','file_path'));
	  return $pdf->download('credit_note.pdf'); 
 }

	 public function stock_sync_and_finance($id,$credit_note_fdn)
		{  
		//  dd($id,$credit_note_fdn);
		$goodsUploads = array( "invoiceNo"=> "$credit_note_fdn"); 
		$resul =  $this->make_post('T108', $goodsUploads);   
	    //  dd($resul); 
	     $resp = json_decode($resul); 
		 
	   $string =  $resp->{'sellerDetails'} ; 
		$current = Carbon::now();
		$user_id=Session::get('user_id');
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
		'tbl_company.menu_id','tbl_user.company_id')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();
		
		DB::beginTransaction();
		try{     

		$get_data =DB::table('tbl_return_sales_header')
			->leftJoin('tbl_route', 'tbl_return_sales_header.route_id', '=', 'tbl_route.id')
			->leftJoin('tbl_salesman', 'tbl_return_sales_header.salesman_id', '=', 'tbl_salesman.id')
			->leftJoin('tbl_currency_type', 'tbl_return_sales_header.currency', '=', 'tbl_currency_type.id') 
			->select('tbl_return_sales_header.*','tbl_route.route_code','tbl_route.route_name','tbl_salesman.salesman_name',
			'tbl_salesman.salesman_code','tbl_currency_type.currency_notation')
			->where('tbl_return_sales_header.return_refrence_no', '=', $id)
			->get()->first();
		 
		$get_data_details =DB::table('tbl_return_sales_details') 
			->leftJoin('tbl_material_master', 'tbl_return_sales_details.material_id', '=', 'tbl_material_master.id')
			->leftJoin('tbl_unit_of_measurement', 'tbl_return_sales_details.uom', '=', 'tbl_unit_of_measurement.id') 
			->select('tbl_return_sales_details.*','tbl_material_master.material_name','tbl_material_master.material_code',
			'tbl_unit_of_measurement.unit_notation')->where('tbl_return_sales_details.header_id', '=', $get_data->id)
			->get()->all();
		 // dd($get_data_details); 

		foreach($get_data_details as $key=> $details)
			{    
			$stock = DB::table('tbl_warehouse_stock')
			->where('tbl_warehouse_stock.warehouse_id','=',$get_data->warehouse_id)
			->where('tbl_warehouse_stock.material_id','=',$details->material_id)
			->get()->all(); 
			$count=count($stock);
			if($count>0)
				{
				// reducing from 1st warehouse
				$query = DB::table('tbl_warehouse_stock')
				->where('warehouse_id',$get_data->warehouse_id)  
				->where('material_id','=',$details->material_id); 
				$query->increment('qty',$details->base_qty); 
				} 
			} 

			//update in status 
			$user_id=Session::get('user_id');
			$currents = Carbon::now()->format('Y-m-d H:i:s');   
			 
		DB::table('tbl_return_sales_header')
		->where('tbl_return_sales_header.return_refrence_no', '=', $id)
		->update([  'status' => 'approved','stock_sync' => '1','approved_date' => $currents,'approved_by' => $user_id, 'efris_credit_note_fdn_no' => $credit_note_fdn ,'antiface_code' => $resp->{'basicInformation'}->{'antifakeCode'} ,'ura_qr_code' => $resp->{'summary'}->{'qrCode'}]); 

		//finance data store in explode  Company_wise_menu() 
		$finace = explode(',', $login_user->menu_id);  

		//finance junral entry data store 
		if(in_array("22", $finace)){ 
			// FOR STOCK FINANCE
		$get_data = DB::table('tbl_return_sales_header')
		->where('tbl_return_sales_header.return_refrence_no', '=', $id)->first(); 
		// dd($get_data);

		$gl_master = DB::table('tbl_gl_master')
		->leftJoin('tbl_customer','tbl_gl_master.customer_gl','=', 'tbl_customer.id')
		->select('tbl_gl_master.id as cust_gl_id','tbl_gl_master.customer_gl','tbl_customer.revenu_gl') 
		->where('customer_gl','=', $get_data->customer_id)
		->first(); 
		// dd($gl_master);
		
		//gl master customer id get in data insert 
		if($gl_master->cust_gl_id>0 &&  $gl_master->revenu_gl>0){ 
			$total_amounts = 0;	
			$total_amounts = ($get_data->net_total_amount) + ($get_data->total_vat) ;
			$result = DB::table('tbl_journal_entry_header')
			->select('tbl_journal_entry_header.*')->get()->sortByDesc('id')->first(); 

			if($result=='')
			{
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_codess = $getcode->journal_code;
			}
			else  
			{
				$getcode = $result->journal_code; 
				$last_codess = ++$getcode;
			}
					
			$j_e_date=date("Y-m-d");  
			$date=date_create($j_e_date); 
			$total_debit 	= 0;
			$total_credit 	= 0;

			 //finance tbl j entery insert  
			 $data6=array(
				'journal_code'      	=>	$last_codess,
				'journal_date'      	=>  $j_e_date,
				'remark'				=>	$get_data->remark,
				'currency'          	=> 	$login_user->currency_id,
				'company_id'        	=>  $login_user->company_id, 
				'total_dr'       		=>  $get_data->total_invoice_value, 
				'total_cr'          	=>  $total_amounts, 
				'created_at'        	=> 	$current,
				'entered_by'        	=> 	$user_id,
				'approved_by'     	    =>  $user_id, 
				'approved_date'			=>  $j_e_date,
				 'status'		        =>	'approved',
				'transaction_code'   	=> 	$get_data->return_refrence_no,
				'transaction_id'			=>	$get_data->id,
				'transaction_source' 	=>	'EFRIS Credit Note Stock', 
				); 
				 //dd($data6); 
				$header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
			
				//updated in credit tbl 
				DB::table('tbl_return_sales_header')
				->where('id',$get_data->id)  
				->update(['jv_id'          => $header, 
				'journal_entry_code'       => $last_codess,
				'journal_entry_date'       => $j_e_date]); 
					
				if($get_data->total_invoice_value>0){
				$data7=array(
				'header_id'    		=>  $header, 
				'gl_id'		 		=>  '194',
				'credit' 		 	=>  $get_data->total_invoice_value,
				'created_at'     	=>  $current, 
				'cost_center_id' 	=> 	'1',
				'is_approve'  	=> 	'1',
				'post_reference' 	=> 	$get_data->return_refrence_no .'/'. $j_e_date .'/'. 'EFRIS Credit Note Stock',
				);  
				DB::table('tbl_journal_entry_details')->insert($data7);
				$total_debit += $get_data->total_invoice_value; 
				}

				// $total_debit += $total_invoic_amount;
				if($total_amounts>0){
				$data8=array(
					'header_id'    		=>  $header, 
					'gl_id'		 		=>   '31',
					'debit'         	=>  $total_amounts,
					'created_at'     	=>  $current, 
					'cost_center_id' 	=> '1',
					'is_approve'  	=> 	'1',
					'post_reference' 	=> $get_data->return_refrence_no .'/'. $j_e_date .'/'. 'EFRIS Credit Note Stock',
				);  
				DB::table('tbl_journal_entry_details')->insert($data8);
				$total_credit += $total_amounts;
				}
			 
	/* 	if($total_debit != $total_credit){
			DB::rollback();
			return redirect(route('efris_credit_note_list'))->with('alertMessage',' EFRIS Credit Note not save because Debit and Credit value is not same!');

		}else{
			DB::commit();
			return redirect(route('efris_credit_note_list'))->with('successMessage',' EFRIS Credit Note Stock updated Successfully');
			}  */
			//STOCK ENTRY END

		 //CREDIT NOTE CODE START  
			/* $gl_master = DB::table('tbl_gl_master')
			->leftJoin('tbl_customer','tbl_gl_master.customer_gl','=', 'tbl_customer.id')
			->select('tbl_gl_master.id as cust_gl_id','tbl_gl_master.customer_gl','tbl_customer.revenu_gl') 
			->where('tbl_gl_master.customer_gl','=', $request->customer_type)
			->first(); */
	
		    // dd($get_data);
			$total_amount = 0;	
			$total_amount = ($get_data->net_total_amount) + ($get_data->total_vat) ;
				   // dd($total_amount);  
			//gl master customer id get in data insert 
			if($gl_master->cust_gl_id > 0 &&  $gl_master->revenu_gl > 0){ 
	
				$result = DB::table('tbl_journal_entry_header')
				->select('tbl_journal_entry_header.*')->get()->sortByDesc('id')->first(); 
	
				if($result=='')
				{
					$getcode = ManageCodeModel::where('id', 1)->first();
					$last_codess = $getcode->journal_code;
				}
				else  
				{
					$getcode = $result->journal_code; 
					$last_codess = ++$getcode;
				}
						
				$j_e_date=date("Y-m-d");  
				$date=date_create($j_e_date); 
				$total_debits 	= 0;
				$total_credits 	= 0;
   
				//finance tbl j entery insert  
					$data6=array(
					'journal_code'      	=>	$last_codess,
					'journal_date'      	=>  $j_e_date,
					'remark'				=>	$get_data->remark,
					'currency'          	=> 	$login_user->currency_id,
					'company_id'        	=>  $login_user->company_id, 
					'total_dr'       		=>  $get_data->total_invoice_value, 
					'total_cr'          	=>  $total_amount,
					'created_at'        	=> 	$current,
					'entered_by'        	=> 	$user_id,
					'approved_by'     	    =>  $user_id, 
					'approved_date'			=>  $j_e_date,
					'status'		        =>	'approved',
					'transaction_code'   	=> 	$get_data->return_refrence_no,
					 'transaction_id'	    =>	$get_data->id,
					'transaction_source' 	=>	'EFRIS Credit Note ', 
					); 
					 //dd($data6); 
					$header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
				
					//updated in credit tbl 
					 DB::table('tbl_return_sales_header')
					->where('id',$get_data->id)  
					->update(['credit_note_jv_id'          => $header, 
					'credit_note_journal_entry_code'       => $last_codess,
					'credit_note_journal_entry_date'       => $j_e_date]);  
						
					if($get_data->total_invoice_value>0){
					$data7=array(
					'header_id'    		=>  $header, 
					'gl_id'		 		=>  $gl_master->cust_gl_id,
					'credit' 		 		=>  $get_data->total_invoice_value,
					'created_at'     		=>  $current, 
					'cost_center_id'	 	=> 	'1',
					'is_approve'  	=> 	'1',
					'post_reference' 		=> 	$get_data->return_refrence_no .'/'. $j_e_date .'/'. 'EFRIS Credit Note',
					);  
					DB::table('tbl_journal_entry_details')->insert($data7);
					$total_debits += $get_data->total_invoice_value; 
					} 
					 

					 if($get_data->total_vat>0){
						$data8=array(
							'header_id'    	=>  $header, 
							'gl_id'		 	=>   '66',
							'debit'         	=>  $get_data->total_vat,
						     'created_at'     	=>  $current, 
							'cost_center_id' 	=> '1',
							'is_approve'  	=> 	'1',
							'post_reference' 	=> $get_data->return_refrence_no .'/'. $j_e_date .'/'. 'EFRIS Credit Note',
						);  
						DB::table('tbl_journal_entry_details')->insert($data8);
						$total_credits += $get_data->total_vat;
					}
					 
					if($get_data->discount_total>0){
					   $data8=array(
						   'header_id'    	=>  $header, 
						   'gl_id'		 	=>   '175',
						   'debit'         	=>  $get_data->discount_total,
						    'created_at'     	=>  $current, 
						   'cost_center_id' 	=> '1',
						   'is_approve'  	=> 	'1',
						   'post_reference' 	=> $get_data->return_refrence_no .'/'. $j_e_date .'/'. 'EFRIS Credit Note',
					   );  
					   DB::table('tbl_journal_entry_details')->insert($data8); 
				   }

					if($get_data->net_total_amount>0){
					$data8=array(
						'header_id'    	=>  $header, 
						'gl_id'		 	=>   $gl_master->revenu_gl,
						'debit'         	=>  $get_data->net_total_amount, 
						'created_at'     	=>  $current, 
						'cost_center_id' 	=> '1',
						'is_approve'  	=> 	'1',
						'post_reference' 	=> $get_data->return_refrence_no .'/'. $j_e_date .'/'. 'EFRIS Credit Note',
					);  
					DB::table('tbl_journal_entry_details')->insert($data8);
					$total_credits += $get_data->net_total_amount;
					 
					    if(("$total_debits")==("$total_credits")){ 
  
						DB::commit();
						return redirect(route('efris_credit_note_list'))->with('successMessage',' Credit Note Stock updated Successfully');
  
					  }else{ 
						  DB::rollback();
						return redirect(route('efris_credit_note_list'))->with('alertMessage','Credit Note not save because Debit and Credit value is not same!');   
					  }   

					  DB::commit();
					  return redirect(route('efris_credit_note_list'))->with('successMessage','Credit Note save successfully');
    
				  }else{
					  DB::rollback();
					  return redirect(route('efris_credit_note_list'))->with('alertMessage'," Paid amount less than 0!");
	  			  }
	  
			  }else{
				  DB::rollback();
				  return redirect(route('efris_credit_note_list'))->with('alertMessage'," Customer doesn't have GL.");
  			  }
  
		  //CREDIT NOTE ENTRY END



		}else{
			DB::rollback();
			return redirect(route('efris_credit_note_list'))->with('alertMessage',' Credit Note not save because Debit GL and Credit GL Id not issue!');
		} 
		}else{
		DB::commit();
			return redirect(route('efris_credit_note_list'))->with('successMessage',' Credit Note Stock updated Successfully');

		} 
		}catch (\Exception $exception) {
		DB::rollback();
		// dd($exception);
		return redirect(route('efris_credit_note_list'))->with('alertMessage', " something went wrong, please try again.");

		}catch (\Throwable $exception) {
		DB::rollback();   
		return redirect(route('efris_credit_note_list'))->with('alertMessage', " something went wrong, please try again.");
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
