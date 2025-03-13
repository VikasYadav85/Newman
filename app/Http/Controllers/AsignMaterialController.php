<?php

namespace App\Http\Controllers;

use App\Models\Assign_MaterialModel;
use Illuminate\Http\Request; 
use App\Models\CustomerModel;  
use App\Models\ShelfDisplayModel;
use App\Models\MaterialCategoryModel;
use App\Models\MaterialMasterModel;
use App\Models\BrandTypeModel;
use App\Models\UnitOfMeasurementModel;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;
use Yajra\Datatables\Datatables;
 
class AsignMaterialController extends Controller
{
  public function add()
	{
		$role=login_role_info();
		
	    $brands =BrandTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
	    $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
	   if($role->is_route_access==1)
		{
			$customer =CustomerModel::where('customer_type', '=', '45')->OrderByDesc('id')->where('status', '=', 'active')->whereIn('route_id',explode(",",$role->route_id))->get();
			 
		}
		else{
			$customer =CustomerModel::where('customer_type', '=', '45')->OrderByDesc('id')->where('status', '=', 'active')->get();
		}
	
     
	 return view('Merchandising.assignmaterial',compact('brands','material','customer'));
	 }
	public function get_customer($id, $customer_id)
	 { 
	   $get_data=CustomerModel::all()->sortByDesc('id')->where('customer_type', '=', '45');
	    ?>
		  <option value=""></option>
		  <?php foreach($get_data as $customer_name) { ?>
			 <option value="<?php echo $customer_name->id ?>" <?php if($customer_name->id == $customer_id) { echo "selected"; } ?> ><?php echo $customer_name->customer_code." - ".$customer_name->customer_name ?></option>	
		  <?php }
     }
	
  public function get_shelf_display1($id,$shelf_display_id)
	 { 
	 
	   $get_data=DB::table('tbl_shelf_display')
		->select('tbl_shelf_display.*')
	    ->whereRaw("find_in_set('".$id."',tbl_shelf_display.customer)")
	    ->where('status', '=', 'active')
		->get();
		 
		$sub = explode(",",$shelf_display_id);
		   if(count($get_data)>0){
		foreach($get_data as $shelfdisplay_name) 
		  { 
			 
			 ?>
			 <option value="<?php echo $shelfdisplay_name->id ?>" <?php if($shelfdisplay_name->id == in_array($shelfdisplay_name->id,$sub)) { echo "selected"; } ?> ><?php echo ucfirst($shelfdisplay_name->name) ?></option>
			<?php 
			 
		  } 
		}
		else{
			?>
			 
		   <?php 
		}
     }
 public function get_material2($brand_id)
    {		
		if($brand_id == 0){
			$material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
      	  
			?>
			<option  value="">     </option>
			<?php
			foreach($material as $material_name)
			  {
				?>
				<option value="<?php echo $material_name->id ?>"  ><?php echo $material_name-> material_code.' - '.$material_name->material_name ?></option>	
				<?php		
			  }	
		}else{
			$material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('brand','=',$brand_id);
      	  
			?>
			<option  value="">     </option>
			<?php
			foreach($material as $material_name)
			  {
				?>
				<option value="<?php echo $material_name->id ?>"  ><?php echo $material_name-> material_code.' - '.$material_name->material_name ?></option>	
				<?php		
			  }	
		}		
	}
	public function get_material_price2($id,$val)
	{
	  $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
	  $alt_uom = explode(",",$material->alt_uom);				   
	  $key = array_search($id, $alt_uom);				   
	  $alt_unit_price = explode(",",$material->alt_unit_price);
	  echo $alt_unit_price[$key];
		
	}
	 public function get_material_detailsUom3($id,$row)
    {
		
	  $uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
	  $material_master = DB::select('SELECT t2.id, t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
	  t1.alt_uom) WHERE t1.`id`='.$id.'');				
	  $get_material_price=MaterialMasterModel::find($id);
				
	  $alt_unit_price = explode(",",$get_material_price->alt_unit_price);
	  //dd($material_master);
	  $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($id);
	  
	  foreach($material_master as $key=>$data)
	   {
 
		 ?>
		 <option  <?php if($data->id == $material->uom)  echo 'selected'; ?> value ="<?php echo $data->id; ?>" ><?php echo $data->unit_notation; ?></option>
			  <?php
	 
		}
    }
	
	 public function get_material_detailsUom4($id,$row)
    {
		
	  $uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
	  $material_master = DB::select('SELECT t2.id, t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
	  t1.alt_uom) WHERE t1.`id`='.$id.'');				
	  $get_material_price=MaterialMasterModel::find($id);
	  $alt_unit_price = explode(",",$get_material_price->alt_unit_price);
	  $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($id);
	  
	  foreach($material_master as $key=>$data)
	   {
 
		 ?>
		 <option  <?php if($data->id == $material->uom)  echo 'selected'; ?> value ="<?php echo $data->id; ?>" ><?php echo $data->unit_notation; ?></option>
			  <?php
	 
		}
    }

