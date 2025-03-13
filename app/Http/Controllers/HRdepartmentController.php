<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\HRdepartment;
use App\Models\AssetDepartmentModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\SupplierModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;

class HRdepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function list(){
        
        $get_data = DB::table('tbl_asset_department')
         ->select('tbl_asset_department.*')->orderBy('id', 'DESC')->get();
        //dd($get_data);
        return view('Hr_payroll.HR_department_list',compact('get_data'));
    }
  
    public function hr_ajax_list(Request $request)
    {
        
        header('Content-Type: application/json');  
		 
        $page = $_GET['page'];
             
         if(isset($_GET['limit'])){
                 $limit = $_GET['limit'];
             }       
             else{
                 $limit = 10;
             }
               
           $totalCount = 0;
             $start = $page * $limit;
             
             $filter = '';
   
             if(isset($_GET['filter'])){
               $_filter = urldecode($_GET['filter']);	
               $_filter = json_decode($_filter);
               
               $filterdata = $_filter[0]->value;
             }  else  {
                 $filterdata = '';
             }
 
             $get_data = DB::table('h_rdepartments')
                 ->select('h_rdepartments.*')
 
             ->where(function($query) use ($filterdata) {
                 $query->where('h_rdepartments.department_code', 'like', '%' . $filterdata . '%')
                 ->orWhere('h_rdepartments.name', 'like', '%' . $filterdata . '%')
                 ->orWhere('h_rdepartments.status', 'like', '%' . $filterdata . '%');
 
             })
             ->orderBy('id', 'DESC')
             ->take($limit)->skip($start)->get();
 
          
          $responce="";
             
             $data = '[ ';
       
               foreach($get_data as $row){
            
                 $data .= '{ ';
                     
                     $data .=  '"id": '. $row->id . ',"department_code": "'.$row->department_code.'","department_name": "'.ucfirst($row->name).'","status": "' .ucfirst($row->status) .'"';
 
                     $data .= '},'; 
           
                   }
                  
                   
                 $data = substr($data, 0, -1);
         
              $totalCount =  DB::table('tbl_asset_department')->count();
          
                 $data .= ']';
                   
                 $responce .= '{"success":true,';
                 $responce .= "\"data\": $data,";
                 $responce .= "\"totalCount\": $totalCount";
                 $responce .= '}';
                 
                   
                 echo $responce;	
     }
 

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function add(Request $request)
    {
        $result =HRdepartment::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = 'HRD001';
			$last_code = $getcode;
			
		  }
		else
		  {
			 $getcode = $result->department_code; 
			 $last_code = ++$getcode; 
			  
		  }
          
       //dd($last_code);  
        return view('Hr_payroll.Hr_department',compact('last_code'));
    }

   
    public function save(Request $request){
    {
       
        $data=new HRdepartment;           
	   
	   if($request->updated_id)
	   {  
		
		 $data = HRdepartment::find($request->updated_id);         
		 $data->department_code      =$request->department_code;
		 $data->name                 =$request->name;
		  $data->status              =$request->status;
		  $data->company_id          = Session::get('company_id');
		  $data->updated_user        = Session::get('user_id');
		 $data->save();

		 return redirect(route('hr_department_list'))->with('successMessage',' HR Department Updated Successfully');
	
	   } else
	       {
			DB::beginTransaction();
			try{ 
				  
				$data->department_code      =$request->department_code;
				$data->name                 =$request->name;
				$data->status              =$request->status;
				$data->company_id          = Session::get('company_id');
				$data->created_user        = Session::get('user_id');
                // DD($data);
                $data->save();
			 
			DB::commit();
			return redirect(route('hr_department_list'))->with('successMessage',' HR Department Added Successfully');
		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('hr_department_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('hr_department_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('hr_department_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   } 

    }
} 
public function edit($id){

    $get_data = HRdepartment::find($id);

 
   if (!is_object($get_data)) {
    return redirect(route('hr_department_list'))->with('successMessage', "No Record Found");
      } 
    return view('Hr_payroll.Hr_department',compact('get_data'));
}
}
