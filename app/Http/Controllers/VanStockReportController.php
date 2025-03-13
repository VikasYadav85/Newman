<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\CustomerModel;
use App\Models\BrandTypeModel;
use App\Models\RouteModel; 
use App\Models\MaterialMasterModel; 
use App\Models\MaterialCategoryModel; 
use App\Models\WarehouseModel; 
use App\Exports\VanStockReportExport;
 
class VanStockReportController extends Controller 
  {
    public function list(Request $request) 
	 {  
		$role=login_role_info();
       
		if($role->is_route_access==1)
		{
			$distributor =CustomerModel::where('customer_type', 2)->where('status', '=', 'active')->whereIn('id',explode(",",$role->distributor_id))->get();
		}
		else{
			$distributor =CustomerModel::all()->sortByDesc('id')->where('customer_type', 2)->where('status', '=', 'active');
		}
		

		if($role->is_route_access==1)
			{	
			   $warehouse=WarehouseModel::WhereIn('warehouse_type',[0,4])->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
			}
		   else
			{
			   $warehouse=WarehouseModel::WhereIn('warehouse_type',[0,4])->where('status','=','active')->orderbyDesc('id')->get();
				
			}  
 
		if(count($distributor)>0){
			foreach($distributor as $custer){
			  
			   $all_distributor[] = $custer->id;
			}
			$distributorId=implode(",",$all_distributor);
			}else{
  
				$distributorId = 0;
			}
  
		return view('Report.van_stock_list',compact('distributor','distributorId','warehouse'));  
	} 
  
 	//Getting Route
	public function get_route($all_distributor)
	{ 
		$data = explode(',',$all_distributor);
	      $route =RouteModel::all()->sortByDesc('id')->whereIn('warehouse_id',$data)->where('status', '=', 'active');
	 
	     // storing id in data-value attribute 
		   if(count($route)>0){
		  	foreach($route as $cust){
				
		 		$all_route[] = $cust->id;
		  	}
		  	$routeId=implode(",",$all_route);
		  	}else{
	
		  		$routeId = 0;
		  	}
		  
		 //end
	   	 
		  ?>
		  <?php if(count($route) > 1){ ?>
		  	<option  value="0" data-value="<?php echo $routeId ?>">Select All</option>
		  <?php } 
		  foreach($route as $routes)
		   {
		  	?>
		  	<option value="<?php echo $routes->id ?>"  ><?php echo $routes->route_code.' - '.$routes->route_name  ?></option>	
		  	<?php		
		  }
		  
	}

	public function get_brand()
	{
	 
	    $brand =BrandTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
	  
	     // storing id in data-value attribute 
		if(count($brand)>0){
		foreach($brand as $cust){
			
			$all_brand[] = $cust->id;
		}
		$brandId=implode(",",$all_brand);
		}else
		{
			$brandId = 0;
		}
		 //end
		?>
		<?php if(count($brand) > 1){ ?>
		<option  value="0" data-value="<?php echo $brandId ?>">Select All</option>
		<?php } 
		foreach($brand as $brands)
		{
		?>
		<option value="<?php echo $brands->id ?>"  ><?php echo $brands->brand_code.' - '.$brands->brand_name  ?></option>	
		<?php		
		}
		  
	}

    public function get_material_group()
	{
		$material_group =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');

		// storing id in data-value attribute 
		if(count($material_group)>0){
		foreach($material_group as $cust){
			
			$all_material_group[] = $cust->id;
		}
		$materialId=implode(",",$all_material_group);
		}else{

			$materialId = 0;
		}
		
		//end
		
		?>
		<?php if(count($material_group) > 1){ ?>
		<option  value="0" data-value="<?php echo $materialId ?>">Select All</option>
		<?php } 
		foreach($material_group as $materials)
		{
		?>
		<option value="<?php echo $materials->id ?>"  ><?php echo $materials->category_code.' - '.$materials->category_name  ?></option>	
		<?php		
		}
		  
	}


	public function get_material($all_brand,$all_material_group)
	{
		$data = explode(',',$all_brand );
	
		$get_data  = explode(',',$all_material_group);
		  
	    // if(isset($all_material_group)){
	      $material =MaterialMasterModel::all()->sortByDesc('id')->whereIn('material_category_id',$get_data)->whereIn('brand',$data)->where('status', '=', 'active');
		   
	    //   }
	    // else{
	  	//   $material =MaterialMasterModel::all()->sortByDesc('id')->whereIn('brand',$data)->where('status', '=', 'active');
	    //  }
	     
	     // storing id in data-value attribute 
		   if(count($material)>0){
		  	foreach($material as $cust){
				
		 		$all_material[] = $cust->id;
		  	}
		  	$materialId=implode(",",$all_material);
		  	}else{
	
		  		$materialId = 0;
		  	}
		  // dd($materialId);
		 //end
	   	 
		  ?>
		  <?php if(count($material) > 1){ ?>
		  	<option  value="0" data-value="<?php echo $materialId ?>">Select All</option>
		  <?php } 
		  foreach($material as $materials)
		   {
		  	?>
		  	<option value="<?php echo $materials->id ?>"  ><?php echo $materials->material_code.' - '.$materials->material_name  ?></option>	
		  	<?php		
		  }
		  
	}
    
	public function van_stock_report($distributor,$route,$brand,$material,$material_group,$report_selection)  
	 {  
		 $final_data  		= array();  
		  $final_total  		= 0; 
		  $agent_name     		= array(); 
		  $agent_id     		= array();
		 // dd($distributor,$route,$brand,$material,$material_group,$report_selection);
	if($report_selection==1){ 	   
			 $get_data = DB::table('tbl_route_warehouse_stock')
				->leftjoin('tbl_material_master','tbl_route_warehouse_stock.item_id','=','tbl_material_master.id')
				->leftjoin('tbl_unit_of_measurement','tbl_route_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id') 
				->leftjoin('tbl_material_category','tbl_material_master.material_category_id','=','tbl_material_category.id') 
				->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id') 
				
				->select(DB::raw('sum(tbl_route_warehouse_stock.qty) as tyyt'),DB::raw('sum(tbl_route_warehouse_stock.bad_qty)as bad_qty'), 'tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_material_category.category_code','tbl_route_warehouse_stock.*','tbl_material_category.category_name','tbl_brand_type.brand_name')
				->whereIn('tbl_route_warehouse_stock.uom_id',explode(",",$report_selection)) 
				->whereIn('tbl_route_warehouse_stock.item_id',explode(",",$material))
				->whereIn('tbl_route_warehouse_stock.warehouse_id',explode(",",$distributor))
				->whereIn('tbl_material_master.material_category_id',explode(",",$material_group))
				->whereIn('tbl_route_warehouse_stock.route_id',explode(",",$route))
				->whereIn('tbl_brand_type.id',explode(",",$brand))
				->GROUPBY('tbl_material_master.material_name')	
				->ORDERBY('tbl_route_warehouse_stock.item_id','asc') 	
				->get()->all(); 
       
	   } 
	   else{

			 $get_data = DB::table('tbl_route_warehouse_stock')
				->leftjoin('tbl_material_master','tbl_route_warehouse_stock.item_id','=','tbl_material_master.id')
				->leftjoin('tbl_material_uom','tbl_material_master.id','=','tbl_material_uom.material_id')
				->leftjoin('tbl_unit_of_measurement','tbl_route_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id') 
				->leftjoin('tbl_material_category','tbl_material_master.material_category_id','=','tbl_material_category.id') 
				->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id') 
                ->select(DB::raw('(sum(tbl_route_warehouse_stock.qty)  / tbl_material_uom.packing_size) as tyyt'),'tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_material_uom.packing_size','tbl_material_category.category_code','tbl_material_category.category_name','tbl_brand_type.brand_name')
			    ->selectRaw('(sum(tbl_route_warehouse_stock.bad_qty)/ tbl_material_uom.packing_size)  as bad_qty') 
				->where('tbl_material_uom.uom_id',2)
				->whereIn('tbl_route_warehouse_stock.item_id',explode(",",$material))
				->whereIn('tbl_route_warehouse_stock.warehouse_id',explode(",",$distributor))
				->whereIn('tbl_material_master.material_category_id',explode(",",$material_group))
				->whereIn('tbl_route_warehouse_stock.route_id',explode(",",$route))
				->whereIn('tbl_brand_type.id',explode(",",$brand))
				->GROUPBY('tbl_material_master.material_name')
				->ORDERBY('tbl_route_warehouse_stock.item_id','asc') 		
				->get()->all();
				 
		    
	   }
	    
	   
	   foreach($get_data as $key=> $row) 
		{
		   $final_data['material_code'][$key]  = $row->material_code;
		   $final_data['material_name'][$key]  = $row->material_name;
		   $final_data['brand_name'][$key]     = $row->brand_name;
		   $final_data['category_name'][$key]  = $row->category_name;
		   $final_data['unit_notation'][$key]  = $row->unit_notation;
		   $final_data['tyyt'][$key]   		   = $row->tyyt;
		   $final_data['bad_qty'][$key]   	   = $row->bad_qty;
		    
		}
			$html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
			<table class='table table-bordered' id='myTable' style='width:100%;'>
		   <thead>
			  
				 <th style='min-width:150px; text-align:left;' class='text-left'> Material Code</th>
				 <th style='min-width:150px; text-align:left;' class='text-left'> Description</th> 
				 <th style='min-width:150px; text-align:left;' class='text-left'> Brand</th> 
				 <th style='min-width:150px; text-align:left;' class='text-left'> Material Group</th> 
				 <th style='min-width:150px; text-align:left;' class='text-left'> Uom</th> 
				 <th style='min-width:150px; text-align:right;' class='text-right'> Available Stock</th> 
				 <th style='min-width:150px; text-align:right;' class='text-right'> Bad Stock</th> "; 
				
			$html .= "</tr>
		   </thead>
		 <tbody>";
			 
			 $i=15;
		   // $count = 0;
		 $count=count($get_data);	
		 if($count<1)
		 {
		 $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
		 }
		 else
		 { 
		 $html .= "</thead>
		 <tbody>";
		     
		 if($report_selection==1){ 
			foreach($final_data['material_code'] as $brandi=> $material_code ){	 
		   $html .= "<tr>
		   <td class='font-weight-bold  text-left'>".$material_code."</td>
		   <td class='font-weight-bold  text-left'>".$final_data['material_name'][$brandi]."</td> 
		   <td class='font-weight-bold  text-left'>".$final_data['brand_name'][$brandi]."</td> 
		    <td class='font-weight-bold  text-left'>".$final_data['category_name'][$brandi]."</td> 
		   <td class='font-weight-bold  text-left'>".($final_data['unit_notation'][$brandi]==1?:'Piece')."</td>   
		   <td class='font-weight-bold  text-right'>".number_format($final_data['tyyt'][$brandi])."</td> 
		   <td class='font-weight-bold  text-right'>".number_format($final_data['bad_qty'][$brandi])."</td>"; 
			
		   } 
		}
		else{
			foreach($final_data['material_code'] as $brandi=> $material_code ){	 
				$html .= "<tr>
				<td class='font-weight-bold  text-left'>".$material_code."</td>
				<td class='font-weight-bold  text-left'>".$final_data['material_name'][$brandi]."</td> 
				<td class='font-weight-bold  text-left'>".$final_data['brand_name'][$brandi]."</td> 
				<td class='font-weight-bold  text-left'>".$final_data['category_name'][$brandi]."</td>
				<td class='font-weight-bold  text-left'>".($final_data['unit_notation'][$brandi]==2?:'Carton')."</td>   
				<td class='font-weight-bold  text-right'>".number_format(round($final_data['tyyt'][$brandi],1))."</td> 
				<td class='font-weight-bold  text-right'>".number_format(round($final_data['bad_qty'][$brandi],1))."</td>";
				 
				}  
		} 
		 $html .="
		 
		 </tbody>
		 <tfoot> 
		  
		 </tfoot> 
		 </table>";
		 }
		 $return['html'] = $html;
		 echo json_encode($return);die;  
    }
 
	 public function van_stock_export (Request $request)
	 {       
		      
            return Excel::download(new VanStockReportExport($request->warehouse_idss,$request->route1,$request->brand1,$request->material1,$request->material_group1,$request->report_selection1),'van_stock.xlsx'); 
	 }
}
