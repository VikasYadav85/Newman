<?php

namespace App\Http\Controllers;
use Session; 
use App\Models\Costcenterwisebuget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ClientModel;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CostCenterWiseReportExport;
use PDF; 
use Carbon\Carbon; 
use Yajra\Datatables\Datatables;  
class CostcenterwisebugetController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      $cost =DB::table('tbl_cost_center')->where('status','active')->get();

      foreach($cost as $key=> $cos){

        $all_cost_center[$key] = $cos->id; 
     
     }
 
     $cosId=implode(",",$all_cost_center);
      
        return view('Report.cost_budget',compact('cost','cosId'));
    }
   
    public function get_report_all_data($costcentre,$year)
      {
         
        // $query = DB::table('tbl_budget_allocation as header')
        //     ->leftJoin('tbl_cost_center', 'header.cost_center_id', '=', 'tbl_cost_center.id')
        //     ->leftJoin('tbl_financial_year', 'header.financial_year_id', '=', 'tbl_financial_year.id')
        //     ->select('header.*', 'tbl_cost_center.cost_center_code', 'tbl_cost_center.cost_center_name', 'tbl_financial_year.start_date', 'tbl_financial_year.end_date')            
        //     ->where('header.status', 'active')
        //     ->whereYear('tbl_financial_year.start_date', '<=', $year) 
        //     ->whereYear('tbl_financial_year.end_date', '>=', $year)   
        //     ->whereIn('header.cost_center_id', explode(",",$costcentre));  
             
            $query = DB::table('tbl_purchase_order_header as header')
                ->leftJoin('tbl_cost_center', 'header.cost_center_id', '=', 'tbl_cost_center.id')
                ->leftJoin('tbl_budget_allocation', 'header.cost_center_id', '=', 'tbl_budget_allocation.cost_center_id')
                ->select('header.cost_center_id', DB::raw('SUM(header.total_invoice_value) as total_invoice_value_sum'), 'tbl_cost_center.cost_center_code', 'tbl_cost_center.cost_center_name','tbl_budget_allocation.budget_amount')            
                ->whereIn('header.status', [6,8])
                ->whereYear('header.created_at', '=', $year)             
                ->whereIn('header.cost_center_id', explode(",",$costcentre))
                ->groupBy('header.cost_center_id');  

                     $get_data = $query->get();

             
             $html="";

             $html.="<table class='table table-bordered '>
                  <thead>
                   <tr>
                   <th class='text-center'>Cost Center Code</th>
                   <th class='text-center'>Cost Center Name</th>
                   <th class='text-center'>Assigned Budget</th>
                   <th class='text-center'>Planned Budget</th>
                   <th class='text-center'>Financial Year</th>
                  
                   </tr>
                   </thead><body>";
                
                foreach ($get_data as $data) {
                        
                     $html .= "<tr> 
                                 <td class='text-right'>" . ($data->cost_center_code) . "</td>
                                 <td class='text-left'>" . ($data->cost_center_name) . "</td>
                                 <td class='text-right'>" . number_format($data->total_invoice_value_sum, 2) . "</td>
                                 <td class='text-right'>" . number_format($data->budget_amount, 2) . "</td>
                                 <td class='text-right'>" . ($year) . "</td>
                             </tr>";
                 }

                 $html.="</tbody></table>";
                 $table=['html'=>$html];

                 return response()->json($table);

    }

    public function cost_center_wise_report_export(Request $request)
    {	   
       // dd($request);
   return Excel::download(new CostCenterWiseReportExport($request->year1,$request->costcenter1), 'Cost Center Wise Report.xlsx');
     }
  
   
}
