<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PmServiceModel;  
use App\Models\SparePartMasterModel;  
use Session;
use Illuminate\Support\Facades\DB; 

class PmServiceController extends Controller
{ 
 
    public function list()
    {  
		$ast_category = DB::table('tbl_assets_category')->select('tbl_assets_category.*')->where('status','=','active')->orderByDesc('id')->get();
		return view('Field_Services.asset_pm_service_list',compact('ast_category'));     
    }   

	public function asset_pm_list($cat_id)
    {  
	
		$get_data = DB::table('tbl_pm_service')
		->leftjoin('tbl_check_type','tbl_pm_service.check_type','=','tbl_check_type.id')
		->leftjoin('tbl_pm_Inspection_type','tbl_pm_service.inspection_type','=','tbl_pm_Inspection_type.id')
		->select('tbl_pm_service.*' ,'tbl_check_type.description' ,'tbl_pm_Inspection_type.description as inspection')
		->where('tbl_pm_service.asset_category_id','=',$cat_id)
        ->get();
		//dd($get_data);
      if(count($get_data)>0){
			foreach($get_data as $key=> $data)
			{ 
				?><tr>
					<td class="font-weight-bold text-justify text-left"><?php echo ucfirst($data->pm_services); ?></td> 
					<?php
					if($data->due_every_hour != ''){
					?>
					<td class="font-weight-bold text-justify text-left"> Every <?php echo ucfirst($data->due_every_hour) ?> &nbsp; Hour</td>  
					<?php
					}else{ 
					?>	
					<td class="font-weight-bold text-justify text-left"> Every <?php echo ucfirst($data->due_mileage)?> &nbsp; Meter</td>
					<?php
					}
					?>
					<td class="font-weight-bold text-justify text-left"><?php echo ucfirst($data->description)?></td>  
					<td class="font-weight-bold text-justify text-left"><?php echo ucfirst($data->inspection)?></td>
					<td class="font-weight-bold text-justify text-left <?php if($data->enabled=='no') echo 'text-danger'; ?>"><?php echo ucfirst($data->enabled)?></td> 
					 <td>
					 
				 <?php  
 
                    $url= env('APP_URL').'pm_service_view/'.$data->id; 
					 $url_edit= env('APP_URL').'edit_asset_pm_service/'.$data->id; 
					
				  ?>
				  <a class= "mb-2 mr-2 btn-hover-shine btn btn-shadow btn-success btn-lg"
			      href="<?php echo $url; ?>"> 
                  <i class="fas fa-eye" aria-hidden="true"></i>    
                  </a>
            
				  <a class= "mb-2 mr-2 btn-hover-shine btn btn-shadow btn-success btn-lg"
			      href="<?php echo $url_edit; ?>"> 
                  <i class="fas fa-edit" aria-hidden="true"></i>    
                  </a>
            </td>
			
			
			
				<?php  
			}
		}else{
             ?>
			<tr>
					<td class="text-danger" colspan="5">No Data Found...</td>
					
			</tr>
			<?php
		}
    }
 
	public function get_dailly_inspection($cat_id)
    {  
		$get_data = DB::table('tbl_daily_inspection')
			 ->leftjoin('tbl_assets_category','tbl_daily_inspection.category_id','=','tbl_assets_category.id')
			 ->leftjoin('tbl_check_type','tbl_daily_inspection.check_id','=','tbl_check_type.id')
			 ->select('tbl_daily_inspection.*','tbl_assets_category.category_code','tbl_assets_category.category_name','tbl_check_type.check_code','tbl_check_type.description')
			 ->where('tbl_daily_inspection.category_id','=',$cat_id)
			 ->orderBy('id','desc')
			 ->get();
        
	 if(count($get_data)>0){
		  foreach($get_data as $key=> $data)
		  {
			?><tr>
				<td class="font-weight-bold text-justify text-left"><?php echo ucfirst($data->category_code).' - '.ucfirst($data->category_name); ?></td>
				<td class="font-weight-bold text-justify text-left"><?php echo ucfirst($data->pm_service)?></td>   
				<td class="font-weight-bold text-justify text-left"><?php echo ucfirst($data->description)?></td>  
				<td class="font-weight-bold text-justify text-left <?php if($data->status=='inactive') echo 'text-danger'; ?> "><?php echo ucfirst($data->status)?></td> 
				   
		  </tr>
			<?php
	
		  }
		}else{
			?>
		   <tr>
				   <td class="text-danger" colspan="5">No Data Found...</td>
				   
		   </tr>
		   <?php
	   }
		  
    }

