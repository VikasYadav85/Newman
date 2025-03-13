<?php

namespace App\Http\Controllers;

use App\Models\Designation;
use Illuminate\Http\Request;
use App\Models\AssetDepartmentModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\SupplierModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
class DesignationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function list(){
        
        $get_data = DB::table('designations')
         ->select('designations.*')->orderBy('id', 'DESC')->get();
        //dd($get_data);
        return view('Hr_payroll.designation_list',compact('get_data'));
    }

    public function designation_ajax_list(Request $request)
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

    $get_data = DB::table('designations')
        ->select('designations.*')

    ->where(function($query) use ($filterdata) {
        $query->where('designations.Designation_Code', 'like', '%' . $filterdata . '%')
        ->orWhere('designations.name', 'like', '%' . $filterdata . '%')
        ->orWhere('designations.status', 'like', '%' . $filterdata . '%');

    })
    ->orderBy('id', 'DESC')
    ->take($limit)->skip($start)->get();

 
 $responce="";
    
    $data = '[ ';

      foreach($get_data as $row){
   
        $data .= '{ ';
            
            $data .=  '"id": '. $row->id . ',"Designation_Code": "'.$row->Designation_Code.'","name": "'.ucfirst($row->name).'","status": "' .ucfirst($row->status) .'"';

            $data .= '},'; 
  
          }
         
          
        $data = substr($data, 0, -1);

     $totalCount =  DB::table('designations')->count();
 
        $data .= ']';
          
        $responce .= '{"success":true,';
        $responce .= "\"data\": $data,";
        $responce .= "\"totalCount\": $totalCount";
        $responce .= '}';
        
          
        echo $responce;	
}

    public function add ()
    {
        $result =Designation::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = 'DTC001';
			$last_code = $getcode;
			
		  }
		else
		  {
   
			 $getcode = $result->Designation_Code; 
			 $last_code = ++$getcode; 
			  
		  }
          
       //dd($last_code);  
        return view('Hr_payroll.designation',compact('last_code'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function save(Request $request){

        $data=new Designation;           
        
        if($request->updated_id)
        {  
         
          $data = Designation::find($request->updated_id);         
          $data->Designation_Code      =$request->Designation_Code;
          $data->name                 =$request->name;
           $data->status              =$request->status;
           $data->company_id          = Session::get('company_id');
           $data->updated_user        = Session::get('user_id');
   
          $data->save();
 
          return redirect(route('designation_department_list'))->with('successMessage','Designation Updated Successfully');
     
        } else
            {
             DB::beginTransaction();
             try{ 
                   
                 $data->Designation_Code       =$request->Designation_Code;
                 $data->name                 =$request->name;
                 $data->status              =$request->status;
                 $data->company_id          = Session::get('company_id');
                 $data->created_user        = Session::get('user_id');

                 $data->save();
              
             DB::commit();
             return redirect(route('designation_department_list'))->with('successMessage','Designation Added Successfully');
         
             }
 
             catch (\Exception $exception)
              {
                 
                 DB::rollback();
 
                 dd($exception);
                 if ($exception->getCode() == 23000)
                  {
                     return redirect(route('designation_department_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
                  }
                 else
                  {
                     return redirect(route('designation_department_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                  }
                 
              }
             catch (\Throwable $exception)
              {
                     
                  DB::rollback();
                  return redirect(route('designation_department_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
              }
 
            } 
 
     }
 

     public function edit($id){

      $get_data = Designation::find($id);
// dd($get_data);
   
   if (!is_object($get_data)) {
  return redirect(route('designation_department_list'))->with('successMessage', "No Record Found");
    } 
      return view('Hr_payroll.designation',compact('get_data'));
  }
    public function view($id)
    {
        dd($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Designation  $designation
     * @return \Illuminate\Http\Response
     */
   

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Designation  $designation
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Designation $designation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Designation  $designation
     * @return \Illuminate\Http\Response
     */
    public function destroy(Designation $designation)
    {
        //
    }
}
