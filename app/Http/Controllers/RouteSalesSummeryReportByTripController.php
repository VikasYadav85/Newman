<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegionTypeModel;
use App\Models\SubRegionTypeModel;
use App\Models\WarehouseModel;
use App\Models\RouteModel;
use App\Models\TripCodeModel;
use App\Models\BrandTypeModel;
use App\Models\SalesAreaModel;
use App\Models\SalesmanModel;
use App\Models\MaterialMasterModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RouteSalesSummeryReportExport;
use PDF;
use Session;

class RouteSalesSummeryReportByTripController extends Controller
{
   public function list() 
	{		
	  
		$get_route= SalesAreaModel::orderByDesc('id')->where('status', '=', 'active')->get();
		$route_data=RouteModel::all()->sortByDesc('id')->where('status', '=', 'active');
		if(count($route_data)>0){
			foreach($route_data as $route_datareg){
				
				$all_route_datareg[] = $route_datareg->id;
			}
			$route_dataregId=implode(",",$all_route_datareg);
		}else{

			$route_dataregId = 0;
		}
		return view('Report.route_sales_summery_report_by_trip' ,compact('get_route','route_data','route_dataregId') );  
	}

   public function get_route_data_by_trip($sales_areas)
	 {
		  $trip_data=TripCodeModel::whereIn('id',explode(",",$sales_areas))->first();
	        
		  return response()->json($trip_data);
	 }


	public function get_trip_data($id)
	 {
       
			$trip_data=TripCodeModel::all()->sortByDesc('id')->whereIn('route_id',explode(",",$id));
			if(!$trip_data->isEmpty())
			 {
				  
				?>
				<option value=""> </option>
				
				<?php
				foreach($trip_data as $trip_data_name)
				 {
					?>
					<option value="<?php echo $trip_data_name->id ?>" ><?php echo $trip_data_name->trip_code ?></option>	
					<?php		
				 }  
		     }else{
				?>
				<option value="" > </option>
				<?php
			 }

	 }
 
