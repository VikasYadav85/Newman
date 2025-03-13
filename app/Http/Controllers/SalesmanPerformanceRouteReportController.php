<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WarehouseModel;
use App\Models\BrandTypeModel;
use App\Models\MaterialCategoryNewModel;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;			
use App\Exports\CompanyMaterialPerformanceExport;
use App\Exports\SalesmanPerformanceRouteReportExport;
use App\Models\MaterialMasterModel;
use App\Models\FinancialYearModel;
use Session;
use Carbon\Carbon;
use PDF;
  
class SalesmanPerformanceRouteReportController extends Controller
{ 
	 public function list()
		{
			$get_data = FinancialYearModel::all()->sortByDesc('id'); 

            $role=login_role_info();
       
		if($role->is_route_access==1)
		{
			$salesman_id = DB::table('tbl_salesman')
			->select('tbl_salesman.salesman_name','tbl_salesman.id')
			->where('status', '=', 'active')
			->whereIn('tbl_salesman.route_id',explode(",",$role->route_id))
			->OrderByDesc('id')
			->get()->all();
			 
		}
		else{
			$salesman_id = DB::table('tbl_salesman')
			->select('tbl_salesman.salesman_name','tbl_salesman.id')
			->OrderByDesc('id')
			->where('status', '=', 'active')
			->get()->all();
		}
		    $all_salesman_id[]= 0;
			foreach($salesman_id as $key=> $salesman_id_all)
			{
				$all_salesman_id[$key] = $salesman_id_all->id;
			}
			$salesman_idId=implode(",",$all_salesman_id);
			return view('Report.salesman_performance_route_report_list',compact('salesman_id','salesman_idId','get_data'));
		}
		
		 public function material_performance9($salesman_id,$year,$month)
		{
			 
		  if ($month=="all"){ 
			$get_datas = DB::table('tbl_route_invoice_header') 
				->leftjoin('tbl_salesman','tbl_route_invoice_header.salesman_id','=','tbl_salesman.id')
				
				->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) as total_invoice_value'),DB::raw("MONTHNAME(tbl_route_invoice_header.created_at) as month_name"),'tbl_route_invoice_header.created_at as created_at','tbl_salesman.salesman_name as salesman_name','tbl_salesman.id as material_cat_id','tbl_route_invoice_header.is_counter')
				->where('tbl_route_invoice_header.is_counter','=','0')
			 	->where('tbl_route_invoice_header.reverse_flag','=','0')
				->whereIn('tbl_salesman.id',explode(",",$salesman_id))  
				->whereYear('tbl_route_invoice_header.created_at', '=', $year) 
				->groupBy ('salesman_name') 
				->groupBy ('month_name')
				->get()->all(); 
				$get_data = $get_datas;
		 
		  }
		  else{	
			$get_datas = DB::table('tbl_route_invoice_header') 
				->leftjoin('tbl_salesman','tbl_route_invoice_header.salesman_id','=','tbl_salesman.id')
				
				->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) as total_invoice_value'),DB::raw("MONTHNAME(tbl_route_invoice_header.created_at) as month_name"),'tbl_route_invoice_header.created_at as created_at','tbl_salesman.salesman_name as salesman_name','tbl_salesman.id as material_cat_id','tbl_route_invoice_header.is_counter')
				->where('tbl_route_invoice_header.is_counter','=','0')
				->where('tbl_route_invoice_header.reverse_flag','=','0')
				->whereIn('tbl_salesman.id',explode(",",$salesman_id))   
				->whereYear('tbl_route_invoice_header.created_at', '=', $year)
				->whereMonth('tbl_route_invoice_header.created_at', '=', $month)
				->groupBy ('month_name') 
				->groupBy ('salesman_name') 
				->get()->all(); 
				
