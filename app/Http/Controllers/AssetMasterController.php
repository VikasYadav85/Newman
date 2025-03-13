<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetMasterModel;
use App\Models\ManageCodeModel;
use App\Models\DepreciationModel;
use App\Models\AssetCategoryModel;
use App\Models\SupplierModel;
use App\Models\SitesModels;
use App\Models\CountryTypeModel;
use App\Models\CityTypeModel;
use App\Models\CategoryFormModel;
use App\Models\AssetLocationModel;
use App\Models\AssetDepartmentModel;
use App\Models\AssetClassModel;
use App\Models\AssetsCategoryModel; 
use App\Models\EmployeesModel; 
use Illuminate\Support\Facades\Storage;  
use Session;
use Illuminate\Http\Response;

use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
 
class AssetMasterController extends Controller
{
    
    public function list(){
        
        $get_datas = DB::table('tbl_asset_master')
        ->leftJoin('tbl_supplier','tbl_asset_master.supplier_id','=','tbl_supplier.id')
        ->select('tbl_asset_master.*','tbl_supplier.supplier_code','tbl_supplier.supplier_name')->orderBy('id', 'DESC')->get();
        // dd($get_datas);
        return view('Field_Services.asset_master_list',compact('get_datas'));
    }
	public function asset_master_list_ajax(Request $request)
	 {
		    
		 $get_data = DB::table('tbl_asset_master')
           ->leftJoin('tbl_supplier','tbl_asset_master.supplier_id','=','tbl_supplier.id')
           ->select('tbl_asset_master.*','tbl_supplier.supplier_code','tbl_supplier.supplier_name')->get(); 

			 
		$stock_requests = [];
		foreach ($get_data as $key => $get_filters) {
       
			$stock_requests[$key]['asset_code'] = $get_filters->asset_code;
			$stock_requests[$key]['asset_description'] = ucfirst($get_filters->asset_description); // Assuming  
			$stock_requests[$key]['serial_number'] = $get_filters->serial_number;
			$stock_requests[$key]['model_number'] = $get_filters->model_number;
			$stock_requests[$key]['supplier_code'] = $get_filters->supplier_code.'/'.$get_filters->supplier_name;
			$stock_requests[$key]['manufacturer'] = $get_filters->manufacturer;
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
					    	<a class="dropdown-item" href="asset_master/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
							<a class="dropdown-item" data-toggle="modal" data-toggle="modal" data-target="#view'. $stock_requests['id'] .'"><i class="fas fa-qrcode qrcode" aria-hidden="true"> QR</i> </a>
							<a class="dropdown-item" data-toggle="modal" href="asset_master_view/' . $stock_requests['id'] . '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>

					</ul>
				</div>';

 
				return $edit_button;
			})
			->rawColumns(['action'])
			->make(true);
		 	 
    }
 
		public function get_asset_category($asset_class,$asset_cat_select)
		{
			//dd($asset_class);
			$asset_category=AssetsCategoryModel::all()->sortByDesc('id')->where('asset_class_id',$asset_class)->where('status', '=', 'active');
			//dd($asset_category); 
			 ?>
		   <option  value="">     </option>
		   <?php
		foreach($asset_category as $asset_category)
		  {
			?> 
			 
			  <option  <?php if($asset_category->id==$asset_cat_select){ echo "selected"; } ?> value="<?php echo $asset_category->id ?>"  ><?php echo $asset_category->category_code.' - '.ucfirst($asset_category->category_name) ?></option>	
		    <?php  	   	
		  }
 
	  }
	   
    public function add(){

		$result = AssetMasterModel::select('id','asset_code')
		->orderByDesc('id')
		->first();
        // $result =AssetMasterModel::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->asset_code;
		  }
		else
		  {
			 $getcode = $result->asset_code; 
			 $last_code = ++$getcode; 
		  }
          
        $asset_c =  AssetCategoryModel::where('status','=','active')->OrderByDesc('id')->get();
        $supplier = SupplierModel::where('status','=','active')->OrderByDesc('id')->get();
        $site = SitesModels::where('status','=','active')->OrderByDesc('id')->get();
        $accum_method = DepreciationModel::where('status','=','active')->OrderByDesc('id')->get();
        $location = AssetLocationModel::where('status','=','active')->OrderByDesc('id')->get();
        $department = AssetDepartmentModel::where('status','=','active')->OrderByDesc('id')->get();
        $asset_class = AssetClassModel::where('status','=','active')->OrderByDesc('id')->get();
        $city = CityTypeModel::where('status','=','active')->OrderByDesc('id')->get(); 
		$person = EmployeesModel::where('status','=','active')->OrderByDesc('id')->get(); 
		 
        return view('Field_Services.asset_master',compact('last_code','asset_c','supplier','site','accum_method','location','department','asset_class','city','person'));
    }

    public function view($id){
        
      $get_data = DB::table('tbl_asset_master as master')
        ->leftJoin('tbl_supplier','master.supplier_id','=','tbl_supplier.id')
        ->leftJoin('tbl_employees','master.person','=','tbl_employees.id') 
        ->leftJoin('tbl_depreciation as depreciation','master.accum_method','=','depreciation.id')
        ->leftJoin('tbl_assets_category as asset_c','master.asset_category_id','=','asset_c.id')
        ->leftJoin('tbl_asset_department as asset_d','master.department','=','asset_d.id')
        ->leftJoin('tbl_asset_location as asset_l','master.location','=','asset_l.id')
        ->leftJoin('tbl_city as city','master.city','=','city.id')
        ->leftJoin('tbl_sites as sites','master.site','=','sites.id')
        ->leftJoin('tbl_asset_class as class','master.asset_class','=','class.id')
        ->select('master.*','tbl_supplier.supplier_code','tbl_supplier.supplier_name','asset_c.category_code','asset_c.category_name','asset_d.department_code','asset_d.name','depreciation.depresion_code','depreciation.description','asset_l.asset_location_code','asset_l.location_name','city.city_code','city.city_name','sites.site_name','sites.site_code','class.asset_class_code','class.asset_class_name','tbl_employees.emp_code','tbl_employees.emp_name')
        ->where('master.id',$id)->get()->first(); 
		 
      return view('Field_Services.asset_master_view',compact('get_data'));
    }

    public function edit($id){

        $get_data = AssetMasterModel::find($id);
	
		if (!is_object($get_data)) {
			return redirect(route('asset_class_list'))->with('successMessage', "No Record Found");
			  } 
        $asset_c =  AssetCategoryModel::where('status','=','active')->get(); 
        $supplier = SupplierModel::where('status','=','active')->get();
		$site = SitesModels::where('status','=','active')->get(); 
        $location = AssetLocationModel::where('status','=','active')->get();
        $department = AssetDepartmentModel::where('status','=','active')->get();
        $asset_class = AssetClassModel::where('status','=','active')->get();
		 $accum_method = DepreciationModel::where('status','=','active')->get();
        $city = CityTypeModel::where('status','=','active')->get(); 
		$person = EmployeesModel::where('status','=','active')->get(); 
		$last_code = $get_data->asset_code;
		
        return view('Field_Services.asset_master',compact('last_code','asset_c','supplier','site','accum_method','location','department','asset_class','city','get_data','person'));
    }
  
    public function save(Request $request){
      
	    $data=new AssetMasterModel;
	    $logo_images=$request->file('asset_pic');
		 // dd($logo_images);
		   if($logo_images)
			 { 
			  $data=new AssetMasterModel;
			  $filenameWithExt = $request->file('asset_pic')->getClientOriginalName();
			  // Get just filename
			  $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
			  // Get just ext
			  $extension = $request->file('asset_pic')->getClientOriginalExtension();
			  //Filename to store
			  $fileNameToStore = $filename.'_'.time().'.'.$extension;                       
			  // Upload Image
			  $path = $request->file('asset_pic')->storeAs('public/assetmaster', $fileNameToStore);
			 }
		   elseif($request->updated_id !='' && $logo_images == '')
			 {
			   $old_path = AssetMasterModel::find($request->updated_id);;
			   $path= $old_path->asset_pic;
			 } 
		   else
			{
			$path = '';
			}	 	
		  //  dd($path);
		 
	   if($request->updated_id)
	   {   
		 $data = AssetMasterModel::find($request->updated_id);         
		 $data->asset_code          =$request->asset_code;
		 $data->asset_category_id   =$request->asset_category;
		 $data->serial_number       =$request->serial_number;
		 $data->model_number	    =$request->model_number;  
		 $data->aquisition_date     =$request->aquisition_date;
		 $data->sap_code            =$request->sap_code;
		 $data->supplier_id         =$request->supplier_id;
		 $data->manufacturer        =$request->manufacturer;
		 $data->country_of_origin   =$request->country_of_origin;
		 $data->asset_description   =$request->asset_description;
		 $data->asset_class         =$request->asset_class;
		 $data->asset_tag_id        =$request->asset_tag_id;
		 $data->brand               =$request->brand;
		 $data->asset_pic=$path;	
		 $data->asset_bar_code      =$request->asset_bar_code;
		 $data->depreciable_asset   =$request->depreciable_asset;
		 $data->site         	    =$request->site;
		 $data->location            =$request->location;
		 $data->city                =$request->city;
		 $data->department          =$request->department;
		 $data->person              =$request->person;
		 $data->assigned_date       =$request->assigned_date;
		 $data->valid_upto_date     =$request->valid_upto_date;
		 $data->purchase_date       =$request->purchase_date;
		 $data->purchase_cost       =$request->purchase_cost;
		 $data->deprecation_start_date   =$request->deprecation_start_date;
		 $data->asset_life          =$request->asset_life;
		 $data->deprecation_value   =$request->deprecation_value;
		 $data->salvage             =$request->salvage;
		 $data->accum_deprecation   =$request->accum_deprecation;
		 $data->accum_method        =$request->accum_method;
		 $data->net_book_value      =$request->net_book_value;
		// $data->status              =$request->status; 
		$data->company_id           = Session::get('company_id');
        $data->updated_user         = Session::get('user_id');
		 $data->save();

		 return redirect(route('asset_master_list'))->with('successMessage','Asset Master Updated Successfully');
	
	   } else
	       {
			
			DB::beginTransaction();
		try{

					$data->asset_code          =$request->asset_code;
					$data->asset_category_id   =$request->asset_category;
					$data->serial_number       =$request->serial_number;
					$data->model_number	    =$request->model_number;  
					$data->aquisition_date     =$request->aquisition_date;
					$data->sap_code            =$request->sap_code;
					$data->supplier_id         =$request->supplier_id;
					$data->manufacturer        =$request->manufacturer;
					$data->country_of_origin   =$request->country_of_origin;
					$data->asset_description   =$request->asset_description;
					$data->asset_class         =$request->asset_class;
					$data->asset_tag_id        =$request->asset_tag_id;
					$data->brand               =$request->brand;
					$data->asset_pic=$path;
					$data->asset_bar_code      =$request->asset_bar_code;
					$data->depreciable_asset   =$request->depreciable_asset;
					$data->site         	    =$request->site;
					$data->location            =$request->location;
					$data->city                =$request->city;
					$data->department          =$request->department;
					$data->person              =$request->person;
					$data->assigned_date       =$request->assigned_date;
					$data->valid_upto_date     =$request->valid_upto_date;
					$data->purchase_date       =$request->purchase_date;
					$data->purchase_cost       =$request->purchase_cost;
					$data->deprecation_start_date   =$request->deprecation_start_date;
					$data->asset_life          =$request->asset_life;
					$data->deprecation_value   =$request->deprecation_value;
					$data->salvage             =$request->salvage;
					$data->accum_deprecation   =$request->accum_deprecation;
					$data->accum_method        =$request->accum_method;
					$data->net_book_value      =$request->net_book_value;
					// $data->status              =$request->status; 
					$data->company_id           = Session::get('company_id');
					$data->created_user         = Session::get('user_id');
					$data->save();
			  
				DB::commit();
				return redirect(route('asset_master_list'))->with('successMessage','Asset Master Added Successfully');
			 			
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('asset_master_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					
				return redirect(route('asset_master_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					 
				 DB::rollback();
				 return redirect(route('asset_master_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		   }  
    }
 
}
