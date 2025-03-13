<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WarehouseModel;
use Illuminate\Support\Facades\DB;
use App\Models\CurrencyTypeModel;
use App\Models\MaterialMasterModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\CustomerModel;
use App\Models\MaterialCategoryModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\LoginDetailsModels;
use App\Models\TripCodeModel;
use App\Models\RouteModel;
use Session; 
use App\Models\ClientModel;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TripStockReconcilationReportExport;
use PDF; 
use Carbon\Carbon; 
use Yajra\Datatables\Datatables;    

class TripstockreconcialiationController extends Controller
{
    
	public function index()
	 { 
		$trip=TripCodeModel::select('tbl_trip_code.id','tbl_trip_code.created_at','tbl_trip_code.trip_code','tbl_salesman.salesman_code','tbl_salesman.salesman_name')
		    ->leftJoin('tbl_salesman','tbl_trip_code.salesman_id','=','tbl_salesman.id')
            ->get();  
 
		return view('Report.trip_stock_reconcialiation',compact('trip'));
	
	 }

	public function get_trip_date($trip_number)
	  {
           
		  $trip=TripCodeModel::select('tbl_trip_code.created_at','tbl_trip_code.route_id','tbl_trip_code.salesman_id','tbl_route.route_code','tbl_route.route_name','tbl_salesman.salesman_code','tbl_salesman.salesman_name')
		      ->leftJoin('tbl_route','tbl_trip_code.route_id','=','tbl_route.id')
		      ->leftJoin('tbl_salesman','tbl_trip_code.salesman_id','=','tbl_salesman.id')
			  ->where('tbl_trip_code.id',$trip_number)->first();
            
		  return response()->json($trip);

	  }

