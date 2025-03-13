<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BrandPerformanceExport; 
use App\Models\FinancialYearModel;

use Carbon\Carbon;
use Session;     
use PDF;
class BrandPerformanceReportController extends Controller
 {
   public function list() 
	{		
		$get_data = FinancialYearModel::all()->sortByDesc('id'); 
	 
	$brand = DB::table('tbl_brand_type')
	->select('tbl_brand_type.brand_name','tbl_brand_type.id')
	->where('status','=','active')->OrderByDesc('id')->get()->all();
	
	 foreach($brand as $key=> $brand_all){  
            $all_brand[$key] = $brand_all->id;  
	   } 
      $brandId=implode(",",$all_brand); 
		return view('Report.brand_performance_report_list',compact('brand','brandId','get_data'));  
	} 
	 public function abc($brand,$year,$month)
	 {
		$role=login_role_info();
	  if ($month==0){ 
		if($role->is_route_access==1)
		{  
	 	$get_datass = DB::table('tbl_company_invoice_details')
		->leftjoin('tbl_company_invoice_header','tbl_company_invoice_details.header_id','=','tbl_company_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_company_invoice_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_company_invoice_header.customer_type') 
		->where('tbl_company_invoice_header.customer_type','=','1')
		->whereIn('tbl_brand_type.id', explode(",",$brand))
		->whereIn('tbl_company_invoice_header.warehouse',explode(",",$role->warehouse_id)) 
		->whereYear('tbl_company_invoice_details.created_at', '=', $year) 
		->GROUPBY ('brand_name') 
		->GROUPBY ('month_name')
		 		;
		 
		//2nd Table Data
		 
		$get_datas = DB::table('tbl_invoice_verification_details')
		->leftjoin('tbl_invoice_verification_header','tbl_invoice_verification_details.header_id','=','tbl_invoice_verification_header.id')
		->leftjoin('tbl_material_master','tbl_invoice_verification_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_invoice_verification_header.order_type')
		->where('tbl_invoice_verification_header.order_type','=','1')
		->whereIn('tbl_brand_type.id',explode(",",$brand))  
		->whereIn('tbl_invoice_verification_header.warehouse_id',explode(",",$role->warehouse_id))
		->whereYear('tbl_invoice_verification_details.created_at', '=', $year) 
		->GROUPBY ('brand_name') 
		->GROUPBY ('month_name') 
		->union($get_datass)
		->get()->all(); 
		 
		$get_data = $get_datas;
		}else{
			$get_datass = DB::table('tbl_company_invoice_details')
		->leftjoin('tbl_company_invoice_header','tbl_company_invoice_details.header_id','=','tbl_company_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_company_invoice_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_company_invoice_header.customer_type') 
		->where('tbl_company_invoice_header.customer_type','=','1')
		->whereIn('tbl_brand_type.id', explode(",",$brand))
		->whereYear('tbl_company_invoice_details.created_at', '=', $year) 
		->GROUPBY ('brand_name') 
		->GROUPBY ('month_name')
		 		;
		 
		//2nd Table Data
		 
		$get_datas = DB::table('tbl_invoice_verification_details')
		->leftjoin('tbl_invoice_verification_header','tbl_invoice_verification_details.header_id','=','tbl_invoice_verification_header.id')
		->leftjoin('tbl_material_master','tbl_invoice_verification_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_invoice_verification_header.order_type')
		->where('tbl_invoice_verification_header.order_type','=','1')
		->whereIn('tbl_brand_type.id',explode(",",$brand))  
		->whereYear('tbl_invoice_verification_details.created_at', '=', $year) 
		->GROUPBY ('brand_name') 
		->GROUPBY ('month_name') 
		->union($get_datass)
		->get()->all(); 
		 
		$get_data = $get_datas;
		}
		  }
		  else{
			if($role->is_route_access==1)
			{  
		 $get_datass = DB::table('tbl_company_invoice_details')
		->leftjoin('tbl_company_invoice_header','tbl_company_invoice_details.header_id','=','tbl_company_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_company_invoice_details.material_id','=','tbl_material_master.id') 
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_company_invoice_header.customer_type')
		->where('tbl_company_invoice_header.customer_type','=','1')
		->whereIn('tbl_brand_type.id',explode(",",$brand)) 
		->whereIn('tbl_company_invoice_header.warehouse',explode(",",$role->warehouse_id)) 
		->whereYear('tbl_company_invoice_details.created_at', '=', $year)
		->whereMonth('tbl_company_invoice_details.created_at', '=', $month)
		->GROUPBY ('brand_name')
		->GROUPBY ('month_name');
		 		 
		/* ->get()->all();  */  
		// 2nd Table Data
					
		$get_datas = DB::table('tbl_invoice_verification_details')
		->leftjoin('tbl_invoice_verification_header','tbl_invoice_verification_details.header_id','=','tbl_invoice_verification_header.id')
		->leftjoin('tbl_material_master','tbl_invoice_verification_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_invoice_verification_header.order_type')
		->where('tbl_invoice_verification_header.order_type','=','1')
		->whereIn('tbl_brand_type.id',explode(",",$brand))  
		->whereIn('tbl_invoice_verification_header.warehouse_id',explode(",",$role->warehouse_id))
		->whereYear('tbl_invoice_verification_details.created_at', '=', $year)
		->whereMonth('tbl_invoice_verification_details.created_at', '=', $month)
		->GROUPBY ('month_name') 
		->GROUPBY ('brand_name')   
		->union($get_datass)     
		->get()->all(); 
		  
		$get_data = $get_datas;
			}else{
				$get_datass = DB::table('tbl_company_invoice_details')
		->leftjoin('tbl_company_invoice_header','tbl_company_invoice_details.header_id','=','tbl_company_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_company_invoice_details.material_id','=','tbl_material_master.id') 
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_company_invoice_header.customer_type')
		->where('tbl_company_invoice_header.customer_type','=','1')
		->whereIn('tbl_brand_type.id',explode(",",$brand))  
		->whereYear('tbl_company_invoice_details.created_at', '=', $year)
		->whereMonth('tbl_company_invoice_details.created_at', '=', $month)
		->GROUPBY ('brand_name')
		->GROUPBY ('month_name');
		 		 
		/* ->get()->all();  */  
		// 2nd Table Data
					
		$get_datas = DB::table('tbl_invoice_verification_details')
		->leftjoin('tbl_invoice_verification_header','tbl_invoice_verification_details.header_id','=','tbl_invoice_verification_header.id')
		->leftjoin('tbl_material_master','tbl_invoice_verification_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_invoice_verification_header.order_type')
		->where('tbl_invoice_verification_header.order_type','=','1')
		->whereIn('tbl_brand_type.id',explode(",",$brand))  
		->whereYear('tbl_invoice_verification_details.created_at', '=', $year)
		->whereMonth('tbl_invoice_verification_details.created_at', '=', $month)
		->GROUPBY ('month_name') 
		->GROUPBY ('brand_name')   
		->union($get_datass)     
		->get()->all(); 
		  
		$get_data = $get_datas;
			}
					}
		// dd($graph);		  
			 		  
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
			  <th style='min-width:130px; text-align:left;' class='text-left'>Brand</th>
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
			  	  <th style='min-width:150px; font-weight: bold; text-align:right;' class='text-right'>  Total </th>  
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
				 //  $created_date  = date('m', strtotime($route->created_at));  
				   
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
	 if($month==0)
	 {
		if($role->is_route_access==1)
		{
	    $graph_one = DB::table('tbl_company_invoice_details')
		->leftjoin('tbl_company_invoice_header','tbl_company_invoice_details.header_id','=','tbl_company_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_company_invoice_details.material_id','=','tbl_material_master.id') 
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_company_invoice_header.customer_type')
		->where('tbl_company_invoice_header.customer_type','=','1')
		->whereIn('tbl_brand_type.id',explode(",",$brand_s))  
		->whereIn('tbl_company_invoice_header.warehouse',explode(",",$role->warehouse_id))  
		->whereYear('tbl_company_invoice_details.created_at', '=', $year) 
		->GROUPBY ('brand_name')
		->GROUPBY ('month_name');
		 	 
		// 2nd Table Data
					
		$graph_two = DB::table('tbl_invoice_verification_details')
		->leftjoin('tbl_invoice_verification_header','tbl_invoice_verification_details.header_id','=','tbl_invoice_verification_header.id')
		->leftjoin('tbl_material_master','tbl_invoice_verification_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_invoice_verification_header.order_type')
		->where('tbl_invoice_verification_header.order_type','=','1')
		->whereIn('tbl_brand_type.id',explode(",",$brand_s))  
		->whereIn('tbl_invoice_verification_header.warehouse_id',explode(",",$role->warehouse_id))  
		->whereYear('tbl_invoice_verification_details.created_at', '=', $year) 
		->GROUPBY ('month_name') 
		->GROUPBY ('brand_name') 
		->union($graph_one) 
		->get()->all(); 
		$graph = $graph_two; 
        
		}
		else
		{
			$graph_one = DB::table('tbl_company_invoice_details')
		->leftjoin('tbl_company_invoice_header','tbl_company_invoice_details.header_id','=','tbl_company_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_company_invoice_details.material_id','=','tbl_material_master.id') 
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_company_invoice_header.customer_type')
		->where('tbl_company_invoice_header.customer_type','=','1')
		->whereIn('tbl_brand_type.id',explode(",",$brand_s))  
		->whereYear('tbl_company_invoice_details.created_at', '=', $year) 
		->GROUPBY ('brand_name')
		->GROUPBY ('month_name');
		 	 
		// 2nd Table Data
					
		$graph_two = DB::table('tbl_invoice_verification_details')
		->leftjoin('tbl_invoice_verification_header','tbl_invoice_verification_details.header_id','=','tbl_invoice_verification_header.id')
		->leftjoin('tbl_material_master','tbl_invoice_verification_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_invoice_verification_header.order_type')
		->where('tbl_invoice_verification_header.order_type','=','1')
		->whereIn('tbl_brand_type.id',explode(",",$brand_s))  
		->whereYear('tbl_invoice_verification_details.created_at', '=', $year) 
		->GROUPBY ('month_name') 
		->GROUPBY ('brand_name') 
		->union($graph_one) 
		
		->get()->all(); 
			 	
		$graph = $graph_two;
		 
		}
		  }
		  else
		  {
			if($role->is_route_access==1)
		{
			  $graph_one = DB::table('tbl_company_invoice_details')
		->leftjoin('tbl_company_invoice_header','tbl_company_invoice_details.header_id','=','tbl_company_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_company_invoice_details.material_id','=','tbl_material_master.id') 
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_company_invoice_header.customer_type')
		->where('tbl_company_invoice_header.customer_type','=','1')
		->whereIn('tbl_brand_type.id',explode(",",$brand_s)) 
		->whereIn('tbl_company_invoice_header.warehouse',explode(",",$role->warehouse_id))   
		->whereYear('tbl_company_invoice_details.created_at', '=', $year)
		->whereMonth('tbl_company_invoice_details.created_at', '=', $month)
		->GROUPBY ('brand_name')
		->GROUPBY ('month_name');
		 		 
		/* ->get()->all();  */  
		// 2nd Table Data
					
		$graph_two = DB::table('tbl_invoice_verification_details')
		->leftjoin('tbl_invoice_verification_header','tbl_invoice_verification_details.header_id','=','tbl_invoice_verification_header.id')
		->leftjoin('tbl_material_master','tbl_invoice_verification_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_invoice_verification_header.order_type')
		->where('tbl_invoice_verification_header.order_type','=','1')
		->whereIn('tbl_brand_type.id',explode(",",$brand_s))  
		->whereIn('tbl_invoice_verification_header.warehouse_id',explode(",",$role->warehouse_id)) 
		->whereYear('tbl_invoice_verification_details.created_at', '=', $year)
		->whereMonth('tbl_invoice_verification_details.created_at', '=', $month)
		->GROUPBY ('month_name') 
		->GROUPBY ('brand_name') 
		->union($graph_one) 
		
		->get()->all(); 
					
		$graph = $graph_two; 	
		}else{
			$graph_one = DB::table('tbl_company_invoice_details')
		->leftjoin('tbl_company_invoice_header','tbl_company_invoice_details.header_id','=','tbl_company_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_company_invoice_details.material_id','=','tbl_material_master.id') 
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_company_invoice_header.customer_type')
		->where('tbl_company_invoice_header.customer_type','=','1')
		->whereIn('tbl_brand_type.id',explode(",",$brand_s))  
		->whereYear('tbl_company_invoice_details.created_at', '=', $year)
		->whereMonth('tbl_company_invoice_details.created_at', '=', $month)
		->GROUPBY ('brand_name')
		->GROUPBY ('month_name');
		 		 
		/* ->get()->all();  */  
		// 2nd Table Data
					
		$graph_two = DB::table('tbl_invoice_verification_details')
		->leftjoin('tbl_invoice_verification_header','tbl_invoice_verification_details.header_id','=','tbl_invoice_verification_header.id')
		->leftjoin('tbl_material_master','tbl_invoice_verification_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_brand_type','tbl_material_master.brand','=','tbl_brand_type.id')
		->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_brand_type.brand_name as brand_name','tbl_brand_type.id as brand_id','tbl_invoice_verification_header.order_type')
		->where('tbl_invoice_verification_header.order_type','=','1')
		->whereIn('tbl_brand_type.id',explode(",",$brand_s))  
		->whereYear('tbl_invoice_verification_details.created_at', '=', $year)
		->whereMonth('tbl_invoice_verification_details.created_at', '=', $month)
		->GROUPBY ('month_name') 
		->GROUPBY ('brand_name') 
		->union($graph_one) 
		
		->get()->all(); 
					
		$graph = $graph_two; 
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
		  
	 return view('Report.brand_performance_report_list',compact('brand','brandId','final_chart','brandAll','get_data'));     
 }

 public function brand_performance_export(Request $request)
 {
	 
	return  Excel::download(new BrandPerformanceExport ($request->brand1,$request->year1,$request->month1),'brand_report.xlsx');
 }
  
 }
  