<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\MasterPromotionModel;
use App\Models\CustomerCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\ManageCodeModel;
use App\Models\MaterialCategoryModel;
use App\Models\RegionTypeModel;
use App\Models\MaterialMasterModel;
use App\Models\BrandTypeModel;
use App\Models\PromotionDetailsModel;
use Illuminate\Support\Facades\DB;
use Session;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class MasterPromotionController extends Controller
{
   public function list()
    {
	  //$get_data = DiscountModel::all()->sortByDesc('id');
	   $get_data = DB::table('tbl_promotion_header')
			 ->select('tbl_promotion_header.*')
			->orderBy('id', 'DESC')->get();
			 
	   return view('Master_Configuration.promotion_list',compact('get_data'));
    }


	public function ajax_list()
	{ 
			$get_data = DB::table('tbl_promotion_header')
			->select('tbl_promotion_header.*')
			->get();
					$stock_requests = [];

					foreach ($get_data as $key => $get_filters) {

						if($get_filters->promotion_on== 1)
						{
                              $promotion_on= "Distributor";
						}elseif($get_filters->promotion_on== 2)
						{
							$promotion_on= "Route";
						}elseif($get_filters->promotion_on== 3){
							$promotion_on= "Outlet";
						}else{
							$promotion_on= "key Account";

						}
						$stock_requests[$key]['promotion_code'] = $get_filters->promotion_code.'-'.$get_filters->promotion_name;
					 
						$stock_requests[$key]['promotion_on'] = $promotion_on; 
						$stock_requests[$key]['from_date'] = date("d M Y",strtotime($get_filters->from_date)); 
						$stock_requests[$key]['to_date'] = date("d M Y",strtotime($get_filters->to_date)); 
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
									<a class="dropdown-item" href="master_promotion/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
									<a class="dropdown-item" href="master_promotion_view/' . $stock_requests['id'] . '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>
			 
			 
								</ul>
							</div>';
			 
			 
							return $edit_button;
						})
						->rawColumns(['action'])
						->make(true);

	}


	
	 public function add()
	{
		
		$customer_category =CustomerCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
		
		$brand =BrandTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$region= RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$material= MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
		
		
		$result =MasterPromotionModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->master_promotion_code;
			
		   }
		 else
		  {
			 $getcode = $result->promotion_code; 
			 $last_code = ++$getcode;
		  }
			  return view('Master_Configuration.promotion',compact('customer_category','last_code','category','brand','region','material'));
     }
	 
	 public function edit($id)
	 {
		$get_data=MasterPromotionModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('master_promotion_list'))->with('successMessage', "No Record Found");
			  } 
		$get_details=PromotionDetailsModel::where('header_id',$id)->get()->all();
		$uom =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
	    $customer_category =CustomerCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
		
		$brand =BrandTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$region= RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$material= MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
		
		$last_code = $get_data->promotion_code;
		
		//dd($get_data);
		return view('Master_Configuration.promotion',compact('get_data','customer_category','last_code','category','region','brand','material','get_details','uom'));   
	 }
	 
	 public function save(Request $request)
	 {
      
		$data=new MasterPromotionModel;
		
		if($request->updated_id)
		  {
		   $data = MasterPromotionModel::find($request->updated_id);

		   
			  
			  $data->promotion_name=$request->promotion_name;
			  $data->from_date=$request->from_date;
			  $data->to_date=$request->to_date;
			  $data->promotion_on=$request->promotion_on;
			  $data->filter_promotion_material=$request->filter_promotion_material;
			  $data->status=$request->status;
			  $data->created_user= Session::get('user_id');
			  $data->company_id= Session::get('company_id');
			  
			  if($request->promotion_on==2)
			  {				 
					
				 $data->customer_segment=implode(",",$request->customer_segment);
				 $data->region=implode(",",$request->region);
			  }
              else{
                   $data->customer_segment=null;
				   $data->region=null;
			  }				  
					
			  $data->save();
			  
			  DB::table('tbl_promotion_details')->where('header_id',$request->updated_id)->delete();
			  
			 foreach($request['get_material'] as $key => $n)
					{
						$free_cat=null;
						$free_mat=null;
						$free_brand=null;
						
						if($request->applied_on[$key ]==1)
						{
							$free_cat=$request->get_item[$key ];
						}
						else if($request->applied_on[$key ]==2)
						{
							$free_brand=$request->get_item[$key ];
						}
						else{
							$free_mat=$request->get_item[$key ];
						}
						
					    $data2=array
						   (				 
							'header_id'         => $request->updated_id,
							'material_id'       => $request->get_material[$key ],
							'uom_id'            => $request->uom[$key ],
							'lower_unit'        => $request->lower_range[$key ],
							'upper_unit'        => $request->upper_range[$key ],
							'free_qty'          => $request->free_qty[$key ],
							'free_uom_id'       => $request->freeuom[$key ],
							'applied_on'        => $request->applied_on[$key ],
							'free_category_id'  => $free_cat,
							'free_brand_id'     => $free_brand,
							'free_material_id'  => $free_mat,
							
						   );
						  DB::table('tbl_promotion_details')->insert($data2);
						 
					}
                    return redirect(route('master_promotion_list'))->with('successMessage','Promotion updated Successfully');
			  
	
		  }
		else
		  {
			DB::beginTransaction();
			try{

			  $data->promotion_code=$request->promotion_code;
			  $data->promotion_name=$request->promotion_name;
			  $data->from_date=$request->from_date;
			  $data->to_date=$request->to_date;
			  $data->promotion_on=$request->promotion_on;
			  $data->filter_promotion_material=$request->filter_promotion_material;
			  $data->status=$request->status;
			  $data->created_user= Session::get('user_id');
			  $data->company_id= Session::get('company_id');
			  
			  
			 if($request->promotion_on==2)
			  {				 
					
				 $data->customer_segment=implode(",",$request->customer_segment);
				 $data->region=implode(",",$request->region);
			  }		
					
			  $data->save();
					
				foreach($request['get_material'] as $key => $n)
					{
						$free_cat=null;
						$free_mat=null;
						$free_brand=null;
						
						if($request->applied_on[$key ]==1)
						{
							$free_cat=$request->get_item[$key ];
						}
						else if($request->applied_on[$key ]==2)
						{
							$free_brand=$request->get_item[$key ];
						}
						else{
							$free_mat=$request->get_item[$key ];
						}
						
					    $data2=array
						   (				 
							'header_id'         => $data->id,
							'material_id'       => $request->get_material[$key ],
							'uom_id'            => $request->uom[$key ],
							'lower_unit'        => $request->lower_range[$key ],
							'upper_unit'        => $request->upper_range[$key ],
							'free_qty'          => $request->free_qty[$key ],
							'free_uom_id'       => $request->freeuom[$key ],
							'applied_on'        => $request->applied_on[$key ],
							'free_category_id'  => $free_cat,
							'free_brand_id'     => $free_brand,
							'free_material_id'  => $free_mat,
							
						   );
						  DB::table('tbl_promotion_details')->insert($data2);
						 
					}

					DB::commit();
					return redirect(route('master_promotion_list'))->with('successMessage','Promotion Added Successfully');
	
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('master_promotion_list'))->with('alertMessage', 'Please Reload The Page And Try Again'); 
				 }
				else
				 {
					return redirect(route('master_promotion_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('master_promotion_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

	   }	
			     
			  /* $data->save();
			  return redirect(route('discount_list'))->with('successMessage','Discount Added Successfully'); */
	 }	
    		
    
	 
	public function get_material1()
    {		
	  $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('material_types_id', '=',3);
      	  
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
	
	public function get_material_detailsUom1($id,$row)
    {
	  $uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
	  $material_master = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation  FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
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
	
	
   public function get_promotional_applied_on($id)
    {
      
        if($id==1)	
		   {
			 $result = DB::table('tbl_material_category')->select('tbl_material_category.*')->where('status', '=', 'active')
		     ->get()->all();
			 ?>
		     <option  value="">     </option>
		     <?php
	     	foreach($result as $matcat)
		    {
			   ?>
			   <option value="<?php echo $matcat->id ?>" ><?php echo $matcat->category_name ?></option>	
			   <?php		
		    }
		  }
         else if($id==2)
		   {
			   $result =BrandTypeModel::get()->where('status', '=', 'active')->all();
			
				 ?>
				  <option  value="">     </option>
				  <?php
				 foreach($result as $brand)
				  {
				   ?>
					 <option value="<?php echo $brand->id ?>" ><?php echo $brand->brand_name ?></option>	
				   <?php		
				  }
			 
		   }
       else{
		   
		   $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('material_types_id', '=',3);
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


	public function view($id)
	{
	   $get_data=MasterPromotionModel::find($id);
	   if (!is_object($get_data)) {
		return redirect(route('master_promotion_list'))->with('successMessage', "No Record Found");
		  } 

	   $get_details=PromotionDetailsModel::where('header_id',$id)->get()->all();
	   $uom =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
	   $customer_category =CustomerCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
	   $category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
	   
	   $brand =BrandTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
	   $region= RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
	   $material= MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
	   
		//    dd($get_details);

	   $get_material_details = DB::table('tbl_promotion_details')
	   ->leftJoin('tbl_material_master', 'tbl_promotion_details.material_id', '=', 'tbl_material_master.id')
	   ->leftJoin('tbl_unit_of_measurement as uom','tbl_promotion_details.uom_id','=','uom.id')
	   ->leftJoin('tbl_unit_of_measurement as free_uom','tbl_promotion_details.free_uom_id','=','free_uom.id')
	   ->leftJoin('tbl_material_category as f_category','tbl_promotion_details.free_category_id','=','f_category.id')
	   ->leftJoin('tbl_brand_type as f_brand','tbl_promotion_details.free_brand_id','=','f_brand.id')
	   ->leftJoin('tbl_material_master as f_material','tbl_promotion_details.free_material_id','=','f_material.id')

	  ->select('tbl_promotion_details.*',
	  'tbl_material_master.material_code',
	  'tbl_material_master.material_name',
	  'uom.unit_notation',
	  'free_uom.unit_notation as f_unit_notation',
	  'f_category.category_name',
	  'f_brand.brand_name',
	  'f_material.material_name as f_material_name',
	  'f_material.material_code as f_material_code'
	  )
	  ->where('tbl_promotion_details.header_id', '=', $id)->get()
	  ->all();

		//   dd($get_material_details);


	   $last_code = $get_data->promotion_code;
	   
	   //dd($get_data);
	   return view('Master_Configuration.promotion_view',compact('get_material_details','get_data','customer_category','last_code','category','region','brand','material','get_details','uom'));   
	}
}
