<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\CurrencyTypeModel;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use QrCode;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Exports\CompanyCreditExport;
use App\Exports\CreditExport;  
use Yajra\Datatables\Datatables;
use App\Models\ManageCodeModel;
use App\Models\MaterialMasterModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\CustomerModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\UserModel;
use App\Models\JournalEntryHeaderModel;
use App\Models\JournalEntryDetailsModel;
use App\Models\GLMasterModel; 
use App\Models\TradingCenterModel;
use App\Models\CustomerTypeModel;
use App\Models\CompanyOutstandingModel;
use App\Models\CompanyCreditNoteModel;
use App\Models\LoginDetailsModels;
use App\Models\ReasonTypeModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Session;
use Illuminate\Http\Response;

class CompanyCreditNoteController extends Controller
 {
   public function list(Request $request)
	{
		 
		$role=login_role_info();

		if($role->is_route_access==1)
		{ 
		  $warehouseIds = explode(',', $role->warehouse_id);
		  $warehouse=WarehouseModel::whereIn('id', $warehouseIds)->where('status', 'active')->orderByDesc('id')->get();
		  }else{
		  $warehouse =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type', [1])->OrderByDesc('id')->get();
		} 
		 
		return view('Company_Transaction.company_credit_note_list',compact('warehouse'));
	
	 }
	 
	  public function company_credit_note_list_ajax(Request $request)
       {
		$role = login_role_info();
		if ($request->ajax()) {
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

		  if($request->customer_id!='')
		  {
			$where .= "AND riheader.customer = '".$request->customer_id."'";
		  } 	
		if($request->warehouse!='')
		  {
			$where .= "AND riheader.warehouse = '".$request->warehouse."'";
		  } 
 
		  if($role->is_route_access==1)
		  { 
			  $where .= "AND riheader.warehouse in(".$role->warehouse_id.")";
		  }

		 $get_data = DB::select("SELECT riheader.*, 
		      customer.customer_code,customer.customer_name,
		      delivery_no.company_delivery_number,
		      warehouse.warehouse_code,warehouse.warehouse_name,
		      currency.currency_notation,customer_typ.customer_type_name		
		      FROM tbl_company_credit_note_header as riheader
		      LEFT JOIN tbl_customer as customer on riheader.customer=customer.id
			  LEFT JOIN tbl_customer_type as customer_typ on riheader.customer_type=customer_typ.id
		      LEFT JOIN tbl_company_delivery_header as delivery_no on riheader.company_credit_delivery_number=delivery_no.id
              LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse=warehouse.id
		      LEFT JOIN tbl_currency_type as currency on riheader.currency=currency.id 
		      WHERE riheader.id IS NOT NULL ".$where." ORDER BY id DESC  ");  
		
		
		    $array_data=array();
		foreach($get_data as $key=>$row){
			$array_data[$key]['cn_code']      		= $row->company_credit_note_number;
			$array_data[$key]['customer_type']    	= ($row->customer_type_name);
			$array_data[$key]['cn_date']    		= date("d M Y g:i A", strtotime($row->created_at));
			$array_data[$key]['customer']  			= ucfirst($row->customer_name);
			$array_data[$key]['warehouse'] 	 		= ucfirst($row->warehouse_name);
			$array_data[$key]['cn_value'] 	 		= $row->currency_notation .' '.number_format($row->total_delivery_value,2);
			$array_data[$key]['delivery_code'] 	 	= $row->company_delivery_number;
			$array_data[$key]['id']         		= $row->id;
		} 


		return Datatables::of($array_data)
		  ->addColumn('action', function ($array_data) {
		  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="company_credit_note_view/' .$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" href="companycreditexport/' .$array_data['id']. '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a> <a class="dropdown-item" href="companycreditexport_pdf/' .$array_data['id']. '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a> </ul>  </div>';
		

		  return $edit_button;
		})
		 ->rawColumns(['action'])
		 ->make(true);

		}	
  
    }
	
	public function add()
     { 
		$role=login_role_info();
        if($role->is_route_access==1)
		{
			$distibutor=CustomerModel::where('customer_type', '=', 2)->where('status', '=', 'active')->whereIn('id',explode(",",$role->distributor_id))->get();
		}
		else{     
			$distibutor=CustomerModel::where('customer_type', '=', 2)->where('status', '=', 'active')->get();
		}
		 
		    $user_id=Session::get('user_id');	  
		    $result = DB::table('tbl_company_credit_note_header')
		      ->select('tbl_company_credit_note_header.company_credit_note_number','tbl_company_credit_note_header.id')->get()->sortByDesc('id')->first();
	 
		 if($result=='')
		   {
			  $getcode = ManageCodeModel::where('id', 1)->first();
			  $last_code = $getcode->company_credit_note_number;
		   }
		 else
		   {
			  $getcode = $result->company_credit_note_number; 
			  $last_code = ++$getcode;
		   }

			$material_master = DB::table('tbl_material_master')
			->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation')				
			->get()->all();
			
			$material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
            $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
 
			$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
		 
			$distribution_type =CustomerTypeModel::Where('id','!=','1')->where('status', '=', 'active')->get()->all();

			 
		 
		    return view('Company_Transaction.company_credit_note',compact('last_code','distribution_type','material_master','material_category','material','login_user','distibutor'));
		 
      }
		  
	 public function get_delivery_number_details2($id,$return,$cust_type,$distibutor_id,$custommer_id)
      {
		//dd($id,$return,$cust_type,$distibutor_id,$custommer_id,$warehouse_id);
		    $role=login_role_info();
		 
			$order_name =DB::table('tbl_company_delivery_header')
				->leftJoin('tbl_customer', 'tbl_company_delivery_header.customer', '=', 'tbl_customer.id')
				->select('tbl_company_delivery_header.*','tbl_customer.customer_name','tbl_customer.customer_code')
				->where('tbl_company_delivery_header.order_type', '=',$return)
				->where('tbl_company_delivery_header.customer', '=',$custommer_id)
				->where('tbl_company_delivery_header.is_credit', '=', '0')->get()->all();
 		   
		    $get_data =DB::table('tbl_company_delivery_header')		
		    ->select('tbl_company_delivery_header.*')->where('tbl_company_delivery_header.id', '=',$id)-> get()->first();
		 
		   
		   $get_order_number =DB::table('tbl_return_order_header')
              ->select('tbl_return_order_header.return_order_number','tbl_return_order_header.id')
			  ->where('tbl_return_order_header.id', '=',$get_data->return_number)->get()->first();
			 
		    $get_data_details =DB::table('tbl_company_delivery_detail')
		      ->leftJoin('tbl_material_master', 'tbl_company_delivery_detail.material_id', '=', 'tbl_material_master.id')
		      ->leftJoin('tbl_unit_of_measurement', 'tbl_company_delivery_detail.uom', '=', 'tbl_unit_of_measurement.id')
			  ->leftJoin('tbl_reason_type', 'tbl_company_delivery_detail.resion', '=', 'tbl_reason_type.id')
              ->select('tbl_company_delivery_detail.*','tbl_material_master.material_name','tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.uom_code','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation','tbl_reason_type.reasion_type')->where('tbl_company_delivery_detail.header_id', '=', $id)
			  ->orderBy('tbl_material_master.material_name', 'asc')
			  ->get()->all();
			  $distibutor=CustomerModel::where('customer_type', '=', 2)->where('status', '=', 'active')->get();
		  
			 
				$customer =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',$cust_type)->where('status', '=', 'active');
				$distribution_type =CustomerTypeModel::where('id','!=','1')->where('status', '=', 'active')->get();
				$warehouse =WarehouseModel::all()->sortByDesc('id')->where('warehouse_type', '=',50)->where('distributor', '=',0)->where('status', '=', 'active');
				 
		
		    $user_id=Session::get('user_id');
		
		    $login_user = DB::table('tbl_user')
		      ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		      ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		      ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
		      ->where('tbl_user.id', '=', $user_id)
		      ->get()->first(); 
		   
		    $user_id=Session::get('user_id');
  
		    $result = DB::table('tbl_company_credit_note_header')
		    ->select('tbl_company_credit_note_header.company_credit_note_number','tbl_company_credit_note_header.id')->get()->sortByDesc('id')->first();
		 
		    if($result=='')
		      {
			    $getcode = ManageCodeModel::where('id', 1)->first();
			    $last_code = $getcode->company_credit_note_number;
		      }
		    else
		      {
			    $getcode = $result->company_credit_note_number; 
			    $last_code = ++$getcode;
		      }

			 $material_master = DB::table('tbl_material_master')
				->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
				->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation')
			    ->get()->all();
				
			 $material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=',  'active');
			 $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
			   
			  $login_user = DB::table('tbl_user')
			   ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			   ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			   ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
			   ->where('tbl_user.id', '=', $user_id)
			   ->get()->first();

			   if($role->is_route_access==1)
			   { 
				 $warehouseIds = explode(',', $role->warehouse_id);
				   $warehouse_direct=WarehouseModel::whereIn('id', $warehouseIds)->where('status', 'active')->orderByDesc('id')->get();
					   }else{
				   $warehouse_direct =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type', [0,1])->OrderByDesc('id')->get();
			   } 
				
				$cust_types = $cust_type;
		    return view('Company_Transaction.company_credit_note',compact('last_code','material_master','material_category','material','login_user','get_data','get_data_details','order_name','get_order_number','distibutor','customer','distibutor','warehouse','distribution_type','warehouse_direct','cust_types'));
	  }
	 
	 public function get_delivery_number2($id,$customer_id)
	  {		 
		$get_data1 =DB::table('tbl_company_delivery_header')
			->leftJoin('tbl_customer', 'tbl_company_delivery_header.customer', '=', 'tbl_customer.id')
			->select('tbl_company_delivery_header.*','tbl_customer.customer_name','tbl_customer.customer_code')
			->where('tbl_company_delivery_header.order_type', '=',$id)
			->where('tbl_company_delivery_header.customer', '=',$customer_id)
			->where('tbl_company_delivery_header.is_credit', '=', '0')
			->orderBy('tbl_company_delivery_header.company_delivery_number', 'desc')
			->get()->all();
			 
		 ?>
		   <option  value="">     </option>
		 <?php
		foreach($get_data1 as $order_name)
		  {
				?>
				<option value="<?php echo $order_name->id ?>"  ><?php echo $order_name->company_delivery_number .' ( '. $order_name->customer_code.' - '. $order_name->customer_name .')' ?> </option>	
				<?php		
		  }
	
	  }
	  
	public function save(Request $request)
	{ 
	   // dd($request);
	   $get_cust =DB::table('tbl_company_delivery_header')		        
		->select('tbl_company_delivery_header.customer','tbl_company_delivery_header.warehouse','tbl_company_delivery_header.delivery_date',
		'tbl_company_delivery_header.distribution_type','tbl_company_delivery_header.tin_no','tbl_company_delivery_header.remark')
		->where('tbl_company_delivery_header.id', '=',$request->delivery_number)
		->where('tbl_company_delivery_header.is_credit', '=', '0')->get()->first();
			 
	    $current = Carbon::now();
	    $user_id=Session::get('user_id');
	 
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id','tbl_user.company_id', 'tbl_company.currency_id','tbl_currency_type.currency_notation',
		'tbl_currency_type.id as currency_id','tbl_company.menu_id')
		->where('tbl_user.id', '=', $user_id) 
		->get()->first();

		DB::beginTransaction();
		try{
		 
			//add flag in delevery
			DB::table('tbl_company_delivery_header')
			->where('id', $request->delivery_number)
			->update(['is_credit' => '1']);

			//add flag in return
			DB::table('tbl_return_order_header')
			->where('id', $request->return_order_d)
			->update(['status' => '2']);
		
			//getting credit days of customer
			$customer_creditdays = DB::table('tbl_customer')
			->select('tbl_customer.credit_days')->where('tbl_customer.id', '=', $get_cust->customer)->get()->first();
		
			//adding credit days with current date
			$current_date=date("Y-m-d");  
			$date=date_create($current_date);
			date_add($date,date_interval_create_from_date_string(" ".$customer_creditdays->credit_days." days"));
			$due_date= date_format($date,"Y-m-d");
			
			$distributor_id=null;
			if($request->customer_type==2)
			{
				$distributor_id=$request->distributor; 
			}else{
				
			}


			// Finace tbl j entry store data
			
			$data3=array
			(
				'company_credit_note_number'        =>  $request->company_credit_note_number,
				'currency'           				=>  $login_user->currency_id, 
				'customer_type'                     =>  $request->customer_type,
				'distributor_id'                    =>  $distributor_id, 
				'company_credit_delivery_number'    =>	$request->delivery_number,
				'delevary_date'         		    =>  $get_cust->delivery_date,
				'customer'             		     	=>  $get_cust->customer,
				'warehouse'          				=>  $get_cust->warehouse,
				'distribution_type'  				=>  $get_cust->distribution_type,
				'remark'          				    =>  $get_cust->remark,
				'tin_no'          				    =>  $get_cust->tin_no,
				'return_order_d'         		    =>  $request->return_order_d, 
				'order_type'         			    =>  $request->order_typehidden,
				'total_gross'         			    =>  $request->gross_amount_totali,
				'net_total_amount'    			    =>  $request->net_amount_totali,
				'total_Excise'       			    =>  $request->excise_amount_totali,
				'total_vat'       			        =>  $request->vat_amount_totali, 
				'total_discount'    			    =>	'0',
				'total_delivery_value' 			 	=>  $request->invoice_amount_totali,
				'created_at'         				=> 	$current,
				'created_user'       			    => 	$user_id,
				'company_id'       			        => 	$user_id,
				
				);
			 //	dd($data3);
				//outstanding		
				$header_id =DB::table('tbl_company_credit_note_header')->insertGetId($data3);		 
				$data=new CompanyOutstandingModel;
				$data->customer=$get_cust->customer;
				$data->warehouse=$get_cust->warehouse;
				$data->invoice_id=$header_id;
				$data->invoice_number=$request->company_credit_note_number;
				$data->invoice_total=$request->invoice_amount_totali;
				$data->invoice_paid=$request->invoice_amount_totali;;
				$data->invoce_outstandig=0;
				$data->due_date=$due_date;
				$data->invoice_date=$current_date;
				$data->distributor_id=$distributor_id;
				$data->delivery_type='is_credit_note';
				$data->credit_amount=$request->invoice_amount_totali;
				//dd($data);
				$data->save();
             //  dd($request->material_name1);
			  
			 
				 foreach($request['material_name1'] as $key => $n)
				   {
					 if($request->quantity1[$key ]!='')
					   {
					
					$data2=array(
					'material_id'		=> $request->material_name1[$key ],
					'header_id'     	=> $header_id,
					'uom'           	=> $request->uom[$key ],
					  'unite_price'   	=> $request->price1[$key ],
					 'gross_total'   	=> $request->gross1[$key ], 
					  'total'         	=> $request->total1[$key ],
					 'vat'           	=> $request->vat[$key ],
					 'excise'        	=> $request->excise[$key ],
					 'net_amount'     	=> $request->net_amount[$key ], 
					 'quantity'      	=> $request->quantity1[$key ], 
					 'base_qty'      	=> $request->packing_size[$key ], 
					  'created_at'    	=> $current,
					);
					// dd($data2); 
					DB::table('tbl_company_credit_note_details')->insert($data2); 
					} 
				}
			 
				$current_now=Carbon::now();
				$financial_year = financial_year();
				 
				$financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);
			   
              if($financial_dates){
				//finance data store in explode  Company_wise_menu()
				$finace = explode(',', $login_user->menu_id);  


				//finance junral entry data store 
				if(in_array("22", $finace))
				{
					
					$gl_master = DB::table('tbl_gl_master')
					->leftJoin('tbl_customer','tbl_gl_master.customer_gl','=', 'tbl_customer.id')
					->select('tbl_gl_master.id','tbl_gl_master.customer_gl','tbl_customer.revenu_gl') 
					->where('customer_gl', '=',  $request->customer_id)
					->first(); 
					//dd($gl_master);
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

						$total_amount = 0;
						
						$total_amount = $request->net_amount_totali+$request->excise_amount_totali+$request->vat_amount_totali;

						$total_debit = 0;
						$total_credit = 0;

						//finance tbl j entery insert   
						$data6=array(
						'journal_code'        => $last_codess,
						'journal_date'        => $j_e_date,
						'remark'			  => $get_cust->remark,
						'currency'            => $login_user->currency_id,
						'company_id'          => $login_user->company_id, 
						'total_dr'       	  => $request->invoice_amount_totali, 
						'total_cr'            => $total_amount,
						//'warehouse_id'         => $get_cust->warehouse,
						'created_at'          => $current,
						'entered_by'          => $user_id,
						'approved_by'     	  =>  $user_id, 
						'approved_date'		  =>  $j_e_date,
						'status'		      =>	'approved', 
						'transaction_code'    => $request->company_credit_note_number,
						'transaction_id'	  =>	$header_id,
						'transaction_source'  =>	'Order Credit',
						'created_user'        => 	$user_id,

						);
					
						$header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
					
						//updated in credit tbl 
						DB::table('tbl_company_credit_note_header')
						->where('id',$header_id)  
						->update(['jv_id' => $header,
						'journal_entry_code'       =>  $last_codess,
						'journal_entry_date'       =>   $j_e_date]); 

						$data7=array(
						'header_id'      	=>  $header, 
						'gl_id'		 		=>  $gl_master->id,
						'credit' 		 	=>  $request->invoice_amount_totali ,
						'created_at'     	=>  $current, 
					//	'warehouse_id'         => $get_cust->warehouse,
						'cost_center_id' 	=>  null,
						'is_approve'  	    => 	'1',
						'post_reference' 	=>  $request->company_credit_note_number .'/'. $current_date .'/'. 'Order Credit',
						);

						DB::table('tbl_journal_entry_details')->insert($data7);

						$total_credit += $request->invoice_amount_totali;

		
						if($request->vat_amount_totali>0){

							$data8=array(

							'header_id'      =>  $header, 
							'gl_id'		     =>  45,
							'debit'          =>  $request->vat_amount_totali , 
							//'debit' 		 =>  null,
							'created_at'     =>  $current, 
						//	'warehouse_id'         => $get_cust->warehouse,
							'cost_center_id' =>  null,
							'is_approve'  	 =>  '1',
							'post_reference' =>  $request->company_credit_note_number .'/'. $current_date .'/'. 'Order Credit',

							); 
						
						DB::table('tbl_journal_entry_details')->insert($data8);

						$total_debit += $request->vat_amount_totali;	

						}

						if($gl_master->revenu_gl && $request->net_amount_totali>0){

							$data9=array(

							'header_id'     	=> $header, 
							'gl_id'		   		=> $gl_master->revenu_gl,
							'debit'   	   		=> $request->net_amount_totali ,
							//'debit' 		   	=> null,
							'created_at'     	=> $current, 
							//'warehouse_id'         => $get_cust->warehouse,
							'cost_center_id' 	=> null,
							'is_approve'  	    => '1',
							'post_reference' 	=> $request->company_credit_note_number .'/'. $current_date .'/'. 'Order Credit',

							);  

							DB::table('tbl_journal_entry_details')->insert($data9);

							$total_debit += $request->net_amount_totali;

						}

						if($request->excise_amount_totali>0){

							$data10=array(
							'header_id'      =>  $header, 
							'gl_id'		     =>  68,
							'debit'          =>  $request->excise_amount_totali ,
							//'debit' 		 =>  null,
							'created_at'     =>  $current,
						//	'warehouse_id'         => $get_cust->warehouse, 
							'cost_center_id' =>  null,
							'is_approve'  	 =>  '1',
							'post_reference' =>  $request->company_credit_note_number .'/'. $current_date .'/'. 'Order Credit',
							); 
							
							DB::table('tbl_journal_entry_details')->insert($data10);

							$total_debit += $request->excise_amount_totali;

						}

						if($request->total_discount>0){
							$data11=array(
							'header_id'      => $header, 
							'gl_id'		     => 175,
							'debit'          => $request->total_discount , 
							//'debit' 		 => null,
							'created_at'     => $current, 
						//	'warehouse_id'         => $get_cust->warehouse,
							'cost_center_id' => null,
							'is_approve'  	 => '1',
							'post_reference' => $request->company_credit_note_number .'/'. $current_date .'/'. 'Order Credit',
							); 
							
							DB::table('tbl_journal_entry_details')->insert($data11);
							//End finance j entery  
							$total_debit += $request->total_discount;
						}
						

						if((int)$total_debit != (int)$total_credit){
							DB::rollback();
							return redirect(route('company_credit_note_list'))->with('alertMessage','Credit Note not saved because Debit and Credit value is not same!');
	
	
						}else{
							DB::commit();
							return redirect(route('company_credit_note_list'))->with('successMessage',$request->company_credit_note_number.' '.'Credit Note Saved Successfully');
	
						}

					}else{
						DB::rollback();
							return redirect(route('company_credit_note_list'))->with('alertMessage','Customer does not have GL!');
	
					}

				}else{
					DB::rollback();
					return redirect(route('company_credit_note_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");
				}
			}
			else
			{
				DB::rollback();
				return redirect(route('company_credit_note_list'))->with('alertMessage',"The current date is NOT within the financial year");
	
			}
		}catch (\Exception $exception) {
			 
			DB::rollback();
			if ($exception->getCode() == 23000)
				 {
					return redirect(route('company_credit_note_list'))->with('alertMessage',"Please Reload The Page And Try Again");

				 }
				else
				 {
					return redirect(route('company_credit_note_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");

				 }

		}catch (\Throwable $exception) {
			DB::rollback();
			return redirect(route('company_credit_note_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");

		}   

	}
  
	public function view($id)
	{   	
		$user_id=Session::get('user_id');
		$get_data =DB::table('tbl_company_credit_note_header')				
			->leftJoin('tbl_customer', 'tbl_company_credit_note_header.customer', '=', 'tbl_customer.id')
			->leftJoin('tbl_warehouse', 'tbl_company_credit_note_header.warehouse', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_customer_type', 'tbl_company_credit_note_header.customer_type', '=', 'tbl_customer_type.id')
			 ->leftJoin('tbl_user', 'tbl_company_credit_note_header.created_user', '=', 'tbl_user.id')
			->leftJoin('tbl_currency_type', 'tbl_company_credit_note_header.currency', '=', 'tbl_currency_type.id')
			->select('tbl_company_credit_note_header.*','tbl_customer.customer_name','tbl_customer.customer_code',
			'tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_customer_type.customer_type_name','tbl_customer_type.customer_type_code','tbl_currency_type.currency_notation','tbl_user.first_name')->where('tbl_company_credit_note_header.id', '=',$id)->get()->first();
				
		$get_data_details =DB::table('tbl_company_credit_note_details')	  
		  ->leftJoin('tbl_material_master', 'tbl_company_credit_note_details.material_id', '=', 'tbl_material_master.id')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_company_credit_note_details.uom', '=', 'tbl_unit_of_measurement.id')
		  ->leftJoin('tbl_reason_type', 'tbl_company_credit_note_details.resion', '=', 'tbl_reason_type.id') 
          ->select('tbl_company_credit_note_details.*','tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.unit_notation','tbl_reason_type.reasion_type')->where('tbl_company_credit_note_details.header_id', '=', $id)
		  ->orderBy('tbl_material_master.material_name', 'asc')
		  ->get()->all();


		  if (!is_object($get_data)) {
			return redirect(route('company_credit_note_list'))->with('successMessage', "No Record Found");
			  } 
		 $distributer = DB::table('tbl_customer')
			 ->where('tbl_customer.id','=',$get_data->distribution_type)
			 ->select('tbl_customer.id as cst_id', 'tbl_customer.customer_code as custcode','tbl_customer.customer_name')
			  ->get()->first();	
    
		$login_user = DB::table('tbl_user')
		  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
		  ->where('tbl_user.id', '=', $user_id)
		  ->get()->first();			  
 
		$reason =ReasonTypeModel::all()->sortByDesc('id')->where('return_type', '=',$get_data_details[0]->return_type );
  
	   return view('Company_Transaction.company_credit_note_view',compact('get_data','get_data_details','login_user','reason','distributer'));
	
     }
    public function get_warehousename_filter_credit_note($id,$warehouse_url)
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
	  public function credit_report_exportpdf($year,$month)
	 { 	
		return Excel::download(new MaterialPerformanceExport($year,$month), 'company_credit_note.pdf');		  
	 }
	 
	 public function company_credit_export($id) 
    {
        return Excel::download(new CompanyCreditExport($id), 'company_credit.xlsx');
    }

	public function credit_export($id)
	{
		// dd($id);
		return Excel::download(new CreditExport($id), 'credit_note.xlsx');
	}



	public function company_credit_export_pdf($id)
	 {
		// $exists =  Storage::disk('public')->get('/qrimage/1672992668.png');
		// dd($exists );   
		 $user_id=Session::get('user_id');
		$get_data = DB::table('tbl_company_credit_note_header as cc')
		         ->leftjoin('tbl_customer','cc.customer','=','tbl_customer.id')
		         ->leftjoin('tbl_warehouse','cc.warehouse','=','tbl_warehouse.id')
		         ->leftjoin('tbl_currency_type','cc.currency','=','tbl_currency_type.id')
				 ->leftjoin('tbl_company','cc.company_id','=','tbl_company.id')
				 ->leftJoin('tbl_user', 'cc.created_user', '=', 'tbl_user.id')
				->leftJoin('tbl_city as city', 'tbl_customer.city_id', '=', 'city.id')
				->leftJoin('tbl_country as country', 'tbl_customer.country_id', '=', 'country.id')

		         ->leftjoin('tbl_company_delivery_header','cc.company_credit_delivery_number','=','tbl_company_delivery_header.id')
				 ->select('tbl_customer.*','tbl_user.first_name','cc.created_at as created_date','tbl_company_delivery_header.company_delivery_number','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_currency_type.currency_notation','cc.company_credit_note_number','tbl_company.company_name','tbl_company.address as com_address','tbl_company.email_id as com_email','tbl_company.contact_no as com_contact','tbl_company.company_tin_no as com_tin_no','city.city_name','country.country_name','cc.delevary_date','cc.total_delivery_value','cc.total_gross','cc.total_Excise','cc.total_vat','cc.net_total_amount','cc.total_discount','cc.total_delivery_value','tbl_company.company_logo')
		         ->where('cc.id','=',$id)
				 ->get()->first();
				    // dd($get_data);
			$get_data_details =DB::table('tbl_company_credit_note_details')	  
				->leftJoin('tbl_material_master','tbl_company_credit_note_details.material_id', '=', 'tbl_material_master.id')
				->leftJoin('tbl_unit_of_measurement', 'tbl_company_credit_note_details.uom', '=', 'tbl_unit_of_measurement.id')
				->leftJoin('tbl_reason_type', 'tbl_company_credit_note_details.resion', '=', 'tbl_reason_type.id') 
				->select('tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.unit_notation','tbl_reason_type.reasion_type','tbl_reason_type.return_type','tbl_company_credit_note_details.quantity','tbl_company_credit_note_details.unite_price','tbl_company_credit_note_details.total')
				->where('tbl_company_credit_note_details.header_id','=',$id)
			    ->get()->all();
	   
				if(isset($get_data->company_credit_note_number)){
				    $image = QrCode::format('png')->size(200)->errorCorrection('H')->generate("$get_data->company_credit_note_number");

				}else{
					$image = QrCode::format('png')->size(200)->errorCorrection('H')->generate("null");

				}  
		        $path="qrimage/";
				
				$file_path = $path . time() .'.png';
			 
				 Storage::disk('public')->put($file_path, $image);
			 
				//  Storage::disk('public')->delete($file_path, $image);


		    $pdf=PDF::loadView('export.pdf.company_credit_note_pdf',compact('get_data','get_data_details','file_path'));
		  
		    return $pdf->download('company_credit_note.pdf');
	 
	 }
 }
