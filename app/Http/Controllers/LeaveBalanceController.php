<?php
namespace App\Http\Controllers;
use App\Models\TaxSetup;
use App\Models\TaxSetup_details;
use Illuminate\Http\Request;
use App\Models\ManageCodeModel;
use App\Models\CustomerModel;
use App\Models\UserModel;
use App\Models\LoginDetailsModels;
use App\Models\HolydayCalendar;
use App\Models\Hr_employees;
use App\Models\Leave_type;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;

class LeaveBalanceController extends Controller
{
    public function list(Request $request)
	   { 
		    $role=login_role_info();
        $employee=Hr_employees::select('id','emp_code','emp_name','emp_id')->get();            
        $leave_type=Leave_type::select('id','Leave_Code','Leave_Type')->get();            
       
		    return view('Hr_payroll.leave_balance_list',compact('employee','leave_type'));
	   }

    public function get_employee_name($id)
     {
      $employee = DB::table('hr_employees')
      ->leftjoin('designations', 'hr_employees.position', '=', 'designations.id')
      ->where('hr_employees.id', $id)
      ->select('hr_employees.emp_name', 'designations.name as designation_name')
      ->first();
  if ($employee) {
      return response()->json(['employee_name' => $employee->emp_name, 'designation_name' => $employee->designation_name]);
  } else {
      return response()->json(['error' => 'Employee not found'], 404);
     } 
	    
}
public function leave_balence_filter($employee_id,$leave_type,$from_date,$to_date)
{

   $employee = DB::table('leaveapplication__selves')
   ->leftjoin('hr_employees', 'leaveapplication__selves.Employee_Id', '=', 'hr_employees.id')
   ->leftjoin('leave_types', 'leaveapplication__selves.Leave_Type', '=', 'leave_types.id')
   ->select(
       'leaveapplication__selves.Application_Code', 
       'leaveapplication__selves.Application_Date', 
       'leaveapplication__selves.Employee_Name', 
       'leaveapplication__selves.Position', 
       'leaveapplication__selves.Balance_Leave', 
       'hr_employees.emp_name',     
       'leave_types.Leave_Type as letype'        
   )
   ->where('leaveapplication__selves.Employee_Id', $employee_id)
   ->where('leaveapplication__selves.Leave_Type', $leave_type)
   ->whereBetween(DB::raw('DATE(leaveapplication__selves.created_at)'), [$from_date, $to_date])
   ->get();            

if ($employee->isEmpty()) {
   return response()->json(['found' => false, 'message' => 'No data ']);
}

return response()->json(['found' => true, 'employee' => $employee]);


}
}