	public function get_material_f($brand_id){
		if($brand_id == 0){
			$material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
      	  
			?>
			<option  value="">     </option>
			<?php
			foreach($material as $material_name)
			  {
				?>
				<option value="<?php echo $material_name->id ?>"  ><?php echo $material_name-> material_code.' - '.$material_name->material_name ?></option>	
				<?php		
			  }	
		}else{
			$material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('brand','=',$brand_id);
      	  
			?>
			<option  value="">     </option>
			<?php
			foreach($material as $material_name)
			  {
				?>
				<option value="<?php echo $material_name->id ?>"  ><?php echo $material_name-> material_code.' - '.$material_name->material_name ?></option>	
				<?php		
			  }	
		}
	}
	
	public function save(Request $request)
	   {
		   if($request->updated_id)
		   {
			 
		   $shelf_displayimp =implode(",",$request->shelf_display);
		   $user_id=Session::get('user_id');
		   $current=Carbon::now();
           $company_id= Session::get('company_id');
		   
		    $data1=array
				 (				 
				  'customer_name'       => $request->customer,
				  'shelf_display'       => $shelf_displayimp,
				  'brand_id'  			=> $request->brand,
				  'updated_user'        => $user_id,
				  'updated_at'          => $current,
				  'company_id'          => $company_id,
				  );
          
       $header_id =DB::table('tbl_assign_material_header')->where('id', $request->updated_id)
				->update($data1);
	   // dd($header_id);
	   $detail= DB::table('tbl_assign_material_details')
					->where('header_id', $request->updated_id)
					->get()->first();
			  if($detail!='')   
				{
				   $detail= DB::table('tbl_assign_material_details')
					->where('header_id', $request->updated_id)
					->delete();
					 
				 } 
	   if(count($request->material_name)>0)
		{
		  foreach($request['material_name'] as $key => $n)
		    {
				$data2=array
				 (				 
				  'header_id'     => $request->updated_id,
				  'material_code' => $request->material_name[$key ],
				  'uom'           => $request->uom[$key ],
				  'qty'           => $request->qty[$key ],
				  'updated_at'    => $current,
				  
				  );
				 DB::table('tbl_assign_material_details')->insert($data2);
				 }	   
			   } 
	      return redirect(route('assign_material_list'))->with('successMessage','Data Updated Successfully');
		 }	      
		  
         
		 else
		 {	   
		//  dd($request);
		   $shelf_displayimp =implode(",",$request->shelf_display);
		   $user_id=Session::get('user_id');
		   $current=Carbon::now();
		  $company_id= Session::get('company_id');
		   
		    $data1=array
				 (				 
				  'customer_name'       => $request->customer,
				  'shelf_display'       => $shelf_displayimp,
				  'brand_id'  			=> $request->brand,
				  'created_user'        => $user_id,
				  'created_at'          => $current,
				  'company_id'          => $company_id,
                  
				  );
          
       $header_id =DB::table('tbl_assign_material_header')->insertGetId($data1);
	    //dd($header_id);
	   if(count($request->material_name)>0)
		{
		  foreach($request['material_name'] as $key => $n)
		    {
				$data2=array
				 (				 
				  'header_id'     => $header_id,
				  'material_code' => $request->material_name[$key ],
				  'uom'           => $request->uom[$key ],
				  'qty'           => $request->qty[$key ],
				  'created_at'    => $current,
                  
				  );
				 DB::table('tbl_assign_material_details')->insert($data2);
				 }	   
			   } 
	      return redirect(route('assign_material_list'))->with('successMessage','Data Saved Successfully');
		 }	   
    }
    public function list(Request $request)
	 {
                 $role=login_role_info();  
				 if($role->is_route_access==1)
					{
						$customer =CustomerModel::where('customer_type', '=', '45')->OrderByDesc('id')->where('status', '=', 'active')->whereIn('route_id',explode(",",$role->route_id))->get();
						
					}
					else{
						$customer =CustomerModel::where('customer_type', '=', '45')->OrderByDesc('id')->where('status', '=', 'active')->get();
					}
				   
				  return view('Merchandising.assign_material_list',compact('customer'));
				  
	  }

