<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\CustomerModel;      
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DistributorStockReportExport;
use App\Models\MaterialMasterModel; 
use App\Models\MaterialCategoryModel;
use App\Models\BrandTypeModel;
use App\Models\TypeModel;
use Carbon\Carbon;
use Session;
use PDF;
class DistributorStockReportController extends Controller
{
  
   public function list()
	{
		$role=login_role_info();
       
		if($role->is_route_access==1)
		 {
			$get_distributor= CustomerModel::where('customer_type', '=', '2')->where('status', '=', 'active')->whereIn('id',explode(",",$role->distributor_id))->get();
		 }
		else
		 {
			$get_distributor= CustomerModel::all()->sortByDesc('id')->where('customer_type', '=', '2')->where('status', '=', 'active');
		 }
  
	
	    foreach($get_distributor as $key=> $get_distributors)
		 { 
		   $all_get_distributor[$key] = $get_distributors->id;  
	 	 }
	   $get_distributorId=implode(",",$all_get_distributor);
	 
	    if($role->is_route_access==1)
		 { 
			$warehouseIds = explode(',', $role->warehouse_id);
			$warehouse=WarehouseModel::whereIn('id', $warehouseIds)
			->where('status', 'active')
			->orderByDesc('id')
			->get();
				
		 }
		else
		 {
			$warehouse =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type',[0,4])->OrderByDesc('id')->get();
		 } 

		return view('Report.distributor_stock_report_list',compact('get_distributor','get_distributorId','warehouse'));  
	}
	
	public function get_warehouse($all_get_distributor){
		 $data = explode(',',$all_get_distributor); 
		 
		 $warehouse =WarehouseModel::all()->sortByDesc('id')->whereIn('distributor',$data)->whereIn('warehouse_type', [0,4])->where('status', '=', 'active');
		//storing id in data-value attribute 
		if(count($warehouse)>0){
			foreach($warehouse as $war){
				
				$all_warehouse[] = $war->id;
			}
			$warehouseId=implode(",",$all_warehouse);
			}else{
	
				$warehouseId = 0;
			} 
		?> 
		<?php if(count($warehouse) > 1){ ?> 
			<option  value="0" data-value="<?php echo $warehouseId ?>">Select All</option> 
		<?php } 
		foreach($warehouse as $warehouse_name)
		  {
			?>
			  <option value="<?php echo $warehouse_name->id ?>"  ><?php echo $warehouse_name->warehouse_code.' - '.ucfirst($warehouse_name->warehouse_name) ?></option>	
		    <?php  	   	
		  }
	}


	public function get_material_type(){

		$type= TypeModel::all()->sortByDesc('id')->where('status', '=', 'active');

	   //storing id in data-value attribute 
		if(count($type)>0){
		foreach($type as $types){ 
			  $all_type[] = $types->id;  
			 }
			 $typeId=implode(",",$all_type);
		}else{
   
			$typeId = 0;
		} 


	   ?> 
	   <?php if(count($type) > 1){ ?> 
		   <option  value="0" data-value="<?php echo $typeId ?>">Select All</option> 
	   <?php } 
	   foreach($type as $type_name)
		 {
		   ?>
			 <option value="<?php echo $type_name->id ?>"  ><?php echo ucfirst($type_name->type_code).' - '.ucfirst($type_name->type) ?></option>	
		   <?php  	   	
		 }
   }


	
	public function get_warehouse_brand($all_type){
		 $data = explode(',',$all_type);  
		$brand =BrandTypeModel::all()->sortByDesc('id')->whereIn('material_type',$data)->where('status', '=', 'active');
		//storing id in data-value attribute 
		if(count($brand)>0){
			foreach($brand as $cust){
				
				$all_brand[] = $cust->id;
			}
			$matd=implode(",",$all_brand);
			}else{
	
				$matd = 0;
			} 
		?> 
		<?php if(count($brand) > 1){ ?> 
			<option  value="0" data-value="<?php echo $matd ?>">Select All</option> 
		<?php }  
		foreach($brand as $brand_name)
		  {
			?>
			  <option value="<?php echo $brand_name->id ?>"  ><?php echo $brand_name->brand_code.' - '.ucfirst($brand_name->brand_name) ?></option>	
		    <?php  	   	
		  }
	}
	
