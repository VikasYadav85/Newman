<?php

namespace App\Http\Controllers;

use App\Models\MRPTypeModel;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;
use App\Models\ManageCodeModel;

class MRPTypeController extends Controller
{
    public function add()
    {
        $result = DB::table('tbl_mrp_type')->select('tbl_mrp_type.mrp_type_code','tbl_mrp_type.id')->orderBy('id', 'DESC')->get()->first(); 
   
        if($result=='') 
          {  
            $getcode = ManageCodeModel::where('id', 1)->first();
            $last_code = $getcode->mrp_type_code;
          }
          
        else
          {
             $getcode = $result->mrp_type_code; 
             $last_code = ++$getcode; 
          }
          return view('Manufacturing.MRP.mrp_type',compact('last_code'));
    }

    
    public function list()
    {
        $plant=DB::table('tbl_mrp_type')->select('tbl_mrp_type.*')->Where('status','=','active')->get();

       return view('Manufacturing.MRP.mrp_type_list',compact('plant'));
    }

    public function mrp_type_list_ajax(Request $request)
    {
  
         
        if ($request->ajax()) {
            $role = login_role_info();
            
             $query =DB::table('tbl_mrp_type')->select('tbl_mrp_type.*');
                if($request->plant_names)
                 {
                  $query->where('tbl_mrp_type.id',$request->plant_names);
                 }
                 $get_data = $query->get(); 
               
             
            $array_data=array();
            foreach($get_data as $key=>$row){ 
                
              $array_data[$key]['mrp_type_code']        	= $row->mrp_type_code;
              $array_data[$key]['description']    		= $row->description;
              $array_data[$key]['abbreviation']    	= $row->abbreviation;
              $array_data[$key]['status'] 	 			= ($row->status);
              $array_data[$key]['id']         			= $row->id;
            } 
                  
            return Datatables::of($array_data)
            ->addColumn('action', function ($array_data) {
            $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">  
           
   
            <a class="dropdown-item" href="mrp_type/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a> ';
                
                        
                    $edit_button .=' </ul>  </div>';
      
            return $edit_button;
            })
            ->rawColumns(['action'])
            ->make(true); 
      
            }
    }


    public function save(Request $request)
    {
        $save=new MRPTypeModel; 
		 
		if($request->updated_id){
      // dd($request); 
			
		$save = MRPTypeModel::find($request->updated_id); 
		$save->mrp_type_code      = $request->mrp_type_code;
		$save->description        = $request->description;
	    $save->abbreviation       = $request->abbreviation;        
        $save->status             = $request->status;
        
         $save->save(); 
        // dd($save); 
        return redirect(route('mrp_type_list'))->with('successMessage','mrp type Updated  Successfully');

     }
    else
     {

        DB::beginTransaction();
		try{

            $save->mrp_type_code       = $request->mrp_type_code;
            $save->description         = $request->description;
            $save->abbreviation        = $request->abbreviation;
            $save->status              = $request->status;
            $save->save(); 

            DB::commit();
            return redirect(route('mrp_type_list'))->with('successMessage','mrp type saved  Successfully');
             
          }

        catch (\Exception $exception)
        {
            
            DB::rollback();

            if ($exception->getCode() == 23000)
             {
                return redirect(route('mrp_type_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
             }
            else
             {
              return redirect(route('mrp_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
             }
            
        }
        catch (\Throwable $exception)
        {
                
            DB::rollback();
            return redirect(route('mrp_type_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
        }

     }

    }


    
    public function edit($id)
    {          
        $get_data = DB::table('tbl_mrp_type')->select('tbl_mrp_type.*')->where('id',$id)->first();
           
          return view('Manufacturing.MRP.mrp_type',compact('get_data'));
          
    }
}
