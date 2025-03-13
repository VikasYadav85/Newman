<?php

namespace App\Http\Controllers;

use App\Models\Monthwisebudget;
use Illuminate\Http\Request;
use Session; 
use App\Models\Costcenterwisebuget;
use Illuminate\Support\Facades\DB;
use App\Models\ClientModel;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TripStockReconcilationReportExport;
use PDF; 
use Carbon\Carbon; 
use Yajra\Datatables\Datatables; 
class MonthwisebudgetController extends Controller
{
    public function index() 
    {      
      $cost =DB::table('tbl_cost_center')->where('status','active')->get();
      foreach($cost as $key=> $cos){
           $all_cost_center[$key] = $cos->id;      
           }
 
        $cosId=implode(",",$all_cost_center);
      
        return view('Report.mont_wise_budget',compact('cost','cosId'));    
    }
    public function get_month_wise_data_details($costcentre,$year)
    {

        $formattedYear = substr($year, -2);
        
        $get_data = DB::table('tbl_purchase_order_header as header')
        ->leftJoin('tbl_cost_center', 'header.cost_center_id', '=', 'tbl_cost_center.id')
        ->leftJoin('tbl_budget_allocation', 'header.cost_center_id', '=', 'tbl_budget_allocation.cost_center_id')
        ->select('header.cost_center_id', DB::raw('SUM(header.total_invoice_value) as total_invoice_value_sum'), 'tbl_cost_center.cost_center_code', 'tbl_cost_center.cost_center_name','tbl_budget_allocation.budget_amount')            
        ->whereIn('header.status', [6,8])
        ->whereYear('header.created_at', '=', $year)             
        ->whereIn('header.cost_center_id', explode(",",$costcentre))->first();
           // dd($get_data);  
        
     $html="";      
     if($get_data->total_invoice_value_sum !=null){
    $html .= " 
    <div class='form-row'>
    <div class='col-md-4'>
     <label class='font-weight-bold mb-2' ><b>Cost Center Name</b></label>
      <input value='".$get_data->cost_center_code."  -  ".$get_data->cost_center_name."' id='sequence_id' type='text' name='sequence_id[]' class='form-control sequence_id' autocomplete='off' readonly> 
      </div> 
      
      <div class='col-md-4'>
       <label class='font-weight-bold mb-2' ><b>Planned Budget</b></label>
      <input value='".number_format($get_data->budget_amount,2)."' id='operation1' type='text' name='operation1[]' class='form-control operation1' autocomplete='off' readonly>
      </div> 
      <div class='col-md-4'>
      <label class='font-weight-bold mb-2' ><b>Actual Consumption</b></label>
      <input value='".number_format($get_data->total_invoice_value_sum,2)."' id='workstation' type='text' name='workstation[]' class='form-control workstation' autocomplete='off' readonly>
      </div> 
      </div> 
      ";  
     }
    $return['html'] = $html;
    echo json_encode($return);
    die;
         

    }
    public function get_month_wise_data($costcentre,$year)
    {

        $formattedYear = substr($year, -2);
        
        $get_data = DB::table('tbl_purchase_order_header as header')
        ->leftJoin('tbl_cost_center', 'header.cost_center_id', '=', 'tbl_cost_center.id')
        ->leftJoin('tbl_budget_allocation', 'header.cost_center_id', '=', 'tbl_budget_allocation.cost_center_id')
        ->select('header.cost_center_id', DB::raw('SUM(header.total_invoice_value) as total_invoice_value_sum'), 'tbl_cost_center.cost_center_code', 'tbl_cost_center.cost_center_name','tbl_budget_allocation.budget_amount')            
        ->whereIn('header.status', [6,8])
        ->whereYear('header.created_at', '=', $year)             
        ->whereIn('header.cost_center_id', explode(",",$costcentre))->first();
            //dd($get_data);  
        $get_month_wise = DB::table('tbl_purchase_order_header as header')
        ->leftJoin('tbl_cost_center', 'header.cost_center_id', '=', 'tbl_cost_center.id')
        ->leftJoin('tbl_budget_allocation', 'header.cost_center_id', '=', 'tbl_budget_allocation.cost_center_id')
        ->select('header.cost_center_id', DB::raw('SUM(header.total_invoice_value) as total_invoice_value_sum'), 'tbl_cost_center.cost_center_code', 'tbl_cost_center.cost_center_name','tbl_budget_allocation.budget_amount')            
        ->whereIn('header.status', [6,8])
        ->whereYear('header.created_at', '=', $year)             
        ->whereIn('header.cost_center_id', explode(",",$costcentre))
        ->groupBy('header.cost_center_id');  
        $get_month_wise_data = $get_month_wise->get();
		
        $month=['January','February','March','April','May','June','July','August','September','October','November','December'];

        
     $html="";

    
    
        
            $html = "<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
           
	     <table class='table table-bordered' id='myTable' style='width:100%;'>
        
          <thead> 
			<tr> 
			  <th style='min-width:180px; text-align:left;' class='text-left'>Description</th>
			  <th style='min-width:140px; text-align:right;' class='text-right'>Jan - " .($formattedYear)."</th> 
			  <th style='min-width:140px; text-align:right;' class='text-right'>Feb - " .($formattedYear)."</th> 
			  <th style='min-width:140px; text-align:right;' class='text-right'>Mar - " .($formattedYear)."</th>
			  <th style='min-width:140px; text-align:right;' class='text-right'>Apr - " .($formattedYear)."</th>
			  <th style='min-width:140px; text-align:right;' class='text-right'>May - " .($formattedYear)."</th>
			  <th style='min-width:140px; text-align:right;' class='text-right'>Jun - " .($formattedYear)."</th>
			  <th style='min-width:140px; text-align:right;' class='text-right'>Jul - " .($formattedYear)."</th> 
			  <th style='min-width:140px; text-align:right;' class='text-right'>Aug - " .($formattedYear)."</th>
			  <th style='min-width:140px; text-align:right;' class='text-right'>Sep - " .($formattedYear)."</th>
			  <th style='min-width:140px; text-align:right;' class='text-right'>Oct - " .($formattedYear)."</th> 
			  <th style='min-width:140px; text-align:right;' class='text-right'>Nov - " .($formattedYear)."</th>
			  <th style='min-width:140px; text-align:right;' class='text-right'>Dec - " .($formattedYear)."</th> 
			  	    
			</tr>
		  </thead>  
		   <tbody>";  
        
       
       foreach ($get_month_wise_data as $data) {                
            $html .= "<tr>                          
                        <td class='text-left'>"  . ($data->cost_center_name) . "</td>
                        <td class='text-right'>" . number_format($data->budget_amount, 2) . "</td>
                        <td class='text-right'>" . number_format($data->total_invoice_value_sum, 2) . "</td>  
                        <td class='text-left'>"  . ($data->cost_center_name) . "</td>
                        <td class='text-right'>" . number_format($data->budget_amount, 2) . "</td>
                        <td class='text-right'>" . number_format($data->total_invoice_value_sum, 2) . "</td> 
                        <td class='text-left'>"  . ($data->cost_center_name) . "</td>
                        <td class='text-right'>" . number_format($data->budget_amount, 2) . "</td>
                        <td class='text-right'>" . number_format($data->total_invoice_value_sum, 2) . "</td> 
                        <td class='text-left'>"  . ($data->cost_center_name) . "</td>
                        <td class='text-right'>" . number_format($data->budget_amount, 2) . "</td>
                        <td class='text-right'>" . number_format($data->total_invoice_value_sum, 2) . "</td>                        
                        <td class='text-right'>" . number_format($data->total_invoice_value_sum, 2) . "</td>                        
                    </tr>";
        }

        $html.="</tbody></table>";
        
   
         $table=['html'=>$html];
           

        return response()->json($table);
        

    }
   
    public function month_wise_report_export(Request $request)
       {	   
       // dd($request);
      return Excel::download(new YearlyWiseReportExport($request->year1,$request->costcenter1), 'Month Wise Report.xlsx');
       }
}
