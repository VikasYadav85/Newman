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
class CompanyStockTransferController extends Controller
 {	

  public function list(Request $request)
   {   
	    $role=login_role_info();
       
		if($role->is_route_access==1)   
		{
			$warehouse =WarehouseModel::all()->sortByDesc('id')->where('warehouse_type', 1)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id));
		}else{
			$warehouse =WarehouseModel::all()->sortByDesc('id')->whereIn('warehouse_type', [0,1])->where('status', '=', 'active');
		}
		//dd($warehouse);
		
			return view('Stock_Management.company_stock_transfer_list',compact('warehouse'));
	}
	
	public function company_stock_transfer_list_ajax(Request $request)
	{
		$role=login_role_info();
		
		if($request->ajax()) {	
			$current_date=date("Y-m-d");	
			$where="";		
			if(count($request->all()) < 1)
				{
					$where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$current_date."' and '".$current_date."'"; 
				} 
			
			if($request->get('fromdate') != '')
				{
					$where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$request->get('fromdate')."' and '".$request->get('todate')."'"; 
				}
					
					
		/* 	if($request->get('warehouse')!='')
				{
				$where .= " AND riheader.from_warehouse = '".$request->get('warehouse')."'";
				}  */

				if($role->is_route_access==1)
				{
					$where .= " AND riheader.from_warehouse IN(".$role->warehouse_id.")";
					
				}
				
				$get_data = DB::select("SELECT riheader.*, 
				warehouse.warehouse_code,warehouse.warehouse_name,
				warehouse1.warehouse_code as transfer_w_code,warehouse1.warehouse_name as transfer_w_name,tbl_reason.reason_code,tbl_reason.reason_name					
				FROM tbl_company_stock_transfer_header as riheader
				LEFT JOIN tbl_warehouse as warehouse on riheader.from_warehouse=warehouse.id
				LEFT JOIN tbl_warehouse as warehouse1 on riheader.transfer_warehouse=warehouse1.id
				LEFT JOIN tbl_reason on riheader.transfer_reason=tbl_reason.id
				WHERE riheader.id IS NOT NULL ".$where." ORDER BY id DESC "); 
			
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
					$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="company_transfer_stock_view/'.$warehouse_stocks['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" href="company_stock_transfer_export/'.$warehouse_stocks['id'].'"><i class="fas fa-download" aria-hidden="true"> Export </i> </a><a class="dropdown-item" href="company_stock_transfer_pdf/'.$warehouse_stocks['id'].'"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a></ul>  </div>';
					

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
	 
	  $result =DB::table('tbl_company_stock_transfer_header')->get()->sortByDesc('id')->first();
	  if($result=='')
		{
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->stock_transfer_number;
			//dd($last_code);
		}
		
	  else
		{
			 $getcode = $result->stock_transfer_number; 
			 $last_code = ++$getcode;
		}  
	 
	   $details = new LoginDetailsModels;
	    $login_details=$details->login_details();
	    $warehouse=explode(",",$login_details['warehouse_id']);
	    $route=explode(",",$login_details['route_id']);
		 
	   $material =MaterialMasterModel::orderBy('material_name')->where('status', '=', 'active')->get();
	   $reason1 =ReasonModel::all()->sortByDesc('id')->where('status', '=', 'active');
	   
	   $role=login_role_info();
       
		if($role->is_route_access==1)
		{	
	     $warehouse=WarehouseModel::WhereIn('warehouse_type',[0,1,3,4])->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
		}
		else{
			$warehouse=WarehouseModel::WhereIn('warehouse_type',[0,1,3,4])->where('status','=','active')->orderbyDesc('id')->get();
			 
			}

		//dd( $login_details);	
		$material_category =DB::table('tbl_material_category') ->select('tbl_material_category.*')->where('status', '=', 'active')->get()->all();
		
		return view('Stock_Management.company_stock_transfer',compact('warehouse', 'last_code', 'material_category','material','reason1','login_details'));
	}
	
   public function view($view)
	{   

		//$user_id=Session::get('user_id');
		$get_data =DB::table('tbl_company_stock_transfer_header')

		->leftJoin('tbl_warehouse', 'tbl_company_stock_transfer_header.from_warehouse', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_warehouse as t_warehouse', 'tbl_company_stock_transfer_header.transfer_warehouse', '=', 't_warehouse.id')
		->leftJoin('tbl_reason', 'tbl_company_stock_transfer_header.transfer_reason', '=', 'tbl_reason.id')
		
		->select('tbl_company_stock_transfer_header.*',
		'tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','t_warehouse.warehouse_name as t_warehouse_name','t_warehouse.warehouse_code as t_warehouse_code','tbl_reason.reason_code','tbl_reason.reason_name')->where('tbl_company_stock_transfer_header.id', '=',$view)->get()->first();
		 
		
		if (!is_object($get_data)) {
			
			return redirect(route('company_stock_transfer_list'))->with('alertMessage', "No Record Found");
			  } 
		$get_data_details =DB::table('tbl_company_stock_transfer_details')

	    ->leftJoin('tbl_material_master', 'tbl_company_stock_transfer_details.material_id', '=', 'tbl_material_master.id')
	    ->leftJoin('tbl_unit_of_measurement', 'tbl_company_stock_transfer_details.uom_id', '=', 'tbl_unit_of_measurement.id')
	  

	    ->select('tbl_company_stock_transfer_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation')->where('tbl_company_stock_transfer_details.header_id', '=', $view)->get()->all();
	  
		   //dd($get_data_details);  
		
		return view('Stock_Management.company_stock_transfer_view',compact('get_data','get_data_details'));
	}
			
   public function warehouse_material_details($id)
	{ 	
		$get_data=WarehouseStockModel::all()->sortByDesc('id')->where('warehouse_id','=',$id);
		$material_category =DB::table('tbl_material_category') ->select('tbl_material_category.*')->where('status', '=', 'active')->orderByDesc('id')->get()->all();
	
	}

   public function get_transfer_warehouse_list($id)
	{ 
      $details = new LoginDetailsModels;
	    $login_details=$details->login_details();
	    $warehouse=explode(",",$login_details['warehouse_id']);
	    $route=explode(",",$login_details['route_id']);	

		$role=login_role_info();
       
		if($role->is_route_access==1)
		{	
	   
		 $get_data=WarehouseModel::all()->sortByDesc('id')->where('id','!=',$id)->whereIn('warehouse_type', [0,1,3,4])->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id));
		}
		else{
			$get_data=WarehouseModel::where('id','!=',$id)->whereIn('warehouse_type',  [0,1,3,4])->where('status', '=', 'active')->get();
			}
 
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
	
	public function get_category_details($id)
	 { 	
		$get_data=WarehouseModel::get()->where('status', '=', 'active')->all();		
		$material_category =DB::table('tbl_material_category') ->select('tbl_material_category.*')->where('status', '=', 'active')->get()->all();		
		$get_transfer_warehouse=WarehouseModel::get()->where('id','!=',$id)->all();   	
		return view('Company_Transaction.company_stock_transfer',compact('get_data','material_category','get_transfer_warehouse'));
		
	 }
		
		
	public function save(Request $request)
	 {

		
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
		->get()->first();

		$data3=array
				    (
					
					  'stock_transfer_number'    => $request->stock_transfer_number,  
					  'from_warehouse'           => $request->warehouse,
					  'transfer_warehouse'       => $request->transfer_warehouse,
					  'transfer_date'            => $request->transfer_date,
					  'reason_type'              => $request->reason_type,
			          'transfer_reason'          => $request->reason_is,
					  'remark'                   => $request->remark,
					  'status'                   => 'transferred',
					  'created_at'               => $current,
					  'created_user'       		 => $user_id,
				      'company_id'       		 => $login_user->company_id,
			        );
					
		            $header_id =DB::table('tbl_company_stock_transfer_header')->insertGetId($data3); 
		 
		 if(count($request->material_name)>0)
		   {
				foreach($request['material_name'] as $key => $n)
				  {
				   if($request->quantity[$key ]!='')
				     {
					   $material_details= DB::table('tbl_material_master')
							->select('tbl_material_master.uom_id', 'tbl_material_master.material_category_id',  'tbl_material_master.material_types_id')
							->where('tbl_material_master.id','=',$request->material_name[$key ])
						    ->get()->first();
					   
							   
				   $data2=array(
								 'material_id'           => $request->material_name[$key ],
								 'header_id'             => $header_id,
								 'uom_id'                => $request->uomh[$key ],
								 'material_category_id'  => $material_details->material_category_id,
								 'stock_qty'             => $request->quantity[$key ],
								 
								 'balance_qty'           => $request->discount[$key ],
								 'created_at'            => $current,
							   );
							 
						 DB::table('tbl_company_stock_transfer_details')->insert($data2); 
						 
						 //storing data in warehouse_stock
							 $material_master = DB::table('tbl_warehouse_stock')
							  ->where('tbl_warehouse_stock.warehouse_id','=',$request->transfer_warehouse)
							  ->where('tbl_warehouse_stock.material_id','=',$request->material_name[$key])
							  ->get()->all();
							  
							  $count=count($material_master);
							  if($count>0)
							    {
								
								  // reducing from 1st warehouse
								  $query = DB::table('tbl_warehouse_stock')
								  ->where('warehouse_id', $request->warehouse)
								  ->where('material_id','=',$request->material_name[$key]);
								  
								   $query->decrement('qty',$request->quantity[$key]*$request->packing_size[$key]);
								   
									// increamenting from 2nd warehouse
								   $query = DB::table('tbl_warehouse_stock')
								  ->where('warehouse_id', $request->transfer_warehouse)
								  ->where('material_id','=',$request->material_name[$key]);
								   $query->increment('qty',$request->quantity[$key]*$request->packing_size[$key]);
								}
							  else
							    {
								   // reducing from 1st warehouse
								   $query = DB::table('tbl_warehouse_stock')
								   ->where('warehouse_id', $request->warehouse)
								   ->where('material_id','=',$request->material_name[$key]);
								   
								    $query->decrement('qty',$request->quantity[$key]*$request->packing_size[$key]);
								   //when stock does not exist
								  
									 $warehouse_details = DB::table('tbl_warehouse')
										->select('tbl_warehouse.region',  'tbl_warehouse.sub_region')
										->where('tbl_warehouse.id','=',$request->transfer_warehouse)
										->get()->first();
							
						   
							   $data4=array(
											 'region'                => $warehouse_details->region,
											 'subregion'             => $warehouse_details->sub_region,
											 'warehouse_id'          => $request->transfer_warehouse,
											 'material_category_id'  => $material_details->material_category_id,
											 'material_id'           => $request->material_name[$key],
											 'uom_id'                => $material_details->uom_id,
											 'qty'                   => $request->quantity[$key ]*$request->packing_size[$key],
											 'material_type'         => $material_details->material_types_id,
											 'created_at'            => $current,
											 'created_user'       	 => $user_id,
											 'company_id'       	 => $login_user->company_id,
											);	
						  			
						   DB::table('tbl_warehouse_stock')->insert($data4);
						   
						   
							   }
							 
					  } 
				 }
	  
			}
			 	
			return redirect(route('company_stock_transfer_list'))->with('successMessage','Stock Transfered Successfully');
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
	 
	 public function get_material()
	 {
		
		$material =MaterialMasterModel::orderBy('material_name')->where('status', '=', 'active')->get();
	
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
	
	public function company_stock_transfer_export($id){
		
		return Excel::download(new StockTransferExport($id),'stock_export.xlsx');
	}
	
	public function company_stock_transfer_pdf($id){
		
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
 }
