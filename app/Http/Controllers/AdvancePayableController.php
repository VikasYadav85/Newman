<?php

namespace App\Http\Controllers;
use App\Models\AdvancePayableHistory;

use App\Models\AdvancePayable;
use Illuminate\Http\Request;
use App\Models\Earningdeduction;
use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Session;
use Yajra\Datatables\Datatables;

class AdvancePayableController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $hr_employees=DB::table('hr_employees')->where('status','active')->get();

        return view('Hr_payroll.advanse_payment.advanse_payment_list',compact('hr_employees'));
    }

    public function advancepayable_list_ajax(Request $request)
    {
        // dd($request);

		$current_date=date("Y-m-d");

		if ($request->ajax()) {
            $advancePayables = DB::table('advance_payables')
            ->leftJoin('hr_employees', 'advance_payables.employee_name', '=', 'hr_employees.id')
            ->select('advance_payables.*', 'hr_employees.emp_name','hr_employees.emp_id')
            ->orderBy('advance_payables.id', 'DESC');
        
            if (empty(array_filter($request->all()))) {
                $advancePayables->whereDate('advance_payables.created_at', $current_date);
            }
            
            if ($request->filled('fromdates') && $request->filled('todates')) {
                $fromDate = $request->get('fromdates');
                $toDate = $request->get('todates');
            
                $advancePayables->whereDate('advance_payables.created_at', '>=', $fromDate)
                                ->whereDate('advance_payables.created_at', '<=', $toDate);
            }
            if ($request->filled('Employee_ids')) {
                $employeeId = $request->get('Employee_ids');
               
                $advancePayables->where('advance_payables.employee_name', $employeeId);
            }
            $getFilteredData = $advancePayables->get()->all();
            // dd($getFilteredData);
            
        
        
			   $stock_requests=array();
			 	
                
                foreach($getFilteredData as $key=>$get_filters){
                    // $stock_requests[$key]['emp_name']=$get_filters->emp_name.-.$get_filters->emp_id;
                    $stock_requests[$key]['emp_name'] = $get_filters->emp_name .'-'. $get_filters->emp_id;
                     $stock_requests[$key]['Position']=$get_filters->Position;
                     $stock_requests[$key]['Department']=$get_filters->Department;
                     $stock_requests[$key]['advance_date']=date("d-m-Y", strtotime($get_filters->advance_date));
                     $stock_requests[$key]['Amount']=number_format($get_filters->Amount,2);
                    $stock_requests[$key]['id']    =$get_filters->id;
                    }
                 return Datatables::of($stock_requests)
                 ->addColumn('action', function ($stock_requests) {
                     $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
                     <i class="fas fa-ellipsis-v"></i></button>
                     <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
                     <a class="dropdown-item" href="advance-payable-edit/' .$stock_requests['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit
                     </i> </a><a class="dropdown-item" href="advance-payable-view/' .$stock_requests['id']. '"><i class="fas fa-eye" aria-hidden="true"> View
                     </i> </a>'; 
                    
                     $edit_button .=' </ul>  </div>';
                     
                      return $edit_button;
                 })
                 ->rawColumns(['action'])
                 ->make(true);
          }
       
	
		
    }
    public function add()
    {

       $hr_employees=DB::table('hr_employees')->where('status','active')->get();
       $Earningdeduction=Earningdeduction::where('Type','Deduction')->get();
      
        return view('Hr_payroll.advanse_payment.advance_payment',compact('hr_employees','Earningdeduction'));

    }
