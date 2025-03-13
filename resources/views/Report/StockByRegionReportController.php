<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;   
use App\Models\SubRegionTypeModel; 
use App\Models\TypeModel; 
use Carbon\Carbon;
use Session;     
use PDF;
class StockByRegionReportController extends Controller
 {
   public function list() 
	{		
	$reg = DB::table('tbl_region')
	->select('tbl_region.region_name','tbl_region.id')
	->where('status','=','active')->get()->all();
	
	 foreach($reg as $key=> $region_all){  
            $all_region[$key] = $region_all->id;  
	   }
     
      $regionId=implode(",",$all_region);
	  
	  $type= TypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
	foreach($type as $key=> $types){ 
		  $all_type[$key] = $types->id;  
	 	}
	$typeId=implode(",",$all_type);
	    
		return view('Report.stock_by_region_report',compact('reg','regionId','type','typeId'));  
	} 


    public function get_subregion_of_stock_by_region_report($all_region)
	{
	 $data = explode(',',$all_region); 

		$subregion =SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$data)->where('status', '=', 'active');

		//storing id in data-value attribute 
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

		foreach($subregion as $subregion_name)
		  {
			?>
			  <option value="<?php echo $subregion_name->id ?>"  ><?php echo $subregion_name->sub_region_code.' - '.ucfirst($subregion_name->sub_region_name) ?></option>	
		    <?php  	   	
		  }
	 }


 	 public function stock_by_region_function($all_region,  $all_subregion, $type , $report_selection)  
	 {  
		   $final_data  		= array();  
		   $final_total  		= 0; 
		   $agent_name     		= array(); 
		   $agent_id     		= array();
		 //dd($where); 
		 if($report_selection==1){ 
		 
		 $w_stock=DB::table('tbl_warehouse_stock')
		->leftjoin('tbl_warehouse','tbl_warehouse_stock.warehouse_id','=','tbl_warehouse.id')
		->leftjoin('tbl_material_master','tbl_warehouse_stock.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->leftjoin('tbl_material_category','tbl_warehouse_stock.material_category_id','=','tbl_material_category.id')
		//->leftjoin('tbl_type','tbl_brand_type.material_type','=','tbl_type.id') 
		->leftjoin('tbl_unit_of_measurement','tbl_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id') 
		 
		->select(DB::raw('(tbl_warehouse_stock.qty) as qty'),'tbl_warehouse_stock.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_warehouse.warehouse_name','tbl_brand_type.brand_name','tbl_material_category.category_name') 
		->whereIn('tbl_warehouse_stock.region',explode(",",$all_region))
		->whereIn('tbl_warehouse_stock.subregion',explode(",",$all_subregion))
		->whereIn('tbl_warehouse_stock.material_type',explode(",",$type)) 
		->GROUPBY('tbl_material_master.material_name')	;	
		//->get()->all(); 
		 
		 $v_stock=DB::table('tbl_route_warehouse_stock')
		->leftjoin('tbl_warehouse','tbl_route_warehouse_stock.warehouse_id','=','tbl_warehouse.id')
		->leftjoin('tbl_material_master','tbl_route_warehouse_stock.item_id','=','tbl_material_master.id')
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		//->leftjoin('tbl_material_category','tbl_route_warehouse_stock.material_category_id','=','tbl_material_category.id')
		//->leftjoin('tbl_type','tbl_brand_type.material_type','=','tbl_type.id') 
		->leftjoin('tbl_unit_of_measurement','tbl_route_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id') 
		 
		->select(DB::raw('(tbl_route_warehouse_stock.qty) as qty') ,'tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_warehouse.warehouse_name','tbl_brand_type.brand_name' ) 
		//->whereIn('tbl_warehouse_stock.region',explode(",",$all_region))
		//->whereIn('tbl_warehouse_stock.subregion',explode(",",$all_subregion))
		//->whereIn('tbl_route_warehouse_stock.material_type',explode(",",$type)) 
		//->GROUPBY('tbl_material_master.material_name')
		->get()->all()	;
		 

		 }else
		{
		$get_data = DB::table('tbl_warehouse_stock')
	   ->leftjoin('tbl_material_master','tbl_warehouse_stock.material_id','=','tbl_material_master.id')
	   ->leftjoin('tbl_material_uom','tbl_material_master.id','=','tbl_material_uom.material_id')
	   ->leftjoin('tbl_unit_of_measurement','tbl_warehouse_stock.uom_id','=','tbl_unit_of_measurement.id') 
		 
		->select(DB::raw('(tbl_warehouse_stock.qty / tbl_material_uom.packing_size) as qty'),DB::raw('(tbl_warehouse_stock.return_stock / tbl_material_uom.packing_size) as return_stock'),'tbl_material_master.material_code','tbl_material_master.material_name','tbl_material_uom.packing_size','tbl_unit_of_measurement.unit_notation') 
		->whereIn('tbl_warehouse_stock.material_id',explode(",",$material))
		->GROUPBY('tbl_material_master.material_name')		
		->get()->all(); 
		}

		
	    foreach($w_stock as $key=> $row) 
		 {
			$final_data['material_code'][$key]  			= 	$row->material_code;
			$final_data['material_name'][$key]  			= 	$row->material_name ;
			$final_data['brand'][$key]  					= 	$row->brand_name ;
			$final_data['material_group'][$key]  			= 	$row->category_name ;
			$final_data['uom'][$key]  						= 	$row->unit_notation ; 
			$final_data['v_stock'][$key]  					= 	$row->qty ;
			$final_data['w_stock'][$key]  					= 	$row->qty ;
			$final_data['t_stock'][$key]  					= 	$row->qty ;
			$final_data['total_stock'][$key]  				= 	$row->qty ; 
		    $final_data['return_stock'][$key]   			= 	$row->return_stock;
		    
		 }
			 $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
			 <table class='table table-bordered' id='myTable' style='width:100%;'>
			<thead>
			   
				  <th style='min-width:150px; class='text-center'> Material Code</th>
				  <th style='min-width:150px; class='text-center'> Material Name</th> 
				  <th style='min-width:150px; class='text-center'> Brand</th> 
				  <th style='min-width:150px; class='text-center'> Material Group</th> 
				  <th style='min-width:150px; class='text-center'> UOM</th> 
				  <th style='min-width:150px; class='text-center'> Van Stock (a)</th> 
				  <th style='min-width:150px; class='text-center'> Warehouse Stock (b)</th> 
				  <th style='min-width:150px; class='text-center'> Transit Stock (c)</th> 
				  <th style='min-width:150px; class='text-center'> Total Stock. d=a+b+c</th>  
				  <th style='min-width:150px; class='text-center'> Bad Stock</th> ";
				 
			 $html .= "</tr>
			</thead>
		  <tbody>";
			  
			  $i=15;
			// $count = 0;
		  $count=count($w_stock);	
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
			 if($report_selection==1){
		 	foreach($final_data['material_code'] as $brandi=> $material_code ){	 
			$html .= "<tr>
			<td class='font-weight-bold  text-left'>".$material_code."</td>
			<td class='font-weight-bold  text-left'>".$final_data['material_name'][$brandi]."</td> 
			<td class='font-weight-bold  text-left'>".($final_data['unit_notation'][$brandi]==1?:'Pcs')."</td> 
			<td class='font-weight-bold  text-right'>".$final_data['qty'][$brandi]."</td> 
			<td class='font-weight-bold  text-right'>".$final_data['return_stock'][$brandi]."</td>";
			 
			}
			 }else{
				foreach($final_data['material_code'] as $brandi=> $material_code ){	 
			$html .= "<tr>
			<td class='font-weight-bold  text-left'>".$material_code."</td>
			<td class='font-weight-bold  text-left'>".$final_data['material_name'][$brandi]."</td> 
			<td class='font-weight-bold  text-left'>".($final_data['unit_notation'][$brandi]==2?:'Car')."</td> 
			<td class='font-weight-bold  text-right'>".round($final_data['qty'][$brandi],1)."</td> 
			<td class='font-weight-bold  text-right'>".round($final_data['return_stock'][$brandi],1)."</td>";
			 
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
 
 

	
 }