	public function list_ajax(Request $request)
    {
		$role=login_role_info();
	 if($request->ajax()) {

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

			if($role->is_route_access==1)
			{
				$where .= "AND customer.route_id in(".$role->route_id.")";
				 
			}
			 
			$customer =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=', '45')->where('status', '=', 'active');
			$get_data = DB::select("SELECT riheader.*, customer.customer_name,customer.customer_code,brand.brand_code,brand.brand_name FROM tbl_assign_material_header as riheader
			LEFT JOIN tbl_customer as customer on riheader.customer_name=customer.id
			LEFT JOIN tbl_brand_type as brand on riheader.brand_id=brand.id
		    WHERE riheader.id IS NOT NULL ".$where." ORDER BY id DESC"); 
 	
				  
					$assign=array();
					foreach($get_data as $key=>$get_filter){

					$assign[$key]['created_at'] = date('d-m-Y',strtotime($get_filter->created_at));
				    $assign[$key]['customer_code']=$get_filter->customer_code.'-'.ucfirst($get_filter->customer_name);
					$assign[$key]['brand']    = $get_filter->brand_name == '' ? 'ALL' : $get_filter->brand_code .' - '. $get_filter->brand_name;
					$assign[$key]['id'] = $get_filter->id ; 
				   }
					
				 return Datatables::of($assign)
				 ->addColumn('action', function ($assign) {
					 $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="assign_material_view/' .$assign['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" href="assign_material_edit/' .$assign['id']. '"><i class="fas fa-eye" aria-hidden="true"> Edit </i> </a></ul>  </div>';
					   
   
					 return $edit_button;
				 })
				 ->rawColumns(['action'])
				 ->make(true);
					 
				  }
				 
    	}
 
	 public function edit($id)
	 {	
		$role=login_role_info();
		if($role->is_route_access==1)
		{
			$customer =CustomerModel::where('customer_type', '=', '45')->where('status', '=', 'active')->whereIn('route_id',explode(",",$role->route_id))->get();
			 
		}
		else{
			$customer =CustomerModel::where('customer_type', '=', '45')->where('status', '=', 'active')->get();
		}
	  $brands =BrandTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
	  $material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
      $uom =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
 
	   $get_data_details =DB::table('tbl_assign_material_details')	  
		    ->leftJoin('tbl_material_master', 'tbl_assign_material_details.material_code', '=', 'tbl_material_master.id')
		    ->leftJoin('tbl_unit_of_measurement', 'tbl_assign_material_details.uom', '=', 'tbl_unit_of_measurement.id')
		    ->select('tbl_assign_material_details.*','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation')->where('tbl_assign_material_details.header_id', '=', $id)->get()->all();	
		
		$get_data =DB::table('tbl_assign_material_header as header')
		->leftJoin('tbl_brand_type as brand','header.brand_id','=','brand.id')
		->select('header.*','brand.brand_code','brand.brand_name')->where('header.id', '=',$id)->get()->first();

		if($get_data->brand_id == 0){
			$material = DB::table('tbl_material_master as material')
			->select('material.id','material.material_code','material.material_name')->get()->all();
		}else{
		$material = DB::table('tbl_assign_material_header as header')
		->leftJoin('tbl_material_master as material', 'header.brand_id', '=', 'material.brand')
		->select('material.id','material.material_code','material.material_name')->where('header.id','=',$id)->get()->all();
		}
		
		return view('Merchandising.assign_material_edit',compact('customer','brands','material_category','get_data_details','material','uom','get_data'));
	}
	public function view($id)
	 {   
	

		$get_data =DB::table('tbl_assign_material_header')

		->leftJoin('tbl_customer', 'tbl_assign_material_header.customer_name', '=', 'tbl_customer.id')
		->leftJoin('tbl_brand_type as brand', 'tbl_assign_material_header.brand_id', '=', 'brand.id')
		->leftJoin('tbl_shelf_display as display','tbl_assign_material_header.shelf_display','=','display.id')
		
		->select('tbl_assign_material_header.*','tbl_customer.customer_name','tbl_customer.customer_code','display.name',
		'brand.brand_name','brand.brand_code')->where('tbl_assign_material_header.id', '=',$id)->get()->first();
		 
		//dd($get_data);
		$get_data_details =DB::table('tbl_assign_material_details')

	   ->leftJoin('tbl_material_master', 'tbl_assign_material_details.material_code', '=', 'tbl_material_master.id')
	   ->leftJoin('tbl_unit_of_measurement', 'tbl_assign_material_details.uom', '=', 'tbl_unit_of_measurement.id')
	   ->select('tbl_assign_material_details.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation')->where('tbl_assign_material_details.header_id', '=', $id)->get()->all();
	  

		$data = DB::select('SELECT t2.name FROM tbl_assign_material_header as t1 
		LEFT JOIN  tbl_shelf_display as t2 ON find_in_set(t2.id, t1.shelf_display) WHERE t1.id='.$id.'');
		
		$i = 0;
        $code = array();
        foreach($data as $key[$i] => $datas){
            
            $code[$i] = $datas->name;
            $i++;
        }

		$shelf_display = implode(",",$code);

		return view('Merchandising/assign_material_view',compact('get_data','get_data_details','shelf_display'));
		
	  }	  
}
