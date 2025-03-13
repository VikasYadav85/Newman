<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SparePartMasterModel; 
use App\Models\ManageCodeModel; 
use Session;
use Illuminate\Support\Facades\DB; 
use App\Models\AssetBinLocationModel;
use App\Models\AssetMasterModel;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class SparePartMasterController extends Controller
{ 
 
    public function list()
    {  
    return view('Field_Services.spare_part_master_list');  
    } 
	 
	public function save(Request $request){ 
	 $save=new SparePartMasterModel; 
	 $upload_pic=$request->file('upload_pic'); 
		if($upload_pic) {   
		   $filenameWithExt = $request->file('upload_pic')->getClientOriginalName();
			// Get just filename
			$filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
		    // Get just ext
			$extension = $request->file('upload_pic')->getClientOriginalExtension();
			//Filename to store
			$fileNameToStore = $filename.'_'.time().'.'.$extension;                       
		    // Upload Image
			$path = $request->file('upload_pic')->storeAs('public/sparemaster', $fileNameToStore);
			} 
			elseif($request->updated_id !='' && $upload_pic == '')
			{
			$old_path = SparePartMasterModel::find($request->updated_id);
			$path= $old_path->upload_pic;  
			}else{
			$path = '';
			}
		if($request->updated_id){
		$save = SparePartMasterModel::find($request->updated_id); 
		//$save->spare_code          	=$request->spare_code;  
        $save->spare_name   		=$request->spare_name;
        $save->serial_number   		=$request->serial_number;
        $save->uom_id   			=$request->uom_id;
        $save->unit_price   		=$request->unit_price;
        $save->manufacturer_code   	=$request->manufacturer_code;
        $save->manufacturer   		=$request->manufacturer;
        $save->link_to_asset   		=$request->link_to_asset;
        $save->upload_pic   		=$path;
        $save->location   			=$request->location;
        $save->bin_number   		=$request->bin_number;
        $save->mininum_order_qty   	=$request->mininum_order_qty;
        $save->safety_stock_qty   	=$request->safety_stock_qty;
        $save->available_stock   	=$request->available_stock; 
        $save->status            	=$request->status; 
		$save->company_id           = Session::get('company_id');
        $save->updated_user         = Session::get('user_id');
		$save->save();
		return redirect(route('spare_part_master_list'))->with('successMessage','Spare Part Updated Successfully');
		}else{ 
				
			DB::beginTransaction();
		    try{

			$save->spare_code          	=$request->spare_code;
			$save->spare_name   		=$request->spare_name;
			$save->serial_number   		=$request->serial_number;
			$save->uom_id   			=$request->uom_id;
			$save->unit_price   		=$request->unit_price;
			$save->manufacturer_code   	=$request->manufacturer_code;
			$save->manufacturer   		=$request->manufacturer;
			$save->link_to_asset   		=$request->link_to_asset;
			$save->upload_pic   		=$path;
			$save->location   			=$request->location;
			$save->bin_number   		=$request->bin_number;
			$save->mininum_order_qty   	=$request->mininum_order_qty;
			$save->safety_stock_qty   	=$request->safety_stock_qty;
			$save->available_stock   	=$request->available_stock; 
			$save->status            	=$request->status;
			$save->company_id           = Session::get('company_id');
			$save->created_user         = Session::get('user_id');
			$save->save(); 

				DB::commit();
				return redirect(route('spare_part_master_list'))->with('successMessage','Spare Part Added Successfully');	
					
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('spare_part_master_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('spare_part_master_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('spare_part_master_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		} 
	}
	
	public function add( ){ 

		$result = SparePartMasterModel::select('id','spare_code')
		->orderByDesc('id')
		->first();

		// $result =SparePartMasterModel::get()->sortByDesc('id')->first();
		if($result=='')
		{
		$getcode = ManageCodeModel::where('id', 1)->first();
		$last_code = $getcode->spare_part_code; 
		}
		else
		{
		$getcode = $result->spare_code; 
		$last_code = ++$getcode; 
		} 
		$uom = DB::table('tbl_unit_of_measurement')->select('tbl_unit_of_measurement.*')->where('status','=','active')->OrderByDesc('id')->get();
		$location = DB::table('tbl_asset_location')->select('tbl_asset_location.*')->where('status','=','active')->OrderByDesc('id')->get();
		$bin_number = AssetBinLocationModel::where('status','=','active')->get();
	 	$asset_links =AssetMasterModel::get()->sortByDesc('id');
		return view('Field_Services.spare_part_master',compact('last_code','uom','location','bin_number','asset_links'));
	}

	public function edit($id){
	$get_data=SparePartMasterModel::find($id);



	if (!is_object($get_data)) {
		return redirect(route('spare_part_master_list'))->with('successMessage', "No Record Found");
		  } 
	  
	$uom_edit=DB::table('tbl_unit_of_measurement')->select('tbl_unit_of_measurement.*')->where('status','=','active')->get();
	$location_edit = DB::table('tbl_asset_location')->select('tbl_asset_location.*')->where('status','=','active')->get();	
	$bin_number_edit  = AssetBinLocationModel::where('status','=','active')->get();
	$asset_links_edit =AssetMasterModel::get();
	return view('Field_Services.spare_part_master',compact('get_data','uom_edit','location_edit','bin_number_edit','asset_links_edit')); 
	}

	public function spare_part_master_list_ajax(Request $request)
			{
		    
		 

			$get_data = DB::table('tbl_spare_part_master')
			->leftjoin('tbl_asset_master','tbl_spare_part_master.link_to_asset','=','tbl_asset_master.id')
		        ->select('tbl_spare_part_master.*','tbl_asset_master.asset_description','tbl_asset_master.asset_code')->get();

  
					$stock_requests = [];
					foreach ($get_data as $key => $get_filters) {
						$stock_requests[$key]['spare_code'] = $get_filters->spare_code;
						$stock_requests[$key]['spare_name'] = ucfirst($get_filters->spare_name); // Assuming  
						$stock_requests[$key]['serial_number'] = $get_filters->serial_number;
						$stock_requests[$key]['asset_code'] = $get_filters->asset_code.'/'.$get_filters->asset_description;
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
									<a class="dropdown-item" href="type/' . $stock_requests['id'] . '"><i class="fas fa-edit" aria-hidden="true"> Edit</i></a>
			                        <a class="dropdown-item" href="spare_part_master_view/'. $stock_requests['id'] .'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>  <a class="dropdown-item" href="spare_part_master_del/' . $stock_requests['id'] .'"><i class="fas fa-trash" aria-hidden="true"> Delete</i> </a>
			 
								</ul>
							</div>';
			
			 
							return $edit_button;
						})
						->rawColumns(['action'])
						->make(true);
    }
	
	public function del($id){
		$data= SparePartMasterModel::find($id)->delete();
		return redirect(route('spare_part_master_list'))->with('successMessage','Spare Part Deleted Successfully'); 
	}
	public function view($id){
		$get_data=DB::table('tbl_spare_part_master')
		->leftjoin('tbl_unit_of_measurement','tbl_spare_part_master.uom_id','=','tbl_unit_of_measurement.id')
		->leftjoin('tbl_bin_location','tbl_spare_part_master.bin_number','=','tbl_bin_location.id')
		->leftjoin('tbl_asset_master','tbl_spare_part_master.link_to_asset','=','tbl_asset_master.id')
		->leftjoin('tbl_asset_location','tbl_spare_part_master.location','=','tbl_asset_location.id')
		->select('tbl_spare_part_master.*','tbl_unit_of_measurement.unit_notation','tbl_asset_location.location_name','tbl_bin_location.bin_description','tbl_asset_master.asset_description','tbl_asset_master.asset_code')
		->where('tbl_spare_part_master.id','=',$id)
		->first(); 
		if (!is_object($get_data)) {
			return redirect(route('spare_part_master_list'))->with('successMessage', "No Record Found");
			  } 
		return view('Field_Services.spare_part_master_view',compact('get_data')); 
	}
	 
	public function get_bin_number($location,$bin_no_select)
		{
			//dd($location);
			$asset_category=AssetBinLocationModel::all()->sortByDesc('id')->where('location_id',$location)->where('status', '=', 'active');
			//dd($asset_category); 
			 ?>
		   <option  value="">     </option>
		   <?php
		foreach($asset_category as $asset_category)
		  {
			?> 
			 
			  <option  <?php if($asset_category->id==$bin_no_select){ echo "selected"; } ?> value="<?php echo $asset_category->id ?>"  ><?php echo ucfirst($asset_category->bin_description) ?></option>	
		    <?php  	   	
		  }
 
	  }
 
}
