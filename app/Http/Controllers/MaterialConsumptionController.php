<?php

namespace App\Http\Controllers;

use App\Models\MaterialMasterModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MaterialConsumptionReportExport;
use PDF;
use App\Models\TypeModel;
use Illuminate\Support\Facades\View;

class MaterialConsumptionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
     {

        $material_type=TypeModel::whereIn('id',['2','1'])->where('status','=','active')
            ->orderBy('type', 'asc')->get();

        $production=DB::table('tbl_production_order_header as header')
            ->select('header.production_order','header.id')
            ->where('header.fg_status','=','Fg Confirmed')
            ->get();
       
          return view('Manufacturing.material_consumption',compact('material_type','production'));
        
     }
   
     public function get_material_data_based_type($id)
      {
          $material=MaterialMasterModel::whereIn('material_types_id',explode(",",$id))->where('status','=','active')
             ->orderBy('material_name', 'asc')->get();
              
              ?>
                
               <option value="<?= implode(',', $material->pluck('id')->toArray()) ?>">Select All</option>
               <?php
               foreach ($material as $material_data) {
               ?>
               <option value="<?= $material_data->id ?>"><?= $material_data->material_code ?> - <?= $material_data->material_name ?></option>
               <?php
               }
      }

      public function get_material_consumption($from_date,$to_date,$material_type,$material,$production)
      {
          if($material_type=='2'){
                $query = DB::table('tbl_production_order_header as header')
                    ->select(
                        'header.production_order',
                        'header.production_date',
                        'tbl_material_master.material_code',
                        'tbl_material_master.material_name',
                        'tbl_unit_of_measurement.unit_notation',
                        DB::raw('SUM(details.consumed_qty) as consumed_qty')
                    )
                    ->leftJoin('tbl_production_order_material_details as details', 'header.id', '=', 'details.header_id')
                    ->leftJoin('tbl_material_master', 'details.material_description', '=', 'tbl_material_master.id')
                    ->leftJoin('tbl_unit_of_measurement', 'details.uom', '=', 'tbl_unit_of_measurement.id')
                    ->where('header.fg_status','=','Fg Confirmed');
                
                    if ($from_date) {
                        $query->whereDate('header.created_at', '>=', $from_date);
                    }
                    if ($to_date) {
                        $query->whereDate('header.created_at', '<=', $to_date);
                    }
                    if ($production) {
                        $productionIds = explode(",", $production);
                        $query->whereIn('header.id', $productionIds);
                    }
                    if ($material) {
                        $materialIds = explode(",", $material);
                        $query->whereIn('details.material_description', $materialIds);
                    }
                    if ($material_type) {
                        $material_typeIds = explode(",", $material_type);
                        $query->whereIn('tbl_material_master.material_types_id', $material_typeIds);
                    }
                    
                  $production = $query->groupBy('details.material_description')->get();
     
                }   
          else if($material_type=='1'){
                    $query = DB::table('tbl_production_order_header as header')
                    ->select(
                        'header.production_order',
                        'header.production_date',
                        'tbl_material_master.material_code',
                        'tbl_material_master.material_name',
                        'tbl_unit_of_measurement.unit_notation',DB::raw('SUM(tbl_popup_material_details.qty) as consumed_qty')
                    )
                    ->leftJoin('tbl_fg_header', 'header.id', '=', 'tbl_fg_header.production_id')
                    ->leftJoin('tbl_fg_details', 'tbl_fg_header.id', '=', 'tbl_fg_details.header_id')
                    ->leftJoin('tbl_popup_material_details', 'tbl_fg_details.id', '=', 'tbl_popup_material_details.header_id')
                    ->leftJoin('tbl_material_master', 'tbl_popup_material_details.material_id', '=', 'tbl_material_master.id')
                    ->leftJoin('tbl_unit_of_measurement', 'tbl_popup_material_details.uom_id', '=', 'tbl_unit_of_measurement.id')
                    ->where('header.fg_status','=','Fg Confirmed');
                    if ($from_date) {
                        $query->whereDate('header.created_at', '>=', $from_date);
                    }
                    if ($to_date) {
                        $query->whereDate('header.created_at', '<=', $to_date);
                    }
                    if ($production) {
                        $productionIds = explode(",", $production);
                        $query->whereIn('header.id', $productionIds);
                    }
                    if ($material) {
                        $materialIds = explode(",", $material);
                        $query->whereIn('tbl_popup_material_details.material_id', $materialIds);
                    }
                    if ($material_type) {
                        $material_typeIds = explode(",", $material_type);
                        $query->whereIn('tbl_material_master.material_types_id', $material_typeIds);
                    }
                    
                $production = $query->groupBy('tbl_popup_material_details.material_id')->get();
                
          }
 
          $html = "<table class='table table-bordered'>
          <thead>
              <th>Production Number</th>
              <th>Production Date</th>
              <th>Material</th>
              <th>Unit</th>
              <th>Total Consumed Qty</th>
          </thead>
          <tbody>";

      if($production->isEmpty())
          {
          $html .= "<tr> <td colspan='5' style='color:red;'>No Data Found</td> </tr>";
          }
      else
          {
          foreach ($production as $production_data)
          {
              
              $html .= "<tr>
                          <td style='text-align:left;'>".$production_data->production_order."</td>
                          <td style='text-align:left;'>".date('d-m-Y', strtotime($production_data->production_date))."</td>
                          <td style='text-align:left;'>".$production_data->material_code." - ".$production_data->material_name."</td>
                          <td style='text-align:right;'>".$production_data->unit_notation."</td>
                          <td style='text-align:right;'>".number_format($production_data->consumed_qty, 2)."</td>
                          
                      </tr>";
          }
          }
          $html .= "</tbody></table>";
      
          return response()->json(['html' => $html]);

      }
       
      public function get_material_consumption_export(Request $request)
       {
            
            return Excel::download(new MaterialConsumptionReportExport($request->material_name1,$request->material_type1,$request->from_date1,$request->to_date1,$request->production1), 'material_consumption_export.xlsx');
  
       }
}
