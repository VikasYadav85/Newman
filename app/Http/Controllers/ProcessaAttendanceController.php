<?php

namespace App\Http\Controllers;

use App\Models\ProcessaAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\Redirect;
class ProcessaAttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
          $employee=DB::table('hr_employees')
                   ->select('hr_employees.emp_id','hr_employees.emp_name','hr_employees.id')
                   ->where('hr_employees.status','active')
                   ->get();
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
          return view('Hr_payroll.process_attendance',compact('employee','all_data'));
        
    }

    public function get_shift_data($id,$month)
     {
              ini_set('memory_limit', '-1');
                $currentYear = date('Y');
                
                $numDaysInMonth = Carbon::create($currentYear, $month)->daysInMonth;
                $dates = [];

                // Generate dates and day names for the given month and year
                for ($day = 1; $day <= $numDaysInMonth; $day++) {
                    $date = Carbon::create($currentYear, $month, $day);
                    $dates[] = [
                        'date' => $date->format('Y-m-d'),
                        'dayName' => $date->format('l'), // Retrieve day name (e.g., Monday, Tuesday)
                    ];
                }

                $employee=DB::table('hr_employees')
                        ->select('hr_employees.emp_code','hr_employees.emp_name','hr_employees.id')
                        ->whereIn('hr_employees.id',explode(',',$id))
                        ->where('hr_employees.status','active')
                        ->get();

                $html = '';
       foreach($employee as $key1=>$employee_data)
        {
        foreach ($dates as $key=>$dateData)
         {
            $isHoliday = false;

            $holidays = DB::table('tbl_holyday_calendars')
                ->leftJoin('tbl_holyday_calendars_details', 'tbl_holyday_calendars.id', '=', 'tbl_holyday_calendars_details.header_id')
                ->whereYear('tbl_holyday_calendars_details.created_at', $currentYear)
                ->whereMonth('tbl_holyday_calendars_details.created_at', $month)
                ->get();

            foreach ($holidays as $holiday)
             {
                if ($dateData['date'] == date("Y-m-d", strtotime($holiday->holiday_day)))
                 {
                    $isHoliday = true;
                    break;
                 }
             }

            $leaves = DB::table('leave_applications')
                ->select('leave_applications.start_date','leave_applications.end_date')
                ->leftJoin('hr_employees', 'leave_applications.employee_id', '=', 'hr_employees.id')
                ->whereYear('leave_applications.start_date', $currentYear)
                ->whereMonth('leave_applications.start_date', $month)
                ->where('leave_applications.employee_id',$employee_data->id)
                ->get();

            $isLeave = false;
            $dayStatus = '';

            foreach ($leaves as $leave)
             {
                if ($dateData['date'] >= $leave->start_date && $dateData['date'] <= $leave->end_date)
                 {
                    $isLeave = true;
                    $dayStatus = 'L';  
                    break;
                 }
             }

            if (!$isLeave && !$isHoliday)
             {
                $dayStatus = 'P';
             }
            elseif ($isHoliday)
             {
                $dayStatus = 'H';
             }
 
            $shift_data = DB::table('tbl_shift_schedule')
                ->leftJoin('tbl_shift_schedule_day', 'tbl_shift_schedule.id', '=', 'tbl_shift_schedule_day.shift_id')
                ->where('tbl_shift_schedule.id','=',' 2')
                ->where('tbl_shift_schedule_day.active','=','1')
                ->get();

            $day_name=false;
               foreach($shift_data as $shift_data_get)
                {
                    if ($dateData['dayName'] == $shift_data_get->days)
                     {
                        $day_name = true;
                        break;
                     }
                }
               if ($day_name) 
                {
                        $html .= '
                        <tr>
                            <td><input class="form-control" name="process_dates[]" id="process_id_'.$key.'" value='. date("d-m-Y", strtotime($dateData['date'])) .' readonly></td>
                            <td><input class="form-control" name="process_days[]" id="process_days_id'.$key.'" value='. $dateData['dayName'] .' readonly></td>
                            <td><input class="form-control" name="process_employee[]" id="process_employee_id'.$key.'" value='. $employee_data->emp_name .' readonly><input class="form-control" name="process_employee_id[]" id="process_employee_idss'.$key.'" value='. $employee_data->id .' readonly type="hidden"></td>
                            <td><input class="form-control" name="process_first_half[]" id="process_first_half'.$key.'" value='. $dayStatus .' readonly></td>
                            <td><input class="form-control" name="process_second_half[]" id="process_second_half'.$key.'" value='. $dayStatus .' readonly></td>
                        </tr>';
                }
            }
         }
        $table = $html;
        return response($table);
        
     }
     
     public function store(Request $request)
      {
             ini_set('memory_limit', '-1');
             DB::beginTransaction();
             try{

                $currentYear = date("Y");
                $current_date=Carbon::now();

                $currentDate = Carbon::now();
                $currentMonth = $current_date->format('F');
                $currentMonthNumeric = $current_date->month;
                // dd($currentMonth,$currentMonthNumeric,$request->month);
                $user_id=Session::get("user_id");			
				$login_user = DB::table("tbl_user")
					->leftJoin("tbl_company", "tbl_user.company_id", "=", "tbl_company.id")
					->leftJoin("tbl_currency_type", "tbl_company.currency_id", "=", "tbl_currency_type.id")
					->select("tbl_user.id", "tbl_company.currency_id","tbl_currency_type.currency_notation","tbl_currency_type.id as currency_id","tbl_user.company_id")
					->where("tbl_user.id", "=", $user_id)
					->first(); 
 
                $attendance = DB::table("processa_attendances")
                    ->leftJoin("process_attendance_details", "processa_attendances.id", "=", "process_attendance_details.header_id")
                    ->where("processa_attendances.month", $request->month)
                    // ->where("process_attendance_details.status", '<>', 'post')
                    ->whereIn("process_attendance_details.emp_id", explode(",", $request->employee_name))
                    ->get();
                $newEmployees = array_diff(explode(",", $request->employee_name), $attendance->pluck('emp_id')->toArray());
                $newEmployees1 = array_diff($request->process_employee_id, $attendance->pluck('emp_id')->toArray());
                   
              if($currentMonthNumeric == $request->month) 
               {
                 
                // if(count($attendance)>0)
                // {
                if(!empty($newEmployees)) 
                {
                   
                    $data = [
                        "month"         => $request->month,
                        "emp_id"        => implode(",", $newEmployees),
                        "year"          => $currentYear,
                        "status"        => "pending",
                        "company_id"    => $login_user->company_id,
                        "created_user"  => $user_id,
                        "created_at"    => $current_date,
                    ];

                    $header = DB::table("processa_attendances")->insertGetId($data);
                
                    if (count($request->process_dates) > 0)
                     {
                        $newEmployees2 = array_diff($newEmployees1, $request->process_dates);
                        $newEmployees3 = array_intersect_key($newEmployees1, $request->process_dates);
                        foreach($newEmployees2 as $key => $n)
                         {
                    
                            if(isset($newEmployees2) && isset($newEmployees3))
                             {
                                $details = [
                                    "header_id"    => $header,
                                    "emp_id"       => $newEmployees1[$key],
                                    "date"         => $request->process_dates[$key],
                                    "days"         => $request->process_days[$key],
                                    "First_half"   => $request->process_first_half[$key],
                                    "Second_alf"   => $request->process_second_half[$key],
                                    "status"       => "pending",
                                    "created_at"   => $current_date,
                                ];
                             }
                            DB::table("process_attendance_details")->insert($details);
                         }
                     }

                    DB::commit();
                    return ajax_response(true, [], "", "Process Attendance Uploaded Successfully", $this->success, "");
                }
                else 
                 {
                      
                    $attendance = DB::table("processa_attendances")
                        ->where("processa_attendances.month", $request->month)
                        ->whereNotExists(function ($query) {
                            $query->select(DB::raw(1))
                                ->from('processa_attendances as pa')
                                ->whereColumn('pa.id', 'processa_attendances.id')
                                ->where('pa.status', 'post');
                        })
                        ->where(function ($query) {
                            $query->where('processa_attendances.status', 'pending')
                                ->orWhere('processa_attendances.status', 'update');
                        })
                        ->get();
                     
                    if($attendance->isNotEmpty())
                    {      
                   if(count($attendance) > 0)
                   {
                    $empIdsToUpdate12 = explode(",",$request->employee_name);  
                  
                    $recordsToUpdate12 = $attendance->filter(function ($record1) use ($empIdsToUpdate12) {
                        return in_array($record1->emp_id, $empIdsToUpdate12);
                    });
                    if (count($recordsToUpdate12) > 0)
                    {
                    foreach ($recordsToUpdate12 as $key => $attendance_data) {
                        $data = array(
                            "month"         => $attendance_data->month,
                            "emp_id"        => $attendance_data->emp_id,
                            "year"          => $currentYear,
                            "status"        => "pending",
                            "company_id"    => $login_user->company_id,
                            "updated_user"  => $user_id,
                            "updated_at"    => $current_date,
                        );

                        $header = DB::table("processa_attendances")
                            ->where("id", $attendance_data->id)
                            ->update($data);
                    }
                 }
                }
                
                $attendance_details = DB::table("process_attendance_details")
                ->whereMonth(DB::raw("STR_TO_DATE(process_attendance_details.date, '%d-%m-%Y')"), $request->month)
                ->whereNotExists(function ($query){
                    $query->select(DB::raw('process_attendance_details.header_id', 'process_attendance_details.status'))
                        ->from('process_attendance_details')
                        ->where('process_attendance_details.status', 'post');
                })
                ->where(function ($query) {
                    $query->where('process_attendance_details.status', 'pending')
                        ->orWhere('process_attendance_details.status', 'update');
                })
                ->get();
            
            if (count($attendance_details) > 0){
                $empIdsToUpdate = explode(",", $request->employee_name);
            
                $recordsToUpdate = $attendance_details->filter(function ($record) use ($empIdsToUpdate) {
                    return in_array($record->emp_id, $empIdsToUpdate);
                });
            
                if (count($recordsToUpdate) > 0) {
                    foreach ($recordsToUpdate as $key => $attendance_details_data) {
                        $details = [
                            "header_id"     => $attendance_details_data->header_id,
                            "emp_id"        => $attendance_details_data->emp_id,
                            "date"          => $attendance_details_data->date,
                            "days"          => $attendance_details_data->days,
                            // "First_half"    => $request->process_first_half[$key],
                            // "Second_alf"    => $request->process_second_half[$key],
                            "First_half"    => $attendance_details_data->First_half,
                            "Second_alf"    => $attendance_details_data->Second_alf,
                            "status"        => "pending",
                            "updated_at"    => $current_date,
                        ];
            
                        DB::table("process_attendance_details")
                            ->where("process_attendance_details.id", $attendance_details_data->id)
                            ->update($details);
                    }
                }
              }
           

 
                    DB::commit();
                    return ajax_response(true, [], "", "Process Attendance Uploaded Successfully", $this->success,"");
 
                }
                else
                {
                   DB::rollback();
                   return ajax_response(false, [], "", "Attendance Of This Month Already Posted",'',"");
                }
                }
                
              }
            
            else
             {
                DB::rollback();
                return redirect()->back()->with('error', 'Future Month Not Allowed')->status(400);
             }
            
            }
            catch(\Exception $exception){
                
                 DB::rollback();
                 return ajax_response(false, [], "", "Oops!!! Something went wrong, please try again ","","");

            }
            catch (\Throwable $exception) {
						 
                DB::rollback();
             
                return ajax_response(false, [], "", "Oops!!! Something went wrong, please try again ","","");
            }
    }
}
