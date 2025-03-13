<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RouteSubRegionPerformanceExport; 
use App\Models\CompanyInvoiceModel; 
use App\Models\SubRegionTypeModel; 
use App\Models\FinancialYearModel; 
use Carbon\Carbon;
use Session;     
use PDF;
class RouteSubRegionPerformanceReportController extends Controller
 {
   public function list() 
	{	
		$get_data = FinancialYearModel::all()->sortByDesc('id'); 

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
	    
		return view('Report.route_subregion_performance_report_list',compact('reg','regionId','get_data'));  
	}  
	public function get_subregions($id){  
	 $data = explode(',',$id);  
		$subregion =SubRegionTypeModel::all()->sortByDesc('id')->whereIn('region_id',$data)->where('status', '=', 'active');
		if(count($subregion)>0){
			foreach($subregion as $cust){
				
				$all_subregion[] = $cust->id;
			}
			$subregionId=implode(",",$all_subregion); 
			}else{
	
				$subregionId = 0;
			} 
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
	 
	
	 public function reloaded_data($year, $month,$all_region, $all_subregions, $regionAll, $subregionAll)
     {
		$get_data = FinancialYearModel::all()->sortByDesc('id'); 
	 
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
            $all_regions[$key] = $region_all->id;  
	   } 
      $regionId=implode(",",$all_regions);
	  
	   $data = explode(',',$regionId); 
     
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
	  
	    
		if($month==0){
	    $graph = DB::table('tbl_route_invoice_details')
			->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id') 
			->leftjoin('tbl_sub_region','tbl_route_invoice_header.subregion_id','=','tbl_sub_region.id')
			->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_route_invoice_header.subregion_id','tbl_sub_region.sub_region_name')
			->where('tbl_route_invoice_header.is_counter','=', '0' )   
			->where('tbl_route_invoice_header.reverse_flag','=', '0' )
			->whereIn('tbl_route_invoice_header.subregion_id',explode(",",$all_subregions))  
			->whereYear('tbl_route_invoice_details.created_at', '=', $year) 
			->GROUPBY ('tbl_route_invoice_header.subregion_id')
			->GROUPBY ('month_name') 
			->get()->all();    
		  }else{ 
		$graph = DB::table('tbl_route_invoice_details')
			->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id')
			->leftjoin('tbl_sub_region','tbl_route_invoice_header.subregion_id','=','tbl_sub_region.id')		
			->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_route_invoice_header.subregion_id','tbl_sub_region.sub_region_name')
			->where('tbl_route_invoice_header.is_counter','=','0')   
			->where('tbl_route_invoice_header.reverse_flag','=', '0' )
			->whereIn('tbl_route_invoice_header.subregion_id',explode(",",$all_subregions))  
			->whereYear('tbl_route_invoice_details.created_at', '=', $year) 
			->whereMonth('tbl_route_invoice_details.created_at', '=', $month)
			->GROUPBY ('tbl_route_invoice_header.subregion_id')
			->GROUPBY ('month_name') 
			->get()->all();  
		 } 
		    
		//dd($graph);    
		 
			$monthKey=['January','February','March','April','May','June','July','August','September','October','November','December'];
					
			$final=array();		 
			$chart = array();
			$final_chart = array(); 
			if(count($graph)>0)
			{

			foreach($graph as $key=>  $route)  
			{  

			$final['brand'][$route->subregion_id] =  $route->sub_region_name;
			if(isset($final['total'][$route->subregion_id][$route->month_name])){
			$final['total'][$route->subregion_id][$route->month_name] +=  $route->total;
			}else{
			$final['total'][$route->subregion_id][$route->month_name] =  $route->total;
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
	 return view('Report.route_subregion_performance_report_list',compact('reg','regionId','subregion','subregionId','final_chart','regionAll','subregionAll','get_data'));      
 }
  
  public function abc($year, $month,$all_region, $all_subregion)
   { 
	if($month==0){
	    $get_data = DB::table('tbl_route_invoice_details')
			->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id') 
			->leftjoin('tbl_sub_region','tbl_route_invoice_header.subregion_id','=','tbl_sub_region.id')
			->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_route_invoice_header.subregion_id','tbl_sub_region.sub_region_name')
			->where('tbl_route_invoice_header.is_counter','=', '0' )  
			->where('tbl_route_invoice_header.reverse_flag','=', '0' )
			->whereIn('tbl_route_invoice_header.subregion_id',explode(",",$all_subregion))  
			->whereYear('tbl_route_invoice_details.created_at', '=', $year) 
			->GROUPBY ('tbl_route_invoice_header.subregion_id') 
			->GROUPBY ('month_name')
			->get()->all();   
			 
		  }
		  else
		  {
		$get_data = DB::table('tbl_route_invoice_details')
			->leftjoin('tbl_route_invoice_header','tbl_route_invoice_details.header_id','=','tbl_route_invoice_header.id')
			->leftjoin('tbl_sub_region','tbl_route_invoice_header.subregion_id','=','tbl_sub_region.id')		
			->select(DB::raw('sum(tbl_route_invoice_details.total) as total'),DB::raw("MONTHNAME(tbl_route_invoice_details.created_at) as month_name"),'tbl_route_invoice_details.created_at as created_at','tbl_route_invoice_header.subregion_id','tbl_sub_region.sub_region_name')
			->where('tbl_route_invoice_header.is_counter','=','0')  
			->where('tbl_route_invoice_header.reverse_flag','=', '0' )
			->whereIn('tbl_route_invoice_header.subregion_id',explode(",",$all_subregion))  
			->whereYear('tbl_route_invoice_details.created_at', '=', $year) 
			->whereMonth('tbl_route_invoice_details.created_at', '=', $month)
			->GROUPBY ('tbl_route_invoice_header.subregion_id')
			->GROUPBY ('month_name') 
			->get()->all();  
		 }  
  
	$month=['January','February','March','April','May','June','July','August','September','October','November','December'];
		  
	$final=array();	 
	     foreach($get_data as $key=>  $route)  
		  {   
			$final['sub_region'][$route->subregion_id]  =  $route->sub_region_name; 
			if(isset($final['total'][$route->subregion_id][$route->month_name]))
			{
			$final['total'][$route->subregion_id][$route->month_name] +=  $route->total; 
			}
			else  
			{
			$final['total'][$route->subregion_id][$route->month_name] =  $route->total; 
		    }  
		  }	 
		 $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
	       <table class='table table-bordered' id='myTable' style='width:100%;'>
	      <thead>
			<tr>
			<th style='min-width:150px;' class='text-justify text-left' colspan='14'>Sub Region Monthly Sales Report </th> 
			</tr> 
			<tr> 
			  <th style='min-width:140px; text-align:left;' class='text-left'>Sub Region</th>  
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
			 
		 foreach($final['sub_region'] as $brandi=> $regionname )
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
				  <th class='text-right'>".number_format($total_base,2)."</th>  
				   </tr>";  
		   }  
		   $html .="<tfoot><tr style='height: 50px;'>
			<th style='width:18%;' class='text-left'>Total Sales </th>"; 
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
	   
	    public function route_subregion_performance_export(Request $request)
	   {
             
			 return Excel::download(new RouteSubRegionPerformanceExport($request->year1,$request->month1,$request->region1,$request->subregion_id1), 'route_subregion_report.xlsx');
			  
	   }
 }