		public function pm_service_list_ajax(Request $request) { 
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
			$get_data = DB::table('tbl_pm_service')
				->leftjoin('tbl_check_type','tbl_pm_service.check_type','=','tbl_check_type.id')
				->leftjoin('tbl_pm_Inspection_type','tbl_pm_service.inspection_type','=','tbl_pm_Inspection_type.id')
				->select('tbl_pm_service.*' ,'tbl_check_type.description' ,'tbl_pm_Inspection_type.description as inspection' )
				->where(function($query) use ($filterdata) {
				$query->where('tbl_pm_service.pm_services', 'like', '%' . $filterdata . '%')
				 ->orWhere('tbl_pm_service.enabled', 'like', '%' . $filterdata . '%') 
				->orWhere('tbl_pm_service.status', 'like', '%' . $filterdata . '%');   
				})  
				->orderBy('id', 'DESC')
				->take($limit)->skip($start)->get();  
		 $responce="";    
		    $data = '[ '; 
			  foreach($get_data as $row){ 
				$data .= '{ '; 
					$data .=  '"id": '. $row->id . ',"pm_services": "' .ucfirst($row->pm_services) .'","enabled": "' .ucfirst($row->enabled) .'" ,"chk_type": "' .ucfirst($row->description) .'","inspection": "' .ucfirst($row->inspection) .'" ,  "status": "' .ucfirst($row->status) .'"';  
					$data .= '},';   
				  }   
				$data = substr($data, 0, -1); 
			 $totalCount =  DB::table('tbl_pm_service')->count();
		 
				$data .= ']'; 
				$responce .= '{"success":true,';
				$responce .= "\"data\": $data,";
				$responce .= "\"totalCount\": $totalCount";
				$responce .= '}';
				 
				echo $responce;	
    }
	public function add(){
		
	 $ast_category = DB::table('tbl_assets_category')->select('tbl_assets_category.*')->where('status','=','active')->OrderByDesc('id')->get();
	 $chk_type = DB::table('tbl_check_type')->select('tbl_check_type.*')->where('status','=','active')->OrderByDesc('id')->get();
	 $inspection = DB::table('tbl_pm_Inspection_type')->select('tbl_pm_Inspection_type.*')->where('status','=','active')->OrderByDesc('id')->get();
	 $equipment = DB::table('tbl_asset_master')->select('tbl_asset_master.*')->OrderByDesc('id')->get();
	 $parts = DB::table('tbl_spare_part_master')->select('tbl_spare_part_master.*')->where('status','=','active')->OrderByDesc('id')->get();
	 
		return view('Field_Services.add_asset_pm_service' ,compact('chk_type','inspection','equipment','ast_category','parts'));
	}
	
