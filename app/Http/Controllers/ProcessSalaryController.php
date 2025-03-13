<?php

namespace App\Http\Controllers;

use App\Models\ProcessSalary;
use App\Models\ProcessSalaryDetails;
use Illuminate\Http\Request;
use App\Models\ProcessaAttendance;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;
class ProcessSalaryController extends Controller
{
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
          return view('Hr_payroll.process_salary',compact('employee','all_data'));
        
    }

    public function get_process_salary_data($id,$month)
     {
              ini_set('memory_limit', '-1');
                $currentYear = date('Y');
                 
                $holidays = DB::table('processa_attendances')
                ->select(
                    'process_attendance_details.date',
                    'process_attendance_details.status',
                    'process_attendance_details.days',
                    'process_attendance_details.First_half',
                    'process_attendance_details.Second_alf',
                    'process_attendance_details.header_id',
                    'hr_employees.emp_name',
                    'hr_employees.emp_code',
                    'hr_employees.emp_id as emp_id_data',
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
                ->where('process_attendance_details.status', 'post')
                ->whereIn('process_attendance_details.emp_id', explode(',', $id))
                ->orderBy('process_attendance_details.id', 'asc')
                ->groupBy('p_id')
                ->get(); 
              
                $html = '';
              if(count($holidays)>0){
              
            foreach($holidays as $key=>$holidays_data)
             {
 
                $html .= '
                  
                <tr>
                    <td>
                      <input class="form-control process_id process_dates" name="process_dates[]" id="process_id_'.$key.'" value='. $holidays_data->date .' readonly>
                      <input class="form-control updated_id" name="updated_id[]" id="updated_id_'.$key.'" value='. $holidays_data->head_id .' type="hidden">
                      <input class="form-control details_id" name="details_id[]" id="details_id_'.$key.'" value='. $holidays_data->p_id .' type="hidden">
   
                    </td>
                    <td>
                      <input class="form-control process_days_id process_days" name="process_days[]" id="process_days_id_'.$key.'" value='. $holidays_data->days .' readonly>
                    </td>
                    <td>
                      <input class="form-control process_employee_id process_employee" name="process_employee[]" id="process_employee_id_'.$key.'" value='. $holidays_data->emp_id_data .'-'. $holidays_data->emp_name.' readonly><input class="form-control process_employee_idss process_employee_ids" name="process_employee_id[]" id="process_employee_idss_'.$key.'" value='. $holidays_data->emp_id .' readonly type="hidden">
                    </td>
                    <td>
                      
                        <select class="form-control process_first_half" name="process_first_half[]" id="process_first_half_'.$key.'">
                        <option '.((isset($holidays_data->First_half) && $holidays_data->First_half == "P") ? "selected" : "").' value="P">Present</option>
                        <option '.((isset($holidays_data->First_half) && $holidays_data->First_half == "A") ? "selected" : "").' value="A">Absent</option>
                        <option '.((isset($holidays_data->First_half) && $holidays_data->First_half == "L") ? "selected" : "").' value="L">Leave</option>
                        <option '.((isset($holidays_data->First_half) && $holidays_data->First_half == "H") ? "selected" : "").' value="H">Holiday</option>
                        </select>
                    </td>
                    <td>
                    
                        <select class="form-control process_second_half" name="process_second_half[]" id="process_second_half_'.$key.'">
                        <option '.((isset($holidays_data->Second_alf) && $holidays_data->Second_alf == "P") ? "selected" : "").' value="P">Present</option>
                        <option '.((isset($holidays_data->First_half) && $holidays_data->First_half == "A") ? "selected" : "").' value="A">Absent</option>
                        <option '.((isset($holidays_data->Second_alf) && $holidays_data->Second_alf == "L") ? "selected" : "").' value="L">Leave</option>
                        <option '.((isset($holidays_data->Second_alf) && $holidays_data->Second_alf == "H") ? "selected" : "").' value="H">Holiday</option>
                        </select>
                    </td>
                </tr>';

              }
            
             
            }
        $table = $html;
        return response($table);
        
     }
     
     public function store(Request $request)
      {
               
             ini_set('memory_limit', '-1');

             $process_second_half   = explode(',', $request['process_second_half']);
             $process_first_half    = explode(',', $request['process_first_half']);
             $process_employee_ids  = explode(',', $request['process_employee_ids']);
             $process_employee      = explode(',', $request['process_employee']);
             $process_days          = explode(',', $request['process_days']);
             $process_dates         = explode(',', $request['process_dates']); 
             $updated_id            = explode(',', $request['updated_id']);
             $details_id            = explode(',', $request['details_id']);
  
             DB::beginTransaction();
             try{

                $currentYear = date("Y");
                $current_date=Carbon::now();
                $currentMonth = $current_date->format('F');
                $currentMonthNumeric = $current_date->month;

                $user_id=Session::get("user_id");			
				$login_user = DB::table("tbl_user")
					->leftJoin("tbl_company", "tbl_user.company_id", "=", "tbl_company.id")
					->leftJoin("tbl_currency_type", "tbl_company.currency_id", "=", "tbl_currency_type.id")
					->select("tbl_user.id", "tbl_company.currency_id","tbl_currency_type.currency_notation","tbl_currency_type.id as currency_id","tbl_user.company_id")
					->where("tbl_user.id", "=", $user_id)
					->first();  
  
              if($currentMonthNumeric == $request->month_id) 
               {


                $countedValues = [];
                $totalmonthdays=30;
                // $totalworkingsdays=28;
                    foreach ($process_employee_ids as $employee_id) {
                        $countedValues[$employee_id] = ['A' => 0, 'L' => 0, 'P' => 0, 'H' => 0];
                    }
                    
                    foreach ($process_employee_ids as $key => $employee_id) {
                        $status = $process_first_half[$key];
                        $countedValues[$employee_id][$status]++;
                    }
                     
                    $process_employee_ids1 = array_map('intval', $process_employee_ids);
                    $process_employee_ids2 = array_unique($process_employee_ids1);
                    $uniqueArray = array_values($process_employee_ids2);
                    
                $emp_sallery=DB::table('tbl_employee_salaries_header as header')
                        ->select('header.emp_id','details.salary_type','details.amount','details.salary_description','earningdeductions.Description')
                        ->leftjoin('tbl_employee_salaries_details as details','header.id','=','details.header_id')
                        ->leftjoin('earningdeductions','details.salary_description','=','earningdeductions.id')
                        ->whereIn('header.emp_id',$uniqueArray)
                        ->where('header.emp_status','=','Active')
                        ->get();
                        
                if($emp_sallery->isNotEmpty()){

                   $organizedData = [];
      
                   foreach ($countedValues as $empId => $values) {
                            $A = $values['A'];
                            $L = $values['L'];
                            $P = $values['P'];
                            $H = $values['H'];
                       $organizedData[$empId] = $values;
                   }
                   $totalworkingsdays =( $P + $L + $H - $A );
                   $basic_sallery=[];
                   $advance_sallery=[];
                   $penality_sallery=[];
                   $accommodation_sallery=[];
                   $leave_without_pay_sallery=[];
                   $commission_sallery=[];
                   $transport_sallery=[];
                   $emp_id1=[];
                    foreach($emp_sallery as $key=> $emp_sallery_data)
                     {
                           $salary_description=$emp_sallery_data->salary_description;
                           $emp_id=$emp_sallery_data->emp_id;
                           $emp_id1[$emp_id]=$emp_sallery_data->emp_id;

                           if($salary_description=="1")
                            {
                                $basic_sallery[$emp_id]=$emp_sallery_data->amount;
                            }
                            if($salary_description=="2")
                            {
                                $advance_sallery[$emp_id]=$emp_sallery_data->amount;
                            }
                            if($salary_description=="3")
                            {
                                $penality_sallery[$emp_id]=$emp_sallery_data->amount;
                            }
                            if($salary_description=="4")
                            {
                                $accommodation_sallery[$emp_id]=$emp_sallery_data->amount;
                            }
                            if($salary_description=="5")
                            {
                                $leave_without_pay_sallery[$emp_id]=$emp_sallery_data->amount;
                            }
                            if($salary_description=="6")
                            {
                                $commission_sallery[$emp_id]=$emp_sallery_data->amount;
                            }
                            if($salary_description=="7")
                            {
                                $transport_sallery[$emp_id]=$emp_sallery_data->amount;
                            }
                         
                     }
                       
                    //  $totalDaysInMonth = Carbon::createFromDate($currentYear, $request->month_id)->daysInMonth; 
                    $SalaryPerDay=[];
                    $total_payment_days=[];
                    $totalearning=[];
                    $deduction=[];
                    $total_payment=[];
                    $total_payee=[];
                    // $total_local_servic_tax=[];
                    $employee=[];
                    $employer=[];
                    $total_tax_deducion=[];
                    $nffs=[];
                    $total_deduction=[];
                    $net_amount=[];
                    foreach($basic_sallery as $basic=> $basic_sallery_data)
                     {
                        $SalaryPerDay[$basic] = $basic_sallery_data / $totalmonthdays;
                        $total_payment_days[$basic]=$SalaryPerDay[$basic] * $totalworkingsdays;
                        $totalearning[$basic]=($total_payment_days[$basic] + $commission_sallery[$basic] + $accommodation_sallery[$basic]);
                        $deduction[$basic]=($penality_sallery[$basic] + $advance_sallery[$basic] );
                        $total_payment[$basic]=($totalearning[$basic] - $deduction[$basic]);
                        $total_payee[$basic]=$total_payment[$basic] * (10 / 100);

                        $total_local_servic_tax[$basic] = 0;

                        $tax_setup = DB::table('tax_setups')
                            ->select('tax_setups.Tax_Type', 'tax_setup_details.Lower_range', 'tax_setup_details.Upper_range', 'tax_setup_details.tax_amount')
                            ->leftJoin('tax_setup_details', 'tax_setups.id', '=', 'tax_setup_details.header_id')
                            ->where('tax_setups.status', '=', 'active')
                            ->get()
                            ->toArray();
                    
                        foreach ($tax_setup as $tax_setup_data) {
                            $tax_type = $tax_setup_data->Tax_Type;
                    
                            if ($tax_type == "Local Service Tax") {
                                $lower = $tax_setup_data->Lower_range;
                                $upper = $tax_setup_data->Upper_range;
                    
                                if ($basic_sallery_data >= $lower && $basic_sallery_data <= $upper) {
                                    $total_local_servic_tax[$basic] = $tax_setup_data->tax_amount;
                                }
                            }
                        }
                        $employee[$basic]=$total_payment[$basic] * (5 / 100);
                        $employer[$basic]=$total_payment[$basic] * (10 / 100);

                        $total_tax_deducion[$basic]=($total_payee[$basic] + $total_local_servic_tax[$basic] + $employee[$basic] + $employer[$basic]);
                        
                        $nffs[$basic]=($employee[$basic] + $employer[$basic]);
                        $total_deduction[$basic]=($deduction[$basic] + $total_tax_deducion[$basic]);
                        $net_amount[$basic]=($totalearning[$basic] - $total_deduction[$basic]);

                }   
  
                $attendance = DB::table("process_salaries")
                    ->leftJoin("process_salary_details", "process_salaries.id", "=", "process_salary_details.header_id")
                    ->where("process_salaries.month", $request->month_id)
                    ->whereIn("process_salary_details.emp_id", $process_employee_ids)
                    ->get();
               
                $newEmployees = array_diff(explode(",", $request->employee_id), $attendance->pluck('emp_id')->toArray());
                $newEmployees11 = array_diff($emp_id1, $attendance->pluck('emp_id')->toArray());

                 $intersection = array_intersect_key($newEmployees11, array_flip($newEmployees));
                 if (empty($newEmployees11))
                  {
                    $condition = false;
                  }
                else
                 {
                    $intersection = array_intersect_key($newEmployees11, array_flip($newEmployees));
                    $condition = count($intersection) === count($newEmployees11);
                 }
              
                if($condition==true)     
                {
                     
                    $data = [
                        "month"         => $request->month_id,
                        "emp_id"        => implode(",", $newEmployees11),
                        "company_id"    => $login_user->company_id,
                        "created_user"  => $user_id,
                        "created_at"    => $current_date,
                    ];
                   
                    $header = ProcessSalary::insertGetId($data);

                    if (count($process_dates) > 0) {
 
                        $details = [];
                        foreach ($newEmployees as $uniqueEmpId) {
                            $records = $emp_sallery->where('emp_id', $uniqueEmpId);
                            
                            if ($records->isNotEmpty()) {
                                $firstRecord = $records->first();
                                
                                $details[] = [
                                    "header_id"                => $header,
                                    "month"                    => $request->month_id,
                                    "emp_id"                   => $firstRecord->emp_id, 
                                    "total_month_days"         => $totalmonthdays,
                                    "total_working_days"       => $totalworkingsdays,
                                    "earning"                  => $SalaryPerDay[$firstRecord->emp_id],
                                    "basic_pay"                => $basic_sallery[$firstRecord->emp_id],
                                    "total_payment_days"       => $total_payment_days[$firstRecord->emp_id],
                                    "commission"               => $commission_sallery[$firstRecord->emp_id],
                                    "accommodation"            => $accommodation_sallery[$firstRecord->emp_id],
                                    "total_earning"            => $totalearning[$firstRecord->emp_id],
                                    "deduction"                => $deduction[$firstRecord->emp_id],
                                    "penalty"                  => $penality_sallery[$firstRecord->emp_id],
                                    "advance"                  => $advance_sallery[$firstRecord->emp_id],
                                    "total_payment"            => $total_payment[$firstRecord->emp_id],
                                    "total_payee"              => $total_payee[$firstRecord->emp_id],
                                    "total_local_service_tax"  => $total_local_servic_tax[$firstRecord->emp_id],
                                    "nssf"                     => $nffs[$firstRecord->emp_id],
                                    "employee_p"               => $employee[$firstRecord->emp_id],
                                    "employer"                 => $employer[$firstRecord->emp_id],
                                    "total_tax_deduction"      => $total_tax_deducion[$firstRecord->emp_id],
                                    "total_deduction"          => $total_deduction[$firstRecord->emp_id],
                                    "net_payment"              => $net_amount[$firstRecord->emp_id],
                                    "created_at"               => $current_date,
                                ];
                            }
                        }  
                    
                        if (!empty($details)) {
                            DB::table('process_salary_details')->insert($details);
                        }
                    }  

                    DB::commit();
                    return ajax_response(true, [], "", "Process Salary Uploaded Successfully", $this->success, "");
                }
                else 
                 {
                      
                    $attendance = DB::table("process_salaries")
                        ->where("process_salaries.month", $request->month_id)
                        ->whereNotExists(function ($query) {
                            $query->select(DB::raw(1))
                                ->from('process_salaries as pa')
                                ->whereColumn('pa.id', 'process_salaries.id')
                                ->where('pa.status', 'Post');
                        })
                        ->where(function ($query) {
                            $query->where('process_salaries.status', 'Pending')
                                ->orWhere('process_salaries.status', 'Update');
                        })
                        ->get();
                        $updatedHeaders = [];
                    if($attendance->isNotEmpty())
                     {      
                        if(count($attendance) > 0)
                         {
                            $empIdsToUpdate12 = explode(",",$request->employee_id);  
                            $recordsToUpdate12 = $attendance->filter(function ($record1) use ($empIdsToUpdate12) {
                                $recordEmpIds = explode(",", $record1->emp_id);
                                return count(array_intersect($recordEmpIds, $empIdsToUpdate12)) > 0;
                            });
                                if (count($recordsToUpdate12) > 0)
                                 {

                                    foreach ($recordsToUpdate12 as $key => $attendance_data)
                                     {
                                 
                                        $data = array(
                                            "month"         => $attendance_data->month,
                                            "emp_id"        => $attendance_data->emp_id,
                                            "company_id"    => $login_user->company_id,
                                            "created_user"  => $user_id,
                                            "updated_at"    => $current_date,
                                        );
                                       
                                        $header = ProcessSalary::where("id", $attendance_data->id)->update($data);
                                        $updatedHeaders[] = $attendance_data->id;
                                     }
                       
                                 }
                         }
                           
                        $attendance_details = DB::table("process_salary_details")
                            ->whereIn('header_id', $updatedHeaders)
                            ->where('process_salary_details.month',$request->month_id)
                            ->whereNotExists(function ($query) {
                                $query->select(DB::raw(1))
                                    ->from('process_salary_details as pa')
                                    ->whereColumn('pa.id', 'process_salary_details.id')
                                    ->where('pa.status', 'Post');
                            })
                            ->where(function ($query) {
                                $query->where('process_salary_details.status', 'Pending')
                                    ->orWhere('process_salary_details.status', 'Update');
                            })
                            ->get();
                         
                        if (count($attendance_details) > 0)
                         {
                                    $empIdsToUpdate = explode(",", $request->employee_id);
                                
                                    $recordsToUpdate = $attendance_details->filter(function ($record) use ($empIdsToUpdate) {
                                        return in_array($record->emp_id, $empIdsToUpdate);
                                    });
                           
                                    if (count($recordsToUpdate) > 0)
                                     {
                                        $details = [];

                                        foreach ($recordsToUpdate as $key => $attendance_details_data)
                                         {
                                            $details = array(
                                                 "status"       => "Pending",
                                                 "updated_at"   => $current_date,
                                            );
                                 
                                            DB::table('process_salary_details')
                                            ->where("id", $attendance_details_data->id)
                                            ->update($details);
                                         }
 
                                     }
                         }
            
                            DB::commit();
                            return ajax_response(true, [], "", "Process Salary Uploaded Successfully", $this->success,"");
        
                     }
                    else
                     {
                            DB::rollback();
                            return ajax_response(false, [], "", "Salary Of This Month Already Posted",'',"");
                     }
                }
                }
                else
                 {
                    DB::rollback();
                    return ajax_response(false, [], "", "Salary Of This Employee Not Created",'',"");
                 }

              }
             
              elseif ($currentMonthNumeric > $request->month_id) {
                $message = "Past Month Not Allowed";
                DB::rollback();
                return response()->json(['error' => $message ,'status'=>302]);
            } else {
                $message = "Future Month Not Allowed";
                DB::rollback();
                return response()->json(['error' => $message ,'status'=>302]);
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
