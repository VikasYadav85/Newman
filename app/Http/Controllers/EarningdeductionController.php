<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\Earningdeduction;
use App\Models\AssetDepartmentModel;
use App\Models\ManageCodeModel;
use App\Models\AssetCategoryModel;
use App\Models\SupplierModel;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;

class EarningdeductionController extends Controller
{
    public function list(){
        
        $get_data = DB::table('earningdeductions')
         ->select('earningdeductions.*')->orderBy('id', 'DESC')->get();
        //dd($get_data);
        return view('Hr_payroll.Earning_Deduction_list',compact('get_data'));
    }
	public function Earning_Deduction_ajax_list(Request $request)
			{
		    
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

			$get_data = DB::table('earningdeductions')
		        ->select('earningdeductions.*')

			->where(function($query) use ($filterdata) {
                $query->where('earningdeductions.Code', 'like', '%' . $filterdata . '%')
				->orWhere('earningdeductions.Description', 'like', '%' . $filterdata . '%')
				->orWhere('earningdeductions.Type', 'like', '%' . $filterdata . '%')
				->orWhere('earningdeductions.status', 'like', '%' . $filterdata . '%');
                
            })
			->orderBy('id', 'DESC')
			->take($limit)->skip($start)->get();

		 
		 $responce="";
			
		    $data = '[ ';
      
			  foreach($get_data as $row){
           
				$data .= '{ ';
					
					$data .=  '"id": '. $row->id . ',"Code": "'.$row->Code.'","Description": "'.ucfirst($row->Description).'","Type": "'.ucfirst($row->Type).'","status": "' .ucfirst($row->status) .'"';

					$data .= '},'; 
          
				  }
				 
				  
				$data = substr($data, 0, -1);
        
			 $totalCount =  DB::table('tbl_asset_department')->count();
		 
				$data .= ']';
				  
				$responce .= '{"success":true,';
				$responce .= "\"data\": $data,";
				$responce .= "\"totalCount\": $totalCount";
				$responce .= '}';
				
				  
				echo $responce;	
    }
    public function add(){

        $result =Earningdeduction::get()->sortByDesc('id')->first();
		if($result=='')
		  {
			$getcode = 'EDC001';
			$last_code = $getcode;
			
		  }
		else
		  {
			 $getcode = $result->Code; 
			 $last_code = ++$getcode; 
			  
		  }
       //dd($last_code);  
        return view('Hr_payroll.Earning_Deduction',compact('last_code'));
    }
    public function save(Request $request){

        $data=new Earningdeduction;           
        
        if($request->updated_id)
        {  
         
          $data = Earningdeduction::find($request->updated_id);         
           $data->Code                 =$request->Code;
           $data->Description          =$request->Description;
           $data->Type                 =$request->Type;
           $data->status               =$request->status;
           $data->company_id          = Session::get('company_id');
           $data->updated_user        = Session::get('user_id');
          $data->save();
 
          return redirect(route('Earning_Deduction_list'))->with('successMessage','Earning Deduction Updated Successfully');
     
        } else
            {
             DB::beginTransaction();
             try{ 
                   
                $data->Code                 =$request->Code;
                $data->Description          =$request->Description;
                $data->Type                 =$request->Type;
                $data->status               =$request->status;
                 $data->company_id          = Session::get('company_id');
                 $data->created_user        = Session::get('user_id');
                 $data->save();
              
             DB::commit();
             return redirect(route('Earning_Deduction_list'))->with('successMessage','Earning Deduction Added Successfully');
         
             }
 
             catch (\Exception $exception)
              {
                 
                 DB::rollback();
 
                 if ($exception->getCode() == 23000)
                  {
                     return redirect(route('Earning_Deduction_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
                  }
                 else
                  {
                     return redirect(route('Earning_Deduction_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                  }
                 
              }
             catch (\Throwable $exception)
              {
                     
                  DB::rollback();
                  return redirect(route('Earning_Deduction_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
              }
 
            } 
 
     }
 
     public function edit($id){

        $get_data = Earningdeduction::find($id);

     
	   if (!is_object($get_data)) {
		return redirect(route('Earning_Deduction_list'))->with('successMessage', "No Record Found");
		  } 
        return view('Hr_payroll.Earning_Deduction',compact('get_data'));
    }
}
