<?php

namespace App\Http\Controllers;

use App\Models\ProcessaAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PrintAttendanceReportExport;
use PDF;
use Illuminate\Support\Facades\View;

class PrintAttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
          $employee=DB::table('hr_employees')->select('hr_employees.emp_id','hr_employees.emp_name','hr_employees.id')->get();
          if(count($employee)>0)
           {
             foreach($employee as $employee_data)
             {
               $all_employee[]=$employee_data->id;
             }
               $all_data=implode(",",$all_employee);
           }
           else
           {
               $all_data=0;
           }
          return view('Hr_payroll.print_attendance',compact('employee','all_data'));
        
    }

    
    public function get_shift_data_print($id,$month)
    {
            $currentYear = date('Y');
           
             $html = '';
 
               $holidays = DB::table('processa_attendances')
               ->select(
                   'process_attendance_details.date',
                   'process_attendance_details.days',
                   'process_attendance_details.First_half',
                   'process_attendance_details.Second_alf',
                   'process_attendance_details.header_id',
                   'hr_employees.emp_name',
                   'hr_employees.emp_id as emp_code',
                   'process_attendance_details.emp_id',
                   'processa_attendances.year',
                   'processa_attendances.id as head_id',
                   'process_attendance_details.id as p_id',
                   'processa_attendances.month'
               )
               ->leftJoin('process_attendance_details', 'processa_attendances.id', '=', 'process_attendance_details.header_id')
               ->leftJoin('hr_employees', 'process_attendance_details.emp_id', '=', 'hr_employees.id')
               ->whereYear('processa_attendances.created_at', $currentYear)
               ->where('processa_attendances.month', $month)
               ->whereIn('process_attendance_details.emp_id', explode(',', $id))
               ->where('process_attendance_details.status', 'post')
               ->orderBy('process_attendance_details.id', 'asc')
               ->groupBy('p_id')
               ->get();
           
          if(count($holidays)>0)
           {
            foreach($holidays as $key=>$holidays_data)
             {
              if ($holidays_data->First_half === "P") {
                $status = "Present";
            }
            if ($holidays_data->First_half === "A") {
                $status = "Absent";
            }
            if ($holidays_data->First_half === "L") {
                $status = "Leave";
            }
            if ($holidays_data->First_half === "H") {
                $status = "Holiday";
            }
        
            if ($holidays_data->Second_alf === "P") {
                $status1 = "Present";
            }
            if ($holidays_data->Second_alf === "A") {
                $status1 = "Absent";
            }
            if ($holidays_data->Second_alf === "L") {
                $status1 = "Leave";
            }
            if ($holidays_data->Second_alf === "H") {
                $status1 = "Holiday";
            }
        

                $html .= '
                
                <tr>
                    <td>
                    <input class="form-control" name="process_dates[]" id="process_id_'.$key.'" value='. $holidays_data->date .' readonly>
                    </td>
                    <td><input class="form-control" name="process_days[]" id="process_days_id'.$key.'" value='. $holidays_data->days .' readonly></td>
                    <td><input class="form-control" name="process_employee[]" id="process_employee_id'.$key.'" value='.$holidays_data->emp_code .'-'. $holidays_data->emp_name .' readonly><input class="form-control" name="process_employee_id[]" id="process_employee_idss'.$key.'" value='. $holidays_data->emp_id .' readonly type="hidden"></td>
                    <td>
                    <input class="form-control" type="text" name="process_first_half[]" id="process_first_half'.$key.'" value='.$status.' oninput="convertToUpperCase(this)" readonly></td>
                    <td><input class="form-control" type="text" name="process_second_half[]" id="process_second_half'.$key.'" value='. $status1.' oninput="convertToUpperCase(this)" readonly></td>
                </tr>';
             }
           }
         else
           {
            $html .= '
              <tr> <td colspan="5" style="color:red;">
                 No Data Found</td>
              </tr>';
           }

       $table = $html;
       return response($table);
       
    }
    
    public function get_shift_data_print_pdf(Request $request)
     {
              
               $currentYear = date('Y');
               $get_data =DB::table('tbl_company')->where('id','=',1)->first();
                
               $holidays = DB::table('processa_attendances')
               ->select(
                   'process_attendance_details.date',
                   'process_attendance_details.days',
                   'process_attendance_details.First_half',
                   'process_attendance_details.Second_alf',
                   'process_attendance_details.header_id',
                   'hr_employees.emp_name',
                   'hr_employees.emp_id as emp_code',
                   'process_attendance_details.emp_id',
                   'processa_attendances.year',
                   'processa_attendances.id as head_id',
                   'process_attendance_details.id as p_id',
                   'processa_attendances.month'
               )
               ->leftJoin('process_attendance_details', 'processa_attendances.id', '=', 'process_attendance_details.header_id')
               ->leftJoin('hr_employees', 'process_attendance_details.emp_id', '=', 'hr_employees.id')
               ->whereYear('processa_attendances.created_at', $currentYear)
               ->where('processa_attendances.month', $request->month2)
               ->whereIn('process_attendance_details.emp_id', explode(',', $request->employee_name2))
               ->where('process_attendance_details.status', 'post')
               ->orderBy('process_attendance_details.id', 'asc')
               ->groupBy('p_id')
               ->get();
              
               $pdfView = View::make('export.pdf.print_attendance_pdf', ['holidays' => $holidays,'get_data' => $get_data]);
 
              $pdf = PDF::loadHtml($pdfView);
 
              $pdf->setOptions(['isHtml5ParserEnabled' => true, 'isPhpEnabled' => true]);
 
              return $pdf->download('print_attendance_pdf.pdf');

     }

    public function print_attendance_report(Request $request)
	   {
		   return Excel::download(new PrintAttendanceReportExport($request->employee_name1,$request->month1), 'print_attendance_report.xlsx');
  
	   }	
}
