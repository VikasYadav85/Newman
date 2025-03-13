<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetDisposalRequestModels; 
use App\Models\AssetDisposalCodeModels;  
use App\Models\AssetMasterModel;  
use App\Models\ManageCodeModel;   
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; 
use Session;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class AssetDisposalRequestController extends Controller
{
  
    public function list()
	{
		 $get_data=DB::table('tbl_asset_disposal_request')->select('tbl_asset_disposal_request.*')->get()->all();  
		
		return view('Field_Services.asset_disposal_request_list');
	}
	 
	public function asset_disposal_request_list_ajax(Request $request)
	 { 
		ini_set('memory_limit',-1);
			
		if ($request->ajax())
		 {
			
			$get_data=DB::table('tbl_asset_disposal_request')
				   ->leftjoin('tbl_user','tbl_asset_disposal_request.requested_by','=','tbl_user.id') 
			       ->select('tbl_asset_disposal_request.*','tbl_user.first_name')
				   ->orderBy('id', 'DESC')
				   ->get(); 
			 
		 $warehouse_stock=array();
		 foreach($get_data as $key=>$get_filter)
		  {
			   $is_disposal= $get_filter->is_disposal== '1' ? 'Disposed':($get_filter->is_disposal== '0' ? 'Pending': '');

			   $warehouse_stock[$key]['disposal_request_no']   = $get_filter->disposal_request_no;
			   $warehouse_stock[$key]['disposal_request_date'] = date("d M Y", strtotime($get_filter->disposal_request_date));
			   $warehouse_stock[$key]['disposal_remark']       = $get_filter->disposal_remark;
			   $warehouse_stock[$key]['requested_by']          = $get_filter->first_name;
			   $warehouse_stock[$key]['is_disposal']           = $is_disposal;
			   $warehouse_stock[$key]['id']                    = $get_filter->id;
          }  

			return Datatables::of($warehouse_stock)
				->addColumn('action', function ($warehouse_stock) {
					$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="asset_disposal_request_edit/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a><a class="dropdown-item" href="asset_disposal_request_view/' .$warehouse_stock['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> </ul> </div>';
					
					return $edit_button;     
				})
			->rawColumns(['action'])
			->make(true);
	   }
   }
    
    
   public function add(){
	   
	   $result = DB::table('tbl_asset_disposal_request')
		->select('tbl_asset_disposal_request.disposal_request_no','tbl_asset_disposal_request.id')->get()->sortByDesc('id')->first();
	 
		if($result=='')
		  {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->disposal_request_no;
		  }
		else
		  {
			 $getcode = $result->disposal_request_no; 
			 $last_code = ++$getcode; 
		  }
          $user_id=Session::get('user_id'); 
	    $get_asset_all= DB::table('tbl_asset_master')->select('tbl_asset_master.id','tbl_asset_master.asset_code','tbl_asset_master.asset_description')->get(); 
		     $login_user = DB::table('tbl_user') 
		 ->select('tbl_user.id','tbl_user.first_name','tbl_user.created_at')
		 ->where('tbl_user.id', '=', $user_id)
		 ->get()->first();     
	    // dd($get_asset_all); 
	   
	   return view('Field_Services.asset_disposal_request',compact('last_code','get_asset_all','login_user','user_id'));
   }
    
      public function edit($id){ 
	   $user_id=Session::get('user_id');
		$get_data = DB::table('tbl_asset_disposal_request') 
		   ->leftjoin('tbl_user','tbl_asset_disposal_request.requested_by','=','tbl_user.id')
		  
		->select(
		'tbl_asset_disposal_request.*','tbl_asset_disposal_request.disposal_request_date','tbl_asset_disposal_request.disposal_remark','tbl_asset_disposal_request.attachment_file','tbl_user.first_name'
		)->get()->first();    

		if (!is_object($get_data)) {
			return redirect(route('asset_disposal_request_list'))->with('successMessage', "No Record Found");
			  } 
		$get_details = DB::table('tbl_asset_disposal_request_details') 
		 ->leftjoin('tbl_asset_master','tbl_asset_disposal_request_details.asset_id','=','tbl_asset_master.id')
		 ->leftjoin('tbl_asset_disposal_code','tbl_asset_disposal_request_details.asset_condition','=','tbl_asset_disposal_code.id')
		// ->leftjoin('tbl_asset_disposal_code','tbl_asset_disposal_request_details.reason_for_disposal','=','tbl_asset_disposal_code.id')
		// ->leftjoin('tbl_asset_disposal_code','tbl_asset_disposal_request_details.method_of_disposal','=','tbl_asset_disposal_code.id')
		->select('tbl_asset_disposal_request_details.*','tbl_asset_disposal_request_details.asset_tag_no','tbl_asset_disposal_request_details.date_of_purchase','tbl_asset_disposal_request_details.age_of_asset','tbl_asset_disposal_request_details.net_book_value',
		'tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_asset_disposal_code.description') 
		->where('tbl_asset_disposal_request_details.header_id',$id)->get()->all();  
		//   dd($get_details);
		$get_asset_alls= DB::table('tbl_asset_master')->select('tbl_asset_master.*')->where('tbl_asset_master.id' , $id)->where('location', '=', '4')->where('is_disposal', '=', '0')->orderBy('id','desc')->get(); 
		 $get_dispose_conditions =AssetDisposalCodeModels::all()->sortByDesc('id')->where('status', '=', 'active')->where('dispose_condition', '=', '1');
		 $get_dispose_conditions2 =AssetDisposalCodeModels::all()->sortByDesc('id')->where('status', '=', 'active')->where('dispose_condition', '=', '2');
		 $get_dispose_conditions3 =AssetDisposalCodeModels::all()->sortByDesc('id')->where('status', '=', 'active')->where('dispose_condition', '=', '3');
		 // $get_asset_alls =AssetMasterModel::all()->sortByDesc('id')->where('status', '=', 'available')->where('location', '=', '4')->where('is_disposal', '=', '0')->get()->all(); 
		 // dd($get_asset_alls);
	         $login_user = DB::table('tbl_user')
		  ->select('tbl_user.id','tbl_user.first_name','tbl_user.created_at')
		 ->where('tbl_user.id', '=', $user_id)
		 ->get()->first();  
	   // dd($login_user);
	   
	   
	   return view('Field_Services.asset_disposal_request_edit',compact('get_data','get_asset_alls','get_details','get_dispose_conditions','get_dispose_conditions2','get_dispose_conditions3'));
   }
    
    public function view($id){
		$current = Carbon::now();
		 
		$get_data = DB::table('tbl_asset_disposal_request') 
		   ->leftjoin('tbl_user','tbl_asset_disposal_request.requested_by','=','tbl_user.id')
		  
		->select(
		'tbl_asset_disposal_request.disposal_request_no','tbl_asset_disposal_request.disposal_request_date','tbl_asset_disposal_request.disposal_remark','tbl_asset_disposal_request.attachment_file','tbl_user.first_name'
		) 
		
		->where('tbl_asset_disposal_request.id',$id)->get()->first();   
		
		 if (!is_object($get_data)) {
			return redirect(route('asset_disposal_request_list'))->with('successMessage', "No Record Found");
			  } 

			  
		 $get_data1 = DB::table('tbl_asset_disposal_request') 
		   ->select(
		 
		'tbl_asset_disposal_request.requested_date' 
		) 
		
		->where('tbl_asset_disposal_request.id',$id)->get()->first();   
		 // dd($get_data);
		
		$get_details = DB::table('tbl_asset_disposal_request_details') 
		 ->leftjoin('tbl_asset_master','tbl_asset_disposal_request_details.asset_id','=','tbl_asset_master.id')
		  ->leftjoin('tbl_asset_disposal_code','tbl_asset_disposal_request_details.asset_condition','=','tbl_asset_disposal_code.id')
		  ->leftjoin('tbl_asset_disposal_code as tbl_disposal1','tbl_asset_disposal_request_details.method_of_disposal','=','tbl_disposal1.id')
		    ->leftjoin('tbl_asset_disposal_code as tbl_disposal2','tbl_asset_disposal_request_details.reason_for_disposal','=','tbl_disposal2.id')
		->select('tbl_asset_disposal_request_details.*','tbl_asset_disposal_request_details.asset_tag_no','tbl_asset_disposal_request_details.date_of_purchase','tbl_asset_disposal_request_details.age_of_asset','tbl_asset_disposal_request_details.net_book_value',
		'tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_asset_disposal_code.description as descr1' ,'tbl_disposal1.description as descr2' ,'tbl_disposal2.description as descr3' )
		->where('tbl_asset_disposal_request_details.header_id',$id)->get()->all(); 
		 // dd($get_details);  
		return view('Field_Services.asset_disposal_request_view',compact('get_data','get_details','get_data1')); 
	     		
   }
   
   
   public function save(Request $request)
   {
	       // dd($request);
	     
        $current = Carbon::now();
        $user_id=Session::get('user_id');	
		 $login_user = DB::table('tbl_user')
		  ->select('tbl_user.id','tbl_user.first_name','tbl_user.created_at')
		 ->where('tbl_user.id', '=', $user_id)
		  ->get()->first();
		  
		 /*  DB::table('tbl_asset_master')  
		   ->where('id', $request->asset)
		   ->update(['is_disposal' => '1']); */
		 // dd($login_user);
		  //  $data=new AssetDisposalRequestModels;
		  
	   $attachment_file_image=$request->file('attachment_file');
		   
	   if($attachment_file_image)
		  {  
	      
		     $filenameWithExt = $request->file('attachment_file')->getClientOriginalName();
			 // Get just filename
			 $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
		     // Get just ext
			 $extension = $request->file('attachment_file')->getClientOriginalExtension();
			 //Filename to store
			 $fileNameToStore = $filename.'_'.time().'.'.$extension;                       
		     // Upload Image
			 $path = $request->file('attachment_file')->storeAs('public/salesman', $fileNameToStore);
		  }
			 elseif($request->updated_id !='' && $attachment_file_image == '')
				{
				//   $old_path = DB::table('tbl_asset_disposal_request')->select('tbl_asset_disposal_request.attachment_file')->find()->($request->updated_id);
				 //  $path= $old_path->attachment_file;
			 
				}   
			 else 
				{
					$path = '';
				}	
				 
						 if($request->updated_id){
							 
	    
				 $data3=array(
							  'disposal_request_no'      =>  $request->disposal_request_no,
							 // 'currency_id'            =>  $login_user->currency_id,
							  'requested_date'            =>  $login_user->created_at,
							  'requested_by'            =>  $user_id,
							 //  'attachment_file'              =>  $path,
							   'disposal_request_date'              =>  $request->disposal_request_date, 
							   'disposal_remark'              =>  $request->disposal_remark, 
							  'updated_at'         => $current,
							 ); 
				 //dd($data3);
			DB::table('tbl_asset_disposal_request')->where('id',$request->updated_id)->update($data3);
			
			
			 $detail= DB::table('tbl_asset_disposal_request_details')
					->where('header_id', $request->updated_id)
					->get()->all();
					//dd($detail);
			    if($detail!='')   
				{
				      $detail= DB::table('tbl_asset_disposal_request_details')
					->where('header_id', $request->updated_id)
					->delete();      
					 
				 }   
			   
			   foreach($request['asset'] as $key => $n)
			     {
					DB::table('tbl_asset_master')  
				   ->where('id', $request->asset[$key])
				   ->update(['is_disposal' => '1']);
				   
					 $data2=array(
					 'asset_id'							=> $request->asset[$key ],
					  'header_id'      				    =>$request->updated_id,
					// 'asset_code'        			    => $request->asset_code,
					 'asset_tag_no'       			    => $request->asset_tag[$key ],
					 'date_of_purchase' 				=> $request->date_of_purchase[$key ],
					 'age_of_asset'  					=> $request->asset_of_age[$key ],
					 'net_book_value'                   => $request->net_book_value[$key ],
					 'asset_condition'                  => $request->condition_code[$key ],
					  'reason_for_disposal'             => $request->condition_code2[$key ],
					 'method_of_disposal'               => $request->condition_code3[$key ],
					 'expected_disposal_date'           => $request->expected_disposal_date[$key ],
					 'updated_at'                       => $current,
					 );
					 // dd($data2);
					 DB::table('tbl_asset_disposal_request_details')->insert($data2);
					 	
				 
				 
		 	}
	        return redirect(route('asset_disposal_request_list'))->with('successMessage','Asset Disposal Request Updated Successfully');
			
		}
		else
		{  
			DB::beginTransaction();
			try{
		 /* 	$current = Carbon::now();
		  $user_id=Session::get('user_id');			
		  $login_user = DB::table('tbl_user')
		  ->select('tbl_user.id','tbl_user.first_name','tbl_user.created_at')
		 ->where('tbl_user.id', '=', $user_id)
		  ->get()->first();
		   
		   DB::table('tbl_asset_master')  
		   ->where('id', $request->asset)
		   ->update(['is_disposal' => '1']);
		   
		 // dd($login_user);
		  //  $data=new AssetDisposalRequestModels;
	   $attachment_file_image=$request->file('attachment_file');
		   
	   if($attachment_file_image)
		  {  
	      
		     $filenameWithExt = $request->file('attachment_file')->getClientOriginalName();
			 // Get just filename
			 $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
		     // Get just ext
			 $extension = $request->file('attachment_file')->getClientOriginalExtension();
			 //Filename to store
			 $fileNameToStore = $filename.'_'.time().'.'.$extension;                       
		     // Upload Image
			 $path = $request->file('attachment_file')->storeAs('public/salesman', $fileNameToStore);
		  }
			 elseif($request->updated_id !='' && $attachment_file_image == '')
				{
				   $old_path = AssetDisposalRequestModels::find($request->updated_id);
				   $path= $old_path->attachment_file;
			 
				}   
			 else 
				{
					$path = '';
				}		    */
	    
				 $data3=array(
							  'disposal_request_no'      =>  $request->disposal_request_no,
							 // 'currency_id'            =>  $login_user->currency_id,
							  'requested_date'            =>  $login_user->created_at,
							  'requested_by'            =>  $user_id,
							   'attachment_file'              =>  $path,
							   'disposal_request_date'              =>  $request->disposal_request_date, 
							   'disposal_remark'              =>  $request->disposal_remark, 
							  'created_at'         => $current,
							 ); 
				
			$header_id =DB::table('tbl_asset_disposal_request')->insertGetId($data3);
			 
			   foreach($request['asset'] as $key => $n)
			         { 
			
					DB::table('tbl_asset_master')  
				   ->where('id', $request->asset[$key])
				   ->update(['is_disposal' => '1']);
		   
					 $data2=array(
					 'asset_id' => $request->asset[$key ],
					 'header_id'     =>$header_id,
					// 'asset_code'           => $request->asset_code,
					 'asset_tag_no'           => $request->asset_tag[$key ],
					 'date_of_purchase'   => $request->date_of_purchase[$key ],
					 'age_of_asset'   => $request->asset_of_age[$key ],
					 'net_book_value'           => $request->net_book_value[$key ],
					 'asset_condition'         => $request->condition_code[$key ],
					  'reason_for_disposal'      => $request->condition_code2[$key ],
					 'method_of_disposal'    => $request->condition_code3[$key ],
					 'expected_disposal_date'    => $request->expected_disposal_date[$key ],
					 'created_at'    => $current,
					 
					 );
					  
					 DB::table('tbl_asset_disposal_request_details')->insert($data2);
					 }


					 DB::commit();
					 return redirect(route('asset_disposal_request_list'))->with('successMessage','Asset Disposal Request Added Successfully');
           
				}

				catch (\Exception $exception)
				{
					
					DB::rollback();

					if ($exception->getCode() == 23000)
					{
						return redirect(route('asset_disposal_request_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
					}
					else
					{
						return redirect(route('asset_disposal_request_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
					}
					
				}
				catch (\Throwable $exception)
				{
						
					DB::rollback();
					return redirect(route('asset_disposal_request_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				}

		  }
		 	  
			  
      }
	  
	 
   public function get_asset_all($id,$row)
        {
		// dd($id); 
        $data=explode(',',$id);
       // dd($data);
        $get_asset_all = DB::table('tbl_asset_master')
      
        ->select('tbl_asset_master.asset_code','tbl_asset_master.asset_tag_id','tbl_asset_master.purchase_date','tbl_asset_master.net_book_value','tbl_asset_master.asset_life')
        ->whereIn('tbl_asset_master.id',$data)
         ->get();

         echo json_encode($get_asset_all[0]); 
         die;
 
        }
	  
	   public function get_asset()
         { 
			//dispose loaction is location id4
		$asset =AssetMasterModel::all()->sortByDesc('id')->where('status', '=', 'available')->where('location', '=', '4')->where('is_disposal', '=', '0'); 
	
		?>
		<option  value="">     </option>
		<?php
		foreach($asset as $asset)
		  {
			?>
			<option value="<?php echo $asset->id ?>"  ><?php echo $asset->asset_code.' - '.$asset->asset_description ?></option>	
			<?php		
		  }
		 
	   } 
	  
	   public function get_dispose_condition()
         { 
			//dispose condition 1 id in Dispose Condition select 
		$dispose_condition1 =AssetDisposalCodeModels::all()->sortByDesc('id')->where('status', '=', 'active')->where('dispose_condition', '=', '1');
	
		?>
		<option  value="">     </option>
		<?php
		foreach($dispose_condition1 as $dispose_condition1)
		  {
			?>
			<option value="<?php echo $dispose_condition1->id ?>"  ><?php echo $dispose_condition1->description ?></option>	
			<?php		
		  }
		 
	    }
		
	    public function get_dispose_condition2()
         { 
			//dispose condition 2 id in Dispose Condition select 
		$dispose_condition2 =AssetDisposalCodeModels::all()->sortByDesc('id')->where('status', '=', 'active')->where('dispose_condition', '=', '2');
	
		?>
		<option  value="">     </option>
		<?php
		foreach($dispose_condition2 as $dispose_condition2)
		  {
			?>
			<option value="<?php echo $dispose_condition2->id ?>"  ><?php echo $dispose_condition2->description ?></option>	
			<?php		
		  }
		 
	  }
	  
	   public function get_dispose_condition3()
         { 
			//dispose condition 3 id in Dispose Condition select  Method of Disposal Code
		$dispose_condition3 =AssetDisposalCodeModels::all()->sortByDesc('id')->where('status', '=', 'active')->where('dispose_condition', '=', '3');
	 
		?>
		<option  value="">     </option>
		<?php
		foreach($dispose_condition3 as $dispose_condition3)
		  {
			?>
			<option value="<?php echo $dispose_condition3->id ?>"  ><?php echo $dispose_condition3->description ?></option>	
			<?php		
		  } 
	  }
 
		public function get_asset_alls($id,$row)
           {
		 // dd($row); 
        $data=explode(',',$id);
       // dd($data);
        $get_asset_alls = DB::table('tbl_asset_master')
      
        ->select('tbl_asset_master.asset_code','tbl_asset_master.asset_tag_id','tbl_asset_master.purchase_date','tbl_asset_master.net_book_value','tbl_asset_master.asset_life')
        ->whereIn('tbl_asset_master.id',$data)
         ->get();

         echo json_encode($get_asset_alls[0]);
         die; 
        }
	  
	   public function get_assets()
         {  
		   $asset =AssetMasterModel::all()->sortByDesc('id')->where('status', '=', 'available')->where('location', '=', '4')->where('is_disposal', '=', '0');
		    
		   ?>
		   <option  value="">     </option>
	   	  <?php
		 foreach($asset as $asset)
		    {
			?>
			<option value="<?php echo $asset->id ?>"  ><?php echo $asset->asset_code.' - '.$asset->asset_description ?></option>	
			<?php		
		   } 
	    } 
		 
	   public function get_dispose_conditions()
         { 
		$dispose_condition1 =AssetDisposalCodeModels::all()->sortByDesc('id')->where('status', '=', 'active')->where('dispose_condition', '=', '1');
	
		?>
		<option  value="">     </option>
		<?php
		foreach($dispose_condition1 as $dispose_condition1)
		  {
			?>
			<option value="<?php echo $dispose_condition1->id ?>"  ><?php echo $dispose_condition1->description ?></option>	
			<?php		
		  } 
	  }
	  
	    public function get_dispose_conditions2()
         { 
		$dispose_condition2 =AssetDisposalCodeModels::all()->sortByDesc('id')->where('status', '=', 'active')->where('dispose_condition', '=', '2');
	
		?>
		<option  value="">     </option>
		<?php
		foreach($dispose_condition2 as $dispose_condition2)
		  {
			?>
			<option value="<?php echo $dispose_condition2->id ?>"  ><?php echo $dispose_condition2->description ?></option>	
			<?php		
		  }
		 
	  }
	  
	   public function get_dispose_conditions3()
         { 
		$dispose_condition3 =AssetDisposalCodeModels::all()->sortByDesc('id')->where('status', '=', 'active')->where('dispose_condition', '=', '3');
	 
		?>
		<option  value="">     </option>
		<?php
		foreach($dispose_condition3 as $dispose_condition3)
		  {
			?>
			<option value="<?php echo $dispose_condition3->id ?>"  ><?php echo $dispose_condition3->description ?></option>	
			<?php		
		  } 
	  }
	   
}

