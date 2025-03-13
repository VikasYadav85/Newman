<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\CustomerModel;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use App\Models\MaterialMasterModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SalesByValueRouteReportExport;
use PDF;

class SalesByValueRouteReportController extends Controller
 {
    
	public function list(Request $request)
	{	
        $region =RegionTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		
          foreach($region as $key=> $reg){

            $all_region[$key] = $reg->id; 
		 
	     }
     
         $regId=implode(",",$all_region);
		
		 $material =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 
		return view('Report.sales_by_value_route_report_list',compact('region','material','regId'));  
	}
	
	 
		
   public function get_sale_by_value_subregion($region) 
	{
		//dd($region);
	  $data = explode(',',$region);
		

		$sub_region =SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$data)->where('status', '=', 'active');
		 
		if(count($sub_region)>0){
			foreach($sub_region as $subreg){
				
				$all_subregion[] = $subreg->id;
			}
			$subregId=implode(",",$all_subregion);
		}else{

			$subregId = 0;
		}

		
		?>
		<option  value="">     </option>
		<?php if(count($sub_region) > 0){ ?>
			<option  value="0" data-value="<?php echo $subregId ?>">Select All</option>
		<?php } 
		foreach($sub_region as $sub_region_name)
		  {
			?>
			  <option value="<?php echo $sub_region_name->id ?>"  ><?php echo $sub_region_name->sub_region_code.' - '.$sub_region_name->sub_region_name  ?></option>	
		    <?php  	   	
		  }
	 }
	
       public function get_sales_by_value_customer($sub_region)
	 {
		 
		$data = explode(',',$sub_region);
		$customer =CustomerModel::all()->sortByDesc('id')->whereIn('route_id',$data)->where('status', '=', 'active')->where('customer_type', '=',1);
		
		if(count($customer)>0){
			foreach($customer as $subreg){
				
				$all_customer[] = $subreg->id;
			}
			$allcustomer=implode(",",$all_customer);
		}else{

			$allcustomer = 0;
		}

		
		?>
		<option  value="">     </option>
		<?php if(count($customer) > 0){ ?>
			<option  value="0" data-value="<?php echo $allcustomer ?>">Select All</option>
		<?php } 
		foreach($customer as $customer_name)
		  {
			?>
			  <option value="<?php echo $customer_name->id ?>"  ><?php echo $customer_name->customer_code.' - '.$customer_name->customer_name  ?></option>	
		   <?php  	 	   	
		  }
	  }
     	
	 
	 public function get_route_sales_by_value($customer)
	 {
		$data = explode(',',$customer);
		
		$route =RouteModel::all()->sortByDesc('id')->whereIn('company_id',$data)->where('status', '=', 'active');
		 
		if(count($route)>0){
			foreach($route as $routedata){
				
				$all_route[] = $routedata->id;
			}
			$allroute=implode(",",$all_route);
		}else{

			$allroute = 0;
		}

		
		?>
		<option  value="">     </option>
		<?php if(count($route) > 0){ ?>
			<option  value="0" data-value="<?php echo $allroute ?>">Select All</option>
		<?php } 
		foreach($route as $route_name)
		  {
			?>
			  <option value="<?php echo $route_name->id ?>"  ><?php echo $route_name->route_code.' - '.$route_name->route_name  ?></option>	
		   <?php 	 	   	
		  }
	
	 }
		
