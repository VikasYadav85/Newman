<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RoutePerformanceReportExport; 
use App\Models\CompanyInvoiceModel; 
use App\Models\SubRegionTypeModel; 
use App\Models\FinancialYearModel; 
use Carbon\Carbon;  
use Session;     
use PDF;
class RoutePerformanceReportController extends Controller  
 {
    public function list()   
	{	
		$get_data = FinancialYearModel::all()->sortByDesc('id'); 

		$role=login_role_info();
       
		if($role->is_route_access==1)
		{
			$routey = DB::table('tbl_route')
				->select('tbl_route.route_code','tbl_route.route_name','tbl_route.id') 
				->where('status','=','active')->whereIn('id',explode(",",$role->route_id))->OrderByDesc('id')->get()->all();
		}
		else{
			$routey = DB::table('tbl_route')
				->select('tbl_route.route_code','tbl_route.route_name','tbl_route.id') 
				->where('status','=','active')->OrderByDesc('id')->get()->all();
		}	
	 
	 foreach($routey as $key=> $brand_all){  
        $all_brand[$key] = $brand_all->id;  
	   } 
      $routeId=implode(",",$all_brand);  
		return view('Report.route_performance_report_list',compact('routey','routeId','get_data'));  
	}    
  
	 public function reloaded_data($all_route,$year, $month,$routeAll)
   {
	$get_data = FinancialYearModel::all()->sortByDesc('id'); 
	 
	$role=login_role_info();
       
		if($role->is_route_access==1)
		{
			$routey = DB::table('tbl_route')
				->select('tbl_route.route_code','tbl_route.route_name','tbl_route.id') 
				->where('status','=','active')->whereIn('id',explode(",",$role->route_id))->get()->all();
		}
		else{
			$routey = DB::table('tbl_route')
				->select('tbl_route.route_code','tbl_route.route_name','tbl_route.id') 
				->where('status','=','active')->get()->all();
		}	 
	 foreach($routey as $key=> $brand_all){  
        $all_brand[$key] = $brand_all->id;  
	   } 
      $routeId=implode(",",$all_brand);  
	  
	    
		if($month==0){
	    $graph = DB::table('tbl_route_invoice_details')
		->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id') 
		->leftjoin('tbl_route','tbl_route_invoice_header.route_id','=','tbl_route.id')
		->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_route_invoice_header.route_id','tbl_route.route_name')
		->where('tbl_route_invoice_header.is_counter','=', '0' )  
		->where('tbl_route_invoice_header.reverse_flag','=', '0' )   
		->whereIn('tbl_route_invoice_header.route_id',explode(",",$all_route))  
		->whereYear('tbl_route_invoice_details.created_at', '=', $year) 
		->GROUPBY ('tbl_route_invoice_header.route_id')
		->GROUPBY ('month_name') 
		->get()->all();    
		  }else{ 
		 $graph = DB::table('tbl_route_invoice_details')
		->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id') 
		->leftjoin('tbl_route','tbl_route_invoice_header.route_id','=','tbl_route.id')
		->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_route_invoice_header.route_id','tbl_route.route_name')
		->where('tbl_route_invoice_header.is_counter','=', '0' )  
		->where('tbl_route_invoice_header.reverse_flag','=', '0' ) 
		->whereIn('tbl_route_invoice_header.route_id',explode(",",$all_route))  
		->whereYear('tbl_route_invoice_details.created_at', '=', $year) 
		->whereMonth('tbl_route_invoice_details.created_at', '=', $month)
		->GROUPBY ('tbl_route_invoice_header.route_id')
		->GROUPBY ('month_name')  
		->get()->all();  
		 } 
		         
		// dd($graph);
		$monthKey=['January','February','March','April','May','June','July','August','September','October','November','December'];
				
		$final=array();		 
		$chart = array();
		$final_chart = array(); 
		if(count($graph)>0)
		{ 
		foreach($graph as $key=>  $route)  
		{   
		$final['route'][$route->route_id] =  $route->route_name;
		if(isset($final['total'][$route->route_id][$route->month_name])){
		$final['total'][$route->route_id][$route->month_name] +=  $route->total;
		}else{
		$final['total'][$route->route_id][$route->month_name] =  $route->total;
		} 
		}
			 
     $final_chart;

		foreach($final['route'] as $key1 => $mate)  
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
	 return view('Report.route_performance_report_list',compact('routey','routeId','final_chart','routeAll','get_data'));      
 }
  
  public function route_table($all_route,$year,$month)
   { 
    
	if($month==0){
	    $get_data = DB::table('tbl_route_invoice_details')
		->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id') 
		->leftjoin('tbl_route','tbl_route_invoice_header.route_id','=','tbl_route.id')
		->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_route_invoice_header.route_id','tbl_route.route_name')
		->where('tbl_route_invoice_header.is_counter','=', '0' )   
		->where('tbl_route_invoice_header.reverse_flag','=', '0' )
		->whereIn('tbl_route_invoice_header.route_id',explode(",",$all_route))  
		->whereYear('tbl_route_invoice_details.created_at', '=', $year) 
		->GROUPBY ('tbl_route_invoice_header.route_id')
		->GROUPBY ('month_name') 
		->get()->all();    
		  }else{ 
		 $get_data = DB::table('tbl_route_invoice_details')
		->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id') 
		->leftjoin('tbl_route','tbl_route_invoice_header.route_id','=','tbl_route.id')
		->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_route_invoice_header.route_id','tbl_route.route_name')
		->where('tbl_route_invoice_header.is_counter','=', '0' )  
		->where('tbl_route_invoice_header.reverse_flag','=', '0' ) 
		->whereIn('tbl_route_invoice_header.route_id',explode(",",$all_route))  
		->whereYear('tbl_route_invoice_details.created_at', '=', $year) 
		->whereMonth('tbl_route_invoice_details.created_at', '=', $month)
		->GROUPBY ('tbl_route_invoice_header.route_id')
		->GROUPBY ('month_name')  
		->get()->all();  
		 }  
   
  
   //dd($get_data);
	$month=['January','February','March','April','May','June','July','August','September','October','November','December'];
		  
	$final=array();	 
	     foreach($get_data as $key=>  $route)  
		  {   
			$final['route'][$route->route_id]  =  $route->route_name; 
			if(isset($final['total'][$route->route_id][$route->month_name]))
			{
			$final['total'][$route->route_id][$route->month_name] +=  $route->total; 
			}
			else  
			{
			$final['total'][$route->route_id][$route->month_name] =  $route->total; 
		    }  
		  }	 
		 $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
	       <table class='table table-bordered' id='myTable' style='width:100%;'>
	      <thead>
			<tr>
			<th style='min-width:150px;' class='text-justify text-left' colspan='14'>Route Monthly Sales Report </th> 
			</tr> 
			<tr> 
			  <th style='min-width:150px; text-align:left;' class='text-left'>Route</th>   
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
			  <th style='min-width:150px; text-align:right;' class='text-right'>Total </th> 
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
			 
		 foreach($final['route'] as $brandi=> $routename )
		  {	 
		  $html .= "<tr>
				  <td class='font-weight-bold  text-left'>".$routename."</td>";
			$total_base=0;	 
		   foreach($month as $key => $route) 
		     {  
			 if(!isset($total_base_sales[$route])) {
				$total_base_sales[$route] = 0; 
				}
				$alter_date_sale   = isset($final['total'][$brandi][$route]) ? $final['total'][$brandi][$route] : 0; 
				$total_base  += $alter_date_sale;
				$total_base_sales[$route]    += $alter_date_sale; 
				$html .= "
				  <td class='font-weight-bold text-right'>".number_format($alter_date_sale,2)."</td>"; 
				  }
			    $html .= "
			    <th class='text-right'>".number_format($total_base,2)."</th>  
			    </tr>";  
		   }  
		   $html .="<tfoot><tr style='height: 50px;'>
			<th style='width:18%;' class='text-left'>Total </th>"; 
			 $total_item = 0;
			foreach($month as $key => $route)   
		     {
			   $total = isset($total_base_sales[$route]) ? $total_base_sales[$route] : 0; 
			   $total_item  += $total; 
			    $html .="<th class='text-right'>".number_format($total,2)."</th>";
			 }    
		      $html .="<th class='text-right'>".number_format($total_item,2)."</th>
             </tr> </tfoot><tbody> ";   
		  } 
		  $html .="  
		  </table>";
		   $return['html'] = $html;
		   echo json_encode($return);die;  
	   } 
	   
	    public function route_performance_report_export(Request $request)
	   {
             
			 return Excel::download(new RoutePerformanceReportExport($request->year1,$request->month1,$request->route1), 'route_performance_report.xlsx');
			  
	   }
	   
	   
	   
 } 