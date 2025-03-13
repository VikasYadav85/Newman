<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\BrandTypeModel;
use App\Models\SalesAreaModel;
use App\Models\SalesmanModel;
use App\Models\MaterialMasterModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RouteSalesSummeryReportExport;
use PDF;
use Session;

class RouteSalesSummeryReportController extends Controller
{
  public function list() 
	{		
	  
		$get_route= SalesAreaModel::orderByDesc('id')->where('status', '=', 'active')->get();
		  
		return view('Report.route_sales_summery_report' ,compact('get_route') );  
	}

	public function get_route_data($sales_areas)
	 {
	
			$route_data=RouteModel::all()->sortByDesc('id')->whereIn('sales_area_id',$sales_areas)->where('status', '=', 'active');
			if(!$route_data->isEmpty()){
				
			?>
			  <option value="">Select All</option>
			  <?php
			foreach($route_data as $route_data_name)
			 {
				?>
				<option value="<?php echo $route_data_name->id ?>" ><?php echo $route_data_name->route_code." - ".$route_data_name->route_name; ?></option>	
				<?php		
			 }  
		}
 
	 }
 
  public function get_route_sales_summery_report($fromdate,$todate,$route,$sales_area)
	{
		 
         $from_date=$fromdate;
         $to_date=$todate;
		 if($route=='0'){
		 $get_routes=RouteModel::all()->sortByDesc('id')->whereIn('sales_area_id',$sales_area)->where('status', '=', 'active'); 
		 }else{
			$get_routes=RouteModel::all()->sortByDesc('id')->whereIn('id',$route)->where('status', '=', 'active'); 

		 }
		 $final_data = array();
		 $route_name = array();
		  foreach($get_routes as $key => $routes){
			$final_data['route_ids'][$key] = $routes->id;   
			$route_name['route_name1'][$key] = $routes->route_name;          
			}
		  $get_routesId=implode(",",$final_data['route_ids']);
		  $route_id_name=implode(",",$route_name['route_name1']);
		  
			
		    
			if($route=='0'){
			    	$route_sales_id=explode(",",$get_routesId);
				   foreach($route_sales_id as $route_id){
                         $salesman_data=SalesmanModel::select('tbl_salesman.salesman_name')
						->where('tbl_salesman.salesman_type_id', '25') 
						->where('tbl_salesman.status', '=', 'active')
						->whereRaw("find_in_set($route_id,tbl_salesman.delivery_route)")
						->get();
				   }
				 
				}else{
					

				   $salesman_data=SalesmanModel::select('tbl_salesman.salesman_name')
					->where('tbl_salesman.salesman_type_id', '25') 
					->where('tbl_salesman.status', '=', 'active')
					->whereRaw("find_in_set($route,tbl_salesman.delivery_route)")
					->WhereIn('tbl_salesman.route_id',explode(",",$route))
					->get();
					
			 
				}
    
			    
				$sales_id_name=isset($salesman_data[0]) ? $salesman_data[0]->salesman_name :'';
				
				 
				$brand=BrandTypeModel::where('status', '=', 'active')->get();
				
				foreach($brand as $key=> $brand_name){
					$brand_id[$key]=$brand_name->id;
				}
        
		 $total_invoice_data = DB::table('tbl_route_invoice_header')
				 ->leftjoin('tbl_route_invoice_details as details', function ($join) {
					$join->on('details.header_id', '=', 'tbl_route_invoice_header.id');
				  })
				 ->leftjoin('tbl_material_master as master', function ($join) {
					$join->on('master.id', '=', 'details.material_code');
				  })
				 ->leftjoin('tbl_brand_type as brand', function ($join) {
				 	$join->on('brand.id', '=', 'master.brand');
				  })
			     ->select('brand.id as brand_id',DB::raw('SUM(details.total) AS total_value'))
			     ->WhereIn('master.brand',$brand_id)
				 ->Where('tbl_route_invoice_header.is_counter','=','0')
				 ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_header.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
			                
		         

				if($route=='0'){
					
                    $total_invoice_data->WhereIn('tbl_route_invoice_header.route_id',explode(",",$get_routesId));
                  }else{
					
                    $total_invoice_data->WhereIn('tbl_route_invoice_header.route_id',explode(",",$route));
                  }
                  $total_invoice=$total_invoice_data->groupBy('brand.id')
                  ->get();

				 
		 $total_return_data = DB::table('tbl_return_sales_header')
				->leftjoin('tbl_return_sales_details as details', function ($join) {
					$join->on('details.header_id', '=', 'tbl_return_sales_header.id');
				  })
				->leftjoin('tbl_material_master as master', function ($join) {
					$join->on('master.id', '=', 'details.material_id');
				  })
				->leftjoin('tbl_brand_type as brand', function ($join) {
					$join->on('brand.id', '=', 'master.brand');
				  })
			    ->select('brand.id as brand_id','brand.brand_name',DB::raw('SUM(details.gross_total) AS total_value'))
				->WhereIn('master.brand',$brand_id)
                ->whereBetween(DB::raw("(STR_TO_DATE(tbl_return_sales_header.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
			   

				if($route=='0'){
                    $total_return_data->WhereIn('tbl_return_sales_header.route_id',explode(",",$get_routesId));
                  }else{
                    $total_return_data->WhereIn('tbl_return_sales_header.route_id',explode(",",$route));
                  }
                  $total_return=$total_return_data->groupBy('brand.id')
                  ->get();

     
		 $expense_data = DB::table('tbl_route_expenses')
			   ->select('tbl_route_expenses.expense_no','tbl_route_expenses.comment',DB::raw('SUM(tbl_route_expenses.expense_amount) AS expense_amount_value'),'expense.expense_name')
			   ->leftjoin('tbl_expense_type as expense', function ($join) {
				 $join->on('expense.id', '=', 'tbl_route_expenses.expense_type');
		   	    })
		       ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_expenses.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
		
			  
			if($route=='0'){
				$expense_data->WhereIn('tbl_route_expenses.route_id',explode(",",$get_routesId));
			  }else{
				$expense_data->WhereIn('tbl_route_expenses.route_id',explode(",",$route));
			  }
			  $expense=$expense_data->groupBy('tbl_route_expenses.expense_type')
			  ->get();


		 $dept_collection_data = DB::table('tbl_route_collection_header')
			    ->select(DB::raw('SUM(details.total_outstanding) AS total_outstanding_value'))
			    ->leftjoin('tbl_route_collection_details as details', function ($join) {
				  $join->on('details.header_id', '=', 'tbl_route_collection_header.id');
		   	     })
		       // ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_header.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]); 
				->whereDate('tbl_route_collection_header.created_at', '<', $fromdate);
				if($route=='0'){
					$dept_collection_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$get_routesId));
				  }else{
					$dept_collection_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
				  }
				  $dept_collection1=$dept_collection_data->get();
				  $dept_collection= isset($dept_collection1[0]) ? $dept_collection1[0]->total_outstanding_value:'0';
				
			$bank_deposit=0;
			$bank_data = DB::table('tbl_route_collection_header')
			    ->select(DB::raw('SUM(details.paid_amt) AS total_outstanding_value'))
			    ->leftjoin('tbl_route_collection_details as details', function ($join) {
				  $join->on('details.header_id', '=', 'tbl_route_collection_header.id');
		   	     })
				 ->where('tbl_route_collection_header.collection_type','3')
		        ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_header.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);