				$get_data = $get_datas;
		  		 
		} 	
			Session::put('year', '=', $year);
		    Session::put('month', '=', $month);
		    Session::put('get_datas', $get_datas);
		 
		$month=['January','February','March','April','May','June','July','August','September','October','November','December'];
		  
			$final=array();	 
	     foreach($get_data as $key=>  $route)  
		  {  
		   
	      $final['salesman'][$route->material_cat_id] =  $route->salesman_name;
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
			<th style='min-width:150px; text-align: left; class='text-left' colspan='14'> Salesman Monthly Sales Report </th> 
			</tr> 
			<tr> 	  <th style='min-width:170px; text-align:left;' class='text-left'>Salesman</th>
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
					  <th style='min-width:150px; text-align:right;' font-weight: bold; class='text-right'>Total</th> 
					 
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
			 
		 foreach($final['salesman'] as $brandi=> $routename )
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
			    <th class='text-right'>".number_format($total_base,2)."</th>  
			    </tr>";  
		   }  
		   $html .="<tfoot><tr style='height: 50px;'>
			<th style='width:18%;' class='text-left'>Total  </th>"; 
			 $total_item = 0;
			foreach($month as $key => $route)   
		     {
			   $total_invoice_value = isset($total_base_sales[$route]) ? $total_base_sales[$route] : 0; 
			   $total_item  += $total_invoice_value; 
			    $html .="<th class='text-right'>".number_format($total_invoice_value,2)."</th>";
			 }    
		      $html .="<th class='text-right'>".number_format($total_item,2)."</th>
             </tr> </tfoot><tbody> ";   
		  } 
		  $html .="  
		  </table>";
		   $return['html'] = $html;
		   echo json_encode($return);die;  
 
     }
   			
		public function get_data_details9($salesman_ids,$year,$month)
		  {
			$get_data = FinancialYearModel::all()->sortByDesc('id'); 
			 
			$role=login_role_info();
       
		if($role->is_route_access==1)
		{
			$salesman_id = DB::table('tbl_salesman')
			->select('tbl_salesman.salesman_name','tbl_salesman.id')
			->where('status', '=', 'active')
			->whereIn('route_id',explode(",",$role->route_id))
			->get()->all();
		}
		else{
			$salesman_id = DB::table('tbl_salesman')
			->select('tbl_salesman.salesman_name','tbl_salesman.id')
			->where('status', '=', 'active')
			->get()->all();
		}
			 foreach($salesman_id as $key=> $salesman_id_all)
				{  
				 $all_salesman_id[$key] = $salesman_id_all->id;  
				} 
			$salesman_idId=implode(",",$all_salesman_id); 
	
	 if ($month=="all"){ 
		$graph_two = DB::table('tbl_route_invoice_header') 
			->leftjoin('tbl_salesman','tbl_route_invoice_header.salesman_id','=','tbl_salesman.id')
			
			->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) as total_invoice_value'),DB::raw("MONTHNAME(tbl_route_invoice_header.created_at) as month_name"),'tbl_route_invoice_header.created_at as created_at','tbl_salesman.salesman_name as salesman_name', 'tbl_salesman.id as material_cat_id','tbl_route_invoice_header.is_counter')
			->where('tbl_route_invoice_header.is_counter','=','0')
			->where('tbl_route_invoice_header.reverse_flag','=','0')
			->whereIn('tbl_salesman.id',explode(",",$salesman_ids))   
			->whereYear('tbl_route_invoice_header.created_at', '=', $year) 
			->groupBy ('salesman_name') 
			->groupBy ('month_name')
			->get()->all(); 
			 
		$graph = $graph_two;  
		 
		  }
		  else
		  { 
		   
		$graph_two = DB::table('tbl_route_invoice_header') 
			->leftjoin('tbl_salesman','tbl_route_invoice_header.salesman_id','=','tbl_salesman.id')
			
			->select(DB::raw('sum(tbl_route_invoice_header.total_invoice_value) as total_invoice_value'),DB::raw("MONTHNAME(tbl_route_invoice_header.created_at) as month_name"),'tbl_route_invoice_header.created_at as created_at','tbl_salesman.salesman_name as salesman_name','tbl_salesman.id as material_cat_id','tbl_route_invoice_header.is_counter')
			->where('tbl_route_invoice_header.is_counter','=','0')
			->where('tbl_route_invoice_header.reverse_flag','=','0')
			->whereIn('tbl_salesman.id',explode(",",$salesman_ids))  
			->whereYear('tbl_route_invoice_header.created_at', '=', $year) 
			->whereMonth('tbl_route_invoice_header.created_at', '=', $month)
			->groupBy ('salesman_name') 
			->groupBy ('month_name') 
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
		   
	          $final['salesman'][$route->material_cat_id] =  $route->salesman_name;
	           if(isset($final['total_invoice_value'][$route->material_cat_id][$route->month_name])){
	          $final['total_invoice_value'][$route->material_cat_id][$route->month_name] +=  $route->total_invoice_value;
		      }else{
			   $final['total_invoice_value'][$route->material_cat_id][$route->month_name] =  $route->total_invoice_value;
		      }  
		     }	
		 
			$final_chart;

	    	foreach($final['salesman'] as $key1 => $mate)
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
 
	 return view('Report.salesman_performance_route_report_list',compact('salesman_id','salesman_idId','final_chart','get_data'));     
	}
		
		public function salesman_company_report_export(Request $request){
		  
        return Excel::download(new CompanyMaterialPerformanceExport($request->salesman1,$request->year1,$request->month1), 'company_return_report.xlsx');
 
	}
 
	public function export(Request $request){
		 
   return Excel::download(new SalesmanPerformanceRouteReportExport($request->year1,$request->month1,$request->salesman1), 'salesman_performance_report.xlsx');
   
}
}
