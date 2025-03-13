<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\AssetDisposalCodeModels;
use App\Models\ManageCodeModel;
use DB;
use Session;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class AssetDisposalCodeController extends Controller
 
{
    //
    public function list(){
        
        $get_data = DB::table('tbl_asset_disposal_code')
         ->select('tbl_asset_disposal_code.*')->orderBy('id', 'DESC')->get();
        // dd($get_data);
        return view('Field_Services.asset_disposal_code_list',compact('get_data'));
    }
	public function asset_disposal_code_list_ajax(Request $request)
	 {
		   
		ini_set('memory_limit',-1);
			
		if ($request->ajax())
		 {
			
			$get_data = DB::table('tbl_asset_disposal_code')
		        ->select('tbl_asset_disposal_code.*')
                ->orderBy('id', 'DESC')
			    ->get();
 
		 $warehouse_stock=array();
		 foreach($get_data as $key=>$get_filter)
		  {
				 
			   $warehouse_stock[$key]['disposal_code']  = $get_filter->disposal_code;
			   $warehouse_stock[$key]['description']    = $get_filter->description;
			   $warehouse_stock[$key]['dispose_condi']  = $get_filter->dispose_condition== '1' ? 'Condition Code':($get_filter->dispose_condition== '2' ? 'Reason For Disposal Code':($get_filter->dispose_condition== '3' ? 'Method of Disposal Code': ''));
			   $warehouse_stock[$key]['status']         = $get_filter->status;
			   $warehouse_stock[$key]['id']             = $get_filter->id;

		 }  
	     return Datatables::of($warehouse_stock)
		   ->addColumn('action', function ($warehouse_stock) {
			   $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="asset_disposal_code/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a></ul> </div>';
			   
			   return $edit_button;  
		   })
	      ->rawColumns(['action'])
	      ->make(true);
	   }
    }


    public function add(){
		$result = AssetDisposalCodeModels::select('id','disposal_code')
		->orderByDesc('id')
		->first();
        // $result =AssetDisposalCodeModels::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->disposal_code;
		  }
		else
		  {
			 $getcode = $result->disposal_code; 
			 $last_code = ++$getcode; 
		  }
          
       // $asset_c =  AssetCategoryModel::where('status','=','active')->get();
         
        return view('Field_Services.asset_disposal_code',compact('last_code'));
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

        $get_data = AssetDisposalCodeModels::find($id);

		if (!is_object($get_data)) {
			return redirect(route('asset_disposal_code_list'))->with('successMessage', "No Record Found");
			  } 
        return view('Field_Services.asset_disposal_code',compact('get_data'));
    }

    public function save(Request $request){
	//dd($request);
	   $data=new AssetDisposalCodeModels;           
	   
	   if($request->updated_id)
	   {  
		
		 $data = AssetDisposalCodeModels::find($request->updated_id);         
		 $data->disposal_code           =$request->disposal_code;
		 $data->description             =$request->description;
		 $data->dispose_condition       =$request->dispose_condition;
		  $data->status                 =$request->status;
		  $data->company_id             = Session::get('company_id');
		  $data->updated_user           = Session::get('user_id');
		 $data->save();

		 return redirect(route('asset_disposal_code_list'))->with('successMessage','Asset Disposal Code Updated Successfully');
	
	   } else
	       {
			DB::beginTransaction();
			try{ 
				$data->disposal_code            =$request->disposal_code;
				$data->description              =$request->description;
				$data->dispose_condition        =$request->dispose_condition;
				$data->status                  =$request->status;
				$data->company_id              = Session::get('company_id');
				$data->created_user            = Session::get('user_id');
				$data->save();
			 
			DB::commit();
			return redirect(route('asset_disposal_code_list'))->with('successMessage','Asset Disposal Code Added Successfully');
            		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('asset_disposal_code_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('asset_disposal_code_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('asset_disposal_code_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   } 

    }


}
