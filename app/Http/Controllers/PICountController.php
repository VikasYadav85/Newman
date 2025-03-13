<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\PICountModel;
use App\Models\WarehouseModel;
use App\Models\CurrencyTypeModel;
use App\Models\ManageCodeModel;
use App\Models\MaterialMasterModel;
use App\Models\TypeModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\CustomerModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\RouteModel;
use App\Models\UserModel;
use App\Models\StockAdjustModel;
use Yajra\Datatables\Datatables;
use App\Models\ReasonModel;
use App\Models\LoginDetailsModels;
use Carbon\Carbon;
use Session;
use PDF;
use App\Exports\PICountExport; 
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;

class PICountController extends Controller
{
	 public function list(Request $request)
	{   
		 $role=login_role_info();
       
			 if($role->is_route_access==1)  
			 {
				  $warehouse=WarehouseModel::where('warehouse_type','=','1')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get()->sortByDesc('id');
			 }
			 else{
				  $warehouse=WarehouseModel::where('warehouse_type','=','1')->where('status', '=', 'active')->get()->sortByDesc('id');     
			 }

		 
		return view('Stock_Management.pi_count_list',compact('warehouse'));  
	}

	public function get_warehouse_filter($warehouse_id)
	{
		  
		$pi_count_no = DB::table('tbl_pi_count_header')->select('pi_count_no')->orderByDesc('id')->where('warehouse_id',$warehouse_id);     

		?>
		<option  value="">  </option>
		<?php
		foreach($pi_count_no as $pi_no)	
		  {
			?>
			<option value="<?php echo $pi_no->pi_count_no ?>" ><?php echo $pi_no->pi_count_no?></option>  	
			<?php		
		  }

	}
	
	public function pi_count_list_ajax(Request $request)
    { 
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
		
	 
			if($request->pi_count_no!='')
			{
				$where .= "AND riheader.pi_count_no = '".$request->pi_count_no."'";
			}
			
			$role=login_role_info();
        

		$get_data = DB::select("SELECT riheader.*, warehouse.warehouse_name,warehouse.warehouse_code,customer.customer_code,customer.customer_name FROM tbl_pi_count_header as riheader 
		LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
		LEFT JOIN tbl_customer as customer on riheader.distibutor=customer.id
		WHERE riheader.id IS NOT NULL ".$where." ORDER BY id DESC");  
		  
		$array_data=array();
		foreach($get_data as $key=>$row){
			$array_data[$key]['distributor']      = $row->customer_code.'-'.ucfirst($row->customer_name);
			$array_data[$key]['warehouse']    	=  ucfirst($row->warehouse_name);
			$array_data[$key]['pi_count_no']    = ucfirst($row->pi_count_no);
			$array_data[$key]['pi_count_date']  = date("d M Y g:i a", strtotime($row->created_at));
			$array_data[$key]['status']    = ucfirst($row->status);
			$array_data[$key]['id']         	= $row->id;
		} 

		return Datatables::of($array_data)
		->addColumn('action', function ($array_data) {
		$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="pi_count_view/' .$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" href="pi_count_export/' .$array_data['id']. '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a><a class="dropdown-item" href="pi_count_pdf/' .$array_data['id']. '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a>';
		if($array_data['status']=='Pending'){
			$edit_button .='<a class="dropdown-item" href="pi_count_edit/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a> ';
		  }
		  $edit_button .=' </ul>  </div>';
		

		return $edit_button;
		})
		->rawColumns(['action'])
		->make(true);

		}	
		
    }
 
