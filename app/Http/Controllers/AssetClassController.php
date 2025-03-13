<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetClassModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\SupplierModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;
 
class AssetClassController extends Controller
{
     
    public function list(){
        
        $get_data = DB::table('tbl_asset_class')
         ->select('tbl_asset_class.*')->orderBy('id', 'DESC')->get();
         
        return view('Field_Services.asset_class_list',compact('get_data'));
    }
	public function asset_class_list_ajax(Request $request)
	 {
		    
			$get_data = DB::table('tbl_asset_class')
		        ->select('tbl_asset_class.*')
			    ->get();
 
		$stock_requests = [];
		foreach ($get_data as $key => $get_filters) {
			$stock_requests[$key]['asset_class_code'] = $get_filters->asset_class_code;
			$stock_requests[$key]['asset_class_name'] = ucfirst($get_filters->asset_class_name); 
			$stock_requests[$key]['status'] = ucfirst($get_filters->status);
			$stock_requests[$key]['id'] = $get_filters->id;
		}
		
		return Datatables::of($stock_requests)
			->addColumn('action', function ($stock_requests) {
				$edit_button = '<div class="dropdown">
					<button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary ">
						<i class="fas fa-ellipsis-v"></i>
					</button>
					<ul class="dropdown-menu" style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
						<a class="dropdown-item" href="asset_class/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
 
 
					</ul>
				</div>';

 
				return $edit_button;
			})
			->rawColumns(['action'])
			->make(true);
	  
    }



    public function add(){

		$result = AssetClassModel::select('id','asset_class_code')
		->orderByDesc('id')
		->first();

        // $result =AssetClassModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->asset_class_code;
		  }
		else
		  {
			 $getcode = $result->asset_class_code; 
			 $last_code = ++$getcode; 
		  }
          
       // $asset_c =  AssetCategoryModel::where('status','=','active')->get();
         
        return view('Field_Services.asset_class',compact('last_code'));
    }

    // public function view($id){
        
    //   $get_data = DB::table('tbl_asset_master as master')
    //     ->leftJoin('tbl_supplier','master.supplier_id','=','tbl_supplier.id')
    //     ->leftJoin('tbl_asset_category as asset','master.asset_category_id','=','asset.id')
    //     ->select('master.*','tbl_supplier.supplier_code','tbl_supplier.supplier_name','asset.asset_category_code','asset.asset_category_name')
    //     ->where('master.id',$id)->get()->first();
 
    //   return view('Field_Services.asset_master_view',compact('get_data'));
    // }

    public function edit($id){

        $get_data = AssetClassModel::find($id);
     if (!is_object($get_data)) {
	return redirect(route('asset_class_list'))->with('successMessage', "No Record Found");
	  } 
        return view('Field_Services.asset_class',compact('get_data'));
    }

    public function save(Request $request){

	   $data=new AssetClassModel;           
	   
	   if($request->updated_id)
	   {  
		
		 $data = AssetClassModel::find($request->updated_id);         
		 $data->asset_class_code          = $request->asset_class_code;
		 $data->asset_class_name          = $request->asset_class_name;
		 $data->status                    = $request->status;
		 $data->company_id                = Session::get('company_id');
		 $data->updated_user              = Session::get('user_id');
		 $data->save();

		 return redirect(route('asset_class_list'))->with('successMessage','Asset Class Updated Successfully');
	
	   }
	 else
	  {
			DB::beginTransaction();
			try{

             $data->asset_class_code     = $request->asset_class_code;
             $data->asset_class_name     = $request->asset_class_name;
             $data->status               = $request->status;
			 $data->company_id           = Session::get('company_id');
			 $data->created_user         = Session::get('user_id');
			 $data->save();
			 
			 DB::commit();
			 return redirect(route('asset_class_list'))->with('successMessage','Asset Class Added Successfully');
          		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
				
					return redirect(route('asset_class_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('asset_class_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('asset_class_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   } 

    }


}
