<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use Illuminate\Http\Request;
use App\Models\AssetDepartmentModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\SupplierModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;

class GradeController extends Controller
{
    public function list(){
        
        $get_data = DB::table('grades')
         ->select('grades.*')->orderBy('id', 'DESC')->get();
        return view('Hr_payroll.grade_list',compact('get_data'));
    }  
	public function grade_ajax_list(Request $request)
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

			$get_data = DB::table('grades')
		        ->select('grades.*')

			->where(function($query) use ($filterdata) {
                $query->where('grades.Grade_Code', 'like', '%' . $filterdata . '%')
				->orWhere('grades.name', 'like', '%' . $filterdata . '%')
				->orWhere('grades.description', 'like', '%' . $filterdata . '%')
				->orWhere('grades.status', 'like', '%' . $filterdata . '%');

            })
			->orderBy('id', 'DESC')
			->take($limit)->skip($start)->get();

		 
		 $responce="";
			
		    $data = '[ ';
      
			  foreach($get_data as $row){
           
				$data .= '{ ';
					
					$data .=  '"id": '. $row->id . ',"Grade_Code": "'.$row->Grade_Code.'","name": "'.ucfirst($row->name).'","description": "'.ucfirst($row->description).'","status": "' .ucfirst($row->status) .'"';

					$data .= '},'; 
          
				  }
				 
				  
				$data = substr($data, 0, -1);
        
			 $totalCount =  DB::table('grades')->count();
		 
				$data .= ']';
				  
				$responce .= '{"success":true,';
				$responce .= "\"data\": $data,";
				$responce .= "\"totalCount\": $totalCount";
				$responce .= '}';
				
				 
				echo $responce;	
    }

    public function add()
    {

        $result =Grade::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = 'GDC001';
			$last_code = $getcode;
			
		  }
		else
		  {
			 $getcode = $result->Grade_Code; 
			 $last_code = ++$getcode; 
			  
		  }
        return view('Hr_payroll.grade',compact('last_code'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function save(Request $request)
    {
        $data=new Grade;           
	   
        if($request->updated_id)
        {  
         
          $data = Grade::find($request->updated_id);         
          $data->Grade_Code      =$request->Grade_Code;
          $data->name                 =$request->name;
           $data->status              =$request->status;
           $data->description              =$request->description;
           $data->company_id          = Session::get('company_id');
           $data->updated_user        = Session::get('user_id');
          $data->save();
 
          return redirect(route('grade_department_list'))->with('successMessage','Grade Updated Successfully');
     
        } else
            {
             DB::beginTransaction();
             try{ 
                   
                 $data->Grade_Code      =$request->Grade_Code;
                 $data->name                 =$request->name;
                 $data->status              =$request->status;
                 $data->description              =$request->description;
                 $data->company_id          = Session::get('company_id');
                 $data->created_user        = Session::get('user_id');
              
                 $data->save();
              
             DB::commit();
             return redirect(route('grade_department_list'))->with('successMessage','Grade Added Successfully');
         
             }
 
             catch (\Exception $exception)
              {
                 
                 DB::rollback();
 
                 if ($exception->getCode() == 23000)
                  {
                     return redirect(route('grade_department_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
                  }
                 else
                  {
                     return redirect(route('grade_department_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                  }
                 
              }
             catch (\Throwable $exception)
              {
                     
                  DB::rollback();
                  return redirect(route('grade_department_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
              }
 
            } 
 
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Grade  $grade
     * @return \Illuminate\Http\Response
     */
    public function show(Grade $grade)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Grade  $grade
     * @return \Illuminate\Http\Response
     */
    public function edit($id)

    {

        $get_data = Grade::find($id);

     
        if (!is_object($get_data)) {
         return redirect(route('grade_department_list'))->with('successMessage', "No Record Found");
           } 
        return view('Hr_payroll.grade',compact('get_data'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Grade  $grade
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Grade $grade)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Grade  $grade
     * @return \Illuminate\Http\Response
     */
    public function destroy(Grade $grade)
    {
        //
    }
}
