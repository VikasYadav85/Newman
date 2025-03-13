<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\SalesAreaModel;
use App\Models\CompanyModel;
use App\Models\ManageCodeModel;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use Illuminate\Support\Facades\DB;
use Session;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class SalesAreaController extends Controller
 {
   public function list()
	{
		$role=login_role_info();
       
		if($role->is_route_access==1)
		{
			$get_data = DB::table('tbl_sales_area')
			->leftJoin('tbl_region', 'tbl_sales_area.region_id', '=', 'tbl_region.id')
			->leftJoin('tbl_sub_region', 'tbl_sales_area.sub_region_id', '=', 'tbl_sub_region.id')
			->leftJoin('tbl_warehouse', 'tbl_sales_area.warehouse_id', '=', 'tbl_warehouse.id')
			->select('tbl_sales_area.*','tbl_region.region_code', 'tbl_region.region_name','tbl_sub_region.sub_region_name','tbl_sub_region.sub_region_code','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code')
			->whereIn('warehouse_id',explode(",",$role->warehouse_id))
			->orderBy('id', 'DESC')->get();
		}
		else{
			
			$get_data = DB::table('tbl_sales_area')
			->leftJoin('tbl_region', 'tbl_sales_area.region_id', '=', 'tbl_region.id')
			->leftJoin('tbl_sub_region', 'tbl_sales_area.sub_region_id', '=', 'tbl_sub_region.id')
			->leftJoin('tbl_warehouse', 'tbl_sales_area.warehouse_id', '=', 'tbl_warehouse.id')
			->select('tbl_sales_area.*','tbl_region.region_code', 'tbl_region.region_name','tbl_sub_region.sub_region_name','tbl_sub_region.sub_region_code','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code')
			->orderBy('id', 'DESC')->get();

			
		}
		return view('Master_Configuration.sales_area_list',compact('get_data'));
	 }
	 
	 public function sales_area_list_ajax(Request $request)
	 { 
	 if ($request->ajax()) { 
	 $role = login_role_info();
	 $current_date=date("Y-m-d");  
	 if($role->is_route_access==1){
		$get_data = DB::table('tbl_sales_area')
		  ->leftJoin('tbl_region', 'tbl_sales_area.region_id', '=', 'tbl_region.id')
		  ->leftJoin('tbl_sub_region', 'tbl_sales_area.sub_region_id', '=', 'tbl_sub_region.id')
		  ->leftJoin('tbl_warehouse', 'tbl_sales_area.warehouse_id', '=', 'tbl_warehouse.id')
		  ->select('tbl_sales_area.*','tbl_region.region_code', 'tbl_region.region_name','tbl_sub_region.sub_region_name','tbl_sub_region.sub_region_code','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code')
		  ->whereIn('warehouse_id',explode(",",$role->warehouse_id))		
		   ->orderBy('id', 'DESC')->get();	 
	 }
	 else{
		  $get_data = DB::table('tbl_sales_area')
		  ->leftJoin('tbl_region', 'tbl_sales_area.region_id', '=', 'tbl_region.id')
		  ->leftJoin('tbl_sub_region', 'tbl_sales_area.sub_region_id', '=', 'tbl_sub_region.id')
		  ->leftJoin('tbl_warehouse', 'tbl_sales_area.warehouse_id', '=', 'tbl_warehouse.id')
		  ->select('tbl_sales_area.*','tbl_region.region_code', 'tbl_region.region_name','tbl_sub_region.sub_region_name','tbl_sub_region.sub_region_code','tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code')		
		   ->orderBy('id', 'DESC')->get();		 
	 }
	 //dd($get_data);
	 $array_data=array();
	 foreach($get_data as $key=>$row){
	  
		   $array_data[$key]['sales_area']  			=ucfirst($row->sales_area_code).' - '. ucfirst($row->sales_area_name);
		 $array_data[$key]['warehouse'] 	 	    	= ucfirst($row->warehouse_code).' - '. ucfirst($row->warehouse_name);
		 $array_data[$key]['region'] 	 	        = ucfirst($row->region_name); 
		 $array_data[$key]['sub_region'] 	 	        = ucfirst($row->sub_region_name); 
		 $array_data[$key]['status'] 	 	            = ucfirst($row->status); 
		 $array_data[$key]['id']         		        = $row->id;
	 } 
		//dd($row);

	 return Datatables::of($array_data)
	 ->addColumn('action', function ($array_data) {
	 $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="sales_area_view/' .$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>	 <a class="dropdown-item" href="sales_area/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>';
	  
	 return $edit_button;
	 })
	 ->rawColumns(['action'])
	 ->make(true);

	 }	
	  
 }
	  
    public function add()
	 {	
		$result =SalesAreaModel::get()->sortByDesc('id')->first();
		 if($result=='')
		   {
			 $getcode = ManageCodeModel::where('id', 1)->first();
			 $last_code = $getcode->sales_area_code;
	       }
		 else
		   {
			   $getcode = $result->sales_area_code; 
			   $last_code = ++$getcode;
		   }
	
				$region =RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
				$subregion =SubRegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
				$role=login_role_info(); 
			 
				$warehouse =WarehouseModel::where('status', '=', 'active')
				-> whereIn('warehouse_type', ['1', '0', '4'])
				// ->where('warehouse_type', '=', 1) 
				->orderByDesc('id')
				->get();
				//  dd($warehouse);
			return view('Master_Configuration.sales_area',compact('region','subregion','last_code','warehouse'));
	 }
	
	public function edit($id)
	 {
		$get_data=SalesAreaModel::find($id);
		if (!is_object($get_data)) {
			return redirect(route('sales_area_list'))->with('successMessage', "No Record Found");
			  } 

		$get_data1=DB::table('tbl_warehouse')
		    ->leftJoin('tbl_sub_region', 'tbl_warehouse.sub_region', '=', 'tbl_sub_region.id')
		    ->leftJoin('tbl_region', 'tbl_warehouse.region', '=', 'tbl_region.id')
			->select('tbl_warehouse.sub_region','tbl_warehouse.region','tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_region.region_code','tbl_region.region_name')
			->where('tbl_warehouse.status', '=', 'active')
			->where('tbl_warehouse.id', '=', $get_data->warehouse_id)
			->get()->first();
			 
			 
			$role=login_role_info();
       
			if($role->is_route_access==1)
			{
				$warehouse =WarehouseModel::where('status', '=', 'active')
				// ->where('warehouse_type', '=', 1)
				-> whereIn('warehouse_type', ['1', '0', '4'])
				->whereIn('id',explode(",",$role->warehouse_id))->get();
			}
			else{
				$warehouse =WarehouseModel::where('status', '=', 'active')
				// ->where('warehouse_type', '=', 1)
				-> whereIn('warehouse_type', ['1', '0', '4'])

				->get();
			}
		
		$last_code = $get_data->sales_area_code;
		
		return view('Master_Configuration.sales_area',compact('get_data','warehouse','last_code','get_data1'));
     }
    public function view($id)
     {    
		//$get_data=CompanyModel::find($id);
		$get_data = DB::table('tbl_sales_area')
		->leftJoin('tbl_region', 'tbl_sales_area.region_id', '=', 'tbl_region.id')
		->leftJoin('tbl_sub_region', 'tbl_sales_area.sub_region_id', '=', 'tbl_sub_region.id')
		->leftJoin('tbl_warehouse', 'tbl_sales_area.warehouse_id', '=', 'tbl_warehouse.id')
		->select('tbl_sales_area.*', 'tbl_region.region_code','tbl_region.region_name','tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name')
		->where('tbl_sales_area.id', '=', $id)
		->get()->first();
		// dd($get_data);
		if (!is_object($get_data)) {
			return redirect(route('sales_area_list'))->with('successMessage', "No Record Found");
			  } 
	    return view('Master_Configuration.sales_area_view',compact('get_data'));
     }
	
	public function save(Request $request)   
	 {   
		//dd($request);
		 $data=new SalesAreaModel;
		
		 if($request->updated_id) 
		   {
			 $data = SalesAreaModel::find($request->updated_id);			
			 $data->sales_area_code=$request->sales_area_code;
			 $data->sales_area_name=$request->sales_area_name;
			 $data->warehouse_id=$request->warehouse;
			 $data->region_id=$request->region_visible;
			 $data->sub_region_id=$request->sub_region_visible;
			 
			 $data->company_id= Session::get('company_id');
			 $data->updated_user= Session::get('user_id');
			 $data->status=$request->status;
			//dd($data->region_id);
			 $data->save();
		
			 return redirect(route('sales_area_list'))->with('successMessage','Sales Area Updated Successfully');
		   } 
		 else 
		   {
			DB::beginTransaction();
			try{
			 $data->sales_area_code=$request->sales_area_code;
			 $data->sales_area_name=$request->sales_area_name;
			 $data->warehouse_id=$request->warehouse;
			 $data->region_id=$request->region_visible;
			 $data->sub_region_id=$request->sub_region_visible;
			 $data->company_id= Session::get('company_id');
			 $data->created_user= Session::get('user_id');
			 $data->status=$request->status;
			 $data->save();
		
			 DB::commit();
			 return redirect(route('sales_area_list'))->with('successMessage','Sales Area Added Successfully');	
		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('sales_area_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
				 }
				else
				 {
					return redirect(route('sales_area_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('sales_area_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		
		  }	
	  }
	
	/*  public function get_region($id)
	  {
		$get_data=DB::table('tbl_warehouse')
		    ->leftJoin('tbl_region', 'tbl_warehouse.region', '=', 'tbl_region.id')
			->select('tbl_warehouse.region','tbl_region.region_code','tbl_region.region_name')
			->where('tbl_warehouse.status', '=', 'active')
			->where('tbl_warehouse.warehouse_type', '=', 1)
			->where('tbl_warehouse.id', '=', $id)
			->get()->first();
			
		  echo $get_data->region.'-'.$get_data->region_code.'-'.$get_data->region_name;
		} */
	
	/*  public function get_sub_region($id)
	  {
		$get_data=DB::table('tbl_warehouse')
		    ->leftJoin('tbl_sub_region', 'tbl_warehouse.sub_region', '=', 'tbl_sub_region.id')
			->select('tbl_warehouse.sub_region','tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name')
			->where('tbl_warehouse.status', '=', 'active')
			->where('tbl_warehouse.warehouse_type', '=', 1)
			->where('tbl_warehouse.id', '=', $id)
			->get()->first();
		 
		 echo $get_data->sub_region.'-'.$get_data->sub_region_code.'-'.$get_data->sub_region_name;
		   
	  } */

		 public function get_region($id)
				{ 
				$material_master11 = DB::table('tbl_warehouse')
				->leftJoin('tbl_region', 'tbl_warehouse.region', '=', 'tbl_region.id')
				->leftJoin('tbl_sub_region', 'tbl_warehouse.sub_region', '=', 'tbl_sub_region.id')
				->select('tbl_warehouse.region as region_id','tbl_region.region_code','tbl_region.region_name')
				->where('tbl_warehouse.id', '=', $id)
				->get()->all();
				$region_idss = explode(",",$material_master11[0]->region_id);
				
				$material_master10 =RegionTypeModel::all()->sortByDesc('id')->whereIn('id',$region_idss)->where('status', '=', 'active');
				 
				?>
				<option value="">  </option>
				<?php
				foreach($material_master10 as $regionnames)
				{
					?>
					<option value="<?php echo $regionnames->id ?>" <?php if($regionnames->id) { echo "selected"; } ?> >
				<?php echo $regionnames->region_code.' - '.$regionnames->region_name  ?></option>	
					<?php		
				}  
			}

	 public function get_sub_region( $region_visibles)
				{
				$region_ids = explode(",",$region_visibles); 
				// dd($region_ids); 
				$material_master1=SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$region_ids)->where('status', '=', 'active');
			// dd($material_master1); 
				?> 
				<option value="">  </option>
				<?php
				foreach($material_master1 as $subregionname)
				{
				?>
				<option value="<?php echo $subregionname->id ?>" <?php if($subregionname->id) { echo "selected"; } ?> ><?php echo $subregionname->sub_region_code." - ".$subregionname->sub_region_name; ?></option>	
				<?php		
				}  
			}

			public function get_region_edit($w_region,$id)
			{ 
				//dd($w_region);
			$material_master11 = DB::table('tbl_warehouse')
			->leftJoin('tbl_region', 'tbl_warehouse.region', '=', 'tbl_region.id')
			->leftJoin('tbl_sub_region', 'tbl_warehouse.sub_region', '=', 'tbl_sub_region.id')
			->select('tbl_warehouse.region as region_id','tbl_region.region_code','tbl_region.region_name')
			->where('tbl_warehouse.id', '=', $id)
			->get()->all();
			$region_idss = explode(",",$material_master11[0]->region_id); 
			$material_master10 =RegionTypeModel::all()->sortByDesc('id')->whereIn('id',$region_idss)->where('status', '=', 'active'); 
			?>
			<option value="">  </option>
			<?php
			foreach($material_master10 as $regionnames)
			{
				?>
				<option value="<?php echo $regionnames->id ?>" <?php if($regionnames->id == $w_region) { echo "selected"; } ?> >
			<?php echo $regionnames->region_code.' - '.$regionnames->region_name  ?></option>	
				<?php		
			}  
		}

 public function get_sub_region_edit($w_sub_region,$w_region)
			{   
			  $region_ids = explode(",",$w_region); 
			 // dd($region_ids);
	 	$material_master1=SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$region_ids)->where('status', '=', 'active');
		  // dd( $material_master1);
		 	?> 
			<option value="">  </option>
			<?php
			foreach($material_master1 as $subregionname)
			{
			?>
				<option value="<?php echo $subregionname->id ?>" <?php if($subregionname->id == $w_sub_region) { echo "selected"; } ?> ><?php echo $subregionname->sub_region_code." - ".$subregionname->sub_region_name; ?></option>	
 	<?php		
			}  
		}
	
	
 }
