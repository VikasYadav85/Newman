<?php

namespace App\Http\Controllers;

use App\Models\Leaveapplication_Self;
use App\Models\Leave_type;
use App\Models\Hr_employees;
use App\Models\Designation;
use Yajra\Datatables\Datatables;

use Illuminate\Http\Request;
use App\Models\HRdepartment;
use App\Models\AssetDepartmentModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\SupplierModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;

class LeaveapplicationSelfController extends Controller
{
    public function list(){
        $leave_type=Leave_type::get();
        
      $get_data = DB::table('leaveapplication__selves')
         ->select('leaveapplication__selves.*')->orderBy('id', 'DESC')->get();
        return view('Hr_payroll.leave_application_self_list',compact('get_data','leave_type'));
    }

    public function leave_application_self_list_ajax(Request $request)
    {
        // dd($request);
		$current_date=date("Y-m-d");	
		if ($request->ajax()) {
            $get_data = DB::table('leaveapplication__selves')
            ->leftjoin('leave_types', 'leaveapplication__selves.Leave_Type', 'leave_types.id')
            ->select('leaveapplication__selves.*', 'leave_types.Leave_Type as l_type')
            ->orderBy('leaveapplication__selves.id', 'DESC');
        
        if (empty(array_filter($request->all()))) {
            // No filters provided, apply default filter for current date
            $get_data->whereBetween('Start_Date', [$current_date, $current_date]);
        }
        
        if ($request->filled('leave_type')) {
            $get_data->where('leaveapplication__selves.leave_type', $request->leave_type);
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
                    $stock_requests[$key]['Application_Code']=$get_filters->Application_Code;
                     $stock_requests[$key]['Application_Date']= date("d-m-Y", strtotime($get_filters->Application_Date));
                     $stock_requests[$key]['Employee_Name']=$get_filters->Employee_Name;
                    //  $stock_requests[$key]['Position']=$get_filters->Position;
                     $stock_requests[$key]['Balance_Leave']=$get_filters->Balance_Leave;
                     $stock_requests[$key]['l_type']=$get_filters->l_type;
                    $stock_requests[$key]['id']    =$get_filters->id;
                   // $stock_requests[$key]['id']    =$get_filters->id;
                    }
                 return Datatables::of($stock_requests)
                 ->addColumn('action', function ($stock_requests) {
                     $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
                     <i class="fas fa-ellipsis-v"></i></button>
                     <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
                     <a class="dropdown-item" href="leave_application_self_edit/' .$stock_requests['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit
                     </i> </a><a class="dropdown-item" href="leave_application_seft_view/' .$stock_requests['id']. '"><i class="fas fa-eye" aria-hidden="true"> View
                     </i> </a>'; 
                    
                     $edit_button .=' </ul>  </div>';
                     
                      return $edit_button;
                 })
                 ->rawColumns(['action'])
                 ->make(true);
          }
       
	
		
    }
    // public function leave_application_self_list_ajax(Request $request)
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
        
    //     $get_data = DB::table('leaveapplication__selves')
    //         ->select('leaveapplication__selves.*')
    //         ->where(function ($query) use ($filterdata) {
    //             $query->where('leaveapplication__selves.Application_Code', 'like', '%' . $filterdata . '%')
    //                 ->orWhere('leaveapplication__selves.Application_Date', 'like', '%' . $filterdata . '%')
    //                 ->orWhere('leaveapplication__selves.Employee_Name', 'like', '%' . $filterdata . '%')
    //                 ->orWhere('leaveapplication__selves.Balance_Leave', 'like', '%' . $filterdata . '%')
    //                 ->orWhere('leaveapplication__selves.Position', 'like', '%' . $filterdata . '%');
    //         })
    //         ->orderBy('id', 'DESC')
    //         ->take($limit)->skip($start)->get();
        
    //     $responce = '';
    //     $data = '[ ';
        
    //     foreach ($get_data as $row) {
    //         $data .= '{ ';
    //         $data .=  '"id": ' . $row->id . ',       
    //             "Application_Code": "' . $row->Application_Code . '",
    //             "Application_Date": "' . ucfirst($row->Application_Date) . '",
    //             "Employee_Name": "' . ucfirst($row->Employee_Name) . '",
    //             "Position": "' . ucfirst($row->Position) . '",
    //             "Balance_Leave": "' . ucfirst($row->Balance_Leave) . '"';
    //         $data .= '},';
    //     }
           
    //     $data = rtrim($data, ','); // Remove the trailing comma
        
    //     $totalCount = DB::table('leaveapplication__selves')->count();
        
    //     $data .= ']';
        
    //     $responce .= '{"success":true,';
    //     $responce .= "\"data\": $data,";
    //     $responce .= "\"totalCount\": $totalCount";
    //     $responce .= '}';
        
    //     echo $responce;
        