	public function get_warehouse_material_group($all_type){
		$data = explode(',',$all_type);  
	   $category =MaterialCategoryModel::all()->sortByDesc('id')->whereIn('material_type_id',$data)->where('status', '=', 'active');
	   
	   //storing id in data-value attribute 
	   if(count($category)>0){
		   foreach($category as $cust){
			   
			   $all_category[] = $cust->id;
		   }
		   $categoryId=implode(",",$all_category);
		   }else{
   
			   $categoryId = 0;
		   } 
	   ?> 
	   <?php if(count($category) > 1){ ?> 
		   <option  value="0" data-value="<?php echo $categoryId ?>">Select All</option> 
	   <?php }  
	   foreach($category as $c_name)
		 {
			
		   ?>
			 <option value="<?php echo $c_name->id ?>"  ><?php echo $c_name->category_code.' - '.ucfirst($c_name->category_name) ?></option>	
		   <?php  	   	
		 }
   }
	 
	public function get_warehoue_material($all_brand,$all_group) 
	{
		 $data = explode(',',$all_brand);  
	 $group_data = explode(',',$all_group);  

		$material =MaterialMasterModel::all()->sortByDesc('id')->whereIn('brand',$data)->whereIn('material_category_id',$group_data)->where('status', '=', 'active');
		//storing id in data-value attribute 
		if(count($material)>0){
	 
			foreach($material as $cust){
				
				$all_material[] = $cust->id;
			}
			$materialId=implode(",",$all_material);
			}else{
	
				$materialId = 0;
			} 
		?> 
		<?php if(count($material) > 1){ ?> 
			<option  value="0" data-value="<?php echo $materialId ?>">Select All</option> 
		<?php }  
		foreach($material as $material_name)
		  {
			?>
			  <option value="<?php echo $material_name->id ?>"  ><?php echo $material_name->material_code.' - '.ucfirst($material_name->material_name) ?></option>	
		    <?php  	   	
		  }
	 } 
	   
