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
class CustomerLedgerReportController extends Controller
{
  
   public function list()
	{
		$role=login_role_info();
       
		if($role->is_route_access==1)
		{	
	        $get_distributor =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',2)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->distributor_id));
		}else{

			$get_distributor =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',2)->where('status', '=', 'active'); 
		 
		}
	 
	  foreach($get_distributor as $key=> $get_distributors){ 
		  $get_distributored[$key] = $get_distributors->id;  
	 	}
	 
	    $get_distributorId = implode(",",$get_distributored);  
		$type=['0','1','2','4'];
		$warehouse =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type',$type)->get();
        
        foreach($warehouse as $key=> $warehouses){ 
		  $warehouseed[$key] = $warehouses->id;  
	 	}
	 
	    $warehouseId = implode(",",$warehouseed); 

		return view('Report.customer_ledger_report_list',compact('get_distributor' ,'get_distributorId','warehouse','warehouseId'));  
	}
	
	public function get_warehouse($get_distributor){
		 	$i = explode(",",$get_distributor); 
	         $warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active')->whereIn('distributor',$i)->where('warehouse_type', '=', 1);
	    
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
		<option  value="">     </option> 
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
	
	
	  public function get_warehoue_customer($all_warehouse) 
	{
	   
		 $data = explode(',',$all_warehouse);  
		   $routes =RouteModel::all()->sortByDesc('id')->where('status', '=', 'active')->whereIn('warehouse_id',$data); 
		  
		 $route_id=array();
		foreach($routes as $route){
			
			    $route_id[]=$route->id;
				}  
	 
	 $customer =CustomerModel::all()->sortByDesc('id')->where('customer_type', '=',1)->whereIn('route_id',$route_id)->where('status', '=', 'active'); 
       	//storing id in data-value attribute 
		if(count($customer)>0){
	 
			foreach($customer as $cust){
				
				$all_customer[] = $cust->id;
			}
			$customerId=implode(",",$all_customer);
			}else{
	
				$customerId = 0;
			} 
			//	dd($customer);
		?> 
		<option  value="">     </option> 
		<?php if(count($customer) > 1){ ?> 
			<option  value="0" data-value="<?php echo $customerId ?>">Select All</option> 
		<?php }  
		foreach($customer as $material_name)
		  {
			?>
			  <option value="<?php echo $material_name->id ?>"  ><?php echo $material_name->customer_code.' - '.ucfirst($material_name->customer_name) ?></option>	
		    <?php  	   	
		  }
	 } 
	  
	  
	 public function all_customer_ledger_report(Request $request,$warehouse,$fromdate ,$todate)  
	 
	 {   
	// dd($fromdate);
		 
		// $data = explode(',',$warehouse);
		    
	     $route_w_data  = array();
	     $final_data  = array();
		 $agent_name  = array(); 
		 $agent_id    = array(); 
	 
		 $get_data = DB::select("SELECT details.id as details_id,
		    details.paid_amt ,
			details.outstanding_dr,
			details.outstanding_cr,
			details.credit_amt,
			details.invoice_no,
			header.id as header_ids,
			header.warehouse_id,
			header.distributor_id,
			route_header.warehouse_id as w_route_inv,
			route_header.invoice_number,
			DATE(details.created_at) as created_at 
			 
			FROM `tbl_company_collection_details` as details    
			LEFT JOIN tbl_company_collection_header as header on details.header_id = header.id
			LEFT JOIN tbl_route_invoice_header as route_header on header.warehouse_id = route_header.warehouse_id
			WHERE   date(details.created_at) >= '".$fromdate."'  
			AND  date(details.created_at) <= '".$todate."' 
			AND header.warehouse_id in (".$warehouse.")	
		    AND DATE(details.created_at)
		    ");
			//dd($get_data);  AND header.customer_id in (".$customer.")  
		//dd($get_data);
		 
	    foreach($get_data as $key=> $row) 
		 {
			$final_data['material_id'][$key]  			    = 	$row->m_id;
			$final_data['material_code'][$key]  			= 	$row->material_code;
			$final_data['material_name'][$key]  			= 	$row->material_name;
			$final_data['brand_name'][$key]  			    = 	$row->brand_name;
			$final_data['category_name'][$key]  			= 	$row->category_name;
			$final_data['unit_notation'][$key]  			= 	$row->unit_notation ;
		    $final_data['qty1'][$key]   				    = 	$row->qty1;
		    $final_data['return_stock1'][$key]   			= 	$row->return_stock1;
		 }
		 
	/* }
	else{
		 foreach($get_data as $key=> $row) 
		 {
			 $final_data['material_id'][$key]  			    = 	$row->m_id;
			$final_data['material_code'][$key]  			= 	$row->material_code;
			$final_data['material_name'][$key]  			= 	$row->material_name;
			$final_data['brand_name'][$key]  			    = 	$row->brand_name;
			$final_data['category_name'][$key]  			= 	$row->category_name;
			$final_data['unit_notation'][$key]  			= 	$row->unit_notation ;
		    $final_data['qty1'][$key]   						= 	$row->qty1/$row->packing_size;
		    $final_data['return_stock1'][$key]   			= 	$row->return_stock1/$row->packing_size;
		 }
		 
			 
	 
	} */
		 // dd($get_route_w);
			 $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
	       <table class='table table-bordered' id='myTable' style='width:100%;'>
	      <thead>
			   
				  <th style='min-width:150px; class='text-center'> Material Code</th>
				  <th style='min-width:150px; class='text-center'> Material Name</th>
				  <th style='min-width:150px; class='text-center'> Brand</th>
				  <th style='min-width:150px; class='text-center'> Material Group</th>
				   <th style='min-width:150px; class='text-center'> UOM</th> 
				  <th style='min-width:150px; class='text-center'> Warehouse Qty</th>
				 ";
	    $i=2;
	 foreach($agent_name as $warehouse)
		{$i++;
		$html .= "<th style='min-width:250px;   background-color: #00000f;'  class='text-justify text-center'> ".$warehouse."</th>";
		$html .= "<th style='min-width:250px;   background-color: #00000f;'  class='text-justify text-center'> Route W Bad Stock</th>";
		
			}
			/* $html .= " <th style='min-width:150px; class='text-center'> Total Qty</th>"; */
				 $html .= " <th style='min-width:150px; class='text-center'> W Bad Stock</th>";
						
			 $html .= "</tr>
			</thead>
		  <tbody>";
			  
			  $i=15;
			 $count = 0;
		  $count=count($get_data);	
		  if($count<1)
		  {
		  $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
		  }
		  else
		  { 
		  $html .= "</thead>
		  <tbody>";
		  $total_q  = array();  
		  $column_total = array();
		  $row_total = 0;
		  $sum_total = 0; 
			$total_base_sales  = array();		  
			 if($report_selection==1){
			//dd($final_data['material_id']);	 
		 	foreach($final_data['material_id'] as $mat=> $material_id ){	 
			$html .= "<tr>
			<td class='font-weight-bold  text-left'>".$final_data['material_code'][$mat]."</td>
			<td class='font-weight-bold  text-left'>".$final_data['material_name'][$mat]."</td> 
			<td class='font-weight-bold  text-left'>".$final_data['brand_name'][$mat]."</td> 
			<td class='font-weight-bold  text-left'>".$final_data['category_name'][$mat]."</td> 
			<td class='font-weight-bold  text-left'>".($final_data['unit_notation'][$mat]==1?:'Pcs')."</td> 
			
			<td class='font-weight-bold  text-right'>".$final_data['qty1'][$mat]."</td>";
			$base_item_sales  = 0;
			 
			   $alter= 0;
			 foreach($get_data1 as $key=> $route) 
		      {
			    $get_route_w = DB::select("SELECT sum(qty) as route_w_qty, sum(bad_qty) as bad_q FROM `tbl_route_warehouse_stock` 
				where item_id=".$material_id." and route_warehouse_id=".$route->id."  group by item_id ");
				if(isset($get_route_w[0])){
			     //$route_w_data[$material_id][$route->id]   = $get_route_w[0]->route_w_qty;
				//dd($get_route_w);
				 $html.= "<td class='font-weight-bold  text-right '>".$get_route_w[0]->route_w_qty."</td> ";
				  $html.= "<td class='font-weight-bold  text-right '>".$get_route_w[0]->bad_q."</td> ";
				
				}else{
					
					$html.= "<td class='font-weight-bold  text-right '>0</td> ";
					$html.= "<td class='font-weight-bold  text-right '>0</td> ";
				 }
					 
	         } 
			/* $html.= " <td class='font-weight-bold  text-right'>0</td>";  */
			$html.= " <td class='font-weight-bold  text-right'>".$final_data['return_stock1'][$mat]."</td>"; 
			}
			 }
			 else{
		foreach($final_data['material_id'] as $mat=> $material_id ){ 	 
			$html .= "<tr>
			<td class='font-weight-bold  text-left'>".$final_data['material_code'][$mat]."</td>
			<td class='font-weight-bold  text-left'>".$final_data['material_name'][$mat]."</td> 
			<td class='font-weight-bold  text-left'>".$final_data['brand_name'][$mat]."</td> 
			<td class='font-weight-bold  text-left'>".$final_data['category_name'][$mat]."</td> 
			<td class='font-weight-bold  text-left'>".($final_data['unit_notation'][$mat]==2?:'Car')."</td> 
			
			<td class='font-weight-bold  text-right'>".round($final_data['qty1'][$mat],1)."</td> 
			";
			 foreach($get_data1 as $key=> $route) 
		      {
			    $get_route_w = DB::select("SELECT sum(qty) as route_w_qty, sum(bad_qty) as bad_q, tbl_material_uom.packing_size FROM `tbl_route_warehouse_stock` 
				 LEFT JOIN tbl_material_uom on tbl_route_warehouse_stock.item_id = tbl_material_uom.material_id 
			     where item_id=".$material_id." and tbl_material_uom.uom_id = '2' and route_warehouse_id=".$route->id."  group by item_id ");
				// dd($get_route_w);
				if(isset($get_route_w[0])){
			     //$route_w_data[$material_id][$route->id]   = $get_route_w[0]->route_w_qty;
				//dd($get_route_w);
				 $html.= "<td class='font-weight-bold  text-right '>".round($get_route_w[0]->route_w_qty/$get_route_w[0]->packing_size,1)."</td> ";
				  $html.= "<td class='font-weight-bold  text-right '>".round($get_route_w[0]->bad_q/$get_route_w[0]->packing_size,1)."</td> ";
				
				}else{
					
					$html.= "<td class='font-weight-bold  text-right '>0</td> ";
					$html.= "<td class='font-weight-bold  text-right '>0</td> ";
				 }
					 
	         } 
			//$html.= "<td class='font-weight-bold  text-right'>0</td>"; 
			$html.= "<td class='font-weight-bold  text-right'>".round($final_data['return_stock1'][$mat],1)."</td>"; 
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
  
		public function distributor_stock_export(Request $request)
		{
             // dd($request);
			return Excel::download(new DistributorStockReportExport($request->distributor1,$request->warehouse1,$request->material_type1,$request->brand_id1,$request->material_id1,$request->report_selection1),'warehouse_and_r_w_stock_report.xlsx');
		}
	}
 