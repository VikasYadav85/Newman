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
use App\Exports\SlowMovingProductReportExport;
use App\Models\MaterialMasterModel;	
use App\Models\BrandTypeModel;
use App\Models\MaterialCategoryModel;
use App\Models\TypeModel;
use Carbon\Carbon;

use Session;
use PDF;

class SlowMovingProductReportController extends Controller
{
   public function list()
	{		
    $role=login_role_info();
       
		if($role->is_route_access==1)
		{
      $region= RegionTypeModel::where('status', '=', 'active')->whereIn('id',explode(",",$role->regin_id))->orderByDesc('id')->get();
		}
		else{
      $region= RegionTypeModel::where('status', '=', 'active')->orderByDesc('id')->get();
		}
 
	  foreach($region as $key=> $regions){ 
		  $all_region[$key] = $regions->id;  
	  	}
	   $regionId=implode(",",$all_region);
   
		 return view('Report.slow_moving_product_report',compact('region','regionId'));  
	}



    // Getting Sub Region

    public function get_sub_region($all_region){
        $data = explode(',',$all_region);
        $data9 = implode(',',$data);
        // dd($data9);
    
       $sub_region =SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$data9)->where('status', '=', 'active');

       //storing id in data-value attribute 
       if(count($sub_region)>0){
           foreach($sub_region as $cust){
               
               $all_sub_region[] = $cust->id;
           }
           $sub_regionId=implode(",",$all_sub_region);

           }else{
   
               $sub_regionId = 0;
           } 
       ?> 
       <?php if(count($sub_region) > 1){ ?> 
           <option  value="0" data-value="<?php echo $sub_regionId ?>">Select All</option> 
       <?php }  
       foreach($sub_region as $sub_region_name)
         {
           ?>
             <option value="<?php echo $sub_region_name->id ?>"  ><?php echo $sub_region_name->sub_region_code.' - '.ucfirst($sub_region_name->sub_region_name) ?></option>	
           <?php  	   	
         }
   }



   // Getting Warehouse

   public function get_warehouse($all_sub_region)
     {

         $data = explode(',',$all_sub_region);  
         $type=['0','4'];

         $role=login_role_info();

         if($role->is_route_access==1)
         {	
            
            $warehouse =WarehouseModel::whereIn('warehouse_type',$type)->where('status', '=', 'active')->whereIn('id' , $role->warehouse_id)
            ->Where(function ($query) use($data) {
              for ($i = 0; $i < count($data); $i++){
                $query->orwhere('sub_region', 'like',  '%' . $data[$i] .'%');
              }      
            })
          ->get();
         }
          else
         {
           $warehouse =WarehouseModel::whereIn('warehouse_type',$type)->where('status', '=', 'active')
           ->Where(function ($query) use($data) {
             for ($i = 0; $i < count($data); $i++){
               $query->orwhere('sub_region', 'like',  '%' . $data[$i] .'%');
             }      
             })
             ->get();			
         }  

        //  $warehouse =WarehouseModel::where('status', '=', 'active')->whereIn('warehouse_type',$type)
        //       ->Where(function ($query) use($data) {
        //         for ($i = 0; $i < count($data); $i++){
        //           $query->orwhere('sub_region', 'like',  '%' . $data[$i] .'%');
        //         }      
        //         })
        //      ->get();
     
   //storing id in data-value attribute 
   if(count($warehouse)>0){
       foreach($warehouse as $cust){
           
           $all_warehouse[] = $cust->id;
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



public function report_list($all_region, $all_sub_region, $all_warehouse, $from_date, $to_date)  
{  
 // dd($all_region, $all_sub_region, $all_warehouse, $from_date, $to_date);
    $final_data  	= array();  
    $final_total  	= 0; 
    $agent_name     = array(); 
    $agent_id     	= array();
    $data = explode(',',$all_warehouse);
    // dd($all_warehouse, $data);

    
    $get_data  = DB::select("

      SELECT 
      SUM(details_data.base_qty) as sum_qty,
      details_data.id,
      details_data.created_at, 
      details_data.material_name,
      details_data.mat_code,
      details_data.warehouse_code, 
      details_data.warehouse_name,
      details_data.brand_name,
      details_data.category_name

      FROM
      (
        SELECT 
        details.base_qty,
        tbl_material_master.id,
        header.created_at, 
        tbl_material_master.material_name,
        tbl_material_master.material_code as mat_code,
        tbl_warehouse.warehouse_code, 
        tbl_warehouse.warehouse_name,
        tbl_brand_type.brand_name,
        tbl_material_category.category_name
        FROM `tbl_company_invoice_header` as header 
        LEFT JOIN tbl_company_invoice_details as details on header.id = details.header_id 
        LEFT JOIN tbl_warehouse on header.warehouse = tbl_warehouse.id 
        LEFT JOIN tbl_material_master on details.material_id = tbl_material_master.id 
        LEFT JOIN tbl_brand_type on tbl_material_master.brand = tbl_brand_type.id 
        LEFT JOIN tbl_material_category on tbl_material_master.material_category_id = tbl_material_category.id 
        WHERE date(header.created_at) >= '".$from_date."' 
        AND  date(header.created_at) <= '".$to_date."'
        AND header.warehouse in (".$all_warehouse.")  

        UNION

        SELECT 
        details.base_qty,
        tbl_material_master.id,
        header.created_at, 
        tbl_material_master.material_name,
        tbl_material_master.material_code as mat_code,
        tbl_warehouse.warehouse_code, 
        tbl_warehouse.warehouse_name,
        tbl_brand_type.brand_name,
        tbl_material_category.category_name
    
        FROM `tbl_route_invoice_header` as header 
        LEFT JOIN tbl_route_invoice_details as details on header.id = details.header_id 
        LEFT JOIN tbl_warehouse on header.warehouse_id = tbl_warehouse.id 
        LEFT JOIN tbl_material_master on details.material_code = tbl_material_master.id 
        LEFT JOIN tbl_brand_type on tbl_material_master.brand = tbl_brand_type.id 
        LEFT JOIN tbl_material_category on tbl_material_master.material_category_id = tbl_material_category.id 
        WHERE date(header.created_at) >= '".$from_date."' 
        AND  date(header.created_at) <= '".$to_date."'
        AND header.warehouse_id in (".$all_warehouse.")
        AND header.is_counter = 0 
        AND header.reverse_flag = 0   
        
        UNION

        SELECT 
        details.base_qty,
        tbl_material_master.id,
        header.created_at, 
        tbl_material_master.material_name,
        tbl_material_master.material_code as mat_code,
        tbl_warehouse.warehouse_code, 
        tbl_warehouse.warehouse_name,
        tbl_brand_type.brand_name,
        tbl_material_category.category_name
        
        FROM `tbl_route_invoice_header` as header 
        LEFT JOIN tbl_route_invoice_details as details on header.id = details.header_id 
        LEFT JOIN tbl_warehouse on header.warehouse_id = tbl_warehouse.id 
        LEFT JOIN tbl_material_master on details.material_code = tbl_material_master.id 
        LEFT JOIN tbl_brand_type on tbl_material_master.brand = tbl_brand_type.id 
        LEFT JOIN tbl_material_category on tbl_material_master.material_category_id = tbl_material_category.id 
        WHERE date(header.created_at) >= '".$from_date."' 
        AND  date(header.created_at) <= '".$to_date."'
        AND header.warehouse_id in (".$all_warehouse.")
        AND header.is_counter = 1
        AND header.reverse_flag = 0   
      )
        as details_data 
        GROUP BY details_data.id

    ");

    // dd($get_data);
    asort($get_data);      
    // dd($get_data);
  
   
   foreach($get_data as $key=> $row) 
    {
       $final_data['material_code'][$key]  			= 	$row->mat_code;
       $final_data['material_name'][$key]  			= 	$row->material_name ;
       $final_data['brand'][$key]  			        = 	$row->brand_name ;
       $final_data['group'][$key]   			    = 	$row->category_name;
       $final_data['qty'][$key]   			        = 	$row->sum_qty;
       
    }


   
        $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
        <table class='table table-bordered' id='myTable' style='width:100%;'>
       <thead>
          
             <th style='min-width:150px; text-align:left;' class='text-left'> Material Code</th>
             <th style='min-width:150px; text-align:left;' class='text-left'> Material Name</th> 
             <th style='min-width:150px; text-align:left;' class='text-left'> Brand</th> 
             <th style='min-width:150px; text-align:left;' class='text-left'> Material Group </th> 
             <th style='min-width:150px; text-align:right;' class='text-right'> Days Since Consumption </th> ";
            
        $html .= "</tr>
       </thead>
     <tbody>";
         
         $i=15;
    //    $count = 0;
     $count=count($get_data);	
     if($count<1)
     {
     $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
     }
     else
     { 
     $html .= "</thead>
     <tbody>";
     $total_base_sales  = array();  
     $column_total = array();
     $row_total = 0;
     $sum_total = 0;   
        foreach($final_data['material_code'] as $brandi=> $material_code ){	 
       $html .= "<tr>
       <td class='font-weight-bold  text-left'>".$material_code."</td>
       <td class='font-weight-bold  text-left'>".$final_data['material_name'][$brandi]."</td> 
       <td class='font-weight-bold  text-left'>".$final_data['brand'][$brandi]."</td> 
       <td class='font-weight-bold  text-right'>".$final_data['group'][$brandi]."</td> 
       <td class='font-weight-bold  text-right'>".number_format($final_data['qty'][$brandi])."</td>";
        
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



public function export(Request $request)
{
    // dd($request);
    return Excel::download(new SlowMovingProductReportExport($request->region1,$request->sub_region1,$request->warehouse1,$request->from_date1,$request->to_date1),'slow_moving_product_report.xlsx');
}


}