	public function save(Request $request){
	 //dd($request); 
	  $save=new PmServiceModel;  
	  
	   $image=$request->file('images');  
		   
	   if($image){
		   $path = array();
		   
		 //  $total = count($image);
		    $i=0;
		    foreach($image as $key[$i] => $images){ 
		
			 $filenameWithExt = $images->getClientOriginalName(); 
			// Get just filename
			$filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
		    // Get just ext
			$extension = $images->getClientOriginalExtension();
			//Filename to store
			$fileNameToStore = $filename.'_'.time().'.'.$extension;                       
		    // Upload Image
			$path[$i] = $images->storeAs('public/pm_servic', $fileNameToStore); 
			$i++;
			} 
	   }  
			elseif($request->updated_id !='' && $image == '')
			{
			$old_path = PmServiceModel::find($request->updated_id);
			$path[]= $old_path->image;    
			
			}else{
			$path[]= ''; 
			}     
			 // dd($path);
		if($request->updated_id){
			$newss = $request->equipment;
			$news = implode(',', $newss); 
			
			$parts = $request->part_tabs;
			$part = implode(',', $parts);
			 
			 
			$img= implode(',', $path);
			  
		// dd($img);
		$save = PmServiceModel::find($request->updated_id);  
		$save->asset_category_id        			=$request->asset_category;
		$save->pm_services          				=$request->pm_services;
        $save->check_type   						=$request->check_type;
		$save->labourhour            				=$request->labourhour;
        $save->enabled   							=$request->enabled; 
        $save->inspection_type   					=$request->inspection_type;
 
        $save->due_every   							=$request->due_every; 
        $save->due_every_type   					=$request->due_every_type; 
        $save->notify_avd_day   					=$request->notify_avd_day; 
        $save->due_every_hour   					=$request->due_every_hour; 
        $save->notify_hour   						=$request->notify_hour; 
        $save->due_mileage   						=$request->due_mileage; 
        $save->notify_mileage   					=$request->notify_mileage; 
 
        $save->part_tabs   							=$part; 
        $save->equipment   							=$news;   
		 $save->image   								=$img;
        //$save->labour_hour_time   					=$request->labour_hour_time; 
        $save->email_notification_check   			=$request->email_notification; 
        $save->linked_pm_service_box   				=$request->linked_pm_service_box; 
        $save->linked_pm_service   					=$request->linked_pm_service;  
        $save->term_track_date_box   				=$request->term_track_date_box;  
        $save->term_track_date   					=$request->term_track_date;  
        $save->term_track_meter_box   				=$request->term_track_meter_box;  
        $save->term_track_meter   					=$request->term_track_meter;  
        $save->st_term_track_date_box   			=$request->st_term_track_date_box;  
        $save->st_term_track_date_strt_date   		=$request->st_term_track_date_strt_date; 
        $save->st_term_track_date_end_date   		=$request->st_term_track_date_end_date; 
		$save->company_id                           = Session::get('company_id');
		$save->updated_user                          = Session::get('user_id');
		 
		$save->save();
		return redirect(route('asset_pm_service_list'))->with('successMessage','PM Service Updated Successfully');
		}else{  
			 
			$newss = $request->equipment;
			$news = implode(',', $newss);
			
			$parts = $request->part_tabs;
			$part = implode(',', $parts); 
			
			$img= implode(',', $path);
		$save->asset_category_id        			=$request->asset_category;
		$save->pm_services          				=$request->pm_services;
        $save->check_type   						=$request->check_type;
		$save->labourhour            				=$request->labourhour;
        $save->enabled   							=$request->enabled; 
        $save->inspection_type   					=$request->inspection_type;

		
        $save->due_every   							=$request->due_every; 
        $save->due_every_type   					=$request->due_every_type; 
        $save->notify_avd_day   					=$request->notify_avd_day; 
        $save->due_every_hour   					=$request->due_every_hour; 
        $save->notify_hour   						=$request->notify_hour; 
        $save->due_mileage   						=$request->due_mileage; 
        $save->notify_mileage   					=$request->notify_mileage; 

		
        $save->part_tabs   							=$part; 
        $save->equipment   							=$news;   
		 $save->image   								=$img; 
        //$save->labour_hour_time   					=$request->labour_hour_time; 
        $save->email_notification_check   			=$request->email_notification; 
        $save->linked_pm_service_box   				=$request->linked_pm_service_box; 
        $save->linked_pm_service   					=$request->linked_pm_service;  
        $save->term_track_date_box   				=$request->term_track_date_box;  
        $save->term_track_date   					=$request->term_track_date;  
        $save->term_track_meter_box   				=$request->term_track_meter_box;  
        $save->term_track_meter   					=$request->term_track_meter;  
        $save->st_term_track_date_box   			=$request->st_term_track_date_box;  
        $save->st_term_track_date_strt_date   		=$request->st_term_track_date_strt_date; 
        $save->st_term_track_date_end_date   	   	=$request->st_term_track_date_end_date; 
        $save->company_id                           = Session::get('company_id');
		$save->created_user                         = Session::get('user_id');
        
		 
        $save->save(); 
	    return redirect(route('asset_pm_service_list'))->with('successMessage','PM Service Added Successfully');	
		}  
	}
	 
