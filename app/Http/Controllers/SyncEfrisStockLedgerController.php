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
class SyncEfrisStockLedgerController extends Controller
 {
   public function list()
	{
		$role=login_role_info();
      
		if($role->is_route_access==1)
		{
			$get_distributors= CustomerModel::where('customer_type', '=', '2')->orderByDesc('id')->where('status', '=', 'active')->whereIn('id',explode(",",$role->distributor_id))->get();
		}
		else{
			$get_distributors= CustomerModel::where('customer_type', '=', '2')->orderByDesc('id')->where('status', '=', 'active')->get();
		}
	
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
		return view('Report.sync_efris_stock_ledger',compact('get_distributors','get_distributorsId'));  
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
		$warehouse =WarehouseModel::all()->sortByDesc('id')->whereIn('distributor',$data)->where('warehouse_type', '=', '1')->where('status', '=', 'active');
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
	  
 
	public function stock_ledger_report_lists($distributor,$warehouse, $type,  $brand, $material ,$fromdate , $todate)  
	{  
			  // dd($distributor,$warehouse, $type,  $brand, $material ,$fromdate , $todate);
		   $final_data  		= array();  
		   $final_total  		= 0; 
		   $agent_name     		= array(); 
		   $agent_id     		= array();
		    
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
		    WHERE   date(details.created_at)= '".$fromdate."'  
			AND headers.distributors_id in (".$distributor.") 
			AND headers.warehouse_id in (".$warehouse.")
			AND details.material_id in (".$material.")  
			AND DATE(details.created_at)  
			AND details.efris_posted = '0'
		    group by details.material_id ORDER BY material_id DESC");
		 
			//dd($get_data);
		 	$get_data_load = DB::select("SELECT load_requests.material_id, 
				SUM(load_requests.base_qty) as issue_qty,  
				DATE(load_requests.created_at) as created_at  
				FROM `tbl_route_salesmanload_details` as load_requests    
				LEFT JOIN tbl_route_salesmanload_header as header on load_requests.header_id = header.id
				WHERE   date(load_requests.created_at) ='".$fromdate."'				 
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
					
					WHERE   date(stk_adjust.created_at)= '".$fromdate."' 
					AND header.warehouse_id in (".$warehouse.") 
					AND stk_adjust.material_id in (".$material.")  
					AND header.ura_stock_type =101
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
					 
				     WHERE   date(stk_adjust.created_at) ='".$fromdate."' 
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
					 
				     WHERE   date(dl_delivery.created_at) ='".$fromdate."' 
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
				
				WHERE   date(return_d.created_at)= '".$fromdate."'  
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
		    	 WHERE   date(grn_details.created_at)= '".$fromdate."' 
					AND header.distributor_id in (".$distributor.") 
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
				   
			  <th style='min-width:130px; text-align:left; font-size:13px;' class='text-left'> Material Code</th>
			  <th style='min-width:290px; text-align:left; font-size:13px;' class='text-left'> Material Name</th> 
			  <th style='min-width:80px; text-align:left; font-size:13px;' class='text-left'> UOM</th>  
			  <th style='min-width:100px; text-align:right; font-size:13px;' class='text-right'> Opening Qty</th>  
			    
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



			foreach($get_data as $key=> $row) 
			{

				$ctn=0; 
				$ctn_rem=0; 
				$dzn=0; 
				$dzn_rem=0; 
				$pcs=0; 


				/* dd($load_array,$pos_stock_adj_arr,$neg_stock_adj_array,$delivery_array,$return_array,$grn_array); */

				$get_packing_size=DB::table('tbl_material_uom')->where("material_id",$row->material_id)->where("uom_id",1)->first();


			   $grn=(isset($grn_array[$row->material_id]) ? $grn_array[$row->material_id]:0 );
			   $stock_pos=(isset($pos_stock_adj_arr[$row->material_id]) ? $pos_stock_adj_arr[$row->material_id] :0 );
			   $rtn_good=(isset($return_array[$row->material_id]) ? $return_array[$row->material_id] :0 );

			   $deliveryqty=(isset($delivery_array[$row->material_id]) ? $delivery_array[$row->material_id] :0 );
			   $stock_neg=(isset($neg_stock_adj_array[$row->material_id]) ? $neg_stock_adj_array[$row->material_id] :0 );
               $opening_qty=(isset($row->opening_qty) ? $row->opening_qty :0 );
			   $receipt_qty=$grn+$stock_pos+$rtn_good;
			   $issued_qty=$deliveryqty+$stock_neg;


			   $closing_qty=($opening_qty+$receipt_qty)-$issued_qty;

			   $ctn=intval($closing_qty/$get_packing_size->packing_size);

				$ctn_rem=intval($closing_qty%$get_packing_size->packing_size);

				if($ctn_rem>=12){
					$dzn=intval($ctn_rem/12);
					$dzn_rem=intval($ctn_rem%12);
					$pcs=$dzn_rem;
				}else{
					$pcs=$ctn_rem;

				}

			//    $final_data['material_code'][$key]  			= 	$row->material_code;
			//    $final_data['material_name'][$key]  			= 	$row->material_name ;
			//    $final_data['unit_notation'][$key]  			= 	$row->unit_notation ;
			//    $final_data['unite_price'][$key]  			= 	$row->unite_price ;
			//    $final_data['opening_qty'][$key]   		    = 	$opening_qty;
			//    $final_data['ricipt_qty'][$key]   			= 	$receipt_qty;
			//    $final_data['issue_qty'][$key]   			= 	$issued_qty;
			//    $final_data['closing_qty'][$key]   			= 	$closing_qty;
			//    $final_data['packing_sizes'][$key]   	    = 	$get_packing_size->packing_size;

			//    $final_data['ricipt_qty'][$key]   			= 	(isset($get_data_grn[$key]->ricipt_qty) ? $get_data_grn[$key]->ricipt_qty : 0);
			//    $final_data['issue_qty'][$key]   			= 	(isset($get_data_load[$key]->issue_qty) ? $get_data_load[$key]->issue_qty : 0);
			


			   $html .= "<tr>
			   <td class='font-weight-bold  text-left' style='font-size:13px;'>".$row->material_code."</td>
			   <td class='font-weight-bold  text-left' style='font-size:13px;'>".$row->material_name."</td> 
			   <td class='font-weight-bold  text-left' style='font-size:13px;'>".$row->unit_notation."</td>  
			    <td class='font-weight-bold  text-right' style='font-size:13px;'>".number_format($opening_qty)."</td> 
			      ";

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
 
		public function stock_ledger_report_exports(Request $request)
		{    

			$final_data  		= array();  
			$final_total  		= 0; 
			$agent_name     		= array(); 
			$agent_id     		= array();
			 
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
			 DATE(details.created_at) as created_at ,
			 details.header_id as details_header_id
			  
			 FROM `tbl_stock_ledger_details` as details     
			 LEFT JOIN tbl_stock_ledger_header as header on details.header_id = header.id
			 LEFT JOIN tbl_stock_ledger_header as headers on details.header_id = headers.id
			  LEFT JOIN tbl_material_master as material on details.material_id = material.id
			 LEFT JOIN tbl_warehouse as warehouse on header.warehouse_id = warehouse.id 
			 LEFT JOIN tbl_unit_of_measurement as uom on details.uom_id = uom.id
			 WHERE   date(details.created_at) = '".$request->fromdate1."' 
			 AND headers.distributors_id in (".$request->distributor1.") 
			 AND headers.warehouse_id in (".$request->warehouse1.")
			 AND details.material_id in (".$request->material_id1.")  
			 AND DATE(details.created_at) 
			 AND details.efris_posted = '0' 
			 group by details.material_id ORDER BY material_id DESC");
		  
			 
			  $get_data_load = DB::select("SELECT load_requests.material_id, 
				 SUM(load_requests.base_qty) as issue_qty,  
				 DATE(load_requests.created_at) as created_at  
				 FROM `tbl_route_salesmanload_details` as load_requests    
				 LEFT JOIN tbl_route_salesmanload_header as header on load_requests.header_id = header.id
				 WHERE   date(load_requests.created_at) = '".$request->fromdate1."' 
				 AND header.warehouse_id in (".$request->warehouse1.") 
				 AND load_requests.material_id in (".$request->material_id1.")  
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
					 
					 WHERE   date(stk_adjust.created_at) = '".$request->fromdate1."'  
					 AND header.warehouse_id in (".$request->warehouse1.") 
					 AND stk_adjust.material_id in (".$request->material_id1.")  
					 AND header.ura_stock_type =101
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
					  
					  WHERE   date(stk_adjust.created_at) = '".$request->fromdate1."'
					   AND header.warehouse_id in (".$request->warehouse1.") 
					   AND stk_adjust.material_id in (".$request->material_id1.")  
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
					  
					  WHERE   date(dl_delivery.created_at)= '".$request->fromdate1."' 
					   AND header.warehouse_id in (".$request->warehouse1.") 
					   AND dl_delivery.material_id in (".$request->material_id1.")  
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
				 
				 WHERE   date(return_d.created_at)= '".$request->fromdate1."' 
				 AND header.warehouse_id in (".$request->warehouse1.") 
				 AND return_d.material_id in (".$request->material_id1.")  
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
				  WHERE   date(grn_details.created_at) = '".$request->fromdate1."'  
					 AND header.distributor_id in (".$request->distributor1.") 
					 AND header.warehouse_id in (".$request->warehouse1.") 
					 AND grn_details.material_id in (".$request->material_id1.")  
					 group by grn_details.material_id ORDER BY material_id DESC");
				
				 $grn_array = array();
 
				 foreach($get_data_grn as  $key=>$loadDetails){
	 
					 $grn_array[$loadDetails->material_id]=$loadDetails->ricipt_qty;
	 
				 }
					 
		  
		  $final_opening = array();
 
			 foreach($get_data as $key=> $stock_sync) 
			 {
				//dd($stock_sync->material_id);  
				 $ctn=0; 
				 $ctn_rem=0; 
				 $dzn=0; 
				 $dzn_rem=0; 
				 $pcs=0; 
 
 
				 /* dd($load_array,$pos_stock_adj_arr,$neg_stock_adj_array,$delivery_array,$return_array,$grn_array); */
 
				 $get_packing_size=DB::table('tbl_material_uom')->where("material_id",$stock_sync->material_id)->where("uom_id",1)->first();
 
 
				$grn=(isset($grn_array[$stock_sync->material_id]) ? $grn_array[$stock_sync->material_id]:0 );
				$stock_pos=(isset($pos_stock_adj_arr[$stock_sync->material_id]) ? $pos_stock_adj_arr[$stock_sync->material_id] :0 );
				$rtn_good=(isset($return_array[$stock_sync->material_id]) ? $return_array[$stock_sync->material_id] :0 );
 
				$deliveryqty=(isset($delivery_array[$stock_sync->material_id]) ? $delivery_array[$stock_sync->material_id] :0 );
				$stock_neg=(isset($neg_stock_adj_array[$stock_sync->material_id]) ? $neg_stock_adj_array[$stock_sync->material_id] :0 );
				$opening_qty=(isset($stock_sync->opening_qty) ? $stock_sync->opening_qty :0 );
				$receipt_qty=$grn+$stock_pos+$rtn_good;
				$issued_qty=$deliveryqty+$stock_neg;
 
 
				$closing_qty=($opening_qty+$receipt_qty)-$issued_qty;
 
				$ctn=intval($closing_qty/$get_packing_size->packing_size);
 
				 $ctn_rem=intval($closing_qty%$get_packing_size->packing_size);
 
				 if($ctn_rem>=12){
					 $dzn=intval($ctn_rem/12);
					 $dzn_rem=intval($ctn_rem%12);
					 $pcs=$dzn_rem;
				 }else{
					 $pcs=$ctn_rem;
 
				 }
				 $current = Carbon::now()->format('Y-m-d'); 
				 if($stock_sync->uom_id=='1'){
                    $uom_ura = 'CT' ;
                }
                if($stock_sync->uom_id=='2'){
                    $uom_ura = 'DZN' ;
                }
                if($stock_sync->uom_id=='3'){
                    $uom_ura = "PP" ; 
                }

				//dd($stock_sync->material_id,$key);
			if($stock_sync->material_id  && $opening_qty > 0){
				 
			 $itemdetails[] = array( "commodityGoodsId" => "","goodsCode" => "$stock_sync->material_code","measureUnit" => "$uom_ura","quantity" => "$opening_qty","unitPrice" => "$stock_sync->unite_price","remarks" => "remark","fuelTankId" => "","lossQuantity" => "10","originalQuantity" => "110");
			 // dd($itemdetails); 
			}
			//dd($stock_sync->material_id,$key);
			//$count = count($itemdetails);  
				 
			$goodsUpload = array("goodsStockIn" => array("operationType" => "101","supplierTin" => "","supplierName" => "stock in warehouse","adjustType" => "","remarks" => "demo","stockInDate" => "$current","stockInType" => "101","productionBatchNo" => "","productionDate" => "","branchId" => "","invoiceNo" => "","isCheckBatchNo" => "0","rollBackIfError" => "0","goodsTypeCode" => "101"),"goodsStockInItem" => $itemdetails );  
		 
		   $result = $this->make_post("T131", $goodsUpload);		 
		
			$resp = json_decode($result); 
		   // dd($resp);
			if($resp > 0){
			   DB::table('tbl_stock_ledger_details')  
				   ->where('tbl_stock_ledger_details.header_id','=', $stock_sync->details_header_id)
				   ->where('tbl_stock_ledger_details.material_id', $stock_sync->material_id)
				   ->update(['efris_posted' => '1' ]); 
		  //  dd($stock_sync->material_id);  
				//return redirect(route('sync_efris_stock_ledger'))->with('successMessage','EFRIS Stock adjusment successfully');
			   }  else
			   {
				   $error_store=array
				 (
				  'enterface_code'     => 'T131',
				  'error_massege'      => $result,
				  'tin_no'             => '1015520022',
				 );
					DB::table('tbl_efris_log_dashboard')->insert($error_store);     
					return redirect(route('sync_efris_stock_ledger'))->with('successMessage', $result);
			   }   
			
			 }
			/*  $count = count($itemdetails);  
				 
			 $goodsUpload = array("goodsStockIn" => array("operationType" => "101","supplierTin" => "","supplierName" => "stock in warehouse","adjustType" => "","remarks" => "demo","stockInDate" => "$current","stockInType" => "101","productionBatchNo" => "","productionDate" => "","branchId" => "","invoiceNo" => "","isCheckBatchNo" => "0","rollBackIfError" => "0","goodsTypeCode" => "101"),"goodsStockInItem" => $itemdetails );  
			// dd($goodsUpload);
			$result = $this->make_post("T131", $goodsUpload);		 
		 
			 $resp = json_decode($result); 
			// dd($resp);
			 if($resp > 0){
				DB::table('tbl_stock_ledger_details')  
					->where('tbl_stock_ledger_details.header_id','=', $row->header_id)
					->where('tbl_stock_ledger_details.material_id','=', $row->material_id)
					->update(['efris_posted' => '1' ]); 
			// dd($resp);  
				 return redirect(route('sync_efris_stock_ledger'))->with('successMessage','EFRIS Stock adjusment successfully');
				}  else
				{
					$error_store=array
				  (
				   'enterface_code'     => 'T131',
				   'error_massege'      => $result,
				   'tin_no'             => '1015520022',
				  );
					 DB::table('tbl_efris_log_dashboard')->insert($error_store);     
					 return redirect(route('sync_efris_stock_ledger'))->with('successMessage', $result);
				}    */
				return redirect(route('sync_efris_stock_ledger'))->with('successMessage','EFRIS Stock adjusment successfully');
			  
		} 



		public function make_post($interfaceCode, $content)
		{  
			 $deviceNo = "1015520022_01";
			 $data =  $this->fetchData();
			 $aesKey =  $this->getAESKey();
	
			 $json_content = json_encode($content); //request to get
			  //dd( $json_content);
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