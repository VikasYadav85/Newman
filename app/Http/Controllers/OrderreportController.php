<?php

namespace App\Http\Controllers;

use App\Models\Orderreport;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use App\Models\MaterialMasterModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Orderreportexport;
use Illuminate\Http\Request;

class OrderreportController extends Controller
{
    public function list() 
	{		
	 
		$role=login_role_info();
       
		if($role->is_route_access==1)
		{	
	        $region =RegionTypeModel::where('status', '=', 'active')->WhereIn('id', explode(",",$role->regin_id))->OrderByDesc('id')->get();
		}else{

			$region =RegionTypeModel::where('status', '=', 'active')->where('status', '=', 'active')->OrderByDesc('id')->get();
		}
	 	 
		 foreach($region as $key=> $reg){

            $all_region[$key] = $reg->id; 
		 
	   }
     
      $regId=implode(",",$all_region);
	
		return view('Report.order_report' ,compact('regId','region') );  
	}
    public function get_route()
    {
        $route =DB::table('tbl_route')
       ->where('status', '=', 'active')->OrderByDesc('id')->get()->all();
   
       if(count($route)>0){
               foreach($route as $cus){ 
                   $all_route[] = $cus->id;
               } 
               $routeId=implode(",",$all_route);
           }else{

               $routeId = 0;
           } 
       ?>
        
       <?php if(count($route) > 0){ ?>

       <?php }

         foreach($route as $route_name)
         {
           ?>
             <option value="<?php echo $route_name->id ?>"  ><?php echo $route_name->route_code.' - '.$route_name->route_name  ?></option>	
          <?php  	   	
         }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function get_route_customer($route,$customeradd)
    {
        $data1 = explode(',',$route);
	    
	    $customer =DB::table('tbl_customer')
		 ->whereIn('route_id',$data1)
		->where('status', '=', 'active')->OrderByDesc('id')->get()->all();
		
		$cert=explode(",",$customeradd);
		
		if(count($customer)>0){
				foreach($customer as $cus){ 
					$all_customer[] = $cus->id;
				} 
				$customerId=implode(",",$all_customer);
			}else{

				$customerId = 0;
			} 
			 
		?>
	 	<?php    
       foreach($customer as $customer_name)
		  {
			?>
			  <option value="<?php echo $customer_name->id ?>" <?php if($customer_name->id ==in_array($customer_name->id,$cert)) { echo "selected"; } ?> ><?php echo $customer_name->customer_code.' - '.$customer_name->customer_name  ?></option>	 
		   <?php  	   	
		  } 
    }   


	 public function get_customer_order($customer)
	 {
		
						$data1 = explode(',',$customer);
						$get_data1 =DB::table('tbl_route_order_header')
						->leftJoin('tbl_customer', 'tbl_route_order_header.customer_id', '=', 'tbl_customer.id')
						->select('tbl_route_order_header.id','tbl_route_order_header.order_number','tbl_route_order_header.order_date','tbl_customer.customer_name','tbl_customer.customer_code')
						->where('tbl_route_order_header.is_deliver', '=', '1')
						->where('tbl_route_order_header.status', '=', 'approved')
						->whereIn('tbl_route_order_header.customer_id', $data1)
						->get()->all();    
						foreach ($get_data1 as $get_data1s) {
							echo '<option value="' . $get_data1s->id . '">' . $get_data1s->order_number . ' ( ' . ($get_data1s->customer_code) . '-' . $get_data1s->customer_name . ' )-' . $get_data1s->order_date . '</option>';
						}
	 
	 }



    public function get_route_order_report(Request $request,$report_with,$route,$fromdate,$todate,$order_number)
	 {
		 //dd($request,$report_with,$route,$fromdate,$todate,$order_number);
		   			$dataArray = json_decode($request->input('customer'), true);
		   
						if($report_with==1)
						{ 
						$final_data  = array();
						$agent_name  = array(); 
						$agent_id    = array(); 
						$final_total = 0;
			   
					  $query = DB::table("tbl_route_order_header as h")
						->select(DB::raw("SUM(h.total_invoice_value) as total_invoice_value"), 'currency.currency_notation',
							'h.order_number', 'h.order_date', 'h.id as header_ids',
							'customer1.customer_code as cust_code',
							'customer1.customer_name', 'customer1.id', 'route.route_code',
							'route.route_name', 'route.id', 'h.created_at')
						 ->leftJoin('tbl_customer as customer1', 'h.customer_id', '=', 'customer1.id')
					 	 ->leftJoin('tbl_currency_type as currency', 'h.currency_id', '=', 'currency.id')
					 	 ->leftJoin('tbl_route as route', 'h.route_id', '=', 'route.id')
						 ->whereDate('h.created_at', '>=', $fromdate)
						 ->whereDate('h.created_at', '<=', $todate)
						 ->groupBy('h.id');

					  $query->when($order_number != '', function ($query) use ($order_number) {
						 $query->whereIn('h.id', explode(",", $order_number));
					});
					$query->when($route != '', function ($query) use ($route) {
						$query->whereIn('h.route_id', explode(",", $route));
				   });
					$query->when(!empty($dataArray), function ($query) use ($dataArray) {
						 $query->whereIn('h.customer_id', $dataArray);
					});
 
					$get_sales_header_data = $query->get();

					// dd($get_sales_header_data);

			  $count=count($get_sales_header_data);  	   
			  $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'><table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
				  <thead class='bg-secondary text-white'> 	
				  <tr style=' color: white; background-color: #00000f;'>
				  <th style='min-width: 150px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Order No.</th>
				  <th style='min-width: 220px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Order Date</th>
				  <th style='min-width: 208px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Route Name</th>
				  <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>
				  <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Invoice Value</th>
				  
				  
				  ";
			  $i=5;
			
			  $count=count($get_sales_header_data);	 
			
			  if($count<1)
			  {
				   $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
			  }
			  else 
				  {
				  $html .= "</thead>
				  <tbody>";
				  $total_base_sales  = array(); 
				   
			  foreach($get_sales_header_data as $key=> $header ) 
			  {  
				 $payment_status1='';
   
				 $outstanding= DB::table('tbl_outstanding_details')
							  ->select('tbl_outstanding_details.amount_outsatnding')
							  ->where('tbl_outstanding_details.invoice_id',$header->header_ids)
							  ->get()->first();
				  
					 if($outstanding==null){
						   $payment_status1="Fully Paid";
					  }
					  elseif($outstanding->amount_outsatnding == $header->total_invoice_value){
						   $payment_status1="Pending";
					  }elseif($outstanding->amount_outsatnding < $header->total_invoice_value){
						   $payment_status1="Partial";
					  } 
					 
					  $model  =  $header->header_ids  >  0   ? "modal" : "";
					  $data_target  = $header->header_ids  > 0  ? "#myModal_sales" : "";
					  $class= $header->header_ids  > 0  ? " report_modal" : "";  
					  $final_total += $header->total_invoice_value;	
  
					  $html .= "<tr class='font-weight-bold text-justify text-left ".$class."' data-toggle=".$model." data-target=".$data_target." data-id=".$header->header_ids." date-id=".$fromdate." dates-id=".$todate." invoice-no=".$header->header_ids.">
					  <td class='font-weight-bold  text-left'>".$header->order_number."</td>
					  <td class='font-weight-bold  text-left'>".date("Y m d g:i A", strtotime($header->order_date))."</td>
					  <td class='font-weight-bold  text-left'>". $header->route_code.'-'.$header->route_name."</td>
					  <td class='font-weight-bold  text-left'>".$header->cust_code.'-'.$header->customer_name."</td>
					  <td class='font-weight-bold  text-right'>".number_format($header->total_invoice_value,2)."</td>
				
					   
					  </tr>"; 
			  }  
			   
			  $html .="<tr>
			  <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right' colspan='4'>Total</th>
			  <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total,2)."</th></tr> 
			  </tfoot> 
			  </tbody>
				  </table>";
				  }
			  $return['html'] = $html;
			  echo json_encode($return);die;      
			 }
	   elseif($report_with==2)
	   {
	
			$final_data  = array();
			$agent_name  = array(); 
			$agent_id    = array(); 
			$final_total = 0;
			$final_qtys = 0; 
		  
		$query = DB::table("tbl_route_order_header as h")
		->select(DB::raw("SUM(d.net_amount) as net_amount"),DB::raw("SUM(d.vat) as vat"),'currency.currency_notation',
		  'h.order_number','h.order_date','h.id as header_ids',
		  'customer1.customer_code as cust_code',
		  'customer1.customer_name','customer1.id','route.route_code',
		  'route.route_name','route.id','h.created_at','item.material_code','item.material_name','d.unite_price','unit.unit_notation','d.quantity') 
			->leftjoin('tbl_route_order_details as d', 'h.id','=','d.header_id')
		 ->leftJoin('tbl_customer as customer1', 'h.customer_id', '=', 'customer1.id')
		 ->leftjoin('tbl_material_master as item', 'd.material_id','=','item.id')
		 ->leftjoin('tbl_unit_of_measurement as unit', 'd.uom_id','=','unit.id')
		  ->leftJoin('tbl_currency_type as currency', 'h.currency_id', '=', 'currency.id')
		  ->leftJoin('tbl_route as route', 'h.route_id', '=', 'route.id')
		 ->whereDate('h.created_at', '>=', $fromdate)
		 ->whereDate('h.created_at', '<=', $todate)
		 ->groupBy('d.id');


		 $query->when($order_number != '', function ($query) use ($order_number) {
			$query->whereIn('h.id', explode(",", $order_number));
	   });
	   $query->when($route != '', function ($query) use ($route) {
		   $query->whereIn('h.route_id', explode(",", $route));
	  });
	   $query->when(!empty($dataArray), function ($query) use ($dataArray) {
			$query->whereIn('h.customer_id', $dataArray);
	   });
		 $get_sales_details_data =$query->get();

			 
			$html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'><table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
			  <thead class='bg-secondary text-white'> 	
			  <tr style=' color: white; background-color: #00000f;'>
			  
			  <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Order No.</th>
			  <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Order Date</th>
			  <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Route Name</th>
			  <th style='min-width: 211px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>
			  <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
			  <th style='min-width: 242px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Material Discription</th>
			  <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Unit</th>
			  <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Unit Price</th>
			  <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Quantity</th>
			  <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Total Value</th> ";
			  $i=5;
			
			$count=count($get_sales_details_data);	 
	
			  if($count<1)
			  {
			  $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
			  }
			  else 
			  {
			  $html .= "</thead>
			  <tbody>";
			  $total_base_sales  = array(); 
				
			  foreach($get_sales_details_data as $key => $details ) 
			   //dd($rtname);
			  {  
				  $final_qtys += $details->quantity; 
				  $final_total += $details->net_amount + $details->vat;
					  $html .= "<tr>
					  <td class='font-weight-bold  text-left'>".$details->order_number."</td>
					  <td class='font-weight-bold  text-left'>".date("Y m d g:i A", strtotime($details->order_date))."</td>
					  <td class='font-weight-bold  text-left'>".$details->route_code.'-'.$details->route_name."</td>
					  <td class='font-weight-bold  text-left'>".$details->cust_code.'-'.$details->customer_name ."</td>
					  <td class='font-weight-bold  text-left'>".$details->material_code."</td>
					  <td class='font-weight-bold  text-left'>".$details->material_name."</td>
					  <td class='font-weight-bold  text-left'>".$details->unit_notation."</td>
					  <td class='font-weight-bold  text-right'>".number_format($details->unite_price,2)."</td>
					  <td class='font-weight-bold  text-right'>".$details->quantity."</td>
					  <td class='font-weight-bold  text-right'>".number_format($details->net_amount + $details->vat,2)."</td>
					  </tr>";  
			  }
			  
			  $html .="<tr>
			  <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right' colspan='8'>Total</th>
			  <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_qtys,2)."</th>
			  <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total,2)."</th>
			  </tr> 
			  </tfoot> 
			  </tbody>
				  </table>";
				  }
			  $return['html'] = $html;
			  echo json_encode($return);die;  
			}		  
					 
	   }// function ending

	   public function get_order_report_pop(Request $request)
	   { 
		
		  
		 $final_data  = array();
		 $agent_name     = array(); 
		 $agent_id     = array(); 
		 $final_total = 0;
		 
	 $get_sales_details_data = DB::select("SELECT h.order_number,h.order_date,route.route_code,route.route_name,customer.customer_code as cust_code,
	 customer.customer_name,item.material_code,item.material_name,d.unite_price,unit.unit_notation,
	 d.quantity, d.net_amount as net_amount,d.vat as vat,h.created_at  
	 FROM `tbl_route_order_header` as h
	 left JOIN tbl_route_order_details as d on h.id=d.header_id 
	 LEFT JOIN tbl_material_master as item on d.material_id=item.id
	 LEFT JOIN tbl_unit_of_measurement as unit on d.uom_id=unit.id
	 LEFT JOIN tbl_customer as customer on h.customer_id=customer.id
	  
	 LEFT JOIN tbl_route as route on h.route_id=route.id  
	 WHERE h.id in(".$request->invoice_no.")  ") ; 
  // dd($get_sales_details_data);
	 $count=count($get_sales_details_data);   
		   foreach($get_sales_details_data as $key=> $route)   
	   {
		   $inv_date=str_split($route->created_at,10);
		   
		   $final_data['in_no'][$key] = $route->order_number;
		   $final_data['in_date'][$key] = $route->order_date; 
		  
		   $final_data['m_code'][$key] = $route->material_code;
		   $final_data['m_name'][$key] = $route->material_name;
		   $final_data['unit'][$key] = $route->unit_notation;
		   $final_data['unit_price'][$key] = $route->unite_price;
		   $final_data['qty'][$key] = $route->quantity;
		   $final_data['total_value'][$key] = $route->net_amount; 
		   $final_data['vat'][$key] = $route->vat; 
		   $final_total += $route->net_amount + $route->vat; 
		   $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name;   
		   $agent_id[]=$final_data;
	   } 
		
	  
			  // dd($final_data_pop);  
		   $html = "<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
 
				 <thead class='text-white'>                        
				<tr style='background-color: #00000f;'>
				<th >Order No.</th>
				 
				<th >Route Name</th> 
				<th >Material Code</th>
				<th >Material Discription</th>
				<th >Unit</th>
				<th >Unit Price</th>
				<th >Quantity</th>
				<th >Total Value</th>
				</tr>
				</thead>
				<tbody>";
				$total_qty =0;
				foreach($final_data['rr_name'] as $r_names => $rtname ) 
				//dd($rtname);
			   {  
					   $html .= "<tr><td class='font-weight-bold  text-left'>".$final_data['in_no'][$r_names]."</td>
						<td class='font-weight-bold  text-left'>".$rtname."</td> 
					   <td class='font-weight-bold  text-left'>".$final_data['m_code'][$r_names]."</td>
					   <td class='font-weight-bold  text-left'>".$final_data['m_name'][$r_names]."</td>
					   <td class='font-weight-bold  text-left'>".$final_data['unit'][$r_names]."</td>
					   <td class='font-weight-bold  text-right'>".number_format($final_data['unit_price'][$r_names],2)."</td>
					   <td class='font-weight-bold  text-right'>".$final_data['qty'][$r_names]."</td>
					   <td class='font-weight-bold  text-right'>".number_format($final_data['total_value'][$r_names] + $final_data['vat'][$r_names],2)."</td>
					   </tr>"; 
				
			   }
				$html .= "
					<tr>
					<th ></th>
					<th ></th>
					<th ></th>
					<th ></th>
					<th ></th>
					<th ></th>
						<th class='text-center'>Total</th>
						<th class='   text-right'>".number_format($final_total,2)."</th>
					 <tr>";
		   $html .= " 
						 </tbody>
					 </table>";
			 $return['html'] = $html;
				echo json_encode($return);die;
			  
		  } 
		   
		  public function order_report_export(Request $request){   
			
		   return Excel::download(new Orderreportexport($request->fromdate1,$request->todate1,$request->report_with1,$request->order_number1,$request->route1,$request->customer1), 'Order_report.xlsx'); 
	
	   }
    public function show(Orderreport $orderreport)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Orderreport  $orderreport
     * @return \Illuminate\Http\Response
     */
    public function edit(Orderreport $orderreport)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Orderreport  $orderreport
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Orderreport $orderreport)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Orderreport  $orderreport
     * @return \Illuminate\Http\Response
     */
    public function destroy(Orderreport $orderreport)
    {
        //
    }
}
