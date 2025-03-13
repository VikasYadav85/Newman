<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use App\Models\ManageCodeModel;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use Illuminate\Support\Facades\DB;


class PlantController extends Controller
{
    public function add()
    {
        $result = DB::table('plants')->select('plants.plant_code','plants.id') ->orderBy('id', 'DESC')->get()->first(); 
   
        if($result=='') 
          {  
            $getcode = ManageCodeModel::where('id', 1)->first();
            $last_code = $getcode->plants_code;
          }
          
        else
          {
             $getcode = $result->plant_code; 
             $last_code = ++$getcode; 
          }
          return view('Manufacturing.plant',compact('last_code'));
    }

    
    public function list()
    {
        $plant=DB::table('plants')->select('plants.*')->Where('status','=','active')->get();

       return view('Manufacturing.plant_list',compact('plant'));
    }

    public function plant_list_ajax(Request $request)
    {
  

        if ($request->ajax()) {
            $role = login_role_info();
            
             $get_data =DB::table('plants')->select('plants.*')->Where('status','=','active')->get(); 
       
             
            $array_data=array();
            foreach($get_data as $key=>$row){ 
                
              $array_data[$key]['plant_code']        	= $row->plant_code;
              $array_data[$key]['plant_name']    		= $row->plant_name;
              $array_data[$key]['plant_address']    	= $row->plant_address;
              $array_data[$key]['plant_incharge']    		= $row->plant_incharge; 
              $array_data[$key]['status'] 	 			= ($row->status);
              $array_data[$key]['id']         			= $row->id;
            } 
      
            return Datatables::of($array_data)
            ->addColumn('action', function ($array_data) {
            $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">  
           
   
            <a class="dropdown-item" href="edit_plant/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a> ';
                
                        
                    $edit_button .=' </ul>  </div>';
      
            return $edit_button;
            })
            ->rawColumns(['action'])
            ->make(true); 
      
            }
    }


    public function save(Request $request)
    {
        $save=new Plant; 
		 
		if($request->updated_id){
      // dd($request); 
			
		$save = Plant::find($request->updated_id); 
		$save->plant_code      = $request->plant_code;
		$save->plant_name      = $request->plant_name;
	    $save->plant_address   = $request->plant_address;
        $save->plant_incharge  = $request->plant_incharge;
        $save->status  = $request->status;
        
        $save->save(); 
        // dd($save); 
        return redirect(route('plant_list'))->with('successMessage','Plants Updated  Successfully');

     }
    else
     {

        DB::beginTransaction();
		try{

            $save->plant_code       = $request->plant_code;
            $save->plant_name       = $request->plant_name;
            $save->plant_address    = $request->plant_address;
            $save->plant_incharge   = $request->plant_incharge;
            $save->save(); 

            DB::commit();
            return redirect(route('plant_list'))->with('successMessage','Plants saved  Successfully');
             
          }

        catch (\Exception $exception)
        {
            
            DB::rollback();

            if ($exception->getCode() == 23000)
             {
                return redirect(route('plant_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
             }
            else
             {
              return redirect(route('plant_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
             }
            
        }
        catch (\Throwable $exception)
        {
                
            DB::rollback();
            return redirect(route('plant_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
        }

     }

    }


    
    public function edit($id)
    { 
         
        $get_data = DB::table('plants')->select('plants.*')->where('id',$id)->first();
           
          return view('Manufacturing.plant_edit',compact('get_data'));
        // return view('Manufacturing.plant_edit', ['get_data' => $plant]);

          
    }
  
  

    public function update(Request $request, Plant $plant)
    {
        //
    }

    
    public function destroy(Plant $plant)
    {
        //
    }
}
