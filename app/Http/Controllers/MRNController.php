<?php

namespace App\Http\Controllers;

use App\Models\MRN;
use App\Models\MaterialMasterModel;
use App\Models\AssetDepartmentModel;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MRNReportExport; 
use DB;
use Illuminate\Http\Request;

class MRNController extends Controller
{
   
    public function index()
    {
         $departments =AssetDepartmentModel::all()->sortByDesc('id')->where('status', '=', 'active');
         $MaterialMasterModel =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');

         return view('Report.MRN_Issue_report_list',compact('departments','MaterialMasterModel'));
    }
 
    public function get_MRN_report($Material, $Department, $fromdate, $todate)
{
            $query = DB::table('tbl_issue_reservation_details')
            ->leftJoin('tbl_issue_reservation_header', 'tbl_issue_reservation_details.header_id', '=', 'tbl_issue_reservation_header.id')
            ->leftJoin('tbl_material_master', 'tbl_issue_reservation_details.material_id', '=', 'tbl_material_master.id')
            ->leftJoin('tbl_unit_of_measurement', 'tbl_issue_reservation_details.uom_id', '=', 'tbl_unit_of_measurement.id')
            ->select('tbl_issue_reservation_header.*', 'tbl_material_master.material_name', 'tbl_material_master.uom_id', 'tbl_material_master.unit_price','tbl_unit_of_measurement.unit_notation','tbl_issue_reservation_details.issue_qty');

            if (is_array($Material) && count($Material) > 0) {         
                $query->whereIn('tbl_issue_reservation_details.material_id', $Material);
            }
            if (is_array($Department) && count($Department) > 0) {         
                $query->whereIn('tbl_issue_reservation_header.department', $Department);
            }        
            if (!empty($fromdate) && !empty($todate)) {
                $query->whereBetween('tbl_issue_reservation_header.created_at', [$fromdate, $todate]);
            }
            $get_data = $query->get();

    $html = "<div class='panel panel-footer' style='overflow-x: auto; width: 100%;'>
            <table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'> 
                <thead class='bg-secondary text-white'> 	
                    <tr style='height: 56px; color: white; background-color: #00000f;'>
                        <th style='width:10%;' class='text-justify font-weight-bold text-left'>Issue No</th>
                        <th style='width:14%;' class='text-justify font-weight-bold text-left'>Issue Date</th>
                        <th style='width:12%;' class='text-justify font-weight-bold text-left'>Department</th>
                        <th style='width:25%;' class='text-justify font-weight-bold text-left'>Material Discription</th>
                        <th style='width:7%;' class='text-justify font-weight-bold text-left'>Unit</th>
                        <th style='width:7%;' class='text-justify font-weight-bold text-left'>Qty</th>
                        <th style='width:10%;' class='text-justify font-weight-bold text-right'>Unit Price</th>
                        <th style='width:8%;' class='text-justify font-weight-bold text-right'>Total Amount</th>   
                       
                    </tr>
                </thead>
                <tbody>";

    if ($get_data->isEmpty()) {
        $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='8' style='color:red;'>No Data Found </td></tr>";
    } else {
        foreach ($get_data as $data) {
            $total=$data->issue_qty*$data->unit_price;
            $formatted_total = number_format($total, 2, '.', ',');
            $html .= "<tr>
                        <td class='font-weight-bold text-left'>" . $data->issue_no . "</td>
                        <td class='font-weight-bold text-left'>" . $data->issue_date . "</td>
                        <td class='font-weight-bold text-left'>" . $data->department . "</td>
                        <td class='font-weight-bold text-left'>" . $data->material_name . "</td>
                        <td class='font-weight-bold text-left'>" . $data->unit_notation . "</td>
                        <td class='font-weight-bold text-left'>" . $data->issue_qty . "</td>
                        <td class='font-weight-bold text-right'>" . $data->unit_price . "</td>
                        <td class='font-weight-bold text-right'>" . $formatted_total . "</td>
                      </tr>";
        }
    }

    $html .= "</tbody></table></div>";

    $return['html'] = $html;
    echo json_encode($return);
    die;
}


    public function get_MRN_report_export(Request $request)
    {
       
        return Excel::download(new MRNReportExport($request->fromdate1,$request->todate1,$request->department1,$request->material1), 'MRNReport.xlsx');
    }

  
    public function show(MRN $mRN)
    {
        //
    }

    public function edit(MRN $mRN)
    {
        //
    }


    public function update(Request $request, MRN $mRN)
    {
        //
    }

  
    public function destroy(MRN $mRN)
    {
        //
    }
}