	public function edit($id)
	 { 
		//dd($id);

		$get_data = DB::table('tbl_pi_count_header')
		//->leftJoin('tbl_customer_type', 'tbl_pi_count_header.distribution_type_id', '=', 'tbl_customer_type.id')
		//->leftJoin('tbl_customer', 'tbl_pi_count_header.customer_id', '=', 'tbl_customer.id') 
		->where('tbl_pi_count_header.id','=',$id)
		->select('tbl_pi_count_header.*')
		->get()->first();	
	     //dd($get_data);
		 if (!is_object($get_data)) {
			return redirect(route('pi_count_list'))->with('successMessage', "No Record Found");
			  } 
		$last_code = $get_data->pi_count_no;
		//dd($last_code);
		$material_type =TypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$user_id=Session::get('user_id');	  
		//   dd($material_type);  
		  
		//   $material =MaterialMasterModel::get()
		// 	->sortByDesc('id')
		// 	->where('material_types_id','=',$type)
		// 	->where('unit_price', '>', 0)
		// 	->whereNotIn('id',$gl_exploade)
		// 	->where('status', '=', 'active');

		  $material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');  		  
		  
		  
		  $role=login_role_info();
		  $role=login_role_info();
       
		  if($role->is_route_access==1)
		  {	
		   $warehouse=WarehouseModel::WhereIn('warehouse_type',[0,1,4])->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
		   $distibutor =CustomerModel::where('customer_type', 2)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->distributor_id))->get()->sortByDesc('id');
		  }
		  else{
			  $warehouse=WarehouseModel::WhereIn('warehouse_type',[0,1,4])->where('status','=','active')->orderbyDesc('id')->get();
			  $distibutor =CustomerModel::where('customer_type', 2)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->distributor_id))->get()->sortByDesc('id');
			  }
      
		
		  
		  $material =MaterialMasterModel::orderBy('material_name')->where('unit_price', '>', 0)->where('status', '=', 'active')->get();   
		  $reason1 =ReasonModel::all()->sortByDesc('id')->where('status', '=', 'active');	
		//   dd($reason1->reason_type);
		  $user_id=Session::get('user_id');
          $login_user = DB::table('tbl_user')
		  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		  ->select('tbl_user.id','tbl_user.first_name', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
		  ->where('tbl_user.id', '=', $user_id)
		  ->get()->first();
		 // dd($login_user->first_name);   
		 $get_data_details =DB::table('tbl_pi_count_details')	  
		  ->leftJoin('tbl_material_master', 'tbl_pi_count_details.material_id', '=', 'tbl_material_master.id')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_pi_count_details.uom_id', '=', 'tbl_unit_of_measurement.id')
          ->select('tbl_pi_count_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation')->where('tbl_pi_count_details.header_id', '=', $id)
		 ->get()->all();	  

		 

		$material_master = DB::table('tbl_material_master')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
		  ->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name')
		  ->orderByDesc('id')
		  ->where('unit_price', '>', 0)
		//   ->whereNotIn('id',$gl_exploade)
          ->where('tbl_material_master.status', '=', 'active')
		  ->get()->all();

    	  return view('Stock_Management.pi_count_edit',compact('get_data_details','get_data','last_code','distibutor','material_category','warehouse','login_user','material','reason1','material_type','material_master'));
 
	 }

	 // edit time ajax start
	 public function get_pi_count_warehouse_edit($distibutor)
	 {
		 
		 $distibutor_warehouse=WarehouseModel::get()->where('warehouse_type','=',1)->where('status', '=', 'active')->where('distributor','=',$distibutor)->sortByDesc('id');
		
		 ?>
		 
		 <?php
		 
		 foreach($distibutor_warehouse as $warehouse_name)
		   {
			 ?>
			 <option <?php if($warehouse_name->id) echo "selected"; ?> value="<?php echo $warehouse_name->id ?>"  ><?php echo $warehouse_name->warehouse_code.' - '.$warehouse_name->warehouse_name ?></option>	
			 <?php		
		   }
		   
	 }
  
   public function add() 
	{   
	
	 $result =DB::table('tbl_pi_count_header')->get()->sortByDesc('id')->first(); 
	  if($result=='')
		{
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->pi_count_no;
			 //dd($last_code);
		}
		
	  else
		{
			 $getcode = $result->pi_count_no; 
			 $last_code = ++$getcode;
		}  

	    $material_type =TypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$user_id=Session::get('user_id');	  
		    
		  $material_master = DB::table('tbl_material_master')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
		
		  ->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_name')->orderByDesc('id')
		  ->where('unit_price', '>', 0)
		  ->get()->all();
		
		  $material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');  		  
		     
		  $role=login_role_info();
       
		  if($role->is_route_access==1)
		  {	
		   $get_data=WarehouseModel::WhereIn('warehouse_type',[0,1,4])->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
		  }
		  else{
			  $get_data=WarehouseModel::WhereIn('warehouse_type',[0,1,4])->where('status','=','active')->orderbyDesc('id')->get();
			   
			  }
		  
		  $role=login_role_info();
      
		  if($role->is_route_access==1)   
		  {
			  
			   $warehouse=WarehouseModel::where('warehouse_type','=','1')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get()->sortByDesc('id');  
			   $distibutor =CustomerModel::where('customer_type', 2)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->distributor_id))->get()->sortByDesc('id');
			 
		  }
		  else{
			 
			  $warehouse=WarehouseModel::where('warehouse_type','=','1')->where('status', '=', 'active')->get()->sortByDesc('id');
			  $distibutor =CustomerModel::where('customer_type', 2)->where('status', '=', 'active')->get()->sortByDesc('id');
		  }
		  
		 
		  
		  
		  $material =MaterialMasterModel::orderBy('material_name')->where('unit_price', '>', 0)->where('status', '=', 'active')->get();   
		   	
		  $reason1 =ReasonModel::all()->sortByDesc('id')->where('status', '=', 'active');	

          $login_user = DB::table('tbl_user')
		  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		  ->select('tbl_user.id','tbl_user.first_name', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
		  ->where('tbl_user.id', '=', $user_id)
		  ->get()->first();
		 // dd($login_user->first_name);       
		 
    	  return view('Stock_Management.pi_count',compact('last_code','distibutor','material_master','material_category','warehouse','login_user','material','reason1','material_type','get_data'));
	 }
	 
	 public function pi_count_store_image(Request $request)
	 {
	        	 
			$path = $request->file('file')->getRealPath();
		
			$data22 = array_map('str_getcsv', file($path));
			$csv_data = array_slice($data22, 0, 2);
			$mat_id = array();

		
				/* STOCK BULK UPLOAD */
		$current = Carbon::now();
		$user_id=Session::get('user_id');

		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
		'tbl_user.company_id','tbl_company.menu_id')
		->where('tbl_user.id', '=', $user_id)
		->get()->first(); 
		$current = Carbon::now();
		$total=0;	
		foreach($data22 as $key => $details)
		{ 
		 
		if($key!=0){
		if(isset($details[1]))	{ 
		$material_details= DB::table('tbl_material_master')
		->select('tbl_material_master.unit_price','tbl_material_master.id','tbl_material_master.uom_id', 'tbl_material_master.material_category_id',  'tbl_material_master.material_types_id')
		->where('tbl_material_master.material_code','=',$details[1])
		->get()->first();

		if(is_object($material_details)){
			
					if(isset($details[9]) && (int)$details[9]>0)	{
							$total +=round((int)$details[9]*$details[5],2);
							$stock = DB::table('tbl_warehouse_stock')
							->where('tbl_warehouse_stock.warehouse_id','=',1)
							->where('tbl_warehouse_stock.material_id','=',$material_details->id)
							->get()->all();
							$count=count($stock);
							

							if($count>0)
							{
								
							// increamenting from 2nd warehouse
							$query = DB::table('tbl_warehouse_stock')
							->where('warehouse_id', 2)
							->where('material_id','=',$material_details->id);
							$query->increment('qty',(int)$details[9]);
							}
							else
							{
							$warehouse_details = DB::table('tbl_warehouse')
								->select('tbl_warehouse.region',  'tbl_warehouse.sub_region')
								->where('tbl_warehouse.id','=',1)
								->get()->first();
									
								$data4=array(
									'region'                => $warehouse_details->region,
									'subregion'             => $warehouse_details->sub_region,
									'warehouse_id'          => 1,
									'material_category_id'  => $material_details->material_category_id,
									'material_id'           => $material_details->id,
									'uom_id'                => $material_details->uom_id,
									'qty'                   => (int)$details[9],
									'material_type'         => $material_details->material_types_id,
									'moving_average_price'  => $details[5],
									'inventory_value'         => round((int)$details[9]*$details[5],2),
									'created_at'            => $current,
									);									
								DB::table('tbl_warehouse_stock')->insert($data4);
							}

						}
						if(isset($details[10])  && (int)$details[10]>0 )	{
							round((int)$details[10]*$details[5],2);
							$stock = DB::table('tbl_warehouse_stock')
							->where('tbl_warehouse_stock.warehouse_id','=',2)
							->where('tbl_warehouse_stock.material_id','=',$material_details->id)
							->get()->all();
							$count=count($stock);
							

							if($count>0)
							{
								
								
							// increamenting from 2nd warehouse
							$query = DB::table('tbl_warehouse_stock')
							->where('warehouse_id', 2)
							->where('material_id','=',$material_details->id);
							$query->increment('qty',(int)$details[10]);
							}
							else
							{
							$warehouse_details = DB::table('tbl_warehouse')
								->select('tbl_warehouse.region',  'tbl_warehouse.sub_region')
								->where('tbl_warehouse.id','=',2)
								->get()->first();
									
								$data4=array(
									'region'                => $warehouse_details->region,
									'subregion'             => $warehouse_details->sub_region,
									'warehouse_id'          => 2,
									'material_category_id'  => $material_details->material_category_id,
									'material_id'           => $material_details->id,
									'uom_id'                => $material_details->uom_id,
									'qty'                   => (int)$details[10],
									'material_type'         => $material_details->material_types_id,
									'moving_average_price'  => $details[5],
									'inventory_value'       => round((int)$details[10]*$details[5],2),
									'created_at'            => $current,
									);									
								DB::table('tbl_warehouse_stock')->insert($data4);
							}

						}
			}
		}
		}
	}
	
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

		$data6=array(
			'journal_code'      =>  $last_codess,
			'journal_date'      =>  $j_e_date,
			'remark'			=>  "Stock Bulk Upload",
			'currency'          =>  $login_user->currency_id,
			'company_id'        =>  $login_user->company_id, 
			'total_dr'       	=>  $total, 
			'total_cr'          =>  $total,
			'created_at'        =>  $current,
			'entered_by'        =>  $user_id,
			'approved_by'       =>  $user_id, 
			'approved_date'			=>  $j_e_date,
			'status'		    =>	'approved',
			'transaction_code'   		=> "",
			'transaction_id'	    	=>"",
			'transaction_source' 	=>	'Stock Bulk Upload',

		);
		$header =DB::table('tbl_journal_entry_header')->insertGetId($data6);  


		$data7=array(

			'header_id'   	 	=>  $header, 
			'gl_id'		 	 	=>  '31',
			'debit' 		 	=>  $total,
			'created_at'      	=>  $current, 
			'is_approve'  	=> 	'1',
			'cost_center_id' 	=> 	'1',
			'post_reference'  	=> 'Stock Bulk Upload',

		); 


		DB::table('tbl_journal_entry_details')->insert($data7);

		$data8=array(
			'header_id'      =>  $header, 
			'gl_id'		     =>  '89',
			'credit'         =>  $total,
			'debit' 		 =>  null,
			'created_at'     =>  $current, 
			'is_approve' => '1',
			'cost_center_id' 	=> 	'1',
			'post_reference' => 'Stock Bulk Upload',
			); 
			
			DB::table('tbl_journal_entry_details')->insert($data8); 

			return response()->json($data8);
	    // return redirect(route('pi_count_list'))->with('successMessage','PI Count Updated Successfully');
	 }
	 
	 public function get_pi_count_warehouse($distibutor)
	  {
		
		$distibutor_warehouse=WarehouseModel::get()->where('warehouse_type','=',1)->where('status', '=', 'active')->where('distributor','=',$distibutor)->sortByDesc('id');
		
		?>
		<option  value=""> </option>
		<?php
		
		foreach($distibutor_warehouse as $warehouse_name)
	      {
			?>
			<option value="<?php echo $warehouse_name->id ?>"  ><?php echo $warehouse_name->warehouse_code.' - '.$warehouse_name->warehouse_name ?></option>	
			<?php		
		  }
		  
	  }
	  
	public function get_pi_count_material($type,$gl_debit_code)
	{
		$gl_exploade = explode(',', $gl_debit_code); 
		// dd($gl_exploade); 
		$material =MaterialMasterModel::where('material_types_id','=',$type)
		->where('unit_price', '>', 0)
		->whereNotIn('id',$gl_exploade)
		->where('status', '=', 'active')->orderBy('material_name')
		->get();	
		?>
		<option  value=""> </option>
		<?php
		
		foreach($material as $material)
	      {
			?>
			<option value="<?php echo $material->id ?>"  ><?php echo $material->material_code.' - '.$material->material_name ?></option>	
			<?php		
		  }
		  
	}
	public function get_material_of_warehouse9($id)

	 {
		  $material=DB::table('tbl_warehouse_stock')
			 ->leftJoin('tbl_material_master', 'tbl_warehouse_stock.material_id', '=', 'tbl_material_master.id')
			 ->select('tbl_material_master.material_code','tbl_material_master.material_name','tbl_material_master.id')
			 ->where('warehouse_id',$id)
			 ->orderByDesc('id')
			 ->get()->all();

		   foreach ($material as $value)
		   {
         	?>
			  <option value="<?php echo $value->id; ?>"><?php echo $value->material_code; ?>-<?php echo $value->material_name; ?></option>
			
		    <?php

		   }
	 }
		
	public function get_material_price9($id,$val,$uom,$reason)
	 {
	   
			$alt_unit_price = DB::select('SELECT qty as stock FROM `tbl_warehouse_stock` as ws WHERE ws.warehouse_id='.$id.' AND  `material_id` ='.$val.'');
			
			$s=0;
			$count=count($alt_unit_price);
					if($count > 0)
					echo $alt_unit_price[0]->stock;
					else
					echo $s;
		  
		
			
	 }

	 public function get_material_price9_edit($id,$val,$uom,$reason)
	  {
		// dd($id,$val,$uom,$reason);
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

	public function save(Request $request)
	 {
	    
		$current = Carbon::now();
		$date = str_replace('/', '-', $request->adjust_date);
		$newDate = date("d-m-Y", strtotime($date));
		$user_id=Session::get('user_id');	
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id','tbl_user.first_name', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_user.company_id')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();
		/* if($request->discount > 0){
			$is_out_and_ins = Out ;
		}else{
			$is_out_and_ins = In ;
		}   
		dd($is_out_and_ins); */
		//   dd($request->ura_argest_type);
		if($request->ura_opration_type==102){
			$ura_argest_type = implode(",",$request->ura_argest_type);
		}else{
			$ura_argest_type = "";
		}
		// dd($ura_argest_type);
		// dd($request->ura_argest_type,"<11=======>",$ura_argest_type);
		if($request->updated_id){
   
			/* $deleete =DB::table('tbl_pi_count_header')->where('id',$request->updated_id)->delete();  */
			$data3=array
			(
	
			 'pi_count_no'             =>  $request->pi_count_no,
			 'distibutor'              =>  $request->distributor,
			 'warehouse_id'            =>  $request->warehouse,
			 'pi_count_date'           =>  $request->pi_count_date,
			 'material_type'           =>  $request->materialtype,
			 'entered_by'              =>  $user_id,
			 'is_adjust'               =>  $request->is_adjust,
			 'created_user'			   =>  $user_id,
			 'remark'                  =>  $request->remark,
			 'created_at'              =>  $current,
			 'company_id'         	   => 	$login_user->company_id,
			 'ura_opration_type'       =>  $request->ura_opration_type,
			 'ura_stock_type'          =>  $request->ura_stock_type,
			//  'ura_efris_status'        =>  $request->ura_efris_status,
			 'ura_remark'         	   =>  $request->ura_remark,
			 'ura_adjust_type'         => $ura_argest_type,
			 
			 );
		 	  
		DB::table('tbl_pi_count_header')->where('id',$request->updated_id)->update($data3);
		 
		$deleetedd =DB::table('tbl_pi_count_details')->where('header_id',$request->updated_id)->delete(); 
	    if(count($request->material_name)>0)
		 
		 {
			foreach($request['material_name'] as $key => $n)
			  {
				if($request->quantity[$key ]!='')
				  {
					 
					$data2=array(
					  
					  'material_id'   => $request->material_name[$key ],
					  'header_id'       => $request->updated_id,
					  'uom_id'             => $request->uomh[$key],
					   
					  'available_qty'   => $request->price[$key ],
					   'onhand_qty'      => $request->quantity[$key ],
					  //adjust_qty'      => $request->packing_size[$key ],
					   'variance_qty'     => $request->discount[$key ],
					  'created_at'      => $current,
					   );
					   
				       DB::table('tbl_pi_count_details')->insert($data2); 
				 
				     /*     //storing data in warehouse_stock
					   $material_master = DB::table('tbl_warehouse_stock')
					   ->where('tbl_warehouse_stock.warehouse_id','=',$request->warehouse_name)
					   ->where('tbl_warehouse_stock.material_id','=',$request->material_name[$key])
					   ->get()->all();
					   $count=count($material_master);
					   if($count>0)
				         {
						  	 
							   //updating data in warehouse_stock
								DB::table('tbl_warehouse_stock')
								  ->where('warehouse_id', $request->warehouse_name)
								  ->where('material_id', $request->material_name[$key ])
								  ->update([
										  'qty' => $request->discount[$key]*$request->  packing_size[$key]
										   ]);
							
						  }
					    else
					      {
						    //when stock does not exist
						  
							$warehouse_details = DB::table('tbl_warehouse')
								->select('tbl_warehouse.region',  'tbl_warehouse.sub_region')
								->where('tbl_warehouse.id','=',$request->warehouse_name)
								->get()->first();
							    $material_details= DB::table('tbl_material_master')
											->select('tbl_material_master.uom_id',  'tbl_material_master.material_category_id',  'tbl_material_master.material_types_id')
											->where('tbl_material_master.id','=',$request->material_name[$key ])
										    ->get()->first();
								
							   $data4=array(
									// 'region'                => $warehouse_details->region,
									// 'subregion'             => $warehouse_details->sub_region,
										  'warehouse_id'          => $request->warehouse_name,
									// 'material_category_id'  => $material_details->material_category_id,
										  'material_id'           => $request->material_name[$key],
										  'uom_id'                => $material_details->uom_id,
										  'qty'                   => $request->discount[$key]*$request->  packing_size[$key],
								//  'material_type'         => $material_details->material_types_id,
										  'created_at'            => $current,
										  );
							  
							  DB::table('tbl_warehouse_stock')->insert($data4);
						   }   		  */
				   }  
			  }
		  
	     }
					return redirect(route('pi_count_list'))->with('successMessage','PI Count Updated Successfully');
		}else{
			DB::beginTransaction();
		   try{
 
				$data3=array
					(
					'pi_count_no'             =>  $request->pi_count_no,
					'distibutor'              =>  $request->distributor,
					'warehouse_id'            =>  $request->warehouse,
					'pi_count_date'           =>  $request->pi_count_date,
					'material_type'           =>  $request->materialtype,
					'entered_by'              =>  $user_id,
					'is_adjust'               =>  $request->is_adjust,
					'created_user'			  =>  $user_id,
					'remark'                  =>  $request->remark,
					'created_at'              =>  $current,
					'company_id'         	  =>  $login_user->company_id,
					'ura_opration_type'       =>  $request->ura_opration_type,
					'ura_stock_type'          =>  $request->ura_stock_type,
					//  'ura_efris_status'    =>  $request->ura_efris_status,
					'ura_remark'         	  =>  $request->ura_remark,
					'ura_adjust_type'         =>  $ura_argest_type
					
					);
		  
		       $header_id =DB::table('tbl_pi_count_header')->insertGetId($data3); 
				 
	    if(count($request->material_name)>0)
		 
		 {
			foreach($request['material_name'] as $key => $n)
			  {
				if($request->quantity[$key ]!='')
				  {
					$data2=array(
					
					  'material_id'     => $request->material_name[$key ],
					  'header_id'       => $header_id,
					  'uom_id'          => $request->uomh[$key ],
					  'available_qty'   => $request->price[$key ],
					   'onhand_qty'     => $request->quantity[$key ],
					  //adjust_qty'     => $request->packing_size[$key ],
					   'variance_qty'   => $request->discount[$key ],
					  'created_at'      => $current,
					   );
					 
				       DB::table('tbl_pi_count_details')->insert($data2); 
				 
				     /*     //storing data in warehouse_stock
					   $material_master = DB::table('tbl_warehouse_stock')
					   ->where('tbl_warehouse_stock.warehouse_id','=',$request->warehouse_name)
					   ->where('tbl_warehouse_stock.material_id','=',$request->material_name[$key])
					   ->get()->all();
					   $count=count($material_master);
					   if($count>0)
				         {
						  	 
							   //updating data in warehouse_stock
								DB::table('tbl_warehouse_stock')
								  ->where('warehouse_id', $request->warehouse_name)
								  ->where('material_id', $request->material_name[$key ])
								  ->update([
										  'qty' => $request->discount[$key]*$request->  packing_size[$key]
										   ]);
							
						  }
					    else
					      {
						    //when stock does not exist
						  
							$warehouse_details = DB::table('tbl_warehouse')
								->select('tbl_warehouse.region',  'tbl_warehouse.sub_region')
								->where('tbl_warehouse.id','=',$request->warehouse_name)
								->get()->first();
							    $material_details= DB::table('tbl_material_master')
											->select('tbl_material_master.uom_id',  'tbl_material_master.material_category_id',  'tbl_material_master.material_types_id')
											->where('tbl_material_master.id','=',$request->material_name[$key ])
										    ->get()->first();
								
							   $data4=array(
									// 'region'                => $warehouse_details->region,
									// 'subregion'             => $warehouse_details->sub_region,
										  'warehouse_id'          => $request->warehouse_name,
									// 'material_category_id'  => $material_details->material_category_id,
										  'material_id'           => $request->material_name[$key],
										  'uom_id'                => $material_details->uom_id,
										  'qty'                   => $request->discount[$key]*$request->  packing_size[$key],
								//  'material_type'         => $material_details->material_types_id,
										  'created_at'            => $current,
										  );
							  
							  DB::table('tbl_warehouse_stock')->insert($data4);
						   }   		  */
				   }  
			  }
		  
	     }

		      DB::commit();
			  return redirect(route('pi_count_list'))->with('successMessage','PI Count Uploaded Successfully');
           	
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('pi_count_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
				 }
				else
				 {
					return redirect(route('pi_count_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('pi_count_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		}
	}

   public function view($id)
	{   
			
		$get_data =DB::table('tbl_pi_count_header')
		
		->leftJoin('tbl_warehouse', 'tbl_pi_count_header.warehouse_id', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_customer', 'tbl_pi_count_header.distibutor', '=', 'tbl_customer.id')
		->leftJoin('tbl_user', 'tbl_pi_count_header.entered_by', '=', 'tbl_user.id')
		->leftJoin('tbl_type', 'tbl_pi_count_header.material_type', '=', 'tbl_type.id')
		->leftJoin('tbl_user as user', 'tbl_pi_count_header.approved_by', '=', 'user.id')
		->leftJoin('tbl_user as u', 'tbl_pi_count_header.cancel_by', '=', 'u.id') 
		->select('tbl_pi_count_header.*','tbl_type.type_code','tbl_type.type','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_customer.customer_name','tbl_customer.customer_code','tbl_user.user_code','tbl_user.user_name','u.user_name as use_name','user.user_name as f_name')->where('tbl_pi_count_header.id', '=',$id)->get()->first();
		if (!is_object($get_data)) {
			return redirect(route('pi_count_list'))->with('successMessage', "No Record Found");
			  } 
			
	    $get_data_details =DB::table('tbl_pi_count_details')
        ->leftJoin('tbl_material_master', 'tbl_pi_count_details.material_id', '=', 'tbl_material_master.id')
	    ->leftJoin('tbl_unit_of_measurement', 'tbl_pi_count_details.uom_id', '=', 'tbl_unit_of_measurement.id')

	    ->select('tbl_pi_count_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation')->where('tbl_pi_count_details.header_id', '=', $id)->get()->all();
		  // dd($get_data_details);     
		
	    return view('Stock_Management.pi_count_view',compact('get_data','get_data_details'));
		 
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
	
	
	 public function pi_count_export($id){
 
		return Excel::download(new PICountExport($id),'pi_count.xlsx');
	  }
	
	 public function pdfexport($id){
		 
		$user_id=Session::get('user_id');
		
		$company_details = DB::table('tbl_company')
				->leftJoin('tbl_country', 'tbl_company.country_id', '=', 'tbl_country.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->leftJoin('tbl_company_type', 'tbl_company.company_type', '=', 'tbl_company_type.id')
				->leftJoin('tbl_city', 'tbl_company.city_id', '=', 'tbl_city.id')	
			   ->select('tbl_company.*', 'tbl_country.country_name','tbl_currency_type.currency_name','tbl_company_type.company_type_name','tbl_company_type.company_type_code','tbl_city.city_name','tbl_city.city_code','tbl_currency_type.currency_code','tbl_country.country_code')->where('tbl_company.id',Session::get('company_id'))->first();

		 	$get_data =DB::table('tbl_pi_count_header')
		->leftJoin('tbl_warehouse', 'tbl_pi_count_header.warehouse_id', '=', 'tbl_warehouse.id')
		->leftJoin('tbl_customer', 'tbl_pi_count_header.distibutor', '=', 'tbl_customer.id')
		  ->leftJoin('tbl_user', 'tbl_pi_count_header.entered_by', '=', 'tbl_user.id')
		->select('tbl_pi_count_header.*','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_customer.customer_code','tbl_customer.customer_name','tbl_user.user_code','tbl_user.user_name')
		 ->where('tbl_pi_count_header.id', '=', $id)
		  ->get();
		 $get_data_details =DB::table('tbl_pi_count_details')
        ->leftJoin('tbl_material_master', 'tbl_pi_count_details.material_id', '=', 'tbl_material_master.id')
	    ->leftJoin('tbl_unit_of_measurement', 'tbl_pi_count_details.uom_id', '=', 'tbl_unit_of_measurement.id')

	    ->select('tbl_pi_count_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation','tbl_unit_of_measurement.uom_code')
		->where('tbl_pi_count_details.header_id', '=', $id)
		   ->get();
		   
		   $pdf=PDF::loadView('export.pdf.pi_count_pdf',compact('get_data','get_data_details','company_details','user_id'));
		   
		             return  $pdf->download('pi_count.pdf'); 
	 
	  }
	
	  public function approval($id)
	  { 
		//dd($id);
	 // $current = Carbon::now();
	   $current = Carbon::now()->format('Y-m-d H:i:s'); 
		$user_id=Session::get('user_id');
	   $login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
		'tbl_company.menu_id','tbl_user.company_id')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();
	
			$get_data = DB::table('tbl_pi_count_header')
			->where('tbl_pi_count_header.id', '=', $id)
			->update([  'status'         => 'approved',
						'approved_date'  => $current,
						'approved_by'    => $user_id 
					]);  

	
		return redirect(route('pi_count_list'))->with('successMessage','PI Count Approved Saved Successfully');
	    
   	} 
			
	  
	 public function cancel_pi_count(Request $request)
		{
	
		   $current = Carbon::now()->format('Y-m-d H:i:s'); 
		  $user_id=Session::get('user_id');	
		  DB::table('tbl_pi_count_header')
		   ->where('id', $request->pi_id)
		   ->update([
					 'status'       		 => 'rejected',
				     'cancel_by'    		 => $user_id,
				     'cancel_date'  		 => $current,
					 'rejected_reason'       => $request->reason_name
				   ]);
			return redirect(route('pi_count_list'))->with('successMessage','Status 
			Rejected Successfully');
			
		}
	
		public function get_pi_count_material_edit($type,$gl_debit_code)
		{
			 $gl_exploade = explode(',', $gl_debit_code); 
			 
			$material =MaterialMasterModel::orderBy('material_name')
			->where('material_types_id','=',$type)
			->where('unit_price', '>', 0)
			->whereNotIn('id',$gl_exploade)
			->where('status', '=', 'active')->get();	
			?>
			<option  value=""> </option>
			<?php
			
			foreach($material as $material)
			  {
				?>
				<option value="<?php echo $material->id ?>"  ><?php echo $material->material_code.' - '.$material->material_name ?></option>	
				<?php		
			  }
			  
		}

		public function get_pi_count_material_edit1($type,$gl_debit_code)
		{
			//    dd($type,$gl_debit_code);
			 $gl_exploade = explode(',', $gl_debit_code); 
			//  $p1 = array_slice($gl_exploade, 1,2);
			    
			$material =MaterialMasterModel::orderBy('material_name')
			->where('material_types_id','=',$type)
			->where('unit_price', '>', 0)
			->whereNotIn('id',$gl_exploade)
			->where('status', '=', 'active')->get();	
			?>
			<option  value=""> </option>
			<?php
			
			foreach($material as $material)
			  {
				?>
				<option value="<?php echo $material->id ?>"  ><?php echo $material->material_code.' - '.$material->material_name ?></option>	
				<?php		
			  }
			  
		}

	  public function get_material_detailsUom_edit($id,$row)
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
	
 }