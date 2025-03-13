<?php

namespace App\Http\Controllers;
use App\Models\CurrencyTypeModel;
use App\Models\WarehouseModel;
use App\Models\ManageCodeModel;
use App\Models\MaterialMasterModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\CustomerModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\RouteModel;
use App\Models\UserModel;
use App\Models\TradingCenterModel;
use App\Exports\CompanyCounterExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\LoginDetailsModels;
use Yajra\Datatables\Datatables;
use PDF;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
 
class CompanyCounterSalesController extends Controller
{ 
  public function sales_approved($id)
	{   
		 
		DB::beginTransaction();
		try{ 


			$current = Carbon::now();
		  $user_id=Session::get('user_id');			
		  $login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
			'tbl_company.menu_id','tbl_user.company_id')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
		
		  $check_approval_id =DB::table('tbl_route_invoice_header')
			->leftJoin('tbl_user', 'tbl_route_invoice_header.approved_by', '=', 'tbl_user.id')
			->select('tbl_route_invoice_header.id','tbl_user.first_name')
			->where('tbl_route_invoice_header.id', $id)
			->where('tbl_route_invoice_header.status','Approved')
			->get()->first();
	  
			if(is_object($check_approval_id))
			 {
				DB::rollback();
				return ajax_response( false, [],'', 'Counter Sales Already Approved  By  '.$check_approval_id->first_name, $this->unauthorized);
 
			 }
		  
		  $invoice_header = DB::table('tbl_route_invoice_header')
				->select('tbl_route_invoice_header.*')
				->where('tbl_route_invoice_header.id',$id)
				->first();
 
		  $invoice_details = DB::table('tbl_route_invoice_details')
				->select('tbl_route_invoice_details.*')
				->leftjoin('tbl_material_master','tbl_route_invoice_details.material_code','=','tbl_material_master.id')
				->where('tbl_route_invoice_details.header_id',$id)
				->get();
			
            DB::table('tbl_route_invoice_header')
            ->where('tbl_route_invoice_header.id', '=', $id)
            ->update([ 'status' => 'Approved','approved_date' => $current, 'approved_by'  => $user_id]);

			foreach($invoice_details as $key=> $invoice_details_data){	
                            
			           $stock = DB::table('tbl_warehouse_stock')
							->where('tbl_warehouse_stock.warehouse_id',$invoice_header->warehouse_id)
							->where('tbl_warehouse_stock.material_id',$invoice_details_data->material_code)
							->get()->all();
                      
					  $count=count($stock);
					  
						if($count>0)
						{
							if($stock[0]->qty >= $invoice_details_data->base_qty)
							  { 
								// increamenting from 2nd warehouse
								$query = DB::table('tbl_warehouse_stock')
									->where('warehouse_id',$invoice_header->warehouse_id)
									->where('material_id','=',$invoice_details_data->material_code); 
									$query->decrement('qty',$invoice_details_data->base_qty);
							  }
							else
							  {
								DB::rollback();
								return redirect(route('company_counter_sales_list'))->with('alertMessage',"Oops!!!, Stock not available please contact user."); 
	
							  }   
					      }
					 }
				 
			   //finance data store in explode  Company_wise_menu() 
		  $finace = explode(',', $login_user->menu_id);  
      
		  //finance junral entry data store 
		   //start finance delivery
	  if(in_array("22", $finace))
		{ 
		     
		  $gl_master = DB::table('tbl_gl_master')
				->leftJoin('tbl_customer','tbl_gl_master.customer_gl','=', 'tbl_customer.id')
				->select('tbl_gl_master.id as cust_gl_id','tbl_gl_master.customer_gl','tbl_customer.revenu_gl') 
				->where('customer_gl',$invoice_header->cash_customer)
				->first();

		  $total_amount = 0;	
		  $total_amount = ($invoice_header->net_total_amount) + ($invoice_header->total_vat);
				    
		  //gl master customer id get in data insert    
			  $result = DB::table('tbl_journal_entry_header')
			      ->select('tbl_journal_entry_header.*')->get()->sortByDesc('id')->first(); 
             
			  if($result=='')
			  {
				  $getcode     = ManageCodeModel::where('id', 1)->first();
				  $last_codess = $getcode->journal_code;
			  }
			  else  
			  {
				  $getcode     = $result->journal_code; 
				  $last_codess = ++$getcode;
			  }
					  
			  $j_e_date         = date("Y-m-d");  
			  $date             = date_create($j_e_date); 
			  $total_debit 	    = 0;
			  $total_credit 	= 0;
  
			  //finance tbl j entery insert  
				  $data6=array(
					'journal_code'      	    =>	$last_codess,
					'journal_date'      	    =>  $current,
					'remark'				    =>	$invoice_header->remark,
					'currency'          	    => 	$login_user->currency_id,
					'company_id'        	    =>  $login_user->company_id, 
					'total_dr'       		    =>  $invoice_header->total_invoice_value, 
					'total_cr'          	    =>  $total_amount,
				//	'warehouse_id'          	=>  $invoice_header->warehouse_id, 
					'created_at'        	    => 	$current,
					'entered_by'        	    => 	$user_id,
					'approved_by'     	        =>  $user_id, 
					'approved_date'			    =>  $current,
					'status'		            =>	'approved',
					'transaction_code'   	    => 	$invoice_header->counter_sales_code,
					'transaction_id'			=>	$id,
					'transaction_source' 	    =>	'Order Management Counter Sales Delivery', 
					'created_user'              =>  $user_id, 
				  ); 

				  $header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
				   
				  //updated in credit tbl 
				  DB::table('tbl_route_invoice_header')
				  ->where('id',$id)  
				  ->update(['counter_sales_dil_jv_id'          => $header, 
				  'counter_sales_dil_jv_code'      			   => $last_codess,
				  'counter_sales_dil_jv_date'    			   => $current]); 
                 
				  if($invoice_header->total_invoice_value>0){
				  $data7=array(
					'header_id'    		    =>  $header, 
					'gl_id'		 		    =>  '66',
					'debit' 		 		=>  $invoice_header->total_invoice_value,
					'created_at'     		=>  $current, 
				//	'warehouse_id'          	=>  $invoice_header->warehouse_id, 
					'cost_center_id'	 	=> 	'1',
					'is_approve'  	        => 	'1',
					'post_reference' 		=> 	$invoice_header->counter_sales_code .'/'. $j_e_date .'/'. 'Order Management Counter Sales Delivery',
				  );  

				  DB::table('tbl_journal_entry_details')->insert($data7);
				  $total_debit += $invoice_header->total_invoice_value; 
                   
				  } 
				 
				  if($total_amount>0){
				  $data8=array(
					  'header_id'    	=>  $header, 
					  'gl_id'		 	=>  '15',
					  'credit'         	=>  $total_amount,
					  'debit' 		 	=>  null,
					  'created_at'     	=>  $current, 
					//  'warehouse_id'          	=>  $invoice_header->warehouse_id, 
					  'cost_center_id' 	=>  '1',
					  'is_approve'  	=> 	'1',
					  'post_reference' 	=>  $invoice_header->counter_sales_code .'/'. $j_e_date .'/'. 'Order Management Counter Sales Delivery',
				  );  

				  DB::table('tbl_journal_entry_details')->insert($data8);
				  $total_credit += $total_amount;

				  }
				 //end finance delivery
		  
				  }
				else
				  {
					DB::rollback();
					return redirect(route('company_counter_sales_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again. Finance");
					
				  }


				//invoice finance start
				 //finance junral entry data store 
			if(in_array("22", $finace)){ 
   
				$gl_master = DB::table('tbl_gl_master')
					->leftJoin('tbl_customer','tbl_gl_master.customer_gl','=', 'tbl_customer.id')
					->select('tbl_gl_master.id as cust_gl_id','tbl_gl_master.customer_gl','tbl_customer.revenu_gl') 
					->where('tbl_gl_master.customer_gl','=', $invoice_header->cash_customer)
					->first();
		
				$total_amount_inv = 0;	
				$total_amount_inv = ($invoice_header->net_total_amount) + ($invoice_header->total_vat);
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
					$total_debit 	= 0;
					$total_credit 	= 0;
	   
					//finance tbl j entery insert  
						$data99=array(
							'journal_code'      	=>	$last_codess,
							'journal_date'      	=>  $current,
							'remark'				=>	$invoice_header->remark,
							'currency'          	=> 	$login_user->currency_id,
							'company_id'        	=>  $login_user->company_id, 
							'total_dr'       		=>  $invoice_header->total_invoice_value, 
							'total_cr'          	=>  $total_amount_inv,
						//	'warehouse_id'          	=>  $invoice_header->warehouse_id, 
							'created_at'        	=> 	$current,
							'entered_by'        	=> 	$user_id,
							'approved_by'     	    =>  $user_id, 
							'approved_date'			=>  $j_e_date,
							'status'		        =>	'approved',
							'transaction_code'   	=> 	$invoice_header->counter_sales_code,
							'transaction_id'	    =>	$id,
							'transaction_source' 	=>	'Order Management Counter Sales Invoice ',
							'created_user'          =>  $user_id, 
				    
						); 

						$header =DB::table('tbl_journal_entry_header')->insertGetId($data99);   
					
						//updated in credit tbl 
						DB::table('tbl_route_invoice_header')
						->where('id',$id)  
						->update(['counter_sales_invo_jv_id'          => $header, 
						'counter_sales_invo_jv_code'                  => $last_codess,
						'counter_sales_invo_jv_date'                  => $current]); 
							
						if($invoice_header->total_invoice_value>0){
						$data7=array(
							'header_id'    		    => $header, 
							'gl_id'		 		    => $gl_master->cust_gl_id,
							'debit' 		 		=> $invoice_header->total_invoice_value,
							'created_at'     		=> $current, 
							//'warehouse_id'          	=>  $invoice_header->warehouse_id, 
							'cost_center_id'	 	=> '1',
							'is_approve'  	        => '1',
							'post_reference'        => $invoice_header->counter_sales_code .'/'. $j_e_date .'/'. 'Order Management Counter Sales Invoice',
						);  
						 DB::table('tbl_journal_entry_details')->insert($data7);
						 
						} 
						 $total_debit += $invoice_header->total_invoice_value;
	
						 if($invoice_header->total_vat>0){
							$data8=array(
								'header_id'    	    =>  $header, 
								'gl_id'		 	    =>  '46',
								'credit'         	=>  $invoice_header->total_vat,
								'debit' 		 	=>  null,
								'created_at'     	=>  $current, 
							//	'warehouse_id'          	=>  $invoice_header->warehouse_id, 
								'cost_center_id' 	=>  '1',
								'is_approve'  	    => 	'1',
							    'post_reference'    =>  $invoice_header->counter_sales_code .'/'. $j_e_date .'/'. 'Order Management Counter Sales Invoice',
							);  
							 DB::table('tbl_journal_entry_details')->insert($data8);
							 $total_credit += $invoice_header->total_vat;
						}
						 
						if($invoice_header->net_total_amount>0){
						$data8=array(
							'header_id'    	    =>  $header, 
							'gl_id'		 	    =>  $gl_master->revenu_gl,
							'credit'         	=>  $invoice_header->net_total_amount,
							'debit' 		 	=>  null,
							'created_at'     	=>  $current, 
							//'warehouse_id'          	=>  $invoice_header->warehouse_id, 
							'cost_center_id' 	=>  '1',
							'is_approve'  	    =>  '1',
							'post_reference'    =>  $invoice_header->counter_sales_code .'/'. $j_e_date .'/'. 'Order Management Counter Sales Invoice',
						);  
                        
						 DB::table('tbl_journal_entry_details')->insert($data8);
						 $total_credit += $invoice_header->net_total_amount;
					}
					if(("$total_debit")==("$total_credit"))
					  {
                       
						DB::commit();
					    return ajax_response( true, [],'', 'Counter Sales Approved save successfully', $this->success);

					  }
					else
					 { 
                        
						DB::rollback();
					    return ajax_response(false, [],'', 'Counter Sales Approved not save because Debit and Credit value is not same!', $this->unauthorized );

					 }  
						DB::commit();
                        return ajax_response( true, [],'', 'Counter Sales Approved save successfully', $this->success);

				  }
				  else
				    {
                         
						DB::rollback();
					    return ajax_response(false, [],'', "Oops!!!, Customer doesn't have GL", $this->unauthorized );

					} 
			  }
			  else
			   {
                 
				  DB::rollback();
				  return ajax_response(false, [],'', "Oops!!!, something went wrong, please try again. Finance", $this->unauthorized );

			   }
			//invoice finance end

		}
		catch (\Exception $exception)
		 {
           
			DB::rollback(); 
			
            return ajax_response(false, [],'', "Customer doesn't have GL.", $this->unauthorized );
		   
		 }
		catch (\Throwable $exception)
		 {   
             
			DB::rollback();
			
            return ajax_response(false, [],'', "Oops!!!, something went wrong, please try again.", $this->unauthorized );
		   
		 } 


	 } 


