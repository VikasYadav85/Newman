<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\WarehouseModel;
use App\Models\TypeModel;
use App\Models\MaterialMasterModel;
use App\Models\RouteWarehouseModel;
use App\Models\MaterialCategoryModel;
use App\Models\LoginDetailsModels;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use Session;
use Carbon\Carbon;

class WarehoueStockController extends Controller
 {
   public function warehouse_stock_view()  
    {

		$role=login_role_info();
        
		if($role->is_route_access==1)  
		{	
	      $get_data=WarehouseModel::WhereIn('warehouse_type',[0,1,4])->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
		  $material_type = TypeModel::get()->all();
		}
		else{
			 $get_data=WarehouseModel::WhereIn('warehouse_type',[0,1,4])->where('status','=','active')->orderbyDesc('id')->get();
			 $material_type = TypeModel::where('status','=','active')->orderbyDesc('id')->get();  
			}

			foreach($material_type as $key=> $types_id){ 
				$all_type[$key] = $types_id->id;  
			}
	  		$materialTypeId=implode(",",$all_type);
			
		$material_category = MaterialCategoryModel::get();   
		$material = MaterialMasterModel::get();
		return view('Stock_Management.warehouse_stock_view',compact('get_data','material_type','material_category','material','materialTypeId'));

    }
	public function warehouse_stock_list_ajax(Request $request)
    {
		$warehouse = explode(',',$request->get('warehouse'));
		$material_type = explode(',',$request->get('material_type'));
		$material_category = explode(',',$request->get('material_category'));
		$material = explode(',',$request->get('material'));
        /* dd($material,$material_type,$material_category); */

		if ($request->ajax()) { 

				$get_data_temp_stock = DB::table('tbl_temprary_delivery_stock')
				->leftJoin('tbl_warehouse', 'tbl_temprary_delivery_stock.warehouse_id', '=', 'tbl_warehouse.id')
				->leftJoin('tbl_material_master', 'tbl_temprary_delivery_stock.item_id', '=', 'tbl_material_master.id')
				->leftJoin('tbl_type', 'tbl_material_master.material_types_id', '=', 'tbl_type.id') 
				->leftJoin('tbl_material_category', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category.id')
			  	 ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
				->select(DB::raw('sum(tbl_temprary_delivery_stock.base_qty) as total_qty'),DB::raw('sum(tbl_temprary_delivery_stock.temp_qty) as return_stock'), DB::raw('sum(tbl_temprary_delivery_stock.base_qty) as temp_total_qty'), 'tbl_temprary_delivery_stock.id','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_type.type_code','tbl_type.type','tbl_material_category.category_code','tbl_material_category.category_code','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_unit_of_measurement.uom_name')
				->groupBy('tbl_temprary_delivery_stock.warehouse_id','tbl_material_master.material_types_id','tbl_temprary_delivery_stock.item_id',
				'tbl_material_master.uom_id')
				 ->orderBy('tbl_material_master.material_name','ASC');
   
				  if($warehouse != ''){
					  $get_data_temp_stock->whereIn('tbl_temprary_delivery_stock.warehouse_id',$warehouse);
				  }else{
					  $get_data_temp_stock->where('tbl_temprary_delivery_stock.warehouse_id' ,0);
				  }
				 
				   if($material != ''){
					   $get_data_temp_stock->whereIn('tbl_temprary_delivery_stock.item_id',$material);
				    }else{
						$get_data_temp_stock->where('tbl_temprary_delivery_stock.item_id' ,0);
					}
					 
					$get_data_w_stock = DB::table('tbl_warehouse_stock')
					->leftJoin('tbl_warehouse', 'tbl_warehouse_stock.warehouse_id', '=', 'tbl_warehouse.id')
					->leftJoin('tbl_type', 'tbl_warehouse_stock.material_type', '=', 'tbl_type.id')
					->leftJoin('tbl_material_category', 'tbl_warehouse_stock.material_category_id', '=', 'tbl_material_category.id')
					->leftJoin('tbl_material_master', 'tbl_warehouse_stock.material_id', '=', 'tbl_material_master.id')
					->leftJoin('tbl_unit_of_measurement', 'tbl_warehouse_stock.uom_id', '=', 'tbl_unit_of_measurement.id')
					->select(DB::raw('sum(tbl_warehouse_stock.qty) as total_qty'),DB::raw('sum(tbl_warehouse_stock.return_stock) as return_stock'), DB::raw('sum(tbl_warehouse_stock.w_stock) as temp_total_qty'),'tbl_warehouse_stock.id','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_type.type_code','tbl_type.type','tbl_material_category.category_code','tbl_material_category.category_code','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_warehouse_stock.warehouse_id','tbl_warehouse_stock.material_id','tbl_unit_of_measurement.uom_name')
					->groupBy('tbl_warehouse_stock.warehouse_id','tbl_warehouse_stock.material_type',
					'tbl_warehouse_stock.material_category_id','tbl_warehouse_stock.material_id',
					'tbl_warehouse_stock.uom_id')
					 ->orderBy('tbl_material_master.material_name','ASC')
					/*  ->union($get_data_temp_stock) */;  
	   
					  if($warehouse != ''){
						  $get_data_w_stock->whereIn('tbl_warehouse_stock.warehouse_id',$warehouse);
					  }else{
						  $get_data_w_stock->where('tbl_warehouse_stock.warehouse_id' ,0);
					  }
/* 					  if($material_type != ''){
	   
						$get_data_w_stock->whereIn('tbl_warehouse_stock.material_type' ,$material_type);
	   
					   }else{
						   $get_data_w_stock->where('tbl_warehouse_stock.material_type' ,0);
					   } */
   
/* 					   if($material_category != ''){
						   $get_data_w_stock->whereIn('tbl_warehouse_stock.material_category_id' ,$material_category);
					   } */
					   if($material != ''){
						   $get_data_w_stock->whereIn('tbl_warehouse_stock.material_id',$material);
					   }
					   
					
			   $get_data=$get_data_w_stock->get()->all();
			   //dd($get_data);
			   $get_filtered_data = $get_data;
			  // dd( $get_filtered_data);
			   $warehouse_stock=array();
			    $get_data_temp = 0;
				$total_qtys = 0;
			 	foreach($get_filtered_data as $key=>$get_filter){
				$get_data_temp_stocks = DB::table('tbl_temprary_delivery_stock')
				->leftJoin('tbl_warehouse', 'tbl_temprary_delivery_stock.warehouse_id', '=', 'tbl_warehouse.id')
				->leftJoin('tbl_material_master', 'tbl_temprary_delivery_stock.item_id', '=', 'tbl_material_master.id')
			 	->select(DB::raw('sum(tbl_temprary_delivery_stock.base_qty) as tem_total_qty') ,DB::raw('sum(tbl_temprary_delivery_stock.base_qty) as temp_total_qty'))
				->groupBy('tbl_temprary_delivery_stock.warehouse_id','tbl_temprary_delivery_stock.item_id')
				->where('tbl_temprary_delivery_stock.item_id' ,'=', $get_filter->material_id)
				->where('tbl_temprary_delivery_stock.warehouse_id' ,'=', $get_filter->warehouse_id)
				 ->get()->first();
					$get_data_temp = (isset ($get_data_temp_stocks->temp_total_qty) ? $get_data_temp_stocks->temp_total_qty : '0');
					$total_qtys = $get_filter->total_qty +  $get_data_temp ;
                 $warehouse_stock[$key]['material_code']=$get_filter->material_code;
                 $warehouse_stock[$key]['material_name']=$get_filter->material_name;
                 $warehouse_stock[$key]['unit_notation']=$get_filter->unit_notation;
				 $warehouse_stock[$key]['temp_stock_total_qty']    =number_format($total_qtys) ;
				 $warehouse_stock[$key]['total_qty']    =number_format($get_filter->total_qty) ;
				 $warehouse_stock[$key]['tem_total_qty']    = number_format($get_data_temp); 
                 $warehouse_stock[$key]['return_stock'] =number_format($get_filter->return_stock);
				}
				// dd( $warehouse_stock);
			  return Datatables::of($warehouse_stock)
			  ->addColumn('action', function ($warehouse_stock) {
				  $edit_button = '<a href="" class="btn btn-sm btn-outline-info waves-effect waves-light" data-toggle="tooltip" data-placement="top" title="Edit"><i class="bx bx-pencil font-size-16 align-middle"></i></a>';
				  

				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	
		
    }
	   
   public function stock_view_get_mat_cat($id)
    {
		$data = explode(',',$id);
	  $material_cat =MaterialCategoryModel::where('status', '=', 'active')->whereIn('material_type_id',$data)->orderbyDesc('id')->get();
			

		if(count($material_cat)>0){
			foreach($material_cat as $cust){
				
				$all_material_cat[] = $cust->id;
			}
			$material_catId=implode(",",$all_material_cat);
			}else{
	
				$material_catId = 0;
			} 
		?> 
	 	<?php if(count($material_cat) > 1){ ?> 
			<option  value="0" data-value="<?php echo $material_catId ?>">Select All</option> 
		<?php }  


	  foreach($material_cat as $material_cat)
		{
			?>
			<option value="<?php echo $material_cat->id ?>"  ><?php echo $material_cat->category_code.' - '.$material_cat->category_name ?></option>	
			<?php		
		}
	
		//return response()->json($get_data);
		
	}
		 
   public function stock_view_get_material($id)
    {

		$data = explode(',',$id);
		//dd($data);
	  $material_cat =MaterialMasterModel::where('status', '=', 'active')->whereIn('material_category_id',$data)->orderbyDesc('id')->get();
			


	  if(count($material_cat)>0){
		foreach($material_cat as $cust){
			
			$all_material_cat[] = $cust->id;
		}
		$material_catId=implode(",",$all_material_cat);
		}else{

			$material_catId = 0;
		} 
		?> 
		<?php if(count($material_cat) > 1){ ?> 
			<option  value="0" data-value="<?php echo $material_catId ?>">Select All</option> 
		<?php }  


	  foreach($material_cat as $material)
		{
			?>
			<option value="<?php echo $material->id ?>"  ><?php echo $material->material_code.' - '.$material->material_name ?></option>	
			<?php		
		}
				
	  //return response()->json($get_data);
		
    }
 
   public function get_warehouse_stock_warehouse_details($warehouse_id,$material_type,$material_cat,$material)
    {
		     echo $warehouse_id.' ,'.$material_type.' , '. $material_cat.' , '.$material;
		 exit;   
		if($material!='s')
		  {
	        $warehouse_stock =DB::table('tbl_warehouse_stock')
		 
			->leftJoin('tbl_warehouse', 'tbl_warehouse_stock.warehouse_id', '=', 'tbl_warehouse.id')
			->leftJoin('tbl_type', 'tbl_warehouse_stock.material_type', '=', 'tbl_type.id')
			->leftJoin('tbl_material_category', 'tbl_warehouse_stock.material_category_id', '=', 'tbl_material_category.id')
			
			->leftJoin('tbl_material_master', 'tbl_warehouse_stock.material_id', '=', 'tbl_material_master.id')
			 
			->leftJoin('tbl_unit_of_measurement', 'tbl_warehouse_stock.uom_id', '=', 'tbl_unit_of_measurement.id')
				 
			->select(DB::raw('sum(tbl_warehouse_stock.qty) as total_qty'),DB::raw('sum(tbl_warehouse_stock.return_stock) as return_stock'),'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_type.type_code','tbl_type.type','tbl_material_category.category_code','tbl_material_category.category_code','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.uom_code','tbl_unit_of_measurement.uom_name')
			 
			->groupBy('tbl_warehouse_stock.warehouse_id','tbl_warehouse_stock.material_type','tbl_warehouse_stock.material_category_id','tbl_warehouse_stock.material_id','tbl_warehouse_stock.uom_id')
			
			->where('tbl_warehouse_stock.warehouse_id','=',$warehouse_id)
			->where('tbl_warehouse_stock.material_type','=',$material_type)
			->where('tbl_warehouse_stock.material_category_id','=',$material_cat)
			->where('tbl_warehouse_stock.material_id','=',$material)
			->get()->all();	
			
			
			$count=count($warehouse_stock);	
			if($count>0)
			  {	
			
				 foreach($warehouse_stock as $warehouse_stock)
				   {
				      ?>
					  <tr>
						<td class="font-weight-bold text-justify text-left"> <?php echo ucfirst($warehouse_stock->material_code); ?> </td>
						<td class="font-weight-bold text-justify text-left"> <?php echo ucfirst($warehouse_stock->material_name); ?> </td>  
						<td class="font-weight-bold text-justify text-left"> <?php echo ucfirst($warehouse_stock->uom_code); ?> </td>
						<td class="font-weight-bold text-justify text-right"> <?php echo $warehouse_stock->total_qty; ?> </td>
						<td class="font-weight-bold text-justify text-right"> <?php echo $warehouse_stock->return_stock; ?> </td>
						
					  </tr>
				    <?php	
				   }
			  }
			else
			  {
				?>
				  <tr><td colspan="5" class="font-weight-bold text-justify text-left text-danger text-center"> No Record Found </td> </tr>
				<?php
			  }
				  
		  }
		else
		  {
				 
		   if($material_cat!='s')
			 {
			    $warehouse_stock =DB::table('tbl_warehouse_stock')
		 
				->leftJoin('tbl_warehouse', 'tbl_warehouse_stock.warehouse_id', '=', 'tbl_warehouse.id')
		        ->leftJoin('tbl_type', 'tbl_warehouse_stock.material_type', '=', 'tbl_type.id')
				->leftJoin('tbl_material_category', 'tbl_warehouse_stock.material_category_id', '=', 'tbl_material_category.id')
				
				 ->leftJoin('tbl_material_master', 'tbl_warehouse_stock.material_id', '=', 'tbl_material_master.id')
				 
				 ->leftJoin('tbl_unit_of_measurement', 'tbl_warehouse_stock.uom_id', '=', 'tbl_unit_of_measurement.id')
				 
				 ->select(DB::raw('sum(tbl_warehouse_stock.qty) as total_qty'),DB::raw('sum(tbl_warehouse_stock.return_stock) as return_stock'),'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_type.type_code','tbl_type.type','tbl_material_category.category_code','tbl_material_category.category_code','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.uom_code','tbl_unit_of_measurement.uom_name')
				 
				 ->groupBy('tbl_warehouse_stock.warehouse_id','tbl_warehouse_stock.material_type','tbl_warehouse_stock.material_category_id','tbl_warehouse_stock.material_id','tbl_warehouse_stock.uom_id')
				
				 ->where('tbl_warehouse_stock.warehouse_id','=',$warehouse_id)
				 ->where('tbl_warehouse_stock.material_type','=',$material_type)
				 ->where('tbl_warehouse_stock.material_category_id','=',$material_cat)
				
				 ->get()->all();	
				 $count=count($warehouse_stock);	
				 if($count>0)
				   {
				     foreach($warehouse_stock as $warehouse_stock)
				       {
				         ?>
					       <tr>
								<td class="font-weight-bold text-justify text-left"> <?php echo ucfirst($warehouse_stock->material_code); ?> </td>
								<td class="font-weight-bold text-justify text-left"> <?php echo ucfirst($warehouse_stock->material_name); ?> </td>  

								<td class="font-weight-bold text-justify text-left"><?php echo ucfirst($warehouse_stock->uom_code); ?> </td>
								<td class="font-weight-bold text-justify text-right"><?php echo $warehouse_stock->total_qty; ?> </td>
								<td class="font-weight-bold text-justify text-right"><?php echo $warehouse_stock->return_stock; ?> </td>
								
					       </tr>
				         <?php	
		               }
				    }
				  else
				    {
					  ?>
					    <tr><td colspan="5" class="font-weight-bold text-justify text-left text-danger text-center"> No Record Found </td> </tr>
					  <?php
				    }
					 
			 }
		   else
			 {
			    $warehouse_stock =DB::table('tbl_warehouse_stock')
		 
				->leftJoin('tbl_warehouse', 'tbl_warehouse_stock.warehouse_id', '=', 'tbl_warehouse.id')
		        ->leftJoin('tbl_type', 'tbl_warehouse_stock.material_type', '=', 'tbl_type.id')
				->leftJoin('tbl_material_category', 'tbl_warehouse_stock.material_category_id', '=', 'tbl_material_category.id')
				
				 ->leftJoin('tbl_material_master', 'tbl_warehouse_stock.material_id', '=', 'tbl_material_master.id')
				 
				 ->leftJoin('tbl_unit_of_measurement', 'tbl_warehouse_stock.uom_id', '=', 'tbl_unit_of_measurement.id')
				 
				->select(DB::raw('sum(tbl_warehouse_stock.qty) as total_qty'),
				  DB::raw('sum(tbl_warehouse_stock.return_stock) as return_stock'),'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_type.type_code','tbl_type.type','tbl_material_category.category_code','tbl_material_category.category_code','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.uom_code','tbl_unit_of_measurement.uom_name')
				 
				->groupBy('tbl_warehouse_stock.warehouse_id','tbl_warehouse_stock.material_type','tbl_warehouse_stock.material_category_id','tbl_warehouse_stock.material_id','tbl_warehouse_stock.uom_id')
				
				->where('tbl_warehouse_stock.warehouse_id','=',$warehouse_id)
				->where('tbl_warehouse_stock.material_type','=',$material_type)
				->get()->all();	
				 $count=count($warehouse_stock);	
				if($count>0)
				  {
				    foreach($warehouse_stock as $warehouse_stock)
				      {
				         ?>
					    <tr>
								<td class="font-weight-bold text-justify text-left"> <?php echo ucfirst($warehouse_stock->material_code); ?> </td>
								<td class="font-weight-bold text-justify text-left"> <?php echo ucfirst($warehouse_stock->material_name); ?> </td>  
								<td class="font-weight-bold text-justify text-left"><?php echo ucfirst($warehouse_stock->uom_code); ?> </td>
								<td class="font-weight-bold text-justify text-right"><?php echo $warehouse_stock->total_qty; ?> </td>
								<td class="font-weight-bold text-justify text-right"><?php echo $warehouse_stock->return_stock; ?> </td>
								
					    </tr>
				        <?php	
				      }
				   }
				 else
				   {
					 ?>
					   <tr><td colspan="5" class="font-weight-bold text-justify text-left text-danger text-center"> No Record Found.. </td> </tr>
					 <?php
				   }
				  
					 
			 }
				
		  }
				
	 		 
		
    }
		 
    //getting route warehouse
   public function get_route_warehouse_details($warehouse_id)
    {
		 $route_warehouse =WarehouseModel::where('status', '=', 'active')->where('route_warehouse', '=',$warehouse_id)->orderbyDesc('id')->get();
		
		?>
		<div class="col-md-12">
		   <?php 
			foreach($route_warehouse as $key => $route_warehouse)
			  { 
			     ?>
			     <div id="accordion" class="accordion-wrapper mb-3">
				   <div class="card">
				     <div id="headingOne" class="card-header">
							     <button value="<?php echo $key; ?>" id="<?php echo $route_warehouse->id; ?>" type="button" data-toggle="collapse" data-target="#route_warehouse_details<?php echo $key; ?>" aria-expanded="true" aria-controls="collapseOne" class="route_warehouse12 text-left m-0 p-0 btn btn-link btn-block ">
                                 <h5 class="m-0 p-0"> <?php echo ucfirst($route_warehouse->warehouse_name).' - '.$route_warehouse->warehouse_code.'     (Route Warehouse)'; ?> </h5>
								 <span ><i id="icon<?php echo $key; ?>" class="fa fa-plus float-right" aria-hidden="true"></i></span>
                                 </button>
                      </div>
                      <div data-parent="#accordion" id="route_warehouse_details<?php echo $key; ?>"  aria-labelledby="headingOne" class=  "collapse">
                         <div class="card-body">
								   		   
                         </div>
                      </div>
                   </div>
			     </div>
			  <?php
			   }
			  ?>
		 </div>
		 <?php 		
		
    }
		 
   public function get_outlet_warehouse_details($warehouse_id)
    {
      $outlet_warehouse =WarehouseModel::where('status', '=', 'active')->where('outlet_warehouse', '=',$warehouse_id)->orderbyDesc('id')->get();
			
	  ?>
	  <div class="col-md-12">
	   <?php 
	  foreach($outlet_warehouse as $key => $outlet_warehouse)
		{ 
		 ?>
		  <div id="accordion" class="accordion-wrapper mb-3">
			<div class="card">
			   <div id="headingOne" class="card-header">
				  
				 <button value="<?php echo $key; ?>" id="<?php echo $outlet_warehouse->id; ?>" type="button" data-toggle="collapse" data-target="#outlet_warehouse_details<?php echo $key; ?>" aria-expanded="true" aria-controls="collapseOne" class="outlet_warehouse12 text-left m-0 p-0 btn btn-link btn-block ">
				 <h5 class="m-0 p-0"> <?php echo ucfirst($outlet_warehouse->warehouse_name).' - '.$outlet_warehouse->warehouse_code.'     (Outlet Warehouse)'; ?> </h5>  
				   
				 <span ><i id="icon<?php echo $key; ?>" class="fa fa-plus float-right" aria-hidden="true"></i></span>
				 </button> 
			   </div>
			   <div data-parent="#accordion" id="outlet_warehouse_details<?php echo $key; ?>"  aria-labelledby="headingOne" class="collapse">
			     <div class="card-body">
						   
			     </div>
			  </div>
		    </div>
	      </div>
	       <?php
	     }
	     ?>
        </div>
        <?php 		

    }
		
   public function get_route_warehouse_stock_data($warehouse_id,$routwarehouse)
    {
	    $route_warehouse_stock =DB::table('tbl_route_warehouse_stock')
 
		 ->leftJoin('tbl_warehouse', 'tbl_route_warehouse_stock.warehouse_id', '=', 'tbl_warehouse.id')
		
		 ->leftJoin('tbl_material_master', 'tbl_route_warehouse_stock.item_id', '=', 'tbl_material_master.id')
		 
		 ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
		 
		 ->select(DB::raw('sum(tbl_route_warehouse_stock.qty) as total_qty'),DB::raw('sum(tbl_route_warehouse_stock.bad_qty) as bad_qty'),'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.uom_code','tbl_unit_of_measurement.uom_name','tbl_unit_of_measurement.unit_notation')
		 
		 ->groupBy('tbl_route_warehouse_stock.warehouse_id','tbl_route_warehouse_stock.item_id','tbl_route_warehouse_stock.uom_id')
		
		 ->where('tbl_route_warehouse_stock.warehouse_id','=',$warehouse_id)
		 ->where('tbl_route_warehouse_stock.route_warehouse_id','=',$routwarehouse)
		 ->get()->all();	
		 /* dd($route_warehouse_stock); */
	
	    $count=count($route_warehouse_stock);
			
		
		?>
		 <table style="width: 100%;" id="example" class="table table-hover table-striped table-bordered"> 
		
            <thead>
		      <tr>
				<th class="text-justify text-center">Parent Warehouse</th>
				<th class="text-justify text-center">Material</th>
				<th class="text-justify text-center">Uom </th>
				<th class="text-justify text-center">Qty</th>
				<th class="text-justify text-center">Bad Qty</th>

             </tr>
            </thead>
           <?php
		   if($count>0)
		     {	
               ?>		   
			   <tbody>
			   <?php
			   foreach($route_warehouse_stock as $key=>  $route_warehouse_stock)
				 {
					?>
					  
					<tr>
			           <td class="font-weight-bold  text-dark text-justify text-center"><?php echo $route_warehouse_stock->warehouse_code; ?></td>
			           <td class="font-weight-bold  text-dark text-justify text-center"><?php echo $route_warehouse_stock->material_code.' - '.ucfirst($route_warehouse_stock->material_name);; ?></td>
			           <td class="font-weight-bold  text-dark text-justify text-center"><?php echo $route_warehouse_stock->unit_notation; ?></td>
			           <td class="font-weight-bold  text-dark text-justify text-right"><?php echo $route_warehouse_stock->total_qty; ?></td>
			           <td class="font-weight-bold  text-dark text-justify text-right"><?php echo $route_warehouse_stock->bad_qty; ?></td>
			        </tr>
				   <?php
					
				 }
				  ?>
			   </tbody>
			   <?php
		      } 
		    else
			  {
				  ?>
				  <tbody>
					 <tr><td colspan="5" class="font-weight-bold  text-dark text-justify text-center">No Record Found</td></tr>
				  </tbody>
				  <?php
			   }
  		
			   ?>
			
		</table>
		<?php	
		    
    }
		
   public function get_outlet_warehouse_stock_data($warehouse_id,$routwarehouse)
    {
	    $outlet_warehouse_stock =DB::table('tbl_outlet_stock_warehouse')
 
		 ->leftJoin('tbl_warehouse', 'tbl_outlet_stock_warehouse.warehouse_id', '=', 'tbl_warehouse.id')
		
		 ->leftJoin('tbl_material_master', 'tbl_outlet_stock_warehouse.material_id', '=', 'tbl_material_master.id')
		 
		 ->leftJoin('tbl_unit_of_measurement', 'tbl_outlet_stock_warehouse.uom', '=', 'tbl_unit_of_measurement.id')
		 
		 ->select(DB::raw('sum(tbl_outlet_stock_warehouse.qty) as total_qty'),DB::raw('sum(tbl_outlet_stock_warehouse.bad_qty) as bad_qty'),'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.uom_code','tbl_unit_of_measurement.uom_name')
		 
		 ->groupBy('tbl_outlet_stock_warehouse.warehouse_id','tbl_outlet_stock_warehouse.material_id','tbl_outlet_stock_warehouse.uom')
		
		 ->where('tbl_outlet_stock_warehouse.warehouse_id','=',$warehouse_id)
		 ->where('tbl_outlet_stock_warehouse.outlet_warehouse_id','=',$routwarehouse)
		 ->get()->all();	
		
		 $count=count($outlet_warehouse_stock);
			
		 ?>
		 <table style="width: 100%;" id="example" class="table table-hover table-striped table-bordered"> 
		
         <thead>
	     <tr>
            <th class="text-justify text-center">Parent Warehouse</th>
			<th class="text-justify text-center">Material</th>
            <th class="text-justify text-center">Uom </th>
            <th class="text-justify text-center">Qty</th>
            <th class="text-justify text-center">Bad Qty</th>
 
         </tr>
         </thead>
         <?php
		   if($count>0)
			 {	
				?>		   
				<tbody>
				<?php
				foreach($outlet_warehouse_stock as $key=>  $outlet_warehouse_stock)
				  {
					 ?>
					  
					 <tr>
			            <td class="font-weight-bold  text-dark text-justify text-center"><?php echo $outlet_warehouse_stock->warehouse_code; ?></td>
			            <td class="font-weight-bold  text-dark text-justify text-center"><?php echo $outlet_warehouse_stock->material_code.' - '.ucfirst($outlet_warehouse_stock->material_name);; ?></td>
			            <td class="font-weight-bold  text-dark text-justify text-center">PCS</td>
			            <td class="font-weight-bold  text-dark text-justify text-right"><?php echo $outlet_warehouse_stock->total_qty; ?></td>
			            <td class="font-weight-bold  text-dark text-justify text-right"><?php echo $outlet_warehouse_stock->bad_qty; ?></td>
			         </tr>
				      <?php
					
				  }
				  ?>
			  </tbody>
			  <?php
		   }
		 else{
			   ?>
			   <tbody>
			     <tr><td colspan="5" class="font-weight-bold  text-dark text-justify text-center">No Record Found</td></tr>
			   </tbody>
			   <?php
			 }
  		
			 ?>
			
			</table>
		    <?php	
		    
    }
		
   public function get_distibutor_warehouse_stock_view($id)
    {
	    $get_data1 =  DB::table('tbl_warehouse')
			  ->leftJoin('tbl_customer', 'tbl_warehouse.distributor', '=', 'tbl_customer.id')
			  ->select('tbl_customer.customer_code','tbl_customer.customer_name')
			  ->where('tbl_warehouse.id', '=', $id)
			  ->get()->all();
	
	    echo $get_data1[0]->customer_code.' - '.$get_data1[0]->customer_name;
		
	 }
 

	 public function stock_upload_ifris_details($warehouse,$material_type)
	 {  
		// dd($warehouse,$material_type);
		 $current = Carbon::now()->format('Y-m-d');  
		    
			 $warehouse_stock =DB::table('tbl_warehouse_stock')
		  
			 ->leftJoin('tbl_warehouse', 'tbl_warehouse_stock.warehouse_id', '=', 'tbl_warehouse.id')
			 ->leftJoin('tbl_type', 'tbl_warehouse_stock.material_type', '=', 'tbl_type.id')
			 ->leftJoin('tbl_material_category', 'tbl_warehouse_stock.material_category_id', '=', 'tbl_material_category.id')
			 
			 ->leftJoin('tbl_material_master', 'tbl_warehouse_stock.material_id', '=', 'tbl_material_master.id')
			  
			 ->leftJoin('tbl_unit_of_measurement', 'tbl_warehouse_stock.uom_id', '=', 'tbl_unit_of_measurement.id')
				  
			 ->select(DB::raw('sum(tbl_warehouse_stock.qty) as total_qty'),DB::raw('sum(tbl_warehouse_stock.return_stock) as return_stock'),'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_type.type_code','tbl_type.type','tbl_material_category.category_code','tbl_material_category.category_code','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.uom_code','tbl_unit_of_measurement.uom_name','tbl_material_master.unit_price','tbl_warehouse_stock.uom_id')
			  
			 ->groupBy('tbl_warehouse_stock.warehouse_id','tbl_warehouse_stock.material_type','tbl_warehouse_stock.material_category_id','tbl_warehouse_stock.material_id','tbl_warehouse_stock.uom_id')
			 
			 ->where('tbl_warehouse_stock.warehouse_id','=',$warehouse)  
			 ->where('tbl_warehouse_stock.material_type','=',$material_type) 
			 ->get();	
			 // dd($warehouse_stock);
			 foreach($warehouse_stock as $key=> $value){ 
				$uom_ura = 0; 
                if($value->uom_id=='1')
				 {
                    $uom_ura = 'CT' ;
                 }
                if($value->uom_id=='2')
				 {
                    $uom_ura = 'DZN' ;
                 }
                if($value->uom_id=='3')
				 {
                    $uom_ura = "PP" ; 
                 }
				  $itemdetails[] = array( "commodityGoodsId" => "","goodsCode" => "$value->material_code","measureUnit" => "$uom_ura","quantity" => "$value->total_qty","unitPrice" => "$value->unit_price","remarks" => "remark","fuelTankId" => "","lossQuantity" => "10","originalQuantity" => "110");
				  }  
				   //dd($itemdetails);
				  $count = count($itemdetails);  
				 
		  $goodsUpload = array("goodsStockIn" => array("operationType" => "101","supplierTin" => "","supplierName" => "stock in warehouse","adjustType" => "","remarks" => "demo","stockInDate" => "$current","stockInType" => "102","productionBatchNo" => "","productionDate" => "","branchId" => "","invoiceNo" => "","isCheckBatchNo" => "0","rollBackIfError" => "0","goodsTypeCode" => "101"),"goodsStockInItem" => $itemdetails ); 
		    //  dd($goodsUpload);
			 
		 $result = $this->make_post("T131", $goodsUpload);		 
		//dd($result);
		 $resp = json_decode($result); 
		// dd($result);  
		 if($result=='Partial failure!'){ 
			 echo '';
			}  else
			{
			   $error_store=array
			  (
			   'enterface_code'     => 'T131',
			   'error_massege'      => $result,
			   'tin_no'             => '1015520022',
			  );
				 DB::table('tbl_efris_log_dashboard')->insert($error_store);  
				echo $result; 
			//	return redirect(route('warehouse_stock_view'))->with('successMessage','Ifris Stock added successfully');
			}  

	 
	 }
 
	 public function make_post($interfaceCode, $content)
	 {  
		  $deviceNo = "1015520022_01";
		  $data =  $this->fetchData();
		  $aesKey =  $this->getAESKey();
 
		  $json_content = json_encode($content); //request to get
		  // dd( $json_content);
		  $isAESEncrypted = openssl_encrypt($json_content, "aes-128-ecb", $aesKey);
 
		  if ($isAESEncrypted) {
			 $data['globalInfo']['interfaceCode'] = $interfaceCode;
			 $data['globalInfo']['deviceNo'] = $deviceNo;
			 $data['data']['content'] = $isAESEncrypted;
			 $data['data']['dataDescription']['codeType'] = "1";
			 $data['data']['dataDescription']['encryptCode'] = "2";
 
			 $privKey = $this->getPrivKey();
			 $isSigned = openssl_sign($isAESEncrypted, $signature, $privKey, OPENSSL_ALGO_SHA1);
			 if ($isSigned) {
				 $b4signature = base64_encode($signature);
				 // var_dump($b64signature); // var_dump
				 $data['data']['signature'] = $b4signature;
			 }
		 }
 
		 $jsonresp = $this->postReq($data);
		 $resp = json_decode($jsonresp);
		// dd($resp);
		 $return_status = $resp->{'returnStateInfo'};
		 $data = $resp->{'data'};
		 $b64enc_content = $data->{'content'};
		 if ($return_status->{'returnCode'} == '00' & $b64enc_content != "") {
			 // decrypt content
			 $content = openssl_decrypt($b64enc_content, "aes-128-ecb", $aesKey);
			 //Log::emergency($content);
			 return $content;
		 }
		 $content = openssl_decrypt($b64enc_content, "aes-128-ecb", $aesKey);
   
		 return $return_status->{'returnMessage'};
	
	 }
  
	 private function fetchData()
	 {
		 date_default_timezone_set("Africa/Nairobi");
 
		 return array("data" => array("content" => "", "signature" => "", "dataDescription" => array("codeType" => "0", "encryptCode" => "1", "zipCode" => "0")), "globalInfo" => array("appId" => "AP04", "version" => "1.1.20191201", "dataExchangeId" => "9230489223014123", "interfaceCode" => "T101", "requestTime" => date("Y-m-d H:i:s"), "requestCode" => "TP", "responseCode" => "TA", "userName" => "admin", "deviceMAC" => "FFFFFFFFFFFF", "deviceNo" => "", "tin" => "1015520022", "brn" => "", "taxpayerID" => "1", "longitude" => "116.397128", "latitude" => "39.916527", "extendField" => array("responseDateFormat" => "dd/MM/yyyy", "responseTimeFormat" => "dd/MM/yyyy HH:mm:ss")), "returnStateInfo" => array("returnCode" => "", "returnMessage" => ""));
 
	 }
 
	 private function getAESKey()
	 {
		 // GET AES KEY
		 $data = $this->fetchData();
		 $deviceNo = "1015520022_01";
		 $tin = "1015520022";
		 $brn = "";
		 $dataExchangeId = $this->guidv4();
 
		 $data['globalInfo']['interfaceCode'] = "T104";
		 $data['globalInfo']['dataExchangeId'] = $dataExchangeId;
		 $data['globalInfo']['deviceNo'] = $deviceNo;
		 $data['globalInfo']['tin'] = $tin;
		 $data['globalInfo']['brn'] = $brn;
		 
		 $resp = $this->postReq($data);
		 $jsonresp = json_decode($resp);
 
		 $b64content = $jsonresp->{'data'}->{'content'};
		 $content = json_decode(base64_decode($b64content, true));
		 
		 $b64passowrdDes = $content->{'passowrdDes'};
		 $passowrdDes = base64_decode($b64passowrdDes);
		 
		 // read private key
		 $privKey = $this->getPrivKey();
		 
		 $isDecrypted = openssl_private_decrypt($passowrdDes, $aesKey, $privKey, OPENSSL_PKCS1_PADDING);
 
		  return  base64_decode($aesKey);
		 
	 }
 
	 private function guidv4($data = null)
	 {
		 // Generate 16 bytes (128 bits) of random data or use the data passed into the function.
		 $data = $data ?? random_bytes(16);
		 assert(strlen($data) == 16);
 
		 // Set version to 0100
		 $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
		 // Set bits 6-7 to 10
		 $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
 
		 // Output the 36 character UUID.
		 return vsprintf('%s%s-%s-%s-%s-%s%s', str_split(bin2hex($data), 4));
	 }
 
	 private function postReq($data)
	 {
		 
		 $url = 'https://efristest.ura.go.ug/efrisws/ws/taapp/getInformation';
			 
		 $curl = curl_init($url);
		 
		 curl_setopt_array($curl, array(CURLOPT_URL => $url, CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => '', CURLOPT_MAXREDIRS => 10, CURLOPT_TIMEOUT => 0, CURLOPT_SSL_VERIFYHOST => 0, CURLOPT_SSL_VERIFYPEER => 0, CURLOPT_FOLLOWLOCATION => true, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, CURLOPT_CUSTOMREQUEST => 'POST', CURLOPT_POSTFIELDS => json_encode($data), CURLOPT_HTTPHEADER => array('Content-Type: application/json'),));
 
		 $rst = curl_exec($curl);
		 curl_close($curl);
 
		 return $rst;
	 }
 
	 private function fetchUrl()
	 {
		 return "https://efristest.ura.go.ug/efrisws/ws/taapp/getInformation";
	 }
 
	 private function getPrivKey()
	 { 
		 // read private key
		 $pkpath= url('')."/../public/ppk_key/ssevdprivkey.p12";
		// dd($pkpath);
		 $cert_store = file_get_contents($pkpath);
		 $isRead = openssl_pkcs12_read($cert_store, $cert_info, "1234");
		 return $cert_info['pkey'];
	 }
	  
 
		 
 }
