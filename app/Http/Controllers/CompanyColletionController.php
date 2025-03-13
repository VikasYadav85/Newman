<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CurrencyTypeModel;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use App\Exports\CompanyCollectionExport;
use App\Models\ManageCodeModel;
use App\Models\MaterialMasterModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\CustomerModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\UserModel;
use App\Models\TradingCenterModel;
use App\Models\CustomerTypeModel;
use App\Models\ReasonTypeModel;
use App\Models\CompanyOutstandingModel;  
use App\Models\GLMasterModel;   
use App\Models\CompanyCollectionModel;
use App\Models\AdvancePaymentModel;
use Yajra\Datatables\Datatables;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Session;
use Illuminate\Http\Response;

class CompanyColletionController extends Controller
 {
   public function list(Request $request)
	{

		$user_id=Session::get('user_id');
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
		'tbl_company.menu_id','tbl_user.company_id')
		 ->where('tbl_user.id', '=', $user_id)
		->get()->first();
		
		 
		 $distibutor=CustomerModel::all()->sortByDesc('id')->where('customer_type', '!=', 1)->where('status', '=', 'active');
	    $current_date=date("Y-m-d");	
		$where="";		
		if(count($request->all()) < 1)
		  {
			$where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$current_date."' and '".$current_date."'"; 
		   }
  
		if($request->fromdate!='')
		  {
			$where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$request->fromdate."' and '".$request->todate."'"; 
		  }
	 
		if($request->customer!='')
		  {
			$where .= "AND customer.id = '".$request->customer."'";
		  }
		  
		if($request->warehouse!='')
		  {
			$where .= "AND warehouse.id = '".$request->warehouse."'";
		  }
	 	 
			$get_data = DB::select("SELECT riheader.*, 
			customer.customer_code,customer.customer_name,
			warehouse.warehouse_code,warehouse.warehouse_name,
												
			currency.currency_notation					
			FROM tbl_company_collection_header as riheader					
			LEFT JOIN tbl_customer as customer on riheader.customer_id=customer.id
						
			LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
			LEFT JOIN tbl_currency_type as currency on riheader.currency=currency.id 
			WHERE riheader.id IS NOT NULL ".$where." ORDER BY id DESC");
			
			$finace = explode(',', $login_user->menu_id);
			  if(in_array("22", $finace)){ 
		 return view('Finace_Transaction.Account_Receivable.finance_colletion_list',compact('get_data','distibutor'));
			  }else{
	     return view('Company_Transaction.company_colletion_list',compact('get_data','distibutor'));
		}
     }
	 
	  public function company_collection_list_ajax(Request $request)
     { 
		$user_id=Session::get('user_id');
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
		'tbl_company.menu_id','tbl_user.company_id')
		 ->where('tbl_user.id', '=', $user_id)
		->get()->first();
		

		if ($request->ajax()) {
			$role = login_role_info();	
	  $distibutor=CustomerModel::all()->sortByDesc('id')->where('customer_type', '!=', 1)->where('status', '=', 'active');
	    $current_date=date("Y-m-d");	
		$where="";		
		if(count($request->all()) < 1)
		  {
			$where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$current_date."' and '".$current_date."'"; 
		   }
  
		if($request->fromdate!='')
		  {
			$where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$request->fromdate."' and '".$request->todate."'"; 
		  }
	 
		if($request->customer!='')
		  {
			$where .= "AND customer.id = '".$request->customer."'";
		  }
		  
		if($request->warehouse!='')
		  {
			$where .= "AND warehouse.id = '".$request->warehouse."'";
		  }

		  if($role->is_route_access==1)
		  {
			  
			  $where .= "AND riheader.distributor_id in(".$role->distributor_id.")";
		  }
	     
		  $finace = explode(',', $login_user->menu_id);
			  if(in_array("22", $finace)){ 
				//dd(in_array("22", $finace));
		 $get_data = DB::select("SELECT riheader.*, 
			customer.customer_code,customer.customer_name,
			warehouse.warehouse_code,warehouse.warehouse_name,
			currency.currency_notation,	customer_typ.customer_type_name			
			FROM tbl_company_collection_header as riheader					
			LEFT JOIN tbl_customer as customer on riheader.customer_id=customer.id
			LEFT JOIN tbl_customer_type as customer_typ on riheader.customer_type=customer_typ.id
			LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
			LEFT JOIN tbl_currency_type as currency on riheader.currency=currency.id 
			WHERE  riheader.is_finace = '1' ".$where." ORDER BY id DESC"); 
			
			  }else{
				$get_data = DB::select("SELECT riheader.*, 
			customer.customer_code,customer.customer_name,
			warehouse.warehouse_code,warehouse.warehouse_name,
			currency.currency_notation,customer_typ.customer_type_name						
			FROM tbl_company_collection_header as riheader					
			LEFT JOIN tbl_customer as customer on riheader.customer_id=customer.id
			LEFT JOIN tbl_customer_type as customer_typ on riheader.customer_type=customer_typ.id		
			LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
			LEFT JOIN tbl_currency_type as currency on riheader.currency=currency.id 
			WHERE riheader.is_finace = '0' ".$where." ORDER BY id DESC");
			  }
			 
			   $collection=array();
			   foreach($get_data as $key=>$get_filter){
				   
			   $collection[$key]['customer_type']=$get_filter->customer_type_name;
			   $collection[$key]['customer_name'] =$get_filter->customer_name;
			   $collection[$key]['warehouse_code']=$get_filter->warehouse_code.'-'.$get_filter->warehouse_name;
			   $collection[$key]['collection_number']=$get_filter->collection_number;
			   $collection[$key]['collection_type']    = $get_filter->collection_type == 1 ? "Cash" :
      	       ($get_filter->collection_type == 2 ? "Cheque" :($get_filter->collection_type == 3 ? "Transfer" :($get_filter->collection_type == 4 ? "Credit Note" : "Advance Payment")));
			   $collection[$key]['created_at'] =   date("d M Y g:i A", strtotime($get_filter->created_at));
			   $collection[$key]['id'] = $get_filter->id ; 
			  }
			   
			return Datatables::of($collection)
			->addColumn('action', function ($collection) {
				$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="company_collection_view/' .$collection['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" href="companycollectionexport/' .$collection['id']. '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a><a class="dropdown-item" href="companycollectionexport_pdf/'.$collection['id']. '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a></ul>  </div>';
				  

				return $edit_button;
			})
			->rawColumns(['action'])
			->make(true); 
					 
				  }
				 
    }
	public function sales_order_get_customer_s($id)
	{
	  
	   $customer_type =CustomerModel::all()->sortByDesc('id')->where('customer_type',$id)->where('status', '=', 'active');
	   
	   ?>
	   <option  value="">     </option>
	   <?php
	   foreach($customer_type as $customer_name)
		 {
		   ?>
			 <option value="<?php echo $customer_name->id ?>"  ><?php echo $customer_name->customer_code.' - '.$customer_name->customer_name  ?></option>	
		  <?php		
		 }
	   
		//return response()->json($get_data);
	   
	}
   
   public function order_manufacturer_warehouse_colle($id)
	{
				
	   $warehouse_name =WarehouseModel::all()->sortByDesc('id')->where('distributor', '=','0')->where('warehouse_type', '=','0')->where('status', '=', 'active');

	   ?>
	   <option  value="">     </option>
	   <?php
	   foreach($warehouse_name as $warehouse)
		 {
		   ?>
		   <option value="<?php echo $warehouse->id ?>"  ><?php echo $warehouse->warehouse_code.' - '.$warehouse->warehouse_name  ?></option>	
			<?php		
		 } 
	   
		 //return response()->json($get_data);
	   
	}	
   public function order_get_warehouse_colle($id)
	{
				
	   $warehouse_name =WarehouseModel::all()->sortByDesc('id')->where('distributor', '=', $id)->where('warehouse_type', '=', 1)->where('status', '=', 'active');

	   ?>
	   <option  value="">     </option>
	   <?php
	   foreach($warehouse_name as $warehouse)
		 {
		   ?>
		   <option value="<?php echo $warehouse->id ?>"  ><?php echo $warehouse->warehouse_code.' - '.$warehouse->warehouse_name  ?></option>	
			<?php		
		 } 
	   
		 //return response()->json($get_data);
	   
	}
   
   public function order_get_customer_tin($id)
	{
	   $customer_tin =CustomerModel::all()->sortByDesc('id')->where('id', '=', $id)->where('status', '=', 'active')->first();
	   echo $customer_tin->tin_no;
	   
	} 

   public function get_resion($id)
	{
		
	   $reason =ReasonTypeModel::all()->sortByDesc('id')->where('return_type', '=', $id);
	
	   foreach($reason as $key=>$data)
		 {
			   
		   ?>
		   <option   value ="<?php echo $data->id; ?>" ><?php echo $data->reasion_type; ?></option>
		   <?php
	
		 }
	  
	} 	
	public function order_distributer_base_customer_colle($id)
	{

		$routes =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('warehouse_id', '=', $id);
		

		$route_id=array();
		foreach($routes as $route){
			
			$route_id[]=$route->id;
		}

		$customer =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',2)->whereIn('route_id',$route_id)->where('status', '=', 'active'); 
     
		?>
		<option  value="">     </option>
		<?php
		foreach($customer as $customer_name)
		  {
			?>
			  <option value="<?php echo $customer_name->id ?>"  ><?php echo $customer_name->customer_code.' - '.$customer_name->customer_name  ?></option>	
		   <?php		
		  }
		
		 //return response()->json($get_data);
		
	 }
	
    public function add()
	 {   
        $role=login_role_info();
        
		 
		$user_id=Session::get('user_id');
		$result = DB::table('tbl_company_collection_header')
		 ->select('tbl_company_collection_header.collection_number','tbl_company_collection_header.id')->get()->sortByDesc('id')->first();
	 
		if($result=='')
	      {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->company_colletion_number;
		  }
	    else
		  {
			 $getcode = $result->collection_number; 
			 $last_code = ++$getcode;
		   }
		   $login_user = DB::table('tbl_user')
		   ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		   ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		   ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_company.menu_id')
		   ->where('tbl_user.id', '=', $user_id)
		   ->get()->first(); 

               $material_master = DB::table('tbl_material_master')
				->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
				->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name')
				->get()->all();
			   $material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active'); 
			   $customer_type =CustomerModel ::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_type', '!=', 1);
			   $distribution_type =CustomerTypeModel ::all()->sortByDesc('id')->where('status', '=', 'active')->where('id', '!=', 1);
			   $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
			   $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active'); 
			   $gl_bank =DB::table('tbl_gl_master')
			   ->select('tbl_gl_master.id','tbl_gl_master.bank_gl','tbl_gl_master.gl_name','tbl_gl_master.gl_code')
			   ->where('tbl_gl_master.bank_gl','>', 0)
			   ->orwhere('tbl_gl_master.id','=', 123)
			   ->where('status', '=', 'active')
			   ->orderBy('id','desc')
			   ->get()->all(); 
			  // dd($gl_bank);
			  $gl_banks = GLMasterModel::all()->sortByDesc('id')->Where('bank_gl', '>', 0)->where('status', '=', 'active');
			  
				$customers_type =CustomerTypeModel::where('id', '!=', 1)->where('status', '=', 'active')->get();
 
			   $finace = explode(',', $login_user->menu_id);
			  if(in_array("22", $finace)){ 
			   return view('Finace_Transaction.Account_Receivable.finance_colletion',compact('gl_banks','gl_bank','last_code','customers_type','customer_type','material_master','material_category','route','material','login_user','distribution_type'));
			  }else{
				return view('Company_Transaction.company_colletion',compact('gl_banks','gl_bank','last_code','customers_type','customer_type','material_master','material_category','route','material','login_user','distribution_type'));
                  }
			}
		 
		
	          //getting outstanding data
	public function outstanding_details($dis_id,$distibutor_id,$cus_id,$warehouse_id)
	 { 

	   $total_outstanding =CompanyOutstandingModel::where('customer', $cus_id)->sum('invoce_outstandig');
	   $total_outstanding_details =CompanyOutstandingModel::where('customer', $cus_id)->get();
	 
	   $distribution_type =CustomerTypeModel ::all()->sortByDesc('id')->where('status', '=', 'active')->where('id', '!=', 1);
	
	  $customer_type =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=', $dis_id)->where('status', '=', 'active');
	 
	   $user_id=Session::get('user_id');
	    
		 
            $customer =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',$dis_id)->where('status', '=', 'active');
			$warehouse =WarehouseModel::all()->sortByDesc('id')->where('warehouse_type', '=',1)->where('distributor', '=',$distibutor_id)->where('status', '=', 'active');
			$distibutor=CustomerModel::where('customer_type', '=', $dis_id)->where('status', '=', 'active')->get();
			$customers_type =CustomerTypeModel::where('id','!=','1')->where('status', '=', 'active')->get();
		 
		
  
	   $result = DB::table('tbl_company_collection_header')
	   ->select('tbl_company_collection_header.collection_number','tbl_company_collection_header.id')->get()->sortByDesc('id')->first();
   
	  if($result=='')
		{
		  $getcode = ManageCodeModel::where('id', 1)->first();
		  $last_code = $getcode->company_colletion_number;
		}
	  else
		{
		   $getcode = $result->collection_number; 
		   $last_code = ++$getcode;
		 }

		  $material_master = DB::table('tbl_material_master')
			->join('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			
			->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name')
		
			->get()->all();
	
		  $material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
		  
		  $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
		
		  $route =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
		  
		  $login_user = DB::table('tbl_user')
			    ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			    ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			    ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_company.menu_id')
			    ->where('tbl_user.id', '=', $user_id)
			    ->get()->first();
				$gl_bank =DB::table('tbl_gl_master')
				->select('tbl_gl_master.id','tbl_gl_master.bank_gl','tbl_gl_master.gl_name','tbl_gl_master.gl_code')
				->where('tbl_gl_master.bank_gl','>', 0)
				->orwhere('tbl_gl_master.id','=', 123)
				->where('status', '=', 'active')
				->orderBy('id','desc')
				->get()->all(); 
				$gl_banks =GLMasterModel::all()->sortByDesc('id')->Where('bank_gl', '>', 0)->where('status', '=', 'active');
	    	    $warehouse =WarehouseModel::all()->sortByDesc('id')->where('warehouse_type', '=',1)->where('distributor', '=',$distibutor_id)->where('status', '=', 'active');
			
				$finace = explode(',', $login_user->menu_id);
				if(in_array("22", $finace)){ 
			return view('Finace_Transaction.Account_Receivable.finance_colletion',compact('gl_bank','gl_banks','last_code','customer_type','material_master',	'material_category','route','material','login_user','distribution_type','total_outstanding','total_outstanding_details','distibutor','customer','warehouse','customers_type'));
				}else{
			return view('Company_Transaction.company_colletion',compact('gl_bank','gl_banks','last_code','customer_type','material_master',	'material_category','route','material','login_user','distribution_type','total_outstanding','total_outstanding_details','distibutor','customer','warehouse','customers_type'));
    		  }
	}

	 
	public function save(Request $request)
	{

		$total_outstanding= array();
		$total_credit1= array();
		$count=0;
		$count1=0;
		$total_invoic_amount = 0;
		$flag='';
		
		$current = Carbon::now();
		$flag='';		 
		$user_id=Session::get('user_id');			
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
		'tbl_company.menu_id','tbl_user.company_id')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();

		$finace = explode(',', $login_user->menu_id);

			   

		$distributor_id=null;

		if($request->customer_type==2)
		{
			$distributor_id=$request->distributor; 
		}
			 

		DB::beginTransaction();
		try{


		$data3=array
		(
			'collection_number'      =>  $request->collection_number,
			'currency'               =>  $login_user->currency_id,
			'collection_type'        =>  $request->collection_type,
			'customer_type'          =>  $request->customer_type,
			'distributor_id'         =>  $distributor_id,
			'cheque_no'              =>  $request->cheque_number,
			'customer_id'            =>  $request->customer_id,
			'warehouse_id'           =>  $request->warehouse,
			'distributor_type'       =>  $request->distribution_type,
			'cheque_date'            =>  $request->cheque_date,
			'bank_name'              =>  $request->bank_name,
			'account_no'             =>  $request->account_number,
			'branch_no'              =>  $request->branch_name,
			'collection_date'        =>  $request->collection_date,
			'remark'              	 =>  $request->remark,
			'created_at'             =>  $current,
			'created_user'           =>  $user_id,
			'company_id'             =>  $user_id,
		);

			
		$header_id =DB::table('tbl_company_collection_header')->insertGetId($data3); 
			
			 
		if($request->collection_type!=4)
		{
		   	foreach($request['outstanding'] as $key => $n)
		    {
				if($request->lnurration[$key]=='Invoice')
			    {
			      	if($request->paid_now[$key]!=0)
			       	{
					$data=CompanyOutstandingModel::find($request->out_id[$key]);
					$data->increment('invoice_paid',$request->paid_now[$key]);
					$data->decrement('invoce_outstandig',$request->paid_now[$key]);
					$data->save();
					$s= $data->invoce_outstandig;

					$data2=array
					(
						'invoice_id'      => $request->invoice_id[$key ],
						'header_id'       => $header_id,
						'invoice_no'      => $request->invoice_number[$key ],
						'outstanding_dr'  => $request->outstanding[$key ],
						'outstanding_cr'  => $request->outstanding_balance[$key ],
						'paid_amt'        => $request->paid_now[$key ],
						'invoice_date'    => $request->invoice_date[$key ],
						'credit_amt'      => 0,
						'created_at'      => $current,
					);

					DB::table('tbl_company_collection_details')->insert($data2); 
					if($s < 1)
					{
					CompanyOutstandingModel::find($request->out_id[$key])->delete();
						
					}

				    }
					
				}
				
			} 
		 
		}
		else
		{
			
			$credit_balance=0;
			$invoice_balance=0;
			$invoice=array();
			$credit=array();
			$cr=0;
			$ir=0;	

		  	foreach($request['outstanding'] as $key => $n)
		    {
				if($request->lnurration[$key]=='Credit')
			    {
					$credit['invoice_number'][$cr]=$request->invoice_number[$key];
					$credit['out_id'][$cr]=$request->out_id[$key];
					$credit['lnurration'][$cr]=$request->lnurration[$key];
					$credit['invoice_id'][$cr]=$request->invoice_id[$key];
					$credit['outstanding_balance'][$cr]=$request->outstanding_balance[$key];
					$credit['outstanding'][$cr]=$request->outstanding[$key];
					$credit['paid_now'][$cr]=$request->paid_now[$key];
					$cr++;
					
				}
				else
				{
					$invoice['invoice_number'][$ir]=$request->invoice_number[$key];
					$invoice['out_id'][$ir]=$request->out_id[$key];
					$invoice['lnurration'][$ir]=$request->lnurration[$key];
					$invoice['invoice_id'][$ir]=$request->invoice_id[$ir];
					$invoice['outstanding_balance'][$ir]=$request->outstanding_balance[$key];
					$invoice['outstanding'][$ir]=$request->outstanding[$key];
					$invoice['paid_now'][$ir]=$request->paid_now[$key];
					$ir++;
				}
			
			}
			
			$inc=0;
			$invoice_key=0;
			foreach($request['outstanding'] as $key => $n)
		  	{
			 
				if(isset($credit['outstanding_balance'][$inc]) && isset($invoice['outstanding'][$invoice_key]))
				{

					if($credit['outstanding_balance'][$inc]== $invoice['outstanding'][$invoice_key])
					{
						
						$data2=array(

							'invoice_id'      => $invoice['out_id'][$invoice_key],
							'header_id'       => $header_id,
							'invoice_no'      => $invoice['invoice_number'][$invoice_key],
							'outstanding_dr'  => $invoice['outstanding'][$invoice_key],
							'outstanding_cr'  => $invoice['outstanding'][$invoice_key],
							'paid_amt'        => 0,
							'invoice_date'    => $request->invoice_date[$key ],
							'credit_amt'      => $invoice['outstanding'][$invoice_key],
							'created_at'      => $current,
						);

						DB::table('tbl_company_collection_details')->insert($data2);
						
						CompanyOutstandingModel::find($credit['out_id'][$inc])->delete();
						CompanyOutstandingModel::find($invoice['out_id'][$invoice_key])->delete();
						$inc++;
						$invoice_key++;

					}
					else if($credit['outstanding_balance'][$inc]>$invoice['outstanding'][$invoice_key])
					{
						$credit_balance=$credit['outstanding_balance'][$inc]-$invoice['outstanding'][$invoice_key];
						$data=CompanyOutstandingModel::find($credit['out_id'][$inc]);
						$data->credit_amount = $credit_balance;
						$data->save();
						
						$data2=array(
							'invoice_id'      => $invoice['out_id'][$invoice_key],
							'header_id'       => $header_id,
							'invoice_no'      => $invoice['invoice_number'][$invoice_key],
							'outstanding_dr'  => $invoice['outstanding'][$invoice_key],
							'outstanding_cr'  => $invoice['outstanding'][$invoice_key],
							'paid_amt'        => 0,
							'credit_amt'      => $credit_balance,
							'invoice_date'    => $request->invoice_date[$key ],
							'created_at'      => $current,
						);
										
						DB::table('tbl_company_collection_details')->insert($data2);
						
						$credit['outstanding_balance'][$inc]=$credit_balance;
						CompanyOutstandingModel::find($invoice['out_id'][$invoice_key])->delete();
						
						$invoice_key++;

					}
					else
					{
						$invoice_balance=$invoice['outstanding'][$invoice_key] - $credit['outstanding_balance'][$inc];
						
						$data=CompanyOutstandingModel::find($invoice['out_id'][$invoice_key]);
						$data->invoce_outstandig=$invoice_balance;
						$data->save(); 

						$data2=array(
							'invoice_id'      => $credit['out_id'][$inc],
							'header_id'       => $header_id,
							'invoice_no'      => $credit['invoice_number'][$inc],
							'outstanding_dr'  => $credit['outstanding_balance'][$inc],
							'outstanding_cr'  => $credit['outstanding_balance'][$inc],
							'paid_amt'        => 0,
							'credit_amt'      => $credit_balance,
							'created_at'      => $current,
						);
										
						$invoice['outstanding'][$invoice_key]=$invoice_balance;
						
						CompanyOutstandingModel::find($credit['out_id'][$inc])->delete();
						
						$inc++;
					}

				}

        	}

		}
		 
	   //finance data store in explode  Company_wise_menu() 
	   $finace = explode(',', $login_user->menu_id);  
 
	  	//finance junral entry data store 
		if(in_array("22", $finace)){ 

			$gl_master = DB::table('tbl_gl_master')
			->leftJoin('tbl_customer','tbl_gl_master.customer_gl','=', 'tbl_customer.id')
			->select('tbl_gl_master.id','tbl_gl_master.customer_gl','tbl_customer.revenu_gl') 
			->where('customer_gl', '=', $request->customer_id)
			->first(); 
 
			//gl master customer id get in data insert 
			if($gl_master!=''){ 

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

				//get paid amount 
				$total_invoic_amount = 0;
				if($request->collection_type!=4)
				{
					foreach($request['outstanding'] as $key => $n)
					{
						$total_invoic_amount +=$request->paid_now[$key];
					
					}
				}

				$total_debit 	= 0;
				$total_credit 	= 0;

				//finance tbl j entery insert   
				if($total_invoic_amount>0){

					$data6=array(
					'journal_code'      	=>	$last_codess,
					'journal_date'      	=>  $j_e_date,
					'remark'				=>	$request->remark,
					'currency'          	=> 	$login_user->currency_id,
					'company_id'        	=>  $login_user->company_id, 
					'total_dr'       		=>  $total_invoic_amount, 
					'total_cr'          	=>  $total_invoic_amount,
					'created_at'        	=> 	$current,
					'entered_by'        	=> 	$user_id,
					'approved_by'     	    =>  $user_id, 
					'approved_date'			=>  $j_e_date,
					'status'		        =>	'approved', 
					'transaction_code'   	=> 	$request->collection_number,
					'transaction_id'			=>	$header_id,
					'transaction_source' 	=>	'Order Collection',
					'created_user'           =>  $user_id,
					 
					);

					$header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
				
					if($request->collection_type==1)
					{
						$gl_bank_cash=$request->gl_bank;
						
					}else{
						$gl_bank_cash=$request->gl_banks;
			
					}

					//updated in credit tbl 
					DB::table('tbl_company_collection_header')
					->where('id',$header_id)  
					->update(['jv_id'          => $header, 
					'bank_gl'                  => $gl_bank_cash, 
					'is_finace'                =>  '1', 
					'journal_entry_code'       => $last_codess,
					'journal_entry_date'       => $j_e_date]); 

					$data7=array(
					'header_id'    		=>  $header, 
					'gl_id'		 		=>  $gl_master->id,
					'debit' 		 	=>  $total_invoic_amount,
					'created_at'     	=>  $current, 
					'cost_center_id' 	=> 	'1',
					'is_approve'  	=> 	'1',
					'post_reference' 	=> 	$request->collection_number .'/'. $j_e_date .'/'. 'Order Collection',
					); 

					DB::table('tbl_journal_entry_details')->insert($data7);

					$total_debit += $total_invoic_amount;

				
					$data8=array(
						'header_id'    		=>  $header, 
						'gl_id'		 		=>  $gl_bank_cash,
						'credit'         	=>  $total_invoic_amount , 
						'debit' 		 	=>  null,
						'created_at'     	=>  $current, 
						'cost_center_id' 	=> '1',
						'is_approve'  	=> 	'1',
						'post_reference' 	=> $request->collection_number .'/'. $j_e_date .'/'. 'Order Collection',
					); 

					DB::table('tbl_journal_entry_details')->insert($data8);

					$total_credit += $total_invoic_amount;

					if($total_debit != $total_credit){

						DB::rollback();
						return redirect(route(in_array("22", $finace ) ? 'finance_colletion_list' : 'company_colletion_list'))->with('alertMessage','Invoice Collection not saved because Debit and Credit value is not same!');

					}else{

						DB::commit();
						return redirect(route(in_array("22", $finace ) ? 'finance_colletion_list' : 'company_colletion_list'))->with('successMessage',$request->collection_number.' '.'Invoice Collection saved successfully');

					}


				}else{
					DB::rollback();
					return redirect(route(in_array("22", $finace ) ? 'finance_colletion_list' : 'company_colletion_list'))->with('alertMessage',"Oops!!!, Paid amount less than 0!");
					
				}
	
			}else{
				DB::rollback();
				return redirect(route(in_array("22", $finace ) ? 'finance_colletion_list' : 'company_colletion_list'))->with('alertMessage',"Oops!!!, Customer doesn't have GL.");

			}

		}else{
			DB::rollback();
			return redirect(route(in_array("22", $finace ) ? 'finance_colletion_list' : 'company_colletion_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again. Finance");
			
		}

		}catch (\Exception $exception) {
			DB::rollback();
			if ($exception->getCode() == 23000) {
				return redirect(route('finance_colletion_list'))->with('alertMessage', 'Please Reload The Page And Try Again'); 
			}else{
				return redirect(route(in_array("22", $finace ) ? 'finance_colletion_list' : 'company_colletion_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");

			}
			

		}catch (\Throwable $exception) {
			DB::rollback();
			 
			return redirect(route(in_array("22", $finace ) ? 'finance_colletion_list' : 'company_colletion_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");
			

		}   


	}

	  
	public function view($id)
	{    
				
		$get_data =DB::table('tbl_company_collection_header')
		->leftJoin('tbl_customer', 'tbl_company_collection_header.customer_id', '=', 'tbl_customer.id')
		->leftJoin('tbl_customer as distributor', 'tbl_company_collection_header.distributor_id', '=', 'distributor.id')
		->leftJoin('tbl_warehouse', 'tbl_company_collection_header.warehouse_id', '=', 'tbl_warehouse.id')
		->select('tbl_company_collection_header.*','tbl_customer.customer_code','tbl_customer.customer_name','distributor.customer_code as dist_code','distributor.customer_name as dist_name','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name')
		->where('tbl_company_collection_header.id', '=',$id)->get()->first();
		
		$get_data_details =DB::table('tbl_company_collection_details')
		->select('tbl_company_collection_details.*')
		->where('tbl_company_collection_details.header_id', '=',$id)->get()->all();
		
		
		
		 return view('Company_Transaction.company_colletion_view',compact('get_data','get_data_details'));
  
	}
		
   public function get_routename_filter_collection($id,$warehouse_url)
    {
			
			$material =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('distributor', '=', $id)->where('warehouse_type', '=',1);
		    ?>
			<option  value="">     </option>
			<?php
			  foreach($material as $material_name)
				{
					?>
					<option <?php if($material_name->id==$warehouse_url) { echo "selected";} ?> value="<?php echo $material_name->id ?>"  ><?php echo $material_name->warehouse_code.' - '.$material_name->warehouse_name ?></option>	
					<?php		
				}
				//return response()->json($get_data);
	  
	}
	  
	  public function company_collection_export($id) 
    {
        return Excel::download(new CompanyCollectionExport($id), 'company_collection.xlsx');
    }
	
	public function company_collection_export_pdf($id)
	 {
		$get_data = DB::table('tbl_company_collection_header')
		         ->leftjoin('tbl_customer','tbl_company_collection_header.customer_id','=','tbl_customer.id')
		         ->leftjoin('tbl_warehouse','tbl_company_collection_header.warehouse_id','=','tbl_warehouse.id')
				 ->leftjoin('tbl_company','tbl_company_collection_header.warehouse_id','=','tbl_company.id')
				 ->leftJoin('tbl_city as city', 'tbl_company_collection_header.warehouse_id', '=', 'city.company_id')
				 ->leftJoin('tbl_country as country', 'tbl_company_collection_header.warehouse_id', '=', 'country.company_id')
		        
		         ->leftJoin('tbl_customer as distributor', 'tbl_company_collection_header.distributor_id', '=', 'distributor.id')
		         ->leftjoin('tbl_currency_type','tbl_company_collection_header.currency','=','tbl_currency_type.id')
		  
                  ->select('tbl_customer.*','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_company_collection_header.collection_number','tbl_company_collection_header.customer_type as customer_type_id','distributor.customer_code as dist_code','distributor.customer_name as dist_name','tbl_currency_type.currency_notation','tbl_company_collection_header.created_at','tbl_company_collection_header.collection_type','tbl_company_collection_header.account_no','tbl_company_collection_header.bank_name','tbl_company_collection_header.branch_no','tbl_company_collection_header.cheque_no','tbl_company_collection_header.cheque_date','tbl_company.company_name','tbl_company.address as com_address','tbl_company.company_tin_no as com_tin_no','tbl_company.contact_no as com_contact','tbl_company.email_id as com_email','city.city_name','country.country_name',)
				  ->where('tbl_company_collection_header.id','=',$id)
				 ->get()->first();
				// dd($get_data);
			$get_data_details =DB::table('tbl_company_collection_details as c')
			->select('c.invoice_no','c.outstanding_dr','c.outstanding_cr','c.paid_amt','c.credit_amt')
	    ->where('c.header_id','=',$id)
	   ->get()
	   ->all();
		 $pdf=PDF::loadView('export.pdf.company_collection_invoice_pdf',compact('get_data','get_data_details'));
		  
		  return $pdf->download('collection_invoice.pdf');
	
        
	    //return response()->json($get_data);
	 }

	 public function get_advance_payment($customer_id){

		$total = DB::table('tbl_customer as customer')
				->leftJoin('tbl_advance_payment as payment','customer.id','=','payment.distributor')
				->select(DB::raw('SUM(payment.advance_payment) as advance_payment'))
				->where('customer.id',$customer_id)
				->groupBy('customer.id')->get();
		// dd($total[0]->advance_payment);
		return $total[0]->advance_payment ? $total[0]->advance_payment : '0';

	 }
		
 }