	  public function get_distiributor_id_hidden($warehouse_hidden) 
		       {					 
			     $get_data=DB::table('tbl_warehouse') 
				  ->select('tbl_warehouse.id','tbl_warehouse.distributor')
				  ->where('tbl_warehouse.status', '=', 'active')
				   //->where('tbl_warehouse.warehouse_type', '=', '1')
				  ->where('tbl_warehouse.id',$warehouse_hidden)
				  ->orderBy('tbl_warehouse.id','desc') 
				  ->get()->first();				
				  // echo $get_data->warehouse_id.'-'.$get_data->warehouse_name.'-'.$get_data->warehouse_code;	  
				  echo ($get_data != null ? $get_data->distributor : '');   
		        } 


		 public function get_payment_gl_collection_add_row()
		 {		 
			$payment_gl = DB::table('tbl_gl_master')
				->select('tbl_gl_master.id','tbl_gl_master.gl_code','tbl_gl_master.gl_name') 
				->Where('tbl_gl_master.account_sub_group', 5) 
				->get(); 
				?>
				<option  value="">     </option>
				<?php
			foreach($payment_gl as $spare)
			 {
				?>
				<option value="<?php echo $spare->id ?>" > <?php echo $spare->gl_code.' - '.$spare->gl_name ?> </option>					

				<?php		
			 }
		 } 

