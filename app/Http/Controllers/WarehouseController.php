<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\MaterialMasterModel;
use App\Models\ManageCodeModel;
use App\Models\RegionTypeModel;
use App\Models\OutletModel;
use App\Models\SubRegionTypeModel;
use App\Models\CustomerTypeModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\WarehouseStockModel;
use App\Models\CustomerModel;
use App\Models\ClientModel;
use Yajra\Datatables\Datatables;
use App\Models\MaterialCategoryModel;
use Illuminate\Support\Facades\DB;
use App\Models\LoginDetailsModels;
use Session;
use Illuminate\Http\Response;


class WarehouseController extends Controller
 {	
    public function list(Request $request)
	{
	
		$role = login_role_info();
		
		if($role->is_route_access==1)
		{
			 
			 $region =RegionTypeModel::where('status', '=', 'active')->WhereIn('id', explode(",",$role->regin_id))->get()->sortByDesc('id');	
		}
		else{
			 $region =RegionTypeModel::where('status', '=', 'active')->get()->sortByDesc('id'); 	
		}

	    	
	     return view('Stock_Management.warehouse_list',compact('region'));
    }
	
	
	 public function warehouse_list_ajax(Request $request)
    {
		
		$role = login_role_info();
		
		if ($request->ajax()) {

			$get_data = DB::table('tbl_warehouse')
			->leftJoin('tbl_customer','tbl_customer.id','=','tbl_warehouse.distributor')
			->leftJoin('tbl_region','tbl_region.id','=','tbl_warehouse.region')
			->leftJoin('tbl_sub_region','tbl_sub_region.id','=','tbl_warehouse.sub_region')
			->select('tbl_warehouse.*','tbl_customer.customer_code','tbl_customer.customer_name',
			'tbl_region.region_code','tbl_region.region_name','tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name')
			->orderby('id','DESC');


			if($request->get('region') != ''){
				$get_data->where('tbl_warehouse.region' ,$request->get('region'));
			}
			if($request->get('sub_region') != ''){

			  	$get_data->where('tbl_warehouse.sub_region' ,$request->get('sub_region'));
			}
			if($request->get('customer') != ''){
				$get_data->where('tbl_warehouse.id' ,$request->get('customer'));
			}
			if($role->is_route_access==1)
			{
				
				$get_data->WhereIn('tbl_warehouse.region', explode(",",$role->regin_id));
			}
			$get_filtered_data=$get_data->get()->all();

			

			$warehouse_stock=array();
			foreach($get_filtered_data as $key=>$row){
			$warehouse_stock[$key]['warehouse']			=	/*y$row->warehouse_code.' - '.*/ucfirst($row->warehouse_name);
			$warehouse_stock[$key]['warehouse_type']	=	($row->warehouse_type == 0 ? "Company Warehouse" : ($row->warehouse_type == 1 ? "Distibutor Warehouse" : ($row->warehouse_type == 2 ? "Route Warehouse" :($row->warehouse_type == 4 ? "Sub Warehouse" : "Outlet Warehouse"))));
			$warehouse_stock[$key]['distributor']		= 	ucfirst($row->customer_name);
			$warehouse_stock[$key]['region']   			=	ucfirst($row->region_name);
			$warehouse_stock[$key]['sub_region'] 		=	ucfirst($row->sub_region_name);
			$warehouse_stock[$key]['status'] 			=	ucfirst($row->status);
			$warehouse_stock[$key]['id'] 				=	$row->id;
			
		   }

			return Datatables::of($warehouse_stock)
			->addColumn('action', function ($warehouse_stocks) {
				$edit_button =  '<div class="dropdown"> 
                    <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i>
                    </button> 
                    <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
                    <a class="dropdown-item" href="warehouse_view/'.$warehouse_stocks['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> 	
                    <a class="dropdown-item" href="warehouse/'.$warehouse_stocks['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a> 
                    </ul>  
                    </div>';
				return $edit_button;
			})
			->rawColumns(['action'])
			->make(true);
		}
	}
   public function view($id)
    { 
		$warehouse_name='';  
		//$get_data=CompanyModel::find($id);
		$get_data = DB::table('tbl_warehouse')
		->leftJoin('tbl_region', 'tbl_warehouse.region', '=', 'tbl_region.id')
		->leftJoin('tbl_sub_region', 'tbl_warehouse.sub_region', '=', 'tbl_sub_region.id')
		->leftJoin('tbl_customer', 'tbl_warehouse.distributor', '=', 'tbl_customer.id')
		->leftJoin('tbl_route', 'tbl_warehouse.route', '=', 'tbl_route.id')
		->leftJoin('tbl_outlet', 'tbl_warehouse.outlet', '=', 'tbl_outlet.id')
		
		->select('tbl_warehouse.*','tbl_outlet.outlet_name','tbl_outlet.outlet_code', 'tbl_region.region_name','tbl_sub_region.sub_region_name','tbl_customer.customer_code','tbl_customer.customer_name','tbl_route.route_code','tbl_route.route_name')		
		 ->where('tbl_warehouse.id', $id) 
         ->get()->first();

		if($get_data->warehouse_type==3){
			$warehouse = DB::table('tbl_warehouse')->select('tbl_warehouse.warehouse_name')
			             ->where('tbl_warehouse.id',$get_data->outlet_warehouse)->first();
						 $warehouse_name=$warehouse->warehouse_name;
		 }

		 if($get_data->warehouse_type==2){
			$warehouse = DB::table('tbl_warehouse')->select('tbl_warehouse.warehouse_name')
			             ->where('tbl_warehouse.id',$get_data->route_warehouse)->first();
						 $warehouse_name=$warehouse->warehouse_name;
		 }
		return view('Stock_Management.warehouse_view',compact('get_data','warehouse_name'));
    }
	
   public function add()
    { 
		$role = login_role_info();
		$result =WarehouseModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->warehouse_code;
	      }
	    else
		  {
			$getcode = $result->warehouse_code	; 
			$last_code = ++$getcode;
		  } 

		 
				$customer_type =CustomerModel::where('status', '=', 'active')->where('customer_type', '=', 2)->get()->sortByDesc('id');	 

		$customer_types =CustomerTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');  
		$region =RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$subregion =SubRegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		if($role->is_route_access==1)
		{
			$distibutor_warehouse =WarehouseModel::where('status', '=', 'active')->WhereIn('warehouse_type',[4,1,0])->whereIn('id',explode(",",$role->warehouse_id))->get()->sortByDesc('id');
			// dd($distibutor_warehouse);
		}
		else{
			$distibutor_warehouse =WarehouseModel::where('status', '=', 'active')->WhereIn('warehouse_type',[4,1,0])->get()->sortByDesc('id');   	
			// dd($distibutor_warehouse);

		}	
		
		
		return view('Stock_Management.warehouse',compact('region','subregion','last_code','customer_type','customer_types','distibutor_warehouse'));
     }
	
	public function edit($id)
     {
		$role = login_role_info();
	    $get_data1 =  DB::table('tbl_warehouse')
			  ->leftJoin('tbl_route', 'tbl_warehouse.route', '=', 'tbl_route.id')
			  ->leftJoin('tbl_region', 'tbl_warehouse.region', '=', 'tbl_region.id')
			  ->leftJoin('tbl_sub_region', 'tbl_warehouse.sub_region', '=', 'tbl_sub_region.id')
			  ->leftJoin('tbl_customer', 'tbl_warehouse.distributor', '=', 'tbl_customer.id')
			  ->select('tbl_region.id as region_id','tbl_region.region_code','tbl_region.region_name','tbl_route.id as route_id','tbl_route.route_code','tbl_route.route_name','tbl_sub_region.id as sub_region_id','tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_customer.customer_code','tbl_customer.customer_name')
			  ->where('tbl_warehouse.id', '=', $id)
			  ->get()->all();
			
        $get_data=WarehouseModel::find($id);
		
		
		$region =RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$subregion =SubRegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
        $customer_types =CustomerTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$last_code = $get_data->warehouse_code;
		$warehouse_id=$get_data->route_warehouse;

		if($role->is_route_access==1)
		{
			$customer_type =CustomerModel::where('status', '=', 'active')->where('customer_type', '=', 2)->whereIn('id',explode(",",$role->distributor_id))->get();	
		}
		else{
			$customer_type =CustomerModel::where('status', '=', 'active')->where('customer_type', '=', 2)->get();	
		}
		
		if($role->is_route_access==1)
		{
			$distibutor_warehouse =WarehouseModel::where('status', '=', 'active')->WhereIn('warehouse_type',[4,1,0])->whereIn('id',explode(",",$role->warehouse_id))->get();
		}
		else{
			$distibutor_warehouse =WarehouseModel::where('status', '=', 'active')->WhereIn('warehouse_type',[4,1,0])->get();	
		}

		
		
    	return view('Stock_Management.warehouse',compact('get_data','region','subregion','last_code','customer_type','customer_types','distibutor_warehouse','get_data1'));
     }
    
	public function save(Request $request)
     {  
	 
	    $flag=0;
		if($request->region_visible){
		$region_imp=implode(",",$request->region_visible);
		$sub_region_imp=implode(",",$request->sub_region_visible); 
		}
		$data=new WarehouseModel;			
		if($request->updated_id) 
	      {	
		
		
		    $data = WarehouseModel::find($request->updated_id);
					  
            if($request->updated_id==1)
			  {
				    
                $data->distributor  =0;
			    $data->region       =0;
			    $data->sub_region   =0;

			  }
            else
			  {
				if($request->warehouse_type==2)
				  {
				   
				    $data->region          =$request->region_route;
				    $data->sub_region      =$request->sub_region_route;
				    $data->route           =$request->route;
				    $data->distributor     =$request->route_distibutor;
				    $data->route_warehouse =$request->distibutor_warehouse_route;
				  }
				  else if($request->warehouse_type==4)
				  {
					  $data->route_warehouse    =$flag;
					  $data->company_warehouse  =1;
					  $data->region             =$region_imp;
					  $data->sub_region         =$sub_region_imp;
  
				 }
			    else if($request->warehouse_type==3)
				   {
					   $data->region            =$request->region_route;
				       $data->sub_region        =$request->sub_region_route;
					   $data->outlet            =$request->outlet;
					   $data->distributor       =$request->route_distibutor;
					   $data->outlet_warehouse  =$request->distibutor_warehouse_outlet;
					  
				   }
                 else
				  {
					  
					  $data->distributor    =$request->distributor;
					  $data->region         =$region_imp;
					  $data->sub_region     =$sub_region_imp;
					  
				  }
			
			 }
				
			$data->warehouse_code   =$request->warehouse_code;
			$data->warehouse_name   =$request->warehouse_name;
		    $data->address          =$request->address_customer;
			$data->customer         =$request->customer;
			$data->warehouse_type   =$request->warehouse_type;
			$data->address          =$request->address_customer;
			$data->company_id       =Session::get('company_id');
			$data->updated_user     =Session::get('user_id');
			$data->status           =$request->status;
			$data->save();
			return redirect(route('warehouse_list'))->with('successMessage','Warehouse Updated Successfully');
		
		  }   
		else 
		  {
			
			DB::beginTransaction();
		    try{

			$company_warehouse=WarehouseModel::where('company_id',Session::get('company_id'))->where('warehouse_type','=','0')->first();

            if($request->warehouse_type==2)
			  {
				
				   $data->route_warehouse    =$request->distibutor_warehouse;
				   $data->region             =$request->region_route;
				   $data->sub_region         =$request->sub_region_route;
				   $data->route              =$request->route;
				   $data->distributor        =$request->route_distibutor;

			  }
			  else if($request->warehouse_type==4)
				{
					$data->route_warehouse     =$flag;
					$data->company_warehouse   =1;
					$data->region              =$region_imp;
					$data->sub_region          =$sub_region_imp;

			  }
		    else if($request->warehouse_type==3)
		      {
						  
				   $data->outlet_warehouse    =$request->distibutor_warehouse;
				   $data->region              =$request->region_route;
				   $data->sub_region          =$request->sub_region_route;
				   $data->outlet              =$request->outlet;
				   $data->distributor         =$request->route_distibutor;
						  
			  }
			else
			  {
				  $data->route_warehouse      =$flag;
				  $data->distributor          =$request->distributor;
				  $data->region               =$region_imp;
				  $data->sub_region           =$sub_region_imp;
				  
			  }	 
			
			$data->warehouse_code            =$request->warehouse_code;
			$data->warehouse_name            =$request->warehouse_name;
			$data->warehouse_type            =$request->warehouse_type;
			$data->address                   =$request->address_customer;
		    $data->customer                  =$request->customer;
			$data->created_user              =Session::get('user_id');
			$data->company_id                =Session::get('company_id');
			$data->status                    =$request->status;
			$data->company_warehouse         =isset($company_warehouse->id)? $company_warehouse->id:'0';
            $data->save();	
			
			
				DB::commit();
				return redirect(route('warehouse_list'))->with('successMessage','Warehouse Added Successfully');
							
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('warehouse_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
				 }
				else
				 {
					return redirect(route('warehouse_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('warehouse_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		  }


    }
	
   public function check_distibutor_exist($id)
    {
	   $check_exist_distibutor =WarehouseModel::all()->sortByDesc('id')->where('distributor', '=', $id);

	   echo count($check_exist_distibutor);
	}
	
   public function check_route_exist($id)
	{
		$check_exist_distibutor =WarehouseModel::all()->sortByDesc('id')
		->where('route', '=', $id)
		->where('route_warehouse', '!=',0)
		->where('warehouse_type', '=',2);

	    echo count($check_exist_distibutor);
    }
			
   public function check_outlet_exist($id)
	{
		$check_exist_distibutor =WarehouseModel::all()->sortByDesc('id')
		->where('outlet_id', '=', $id)
		->where('outlet_warehouse', '!=',0)
		->where('warehouse_type', '=',3);
	
		 echo count($check_exist_distibutor);
		
     }

		 
   /*  public function get_distibutor_region($id) 
	 {
		//dd($id);		
	    $material_master1 = DB::table('tbl_warehouse')
			  ->leftJoin('tbl_region', 'tbl_warehouse.region', '=', 'tbl_region.id')
			  ->leftJoin('tbl_sub_region', 'tbl_warehouse.sub_region', '=', 'tbl_sub_region.id')
			  ->leftJoin('tbl_customer', 'tbl_warehouse.distributor', '=', 'tbl_customer.id')
			  
			  ->select('tbl_customer.id as distibutor_id','tbl_customer.customer_code','tbl_customer.customer_name','tbl_region.id as region_id','tbl_region.region_code','tbl_region.region_name','tbl_sub_region.id as sub_region_id','tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name')
			  ->where('tbl_warehouse.id', '=', $id)
			  ->get()->all();
			  
		$count= count($material_master1);
		if($count>0)
		  {	
		   echo $material_master1[0]->customer_code.'-'.$material_master1[0]->customer_name.'-'.$material_master1[0]->region_code.'-'.$material_master1[0]->region_name.'-'.$material_master1[0]->sub_region_code.'-'.$material_master1[0]->sub_region_name.'-'.$material_master1[0]->region_id.'-'.$material_master1[0]->sub_region_id.'-'.$material_master1[0]->distibutor_id; 
		  }
		else
		  {
			echo $count;
		  }

	 } */
	 
	public function getwarehouse_route($id1)
	 {
		//dd($id1);
		$get_data=RouteModel::all()->sortByDesc('id')->where('warehouse_id', '=', $id1)->where('status', '=', 'active');	 
		?>
		<option  value="">     </option>
		<?php
		foreach($get_data as $route)
	      {
		    ?>
		    <option <?php if($route->id) echo "selected"; ?> value="<?php echo $route->id ?>"  ><?php echo $route->route_code." - ".$route->route_name ?></option>	
		    <?php		
	      }
     }

 public function getwarehouse_custmer_route($id1)
	 {
		//dd($id1);
	 $get_customer = DB::table('tbl_warehouse') 
	 ->leftJoin('tbl_customer', 'tbl_warehouse.distributor', '=', 'tbl_customer.id') 
	 ->select('tbl_customer.id as distibutor_id','tbl_customer.customer_code','tbl_customer.customer_name')
	 ->where('tbl_warehouse.id', '=', $id1)
	 ->get()->all();
	// dd($get_customer[0]->distibutor_id);
	  $cust = explode(",",$get_customer[0]->distibutor_id); 
	    $get_customer_route =CustomerModel::all()->sortByDesc('id')->whereIn('id',$cust)->where('status', '=', 'active'); 
	  ?> 
	   
	  <?php
	  foreach($get_customer_route as $cust_route)
		{
		  ?>
		    <?php echo $cust_route->id ?>   	
		   <?php		
		}  
   }

	 public function get_region_subregion_route($id1)
	 {
		//dd($id1);
		$get_region =  DB::table('tbl_warehouse')
		//->leftJoin('tbl_region', 'tbl_warehouse.region', '=', 'tbl_region.id')
		//->leftJoin('tbl_sub_region', 'tbl_warehouse.sub_region', '=', 'tbl_sub_region.id')
		 ->select('tbl_warehouse.id','tbl_warehouse.region' )
		->where('tbl_warehouse.id', '=', $id1)
		->get()->all();
		//dd($get_region);
		$region_ids = explode(",",$get_region[0]->region); 
	    $get_region_route =RegionTypeModel::all()->sortByDesc('id')->whereIn('id',$region_ids)->where('status', '=', 'active'); 
	  ?> 
	  <option>	 </option> 
	  <?php
	  foreach($get_region_route as $regionnames)
		{
		  ?>
		  <option value="<?php echo $regionnames->id ?>"  ><?php echo $regionnames->region_code.' - '.$regionnames->region_name  ?></option>	
		   <?php		
		}  
   }

 public function get_distibutor_subregion_route($region_routes)
    {
	 //	dd($region_routes);	
	  $region_ids = explode(",",$region_routes);  
	  $material_master1=SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$region_ids)->where('status', '=', 'active');
	  //dd($material_master1); 
	  ?> 
	   <option>	 </option> 
	  <?php
	  foreach($material_master1 as $subregionname)
	  {
		?>
		 <option value="<?php echo $subregionname->id ?>"  ><?php echo $subregionname->sub_region_code." - ".$subregionname->sub_region_name; ?></option>	
		  <?php		
	     }  
     }
		
    public function getwarehouse_outlet($id1)
	 {
		
		$get_data=OutletModel::all()->sortByDesc('id')->where('warehouse_id', '=', $id1)->where('status', '=', 'active');	
		
		?>
		<option  value="">     </option>
		<?php
		foreach($get_data as $outlet)
		  {
			?>
			<option <?php if($outlet->id) echo "selected"; ?> value="<?php echo $outlet->id ?>"  ><?php echo $outlet->outlet_code." - ".$outlet->outlet_name ?></option>	
			<?php		
		  }
      }
		   
     public function get_warehouse_region_filter($region,$url_subregion)
	  {
		
		$get_data=SubRegionTypeModel::all()->sortByDesc('id')->where('region_id', '=', $region)->where('status', '=', 'active');	
		
		?>
		<option  value="">     </option>
		<?php
     	foreach($get_data as $subregion)
		  {
			?>
			<option <?php if($subregion->id==$url_subregion) echo "selected"; ?> value="<?php echo $subregion->id ?>"  ><?php echo $subregion->sub_region_code." - ".$subregion->sub_region_name ?></option>	
			<?php		
		  }
    }

   public function get_warehouse_customer_filter($subregion,$url_customer)  
	{

		$get_data=CustomerModel::all()->sortByDesc('id')->where('sub_region', '=', $subregion)->where('status', '=', 'active');	
	    /* dd($get_data); */	
		?>
		<option  value="">     </option>
		<?php
		foreach($get_data as $customer)
	      {
			?>
			<option <?php if($customer->id==$url_customer) echo "selected"; ?> value="<?php echo $customer->id ?>"  ><?php echo $customer->customer_code." - ".$customer->customer_name ?></option>	
			<?php		
	      }
     }


	public function get_region_sub_warehouse()
	 {
		
	    $material_master10 =RegionTypeModel::where('status', '=', 'active')->get(); 
		
	  ?> 
	  <?php
	  foreach($material_master10 as $regionnames)
		{
		  ?>
		  <option value="<?php echo $regionnames->id ?>"  ><?php echo $regionnames->region_code.' - '.$regionnames->region_name  ?></option>	
		   <?php		
		}  
   }

	 public function get_distibutor_region_subregion($id)
	 {
		$material_master11 = DB::table('tbl_customer')
		->leftJoin('tbl_region', 'tbl_customer.region', '=', 'tbl_region.id')
		->leftJoin('tbl_sub_region', 'tbl_customer.sub_region', '=', 'tbl_sub_region.id')
		->select('tbl_customer.region as region_id','tbl_region.region_code','tbl_region.region_name')
		->where('tbl_customer.id', '=', $id)
		->get()->all();
		$region_idss = explode(",",$material_master11[0]->region_id); 
	    $material_master10 =RegionTypeModel::all()->sortByDesc('id')->whereIn('id',$region_idss)->where('status', '=', 'active'); 
	  ?> 
	  <?php
	  foreach($material_master10 as $regionnames)
		{
		  ?>
		  <option value="<?php echo $regionnames->id ?>"  ><?php echo $regionnames->region_code.' - '.$regionnames->region_name  ?></option>	
		   <?php		
		}  
   }

 public function get_distibutor_subregion( $region_visibles)
    {
	 //	dd($region_visibles);	
	  $region_ids = explode(",",$region_visibles);  
	  $material_master1=SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$region_ids)->where('status', '=', 'active');
	  //dd($material_master1); 
	  ?> 
	  <?php
	  foreach($material_master1 as $subregionname)
	  {
		?>
		 <option value="<?php echo $subregionname->id ?>"  ><?php echo $subregionname->sub_region_code." - ".$subregionname->sub_region_name; ?></option>	
		  <?php		
	     }  
     }
 
		public function get_region_edit($w_region,$id)
			{ 
				
				$material_master11 = DB::table('tbl_customer')
				->leftJoin('tbl_region', 'tbl_customer.region', '=', 'tbl_region.id')
				->leftJoin('tbl_sub_region', 'tbl_customer.sub_region', '=', 'tbl_sub_region.id')
				->select('tbl_customer.region as region_id','tbl_region.region_code','tbl_region.region_name')
				->where('tbl_customer.id', '=', $id)
				->get()->all();
				if($material_master11){
					$region_idss = explode(",",$material_master11[0]->region_id);
				}
				
				// dd($region_idss);
				if($id=='0')
			     $material_master10 =RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
				 else
				 $material_master10 =RegionTypeModel::all()->sortByDesc('id')->whereIn('id',$region_idss)->where('status', '=', 'active');
			    $reg = explode(",",$w_region);  
				
				
			 ?> 
			 <?php
			 foreach($material_master10 as $regionnames)
			 {
				?>
				<option value="<?php echo $regionnames->id ?>" <?php if($regionnames->id ==in_array($regionnames->id,$reg)) { echo "selected"; } ?> >
			 <?php echo $regionnames->region_code.' - '.$regionnames->region_name  ?></option>	
				<?php		
			  }  
		 }

		public function get_sub_region_edit($w_sub_region,$w_region)
			{    
			$region_ids = explode(",",$w_region); 
			 $material_master1=SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$region_ids)->where('status', '=', 'active');
			 $sub = explode(",",$w_sub_region); 
			?>  
			<?php
			foreach($material_master1 as $subregionname)
			{
			?>
				<option value="<?php echo $subregionname->id ?>" <?php if($subregionname->id ==in_array($subregionname->id,$sub)) { echo "selected"; } ?> ><?php echo $subregionname->sub_region_code." - ".$subregionname->sub_region_name; ?></option>	
			<?php		
			}  
			}

   // edit route and outlet 

	  public function getwarehouse_route_edit($id1,$hidden_route)
	    {
		//dd($id1);
		$get_data=RouteModel::all()->sortByDesc('id')->where('warehouse_id', '=', $id1)->where('status', '=', 'active');	 
		?>
		<option  value="">     </option>
		<?php
		foreach($get_data as $route)
	      {
		    ?>
		    <option  value="<?php echo $route->id ?>"  <?php if($route->id == $hidden_route) { echo "selected"; } ?>><?php echo $route->route_code." - ".$route->route_name ?></option>	
		    <?php		
	      }
     }
 

	 public function get_region_subregion_route_edit($id1,$hidden_region_route)
	 {
		// dd($id1,$hidden_region_route);
		$get_region =  DB::table('tbl_warehouse')
		//->leftJoin('tbl_region', 'tbl_warehouse.region', '=', 'tbl_region.id')
		//->leftJoin('tbl_sub_region', 'tbl_warehouse.sub_region', '=', 'tbl_sub_region.id')
		 ->select('tbl_warehouse.id','tbl_warehouse.region' )
		->where('tbl_warehouse.id', '=', $id1)
		->get()->all();
		//dd($get_region);
		$region_ids = explode(",",$get_region[0]->region); 
	    $get_region_route =RegionTypeModel::all()->sortByDesc('id')->whereIn('id',$region_ids)->where('status', '=', 'active'); 
	  ?> 
	  <option>	 </option> 
	  <?php
	  foreach($get_region_route as $regionnames)
		{
		  ?> 
		  <option value="<?php echo $regionnames->id ?>"  <?php if($regionnames->id == $hidden_region_route) { echo "selected"; } ?> ><?php echo $regionnames->region_code.' - '.$regionnames->region_name  ?></option>	
		   <?php		
		}  
   }

 public function get_distibutor_subregion_route_edit($w_region_route,$hidden_sub_region_route)
    {
	  //	dd($hidden_sub_region_route);	
	  $region_ids = explode(",",$w_region_route);  
	  $material_master1=SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$region_ids)->where('status', '=', 'active');
	  //dd($material_master1); 
	  ?> 
	   <option>	 </option> 
	  <?php
	  foreach($material_master1 as $subregionname)
	  {
		?>
		 <option value="<?php echo $subregionname->id ?>" <?php if($subregionname->id == $hidden_sub_region_route) { echo "selected"; } ?> ><?php echo $subregionname->sub_region_code." - ".$subregionname->sub_region_name; ?></option>	
		  <?php		
	     }  
     }
		
    public function getwarehouse_outlet_edit($id1,$hidden_outlet)
	 {
		
		$get_data=OutletModel::all()->sortByDesc('id')->where('warehouse_id', '=', $id1)->where('status', '=', 'active');	
		
		?>
		<option  value="">     </option>
		<?php
		foreach($get_data as $outlet)
		  {
			?>
			<option  value="<?php echo $outlet->id ?>" <?php if($outlet->id == $hidden_outlet) { echo "selected"; } ?> ><?php echo $outlet->outlet_code." - ".$outlet->outlet_name ?></option>	
			<?php		
		  }
      }

	  // end edit route and outlet

 }
