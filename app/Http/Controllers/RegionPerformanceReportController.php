<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RegionPerformanceExport; 
use App\Models\CompanyInvoiceModel; 
use App\Models\FinancialYearModel; 
use Carbon\Carbon;
use Session;     
use PDF;
class RegionPerformanceReportController extends Controller
 {
   public function list() 
	{	
		$get_yearss = FinancialYearModel::all()->sortByDesc('id'); 

		$role=login_role_info();
		 
		if($role->is_route_access==1)
		{
			$reg = DB::table('tbl_region')
			->select('tbl_region.region_name','tbl_region.id')
			->where('status','=','active')->whereIn('id',explode(",",$role->regin_id))->orderByDesc('id')->get();
			 
		}
		else{
			$reg = DB::table('tbl_region')
			->select('tbl_region.region_name','tbl_region.id')
			->where('status','=','active')->orderByDesc('id')->get()->all();
		}	
	    
	 foreach($reg as $key=> $region_all){  
            $all_region[$key] = $region_all->id;  
	   }
     
      $regionId=implode(",",$all_region);
	    
		return view('Report.region_performance_report_list',compact('reg','regionId','get_yearss'));  
	} 
	
	 public function get_region($region,$year,$month)
	  {
		  
         if ($month==0)
		 { 
	         
			$get_datass = DB::table('tbl_company_invoice_details')
				 
				->leftjoin('tbl_company_invoice_header as header','tbl_company_invoice_details.header_id','=','header.id')
				->leftjoin('tbl_warehouse','header.warehouse','=','tbl_warehouse.id')
				->leftjoin('tbl_region','tbl_warehouse.region','=','tbl_region.id')
				->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_region.region_name as region_name','tbl_region.id as region_id','header.warehouse as warehouse','tbl_company_invoice_details.id')
				->whereIn('tbl_region.id',explode(",",$region))  
				->whereYear('tbl_company_invoice_details.created_at', '=', $year)
				->where('header.customer_type', '=', 1)
				->GROUPBY ('region_name')
				->GROUPBY ('month_name'); 
		   //2nd Table Data
		   $get_datas = DB::table('tbl_invoice_verification_details')
				 
				->leftjoin('tbl_invoice_verification_header as header','tbl_invoice_verification_details.header_id','=','header.id')
				->leftjoin('tbl_warehouse','header.warehouse_id','=','tbl_warehouse.id')
				->leftjoin('tbl_region','tbl_warehouse.region','=','tbl_region.id')
				->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_region.region_name as region_name','tbl_region.id as region_id','header.warehouse_id as warehouse','tbl_invoice_verification_details.id') 
				->whereIn('tbl_region.id',explode(",",$region))  
				->whereYear('tbl_invoice_verification_details.created_at', '=', $year)
				->where('header.order_type', '=', 1)
				->GROUPBY ('month_name') 
				->GROUPBY ('region_name')  
				->union($get_datass) 
				->get()->all();  
				$get_data = $get_datas;
				
		  
		  }
		  else
		  {
	  
		 $get_datass = DB::table('tbl_company_invoice_details')
			 
			->leftjoin('tbl_company_invoice_header as header','tbl_company_invoice_details.header_id','=','header.id')
			->leftjoin('tbl_warehouse','header.warehouse','=','tbl_warehouse.id')
			->leftjoin('tbl_region','tbl_warehouse.region','=','tbl_region.id')
			->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_region.region_name as region_name','tbl_region.id as region_id','header.warehouse as warehouse','tbl_company_invoice_details.id')
			->whereIn('tbl_region.id',explode(",",$region))  
			->whereYear('tbl_company_invoice_details.created_at', '=', $year)
			->whereMonth('tbl_company_invoice_details.created_at', '=', $month)
			 ->where('header.customer_type', '=',1)
			->GROUPBY ('region_name')
			->GROUPBY ('month_name');
				 
		//2nd Table Data
					
		$get_datas = DB::table('tbl_invoice_verification_details')
			 
			->leftjoin('tbl_invoice_verification_header as header','tbl_invoice_verification_details.header_id','=','header.id')
			->leftjoin('tbl_warehouse','header.warehouse_id','=','tbl_warehouse.id')
	        ->leftjoin('tbl_region','tbl_warehouse.region','=','tbl_region.id')
			->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_region.region_name as region_name','tbl_region.id as region_id','header.warehouse_id as warehouse','tbl_invoice_verification_details.id')
			->whereIn('tbl_region.id',explode(",",$region))  
			->whereYear('tbl_invoice_verification_details.created_at', '=', $year)
			->whereMonth('tbl_invoice_verification_details.created_at', '=', $month)
			->where('header.order_type', '=',1)
			->GROUPBY ('month_name') 
			->GROUPBY ('region_name')  
			->union($get_datass) 
			->get()->all(); 
			$get_data = $get_datas;
		  
		 } 
		 	
			 		  
		  $month=['January','February','March','April','May','June','July','August','September','October','November','December'];
		  
			$final=array();		  
			 
	     foreach($get_data as $key=>  $route)  
		  {  
		       
			  $final['region'][$route->region_id]  =  $route->region_name;
			  
			  if(isset($final['total'][$route->region_id][$route->month_name]))
			   {
			  $final['total'][$route->region_id][$route->month_name] +=  $route->total;
			
				}
				else  
				{
			    $final['total'][$route->region_id][$route->month_name] =  $route->total;
			   
		        } 
		   
		}	   
		   
			  $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
	       <table class='table table-bordered' id='myTable' style='width:100%;'>
	      <thead>
			<tr>
			<th style='min-width:150px;' class='text-justify text-left' colspan='14'> Region Monthly Sales Report </th> 
			</tr>
			<tr> 
					  <th style='min-width:140px; text-align:left;' class='text-left'>Region</th>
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
					  <th style='min-width:150px; text-align:right;' class='text-right'>Total Sales</th>
					 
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
			 
		 foreach($final['region'] as $brandi=> $regionname )
		  {	

		  $html .= "<tr>
				  <td class='font-weight-bold  text-left'>".$regionname."</td>";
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
				  <th class='font-weight: bold text-right'>".number_format($total_base,2)."</th>  
				   </tr>"; 
			       
		   }

		  
		  
		   $html .="<tfoot><tr style='height: 50px;'>
			<th style='width:18%;' class='text-left'>Total Sales </th>";
   
			 $total_item = 0;
			foreach($month as $key => $route) 
		     {
			   $total = isset($total_base_sales[$route]) ? $total_base_sales[$route] : 0;
			  
			   $total_item  += $total;
			    
			    $html .="<th class='font-weight: bold text-right'>".number_format($total,2)."</th>";
			 }   
		
		      $html .="<th class='font-weight: bold text-right'>".number_format($total_item,2)."</th>
             </tr> </tfoot><tbody> ";   
		   
			   
		  } 
		  $html .=" 
		   
		  </table>";
		   $return['html'] = $html;
		   echo json_encode($return);die;    	
            
	   }
	   
	   public function chart($region,$year,$month,$regionAll)
	    {     
		$get_yearss = FinancialYearModel::all()->sortByDesc('id'); 

			$role=login_role_info();
      
			if($role->is_route_access==1)
			{
				$reg = DB::table('tbl_region')
					->select('tbl_region.region_name','tbl_region.id')
					->where('status','=','active')->whereIn('id',explode(",",$role->regin_id))->get()->all();
			}
			else{
				$reg = DB::table('tbl_region')
					->select('tbl_region.region_name','tbl_region.id')
					->where('status','=','active')->get()->all();
			}
		        
					
					 foreach($reg as $key=> $region_all){  
							$all_region[$key] = $region_all->id;  
					   }
					 
					  $regionId=implode(",",$all_region);
		           
              $where="";
				if($year != 'all')
				{
				  $where = "AND DATE_FORMAT(details_data.created_at, '%Y') = '".$year."' "; 
				}

				if($month != 0)
				{

					$where .= "AND DATE_FORMAT(details_data.created_at, '%m') = '".$month."' "; 

					  
				} 
		      
				if ($month==0)
				{ 
				   
				   $get_datass = DB::table('tbl_company_invoice_details')
						
					   ->leftjoin('tbl_company_invoice_header as header','tbl_company_invoice_details.header_id','=','header.id')
					   ->leftjoin('tbl_warehouse','header.warehouse','=','tbl_warehouse.id')
					   ->leftjoin('tbl_region','tbl_warehouse.region','=','tbl_region.id')
					   ->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_region.region_name as region_name','tbl_region.id as region_id','header.warehouse as warehouse','tbl_company_invoice_details.id')
					   ->whereIn('tbl_region.id',explode(",",$region))  
					   ->whereYear('tbl_company_invoice_details.created_at', '=', $year)
					   ->where('header.customer_type', '=', 1)
					   ->GROUPBY ('region_name')
					   ->GROUPBY ('month_name'); 
				  //2nd Table Data
				  $get_datas = DB::table('tbl_invoice_verification_details')
						
					   ->leftjoin('tbl_invoice_verification_header as header','tbl_invoice_verification_details.header_id','=','header.id')
					   ->leftjoin('tbl_warehouse','header.warehouse_id','=','tbl_warehouse.id')
					   ->leftjoin('tbl_region','tbl_warehouse.region','=','tbl_region.id')
					   ->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_region.region_name as region_name','tbl_region.id as region_id','header.warehouse_id as warehouse','tbl_invoice_verification_details.id') 
					   ->whereIn('tbl_region.id',explode(",",$region))  
					   ->whereYear('tbl_invoice_verification_details.created_at', '=', $year)
					   ->where('header.order_type', '=', 1)
					   ->GROUPBY ('month_name') 
					   ->GROUPBY ('region_name')  
					   ->union($get_datass) 
					   ->get()->all();  
					   $get_data = $get_datas;
						    //dd($get_data); 
				 }
				 else
				 {
			 
				$get_datass = DB::table('tbl_company_invoice_details')
					
				   ->leftjoin('tbl_company_invoice_header as header','tbl_company_invoice_details.header_id','=','header.id')
				   ->leftjoin('tbl_warehouse','header.warehouse','=','tbl_warehouse.id')
				   ->leftjoin('tbl_region','tbl_warehouse.region','=','tbl_region.id')
				   ->select(DB::raw('sum(tbl_company_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_company_invoice_details.created_at) as month_name"),'tbl_company_invoice_details.created_at as created_at','tbl_region.region_name as region_name','tbl_region.id as region_id','header.warehouse as warehouse','tbl_company_invoice_details.id')
				   ->whereIn('tbl_region.id',explode(",",$region))  
				   ->whereYear('tbl_company_invoice_details.created_at', '=', $year)
				   ->whereMonth('tbl_company_invoice_details.created_at', '=', $month)
					->where('header.customer_type', '=',1)
				   ->GROUPBY ('region_name')
				   ->GROUPBY ('month_name');
						   
			   /* ->get()->all();  */  
			   
			   //2nd Table Data
						   
			   $get_datas = DB::table('tbl_invoice_verification_details')
					
				   ->leftjoin('tbl_invoice_verification_header as header','tbl_invoice_verification_details.header_id','=','header.id')
				   ->leftjoin('tbl_warehouse','header.warehouse_id','=','tbl_warehouse.id')
				   ->leftjoin('tbl_region','tbl_warehouse.region','=','tbl_region.id')
				   ->select(DB::raw('sum(tbl_invoice_verification_details.total) as total'),DB::raw("MONTHNAME(tbl_invoice_verification_details.created_at) as month_name"),'tbl_invoice_verification_details.created_at as created_at','tbl_region.region_name as region_name','tbl_region.id as region_id','header.warehouse_id as warehouse','tbl_invoice_verification_details.id')
				   ->whereIn('tbl_region.id',explode(",",$region))  
				   ->whereYear('tbl_invoice_verification_details.created_at', '=', $year)
				   ->whereMonth('tbl_invoice_verification_details.created_at', '=', $month)
				   ->where('header.order_type', '=',1)
				   ->GROUPBY ('month_name') 
				   ->GROUPBY ('region_name')  
				   ->union($get_datass) 
				   ->get()->all(); 
				   $get_data = $get_datas;
				
				}  
	  
			$monthKey=['January','February','March','April','May','June','July','August','September','October','November','December'];
			$sum=['Total'];	 
			$final=array();		   //dd($get_data);
			  $final_chart=array(); 
			  if(count($get_data)>0)
			{
				 
			 foreach($get_data as $key=>  $route)  
		  {  
		     
			  $final['region'][$route->region_id] =  $route->region_name;
			  if(isset($final['total'][$route->region_id][$route->month_name])){
			  $final['total'][$route->region_id][$route->month_name] +=  $route->total;
			 
		  }
		  else
		  {
			   $final['total'][$route->region_id][$route->month_name] =  $route->total;
			   
		  }
		  
		}	
			 
 
          //dd($final_chart);
		foreach($final['region'] as $key1 => $data)
		{
			   
				foreach($monthKey as $key => $route) 
				{  
				
					$alter_date_sale   = isset($final['total'][$key1][$route]) ? $final['total'][$key1][$route] : 0;
                      //dd($alter_date_sale);
					$final_chart[$data][$key]['label']=$route;
					$final_chart[$data][$key]['y']=$alter_date_sale;
					$final_chart[$data][$key]['legendText']=$data;
					 
                       
				}
                
		}  
		} 
		            
                return view('Report.region_performance_report_list',compact('reg','regionId','final_chart','regionAll','get_yearss'));
	   }

	   public function region_performance_export(Request $request)
	   {
		    return Excel::download(new RegionPerformanceExport($request->region1,$request->year1,$request->month1), 'region_performance.xlsx');
	   }
	    
	  }  
