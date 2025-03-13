<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\CustomerModel;   
use App\Models\SalesmanModel;
use App\Models\MaterialCategoryModel;
use App\Models\BrandTypeModel;
use App\Models\MaterialMasterModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SquReportExport; 
use PDF;

class SquReportController extends Controller 
{
     
    public function list()
	 {		
    $role=login_role_info();
       
			if($role->is_route_access==1)
			{
			    $distributors = CustomerModel::where('customer_type', '=',2)->OrderByDesc('id')->where('status', '=', 'active')->WhereIn('id', explode(",",$role->distributor_id))->get();
			}else{
				  $distributors = CustomerModel::where('customer_type', '=',2)->OrderByDesc('id')->where('status', '=', 'active')->get();
			}
    
         if(count($distributors)>0){
            foreach($distributors as $cus){
                
                $all_customer[] = $cus->id;
            }
            
            $distributorId=implode(",",$all_customer);
        }else{

            $distributorId = 0;
        }
 
        $brands =BrandTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
        if(count($brands)>0){
           foreach($brands as $brand){
               
               $all_brand[] = $brand->id;
           }
           
           $brandId=implode(",",$all_brand);
       }else{

           $brandId = 0;
       }
 
       $material_groups =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
       if(count($material_groups)>0){
          foreach($material_groups as $material_group){
              
              $all_material_group[] = $material_group->id;
          }
          
          $material_groupId=implode(",",$all_material_group);
      }else{

          $material_groupId = 0;
      }
      $type=['0','1','2','4'];
      if($role->is_route_access==1)
			{
         $warehouse =WarehouseModel::where('status', '=', 'active')->OrderByDesc('id')->where('warehouse_type', '=', 1)->WhereIn('id', explode(",",$role->warehouse_id))->get();
     	}  
      else{ 
          $warehouse =WarehouseModel::where('status', '=', 'active')->OrderByDesc('id')->whereIn('warehouse_type',$type)->get();
      }  
         
        if(count($warehouse)>0){ 
        foreach($warehouse as $war){
             
             $all_warehouse[]=$war->id;
             
       }
           $warId=implode(",",$all_warehouse);
      }
      else{
           $warId=0;
      } 
          
		return view('Report.squ_report_list',compact('distributors','distributorId','brands','brandId','material_groups','material_groupId','warehouse','warId'));  
	 }


     public function get_warehouse($distributor)
     {    
         
        //  $data= explode(',',$distributor);
      $role=login_role_info();
     if($role->is_route_access==1)
			{
         $warehouse =WarehouseModel::where('status', '=', 'active')->OrderByDesc('id')->where('warehouse_type', '=', 1)->WhereIn('id', explode(",",$role->warehouse_id))->get();
     	}  
      else{ 
          $warehouse =WarehouseModel::where('status', '=', 'active')->OrderByDesc('id')->where('warehouse_type', '=', 1)->get();
      }
 
        if(count($warehouse)>0){ 
        foreach($warehouse as $war){
             
             $all_warehouse[]=$war->id;
             
       }
           $warId=implode(",",$all_warehouse);
      }
      else{
        $warId=0;
     }
         
      ?>
        <?php if(count($warehouse) > 1){ ?>
        <option value="0" data-value="<?php echo $warId ?>">Select All</option>
      <?php }  
         
      foreach($warehouse as $warehouses)
        {
             
          ?>
            <option value="<?php echo $warehouses->id ?>"  ><?php echo $warehouses->warehouse_code.' - '.ucfirst($warehouses->warehouse_name) ?></option>	
          <?php  	   	
        } 
    }
 