	public function all_stock_report_list($get_distributor, $warehouse, $type,  $brand, $material , $report_selection)  
	 {   
	  
		if($report_selection==1)
		 { 
		    $data = explode(',',$warehouse);
		    $route_w_data  = array();
			$final_data  = array();
			$agent_name  = array(); 
			$agent_id    = array(); 
			$get_data1 = DB::table('tbl_warehouse')
				->select('tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_warehouse.id')
				->where('tbl_warehouse.warehouse_type','=',2)
				->where('tbl_warehouse.status','=','active')
				->whereIn('tbl_warehouse.route_warehouse',$data)->get();
				foreach($get_data1 as $key=> $warehous)
				{
				$agent_name[$warehous->id] = $warehous->warehouse_name;
				$agent_id[]=$warehous->id;
				}
		
			$get_data = DB::table('tbl_warehouse_stock')
				->leftjoin('tbl_material_master','tbl_warehouse_stock.material_id','=','tbl_material_master.id')
				->leftjoin('tbl_warehouse','tbl_warehouse_stock.warehouse_id','=','tbl_warehouse.id')
				->leftjoin('tbl_material_category','tbl_material_master.material_category_id','=','tbl_material_category.id')
				->leftjoin('tbl_unit_of_measurement','tbl_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id')
				->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')	  
				// ->leftjoin('tbl_route_warehouse_stock','tbl_material_master.id','=','tbl_route_warehouse_stock.item_id')	  
				->select( DB::raw('SUM(tbl_warehouse_stock.qty) as qty1'),DB::raw('SUM(tbl_warehouse_stock.return_stock) as return_stock1'), 
				'tbl_material_master.material_code','tbl_material_master.id as m_id','tbl_material_category.category_name','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_brand_type.brand_name','tbl_warehouse.id as w_id')   
				->whereIn('tbl_warehouse_stock.warehouse_id',explode(",",$warehouse))
				->whereIn('tbl_warehouse_stock.material_id',explode(",",$material))
				->GROUPBY('tbl_material_master.material_name')		
			   // ->GROUPBY('tbl_route_warehouse_stock.item_id')		
			   // ->GROUPBY('tbl_route_warehouse_stock.route_warehouse_id')		
			   //->GROUPBY('tbl_route_warehouse_stock.route_id')		
			   //->GROUPBY('base_quantity')		
			   ->get()->all();

		    $get_route_w = DB::select("SELECT sum(qty) as route_w_qty,item_id ,id as w_r_id, sum(bad_qty) as route_w_bad_qty FROM `tbl_route_warehouse_stock` group by item_id ");
               
		 }
		else
		 {
			    $route_w_data  = array();
			    $final_data  = array();
				$agent_name  = array(); 
				$agent_id    = array(); 
				$data = explode(',',$warehouse);
				$get_data1 = DB::table('tbl_warehouse')
					->select('tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_warehouse.id')
						
					->where('tbl_warehouse.warehouse_type','=',2)
					->where('tbl_warehouse.status','=','active')
					->whereIn('tbl_warehouse.route_warehouse',$data)->get();
				foreach($get_data1 as $key=> $warehous)
				 {
				   $agent_name[$warehous->id] = $warehous->warehouse_name;
				   $agent_id[]=$warehous->id;
				 }
			
				$get_data = DB::table('tbl_warehouse_stock')
					->leftjoin('tbl_material_master','tbl_warehouse_stock.material_id','=','tbl_material_master.id')
				    ->leftjoin('tbl_material_category','tbl_material_master.material_category_id','=','tbl_material_category.id')
					->leftjoin('tbl_new_price','tbl_warehouse_stock.material_id','=','tbl_new_price.material_id')
                    ->leftjoin('tbl_material_uom','tbl_material_master.id','=','tbl_material_uom.material_id')
					->leftjoin('tbl_unit_of_measurement','tbl_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id')
					->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		            ->leftjoin('tbl_warehouse','tbl_warehouse_stock.warehouse_id','=','tbl_warehouse.id')
			        ->select(DB::raw('SUM(tbl_warehouse_stock.qty) as qty1'),DB::raw('SUM(tbl_warehouse_stock.return_stock) as return_stock1'),
					'tbl_material_master.material_code',
					'tbl_material_master.id as m_id',
					'tbl_material_master.material_name',
					'tbl_material_category.category_name','tbl_material_master.unit_price','tbl_new_price.new_price',
					'tbl_material_uom.packing_size',
					'tbl_unit_of_measurement.unit_notation',
					'tbl_brand_type.brand_name',
					'tbl_warehouse.warehouse_code',
					'tbl_warehouse.warehouse_name') 
					->whereIn('tbl_warehouse_stock.warehouse_id',explode(",",$warehouse))
					->whereIn('tbl_warehouse_stock.material_id',explode(",",$material))
					->where('tbl_material_uom.uom_id',2)
					->GROUPBY('tbl_material_master.material_name')		
					->get()->all(); 
			 
		 }
	  
	if($report_selection==1)
	 {
	    foreach($get_data as $key=> $row) 
		 {
			$final_data['material_id'][$key]  	 = $row->m_id;
			$final_data['material_code'][$key]   = $row->material_code;
			$final_data['material_name'][$key]   = $row->material_name;
			$final_data['brand_name'][$key]  	 = $row->brand_name;
			$final_data['category_name'][$key]   = $row->category_name;
			$final_data['unit_notation'][$key]   = $row->unit_notation ;
		    $final_data['qty1'][$key]   		 = $row->qty1;
		    // $final_data['return_stock1'][$key]   = $row->return_stock1;
		 }
		 
	 }
	else
	 {
		foreach($get_data as $key=> $row) 
		 {
			$final_data['material_id'][$key]     = $row->m_id;
			$final_data['material_code'][$key]   = $row->material_code;
			$final_data['material_name'][$key]   = $row->material_name;
			$final_data['brand_name'][$key]  	 = $row->brand_name;
			$final_data['category_name'][$key]   = $row->category_name;
			$final_data['unit_notation'][$key]   = $row->unit_notation ;
		    $final_data['qty1'][$key]   		 = $row->qty1/$row->packing_size;
		    $final_data['qty'][$key]   		 = $row->qty1;
			$final_data['unit_price'][$key]   = $row->unit_price;
			$final_data['new_price'][$key]   = $row->new_price;
		    // $final_data['return_stock1'][$key]   = $row->return_stock1/$row->packing_size;
		 }
	 }
	    $html="";
			 $html .= "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
	              <table class='table table-bordered' id='myTable' style='width:100%;'>
	               <thead>
			         <th style='min-width:150px; text-align:left;' class='text-left'> Material Code</th>
					 <th style='min-width:179px; text-align:left;' class='text-left'> Material Name</th>
					 <th style='min-width:150px; text-align:left;' class='text-left'> Brand</th>
					 <th style='min-width:222px; text-align:left;' class='text-left'> Material Group</th>
					 <th style='min-width:150px; text-align:left;' class='text-left'> UOM</th>";
			if($report_selection==1)
			 {
			   $html .= "<th style='min-width:176px; text-align:right;' class='text-right'> Warehouse Qty (PCS)</th>";
             }
			else
			 {
				$html .= "<th style='min-width:176px; text-align:right;' class='text-right'> Warehouse Qty (CTN)</th>
				    <th style='min-width:176px; text-align:right;' class='text-right'> Purchase Price</th>
				    <th style='min-width:176px; text-align:right;' class='text-right'> Selling Price</th>";

			 }
	        $i=2;
			foreach($agent_name as $warehouse)
			 {
				$i++;
				if($report_selection==1)
			    {
				  $html .= "<th style='min-width:250px; background-color: #2c2c2d6e; text-align:right;'  class='text-justify text-right'> ".$warehouse ." (PCS)</th>";
				}else{
				  $html .= "<th style='min-width:250px; background-color: #2c2c2d6e; text-align:right;'  class='text-justify text-right'> ".$warehouse ." (CTN)</th>";
				}
				
			 }
			 
			 $html .= " <th style='min-width:150px; text-align:right;' class='text-right'> Total</th>";
						
			 $html .= "</tr></thead><tbody>";
			  
			  $i=15;
			  $count = 0;
		      $count=count($get_data);	
		  if($count<1)
		   {
		      $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
		   }
		  else
		   { 
			  $html .= "</thead><tbody>";
			  $total_q  = array();  
			  $column_total = array();
			  $row_total = 0;
			  $sum_total = 0; 
			  $total_base_sales  = array();	
			  $current_purchase_price=null;
			  $new_selling_price=null;
			 if($report_selection==1)
			  {
			 	 
				foreach($final_data['material_id'] as $mat=> $material_id )
				 {	 
					$html .= "<tr>
					<td class='font-weight-bold text-left'>".$final_data['material_code'][$mat]."</td>
					<td class='font-weight-bold text-left'>".$final_data['material_name'][$mat]."</td> 
					<td class='font-weight-bold text-left'>".$final_data['brand_name'][$mat]."</td> 
					<td class='font-weight-bold text-left'>".$final_data['category_name'][$mat]."</td> 
					<td class='font-weight-bold text-left'>".($final_data['unit_notation'][$mat]==1?:'Pcs')."</td> 
					<td class='font-weight-bold text-right'>".number_format($final_data['qty1'][$mat])."</td>";
					$base_item_sales  = 0;
					$total=0;	
					
				    $alter= 0;
					foreach($get_data1 as $key=> $route) 
					 {
						$get_route_w = DB::table('tbl_route_warehouse_stock')
							->select(DB::raw('SUM(qty) as route_w_qty'), DB::raw('SUM(bad_qty) as bad_q'))
							->where('item_id', $material_id)
							->where('route_warehouse_id', $route->id)
							->groupBy('item_id')
							->first();
                        
						if($get_route_w && $get_route_w->route_w_qty !== null)
						 {
						    $html.= "<td class='font-weight-bold  text-right '>".number_format($get_route_w->route_w_qty)."</td> ";
							$total += $get_route_w->route_w_qty;	
                           
						 }  
						else
						 {
							$html.= "<td class='font-weight-bold  text-right '>0</td> ";
						 
						 }
					 } 
				     $html.= " <td class='font-weight-bold text-right'>".number_format(round(($total + $final_data['qty1'][$mat]),1))."</td>"; 
				         
				}
			   }
			 else
			  {

				foreach($final_data['material_id'] as $mat=> $material_id )
				 { 	 

					$moving_price = DB::table('tbl_material_master')->where('id','=',$final_data['material_id'][$mat])->first();
					$pricing_plan=DB::table('tbl_new_price')
						    ->leftJoin('tbl_pricing_plan','tbl_new_price.header_id','=','tbl_pricing_plan.id')
						    ->where("tbl_new_price.material_id",$final_data['material_id'][$mat])->where('tbl_pricing_plan.status','=','active')->where("tbl_new_price.uom_id",3)->first();	
                      
						 if($moving_price){
						     $current_purchase_price=$moving_price->unit_price;
						   if($current_purchase_price){
							   $purchase_price = $moving_price->unit_price * $final_data['qty'][$mat];
						   }else{
							   $purchase_price = $final_data['unit_price'][$mat] * $final_data['qty'][$mat];
							   $current_purchase_price=null;
						   }
						   
						 }else{
							   $purchase_price = $final_data['unit_price'][$mat] * $final_data['qty'][$mat];
							   $current_purchase_price=null;
						 }
						 if($pricing_plan){
							$new_selling_price=$pricing_plan->new_price;
							if($new_selling_price){
                            $selling_price=$pricing_plan->new_price * $final_data['qty'][$mat];
							}else{
								$selling_price=$final_data['new_price'][$mat] * $final_data['qty'][$mat];
								$new_selling_price=null;

							}
						 }else{
                            $selling_price=$final_data['new_price'][$mat] * $final_data['qty'][$mat];
							$new_selling_price=null;

						 }

					$html .= "<tr>
					<td class='font-weight-bold  text-left'>".$final_data['material_code'][$mat]."</td>
					<td class='font-weight-bold  text-left'>".$final_data['material_name'][$mat]."</td> 
					<td class='font-weight-bold  text-left'>".$final_data['brand_name'][$mat]."</td> 
					<td class='font-weight-bold  text-left'>".$final_data['category_name'][$mat]."</td> 
					<td class='font-weight-bold  text-left'>".($final_data['unit_notation'][$mat]==2?:'Car')."</td> 
					<td class='font-weight-bold  text-right'>".number_format(round($final_data['qty1'][$mat],1))."</td> 
					<td class='font-weight-bold  text-right'>".number_format($purchase_price,2)."</td> 
					<td class='font-weight-bold  text-right'>".number_format($selling_price,2)."</td> 
					";
				     $total = 0;	

					foreach($get_data1 as $key=> $route) 
					 {
						$get_route_w = DB::table('tbl_route_warehouse_stock')
							->select(DB::raw('SUM(qty) as route_w_qty'), DB::raw('SUM(bad_qty) as bad_q'), 'tbl_material_uom.packing_size')
							->leftJoin('tbl_material_uom', 'tbl_route_warehouse_stock.item_id', '=', 'tbl_material_uom.material_id')
							->where('tbl_route_warehouse_stock.item_id', $material_id)
							->where('tbl_material_uom.uom_id', 2)
							->where('tbl_route_warehouse_stock.route_warehouse_id', $route->id)
							->groupBy('tbl_route_warehouse_stock.item_id')
							->first();
						 
						if(isset($get_route_w))
						 {
						 
						    $html.= "<td class='font-weight-bold  text-right '>".number_format(round($get_route_w->route_w_qty/$get_route_w->packing_size,1))."</td> ";
						     $total += ($get_route_w->route_w_qty/$get_route_w->packing_size);
						     
						 } 
						else
						 {
							
							$html.= "<td class='font-weight-bold  text-right '>0</td> ";
						   
						 }
					 } 
						 
					 $html.= "<td class='font-weight-bold text-right'>".number_format(round(($total + $final_data['qty1'][$mat]),1))."</td>"; 
				 }
	         }  

		  $html .="</tbody><tfoot></tfoot></table>";
		  }

		  $return['html'] = $html;
		  echo json_encode($return);die;  
  }
  
		public function distributor_stock_export(Request $request)
		{
              
			return Excel::download(new DistributorStockReportExport($request->distributor1,$request->warehouse1,$request->material_type1,$request->brand_id1,$request->material_id1,$request->report_selection1),'warehouse_and_r_w_stock_report.xlsx');
		}
	}
 