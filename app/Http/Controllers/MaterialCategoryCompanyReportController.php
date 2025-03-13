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
use App\Exports\CompanyMaterialPerformanceExport;
use App\Models\MaterialMasterModel;
use App\Models\FinancialYearModel;
use Session;
use Carbon\Carbon;
use PDF;

class MaterialCategoryCompanyReportController extends Controller
{
		public function list() 
			{
				$get_data = FinancialYearModel::all()->sortByDesc('id'); 

					
				$material_category = DB::table('tbl_material_category_new')
	             ->select('tbl_material_category_new.category_names','tbl_material_category_new.id')
				->where('status','=','active')->orderByDesc('id')->get()->all();
				 
				 foreach($material_category as $key=> $material_category_all)
					{   
					 $material_category[$key] = $material_category_all->id;  
					
					} 
				$material_categoryId=implode(",",$material_category);
			 	
				$material_categorys = DB::table('tbl_material_category_new')
				->select('tbl_material_category_new.category_names','tbl_material_category_new.id')
			   ->where('status','=','active')->orderByDesc('id')->get()->all();
			    
			return view('Report.material_category_company_report_list',compact('material_category', 'material_categorys','material_categoryId','get_data'));  
	      }
	
	
	 public function material_performance($material_category,$year,$month)
		{
			
			$role=login_role_info();
		  if ($month=="all"){ 

	   
	   if($role->is_route_access==1)
		{ 
	 	$get_datass = DB::table('tbl_company_invoice_details')
		->leftjoin('tbl_company_invoice_header','tbl_company_invoice_details.header_id','=','tbl_company_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_company_invoice_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_material_category_new','tbl_material_master.material_category_new_id','=','tbl_material_category_new.id')
		->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_material_category_new.category_names as category_names','tbl_material_category_new.id as material_cat_id','tbl_company_invoice_header.customer_type') 
		->where('tbl_company_invoice_header.customer_type','=','1')
		->whereIn('tbl_material_category_new.id', explode(",",$material_category))
		->whereIn('tbl_company_invoice_header.warehouse', explode(",",$role->warehouse_id))
		->whereYear('tbl_company_invoice_details.created_at', '=', $year) 
		->groupBy ('category_names') 
		->groupBy ('month_name')
		 		;
		/* ->get()->all();  */  
		//2nd Table Data
		
		
		$get_datas = DB::table('tbl_invoice_verification_details')
		->leftjoin('tbl_invoice_verification_header','tbl_invoice_verification_details.header_id','=','tbl_invoice_verification_header.id')
		->leftjoin('tbl_material_master','tbl_invoice_verification_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_material_category_new','tbl_material_master.material_category_new_id','=','tbl_material_category_new.id')
		->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_material_category_new.category_names as category_names','tbl_material_category_new.id as material_cat_id','tbl_invoice_verification_header.order_type')
		->where('tbl_invoice_verification_header.order_type','=','1')
		->whereIn('tbl_material_category_new.id',explode(",",$material_category))  
		->whereIn('tbl_invoice_verification_header.warehouse_id',explode(",",$role->warehouse_id))  
		->whereYear('tbl_invoice_verification_details.created_at', '=', $year) 
		->groupBy ('category_names') 
		->groupBy ('month_name')
		 
		->union($get_datass)
		->get()->all(); 
		 
		$get_data = $get_datas;
		}
		 else{
			$get_datass = DB::table('tbl_company_invoice_details')
		->leftjoin('tbl_company_invoice_header','tbl_company_invoice_details.header_id','=','tbl_company_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_company_invoice_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_material_category_new','tbl_material_master.material_category_new_id','=','tbl_material_category_new.id')
		->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_material_category_new.category_names as category_names','tbl_material_category_new.id as material_cat_id','tbl_company_invoice_header.customer_type') 
		->where('tbl_company_invoice_header.customer_type','=','1')
		->whereIn('tbl_material_category_new.id', explode(",",$material_category))
		->whereYear('tbl_company_invoice_details.created_at', '=', $year) 
		->groupBy ('category_names') 
		->groupBy ('month_name')
		 		;
		/* ->get()->all();  */  
		//2nd Table Data
		
		
		$get_datas = DB::table('tbl_invoice_verification_details')
		->leftjoin('tbl_invoice_verification_header','tbl_invoice_verification_details.header_id','=','tbl_invoice_verification_header.id')
		->leftjoin('tbl_material_master','tbl_invoice_verification_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_material_category_new','tbl_material_master.material_category_new_id','=','tbl_material_category_new.id')
		->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_material_category_new.category_names as category_names','tbl_material_category_new.id as material_cat_id','tbl_invoice_verification_header.order_type')
		->where('tbl_invoice_verification_header.order_type','=','1')
		->whereIn('tbl_material_category_new.id',explode(",",$material_category))  
		->whereYear('tbl_invoice_verification_details.created_at', '=', $year) 
		->groupBy ('category_names') 
		->groupBy ('month_name')
		 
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
		->leftjoin('tbl_material_category_new','tbl_material_master.material_category_new_id','=','tbl_material_category_new.id')
		->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_material_category_new.category_names as category_names','tbl_material_category_new.id as material_cat_id','tbl_company_invoice_header.customer_type')
		->where('tbl_company_invoice_header.customer_type','=','1')
		->whereIn('tbl_material_category_new.id',explode(",",$material_category))
		->whereIn('tbl_company_invoice_header.warehouse', explode(",",$role->warehouse_id))  
		->whereYear('tbl_company_invoice_details.created_at', '=', $year)
		->whereMonth('tbl_company_invoice_details.created_at', '=', $month)
		->groupBy ('category_names')
		->groupBy ('month_name');
		 		 
		/* ->get()->all();  */  
		// 2nd Table Data
					
		$get_datas = DB::table('tbl_invoice_verification_details')
		->leftjoin('tbl_invoice_verification_header','tbl_invoice_verification_details.header_id','=','tbl_invoice_verification_header.id')
		->leftjoin('tbl_material_master','tbl_invoice_verification_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_material_category_new','tbl_material_master.material_category_new_id','=','tbl_material_category_new.id')
		->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_material_category_new.category_names as category_names','tbl_material_category_new.id as material_cat_id','tbl_invoice_verification_header.order_type')
		->where('tbl_invoice_verification_header.order_type','=','1')
		->whereIn('tbl_material_category_new.id',explode(",",$material_category)) 
		->whereIn('tbl_invoice_verification_header.warehouse_id',explode(",",$role->warehouse_id)) 
		->whereYear('tbl_invoice_verification_details.created_at', '=', $year)
		->whereMonth('tbl_invoice_verification_details.created_at', '=', $month)
		->groupBy ('month_name') 
		->groupBy ('category_names')  
		 
		->union($get_datass) 
		
		->get()->all(); 
		  
		$get_data = $get_datas;
			}else{
				$get_datass = DB::table('tbl_company_invoice_details')
				->leftjoin('tbl_company_invoice_header','tbl_company_invoice_details.header_id','=','tbl_company_invoice_header.id')
				->leftjoin('tbl_material_master','tbl_company_invoice_details.material_id','=','tbl_material_master.id') 
				->leftjoin('tbl_material_category_new','tbl_material_master.material_category_new_id','=','tbl_material_category_new.id')
				->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_material_category_new.category_names as category_names','tbl_material_category_new.id as material_cat_id','tbl_company_invoice_header.customer_type')
				->where('tbl_company_invoice_header.customer_type','=','1')
				->whereIn('tbl_material_category_new.id',explode(",",$material_category))  
				->whereYear('tbl_company_invoice_details.created_at', '=', $year)
				->whereMonth('tbl_company_invoice_details.created_at', '=', $month)
				->groupBy ('category_names')
				->groupBy ('month_name');
						  
				/* ->get()->all();  */  
				// 2nd Table Data
							
				$get_datas = DB::table('tbl_invoice_verification_details')
				->leftjoin('tbl_invoice_verification_header','tbl_invoice_verification_details.header_id','=','tbl_invoice_verification_header.id')
				->leftjoin('tbl_material_master','tbl_invoice_verification_details.material_id','=','tbl_material_master.id')
				->leftjoin('tbl_material_category_new','tbl_material_master.material_category_new_id','=','tbl_material_category_new.id')
				->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_material_category_new.category_names as category_names','tbl_material_category_new.id as material_cat_id','tbl_invoice_verification_header.order_type')
				->where('tbl_invoice_verification_header.order_type','=','1')
				->whereIn('tbl_material_category_new.id',explode(",",$material_category))  
				->whereYear('tbl_invoice_verification_details.created_at', '=', $year)
				->whereMonth('tbl_invoice_verification_details.created_at', '=', $month)
				->groupBy ('month_name') 
				->groupBy ('category_names')  
				 
				->union($get_datass) 
				
				->get()->all(); 
				  
				$get_data = $get_datas;
			}	  
					 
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
		   
	      $final['material_category_new_id'][$route->material_cat_id] =  $route->category_names;
	      if(isset($final['total'][$route->material_cat_id][$route->month_name])){
	      $final['total'][$route->material_cat_id][$route->month_name] +=  $route->total;
		  }else{
			   $final['total'][$route->material_cat_id][$route->month_name] =  $route->total;
		  } 
		}	  
		    	
	
		 $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
	       <table class='table table-bordered' id='myTable' style='width:100%;'>
	      <thead>
			<tr>
			<th style='min-width:150px; text-align: left; class='text-left' colspan='14'> Material Cotegory Monthly Sales Report </th> 
			</tr>
			<tr> 	  <th style='min-width:170px; text-align:left' class='text-left'>Material Cotegory</th>
					   <th style='min-width:140px; text-align:right' class='text-right'>Janaury</th>
					  <th style='min-width:140px; text-align:right' class='text-right'>Febraury</th> 
					  <th style='min-width:140px; text-align:right' class='text-right'>March</th>
					  <th style='min-width:140px; text-align:right' class='text-right'>April</th>
					  <th style='min-width:140px; text-align:right' class='text-right'>May</th>
					  <th style='min-width:140px; text-align:right' class='text-right'>June</th>
					  <th style='min-width:140px; text-align:right' class='text-right'>July</th> 
					  <th style='min-width:140px; text-align:right' class='text-right'>August</th>
					  <th style='min-width:140px; text-align:right' class='text-right'>September</th>
					  <th style='min-width:140px; text-align:right' class='text-right'>October</th> 
					  <th style='min-width:140px; text-align:right' class='text-right'>November</th>
					  <th style='min-width:140px; text-align:right' class='text-right'>December</th>
					  <th style='min-width:150px; font-weight: bold; text-align:right' class='text-right'>Total</th> 
					 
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
			 
		 foreach($final['material_category_new_id'] as $brandi=> $routename )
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
			<th style='width:18%;' class='text-left'>Total  </th>"; 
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
 
  			
	public function get_data_details($material_categorys,$year,$month)
		  {
			 
			$get_data = FinancialYearModel::all()->sortByDesc('id'); 

			//dd($material_categorys);
			$material_category = DB::table('tbl_material_category_new')
			 ->select('tbl_material_category_new.category_names','tbl_material_category_new.id')
			->where('status','=','active')->get()->all();
			 foreach($material_category as $key=> $material_category_all)
				{  
				 $all_material_category[$key] = $material_category_all->id;  
				} 
			  $material_categoryId=implode(",",$all_material_category); 
			 
			$role=login_role_info();
	 if ($month=="all"){ 
		if($role->is_route_access==1)
		{
		$graph_one = DB::table('tbl_company_invoice_details')
		->leftjoin('tbl_company_invoice_header','tbl_company_invoice_details.header_id','=','tbl_company_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_company_invoice_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_material_category_new','tbl_material_master.material_category_new_id','=','tbl_material_category_new.id')
		->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_material_category_new.category_names as category_names','tbl_material_category_new.id as material_cat_id','tbl_company_invoice_header.customer_type') 
		->where('tbl_company_invoice_header.customer_type','=','1')
		->whereIn('tbl_material_category_new.id', explode(",",$material_categorys))
		->whereIn('tbl_company_invoice_header.warehouse', explode(",",$role->warehouse_id)) 
		->whereYear('tbl_company_invoice_details.created_at', '=', $year) 
		 ->groupBy ('category_names') 
		->groupBy ('month_name');
		     
		$graph_two = DB::table('tbl_invoice_verification_details')
		->leftjoin('tbl_invoice_verification_header','tbl_invoice_verification_details.header_id','=','tbl_invoice_verification_header.id')
		->leftjoin('tbl_material_master','tbl_invoice_verification_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_material_category_new','tbl_material_master.material_category_new_id','=','tbl_material_category_new.id')
		->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_material_category_new.category_names as category_names','tbl_material_category_new.id as material_cat_id','tbl_invoice_verification_header.order_type')
		->where('tbl_invoice_verification_header.order_type','=','1')
		->whereIn('tbl_material_category_new.id',explode(",",$material_categorys))  
		->whereIn('tbl_invoice_verification_header.warehouse_id',explode(",",$role->warehouse_id))
		->whereYear('tbl_invoice_verification_details.created_at', '=', $year) 
		 ->groupBy ('category_names') 
		->groupBy ('month_name') 
		->union($graph_one)  
		->get()->all(); 
		$graph = $graph_two;  
		}else{
			$graph_one = DB::table('tbl_company_invoice_details')
		->leftjoin('tbl_company_invoice_header','tbl_company_invoice_details.header_id','=','tbl_company_invoice_header.id')
		->leftjoin('tbl_material_master','tbl_company_invoice_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_material_category_new','tbl_material_master.material_category_new_id','=','tbl_material_category_new.id')
		->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_material_category_new.category_names as category_names','tbl_material_category_new.id as material_cat_id','tbl_company_invoice_header.customer_type') 
		->where('tbl_company_invoice_header.customer_type','=','1')
		->whereIn('tbl_material_category_new.id', explode(",",$material_categorys))
		->whereYear('tbl_company_invoice_details.created_at', '=', $year) 
		 ->groupBy ('category_names') 
		->groupBy ('month_name');
		     
		$graph_two = DB::table('tbl_invoice_verification_details')
		->leftjoin('tbl_invoice_verification_header','tbl_invoice_verification_details.header_id','=','tbl_invoice_verification_header.id')
		->leftjoin('tbl_material_master','tbl_invoice_verification_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_material_category_new','tbl_material_master.material_category_new_id','=','tbl_material_category_new.id')
		->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_material_category_new.category_names as category_names','tbl_material_category_new.id as material_cat_id','tbl_invoice_verification_header.order_type')
		->where('tbl_invoice_verification_header.order_type','=','1')
		->whereIn('tbl_material_category_new.id',explode(",",$material_categorys))  
		->whereYear('tbl_invoice_verification_details.created_at', '=', $year) 
		 ->groupBy ('category_names') 
		->groupBy ('month_name') 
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
		->leftjoin('tbl_material_category_new','tbl_material_master.material_category_new_id','=','tbl_material_category_new.id')
		->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_material_category_new.category_names as category_names','tbl_material_category_new.id as material_cat_id','tbl_company_invoice_header.customer_type') 
		->where('tbl_company_invoice_header.customer_type','=','1')
		->whereIn('tbl_material_category_new.id', explode(",",$material_categorys))
		->whereIn('tbl_company_invoice_header.warehouse', explode(",",$role->warehouse_id))
		->whereYear('tbl_company_invoice_details.created_at', '=', $year)
		->whereMonth('tbl_company_invoice_details.created_at', '=', $month)		
		->groupBy ('category_names') 
		->groupBy ('month_name');
		 
		$graph_two = DB::table('tbl_invoice_verification_details')
		->leftjoin('tbl_invoice_verification_header','tbl_invoice_verification_details.header_id','=','tbl_invoice_verification_header.id')
		->leftjoin('tbl_material_master','tbl_invoice_verification_details.material_id','=','tbl_material_master.id')
		->leftjoin('tbl_material_category_new','tbl_material_master.material_category_new_id','=','tbl_material_category_new.id')
		->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_material_category_new.category_names as category_names','tbl_material_category_new.id as material_cat_id','tbl_invoice_verification_header.order_type')
		->where('tbl_invoice_verification_header.order_type','=','1')
		->whereIn('tbl_material_category_new.id',explode(",",$material_categorys))  
		->whereIn('tbl_invoice_verification_header.warehouse_id',explode(",",$role->warehouse_id))
		->whereYear('tbl_invoice_verification_details.created_at', '=', $year) 
		->whereMonth('tbl_invoice_verification_details.created_at', '=', $month)
		->groupBy ('category_names') 
		->groupBy ('month_name') 
		->union($graph_one)  
		->get()->all();  
		$graph = $graph_two; 
			}else{
				$graph_one = DB::table('tbl_company_invoice_details')
				->leftjoin('tbl_company_invoice_header','tbl_company_invoice_details.header_id','=','tbl_company_invoice_header.id')
				->leftjoin('tbl_material_master','tbl_company_invoice_details.material_id','=','tbl_material_master.id')
				->leftjoin('tbl_material_category_new','tbl_material_master.material_category_new_id','=','tbl_material_category_new.id')
				->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_material_category_new.category_names as category_names','tbl_material_category_new.id as material_cat_id','tbl_company_invoice_header.customer_type') 
				->where('tbl_company_invoice_header.customer_type','=','1')
				->whereIn('tbl_material_category_new.id', explode(",",$material_categorys))
				->whereYear('tbl_company_invoice_details.created_at', '=', $year)
				->whereMonth('tbl_company_invoice_details.created_at', '=', $month)		
				->groupBy ('category_names') 
				->groupBy ('month_name');
				 
				$graph_two = DB::table('tbl_invoice_verification_details')
				->leftjoin('tbl_invoice_verification_header','tbl_invoice_verification_details.header_id','=','tbl_invoice_verification_header.id')
				->leftjoin('tbl_material_master','tbl_invoice_verification_details.material_id','=','tbl_material_master.id')
				->leftjoin('tbl_material_category_new','tbl_material_master.material_category_new_id','=','tbl_material_category_new.id')
				->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_material_category_new.category_names as category_names','tbl_material_category_new.id as material_cat_id','tbl_invoice_verification_header.order_type')
				->where('tbl_invoice_verification_header.order_type','=','1')
				->whereIn('tbl_material_category_new.id',explode(",",$material_categorys))  
				->whereYear('tbl_invoice_verification_details.created_at', '=', $year) 
				->whereMonth('tbl_invoice_verification_details.created_at', '=', $month)
				->groupBy ('category_names') 
				->groupBy ('month_name') 
				->union($graph_one)  
				->get()->all();  
				$graph = $graph_two; 
			}
		}  
			 		  
		  $monthKey=['January','February','March','April','May','June','July','August','September','October','November','December'];
		  
			$final= array();	 
			$chart= array();
			$final_chart= array();
			
		if(count($graph)>0)
		{
	        foreach($graph as $key=>  $route)  
		     {  
		   
	          $final['material_category_new_id'][$route->material_cat_id] =  $route->category_names;
	           if(isset($final['total'][$route->material_cat_id][$route->month_name])){
	          $final['total'][$route->material_cat_id][$route->month_name] +=  $route->total;
		      }else{
			   $final['total'][$route->material_cat_id][$route->month_name] =  $route->total;
		      }  
		     }	
		
		    // dd($final);
			$final_chart;

	    	foreach($final['material_category_new_id'] as $key1 => $mate)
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
 
	 return view('Report.material_category_company_report_list',compact('material_category','material_categoryId','final_chart','get_data'));     
	}
		
		public function material_category_company_report_export(Request $request){
		 
		         //dd($request);
        return Excel::download(new CompanyMaterialPerformanceExport($request->material_category1,$request->year1,$request->month1), 'material_cat_performance.xlsx');
 
	}
 }