    //  }
    public function add()
    {
       $designations=DB::table('designations')->get();    
        $leave_type=Leave_type::get();
        $Hr_employees=Hr_employees::get();
        $result =Leaveapplication_Self::get()->sortByDesc('id')->first();
         if($result=='')
           {
            $getcode = ManageCodeModel::where('id', 1)->first();
             $last_code = $getcode->application_self_code; 
             
           }
         else
           {
              $getcode = $result->Application_Code; 
              $last_code = ++$getcode; 
               
           }
        // dd($Hr_employees);
        return view('Hr_payroll.leave_application_self',compact('last_code','leave_type','Hr_employees'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data=new Leaveapplication_Self;           
	   
        if($request->updated_id)
        {  
         
          $data = Leaveapplication_Self::find($request->updated_id);         
          $data->Application_Code       =$request->Application_Code;
          $data->Application_Date       =$request->Application_Date;
          $data->Leave_Type             =$request->Leave_Type;
          $data->Employee_Id            =$request->Employee_Id;
          $data->Employee_Name          =$request->Employee_Name;
          $data->Position               =$request->Position;
          $data->Position               =$request->Position;
          $data->Start_Date             =$request->Start_Date;
          $data->Balance_Leave             =$request->Balance_Leave;
          $data->End_Date               =$request->End_Date;
          $data->leave_days               =$request->leave_days;
          $data->Remark                 =$request->Remark;
           $data->company_id          = Session::get('company_id');
           $data->updated_user        = Session::get('user_id');
          
          $data->save();
 
          return redirect(route('leave_application_self_list'))->with('successMessage','Leave Application Self Updated Successfully');
     
        } else
            {
             DB::beginTransaction();
             try{ 
                   
                 $data->Application_Code       =$request->Application_Code;
                 $data->Application_Date       =$request->Application_Date;
                 $data->Leave_Type             =$request->Leave_Type;
                 $data->Employee_Id            =$request->Employee_Id;
                 $data->Employee_Name          =$request->Employee_Name;
                 $data->Position               =$request->Position;
                 $data->Position               =$request->Position;
                 $data->Start_Date             =$request->Start_Date;
                 $data->Balance_Leave             =$request->Balance_Leave;
                 
                 $data->End_Date               =$request->End_Date;
          $data->leave_days               =$request->leave_days;

                 $data->Remark                 =$request->Remark;
                 $data->company_id          = Session::get('company_id');
                 $data->created_user        = Session::get('user_id');
              
                 $data->save();
              
             DB::commit();
             return redirect(route('leave_application_self_list'))->with('successMessage','Leave Application Self Added Successfully');
         
             }
 
             catch (\Exception $exception)
              {
                
                 
                 DB::rollback();
 
                 if ($exception->getCode() == 23000)
                  {
                    
                     return redirect(route('leave_application_self_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
                  }
                 else
                  {
                    

                     return redirect(route('leave_application_self_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                  }
                 
              }
             catch (\Throwable $exception)
              {
                     
                  DB::rollback();
                  return redirect(route('leave_application_self_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
              }
 
            } 

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Leaveapplication_Self  $leaveapplication_Self
     * @return \Illuminate\Http\Response
     */
    // public function emp_name($id)   
    // {
    //     $employee = Hr_employees::find($id);
    
    //     if ($employee) {
    //         return response()->json(['employee_name' => $employee->emp_name]);
    //     } else {
    //         return response()->json(['error' => 'Employee not found'], 404);
    //     }
    // }
    public function emp_name($id)   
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



public function get_employee_name_bal_self($employee,$leave_quata)   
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
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Leaveapplication_Self  $leaveapplication_Self
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        
        $designations=DB::table('designations')->get();    
        $leave_type=Leave_type::get();
        $Hr_employees=Hr_employees::get();
        $result =Leaveapplication_Self::get()->sortByDesc('id')->first();
         if($result=='')
           {
            $getcode = ManageCodeModel::where('id', 1)->first();
             $last_code = $getcode->application_self_code; 
             
           }
         else
           {
              $getcode = $result->Application_Code; 
              $last_code = ++$getcode; 
               
           }
           $get_data=Leaveapplication_Self::where('id',$id)->first();
        return view('Hr_payroll.leave_application_self',compact('leave_type','Hr_employees','get_data'));

    }



    public function view($id)
    {
        // dd($id);
        $designations=DB::table('designations')->get();    
        $leave_type=Leave_type::get();
        $Hr_employees=Hr_employees::get();
        $result =Leaveapplication_Self::get()->sortByDesc('id')->first();
        $employee = DB::table('tbl_leave_histories')
    
   ->where('tbl_leave_histories.emp_id', $result->Employee_Id)
 ->where('tbl_leave_histories.leave_type_id', $result->Leave_Type)
    ->select('tbl_leave_histories.leave_quata')
    ->first();
// dd($employee->leave_quata ); 

         if($result=='')
           {
            $getcode = ManageCodeModel::where('id', 1)->first();
             $last_code = $getcode->application_self_code; 
             
           }
         else
           {
              $getcode = $result->Application_Code; 
              $last_code = ++$getcode; 
               
           }
           $get_data=Leaveapplication_Self::where('id',$id)->first();
        return view('Hr_payroll.leave_application_self_view',compact('result','leave_type','Hr_employees','get_data','employee'));

    }



    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Leaveapplication_Self  $leaveapplication_Self
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Leaveapplication_Self $leaveapplication_Self)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Leaveapplication_Self  $leaveapplication_Self
     * @return \Illuminate\Http\Response
     */
    public function destroy(Leaveapplication_Self $leaveapplication_Self)
    {
        //
    }
}