    public function get_route($warehouse)      
    { 
       
        $data=explode(',',$warehouse);

        $routes =RouteModel::whereIn('warehouse_id', $data)->where('status', '=', 'active')->get();

        if(count($routes) > 0){
             foreach($routes as $route){
                 
                 $all_route[] = $route->id;
             }
             
             $routeId=implode(",",$all_route);

        }else{

            $routeId = 0;
        }

        ?>
        <?php if(count($routes) > 1){ ?>
        <option  value="0" data-value="<?php echo $routeId ?>">Select All</option>
        <?php }
        foreach($routes as $route)
        {
            ?>
            <option value="<?php echo $route->id ?>" ><?php echo $route->route_code.' - '.$route->route_name ?></option>	
            <?php  	   	
        }
     }
 
public function get_squ_report($all_warehouse,$route,$brand,$material_group,$fromdate,$todate)
 {  
   //dd($all_distributor,$all_warehouse,$route,$brand,$material_group,$fromdate,$todate); 
    $final_data = array();
    $final_data_d = 0;
    $get_data = DB::table('tbl_transaction_invoice_master as transcation_customer')
    ->leftJoin('tbl_customer', 'transcation_customer.customer_name', '=', 'tbl_customer.id')
    ->leftJoin('tbl_region', 'tbl_customer.region', '=', 'tbl_region.id')
    ->leftJoin('tbl_sub_region', 'tbl_customer.sub_region', '=', 'tbl_sub_region.id')
    ->leftJoin('tbl_customer_category', 'tbl_customer.customer_category', '=', 'tbl_customer_category.id')
    ->leftJoin('tbl_material_master', 'transcation_customer.material_code', '=', 'tbl_material_master.id') 
    ->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id') 
    
    ->select('transcation_customer.customer_name as customer_id', DB::raw('SUM(transcation_customer.base_qty) as total_base_qty'),
    'tbl_customer.customer_name',
    'tbl_customer.address','tbl_customer.contact_no','tbl_customer.owner_name','tbl_region.region_name',
    'tbl_sub_region.sub_region_name','tbl_customer_category.customer_category_name','transcation_customer.material_code',
    'tbl_material_master.brand','tbl_material_master.material_category_id','tbl_material_category.category_name')
     ->whereBetween(DB::raw("(STR_TO_DATE(transcation_customer.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]) 
     ->whereIn('transcation_customer.warehouse_id',explode(",",$all_warehouse)) 
     ->whereIn('tbl_material_master.brand',explode(",",$brand)) 
     ->whereIn('tbl_material_master.material_category_id',explode(",",$material_group)) 
     ->groupBy('transcation_customer.customer_name') 
     ->get();
    // dd($get_data);
     $get_data_group = DB::table('tbl_transaction_invoice_master as transcation_customer') 
    ->leftJoin('tbl_material_master', 'transcation_customer.material_code', '=', 'tbl_material_master.id') 
    ->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id') 
    
    ->select('transcation_customer.customer_name as customer_id','transcation_customer.material_code',
    'tbl_material_master.brand','tbl_material_master.material_category_id','tbl_material_category.category_name')
     ->whereBetween(DB::raw("(STR_TO_DATE(transcation_customer.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]) 
     ->whereIn('transcation_customer.warehouse_id',explode(",",$all_warehouse)) 
     ->whereIn('tbl_material_master.brand',explode(",",$brand)) 
     ->whereIn('tbl_material_master.material_category_id',explode(",",$material_group)) 
     ->groupBy('tbl_material_master.material_category_id') 
     ->get();
          //dd($get_data_group); 
     $get_data_material = DB::table('tbl_material_master as material')
     ->select('material.id','material.material_name' )
     ->where('status', '=', 'active')
     ->get();
     // dd($get_data_material); 
    
  $final_datas = array();
   $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
   <table class='table table-bordered' id='myTable' style='width:100%;'>
    <thead>  
       <th style='min-width:140px; text-align:left;' class='text-left'> Outlet Name</th> 
       <th style='min-width:150px; text-align:left;' class='text-left'> Owner Name</th> 
       <th style='min-width:80px; text-align:left;' class='text-left'> Contact No</th> 
       <th style='min-width:120px; text-align:right;' class='text-right'> Region</th> 
       <th style='min-width:120px; text-align:right;' class='text-right'> Sub Region</th> 
       <th style='min-width:170px; text-align:right;' class='text-right'> Customer Category</th> 
       <th style='min-width:160px; text-align:right;' class='text-right'> Address</th>  
       ";
        
       foreach($get_data_material as  $rows) 
          {
           // dd($rows);
          $html .= "<th style='min-width:250px;   background-color: #2c2c2d6e; text-align:right;'  class='text-justify text-right'> ". (isset($rows->material_name) ? $rows->material_name : 0)."</th>";
            
              } 
              foreach($get_data_group as  $group) 
              {
               // dd($rows);
              $html .= "<th style='min-width:250px;   background-color: #2c2c2d6e; text-align:right;'  class='text-justify text-right'> ". (isset($group->category_name) ? $group->category_name : 0)."</th>";
                
                  } 
                     $html .= "<th style='min-width:160px; text-align:right;' class='text-right'> Total</th> ";

              $html .= "</tr>
       
     </thead>
 <tbody>";
   
   $i=15;
  
$count=count($get_data);	
if($count<1)
{
  $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
}
else 
{ 
 
         
$html .= "</thead>
<tbody>";
  $get_customer = array();
foreach($get_data as $customer =>$customer_details){	
     //dd($customer_details);
 $html .= "<tr>
 <td class='font-weight-bold  text-left'>".ucfirst($customer_details->customer_name)."</td>
 <td class='font-weight-bold  text-left'>".ucfirst($customer_details->owner_name)."</td> 
 <td class='font-weight-bold  text-left'>".ucfirst($customer_details->contact_no)."</td> 
 <td class='font-weight-bold  text-left'>".ucfirst($customer_details->region_name)."</td> 
 <td class='font-weight-bold  text-left'>".ucfirst($customer_details->sub_region_name)."</td> 
 <td class='font-weight-bold  text-left'>".ucfirst($customer_details->customer_category_name)."</td> 
 <td class='font-weight-bold  text-left'>".ucfirst($customer_details->address)."</td> 
";  
   foreach($get_data_material as $mat => $material_de){
      // dd($material_de);
      $get_material_qty = DB::table('tbl_transaction_invoice_master as transcation_customer') 
      ->select('transcation_customer.customer_name', DB::raw('SUM(transcation_customer.base_qty) as base_qty'),
      'transcation_customer.material_code')
      ->where('transcation_customer.material_code',$material_de->id)
      ->where('transcation_customer.customer_name',$customer_details->customer_id)
      ->groupBy('transcation_customer.material_code')
      ->first(); 
     //dd($get_material_qty->base_qty);
     
  $html .= " 
  <td class='font-weight-bold  text-right'>".(isset($get_material_qty->base_qty) ? /* $get_material_qty->base_qty &&  */$get_material_qty->base_qty : 0 )."</td>
  
 "; 
         
     }  
     foreach($get_data_group as  $group) 
     {
      $get_data_group_loop = DB::table('tbl_transaction_invoice_master as transcation_customer') 
      ->leftJoin('tbl_material_master', 'transcation_customer.material_code', '=', 'tbl_material_master.id') 
       ->select('transcation_customer.customer_name as customer_id','transcation_customer.material_code',
        DB::raw('SUM(transcation_customer.base_qty) as group_base_qty'),
      'tbl_material_master.brand','tbl_material_master.material_category_id')
      ->where('tbl_material_master.material_category_id',$group->material_category_id)
      ->where('transcation_customer.customer_name',$customer_details->customer_id) 
       ->groupBy('tbl_material_master.material_category_id') 
       ->first(); 
       
    $html .= " 
   <td class='font-weight-bold  text-right'>".(isset($get_data_group_loop->group_base_qty) ? /* $get_material_qty->base_qty &&  */$get_data_group_loop->group_base_qty : 0 )."</td>
    ";  
   }  
$html .= " 
<td class='font-weight-bold  text-right'>".(isset($customer_details->total_base_qty) ? $customer_details->total_base_qty : 0 )."</td>

"; 
  }   
 //dd($customer_details->material_code);
$html .=" 
</tbody>
<tfoot>  
</tfoot> 
</table>";
}
$return['html'] = $html;
echo json_encode($return);die;  
}   
public function squ_report_export_xls(Request $request)
{    
  //  dd($request);
 return Excel::download(new SquReportExport($request->fromdate1,$request->todate1,$request->distributor1,$request->warehouse1,$request->route1,$request->brand1,$request->material_group1),'squ_report.xlsx');
} 
 
}