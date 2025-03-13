<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use App\Models\ManageCodeModel;
use App\Models\AssetsCategoryModel;
use DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class AssetsCategoryController extends Controller
{
    //
   public function list()
    {  
	  
	   $get_data=DB::table('tbl_assets_category')->select('tbl_assets_category.*')->get()->all();
	   
		return view('Field_Services.asset_category_list',compact('get_data'));
     }
	 
	 
	public function add()
	 {    
	    $result = DB::table('tbl_assets_category')->select('tbl_assets_category.category_code')->get()->last();
 
		if($result=='')
		  { 
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->assets_category_code; 
		  }
		else
		  {
			$getcode = $result->category_code; 
			 $last_code = ++$getcode; 
		  }  
		 
		$get_data=DB::table('tbl_asset_class')->select('tbl_asset_class.*')->where('tbl_asset_class.status','active')
		->get()->all();
	   
		  return view('Field_Services.asset_category',compact('get_data','last_code'));  
     }
	   
    public function save(Request $request)
	 {   
          	  
	 	$data=new AssetsCategoryModel;
		 
		if($request->updated_id) 
			{
			$pm_s_applieds =implode(",",$request->pm_s_applied);
			$data = AssetsCategoryModel::find($request->updated_id); 
			$data->category_name   = $request->asset_category_name;
			$data->category_code   = $request->asset_category_code;
			$data->asset_class_id  = $request->asset_class_id;  
			$data->status          = $request->status;
			$data->pm_s_applied    = $pm_s_applieds;
			  
			 $data->save();  
			return redirect(route('asset_categories_list'))->with('successMessage','Asset Category Updated Successfully'); 
			}
	    else
	    {

			DB::beginTransaction();
		   try{

				$pm_s_applieds =implode(",",$request->pm_s_applied);
				$data->category_code    = $request->asset_category_code;
				$data->category_name    = $request->asset_category_name;
				$data->asset_class_id   = $request->asset_class_id;  
				$data->status           = $request->status;
				$data->pm_s_applied     = $pm_s_applieds;
				$data->save(); 
			   
		     DB::commit();
		    return redirect(route('asset_categories_list'))->with('successMessage','Asset Category Save Successfully');
           		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return ajax_response(false, [], '', "Please Reload The Page And Try Again",'');  
				 }
				else
				 {
					return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again: " . $exception->getMessage(),$exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return ajax_response(false, [], '', "Oops!!! Something went wrong, please try again" . $exception->getMessage());
			 }

        }
	}
	 
	 public function view($id)
	 {
		 
		$get_data=DB::table('tbl_assets_category')
		   ->leftjoin('tbl_asset_class','tbl_assets_category.asset_class_id','=','tbl_asset_class.id')
		   ->select('tbl_assets_category.*','tbl_asset_class.asset_class_name',) 
		   ->where('tbl_assets_category.id','=',$id)->get();
			 
		return view( 'Field_Services.assets_category_view' ,compact('get_data'));
	 }
	 
	public function edit($id)
	 {
	    $get_data = AssetsCategoryModel::find($id); 
	    $get_data1  = AssetsCategoryModel::get(); 
		 
		$asset_class =  DB::table('tbl_asset_class')
	      ->select('tbl_asset_class.*')
	      ->get()->all();
		  $pm=explode(',',$get_data->pm_s_applied);
		    
		return view('Field_Services.asset_category',compact('get_data','asset_class','get_data1','pm'));
	 } 
	 
    public function asset_category_list_ajax()
	 { 
		  $get_data=DB::table('tbl_assets_category')
	        ->leftjoin('tbl_asset_class','tbl_assets_category.asset_class_id','=','tbl_asset_class.id') 
	        ->select('tbl_assets_category.*','tbl_asset_class.asset_class_name' )
	        ->orderBy('id', 'DESC')
		    ->get();

			$array_data=array();
			foreach($get_data as $key=>$row)
			 {
				 
					$array_data[$key]['code']  		  = $row->category_code;
					$array_data[$key]['name'] 	 	  = ucfirst($row->category_name);
					$array_data[$key]['asset_class']  = ucfirst($row->asset_class_name); 
					$array_data[$key]['pm_s_applied'] = ucfirst($row->pm_s_applied); 
				    $array_data[$key]['status'] 	  = ucfirst($row->status); 
					$array_data[$key]['id']           = $row->id;
			 }   
				
			return Datatables::of($array_data)
			->addColumn('action', function ($array_data) {
			$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
			<a class="dropdown-item" href="add_asset_category/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>
			<a class="dropdown-item" href="assets_category_del/' .$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>';
				
			return $edit_button;
			})
			->rawColumns(['action'])
			->make(true);
		
   }

	 public function del($id){
		 $del= AssetsCategoryModel::find($id)->delete(); 
		 return redirect(route('asset_categories_list'))->with('successMessage','Asset Category Deleted Successfully');
	 }
	 
	 
}