	public function get_trip_report_all_data($trip_number,$trip_date,$route,$salesman_id)
	 {

				$query=DB::table('tbl_route_invoice_header as header')
					->leftJoin('tbl_route_invoice_details as details','header.id','=','details.header_id')
					->leftJoin('tbl_material_master','details.material_code','=','tbl_material_master.id')
					->leftJoin('tbl_trip_code','header.trip_id','=','tbl_trip_code.id')
					->select(DB::raw('SUM(details.base_qty) as sold_qty'),'details.material_code','tbl_material_master.material_code as code','tbl_material_master.material_name')
					->where('header.reverse_flag','=','0');
					if($trip_number)
					 {
						$query->where('header.trip_id',$trip_number);
					 }  
					
					if($route)
					 {
                        $query->where('header.route_id',$route);
					 }
					if($salesman_id)
					 {
						$query->where('header.salesman_id',$salesman_id);
					 }
 
				$query2=DB::table('tbl_return_sales_header as header')
					->leftJoin('tbl_return_sales_details as details','header.id','=','details.header_id')
					->leftJoin('tbl_material_master','details.material_id','=','tbl_material_master.id')
					->leftJoin('tbl_trip_code','header.trip_id','=','tbl_trip_code.id')
					->select(DB::raw('SUM(details.base_qty) as return_qty'),'details.material_id','tbl_material_master.material_code as code','tbl_material_master.material_name')
					->where('details.return_type','=',1);
					if($trip_number)
					 {
						$query2->where('header.trip_id',$trip_number);
					 }
				    if($route)
					 {
                        $query2->where('header.route_id',$route);
					 }
					if($salesman_id)
					 {
						$query2->where('header.salesman_id',$salesman_id);
					 }
 
				$query3=DB::table('tbl_return_sales_header as header')
					->leftJoin('tbl_return_sales_details as details','header.id','=','details.header_id')
					->leftJoin('tbl_material_master','details.material_id','=','tbl_material_master.id')
					->leftJoin('tbl_trip_code','header.trip_id','=','tbl_trip_code.id')
					->select(DB::raw('SUM(details.base_qty) as bad_qty'),'details.material_id','tbl_material_master.material_code as code','tbl_material_master.material_name')
					->where('details.return_type','=',2);
					if($trip_number)
					 {
						$query3->where('header.trip_id',$trip_number);
					 }
				    if($route)
					 {
                        $query3->where('header.route_id',$route);
					 }
					if($salesman_id)
					 {
						$query3->where('header.salesman_id',$salesman_id);
					 }
 
				$query1=DB::table('tbl_route_salesmanload_header as header')
					->leftJoin('tbl_route_salesmanload_details as details','header.id','=','details.header_id')
					->leftJoin('tbl_material_master','details.material_id','=','tbl_material_master.id')
					->leftJoin('tbl_trip_code','header.trip_id','=','tbl_trip_code.id')
					->select(DB::raw('SUM(details.base_qty) as loaded_qty'),'details.material_id','tbl_material_master.material_code as code','tbl_material_master.material_name')
					->where('header.status','=','confirm'); 
					if($trip_number)
					 {
						$query1->where('header.trip_id',$trip_number);
					 }
					if($route)
					 {
                        $query1->where('header.route_id',$route);
					 }
					if($salesman_id)
					 {
						$query1->where('header.salesman_id',$salesman_id);
					 }
 
				$query4=DB::table('sampleheaders as header')
					->leftJoin('sample_details as details','header.id','=','details.header_id')
					->leftJoin('tbl_material_master','details.material_id','=','tbl_material_master.id')
					->leftJoin('tbl_trip_code','header.trip_id','=','tbl_trip_code.id')
					->select(DB::raw('SUM(details.base_qty) as sample_qty'),'details.material_id','tbl_material_master.material_code as code','tbl_material_master.material_name');
					if($trip_number)
					 {
						$query4->where('header.trip_id',$trip_number);
					 }
					if($route)
					 {
                        $query4->where('header.route_id',$route);
					 }
					if($salesman_id)
					 {
						$query4->where('header.salesman_id',$salesman_id);
					 }

				 $get_data = $query->groupBy('details.material_code')->get();
				 $get_data1 = $query1->groupBy('details.material_id')->get();
				 $get_data2 = $query2->groupBy('details.material_id')->get();
				 $get_data3 = $query3->groupBy('details.material_id')->get();
				 $get_data4 = $query4->groupBy('details.material_id')->get();
                       
				$combined_data = [];

					foreach ($get_data1 as $data)
					 {
						$material_id = $data->material_id;
						if (!isset($combined_data[$material_id]))
						 {
							$combined_data[$material_id] = ['code' => $data->code, 'material_name' => $data->material_name];
						 }
						$combined_data[$material_id]['loaded_qty'] = $data->loaded_qty;
						$combined_data[$material_id]['code'] = $data->code;
						$combined_data[$material_id]['mat_id'] = $data->material_id;
						 
					 }

					foreach ($get_data2 as $data)
					 {
						$material_id = $data->material_id;
						if (!isset($combined_data[$material_id]))
						 {
							$combined_data[$material_id] = ['code' => $data->code, 'material_name' => $data->material_name];
						 }
						$combined_data[$material_id]['return_qty'] = $data->return_qty;
						$combined_data[$material_id]['code'] = $data->code;
						$combined_data[$material_id]['mat_id'] = $data->material_id;
						 
					 }

					foreach ($get_data3 as $data)
					 {
						$material_id = $data->material_id;
						if (!isset($combined_data[$material_id]))
						 {
							$combined_data[$material_id] = ['code' => $data->code, 'material_name' => $data->material_name];
						 }
						$combined_data[$material_id]['bad_qty'] = $data->bad_qty;
						$combined_data[$material_id]['code'] = $data->code;
						$combined_data[$material_id]['mat_id'] = $data->material_id;
						 
					 }

					foreach ($get_data as $data)
					 {
						$material_code = $data->material_code;
						if (!isset($combined_data[$material_code]))
						 {
							$combined_data[$material_code] = ['code' => $data->code, 'material_name' => $data->material_name];   
						 }
						$combined_data[$material_code]['sold_qty'] = $data->sold_qty;
						$combined_data[$material_code]['mat_id'] = $data->material_code;
						 
					 }
                    
					foreach ($get_data4 as $data)
					 {
						$material_id = $data->material_id;
						if (!isset($combined_data[$material_id]))
						 {
							$combined_data[$material_id] = ['code' => $data->code, 'material_name' => $data->material_name];
						 }
						$combined_data[$material_id]['sample_qty'] = $data->sample_qty;
						$combined_data[$material_id]['code'] = $data->code;
						$combined_data[$material_id]['mat_id'] = $data->material_id;
						 
					 }
                    
				$html="";

				$html.="<table class='table table-bordered '>
				     <thead>
				      <tr>
					  <th class='text-center'>Material Code</th>
					  <th class='text-center'>Material Name</th>
					  <th class='text-center'>Loaded Qty</th>
					  <th class='text-center'>Loaded Value</th>
					  <th class='text-center'>Sold Qty</th>
					  <th class='text-center'>Sold Value</th>
					  <th class='text-center'>Sample Qty</th>
					  <th class='text-center'>Return Qty</th>
					  <th class='text-center'>Bad Qty</th>
					  <th class='text-center'>Pcs In Carton</th>
					  <th style='text-center'>Carton</th> 
					  <th style='text-center'>Dozen</th> 
					  <th style='text-center'>Pcs</th>  
					  <th class='text-center'>Closing Qty In Pcs</th>
					  <th class='text-center'>Closing Value</th>
					  </tr>
					  </thead><body>";
                    
				   foreach($combined_data as $material_id => $data)
				    {
						    $get_packing_size=DB::table('tbl_material_uom')->where("material_id",$data['mat_id'])->where("uom_id",1)->first();
							  
						    $get_pcs_price=DB::table('tbl_material_master')->where("id",$data['mat_id'])->first();

							$sold_value=0;
							$ctn=0; 
							$ctn_rem=0; 
							$dzn=0; 
							$dzn_rem=0; 
							$pcs=0;  
						 
					        $load=$data['loaded_qty'] ?? 0;
					        $sold=$data['sold_qty'] ?? 0;
					        $sample=$data['sample_qty'] ?? 0;
					        $return=$data['return_qty'] ?? 0;
					        $bad=$data['bad_qty'] ?? 0;
					        $closing=$load + $return - $sold - $sample - $bad;
                            $load_value=$load*($get_pcs_price->unit_price);
                            $closing_value=$closing*($get_pcs_price->unit_price);
							$sold_value=$sold*($get_pcs_price->unit_price); 
							$ctn=intval($closing/$get_packing_size->packing_size);
							$ctn_rem=intval($closing%$get_packing_size->packing_size);

							if($ctn_rem>=12)
							{
							  $dzn=intval($ctn_rem/12);
							  $dzn_rem=intval($ctn_rem%12);
							  $pcs=$dzn_rem;
							}
							else
							{
							  $pcs=$ctn_rem;

							}
                             
						    $html .= "<tr>
									<td class='text-left'>$data[code]</td>
									<td class='text-left'>$data[material_name]</td>
									<td class='text-right'>" .$load . "</td>
									<td class='text-right'>" .$load_value . "</td>
									<td class='text-right'>" .$sold . "</td>
									<td class='text-right'>" .$sold_value . "</td>									
									<td class='text-right'>" .$sample . "</td>
									<td class='text-right'>" .$return . "</td>
									<td class='text-right'>" .$bad . "</td>
									<td class='text-right'>".$get_packing_size->packing_size."</td> 
									<td class='text-right'>".number_format($ctn)."</td> 
                                    <td class='text-right'>".number_format($dzn)."</td>  
                                    <td class='text-right'>".number_format($pcs)."</td>
									<td class='text-right'>" .abs($closing) . "</td>
									<td class='text-right'>" .abs($closing_value) . "</td>
								  </tr>";
					}
         
					$html.="</tbody></table>";
					$table=['html'=>$html];

					return response()->json($table);
 
	   }

	   public function get_export_trip_stock_data(Request $request)
	    {
            return Excel::download(new TripStockReconcilationReportExport($request->trip_number1,$request->trip_date1,$request->route_ids1,$request->salesman_idss1), 'trip_stock_reconcilation_export.xlsx');
		}
      
}
