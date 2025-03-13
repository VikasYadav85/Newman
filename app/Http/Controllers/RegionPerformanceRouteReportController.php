<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\BrandTypeModel;
use App\Models\MaterialCategoryNewModel;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RouteRegionPerformanceExport;
use App\Models\MaterialMasterModel;
use App\Models\FinancialYearModel;
use Session;
use Carbon\Carbon;
use PDF;
class RegionPerformanceRouteReportController extends Controller
 
{
		public function list() 
			{	
				$get_data = FinancialYearModel::all()->sortByDesc('id'); 

				$region = DB::table('tbl_region')
	             ->select('tbl_region.region_name','tbl_region.id')
				->where('status','=','active')->get()->all();
	
				 foreach($region as $key=> $region_all)
					{  
					 $all_region[$key] = $region_all->id;  
					} 
				$regionId=implode(",",$all_region); 
			 
			 return view('Report.region_performance_route_report_list',compact('region','regionId','get_data'));  
	        }
	 
	 public function material_performance9($region,$year,$month)
		{
			 
		  if ($month=="all"){ 
		$get_datas = DB::table('tbl_route_invoice_header') 
		 ->leftjoin('tbl_region','tbl_route_invoice_header.region_id','=','tbl_region.id')
		->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) as total_invoice_value'),DB::raw("MONTHNAME(tbl_route_invoice_header.created_at) as month_name"),'tbl_route_invoice_header.created_at as created_at','tbl_region.region_name as region_name','tbl_region.id as material_cat_id','tbl_route_invoice_header.is_counter')
		->where('tbl_route_invoice_header.is_counter','=','0')
		->whereIn('tbl_region.id',explode(",",$region))  
		->whereYear('tbl_route_invoice_header.created_at', '=', $year) 
		->groupBy ('region_name') 
		->groupBy ('month_name')
		->get()->all(); 
		$get_data = $get_datas;
		//dd($get_datas);
		//$get_datas;
		
		  //dd($get_data); 
		  
		  }
		  else{	
		$get_datas = DB::table('tbl_route_invoice_header') 
		 ->leftjoin('tbl_region','tbl_route_invoice_header.region_id','=','tbl_region.id')
		->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) as total_invoice_value'),DB::raw("MONTHNAME(tbl_route_invoice_header.created_at) as month_name"),'tbl_route_invoice_header.created_at as created_at','tbl_region.region_name as region_name','tbl_region.id as material_cat_id','tbl_route_invoice_header.is_counter')
		->where('tbl_route_invoice_header.is_counter','=','0')
		->whereIn('tbl_region.id',explode(",",$region))  
		 ->whereYear('tbl_route_invoice_header.created_at', '=', $year)
		->whereMonth('tbl_route_invoice_header.created_at', '=', $month)
		->groupBy ('month_name') 
		->groupBy ('region_name') 
		->get()->all(); 
		  
		 $get_data = $get_datas;
		 
