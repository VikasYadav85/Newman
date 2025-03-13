<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\RegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\SubRegionTypeModel; 
use App\Exports\FastMovingProductReportExport;
 
class FastMovingProductController extends Controller 
  {
    public function list(Request $request) 
	 {
		$role=login_role_info();
       
		if($role->is_route_access==1)
		{
			$region =RegionTypeModel::where('status', '=', 'active')->whereIn('id',explode(",",$role->regin_id))->orderByDesc('id')->get();
		}
		else{
			$region =RegionTypeModel::where('status', '=', 'active')->orderByDesc('id')->get();
		}
		
		 
		if(count($region)>0){
			foreach($region as $custer){
			  
			   $all_region[] = $custer->id;
			}
			$regionId=implode(",",$all_region);
			}else{
  
				$regionId = 0;
			}
 
		 
		return view('Report.fast_moving_products_list',compact('region','regionId'));  
	} 
  
 //Getting Distributor
	public function get_subregion($all_region)
	 { 
		 
		$data = explode(',',$all_region);
		 
	      $subregion =SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$data)->where('status', '=', 'active');
	  
	     // storing id in data-value attribute 
		   if(count($subregion)>0){
		  	foreach($subregion as $cust){
				
		 		$all_subregion[] = $cust->id;
		  	}
		  	$subregionId=implode(",",$all_subregion);
		  	}else{
	
		  		$subregionId = 0;
		  	}
		  
		 //end
	   	 
		  ?>
		  <?php if(count($subregion) > 1){ ?>
		  	<option  value="0" data-value="<?php echo $subregionId ?>">Select All</option>
		  <?php } 
		  foreach($subregion as $subregions)
		   {
		  	?>
		  	<option value="<?php echo $subregions->id ?>"  ><?php echo $subregions->sub_region_code.' - '.$subregions->sub_region_name  ?></option>	
		  	<?php		
		  }
		  
	}

	public function get_warehouse($all_subregion)
	{
	      $data = explode(',',$all_subregion);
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
			
	    //   $warehouse =WarehouseModel::whereIn('warehouse_type',$type)->where('status', '=', 'active')
		// 		->Where(function ($query) use($data) {
		// 			for ($i = 0; $i < count($data); $i++){
		// 				$query->orwhere('sub_region', 'like',  '%' . $data[$i] .'%');
		// 			}      
		// 		  })
		//       ->get();
	  
	     // storing id in data-value attribute 
		   if(count($warehouse)>0){
		  	foreach($warehouse as $cust){
				
		 		$all_warehouse[] = $cust->id;
		  	}
		  	$warehouseId=implode(",",$all_warehouse);
		  	}else{
	
		  		$warehouseId = 0;
		  	}
		  
		 //end
	   	 
		  ?>
		  <?php if(count($warehouse) > 1){ ?>
		  	<option  value="0" data-value="<?php echo $warehouseId ?>">Select All</option>
		  <?php } 
		  foreach($warehouse as $warehouses)
		   {
		  	?>
		  	<option value="<?php echo $warehouses->id ?>"  ><?php echo $warehouses->warehouse_code.' - '.$warehouses->warehouse_name  ?></option>	
		  	<?php		
		  }
		  
	}

   
    
	public function fast_moving_products_report($region,$subregion,$warehouse,$fromdate,$todate)  
	 {  
		 $final_data  		= array();  
		  $final_total  		= 0; 
		  $agent_name     		= array(); 
		  $agent_id     		= array();
		     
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
				 WHERE date(header.created_at) >= '".$fromdate."' 
				 AND  date(header.created_at) <= '".$todate."'
				 AND header.warehouse in (".$warehouse.")  
		 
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
				 WHERE date(header.created_at) >= '".$fromdate."' 
				 AND  date(header.created_at) <= '".$todate."'
				 AND header.warehouse_id in (".$warehouse.")
				 AND header.is_counter = 0  
		 
		 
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
				 WHERE date(header.created_at) >= '".$fromdate."' 
				 AND  date(header.created_at) <= '".$todate."'
				 AND header.warehouse_id in (".$warehouse.")
				 AND header.is_counter = 1
		 
			   )
				 as details_data 
				 GROUP BY details_data.id
				 
		 
			 ");
		 
			  arsort($get_data);   
        


	   foreach($get_data as $key=> $row) 
		{
		   $final_data['mat_code'][$key]  			= 	$row->mat_code;
		   $final_data['material_name'][$key]  			= 	$row->material_name ;
		   $final_data['brand_name'][$key]  			= 	$row->brand_name ;
		    $final_data['category_name'][$key]  			=  $row->category_name  ;
		   $final_data['qty'][$key]  			= 	$row->sum_qty ;
		   
		}
			$html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
			<table class='table table-bordered' id='myTable' style='width:100%;'>
		   <thead>
			  
				 <th style='min-width:150px; text-align:left;' class='text-left'> Material Code</th>
				 <th style='min-width:150px; text-align:left;' class='text-left'> Description</th> 
				 <th style='min-width:150px; text-align:left;' class='text-left'> Brand</th> 
				 <th style='min-width:150px; text-align:left;' class='text-left'> Material Group</th> 
			      <th style='min-width:150px; text-align:right;' class='text-right'> Days Since consumption</th> ";
				
			$html .= "</tr>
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
		     
			foreach($final_data['mat_code'] as $brandi=> $material_code ){	 
		   $html .= "<tr>
		   <td class='font-weight-bold  text-left'>".$material_code."</td>
		   <td class='font-weight-bold  text-left'>".$final_data['material_name'][$brandi]."</td> 
		   <td class='font-weight-bold  text-left'>".$final_data['brand_name'][$brandi]."</td> 
		    <td class='font-weight-bold  text-left'>".$final_data['category_name'][$brandi]."</td> 
		   <td class='font-weight-bold  text-center'>".number_format($final_data['qty'][$brandi])."</td>   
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
 
	 public function fast_moving_product_export (Request $request)
	 {       
		      
            return Excel::download(new FastMovingProductReportExport($request->region1,$request->subregion1,$request->warehouse1,$request->fromdate1,$request->todate1),'fast_moving_product.xlsx'); 
	 }
}