public function edit($id)
{
    $get_data=AdvancePayable::where('id',$id)->first();
    $hr_employees=DB::table('hr_employees')->where('status','active')->get();
    $Earningdeduction=Earningdeduction::get();
//    dd($get_data);
     return view('Hr_payroll.advanse_payment.advance_payment',compact('hr_employees','Earningdeduction','get_data'));
}
public function view($id)
{
    $get_data=AdvancePayable::select('advance_payables.*','tbl_user.user_name')->
    leftJoin('tbl_user', 'advance_payables.Approved_By', '=', 'tbl_user.id')
    ->where('advance_payables.id',$id)
    ->first();
    // dd($get_data);
    $hr_employees=DB::table('hr_employees')->where('status','active')->get();
    $Earningdeduction=Earningdeduction::where('Type','Deduction')->get();
//    dd($get_data);
     return view('Hr_payroll.advanse_payment.advance_payment_view',compact('hr_employees','Earningdeduction','get_data'));
}
    public function store(Request $request){ 



        $current = Carbon::now();
          $company_id = Session::get('company_id');
          $user_id    = Session::get('user_id');
         
          $save        = new AdvancePayable; 
  
         $image=$request->file('image'); 
            if($image)
             {   
                $filenameWithExt = $request->file('image')->getClientOriginalName();
                $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
                $extension = $request->file('image')->getClientOriginalExtension();
                $fileNameToStore = $filename.'_'.time().'.'.$extension;                       
                $path = $request->file('image')->storeAs('public/HR_emp_image', $fileNameToStore); 
               
             } 
            elseif($request->updated_id !='' && $image == '')
             {
                $old_path = AdvancePayable::find($request->updated_id);
                $path= $old_path->image;   
             }
            else
             {
                $path = '';
             }
  
            if($request->updated_id)
              {
                DB::beginTransaction();
               try{
                    //   AdvancePayableHistory
                    $save = AdvancePayable::find($request->updated_id);
                    $save->employee_name = $request->employee_name;
                    $save->Position = $request->Position;
                    $save->Department = $request->Department;
                    $save->Advance_Type = $request->advance_type;
                    $save->Amount = $request->Amount;
                    $save->advance_date = $request->Advance_Date;
                    $save->Entered_By = $request->Entered_By;
                    $save->Prepared_Date = $request->Prepared_Date;
                    $save->Approved_By = $request->Approved_By;
                    $save->Advance_Remark = $request->Advance_Remark;
                    $save->File_Upload = $path;
                    $save->created_user = $user_id;
                    $save->company_id = $company_id;
                    $save->save();

                    $existingHistory = DB::table('advance_payable_histories')
                        ->where('advance_payment_id', $save->id)
                        ->first();

                    if ($existingHistory) {
                        DB::table('advance_payable_histories')
                            ->where('advance_payment_id', $save->id)
                            ->update([
                                'employee_name' => $save->employee_name,
                                'Position' => $save->Position,
                                'Department' => $save->Department,
                                'Advance_Type' => $save->Advance_Type,
                                'Amount' => $save->Amount,
                                'advance_date' => $save->advance_date,
                                'Entered_By' => $save->Entered_By,
                                'Prepared_Date' => $save->Prepared_Date,
                                'Approved_By' => $save->Approved_By,
                                'Advance_Remark' => $save->Advance_Remark,
                                'File_Upload' => $save->File_Upload,
                                'created_user' => $save->created_user,
                                'company_id' => $save->company_id,
                                'advance_payment_id' => $save->id,
                                'update_count' => $existingHistory->update_count + 1
                            ]);
                    } 
                  DB::commit();
                  return redirect(route('Advance-payable-list'))->with('successMessage','Advance Payment Updated Successfully');	
                
              }
  
              catch (\Exception $exception)
               {
                  DB::rollback();
   
                      return redirect(route('Advance-payable-list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                   
               }
              catch (\Throwable $exception)
               {
                   
        
                   DB::rollback();
                   return redirect(route('Advance-payable-list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
               }
   
            }
          else
           {  
                DB::beginTransaction();
               try{
//   dd($request);

                   $save->employee_name   				        = $request->employee_name;
                   $save->Position   				            = $request->Position;
                   $save->Department   				            = $request->Department;
                   $save->Advance_Type   				        = $request->advance_type;
                   $save->Amount   				                = $request->Amount;
                   $save->advance_date   				        = $request->Advance_Date;
                   $save->Entered_By   				            = $request->Entered_By;
                   $save->Prepared_Date   				        = $request->Prepared_Date;
                   $save->Approved_By   				        = $request->Approved_By;
                   $save->Advance_Remark   				        = $request->Advance_Remark;
                   $save->File_Upload   				        = $path;
                   $save->created_user   				        = $user_id;
                   $save->company_id   				            = $company_id;
                   $save->save();
                   
                   $historyData = [
                    'employee_name' => $save->employee_name,
                    'Position' => $save->Position,
                    'Department' => $save->Department,
                    'Advance_Type' => $save->Advance_Type,
                    'Amount' => $save->Amount,
                    'advance_date' => $save->advance_date,
                    'Entered_By' => $save->Entered_By,
                    'Prepared_Date' => $save->Prepared_Date,
                    'Approved_By' => $save->Approved_By,
                    'Advance_Remark' => $save->Advance_Remark,
                    'File_Upload' => $save->File_Upload,
                    'created_user' => $save->created_user,
                    'company_id' => $save->company_id,
                    'update_count' => 1,
                    'advance_payment_id' => $save->id,
                ];
                
                DB::table('advance_payable_histories')->insert($historyData);
                    DB::commit();
                    return redirect(route('Advance-payable-list'))->with('successMessage','Advance Payment Added Successfully');	
                   
                }
    
                catch (\Exception $exception)
                 {
                    // dd($exception);
                    DB::rollback();
                    if ($exception->getCode() == 23000)
                     {
  
                        return redirect(route('Advance-payable-list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
                     }
                    else
                     {
                 
      
                        return redirect(route('Advance-payable-list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                     }
                    
                 }
                catch (\Throwable $exception)
                 {
                     
  
                        
                     DB::rollback();
                     return redirect(route('Advance-payable-list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                 }
    
            } 
        }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AdvancePayable  $advancePayable
     * @return \Illuminate\Http\Response
     */
    public function get_position_depart($emp_id)
    {

        $employee = DB::table('hr_employees')
        ->leftjoin('h_rdepartments', 'hr_employees.department', '=', 'h_rdepartments.id')
        ->leftjoin('designations', 'hr_employees.position', '=', 'designations.id')
        ->where('hr_employees.id', $emp_id)
        ->select('designations.name as position' ,'h_rdepartments.name as departments')
        ->first();
// dd($employee);
    if ($employee) {
        return response()->json(['position' => $employee->position, 'departments' => $employee->departments]);
    } else {
        return response()->json(['error' => 'Data not found'], 404); 
    }
 

    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AdvancePayable  $advancePayable
     * @return \Illuminate\Http\Response
     */
    public function approvel_payment($id)
    {
        $user_id = session('user_id');
        $advancePayable = AdvancePayable::find($id);
        $advancePayable->Approved_By=$user_id;
        $advancePayable->save();
        return redirect(route('Advance-payable-list'))->with('successMessage','Approved Successfully');	
                   

    }
    public function advance_payment_reject(Request $request)
    {
        $user_id = session('user_id');
        $advancePayable = AdvancePayable::find($request->route_id);
        $advancePayable->Approved_By=$user_id;
        $advancePayable->rejected=$request->reason_name;
        $advancePayable->save();
        return redirect(route('Advance-payable-list'))->with('successMessage','Rejected Successfully');	
                   

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AdvancePayable  $advancePayable
     * @return \Illuminate\Http\Response
     */
    public function destroy(AdvancePayable $advancePayable)
    {
        //
    }
}