				if($route=='0'){
					$bank_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$get_routesId));
				  }else{
					$bank_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
				  }
				  $bank_data_collection=$bank_data->get();

			
				  $bank_deposit= isset($bank_data_collection[0]) ? $bank_data_collection[0]->total_outstanding_value:'0';  
				
			$cash_data = DB::table('tbl_route_collection_header')
			    ->select(DB::raw('SUM(details.paid_amt) AS total_outstanding_value'))
			    ->leftjoin('tbl_route_collection_details as details', function ($join) {
				  $join->on('details.header_id', '=', 'tbl_route_collection_header.id');
		   	     })
				 ->where('tbl_route_collection_header.collection_type','1')
		        ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_header.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);

				if($route=='0'){
					$cash_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$get_routesId));
				  }else{
					$cash_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
				  }
				  $cash_data_collection=$cash_data->get();

				  $cash_deposit= isset($cash_data_collection[0]) ? $cash_data_collection[0]->total_outstanding_value:'0';
				
     
		 $recieve_check_data = DB::table('tbl_route_collection_header')
				->select(DB::raw('SUM(details.paid_amt) AS total_outstanding_value'))
				->leftjoin('tbl_route_collection_details as details', function ($join) {
				   $join->on('details.header_id', '=', 'tbl_route_collection_header.id');
				 })
				->where('tbl_route_collection_header.collection_type','=','2')
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_header.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
               
				if($route=='0'){
					$recieve_check_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$get_routesId));
				  }else{
					$recieve_check_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
				  }
				  $recieve_check1=$recieve_check_data->get();

				  $recieve_check= isset($recieve_check1[0]) ? $recieve_check1[0]->total_outstanding_value:'0';

				  $credit_sales_collection_data = DB::table('tbl_route_collection_header')
				  ->select(DB::raw('SUM(details.outstanding_amt) AS outstanding_amt'))
				  ->leftjoin('tbl_route_collection_details as details', function ($join) {
					$join->on('details.header_id', '=', 'tbl_route_collection_header.id');
					  })
				  ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_header.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]); 
				 
				  if($route=='0'){
					  $credit_sales_collection_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$get_routesId));
					}else{
					  $credit_sales_collection_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
					}
					$credit_sales_coll_data1=$credit_sales_collection_data->get();
					$credit_sales_coll_data= isset($credit_sales_coll_data1[0]) ? $credit_sales_coll_data1[0]->outstanding_amt:'0';

				  
		 $pdf=PDF::loadView('export.pdf.route_sales_summery_pdf',compact('from_date','to_date','brand','total_invoice','total_return','expense','dept_collection','cash_deposit','bank_deposit','recieve_check','sales_id_name','route_id_name','credit_sales_coll_data'));
		      
		 return $pdf->download('route_sales_summery_pdf.pdf');
	    
	}
	 
	public function get_route_transaction_report_list($fromdate,$todate,$route,$sales_area)
	 {
				
		$from_date=$fromdate;
		$to_date=$todate;
		if($route=='0'){
		$get_routes=RouteModel::all()->sortByDesc('id')->whereIn('sales_area_id',$sales_area)->where('status', '=', 'active'); 
		}else{
		   $get_routes=RouteModel::all()->sortByDesc('id')->whereIn('id',$route)->where('status', '=', 'active'); 

		}
		$final_data = array();
		$route_name = array();
		 foreach($get_routes as $key => $routes){
		   $final_data['route_ids'][$key] = $routes->id;   
		   $route_name['route_name1'][$key] = $routes->route_name;          
		   }
		 $get_routesId=implode(",",$final_data['route_ids']);
		 $route_id_name=implode(",",$route_name['route_name1']);
		 
		   
		   
		   if($route=='0'){
				   $route_sales_id=explode(",",$get_routesId);
				  foreach($route_sales_id as $route_id){
						$salesman_data=SalesmanModel::select('tbl_salesman.salesman_name')
					   ->where('tbl_salesman.salesman_type_id', '25') 
					   ->where('tbl_salesman.status', '=', 'active')
					   ->whereRaw("find_in_set($route_id,tbl_salesman.delivery_route)")
					   ->get();
				  }
				
			   }else{
				   

				  $salesman_data=SalesmanModel::select('tbl_salesman.salesman_name')
				   ->where('tbl_salesman.salesman_type_id', '25') 
				   ->where('tbl_salesman.status', '=', 'active')
				   ->whereRaw("find_in_set($route,tbl_salesman.delivery_route)")
				   ->WhereIn('tbl_salesman.route_id',explode(",",$route))
				   ->get();
				   
			
			   }
   
			   
			   $sales_id_name=isset($salesman_data[0]) ? $salesman_data[0]->salesman_name :'';
			   
				
			   $brand=BrandTypeModel::where('status', '=', 'active')->get();
			   
			   foreach($brand as $key=> $brand_name){
				   $brand_id[$key]=$brand_name->id;
			   }
	   
		     $total_invoice_data = DB::table('tbl_route_invoice_header')
				->leftjoin('tbl_route_invoice_details as details', function ($join) {
				   $join->on('details.header_id', '=', 'tbl_route_invoice_header.id');
				 })
				->leftjoin('tbl_material_master as master', function ($join) {
				   $join->on('master.id', '=', 'details.material_code');
				 })
				->leftjoin('tbl_brand_type as brand', function ($join) {
					$join->on('brand.id', '=', 'master.brand');
				 })
				->select('brand.id as brand_id',DB::raw('SUM(details.total) AS total_value'))
				->WhereIn('master.brand',$brand_id)
				->Where('tbl_route_invoice_header.is_counter','=','0')
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_invoice_header.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
					 
			   if($route=='0'){
				   
				   $total_invoice_data->WhereIn('tbl_route_invoice_header.route_id',explode(",",$get_routesId));
				 }else{
				   
				   $total_invoice_data->WhereIn('tbl_route_invoice_header.route_id',explode(",",$route));
				 }
				 $total_invoice=$total_invoice_data->groupBy('brand.id')
				 ->get();
                 
				 
		      $total_return_data = DB::table('tbl_return_sales_header')
				->leftjoin('tbl_return_sales_details as details', function ($join) {
					$join->on('details.header_id', '=', 'tbl_return_sales_header.id');
				  })
				->leftjoin('tbl_material_master as master', function ($join) {
					$join->on('master.id', '=', 'details.material_id');
				  })
				->leftjoin('tbl_brand_type as brand', function ($join) {
					$join->on('brand.id', '=', 'master.brand');
				  })
			    ->select('brand.id as brand_id','brand.brand_name',DB::raw('SUM(details.gross_total) AS total_value'))
				->WhereIn('master.brand',$brand_id)
                ->whereBetween(DB::raw("(STR_TO_DATE(tbl_return_sales_header.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
			    
				if($route=='0'){
                    $total_return_data->WhereIn('tbl_return_sales_header.route_id',explode(",",$get_routesId));
                  }else{
                    $total_return_data->WhereIn('tbl_return_sales_header.route_id',explode(",",$route));
                  }
                  $total_return=$total_return_data->groupBy('brand.id')
                  ->get();

     
		 $expense_data = DB::table('tbl_route_expenses')
			   ->select('tbl_route_expenses.expense_no','tbl_route_expenses.comment',DB::raw('SUM(tbl_route_expenses.expense_amount) AS expense_amount_value'),'expense.expense_name')
			   ->leftjoin('tbl_expense_type as expense', function ($join) {
				 $join->on('expense.id', '=', 'tbl_route_expenses.expense_type');
		   	    })
		       ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_expenses.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
		 
			if($route=='0'){
				$expense_data->WhereIn('tbl_route_expenses.route_id',explode(",",$get_routesId));
			  }else{
				$expense_data->WhereIn('tbl_route_expenses.route_id',explode(",",$route));
			  }
			  $expense=$expense_data->groupBy('tbl_route_expenses.expense_type')
			  ->get();
 
		 $dept_collection_data = DB::table('tbl_route_collection_header')
			    ->select(DB::raw('SUM(details.total_outstanding) AS total_outstanding_value'))
			    ->leftjoin('tbl_route_collection_details as details', function ($join) {
				  $join->on('details.header_id', '=', 'tbl_route_collection_header.id');
		   	     })
		       // ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_header.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]); 
				->whereDate('tbl_route_collection_header.created_at', '<', $fromdate);
				if($route=='0'){
					$dept_collection_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$get_routesId));
				  }else{
					$dept_collection_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
				  }
				  $dept_collection1=$dept_collection_data->get();
				  $dept_collection= isset($dept_collection1[0]) ? $dept_collection1[0]->total_outstanding_value:'0';
				
			$bank_deposit=0;
			$bank_data = DB::table('tbl_route_collection_header')
			    ->select(DB::raw('SUM(details.paid_amt) AS total_outstanding_value'))
			    ->leftjoin('tbl_route_collection_details as details', function ($join) {
				  $join->on('details.header_id', '=', 'tbl_route_collection_header.id');
		   	     })
				 ->where('tbl_route_collection_header.collection_type','3')
		        ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_header.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);

				if($route=='0'){
					$bank_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$get_routesId));
				  }else{
					$bank_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
				  }
				  $bank_data_collection=$bank_data->get();

			
				  $bank_deposit= isset($bank_data_collection[0]) ? $bank_data_collection[0]->total_outstanding_value:'0';  
				
			$cash_data = DB::table('tbl_route_collection_header')
			    ->select(DB::raw('SUM(details.paid_amt) AS total_outstanding_value'))
			    ->leftjoin('tbl_route_collection_details as details', function ($join) {
				  $join->on('details.header_id', '=', 'tbl_route_collection_header.id');
		   	     })
				 ->where('tbl_route_collection_header.collection_type','1')
		        ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_header.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);

				if($route=='0'){
					$cash_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$get_routesId));
				  }else{
					$cash_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
				  }
				  $cash_data_collection=$cash_data->get();

				  $cash_deposit= isset($cash_data_collection[0]) ? $cash_data_collection[0]->total_outstanding_value:'0';
				
     
		 $recieve_check_data = DB::table('tbl_route_collection_header')
				->select(DB::raw('SUM(details.paid_amt) AS total_outstanding_value'))
				->leftjoin('tbl_route_collection_details as details', function ($join) {
				   $join->on('details.header_id', '=', 'tbl_route_collection_header.id');
				 })
				->where('tbl_route_collection_header.collection_type','=','2')
				->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_header.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]);
               
				if($route=='0'){
					$recieve_check_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$get_routesId));
				  }else{
					$recieve_check_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
				  }
				  $recieve_check1=$recieve_check_data->get();

				  $recieve_check= isset($recieve_check1[0]) ? $recieve_check1[0]->total_outstanding_value:'0';

				  $credit_sales_collection_data = DB::table('tbl_route_collection_header')
				  ->select(DB::raw('SUM(details.outstanding_amt) AS outstanding_amt'))
				  ->leftjoin('tbl_route_collection_details as details', function ($join) {
					$join->on('details.header_id', '=', 'tbl_route_collection_header.id');
					  })
				  ->whereBetween(DB::raw("(STR_TO_DATE(tbl_route_collection_header.created_at,'%Y-%m-%d'))"),[$fromdate,$todate]); 
				 
				  if($route=='0'){
					  $credit_sales_collection_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$get_routesId));
					}else{
					  $credit_sales_collection_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
					}
					$credit_sales_coll_data1=$credit_sales_collection_data->get();
					$credit_sales_coll_data= isset($credit_sales_coll_data1[0]) ? $credit_sales_coll_data1[0]->outstanding_amt:'0';

			 $html="";
			 
			 $html .= " <div class='row'> 
                <div class='col-md-12'>
                    <center> <h2 style='margin-top: -15px; color:black;'> <b>Route Sales Summary Report </b></h2> </center>
                </div>
                <div class='col-md-12'>
                    <div class='row'>
                        <div class='col-md-6 text-center'>
                            <p>
                                <b style='font-size: 15px;'> Delivery Salesman : </b>
                                <span style='font-size: 13px;'>{$sales_id_name}</span>
                            </p> 
                            <p >
                                <b style='font-size: 15px;'> Route : </b>
                                <span style='font-size: 13px;'>{$route_id_name}</span>
                            </p>    
                        </div>
                        <div class='col-md-6 text-center'>
                            <p>
                                <b style='font-size: 15px;'> From Date : </b>
                                <span style='font-size: 13px;'>".date('d-m-Y', strtotime($from_date))."</span>
                            </p> 
                            <p>
                                <b style='font-size: 15px;'> To Date: </b>
                                <span style='font-size: 13px;'>".date('d-m-Y', strtotime($to_date))."</span>
                            </p>  
                        </div>  
                    </div>
                </div>       
            </div>";    

			$html .= "<table class='table table-bordered mb-2'>
            <thead style='color:#000; background-color:#ffffff;'>
                <tr style='background-color:#f2f2f2;'>
                    <th style='text-align: center; font-size: 15px;'>Brand Name</th>";

					foreach ($brand as $brand_names) {
						$html .= "<th style='text-align: left; font-size: 15px;'>{$brand_names->brand_name}</th>";
					}

					$html .= "<th style='text-align: center; font-size: 15px;'>Total Invoice</th>     
							  </tr>
						    </thead>
							<tbody>
							 <tr>
							  <th style='text-align: left; font-size: 15px;'>Invoice Value</th>";

								$total = 0;
								$final_value = [];
								$brand_ids = [];

								foreach ($total_invoice as $total_invoice_name) {
									$final_value[$total_invoice_name->brand_id] = $total_invoice_name->total_value;
									$total += $total_invoice_name->total_value;
								}

								foreach ($brand as $brand_names) {
									$brand_invoice = isset($final_value[$brand_names->id]) ? $final_value[$brand_names->id] : '0.00';
									$html .= "<td style='text-align: right; font-size: 13px;'>" . number_format($brand_invoice, 2) . "</td>";
								}

					$html .= "<th style='text-align: right; font-size: 13px;'>" . number_format($total, 2) . "</th>
							  </tr>
							    <tr>
								  <th style='text-align: left; font-size: 15px;'>Return Value</th>";

									$total_return_value = 0;
									$final_data = [];

									foreach ($total_return as $total_return_name) {
										$final_data[$total_return_name->brand_id] = $total_return_name->total_value;
										$total_return_value += $total_return_name->total_value;
									}

									foreach ($brand as $brand_names) {
										$brand_return = isset($final_data[$brand_names->id]) ? $final_data[$brand_names->id] : '0.00';
										$html .= "<td style='text-align: right; font-size: 13px;'>" . number_format($brand_return, 2) . "</td>";
									}

								   $html .= "<th style='text-align: right; font-size: 13px;'>" . number_format($total_return_value, 2) . "</th>
							    </tr>
								<tr>
								<th style='text-align: left; font-size: 15px;;'>Sales For Period</th>";

								$total_value = 0;
								$total_values = [];
								$total_value1 = 0;
								$total_values1 = [];

								foreach ($total_invoice as $total_invoice_name) {
									$total_values[$total_invoice_name->brand_id] = $total_invoice_name->total_value;
									$total_value += $total_invoice_name->total_value;
								}
			
								foreach ($total_return as $total_return_name) {
									$total_values1[$total_return_name->brand_id] = $total_return_name->total_value;
									$total_value1 += $total_return_name->total_value;
								}
			
								foreach ($brand as $brand_names) {
									$brand_return_data = isset($total_values1[$brand_names->id]) ? $total_values1[$brand_names->id] : '0.00';
									$brand_invoice_data = isset($total_values[$brand_names->id]) ? $total_values[$brand_names->id] : '0.00';
									$sales_period = $brand_invoice_data - $brand_return_data;
									$total_sales_period = $total_value - $total_value1;
			
									$html .= "<th style='text-align: right; font-size: 13px;'>" . number_format(abs($sales_period), 2) . "</th>";
								}
			
								$html .= "<th style='text-align: right; font-size: 13px;'>" . number_format(abs($total_sales_period), 2) . "</th>  

							  </tr>
							  </tbody>
							</table>
						</div>";

						$html .= "<table class='table table-bordered mb-2'>
						<thead style='color:#000; background-color:#ffffff;'>
						  <tr style='background-color:#f2f2f2;'>
								<th style='text-align: center; font-size: 15px; width:5%;'>S.N</th>
								<th style='text-align: center; font-size: 15px; width:25%;'>Field Expenses</th>
								<th style='text-align: center; font-size: 15px; width:50%;'>Expense Description</th>
								<th style='text-align: center; font-size: 15px; width:20%;'>Total Expense</th>
							</tr>
						</thead>
						<tbody id='dynmic_row'>";
			
						foreach ($expense as $key => $expense_name) {
							$html .= "<tr>
										<td style='text-align: right; font-size: 13px; width:5%;'>" . ($key + 1) . ".</td>
										<td style='text-align: left; font-size: 13px; width:25%;'>" . htmlspecialchars($expense_name->expense_name) . "</td>
										<td style='text-align: left; font-size: 13px; width:50%;'>" . htmlspecialchars($expense_name->comment) . "</td>
										<td style='text-align: right; font-size: 13px; width:20%;'>" . number_format($expense_name->expense_amount_value, 2) . "</td>
									</tr>";
						}
								
					$html .= "<tr>
								<td style='height:18px;'></td>
								<td style='height:18px;'></td>
								<td style='height:18px;'></td>
								<td style='height:18px;'></td>
							</tr>
							</tbody>
						</table>";

					$total_expense = 0;
					foreach ($expense as $expense_namess) {
						$total_expense += $expense_namess->expense_amount_value;
					}
					$net_sale=0;
					$net_sale=($total_sales_period)+($total_expense);
					$total_collection=0;
					$total_collection=(abs($net_sale))+($dept_collection);
					$to_tal=($bank_deposit)+($cash_deposit)+($recieve_check);
					$excess =($total_collection)-($to_tal);

					$html .= "<table class='table table-bordered'>
								<thead style='color:#000; background-color:#ffffff;'>
								 <tr style='background-color:#ffffff;'>
									<th style='text-align: left; font-size: 15px;'>Total Expenses</th>
									<th style='text-align: left; font-size: 13px;'></th>
									<th style='text-align: right; font-size: 13px;'>" . number_format($total_expense, 2) . "</th>
								 </tr>
								 <tr style='background-color:#ffffff;'>
									<th style='text-align: left; font-size: 15px;'>Net Sales</th>
									<th style='text-align: left; font-size: 13px;'></th>
									<th style='text-align: right; font-size: 13px;'>" . number_format($net_sale, 2) . "</th>
							    </tr>
								<tr style='background-color:#ffffff;'>
									<th style='text-align: left; font-size: 15px;'>Debt Collection</th>
									<th style='text-align: left; font-size: 13px;'></th>
									<th style='text-align: right; font-size: 13px;'>" . number_format($dept_collection, 2) . "</th>
							    </tr>
								<tr style='background-color:#ffffff;'>
									<th style='text-align: left; font-size: 15px;'>Total Collection</th>
									<th style='text-align: left; font-size: 13px;'></th>
									<th style='text-align: right; font-size: 13px;'>" . number_format($total_collection, 2) . "</th>
							    </tr>
								<tr style='background-color:#f2f2f2;'>
									<th style='text-align: left; font-size: 15px;'>Less Actual Collection</th>
									<th style='text-align: left; font-size: 13px;'></th>
									<th style='text-align: right; font-size: 13px;'></th>
							    </tr>
								<tr style='background-color:#ffffff;'>
									<th style='text-align: left; font-size: 15px;'>Bank Deposit</th>
									<th style='text-align: left; font-size: 13px;'></th>
									<th style='text-align: right; font-size: 13px;'>" . number_format($bank_deposit, 2) . "</th>
							    </tr>
								<tr style='background-color:#ffffff;'>
									<th style='text-align: left; font-size: 15px;'>Credit Sales (New Sales)</th>
									<th style='text-align: left; font-size: 13px;'></th>
									<th style='text-align: right; font-size: 13px;'>" . number_format($credit_sales_coll_data, 2) . "</th>
							    </tr>
								<tr style='background-color:#ffffff;'>
									<th style='text-align: left; font-size: 15px;'>Cash Deposit</th>
									<th style='text-align: left; font-size: 13px;'></th>
									<th style='text-align: right; font-size: 13px;'>" . number_format($cash_deposit, 2) . "</th>
							    </tr>
								<tr style='background-color:#ffffff;'>
									<th style='text-align: left; font-size: 15px;'>Received Cheque</th>
									<th style='text-align: left; font-size: 13px;'></th>
									<th style='text-align: right; font-size: 13px;'>" . number_format($recieve_check, 2) . "</th>
							    </tr>
								<tr style='background-color:#ffffff;'>
									<th style='text-align: left; font-size: 15px;'>Total</th>
									<th style='text-align: left; font-size: 13px;'></th>
									<th style='text-align: right; font-size: 13px;'>" . number_format($to_tal, 2) . "</th>
							    </tr>
								<tr style='background-color:#f2f2f2;'>
									<th style='text-align: left; font-size: 15px;'>Excess (-) OR Shortage (+)</th>
									<th style='text-align: left; font-size: 13px;'></th>
									<th style='text-align: right; font-size: 13px;'>" . number_format(abs($excess), 2) . "</th>
							    </tr>
								</thead>    
							</table>";

			  $table = $html;
		  return response($table);
	}

}

