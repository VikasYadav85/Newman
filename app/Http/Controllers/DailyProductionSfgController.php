<?php

namespace App\Http\Controllers;

use App\Models\MaterialMasterModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DailyProductionSfgReportExport;
use PDF;
use Illuminate\Support\Facades\View;

class DailyProductionSfgController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
     {
        $material=MaterialMasterModel::where('material_types_id','=','7')->where('status','=','active')
        ->orderBy('material_name', 'asc')->get();
       
          return view('Manufacturing.daily_production_sfg',compact('material'));
        
     }

     public function get_daily_production_sfg($from_date,$to_date,$material)
      {
        //    dd($from_date,$to_date,$material);

           $query=DB::table('tbl_production_order_header as header')->select('header.production_order','header.production_date','header.qty_to_produced','tbl_material_master.material_code','tbl_material_master.material_name','tbl_production_order_confirmation.produced_qty','tbl_unit_of_measurement.unit_notation')
              ->leftjoin('tbl_production_order_confirmation','header.id','=','tbl_production_order_confirmation.header_id')
              ->leftjoin('tbl_material_master','header.product','=','tbl_material_master.id')
              ->leftjoin('tbl_unit_of_measurement','header.production_unit','=','tbl_unit_of_measurement.id');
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
                        <th>Production Order No.</th>
                        <th>Production Date</th>
                        <th>Material</th>
                        <th>Unit</th>
                        <th>Planned Quantity</th>
                        <th>Produced Quantity</th>
                    </thead>
                    <tbody>";

                    foreach ($production as $production_data) {
                        $html .= "<tr>
                                    <td style='text-align:left;'>".$production_data->production_order."</td>
                                    <td style='text-align:left;'>".date('d-m-Y',strtotime($production_data->production_date))."</td>
                                    <td style='text-align:left;'>".$production_data->material_code." - ".$production_data->material_name."</td>
                                    <td style='text-align:right;'>".$production_data->unit_notation."</td>
                                    <td style='text-align:right;'>".number_format($production_data->qty_to_produced,2)."</td>
                                    <td style='text-align:right;'>".number_format($production_data->produced_qty,2)."</td>
                                </tr>";
                    }
                    
                    $html .= "</tbody></table>";
                    $return['html'] = $html;
			        echo json_encode($return);die;
                   
      }

      public function get_daily_production_sfg_pdf(Request $request)
       {
   
                    $get_data =DB::table('tbl_company')->where('id','=',1)->first();
                    
                    $query=DB::table('tbl_production_order_header as header')->select('header.production_order','header.production_date','header.qty_to_produced','tbl_material_master.material_code','tbl_material_master.material_name','tbl_production_order_confirmation.produced_qty','tbl_unit_of_measurement.unit_notation')
                    ->leftjoin('tbl_production_order_confirmation','header.id','=','tbl_production_order_confirmation.header_id')
                    ->leftjoin('tbl_material_master','header.product','=','tbl_material_master.id')
                    ->leftjoin('tbl_unit_of_measurement','header.production_unit','=','tbl_unit_of_measurement.id');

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
                        $query->whereIn('header.product',$materialIds);
                    }
      
                     $production=$query->get();
                    
                    $pdfView = View::make('export.pdf.daily_production_sfg_pdf', ['production' => $production,'get_data' => $get_data]);

                    $pdf = PDF::loadHtml($pdfView);

                $pdf->setOptions(['isHtml5ParserEnabled' => true, 'isPhpEnabled' => true]);

                return $pdf->download('daily_production_sfg_pdf.pdf');
                
       }
       
      public function get_daily_production_sfg_export(Request $request)
       {
            
            return Excel::download(new DailyProductionSfgReportExport($request->material_name1,$request->from_date1,$request->to_date1), 'daily_production_sfg_export.xlsx');
  
       }
}
