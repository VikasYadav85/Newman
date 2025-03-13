<?php

namespace App\Http\Controllers;

use App\Models\SalesmanAttendance;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TargetReportExport; 
use App\Models\SalesmanModel;
use App\Models\CustomerModel;
use DB;
use App\Models\AssetDepartmentModel;
class TargetReportController extends Controller
{
    public function index()
     {
         $salesman =SalesmanModel::where('status', '=', 'active')->orderBy('id','desc')->get();

         return view('Report.target_report',compact('salesman'));
     }
    
     public function get_target_customer($id)
      { 
            $distributor =CustomerModel::where('status', '=', 'active')->where('customer_type', '=', 2)->orderBy('id','desc')->get();
            ?>
              <option value=""> </option>  
              <option value="<?php echo $distributor->pluck('id')->implode(',') ?>">Select All</option>  
            <?php
            foreach($distributor as $distributor)
            { 
              
                ?>
                <option value="<?php echo $distributor->id ?>"  ><?php echo $distributor->customer_code.' - '.$distributor->customer_name ?></option>	
                <?php		
            } 
      }

    //   public function get_target_regional($id)
    //    { 
    //       dd($id);
    //    }

      public function get_target_salesman($id)
       { 
          $salesman =SalesmanModel::where('status', '=', 'active')->orderBy('id','desc')->get();
                
            ?>
            <option value=""> </option>
            <option value="<?php echo $salesman->pluck('id')->implode(',') ?>">Select All</option>  

            <?php
            foreach($salesman as $distributor)
             {
                ?>
                <option value="<?php echo $distributor->id ?>"  ><?php echo $distributor->salesman_code.' - '.$distributor->salesman_name ?></option>	
                <?php		
             }
       }

    public function get_target_report_all_data($month,$year,$target_category,$target_based_on,$customer,$salesman)
     {
                $query = DB::table('tbl_route_invoice_header as invoice_header')
                    ->select(DB::raw('SUM(invoice_details.total) as total_sale'),'tbl_salesman.salesman_code','tbl_salesman.salesman_name','tbl_salesman.id')
                    ->leftJoin('tbl_salesman', 'invoice_header.salesman_id', '=', 'tbl_salesman.id')
                    ->leftJoin('tbl_route_invoice_details as invoice_details', 'invoice_header.id', '=', 'invoice_details.header_id');
                
                    if ($month) {
                        $query->whereMonth('invoice_header.created_at', $month);
                    }
                    
                    if ($year) {
                        $query->whereYear('invoice_header.created_at', $year);
                    }
                    
                    if ($customer!=0) {
                         
                        $query->whereIn('invoice_header.customer_name', explode(",", $customer));
                    }
                    
                    if ($salesman!=0) {
     
                        $query->whereIn('invoice_header.salesman_id', explode(",", $salesman));
                    }
                    
                    $get_data = $query->groupBy('invoice_header.salesman_id')->get();
                
                $query1 = DB::table('tbl_salesman_target_header as target_header')
                    ->select(DB::raw('SUM(target_header.monthaly_target) as monthaly_target'),'tbl_salesman.salesman_code','tbl_salesman.salesman_name','tbl_salesman.id')
                    ->leftJoin('tbl_salesman', 'target_header.apply_on_salesman', '=', 'tbl_salesman.id');
                
                    if ($month) {
                        $query1->whereMonth('target_header.created_at', $month);
                    }
                    
                    if ($year) {
                        $query1->whereYear('target_header.created_at', $year);
                    }
                    
                    if (!empty($target_category)) {
                         
                        $query1->where('target_header.target_category',$target_category);
                    }
                    
                    if (!empty($target_based_on)) {
     
                        $query1->where('target_header.target_based', $target_based_on);
                    }
                    if ($salesman!=0) {
     
                        $query1->whereIn('target_header.apply_on_salesman', explode(",", $salesman));
                    }
                    if ($customer!=0) {
     
                        $query1->whereIn('target_header.apply_on_distributor', explode(",", $customer));
                    }
                    $get_data1 = $query1->groupBy('target_header.apply_on_salesman')->get();

                    $query2 = DB::table('tbl_salesman_target_header as target_header')
                    ->select('target_details.lower_range','target_details.upper_range','target_details.commission_value')
                    ->leftJoin('tbl_salesman_target_commission_details as target_details', 'target_header.id', '=', 'target_details.header_id');
                
                    if ($month) {
                        $query2->whereMonth('target_header.created_at', $month);
                    }
                    
                    if ($year) {
                        $query2->whereYear('target_header.created_at', $year);
                    }
                    
                    if (!empty($target_category)) {
                         
                        $query2->where('target_header.target_category',$target_category);
                    }
                    
                    if (!empty($target_based_on)) {
     
                        $query2->where('target_header.target_based', $target_based_on);
                    }
                    if ($salesman!=0) {
     
                        $query2->whereIn('target_header.apply_on_salesman', explode(",", $salesman));
                    }
                    if ($customer!=0) {
     
                        $query2->whereIn('target_header.apply_on_distributor', explode(",", $customer));
                    }
                    $target_details = $query2->groupBy('target_header.apply_on_salesman')->get();
 
                    $combined_data = [];

					foreach ($get_data as $data)
					 {
                            $total_sale = $data->total_sale;
                            $salesman_id = $data->id;

                            if (!isset($combined_data[$salesman_id])) {
                                $combined_data[$salesman_id] = ['salesman_code' => $data->salesman_code, 'salesman_name' => $data->salesman_name];
                            }
 
                            foreach ($target_details as $detail) {
                                if ($total_sale >= $detail->lower_range && $total_sale <= $detail->upper_range) {
                                    $combined_data[$salesman_id]['commission_value'] = $detail->commission_value;
                                    break;
                                }
                            }
                           $combined_data[$salesman_id]['total_sale'] = $total_sale;
                                                
					 }

					foreach ($get_data1 as $data1)
					 {
						$salesman_id = $data1->id;
						if (!isset($combined_data[$salesman_id]))
						 {
							$combined_data[$salesman_id] = ['salesman_code' => $data1->salesman_code, 'salesman_name' => $data1->salesman_name];
						 }
						$combined_data[$salesman_id]['monthaly_target'] = $data1->monthaly_target;
						 
					 }
                       
                $html="";
                $html.="<table class='table table-bordered'>
                             <thead>
                             <tr>
                              <th>Salesman</th>
                              <th>Total Sales</th>
                              <th>Total Commision</th>
                              <th>Commision Value</th>
                             </tr>
                             </thead><tbody>";


                  foreach($combined_data as $key=>$details)
                   {
                      
                            $salesman_code=$details['salesman_code'] ?? '';
                            $salesman_name=$details['salesman_name'] ?? '';
                            $total_sale=$details['total_sale'] ?? 0;
                            $monthly_target=$details['monthaly_target'] ?? 0;
                            $commission_value=$details['commission_value'] ?? 0;
                            
                            $html .= "<tr>
                            <td class='text-left'>".$salesman_code ."-". $salesman_name."</td>
                            <td class='text-right'>".number_format($total_sale,2)."</td>
                            <td class='text-right'>".number_format($monthly_target,2)."</td>
                            <td class='text-right'>".$commission_value."</td>
                        </tr>";
                      
                   }

                $html.="</tbody></table>";
                $table=['html'=>$html];
                return response($table);  

     }
    public function get_target_report_export(Request $request)
     {
        return Excel::download(new TargetReportExport($request->month_id1,$request->year_id1,$request->target_category1,$request->target_based_on1,$request->customer1,$request->salesman1), 'target_report_export.xlsx');
     }  
}
 