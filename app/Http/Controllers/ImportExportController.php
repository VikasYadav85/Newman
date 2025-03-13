<?php

namespace App\Http\Controllers;
use Illuminate\Support\Collection;
use App\Models\MenuModel;
use App\Models\SubMenuModel;
use App\Exports\MenuSubmenuExport;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use DB; 
use Illuminate\Http\Request;
use Session; 
use App\Models\MaterialMasterModel;

class ImportExportController extends Controller
 {
   public function export_data() 
   
   {
	   $menu_data =MenuModel::whereIn('id', [  5, 13, 7, 15, 6, 10])->get(); 
	   
	   return view('Import_Export.export_data',compact('menu_data')); 
	   
	    
	   
   }
   public function get_submenu($menu_id) 
   {
	
	   if($menu_id == '10'){
		   
		   $data =SubMenuModel::whereIn('id', [180])->get(); 
		   
	    }
	    
		elseif($menu_id == '6'){
		   
		   $data =SubMenuModel::whereIn('id', [95,97])->get(); 
		   
	    }
	
	
		elseif($menu_id == '13'){
			$data =SubMenuModel::whereIn('id', [106,109,112,115,118,121,124,127,130,133,136,139,142,145,148,151,154,157,160,163,169,172,186,200,201,202,203,279,291,296,348])->get();  
			 
		}
		else{
			$data =SubMenuModel::select('sub_menu_name','id')->where('menu_id','=',$menu_id)->where('visible_menu','=',1)->take(100)->get();
			
		}
		$html = '';
      if(count($data) > 0) {

		$html .='<option value=""></option>';

        foreach($data as $submenu_name) {
		 
            $html .= '<option class="opt_v1" value="' . $submenu_name->id . '">'. $submenu_name->sub_menu_name;
            $html .= "</option>";
        }
		
      return response()->json($html);//then sent this data to ajax success 
	}
   }
         
   	public function export(Request $request)
	{
	     
		if($request->download_type=='1')	
		{

		$name = $request->tb_submenu_name.'.csv';
		$menu_id=$request->tbl_menu_data;
		$submenu_id=$request->tbl_submenu_data;
		return Excel::download(new MenuSubmenuExport($menu_id,$submenu_id),$name); 
	 	
		}else 
	 	{	

		$name = $request->tb_submenu_name.'.pdf';
		$menu_id=$request->tbl_menu_data;
		$submenu_id=$request->tbl_submenu_data;
		return  Excel::download(new MenuSubmenuExport($menu_id,$submenu_id),$name); 

	  	}      
    }


	public function import_data() 
   
	{
		$menu_data =MenuModel::whereIn('id', [  5, 13, 7, 15, 6, 10])->get(); 
		
		return view('Import_Export.import_data',compact('menu_data')); 
		
		 
		
	}
	public function get_submenu_impo($menu_id)
	{
	 
		if($menu_id == '10'){
			
			$data =SubMenuModel::whereIn('id', [180])->get(); 
			
		 }
		 
		 elseif($menu_id == '6'){
			
			$data =SubMenuModel::whereIn('id', [95,97])->get(); 
			
		 }
	 
	 
		 elseif($menu_id == '13'){
			 $data =SubMenuModel::whereIn('id', [106,109,112,115,118,121,124,127,130,133,136,139,142,145,148,151,154,157,160,163,169,172,186,200,201,202,203,279,291,296,348])->get();  
			  
		 }
		 else{
			 $data =SubMenuModel::select('sub_menu_name','id')->where('menu_id','=',$menu_id)->where('visible_menu','=',1)->take(100)->get();
			 
		 }
		 $html = '';
	   if(count($data) > 0) {
		 foreach($data as $submenu_name) {
		  
			 $html .='<option value=""></option>';
			 $html .= '<option class="opt_v1" value="' . $submenu_name->id . '">'. $submenu_name->sub_menu_name;
			 $html .= "</option>";
		 }
		 
	   return response()->json($html);//then sent this data to ajax success 
	 }
	}

	 //

	/*  public function save(Request $request)
	   { 
	
	   $data=new MaterialMasterModel;
	   $upload_file=$request->file('upload_file');
	   dd($upload_file);
	   if($upload_file)
	   {  
	      
		   $filenameWithExt = $request->file('upload_file')->getClientOriginalName();
            // Get just filename
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
           // Get just ext
            $extension = $request->file('upload_file')->getClientOriginalExtension();
            //Filename to store
            $fileNameToStore = $filename.'_'.time().'.'.$extension;                       
          // Upload Image
            $path = $request->file('upload_file')->    storeAs('public/images', $fileNameToStore);
			 
	     }
      
			   $uploads = $request->file('upload_file')->get();
			   $filename =asset('storage/app/'.$path);
			   $file = fopen($filename, "r");
			   $all_data = array();
			   while ( ($datas = fgetcsv($file, 200, ",")) !==FALSE ) 
			   { 
			  
			     
						   $data = new MaterialMasterModel;
						   $data->payment_type = $datas[0];
						   $data->bank_name = $datas[1];
						   $data->acount_no = $datas[2];
						   $data->branch = $datas[3];
						    $data->ricipt_no = $datas[4];
						   //$data->ricipt_date = $datas[5];
						   $data->check_no = $datas[5];
						  //  $data->status = $datas[6];
						    
						//for saving data
					 //$data->save();
 
					  $allintests[] = $data->attributesToArray();   
			    
			 
			    }
				 
			    MaterialMasterModel::insert($allintests);
			 return redirect(route('uploads'))->with('successMessage',' Upload File Successfully');
		
			  } */

	   public function save(Request $request)
	 { 
	 // dd($request->upload_file);  
			//	$uploads = $request->file('upload_file')->get();
				// dd($uploads); 
				//$filename = storage_path('app/Book3.csv');
				//dd($filename); 
				//$file = fopen($filename, "r");
			//	$all_data = array();
				//dd($file);
			//	while ( ($datas = fgetcsv($file, 200, ",")) !==FALSE ) 
				{ 
						 $data = new MaterialMasterModel;
 
							$data->material_code = $datas[1];
							$data->material_name = $datas[0];
							$data->uom_id = $datas[5];
							$data->unit_price = $datas[3];
							$data->material_category_id = $datas[0];
							$data->material_category_new_id = $datas[0];
							$data->brand = $datas[7];
							$data->net_weight = $datas[4];
							$data->packing_size = $datas[2].'000001';
							$data->shelf_life = $datas[8];
							$data->status = "active";
							$data->promotional_material = 1;
						
						 //  $data->save();
						 dd($data);
						   $allintests[] = $data->attributesToArray();
			 
				}
				MaterialMasterModel::insert($allintests);
 
				
   }  
 
	 
	 

	 //
     
}