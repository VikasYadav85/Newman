<?php

namespace App\Http\Controllers;

use App\Models\Leave_type;
use App\Models\Leavehistory;
use App\Models\Hr_employees;
use Illuminate\Http\Request;
use App\Models\HRdepartment;
use App\Models\AssetDepartmentModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\SupplierModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;

class LeaveTypeController extends Controller
{
    public function list(){
        
        $get_data = DB::table('leave_types')
         ->select('leave_types.*')->orderBy('id', 'DESC')->get();
        //dd($get_data);
        return view('Hr_payroll.leave_type_list',compact('get_data'));
    }
    public function leave_type_list_ajax(Request $request)
    {
       
        header('Content-Type: application/json');

        $page = $_GET['page'];
        
        if (isset($_GET['limit'])) {
            $limit = $_GET['limit'];
        } else {
            $limit = 10;
        }
        
        $totalCount = 0;
        $start = $page * $limit;
        
        $filter = '';
        
        if (isset($_GET['filter'])) {
            $_filter = urldecode($_GET['filter']);
            $_filter = json_decode($_filter);
        
            $filterdata = $_filter[0]->value;
        } else {
            $filterdata = '';
        }
        
        $get_data = DB::table('leave_types')
            ->select('leave_types.*')
            ->where(function ($query) use ($filterdata) {
                $query->where('leave_types.Leave_Code', 'like', '%' . $filterdata . '%')
                    ->orWhere('leave_types.Leave_Type', 'like', '%' . $filterdata . '%')
                    ->orWhere('leave_types.Leave_Quota', 'like', '%' . $filterdata . '%')
                    ->orWhere('leave_types.Carry_Forward', 'like', '%' . $filterdata . '%')
                    ->orWhere('leave_types.Leave_Encashment', 'like', '%' . $filterdata . '%')
                    ->orWhere('leave_types.status', 'like', '%' . $filterdata . '%');
            })
            ->orderBy('id', 'DESC')
            ->take($limit)->skip($start)->get();
        
        $responce = '';
        $data = '[ ';
        
        foreach ($get_data as $row) {
            $data .= '{ ';
            $data .=  '"id": ' . $row->id . ',"Leave_Code": "' . $row->Leave_Code . '","Leave_Type": "' . ucfirst($row->Leave_Type) . '",
                "Leave_Quota": "' . ucfirst($row->Leave_Quota) . '","Carry_Forward": "' . ucfirst($row->Carry_Forward) . '", "Leave_Encashment": "' . ucfirst($row->Leave_Encashment) . '","status": "' . ucfirst($row->status) . '"';
            $data .= '},';
        }
        
        $data = rtrim($data, ','); // Remove the trailing comma
        
        $totalCount = DB::table('leave_types')->count();
        
        $data .= ']';
        
        $responce .= '{"success":true,';
        $responce .= "\"data\": $data,";
        $responce .= "\"totalCount\": $totalCount";
        $responce .= '}';
        
        echo $responce;
        
     }
 
     public function add(Request $request)
     {
         $result =Leave_type::get()->sortByDesc('id')->first();
         if($result=='')
           {
             $getcode = 'LT0001';
             $last_code = $getcode;
             
           }
         else
           {
              $getcode = $result->Leave_Code; 
              $last_code = ++$getcode;     
               
           }


           $material_type = Hr_employees::orderbyDesc('id')->get();  
           foreach($material_type as $key=> $types_id){ 
            $all_type[$key] = $types_id->id;  
        }
          $materialTypeId=implode(",",$all_type);
        
        return view('Hr_payroll.leave_type',compact('last_code','material_type','materialTypeId'));

    }

