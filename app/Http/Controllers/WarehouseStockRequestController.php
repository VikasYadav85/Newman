<?php

namespace App\Http\Controllers;  
use Illuminate\Http\Request;
use App\Models\CompanyStockTransferModel;
use App\Models\WarehouseModel;
use App\Models\MaterialMasterModel;
use App\Models\ManageCodeModel;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\CustomerTypeModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\WarehouseStockModel;
use App\Models\CustomerModel;
use App\Models\ClientModel;
use App\Models\ReasonModel;
use App\Models\MaterialCategoryModel;
use Illuminate\Support\Facades\DB;
use App\Models\LoginDetailsModels;
use Carbon\Carbon;
use Session;
use PDF;
use App\Exports\StockTransferExport; 
use Maatwebsite\Excel\Facades\Excel;
use Yajra\Datatables\Datatables;
class WarehouseStockRequestController extends Controller
 {	

  public function list(Request $request)
   {   
	    $role=login_role_info();
    //warehouse_stock_request_edit
		if($role->is_route_access==1)   
		{
			$warehouse =WarehouseModel::all()->sortByDesc('id')->where('warehouse_type', 1)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id));
		}else{
			$warehouse =WarehouseModel::all()->sortByDesc('id')->whereIn('warehouse_type', [0,1])->where('status', '=', 'active');
		}
		//dd($warehouse);
		
			return view('Stock_Management.warehouse_stock_request_list',compact('warehouse'));
	}
	
	public function warehouse_stock_request_list_ajax(Request $request)
	{
		$role=login_role_info();
		
		if($request->ajax()) {	
			$current_date=date("Y-m-d");	
			$query = DB::table('tbl_warehouse_stock_requests_header as riheader')
				->select(
					'riheader.*',
					'warehouse.warehouse_code',
					'warehouse.warehouse_name',
					'warehouse1.warehouse_code as transfer_w_code',
					'warehouse1.warehouse_name as transfer_w_name',
					'tbl_reason.reason_code',
					'tbl_reason.reason_name'
				)
				->leftJoin('tbl_warehouse as warehouse', 'riheader.from_warehouse', '=', 'warehouse.id')
				->leftJoin('tbl_warehouse as warehouse1', 'riheader.transfer_warehouse', '=', 'warehouse1.id')
				->leftJoin('tbl_reason', 'riheader.transfer_reason', '=', 'tbl_reason.id')
				->whereNotNull('riheader.id');

			$current_date = date('Y-m-d'); // Make sure you have this variable set

			if (count($request->all()) < 1) {
				$query->whereBetween(DB::raw("DATE_FORMAT(riheader.created_at, '%Y-%m-%d')"), [$current_date, $current_date]);
			}

			if ($request->get('fromdate') != '') {
				$fromDate = $request->get('fromdate');
				$toDate = $request->get('todate');
				$query->whereBetween(DB::raw("DATE_FORMAT(riheader.created_at, '%Y-%m-%d')"), [$fromDate, $toDate]);
			}

	    	if ($role->is_route_access == 1) {
	  			$warehouses = explode(',', $role->warehouse_id);
				$query->whereIn('riheader.transfer_warehouse', $warehouses);
			} 

			$get_data = $query->orderBy('riheader.id', 'desc')->get();
			
				$warehouse_stock=array();
					foreach($get_data as $key=>$get_filter){
						$warehouse_stock[$key]['warehouse']      = $get_filter->warehouse_name;
						$warehouse_stock[$key]['towarehouse']    = $get_filter->transfer_w_name;
						$warehouse_stock[$key]['reason_type']    = ($get_filter->reason_type==1? "Good Reason":"Bad Reason");
						$warehouse_stock[$key]['reason']         = $get_filter->reason_name;
						$warehouse_stock[$key]['transfer_date']  = date("d-m-Y",strtotime($get_filter->transfer_date));
						$warehouse_stock[$key]['status']         = ucfirst($get_filter->status);
						$warehouse_stock[$key]['id']         	= $get_filter->id;
					} 

				return Datatables::of($warehouse_stock)
				->addColumn('action', function ($warehouse_stocks) {
					$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
					
					<i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="warehouse_stock_request_view/'.$warehouse_stocks['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> 
                    <a class="dropdown-item" href="warehouse_stock_request_download_pdf/'.$warehouse_stocks['id'].'"><i class="fas fa-download" aria-hidden="true"> PDF</i> </a> ';
					
					if($warehouse_stocks['status']=='Pending')
					{			 
					 $edit_button .= '<a class="dropdown-item" href="warehouse_stock_request_edit/' .$warehouse_stocks['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit </i> </a>';
					}
					
					

					return $edit_button;
				})
				->rawColumns(['action'])
				->make(true);
		 
		} 
	     
    }
 
   public function add()
	{ 	
	
	    $details = new LoginDetailsModels;
	    $login_details=$details->login_details();
	    $result =DB::table('tbl_warehouse_stock_requests_header')->get()->sortByDesc('id')->first();
		if($result=='')
		 {
			 $getcode = ManageCodeModel::where('id', 1)->first();
			 $last_code = $getcode->warehouse_stock_number;
				 
		 }
		else
		 {  
			 $getcode = $result->warehouse_stock_number; 
			 $last_code = ++$getcode;
		 }  
	 
	    $details = new LoginDetailsModels;
	    $login_details=$details->login_details();
	    $warehouse=explode(",",$login_details['warehouse_id']);
	    $route=explode(",",$login_details['route_id']);
		 
	   $material =MaterialMasterModel::orderBy('material_name')->where('material_types_id','=','3')->where('status', '=', 'active')->get();
	   $reason1 =ReasonModel::all()->sortByDesc('id')->where('status', '=', 'active');
	   
	   $role=login_role_info();
       
			$warehouse=WarehouseModel::WhereIn('warehouse_type',[0,1,3,4])->where('status','=','active')->orderbyDesc('id')->get();
		  
		$material_category =DB::table('tbl_material_category') ->select('tbl_material_category.*')->where('status', '=', 'active')->get()->all();
		
		return view('Stock_Management.warehouse_stock_request',compact('warehouse', 'last_code', 'material_category','material','reason1','login_details'));
	}

	public function edit($id)
	{ 	
	
		$details = new LoginDetailsModels;
	    $login_details=$details->login_details();

	    $result =DB::table('tbl_warehouse_stock_requests_header')
		->leftJoin('tbl_warehouse', 'tbl_warehouse_stock_requests_header.from_warehouse', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_warehouse as t_warehouse', 'tbl_warehouse_stock_requests_header.transfer_warehouse', '=', 't_warehouse.id')
		->select('tbl_warehouse_stock_requests_header.*','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','t_warehouse.warehouse_name as t_warehouse_name','t_warehouse.warehouse_code as t_warehouse_code')
		->where('tbl_warehouse_stock_requests_header.id',$id)
		->get()->first();

		//dd($result);

		$get_details =DB::table('tbl_warehouse_stock_requests_details')
            ->leftJoin('tbl_material_master', 'tbl_warehouse_stock_requests_details.material_id', '=', 'tbl_material_master.id')
	        ->leftJoin('tbl_unit_of_measurement', 'tbl_warehouse_stock_requests_details.uom_id', '=', 'tbl_unit_of_measurement.id')
	        ->select('tbl_warehouse_stock_requests_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation')->where('tbl_warehouse_stock_requests_details.header_id', '=', $id)
			->get();
			//dd($get_details);
	   $material =MaterialMasterModel::orderBy('material_name')->where('material_types_id','=','3')->where('status', '=', 'active')->get();
	     
		 
		$material_category =DB::table('tbl_material_category') ->select('tbl_material_category.*')->where('status', '=', 'active')->get()->all();
		
		return view('Stock_Management.warehouse_stock_request_edit',compact('result', 'material_category','material','get_details','login_details'));
	}

	
	
   public function view($id)
	{   
 
		$get_data =DB::table('tbl_warehouse_stock_requests_header')
          ->leftJoin('tbl_warehouse', 'tbl_warehouse_stock_requests_header.from_warehouse', '=', 'tbl_warehouse.id')
		  ->leftJoin('tbl_warehouse as t_warehouse', 'tbl_warehouse_stock_requests_header.transfer_warehouse', '=', 't_warehouse.id')
		  ->leftJoin('tbl_reason', 'tbl_warehouse_stock_requests_header.transfer_reason', '=', 'tbl_reason.id')
		  ->leftJoin('tbl_user as user', 'tbl_warehouse_stock_requests_header.approved_by', '=', 'user.id')
		  ->leftJoin('tbl_user as u', 'tbl_warehouse_stock_requests_header.cancel_by', '=', 'u.id') 
		  ->select('tbl_warehouse_stock_requests_header.*','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','t_warehouse.warehouse_name as t_warehouse_name','t_warehouse.warehouse_code as t_warehouse_code','tbl_reason.reason_code','tbl_reason.reason_name','u.user_name as use_name','user.user_name as f_name')->where('tbl_warehouse_stock_requests_header.id', '=',$id)
		  ->first();
		  
		if (!is_object($get_data))
		 {
			 return redirect(route('company_stock_transfer_list'))->with('alertMessage', "No Record Found");
		 } 
		$get_data_details =DB::table('tbl_warehouse_stock_requests_details')
            ->leftJoin('tbl_material_master', 'tbl_warehouse_stock_requests_details.material_id', '=', 'tbl_material_master.id')
	        ->leftJoin('tbl_unit_of_measurement', 'tbl_warehouse_stock_requests_details.uom_id', '=', 'tbl_unit_of_measurement.id')
	        ->select('tbl_warehouse_stock_requests_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation')->where('tbl_warehouse_stock_requests_details.header_id', '=', $id)
			->get();
	    
		return view('Stock_Management.warehouse_stock_request_view',compact('get_data','get_data_details'));
	}
			
   public function warehouse_stock_request_detalis1($id)
	{ 	
		$get_data=WarehouseStockModel::all()->sortByDesc('id')->where('warehouse_id','=',$id);
		$material_category =DB::table('tbl_material_category') ->select('tbl_material_category.*')->where('status', '=', 'active')->orderByDesc('id')->get()->all();
	
	}

   public function get_transfer_warehouse_stock_request_list($id)
	{ 
        $details = new LoginDetailsModels;
	    $login_details=$details->login_details();
	    $warehouse=explode(",",$login_details['warehouse_id']);
	    $route=explode(",",$login_details['route_id']);	

		$role = login_role_info();

			$query = WarehouseModel::query()
				->where('id', '!=', $id)
				->whereIn('warehouse_type', [0, 1, 3, 4])
				->where('status', '=', 'active');

			if ($role->is_route_access == 1) {
				// If the user has route access, filter by the user's warehouse IDs
				$query->whereIn('id', explode(",", $role->warehouse_id));
			}

			// Sort by descending order of 'id' and get the results
			$get_data = $query->orderBy('id', 'desc')->get();

  
		?>
		<option  value=""> </option>
		<?php
		
		foreach($get_data as $warehouse_name)
	      {
			?>
			<option value="<?php echo $warehouse_name->id ?>"  ><?php echo $warehouse_name->warehouse_code.' - '.$warehouse_name->warehouse_name ?></option>	
			<?php		
		  }
		
     }
	
	public function get_warehouse_stock_request_category($id)
	 { 	
		$get_data=WarehouseModel::get()->where('status', '=', 'active')->all();		
		$material_category =DB::table('tbl_material_category') ->select('tbl_material_category.*')->where('status', '=', 'active')->get()->all();		
		$get_transfer_warehouse=WarehouseModel::get()->where('id','!=',$id)->all();   	
		return view('Company_Transaction.company_stock_transfer',compact('get_data','material_category','get_transfer_warehouse'));
		
	 }
		
		
	public function save(Request $request)
	 {

		DB::beginTransaction();
		try{
				$current = Carbon::now();
				$date = str_replace('/', '-', $request->adjust_date);
				$newDate = date("d-m-Y", strtotime($date));
				$user_id=Session::get('user_id');
					
		        $login_user = DB::table('tbl_user')
					->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
					->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
					->select('tbl_user.id','tbl_user.company_id', 'tbl_company.currency_id','tbl_currency_type.currency_notation',
					'tbl_currency_type.id as currency_id','tbl_company.menu_id')
					->where('tbl_user.id', '=', $user_id) 
					->first();

		           $data3=array
				    (
					  'warehouse_stock_number'   => $request->stock_transfer_number,  
					  'from_warehouse'           => $request->warehouse,
					  'transfer_warehouse'       => $request->transfer_warehouse,
					  'transfer_date'            => $request->transfer_date,
					  'reason_type'              => $request->reason_type,
			          'transfer_reason'          => $request->reason_is,
					  'remark'                   => $request->remark,
					  'status'                   => 'pending',
					  'created_at'               => $current,
					  'created_user'       		 => $user_id,
				      'company_id'       		 => $login_user->company_id,
			        );
					
		            $header_id =DB::table('tbl_warehouse_stock_requests_header')->insertGetId($data3); 
		    
		     if(count($request->material_name)>0)
		      {
				foreach($request['material_name'] as $key => $n)
				 {
				   if($request->quantity[$key]!='')
				     {
					      $material_details= DB::table('tbl_material_master')
							->select('tbl_material_master.uom_id', 'tbl_material_master.material_category_id',  'tbl_material_master.material_types_id')
							->where('tbl_material_master.id','=',$request->material_name[$key])
						    ->first();
					    
				           $data2=array(
								 'material_id'           => $request->material_name[$key],
								 'header_id'             => $header_id,
								 'uom_id'                => $request->uomh[$key],
								 'material_category_id'  => $material_details->material_category_id,
								 'stock_qty'             => $request->quantity[$key],
								 'balance_qty'           => $request->discount[$key],
								 'created_user'          => $user_id,
								 'created_at'            => $current,
							   );
							 
						 DB::table('tbl_warehouse_stock_requests_details')->insert($data2); 
					 } 
				 }
	          }
			 
			  DB::commit();
			return redirect(route('warehouse_stock_request_list'))->with('successMessage','Warehouse Stock Request Store Successfully');

		  }
		  catch (\Exception $exception)
		   {
				
			  DB::rollback();
		  
			  if($exception->getCode() == 23000)
			   {
			     return redirect(route('warehouse_stock_request_list'))->with('alertMessage','Please Reload The Page And Try Again');
               }
			  else
			   {
			     return redirect(route('warehouse_stock_request_list'))->with('alertMessage','Oops!!! Something went wrong, please try again');
               }
			  
		   }
		  catch (\Throwable $exception)
		   {
			   DB::rollback();
		       return redirect(route('warehouse_stock_request_list'))->with('alertMessage','Oops!!! Something went wrong, please try again');
           }

	 }


	 public function update(Request $request)
	 {
		//dd($request);
		DB::beginTransaction();
		try{
				$current = Carbon::now();
			 	$user_id=Session::get('user_id');
					
		        $login_user = DB::table('tbl_user')
					->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
					->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
					->select('tbl_user.id','tbl_user.company_id', 'tbl_company.currency_id','tbl_currency_type.currency_notation',
					'tbl_currency_type.id as currency_id','tbl_company.menu_id')
					->where('tbl_user.id', '=', $user_id) 
					->first();

		          
					$detaildfd= DB::table('tbl_warehouse_stock_requests_details')
						->where('header_id', $request->updated_id)
						->get()->first();
				   if($detaildfd!='')   
					 {
						$detaildfd= DB::table('tbl_warehouse_stock_requests_details')
							->where('header_id', $request->updated_id)
							->delete();   
					 }
		            
		     if(count($request->material_name)>0)
		      {
				foreach($request['material_name'] as $key => $n)
				 {
				   if($request->quantity[$key]!='')
				     {
					      $material_details= DB::table('tbl_material_master')
							->select('tbl_material_master.uom_id', 'tbl_material_master.material_category_id',  'tbl_material_master.material_types_id')
							->where('tbl_material_master.id','=',$request->material_name[$key])
						    ->first();
					    
				           $data2=array(
								 'material_id'           => $request->material_name[$key],
								 'header_id'             => $request->updated_id,
								 'uom_id'                => $request->uomh[$key],
								 'material_category_id'  => $material_details->material_category_id,
								 'stock_qty'             => $request->quantity[$key],
								 'balance_qty'           => $request->discount[$key],
								 'created_user'          => $user_id,
								 'created_at'            => $current,
							   );
							 
						 DB::table('tbl_warehouse_stock_requests_details')->insert($data2); 
					 } 
				 }
	          }
			 
			  DB::commit();
			return redirect(route('warehouse_stock_request_list'))->with('successMessage','Warehouse Stock Request Store Successfully');

		  }
		  catch (\Exception $exception)
		   {
				
			  DB::rollback();
		  
			  if($exception->getCode() == 23000)
			   {
			     return redirect(route('warehouse_stock_request_list'))->with('alertMessage','Please Reload The Page And Try Again');
               }
			  else
			   {
			     return redirect(route('warehouse_stock_request_list'))->with('alertMessage','Oops!!! Something went wrong, please try again');
               }
			  
		   }
		  catch (\Throwable $exception)
		   {
			   DB::rollback();
		       return redirect(route('warehouse_stock_request_list'))->with('alertMessage','Oops!!! Something went wrong, please try again');
           }

	 }
				
    public function get_material_price($id,$val,$uom,$reason_type)
	 {
	  
			$alt_unit_price = DB::select('SELECT qty as stock FROM `tbl_warehouse_stock` as ws WHERE ws.warehouse_id='.$id.' AND  `material_id` ='.$val.'');
			
			$s=0;
			$count=count($alt_unit_price);
					if($count > 0)
					echo $alt_unit_price[0]->stock;
					else
					echo $s;
		
	 } 
		
	public function get_material_detailsUom($id,$row)
	 {
			
		$material_master = DB::table('tbl_material_master')
			->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			
			->select('tbl_material_master.*', 'tbl_unit_of_measurement.unit_notation','tbl_unit_of_measurement.uom_code')
			->where('tbl_material_master.id','=',$id)
			->get()->all();
			
		$alt_uom = explode(",",$material_master[0]->alt_uom);
	   
		$key = array_search($material_master[0]->uom_id, $alt_uom);
	   
		$alt_alt_packing_size = explode(",",$material_master[0]->alt_packing_size);
			
		echo $material_master[0]->unit_notation.'-'.$material_master[0]->uom_id.'-'. $alt_alt_packing_size[$key];
				    
	 }
	 
	 public function get_material_warehouse_stock_request()
	 {
		  
		$material =MaterialMasterModel::orderBy('material_name')->where('material_types_id','=','3')->where('status', '=', 'active')->get();
	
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
	  
	public function get_reason($route)
	 { 
        
		  $data =ReasonModel::select('reason_name','id')->where('reason_type','=',$route)->where('status', '=', 'active')->get();
			$html = '';
			if(count($data) > 0) {
				foreach($data as $reason_name) {
					$html .='<option value=""></option>';
					$html .= '<option class="opt_v1" value="' . $reason_name->id . '">'. $reason_name->reason_name;
					$html .= "</option>";
				}
		    return response()->json($html);//then sent this data to ajax success 
	     }
	 }
	
	public function warehouse_stock_request_export($id){
		
		return Excel::download(new StockTransferExport($id),'stock_export.xlsx');
	}
	
	public function warehouse_stock_request_pdf($id){
		
		$user_id=Session::get('user_id');
		
		$company_details = DB::table('tbl_company')
				->leftJoin('tbl_country', 'tbl_company.country_id', '=', 'tbl_country.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->leftJoin('tbl_company_type', 'tbl_company.company_type', '=', 'tbl_company_type.id')
				->leftJoin('tbl_city', 'tbl_company.city_id', '=', 'tbl_city.id')	
			    ->select('tbl_company.*', 'tbl_country.country_name','tbl_currency_type.currency_name','tbl_company_type.company_type_name','tbl_company_type.company_type_code','tbl_city.city_name','tbl_city.city_code','tbl_currency_type.currency_code','tbl_country.country_code')->where('tbl_company.id',Session::get('company_id'))->first();

		$get_data =DB::table('tbl_company_stock_transfer_header')
           ->leftJoin('tbl_warehouse', 'tbl_company_stock_transfer_header.from_warehouse', '=', 'tbl_warehouse.id')
		   ->leftJoin('tbl_warehouse as t_warehouse', 'tbl_company_stock_transfer_header.transfer_warehouse', '=', 't_warehouse.id')
		   ->leftJoin('tbl_reason', 'tbl_company_stock_transfer_header.transfer_reason', '=', 'tbl_reason.id')
		   ->select('tbl_company_stock_transfer_header.*','tbl_warehouse.warehouse_name','tbl_warehouse.contact_no','tbl_warehouse.address','tbl_warehouse.warehouse_code','t_warehouse.warehouse_name as t_warehouse_name','t_warehouse.warehouse_code as t_warehouse_code','tbl_reason.reason_code','tbl_reason.reason_name')->where('tbl_company_stock_transfer_header.id', '=',$id)->get()->first();
		$get_data_details =DB::table('tbl_company_stock_transfer_details')
           ->leftJoin('tbl_material_master', 'tbl_company_stock_transfer_details.material_id', '=', 'tbl_material_master.id')
	       ->leftJoin('tbl_unit_of_measurement', 'tbl_company_stock_transfer_details.uom_id', '=', 'tbl_unit_of_measurement.id')
	       ->select('tbl_company_stock_transfer_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation')->where('tbl_company_stock_transfer_details.header_id', '=', $id)->get()->all();
		   
		$pdf=PDF::loadView('export.pdf.stock_transfer_pdf', compact('get_data','get_data_details','company_details','user_id'));
		return $pdf->download('stock_export.pdf');
	}

	public function warehouse_stock_request_approved($id)
	 {
		  
		DB::beginTransaction();
		try{
		  $current = Carbon::now()->format('Y-m-d H:i:s'); 
		  $user_id=Session::get('user_id');
		  $login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
			'tbl_company.menu_id','tbl_user.company_id')
			->where('tbl_user.id', '=', $user_id)
			->first();
	   
			$get_data =DB::table('tbl_warehouse_stock_requests_header')
			    ->select('tbl_warehouse_stock_requests_header.*')
				->where('tbl_warehouse_stock_requests_header.id', '=',$id)
				->first();
		   
		    $get_data_details =DB::table('tbl_warehouse_stock_requests_details')
				->select('tbl_warehouse_stock_requests_details.*')
				->where('tbl_warehouse_stock_requests_details.header_id', '=', $id)
				->get();
				
			foreach($get_data_details as $key =>$details)
			 {

				$check_stock = DB::table('tbl_warehouse_stock')
					->where('warehouse_id', $get_data->from_warehouse)
					->where('material_id','=',$details->material_id)->first();
					if($check_stock->qty >= $details->stock_qty){
					  
				//storing data in warehouse_stock
				$material_master = DB::table('tbl_warehouse_stock')
					->where('tbl_warehouse_stock.warehouse_id','=',$get_data->transfer_warehouse)
					->where('tbl_warehouse_stock.material_id','=',$details->material_id)
					->first();
				 
				$packing_data=DB::table('tbl_material_uom')->where('material_id',$details->material_id)->where('uom_id',$details->uom_id)->first();
				 
				if($material_master!='')
				{
					
					// reducing from 1st warehouse

					$query = DB::table('tbl_warehouse_stock')
						->where('warehouse_id', $get_data->from_warehouse)
						->where('material_id','=',$details->material_id);
						
					$query->decrement('qty',$details->stock_qty*$packing_data->packing_size);
					
					// increamenting from 2nd warehouse
					$query = DB::table('tbl_warehouse_stock')
						->where('warehouse_id', $get_data->transfer_warehouse)
						->where('material_id','=',$details->material_id);
						$query->increment('qty',$details->stock_qty*$packing_data->packing_size);
				}
				else
				{
					// reducing from 1st warehouse
					$query = DB::table('tbl_warehouse_stock')
						->where('warehouse_id', $get_data->from_warehouse)
						->where('material_id','=',$details->material_id);
						
					$query->decrement('qty',$details->stock_qty*$packing_data->packing_size);
					//when stock does not exist
					$material_details=MaterialMasterModel::get()->sortByDesc('id')->first()->find($details->material_id);	
						$warehouse_details = DB::table('tbl_warehouse')
						    ->select('tbl_warehouse.region',  'tbl_warehouse.sub_region')
						    ->where('tbl_warehouse.id','=',$get_data->transfer_warehouse)
							->first();
				
							$data4=array(
								'region'                => $warehouse_details->region,
								'subregion'             => $warehouse_details->sub_region,
								'warehouse_id'          => $get_data->transfer_warehouse,
								'material_category_id'  => $material_details->material_category_id,
								'material_id'           => $details->material_id,
								'uom_id'                => $material_details->uom_id,
								'qty'                   => $details->stock_qty * $packing_data->packing_size,
								'material_type'         => $material_details->material_types_id,
								'created_at'            => $current,
								'created_user'       	=> $user_id,
								'company_id'       	    => $login_user->company_id,
							);	
						
					    DB::table('tbl_warehouse_stock')->insert($data4);
				    }
				}else{
					DB::rollback();
						return redirect(route('warehouse_stock_request_list'))->with('alertMessage',"Oops!!!, Stock not available please contact user.");

				}
			  }

                DB::table('tbl_warehouse_stock_requests_header')
				->where('tbl_warehouse_stock_requests_header.id', '=', $id)
				->update([  'status'         => 'approved',
							'approved_date'  => $current,
							'approved_by'    => $user_id 
						]);  
  
	   
		     DB::commit();
		     return redirect(route('warehouse_stock_request_list'))->with('successMessage','Warehouse Stock Request Approved Successfully');

		}
		catch (\Exception $exception)
		 {
			  
			DB::rollback();
		        dd( $exception);
			if($exception->getCode() == 23000)
			 {
			   return redirect(route('warehouse_stock_request_list'))->with('alertMessage','Please Reload The Page And Try Again');
			 }
			else
			 {
			   return redirect(route('warehouse_stock_request_list'))->with('alertMessage','Oops!!! Something went wrong, please try again');
			 }
			
		 }
		catch (\Throwable $exception)
		 {
			 DB::rollback();
			 dd( $exception);
			 return redirect(route('warehouse_stock_request_list'))->with('alertMessage','Oops!!! Something went wrong, please try again');
		 }

	 }

	 public function warehouse_stock_request_cancel(Request $request)
	  {
         
		 $current = Carbon::now()->format('Y-m-d H:i:s'); 
		 $user_id=Session::get('user_id');	
		 DB::table('tbl_warehouse_stock_requests_header')
		  ->where('id', $request->pi_id)
		  ->update([
					'status'       		 => 'rejected',
					'cancel_by'    		 => $user_id,
					'cancel_date'  		 => $current,
					'rejected_reason'    => $request->reason_name
				  ]);
		   return redirect(route('warehouse_stock_request_list'))->with('successMessage','Status Rejected Successfully');
	  }


	  public function  warehouse_stock_request_download_pdf ($id)
	  {
		
		$get_data =DB::table('tbl_warehouse_stock_requests_header')
          ->leftJoin('tbl_warehouse', 'tbl_warehouse_stock_requests_header.from_warehouse', '=', 'tbl_warehouse.id')
		  ->leftJoin('tbl_warehouse as t_warehouse', 'tbl_warehouse_stock_requests_header.transfer_warehouse', '=', 't_warehouse.id')
		  ->leftJoin('tbl_reason', 'tbl_warehouse_stock_requests_header.transfer_reason', '=', 'tbl_reason.id')
		  ->leftJoin('tbl_user as user', 'tbl_warehouse_stock_requests_header.approved_by', '=', 'user.id')
		  ->leftJoin('tbl_user as created_user', 'tbl_warehouse_stock_requests_header.created_user', '=', 'user.id')
		  ->leftJoin('tbl_user as u', 'tbl_warehouse_stock_requests_header.cancel_by', '=', 'u.id') 
		  ->leftJoin('tbl_company', 'tbl_warehouse_stock_requests_header.company_id', '=', 'tbl_company.id')
		  ->select('tbl_warehouse_stock_requests_header.*','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','t_warehouse.warehouse_name as t_warehouse_name','t_warehouse.warehouse_code as t_warehouse_code',
		  'tbl_reason.reason_code',
		  'tbl_company.*',        
		  'created_user.first_name as created_user',
		  'tbl_reason.reason_name','u.user_name as use_name','user.user_name as f_name')->where('tbl_warehouse_stock_requests_header.id', '=',$id)
		  ->first();
		  
		if (!is_object($get_data))
		 {
			 return redirect(route('warehouse_stock_request_list'))->with('alertMessage', "No Record Found");
		 } 
		$get_data_details =DB::table('tbl_warehouse_stock_requests_details')
            ->leftJoin('tbl_material_master', 'tbl_warehouse_stock_requests_details.material_id', '=', 'tbl_material_master.id')
	        ->leftJoin('tbl_unit_of_measurement', 'tbl_warehouse_stock_requests_details.uom_id', '=', 'tbl_unit_of_measurement.id')
	        ->select('tbl_warehouse_stock_requests_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation')->where('tbl_warehouse_stock_requests_details.header_id', '=', $id)
			->get();

			
 
			$pdf=PDF::loadView('export.pdf.warehouse_stock_pdf',compact('get_data','get_data_details'));
		   
			return  $pdf->download('warehouse_stock_request.pdf'); 

			 


	  }
 }
