<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session; 
use Illuminate\Support\Facades\DB; 
use App\Models\CategoryFormModel;
class FormCategoryController extends Controller
{
    public function list()
	{ 
	  return view('Category_Form.categories_form');
	}
	
	public function category_save(Request $request) 
	{
		dd($request);
		if($request->updated_id)
		{ 
	     $save=CategoryFormModel::find($request->updated_id);
		  
		  $save->category=$request->category;  
		  $save->status=$request->status;   
		  $data_save=  $save->save();
		  return redirect(route('categories_form'))->with('successMessage','Category Updated Successfully');
		}
		else
		{ 
		$save= new  CategoryFormModel ;
				   
		  $save->category=$request->category;  
		  $save->status=$request->status;   
		  $data_save=  $save->save();
		  
		   return redirect(route('categories_form'))->with('successMessage','Category Saved Successfully');
		         
	} 
	}
	  
	public function edit($id) 
	{ 
	dd($id);
		$get_data=CategoryFormModel::find($id); 
		return view('Category_Form.categories_form',compact('get_data')); 
	} 
	 
	 
	 
	   public function category_ajax_list()  
	     { 
	    	header('Content-Type: application/json'); 
     if(isset($_GET['page'])){			
	 $page = $_GET['page'];
	 }else{
		 $page = 1;
	 }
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
	      $get_data = DB::table('tbl_category_form') 
			 ->select('tbl_category_form.*')
			 ->where(function($query) use ($filterdata) {
                $query->where('tbl_category_form.category', 'like', '%' . $filterdata . '%')
				->orWhere('tbl_category_form.status', 'like', '%' . $filterdata . '%') ;
               })
			 ->orderBy('id', 'DESC') 
			->take($limit)->skip($start)->get(); 
			$responce=""; 
		       $data = '[ '; 
				foreach($get_data as $row){ 
					$data .= '{ '; 
					$data .=  '"id": '. $row->id . ',"category": "'.ucfirst($row->category). '", "status":"'.ucfirst($row->status).'"'; 
					$data .= '},'; 
				  } 
				$data = substr($data, 0, -1); 
			 $totalCount =  DB::table('tbl_category_form')->count(); 
				$data .= ']'; 
				$responce .= '{"success":true,';
				$responce .= "\"data\": $data,";
				$responce .= "\"totalCount\": $totalCount";
				$responce .= '}'; 
				echo $responce;	
   } 
   
   public function del($id){
	  // dd($id);
	   $get_data=CategoryFormModel::find($id)->delete(); 
	   return redirect(route('categories_form'))->with('successMessage','Data Deleted Successfully');
   }
   
   
   
   
}  
