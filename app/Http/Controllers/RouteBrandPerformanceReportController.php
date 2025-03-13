<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\FinancialYearModel;

use App\Exports\RouteBrandPerformanceExport; 
use Carbon\Carbon;
use Session;     
use PDF;
class RouteBrandPerformanceReportController extends Controller
 {
   public function list() 
	{	
		$get_data = FinancialYearModel::all()->sortByDesc('id');
        
		// foreach($get_data as $key=> $get_datass){  
        //     $years[$key] =date("Y", strtotime($get_datass->start_date));  
	    //  }
		 
	$brand = DB::table('tbl_brand_type')
	->select('tbl_brand_type.brand_name','tbl_brand_type.id')
	->where('status','=','active')->orderByDesc('id')->get()->all();
	
	 foreach($brand as $key=> $brand_all){  
            $all_brand[$key] = $brand_all->id;  
	   } 
      $brandId=implode(",",$all_brand); 
		return view('Report.route_brand_performance_report_list',compact('brand','brandId','get_data'));   
	}   

	 public function abc($brand,$year,$month)
	 {
		
		$role=login_role_info();
     if ($month==0){ 
		
       
		if($role->is_route_access==1)
		{
	 	$get_data = DB::table('tbl_route_invoice_details')
		->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_route_invoice_details.material_code','=','tbl_material_master.id')
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id') 
		 ->where('tbl_route_invoice_header.is_counter','=', '0' ) 
		->whereIn('tbl_brand_type.id', explode(",",$brand))
		->whereIn('tbl_route_invoice_header.warehouse_id', explode(",",$role->warehouse_id))
		->whereYear('tbl_route_invoice_details.created_at', '=', $year) 
		->GROUPBY ('brand_name') 
		->GROUPBY ('month_name')
		->get()->all(); 
		  }
		 
		else
		{
			$get_data = DB::table('tbl_route_invoice_details')
		->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_route_invoice_details.material_code','=','tbl_material_master.id')
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id') 
		 ->where('tbl_route_invoice_header.is_counter','=', '0' ) 
		->whereIn('tbl_brand_type.id', explode(",",$brand))
		->whereYear('tbl_route_invoice_details.created_at', '=', $year) 
		->GROUPBY ('brand_name') 
		->GROUPBY ('month_name')
		->get()->all(); 
		  }
		}
		  else{
			if($role->is_route_access==1)
			{
		 $get_data = DB::table('tbl_route_invoice_details')
		->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_route_invoice_details.material_code','=','tbl_material_master.id') 
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id')
		->where('tbl_route_invoice_header.is_counter','=', '0' )  
		->whereIn('tbl_brand_type.id',explode(",",$brand)) 
		->whereIn('tbl_route_invoice_header.warehouse_id', explode(",",$role->warehouse_id)) 
		->whereYear('tbl_route_invoice_details.created_at', '=', $year)
		->whereMonth('tbl_route_invoice_details.created_at', '=', $month)
		->GROUPBY ('brand_name')
		->GROUPBY ('month_name') 
		->get()->all(); 
			}else{
				$get_data = DB::table('tbl_route_invoice_details')
		->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_route_invoice_details.material_code','=','tbl_material_master.id') 
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id')
		->where('tbl_route_invoice_header.is_counter','=', '0' )  
		->whereIn('tbl_brand_type.id',explode(",",$brand))  
		->whereYear('tbl_route_invoice_details.created_at', '=', $year)
		->whereMonth('tbl_route_invoice_details.created_at', '=', $month)
		->GROUPBY ('brand_name')
		->GROUPBY ('month_name') 
		->get()->all();
			}
		 }	  
			 		 
		$month=['January','February','March','April','May','June','July','August','September','October','November','December'];
		  
		$final=array();		 //dd($get_data);
	     foreach($get_data as $key=>  $route)  
		  {   
		     
	      $final['brand'][$route->brand_id] =  $route->brand_name;
	      if(isset($final['total'][$route->brand_id][$route->month_name])){
	      $final['total'][$route->brand_id][$route->month_name] +=  $route->total;
		  }else{
		  $final['total'][$route->brand_id][$route->month_name] =  $route->total;
		       } 
		  }	  
	     
		$html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
	     <table class='table table-bordered' id='myTable' style='width:100%;'>
	      <thead>
			<tr>
			<th style='min-width:150px; text-align: left;' class='text-left' colspan='14'> Brand Monthly Sales Report </th>  
			</tr>
			<tr> 
			  <th style='min-width:140px; text-align:left;' class='text-left'>Brand</th>
			  <th style='min-width:140px; text-align:right;' class='text-right'>January</th>
			  <th style='min-width:140px; text-align:right;' class='text-right'>February</th> 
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
			  <th style='min-width:150px; text-align:right;' font-weight: bold; class='text-right'>  Total </th>  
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
		  $column_total = array();
		  $row_total = 0;
		  $sum_total = 0;
		 
		 foreach($final['brand'] as $brandi=> $brandname ){	

		  $html .= "<tr>
				  <td class='font-weight-bold  text-left'>".$brandname."</td>";
				 
		   foreach($month as $key => $route) 
		     {   
			 
			 if(!isset($column_total[$key])) {
						$column_total[$key] = 0;
						}
					
					$column_total[$key] += isset($final['total'][$brandi][$route]) ? $final['total'][$brandi][$route] : 0;
				   $alter_date_sale = isset($final['total'][$brandi][$route]) ? $final['total'][$brandi][$route] : 0;
			      $row_total += $alter_date_sale;  
				$html .= "
				  <td class='font-weight-bold  text-right'>".number_format($alter_date_sale,2)."</td>"; 
				  } 
				  $html .= "<th style='min-width:150px; text-align: right;'   class=' text-right'>".number_format($row_total,2)."</th></tr>"; 
				$sum_total += $row_total;
				$row_total = 0; 
		  }  
		      
		  foreach($get_data as $key=>  $route)  
		  { 
		  $lower_total= $final['total'][$route->brand_id][$route->month_name] +=  $route->total;
		  //dd($lower_total);
		  }
		  $html .="   
		  <tr class='container' id='chart_div'>

		  </tr>
		  </tbody>
		  <tfoot> 
		  <tr> 
		  <th style='min-width:150px; text-align: left;' class='text-left'>Total</th>";
		     
		   foreach($column_total as $key => $col)
		  {
			$html .= "<th style='min-width:150px; text-align: right;' class='text-right'>".number_format($col,2)."</th>"; 
		  }  
		  $html .="<th style='min-width:150px; text-align: right;' class='text-right'>".number_format($sum_total,2)."</th>
		  </tr> 
		  </tfoot>   
		       
		  </table>";
		}   
		  $return['html'] = $html;
		  echo json_encode($return);die;  
 
 }
 
 public function reloaded_data($brand_s,$year,$month, $brandAll)
 {
	$get_data = FinancialYearModel::all()->sortByDesc('id');
	 $brand = DB::table('tbl_brand_type')
	->select('tbl_brand_type.brand_name','tbl_brand_type.id')
	->where('status','=','active')->get()->all();
	
	 foreach($brand as $key=> $brand_all){  
            $all_brand[$key] = $brand_all->id;  
	   } 
      $brandId=implode(",",$all_brand);   
	   
	  $role=login_role_info();
		if($month==0){
			 
	 if($role->is_route_access==1)
		 {
	    $graph = DB::table('tbl_route_invoice_details')
		->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_route_invoice_details.material_code','=','tbl_material_master.id') 
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id' )
		->where('tbl_route_invoice_header.is_counter','=', '0' )  
		->whereIn('tbl_brand_type.id',explode(",",$brand_s))  
		->whereIn('tbl_route_invoice_header.warehouse_id', explode(",",$role->warehouse_id))
		->whereYear('tbl_route_invoice_details.created_at', '=', $year) 
		->GROUPBY ('brand_name')
		->GROUPBY ('month_name')
		->get()->all();
		 }
		 else
		 {
			$graph = DB::table('tbl_route_invoice_details')
			->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id')
			->leftjoin('tbl_material_master','tbl_route_invoice_details.material_code','=','tbl_material_master.id') 
			->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
			->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id' )
			->where('tbl_route_invoice_header.is_counter','=', '0' )  
			->whereIn('tbl_brand_type.id',explode(",",$brand_s))  
			->whereYear('tbl_route_invoice_details.created_at', '=', $year) 
			->GROUPBY ('brand_name')
			->GROUPBY ('month_name')
			->get()->all();
		 }
		  }else{
			if($role->is_route_access==1)
			{
		$graph = DB::table('tbl_route_invoice_details')
		->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_route_invoice_details.material_code','=','tbl_material_master.id') 
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id' )
		->where('tbl_route_invoice_header.is_counter','=', '0' )  
		->whereIn('tbl_brand_type.id',explode(",",$brand_s))  
		->whereIn('tbl_route_invoice_header.warehouse_id', explode(",",$role->warehouse_id)) 
		->whereYear('tbl_route_invoice_details.created_at', '=', $year)
		->whereMonth('tbl_route_invoice_details.created_at', '=', $month)
		->GROUPBY ('brand_name')
		->GROUPBY ('month_name') 
		->get()->all(); 
			}else{
				$graph = DB::table('tbl_route_invoice_details')
		->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_route_invoice_details.material_code','=','tbl_material_master.id') 
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id' )
		->where('tbl_route_invoice_header.is_counter','=', '0' )  
		->whereIn('tbl_brand_type.id',explode(",",$brand_s))   
		->whereYear('tbl_route_invoice_details.created_at', '=', $year)
		->whereMonth('tbl_route_invoice_details.created_at', '=', $month)
		->GROUPBY ('brand_name')
		->GROUPBY ('month_name') 
		->get()->all(); 
			} 
		 } 
		    
			$monthKey=['January','February','March','April','May','June','July','August','September','October','November','December'];
					
			$final=array();		 
			$chart = array();
			$final_chart = array(); 
			if(count($graph)>0)
			{

			foreach($graph as $key=>  $route)  
			{  

			$final['brand'][$route->brand_id] =  $route->brand_name;
			if(isset($final['total'][$route->brand_id][$route->month_name])){
			$final['total'][$route->brand_id][$route->month_name] +=  $route->total;
			}else{
			$final['total'][$route->brand_id][$route->month_name] =  $route->total;
			} 
			}
			 
     $final_chart;

		foreach($final['brand'] as $key1 => $mate)
		{
			 
			foreach($monthKey as $key => $route) 
			{  
			
				$alter_date_sale   = isset($final['total'][$key1][$route]) ? $final['total'][$key1][$route] : 0;
				$final_chart[$mate][$key]['label']=$route;
				$final_chart[$mate][$key]['y']=$alter_date_sale;
				$final_chart[$mate][$key]['legendText']=$mate;
				
			} 
		} 
		}
		  
	 return view('Report.route_brand_performance_report_list',compact('brand','brandId','final_chart','brandAll','get_data'));     
 }

 public function route_brand_performance_export(Request $request){
	 
	return Excel::download(new RouteBrandPerformanceExport($request->brand1,$request->year1,$request->month1),'route_brand.xlsx');
 }
  
 }
  