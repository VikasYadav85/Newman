<?php

namespace App\Http\Controllers;

use App\Models\MaterialMasterModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DailyProductionfgReportExport;
use PDF;
use Illuminate\Support\Facades\View;

class DailyProductionFgController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
     {
        $material=MaterialMasterModel::where('material_types_id','3')->where('status','=','active')
        ->orderBy('material_name', 'asc')->get();

          return view('Manufacturing.daily_production_fg',compact('material'));
        
     }

     public function get_daily_production_fg($from_date,$to_date,$material)
     {
       
                $query=DB::table('tbl_fg_header as header')
                    ->select('pro_header.production_order','pro_header.production_date','pro_header.qty_to_produced','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation',DB::raw('SUM(tbl_fg_details.confirm_qty) as confirm_qty'),'header.created_at','header.fg_code')
                    ->leftjoin('tbl_fg_details','header.id','=','tbl_fg_details.header_id')
                    ->leftjoin('tbl_production_order_header as pro_header','header.production_id','=','pro_header.id')
                    ->leftjoin('tbl_material_master','tbl_fg_details.product_id','=','tbl_material_master.id')
                    ->leftjoin('tbl_unit_of_measurement','tbl_material_master.uom_id','=','tbl_unit_of_measurement.id');
                    
                if($from_date)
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
                    $query->whereIn('tbl_fg_details.product_id',$materialIds);
                 }

              $production=$query->groupBy('tbl_fg_details.product_id','header.id')->get();
                    
              $html = "<table class='table table-bordered'> 
                   <thead>
                       <th>Production Order No.</th>
                       <th>Fg No.</th>
                       <th>Production Date</th>
                       <th>Fg Date</th>
                       <th>Material</th>
                       <th>Unit</th>
                       <th>Confirm Quantity</th>
                   </thead>
                   <tbody>";

                   foreach ($production as $production_data) {
                       $html .= "<tr>
                                   <td style='text-align:left;'>".$production_data->production_order."</td>
                                   <td style='text-align:left;'>".$production_data->fg_code."</td>
                                   <td style='text-align:left;'>".date('d-m-Y',strtotime($production_data->production_date))."</td>
                                   <td style='text-align:left;'>".date('d-m-Y',strtotime($production_data->created_at))."</td>
                                   <td style='text-align:left;'>".$production_data->material_code." - ".$production_data->material_name."</td>
                                   <td style='text-align:right;'>".$production_data->unit_notation."</td>
                                   <td style='text-align:right;'>".number_format($production_data->confirm_qty,2)."</td>
                               </tr>";
                   }
                   
                   $html .= "</tbody></table>";
                   $return['html'] = $html;
                      echo json_encode($return);die;
                  
     }

     public function get_daily_production_fg_pdf(Request $request)
      {
  
                   $get_data =DB::table('tbl_company')->where('id','=',1)->first();
                   
                   $query=DB::table('tbl_fg_header as header')
                   ->select('pro_header.production_order','pro_header.production_date','pro_header.qty_to_produced','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation',DB::raw('SUM(tbl_fg_details.confirm_qty) as confirm_qty'),'header.created_at','header.fg_code')
                   ->leftjoin('tbl_fg_details','header.id','=','tbl_fg_details.header_id')
                   ->leftjoin('tbl_production_order_header as pro_header','header.production_id','=','pro_header.id')
                   ->leftjoin('tbl_material_master','tbl_fg_details.product_id','=','tbl_material_master.id')
                   ->leftjoin('tbl_unit_of_measurement','tbl_material_master.uom_id','=','tbl_unit_of_measurement.id');
                   
                    if ($request->from_date2)
                    {
                        $query->whereDate('header.created_at', '>=', $request->from_date2);
                    }
                    
                    if ($request->to_date2)
                    {
                        $query->whereDate('header.created_at', '<=', $request->to_date2);
                    }
                    if($request->material_name2)
                     {
                        $materialIds = explode(",", $request->material_name2);
                        $query->whereIn('tbl_fg_details.product_id',$materialIds);
                     }

                    $production=$query->groupBy('tbl_fg_details.product_id','header.id')->get();
                   
                   $pdfView = View::make('export.pdf.daily_production_fg_pdf', ['production' => $production,'get_data' => $get_data]);

                   $pdf = PDF::loadHtml($pdfView);

               $pdf->setOptions(['isHtml5ParserEnabled' => true, 'isPhpEnabled' => true]);

               return $pdf->download('daily_production_fg_pdf.pdf');
               
      }
      
     public function get_daily_production_fg_export(Request $request)
      {
           
           return Excel::download(new DailyProductionfgReportExport($request->material_name1,$request->from_date1,$request->to_date1), 'daily_production_fg_export.xlsx'); 
 
      }
   
}
