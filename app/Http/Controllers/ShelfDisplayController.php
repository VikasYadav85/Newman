<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShelfDisplayModel;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\CustomerModel;
use Illuminate\Support\Facades\DB;
use Session;
use Yajra\Datatables\Datatables;

class ShelfDisplayController extends Controller
 {
   public function add()
    {
		$role=login_role_info();
	   $get_data=ShelfDisplayModel::all()->sortByDesc('id')->where('status', '=', 'active');
	   if($role->is_route_access==1)
		{
			$region =RegionTypeModel::where('status', '=', 'active')->OrderByDesc('id')->whereIn('id',explode(",",$role->regin_id))->get();
		}
		else{
			$region =RegionTypeModel::where('status', '=', 'active')->OrderByDesc('id')->get();
		}
	   
	   $sub_region =SubRegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
	   
	   return view('Merchandising.shelf_display',compact('region','get_data','sub_region'));
	} 
	
   public function get_subregion($id,$subregion_id)
	{ 
		 
	   $get_data=SubRegionTypeModel::where('region_id', '=', $id)->where('status', '=', 'active')->OrderByDesc('id')->get(); 
	   $ww=explode(",",$subregion_id);
		?>
		 <option value=""></option>
	     <?php foreach($get_data as $subregion_name) { ?>
			
           <option <?php if(in_array($subregion_name->id,$ww)) { echo "selected"; } ?> value="<?php echo $subregion_name->id ?>"  ><?php echo $subregion_name->sub_region_code." - ".$subregion_name->sub_region_name ?></option>	
		
	    <?php }
    }
	
	public function get_customer1($id,$customer_id)
	{ 
		 
	   $get_data=CustomerModel::all()->sortByDesc('id')->where('customer_type', '=', '45')->where('sub_region', '=', $id);
	    
	   if($customer_id!=0){
		  
			$sub = explode(",",$customer_id);	
			
			foreach($get_data as $data){ 
			 
			?><option <?php if (in_array($data->id, $sub)){ echo "selected"; } ?> value="<?php echo $data->id ?>" > <?php echo $data->customer_code." - ".$data->customer_name ?></option>	
		   <?php 
			}
		}else{
      
			foreach($get_data as $data){ 
				
			?> 
			<option value="<?php echo $data->id ?>" > <?php echo $data->customer_code." - ".$data->customer_name ?></option>	
	
			<?php 
			}
		}	
    }
	
   public function save(Request $request)
	{   
	 
	   $customer    = array();
	   $data=new ShelfDisplayModel;           
	   
	   if($request->updated_id)
	   {  

		foreach($request['customer'] as $key => $n)
		  { 
			 $customer[$key] = $request->customer[$key ];
					
		  }
		 $data = ShelfDisplayModel::find($request->updated_id);         
		 $data->name=$request->name;
		 $data->valid_from=$request->valid_from;
		 $data->valid_to=$request->valid_to;
		 $data->height=$request->height;
		 $data->width	=$request->width	;  
		 $data->depth=$request->depth;
		 $data->capacity=$request->capacity;
		 $data->region=$request->region;
		 $data->sub_region=$request->sub_region;
		 $data->customer=implode(",",$customer);
		 $data->status=$request->status;
		 $data->save();

		 return redirect(route('shelf_display_list'))->with('successMessage','Shelf Display Updated Successfully');
	
	   } else
	       {
			
			 foreach($request['customer'] as $key => $n)
			   { 
				 $customer[$key] = $request->customer[$key ];
					
			   }
			 
			 $data->name=$request->name;
			 $data->valid_from=$request->valid_from;
			 $data->valid_to=$request->valid_to;
			 $data->height=$request->height;
			 $data->width	=$request->width	;  
			 $data->depth=$request->depth;
			 $data->capacity=$request->capacity;
			 $data->region=$request->region;
			 $data->sub_region=$request->sub_region;
			 $data->customer=implode(",",$customer);
			 $data->status=$request->status;
			 $data->save();
			 
		     return redirect(route('shelf_display_list'))->with('successMessage','Shelf Display Added Successfully');
		   } 
	}
	
   public function list()
	{
		   
		$get_data = DB::table('tbl_shelf_display')
		->leftJoin('tbl_region', 'tbl_shelf_display.region', '=', 'tbl_region.id')
		->leftJoin('tbl_sub_region', 'tbl_shelf_display.sub_region', '=', 'tbl_sub_region.id')
		->select('tbl_shelf_display.*', 'tbl_region.region_name','tbl_sub_region.sub_region_name')->orderBy('id', 'DESC')->get();
	 
		return view('Merchandising.shelf_display_list',compact('get_data'));
    }

	public function ajax_list()
	{
		 
		$role=login_role_info();
		 
		   if($role->is_route_access==1)
		   {
		$get_data = DB::table('tbl_shelf_display')
		->leftJoin('tbl_region', 'tbl_shelf_display.region', '=', 'tbl_region.id')
		->leftJoin('tbl_sub_region', 'tbl_shelf_display.sub_region', '=', 'tbl_sub_region.id')
		->select('tbl_shelf_display.*', 'tbl_region.region_name','tbl_sub_region.sub_region_name')
        ->whereIn('tbl_shelf_display.region',explode(",",$role->regin_id))->get();
			}else{

				$get_data = DB::table('tbl_shelf_display')
				->leftJoin('tbl_region', 'tbl_shelf_display.region', '=', 'tbl_region.id')
				->leftJoin('tbl_sub_region', 'tbl_shelf_display.sub_region', '=', 'tbl_sub_region.id')
				->select('tbl_shelf_display.*', 'tbl_region.region_name','tbl_sub_region.sub_region_name')->get();	
			}
 
					$stock_requests = [];
					foreach ($get_data as $key => $get_filters) {
						$stock_requests[$key]['name'] = $get_filters->name;
						$stock_requests[$key]['expiry_date'] =date("d M Y", strtotime($get_filters->valid_to)); // Assuming  
						$stock_requests[$key]['region'] = ucfirst($get_filters->region_name);
						$stock_requests[$key]['sub_region'] = ucfirst($get_filters->sub_region_name);
						$stock_requests[$key]['status'] = ucfirst($get_filters->status);
						$stock_requests[$key]['id'] = $get_filters->id;
					}
					
					return Datatables::of($stock_requests)
						->addColumn('action', function ($stock_requests) {
							$edit_button = '<div class="dropdown">
								<button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
									<i class="fas fa-ellipsis-v"></i>
								</button>
								<ul class="dropdown-menu" style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
									<a class="dropdown-item" href="shelf_display/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>

									<a class="dropdown-item" href="shelf_display_view/'  . $stock_requests['id'] . '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>
			 
			 
								</ul>
							</div>';
			
			 
							return $edit_button;
						})
						->rawColumns(['action'])
						->make(true);
					
	}
	 
   public function edit($id)
    {
		$role=login_role_info();
		$get_data=ShelfDisplayModel::find($id);
		$rr=explode(",",$get_data->customer);
		 
		if($role->is_route_access==1)
		{
			$region =RegionTypeModel::where('status', '=', 'active')->whereIn('id',explode(",",$role->regin_id))->get();
		}
		else{
			$region =RegionTypeModel::where('status', '=', 'active')->get();
		}
	 
		$sub_region =DB::table('tbl_shelf_display')->leftJoin('tbl_sub_region', 'tbl_shelf_display.sub_region', '=', 'tbl_sub_region.id')
		->select('tbl_sub_region.id','tbl_sub_region.sub_region_name','tbl_sub_region.sub_region_code')->where('tbl_shelf_display.id', '=', $id)->first();
         
	 	$customers=CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_type', '=', '3');
		 
		$shelf_customers = DB::select('SELECT customer.id,customer.customer_name,customer.customer_code  FROM tbl_shelf_display as s_display 
 		LEFT JOIN  tbl_customer as customer ON find_in_set(customer.id, s_display.customer) WHERE s_display.id='.$id.'');
		 
		return view('Merchandising.shelf_display',compact('get_data','region','sub_region','shelf_customers','customers','rr'));
    }
	
   public function view($id)
	{    
	 
		$get_data = DB::table('tbl_shelf_display')
		 
		->leftJoin('tbl_region', 'tbl_shelf_display.region', '=', 'tbl_region.id')
		->leftJoin('tbl_sub_region', 'tbl_shelf_display.sub_region', '=', 'tbl_sub_region.id')
		->leftJoin('tbl_customer', 'tbl_shelf_display.customer', '=', 'tbl_customer.id')
		->select('tbl_shelf_display.*', 'tbl_region.region_name','tbl_region.region_code','tbl_sub_region.sub_region_name','tbl_sub_region.sub_region_code','tbl_customer.customer_code','tbl_customer.customer_name')
		->where('tbl_shelf_display.id', '=', $id)
        ->first();
		
		$data = DB::select('SELECT t2.customer_name, t2.customer_code FROM tbl_shelf_display as t1 
		LEFT JOIN  tbl_customer as t2 ON find_in_set(t2.id, t1.customer) WHERE t1.id='.$id.'');
		 
		$i = 0;
        $c_name = array();
        $c_code = array();

        foreach($data as $key[$i] => $datas){

            $c_name[$i] = $datas->customer_name ;

            $c_code[$i] = $datas->customer_code ;

           
            $i++;
        }

		$customer_name = implode(",",$c_name);
		$customer_code = implode(",",$c_code);

		return view('Merchandising.shelf_display_view',compact('get_data','customer_name','customer_code'));
	}
 }