  public function get_route_sales_summery_report_by_trip($route,$trip_id)
	{
         
            $route_data=RouteModel::leftjoin('tbl_trip_code','tbl_route.id','=','tbl_trip_code.route_id')->where('status', '=', 'active');

			if($route){
				$route_data->whereIn('tbl_route.id',explode(",",$route));

			}
			if($trip_id)
			{
				$route_data->where('tbl_trip_code.id',$trip_id);
			}

            $get_routes=$route_data->get();
			 
			$final_data = array();
			$route_name = array();
			$trip_code = array();
			$start_time = array();
			$end_time = array();
			foreach($get_routes as $key => $routes)
			 {
					$final_data['route_ids'][$key] = $routes->id;   
					$route_name['route_name1'][$key] = $routes->route_name; 
					$trip_code['trip_code1'][$key] = $routes->trip_code;          
					$start_time['start_time1'][$key] = $routes->start_time;          
					$end_time['end_time1'][$key] = $routes->end_time;           
			 }
			$get_routesId=implode(",",$final_data['route_ids']);
			$route_id_name=implode(",",$route_name['route_name1']);
			$trip_code_name=implode(",",$trip_code['trip_code1']);
			$start_time_name=implode(",",$start_time['start_time1']);
			$end_time_name=implode(",",$end_time['end_time1']);

			$sales_data = SalesmanModel::select('tbl_salesman.salesman_name')
			->leftJoin('tbl_trip_code', 'tbl_salesman.id', '=', 'tbl_trip_code.salesman_id')
			->where('tbl_salesman.status', '=', 'active');
		
		if ($route) {
			$sales_data->whereIn('tbl_salesman.route_id', explode(",", $route));
		}
		// if ($route) {
		// 	$sales_data->whereRaw("find_in_set('{$route}', tbl_salesman.delivery_route)");
		// }
		if ($trip_id) {
			$sales_data->where('tbl_trip_code.id', $trip_id);
		}
		
		$salesman_data = $sales_data->get();
		$sales_id_name = $salesman_data->isEmpty() ? '' : $salesman_data->first()->salesman_name;
		
				  
				$brand=BrandTypeModel::where('status', '=', 'active')->get();
				
				foreach($brand as $key=> $brand_name)
				 {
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
			     ->select('brand.id as brand_id',DB::raw('SUM(details.gross_total) AS total_value'))
			     ->WhereIn('master.brand',$brand_id);
			       
				if($route)
				 {
					
                    $total_invoice_data->WhereIn('tbl_route_invoice_header.route_id',explode(",",$route));
                 }
				 
				 if($trip_id)
				 {
					
                    $total_invoice_data->Where('tbl_route_invoice_header.trip_id',$trip_id);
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
				->WhereIn('master.brand',$brand_id);
			    
				if($route)
				 {
                    $total_return_data->WhereIn('tbl_return_sales_header.route_id',explode(",",$route));
                 }
				 
				 if($trip_id)
				 {
					
                    $total_return_data->Where('tbl_return_sales_header.trip_id',$trip_id);
                 }
                    $total_return=$total_return_data->groupBy('brand.id')
                    ->get();

     
		 $expense_data = DB::table('tbl_route_expenses')
			   ->select('tbl_route_expenses.expense_no','tbl_route_expenses.comment',DB::raw('SUM(tbl_route_expenses.expense_amount) AS expense_amount_value'),'expense.expense_name')
			   ->leftjoin('tbl_expense_type as expense', function ($join) {
				 $join->on('expense.id', '=', 'tbl_route_expenses.expense_type');
		   	    });
		 
			if($route)
			 {
				$expense_data->WhereIn('tbl_route_expenses.route_id',explode(",",$route));
			 }
			 
			 if($trip_id)
			 {
				
				$expense_data->Where('tbl_route_expenses.trip_id',$trip_id);
			 }
			    $expense=$expense_data->groupBy('tbl_route_expenses.expense_type')
			    ->get();


		 $dept_collection_data = DB::table('tbl_route_collection_header')
			    ->select(DB::raw('SUM(details.total_outstanding) AS total_outstanding_value'))
			    ->leftjoin('tbl_route_collection_details as details', function ($join) {
				  $join->on('details.header_id', '=', 'tbl_route_collection_header.id');
		   	     });
				if($route)
				 {
					$dept_collection_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
				 }
				 
				if($trip_id)
				 {
					 
					 $dept_collection_data->Where('tbl_route_collection_header.trip_id',$trip_id);
				 }

				  $dept_collection1=$dept_collection_data->get();

				  $dept_collection= isset($dept_collection1[0]) ? $dept_collection1[0]->total_outstanding_value:'0';
				
			$bank_deposit=0;
			$bank_data = DB::table('tbl_route_collection_header')
			    ->select(DB::raw('SUM(details.paid_amt) AS total_outstanding_value'))
			    ->leftjoin('tbl_route_collection_details as details', function ($join) {
				  $join->on('details.header_id', '=', 'tbl_route_collection_header.id');
		   	     })
				 ->where('tbl_route_collection_header.collection_type','3');

				if($route)
				 {
					$bank_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
				 }
				 
				 if($trip_id)
				 {
					 
					 $bank_data->Where('tbl_route_collection_header.trip_id',$trip_id);
				 }
				    $bank_data_collection=$bank_data->get();
 
				  $bank_deposit= isset($bank_data_collection[0]) ? $bank_data_collection[0]->total_outstanding_value:'0';  
				
			$cash_data = DB::table('tbl_route_collection_header')
			    ->select(DB::raw('SUM(details.paid_amt) AS total_outstanding_value'))
			    ->leftjoin('tbl_route_collection_details as details', function ($join) {
				  $join->on('details.header_id', '=', 'tbl_route_collection_header.id');
		   	     })
				 ->where('tbl_route_collection_header.collection_type','1');

				if($route)
				 {
					$cash_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
				 }
				 
				 if($trip_id)
				 {
					 
					 $cash_data->Where('tbl_route_collection_header.trip_id',$trip_id);
				 }

				    $cash_data_collection=$cash_data->get();

				     $cash_deposit= isset($cash_data_collection[0]) ? $cash_data_collection[0]->total_outstanding_value:'0';
				 
		    $recieve_check_data = DB::table('tbl_route_collection_header')
				->select(DB::raw('SUM(details.paid_amt) AS total_outstanding_value'))
				->leftjoin('tbl_route_collection_details as details', function ($join) {
				   $join->on('details.header_id', '=', 'tbl_route_collection_header.id');
				 })
				->where('tbl_route_collection_header.collection_type','=','2');
               
				if($route)
				 {
					$recieve_check_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
				 }
				 
				 if($trip_id)
				 {
					 
					 $recieve_check_data->Where('tbl_route_collection_header.trip_id',$trip_id);
				 }
				    $recieve_check1=$recieve_check_data->get();

				    $recieve_check= isset($recieve_check1[0]) ? $recieve_check1[0]->total_outstanding_value:'0';

				$credit_sales_collection_data = DB::table('tbl_route_collection_header')
				  ->select(DB::raw('SUM(details.outstanding_amt) AS outstanding_amt'))
				  ->leftjoin('tbl_route_collection_details as details', function ($join) {
					$join->on('details.header_id', '=', 'tbl_route_collection_header.id');
					  });
				 
				  if($route)
				   {
					  $credit_sales_collection_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
				   }
				 
				   if($trip_id)
				   {
					   
					   $credit_sales_collection_data->Where('tbl_route_collection_header.trip_id',$trip_id);
				   }
					  $credit_sales_coll_data1=$credit_sales_collection_data->get();
					  $credit_sales_coll_data= isset($credit_sales_coll_data1[0]) ? $credit_sales_coll_data1[0]->outstanding_amt:'0';
 
		 $pdf=PDF::loadView('export.pdf.route_sales_summery_pdf_by_trip',compact('brand','total_invoice','total_return','expense','dept_collection','cash_deposit','bank_deposit','recieve_check','sales_id_name','route_id_name','credit_sales_coll_data','trip_code_name','start_time_name','end_time_name'));
		         
		 return $pdf->download('trip_summery_report.pdf');
	    
	}

	public function get_trip_summery_all_data($route,$trip_id)
     {

				$total=0;
				$final_value=array();
				$final_data=array();
				$brand_ids=array();
				$total_return_value=0;
				$brand_id=array();
				$total_value=0;
				$total_values=array();
				$total_value1=0;
				$total_values1=array();

				$route_data=RouteModel::leftjoin('tbl_trip_code','tbl_route.id','=','tbl_trip_code.route_id')->where('status', '=', 'active');

				if($route){
					$route_data->whereIn('tbl_route.id',explode(",",$route));
	
				}
				if($trip_id)
				{
					$route_data->where('tbl_trip_code.id',$trip_id);
				}
	
				$get_routes=$route_data->get();
				 
				$final_data = array();
				$route_name = array();
				$trip_code = array();
				$start_time = array();
				$end_time = array();
				foreach($get_routes as $key => $routes)
				 {
						$final_data['route_ids'][$key] = $routes->id;   
						$route_name['route_name1'][$key] = $routes->route_name; 
						$trip_code['trip_code1'][$key] = $routes->trip_code;          
						$start_time['start_time1'][$key] = $routes->start_time;          
						$end_time['end_time1'][$key] = $routes->end_time;           
				 }
				$get_routesId=implode(",",$final_data['route_ids']);
				$route_id_name=implode(",",$route_name['route_name1']);
				$trip_code_name=implode(",",$trip_code['trip_code1']);
				$start_time_name=implode(",",$start_time['start_time1']);
				$end_time_name=implode(",",$end_time['end_time1']);
	
				$sales_data = SalesmanModel::select('tbl_salesman.salesman_name')
				->leftJoin('tbl_trip_code', 'tbl_salesman.id', '=', 'tbl_trip_code.salesman_id')
				->where('tbl_salesman.status', '=', 'active');
			
			if ($route) {
				$sales_data->whereIn('tbl_salesman.route_id', explode(",", $route));
			}
			// if ($route) {
			// 	$sales_data->whereRaw("find_in_set('{$route}', tbl_salesman.delivery_route)");
			// }
			if ($trip_id) {
				$sales_data->where('tbl_trip_code.id', $trip_id);
			}
			
			$salesman_data = $sales_data->get();
			$sales_id_name = $salesman_data->isEmpty() ? '' : $salesman_data->first()->salesman_name;
			
				 	 
		       $brand=BrandTypeModel::where('status', '=', 'active')->get();
				
				foreach($brand as $key=> $brand_name)
				 {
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
				->select('brand.id as brand_id',DB::raw('SUM(details.gross_total) AS total_value'))
				->WhereIn('master.brand',$brand_id);
				
				if($route)
				 {
					  $total_invoice_data->WhereIn('tbl_route_invoice_header.route_id',explode(",",$route));
				 }
				 
				if($trip_id)
				 {
				     $total_invoice_data->Where('tbl_route_invoice_header.trip_id',$trip_id);
				 }

				 $total_invoice=$total_invoice_data->groupBy('brand.id')->get();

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
					->WhereIn('master.brand',$brand_id);
				 
				 if($route)
				  {
					 $total_return_data->WhereIn('tbl_return_sales_header.route_id',explode(",",$route));
				  }
				 
				  if($trip_id)
				  {
					 
					 $total_return_data->Where('tbl_return_sales_header.trip_id',$trip_id);
				  }
					 $total_return=$total_return_data->groupBy('brand.id')
					 ->get();
                   

					 $expense_data = DB::table('tbl_route_expenses')
			   ->select('tbl_route_expenses.expense_no','tbl_route_expenses.comment',DB::raw('SUM(tbl_route_expenses.expense_amount) AS expense_amount_value'),'expense.expense_name')
			   ->leftjoin('tbl_expense_type as expense', function ($join) {
				 $join->on('expense.id', '=', 'tbl_route_expenses.expense_type');
		   	    });
		 
			if($route)
			 {
				$expense_data->WhereIn('tbl_route_expenses.route_id',explode(",",$route));
			 }
			 
			 if($trip_id)
			 {
				
				$expense_data->Where('tbl_route_expenses.trip_id',$trip_id);
			 }
			    $expense=$expense_data->groupBy('tbl_route_expenses.expense_type')
			    ->get();


		 $dept_collection_data = DB::table('tbl_route_collection_header')
			    ->select(DB::raw('SUM(details.total_outstanding) AS total_outstanding_value'))
			    ->leftjoin('tbl_route_collection_details as details', function ($join) {
				  $join->on('details.header_id', '=', 'tbl_route_collection_header.id');
		   	     });
				if($route)
				 {
					$dept_collection_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
				 }
				 
				if($trip_id)
				 {
					 
					 $dept_collection_data->Where('tbl_route_collection_header.trip_id',$trip_id);
				 }

				  $dept_collection1=$dept_collection_data->get();

				  $dept_collection= isset($dept_collection1[0]) ? $dept_collection1[0]->total_outstanding_value:'0';
				
			$bank_deposit=0;
			$bank_data = DB::table('tbl_route_collection_header')
			    ->select(DB::raw('SUM(details.paid_amt) AS total_outstanding_value'))
			    ->leftjoin('tbl_route_collection_details as details', function ($join) {
				  $join->on('details.header_id', '=', 'tbl_route_collection_header.id');
		   	     })
				 ->where('tbl_route_collection_header.collection_type','3');

				if($route)
				 {
					$bank_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
				 }
				 
				 if($trip_id)
				 {
					 
					 $bank_data->Where('tbl_route_collection_header.trip_id',$trip_id);
				 }
				    $bank_data_collection=$bank_data->get();
 
				  $bank_deposit= isset($bank_data_collection[0]) ? $bank_data_collection[0]->total_outstanding_value:'0';  
				
			$cash_data = DB::table('tbl_route_collection_header')
			    ->select(DB::raw('SUM(details.paid_amt) AS total_outstanding_value'))
			    ->leftjoin('tbl_route_collection_details as details', function ($join) {
				  $join->on('details.header_id', '=', 'tbl_route_collection_header.id');
		   	     })
				 ->where('tbl_route_collection_header.collection_type','1');

				if($route)
				 {
					$cash_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
				 }
				 
				 if($trip_id)
				 {
					 
					 $cash_data->Where('tbl_route_collection_header.trip_id',$trip_id);
				 }

				    $cash_data_collection=$cash_data->get();

				     $cash_deposit= isset($cash_data_collection[0]) ? $cash_data_collection[0]->total_outstanding_value:'0';
				 
		    $recieve_check_data = DB::table('tbl_route_collection_header')
				->select(DB::raw('SUM(details.paid_amt) AS total_outstanding_value'))
				->leftjoin('tbl_route_collection_details as details', function ($join) {
				   $join->on('details.header_id', '=', 'tbl_route_collection_header.id');
				 })
				->where('tbl_route_collection_header.collection_type','=','2');
               
				if($route)
				 {
					$recieve_check_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
				 }
				 
				 if($trip_id)
				 {
					 
					 $recieve_check_data->Where('tbl_route_collection_header.trip_id',$trip_id);
				 }
				    $recieve_check1=$recieve_check_data->get();

				    $recieve_check= isset($recieve_check1[0]) ? $recieve_check1[0]->total_outstanding_value:'0';

				$credit_sales_collection_data = DB::table('tbl_route_collection_header')
				  ->select(DB::raw('SUM(details.outstanding_amt) AS outstanding_amt'))
				  ->leftjoin('tbl_route_collection_details as details', function ($join) {
					$join->on('details.header_id', '=', 'tbl_route_collection_header.id');
					  });
				 
				  if($route)
				   {
					  $credit_sales_collection_data->WhereIn('tbl_route_collection_header.route_id',explode(",",$route));
				   }
				 
				   if($trip_id)
				   {
					   
					   $credit_sales_collection_data->Where('tbl_route_collection_header.trip_id',$trip_id);
				   }
					  $credit_sales_coll_data1=$credit_sales_collection_data->get();
					  $credit_sales_coll_data= isset($credit_sales_coll_data1[0]) ? $credit_sales_coll_data1[0]->outstanding_amt:'0';
 

					 foreach($total_invoice as $keys=> $total_invoice_name)
					  {
					 
						$final_value[$total_invoice_name->brand_id] =$total_invoice_name->total_value;
						$total +=$total_invoice_name->total_value;

						$total_values[$total_invoice_name->brand_id]=$total_invoice_name->total_value;
				        $total_value +=$total_invoice_name->total_value;

					  }
					  
					foreach($total_return as $total_keyss=> $total_return_name )
					 {
				 
						$final_data[$total_return_name->brand_id]=$total_return_name->total_value;
						$total_return_value +=$total_return_name->total_value;
						$total_values1[$total_return_name->brand_id]=$total_return_name->total_value;
						$total_value1 +=$total_return_name->total_value;
					 }	
			     
                     $html="";
					 $html.="<div class='row'> 
								<div class='col-md-12 mb-2'>
								<center> <h2 style='margin-top: -15px;'>Trip Summary Report</h2> 
								</div>
							</div>";
				
					 $html .= "<div class='form-group row'>
							<label for='staticEmail' class='col-sm-2 col-form-label' style='font-size: 20px;'>Delivery Salesman :</label>
							<div class='col-sm-4'>
								<input type='text' readonly class='form-control' id='staticEmail' value='".$sales_id_name."'>
							</div>
							<label for='staticEmail' class='col-sm-2 col-form-label' style='font-size: 20px;'>Route :</label>
							<div class='col-sm-4'>
								<input type='text' readonly class='form-control' id='staticEmail' value='".$route_id_name."'>
							</div>
							<label for='staticEmail' class='col-sm-2 col-form-label' style='font-size: 20px;'>Trip :</label>
							<div class='col-sm-4'>
								<input type='text' readonly class='form-control' id='staticEmail' value='".$trip_code_name."'>
							</div>
							<label for='staticEmail' class='col-sm-2 col-form-label' style='font-size: 20px;'>Start Date :</label>
							<div class='col-sm-4'>
								<input type='text' readonly class='form-control' id='staticEmail' value='".date("d-m-Y",strtotime($start_time_name))."'>
							</div>
							<label for='staticEmail' class='col-sm-2 col-form-label' style='font-size: 20px;'>End Date :</label>
							<div class='col-sm-4'>
								<input type='text' readonly class='form-control' id='staticEmail' value='".date("d-m-Y",strtotime($end_time_name))."'>
							</div>
						</div>";   

					  $html .= "<table class='table table-bordered'> 
					  <thead>
					   <tr>
						<th>Brand Name</th>";
		   
							foreach ($brand as $key => $brand_names) {
								$html .= "<th>" . $brand_names->brand_name . "</th>";
							}
							
							$html .= "<th>Total Invoice</th>
										</tr>  
										</thead>
										<tbody>";
							
							$html .= "<tr> 
										<td>Invoice Value</td>";
							
							foreach ($brand as $key => $brand_names) {
								$brand_ids[$key] = $brand_names->id;
								$brand_invoice = isset($final_value[$brand_names->id]) ? $final_value[$brand_names->id] : '0.00';
								$html .= "<td>" . number_format($brand_invoice, 2) . "</td>";
							}
							
							$html .= "<td>" . number_format($total, 2) . "</td>
										</tr>";
							
							 $html .= "<tr> 
							    <td>Return Value</td>";
							
							 foreach($brand as $key => $brand_names) {
								$brand_id[$key]=$brand_names->id;
								$brand_return=isset($final_data[$brand_names->id]) ? $final_data[$brand_names->id] : '0.00';
								$html .= "<td>" . number_format($brand_return, 2) . "</td>";
							}
							
							$html .= "<td>" . number_format($total_return_value, 2) . "</td>
										</tr>";

							 $html .= "<tr> 
							  <td>Sales For Period</td>";
							
							foreach ($brand as $key => $brand_names) {
								$brand_id[$key]=$brand_names->id;
								$brand_return_data=isset($total_values1[$brand_names->id]) ? $total_values1[$brand_names->id] : '0.00';

								$brand_ids[$key]=$brand_names->id;
								$brand_invoice_data=isset($total_values[$brand_names->id]) ? $total_values[$brand_names->id] : '0.00';

								$sales_period  =($brand_invoice_data)-($brand_return_data);
								$total_sales_periad  =($total_value)-($total_value1) ;
								$html .= "<td>" . number_format(abs($sales_period),2) . "</td>";
							}
							
							$html .= "<td>" . number_format(abs($total_sales_periad),2) . "</td>
										</tr>";
							$html .= "</tbody></table>";
							 
							$html .="<table class='table table-bordered'>
								<thead>
									<tr >
										<th style='text-align: center; width:5%;'>S.N</th>
										<th style='text-align: center; width:25%;'>Field Expenses</th>
										<th style='text-align: center; width:50%;'>Expense Description </th>
										<th style='text-align: center; width:20%;'>Total Expense</th>
									</tr>
									</thead>
									<tbody id='dynmic_row'>"; 
									 
									if(!$expense->isEmpty())
									 {
									foreach($expense as $key=>$expense_name)
                                     {
									   $html .="<tr>
										<td style='text-align: right; font-size: 12px; width:5%;'>{($key + 1)}</td> 
										<td style='text-align: left; font-size: 12px; width:25%;'>{$expense_name->expense_name}</td>
										<td style='text-align: left; font-size: 12px; width:50%;'>{$expense_name->comment}</td>
										<td style='text-align: right; font-size: 12px; width:20%;'>{number_format($expense_name->expense_amount_value,2)}</td>
									    </tr>";
										
									 }
									}else{
										$html .="<tr>
										  <td style='text-align: right; font-size: 12px; width:5%;'> </td> 
										  <td style='text-align: left; font-size: 12px; width:25%;'> </td>
										  <td style='text-align: left; font-size: 12px; width:50%;'> </td>
										  <td style='text-align: right; font-size: 12px; width:20%;'></td></tr>";
									}
									$html .="</tbody>
								       </table>";
									   $total_expense = 0;
									   $net_sale = 0;
									   $total_collection = 0;
									   $to_tal = 0;
									   $excess = 0;

									   $html .= "<table class='table table-bordered'>
									   <tbody>
										   <tr>
											   <th style='text-align: left; font-size: 14px;'>Total Expenses</th>
											   <th style='text-align: left; font-size: 13px;'></th>";
								   
								   foreach ($expense as $keys => $expense_namess) {
									   $total_expense += $expense_namess->expense_amount_value;
								   }
								   
								   $html .= "<th style='text-align: right; font-size: 12px;'>" . number_format($total_expense, 2) . "</th>
										   </tr>
									   </tbody>
								   </table>";
                                    $net_sale=($total_sales_periad)+($total_expense);

									$html .= "<table class='table table-bordered'>
									<tbody>
										<tr>
											<th style='text-align: left; font-size: 14px;'>Net Sales</th>
											<th style='text-align: left; font-size: 13px;'> </th>
											<td style='text-align: right; font-size: 12px;'>".number_format(abs($net_sale), 2)."</td>
										</tr>    
									</tbody>
								  </table>";

							$html.="<table class='table table-bordered '>
								<tbody>
									<tr>
										<th style='text-align: left; font-size: 14px;'>Debt Collection</th>
										<th style='text-align: left; font-size: 13px;'> </th>
										<td style='text-align: right; font-size: 12px;'>".number_format($dept_collection,2)."</td>   
									
									</tr>
								</tbody>
								</table>";
								$total_collection=(abs($net_sale))+($dept_collection);
							$html.="<table class='table table-bordered '>
								<tbody>
									<tr>
									 
										<th style='text-align: left; font-size: 14px;'>Total Collection</th>
										<th style='text-align: left; font-size: 13px;'> </th>
										<td style='text-align: right; font-size: 12px;'>".number_format($total_collection,2)."</td>     
									</tr>  
								</tbody>
								</table>";

							$html.="<table class='table table-bordered '>
								<tbody>
									<tr style='background-color:#e6e6e6;'>
										<th style='text-align: left; font-size: 14px;'>Less Actual Collection</th>
										<th style='text-align: left; font-size: 13px;'> </th>
										<th style='text-align: left; font-size: 13px;'> </th>     
									</tr>
								</tbody>
								</table>";

							$html.="<table class='table table-bordered ' >
								<tbody>
									<tr>
										<th style='text-align: left; font-size: 14px;'>Bank Deposit</th>
										<th style='  text-align: left; font-size: 13px;'> </th>
										<td style='text-align: right; font-size: 12px;'>".number_format($bank_deposit,2)."</td>
						            </tr>   
								</tbody>
								</table>";

							$html.="<table class='table table-bordered ' >
								<tbody>
									<tr>
										<th style='  text-align: left; font-size: 14px;'>Credit Sales (New Sales)</th>
										<th style='  text-align: left; font-size: 13px;'> </th>
										<td style='  text-align: right; font-size: 12px;'> ".number_format($credit_sales_coll_data,2)."</td>     
									</tr>
								</tbody>
								</table>";

							$html.="<table class='table table-bordered ' >
								<tbody>
									<tr>
										<th style='  text-align: left; font-size: 14px;'>Cash Deposit</th>
										<th style='  text-align: left; font-size: 13px;'> </th>
										<td style='  text-align: right; font-size: 12px;'>".number_format($cash_deposit,2)."</td> 
									</tr>
								</tbody>
								</table>";

							$html.="<table class='table table-bordered ' >
								<tbody>
									<tr>
										<th style='  text-align: left; font-size: 14px;'>Received Cheque</th>
										<th style='  text-align: left; font-size: 13px;'> </th>
							
										<td style='  text-align: right; font-size: 12px;'>".number_format($recieve_check,2)."</td>  
										
									</tr>
								</tbody>
								</table>";
								$to_tal=($bank_deposit)+($cash_deposit)+($recieve_check);
							$html.="<table class='table table-bordered ' >
								<tbody>
									<tr>
										 
										<th style='  text-align: left; font-size: 14px;'>Total</th>
										<th style='  text-align: left; font-size: 13px;'> </th>
										<th style='  text-align: right; font-size: 12px;'>".number_format($to_tal,2)."</th>     
									</tr>
								</tbody>
								</table>";
								$excess =($total_collection)-($to_tal);
							$html.="<table class='table table-bordered '>
								<tbody>
									<tr style='background-color:#e6e6e6;'>
								   	 
										<th style='  text-align: left; font-size: 14px;'>Excess (-) OR Shortage (+)</th>
										<th style='  text-align: center; font-size: 13px;'> </th>
										<th style='  text-align: right; font-size: 12px;'>".number_format(abs($excess),2)."</th>     
									</tr>    
								</tbody> 
								</table>";

								$table = $html;
							return response($table);

	 }
	 
	 
}

