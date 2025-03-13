<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\CustomerModel;
use App\Models\CustomerTypeModel;
use App\Models\WarehouseModel;
use App\Exports\CompanySalesByVolumeReportExport;
 
class CompanySalesByVolumeReportController extends Controller
  {
    public function list() 
	 {	 
		$role=login_role_info();
		 
		$distribution_type =CustomerTypeModel::Where('id','!=', '1')->where('status', '=', 'active')->get();
		if($role->is_route_access==1)
		 { 
		  $warehouseIds = explode(',', $role->warehouse_id);
		  $warehouse=WarehouseModel::whereIn('id', $warehouseIds)->where('status', 'active')->orderByDesc('id')->get();
		 }
		else
		 {
		  $warehouse =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type', [0,1])->OrderByDesc('id')->get();
		 }  
 
		return view('Report.company.company_report_list_sales_by_volume',compact('distribution_type','warehouse'));  
	}
 
	//Getting customer
	public function get_customer($customer_type)
	 { 
		 
		$customer =CustomerModel::whereIn('customer_type',explode(",",$customer_type))->where('status', '=', 'active')->orderBy('id','desc')->get(); 
		 
	    ?>
	      <option value=""> </option>
	      <option value="<?php echo $customer->pluck('id')->implode(',') ?>" >Select All</option>
		<?php 
	   foreach($customer as $customer_name)
		 {
		   ?>
			 <option value="<?php echo $customer_name->id ?>"  ><?php echo $customer_name->customer_code.' - '.$customer_name->customer_name  ?></option>	
		  <?php		
		 }
	    
	 }
  
	public function get_report($order_type,$customer,$warehouse,$fromdate,$todate) 
	{ 
	      
		if($order_type==3){ 
		  
		$query = DB::table('tbl_company_invoice_header as header')
			->leftJoin('tbl_company_invoice_details as detail', 'header.id', '=', 'detail.header_id')
			->leftJoin('tbl_currency_type', 'header.currency', '=', 'tbl_currency_type.id')
			->leftJoin('tbl_customer as customer', 'header.customer', '=', 'customer.id')
			->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
			->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id')
			->select(
				'detail.id as id',
				'detail.material_id as material_id',
				'material.material_code as mcode',
				'material.material_name as mname',
				'header.created_at',
				'header.customer as for_customer',
				'uom.unit_notation as unit_notation',
				'detail.base_qty as qty'
			)
			->selectRaw('SUM(detail.base_qty) as quantity')
			->where('header.customer_type', '1');
			if ($fromdate) {
				$query->whereDate('header.created_at', '>=', $fromdate);
			}
			if ($todate) {
				$query->whereDate('header.created_at', '<=', $todate);
			}
			if ($customer) {
				$query->whereIn('header.customer', explode(",", $customer));
			}
			$get_data1 =$query->groupBy('detail.material_id')->get();
			 
		} //Order Type 1 condition close  
		
		else if($order_type == 1){
		   
			$query = DB::table('tbl_invoice_verification_header as header')
				->leftJoin('tbl_invoice_verification_details as detail', 'header.id', '=', 'detail.header_id')
				->leftJoin('tbl_currency_type', 'header.currency_id', '=', 'tbl_currency_type.id')
				->leftJoin('tbl_warehouse as warehouse', 'header.warehouse_id', '=', 'warehouse.id')
				->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
				->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id')
				->select(
					'detail.id as id',
					'detail.material_id as material_id',
					'material.material_code as mcode',
					'material.material_name as mname',
					'header.created_at',
					'header.distributor_id as for_customer',
					'uom.unit_notation as unit_notation',
					'detail.base_qty as qty'
				)
				->selectRaw('SUM(detail.base_qty) as quantity')
				->where('header.order_type', '1');
				if ($fromdate) {
					$query->whereDate('header.created_at', '>=', $fromdate);
				}
				if ($todate) {
					$query->whereDate('header.created_at', '<=', $todate);
				}
				if ($warehouse) {
					$query->whereIn('header.warehouse_id', explode(",", $warehouse));
				}
				if ($customer) {
					$query->whereIn('header.distributor_id', explode(",", $customer));
				}
				$get_data1 =$query->groupBy('detail.material_id')->get();
 
		} // distributor filter End
		
		else{
			 
		$query1 = DB::table('tbl_company_invoice_header as header')
			->leftJoin('tbl_company_invoice_details as detail', 'header.id', '=', 'detail.header_id')
			->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
			->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id')
			->select(
				'detail.id as id',
				'detail.material_id as material_id',
				'material.material_code as mcode',
				'material.material_name as mname',
				'header.created_at',
				'header.customer as for_customer',
				'uom.unit_notation as unit_notation',
				'detail.base_qty as qty'
			)
			->where('header.customer_type', '1'); 
			if ($fromdate) {
				$query1->whereDate('header.created_at', '>=', $fromdate);
			}
			if ($todate) {
				$query1->whereDate('header.created_at', '<=', $todate);
			}
            if ($customer) {
				$query1->whereIn('header.customer', explode(",", $customer));
			}
			$query1->groupBy('material_id');

			$query2 = DB::table('tbl_invoice_verification_header as header')
				->leftJoin('tbl_invoice_verification_details as detail', 'header.id', '=', 'detail.header_id')
				->leftJoin('tbl_material_master as material', 'detail.material_id', '=', 'material.id')
				->leftJoin('tbl_unit_of_measurement as uom', 'detail.uom', '=', 'uom.id')
				->select(
					'detail.id as id',
					'detail.material_id as material_id',
					'material.material_code as mcode',
					'material.material_name as mname',
					'header.created_at',
					'header.distributor_id as for_customer',
					'uom.unit_notation as unit_notation',
					'detail.base_qty as qty'
				)
				->where('header.order_type', '1');
				if ($fromdate) {
					$query2->whereDate('header.created_at', '>=', $fromdate);
				}
				if ($todate) {
					$query2->whereDate('header.created_at', '<=', $todate);
				}
				if ($customer) {
					$query2->whereIn('header.distributor_id', explode(",", $customer));
				}
				$query2->groupBy('material_id');
				$get_data1 =$query1->union($query2)->get();	  
               
		} // Select All Order Type

		$html = "<table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
			<thead class='bg-secondary text-white'> 	
			<tr style='color: white; background-color: #00000f;'>
		 
			<th style='min-width:250px;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
			<th style='min-width:350px;' class='text-justify tfont-weight-bold  text-left'>Material Name</th>
			<th style='min-width:200px;' class='text-justify tfont-weight-bold  text-left'>Unit</th>
			<th style='min-width:100px;' class='text-justify tfont-weight-bold  text-right'>Quantity</th> </tr>"; 
			$i=4;     
			$count=count($get_data1);	
			if($count<1)
			{
			$html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
			}
			else
			{
			$html .= "</thead>
			<tbody>";
			$final_total=0;
			foreach($get_data1 as $key=>$details)
			{ 
					$model  = $details->qty > 0  ? "modal" : "";
				    $data_target  = $details->qty > 0  ? "#myModal_sales" : "";
				    $class= $details->qty > 0  ? "customer_modal" : "";
  
					$html .= "<tr data-toggle=".$model." data-target=".$data_target." class='font-weight-bold  text-right ".$class."' data-agent-id=".$details->material_id." >
					<td class='font-weight-bold  text-left'>".$details->mcode."</td>
					<td class='font-weight-bold  text-left'>".$details->mname."</td> 
					<td class='font-weight-bold  text-left'>".$details->unit_notation."</td>
					<td class='font-weight-bold  text-right'>".number_format($details->qty)."</td> 
					</tr>";
					$final_total += $details->qty;
			} 
			
			$class1=  "material_quantity_modal";
			$data_target  = "#myModal_sales";
			$html .="<tr data-toggle=".$model."  data-target=".$data_target." class='font-weight-bold  text-right ".$class1."'> 
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right' colspan='3'>Total</th>
			<th style='width:18%; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total)."</th> 
			</tr> 
			</tfoot> 
			</tbody>
			</table>"; 
			}
			$return['html'] = $html;
			echo json_encode($return);die; 
			
	} 
	
	public function get_report_pop($fromdate,$todate,$material_id,$customer,$flag) 
	   { 
	   
	   if($flag==3){
		  
			$query2 = DB::table('tbl_company_invoice_details as d')
				->leftJoin('tbl_company_invoice_header as h', 'd.header_id', '=', 'h.id')
				->leftJoin('tbl_material_master as item', 'd.material_id', '=', 'item.id')
				->select(
					'item.material_name',
					'item.material_code as mat_code',
					'item.id',
					DB::raw('DATE(h.created_at) as created_date'),
					'h.customer_type',
					DB::raw('SUM(d.base_qty) as base_quantity')
				)
				->where('h.customer_type', '1');
				if ($fromdate) {
					$query2->whereDate('h.created_at', '>=', $fromdate);
				}
				if ($todate) {
					$query2->whereDate('h.created_at', '<=', $todate);
				}
				if ($customer) {
					$query2->whereIn('h.customer', explode(",", $customer));
				}
				if ($material_id) {
					$query2->where('item.id',$material_id);
				}
			 $get_sales_material_wise = $query2->groupBy('item.id', DB::raw('DATE(h.created_at)'))->orderBy(DB::raw('DATE(h.created_at)'))->get();

			foreach($get_sales_material_wise as $row) {
					$temp_date = date('Y-m-d', strtotime($row->created_date));
					$item_name = $row->mat_code .' - '.$row->material_name;
					$final_data_base[$temp_date]  = $row->base_quantity;
					
				}  
            }
			else if($flag==1){
			//    $get_sales_material_wise = DB::select("SELECT  item.material_name,item.material_code as mat_code,item.id,DATE(h.created_at) as created_date,
			// 			SUM(d.base_qty) as base_quantity
			// 			FROM `tbl_invoice_verification_details` as d
			// 			left join tbl_invoice_verification_header
			// 			as h on d.header_id=h.id 
			// 			LEFT JOIN tbl_material_master as item on d.material_id=item.id
						
			// 			WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND h.order_type='1' AND item.id= ".$material_id." group by item.id,DATE(h.created_at) ORDER BY DATE(h.created_at)");
		      // dd($get_sales_material_wise);  
			  $query2 = DB::table('tbl_invoice_verification_details as d')
					->leftJoin('tbl_invoice_verification_header as h', 'd.header_id', '=', 'h.id')
					->leftJoin('tbl_material_master as item', 'd.material_id', '=', 'item.id')
					->select(
						'item.material_name',
						'item.material_code as mat_code',
						'item.id',
						DB::raw('DATE(h.created_at) as created_date'),
						DB::raw('SUM(d.base_qty) as base_quantity')
					)
					->where('h.order_type', '1');
					if ($fromdate) {
						$query2->whereDate('h.created_at', '>=', $fromdate);
					}
					if ($todate) {
						$query2->whereDate('h.created_at', '<=', $todate);
					}
					if ($material_id) {
						$query2->where('item.id',$material_id);
					}
			    $get_sales_material_wise = $query2->groupBy('item.id', DB::raw('DATE(h.created_at)'))->orderBy(DB::raw('DATE(h.created_at)'))->get();
  
				foreach($get_sales_material_wise as $row) {
						$temp_date = date('Y-m-d', strtotime($row->created_date));
						$item_name = $row->mat_code .' - '.$row->material_name;
						$final_data_base[$temp_date]  = $row->base_quantity;
				}
            }   
			else{
				  
			   $get_sales_material_wise = DB::select("SELECT 
			 details_data.material_id,
			 details_data.mcode,
			 details_data.mname,
			 DATE(details_data.created_at) as created_at,
			 details_data.for_customer,
			 details_data.unit_notation,
		     SUM(details_data.qty) as qty
			 FROM
			 (SELECT detail.id as id ,material.id as ids,detail.material_id as material_id, material.material_code as mcode, material.material_name as mname , header.created_at as created_at , header.customer as for_customer, uom.unit_notation as unit_notation, detail.base_qty as qty FROM `tbl_company_invoice_header` as header LEFT JOIN tbl_company_invoice_details as detail on header.id = detail.header_id LEFT JOIN tbl_material_master as material on detail.material_id = material.id LEFT JOIN tbl_unit_of_measurement as uom on detail.uom = uom.id Where header.customer in (".$customer.") AND header.customer_type='1' 
				UNION
			SELECT detail.id as id,material.id as ids ,detail.material_id as material_id, material.material_code as mcode, material.material_name as mname, header.created_at as created_at , header.distributor_id as for_customer, uom.unit_notation as unit_notation,detail.base_qty as qty FROM `tbl_invoice_verification_header` as header LEFT JOIN tbl_invoice_verification_details as detail on header.id = detail.header_id LEFT JOIN tbl_material_master as material on detail.material_id = material.id LEFT JOIN tbl_unit_of_measurement as uom on detail.uom = uom.id Where header.distributor_id in (".$customer.") AND header.order_type='1')
			
			
			as details_data WHERE date(details_data.created_at) >= '".$fromdate."' AND  date(details_data.created_at) <= '".$todate."' AND details_data.ids= ".$material_id."  group by details_data.ids,DATE(details_data.created_at) ORDER BY DATE(details_data.created_at)");  
		           
		   
		  foreach($get_sales_material_wise as $row) {
                $temp_date = date('Y-m-d', strtotime($row->created_at));
                $item_name = $row->mcode .' - '.$row->mname;
                $final_data_base[$temp_date]  = $row->qty;
				
            }
            }
             
			$html = "<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		
		  <thead class='text-white'> 
            <tr style='background-color: #00000f;'>
             <th colspan='2' class='text-center'> ".ucfirst($item_name)." </th>
           </tr>
           <tr style='background-color: #00000f;'>
            <th> Date </th>
            <th>Total Item Sales</th>
           </tr>
           </thead>
           <tbody>";
            $current_date   = date('Y-m-d');
            $first_date     = date($fromdate);
            $last_date      = date($todate);
			$base_item_sales  = 0; 
			while($first_date <= $last_date) {
                $date_sale_base  = isset($final_data_base[$first_date]) ? $final_data_base[$first_date] : 0;
				$base_item_sales +=$date_sale_base;
				if($date_sale_base!=0)
				  {
                $html .= "
                           <tr>
                                <td>".date('d M y', strtotime($first_date))."</td>
                                <td>".number_format($date_sale_base)."</td>
                            <tr>
                        ";
				  }	 

                $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));        
            }
			$html .= "
                           <tr>
                               <th class='text-center'>Total</th>
                               <th colspan='2'>".number_format($base_item_sales)."</th>
                            <tr>";
							
			$html .= "
                    </tbody>
                </table>";
		    $return['html'] = $html;
           echo json_encode($return);die;
		}
		
		
		public function get_material_quantity_company_report_pop($fromdate, $todate , $customer ,$flag)
	 {
		
		$agent_name     = array();  
		$agent_id     = array();
        $final_data = array(); 
			    if($flag==3){
					 
			 $get_sales_material_wise = DB::select("SELECT 
			 SUM(d.base_qty) as base_quantity,
			 item.material_name,item.id,item.material_code as mat_code,DATE(h.created_at) as created_date FROM `tbl_company_invoice_details` as d
			 left join tbl_company_invoice_header as h on d.header_id=h.id 
			 LEFT JOIN tbl_material_master as item on d.material_id=item.id
			 
			 WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND h.customer_type='1' AND h.customer in (".$customer.")
			 group by item.id,DATE(h.created_at)
			 ORDER BY DATE(h.created_at) DESC");
		   //dd($get_sales_material_wise);
			 foreach($get_sales_material_wise as $row) 
			   {
				$final_data['item'][$row->id]  = $row->mat_code.' - '.$row->material_name;
				  if(isset($final_data['alter'][$row->id]))
					{
					   $final_data['base'][$row->created_date][$row->id]   += $row->base_quantity;
					}
				  else
					{
					 $final_data['base'][$row->created_date][$row->id]   = $row->base_quantity;	
				    }
			   } 
			   } 
			   else if($flag==1){
		 
			   
			 $get_sales_material_wise = DB::select("SELECT 
			 SUM(d.base_qty) as base_quantity,
			 item.material_name,item.id,item.material_code as mat_code,DATE(h.created_at) as created_date FROM `tbl_invoice_verification_details` as d
			 left join tbl_invoice_verification_header as h on d.header_id=h.id 
			 LEFT JOIN tbl_material_master as item on d.material_id=item.id
			 
			 WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND h.order_type='1' AND h.distributor_id in (".$customer.") 
			 group by item.id,DATE(h.created_at)
			 ORDER BY DATE(h.created_at) DESC");
		    // dd($get_sales_material_wise);
			 foreach($get_sales_material_wise as $row) 
			   {
				$final_data['item'][$row->id]  = $row->mat_code.' - '.$row->material_name;
				  if(isset($final_data['alter'][$row->id]))
					{
					   $final_data['base'][$row->created_date][$row->id]   += $row->base_quantity;
					}
				  else
					{
					 $final_data['base'][$row->created_date][$row->id]   = $row->base_quantity;	
				    }
			   } 
			   }
			   
			   else{
				  
			   $get_sales_material_wise = DB::select("SELECT 
			 details_data.material_id,
			 details_data.mcode,
			 details_data.mname,
			 DATE(details_data.created_at) as created_at,
			 SUM(details_data.qty) as qty
			 FROM
			 (SELECT detail.id as id ,material.id as ids,detail.material_id as material_id, material.material_code as mcode, material.material_name as mname , header.created_at as created_at , detail.base_qty as qty FROM `tbl_company_invoice_header` as header LEFT JOIN tbl_company_invoice_details as detail on header.id = detail.header_id LEFT JOIN tbl_material_master as material on detail.material_id = material.id LEFT JOIN tbl_unit_of_measurement as uom on detail.uom = uom.id Where header.customer in (".$customer.") AND header.customer_type='1'
				UNION
			SELECT detail.id as id,material.id as ids ,detail.material_id as material_id, material.material_code as mcode, material.material_name as mname, header.created_at as created_at ,detail.base_qty as qty FROM `tbl_invoice_verification_header` as header LEFT JOIN tbl_invoice_verification_details as detail on header.id = detail.header_id LEFT JOIN tbl_material_master as material on detail.material_id = material.id LEFT JOIN tbl_unit_of_measurement as uom on detail.uom = uom.id Where header.distributor_id in (".$customer.") AND header.order_type='1')
			
			
			as details_data WHERE date(details_data.created_at) >= '".$fromdate."' AND  date(details_data.created_at) <= '".$todate."'  group by details_data.ids,DATE(details_data.created_at) ORDER BY DATE(details_data.created_at)");  
		          //  dd($get_sales_material_wise);     
		   
		   foreach($get_sales_material_wise as $row) 
			   {
				$final_data['item'][$row->material_id]  = $row->mcode.' - '.$row->mname;
				  if(isset($final_data['alter'][$row->material_id]))
					{
					   $final_data['base'][$row->created_at][$row->material_id]   += $row->qty;
					}
				  else
					{
					 $final_data['base'][$row->created_at][$row->material_id]   = $row->qty;	
				    }
			   } 
            }
			
			 $first_date     = date($fromdate);
			 $last_date      = date($todate);
			 $date1=date_create($fromdate);
             $date2=date_create($todate);

             $diff=date_diff($date1,$date2);
		     $colspan        =  $diff->format("%a"); 
		     $colspan = $colspan+3;
		    
		
			 $html ="<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		     <thead class='bg-secondary text-white'>
			
		    <tr style='height: 56px; background-color: #00000f; color: white;'>
		    <th style='min-width: 350px;' class='text-justify text-center'>Material</th>";
			while($first_date <= $last_date)
				{
                 $html .="<th style='min-width: 130px;' class='text-justify text-center'>".date('d M y', strtotime($first_date))."</th>";
				 $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));   
                }
				// for total material sales
				$html .="<th style='min-width: 130px;' class='text-justify text-center'>Total Sales</th>   
						</tr>
					</thead>
				    <tbody>"; 
				 $total_alter_sales = array();
				 $total_base_sales  = array();
				 foreach($final_data['item'] as $item_id => $item_name) 
					 {
					  $total_item_alter   = 0;
					  $html .="<tr><td class='font-weight-bold  text-left'>".$item_name."</td>";
					  $first_date = date($fromdate);
					  $alter_item_sales = 0;
					  $base_item_sales  = 0;
					  while($first_date <= $last_date)
						 {
						   if (!isset($total_base_sales[$first_date])) {
							$total_base_sales[$first_date] = 0;}
							
							$base_item_count = isset($final_data['base'][$first_date][$item_id]) ? $final_data['base'][$first_date][$item_id] : 0;
							 
							$total_base_sales[$first_date]    += $base_item_count;
							$base_item_sales +=$base_item_count;
                            $html .="<td class='font-weight-bold  text-right'>".number_format($base_item_count)."</td>";
							  $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
						 }
					$html .="<th class='font-weight-bold  text-right'>".number_format($base_item_sales)."</th></tr>";
								 
				  }
					$html .="<tbody><tfoot><tr><th class='font-weight-bold text-left'>Total Sales</th>"; 
						
						$first_date     = date($fromdate);
						$total_item_alter_sales    = 0;
						$total_item_base_sales     = 0;
					    while($first_date <= $last_date) 
							{
							$item_total_alter_sales = isset($total_alter_sales[$first_date]) ? $total_alter_sales[$first_date] : 0;
							$item_total_base_sales  = isset($total_base_sales[$first_date]) ? $total_base_sales[$first_date] : 0;
							$total_item_base_sales  += $item_total_base_sales;
							
							$html .="<th class='font-weight-bold  text-right'>". number_format($item_total_base_sales)."</th>";
							$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
							}
                        $html .="<th class='font-weight-bold  text-right'>".number_format($total_item_base_sales)."</th></tr>";
					
					 $html .="<tfoot></table>";		
		      $return['html'] = $html;
              echo json_encode($return);die;	

	  } 
	
	public function export(Request $request){

		
        return Excel::download(new CompanySalesByVolumeReportExport($request->fromdate1,$request->todate1,$request->order_type1,$request->customer1,$request->warehouse1), 'company_sales_by_volume_report.xlsx'); 
	}
	 
}

