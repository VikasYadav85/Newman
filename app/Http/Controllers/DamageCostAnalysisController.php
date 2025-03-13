<?php

namespace App\Http\Controllers;

use App\Models\MaterialMasterModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DamageCostAnalysisReportExport;
use PDF;
use Illuminate\Support\Facades\View;

class DamageCostAnalysisController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
     {
        $material=MaterialMasterModel::whereIn('material_types_id',['3','7'])->where('status','=','active')
        ->orderBy('material_name', 'asc')->get();

          return view('Manufacturing.damage_cost_analysis',compact('material'));
        
     }

     public function get_damage_cost_analysis($from_date,$to_date,$material)
     {
        
          $query=DB::table('tbl_production_order_header as header')->select('header.production_order','header.damaged_percentage','header.production_date','header.qty_to_produced','tbl_material_master.material_code','tbl_material_master.material_name','confirm.produced_qty','header.production_unit','confirm.rejected_qty')
             ->leftjoin('tbl_production_order_confirmation as confirm','header.id','=','confirm.header_id')
             ->leftjoin('tbl_material_master','header.product','=','tbl_material_master.id');
           if ($from_date)
            {
              $query->whereDate('header.created_at', '>=', $from_date);
            }
           
           if ($to_date)
            {
               $query->whereDate('header.created_at', '<=', $to_date);
            }
           if($material)
            {
               $materialIds = explode(",", $material);
               $query->whereIn('header.product',$materialIds);
            }

              $production=$query->get();
              
              $html = "<table class='table table-bordered'> 
                   <thead>
                       <th>Production Number</th>
                       <th>Production Date</th>
                       <th>Material</th>
                       <th>Planned Qty</th>
                       <th>Produced Qty</th>
                       <th>Rejection Qty</th>
                       <th>Planned Rejection (%)</th>
                       <th>Actual Rejection (%)</th>
                       <th>Damage Cost (%)</th>
                   </thead>
                   <tbody>";

                   foreach ($production as $production_data)
                    {    

                      //  $actual= ($production_data->qty_to_produced - $production_data->produced_qty / $production_data->qty_to_produced * 100);
                       $actual= 100-($production_data->produced_qty / $production_data->qty_to_produced * 100);

                      if($actual <= $production_data->damaged_percentage)
                       {
                           $class="<i class='fa fa-arrow-down' aria-hidden='true'></i> Less";
                           $style="color:green;";
                       }
                      else
                       {
                           $class="<i class='fa fa-arrow-up' aria-hidden='true'></i> Access";
                           $style="color:red;";

                       }

                       $html .= "<tr>
                                   <td style='text-align:left;'>".$production_data->production_order."</td>
                                   <td style='text-align:left;'>".date('d-m-Y',strtotime($production_data->production_date))."</td>
                                   <td style='text-align:left;'>".$production_data->material_code." - ".$production_data->material_name."</td>
                                   <td style='text-align:right;'>".number_format($production_data->qty_to_produced,2)."</td>
                                   <td style='text-align:right;'>".number_format($production_data->produced_qty,2)."</td>
                                   <td style='text-align:right;'>".number_format($production_data->rejected_qty,2)."</td>
                                   <td style='text-align:right;'>".number_format($production_data->damaged_percentage,2)."</td>
                                   <td style='text-align:right;'>".number_format($actual,2)."</td>
                                   <td style='text-align:center; ".$style."'>".$class."</td>
                               </tr>";  
                   }
                   
                   $html .= "</tbody></table>";
                   $return['html'] = $html;
                      echo json_encode($return);die;
                  
     }

   
     public function get_damage_cost_analysis_export(Request $request)
       {
            
            return Excel::download(new DamageCostAnalysisReportExport($request->material_name1,$request->from_date1,$request->to_date1), 'damage_cost_analysis_export.xlsx');
  
       }

}
