<?php

namespace App\Http\Controllers;

use App\Models\ProcessaAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;
class EmployeeSalaryPayrollController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
     {
        
          return view('Hr_payroll.employee_salary_payroll_list');
        
     }

     public function employee_salary_list_ajax(Request $request)
     {
        ini_set('memory_limit',-1);
        $role = login_role_info();
		    $current_date=date("Y-m-d");
		   if($request->ajax()) {
		 
           $get_data = DB::table('tbl_employee_salaries_header')
              ->leftJoin('hr_employees', 'tbl_employee_salaries_header.emp_id', '=', 'hr_employees.id')
              ->select('tbl_employee_salaries_header.*','hr_employees.emp_id','hr_employees.emp_name') 
              ->orderBy('tbl_employee_salaries_header.id', 'DESC'); 
               if(count($request->all()) < 1)
                {
                  $get_data->whereBetween(DB::raw("(STR_TO_DATE(tbl_employee_salaries_header.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
                }	
                
                if ($request->has('from_date') && $request->has('to_date')) {
                  $get_data->whereDate('tbl_employee_salaries_header.created_at', '>=', $request->get('from_date'))
                           ->whereDate('tbl_employee_salaries_header.created_at', '<=', $request->get('to_date'));
              }
		     
				 
			   $get_filtered_datas=$get_data->get()->all();
        //  dd($get_filtered_datas);
			   $stock_requests=array();
          foreach($get_filtered_datas as $key=>$get_filters)
          {
                    $stock_requests[$key]['emp_code']=$get_filters->emp_id .'-'. ucfirst($get_filters->emp_name);
                    $stock_requests[$key]['position']=ucfirst($get_filters->position);
                    $stock_requests[$key]['department']=ucfirst($get_filters->department);
                    $stock_requests[$key]['salary_status']=ucfirst($get_filters->salary_status);
                    $stock_requests[$key]['emp_status']=ucfirst($get_filters->emp_status);
                    $stock_requests[$key]['id']    = $get_filters->id;
          }
			  
			  return Datatables::of($stock_requests)
			  ->addColumn('action', function ($stock_requests) {
				  
				  $edit_button = '<div class="dropdown">
				   <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
                    <i class="fas fa-ellipsis-v"></i>
				  </button>
				   <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">

				  <a class="dropdown-item" href="employee_salary_payroll_view/'.$stock_requests['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i>
				  </a> 
				  <a class="dropdown-item" href="employee_salary_payroll_edit/' .$stock_requests['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>

				 ';  
				   
                 return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
	   }
	
		
    }

    public function add()
     {

          $employee=DB::table('hr_employees')
            ->select('hr_employees.emp_id','hr_employees.emp_name','hr_employees.id')
            ->get();

          $earning=DB::table('earningdeductions')
             ->select('earningdeductions.Code','earningdeductions.Description','earningdeductions.id')
             ->where('status','=','active')
             ->get();

          return view('Hr_payroll.employee_salary_payroll',compact('employee','earning'));
        
     }

     public function get_emp_base_data($id)
      {
        // grade_id
          $employee = DB::table('hr_employees')
               ->select('designations.name as position' ,'h_rdepartments.name as departments','hr_employees.status','grades.Grade_Code')
               ->leftjoin('h_rdepartments', 'hr_employees.department', '=', 'h_rdepartments.id')
               ->leftjoin('designations', 'hr_employees.position', '=', 'designations.id')
               ->leftjoin('grades', 'hr_employees.grade_id', '=', 'grades.id')
               ->where('hr_employees.id', $id)
               ->first();
          // dd($employee);
          if ($employee) 
           {
               return response()->json(['position' => $employee->position, 'departments' => $employee->departments,'status' => $employee->status,'Grade_Code' => $employee->Grade_Code]);
           } 
          else 
           {
               return response()->json(['error' => 'Data not found'], 404); 
           }
      }

      public function get_earning_based_data($id)
       {
          $earning=DB::table('earningdeductions')
             ->select('earningdeductions.Type','earningdeductions.id')
             ->where('earningdeductions.id', $id)
             ->where('status','=','active')
             ->first();
          
          if ($earning) 
           {
               return response()->json(['Type' => $earning->Type, 'id' => $earning->id]);
           } 
          else 
           {
               return response()->json(['error' => 'Data not found'], 404); 
           }
       }

       public function get_earning_deduction_datas()
        {
               $earning = DB::table('earningdeductions')
                    ->select('earningdeductions.Code', 'earningdeductions.Description', 'earningdeductions.id')
                    ->where('status', '=', 'active')
                    ->get();
      
               ?>
               <option  value="">     </option>
               <?php
               foreach($earning as $earning_data)
                 {
                     ?>
                    <option value="<?php echo $earning_data->id ?>"  ><?php echo $earning_data->Code." - ".$earning_data->Description ?></option>	
                    <?php		
                 }
        }

     public function save(Request $request)
      {
          
          $current = Carbon::now();
	        $user_id = Session::get('user_id');
             $login_user = DB::table('tbl_user')
             ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
             ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
             ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
             'tbl_company.menu_id','tbl_user.company_id')
             ->where('tbl_user.id', '=', $user_id)
             ->get()->first();

          
             if($request->updated_id){
               DB::beginTransaction();
               try{
               $data3=array
               (
                 'emp_id'           => $request->employee_name,
                 'position'         => $request->position,
                 'department'       => $request->department,
                 'grade'            => $request->grade_id,
                 'salary_status'    => $request->salary_status,
                 'emp_status'       => $request->employee_status,
                 'company_id'       => $login_user->company_id,
                 'updated_at'       => $current,
                 'updated_user'     => $user_id,
                  
               );  
              
            $header_id =DB::table('tbl_employee_salaries_header')->where('id',$request->updated_id)->update($data3);

            $detaildfd= DB::table('tbl_employee_salaries_details')
               ->where('header_id', $request->updated_id)
               ->get()->first();
               if($detaildfd!='')   
               {
                    $detaildfd= DB::table('tbl_employee_salaries_details')
                         ->where('header_id', $request->updated_id)
                         ->delete();   
                    
               }

               $get_material= DB::table('tbl_employee_salaries_details_history')
                  ->select('count','header_id')
                  ->where('header_id',$request->updated_id)
                  ->orderby('id','desc')
                  ->first();
             
          if(count($request->salary_description)>0)
           {
               foreach($request->salary_description as $key => $n)
                {
                    
                         $data2=array
                            (
                              'salary_description' => $request->salary_description[$key],
                              'header_id'          => $request->updated_id,
                              'salary_type'        => $request->salary_type[$key],
                              'amount'             => $request->amount[$key],
                              'updated_at'         => $current,
                            );

                       DB::table('tbl_employee_salaries_details')->where('header_id', $request->updated_id)->insert($data2);
                     
                       
                     if($get_material=='')
                      {
                        $i='null';
                      }
                     else
                      {
                           $i=$get_material->count+1;
                          $history=array
                           (
                            'salary_description'  => $request->salary_description[$key],
                            'header_id'           => $request->updated_id,
                            'salary_type'         => $request->salary_type[$key],
                            'amount'              => $request->amount[$key],
                            'updated_at'          => $current,
                            'count'               => $i,
                          );
                          
                        
                          DB::table('tbl_employee_salaries_details_history')->insert($history);
                     }

               }
            }
 
               DB::commit();
		    return ajax_response(true, [],'', "Employee Salary Update Successfully", $this->success);           
				  
			}

			catch (\Exception $exception)
                {
				DB::rollback();
			     return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again: " . $exception->getMessage(),$exception->getMessage());
			 }
               catch (\Throwable $exception) 
                {
				DB::rollback();
			     return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again" . $exception->getMessage());
			 }
               }
               else
                {
                    DB::beginTransaction();
                    try{
                    $data3=array
                    (
                      'emp_id'           => $request->employee_name,
                      'position'         => $request->position,
                      'department'       => $request->department,
                      'grade'            => $request->grade_id,
                      'salary_status'    => $request->salary_status,
                      'emp_status'       => $request->employee_status,
                      'company_id'       => $login_user->company_id,
                      'created_at'       => $current,
                      'created_user'     => $user_id,
                       
                    );  
                   
                 $header_id =DB::table('tbl_employee_salaries_header')->insertGetId($data3);
     
               if(count($request->salary_description)>0)
                {
                    foreach($request->salary_description as $key => $n)
                     {
                         
                              $data2=array
                                 (
                                   'salary_description' => $request->salary_description[$key ],
                                   'header_id'          => $header_id,
                                   'salary_type'        => $request->salary_type[$key ],
                                   'amount'             => $request->amount[$key ],
                                   'created_at'         => $current,
                                 );
     
                            DB::table('tbl_employee_salaries_details')->insert($data2);
                            $data2['count'] = 1;
						  
                            DB::table('tbl_employee_salaries_details_history')->insert($data2);  
                    }
                 }
      
                    DB::commit();
                   return ajax_response(true, [],'', "Employee Salary Store Successfully", $this->success);           
                           
                    }
     
                    catch (\Exception $exception)
                     {
                         DB::rollback();
                         return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again: " . $exception->getMessage(),$exception->getMessage());
                     }
                    catch (\Throwable $exception) 
                     {
                         DB::rollback();
                         return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again" . $exception->getMessage());
                     }
               }
      }

      public function edit($id)
       {
          $employee=DB::table('hr_employees')
               ->select('hr_employees.emp_id','hr_employees.emp_name','hr_employees.id')
               ->where('status','=','active')->get();

          $employee_salary=DB::table('tbl_employee_salaries_header')
               ->leftJoin('hr_employees', 'tbl_employee_salaries_header.emp_id', '=', 'hr_employees.id')
               ->select('tbl_employee_salaries_header.position','tbl_employee_salaries_header.department','tbl_employee_salaries_header.grade','tbl_employee_salaries_header.salary_status','tbl_employee_salaries_header.emp_status','hr_employees.emp_code','hr_employees.emp_name','tbl_employee_salaries_header.emp_id','tbl_employee_salaries_header.id')
               ->where('tbl_employee_salaries_header.id',$id)
               ->first();

          $employee_salary_details=DB::table('tbl_employee_salaries_details')
                 ->select('tbl_employee_salaries_details.salary_description','tbl_employee_salaries_details.salary_type','tbl_employee_salaries_details.amount')
                 ->where('header_id',$id)->get();

          $earning=DB::table('earningdeductions')
               ->select('earningdeductions.Code','earningdeductions.Description','earningdeductions.id')
               ->where('status','=','active')
               ->get();

          return view('Hr_payroll.employee_salary_payroll_edit',compact('employee','earning','employee_salary','employee_salary_details'));
       }

     public function view($id)
      {
            $employee=DB::table('hr_employees')
                ->select('hr_employees.emp_code','hr_employees.emp_name','hr_employees.id')
                 ->get();

            $employee_salary=DB::table('tbl_employee_salaries_header')
                  ->leftJoin('hr_employees', 'tbl_employee_salaries_header.emp_id', '=', 'hr_employees.id')
                  ->select('tbl_employee_salaries_header.position','tbl_employee_salaries_header.department','tbl_employee_salaries_header.grade','tbl_employee_salaries_header.salary_status','tbl_employee_salaries_header.emp_status','hr_employees.emp_code','hr_employees.emp_name','tbl_employee_salaries_header.emp_id','tbl_employee_salaries_header.id')
                  ->where('tbl_employee_salaries_header.id',$id)
                  ->first();

            $employee_salary_details=DB::table('tbl_employee_salaries_details')
                    ->select('tbl_employee_salaries_details.salary_description','tbl_employee_salaries_details.salary_type','tbl_employee_salaries_details.amount')
                    ->where('header_id',$id)->get();

            $earning=DB::table('earningdeductions')
                  ->select('earningdeductions.Code','earningdeductions.Description','earningdeductions.id')
                  ->where('status','=','active')
                  ->get();

          return view('Hr_payroll.employee_salary_payroll_view',compact('employee','employee_salary','employee_salary_details','earning'));
      }
     
      public function get_status($status)
       {
          $employee = DB::table('hr_employees')
            ->select('hr_employees.status','hr_employees.id')
            ->where('hr_employees.id', $status)
            ->get();

             ?>
               <option  value=""> </option>
               <?php
               foreach($employee as $employee_data)
                {
                  ?>
                  <option value="Active" <?php echo ($employee_data->status == 'active') ? 'selected' : ''; ?>>Active</option>
                  <option value="Inactive" <?php echo ($employee_data->status == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                  <?php
                    	
                }

       }

       public function get_status12($status12)
       {
          $employee = DB::table('hr_employees')
            ->select('hr_employees.status','hr_employees.id')
            ->where('hr_employees.id', $status12)
            ->get();

             ?>
               <option  value=""> </option>
               <?php
               foreach($employee as $employee_data)
                {
                  ?>
                  <option value="Hold">Hold</option>
                  <option value="Process" <?php echo ($employee_data->status == 'active') ? 'selected' : ''; ?>>Process</option>
                  <option value="Inactive" <?php echo ($employee_data->status == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                  <?php
                    	
                }

       }
}