	public function edit($id){
		
	 $get_data=PmServiceModel::find($id); 
	  //dd($get_data); 
	 $ast_category_edit = DB::table('tbl_assets_category')->select('tbl_assets_category.*')->where('status','=','active')->OrderByDesc('id')->get();
	 //
	 $chk_type_edit = DB::table('tbl_check_type')->select('tbl_check_type.*')->where('status','=','active')->OrderByDesc('id')->get();
	 $inspection_edit = DB::table('tbl_pm_Inspection_type')->select('tbl_pm_Inspection_type.*')->where('status','=','active')->OrderByDesc('id')->get();
	 $equipment_edit = DB::table('tbl_asset_master')->select('tbl_asset_master.*')->OrderByDesc('id')->get(); 
	 $parts_edit = DB::table('tbl_spare_part_master')->select('tbl_spare_part_master.*')->where('status','=','active')->OrderByDesc('id')->get();
	  
	   $get_img = DB::table('tbl_pm_service')->select('tbl_pm_service.*')->where('tbl_pm_service.id',$id)->first();
	  $imgesss= explode(',',$get_img->image); 
	  //dd($img);
	 return view('Field_Services.edit_asset_pm_service' ,compact('chk_type_edit','inspection_edit','equipment_edit','get_data','ast_category_edit','parts_edit','imgesss'));
	}
	
	public function get_detail_cate_ast($id){
		$ast_category_aj = DB::table('tbl_assets_category')->select('tbl_assets_category.*')->where('id',$id)->OrderByDesc('id')->get();
	       //dd($ast_category_aj[0]->pm_s_applied);  	
		 if($ast_category_aj[0]->pm_s_applied == 'hours'){
			  echo "hours";
		 }else {
			  echo "mileage";  
		 } 
		  //dd($data);
	}
	 
	public function view($id){
		$get_data = DB::table('tbl_pm_service') 
		->leftjoin('tbl_asset_master','tbl_pm_service.equipment','=','tbl_asset_master.id')
		->leftjoin('tbl_assets_category','tbl_pm_service.asset_category_id','=','tbl_assets_category.id')
		->leftjoin('tbl_check_type','tbl_pm_service.check_type','=','tbl_check_type.id')
		->leftjoin('tbl_pm_Inspection_type','tbl_pm_service.inspection_type','=','tbl_pm_Inspection_type.id')
		
		->select(
		'tbl_pm_service.*',
		'tbl_asset_master.asset_code','tbl_asset_master.asset_description',
		'tbl_assets_category.category_code','tbl_assets_category.category_name',
		'tbl_check_type.check_code','tbl_check_type.description as chk_name',
		'tbl_pm_Inspection_type.inspection_code','tbl_pm_Inspection_type.description as insp_name'
		) 
		
		->where('tbl_pm_service.id',$id)->first();   
		 $get_img = array(); 
		// dd(explode(',',$get_data->image));
		 $get_img = DB::table('tbl_pm_service')->select('tbl_pm_service.image')->where('tbl_pm_service.id',$id)->first(); 
		 
		 $img= explode(',',$get_data->image); 
		 
		$data1 = DB::select('SELECT t2.asset_description FROM tbl_pm_service as t1 
		LEFT JOIN  tbl_asset_master as t2 ON find_in_set(t2.id, t1.equipment) WHERE t1.id='.$id.'');
		$i1 = 0;
        $code1 = array(); 
        foreach($data1 as $key1[$i1] => $datas1){
            
            $code1[$i1] = $datas1->asset_description; 
            $i1++;
        } 
		$equipments= implode(",",$code1);
		 
		$data2 = DB::select('SELECT t2.spare_name FROM tbl_pm_service as t1 
		LEFT JOIN  tbl_spare_part_master as t2 ON find_in_set(t2.id, t1.part_tabs) WHERE t1.id='.$id.'');
		$i2 = 0;
        $code2 = array(); 
        foreach($data2 as $key2[$i2] => $datas2){
            
            $code2[$i2] = $datas2->spare_name; 
            $i2++;
        } 
		$partss= implode(",",$code2); 
		 
		   
		       //dd($get_data); 
		   
		return view('Field_Services.pm_service_view',compact('get_data','equipments','partss','img')); 
	    //  dd($get_data);  
		//dd(explode(',',$get_data[0]->equipment));  		  
	} 
	
	
	
	
	 public function get_parts_row()
    {
       $parts =SparePartMasterModel::all()->sortByDesc('id')->where('status', '=', 'active'); 
       ?>
       <option  value="">     </option>
       <?php
       foreach($parts as $parts)
         {
           ?>
           <option value="<?php echo $parts->id ?>"  ><?php echo $parts->spare_code.' - '.$parts->spare_name ?></option>	
           <?php		
         }
        
    }
	
}
