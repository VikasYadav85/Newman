<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\WarehouseStockModel;
use App\Models\CustomerModel;
use App\Models\StockLedgerReportModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StockLedgerReportExport;
use App\Models\MaterialMasterModel;	
use App\Models\BrandTypeModel;
use App\Models\MaterialCategoryModel;
use App\Models\TypeModel;
use Carbon\Carbon;

use Session;
use PDF;
class StockLedgerReportController extends Controller
 {
   public function list()
	{
		$role=login_role_info();
      
		if($role->is_route_access==1)
		{
			$get_distributors= CustomerModel::where('customer_type', '=', '2')->orderByDesc('id')->where('status', '=', 'active')->whereIn('id',explode(",",$role->distributor_id))->get();

			$get_datas=WarehouseModel::WhereIn('warehouse_type',[0,4])->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
		}
		else{
			$get_distributors= CustomerModel::where('customer_type', '=', '2')->orderByDesc('id')->where('status', '=', 'active')->get();
			$get_datas=WarehouseModel::WhereIn('warehouse_type',[0,4])->where('status','=','active')->orderbyDesc('id')->get();
		}

		//dd($get_datas); 
	foreach($get_distributors as $key=> $get_distributor){ 
		  $all_get_distributors[$key] = $get_distributor->id;  
	 	}
	$get_distributorsId=implode(",",$all_get_distributors);
	 
	$type= TypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
	foreach($type as $key=> $types){ 
		  $all_type[$key] = $types->id;  
	 	}
	$typeId=implode(",",$all_type);
	// dd($type); 
		return view('Report.stock_ledger_report',compact('get_distributors','get_distributorsId','get_datas'));  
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
 
	public function get_warehouse($all_get_distributors){
		 $data = explode(',',$all_get_distributors);  

		 $role=login_role_info();

		 if($role->is_route_access==1)
		   { 
			$warehouse =WarehouseModel::all()->sortByDesc('id')->WhereIn('warehouse_type',[0,4])->whereIn('id' , $role->warehouse_id)->where('status', '=', 'active');
		   }
		  else
		   { 
			 $warehouse =WarehouseModel::all()->sortByDesc('id')->WhereIn('warehouse_type',[0,4])->where('status', '=', 'active');		
		   }  
	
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
 
	public function get_material($all_brand) 
	{
	 $data = explode(',',$all_brand);  
	// $group_data = explode(',',$all_group);  

		$material =MaterialMasterModel::all()->sortByDesc('id')->whereIn('brand',$data)->where('status', '=', 'active');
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
		
			<option value="0" data-value="<?php echo $materialId ?>">Select All</option> 
		<?php }  
		foreach($material as $material_name)
		  {
			?>
			  <option value="<?php echo $material_name->id ?>"  ><?php echo $material_name->material_code.' - '.ucfirst($material_name->material_name) ?></option>	
		    <?php  	   	
		  }
	 } 
	  
 
	public function stock_ledger_report_list($distributor,$warehouse, $type,  $brand, $material ,$fromdate , $todate)  
	{  
			  // dd($distributor,$warehouse, $type,  $brand, $material ,$fromdate , $todate);
		   $final_data  		= array();  
		   $final_total  		= 0; 
		   $agent_name     		= array(); 
		   $agent_id     		= array();
		   $current_moving_price=null;
		   $get_data = DB::select("SELECT  SUM(details.material_stock) as opening_qty, details.id as details_id, details.material_id ,
			details.uom_id,
			details.unite_price,
			material.id,
			material.material_name,
			material.material_code, 
			uom.unit_notation,  
			header.id as ledger_header_id, 
			headers.distributors_id , 
			warehouse.id as warehouseids , 
			headers.warehouse_id , 
			DATE(details.created_at) as created_at 
			 
			FROM `tbl_stock_ledger_details` as details     
			 
			LEFT JOIN tbl_stock_ledger_header as header on details.header_id = header.id
			LEFT JOIN tbl_stock_ledger_header as headers on details.header_id = headers.id
		 	LEFT JOIN tbl_material_master as material on details.material_id = material.id
			LEFT JOIN tbl_warehouse as warehouse on header.warehouse_id = warehouse.id 
		    LEFT JOIN tbl_unit_of_measurement as uom on details.uom_id = uom.id
		    WHERE   date(details.created_at) >= '".$fromdate."'  
			AND  date(details.created_at) <= '".$todate."'  
			
			AND headers.warehouse_id in (".$warehouse.")
			AND details.material_id in (".$material.")  
			AND DATE(details.created_at)  
		    group by details.material_id ORDER BY material_id DESC");
		 
			
		 	$get_data_load = DB::select("SELECT load_requests.material_id, 
				SUM(load_requests.base_qty) as issue_qty,  
				DATE(load_requests.created_at) as created_at  
				FROM `tbl_route_salesmanload_details` as load_requests    
				LEFT JOIN tbl_route_salesmanload_header as header on load_requests.header_id = header.id
				WHERE   date(load_requests.created_at) >= '".$fromdate."'  
				AND  date(load_requests.created_at) <= '".$todate."'  
				AND header.warehouse_id in (".$warehouse.") 
				AND load_requests.material_id in (".$material.")  
				group by load_requests.material_id ORDER BY material_id DESC");

			$load_array = array();

				foreach($get_data_load as  $key=>$loadDetails){
	
					$load_array[$loadDetails->material_id]=$loadDetails->issue_qty;
	
				}		
				
			$pos_stock_adj = DB::select("SELECT stk_adjust.material_id, 
					SUM(abs(stk_adjust.variance_qty)) as pos_stock,  
					DATE(stk_adjust.created_at) as created_at  

					FROM `tbl_stock_adjust_details` as stk_adjust    
					LEFT JOIN tbl_stock_adjust_header as header on stk_adjust.header_id = header.id
					
					WHERE   date(stk_adjust.created_at) >= '".$fromdate."'  
					AND  date(stk_adjust.created_at) <= '".$todate."'  
					AND header.warehouse_id in (".$warehouse.") 
					AND stk_adjust.material_id in (".$material.")  
					AND header.ura_opration_type =101
					group by stk_adjust.material_id ORDER BY material_id DESC");

					$pos_stock_adj_arr = array();

					foreach($pos_stock_adj as  $key=>$loadDetails){
		
						$pos_stock_adj_arr[$loadDetails->material_id]=$loadDetails->pos_stock;
		
					}			  
		
			$neg_stock_adj = DB::select("SELECT stk_adjust.material_id, 
					 SUM(abs(stk_adjust.variance_qty)) as neg_stock,  
				     DATE(stk_adjust.created_at) as created_at  

				     FROM `tbl_stock_adjust_details` as stk_adjust    
					 LEFT JOIN tbl_stock_adjust_header as header on stk_adjust.header_id = header.id
					 
				     WHERE   date(stk_adjust.created_at) >= '".$fromdate."'  
					  AND  date(stk_adjust.created_at) <= '".$todate."'  
					  AND header.warehouse_id in (".$warehouse.") 
					  AND stk_adjust.material_id in (".$material.")  
					  AND header.ura_opration_type =102
					  group by stk_adjust.material_id ORDER BY material_id DESC");


					  $neg_stock_adj_array = array();
					  foreach($neg_stock_adj as  $key=>$loadDetails){
			
							$neg_stock_adj_array[$loadDetails->material_id]=$loadDetails->neg_stock;
			
						}
		   
			$deliver_stock = DB::select("SELECT dl_delivery.material_id, 
					 SUM(dl_delivery.base_qty) as dl_stock,  
				     DATE(dl_delivery.created_at) as created_at  

				     FROM `tbl_route_delivery_details` as dl_delivery    
					 LEFT JOIN tbl_route_delivery_header as header on dl_delivery.header_id = header.id
					 
				     WHERE   date(dl_delivery.created_at) >= '".$fromdate."'  
					  AND  date(dl_delivery.created_at) <= '".$todate."'  
					  AND header.warehouse_id in (".$warehouse.") 
					  AND dl_delivery.material_id in (".$material.")  
					  AND header.status ='approved'
					  group by dl_delivery.material_id ORDER BY material_id DESC");

					  $delivery_array = array();
					  foreach($deliver_stock as  $key=>$loadDetails){
			
							$delivery_array[$loadDetails->material_id]=$loadDetails->dl_stock;
			
						}	
						

						   
				$good_r_stock = DB::select("SELECT return_d.material_id, 
				SUM(return_d.base_qty) as return_ds,  
				DATE(return_d.created_at) as created_at  

				FROM `tbl_return_sales_details` as return_d    
				LEFT JOIN tbl_return_sales_header as header on return_d.header_id = header.id
				
				WHERE   date(return_d.created_at) >= '".$fromdate."'  
				AND  date(return_d.created_at) <= '".$todate."'  
				AND header.warehouse_id in (".$warehouse.") 
				AND return_d.material_id in (".$material.")  
				AND return_d.return_type =1
				group by return_d.material_id ORDER BY material_id DESC");

				$return_array = array();
				foreach($good_r_stock as  $key=>$loadDetails){

						$return_array[$loadDetails->material_id]=$loadDetails->return_ds;
		
					}
					

			$get_data_grn = DB::select("SELECT grn_details.material_id, 
			 	 SUM(grn_details.base_qty) as ricipt_qty,  
			     DATE(grn_details.created_at) as created_at  
			     FROM `tbl_good_receipt_note_details` as grn_details    
                 LEFT JOIN tbl_good_receipt_note_header as header on grn_details.header_id = header.id
		    	 WHERE   date(grn_details.created_at) >= '".$fromdate."'  
					AND  date(grn_details.created_at) <= '".$todate."'  
				
					AND header.warehouse_id in (".$warehouse.") 
					AND grn_details.material_id in (".$material.")  
					group by grn_details.material_id ORDER BY material_id DESC");
			   
				$grn_array = array();

				foreach($get_data_grn as  $key=>$loadDetails){
	
					$grn_array[$loadDetails->material_id]=$loadDetails->ricipt_qty;
	
				}
					
		 
		 $final_opening = array();
 

		 $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
			 <table class='table table-bordered' id='myTable' style='width:100%;'>
			 <thead> 
				   
			 <th style='min-width:120px; text-align:left; font-size:13px;' class='text-left'> Material Code</th>
			 <th style='min-width:280px; text-align:left; font-size:13px;' class='text-left'> Material Name</th> 
			 <th style='min-width:70px; text-align:left; font-size:13px;' class='text-left'> UOM</th> 
			 <th style='min-width:90px; text-align:right; font-size:13px;' class='text-right'> Unit Price</th> 
			 <th style='min-width:100px; text-align:right; font-size:13px;' class='text-right'> Opening Qty</th> 
			 <th style='min-width:100px; text-align:right; font-size:13px;' class='text-right'> Receipt Qty</th> 
			 <th style='min-width:100px; text-align:right; font-size:13px;' class='text-right'> Issued Qty</th> 
			 <th style='min-width:100px; text-align:right; font-size:13px;' class='text-right'> Closing Qty</th> 
			 <th style='min-width:100px; text-align:right; font-size:13px;' class='text-right'> Closing Value</th> 
			 <th style='min-width:90px; text-align:right; font-size:13px;' class='text-right'> Packing Size</th> 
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
	 </table></th>   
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

		
		  $total_closing_value = 0;
		  foreach($get_data as $key=> $row) 
		  {
			$final_closing_price = 0;
			  $ctn=0; 
			  $ctn_rem=0; 
			  $dzn=0; 
			  $dzn_rem=0; 
			  $pcs=0; 
			  $closing_price = 0;
			 

			  /* dd($load_array,$pos_stock_adj_arr,$neg_stock_adj_array,$delivery_array,$return_array,$grn_array); */

			  $get_packing_size=DB::table('tbl_material_uom')->where("material_id",$row->material_id)->where("uom_id",1)->first();
$pack=1;
         if($get_packing_size){
			$pack=$get_packing_size->packing_size; 
		 }else{

		 }
		 
			 $grn=(isset($grn_array[$row->material_id]) ? $grn_array[$row->material_id]:0 );
			 $stock_pos=(isset($pos_stock_adj_arr[$row->material_id]) ? $pos_stock_adj_arr[$row->material_id] :0 );
			 $rtn_good=(isset($return_array[$row->material_id]) ? $return_array[$row->material_id] :0 );

			 $deliveryqty=(isset($delivery_array[$row->material_id]) ? $delivery_array[$row->material_id] :0 );
			 $stock_neg=(isset($neg_stock_adj_array[$row->material_id]) ? $neg_stock_adj_array[$row->material_id] :0 );
			 $opening_qty=(isset($row->opening_qty) ? $row->opening_qty :0 );
			 $receipt_qty=$grn+$stock_pos+$rtn_good;
			 $issued_qty=$deliveryqty+$stock_neg;


			 $closing_qty=($opening_qty+$receipt_qty)-$issued_qty;

			 $ctn=intval($closing_qty/$pack);

			  $ctn_rem=intval($closing_qty%$pack);

			  if($ctn_rem>=12){
				  $dzn=intval($ctn_rem/12);
				  $dzn_rem=intval($ctn_rem%12);
				  $pcs=$dzn_rem;
			  }else{
				  $pcs=$ctn_rem;

			  }
			  $moving_price = DB::table('tbl_warehouse_stock')
			  ->where('warehouse_id', $warehouse)
			  ->where('material_id','=',$row->material_id)->get()->first();
				 
			 
			  if($moving_price){
				$current_moving_price=$moving_price->moving_average_price;
				if($current_moving_price){
					$closing_price = $moving_price->moving_average_price * $closing_qty;
				}else{
					$closing_price = $row->unite_price * $closing_qty;
					$current_moving_price=null;
				}
				
			  }else{
				    $closing_price = $row->unite_price * $closing_qty;
					$current_moving_price=null;
			  }
			
			

		  //    $final_data['material_code'][$key]  			= 	$row->material_code;
		  //    $final_data['material_name'][$key]  			= 	$row->material_name ;
		  //    $final_data['unit_notation'][$key]  			= 	$row->unit_notation ;
		  //    $final_data['unite_price'][$key]  			= 	$row->unite_price ;
		  //    $final_data['opening_qty'][$key]   		    = 	$opening_qty;
		  //    $final_data['ricipt_qty'][$key]   			= 	$receipt_qty;
		  //    $final_data['issue_qty'][$key]   			= 	$issued_qty;
		  //    $final_data['closing_qty'][$key]   			= 	$closing_qty;
		  //    $final_data['packing_sizes'][$key]   	    = 	$pack;

		  //    $final_data['ricipt_qty'][$key]   			= 	(isset($get_data_grn[$key]->ricipt_qty) ? $get_data_grn[$key]->ricipt_qty : 0);
		  //    $final_data['issue_qty'][$key]   			= 	(isset($get_data_load[$key]->issue_qty) ? $get_data_load[$key]->issue_qty : 0);
		


			 $html .= "<tr>
			  <td class='font-weight-bold  text-left' style='font-size:13px;'>".$row->material_code."</td>
			  <td class='font-weight-bold  text-left' style='font-size:13px;'>".$row->material_name."</td> 
			  <td class='font-weight-bold  text-left' style='font-size:13px;'>".$row->unit_notation."</td> 
			  <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($row->unite_price,2)."</td> 
			  <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($opening_qty)."</td> 
			  <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($receipt_qty)."</td> 
			  <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($issued_qty)."</td> 
			  <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($closing_qty)."</td> 
			  <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($closing_price,2)."</td> 
			  <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($pack)."</td> 
			  <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($ctn)."</td> 
			  <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($dzn)."</td>  
			  <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($pcs)."</td>      
		   
			  ";
			  $total_closing_value += $closing_price;
			  
		  }

		  $html .="<tr>
		  <th style='width:18%; font-weight: bold;' class='font-weight-bold text-right' colspan='8'><b>Total</th>
		  <th style='width:18%; font-weight: bold;' class='font-weight-bold text-right'><b> ".number_format($total_closing_value,2)."</th>
		   </tr> 
		   
		  </tbody>
		  <tfoot> 
		   
		  </tfoot> 
		  </table>";
		  }
		  $return['html'] = $html;
		  echo json_encode($return);die;  

	} 
 
		public function stock_ledger_report_export(Request $request)
		{    
			return Excel::download(new StockLedgerReportExport($request->material_type,$request->fromdate1,$request->todate1,$request->warehouse1,$request->brand_id1,$request->material_id1),'stock_ledger_report.xlsx');
		} 
	} 