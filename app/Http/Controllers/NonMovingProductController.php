<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\RegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\SubRegionTypeModel; 
use App\Exports\NonMovingProductReportExport;
 
class NonMovingProductController extends Controller 
 {
    public function list(Request $request) 
	 {
		$role=login_role_info();
         
		if($role->is_route_access==1)
		 {
			$region =RegionTypeModel::where('status', '=', 'active')->whereIn('id',explode(",",$role->regin_id))->orderByDesc('id')->get();
		 }
		else
		 {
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
 
		 
		return view('Report.non_moving_products_list',compact('region','regionId'));  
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
   
	public function non_moving_products_report($region,$subregion,$warehouse,$fromdate,$todate)  
	 {  
			$final_data  = array();  
			$final_total = 0; 
			$agent_name  = array(); 
			$agent_id    = array();
			 
			$query = DB::table('tbl_route_invoice_details as details')
				->leftJoin('tbl_route_invoice_header as header', 'details.header_id', '=', 'header.id')
				->select('details.material_code');
				if($fromdate)
				 {
					$query->whereDate('header.created_at', '>=', $fromdate);
                 }
				if($todate)
				 {
					$query->whereDate('header.created_at', '<=', $todate);
                 }
				if($warehouse)
				 {
					$query->whereIn('header.warehouse_id', explode(",", $warehouse));
                 }
				if($region)
				 {
					$query->whereIn('header.region_id', explode(",", $region));
                 }
				if($subregion)
				 {
					$query->whereIn('header.subregion_id', explode(",", $subregion));
                 }
			   $get_data = $query->groupBy('details.material_code')->pluck('details.material_code');   
            
			if($get_data)
			 {
				$mat_data = DB::table('tbl_material_master')
					->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=', 'tbl_brand_type.id')
					->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
					->select('tbl_material_master.*', 'tbl_brand_type.brand_name', 'tbl_material_category.category_name')
					->whereNotIn('tbl_material_master.id', $get_data)
					->get();
			 }
			  
				 
			$html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
			   <table class='table table-bordered' id='myTable' style='width:100%;'>
		        <thead>
			      <th style='min-width:150px; text-align:left;' class='text-left'> Material Code</th>
				  <th style='min-width:150px; text-align:left;' class='text-left'> Description</th> 
				  <th style='min-width:150px; text-align:left;' class='text-left'> Brand</th> 
				  <th style='min-width:150px; text-align:left;' class='text-left'> Material Group</th> 
			     ";
				
			$html .= "</tr> </thead> <tbody>";
			 
			$i=15;
		   
		 $count=count($get_data);	
		 if($count<1)
		  {
		     $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td></tr>";
		  }
		 else
		  { 
		     $html .= "</thead><tbody>";
		     if($mat_data)
			  {
				foreach ($mat_data as $mat) {
					$html .= "<tr>
						<td class='font-weight-bold text-left'>" . $mat->material_code . "</td>
						<td class='font-weight-bold text-left'>" . $mat->material_name . "</td> 
						<td class='font-weight-bold text-left'>" . $mat->brand_name . "</td> 
						<td class='font-weight-bold text-left'>" . $mat->category_name . "</td>
					</tr>";
				 }
			  }
			

		    $html .="</tbody><tfoot></tfoot></table>";
		  }

		 $return['html'] = $html;
		 echo json_encode($return);die;  
    }
 
	public function non_moving_product_export (Request $request)
	 {       
		      
            return Excel::download(new NonMovingProductReportExport($request->region1,$request->subregion1,$request->warehouse1,$request->fromdate1,$request->todate1),'non_moving_product.xlsx');  
	 }
}
