<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\LanguageModel; 
use App\Models\ManageCodeModel;
use App\Models\CountryTypeModel;
use Session;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;
 
class LanguageController extends Controller
{
    //
    public function list(){

        return view('Parameters_Configuration.language_list');
    }



    public function add(){

        $result =LanguageModel::get()->sortByDesc('id')->first();
		if($result=='')
	      {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->language_code;
		  }
		else
		  {
			 $getcode = $result->language_code; 
			 $last_code = ++$getcode;
		  } 
      $country= CountryTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');

        return view('Parameters_Configuration.language',compact('last_code','country'));

    }

    public function edit($id){

      $get_data=LanguageModel::find($id);

      if (!is_object($get_data)) {
        return redirect(route('language_list'))->with('successMessage', "No Record Found");
          } 

		  $last_code = $get_data->language_code;
      $country= CountryTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		
		return view('Parameters_Configuration.language',compact('get_data','last_code','country'));

    }


    public function save(Request $request)
	{
		$data=new LanguageModel;			
		if($request->updated_id) 
		  {
            
          $data = LanguageModel::find($request->updated_id);
          $data->language_code   = $request->language_code;
          $data->language_name   = $request->language_name;
          $data->country_id      = $request->country;
          $data->updated_user    = Session::get('user_id');
          $data->status          = $request->status;
          $data->save();
          return redirect(route('language_list'))->with('successMessage','Language Updated Successfully');
		  } 
	    else 
	      {
          DB::beginTransaction();
          try{

              $data->language_code  = $request->language_code;
              $data->language_name  = $request->language_name;
              $data->country_id     = $request->country;
              $data->created_user   = Session::get('user_id');
              $data->status         = $request->status;
              $data->save();

            DB::commit();
            return redirect(route('language_list'))->with('successMessage','Language Added Successfully');
                
            }

            catch (\Exception $exception)
            {
              
              DB::rollback();

              if ($exception->getCode() == 23000)
              {
                return redirect(route('language_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
              }
              else
              {
                return redirect(route('language_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
              }
              
            }
              catch (\Throwable $exception)
            {
                
              DB::rollback();
              return redirect(route('language_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
            }

		  }	
		
	 }
       
   public function language_list_ajax(Request $request)
  {
    ini_set('memory_limit',-1);
			
    if ($request->ajax())
     {
      
      $get_data = DB::table('tbl_language')
            ->select('tbl_language.*')
            ->orderBy('id', 'DESC')
            ->get();
              
     $warehouse_stock=array();
     foreach($get_data as $key=>$get_filter)
      {
          
         $warehouse_stock[$key]['language_code']  = $get_filter->language_code;
         $warehouse_stock[$key]['language_name']  = $get_filter->language_name;
         $warehouse_stock[$key]['status']         = $get_filter->status;
         $warehouse_stock[$key]['id']             = $get_filter->id;
 
     }  
     return Datatables::of($warehouse_stock)
       ->addColumn('action', function ($warehouse_stock) {
         $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="language/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a></ul> </div>';
           
         return $edit_button;  
       })
     ->rawColumns(['action'])
     ->make(true);
     }
  }


  //This function is use for get api

  public function language_details() 
  {
   $get_data=DB::table('tbl_language')
   ->select('tbl_language.id','tbl_language.language_code','tbl_language.language_name')
   ->where('tbl_language.status','=',"active")
   ->get();

   if($get_data !='') 
    {  
       return array('Result'=>$get_data, 'API_Status' => 1, 'Message' => "Language Details");
    }
    else 
    {
      return array('Result'=>[], 'API_Status' => 0, 'Message' => "Language Details Not Found");
    } 
  } 

    
}
