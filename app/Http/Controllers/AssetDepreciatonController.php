<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use App\Models\ManageCodeModel;
use App\Models\DepreciationModel;
use App\Models\AssetDepreciationModel;
use App\Models\AssetsCategoryModel;
use DB;
use Session;
use Yajra\Datatables\Datatables;


class AssetDepreciatonController extends Controller
{
    //
	public function list(){   
		return view('Field_Services.asset_depreciation_list');
     }
	 
	public function add(){  
		$get_data=DB::table('tbl_asset_class')->select('tbl_asset_class.*')->where('status', '=', 'active')->OrderByDesc('id')->get();
		 $depreciaton_method = DepreciationModel::where('status','=','active')->OrderByDesc('id')->get();
	    //dd($get_data);
		return view('Field_Services.asset_depreciation',compact('get_data','depreciaton_method'));  
     } 
	   
	     public function save(Request $request) {   
       // dd($request);	 
	 	$data=new AssetDepreciationModel;  
		if($request->updated_id) 
			{
			$data = AssetDepreciationModel::find($request->updated_id);
			$data->asset_class_id=            $request->asset_class_id;
			$data->asset_category_id=         $request->asset_Category_id;
			$data->depreciaton_method=     	  $request->depreciaton_method;  
			$data->depreciaton_apply=		  $request->depreciation_apply;
			$data->depreciaton_value=		  $request->depreciation_value;
			$data->debit_gl                   = $request->debit_gl;
			$data->credit_gl                  = $request->credit_gl;
			$data->status=					  $request->status;
			$data->company_id                 = Session::get('company_id');
			$data->updated_user               = Session::get('user_id');
			
			 $data->save();  
			return redirect(route('asset_depreciation_list'))->with('successMessage','Asset Depreciation Updated Successfully'); 
			}
		else
			{ 
			$data->asset_class_id=              $request->asset_class_id;
			$data->asset_category_id=           $request->asset_Category_id;
			$data->depreciaton_method=      	$request->depreciaton_method;  
			$data->depreciaton_apply=		    $request->depreciation_apply;
			$data->depreciaton_value=		    $request->depreciation_value;
			$data->debit_gl                     = $request->debit_gl;
			$data->credit_gl                    = $request->credit_gl;
			$data->status=					    $request->status;
			$data->company_id                   = Session::get('company_id');
			$data->updated_user                 = Session::get('user_id');
			$data->save();  
			    
		    return redirect(route('asset_depreciation_list'))->with('successMessage','Asset Depreciation Save Successfully'); 
			}
		}
	 
	public function view($id)
		{ 
		$get_data=DB::table('tbl_asset_depreciation')
		->leftjoin('tbl_asset_class','tbl_asset_depreciation.asset_class_id','=','tbl_asset_class.id')
		->leftjoin('tbl_assets_category','tbl_asset_depreciation.asset_category_id','=','tbl_assets_category.id') 
		
	    ->select('tbl_asset_depreciation.*','tbl_asset_class.asset_class_name','tbl_assets_category.category_name' ) 
		->where('tbl_asset_depreciation.id','=',$id)->get(); 

		if (!is_object($get_data)) {
			return redirect(route('asset_depreciation_list'))->with('successMessage', "No Record Found");
			  } 
		 // dd($get_data); 
		return view( 'Field_Services.asset_depreciation_view' ,compact('get_data'));
		}
	 
	public function edit($id)
		{
	    $get_data = AssetDepreciationModel::find($id);   
		$asset_class =  DB::table('tbl_asset_class')->select('tbl_asset_class.*')->where('status', '=', 'active')->get()->all();
		
		if (!is_object($get_data)) {
			return redirect(route('asset_depreciation_list'))->with('successMessage', "No Record Found");
			  } 
		 $depreciaton_method = DepreciationModel::where('status','=','active')->get(); 
		return view('Field_Services.asset_depreciation',compact('get_data','asset_class','depreciaton_method' ));
		} 
	 
	 public function asset_depreciation_list_ajax()
	  { 
	    
	      $get_data=DB::table('tbl_asset_depreciation')
		  ->leftjoin('tbl_asset_class','tbl_asset_depreciation.asset_class_id','=','tbl_asset_class.id')
		  ->leftjoin('tbl_assets_category','tbl_asset_depreciation.asset_category_id','=','tbl_assets_category.id')
		  ->leftjoin('tbl_depreciation','tbl_asset_depreciation.depreciaton_method','=','tbl_depreciation.id')
		  
	       ->select('tbl_asset_depreciation.*','tbl_asset_class.asset_class_name','tbl_assets_category.category_name','tbl_depreciation.depresion_code','tbl_depreciation.description' )->get(); 

		   $stock_requests = [];
		   foreach ($get_data as $key => $get_filters) {
			   $stock_requests[$key]['asset_class_name'] = $get_filters->asset_class_name;
			   $stock_requests[$key]['category_name'] = ucfirst($get_filters->category_name); // Assuming  
			   $stock_requests[$key]['description'] = $get_filters->description;
			   $stock_requests[$key]['depreciaton_apply'] = $get_filters->depreciaton_apply;
			   $stock_requests[$key]['consumption'] = $get_filters->depreciaton_value;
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
						   <a class="dropdown-item" href="type/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
                        <a class="dropdown-item" href="assets_depreciation_del/' . $stock_requests['id'] .'"><i class="fas fa-trash" aria-hidden="true"> Delete</i> </a>
	
					   </ul>
				   </div>';
    
				   return $edit_button;
			   })
			   ->rawColumns(['action'])
			   ->make(true);
	  }

	 public function del($id){
		 $del= AssetDepreciationModel::find($id)->delete(); 
		 return redirect(route('asset_depreciation_list'))->with('successMessage','Asset Depreciation Deleted Successfully');
	 }
	  
	public function get_category_data($asset_class,$selcted_cat){
		//dd($asset_class);
		$category=AssetsCategoryModel::all()->sortByDesc('id')->where('asset_class_id',$asset_class)->where('status', '=', 'active');
          ?>
       <option  value="">     </option> 
		<?php  

		foreach($category as $category)
		  {
			?> 
			  <option  <?php if($category->id==$selcted_cat){ echo "selected"; } ?> value="<?php echo $category->id ?>"  ><?php echo $category->category_code.' - '.ucfirst($category->category_name) ?></option>	
		    <?php  	   	
		  } 
	}
	  
}