    public function edit($id){



        $get_data = Leave_type::find($id);
    
        $material_type = Hr_employees::orderbyDesc('id')->get();  

        foreach($material_type as $key=> $types_id){ 
         $all_type[$key] = $types_id->id;  
     }
       $materialTypeId=implode(",",$all_type);
     
       if (!is_object($get_data)) {
        return redirect(route('leave_type_list'))->with('successMessage', "No Record Found");
          } 
        return view('Hr_payroll.leave_type',compact('get_data','material_type','materialTypeId'));
    }
    public function save(Request  $request)
    { 
        $data=new Leave_type;           
	   
	   if($request->updated_id)
	   {  
		
		 $data = Leave_type::find($request->updated_id);         
         $data->Leave_Code       =$request->Leave_Code;
         $data->Leave_Quota      =$request->Leave_Quota;
         $data->Leave_Type       =$request->Leave_Type;
         $data->Carry_Forward    =$request->Carry_Forward;
         $data->Applied_For      =implode(',',$request->Applied_For);
         $data->Leave_Encashment =$request->Leave_Encashment;
         $data->status           =$request->status;
         $data->company_id = Session::get('company_id');
         $data->updated_user = Session::get('user_id');
		 $data->save();  

         foreach ($request->Applied_For as $employeeId) {
            $existingRecord = Leavehistory:: where('emp_id',$employeeId)/*->where('leave_type_id',$data->id)*/->first();
            if ($existingRecord !== null) {
                $get_quata= $existingRecord->leave_quata + $data->Leave_Quota;     
                $existingRecord->leave_quata = $get_quata;
                $existingRecord->leave_date = $data->created_at->format('d-m-y');
                $existingRecord->company_id = Session::get('company_id');
                $existingRecord->created_user = Session::get('user_id');
                $existingRecord->save();
            } else {
                 
                $datah = new Leavehistory();
                $datah->leave_type_id = $data->id;
                $datah->leave_quata = $data->Leave_Quota;
                $datah->emp_id = $employeeId;
                $datah->leave_date = $data->created_at->format('d-m-y');
                $datah->company_id = Session::get('company_id');
                $datah->created_user = Session::get('user_id');
                $datah->save();
            }
        }




		 return redirect(route('leave_type_list'))->with('successMessage',' Leave Type Updated Successfully');
	
	   } else
	       {
			DB::beginTransaction(); 
			try{ 
				  
                $data->Leave_Code = $request->Leave_Code;
                $data->Leave_Quota = $request->Leave_Quota;
                $data->Leave_Type = $request->Leave_Type;
                $data->Carry_Forward = $request->Carry_Forward;
                $data->Leave_Encashment = $request->Leave_Encashment;
                $data->Applied_For = implode(',', $request->Applied_For);
                $data->status = $request->status;
                $data->company_id = Session::get('company_id');
                $data->created_user = Session::get('user_id');
                $data->save();

                foreach ($request->Applied_For as $employeeId) {
                    $existingRecord = Leavehistory:: where('emp_id',$employeeId)/*->where('leave_type_id',$data->id)*/->first();
                 
                   
                    if ($existingRecord !== null) {
                       
                        $get_quata= $existingRecord->leave_quata + $data->Leave_Quota;     
                        $existingRecord->leave_quata = $get_quata;
                        $existingRecord->leave_date = $data->created_at->format('d-m-y');
                        $existingRecord->company_id = Session::get('company_id');
                        $existingRecord->created_user = Session::get('user_id');
                        $existingRecord->save();
                    } else {
                         
                        $datah = new Leavehistory();
                        $datah->leave_type_id = $data->id;
                        $datah->leave_quata = $data->Leave_Quota;
                        $datah->emp_id = $employeeId;
                        $datah->leave_date = $data->created_at->format('d-m-y');
                        $datah->company_id = Session::get('company_id');
                        $datah->created_user = Session::get('user_id');
                        $datah->save();
                    }
                }
			 
			DB::commit();
			return redirect(route('leave_type_list'))->with('successMessage',' Leave Type Added Successfully');
		
			}
 
			catch (\Exception $exception)
			 {
			
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {

					return redirect(route('leave_type_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
			
					return redirect(route('leave_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('leave_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   }

    
    }
    public function leave_type_emp($emp_id,$id)
	{ 

	   $get_data=Hr_employees::all()->sortByDesc('id');



       
	   
	   if($emp_id!=0){
		  
			$sub = explode(",",$emp_id);	
			
			foreach($get_data as $data){ 
			 
			?><option <?php if (in_array($data->id, $sub)){ echo "selected"; } ?> value="<?php echo $data->id ?>" > <?php echo $data->emp_name." - ".$data->emp_id ?></option>	
		   <?php 
			}
		}else{
      
			foreach($get_data as $data){ 
				
			?> 
			<option value="<?php echo $data->id ?>" > <?php echo $data->emp_name." - ".$data->emp_id ?></option>	
	
			<?php 
			}
		}	
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Leave_type  $leave_type
     * @return \Illuminate\Http\Response
     */
 

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Leave_type  $leave_type
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Leave_type $leave_type)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Leave_type  $leave_type
     * @return \Illuminate\Http\Response
     */
    public function destroy(Leave_type $leave_type)
    {
        //
    }
}
