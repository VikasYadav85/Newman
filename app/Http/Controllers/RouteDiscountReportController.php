<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use App\Models\MaterialMasterModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RouteDiscountReportExport;
class RouteDiscountReportController extends Controller
  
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
            
        
            return view('Report.route_transaction_discount_report' ,compact('regId','region') );  
        }
        
           public function get_subregion_data($id)
        {
            $data = explode(',',$id);
            
            $role=login_role_info();
         
            if($role->is_route_access==1)
            {	
                $sub_region =SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$data)->where('status', '=', 'active')->WhereIn('id', explode(",",$role->sub_region_id));
                
            }else {
      
                 $sub_region =SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$data)->where('status', '=', 'active');
            
            } 
             
            if(count($sub_region)>0){
                foreach($sub_region as $subreg){
                    
                    $all_subregion[] = $subreg->id;
                }
                $subregId=implode(",",$all_subregion);
            }else{ 
                $subregId = 0;
            } 
            ?>
             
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
          public function get_warehouse_data($id)
         { 
             $data1 = explode(',',$id);
            
             $type=['0','1','2','4'];
             $role=login_role_info();
         
             if($role->is_route_access==1)
             {	
                $warehouse = WarehouseModel::whereIn('warehouse_type',$type)
                    ->Where(function ($query) use($data1) {
                      for ($i = 0; $i < count($data1); $i++){
                        $query->orwhere('sub_region', 'like',  '%' . $data1[$i] .'%');
                      }      
                    })
                    ->where('status', '=', 'active')->WhereIn('id', explode(",",$role->warehouse_id))->get();
     
             }else {
     
                 $warehouse = WarehouseModel::whereIn('warehouse_type',$type)
                    ->Where(function ($query) use($data1) {
                      for ($i = 0; $i < count($data1); $i++){
                        $query->orwhere('sub_region', 'like',  '%' . $data1[$i] .'%');
                      }      
                     })
                  ->where('status', '=', 'active')->get();
             } 
                  
                 if(count($warehouse)>0){
                    foreach($warehouse as $cus){ 
                        $all_warehouse[] = $cus->id;
                    } 
                    $warehouseId=$all_warehouse;
                }else{
    
                    $warehouseId = 0; 
                } 
             
            $route =DB::table('tbl_route')
             ->whereIn('warehouse_id',$warehouseId)
            ->where('status', '=', 'active')->OrderByDesc('id')->get()->all();
            //dd($route);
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
            <option  value="0" data-value="<?php echo $routeId ?>">Select All</option>
            <?php }
    
              foreach($route as $route_name)
              {
                ?>
                  <option value="<?php echo $route_name->id ?>"  ><?php echo $route_name->route_code.' - '.$route_name->route_name  ?></option>	
               <?php  	   	
              }
              }
              
              // for customer dropdown function 
        public function get_customer_data($id)
         { 
           
             $data1 = explode(',',$id);
            
            $customer =DB::table('tbl_customer')
             ->whereIn('route_id',$data1)
            ->where('status', '=', 'active')->OrderByDesc('id')->get()->all();
            
            if(count($customer)>0){
                    foreach($customer as $cus){ 
                        $all_customer[] = $cus->id;
                    } 
                    $customerId=implode(",",$all_customer);
                }else{
    
                    $customerId = 0;
                } 
            ?>
             <?php if(count($customer) > 0){ ?>
            <option  value="0" data-value="<?php echo $customerId ?>">Select All</option>
            <?php }
    
              foreach($customer as $customer_name)
              {
                ?>
                  <option value="<?php echo $customer_name->id ?>"  ><?php echo $customer_name->customer_code.' - '.$customer_name->customer_name  ?></option>	 
               <?php  	   	
              }
         }
               
              
     public function get_route_transaction_discount_reports(Request $request,$report_with,$region,$subregion,$route,$fromdate,$todate)
       {
                ini_set('memory_limit', '-1');
              if($request->customer!='s')  
              {
               if($report_with==1)
               { 
                   $data = explode(',',$request->customer);
                  
                    $final_data  = array();
                    $agent_name  = array(); 
                    $agent_id    = array(); 
                    $final_total = 0;
                    $final_total_disc = 0;
              $get_data= DB::table('tbl_customer')
              ->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id') 
              ->where('tbl_customer.status','=','active')
              ->whereIn('tbl_customer.id',$data)->get(); 
              
              foreach($get_data as $key=> $tbl_customere)
            {
              $agent_name[$tbl_customere->id] = $tbl_customere->customer_name;
              $agent_id[]=$tbl_customere->id; 
              //dd($agent_name);
            }  
                 
              $get_sales_header_data= DB::select("SELECT h.*, h.total_invoice_value as total_invoice_value,
              h.invoice_number,h.invoice_date,h.id as header_ids,
              h.total_invoice_value,h.total_discount,
              customer.customer_code as cust_code,
              customer.customer_name,customer.id,route.route_code ,
              route.route_name,route.id,h.created_at,
              h.is_counter
              
              FROM `tbl_route_invoice_header` as h
              LEFT JOIN tbl_customer as customer on h.customer_name=customer.id
              LEFT JOIN tbl_currency_type on h.currency_id = tbl_currency_type.id
              LEFT JOIN tbl_route as route on h.route_id=route.id  
              WHERE h.is_counter = '0' AND h.reverse_flag = '0' AND date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND customer.id in (".implode(',',$agent_id).") group by h.id") ;
                
             // dd($get_sales_header_data);  
              $count=count($get_sales_header_data);  
               //dd($count);
                  foreach($get_sales_header_data as $key=> $route)
              {
                //    $inv_date=str_split($route->created_at,10);
                  $final_data['header_id'][$key] = $route->header_ids;
                  $final_data['in_no'][$key] = $route->invoice_number;
                  $final_data['in_date'][$key] = $route->invoice_date; 
                  $final_data['cus_name'][$key] = $route->cust_code.'-'.$route->customer_name; 
                  $final_data['in_value'][$key] =  $route->total_invoice_value;
                  $final_data['total_discount'][$key] =  $route->total_discount;
                  $final_total_disc += $route->total_discount;	
                  $final_total += $route->total_invoice_value;			  
                  $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name;   
                  // $agent_id[]=$final_data;
                 
              } 
                         
              $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'><table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
                <thead class='bg-secondary text-white'> 	
                <tr style=' color: white; background-color: #00000f;'>
                <th style='min-width: 150px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice No.</th>
                <th style='min-width: 220px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice Date</th>
                <th style='min-width: 208px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Route Name</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Discount Value</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Invoice Value</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Payment Status</th>
                 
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
                     //dd($agent_id);
                //dd($final_data);
                foreach($final_data['rr_name'] as $r_names => $rtname ) 
                 //dd($rtname);
                {  
                 $payment_status1='';
                   $count= DB::table('tbl_route_invoice_header')->select('tbl_route_invoice_header.id')->where('tbl_route_invoice_header.invoice_number','!=', ' ')->get()->first();
                     
                    if(empty($count))
                    {
                        $payment_status1="Pending";
                    }else{
                        $payment_status1="Fully Paid";
                    }
                    $model  =  $rtname  >  0   ? "modal" : "";
                    $data_target  = $rtname  > 0  ? "#myModal_sales" : "";
                    $class= $rtname  > 0  ? " report_modal" : "";  
    
                        $html .= "<tr class='font-weight-bold text-justify text-left ".$class."' data-toggle=".$model." data-target=".$data_target." data-id=".$rtname." date-id=".$fromdate." dates-id=".$todate." invoice-no=".$final_data['header_id'][$r_names].">
                        <td class='font-weight-bold  text-left'>".$final_data['in_no'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".date("Y m d g:i A", strtotime($final_data['in_date'][$r_names]))."</td>
                        <td class='font-weight-bold  text-left'>".$rtname."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['cus_name'][$r_names]."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['total_discount'][$r_names],2)."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['in_value'][$r_names],2)."</td>
                        <td class='font-weight-bold  text-left'>".$payment_status1."</td>
                         
                        </tr>"; 
                }  
                
                $html .="<tr>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right' colspan='4'>Total</th>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total_disc,2)."</th>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total,2)."</th>
                </tr> 
                </tfoot> 
                </tbody>
                    </table>";
                    }
                $return['html'] = $html;
                echo json_encode($return);die;      
               }
         elseif($report_with==2)
         {
              $data = explode(',',$request->customer);  
              $final_data  = array();
              $agent_name  = array(); 
              $agent_id    = array(); 
              $final_total = 0;
              $final_total_disc = 0;
              $get_data= DB::table('tbl_customer')
              ->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id') 
              ->where('tbl_customer.status','=','active')
              ->whereIn('tbl_customer.id',$data)->get(); 
             // dd($get_data);
              foreach($get_data as $key=> $tbl_customere)
            {
              $agent_name[$tbl_customere->id] = $tbl_customere->customer_name;
              $agent_id[]=$tbl_customere->id; 
              //dd($agent_name);
            }
            
            $get_sales_details_data = DB::select("SELECT h.invoice_number,h.invoice_date,route.route_code,route.route_name,customer.customer_code as cust_code ,customer.customer_name,customer.id,item.material_code,item.material_name,d.unite_price,unit.unit_notation,d.quantity, d.net_amount as net_amount ,d.vat as vat ,h.created_at ,h.is_counter ,d.discount 
            FROM `tbl_route_invoice_header` as h
            left JOIN tbl_route_invoice_details as d on h.id=d.header_id 
            LEFT JOIN tbl_material_master as item on d.material_code=item.id
            LEFT JOIN tbl_unit_of_measurement as unit on d.uom_id=unit.id
            LEFT JOIN tbl_customer as customer on h.customer_name=customer.id 
            LEFT JOIN tbl_route as route on h.route_id=route.id  
            
            WHERE h.is_counter = '0' AND h.reverse_flag = '0' AND date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND customer.id in (".implode(',',$agent_id).") group by d.id"); 
             //dd($get_sales_details_data);
            $count=count($get_sales_details_data); 
            
                  foreach($get_sales_details_data as $key=> $route) 
              {
                   $inv_date=str_split($route->created_at,10);
                  
                  $final_data['in_no'][$key] = $route->invoice_number;
                  $final_data['in_date'][$key] = $route->invoice_date; 
                  $final_data['cus_name'][$key] = $route->cust_code.'-'.$route->customer_name;
                  $final_data['m_code'][$key] = $route->material_code;
                  $final_data['m_name'][$key] = $route->material_name;
                  $final_data['unit'][$key] = $route->unit_notation;
                  $final_data['unit_price'][$key] = $route->unite_price;
                  $final_data['qty'][$key] = $route->quantity;
                  $final_data['total_value'][$key] = $route->net_amount; 
                  $final_data['vat'][$key] = $route->vat; 
                  $final_data['discount'][$key] = $route->discount; 
                  $final_total_disc += $route->discount; 
                  $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name; 
                  $final_total += $route->net_amount + $route->vat;
                  // $agent_id[]=$final_data;
              } 
               
                 //dd($agent_id);
              $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'><table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
                <thead class='bg-secondary text-white'> 	
                <tr style=' color: white; background-color: #00000f;'>
                
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice No.</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice Date</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Route Name</th>
                <th style='min-width: 211px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
                <th style='min-width: 242px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Material Discription</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Unit</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Unit Price</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Quantity</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Discount Value</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Total Value</th> ";
                $i=5;
              
              $count=count($get_sales_details_data);	 
             // dd($count);
                if($count<1)
                {
                $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
                }
                else 
                {
                $html .= "</thead>
                <tbody>";
                $total_base_sales  = array(); 
                     //dd($agent_id);
                foreach($final_data['rr_name'] as $r_names => $rtname ) 
                 //dd($rtname);
                {  
                    
    
                        $html .= "<tr>
                        <td class='font-weight-bold  text-left'>".$final_data['in_no'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".date("Y m d g:i A", strtotime($final_data['in_date'][$r_names]))."</td>
                        <td class='font-weight-bold  text-left'>".$rtname."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['cus_name'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['m_code'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['m_name'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['unit'][$r_names]."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['unit_price'][$r_names],2)."</td>
                        <td class='font-weight-bold  text-right'>".$final_data['qty'][$r_names]."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['discount'][$r_names],2)."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['total_value'][$r_names] + $final_data['vat'][$r_names],2)."</td>
                        </tr>";  
                }
                
                $html .="<tr>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right' colspan='9'>Total</th>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total_disc,2)."</th>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total,2)."</th>
                </tr> 
                </tfoot> 
                </tbody>
                    </table>";
                    }
                $return['html'] = $html;
                echo json_encode($return);die;  
              }
              }//Customer Filter End  
              
            else if($route!='s')
           {
               if($report_with==1)
               { 
                   $data = explode(',',$route);
                   //dd($data);
                    $final_data  = array();
                    $agent_name  = array(); 
                    $agent_id    = array(); 
                    $final_total = 0;
                    $final_total_disc = 0;
              $get_data= DB::table('tbl_route')
              ->select('tbl_route.route_code','tbl_route.route_name','tbl_route.id') 
              ->where('tbl_route.status','=','active')
              ->whereIn('tbl_route.id',$data)->get(); 
             // dd($get_data);
              foreach($get_data as $key=> $routee)
            {
              $agent_name[$routee->id] = $routee->route_name;
              $agent_id[]=$routee->id; 
              //dd($agent_name);
            }
                 
              $get_sales_header_data= DB::select("SELECT h.*,  h.total_invoice_value as total_invoice_value,  h.invoice_number,h.invoice_date,h.total_invoice_value,customer.customer_code as cust_code,h.total_discount,h.id as header_ids,
              customer.customer_name,customer.id,route.route_code ,route.route_name,route.id,h.created_at
              FROM `tbl_route_invoice_header` as h
              LEFT JOIN tbl_customer as customer on h.customer_name=customer.id
              LEFT JOIN tbl_currency_type on h.currency_id = tbl_currency_type.id
              LEFT JOIN tbl_route as route on h.route_id=route.id  
              WHERE h.is_counter = '0' AND h.reverse_flag = '0' AND date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND route.id in (".$route.") group by h.id") ;
                
             //dd($get_sales_header_data);  
              $count=count($get_sales_header_data);  
               //dd($count);
                  foreach($get_sales_header_data as $key=> $route)
              {
                   $inv_date=str_split($route->created_at,10);
                   $final_data['header_id'][$key] = $route->header_ids;
                  $final_data['in_no'][$key] = $route->invoice_number;
                  $final_data['in_date'][$key] = $route->invoice_date; 
                  $final_data['cus_name'][$key] = $route->cust_code.'-'.$route->customer_name;
                  $final_data['total_discount'][$key] =  $route->total_discount;
                  $final_data['in_value'][$key] =  $route->total_invoice_value;
                  $final_total_disc += $route->total_discount;	 
                  $final_total += $route->total_invoice_value;			  
                  $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name;   
                  // $agent_id[]=$final_data;
                 
              } 
                         
              $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'><table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
                <thead class='bg-secondary text-white'> 	
                <tr style=' color: white; background-color: #00000f;'>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice No.</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice Date</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Route Name</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Discount Value</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Invoice Value</th> 
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Payment Status</th>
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
                     //dd($agent_id);
                foreach($final_data['rr_name'] as $r_names => $rtname ) 
                 //dd($rtname);
                {  
                 $payment_status1='';
                   $count= DB::table('tbl_route_invoice_header')->select('tbl_route_invoice_header.id')->where('tbl_route_invoice_header.invoice_number','!=', ' ')->get()->first();
                     
                    if(empty($count))
                    {
                        $payment_status1="Pending";
                    }else{
                        $payment_status1="Fully Paid";
                    }
                    $model  =  $rtname  >  0   ? "modal" : "";
                    $data_target  = $rtname  > 0  ? "#myModal_sales" : "";
                    $class= $rtname  > 0  ? " report_modal" : "";  
    
                        $html .= "<tr class='font-weight-bold text-justify text-left ".$class."' data-toggle=".$model." data-target=".$data_target." data-id=".$rtname." date-id=".$fromdate." dates-id=".$todate." invoice-no=".$final_data['header_id'][$r_names].">
                        <td class='font-weight-bold  text-left'>".$final_data['in_no'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".date("Y m d g:i A", strtotime($final_data['in_date'][$r_names]))."</td>
                        <td class='font-weight-bold  text-left'>".$rtname."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['cus_name'][$r_names]."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['total_discount'][$r_names],2)."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['in_value'][$r_names],2)."</td>
                        <td class='font-weight-bold  text-left'>".$payment_status1."</td>
                        </tr>"; 
                }  
                
                $html .="<tr>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right' colspan='4'>Total</th>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total_disc,2)."</th>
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
              $data = explode(',',$route);  
              $final_data  = array();
              $agent_name  = array(); 
              $agent_id    = array(); 
              $final_total = 0;
              $final_total_disc = 0;
              $get_data= DB::table('tbl_route')
              ->select('tbl_route.route_code','tbl_route.route_name','tbl_route.id') 
              ->where('tbl_route.status','=','active')
              ->whereIn('tbl_route.id',$data)->get(); 
             // dd($get_data);
              foreach($get_data as $key=> $routee)
            {
              $agent_name[$routee->id] = $routee->route_name;
              $agent_id[]=$routee->id;  
              //dd($agent_name);
            }
            $get_sales_details_data = DB::select("SELECT h.invoice_number,h.invoice_date,route.route_code,route.route_name,customer.customer_code as cust_code ,customer.customer_name,item.material_code,item.material_name,d.unite_price,unit.unit_notation,d.quantity, d.net_amount as net_amount ,d.vat as vat ,h.created_at,d.discount
            FROM `tbl_route_invoice_header` as h
            left JOIN tbl_route_invoice_details as d on h.id=d.header_id 
            LEFT JOIN tbl_material_master as item on d.material_code=item.id
            LEFT JOIN tbl_unit_of_measurement as unit on d.uom_id=unit.id
            LEFT JOIN tbl_customer as customer on h.customer_name=customer.id
             
            LEFT JOIN tbl_route as route on h.route_id=route.id  
            WHERE h.is_counter = '0' AND h.reverse_flag = '0' AND date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND route.id in (".$route.") group by d.id"); 
            //dd($get_sales_details_data);
            $count=count($get_sales_details_data); 
            
                  foreach($get_sales_details_data as $key=> $route) 
              {
                   $inv_date=str_split($route->created_at,10);
                  
                  $final_data['in_no'][$key] = $route->invoice_number;
                  $final_data['in_date'][$key] = $route->invoice_date; 
                  $final_data['cus_name'][$key] = $route->cust_code.'-'.$route->customer_name;
                  $final_data['m_code'][$key] = $route->material_code;
                  $final_data['m_name'][$key] = $route->material_name;
                  $final_data['unit'][$key] = $route->unit_notation;
                  $final_data['unit_price'][$key] = $route->unite_price;
                  $final_data['qty'][$key] = $route->quantity;
                  $final_data['total_value'][$key] = $route->net_amount; 
                  $final_data['vat'][$key] = $route->vat; 
                  $final_data['discount'][$key] = $route->discount; 
                  $final_total_disc += $route->discount; 
                  $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name; 
                  $final_total += $route->net_amount + $route->vat;
                  // $agent_id[]=$final_data;
              } 
               
                 //dd($agent_id);
              $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'><table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
                <thead class='bg-secondary text-white'> 	
                <tr style=' color: white; background-color: #00000f;'>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice No.</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice Date</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Route Name</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Material Discription</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Unit</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Unit Price</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Quantity</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Discount Value</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Total Value</th> ";
                $i=5;
              
              $count=count($get_sales_details_data);	 
             // dd($count);
                if($count<1)
                {
                $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
                }
                else 
                {
                $html .= "</thead>
                <tbody>";
                $total_base_sales  = array(); 
                     //dd($agent_id);
                foreach($final_data['rr_name'] as $r_names => $rtname ) 
                 //dd($rtname);
                {  
                        $html .= "<tr><td class='font-weight-bold  text-left'>".$final_data['in_no'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".date("Y m d g:i A", strtotime($final_data['in_date'][$r_names]))."</td>
                        <td class='font-weight-bold  text-left'>".$rtname."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['cus_name'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['m_code'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['m_name'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['unit'][$r_names]."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['unit_price'][$r_names],2)."</td>
                        <td class='font-weight-bold  text-right'>".$final_data['qty'][$r_names]."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['discount'][$r_names],2)."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['total_value'][$r_names] + $final_data['vat'][$r_names],2)."</td>
                        </tr>"; 
                 
                }
                
                $html .="<tr>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right' colspan='9'>Total</th>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total_disc,2)."</th>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total,2)."</th>
                </tr> 
                </tfoot> 
                </tbody>
                    </table>";
                    }
                $return['html'] = $html;
                echo json_encode($return);die;  
              }
              }//Route Filter End
              
                else if($subregion!='s')  
         { 
            if($report_with==1)
              {
                $data = explode(',',$subregion);
                 
                $final_data  = array();
                $agent_name  = array(); 
                $agent_id    = array(); 
                $final_total = 0;
                $final_total_disc = 0;
                $get_data = DB::table('tbl_sub_region')
                    ->select('tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_sub_region.id')
                    ->where('tbl_sub_region.status','=','active')	
                    ->whereIn('tbl_sub_region.id',$data)					
                    ->get();
                    foreach($get_data as $key=> $sub_region)  
                      {
                         $agent_name[$sub_region->id] = $sub_region->sub_region_name;
                         $agent_id[]=$sub_region->id;
                      }
              $get_sales_header_data= DB::select("SELECT h.*, h.total_invoice_value as total_invoice_value,  h.invoice_number,h.invoice_date,h.total_invoice_value,customer.customer_code as cust_code,h.total_discount,h.id as header_ids,
              customer.customer_name,customer.id,sub_region_name_t.sub_region_code,sub_region_name_t.sub_region_name,
              sub_region_name_t.id ,route.route_code,route.route_name,route.id,h.created_at
              FROM `tbl_route_invoice_header` as h
              LEFT JOIN tbl_customer as customer on h.customer_name=customer.id
              LEFT JOIN tbl_sub_region as sub_region_name_t on h.subregion_id=sub_region_name_t.id 
              LEFT JOIN tbl_route as route on h.route_id=route.id  
              WHERE h.is_counter = '0' AND h.reverse_flag = '0' AND date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND sub_region_name_t.id in (".implode(',',$agent_id).") group by h.id") ;
              
              //dd($get_sales_header_data);
                $count=count($get_sales_header_data);  
               //dd($count);
                  foreach($get_sales_header_data as $key=> $route)
              {
                   $inv_date=str_split($route->created_at,10);
                   $final_data['header_id'][$key] = $route->header_ids;
                  $final_data['in_no'][$key] = $route->invoice_number;
                  $final_data['in_date'][$key] = $route->invoice_date; 
                  $final_data['cus_name'][$key] = $route->cust_code.'-'.$route->customer_name;
                  $final_data['total_discount'][$key] =  $route->total_discount;
                  $final_data['in_value'][$key] =  $route->total_invoice_value;
                  $final_total_disc += $route->total_discount;	 
                  $final_total += $route->total_invoice_value;
                  $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name;   
                  // $agent_id[]=$final_data; 
              } 
              $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'><table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
                <thead class='bg-secondary text-white'> 	
                <tr style=' color: white; background-color: #00000f;'>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice No.</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice Date</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Route Name</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Discount Value</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Invoice Value</th> 
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Payment Status</th>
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
                     //dd($agent_id);
                foreach($final_data['rr_name'] as $r_names => $rtname ) 
                 //dd($rtname);
                {  
                 $payment_status1='';
                   $count= DB::table('tbl_route_invoice_header')->select('tbl_route_invoice_header.id')->where('tbl_route_invoice_header.invoice_number','!=', ' ')->get()->first();
                     
                    if(empty($count))
                    {
                        $payment_status1="Pending";
                    }else{
                        $payment_status1="Fully Paid";
                    }
                    $model  =  $rtname  >  0   ? "modal" : "";
                    $data_target  = $rtname  > 0  ? "#myModal_sales" : "";
                    $class= $rtname  > 0  ? " report_modal" : "";  
    
                        $html .= "<tr class='font-weight-bold text-justify text-left ".$class."' data-toggle=".$model." data-target=".$data_target." data-id=".$rtname." date-id=".$fromdate." dates-id=".$todate." invoice-no=".$final_data['header_id'][$r_names]."><td class='font-weight-bold  text-left'>".$final_data['in_no'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".date("Y m d g:i A", strtotime($final_data['in_date'][$r_names]))."</td>
                        <td class='font-weight-bold  text-left'>".$rtname."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['cus_name'][$r_names]."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['total_discount'][$r_names],2)."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['in_value'][$r_names],2)."</td>
                        <td class='font-weight-bold  text-left'>".$payment_status1."</td>
                        </tr>"; 
                } 
                
                $html .=" <tr>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right' colspan='4'>Total</th>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total_disc,2)."</th>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total,2)."</th>
                </tr> 
                </tfoot> 
                </tbody>
                    </table>"; 
                    }
                $return['html'] = $html;
                echo json_encode($return);die;        
               }
            elseif($report_with==2)
            { 
                $data = explode(',',$subregion);
                 
                $final_data  = array();
                $agent_name     = array(); 
                $agent_id     = array(); 
                $final_total  = 0; 
                $final_total_disc = 0;
                $get_data = DB::table('tbl_sub_region')
                    ->select('tbl_sub_region.sub_region_code','tbl_sub_region.sub_region_name','tbl_sub_region.id')
                    ->where('tbl_sub_region.status','=','active')	
                    ->whereIn('tbl_sub_region.id',$data)					
                    ->get();
                    foreach($get_data as $key=> $sub_region)
                      {
                         $agent_name[$sub_region->id] = $sub_region->sub_region_name;
                         $agent_id[]=$sub_region->id;
                      }
            $get_sales_details_data = DB::select("SELECT h.invoice_number,h.invoice_date,route.route_code,route.route_name,customer.customer_code as cust_code,
            customer.customer_name,item.material_code,item.material_name,d.unite_price,unit.unit_notation,d.quantity,
             d.net_amount as net_amount,d.vat as vat,sub_region_name_t.sub_region_code,sub_region_name_t.sub_region_name,sub_region_name_t.id ,h.created_at ,d.discount
            FROM `tbl_route_invoice_header` as h
            left JOIN tbl_route_invoice_details as d on h.id=d.header_id 
            LEFT JOIN tbl_material_master as item on d.material_code=item.id
            LEFT JOIN tbl_unit_of_measurement as unit on d.uom_id=unit.id
            LEFT JOIN tbl_customer as customer on h.customer_name=customer.id
             LEFT JOIN tbl_sub_region as sub_region_name_t on h.subregion_id=sub_region_name_t.id
            LEFT JOIN tbl_route as route on h.route_id=route.id  
            WHERE h.is_counter = '0' AND h.reverse_flag = '0' AND date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND sub_region_name_t.id in (".implode(',',$agent_id).") group by d.id"); 
            //dd($get_sales_details_data);
            $count=count($get_sales_details_data);   
                  foreach($get_sales_details_data as $key=> $route) 
              {
                   $inv_date=str_split($route->created_at,10);
                  
                  $final_data['in_no'][$key] = $route->invoice_number;
                  $final_data['in_date'][$key] = $route->invoice_date; 
                  $final_data['cus_name'][$key] = $route->cust_code.'-'.$route->customer_name;
                  $final_data['m_code'][$key] = $route->material_code;
                  $final_data['m_name'][$key] = $route->material_name;
                  $final_data['unit'][$key] = $route->unit_notation;
                  $final_data['unit_price'][$key] = $route->unite_price;
                  $final_data['qty'][$key] = $route->quantity;
                  $final_data['total_value'][$key] = $route->net_amount; 
                  $final_data['vat'][$key] = $route->vat; 
                  $final_data['discount'][$key] = $route->discount; 
                  $final_total_disc += $route->discount; 
                  $final_total += $route->net_amount + $route->vat;			  
                  $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name;   
                  // $agent_id[]=$final_data;
              } 
              
                 //dd($agent_id);
              $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'><table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
                <thead class='bg-secondary text-white'> 	
                <tr style=' color: white; background-color: #00000f;'>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice No.</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice Date</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Route Name</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Material Discription</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Unit</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Unit Price</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Quantity</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Discount Value</th>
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
                     //dd($agent_id);
                foreach($final_data['rr_name'] as $r_names => $rtname ) 
                 //dd($rtname);
                {  
                        $html .= "<tr><td class='font-weight-bold  text-left'>".$final_data['in_no'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".date("Y m d g:i A", strtotime($final_data['in_date'][$r_names]))."</td>
                        <td class='font-weight-bold  text-left'>".$rtname."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['cus_name'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['m_code'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['m_name'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['unit'][$r_names]."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['unit_price'][$r_names],2)."</td>
                        <td class='font-weight-bold  text-right'>".$final_data['qty'][$r_names]."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['discount'][$r_names],2)."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['total_value'][$r_names] + $final_data['vat'][$r_names],2)."</td>
                        </tr>"; 
                 
                }
                
                $html .="<tr>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right' colspan='9'>Total</th>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total_disc,2)."</th>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total,2)."</th></tr> 
                </tfoot> 
                </tbody>
                    </table>";
                    }
                $return['html'] = $html; 
                echo json_encode($return);die; 
               
              }
              }//Subregion Filter End
              
      else if($region!='s')  
         { 
            if($report_with==1)
              {
                $data = explode(',',$region);
                 
                $final_data  = array();
                $agent_name     = array(); 
                $agent_id     = array(); 
                $final_total  = 0;
                $final_total_disc = 0;
                $get_data = DB::table('tbl_region')
                  ->select('tbl_region.region_code','tbl_region.region_name','tbl_region.id')
                  ->where('tbl_region.status','=','active')
                  ->whereIn('tbl_region.id',$data)->get()->all();
                    foreach($get_data as $key=> $region)
                      {
                         $agent_name[$region->id] = $region->region_name;
                         $agent_id[]=$region->id;
                      }
              $get_sales_header_data= DB::select("SELECT h.*, h.total_invoice_value  as total_invoice_value,  h.invoice_number,h.invoice_date,h.total_invoice_value,customer.customer_code as cust_code,h.total_discount,h.id as header_ids,
              customer.customer_name,customer.id,sub_region_name_t.sub_region_code,sub_region_name_t.sub_region_name,
              sub_region_name_t.id ,route.route_code,route.route_name,route.id,region_name_t.id ,region_name_t.region_name,h.created_at 
              FROM `tbl_route_invoice_header` as h
              LEFT JOIN tbl_customer as customer on h.customer_name=customer.id
              LEFT JOIN tbl_region as region_name_t on h.region_id=region_name_t.id 
              LEFT JOIN tbl_sub_region as sub_region_name_t on h.subregion_id=sub_region_name_t.id 
              LEFT JOIN tbl_route as route on h.route_id=route.id  
              WHERE h.is_counter = '0' AND h.reverse_flag = '0' AND date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND region_name_t.id  in (".implode(',',$agent_id).") group by h.id") ; 
              
              //dd($get_sales_header_data);
                $count=count($get_sales_header_data);  
               //dd($count);
                  foreach($get_sales_header_data as $key=> $route)
              {
                   $inv_date=str_split($route->created_at,10);
                   $final_data['header_id'][$key] = $route->header_ids;
                  $final_data['in_no'][$key] = $route->invoice_number;
                  $final_data['in_date'][$key] = $route->invoice_date; 
                  $final_data['cus_name'][$key] = $route->cust_code.'-'.$route->customer_name;
                  $final_data['total_discount'][$key] =  $route->total_discount;
                  $final_data['in_value'][$key] =  $route->total_invoice_value;
                  $final_total_disc += $route->total_discount;	
                  $final_total += $route->total_invoice_value;
                  $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name;   
                  // $agent_id[]=$final_data;
                 
              } 
              $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'><table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
                <thead class='bg-secondary text-white'> 	
                <tr style=' color: white; background-color: #00000f;'>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice No.</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Invoice Date</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Route Name</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Discount Value</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Invoice Value</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Payment Status</th>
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
                     //dd($agent_id);
                foreach($final_data['rr_name'] as $r_names => $rtname ) 
                 //dd($rtname);
                {  
                //this code is for paymment status but not correct because payment stat column is not manage in the table
                 $payment_status1='';
                   $count= DB::table('tbl_route_invoice_header')->select('tbl_route_invoice_header.id')->where('tbl_route_invoice_header.invoice_number','!=', ' ')->get()->first();
                     
                    if(empty($count))
                    {
                        $payment_status1="Pending";
                    }else{
                        $payment_status1="Fully Paid";
                    }
                    //closed paymet status code
                
                    $model  =  $rtname  >  0   ? "modal" : "";
                    $data_target  = $rtname  > 0  ? "#myModal_sales" : "";
                    $class= $rtname  > 0  ? " report_modal" : "";  
    
                        $html .= "<tr class='font-weight-bold text-justify text-left ".$class."' data-toggle=".$model." data-target=".$data_target." data-id=".$rtname." date-id=".$fromdate." dates-id=".$todate." invoice-no=".$final_data['header_id'][$r_names]."><td class='font-weight-bold  text-left'>".$final_data['in_no'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".date("Y m d g:i A", strtotime($final_data['in_date'][$r_names]))."</td>
                        <td class='font-weight-bold  text-left'>".$rtname."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['cus_name'][$r_names]."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['total_discount'][$r_names],2)."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['in_value'][$r_names],2)."</td>
                        <td class='font-weight-bold  text-left'>".$payment_status1."</td>
                        </tr>"; 
                } 
                
                $html .="<tr>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right' colspan='4'>Total</th>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total_disc,2)."</th>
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
                $data = explode(',',$region);
                 
                $final_data  = array();
                $agent_name     = array(); 
                $agent_id     = array(); 
                $final_total = 0;
                $final_total_disc = 0;
                $get_data = DB::table('tbl_region')
                  ->select('tbl_region.region_code','tbl_region.region_name','tbl_region.id')
                  ->where('tbl_region.status','=','active')
                  ->whereIn('tbl_region.id',$data)->get()->all();
                    foreach($get_data as $key=> $region)
                      {
                         $agent_name[$region->id] = $region->region_name;
                         $agent_id[]=$region->id;
                      }
            $get_sales_details_data = DB::select("SELECT h.invoice_number,h.invoice_date,route.route_code,route.route_name,customer.customer_code as cust_code,
            customer.customer_name,item.material_code,item.material_name,d.unite_price,unit.unit_notation,
            d.quantity, d.net_amount as net_amount,d.vat as vat,region_name_t.id,h.created_at ,d.discount 
            FROM `tbl_route_invoice_header` as h
            left JOIN tbl_route_invoice_details as d on h.id=d.header_id 
            LEFT JOIN tbl_material_master as item on d.material_code=item.id
            LEFT JOIN tbl_unit_of_measurement as unit on d.uom_id=unit.id
            LEFT JOIN tbl_customer as customer on h.customer_name=customer.id
            LEFT JOIN tbl_region as region_name_t on h.region_id=region_name_t.id  
            LEFT JOIN tbl_route as route on h.route_id=route.id  
            WHERE h.is_counter = '0' AND h.reverse_flag = '0' AND date(h.created_at) >= '".$fromdate."' AND  date(h.created_at) <= '".$todate."' AND region_name_t.id  in (".implode(',',$agent_id).") group by d.id") ; 
         //dd($get_sales_details_data);
            $count=count($get_sales_details_data);   
                  foreach($get_sales_details_data as $key=> $route)   
              {
                  $inv_date=str_split($route->created_at,10);
                  
                  $final_data['in_no'][$key] = $route->invoice_number;
                  $final_data['in_date'][$key] = $route->invoice_date; 
                  $final_data['cus_name'][$key] = $route->cust_code.'-'.$route->customer_name;
                  $final_data['m_code'][$key] = $route->material_code;
                  $final_data['m_name'][$key] = $route->material_name;
                  $final_data['unit'][$key] = $route->unit_notation;
                  $final_data['unit_price'][$key] = $route->unite_price;
                  $final_data['qty'][$key] = $route->quantity;
                  $final_data['total_value'][$key] = $route->net_amount; 
                  $final_data['vat'][$key] = $route->vat; 
                  $final_data['discount'][$key] = $route->discount; 
                  $final_total_disc += $route->discount; 
                  $final_total += $route->net_amount + $route->vat; 
                  $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name;   
                  // $agent_id[]=$final_data;
              } 
               
                 //dd($agent_id);
              $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'><table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'>
                <thead class='bg-secondary text-white'> 	
                <tr style=' color: white; background-color: #00000f;'>
                <th style='min-width: 200px; text-align:left' class='text-justify tfont-weight-bold  text-left'>Invoice No.</th>
                <th style='min-width: 200px; text-align:left' class='text-justify tfont-weight-bold  text-left'>Invoice Date</th>
                <th style='min-width: 200px; text-align:left' class='text-justify tfont-weight-bold  text-left'>Route Name</th>
                <th style='min-width: 200px; text-align:left' class='text-justify tfont-weight-bold  text-left'>Customer Name</th>
                <th style='min-width: 200px; text-align:left' class='text-justify tfont-weight-bold  text-left'>Material Code</th>
                <th style='min-width: 200px; text-align:left' class='text-justify tfont-weight-bold  text-left'>Material Discription</th>
                <th style='min-width: 200px; text-align:left;' class='text-justify tfont-weight-bold  text-left'>Unit</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Unit Price</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Quantity</th>
                <th style='min-width: 200px; text-align:right;' class='text-justify tfont-weight-bold  text-right'>Discount Value</th>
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
                     //dd($agent_id); 
                foreach($final_data['rr_name'] as $r_names => $rtname ) 
                 //dd($rtname);
                {  
                        $html .= "<tr><td class='font-weight-bold  text-left'>".$final_data['in_no'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".date("Y m d g:i A", strtotime($final_data['in_date'][$r_names]))."</td>
                        <td class='font-weight-bold  text-left'>".$rtname."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['cus_name'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['m_code'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['m_name'][$r_names]."</td>
                        <td class='font-weight-bold  text-left'>".$final_data['unit'][$r_names]."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['unit_price'][$r_names],2)."</td>
                        <td class='font-weight-bold  text-right'>".$final_data['qty'][$r_names]."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['discount'][$r_names],2)."</td>
                        <td class='font-weight-bold  text-right'>".number_format($final_data['total_value'][$r_names] + $final_data['vat'][$r_names],2)."</td>
                        </tr>"; 
                 
                }
                
                $html .="<tr>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right' colspan='9'>Total</th>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total_disc,2)."</th>
                <th style='min-width: 200px; font-weight: bold;' class='font-weight-bold text-right'>".number_format($final_total,2)."</th></tr> 
                </tfoot> 
                </tbody>
                    </table>";
                    }
                $return['html'] = $html;
                echo json_encode($return);die; 
              
               
              }
              }//Region Filter End 
                      
                       
              }// function ending
             
              public function get_route_transaction_discount_reports_pop(Request $request)
              { 
                //dd($request);
                 
                $final_data  = array();
                $agent_name     = array(); 
                $agent_id     = array(); 
                $final_total = 0;
                $final_total_disc =0;
            $get_sales_details_data = DB::select("SELECT h.invoice_number,h.invoice_date,route.route_code,route.route_name,customer.customer_code as cust_code,d.discount,
            customer.customer_name,item.material_code,item.material_name,d.unite_price,unit.unit_notation,
            d.quantity, d.net_amount as net_amount,d.vat as vat,h.created_at  
            FROM `tbl_route_invoice_header` as h
            left JOIN tbl_route_invoice_details as d on h.id=d.header_id 
            LEFT JOIN tbl_material_master as item on d.material_code=item.id
            LEFT JOIN tbl_unit_of_measurement as unit on d.uom_id=unit.id
            LEFT JOIN tbl_customer as customer on h.customer_name=customer.id
             
            LEFT JOIN tbl_route as route on h.route_id=route.id  
            WHERE h.id in(".$request->invoice_no.")  ") ; 
         // dd($get_sales_details_data);
            $count=count($get_sales_details_data);   
                  foreach($get_sales_details_data as $key=> $route)   
              {
                  $inv_date=str_split($route->created_at,10);
                  
                  $final_data['in_no'][$key] = $route->invoice_number;
                  $final_data['in_date'][$key] = $route->invoice_date; 
                 
                  $final_data['m_code'][$key] = $route->material_code;
                  $final_data['m_name'][$key] = $route->material_name;
                  $final_data['unit'][$key] = $route->unit_notation;
                  $final_data['unit_price'][$key] = $route->unite_price;
                  $final_data['qty'][$key] = $route->quantity;
                  $final_data['total_value'][$key] = $route->net_amount; 
                  $final_data['vat'][$key] = $route->vat; 
                  $final_data['discount'][$key] = $route->discount; 
                  $final_total_disc += $route->discount; 
                  $final_total += $route->net_amount + $route->vat; 
                  $final_data['rr_name'][$key] = $route->route_code.'-'.$route->route_name;   
                  $agent_id[]=$final_data;
              } 
               
             
                     // dd($final_data_pop);  
                  $html = "<table style='width: 100%;' id='example' class='table table-hover table-striped table-bordered'>
        
                        <thead class='text-white'>                        
                       <tr style='background-color: #00000f;'>
                       <th >Invoice No.</th>
                        
                       <th >Route Name</th> 
                       <th >Material Code</th>
                       <th >Material Discription</th>
                       <th >Unit</th>
                       <th >Unit Price</th>
                       <th >Quantity</th>
                       <th> Discount Value</th>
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
                              <td class='font-weight-bold  text-right'>".number_format($final_data['discount'][$r_names],2)."</td>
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
                               <th class='   text-right'>".number_format($final_total_disc,2)."</th>
                               <th class='   text-right'>".number_format($final_total,2)."</th>
                            <tr>";
                  $html .= " 
                                </tbody>
                            </table>";
                    $return['html'] = $html;
                       echo json_encode($return);die;
                     
                 } 
                 
    
            public function rtsr_export(Request $request){   
             //dd($request);
            return Excel::download(new RouteDiscountReportExport($request->fromdate1,$request->todate1,$request->report_with1,$request->region1,$request->subregion1,$request->route1,$request->customer1), 'route_discount_report.xlsx'); 
     
        }
        
    }