	 public function sales_rejected($id,$reason_name)
	  {
           
		DB::beginTransaction();
		try{ 
             
				$current = Carbon::now();
				$user_id=Session::get('user_id');			
				$login_user = DB::table('tbl_user')
					->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
					->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
					->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
					'tbl_company.menu_id','tbl_user.company_id')
					->where('tbl_user.id', '=', $user_id)
					->get()->first();

				$check_approval_id =DB::table('tbl_route_invoice_header')
					->leftJoin('tbl_user', 'tbl_route_invoice_header.cancel_by', '=', 'tbl_user.id')
					->select('tbl_route_invoice_header.id','tbl_user.first_name')
					->where('tbl_route_invoice_header.id', $id)
					->where('tbl_route_invoice_header.status','Rejected')
					->get()->first();
		  
				if(is_object($check_approval_id))
				 {
					DB::rollback();
					return ajax_response( false, [],'', 'Counter Sales Already Rejected  By  '.$check_approval_id->first_name, $this->unauthorized);
	 
				 }

			DB::table('tbl_route_invoice_header')
			->where('tbl_route_invoice_header.id', '=', $id)
			->update([ 'status' => 'Rejected','cancel_date' => $current, 'cancel_by'  => $user_id,'reason'=>$reason_name]);
 
			 DB::commit();
			 return ajax_response( true, [],'', 'Counter Sales Rejected save successfully', $this->success);
							
		}
		catch (\Exception $exception)
		 {
           
			 DB::rollback(); 
		     return ajax_response(false, [],'', "Oops!!!, something went wrong, please try again.", $this->unauthorized );
		  
		 }
		catch (\Throwable $exception)
		 {   
             
			 DB::rollback();
             return ajax_response(false, [],'', "Oops!!!, something went wrong, please try again.", $this->unauthorized );
		 } 

	 }

   public function list(Request $request)
	{	
	
		$where='';
		$details = new LoginDetailsModels;
		$login_details = $details->login_details();
		$warehouse = explode(",",$login_details['warehouse_id']);
		$route = explode(",",$login_details['route_id']);
		$role=login_role_info();
       
			
		 
		if($role->is_route_access==1)
		{		
			$warehouseIds = explode(',', $role->warehouse_id);
			$warehouse=WarehouseModel::whereIn('id', $warehouseIds)->where('status', 'active')->orderByDesc('id')->get(); 
		 
		}else{
			$warehouse =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type', [0,1])->OrderByDesc('id')->get();

		} 
		$payment_gl = DB::table('tbl_gl_master')
			->select('tbl_gl_master.id','tbl_gl_master.gl_code','tbl_gl_master.gl_name') 
			->Where('tbl_gl_master.account_sub_group', 5) 
		    ->get(); 

			return view('Company_Transaction.company_counter_sales_list',compact('warehouse','login_details','payment_gl')); 
	}
	
	public function company_countersales_list_ajax(Request $request)
     {
	  if($request->ajax()) 
	   {
 
			$role = login_role_info();
			$current_date = date("Y-m-d");
			$get_data = DB::table('tbl_route_invoice_header as riheader')
				->leftJoin('tbl_warehouse', 'riheader.warehouse_id', '=', 'tbl_warehouse.id')
				->leftJoin('tbl_customer', 'riheader.cash_customer', '=', 'tbl_customer.id')
				->leftJoin('tbl_currency_type', 'riheader.currency_id', '=', 'tbl_currency_type.id')
				->select('riheader.created_at', 'riheader.*', 'tbl_warehouse.warehouse_code', 'tbl_warehouse.warehouse_name', 'tbl_currency_type.currency_notation', 'tbl_customer.customer_name')
				->where('riheader.is_counter', '=', '1');
		
			if (count($request->all()) < 1) {
				$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.invoice_date,'%Y-%m-%d'))"), [$current_date, $current_date]);
			}
		
			if ($request->fromdate != '' && $request->todate != '') {
				$get_data->whereBetween(DB::raw("(STR_TO_DATE(riheader.invoice_date,'%Y-%m-%d'))"), [$request->fromdate, $request->todate]);
			} else{			
				$get_data->orderby(DB::raw('case when `collection_status` LIKE "%Pending%" then 1 when `collection_status` LIKE "%Partial%" then 2 when `collection_status` LIKE "%Paid%" then 3 else 4 end'));
			 } 
		
			if ($request->warehouse != '') {
				$get_data->where('riheader.warehouse_id', $request->warehouse);
			}
		
			if ($role->is_route_access == 1) {
				$warehouseIds = explode(',', $role->warehouse_id);
				$get_data->whereIn('riheader.warehouse_id', $warehouseIds);
			}
		
			$get_filtered_datas = $get_data->orderBy('riheader.id', 'desc')->get()->all(); 
			  
			$array_data=array();
		foreach($get_filtered_datas as $key=>$row)
		 {
				$array_data[$key]['counter_sales_code']    			= $row->counter_sales_code;
				$array_data[$key]['invoice_date']    				= date("d M Y g:i A", strtotime($row->created_at));
				$array_data[$key]['warehouse_id']      				= $row->warehouse_name;
				$array_data[$key]['customer_name']      		    = $row->customer_name;
				$array_data[$key]['invoice_total'] 	 				= $row->currency_notation .' '.number_format($row->total_invoice_value,2);
				$array_data[$key]['id']         					= $row->id;
				$array_data[$key]['status']         			    = $row->status;	
				$array_data[$key]['collection_status']         	    = $row->collection_status;	
				$array_data[$key]['remark']         			    = ucfirst($row->remark);
				if($row->collection_status=='Pending')
				 {
					$array_data[$key]['amount']         		    = $row->total_invoice_value;
				 }
				if($row->collection_status=='Partial')
				 {
					$array_data[$key]['amount']         		    = $row->remaining_collection;
				 }
				 
		 } 

     
		return Datatables::of($array_data)
		->addColumn('action', function ($array_data) {
		$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"><a class="dropdown-item" href="company_counter_sales_view/' .$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> ';
 
		 if($array_data['status']=='Approved')
		 {
			
			$edit_button .= '<button class="dropdown-item collec-button" data-toggle="modal" data-target="#myModal" data-id="'.$array_data['id'].'-'.$array_data['amount'].'"><i id="cole_id" class="fas fa-eye" aria-hidden="true"> Collection</i></button>';
		 }
		if($array_data['status']=='Pending')
		 {
			
			$edit_button .= '<a class="dropdown-item" href="company_counter_sales_edit/' .$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> Edit </i> </a>';
		 }
		 $edit_button .='<a class="dropdown-item" href="company_counter_sales_export/' .$array_data['id']. '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a><a class="dropdown-item" href="company_counter_sales_pdf/' .$array_data['id']. '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a></ul>  </div>';
		

		return $edit_button;
		})
		->rawColumns(['action'])
		->make(true);

		}	
    }

	public function company_counter_invoice_value(Request $request)
	{       
		    
		DB::beginTransaction();
		try{ 

			$current = Carbon::now();
			$user_id=Session::get('user_id');			
			$login_user = DB::table('tbl_user')
				  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
				  'tbl_company.menu_id','tbl_user.company_id')
				  ->where('tbl_user.id', '=', $user_id)
				  ->get()->first();

			$check_approval_id =DB::table('tbl_route_invoice_header')
				  ->leftJoin('tbl_user', 'tbl_route_invoice_header.approved_by', '=', 'tbl_user.id')
				  ->select('tbl_route_invoice_header.id','tbl_user.first_name')
				  ->where('tbl_route_invoice_header.id', $request->counter_sales_id)
				  ->where('tbl_route_invoice_header.collection_status','Paid')
				  ->get()->first();
				
				  if(is_object($check_approval_id))
				   {
					  DB::rollback();
					  
					  return ajax_response( false, [],'', 'Counter Sales Already Collected
					  By  '.$check_approval_id->first_name, $this->unauthorized);
	  
	  
				   }
 
			 
		 $invoice_header = DB::table('tbl_route_invoice_header')
			->select('tbl_route_invoice_header.*')
			->where('tbl_route_invoice_header.id',$request->counter_sales_id)
			->first();
			 
			  
		      DB::table('tbl_route_invoice_header')
			    ->where('id',$invoice_header->id)
			    ->update(['paid_collection'  => $invoice_header->paid_collection + $request->row_amount_total,
				'remaining_collection'  => $request->remaining_collection]
			    );
 
			$invoice_header_data = DB::table('tbl_route_invoice_header')
				->select('tbl_route_invoice_header.*')
				->where('tbl_route_invoice_header.id',$request->counter_sales_id)
				->first();
     
			 if(number_format($invoice_header_data->remaining_collection)!="0")
			  {
                 
				 DB::table('tbl_route_invoice_header')->where('id',$invoice_header_data->id)->update(['collection_status' => 'Partial']);
			  }
			else
			  {
				 
				 DB::table('tbl_route_invoice_header')->where('id',$invoice_header_data->id)->update(['collection_status' => 'Paid',
				 'status'  => 'Collected']);
              } 

			 
                   $details=array(
						'header_id'             => $invoice_header_data->id,
						'paid_collection'       => $request->row_amount_total,
						'remaining_collection'  => $invoice_header_data->remaining_collection,
						'total_collection'      => $invoice_header_data->collection_outstanding,
						'created_user'          => $user_id,
						'created_at'            => $current,
				   );

				   DB::table('tbl_counter_collection_details')->insertGetId($details);
			  
		   //finance data store in explode  Company_wise_menu() 
		  $finace = explode(',', $login_user->menu_id);  
      
		  //finance junral entry data store 
		   //start finance delivery
		  if(in_array("22", $finace))
		   { 
		     
			$gl_master = DB::table('tbl_gl_master')
				->leftJoin('tbl_customer','tbl_gl_master.customer_gl','=', 'tbl_customer.id')
				->select('tbl_gl_master.id as cust_gl_id','tbl_gl_master.customer_gl','tbl_customer.revenu_gl') 
				->where('customer_gl',$invoice_header->cash_customer)
				->first();
	 
		  //gl master customer id get in data insert    
			  $result = DB::table('tbl_journal_entry_header')
			      ->select('tbl_journal_entry_header.*')->get()->sortByDesc('id')->first(); 
             
			  if($result=='')
			   {
				  $getcode     = ManageCodeModel::where('id', 1)->first();
				  $last_codess = $getcode->journal_code;
			   }
			  else  
			   {
				  $getcode     = $result->journal_code; 
				  $last_codess = ++$getcode;
			   }
					  
				$j_e_date         = date("Y-m-d");  
				$date             = date_create($j_e_date); 
				$total_debit 	    = 0;
				$total_credit 	= 0;
			 
			  //finance tbl j entery insert  
				  $data6=array(
						'journal_code'      	    =>	$last_codess,
						'journal_date'      	    =>  $j_e_date,
						'remark'				    =>	$invoice_header->remark,
						'currency'          	    => 	$login_user->currency_id,
						'company_id'        	    =>  $login_user->company_id, 
						'total_dr'       		    =>   $request->amount, 
						'total_cr'          	    =>   $request->amount,
						'created_at'        	    => 	$current,
						'entered_by'        	    => 	$user_id,
						'approved_by'     	        =>  $user_id, 
					//	'warehouse_id'          	=>  $invoice_header->warehouse_id, 
						'approved_date'			    =>  $j_e_date,
						'status'		            =>	'approved',
						'transaction_code'   	    => 	$invoice_header->counter_sales_code,
						'transaction_id'			=>	$request->counter_sales_id,
						'transaction_source' 	    =>	'Order Management Counter Collection', 
						'created_user'              =>  $user_id, 
				  ); 

				  $header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
				   
				  //updated in credit tbl 
				  DB::table('tbl_route_invoice_header')
				  ->where('id',$request->counter_sales_id)  
				  ->update(['counter_sales_dil_jv_id'     => $header, 
							'counter_sales_dil_jv_code'   => $last_codess,
							'counter_sales_dil_jv_date'   => $j_e_date]); 
					 
		$gl_ids                       = explode(",",$request->payment_gl);
		$gl_amount                    = explode(",",$request->amount);

		 	if($gl_ids > 0)
			 {
			   foreach($gl_ids as $i =>$gl_details)
			    { 			
                 
					$data7=array(
						'header_id'    		    =>  $header, 
						'gl_id'		 		    =>  $gl_master->cust_gl_id,
						'debit' 		 		=>  null,
						'credit'         	    =>  $gl_amount[$i],
						'created_at'     		=>  $current, 
					//	'warehouse_id'          	=>  $invoice_header->warehouse_id, 
						'cost_center_id'	 	=> 	'1',
						'is_approve'  	        => 	'1',
						'post_reference' 		=> 	$invoice_header->counter_sales_code .'/'. $j_e_date .'/'. 'Order Management Counter Collection',
					);  
					DB::table('tbl_journal_entry_details')->insert($data7);
				   
					$data8=array(
						'header_id'    	=>  $header, 
						'gl_id'		 	=>  $gl_details,
						'credit'         	=>  null,
						'debit' 		 	=>  $gl_amount[$i],
						'created_at'     	=>  $current, 
					//	'warehouse_id'          	=>  $invoice_header->warehouse_id, 
						'cost_center_id' 	=>  '1',
						'is_approve'  	=> 	'1',
						'post_reference' 	=>  $invoice_header->counter_sales_code .'/'. $j_e_date .'/'. 'Order Management Counter Collection',
					);  

				  DB::table('tbl_journal_entry_details')->insert($data8);
				  
				}
			 }
				 
				 //end finance delivery
				DB::commit();
				return ajax_response( true, [],'', 'Counter Sales Callection save successfully', $this->success);

			}
			else
			{
				DB::rollback();
				return ajax_response(false, [],'', "Oops!!!, something went wrong, please try again. Finance", $this->unauthorized );

			}

			 }
			catch (\Exception $exception)
			 {
           
				DB::rollback(); 
				 
			    return ajax_response(false, [],'', "Customer doesn't have GL.", $this->unauthorized );
			   
			 }
			catch (\Throwable $exception)
			 {   
				 
				DB::rollback();
				return ajax_response(false, [],'', "Oops!!!, something went wrong, please try again.", $this->unauthorized );
			   
			 } 
	}


   public function add()
	{  
		 
		$role=login_role_info();
		 
        // $distibutor =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_type','=',2);  	
		$user_id=Session::get('user_id');	  
		$result = DB::table('tbl_route_invoice_header')
		->select('tbl_route_invoice_header.counter_sales_code')->where('is_counter', '=', '1')->orderBy('id','desc')->first();
		
	   if($result=='')
		 {
			 
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->counter_sales_code;
		 }
	   else
	     {
		    $getcode = $result->counter_sales_code; 
		    $last_code = ++$getcode;
	     }
		 
		 if($role->is_route_access==1)
				{
					$distibutor =CustomerModel::where('status', '=', 'active')->OrderByDesc('id')->where('customer_type','=',2)->whereIn('id',explode(",",$role->distributor_id))->get(); 
				}
				else{
					$distibutor =CustomerModel::where('status', '=', 'active')->OrderByDesc('id')->where('customer_type','=',2)->get(); 
				}

		 // $material =MaterialMasterModel::all()->sortByDesc('id')->where('material_types_id', '=', 3)->where('status', '=', 'active');
		  $material = MaterialMasterModel::where('unit_price', '>', 0) 
					->where('status', '=', 'active')
					->where('material_types_id', '=', 3)
					->orderBy('id', 'desc') // Replace 'asc' with 'desc' for descending order
					->get();
					 
		 // $warehouse =WarehouseModel::where('status', '=', 'active')->OrderByDesc('id')->get(); 
		  if($role->is_route_access==1)
		  { 
			$warehouseIds = explode(',', $role->warehouse_id);
			$warehouse=WarehouseModel::whereIn('id', $warehouseIds)->where('status', 'active')->orderByDesc('id')->get();
			 // $warehouse=WarehouseModel::all()->sortByDesc('id')->where('warehouse_type', '=', 1)->whereIn('id', '=', $role->warehouse_id)->where('status', '=', 'active');
		  }else{
			  $warehouse =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type', [0,4])->OrderByDesc('id')->get();
		  } 
		   
		 $tbl_customer=DB::table('tbl_customer')
            ->leftJoin('tbl_customer_type', 'tbl_customer.customer_type', '=', 'tbl_customer_type.id')
            ->Select('tbl_customer.customer_code','tbl_customer.id','tbl_customer.customer_name','tbl_customer_type.id as cust_type_id','tbl_customer_type.customer_type_name') 
            ->whereIn('tbl_customer_type.id',[46,3])
            ->where('tbl_customer.status','active')
            ->get();
		  
		    $login_user = DB::table('tbl_user')
		 ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		 ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		 ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
		 ->where('tbl_user.id', '=', $user_id)
		 ->get()->first();
		 //dd($login_user);
	 
		 return view('Company_Transaction.company_counter_sales',compact('last_code','material','login_user','distibutor','tbl_customer','warehouse'));
	 }

	 public function edit($id)
	   {
		$role=login_role_info();

		$user_id=Session::get('user_id');	  
		$result = DB::table('tbl_route_invoice_header')
		->select('tbl_route_invoice_header.*')->where('is_counter', '=', '1')->where('id',$id)->get()->sortByDesc('id')->first();
	  
		if($role->is_route_access==1)
		{
			$distibutor =CustomerModel::where('status', '=', 'active')->OrderByDesc('id')->where('customer_type','=',2)->whereIn('id',explode(",",$role->distributor_id))->get(); 
		}
		else{
			$distibutor =CustomerModel::where('status', '=', 'active')->OrderByDesc('id')->where('customer_type','=',2)->get(); 
		}

		  
		  $material = MaterialMasterModel::where('unit_price', '>', 0) 
		  ->where('status', '=', 'active')
		  ->where('material_types_id', '=', 3)
		  ->orderBy('id', 'desc') // Replace 'asc' with 'desc' for descending order
		  ->get();
		  //$warehouse =WarehouseModel::where('status', '=', 'active')->OrderByDesc('id')->get(); 
		  if($role->is_route_access==1)
		  {  
			$warehouseIds = explode(',', $role->warehouse_id);
			$warehouse=WarehouseModel::whereIn('id', $warehouseIds)->where('status', 'active')->orderByDesc('id')->get();
		  }else{
			  $warehouse =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type', [0,4])->OrderByDesc('id')->get();
		  } 
		   
		  $tbl_customer=DB::table('tbl_customer')
            ->leftJoin('tbl_customer_type', 'tbl_customer.customer_type', '=', 'tbl_customer_type.id')
            ->Select('tbl_customer.customer_code','tbl_customer.id','tbl_customer.customer_name','tbl_customer_type.id as cust_type_id','tbl_customer_type.customer_type_name') 
            ->whereIn('tbl_customer_type.id',[46,3])
            ->where('tbl_customer.status','active')
            ->get();
		   
		  $login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
          
		  $detail=DB::table('tbl_route_invoice_details')
		          ->select('tbl_route_invoice_details.*','tbl_material_master.material_name','tbl_unit_of_measurement.uom_name',
				  'tbl_unit_of_measurement.unit_notation')
				  ->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
				  ->leftJoin('tbl_unit_of_measurement', 'tbl_route_invoice_details.uom_id', '=', 'tbl_unit_of_measurement.id')
                  ->where('tbl_route_invoice_details.header_id',$id)->get();
             
		return view('Company_Transaction.company_counter_sales_edit',compact('material','login_user','distibutor','tbl_customer','warehouse','result','detail'));
	 }     
	
    public function get_material_price_outlets($id,$val)
	 {
 
        $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
  
			   $alt_uom = explode(",",$material->alt_uom);
			   
			   $key = array_search($id, $alt_uom);
			   
			   $alt_unit_price = explode(",",$material->alt_unit_price);
		//dd($alt_unit_price,$id,$val); 
				echo $alt_unit_price[$key]; 
	 }
	
	public function save1(Request $request)
	 { 
	        
		DB::beginTransaction();
		try{ 
			
			$current = Carbon::now();
		  $user_id=Session::get('user_id');			
		 $login_user = DB::table('tbl_user')
		  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
		  'tbl_company.menu_id','tbl_user.company_id')
		  ->where('tbl_user.id', '=', $user_id)
		  ->get()->first();
		
				 $data3=array(
					          'distibutor_id'            =>  $request->distiributor_id_hidden,  
							  'counter_sales_code'       =>  $request->counter_sales_code,
							  'currency_id'              =>  $login_user->currency_id,
							  'customer_name'            =>  $request->distributor,  
							  'warehouse_id'             =>  $request->warehouse,
							  'remark'                   =>  $request->comment,
							  'invoice_date'             =>  $current,
							  'cash_customer'            =>  $request->cash_customer,
							  'is_counter'               =>  $request->is_counter,
							  'total_gross'              =>  $request->gross_amount_totali,
							  'total_vat'                =>  $request->vat_amount_totali,
							  'net_total_amount'         =>  $request->net_amount_totali,
							  'total_invoice_value'      =>  $request->invoice_amount_totali,
							  'created_at'               => $current,
							  'created_user'             =>  $user_id, 
				              'company_id'               =>  $login_user->company_id,
							 ); 
				 
			$header_id =DB::table('tbl_route_invoice_header')->insertGetId($data3);
		 
			if(count($request->material_name)>0)
		      { 
			   foreach($request['material_name'] as $key => $n)
			     { 
				  if($request->quantity[$key ]!='') 
				    {
					 $data2=array(
					 'material_code'   => $request->material_name[$key],
					 'header_id'       =>$header_id,
					 'uom_id'          => $request->uom[$key ],
					 'unite_price'     => $request->price[$key ],
					 'gross_total'     => $request->gross[$key ],
					 'vat'             => $request->vat[$key ],
					 'total'           => $request->total[$key ],
					 'net_amount'      => $request->net_amount[$key ],
					 'quantity'        => $request->quantity[$key ],
					 'base_qty'        => $request->packing_size[$key ],
					 'created_at'      => $current,
					 );
					// dd($data2);
					 DB::table('tbl_route_invoice_details')->insert($data2);
					  
					 /* stock movement functionality start from here */
						 	//  $stock = DB::table('tbl_outlet_stock_warehouse')
							// 		  ->where('tbl_outlet_stock_warehouse.warehouse_id','=',$request->warehouse)
							// 		  ->where('tbl_outlet_stock_warehouse.outlet_warehouse_id','=',$request->outlet)
							// 		  ->where('tbl_outlet_stock_warehouse.material_id','=',$request->material_name[$key])
							// 		  ->get()->all();
							// 		 $count=count($stock);
							// 		  if($count>0)
							// 		  {
							// 			  // reducing stock from warehouse
							// 			  $query = DB::table('tbl_outlet_stock_warehouse')
							// 		              ->where('tbl_outlet_stock_warehouse.warehouse_id','=',$request->warehouse)
							// 		              ->where('tbl_outlet_stock_warehouse.outlet_warehouse_id','=',$request->outlet)
							// 			          ->where('material_id','=',$request->material_name[$key]);
							// 			          $query->decrement('qty',$request->packing_size[$key]);
							// 		  }	 

							$stock = DB::table('tbl_warehouse_stock')
							->where('tbl_warehouse_stock.warehouse_id','=',$request->warehouse)
							->where('tbl_warehouse_stock.material_id','=',$request->material_name[$key])
							->get()->all();
							$count=count($stock);
							if($count>0)
							{
							 if($stock[0]->qty >= $request->packing_size[$key])
							 { 
							// increamenting from 2nd warehouse
							$query = DB::table('tbl_warehouse_stock')
							->where('warehouse_id',$request->warehouse)
							->where('material_id','=',$request->material_name[$key]); 
							 $query->decrement('qty',$request->packing_size[$key]);
						   }
						   else{
							 DB::rollback();
							 return redirect(route('company_counter_sales_list'))->with('alertMessage',"Oops!!!, Stock not available please contact user."); 

							// break;  

						     }   
					      }
					 
				    } 
                 } 
	         }
			   
			   //finance data store in explode  Company_wise_menu() 
		  $finace = explode(',', $login_user->menu_id);  
  
		  //finance junral entry data store 
		   //start finance delivery
		  if(in_array("22", $finace)){ 
		  
		  $gl_master = DB::table('tbl_gl_master')
		  ->leftJoin('tbl_customer','tbl_gl_master.customer_gl','=', 'tbl_customer.id')
		  ->select('tbl_gl_master.id as cust_gl_id','tbl_gl_master.customer_gl','tbl_customer.revenu_gl') 
		  ->where('customer_gl','=', $request->cash_customer)
		  ->first();
		 
		// dd($gl_master);
		  $total_amount = 0;	
		  $total_amount = ($request->net_amount_totali) + ($request->vat_amount_totali);
				 // dd($total_amount);  
		  //gl master customer id get in data insert    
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
				  'journal_code'      	    =>	$last_codess,
				  'journal_date'      	    =>  $current,
				  'remark'				    =>	$request->comment,
				  'currency'          	    => 	$login_user->currency_id,
				  'company_id'        	    =>  $login_user->company_id, 
				  'total_dr'       		    =>  $request->invoice_amount_totali, 
				  'total_cr'          	    =>  $total_amount,
				  'created_at'        	    => 	$current,
				  'entered_by'        	    => 	$user_id,
				  'approved_by'     	    =>  $user_id, 
				  'approved_date'			=>  $current,
				  'status'		            =>	'approved',
				  'transaction_code'   	    => 	$request->counter_sales_code,
				  'transaction_id'			=>	$header_id,
				  'transaction_source' 	    =>	'Order Management Counter Sales Delivery', 
				  'created_user'            =>  $user_id, 
				  
				  ); 
				// dd($data6 );  
				  $header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
			  
				  //updated in credit tbl 
				  DB::table('tbl_route_invoice_header')
				  ->where('id',$header_id)  
				  ->update(['counter_sales_dil_jv_id'          => $header, 
				  'counter_sales_dil_jv_code'      			   => $last_codess,
				  'counter_sales_dil_jv_date'    			   => $current]); 
					   
				  if($request->invoice_amount_totali>0){
				  $data7=array(
				  'header_id'    		=>  $header, 
				  'gl_id'		 		=>  '194',
				  'debit' 		 		=>  $request->invoice_amount_totali,
				  'created_at'     		=>  $current, 
				  'cost_center_id'	 	=> 	'1',
				  'is_approve'  	=> 	'1',
				  'post_reference' 		=> 	$request->counter_sales_code .'/'. $j_e_date .'/'. 'Order Management Counter Sales Delivery',
				  );  
				  
				  DB::table('tbl_journal_entry_details')->insert($data7);
				  $total_debit += $request->invoice_amount_totali; 
				  }
				 
				  if($total_amount>0){
				  $data8=array(
					  'header_id'    	=>  $header, 
					  'gl_id'		 	=>  '31',
					  'credit'         	=>  $total_amount,
					  'debit' 		 	=>  null,
					  'created_at'     	=>  $current, 
					  'cost_center_id' 	=> '1',
					  'is_approve'  	=> 	'1',
					  'post_reference' 	=> $request->counter_sales_code .'/'. $j_e_date .'/'. 'Order Management Counter Sales Delivery',
				  );  
				  
				  DB::table('tbl_journal_entry_details')->insert($data8);
				  $total_credit += $total_amount;
				  }
				 //end finance delivery
		  
				  }else{
					DB::rollback();
					return redirect(route('company_counter_sales_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again. Finance");
				}


				//invoice finance start
				 //finance junral entry data store 
			if(in_array("22", $finace)){ 
   
				$gl_master = DB::table('tbl_gl_master')
				->leftJoin('tbl_customer','tbl_gl_master.customer_gl','=', 'tbl_customer.id')
				->select('tbl_gl_master.id as cust_gl_id','tbl_gl_master.customer_gl','tbl_customer.revenu_gl') 
				->where('tbl_gl_master.customer_gl','=', $request->cash_customer)
				->first();
		
				 //  dd($gl_master->cust_gl_id);
				$total_amount_inv = 0;	
				$total_amount_inv = ($request->net_amount_totali) + ($request->vat_amount_totali);
			 		   // dd($total_amount_inv);  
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
					$total_debit 	= 0;
					$total_credit 	= 0;
	   
					//finance tbl j entery insert  
						$data99=array(
						'journal_code'      	=>	$last_codess,
						'journal_date'      	=>  $current,
						'remark'				=>	$request->comment,
						'currency'          	=> 	$login_user->currency_id,
						'company_id'        	=>  $login_user->company_id, 
						'total_dr'       		=>  $request->invoice_amount_totali, 
						'total_cr'          	=>  $total_amount_inv,
						'created_at'        	=> 	$current,
						'entered_by'        	=> 	$user_id,
						'approved_by'     	    =>  $user_id, 
						'approved_date'			=>  $current,
						'status'		        =>	'approved',
						'transaction_code'   	=> 	$request->counter_sales_code,
						 'transaction_id'	    =>	$header_id,
						'transaction_source' 	=>	'Order Management Counter Sales Invoice ',
						'created_user'          =>  $user_id, 
				    
						); 
						//  dd($data99); 
						$header =DB::table('tbl_journal_entry_header')->insertGetId($data99);   
					
						//updated in credit tbl 
						DB::table('tbl_route_invoice_header')
						->where('id',$header_id)  
						->update(['counter_sales_invo_jv_id'          => $header, 
						'counter_sales_invo_jv_code'                  => $last_codess,
						'counter_sales_invo_jv_date'                  => $j_e_date]); 
							
						if($request->invoice_amount_totali>0){
						$data7=array(
						'header_id'    		=>  $header, 
						'gl_id'		 		=>  $gl_master->cust_gl_id,
						'debit' 		 		=>  $request->invoice_amount_totali,
						'created_at'     		=>  $current, 
						'cost_center_id'	 	=> 	'1',
						'is_approve'  	=> 	'1',
						'post_reference' => $request->counter_sales_code .'/'. $j_e_date .'/'. 'Order Management Counter Sales Invoice',
						);  
						DB::table('tbl_journal_entry_details')->insert($data7);
						//$total_debit += $request->invoice_amount_totali; 
						} 
						 $total_debit += $request->invoice_amount_totali;
	
						 if($request->vat_amount_totali>0){
							$data8=array(
								'header_id'    	=>  $header, 
								'gl_id'		 	=>   '66',
								'credit'         	=>  $request->vat_amount_totali,
								'debit' 		 	=>  null,
								'created_at'     	=>  $current, 
								'cost_center_id' 	=> '1',
								'is_approve'  	=> 	'1',
							'post_reference' => $request->counter_sales_code .'/'. $j_e_date .'/'. 'Order Management Counter Sales Invoice',
							);  
							DB::table('tbl_journal_entry_details')->insert($data8);
							$total_credit += $request->vat_amount_totali;
						}
						 
					// 	if($request->discount_amount_totali>0){
					// 	   $data8=array(
					// 		   'header_id'    	=>  $header, 
					// 		   'gl_id'		 	=>   '175',
					// 		   'debit'         	=>  $request->discount_amount_totali,
					// 		  // 'debit' 		 	=>  null,
					// 		   'created_at'     	=>  $current, 
					// 		   'cost_center_id' 	=> '1',
					// 		   'is_approve'  	=> 	'1',
					// 		   'post_reference' => $request->counter_sales_code .'/'. $j_e_date .'/'. 'Order Management Counter Sales Invoice',
					// 	   );  
					// 	   DB::table('tbl_journal_entry_details')->insert($data8); 
					//    }
	
						if($request->net_amount_totali>0){
						$data8=array(
							'header_id'    	=>  $header, 
							'gl_id'		 	=>   $gl_master->revenu_gl,
							'credit'         	=>  $request->net_amount_totali,
							'debit' 		 	=>  null,
							'created_at'     	=>  $current, 
							'cost_center_id' 	=> '1',
							'is_approve'  	=> 	'1',
							'post_reference' => $request->counter_sales_code .'/'. $j_e_date .'/'. 'Order Management Counter Sales Invoice',
						);  
						DB::table('tbl_journal_entry_details')->insert($data8);
						$total_credit += $request->net_amount_totali;
					}
						  if(("$total_debit")==("$total_credit")){
	  
							DB::commit();
							return redirect(route('company_counter_sales_list'))->with('successMessage','Counter Sales save successfully');		
	  
						  }else{ 
							  DB::rollback();
							return redirect(route('company_counter_sales_list'))->with('alertMessage','Counter Sales not save because Debit and Credit value is not same!');   
						  }  
						  DB::commit();
						  return redirect(route('company_counter_sales_list'))->with('successMessage','Counter Sales save successfully'); 
					//   }else{
					// 	  DB::rollback();
					// 	  return redirect(route('company_counter_sales_list'))->with('alertMessage',"Oops!!!, Paid amount less than 0!"); 
					// 	} 
				  }else{
					  DB::rollback();
					  return redirect(route('company_counter_sales_list'))->with('alertMessage',"Oops!!!, Customer doesn't have GL."); 
					} 
			  }else{
				  DB::rollback();
				  return redirect(route('company_counter_sales_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again. Finance");
			  }
			//invoice finance end

		}catch (\Exception $exception) {

			DB::rollback(); 
			if ($exception->getCode() == 23000)
				 {
					return ajax_response(false, [], '', "Please Reload The Page And Try Again",'');  
				 }
				else
				 {
					return redirect(route('company_counter_sales_list'))->with('alertMessage'," Customer doesn't have GL.");

				 }

		  
			 
		}catch (\Throwable $exception) {   
			DB::rollback();
		   // dd($exception); 
			return redirect(route('company_counter_sales_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");
		  
			 
		} 
		   // return redirect(route('company_counter_sales_list'))->with('successMessage','Counter Sales Uploaded Successfully');
     }
	  
    public function view($id)
	  {   
	
		$user_id=Session::get('user_id');
		$get_data =DB::table('tbl_route_invoice_header')
		->leftJoin('tbl_trading_center', 'tbl_route_invoice_header.trading_center_id', '=', 'tbl_trading_center.id')
		->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
		->leftJoin('tbl_customer', 'tbl_route_invoice_header.cash_customer', '=', 'tbl_customer.id')
		->leftJoin('tbl_warehouse', 'tbl_route_invoice_header.warehouse_id', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_currency_type', 'tbl_route_invoice_header.currency_id', '=', 'tbl_currency_type.id')
		->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id', '=', 'tbl_salesman.id')
	
		 ->select('tbl_route_invoice_header.*', 'tbl_trading_center.trading_name', 'tbl_trading_center.trading_center_code', 'tbl_route.route_name','tbl_route.route_code','tbl_customer.customer_name as c_name','tbl_customer.customer_code','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_salesman.salesman_name','tbl_salesman.salesman_code','tbl_currency_type.currency_notation')->where('tbl_route_invoice_header.id', '=',$id)->get()->first();
		 

		 $get_data_details =DB::table('tbl_route_invoice_details')
		  ->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_route_invoice_details.uom_id', '=', 'tbl_unit_of_measurement.id')
          ->select('tbl_route_invoice_details.*','tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.unit_notation')->where('tbl_route_invoice_details.header_id', '=', $id)->get()->all();
  
	    $collection_details =DB::table('tbl_counter_collection_details')
		   ->select('tbl_counter_collection_details.*')->where('tbl_counter_collection_details.header_id', '=', $id)->get()->all();

				  $login_user = DB::table('tbl_user')
				  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
				  ->where('tbl_user.id', '=', $user_id)
				  ->get()->first();			  
			
				if (!is_object($get_data)) {
				return redirect(route('company_counter_sales_list'))->with('successMessage', "No Record Found");
					} 
		  return view('Company_Transaction.company_counter_sales_view',compact('get_data','get_data_details','login_user','collection_details'));
		
	 } 
	
	public function get_material_alt_packing_size($id,$val)
	 {
  
		$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	

		$alt_uom = explode(",",$material->alt_uom);
	   
		$key = array_search($id, $alt_uom);
	   
		$alt_alt_packing_size = explode(",",$material->alt_packing_size);

		echo $alt_alt_packing_size[$key];

 
		
	 }
	 
	 public function get_material_detailsUom($id,$row)
      {
		  
			$uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
			$material_master = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
			t1.alt_uom) WHERE t1.`id`='.$id.'');			
			$get_material_price=MaterialMasterModel::find($id);			
			$alt_unit_price = explode(",",$get_material_price->alt_unit_price);			
		  // dd($material_master);
			$material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($id);
		    foreach($material_master as $key=>$data)
			  {					
				 ?>
				 <option  <?php if($data->id == $material->uom)  echo 'selected'; ?> value ="<?php echo $data->id; ?>" ><?php echo $data->unit_notation; ?></option>
				 <?php
				 
				}
	  }
	public function material_vat($id)
	 {
	 
				$material_vat=MaterialMasterModel::get(['vat'])->sortByDesc('id')->first()->find($id);	
  
				echo $material_vat->vat;
		
 
		
	 }
	public function get_counter_sells_outlet_warehouse_list($distibutor)       
	{
		     
		$outlet_warehouse=WarehouseModel::get()->where('warehouse_type','=',1)->where('status', '=', 'active')->where('distributor','=',$distibutor)->all(); 
		
		?>
		<option  value=""> </option>
		<?php
		
		foreach($outlet_warehouse as $warehouse_name)
	      {
			?>
			<option value="<?php echo $warehouse_name->id ?>"  ><?php echo $warehouse_name->warehouse_code.' - '.$warehouse_name->warehouse_name ?></option>	
			<?php		
		  }
		   
	}

	public function get_counter_sells_cash_customer_list($warehouse_id)        
	{
		$warehouse =CustomerModel::where('status', '=', 'active')->OrderByDesc('id')->where('customer_type','3')->get(); 
			 
		?>
		<option  value=""> </option>
		<?php 
			foreach($warehouse as $cashcustomer)
			{
				?>
				<option value="<?php echo $cashcustomer->id ?>" ><?php echo $cashcustomer->customer_code.' - '.$cashcustomer->customer_name ?></option>	
				<?php		
			}
			
	}
	
	/*  public function get_outlet_warehouse_of_warehouse($warehouse)
	{
		$outlet_warehouse=WarehouseModel::get()->where('warehouse_type','=',3)->where('status', '=', 'active')->where('outlet_warehouse','=',$warehouse)->all();
		
		?>
		<option  value=""> </option>
		<?php
		
		foreach($outlet_warehouse as $warehouse_name)
	      {
			?>
			<option value="<?php echo $warehouse_name->id ?>"  ><?php echo $warehouse_name->warehouse_code.' - '.$warehouse_name->warehouse_name ?></option>	
			<?php		
		  }
		 
	}  */
	
	 public function counter_sales_export($id)
	      {   
		      
             return Excel::download(new CompanyCounterExport($id), 'counter_export.xlsx');
        
	       }  

		   public function counter_sales_pdf($id)
		   {   
			 
			 $user_id=Session::get('user_id');
			 $get_data =DB::table('tbl_route_invoice_header')
			 ->leftJoin('tbl_trading_center', 'tbl_route_invoice_header.trading_center_id', '=', 'tbl_trading_center.id')
			 ->leftJoin('tbl_route', 'tbl_route_invoice_header.route_id', '=', 'tbl_route.id')
			 ->leftJoin('tbl_customer', 'tbl_route_invoice_header.cash_customer', '=', 'tbl_customer.id')
			 ->leftJoin('tbl_city', 'tbl_customer.city_id', '=', 'tbl_city.id')
			 ->leftJoin('tbl_country', 'tbl_customer.country_id', '=', 'tbl_country.id')
			 ->leftJoin('tbl_warehouse', 'tbl_route_invoice_header.warehouse_id', '=', 'tbl_warehouse.id')
			 ->leftJoin('tbl_company', 'tbl_route_invoice_header.company_id', '=', 'tbl_company.id')
			 ->leftJoin('tbl_user', 'tbl_route_invoice_header.created_user', '=', 'tbl_user.id')
			 ->leftJoin('tbl_currency_type', 'tbl_route_invoice_header.currency_id', '=', 'tbl_currency_type.id')
			 ->leftJoin('tbl_salesman', 'tbl_route_invoice_header.salesman_id', '=', 'tbl_salesman.id')
			 ->select('tbl_route_invoice_header.*',
			  'tbl_trading_center.trading_name',
			   'tbl_trading_center.trading_center_code',
				'tbl_route.route_name',
				'tbl_route.route_code',
				'tbl_city.city_name',
				'tbl_customer.*',
				'tbl_user.first_name as fname',
				'tbl_customer.customer_name',
				'tbl_company.company_name',
				'tbl_company.company_logo',
				'tbl_country.country_name',
				'tbl_company.address as com_address',
				'tbl_company.contact_no as com_contact',
				'tbl_company.company_tin_no as com_tin_no',
				'tbl_company.email_id as com_email',
				'tbl_customer.customer_code',
				'tbl_warehouse.warehouse_name',
				'tbl_warehouse.warehouse_code',
				'tbl_salesman.salesman_name',
				'tbl_salesman.salesman_code',
				'tbl_currency_type.currency_notation')
			 ->where('tbl_route_invoice_header.id', '=',$id)->get()->first();
	 
	 
			 $get_data_details =DB::table('tbl_route_invoice_details')
			 ->leftJoin('tbl_material_master', 'tbl_route_invoice_details.material_code', '=', 'tbl_material_master.id')
			 ->leftJoin('tbl_unit_of_measurement', 'tbl_route_invoice_details.uom_id', '=', 'tbl_unit_of_measurement.id')
			 ->select('tbl_route_invoice_details.*',
			 'tbl_material_master.material_name',
			 'tbl_material_master.material_code as mat_code',
			 'tbl_unit_of_measurement.unit_notation')
			 ->where('tbl_route_invoice_details.header_id', '=', $id)->get()->all();

	
					 //   $login_user = DB::table('tbl_user')
					 //   ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
					 //   ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
					 //   ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
					 //   ->where('tbl_user.id', '=', $user_id)
					 //   ->get()->first();	
			   $pdf=PDF::loadView('export.pdf.company_counter_sales_pdf', compact('get_data','get_data_details'));
			  return  $pdf->download('company_counter_export.pdf');   
		 
			}

		   public function save(Request $request)
		    {
				 
			
				$current = Carbon::now();
				$user_id=Session::get('user_id');			
			    $login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
				'tbl_company.menu_id','tbl_user.company_id')
				->where('tbl_user.id', '=', $user_id)
				->get()->first();
				if($request->updated_id)
				 {
					DB::beginTransaction();
				    try{
							$data3=array(
								'counter_sales_code'       =>  $request->counter_sales_code,
								'currency_id'              =>  $login_user->currency_id,								
								'distibutor_id'            =>  $request->distiributor_id_hidden,  
								'customer_name'            =>  $request->distributor,  
								'warehouse_id'             =>  $request->warehouse,
								'remark'                   =>  $request->comment,
								'invoice_date'             =>  $request->invoice_date,
								'cash_customer'            =>  $request->cash_customer,
								'is_counter'               =>  $request->is_counter,
								'total_gross'              =>  $request->gross_amount_totali,
								'total_vat'                =>  $request->vat_amount_totali,
								'net_total_amount'         =>  $request->net_amount_totali,
								'total_invoice_value'      =>  $request->invoice_amount_totali,
								'collection_outstanding'   =>  $request->invoice_amount_totali,
								'updated_at'               =>  $current,
								'updated_user'             =>  $user_id, 
								'company_id'               =>  $login_user->company_id,
							); 
							
						   $header_id =DB::table('tbl_route_invoice_header')->where('id',$request->updated_id)->update($data3);
					  
						   $detaildfd= DB::table('tbl_route_invoice_details')
						        ->where('header_id', $request->updated_id)
						        ->get()->first();

							if($detaildfd!='')   
								{
									$detaildfd= DB::table('tbl_route_invoice_details')
										->where('header_id', $request->updated_id)
										->delete();   
								}

						  if(count($request->material_name)>0)
							  { 
							  foreach($request['material_name'] as $key => $n)
							  { 
								  if($request->quantity[$key ]!='') 
								  {
								  $data2=array(
								  'material_code'   => $request->material_name[$key],
								  'header_id'       => $request->updated_id,
								  'uom_id'          => $request->uom[$key ],
								  'unite_price'     => $request->price[$key ],
								  'gross_total'     => $request->gross[$key ],
								  'vat'             => $request->vat[$key ],
								 // 'remark'             => $request->remark[$key ],
								  'total'           => $request->total[$key ],
								  'net_amount'      => $request->net_amount[$key ],
								  'quantity'        => $request->quantity[$key ],
								  'base_qty'        => $request->quantity[$key ],
								  'updated_at'      => $current,
								  );
								  
								  DB::table('tbl_route_invoice_details')->where('header_id',$request->updated_id)->insert($data2);
								  } 
							   }
						    }
							  DB::commit();
							  return redirect(route('company_counter_sales_list'))->with('successMessage','Counter Sales Updated successfully');
						  }
						  catch (\Exception $exception)
						   {
							  DB::rollback(); 
							  return redirect(route('company_counter_sales_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");
						   }
						  catch (\Throwable $exception)
						   {   
							  DB::rollback();
							  return redirect(route('company_counter_sales_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");
						   } 
			  }
			  else{

				DB::beginTransaction();
				try{

					   $data3=array(
						            'distibutor_id'            =>  $request->distiributor_id_hidden, 
									'counter_sales_code'       =>  $request->counter_sales_code,
									'currency_id'              =>  $login_user->currency_id,
									'customer_name'            =>  $request->distributor,  
									'warehouse_id'             =>  $request->warehouse,
									'remark'                   =>  $request->comment,
									'invoice_date'             =>  $request->invoice_date,
									'cash_customer'            =>  $request->cash_customer,
									'is_counter'               =>  $request->is_counter,
									'total_gross'              =>  $request->gross_amount_totali,
									'total_vat'                =>  $request->vat_amount_totali,
									'net_total_amount'         =>  $request->net_amount_totali,
									//'total_unite_price'      =>  $request->price_amount_totali,
									'total_invoice_value'      =>  $request->invoice_amount_totali,
									'collection_outstanding'   =>  $request->invoice_amount_totali,
									'paid_collection'          =>  0,
									'remaining_collection'     =>  $request->invoice_amount_totali,
									'created_at'               =>  $current,
									'created_user'             =>  $user_id, 
									'company_id'               =>  $login_user->company_id,
								   ); 
								 
				  $header_id =DB::table('tbl_route_invoice_header')->insertGetId($data3);


				  if(count($request->material_name)>0)
					{ 
					 foreach($request['material_name'] as $key => $n)
					   { 
						if($request->quantity[$key ]!='') 
						  {
						   $data2=array(
						   'material_code'   => $request->material_name[$key],
						   'header_id'       =>$header_id,
						   'uom_id'          => $request->uom[$key ],
						   'unite_price'     => $request->price[$key ],
						   'gross_total'     => $request->gross[$key ],
						   'vat'             => $request->vat[$key ],
						   'total'           => $request->total[$key ],
						   'net_amount'      => $request->net_amount[$key ],
						 //  'remark'             => $request->remark[$key ],
						   'quantity'        => $request->quantity[$key ],
						   'base_qty'        => $request->quantity[$key ],
						   'created_at'      => $current,
						   );
				
						   DB::table('tbl_route_invoice_details')->insert($data2);
		                 } 
					  }
		           }
				    DB::commit();
				    return redirect(route('company_counter_sales_list'))->with('successMessage','Counter Sales save successfully');
				}catch (\Exception $exception) { 
					    
					DB::rollback(); 
					if ($exception->getCode() == 23000)
					{
						return ajax_response(false, [], '', "Please Reload The Page And Try Again",'');  
					}
					else
					{
					   return redirect(route('company_counter_sales_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");

					}
				  
					 
				}catch (\Throwable $exception) {   
					DB::rollback();
				    return redirect(route('company_counter_sales_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");
				  
					 
				} 
			}

		 }
	 
	 public function availbl_qty($warehouse,$id,$val)
	  {
		    
		 $get_data = DB::table('tbl_warehouse_stock')
			->select(DB::raw('sum(tbl_warehouse_stock.qty) as stock_total'))
			->where('warehouse_id','=',$warehouse)
			->where('material_id','=',$val)
			->groupBy('tbl_warehouse_stock.warehouse_id','tbl_warehouse_stock.material_id')
			->get()->all();
		 
	     $total=count($get_data);
	     if($total>0)
		   echo $get_data[0]->stock_total;
		 else
		   echo $total;
         	
	  }

	  public function get_available_stock_material_salesman($warehouse1_id,$material_id){
               
		$get_data =DB::table('tbl_warehouse_stock')
			  ->select('tbl_warehouse_stock.qty')
			  ->where('material_id','=',$material_id)
			  ->where('warehouse_id','=',$warehouse1_id) 
			  ->get()->all();
			
	  return count($get_data) > 0 ? $get_data[0]->qty : 0;
		   
	}

	   public function get_material_counter()
		 { 				  
			$material = MaterialMasterModel::where('unit_price', '>', 0)
			
			->where('status', '=', 'active')
			->where('material_types_id', '=', 3)
			->orderBy('id', 'desc') // Replace 'asc' with 'desc' for descending order
			->get();			
				?>
				<option  value="">     </option>
				<?php
				foreach($material as $material_name)
				{
					?>
					<option value="<?php echo $material_name->id ?>"  ><?php echo $material_name->material_code.' - '.$material_name->material_name ?></option>	
					<?php		
				}			
	     }

 }