public function get_return_sales_by_value_route_report($region,$subregion,$route,$customer,$fromdate,$todate)
 {
	 
    if($customer!='s')
	 { 
	   $final_data  = array();
		 $data1 = explode(',',$customer);
		  $agent_name     = array(); 
		  $agent_id     = array(); 
		  $get_data1 = DB::table('tbl_customer')
		  ->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id')
		   ->where('tbl_customer.customer_type','=',1)
		   ->where('tbl_customer.status','=','active')
		   ->whereIn('tbl_customer.id',$data1)					
		   ->get();
		 foreach($get_data1 as $key=> $customer)
		  {
		   $agent_name[$customer->id] = $customer->customer_name;
		   $agent_id[]=$customer->id;
		  }
	     
		$get_sales_material_wise = DB::select("SELECT sum(d.total) as total,item.material_code as mat_code ,item.material_name,item.id,customer1.id as customer_id,currency.currency_notation
		FROM `tbl_route_invoice_details` as d
		left join tbl_route_invoice_header as h on d.header_id=h.id 
		LEFT JOIN tbl_material_master as item on d.material_code=item.id
		LEFT JOIN tbl_customer as customer1 on h.customer_name=customer1.id
		LEFT JOIN tbl_currency_type as currency on h.currency_id=currency.id
	    WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND customer1.id in (".implode(',',$agent_id).") group by item.id,customer_id");
		 
		$count=count($get_sales_material_wise);
	    foreach($get_sales_material_wise as $row) 
		 {
			$final_data['item'][$row->id]  = $row->mat_code;
			$final_data['mat_name'][$row->id]  = $row->material_name ;
			$final_data['amount'][$row->id]  = $row->currency_notation ;
		    $final_data['sales'][$row->customer_id][$row->id]  = $row->total;
		 }		
	  $html ="  
	  <table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
	  <thead class='bg-secondary text-white'> 	
	  <tr style='height: 56px;background-color: #00000f;color: white;'>
	  <th style='min-width:200px' class='text-justify tfont-weight-bold  text-center'>Material Code</th>
      <th style='min-width:200px' class='text-justify tfont-weight-bold  text-center'>Material Discription</th> 
	  <th style='min-width:190px !important;  class='text-justify font-weight-bold  text-center'>Amount</th> 
	  <th style='min-width:220px !important;'  class='text-justify font-weight-bold  text-center'>Rest Based On Selection</th>
	  </tr>";
	  $count=count($get_sales_material_wise);	
	  if($count<1)
		{
		 $html .="<tr style='background-color: #fff;'><td id='no_data' colspan='5' style='color:red;'>No Data Found </td></tr>";
        }
	 else
		{
		$html .="</thead><tbody>";
		$total_alter_sales = array();
		$total_base_sales  = array();
		  foreach($final_data['item'] as $item_id => $item_name) 
		  {
			  
		   $html .="<tr>
		   <td class='font-weight-bold  text-left'>".$item_name."</td> 
           <td class='font-weight-bold  text-left'>".$final_data['mat_name'][$item_id]."</td> 
           <td class='font-weight-bold  text-left'>".$final_data['amount'][$item_id]."</td>"; 
           $alter_item_sales = 0;
			   foreach($agent_id as $name)  
			 {
				  if(!isset($total_alter_sales[$name])) {
					$total_alter_sales[$name] = 0;
				    }
				 $alter_item_count = isset($final_data['sales'][$name][$item_id]) ? $final_data['sales'][$name][$item_id] : 0;
				$total_alter_sales[$name]  +=$alter_item_count;
				$alter_item_sales  +=$alter_item_count;
				  
			}  
			 $html .="<th class='font-weight-bold  text-right'>".number_format($alter_item_sales,2)."</th></tr>"; 
                   			 
		}  
          $html .="<tfoot><tr style='height: 56px;background: #f5f2ec;'>
	       <th style='width:18%;' class='font-weight-bold  text-right' colspan='3'>Total </th>";

			 $total_item_alter_sales = 0;
			 $total_item_base_sales  = 0;
			  foreach($agent_id as $name)
			  {
				
			  $item_total_alter_sales = isset($total_alter_sales[$name]) ? $total_alter_sales[$name] :0;
			  $total_item_alter_sales += $item_total_alter_sales;
			     
	        }  
			$html .="<th class='font-weight-bold  text-right'>".number_format($total_item_alter_sales,2)."</th></tr>
			</tfoot> </tbody>";
	  }
   $html .="</table> ";
   $return['html'] = $html;
   echo json_encode($return);die;
   /* warehouse with amount */
 }/* warehouse finished*/
   else if($subregion!='s')
	     {
		  $final_data = array();
			 $data1 = explode(',',$subregion);
			  $agent_name     = array(); 
			  $agent_id     = array(); 
			  $get_data1 = DB::table('tbl_sub_region')
			  ->select('tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_sub_region.id')
			  ->whereIn('tbl_sub_region.id',$data1)					
				->get();
				 
			  foreach($get_data1 as $key=> $sub_region)
				{
				 $agent_name[$sub_region->id] = $sub_region->sub_region_name;
				 $agent_id[]=$sub_region->id;
				}
			 
				$get_sales_material_wise = DB::select("SELECT sum(d.total) as total, item.material_name,item.id,item.material_code as mat_code,sub_region_name.id as sub_region_id,currency.currency_notation FROM `tbl_route_invoice_details` as d
				left join tbl_route_invoice_header as h on d.header_id=h.id 
				LEFT JOIN tbl_material_master as item on d.material_code=item.id
				LEFT JOIN tbl_warehouse as warehouse1 on h.warehouse_id=warehouse1.id
				LEFT JOIN tbl_currency_type as currency on h.currency_id=currency.id
				LEFT JOIN tbl_sub_region as sub_region_name on warehouse1.sub_region=sub_region_name.id
				WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND sub_region_name.id in (".implode(',',$agent_id).") group by item.id,sub_region_id");
				$count=count($get_sales_material_wise);
				 foreach($get_sales_material_wise as $row) 
						{
							$final_data['item'][$row->id]  = $row->mat_code;
							$final_data['mat_name'][$row->id]  = $row->material_name ;
							$final_data['amount'][$row->id]  = $row->currency_notation ;
						    $final_data['sales'][$row->sub_region_id][$row->id]  = $row->total;
						}		
				$html ="  
				<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'><thead class='bg-secondary text-white'> 	
				<tr style='height: 56px;background-color: #00000f; color: white;'>
				<th style='min-width:180px' class='text-justify tfont-weight-bold  text-center'>Material Code</th>
                <th style='min-width:220px' class='text-justify tfont-weight-bold  text-center'>Material Discription</th> 
			    <th style='min-width:198px !important;  class='text-justify font-weight-bold  text-center'>Amount</th> 
	            <th style='min-width:200px !important;'  class='text-justify font-weight-bold  text-center'>Rest Based On Selection</th>";
					
                    $count=count($get_sales_material_wise);	
					if($count<1)
					{
					 $html .="<tr style='background-color: #fff;'><td id='no_data' colspan='5' style='color:red;'>No Data Found </td></tr>";
                    }
					else
					{
					  $html .="</thead><tbody>";
					  $total_alter_sales = array();
					  $total_base_sales  = array();
					 foreach($final_data['item'] as $item_id => $item_name) {
						$html .="<tr><td class='font-weight-bold  text-left'>".$item_name."</td> 
						<td class='font-weight-bold  text-left'>".$final_data['mat_name'][$item_id]."</td>
                         <td class='font-weight-bold  text-left'>".$final_data['amount'][$item_id]."</td>";						
					    $alter_item_sales = 0;
						$base_item_sales  = 0;
						foreach($agent_id as $name) {
						  if (!isset($total_alter_sales[$name])) {
                                $total_alter_sales[$name] = 0;}
								$alter_item_count = isset($final_data['sales'][$name][$item_id]) ? $final_data['sales'][$name][$item_id] : 0;
								$alter_item_sales +=$alter_item_count;
								$total_alter_sales[$name]+= $alter_item_count;
								 
                            }
						$html .="<th class='font-weight-bold  text-right'>".number_format($alter_item_sales,2)."</th></tr>";
					}
					 $html .="<tfoot><tr style='height: 56px;background: #f5f2ec;'>
					 <th style='width:18%;' class='font-weight-bold  text-right' colspan='3'>Total</th>";

					$total_item_alter_sales = 0;
					$total_item_base_sales  = 0;
					foreach($agent_id as $name)
						{
						 $item_total_alter_sales = isset($total_alter_sales[$name]) ? $total_alter_sales[$name] : 0;
						 $total_item_alter_sales += $item_total_alter_sales;
						  
						}
						$html .="<th class='font-weight-bold  text-right'>".number_format($total_item_alter_sales,2)."</th></tr>
								</tfoot></tbody>";
					 }
					$html .="<tfoot></tfoot></table>";
					$return['html'] = $html;
                echo json_encode($return);die;
					
		  /* END SUBREGION AMOUNT REPORT */
		}/* END SUBREGION SALES REPORT */
   else if($region!='s')
		 {
	 
		$final_data         = array();
		 $data1 = explode(',',$region);
		 $agent_name     = array(); 
		 $agent_id     = array(); 
		 $get_data1 = DB::table('tbl_region')
		->select('tbl_region.region_code','tbl_region.region_name','tbl_region.id')
		 ->whereIn('tbl_region.id',$data1)->get()->all(); 
		 foreach($get_data1 as $key=> $region)
		  {
		   $agent_name[$region->id] = $region->region_name;
		   $agent_id[]=$region->id;
		  }
		 
		 $get_sales_material_wise = DB::select("SELECT sum(d.total) as total, item.material_name,item.id,item.material_code as mat_code,region_name.id as region_id,currency.currency_notation FROM `tbl_route_invoice_details` as d
		 left join tbl_route_invoice_header as h on d.header_id=h.id 
		 LEFT JOIN tbl_material_master as item on d.material_code=item.id
		 LEFT JOIN tbl_warehouse as warehouse1 on h.warehouse_id=warehouse1.id
		 LEFT JOIN tbl_currency_type as currency on h.currency_id=currency.id
		 LEFT JOIN tbl_region as region_name on warehouse1.region=region_name.id
		 WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND region_id in (".implode(',',$agent_id).") group by item.id,region_id");
		//dd($get_sales_material_wise);
		$count=count($get_sales_material_wise);	
		  foreach($get_sales_material_wise as $row) 
		   {
			$final_data['item'][$row->id]  = $row->mat_code;
            $final_data['mat_name'][$row->id]  = $row->material_name ;
			$final_data['amount'][$row->id]  = $row->currency_notation ;
			$final_data['sales'][$row->region_id][$row->id]  = $row->total;
		   }
	     
			$html ="   
			<table id='example' class='table table-hover table-striped table-bordered'>
					<thead class='bg-secondary text-white'> 	
					<tr style='height: 56px;background-color: #00000f;color: white;'>
					<th style='min-width:180px' class='text-justify tfont-weight-bold  text-center'>Material Code</th>
                <th style='min-width:220px' class='text-justify tfont-weight-bold  text-center'>Material Discription</th> 
			    <th style='min-width:198px !important;  class='text-justify font-weight-bold  text-center'>Amount</th> 
	            <th style='min-width:200px !important;'  class='text-justify font-weight-bold  text-center'>Rest Based On Selection</th>";
				 $count=count($get_sales_material_wise);	
				
				if($count<1)
					{
					 $html .="<tr style='background-color: #fff;'><td id='no_data' colspan='5'    style='color:red;'>No Data Found </td></tr>";
                    				  
					}
					else
					{
					 $html .="</thead><tbody>";
					  $total_alter_sales = array();
					  $total_base_sales  = array();
					  foreach($final_data['item'] as $item_id => $item_name) {
					  $html .="<tr><td class='font-weight-bold  text-left'>".$item_name."</td> 
					  <td class='font-weight-bold  text-left'>".$final_data['mat_name'][$item_id]."</td>
                       <td class='font-weight-bold  text-left'>".$final_data['amount'][$item_id]."</td>";					  
					  $alter_item_sales = 0;
					  $base_item_sales  = 0;
					 
					 foreach($agent_id as $name) {
						 if (!isset($total_alter_sales[$name])) {
                              $total_alter_sales[$name] = 0;}
						   $alter_item_count = isset($final_data['sales'][$name][$item_id]) ? $final_data['sales'][$name][$item_id] : 0;
						   $alter_item_sales +=$alter_item_count;
						   $total_alter_sales[$name]+= $alter_item_count;
						     
					}
					
                     $html .="<th class='font-weight-bold  text-right'>".number_format($alter_item_sales,2)."</th></tr>";
				}
				$html .="<tfoot><tr style=height: 56px;background: #f5f2ec;'>
				<th style='width:18%;' class='font-weight-bold  text-right' colspan='3'>Total  </th>";

				  $total_item_alter_sales = 0;
				  $total_item_base_sales  = 0;
				  
				   foreach($agent_id as $name)
					{
						$item_total_alter_sales = isset($total_alter_sales[$name]) ? $total_alter_sales[$name] : 0;
						$total_item_alter_sales += $item_total_alter_sales;
						 
						}
					$html .="<th class='font-weight-bold  text-right'>".number_format($total_item_alter_sales,2)."</th>
                             </tr></tfoot> </tbody>";
							 
					}    
					
					$html .="</table>";
					$return['html'] = $html;
                    echo json_encode($return);die;
				 /* END REGION AMOUNT REPORT */
			} /* END REGION SALES REPORT */ 
   else if($route!='s')
	  {
		  
	    $final_data  = array();
	    $data1 = explode(',',$route);
		  $agent_name     = array(); 
		  $agent_id     = array(); 
		  $get_data1 = DB::table('tbl_route')
		  ->select('tbl_route.route_code','tbl_route.route_name','tbl_route.id')		   
		   ->where('tbl_route.status','=','active')
		   ->whereIn('tbl_route.id',$data1)->get();
		  
		 foreach($get_data1 as $key=> $route)
		  {
		   $agent_name[$route->id] = $route->route_name;
		   $agent_id[]=$route->id;
		  }
	     
		$get_sales_material_wise = DB::select("SELECT sum(d.total) as total,item.material_code as mat_code ,item.material_name,item.id,route1.id as route_id,currency.currency_notation FROM `tbl_route_invoice_details` as d
		left join tbl_route_invoice_header as h on d.header_id=h.id 
		LEFT JOIN tbl_material_master as item on d.material_code=item.id
		LEFT JOIN tbl_currency_type as currency on h.currency_id=currency.id
		LEFT JOIN tbl_route as route1 on h.route_id=route1.id
	    WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND route1.id in (".implode(',',$agent_id).") group by item.id,route_id");
		$count=count($get_sales_material_wise);
		
	    foreach($get_sales_material_wise as $row) 
		 {
			$final_data['item'][$row->id]  = $row->mat_code;
			$final_data['mat_name'][$row->id]  = $row->material_name ;
			$final_data['amount'][$row->id]  = $row->currency_notation ;
		  $final_data['sales'][$row->route_id][$row->id]  = $row->total;
		 }		
	  $html ="  
	  <table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
	  <thead class='bg-secondary text-white'> 	
	  <tr style='height: 56px; background-color: #00000f;color: white;'>
	  <th style='min-width:180px' class='text-justify tfont-weight-bold  text-center'>Material Code</th>
                <th style='min-width:220px' class='text-justify tfont-weight-bold  text-center'>Material Discription</th> 
			    <th style='min-width:198px !important;  class='text-justify font-weight-bold  text-center'>Amount</th> 
	            <th style='min-width:200px !important;'  class='text-justify font-weight-bold  text-center'>Rest Based On Selection</th> 
	  </tr>";
	  $count=count($get_sales_material_wise);	
	  if($count<1)
		{
		 $html .="<tr style='background-color: #fff;'><td id='no_data' colspan='5' style='color:red;'>No Data Found </td></tr>";
        }
	 else
		{
		$html .="</thead><tbody>";
		$total_alter_sales = array();
		$total_base_sales  = array();
		foreach($final_data['item'] as $item_id => $item_name) 
		  {
		   $html .="<tr>
		   <td class='font-weight-bold  text-left'>".$item_name."</td> 
           <td class='font-weight-bold  text-left'>".$final_data['mat_name'][$item_id]."</td> 
		    <td class='font-weight-bold  text-left'>".$final_data['amount'][$item_id]."</td>";
			$alter_item_sales = 0;
			$base_item_sales  = 0;
			foreach($agent_id as $name) 
			 {
			 if (!isset($total_alter_sales[$name])) {
				$total_alter_sales[$name] = 0;}
				$alter_item_count = isset($final_data['sales'][$name][$item_id]) ? $final_data['sales'][$name][$item_id] : 0;
				$alter_item_sales  +=$alter_item_count;
				$total_alter_sales[$name]+= $alter_item_count;
				 
			}
			$html .="<th class='font-weight-bold  text-right'>".number_format($alter_item_sales,2)."</th></tr>";
		}
      $html .="<tfoot><tr style='height: 56px;background: #f5f2ec;'>
	  <th style='width:18%;' class='font-weight-bold  text-right' colspan='2'>Total Sales </th>";

			 $total_item_alter_sales = 0;
			 $total_item_base_sales  = 0;
			 foreach($agent_id as $name)
			  {
			  $item_total_alter_sales = isset($total_alter_sales[$name]) ? $total_alter_sales[$name] : 0;
			  $total_item_alter_sales += $item_total_alter_sales;
			  
	        }
			$html .="<th class='font-weight-bold  text-right'>".number_format($total_item_alter_sales,2)."</th></tr>
			</tfoot> </tbody>";
			
	  }
	   $html .="</table>";
	   $return['html'] = $html;
	   echo json_encode($return);die;
  /* ROUTE with amount */
}/* ROUTE finished*/ 
	 
}			
	//modal for region	
 public function get_return_sales_report_pop($fromdate, $todate, $region)
	 {
	  $agent_name     = array(); 
	  $agent_id     = array();
      $final_data = array();			 
	    $get_data1 = DB::table('tbl_region')
		->select('tbl_region.region_code','tbl_region.region_name','tbl_region.id')
		->where('tbl_region.id','=',$region)					
		->get()->all();
		$titlename =$get_data1[0]->region_code.' - '.$get_data1[0]->region_name;
			
		$get_sales_material_wise = DB::select("SELECT sum(d.total) as total, item.material_name,item.material_code as mat_code,item.id,region_name.id as region_id,DATE(h.created_at) as created_date FROM `tbl_route_invoice_details` as d
		left join tbl_route_invoice_header as h on d.header_id=h.id 
		LEFT JOIN tbl_material_master as item on d.material_code=item.id
		LEFT JOIN tbl_warehouse as warehouse1 on h.warehouse_id=warehouse1.id
		LEFT JOIN tbl_region as region_name on warehouse1.region=region_name.id
		WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND region_name.id=".$region." 
		group by item.id,region_id,DATE(h.created_at)
        ORDER BY DATE(h.created_at) DESC");
		foreach($get_sales_material_wise as $row) 
		  {
			$final_data['item'][$row->id]  = $row->mat_code.' - '.$row->material_name;
			$final_data['sales'][$row->created_date][$row->id]  = $row->total;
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
           <tr><th style='height: 56px;background-color: #00000f;color: white;' colspan=".$colspan." class='text-left'>".$titlename."</th>
		   </tr><tr style='height: 56px;background-color: #00000f;color: white;'><th style='width: 20%;' class='text-justify font-weight-bold  text-center'>Material</th>";
			while($first_date <= $last_date) 
			{
			    $html .="<th class='font-weight-bold  text-center'>".date('d M y', strtotime($first_date))."</th>";
				$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));   
            }
		   $html .="<th style='width: 20%;' class='text-justify font-weight-bold  text-center'>Total Sales</th>
					</tr></thead><tbody>";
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
					  if (!isset($total_alter_sales[$first_date])) 
						{
                          $total_alter_sales[$first_date] = 0;
                        } 
						$alter_date_sale = isset($final_data['sales'][$first_date][$item_id]) ? $final_data['sales'][$first_date][$item_id] : 0;
						$total_item_alter   += $alter_date_sale; 
						$total_alter_sales[$first_date] += $alter_date_sale;
						
                      $html .="<td class='font-weight-bold  text-right'>".$alter_date_sale."</td>";
					  $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
					}
					$html .="<th class='font-weight-bold  text-right'>".$total_item_alter."</th>
						</tr>";
				}
				$html .="<tbody><tfoot><tr><th class='font-weight-bold  text-left'>Total Sales</th>";
						$first_date     = date($fromdate);
						$total_sales_alter    = 0;
						$total_sales_base     = 0;
						while($first_date <= $last_date) 
						{
						   $total_sales_alter += $total_alter_sales[$first_date];
								$html .="<th class='font-weight-bold  text-right'>".number_format($total_alter_sales[$first_date],2)."</th>";
						        $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
							}
                        $html .="<th class='font-weight-bold  text-right'>".number_format($total_sales_alter,2)."</th>
                    </tr><tfoot></table>";	
		 $return['html'] = $html;
         echo json_encode($return);die;

	}			
	
   //modal for subregion
   public function get_subregionreturn_sales_report_pop($fromdate, $todate, $subregion)
	{
		
	   $agent_name     = array(); 
		$agent_id     = array();
		$final_data = array();			 
		$get_data1 = DB::table('tbl_sub_region')
		->select('tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_sub_region.id')
		->where('tbl_sub_region.id','=',$subregion)					
		->get()->all();
		$titlename =$get_data1[0]->sub_region_code.' - '.$get_data1[0]->sub_region_name;
		$get_sales_material_wise = DB::select("SELECT sum(d.total) as total, item.material_name,item.material_code as mat_code,item.id,subregion_name.id as region_id,DATE(h.created_at) as created_date FROM `tbl_route_invoice_details` as d
		 left join tbl_route_invoice_header as h on d.header_id=h.id 
		 LEFT JOIN tbl_warehouse as warehouse1 on h.warehouse_id=warehouse1.id
		 LEFT JOIN tbl_material_master as item on d.material_code=item.id
		 LEFT JOIN tbl_sub_region as subregion_name on warehouse1.sub_region=subregion_name.id
		WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND subregion_name.id=".$subregion." 
		group by item.id,region_id,DATE(h.created_at)
		ORDER BY DATE(h.created_at) DESC");
			
		foreach($get_sales_material_wise as $row) 
		  {
			$final_data['item'][$row->id]  = $row->mat_code.' - '.$row->material_name;
			$final_data['sales'][$row->created_date][$row->id]  = $row->total;
	      } 
		 $first_date     = date($fromdate);
		 $last_date      = date($todate);
		$date1=date_create($fromdate);
           $date2=date_create($todate);

          $diff=date_diff($date1,$date2);
		  $colspan        =  $diff->format("%a");
		  $colspan = $colspan+3;
		$html ="<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		<thead class='bg-secondary text-white'><tr><th style='height: 56px; background-color: #00000f; color: white;' colspan=". $colspan." class='text-left'>".$titlename."</th></tr>
		<tr style='height: 56px; background-color: #00000f; color: white;'>
		<th style='width: 20%;' class='text-justify font-weight-bold  text-center'>Material</th>";
		while($first_date <= $last_date)
		{
        $html .="<th class='font-weight-bold  text-center'>".date('d M y', strtotime($first_date))."</th>";
		$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));   
        }
		$html .="<th style='width: 20%;' class='text-justify font-weight-bold  text-center'>Total Sales</th></tr></thead>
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
				  if (!isset($total_alter_sales[$first_date])) 
					{
                      $total_alter_sales[$first_date] = 0;
                    }
				  $alter_date_sale = isset($final_data['sales'][$first_date][$item_id]) ? $final_data['sales'][$first_date][$item_id] : 0;
				  $total_item_alter   += $alter_date_sale; 
				  $total_alter_sales[$first_date] += $alter_date_sale;
                 $html .="<td class='font-weight-bold  text-right'>".number_format($alter_date_sale,2)."</td>";
				 $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
									     
              }
			  $html .="<th class='font-weight-bold  text-right'>".number_format($total_item_alter,2)."</th>
						</tr>";
		   }
		$html .=" <tbody><tfoot><tr>
                 <th class='font-weight-bold  text-left'>Total Sales</th>";
				$first_date     = date($fromdate);
				$total_sales_alter    = 0;
				$total_sales_base     = 0;
				while($first_date <= $last_date) 
				{
					$total_sales_alter += $total_alter_sales[$first_date];
					 $html .="<th class='font-weight-bold  text-right'>".number_format($total_alter_sales[$first_date],2)."</th>
						       ";
					$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
				}
                          
                     $html .="<th class='font-weight-bold  text-right'>". number_format($total_sales_alter,2)."</th></tr><tfoot>
			        </table>";	
         $return['html'] = $html;
         echo json_encode($return);die;					
	}	
		
       //modal for warehouse
   public function get_warehousereturn_sales_report_pop($fromdate, $todate, $warehous)
	{	
	 $agent_name     = array(); 
	 $agent_id     = array();
	 $final_data = array();			 
	$get_data1 = DB::table('tbl_warehouse')
    ->select('tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_warehouse.id')
    ->where('tbl_warehouse.warehouse_type','=',1)	
	->where('tbl_warehouse.id','=',$warehous)					
	 ->get()->all();
	$titlename =$get_data1[0]->warehouse_code.' - '.$get_data1[0]->warehouse_name;
	$get_sales_material_wise = DB::select("SELECT sum(d.total) as total, item.material_name,item.id,item.material_code as mat_code,warehouse_name.id as region_id,DATE(h.created_at) as created_date FROM `tbl_route_invoice_details` as d
	left join tbl_route_invoice_header as h on d.header_id=h.id 
	LEFT JOIN tbl_material_master as item on d.material_code=item.id
    LEFT JOIN tbl_warehouse as warehouse_name on h.warehouse_id=warehouse_name.id
    WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND warehouse_name.id=".$warehous." 
	group by item.id,region_id,DATE(h.created_at)
	ORDER BY DATE(h.created_at) DESC");
								
	foreach($get_sales_material_wise as $row) 
	  {
		$final_data['item'][$row->id]  = $row->mat_code.' - '.$row->material_name;
		$final_data['sales'][$row->created_date][$row->id]  = $row->total;
	  } 
		
	  $first_date     = date($fromdate);
	  $last_date      = date($todate);
	$date1=date_create($fromdate);
           $date2=date_create($todate);

          $diff=date_diff($date1,$date2);
		  $colspan        =  $diff->format("%a");
		  $colspan = $colspan+3;
		 
		$html ="<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		<thead class='bg-secondary text-white'><tr><th style='height: 56px; background-color: #00000f; color: white;' colspan=". $colspan." class='text-left'>".$titlename."</th></tr>
		<tr style='height: 56px; background-color: #00000f; color: white;'>
		<th style='width: 20%;' class='text-justify font-weight-bold  text-center'>Material</th>";
		
		while($first_date <= $last_date)
		{
         $html .=" <th class='font-weight-bold  text-center'>".date('d M y', strtotime($first_date))."</th>";
		 $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));   
         }
		$html .="<th style='width: 20%;' class='text-justify font-weight-bold  text-center'>Total Sales</th>
			</tr></thead> <tbody>";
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
				  if (!isset($total_alter_sales[$first_date])) 
					{
                     $total_alter_sales[$first_date] = 0; }
					 $alter_date_sale = isset($final_data['sales'][$first_date][$item_id]) ? $final_data['sales'][$first_date][$item_id] : 0;
					 $total_item_alter   += $alter_date_sale; 
					 $total_alter_sales[$first_date] += $alter_date_sale;
      
				    $html .=" <td class='font-weight-bold  text-right'>" .number_format($alter_date_sale,2)."</td>";
					$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
			     }
									
				$html .="<th class='font-weight-bold  text-right'>".number_format($total_item_alter,2)."</th></tr>";
										
			}
			$html .="<tbody><tfoot><tr><th class='font-weight-bold  text-left'>Total Sales</th>";
						
				$first_date     = date($fromdate);
				$total_sales_alter    = 0;
				$total_sales_base     = 0;
			 while($first_date <= $last_date) 
				{
				  $total_sales_alter += $total_alter_sales[$first_date];
						
					$html .="<th class='font-weight-bold  text-right'>".number_format($total_alter_sales[$first_date],2)."</th>";
					$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
				}
             $html .="<th class='font-weight-bold  text-right'>".number_format($total_sales_alter,2)."</th>
                    </tr><tfoot></table>";
          $return['html'] = $html;
         echo json_encode($return);die;						
		
	 }
	/* END warehouse AMOUNT MODEL POPUP */

	   //modal for route
   public function get_routereturn_sales_report_pop($fromdate, $todate, $route)
	{
	
	 $agent_name     = array(); 
	 $agent_id     = array();
	 $final_data = array();	
	 
	$get_data1 = DB::table('tbl_route')
    ->select('tbl_route.route_code','tbl_route.route_name','tbl_route.id')	
	->where('tbl_route.id','=',$route)					
	->get()->all();
	$titlename =$get_data1[0]->route_code.' - '.$get_data1[0]->route_name;
	$get_sales_material_wise = DB::select("SELECT sum(d.total) as total, item.material_name,item.id,item.material_code as mat_code,route_name.id as region_id,DATE(h.created_at) as created_date FROM `tbl_route_invoice_details` as d
	left join tbl_route_invoice_header as h on d.header_id=h.id 
	LEFT JOIN tbl_material_master as item on d.material_code=item.id
    LEFT JOIN tbl_route as route_name on h.route_id=route_name.id
    WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND route_name.id=".$route." 
	group by item.id,region_id,DATE(h.created_at)
	ORDER BY DATE(h.created_at) DESC");
								
	foreach($get_sales_material_wise as $row) 
	  {
		$final_data['item'][$row->id]  = $row->mat_code.' - '.$row->material_name;
		$final_data['sales'][$row->created_date][$row->id]  = $row->total;
	  } 
		
	  $first_date     = date($fromdate);
	  $last_date      = date($todate);
	 $date1=date_create($fromdate);
           $date2=date_create($todate);

          $diff=date_diff($date1,$date2);
		  $colspan        =  $diff->format("%a");
		  $colspan = $colspan+3;
		 
		$html ="<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
		<thead class='bg-secondary text-white'><tr><th style='height: 56px; background-color: #00000f; color: white;' colspan=". $colspan." class='text-left'>". $titlename."</th></tr>
		<tr style='height: 56px; background-color: #00000f; color: white;'>
		<th style='width: 20%;' class='text-justify font-weight-bold  text-center'>Material</th>";
		
		while($first_date <= $last_date)
		{
         $html .="<th class='font-weight-bold  text-center'>".date('d M y', strtotime($first_date))."</th>";
		 $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));   
         }
		$html .="<th style='width: 20%;' class='text-justify font-weight-bold  text-center'>Total Sales</th>
			</tr></thead> <tbody>";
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
				  if (!isset($total_alter_sales[$first_date])) 
					{
                     $total_alter_sales[$first_date] = 0; }
					 $alter_date_sale = isset($final_data['sales'][$first_date][$item_id]) ? $final_data['sales'][$first_date][$item_id] : 0;
					 $total_item_alter   += $alter_date_sale; 
					 $total_alter_sales[$first_date] += $alter_date_sale;
      
				    $html .="<td class='font-weight-bold  text-right'>".number_format($alter_date_sale,2)."</td>";
					$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
			     }
									
				$html .="<th class='font-weight-bold  text-right'>".number_format($total_item_alter,2)."</th></tr>";
										
			}
			$html .="<tbody><tfoot><tr><th class='font-weight-bold  text-left'>Total Sales</th>";
						
				$first_date     = date($fromdate);
				$total_sales_alter    = 0;
				$total_sales_base     = 0;
			 while($first_date <= $last_date) 
				{
				  $total_sales_alter += $total_alter_sales[$first_date];
						
					$html .="<th class='font-weight-bold  text-right'>".number_format($total_alter_sales[$first_date],2)."</th>";
					$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
				}
             $html .="<th class='font-weight-bold  text-right'>".number_format($total_sales_alter,2)."</th>
                    </tr><tfoot></table>";
          $return['html'] = $html;
         echo json_encode($return);die;						
		
	 }
	/* END ROUTE AMOUNT MODEL POPUP */
	
    public function get_regionreturn_quntity_sales_report_pop($fromdate, $todate, $region)
	 {
 
       $baseuom_id     = array(); 
	   $altuom_id     = array(); 
	   $get_data1 = DB::table('tbl_unit_of_measurement')
	   ->select('tbl_unit_of_measurement.id',)
	   ->where('tbl_unit_of_measurement.uom_type','=',1)->get();
		foreach($get_data1 as $key=> $warehous)
		  {
			$baseuom_id[]=$warehous->id;
		  }
		$get_data1 = DB::table('tbl_unit_of_measurement')
	   ->select('tbl_unit_of_measurement.id',)
	  ->where('tbl_unit_of_measurement.uom_type','=',2)->get();
	   foreach($get_data1 as $key=> $warehous)
		{
		  $altuom_id[]=$warehous->id;
		}    
            
	     $agent_name     = array(); 
		 $agent_id     = array();
         $final_data = array();			 
	     $get_data1 = DB::table('tbl_region')
		->select('tbl_region.region_code','tbl_region.region_name','tbl_region.id')
		->where('tbl_region.id','=',$region)					
		->get()->all();
				
		$titlename =$get_data1[0]->region_code.' - '.$get_data1[0]->region_name;
			
		$get_sales_material_wise = DB::select("SELECT sum(d.total) as total, item.material_name,item.material_code as mat_code,item.id,region_name.id as region_id,DATE(h.created_at) as created_date,
        SUM(d.base_qty) as base_quantity
	    FROM `tbl_route_invoice_details` as d
	    left join tbl_route_invoice_header as h on d.header_id=h.id 
		LEFT JOIN tbl_material_master as item on d.material_code=item.id
		LEFT JOIN tbl_warehouse as warehouse1 on h.warehouse_id=warehouse1.id
	    LEFT JOIN tbl_region as region_name on warehouse1.region=region_name.id
		WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND region_name.id=".$region." 
	    group by item.id,region_id,DATE(h.created_at)
        ORDER BY DATE(h.created_at) DESC");
		foreach($get_sales_material_wise as $row) 
			{
			  $final_data['item'][$row->id]  = $row->mat_code.' - '.$row->material_name;
			   if(isset($final_data['base'][$row->region_id][$row->id]))
				{
				  $final_data['base'][$row->created_date][$row->id]   += $row->base_quantity;
				}
			  else
				{
				$final_data['base'][$row->created_date][$row->id]   = $row->base_quantity;	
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
		<thead class='bg-secondary text-white'><tr><th style='height: 56px; background-color: #00000f; color: white;' colspan=". $colspan." class='text-left'>".$titlename."</th></tr>
		<tr style='height: 56px; background-color: #00000f; color: white;'>
		<th style='width: 20%;' class='text-justify text-center'>Material</th>";
		while($first_date <= $last_date) 
		  {
			 $html .="<th class='text-justify text-center'>".date('d M y', strtotime($first_date))."</th>";
					$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));   
          }
				
		$html .="<th style='width: 20%;' class='text-justify text-center'>Total Material Sales</th>
			</tr></thead> <tbody>";
		    $total_alter_sales = array();
			$total_base_sales  = array();
			foreach($final_data['item'] as $item_id => $item_name) 
			  {
				$total_item_alter   = 0;
				$html .="<tr><td class='font-weight-bold  text-left'>".$item_name."</td>";
			    $first_date = date($fromdate);
				$base_item_sales  = 0;
			  while($first_date <= $last_date)
				 {
					if (!isset($total_base_sales[$first_date])) {
					   $total_base_sales[$first_date] = 0;
					  }
				   $base_item_count = isset($final_data['base'][$first_date][$item_id]) ? $final_data['base'][$first_date][$item_id] : 0;
				   $total_base_sales[$first_date]    += $base_item_count;
				   $base_item_sales +=$base_item_count;
                
				$html .=" <td class='font-weight-bold  text-right'>" .$base_item_count."</td>";
				
						$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
			     }
				$html .="<th class='font-weight-bold  text-right'>".$base_item_sales."</th></tr>";
			}
					
		$html .="<tbody><tfoot><tr><th class='font-weight-bold text-left'>Total Sales</th>";
					$first_date     = date($fromdate);
					$total_item_base_sales     = 0;
					while($first_date <= $last_date) 
						{
						$item_total_base_sales  = isset($total_base_sales[$first_date]) ? $total_base_sales[$first_date] : 0;
						$total_item_base_sales  += $item_total_base_sales;
						$html .="<th class='font-weight-bold  text-right'>". $item_total_base_sales."</th>";
							$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
						}
                      	
                        $html .="<th class='font-weight-bold  text-right'>". $total_item_base_sales."</th>
                     </tr><tfoot></table>";					  
		 $return['html'] = $html;
         echo json_encode($return);die;	
		
	 }	

    public function get_subregionreturn_quantity_sales_report_pop($fromdate, $todate, $subregion)
	 {
		
	   $agent_name     = array(); 
	   $agent_id     = array();
       $final_data = array();			 
	   $get_data1 = DB::table('tbl_sub_region')
	  ->select('tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_sub_region.id')
	  ->where('tbl_sub_region.id','=',$subregion)					
	  ->get()->all();
			 
	   $titlename =$get_data1[0]->sub_region_code.' - '.$get_data1[0]->sub_region_name;
			
			 $get_sales_material_wise = DB::select("SELECT 
			 SUM(d.base_qty) as base_quantity,
			 item.material_name,item.id,item.material_code as mat_code,subregion_name.id as region_id,DATE(h.created_at) as created_date 
			 FROM `tbl_route_invoice_details` as d
			 left join tbl_route_invoice_header as h on d.header_id=h.id 
			 LEFT JOIN tbl_material_master as item on d.material_code=item.id
			 LEFT JOIN tbl_warehouse as warehouse1 on h.warehouse_id=warehouse1.id
			 LEFT JOIN tbl_sub_region as subregion_name on warehouse1.sub_region=subregion_name.id
             WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND subregion_name.id=".$subregion." 
			 group by item.id,region_id,DATE(h.created_at)
             ORDER BY DATE(h.created_at) DESC");
			foreach($get_sales_material_wise as $row) 
			  {
				 $final_data['item'][$row->id]  = $row->mat_code.' - '.$row->material_name;
				 if(isset($final_data['base'][$row->region_id][$row->id]))
					{
					$final_data['base'][$row->created_date][$row->id]   += $row->base_quantity;
					}
					else
					{
					 $final_data['base'][$row->created_date][$row->id]   = $row->base_quantity;	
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
		   <thead class='bg-secondary text-white'><tr><th style='height: 56px; background-color: #00000f; color: white;' colspan=". $colspan." class='text-left'>".$titlename."</th></tr>
		   <tr style='height: 56px; background-color: #00000f; color: white;'>
		   <th style='width: 20%;' class='text-justify text-center'>Material</th>";
			
			while($first_date <= $last_date) 
				{
                   $html .="<th class='text-justify text-center'>". date('d M y', strtotime($first_date))."</th>";
					$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));   
                }
			$html .="<th style='width: 20%;' class='text-justify text-center'>Total Material Sales</th></tr>
					 </thead><tbody>";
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
								$total_base_sales[$first_date] = 0;
							 }
							 $base_item_count = isset($final_data['base'][$first_date][$item_id]) ? $final_data['base'][$first_date][$item_id] : 0;
							$total_base_sales[$first_date]    += $base_item_count;
							$base_item_sales +=$base_item_count;
	                     $html .="<td class='font-weight-bold  text-right'>".$base_item_count."</td>";
					                    
							$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
									     
                          }
										
					$html .="<th class='font-weight-bold  text-right'>". $base_item_sales."</th></tr>";
								   
				   }
				$html .="<tbody><tfoot><tr><th class='font-weight-bold text-left'>Total Sales</th>";
				   $first_date     = date($fromdate);
					$total_item_base_sales     = 0;
					while($first_date <= $last_date) 
						{
						$item_total_base_sales  = isset($total_base_sales[$first_date]) ? $total_base_sales[$first_date] : 0;
						$total_item_base_sales  += $item_total_base_sales;
							
						$html .="<th class='font-weight-bold  text-right'>".$item_total_base_sales."</th>";
						$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
						}
                       
                       $html .="<th class='font-weight-bold  text-right'>". $total_item_base_sales."</th>
                    </tr><tfoot></table>";		
		   $return['html'] = $html;
           echo json_encode($return);die;	

	 }		
	
	
	public function get_routereturn_quantity_sales_report_pop($fromdate, $todate, $route)
	 {
		$agent_name     = array(); 
		$agent_id     = array();
        $final_data = array();			 
	    $get_data1 = DB::table('tbl_route')
	    ->select('tbl_route.route_code','tbl_route.route_name','tbl_route.id')					
	   ->where('tbl_route.id','=',$route)					
	   ->get()->all();
				
		$titlename =$get_data1[0]->route_code.' - '.$get_data1[0]->route_name;
			
			 $get_sales_material_wise = DB::select("SELECT 
			 SUM(d.base_qty) as base_quantity,
			 item.material_name,item.id,item.material_code as mat_code,route_name.id as region_id,DATE(h.created_at) as created_date FROM `tbl_route_invoice_details` as d
			 left join tbl_route_invoice_header as h on d.header_id=h.id 
			 LEFT JOIN tbl_material_master as item on d.material_code=item.id
			 LEFT JOIN tbl_route as route_name on h.route_id=route_name.id
			 WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND route_name.id=".$route." 
			 group by item.id,region_id,DATE(h.created_at)
			 ORDER BY DATE(h.created_at) DESC");
							
			 foreach($get_sales_material_wise as $row) 
			   {
				$final_data['item'][$row->id]  = $row->mat_code.' - '.$row->material_name;
				  if(isset($final_data['alter'][$row->region_id][$row->id]))
					{
					   $final_data['base'][$row->created_date][$row->id]   += $row->base_quantity;
					}
				  else
					{
					 $final_data['base'][$row->created_date][$row->id]   = $row->base_quantity;	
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
		     <thead class='bg-secondary text-white'><tr><th style='height: 56px; background-color: #00000f; color: white;' colspan=". $colspan." class='text-left'>".$titlename."</th></tr>
		    <tr style='height: 56px; background-color: #00000f; color: white;'>
		    <th style='width: 20%;' class='text-justify text-center'>Material</th>";
			while($first_date <= $last_date)
				{
                 $html .="<th class='text-justify text-center'>".date('d M y', strtotime($first_date))."</th>";
				 $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));   
                }
				$html .="<th style='width: 20%;' class='text-justify text-center'>Total Material Sales</th>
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
                            $html .="<td class='font-weight-bold  text-right'>".$base_item_count."</td>";
							  $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
						 }
					$html .="<th class='font-weight-bold  text-right'>".$base_item_sales."</th></tr>";
								 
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
							
							$html .="<th class='font-weight-bold  text-right'>". $item_total_base_sales."</th>";
							$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
							}
                        $html .="<th class='font-weight-bold  text-right'>".$total_item_base_sales."</th></tr>";
					
					 $html .="<tfoot></table>";		
		      $return['html'] = $html;
              echo json_encode($return);die;	

	  }
	  
	public function get_warehousereturn_quantity_sales_report_pop($fromdate, $todate, $warehous)
	 {
		$agent_name     = array(); 
		$agent_id     = array();
        $final_data = array();			 
	    $get_data1 = DB::table('tbl_warehouse')
	    ->select('tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_warehouse.id')
	    ->where('tbl_warehouse.warehouse_type','=',1)					
	   ->where('tbl_warehouse.id','=',$warehous)					
	   ->get()->all();
				
		$titlename =$get_data1[0]->warehouse_code.' - '.$get_data1[0]->warehouse_name;
			
			 $get_sales_material_wise = DB::select("SELECT 
			 SUM(d.base_qty) as base_quantity,
			 item.material_name,item.id,item.material_code as mat_code,warehouse_name.id as region_id,DATE(h.created_at) as created_date FROM `tbl_route_invoice_details` as d
			 left join tbl_route_invoice_header as h on d.header_id=h.id 
			 LEFT JOIN tbl_material_master as item on d.material_code=item.id
			 LEFT JOIN tbl_warehouse as warehouse_name on h.warehouse_id=warehouse_name.id
			 WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND warehouse_name.id=".$warehous." 
			 group by item.id,region_id,DATE(h.created_at)
			 ORDER BY DATE(h.created_at) DESC");
							
			 foreach($get_sales_material_wise as $row) 
			   {
				$final_data['item'][$row->id]  = $row->mat_code.' - '.$row->material_name;
				  if(isset($final_data['alter'][$row->region_id][$row->id]))
					{
					   $final_data['base'][$row->created_date][$row->id]   += $row->base_quantity;
					}
				  else
					{
					 $final_data['base'][$row->created_date][$row->id]   = $row->base_quantity;	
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
		     <thead class='bg-secondary text-white'><tr><th style='height: 56px; background-color: #00000f; color: white;' colspan=". $colspan." class='text-left'>".$titlename."</th></tr>
		    <tr style='height: 56px; background-color: #00000f; color: white;'>
		    <th style='width: 20%;' class='text-justify text-center'>Material</th>";
			while($first_date <= $last_date)
				{
                 $html .="<th class='text-justify text-center'>".date('d M y', strtotime($first_date))."</th>";
				 $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));   
                }
				$html .="<th style='width: 20%;' class='text-justify text-center'>Total Material Sales</th>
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
                            $html .="<td class='font-weight-bold  text-right'>".$base_item_count."</td>";
							  $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
						 }
					$html .="<th class='font-weight-bold  text-right'>".$base_item_sales."</th></tr>";
								 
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
							
							$html .="<th class='font-weight-bold  text-right'>". $item_total_base_sales."</th>";
							$first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));
							}
                        $html .="<th class='font-weight-bold  text-right'>".$total_item_base_sales."</th></tr>";
					
					 $html .="<tfoot></table>";		
		      $return['html'] = $html;
              echo json_encode($return);die;	

	  } 
	  
	  public function get_route_materialwise_quntity_sales_report_pop($fromdate, $todate, $warehous,$material,$report_selction,$slug)
	 {
	   $agent_name     = array(); 
	   $agent_id     = array();
       $final_data = array();
	   if($report_selction=='1')
	     { 
	      if($slug=='route')
		    { 
			 $get_data1 = DB::table('tbl_route')
	         ->select('tbl_route.route_code','tbl_route.route_name','tbl_route.id')					
	         ->where('tbl_route.id','=',$warehous)					
	         ->get()->all();
				
		     $titlename =$get_data1[0]->route_code.' - '.$get_data1[0]->route_name;
			
			 $get_sales_material_wise = DB::select("SELECT 
			 SUM(d.base_qty) as base_quantity,
			 item.material_name,item.id,item.material_code as mat_code,route_name.id as route_id,DATE(h.created_at) as created_date FROM `tbl_route_invoice_details` as d
			 left join tbl_route_invoice_header as h on d.header_id=h.id 
			 LEFT JOIN tbl_material_master as item on d.material_code=item.id
			 LEFT JOIN tbl_route as route_name on h.route_id=route_name.id
			 WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND route_name.id=".$warehous." AND item.id=".$material."
			 group by item.id,route_id,DATE(h.created_at)
			 ORDER BY DATE(h.created_at) DESC");
			 
		  }
	      else if($slug=='warehouse')
		  { 
			 $get_data1 = DB::table('tbl_warehouse')
			 ->select('tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_warehouse.id')
			 ->where('tbl_warehouse.warehouse_type','=',1)					
			 ->where('tbl_warehouse.id','=',$warehous)					
			 ->get()->all();
				
			 $titlename =$get_data1[0]->warehouse_code.' - '.$get_data1[0]->warehouse_name;
			
			 $get_sales_material_wise = DB::select("SELECT 
			 SUM(d.base_qty) as base_quantity,
			 item.material_name,item.id,item.material_code as mat_code,warehouse_name.id as warehouse_id,DATE(h.created_at) as created_date FROM `tbl_route_invoice_details` as d
			 left join tbl_route_invoice_header as h on d.header_id=h.id 
			 LEFT JOIN tbl_material_master as item on d.material_code=item.id
			 LEFT JOIN tbl_warehouse as warehouse_name on h.warehouse_id=warehouse_name.id
			  WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND warehouse_name.id=".$warehous." AND item.id=".$material."
			 group by item.id,warehouse_id,DATE(h.created_at)
			 ORDER BY DATE(h.created_at) DESC");
		  }
         else if($slug=='sub_region')
	     {
			 $get_data1 = DB::table('tbl_sub_region')
			 ->select('tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_sub_region.id')
			->where('tbl_sub_region.id','=',$warehous)					
			 ->get()->all();
				
			 $titlename =$get_data1[0]->sub_region_code.' - '.$get_data1[0]->sub_region_name;
			
			 $get_sales_material_wise = DB::select("SELECT 
			 SUM(d.base_qty) as base_quantity,
			 item.material_name,item.id,item.material_code as mat_code,sub_region_name.id as subregion_id,DATE(h.created_at) as created_date FROM `tbl_route_invoice_details` as d
			 left join tbl_route_invoice_header as h on d.header_id=h.id 
			 LEFT JOIN tbl_material_master as item on d.material_code=item.id
			 LEFT JOIN tbl_warehouse as warehouse_name on h.warehouse_id=warehouse_name.id
			 LEFT JOIN tbl_sub_region as sub_region_name on warehouse_name.sub_region=sub_region_name.id
			  WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND sub_region_name.id=".$warehous." AND item.id=".$material."
			 group by item.id,subregion_id,DATE(h.created_at)
			 ORDER BY DATE(h.created_at) DESC");
		 }
         else
		 {
			 $get_data1 = DB::table('tbl_region')
			 ->select('tbl_region.region_code','tbl_region.region_name','tbl_region.id')
			->where('tbl_region.id','=',$warehous)					
			 ->get()->all();
				
			 $titlename =$get_data1[0]->region_code .' - '.$get_data1[0]->region_name;
			
			 $get_sales_material_wise = DB::select("SELECT 
			 SUM(d.base_qty) as base_quantity,
			 item.material_name,item.id,item.material_code as mat_code,region_name.id as region_id,DATE(h.created_at) as created_date FROM `tbl_route_invoice_details` as d
			 left join tbl_route_invoice_header as h on d.header_id=h.id 
			 LEFT JOIN tbl_material_master as item on d.material_code=item.id
			 LEFT JOIN tbl_warehouse as warehouse_name on h.warehouse_id=warehouse_name.id
			 LEFT JOIN tbl_region as region_name on warehouse_name.region=region_name.id
			  WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND region_name.id=".$warehous." AND item.id=".$material."
			 group by item.id,region_id,DATE(h.created_at)
			 ORDER BY DATE(h.created_at) DESC");
			 
		 }
	   
			foreach($get_sales_material_wise as $row) {
                $temp_date = date('Y-m-d', strtotime($row->created_date));
                $item_name = $row->mat_code .' - '.$row->material_name;
                $final_data_base[$temp_date]  = $row->base_quantity;
				
            } 
			
		$html = "<table style='width: 100%;' id='example' class='table table-hover       table-striped table-bordered'>
		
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
                                <td>".$date_sale_base."</td>
                            <tr>
                        ";
				  }	
				  

                $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));        
            }
			$html .= "
                           <tr>
                               <th class='text-right'>Total</th>
                               <th colspan='2' class='text-right'>".$base_item_sales."</th>
                            <tr>";
		 }
		 else
		 {
			 if($slug=='route')
		  { 
			 $get_data1 = DB::table('tbl_route')
	    ->select('tbl_route.route_code','tbl_route.route_name','tbl_route.id')					
	   ->where('tbl_route.id','=',$warehous)					
	   ->get()->all();
				
		$titlename =$get_data1[0]->route_code.' - '.$get_data1[0]->route_name;
			
			 $get_sales_material_wise = DB::select("SELECT 
			 SUM(d.total) as total,
			 item.material_name,item.id,item.material_code as mat_code,route_name.id as region_id,DATE(h.created_at) as created_date FROM `tbl_route_invoice_details` as d
			 left join tbl_route_invoice_header as h on d.header_id=h.id 
			 LEFT JOIN tbl_material_master as item on d.material_code=item.id
			 LEFT JOIN tbl_route as route_name on h.route_id=route_name.id
			 WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND route_name.id=".$warehous." AND item.id=".$material."
			 group by item.id,region_id,DATE(h.created_at)
			 ORDER BY DATE(h.created_at) DESC");
		  }
			else if($slug=='warehouse')
		  { 
			 $get_data1 = DB::table('tbl_warehouse')
			 ->select('tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_warehouse.id')
			 ->where('tbl_warehouse.warehouse_type','=',1)					
			 ->where('tbl_warehouse.id','=',$warehous)					
			 ->get()->all();
				
			 $titlename =$get_data1[0]->warehouse_code.' - '.$get_data1[0]->warehouse_name;
			 $get_sales_material_wise = DB::select("SELECT 
			 SUM(d.total) as total,
			 item.material_name,item.id,item.material_code as mat_code,warehouse_name.id as warehouse_id,DATE(h.created_at) as created_date FROM `tbl_route_invoice_details` as d
			 left join tbl_route_invoice_header as h on d.header_id=h.id 
			 LEFT JOIN tbl_material_master as item on d.material_code=item.id
			 LEFT JOIN tbl_warehouse as warehouse_name on h.warehouse_id=warehouse_name.id
			  WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND warehouse_name.id=".$warehous." AND item.id=".$material."
			 group by item.id,warehouse_id,DATE(h.created_at)
			 ORDER BY DATE(h.created_at) DESC");
		  }
         else if($slug=='sub_region')
	     {
			 $get_data1 = DB::table('tbl_sub_region')
			 ->select('tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_sub_region.id')
			->where('tbl_sub_region.id','=',$warehous)					
			 ->get()->all();
				
			 $titlename =$get_data1[0]->sub_region_code.' - '.$get_data1[0]->sub_region_name;
			
			 $get_sales_material_wise = DB::select("SELECT 
			 SUM(d.total) as total,
			 item.material_name,item.id,item.material_code as mat_code,sub_region_name.id as subregion_id,DATE(h.created_at) as created_date FROM `tbl_route_invoice_details` as d
			 left join tbl_route_invoice_header as h on d.header_id=h.id 
			 LEFT JOIN tbl_material_master as item on d.material_code=item.id
			 LEFT JOIN tbl_warehouse as warehouse_name on h.warehouse_id=warehouse_name.id
			 LEFT JOIN tbl_sub_region as sub_region_name on warehouse_name.sub_region=sub_region_name.id
			  WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND sub_region_name.id=".$warehous." AND item.id=".$material."
			 group by item.id,subregion_id,DATE(h.created_at)
			 ORDER BY DATE(h.created_at) DESC");
		 }
         else
		 {
			 $get_data1 = DB::table('tbl_region')
			 ->select('tbl_region.region_code','tbl_region.region_name','tbl_region.id')
			->where('tbl_region.id','=',$warehous)					
			 ->get()->all();
				
			 $titlename =$get_data1[0]->region_code.' - '.$get_data1[0]->region_name;
			
			 $get_sales_material_wise = DB::select("SELECT 
			 SUM(d.total) as total,
			 item.material_name,item.id,item.material_code as mat_code,region_name.id as region_id,DATE(h.created_at) as created_date FROM `tbl_route_invoice_details` as d
			 left join tbl_route_invoice_header as h on d.header_id=h.id 
			 LEFT JOIN tbl_material_master as item on d.material_code=item.id
			 LEFT JOIN tbl_warehouse as warehouse_name on h.warehouse_id=warehouse_name.id
			 LEFT JOIN tbl_region as region_name on warehouse_name.region=region_name.id
			  WHERE date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND region_name.id=".$warehous." AND item.id=".$material."
			 group by item.id,region_id,DATE(h.created_at)
			 ORDER BY DATE(h.created_at) DESC");
			 
		 }
	   
			foreach($get_sales_material_wise as $row) {
                $temp_date = date('Y-m-d', strtotime($row->created_date));
                $item_name = $row->mat_code.' - '.$row->material_name;
                $final_data_base[$temp_date]  = $row->total;
            } 
		$html = "<table style='width: 100%;' id='example' class='table table-hover       table-striped table-bordered'>
		  <thead class='bg-secondary text-white'> 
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
                                <td>".number_format($date_sale_base,2)."</td>
                            <tr>
                        ";
				  }
                $first_date = date('Y-m-d', strtotime($first_date . ' +1 day'));        
            } 
			$html .= "
                           <tr>
                               <th class='text-right'>Total</th>
                               <th colspan='2' class='text-right'>".number_format($base_item_sales,2)."</th>
                            <tr>";
			 
		 }

            $html .= "
                    </tbody>
                </table>";
		    $return['html'] = $html;
           echo json_encode($return);die;
	  }
	  
	  public function  sales_by_value_route_report_export(Request $request)
	   {
	       //dd($request->subregion1);    
        return Excel::download(new SalesByValueRouteReportExport($request->region1,$request->subregion1,$request->customer1,$request->route1,$request->fromdate1,$request->todate1), 'sales_invoice_report.xlsx');
     
	   }	 
	   
	  /*   public function sales_report_exportpdf1(Request $request)
	 {
		  
		 $region=$request->region;
		$subregion=$request->subregion;
		$warehouse=$request->warehouse;
		$route=$request->route;
		 
		$fromdate=$request->fromdate;
		$todate=$request->todate;  
		 return Excel::download(new SalesReportExport(''), 'sales_report.xlsx');

      } */  
 }
