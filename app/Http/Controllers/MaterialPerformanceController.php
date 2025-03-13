<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\SalesmanModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MaterialPerformanceReportExport;
use App\Models\MaterialMasterModel;
use App\Models\BrandTypeModel;
use App\Models\FinancialYearModel;
use Carbon\Carbon;

use Session;
use PDF;
class MaterialPerformanceController extends Controller
 {
   public function get_material_performance()
	{		
		$get_data = FinancialYearModel::all()->sortByDesc('id'); 

		$brand =BrandTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		 
		foreach($brand as $key=> $bran){

		  $all_brand[$key] = $bran->id; 
	   
	 	}
   
	   $brandId=implode(",",$all_brand);
	//    dd($brand, $brandId);

		return view('Report.company_material_performance_list',compact('brand','brandId','get_data'));  
	}



	public function get_material($all_brand)
	{
	 $data = explode(',',$all_brand); 

		$material =MaterialMasterModel::all()->sortByDesc('id')->whereIn('brand',$data)->where('status', '=', 'active');

		//storing id in data-value attribute 
		if(count($material)>0){
			foreach($material as $cust){
				
				$all_material[] = $cust->id;
			}
			$materialId=implode(",",$all_material);
			}else{
	
				$materialId = 0;
			}
		//end
	   	
		?>

		<?php if(count($material) > 1){ ?>

			<option  value="0" data-value="<?php echo $materialId ?>">Select All</option>

		<?php } 

		foreach($material as $material_name)
		  {
			?>
			  <option value="<?php echo $material_name->id ?>"  ><?php echo $material_name->material_code.' - '.ucfirst($material_name->material_name) ?></option>	
		    <?php  	   	
		  }
	 }
	
	
   public function material_performance(Request $request)
	 {		
	  if($request->month=='all')	
	  {
		  $get_data1 = DB::table('tbl_company_invoice_details')
			->leftJoin('tbl_material_master', 'tbl_company_invoice_details.material_id', '=', 'tbl_material_master.id')
		     ->select(DB::raw('sum(tbl_company_invoice_details.total) as total_invoice'),DB::raw('sum(tbl_company_invoice_details.base_qty) as qty'),'tbl_material_master.material_name as material_name','tbl_material_master.material_code')
			->orderBy(DB::raw('sum(tbl_company_invoice_details.total)'),'desc')
			->groupBy('tbl_company_invoice_details.material_id') 
			->whereYear('tbl_company_invoice_details.created_at', $request->year)
			->get()->all();
			//dd( $get_data1);
			
			//for chart
			 $get_data_chart = DB::table('tbl_company_invoice_details')
			->leftJoin('tbl_material_master', 'tbl_company_invoice_details.material_id', '=', 'tbl_material_master.id')
			->select('tbl_material_master.material_name as label',DB::raw('sum(tbl_company_invoice_details.total) as y'))
			->groupBy('label') 
			->limit(10)
			->whereYear('tbl_company_invoice_details.created_at', $request->year)
			->get()->all();
	       }
	     else
	      {
	       $get_data1 = DB::table('tbl_company_invoice_details')
			->leftJoin('tbl_material_master', 'tbl_company_invoice_details.material_id', '=', 'tbl_material_master.id')
		     ->select(DB::raw('sum(tbl_company_invoice_details.total) as total_invoice'),DB::raw('sum(tbl_company_invoice_details.base_qty) as qty'),'tbl_material_master.material_name as material_name','tbl_material_master.material_code')
			->orderBy(DB::raw('sum(tbl_company_invoice_details.total)'),'desc')
			->groupBy('tbl_company_invoice_details.material_id') 
			->whereYear('tbl_company_invoice_details.created_at', $request->year)
			->whereMonth('tbl_company_invoice_details.created_at', $request->month)
			->get()->all();
			
			//for chart
			 $get_data_chart = DB::table('tbl_company_invoice_details')
			->leftJoin('tbl_material_master', 'tbl_company_invoice_details.material_id', '=', 'tbl_material_master.id')
			->select('tbl_material_master.material_name as label',DB::raw('sum(tbl_company_invoice_details.total) as y'))
			->groupBy('label') 
			->limit(10)
			->whereYear('tbl_company_invoice_details.created_at', $request->year)
			->whereMonth('tbl_company_invoice_details.created_at', $request->month)
			->get()->all();
		  }
         Session::put('year', $request->year);
		 Session::put('month', $request->month);
		 Session::put('get_data1', $get_data1);
		 Session::put('get_data_chart', $get_data_chart);
	  }
		
	public function material_performance_report_export($year,$month)
	 { 	
	   return Excel::download(new CompanyMaterialPerformanceExport($year,$month), 'material_performance_report.xlsx');		  
	 }



		
	public function material_performance_report_pdf($year,$month)
	 { 	
		if($month=='all')	
	  {
		  $get_data  = DB::table('tbl_company_invoice_details')
			->leftJoin('tbl_material_master', 'tbl_company_invoice_details.material_id', '=', 'tbl_material_master.id')
		     ->select(DB::raw('sum(tbl_company_invoice_details.total) as total_invoice'),DB::raw('sum(tbl_company_invoice_details.base_qty) as qty'),'tbl_material_master.material_name as material_name','tbl_material_master.material_code')
			->orderBy(DB::raw('sum(tbl_company_invoice_details.total)'),'desc')
			->groupBy('tbl_company_invoice_details.material_id') 
			->whereYear('tbl_company_invoice_details.created_at', $year)
			->get()->all();
			//dd( $get_data1);
			 
	       }
	     else
	      {
	       $get_data  = DB::table('tbl_company_invoice_details')
			->leftJoin('tbl_material_master', 'tbl_company_invoice_details.material_id', '=', 'tbl_material_master.id')
		     ->select(DB::raw('sum(tbl_company_invoice_details.total) as total_invoice'),DB::raw('sum(tbl_company_invoice_details.base_qty) as qty'),'tbl_material_master.material_name as material_name','tbl_material_master.material_code')
			->orderBy(DB::raw('sum(tbl_company_invoice_details.total)'),'desc')
			->groupBy('tbl_company_invoice_details.material_id') 
			->whereYear('tbl_company_invoice_details.created_at', $year)
			->whereMonth('tbl_company_invoice_details.created_at', $month)
			->get()->all();
			 
		  }
         $pdf=PDF::loadView('export.pdf.report.company_material_performance_report_pdf', compact('get_data'));
		  return $pdf->download('company_material_performance_report.pdf'); 		  
	 }



	 public function get_material_list($year, $month, $brand, $material)
	 {
  
		$where="";
		if($year != 'all')
		{
		  $where = "AND DATE_FORMAT(details_data.created_at, '%Y') = '".$year."' "; 
		}

		if($month != 'all')
		{

		  	$where .= "AND DATE_FORMAT(details_data.created_at, '%m') = '".$month."' "; 

			  
		}

		$role=login_role_info();
       
		if($role->is_route_access==1)
		{
			$get_data1 = DB::select("SELECT details_data.mcode,details_data.mname,details_data.for_customer,
			SUM(details_data.qty) as qty ,SUM(details_data.total) as total ,details_data.item_id,details_data.created_at, 
			date_format(details_data.created_at, '%M') as months
			FROM (SELECT detail.id as id , material.material_code as mcode, material.material_name as mname , header.created_at,
			header.customer as for_customer, detail.base_qty as qty,detail.total as total, material.id as item_id
			FROM `tbl_company_invoice_header` as header 
			LEFT JOIN tbl_company_invoice_details as detail on header.id = detail.header_id 
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id 
			WHERE header.warehouse in(".implode(",",explode(",",$role->warehouse_id)).") AND header.customer_type = 1 
            
			  UNION

			SELECT detail.id as id , material.material_code as mcode, material.material_name as mname, header.created_at , header.distributor_id as for_customer, detail.base_qty as qty,detail.total as total ,material.id as item_id  
			FROM `tbl_invoice_verification_header` as header 
			LEFT JOIN tbl_invoice_verification_details as detail on header.id = detail.header_id 
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id 
			  
			Where header.order_type = 1 AND header.warehouse_id in(".implode(",",explode(",",$role->warehouse_id)).") )  as details_data 
			WHERE details_data.item_id in (".$material.") ".$where." GROUP BY details_data.item_id,  date_format(details_data.created_at, '%M')");
		}
		else
		{
			$get_data1 = DB::select("SELECT details_data.mcode,details_data.mname,details_data.for_customer,
			SUM(details_data.qty) as qty ,SUM(details_data.total) as total ,details_data.item_id,details_data.created_at,
			date_format(details_data.created_at, '%M') as months
			FROM (SELECT detail.id as id , material.material_code as mcode, material.material_name as mname , header.created_at ,
			header.customer as for_customer, detail.base_qty as qty,detail.total as total, material.id as item_id
			FROM `tbl_company_invoice_header` as header 
			LEFT JOIN tbl_company_invoice_details as detail on header.id = detail.header_id 
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id 
			WHERE header.customer_type = 1 

			  UNION

			SELECT detail.id as id , material.material_code as mcode, material.material_name as mname, header.created_at , header.distributor_id as for_customer, detail.base_qty as qty,detail.total as total ,material.id as item_id  
			FROM `tbl_invoice_verification_header` as header 
			LEFT JOIN tbl_invoice_verification_details as detail on header.id = detail.header_id 
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id 
			
			Where header.order_type = 1  )  as details_data 
			WHERE details_data.item_id in (".$material.") ".$where." GROUP BY details_data.item_id,  date_format(details_data.created_at, '%M')");
		}
		$monthKey=['January','February','March','April','May','June','July','August','September','October','November','December'];
		  
		$final=array();		 
		 

	 	foreach($get_data1 as $key=>  $route)  
	  	{  
	   
		$final['brand'][$route->item_id] =  $route->mcode;
		$final['brand_name'][$route->item_id] =  $route->mname;

		 
		if(isset($final['total'][$route->item_id][$route->months])){
		$final['total'][$route->item_id][$route->months] +=  $route->total;
		}else{
			$final['total'][$route->item_id][$route->months] =  $route->total;
		}
	  
		}
	 

	 $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
	   <table class='table table-bordered' id='myTable' style='width:100%;'>
	   <thead>
		  <tr>
			<th style='min-width:150px; text-align: left;' colspan='15' > Material Monthly Sales Report </th>
			</tr>
		  <tr> 
		  <th style='min-width:140px; text-align:left' class='text-left'> Material Code</th>
		  <th style='min-width:160px; text-align:left' class='text-left'> Material Name</th>"; 
		  $html .= "					  
		  <th style='min-width:140px; text-align:left' class='text-right'>  Janaury </th>
		  <th style='min-width:140px; text-align:left' class='text-right'>  Febraury</th>
		  <th style='min-width:140px; text-align:left' class='text-right'> March </th>
		  <th style='min-width:140px; text-align:left' class='text-right'>  April </th>
		  <th style='min-width:140px; text-align:left' class='text-right'> May </th>
		  <th style='min-width:140px; text-align:left' class='text-right'> June</th>
		  <th style='min-width:140px; text-align:left' class='text-right'> July </th> 
		  <th style='min-width:140px; text-align:left' class='text-right'> August </th>
		  <th style='min-width:140px; text-align:left' class='text-right'> September </th>
		  <th style='min-width:140px; text-align:left' class='text-right'> October  </th> 
		  <th style='min-width:140px; text-align:left' class='text-right'> November </th>
		  <th style='min-width:140px; text-align:left' class='text-right'>  December </th>
		  <th style='min-width:150px; font-weight: bold; text-align:left' class='text-right'>  Total </th>";

		$html .= "</tr>
				</thead>
				<tbody>";
  
			  $i=15;
		 
		  $count=count($get_data1);	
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
			 
		 	foreach($final['brand'] as $brandi=> $brandname ){	


					$html .= "<tr>
					<td class='font-weight-bold  text-left'>".$brandname."</td>
					<td class='font-weight-bold  text-left'>".$final['brand_name'][$brandi]."</td>";
					 
					
				foreach($monthKey as $key => $route) 
				{  
					if(!isset($column_total[$key])) {
						$column_total[$key] = 0;
						}
					
					$column_total[$key] += isset($final['total'][$brandi][$route]) ? $final['total'][$brandi][$route] : 0;
					

					$alter_date_sale   = isset($final['total'][$brandi][$route]) ? $final['total'][$brandi][$route] : 0;
					$row_total += $alter_date_sale;
					$html .= "<td class='font-weight-bold text-right'>".number_format($alter_date_sale,2)."</td>"; 
				}	    

				$html .= "<th style='min-width:150px; ' class='text-right'>".number_format($row_total,2)."</th></tr>"; 
				$sum_total += $row_total;
				$row_total = 0;
			
				
			} 
		  	
		
		  $html .="
		  <tr class='container' id='chart_div'>

		  </tr>
		  </tbody>
		  <tfoot>
			  
		  <tr>
		  <th style='min-width:150px;' class='text-left' colspan='2'> Total </th>";

		  foreach($column_total as $key => $col)
		  {
			$html .= "<th style='min-width:150px;' class='text-right'>".number_format($col,2)."</th>";
		  } 
		  $html .= "<th style='min-width:150px;' class='text-right'>".number_format($sum_total,2)."</th>
		  </tr> 

		  </tfoot> 
		  </table>";
		  }
		  $return['html'] = $html;
		  echo json_encode($return);die;  

	  
  }

  public function get_data($year, $month, $brand_id, $material_id, $brandAll, $materialAll)
  {
	$get_data = FinancialYearModel::all()->sortByDesc('id'); 
	
	$brand =BrandTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');

	foreach($brand as $key=> $bran)
	{

	  $all_brand[$key] = $bran->id; 
   
	}

	$brandId=implode(",",$all_brand);


	$data = explode(',',$brand_id); 

	if($brand_id = 0)
	{
		$data = $all_brand;
	}

	$material =MaterialMasterModel::all()->sortByDesc('id')->whereIn('brand',$data)->where('status', '=', 'active');
  
	if(count($material)>0){
		foreach($material as $cust){
			
			$all_material[] = $cust->id;
		}
		$materialId=implode(",",$all_material);
		}else{

			$materialId = 0;
		}
 
		$get_data_chart = DB::table('tbl_company_invoice_details')
		->leftJoin('tbl_material_master', 'tbl_company_invoice_details.material_id', '=', 'tbl_material_master.id')
		->select('tbl_material_master.material_name as label',DB::raw('sum(tbl_company_invoice_details.total) as y'))
		->groupBy('label') 
		->limit(10)
		->whereYear('tbl_company_invoice_details.created_at', $year)
		->get()->all();
 
		$where="";
		if($year != 'all')
		{
		  $where = "AND DATE_FORMAT(details_data.created_at, '%Y') = '".$year."' "; 
		}

		if($month != 'all')
		{

		  	$where .= "AND DATE_FORMAT(details_data.created_at, '%m') = '".$month."' "; 
 	  
		}
		$role=login_role_info();
       
		if($role->is_route_access==1)
		{
			$get_data1 = DB::select("SELECT details_data.mcode,details_data.mname,details_data.for_customer,
			SUM(details_data.qty) as qty ,SUM(details_data.total) as total ,details_data.item_id,details_data.created_at,
			date_format(details_data.created_at, '%M') as months
			FROM (SELECT detail.id as id , material.material_code as mcode, material.material_name as mname , header.created_at ,
			header.customer as for_customer, detail.base_qty as qty,detail.total as total, material.id as item_id
			FROM `tbl_company_invoice_header` as header 
			LEFT JOIN tbl_company_invoice_details as detail on header.id = detail.header_id 
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id 
			WHERE header.warehouse in(".implode(",",explode(",",$role->warehouse_id)).") AND header.customer_type = 1 

			UNION

			SELECT detail.id as id , material.material_code as mcode, material.material_name as mname, header.created_at , header.distributor_id as for_customer, detail.base_qty as qty,detail.total as total ,material.id as item_id  
			FROM `tbl_invoice_verification_header` as header 
			LEFT JOIN tbl_invoice_verification_details as detail on header.id = detail.header_id 
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id 
			Where header.order_type = 1 AND header.warehouse_id in(".implode(",",explode(",",$role->warehouse_id)).") )  as details_data 
			WHERE details_data.item_id in (".$material_id.") ".$where." GROUP BY details_data.item_id,  date_format(details_data.created_at, '%M')");
		}
		else
		{
			$get_data1 = DB::select("SELECT details_data.mcode,details_data.mname,details_data.for_customer,
			SUM(details_data.qty) as qty ,SUM(details_data.total) as total ,details_data.item_id,details_data.created_at,
			date_format(details_data.created_at, '%M') as months
			FROM (SELECT detail.id as id , material.material_code as mcode, material.material_name as mname , header.created_at ,
			header.customer as for_customer, detail.base_qty as qty,detail.total as total, material.id as item_id
			FROM `tbl_company_invoice_header` as header 
			LEFT JOIN tbl_company_invoice_details as detail on header.id = detail.header_id 
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id 
			WHERE header.customer_type = 1 

			UNION

			SELECT detail.id as id , material.material_code as mcode, material.material_name as mname, header.created_at , header.distributor_id as for_customer, detail.base_qty as qty,detail.total as total ,material.id as item_id  
			FROM `tbl_invoice_verification_header` as header 
			LEFT JOIN tbl_invoice_verification_details as detail on header.id = detail.header_id 
			LEFT JOIN tbl_material_master as material on detail.material_id = material.id 
			
			Where header.order_type = 1  )  as details_data 
			WHERE details_data.item_id in (".$material_id.") ".$where." GROUP BY details_data.item_id,  date_format(details_data.created_at, '%M')");
		}

			$monthKey=['January','February','March','April','May','June','July','August','September','October','November','December'];
					
			
			$final=array();		
			$chart = array();
			$final_chart = array();;

			if(count($get_data1)>0)
			{


			foreach($get_data1 as $key=>  $route)  
			{  

			$final['brand'][$route->item_id] =  $route->mcode.' - '.$route->mname;
			if(isset($final['total'][$route->item_id][$route->months])){
			$final['total'][$route->item_id][$route->months] +=  $route->total;
			}else{
				$final['total'][$route->item_id][$route->months] =  $route->total;
			}

			}


			foreach($final['brand'] as $key1 => $mate)
			{
				
					// $y = array_values($final['total'][$key2]);
					// $label = array_keys($total);
			
					foreach($monthKey as $key => $route) 
					{  
					
						$alter_date_sale   = isset($final['total'][$key1][$route]) ? $final['total'][$key1][$route] : 0;
						$final_chart[$mate][$key]['label']=$route;
						$final_chart[$mate][$key]['y']=$alter_date_sale;
						$final_chart[$mate][$key]['legendText']=$mate;

						
					}	    

			}

		}
		
		return view('Report.company_material_performance_list',compact('brand','brandId','material','materialId','final_chart','brandAll','materialAll','get_data')); 

		}
	
		public function company_material_performance_export(Request $request){
		 
			// dd($request);
	   return Excel::download(new MaterialPerformanceReportExport($request->year1,$request->month1,$request->brand1,$request->material1), 'material_performance_report.xlsx');
       
   }



 



	}


 