		 //dd($get_datas);			
					  
					 
		} 	
			Session::put('year', '=', $year);
		 Session::put('month', '=', $month);
		// Session::put('get_datas', $get_datas);
		 Session::put('get_datas', $get_datas);
		 //Session::put('get_data_chart', $get_data_chart);		
			 		  
		$month=['January','February','March','April','May','June','July','August','September','October','November','December'];
		  
			$final=array();	 
	     foreach($get_data as $key=>  $route)  
		  {  
		   
	      $final['region'][$route->material_cat_id] =  $route->region_name;
	      if(isset($final['total_invoice_value'][$route->material_cat_id][$route->month_name])){
	      $final['total_invoice_value'][$route->material_cat_id][$route->month_name] +=  $route->total_invoice_value;
		  }else{
			   $final['total_invoice_value'][$route->material_cat_id][$route->month_name] =  $route->total_invoice_value;
		  } 
		}	  
		    	
	
		 $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
	       <table class='table table-bordered' id='myTable' style='width:100%;'>
	      <thead>
			<tr>
			<th style='min-width:150px; text-align: left; class='text-left' colspan='14'> Region Monthly Sales Report </th> 
			</tr>
			<tr> 	  <th style='min-width:150px; text-align:left;' class='text-left'>Region</th>
					   <th style='min-width:140px; text-align:right;' class='text-right'>Janaury</th>
					  <th style='min-width:140px; text-align:right;' class='text-right'>Febraury</th> 
					  <th style='min-width:140px; text-align:right;' class='text-right'>March</th>
					  <th style='min-width:140px; text-align:right;' class='text-right'>April</th>
					  <th style='min-width:140px; text-align:right;' class='text-right'>May</th>
					  <th style='min-width:140px; text-align:right;' class='text-right'>June</th>
					  <th style='min-width:140px; text-align:right;' class='text-right'>July</th> 
					  <th style='min-width:140px; text-align:right;' class='text-right'>August</th>
					  <th style='min-width:140px; text-align:right;' class='text-right'>September</th>
					  <th style='min-width:140px; text-align:right;' class='text-right'>October</th> 
					  <th style='min-width:140px; text-align:right;' class='text-right'>November</th>
					  <th style='min-width:140px; text-align:right;' class='text-right'>December</th>
					  <th style='min-width:155px; text-align:right;' font-weight: bold; class='text-right'>Total Invoice Value</th> 
					 
				  </tr>
			  </thead>  
			  <tbody>";
			  
			 $i=10;
			$count = 0;
		  $count=count($get_data);	 
		  if($count<1) 
		  {
		  $html .= "<tr style='background-color: #fff;'>
		  <td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td>
		  </tr>";
		  }
		  else
		  {
		  $html .= "</thead>
		  <tbody>";
		   $total_base_sales  = array();  
			 
		 foreach($final['region'] as $brandi=> $routename )
		  {	 
		  $html .= "<tr>
				  <td class='font-weight-bold  text-left'>".$routename."</td>";
			$total_base=0;	 
		   foreach($month as $key => $route) 
		     {  
			 if(!isset($total_base_sales[$route])) {
				$total_base_sales[$route] = 0; 
				}
				$alter_date_sale   = isset($final['total_invoice_value'][$brandi][$route]) ? $final['total_invoice_value'][$brandi][$route] : 0; 
				$total_base  += $alter_date_sale;
				$total_base_sales[$route]    += $alter_date_sale; 
				$html .= "
				  <td class='font-weight-bold text-right'>".number_format($alter_date_sale,2)."</td>"; 
				  }
			    $html .= "
			    <th class='font-weight: bold text-right'>".number_format($total_base,2)."</th>  
			    </tr>";  
		   }  
		   $html .="<tfoot><tr style='height: 50px;'>
			<th style='width:18%;' class='font-weight: bold text-left'>Total  </th>"; 
			 $total_item = 0;
			foreach($month as $key => $route)   
		     {
			   $total_invoice_value = isset($total_base_sales[$route]) ? $total_base_sales[$route] : 0; 
			   $total_item  += $total_invoice_value; 
			    $html .="<th class='font-weight: bold text-right'>".number_format($total_invoice_value,2)."</th>";
			 }    
		      $html .="<th class='font-weight: bold text-right'>".number_format($total_item,2)."</th>
             </tr> </tfoot><tbody> ";   
		 
		  $html .="  
		  </table>";
		   } 
		   $return['html'] = $html;
		   echo json_encode($return);die;  
			  
			 /*   $i=10;
			$count = 0;
		  $count=count($get_data);	
		  if($count<1) 
		  {
		  $html .= "<tr style='background-color: #fff;'>
		  <td id='no_data' colspan='".$i."' style='color:red;'>No Data Found </td>
		  </tr>";
		  }
		 
		  else
		  {
		  $html .= "</thead>
		  <tbody>";
		  $total_invoice_value_base_sales  = array();  
		  $column_total_invoice_value = array();
		  $row_total_invoice_value = 0;
		  $sum_total_invoice_value = 0;
		 
		 foreach($final['region'] as $materials=> $materialsname ){	

		  $html .= "<tr>
				  <td class='font-weight-bold  text-left'>".$materialsname."</td>";
				 //  $created_date  = date('m', strtotime($route->created_at));  
				   
		   foreach($month as $key => $route) 
		     {   
			 
			 if(!isset($column_total_invoice_value[$key])) {
						$column_total_invoice_value[$key] = 0;
						}
					
					$column_total_invoice_value[$key] += isset($final['total_invoice_value'][$materials][$route]) ? $final['total_invoice_value'][$materials][$route] : 0;
					
			 
		   $alter_date_sale = isset($final['total_invoice_value'][$materials][$route]) ? $final['total_invoice_value'][$materials][$route] : 0;
			$row_total_invoice_value += $alter_date_sale;  
				$html .= "
				  <td class='font-weight-bold  text-right'>".number_format($alter_date_sale,2)."</td>"; 
				  } 
				  $html .= "<th style='min-width:150px; text-align: right;'   class=' text-right'>".number_format($row_total_invoice_value,2)."</th></tr>"; 
				$sum_total_invoice_value += $row_total_invoice_value;
				$row_total_invoice_value = 0;
				    
		  } 
		  } 
		  foreach($get_data as $key=>  $route)  
		  { 
		  $lower_total_invoice_value= $final['total_invoice_value'][$route->material_cat_id][$route->month_name] +=  $route->total_invoice_value;
		  //dd($lower_total_invoice_value);
		  }
		  $html .="   
		  <tr class='container' id='chart_div'>

		  </tr>
		   </tbody>
		  <tfoot>

		  <tr>
		   
		  <th style='min-width:150px; text-align: left;' class='text-left'>total_invoice_value</th>";
		   foreach($column_total_invoice_value as $key => $col)
		  {
			$html .= "<th style='min-width:150px; text-align: right;' class='text-right'>".number_format($col,2)."</th>"; 
		  } 
		  $html .="<th style='min-width:150px; text-align: right;' class='text-right'>".number_format($sum_total_invoice_value,2)."</th>
		  </tr> 
		  </tfoot>   
		   
		  </table>";
		  $return['html'] = $html;
		  echo json_encode($return);die;   */ 
 
 }
 
  			
	public function get_data_details9($regions,$year,$month)
		{
			$get_data = FinancialYearModel::all()->sortByDesc('id'); 

			//dd($regions);
			$region = DB::table('tbl_region')
			 ->select('tbl_region.region_name','tbl_region.id')
			->where('status','=','active')->get()->all();
			 foreach($region as $key=> $region_all)
				{  
				 $all_region[$key] = $region_all->id;  
				} 
			$regionId=implode(",",$all_region); 
	
	 if ($month=="all"){ 
		$graph_two = DB::table('tbl_route_invoice_header') 
		 ->leftjoin('tbl_region','tbl_route_invoice_header.region_id','=','tbl_region.id')
		->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) as total_invoice_value'),DB::raw("MONTHNAME(tbl_route_invoice_header.created_at) as month_name"),'tbl_route_invoice_header.created_at as created_at','tbl_region.region_name as region_name','tbl_region.id as material_cat_id','tbl_route_invoice_header.is_counter')
		->where('tbl_route_invoice_header.is_counter','=','0')
		->whereIn('tbl_region.id',explode(",",$regions))  
		->whereYear('tbl_route_invoice_header.created_at', '=', $year) 
		->groupBy ('region_name') 
		->groupBy ('month_name')
		//->union($graph_one)  
		->get()->all(); 
		$graph = $graph_two;  
		  
		  }
		  else
		  { 
		  
		 
		$graph_two = DB::table('tbl_route_invoice_header') 
		 ->leftjoin('tbl_region','tbl_route_invoice_header.region_id','=','tbl_region.id')
		->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) as total_invoice_value'),DB::raw("MONTHNAME(tbl_route_invoice_header.created_at) as month_name"),'tbl_route_invoice_header.created_at as created_at','tbl_region.region_name as region_name','tbl_region.id as material_cat_id','tbl_route_invoice_header.is_counter')
		->where('tbl_route_invoice_header.is_counter','=','0')
		->whereIn('tbl_region.id',explode(",",$regions))  
		 ->whereYear('tbl_route_invoice_header.created_at', '=', $year) 
		->whereMonth('tbl_route_invoice_header.created_at', '=', $month)
		->groupBy ('region_name') 
		->groupBy ('month_name') 
		//->union($graph_one)  
		->get()->all();  
		$graph = $graph_two; 
		
		}  
			 		  
		  $monthKey=['January','February','March','April','May','June','July','August','September','October','November','December'];
		  
			$final= array();	 
			$chart= array();
			$final_chart= array();
			
		if(count($graph)>0)
		{
	        foreach($graph as $key=>  $route)  
		     {  
		   
	          $final['region'][$route->material_cat_id] =  $route->region_name;
	           if(isset($final['total_invoice_value'][$route->material_cat_id][$route->month_name])){
	          $final['total_invoice_value'][$route->material_cat_id][$route->month_name] +=  $route->total_invoice_value;
		      }else{
			   $final['total_invoice_value'][$route->material_cat_id][$route->month_name] =  $route->total_invoice_value;
		      }  
		     }	
		
		    // dd($final);
			$final_chart;

	    	foreach($final['region'] as $key1 => $mate)
		      {
			 
			foreach($monthKey as $key => $route) 
				{  
				
				$alter_date_sale   = isset($final['total_invoice_value'][$key1][$route]) ? $final['total_invoice_value'][$key1][$route] : 0;
				$final_chart[$mate][$key]['label']=$route;
				$final_chart[$mate][$key]['y']=$alter_date_sale;
				$final_chart[$mate][$key]['legendText']=$mate;
					
				 }	    

		     } 
       }
 
	 return view('Report.region_performance_route_report_list',compact('region','regionId','final_chart','get_data'));     
	}
		
		public function route_region_performance_export(Request $request){
		 
		        // dd($request);
        return Excel::download(new RouteRegionPerformanceExport($request->region1,$request->year1,$request->month1), 'region_report.xlsx');
 
	} 
}
