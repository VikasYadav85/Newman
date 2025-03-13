<?php

namespace App\Http\Controllers;

use App\Models\SalesmanAttendance;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SalesmanAttendanceReportExport; 
use App\Models\Salesman;
use DB;
use App\Models\AssetDepartmentModel;
class SalesmanAttendanceController extends Controller
{
    public function index()
    {
         $departments =AssetDepartmentModel::all()->sortByDesc('id')->where('status', '=', 'active');
         $MaterialMasterModel =DB::table('tbl_salesman')->where('status', '=', 'active')->orderBy('id','desc')->get();

         return view('Report.Salesman_Attendance_report_list',compact('departments','MaterialMasterModel'));
    }
    public function get_Salesman_Attendance( $salesman, $fromdate, $todate)
    {
      ;
                $query = DB::table('tbl_saleman_attendance')
                ->leftJoin('tbl_salesman', 'tbl_saleman_attendance.salesman_id', '=', 'tbl_salesman.id')
                ->select('tbl_saleman_attendance.*','tbl_salesman.salesman_name','tbl_salesman.salesman_code');
    
                if (!empty($salesman)) { 
                        
                    $query->where('tbl_saleman_attendance.salesman_id', $salesman);
                }
                
                     
                if (!empty($fromdate) && !empty($todate)) {
                    $query->whereBetween('tbl_saleman_attendance.created_at', [$fromdate, $todate]);
                }
                $get_data = $query->get();

        $html = "<div class='panel panel-footer' style='overflow-x: auto; width: 100%;'>
                <table style='width:100%;' id='example' class='table table-hover table-striped table-bordered'> 
                    <thead class='bg-secondary text-white'> 	
                        <tr style='height: 56px; color: white; background-color: #00000f;'>
                            <th style='width:10%;' class='text-justify font-weight-bold text-left'>Check In Date</th>
                            <th style='width:14%;' class='text-justify font-weight-bold text-left'>Check In Time</th>
                            <th style='width:12%;' class='text-justify font-weight-bold text-left'>Check Out Time</th>
                            <th style='width:25%;' class='text-justify font-weight-bold text-left'>Salesman</th>
                            <th style='width:7%;' class='text-justify font-weight-bold text-left'>Check In Map</th>
                            <th style='width:7%;' class='text-justify font-weight-bold text-left'>Check In Map</th>
                        </tr>
                    </thead>
                    <tbody>";
    
        if ($get_data->isEmpty()) {
            $html .= "<tr style='background-color: #fff;'><td id='no_data' colspan='8' style='color:red;'>No Data Found </td></tr>";
        } else {
            foreach ($get_data as $data) {
                $html .= "<tr>
                            <td class='font-weight-bold text-left'>" . $data->date . "</td>
                            <td class='font-weight-bold text-left'>" . $data->check_in_time . "</td>
                            <td class='font-weight-bold text-left'>" . $data->check_out_time . "</td>
                            <td class='font-weight-bold text-left'>" . $data->salesman_code . ' - '. $data->salesman_name . "</td>
                            <td class='font-weight-bold text-left'><a class='myMap' data-lat='" . $data->lat . "' data-lng='" . $data->long . "'><i class='fas fa-map-marker-alt map' data-toggle='modal' data-target='#myModal' style='font-size:35px;color:green'></i></a></td>
                            <td class='font-weight-bold text-left'></td>
                        </tr>";
            }
              
        }
    
        $html .= "</tbody></table></div>";
    
        $return['html'] = $html;
        echo json_encode($return);
        die;
    }
    
    
        public function SalesmanAttendanceReportExport(Request $request)
        {
           
            return Excel::download(new SalesmanAttendanceReportExport($request->fromdate1,$request->todate1,$request->department1,$request->material1), 'MRNReport.xlsx');
        }
}
