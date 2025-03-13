<?php

namespace App\Http\Controllers;
 
use App\Models\Leavehistory;
use App\Models\LeaveApplication;
use App\Models\ManageCodeModel;
use App\Models\Leave_type;
use App\Models\Hr_employees;
// use App\Models\Designation;
use Session;
use Yajra\Datatables\Datatables;

use Illuminate\Http\Request;
// use App\Models\HRdepartment;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;

class LeaveApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function list()
    { 
        $leave_type=Leave_type::get();
        $hr_employees=DB::table('hr_employees')->get();
        $get_data = DB::table('leaveapplication__selves')
           ->select('leaveapplication__selves.*')->orderBy('id', 'DESC')->get();
        $get_data = DB::table('leave_applications')
        ->leftjoin('leave_types','leave_applications.leave_type','leave_types.id')
         ->select('leave_applications.*','leave_types.Leave_Type as l_type')->orderBy('id', 'DESC')->get();
        // dd($get_data);
        return view('Hr_payroll.leave_application_list',compact('get_data','leave_type','hr_employees'));
    }




    public function leave_application_list_ajax(Request $request)
    {
		$current_date = date("Y-m-d");

if ($request->ajax()) {
    $get_data = DB::table('leave_applications')
        ->leftjoin('leave_types', 'leave_applications.leave_type', 'leave_types.id')
        ->leftjoin('hr_employees', 'leave_applications.employee_id', 'hr_employees.id')
        ->select('leave_applications.*', 'leave_types.Leave_Type', 'hr_employees.emp_id');

    if (empty(array_filter($request->all()))) {
        // No filters provided, apply default filter for current date
        $get_data->whereBetween('Start_Date', [$current_date, $current_date]);
    }

    if ($request->filled('leave_type')) {
        $get_data->where('leave_applications.leave_type', $request->leave_type);
    }

    if ($request->filled('hr_employees')) {
        $get_data->where('leave_applications.employee_id', $request->hr_employees);
    }

    if ($request->filled('fromdates') && $request->filled('todates')) {
        $fromDate = $request->get('fromdates');
        $toDate = $request->get('todates');

        $get_data->whereBetween('Start_Date', [$fromDate, $toDate])
                 ->whereBetween('End_Date', [$fromDate, $toDate]);
    }

    $get_filtered_datas = $get_data->get()->all();
    // dd($get_filtered_datas);


        
			   $stock_requests=array();
			 	
                foreach($get_filtered_datas as $key=>$get_filters){
                    $stock_requests[$key]['application_code']=$get_filters->application_code;
                     $stock_requests[$key]['application_date']= date("d-m-Y", strtotime($get_filters->application_date));
                     $stock_requests[$key]['Leave_Type']=$get_filters->Leave_Type;
                     $stock_requests[$key]['leave_days']=$get_filters->leave_days;
                     $stock_requests[$key]['employee_name']=$get_filters->employee_name;
                     $stock_requests[$key]['start_date']=date("d-m-Y", strtotime ($get_filters->start_date));
                     $stock_requests[$key]['end_date']= date("d-m-Y", strtotime($get_filters->end_date));
                    //  $stock_requests[$key]['Position']=$get_filters->Position;
                    $stock_requests[$key]['id']    =$get_filters->id;
                    }
                 return Datatables::of($stock_requests)
                 ->addColumn('action', function ($stock_requests) {
                     $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
                     <i class="fas fa-ellipsis-v"></i></button>
                     <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
                     <a class="dropdown-item" href="leave_application_edit/' .$stock_requests['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit
                     </i> </a><a class="dropdown-item" href="leave_application_view/' .$stock_requests['id']. '"><i class="fas fa-eye" aria-hidden="true"> View
                     </i> </a>'; 
                    
                     $edit_button .=' </ul>  </div>';
                     
                      return $edit_button;
                 })
                 ->rawColumns(['action'])
                 ->make(true);
          }
       
	
		
    }
    // public function leave_application_list_ajax(Request $request)
    // {
       
    //     header('Content-Type: application/json');

    //     $page = $_GET['page'];
        
    //     if (isset($_GET['limit'])) {
    //         $limit = $_GET['limit'];
    //     } else {
    //         $limit = 10;
    //     }
        
    //     $totalCount = 0;
    //     $start = $page * $limit;
        
    //     $filter = '';
        
    //     if (isset($_GET['filter'])) {
    //         $_filter = urldecode($_GET['filter']);
    //         $_filter = json_decode($_filter);
        
    //         $filterdata = $_filter[0]->value;
    //     } else {
    //         $filterdata = '';
    //     }
        
    //     $get_data = DB::table('leave_applications')
    //     ->leftjoin('leave_types', 'leave_applications.leave_type', 'leave_types.id')
    //     ->leftjoin('hr_employees', 'leave_applications.employee_id', 'hr_employees.id')
    //     ->select('leave_applications.*', 'leave_types.Leave_Type', 'hr_employees.emp_id')
    //     ->where(function ($query) use ($filterdata) {
    //         $query->where('leave_applications.application_code', 'like', '%' . $filterdata . '%')
    //             ->orWhere('leave_applications.application_date', 'like', '%' . $filterdata . '%')
    //             ->orWhere('leave_types.Leave_Type', 'like', '%' . $filterdata . '%') // Use the correct alias here
    //             ->orWhere('hr_employees.emp_id', 'like', '%' . $filterdata . '%')
    //             ->orWhere('leave_applications.employee_name', 'like', '%' . $filterdata . '%')
    //             ->orWhere('leave_applications.position', 'like', '%' . $filterdata . '%')
    //             ->orWhere('leave_applications.balance_leave', 'like', '%' . $filterdata . '%')
    //             ->orWhere('leave_applications.start_date', 'like', '%' . $filterdata . '%')
    //             ->orWhere('leave_applications.end_date', 'like', '%' . $filterdata . '%')
    //             ->orWhere('leave_applications.leave_days', 'like', '%' . $filterdata . '%')
    //             ->orWhere('leave_applications.created_by', 'like', '%' . $filterdata . '%')
    //             ->orWhere('leave_applications.authorised_by', 'like', '%' . $filterdata . '%')
    //             ->orWhere('leave_applications.remark', 'like', '%' . $filterdata . '%');
    //     })
    //     ->orderBy('id', 'DESC')
    //     ->take($limit)
    //     ->skip($start)
    //     ->get();
    

    
    //     $responce = '';
    //     $data = '[ ';
        
    //     foreach ($get_data as $row) {
    //         $data .= '{ ';
    //         $data .=  '"id": ' . $row->id . ',       
    //             "application_code": "' . $row->application_code . '",
    //             "application_date": "' . ucfirst($row->application_date) . '",
    //             "Leave_Type": "' . ucfirst($row->Leave_Type) . '",
    //             "emp_id": "' . ucfirst($row->emp_id) . '",
    //             "employee_name": "' . ucfirst($row->employee_name) . '",
    //             "position": "' . ucfirst($row->position) . '",
    //             "balance_leave": "' . ucfirst($row->balance_leave) . '",
    //             "start_date": "' . ucfirst($row->start_date) . '",
    //              "end_date": "' . ucfirst($row->end_date) . '",
    //              "leave_days": "' . ucfirst($row->leave_days) . '",
    //             "created_by": "' . ucfirst($row->created_by) . '",
    //             "authorised_by": "' . ucfirst($row->authorised_by) . '",
    //             "remark": "' . ucfirst($row->remark) . '"';
    //         $data .= '},';
    //     }
           
    //     $data = rtrim($data, ','); // Remove the trailing comma
        
    //     $totalCount = DB::table('leave_applications')->count();
        
    //     $data .= ']';
        
    //     $responce .= '{"success":true,';
    //     $responce .= "\"data\": $data,";
    //     $responce .= "\"totalCount\": $totalCount";
    //     $responce .= '}';
        
    //     echo $responce;
        
    //  }
     public function add()
    {
        // $designations=DB::table('designations')->get();    
        $leave_type=Leave_type::get();
        $Hr_employees=Hr_employees::get();
        $result =LeaveApplication::get()->sortByDesc('id')->first();
        if($result=='')
          {
            $getcode = ManageCodeModel::where('id', 1)->first();
            $last_code = $getcode->Application_Code;
            
          }
        else
          {
            
             $getcode = $result->application_code; 
             $last_code = ++$getcode; 
              
          }
       
       return view('Hr_payroll.leave_application',compact('last_code','leave_type','Hr_employees'));

   }

    public function edit($id)
    {
        // $designations=DB::table('designations')->get();    
        $leave_type=Leave_type::get();
      
        $Hr_employees=Hr_employees::get();
        $get_data = LeaveApplication::find($id);
        $result =LeaveApplication::get()->sortByDesc('id')->first();
        if($result=='')
          {
           $getcode = ManageCodeModel::where('id', 1)->first();
            $last_code = $getcode->application_code; 
            
          }
        else
          {
             $getcode = $result->application_code; 
             $last_code = ++$getcode; 
              
          }
    // if (!is_object($get_data)) {
    //     return redirect(route('leave_application_list'))->with('successMessage', "No Record Found");
    //     } 
        $get_data=LeaveApplication::where('id',$id)->first();
       
        return view('Hr_payroll.leave_application_edit',compact('leave_type','Hr_employees',
        'last_code','get_data'));
    }


    public function save(Request  $request)
    { 
       
        
        $data=new LeaveApplication;           
	   
	   if($request->updated_id)
	   {  
		
		 $data = LeaveApplication::find($request->updated_id);         
        //  $data->application_code      =$request->application_code;
         $data->application_date      =$request->application_date;
         $data->leave_type            =$request->leave_type;
         $data->employee_id           =$request->employee_id;
         $data->employee_name         =$request->employee_name;
         $data->position              =$request->position;
         $data->balance_leave         =$request->balance_leave;
         $data->start_date            =$request->start_date;
         $data->end_date              =$request->end_date;
         $data->leave_days            =$request->leave_days;
         $data->created_by            =$request->created_by;
         $data->authorised_by         =$request->authorised_by;
         $data->remark                =$request->remark;
         $data->company_id            = Session::get('company_id');
         $data->updated_user          = Session::get('user_id');
      
         $data->save();
         $history = Leavehistory ::where('leave_type_id', $request->leave_type)
         ->where('emp_id', $request->employee_id)
         ->first();
            if ($history) {
                $history->leave_quata -= $request->leave_days;
                $history->save();
            }
         

		 return redirect(route('leave_application_list'))->with('successMessage',' Leave Application Updated Successfully');
	
	   } else
	       {
			DB::beginTransaction(); 
			try{ 
                $data->application_code      =$request->application_code;
                $data->application_date      =$request->Application_Date;
                $data->leave_type            =$request->leave_type;
                $data->employee_id           =$request->employee_id;
                $data->employee_name         =$request->employee_name;
                $data->position              =$request->position;
                $data->balance_leave         =$request->Balance_Leave;
                $data->start_date            =$request->Start_Date;
                $data->end_date              =$request->End_Date;
                $data->leave_days            =$request->Leave_Days;
                $data->created_by            =$request->Created_By;
                $data->authorised_by         =$request->Authorised_By;
                $data->remark                =$request->Remark;
                $data->company_id            = Session::get('company_id');
                $data->created_user          = Session::get('user_id');
                $data->save();
                $history = Leavehistory ::where('leave_type_id', $request->leave_type)
                ->where('emp_id', $request->employee_id)
                ->first();
            
            if ($history) {
                $history->leave_quata -= $request->Leave_Days;
                $history->save();
            }
			DB::commit();
			return redirect(route('leave_application_list'))->with('successMessage',' Leave Application Added Successfully');
		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('leave_application_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('leave_application_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		  
            }
        }

             public function view($id)
             {
                 $leave_type=Leave_type::get();    
                 $Hr_employees=Hr_employees::get();
                 $get_data = LeaveApplication::find($id);
                
                 $employee = DB::table('tbl_leave_histories')
                
                 ->where('tbl_leave_histories.emp_id', $get_data->employee_id)
                ->where('tbl_leave_histories.leave_type_id', $get_data->leave_type)
                 ->select('tbl_leave_histories.leave_quata')
                 ->first();
                //  dd($get_data,$employee);   
                 $result =LeaveApplication::get()->sortByDesc('id')->first();
               if($result=='')
                   {
                    $getcode = ManageCodeModel::where('id', 1)->first();
                     $last_code = $getcode->application_code; 
                            
                   }
                 else
                     {
                       $getcode = $result->application_code; 
                       $last_code = ++$getcode; 
                            
                     }
                    // if (!is_object($get_data)) {
                    //     return redirect(route('leave_application_list'))->with('successMessage', "No Record Found");
                    //     } 
                        $get_data=LeaveApplication::where('id',$id)->first();
                    
                        return view('Hr_payroll.leave_application_view',compact('leave_type','Hr_employees',
                        'last_code','get_data','employee'));

             }
            

            public function get_employee_data_name($id)   
            {
                $employee = DB::table('hr_employees')
                    ->leftjoin('designations', 'hr_employees.position', '=', 'designations.id')
                    ->leftjoin('tbl_company', 'hr_employees.country_id', '=', 'tbl_company.id')
                    ->where('hr_employees.id', $id)
                    ->select('hr_employees.emp_name', 'designations.name as designation_name','tbl_company.company_name')
                    ->first();
                if ($employee) {
                    return response()->json(['employee_name' => $employee->emp_name, 'designation_name' => $employee->designation_name, 'company_name' => $employee->company_name]);
                } else {
                    return response()->json(['error' => 'Employee not found'], 404);
                }
            }
            
            public function get_employee_name_bal($employee,$leave_quata)   
            {
         
                $employee = DB::table('tbl_leave_histories')
                
                ->where('tbl_leave_histories.emp_id', $employee)
                ->where('tbl_leave_histories.leave_type_id', $leave_quata)
                ->select('tbl_leave_histories.leave_quata')
                ->first();
            
            if ($employee) {
                return response()->json(['leave_quata' => $employee->leave_quata]);
            } else {
                return response()->json(['leave_quata' => '']);
            }
            
            }
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\LeaveApplication  $leaveApplication
     * @return \Illuminate\Http\Response
     */
    public function show(LeaveApplication $leaveApplication)
    {
        //
    }

   
    public function update(Request $request, LeaveApplication $leaveApplication)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\LeaveApplication  $leaveApplication
     * @return \Illuminate\Http\Response
     */
    public function destroy(LeaveApplication $leaveApplication)
    {
        //
    }
}
