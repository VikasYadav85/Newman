<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WarehouseModel;
use App\Models\MaterialCategoryModel;
use App\Models\BrandTypeModel;
use App\Models\MaterialMasterModel;
use App\Models\SalesmanTargetModel;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use App\Models\CommissionRangeModel;
use App\Models\SalesmanTargetDetailsModel;
use App\Models\ManageCodeModel; 
use App\Models\LoginDetailsModels; 
use App\Models\SalesmanTargetHeaderModel;
use App\Models\SalesmanTargetMaterailDetailsModel;
use App\Models\SalesmanTargetCategoryDetailsModel;
use App\Models\SalesmanTargetBrandDetailsModel;
use App\Models\SalesmanTargetCommissionDetailsModel;
 
use App\Models\CustomerModel;
use Illuminate\Support\Facades\DB;
use Session;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class SalesmanTargetController extends Controller
 {
   public function add()
	{ 
   	     $details = new LoginDetailsModels;
		 $login_details=$details->login_details();
		 
	    $distributor =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_type', '=', 2);
		
		$category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
		
		$brand =BrandTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		
		$material= MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
		
		
		 $commission=CommissionRangeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 
		 $result =SalesmanTargetHeaderModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
				$getcode = ManageCodeModel::where('id', 1)->first();
				$last_code = $getcode->salesman_target; 
		   }
		 else
		  {
			 $getcode = $result->salesman_target_code; 
			 $last_code = ++$getcode;
		  }
		 
		 return view('Route_Transaction.salesman_target',compact('distributor','category','brand','material','commission','last_code','login_details'));
	}
   public function get_routename_filter($id)
	{
		 $salesman = DB::select("SELECT s.*
		 FROM tbl_salesman as s
		 LEFT JOIN tbl_route as route on s.route_id=route.id
		 LEFT JOIN tbl_warehouse as w on route.warehouse_id=w.id
		 WHERE w.id=$id");
		 ?>
		 <option  value="">     </option>
		 <?php
		 foreach($salesman as $salesmanname)
	     {
			?>
			<option value="<?php echo $salesmanname->id ?>"  ><?php echo $salesmanname->salesman_code?> - <?php echo $salesmanname->salesman_name ?></option>	
			<?php		
		 }
		
    }

   public function view($id)
    {  
		$material_category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
		
		$get_data = DB::table('tbl_salesman_target_header') 
		->select('tbl_salesman_target_header.*') 
		->where('tbl_salesman_target_header.id', '=', $id) 
		->first(); 
		if (!is_object($get_data)) {
			return redirect(route('salesman_target_list'))->with('successMessage', "No Record Found");
			  } 
	    $distributor_applied = DB::table('tbl_salesman_target_header')
		->leftjoin('tbl_customer','tbl_salesman_target_header.apply_on_distributor','=','tbl_customer.id')
		->where('tbl_customer.customer_type', '=', 2)
		->select('tbl_salesman_target_header.*','tbl_customer.customer_code','tbl_customer.customer_name')  
		->where('tbl_salesman_target_header.id', '=', $id)->first();

		$salesman_applied = DB::table('tbl_salesman_target_header')
		->leftjoin('tbl_salesman','tbl_salesman_target_header.apply_on_salesman','=','tbl_salesman.id')
		->select('tbl_salesman_target_header.*','tbl_salesman.salesman_code','tbl_salesman.salesman_name')  
		->where('tbl_salesman_target_header.id', '=', $id)->first();
		
		$merchandiser_applied = DB::table('tbl_salesman_target_header')
		->leftjoin('tbl_customer','tbl_salesman_target_header.apply_on_merchandiser','=','tbl_customer.id')
		->where('tbl_customer.customer_type', '=', 3)
		->select('tbl_salesman_target_header.*','tbl_customer.customer_code','tbl_customer.customer_name')  
		->where('tbl_salesman_target_header.id', '=', $id)->first();
		    
		$get_Commision_details = DB::table('tbl_salesman_target_commission_details')
		->select('tbl_salesman_target_commission_details.*') 
		->where('tbl_salesman_target_commission_details.header_id', '=', $id)->get();
		
		$get_category_details = DB::table('tbl_salesman_target_category_details')
		->leftjoin('tbl_material_category','tbl_salesman_target_category_details.category_id','=','tbl_material_category.id')
		->select('tbl_salesman_target_category_details.*','tbl_material_category.category_name') 
		->where('tbl_salesman_target_category_details.header_id', '=', $id)->get();
		
		$get_brand_details = DB::table('tbl_salesman_target_brand_details')
		->leftjoin('tbl_brand_type','tbl_salesman_target_brand_details.brand_id','=','tbl_brand_type.id')
		->select('tbl_salesman_target_brand_details.*','tbl_brand_type.brand_name') 
		->where('tbl_salesman_target_brand_details.header_id', '=', $id)->get();
		
		$get_material_details = DB::table('tbl_salesman_target_materail_details')
		->leftjoin('tbl_material_master','tbl_salesman_target_materail_details.matreial_id','=','tbl_material_master.id')
		->select('tbl_salesman_target_materail_details.*','tbl_material_master.material_code','tbl_material_master.material_name')  
		->where('tbl_salesman_target_materail_details.header_id', '=', $id)->get();
		   
		//  dd($get_category_details);
	    return view('Route_Transaction.salesman_target_view',compact('get_data','get_Commision_details','get_category_details','get_brand_details','get_material_details','distributor_applied','salesman_applied','merchandiser_applied'));  
    }
	
  public function save(Request $request)
	 {
        //dd($request);
		$data=new SalesmanTargetHeaderModel;   
		
		if($request->updated_id)
		  {
		   $data = SalesmanTargetHeaderModel::find($request->updated_id);
		       $data->target_category=$request->target_category_edit;   
			  
			  if($request->target_category_edit==1)
			  { 
                 $data->apply_on_distributor=$request->applied_on;
			  }
              else if($request->target_category_edit==2)
			  {
                 $data->apply_on_rm=$request->applied_on;
			  }	 
              else if($request->target_category_edit==3)
			  {
                  $data->apply_on_territory_supervisor=$request->applied_on;
			  }
			   else if($request->target_category_edit==4)
			  {
                  $data->apply_on_salesman=$request->applied_on;
			  } 
			  else{
                    $data->apply_on_merchandiser=$request->applied_on;
			  }
			  $data->year=$request->year;
			  $data->month=$request->month;
			  $data->target_based=$request->target_based;
			  $data->status=$request->status;
			  $data->selection_criteria=$request->selection_criteria1;
			  
			 // $data->created_user= Session::get('user_id');
			 // $data->company_id= Session::get('company_id'); 
			 if($request->selection_criteria1==1)
			  {		 
		  
				 $data->monthaly_target= $request->monthly_target;   
			   } 
           $data->save(); 
					  if($request->selection_criteria1==2)
			   {  
		   DB::table('tbl_salesman_target_category_details')->where('header_id',$request->updated_id)->delete();
				  foreach($request['get_category'] as $key => $n)
					 {
					    $data2=array
						   (				 
							'header_id'       => $data->id, 
							'category_id'       => $request->get_category[$key ],
							'target_figure'     => $request->target_figure[$key ],
							'target_criteria'     => $request->target_criteria[$key ], 
						   );  
						  DB::table('tbl_salesman_target_category_details')->insert($data2); 
					  } 
			   }
			      else if($request->selection_criteria1==3)
			   { 
		   DB::table('tbl_salesman_target_brand_details')->where('header_id',$request->updated_id)->delete();
				  foreach($request['get_brand'] as $key => $n)
					 {
					    $data2=array
						   (				 
							'header_id'       => $data->id,
							'brand_id'       => $request->get_brand[$key ], 
							'target_figure'     => $request->target_figure[$key ],
							'target_criteria'     => $request->target_criteria[$key ], 
						   );
						  DB::table('tbl_salesman_target_brand_details')->insert($data2); 
					  } 
			   }
			   else if($request->selection_criteria1==4)
			   { 
		   DB::table('tbl_salesman_target_materail_details')->where('header_id',$request->updated_id)->delete();
				    foreach($request['material_name'] as $key => $n)
					 {
					    $data2=array
						   (				 
							'header_id'       => $data->id,
							'matreial_id'       => $request->material_name[$key ],
							'target_figure'     => $request->target_figure[$key ],
							'target_criteria'     => $request->target_criteria[$key ], 
						   );
						  DB::table('tbl_salesman_target_materail_details')->insert($data2);  
					 } 	 
			   }
					 // Commision Breakdowns
		   DB::table('tbl_salesman_target_commission_details')->where('header_id',$request->updated_id)->delete();
            foreach($request['lower_range'] as $key => $n)
					 { 
					    $data2=array
						   (				 
							'header_id'       => $data->id,  
							'lower_range'     => $request->lower_range[$key ],
							'upper_range'     => $request->uper_range[$key ],
							'commission_value'  => $request->commission_value[$key ], 
						   ); 
						  DB::table('tbl_salesman_target_commission_details')->insert($data2);  
				     }
			$data->save(); 
			return redirect(route('salesman_target_list'))->with('successMessage','Salesman Target Updated Successfully'); 
		  }
		  // for save  data
		else
		  {
			DB::beginTransaction();
		try{
			  $data->salesman_target_code=$request->salesman_target_code;
			  $data->target_category=$request->target_category;   
			  if($request->target_category==1)
			  {
                 $data->apply_on_distributor=$request->applied_on;
			  }
              else if($request->target_category==2)
			  {
                 $data->apply_on_rm=$request->applied_on;
			  }	

              else if($request->target_category==3)
			  {
                  $data->apply_on_territory_supervisor=$request->applied_on;
			  }
			   else if($request->target_category==4)
			  {
                  $data->apply_on_salesman=$request->applied_on;
			  } 
			  else{
                    $data->apply_on_merchandiser=$request->applied_on;
			  }
			   
			  $data->year=$request->year;
			  $data->month=$request->month;
			  $data->target_based=$request->target_based;
			  $data->status=$request->status;
			  $data->selection_criteria=$request->selection_criteria1;
			  //$data->created_user= Session::get('user_id');
			  //$data->company_id= Session::get('company_id');
			   
			 if($request->selection_criteria1==1)
			  {		 
				 $data->monthaly_target= $request->monthly_target;;  
                  
			   }
			  
           $data->save();
		   // Commision Breakdowns
            foreach($request['lower_range'] as $key => $n)
			
					 {
					    $data2=array
						   (				 
							'header_id'       => $data->id,  
							'lower_range'     => $request->lower_range[$key ],
							'upper_range'     => $request->uper_range[$key ],
							'commission_value'  => $request->commission_value[$key ], 
						   );
						  DB::table('tbl_salesman_target_commission_details')->insert($data2); 
				     }
				 //}
					 
			  if($request->selection_criteria1==2)
			   {
				  foreach($request['get_category'] as $key => $n)
					 {
					    $data2=array
						   (				 
							'header_id'       => $data->id, 
							'category_id'       => $request->get_category[$key ],
							'target_figure'     => $request->target_figure[$key ],
							'target_criteria'     => $request->target_criteria[$key ], 
						   ); 
						  DB::table('tbl_salesman_target_category_details')->insert($data2); 
					  } 
			   }
			   
			   else if($request->selection_criteria1==3)
			   {
				  foreach($request['get_brand'] as $key => $n)
					 {
					    $data2=array
						   (				 
							'header_id'       => $data->id,
							'brand_id'       => $request->get_brand[$key ], 
							'target_figure'     => $request->target_figure[$key ],
							'target_criteria'     => $request->target_criteria[$key ],
							 
						   );
						  DB::table('tbl_salesman_target_brand_details')->insert($data2);
						 
					  } 
			   }
			   else if($request->selection_criteria1==4)
			   {
				    foreach($request['material_name'] as $key => $n)
					 {
					    $data2=array
						   (				 
							'header_id'       => $data->id,
							'matreial_id'       => $request->material_name[$key ],
							'target_figure'     => $request->target_figure[$key ],
							'target_criteria'     => $request->target_criteria[$key ], 
						   );
						  DB::table('tbl_salesman_target_materail_details')->insert($data2); 
					 } 	 
			   } 
			   
			   DB::commit();
			   return redirect(route('salesman_target_list'))->with('successMessage','Salesman Target Added Successfully');
		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('salesman_target_list'))->with('alertMessage', 'Please Reload The Page And Try Again'); 
				 }
				else
				 {
					return redirect(route('salesman_target_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('salesman_target_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }


		  }	
    }
	
   public function list()
	{  
		$result = DB::select("SELECT riheader.*  FROM tbl_salesman_target_header as riheader ORDER BY id DESC");  
		return view('Route_Transaction.salesman_target_list',compact('result')); 
	}
	
	public function salesman_target_list_ajax(Request $request)
	{

	  ini_set('memory_limit',-1);
	   
	   if ($request->ajax())
		{
			
			$details = new LoginDetailsModels;
			$login_details=$details->login_details();
			
			$query = DB::table('tbl_salesman_target_header as riheader')
			   ->select('riheader.*');
				
			   if($login_details['role']==1)
				{
					$query->where('riheader.target_category', 1);
					$query->where('riheader.apply_on_distributor', $login_details['distributor_id']);

				}
				$get_data = $query->orderBy('id', 'DESC')->get();
		   
		$warehouse_stock=array();
		foreach($get_data as $key=>$get_filter)
		 {
			   $target_category='';
				
			   if($get_filter->target_category==1)
				{
				   $target_category='Distributor';
				}
			   else if($get_filter->target_category==2)
				{
				   $target_category='Regional Manager';
				}
			   else if($get_filter->target_category==3)
				{
				   $target_category='Territory Supervisor';
				} 
			   else if($get_filter->target_category==4)
				{
				   $target_category='Salesman';
				} 
			   else if($get_filter->target_category==5)
				{
				   $target_category='Merchandiser';
				}
				
			   $selection_criteria='';
			   
			   if($get_filter->selection_criteria==1)
				{
				   $selection_criteria='Monthly Target';
				}
			   else if($get_filter->selection_criteria==2)
				{
				   $selection_criteria='Category';
				} 
			   else if($get_filter->selection_criteria==3)
				{
				   $selection_criteria='Brand';
				} 
			   else if($get_filter->selection_criteria==4)
				{
				   $selection_criteria='Material';
				}
			 
			  $warehouse_stock[$key]['salesman_target_code'] = $get_filter->salesman_target_code;
			  $warehouse_stock[$key]['month']                = ucfirst($get_filter->month) .' - '.$get_filter->year;
			  $warehouse_stock[$key]['target_category']      = $target_category;
			  $warehouse_stock[$key]['selection_criteria']   = $selection_criteria;
			  $warehouse_stock[$key]['status']               = $get_filter->status;
			  $warehouse_stock[$key]['id']                   = $get_filter->id;

		}     
	  return Datatables::of($warehouse_stock)
		  ->addColumn('action', function ($warehouse_stock) {
			  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="salesman_target/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a><a class="dropdown-item" href="salesman_target_view/' .$warehouse_stock['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> </ul> </div>';
			  
			  return $edit_button;  
		  })
	  ->rawColumns(['action'])
	  ->make(true);
	  }
   }
	
	
   public function edit($id)
	{ 
          $details = new LoginDetailsModels;
		 $login_details=$details->login_details();
		 
		$salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$get_data = DB::table('tbl_salesman_target_header')
		->select('tbl_salesman_target_header.*' )
		->where('tbl_salesman_target_header.id', '=' , $id)
		->get()->first();
		if (!is_object($get_data)) {
			return redirect(route('salesman_target_list'))->with('successMessage', "No Record Found");
			  } 
		$category =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active'); 
		$category_id=  SalesmanTargetCategoryDetailsModel::where('header_id',$id)->get()->all();
		
		$brand = BrandTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$brand_id = SalesmanTargetBrandDetailsModel ::where('header_id',$id)->get()->all(); 
		
		$material= MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$material_id = SalesmanTargetMaterailDetailsModel ::where('header_id',$id)->get()->all(); 
		
		$get_commission_details = SalesmanTargetCommissionDetailsModel :: where('header_id',$id)->get()->all(); 
		
		  //dd($material_id);  
		 
	    return view('Route_Transaction.salesman_target',compact('get_data','category_id','category','brand_id','brand','material_id','material','get_commission_details','login_details'));
    }
	   
   public function salesman_target_category($id,$applied_on)
    { 
		if($id==1)
		{
			$distributor =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_type', '=', 2);
		   ?>
			<option value=""> </option>  
			<?php
			foreach($distributor as $distributor)
			  { 
			 
				?>
				<option <?php if($distributor->id==$applied_on) echo "selected"  ?> value="<?php echo $distributor->id ?>"  ><?php echo $distributor->customer_code.' - '.$distributor->customer_name ?></option>	
				<?php		
			  } 
		}	
		else if($id==2)	
		{
			

		}
		else if($id==3)	
		{

		}
		else if($id==4)	
		{
			$salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active');
			
			?>
			<option  value="">     </option>
			<?php
			foreach($salesman as $distributor)
			  {
				?>
				<option <?php if($distributor->id==$applied_on) echo "selected"  ?> value="<?php echo $distributor->id ?>"  ><?php echo $distributor->salesman_code.' - '.$distributor->salesman_name ?></option>	
				<?php		
			  }

		}
		else	
		{
			$distributor =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_type', '=', 3);
			?>
			<option  value="">     </option>
			<?php
			foreach($distributor as $distributor)
			  {
				?>
				<option <?php if($distributor->id==$applied_on) echo "selected" ?> value="<?php echo $distributor->id ?>"  ><?php echo $distributor->customer_code.' - '.$distributor->customer_name ?></option>	
				<?php		
			  } 
		}
		
		
	    //return response()->json($get_data);

    }
		 
 }
