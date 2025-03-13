<?php

namespace App\Http\Controllers;

use App\Models\ProcessaAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;

class PostAttendanceController extends Controller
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
          return view('Hr_payroll.post_attendance',compact('employee','all_data'));
        
    }

    
    public function get_shift_data_post($id,$month)
     {
             ini_set('memory_limit', '-1');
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
                // ->where('process_attendance_details.status', 'update')
                ->orderBy('process_attendance_details.id', 'asc')
                ->groupBy('p_id')
                ->get();
              
           if(count($holidays)>0)
            {
              $hasHoliday = false;
            foreach($holidays as $key=>$holidays_data)
             {
                $holidays_detail = DB::table('process_attendance_details')
                  ->select('process_attendance_details.status')
                  ->whereNotExists(function ($query) {
                    $query->select(DB::raw(1))
                        ->from('process_attendance_details as pad')
                        ->whereColumn('pad.header_id', 'process_attendance_details.header_id')
                        ->where('pad.status', 'post');
                   })
                  ->where(function ($query) {
                    $query->where('process_attendance_details.status', 'pending')
                        ->orWhere('process_attendance_details.status', 'update');
                  })
                  ->whereMonth('process_attendance_details.created_at', $holidays_data->month)
                  ->orderBy('process_attendance_details.id', 'asc')
                  ->get();
                
              if(count($holidays_detail)>0){

                $html .= '
                    <input class="form-control updated_id" name="updated_id[]" id="updated_id_'.$key.'" value='. $holidays_data->head_id .' type="hidden">
                    <input class="form-control details_id" name="details_id[]" id="details_id_'.$key.'" value='. $holidays_data->p_id .' type="hidden">

                <tr>
                    <td>
                    <input class="form-control process_dates" name="process_dates[]" id="process_id_'.$key.'" value='. $holidays_data->date .' readonly>
                    </td>
                    <td><input class="form-control process_days" name="process_days[]" id="process_days_id'.$key.'" value='. $holidays_data->days .' readonly></td>
                    <td><input class="form-control process_employee" name="process_employee[]" id="process_employee_id'.$key.'" value='. $holidays_data->emp_name .' readonly><input class="form-control process_employee_ids" name="process_employee_id[]" id="process_employee_idss'.$key.'" value='. $holidays_data->emp_id .' readonly type="hidden"></td>
                    <td>
                    <input class="form-control process_first_half" type="text" name="process_first_half[]" id="process_first_half'.$key.'" value='. ucfirst($holidays_data->First_half) .' readonly></td>
                    <td><input class="form-control process_second_half" type="text" name="process_second_half[]" id="process_second_half'.$key.'" value='. ucfirst($holidays_data->Second_alf) .' readonly></td>
                </tr>';

              }
              else
               {
                   
                if (!$hasHoliday) {
                  $html .= 4;
                  $hasHoliday = true;  
              }  
               }  

             }
            }
          else
            {
            $html .= '0';
            }
        $table = $html;
        return response($table);
        
     }
     
   public function store(Request $request)
     {
     
          ini_set('memory_limit', '-1');
           $process_second_half = explode(',', $request['process_second_half']);
           $process_first_half = explode(',', $request['process_first_half']);
           $process_employee_ids = explode(',', $request['process_employee_ids']);
           $process_employee = explode(',', $request['process_employee']);
           $process_days = explode(',', $request['process_days']);
           $process_dates = explode(',', $request['process_dates']); 
           $updated_id = explode(',', $request['updated_id']);
           $details_ids = explode(',', $request['details_id']);
               DB::beginTransaction();
        try{
 
                $currentYear = date("Y");
                $current_date=Carbon::now();
                $current_date = Carbon::now();
                $exact_date = $current_date->toDateString();
 
                $currentMonth = $current_date->format('F');
                $currentMonthNumeric = $current_date->month;
                // $currentYear = date("Y");
                $current_date=Carbon::now();
                $user_id=Session::get("user_id");			
			        	$login_user = DB::table("tbl_user")
                  ->leftJoin("tbl_company", "tbl_user.company_id", "=", "tbl_company.id")
                  ->leftJoin("tbl_currency_type", "tbl_company.currency_id", "=", "tbl_currency_type.id")
                  ->select("tbl_user.id", "tbl_company.currency_id","tbl_currency_type.currency_notation","tbl_currency_type.id as currency_id","tbl_user.company_id")
                  ->where("tbl_user.id", "=", $user_id)
                  ->get()->first();

             if($currentMonthNumeric == $request->month_id) 
              {
                 $attendance = DB::table("processa_attendances")
                      ->whereIn("processa_attendances.id", $updated_id)
                      ->where("processa_attendances.month", $request->month_id)
                      ->where("processa_attendances.status","=", "update")
                      ->get(); 
                 
                  $attendance12 = DB::table("processa_attendances")
                    ->leftJoin("process_attendance_details", "processa_attendances.id", "=", "process_attendance_details.header_id")
                    ->where("processa_attendances.month", $request->month_id)
                    ->where("processa_attendances.status","=", "update")
                    ->where("process_attendance_details.status","=","update")
                    ->whereIn("process_attendance_details.emp_id", explode(",", $request->employee_id))
                    ->get();
                   
                  $count=count($attendance12);
                 
                 if($request->updated_id !== null || $request->updated_id !== "null")
                  {
                    
                
                if(count($attendance)>0) 
                 {
                  
                 foreach($attendance as $key => $attendance_data)
                  {
                     
                        $data=array(
                            "month"           =>  $attendance_data->month,
                            "emp_id"          =>  $attendance_data->emp_id,
                            "year"            =>  $currentYear,
                            "status"          =>  "post",
                            "company_id"      =>  $login_user->company_id,
                            "updated_user"    =>  $user_id,
                            "updated_at"      =>  $current_date,
                        );
                     $header=DB::table("processa_attendances")->where("processa_attendances.id", $attendance_data->id)->update($data);
                    
                  }
                }

                  $attendance_details = DB::table("process_attendance_details")
                    ->whereIn("process_attendance_details.id",explode(",",$request['details_id']))
                    ->get();
                
              if(count($attendance_details)>0)
               {
                  foreach($attendance_details as $key => $attendance_details_data)
                  {

                      $details=array(
                          "header_id"           =>  $attendance_details_data->header_id,
                          "emp_id"              =>  $attendance_details_data->emp_id,
                          "date"                =>  $attendance_details_data->date,
                          "days"                =>  $attendance_details_data->days, 
                          "First_half"          =>   $process_first_half[$key],
                          "Second_alf"          =>  $process_second_half[$key],
                          "status"              =>  "post",
                          "updated_at"          =>  $current_date,
                      );
                 
                      DB::table("process_attendance_details")->where("process_attendance_details.id", $attendance_details_data->id)->update($details);

                  }
               } 

                 DB::Commit();
                 return ajax_response(true, [],""," Post Attendance Uploaded Successfully", $this->success);
                 
                }
                else
                {
                   DB::rollback();
                   return ajax_response(false, [], "", "Attendance Of This Month Not Updated",'',"");
                }
              }
              else 
              {
                  
                  DB::rollback();
                  return redirect()->back()->with('error', 'Future Month Not Allowed')->status(400);

              }
              
        }
            catch(\Exception $exception)
           {
                 DB::rollback();
                 return ajax_response(false, [], "", "Oops!!! Something went wrong, please try again: ","");

            }
            catch (\Throwable $exception) 
            {
                DB::rollback();
                return ajax_response(false, [], "", "Oops!!! Something went wrong, please try again: ","");
            }
     }
}
