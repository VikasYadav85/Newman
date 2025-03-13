<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\WarehouseStockReportExport;
use App\Models\MaterialMasterModel;	
use App\Models\BrandTypeModel;
use App\Models\MaterialCategoryModel;
use App\Models\TypeModel;
use Carbon\Carbon;

use Session; 
use PDF;
class WarehouseStockReportController extends Controller
 {
   public function list()
	{	
		   $role=login_role_info();	
			$type= TypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
			foreach($type as $key=> $types){ 
				$all_type[$key] = $types->id;  
				}
			$typeId=implode(",",$all_type);

			if($role->is_route_access==1)
			{	
			   $warehouse=WarehouseModel::WhereIn('warehouse_type',[0,4])->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
			}
		   else
			{
			   $warehouse=WarehouseModel::WhereIn('warehouse_type',[0,4])->where('status','=','active')->orderbyDesc('id')->get();
				
			}
   
	     
		return view('Report.warehouse_stock_report',compact('type','typeId','warehouse'));  
	}
	
	public function get_brand($all_type){
		 $data = explode(',',$all_type);  
		$brand =BrandTypeModel::all()->sortByDesc('id')->whereIn('material_type',$data)->where('status', '=', 'active');
		//storing id in data-value attribute 
		if(count($brand)>0){
			foreach($brand as $cust){
				
				$all_brand[] = $cust->id;
			}
			$brandId=implode(",",$all_brand);
			}else{
	
				$brandId = 0;
			} 
		?> 
		 
		<?php if(count($brand) > 1){ ?> 
			<option  value="0" data-value="<?php echo $brandId ?>">Select All</option> 
		<?php }  
		foreach($brand as $brand_name)
		  {
			?>
			  <option value="<?php echo $brand_name->id ?>"  ><?php echo $brand_name->brand_code.' - '.ucfirst($brand_name->brand_name) ?></option>	
		    <?php  	   	
		  }
	}


	public function get_material_group($all_type){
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
			 <option value="<?php echo $c_name->id ?>"  ><?php echo ucfirst($c_name->category_name) ?></option>	
		   <?php  	   	
		 }
   }
	
	
	
 
	public function get_material($all_brand,$all_group) 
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
	  
	  
	  
	  
	  
	 public function stock_report_list($type,$brand,$material,$report_selection,$warehouses)  
	 {  
		  $final_data  = array();  
		  $final_total = 0; 
		  $agent_name  = array(); 
		  $agent_id    = array();
		  $role =login_role_info();

		  if($report_selection==1)
		   { 
			if($role->is_route_access==1)
			 {
				 $get_data = DB::table('tbl_warehouse_stock')
				   ->leftjoin('tbl_material_master','tbl_warehouse_stock.material_id','=','tbl_material_master.id')
				   ->leftjoin('tbl_unit_of_measurement','tbl_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id') 
				   ->select(DB::raw('SUM(tbl_warehouse_stock.qty) as sum_qty'),
				   DB::raw('SUM(tbl_warehouse_stock.return_stock) as sum_return_stock'),
				   'tbl_warehouse_stock.*',
				   'tbl_material_master.material_code','tbl_material_master.id as material_id',
				   'tbl_material_master.unit_price',
				   'tbl_material_master.material_name',
				   'tbl_unit_of_measurement.unit_notation') 
				   ->whereIn('tbl_warehouse_stock.material_id',explode(",",$material))
				   ->where('tbl_warehouse_stock.warehouse_id',$warehouses)
				   ->GROUPBY('tbl_material_master.material_name')		
				   ->get()->all(); 
			 }
			else
			 {
				 $get_data = DB::table('tbl_warehouse_stock')
				   ->leftjoin('tbl_material_master','tbl_warehouse_stock.material_id','=','tbl_material_master.id')
				   ->leftjoin('tbl_unit_of_measurement','tbl_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id') 
				   
				   ->select(DB::raw('SUM(tbl_warehouse_stock.qty) as sum_qty'),
				   DB::raw('SUM(tbl_warehouse_stock.return_stock) as sum_return_stock'),
				   'tbl_warehouse_stock.*',
				   'tbl_material_master.material_code','tbl_material_master.id as material_id',
				   'tbl_material_master.unit_price',
				   'tbl_material_master.material_name',
				   'tbl_unit_of_measurement.unit_notation') 
				   ->whereIn('tbl_warehouse_stock.material_id',explode(",",$material))
				   ->where('tbl_warehouse_stock.warehouse_id',$warehouses)
				   ->GROUPBY('tbl_material_master.material_name')		
				   ->get()->all(); 
			 }
		   }
		  else
		   {
			   if($role->is_route_access==1)
				{ 
				   $get_data = DB::table('tbl_warehouse_stock')
				   ->leftjoin('tbl_material_master','tbl_warehouse_stock.material_id','=','tbl_material_master.id')
				   ->leftjoin('tbl_new_price','tbl_warehouse_stock.material_id','=','tbl_new_price.material_id')

				   ->leftjoin('tbl_material_uom','tbl_material_master.id','=','tbl_material_uom.material_id')
				   ->leftjoin('tbl_unit_of_measurement','tbl_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id') 
					   
				   ->select(DB::raw('SUM(tbl_warehouse_stock.qty) as sum_qty'),
				   DB::raw('SUM(tbl_warehouse_stock.return_stock) as sum_return_stock'),
				   'tbl_material_master.material_code','tbl_material_master.id as material_id',
				   'tbl_material_master.material_name',
				   'tbl_material_master.unit_price','tbl_new_price.new_price',
				   'tbl_material_uom.packing_size',
				   'tbl_unit_of_measurement.unit_notation') 
				   ->whereIn('tbl_warehouse_stock.material_id',explode(",",$material))
				   //->whereIn('tbl_warehouse_stock.warehouse_id',explode(",",$role->warehouse_id))
				   ->where('tbl_warehouse_stock.warehouse_id',$warehouses)
				   ->where('tbl_material_uom.uom_id',2)
				   ->GROUPBY('tbl_material_master.material_name')		
				   ->get()->all(); 
				}
			   else  
				{   
				   
				   $get_data = DB::table('tbl_warehouse_stock')
				   ->leftjoin('tbl_material_master','tbl_warehouse_stock.material_id','=','tbl_material_master.id')
				   ->leftjoin('tbl_new_price','tbl_warehouse_stock.material_id','=','tbl_new_price.material_id')

				   ->leftjoin('tbl_material_uom','tbl_material_master.id','=','tbl_material_uom.material_id')
				   ->leftjoin('tbl_unit_of_measurement','tbl_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id') 
					   
				   ->select(DB::raw('SUM(tbl_warehouse_stock.qty) as sum_qty'),
				   DB::raw('SUM(tbl_warehouse_stock.return_stock) as sum_return_stock'),
				   'tbl_material_master.id as material_id',
				   'tbl_material_master.material_code',
				   'tbl_material_master.material_name',
				   'tbl_material_master.unit_price','tbl_new_price.new_price',
				   'tbl_material_uom.packing_size',
				   'tbl_unit_of_measurement.unit_notation') 
				   ->whereIn('tbl_warehouse_stock.material_id',explode(",",$material))
				   ->where('tbl_warehouse_stock.warehouse_id',$warehouses)
				   ->where('tbl_material_uom.uom_id',1)
				   ->GROUPBY('tbl_material_master.material_name')		
				   ->get()->all();
				}  
	   
		   }
	  

	   if($report_selection==1)
		{ 
	   
		   foreach($get_data as $key=> $row) 
			{
			   $final_data['material_code'][$key] = $row->material_code;
			   $final_data['material_name'][$key] = $row->material_name ;
			   $final_data['unit_notation'][$key] = $row->unit_notation ;
			   $final_data['qty'][$key]   		   = $row->sum_qty;
			   $final_data['return_stock'][$key]  = $row->sum_return_stock;
			   
			}

		}
	   else
		{

		   foreach($get_data as $key=> $row) 
			{
			   $final_data['material_id'][$key]   = $row->material_id;
			   $final_data['material_code'][$key] = $row->material_code;
			   $final_data['material_name'][$key] = $row->material_name ;
			   $final_data['unit_notation'][$key] = $row->unit_notation ;
			   $final_data['qty'][$key]   		   = $row->sum_qty;
			   $final_data['packing_size'][$key]  = $row->packing_size;
			   $final_data['unit_price'][$key]    = $row->unit_price;
			   $final_data['new_price'][$key]     = $row->new_price;
			   $final_data['return_stock'][$key]  = $row->sum_return_stock/$row->packing_size;
			   
			}
		}
		if($report_selection==1)
		{
		   $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
			<table class='table table-bordered' id='myTable' style='width:100%;'>
			 <thead>
			  
				 <th style='min-width:150px; text-align:left;' class='text-left'> Material Code</th>
				 <th style='min-width:150px; text-align:left;' class='text-left'> Material Name</th> 
				 <th style='min-width:150px; text-align:left;' class='text-left'> UOM</th> 
				 <th style='min-width:150px; text-align:right;' class='text-right'> Available Qty In PCS</th> 
				 <th style='min-width:150px; text-align:right;' class='text-right'> Bad Stock</th> ";
		}else{
		   $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
			<table class='table table-bordered' id='myTable' style='width:100%;'>
			 <thead>
			  
				 <th style='min-width:150px; text-align:left;' class='text-left'> Material Code</th>
				 <th style='min-width:150px; text-align:left;' class='text-left'> Material Name</th> 
				 <th style='min-width:150px; text-align:left;' class='text-left'> UOM</th> 
				 <th style='min-width:150px; text-align:right;' class='text-right'> Available Qty In PCS</th> 
				 <th style='min-width:150px; text-align:right;' class='text-right'> Purchase Price</th> 
				 <th style='min-width:150px; text-align:right;' class='text-right'> Selling Price</th> 
				 <th style='min-width:150px; text-align:right;' class='text-right'> Packaging Size</th> 
				 <th colspan='3' style='min-width:80px; text-align:right;' class='text-right'>
				   <table style=' border-collapse: collapse;'>
				   <tr>
				   <th style='border: none; border-bottom: 1px solid white; overflow-x: auto; font-size:13px;' class='text-center'colspan='3'>
				   Closing Stock in Multiple UOM</th></tr>
				   <tr style='border: 1px white;'> 
				   <th  style='min-width:80px; border: none; font-size:13px;' class='text-center'>Ctn</th>
				   <th style='min-width:90px; border: none; font-size:13px;' class='text-center'>Dzn</th>
				   <th style='min-width:65px; border: none; font-size:13px;' class='text-center'>Pcs</th>
				   </tr>
				   </table>
				 </th>  
				  ";
		}	 
			$html .= "</tr></thead><tbody>";
			 
			$i=15;
			
		 $count=count($get_data);	
		 if($count<1)
		  {
			$html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
		  }
		 else
		  { 
			$html .= "</thead><tbody>";
			$total_base_sales  = array();  
			$column_total = array();
			$row_total = 0;
			$sum_total = 0;  
			$current_purchase_price=null;
			$new_selling_price=null;

			   if($report_selection==1)
				{
				   foreach($final_data['material_code'] as $brandi=> $material_code )
					{	 
					   $html .= "<tr>
					   <td class='font-weight-bold  text-left'>".$material_code."</td>
					   <td class='font-weight-bold  text-left'>".$final_data['material_name'][$brandi]."</td> 
					   <td class='font-weight-bold  text-left'>".($final_data['unit_notation'][$brandi]==1?:'Pcs')."</td> 
					   <td class='font-weight-bold  text-right'>".number_format($final_data['qty'][$brandi])."</td> 
					   <td class='font-weight-bold  text-right'>".number_format($final_data['return_stock'][$brandi])."</td>";
					   
					}
				}
			   else
				{
				   foreach($final_data['material_code'] as $brandi=> $material_code )
					{	
						
					   $ctn=0; 
					   $ctn_rem=0; 
					   $dzn=0; 
					   $dzn_rem=0; 
					   $pcs=0; 
					   $closing_price = 0;
					   $get_packing_size=DB::table('tbl_material_uom')->where("material_id",$final_data['material_id'][$brandi])->where("uom_id",1)->first();
					   $pricing_plan=DB::table('tbl_new_price')
						   ->leftJoin('tbl_pricing_plan','tbl_new_price.header_id','=','tbl_pricing_plan.id')
						   ->where("tbl_new_price.material_id",$final_data['material_id'][$brandi])->where('tbl_pricing_plan.status','=','active')->where("tbl_new_price.uom_id",3)->first();
					   $pack=1;
					   if($get_packing_size)
						{
						 $pack=$get_packing_size->packing_size; 
						}
					   else
						{
		   
						}

						$ctn=intval($final_data['qty'][$brandi]/$pack);
		  
						$ctn_rem=intval($final_data['qty'][$brandi]%$pack);
		  
						if($ctn_rem>=12){
							$dzn=intval($ctn_rem/12);
							$dzn_rem=intval($ctn_rem%12);
							$pcs=$dzn_rem;
						}else{
							$pcs=$ctn_rem;
		  
						}
						
						$moving_price = DB::table('tbl_material_master')->where('id','=',$final_data['material_id'][$brandi])->first();
							
						if($moving_price){
							$current_purchase_price=$moving_price->unit_price;
						  if($current_purchase_price){
							  $purchase_price = $moving_price->unit_price * $final_data['qty'][$brandi];
						  }else{
							  $purchase_price = $final_data['unit_price'][$brandi] * $final_data['qty'][$brandi];
							  $current_purchase_price=null;
						  }
						  
						}else{
							  $purchase_price = $final_data['unit_price'][$brandi] * $final_data['qty'][$brandi];
							  $current_purchase_price=null;
						}
						if($pricing_plan){
						   $new_selling_price=$pricing_plan->new_price;
						   if($new_selling_price){
						   $selling_price=$pricing_plan->new_price * $final_data['qty'][$brandi];
						   }else{
							   $selling_price=$final_data['new_price'][$brandi] * $final_data['qty'][$brandi];
							   $new_selling_price=null;

						   }
						}else{
						   $selling_price=$final_data['new_price'][$brandi] * $final_data['qty'][$brandi];
						   $new_selling_price=null;

						}
					    
					   $html .= "<tr>
						   <td class='font-weight-bold text-left'>".$material_code."</td>
						   <td class='font-weight-bold text-left'>".$final_data['material_name'][$brandi]."</td> 
						   <td class='font-weight-bold text-left'>".($final_data['unit_notation'][$brandi]==2?:'Car')."</td> 
						   <td class='font-weight-bold text-right'>".number_format(round($final_data['qty'][$brandi],1))."</td> 
						   <td class='font-weight-bold text-right' style='font-size:13px;'>".number_format($purchase_price,2)."</td> 
						   <td class='font-weight-bold text-right' style='font-size:13px;'>".number_format($selling_price,2)."</td> 
						   <td class='font-weight-bold text-right' style='font-size:13px;'>".number_format($pack)."</td> 
						   <td class='font-weight-bold text-right' style='font-size:13px;'>".number_format($ctn)."</td> 
						   <td class='font-weight-bold text-right' style='font-size:13px;'>".number_format($dzn)."</td>  
						   <td class='font-weight-bold text-right' style='font-size:13px;'>".number_format($pcs)."</td>";
					   
					}    
				}			  
			 $html .="</tbody><tfoot></tfoot></table>";

		  }
			$return['html'] = $html;
			echo json_encode($return);die;    
 }
 

		public function warehouse_stock_report_export(Request $request)
		 {
            return Excel::download(new WarehouseStockReportExport($request->material_type1,$request->brand_id1,$request->material_id1,$request->report_selection1,$request->warehouse1),'warehouse_stock_report.xlsx');
		 }
	}


 
