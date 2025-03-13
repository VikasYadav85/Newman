<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DisposalCheckOutModels; 
use App\Models\AssetDisposalCodeModels;  
use App\Models\AssetMasterModel;  
use App\Models\ManageCodeModel;   
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; 
use Session;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class DisposalCheckOutController extends Controller
{
  
    public function list()
	{
		 $get_data=DB::table('tbl_disposal_checkout_header')->select('tbl_disposal_checkout_header.*')->get()->all(); 
		 $get_data_details=DB::table('tbl_asset_disposal_request_details')->select('tbl_asset_disposal_request_details.*')->get()->all(); 
		return view('Field_Services.asset_disposal_checkout_list'); 
	}
	 
	public function disposal_check_out_list_ajax(Request $request)
	{ 
		ini_set('memory_limit',-1);
			
		if ($request->ajax())
		 {
			
			$get_data=DB::table('tbl_disposal_checkout_header')
				     ->leftjoin('tbl_asset_disposal_request','tbl_disposal_checkout_header.disposal_request_no','=','tbl_asset_disposal_request.id') 
				     ->leftjoin('tbl_user','tbl_disposal_checkout_header.entered_by','=','tbl_user.id') 
				     ->select('tbl_disposal_checkout_header.*','tbl_asset_disposal_request.disposal_request_no as di_request_no','tbl_user.first_name')
				     ->orderBy('id', 'DESC')
					 ->get(); 
			
		 $warehouse_stock=array();
		 foreach($get_data as $key=>$get_filter)
		  {

			   $warehouse_stock[$key]['enterd_by']             = $get_filter->first_name;
			   $warehouse_stock[$key]['disposal_request_no1']  = $get_filter->di_request_no;
			   $warehouse_stock[$key]['disposal_request_date'] = date("d M Y", strtotime($get_filter->disposal_request_date));
			   $warehouse_stock[$key]['requested_by']          = $get_filter->requested_by;
			   $warehouse_stock[$key]['invoice_date']          = date("d M Y", strtotime($get_filter->created_at));
			   $warehouse_stock[$key]['id']                    = $get_filter->id;
          }  
	   return Datatables::of($warehouse_stock)
		   ->addColumn('action', function ($warehouse_stock) {
			   $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"><a class="dropdown-item" href="asset_disposal_checkout_view/' .$warehouse_stock['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> </ul> </div>';
			   
			   return $edit_button;  
		   })
	   ->rawColumns(['action'])
	   ->make(true);
	   }
    }
	 
	  public function add()
	{ 
		  $get_data=DB::table('tbl_disposal_checkout_header')->select('tbl_disposal_checkout_header.*')->get()->first(); 
		    $result = DB::table('tbl_disposal_checkout_header')
			  ->select('tbl_disposal_checkout_header.disposal_checkout_code','tbl_disposal_checkout_header.id')->get()->sortByDesc('id')->first();
		 
				if($result=='')
			      {
				    $getcode = ManageCodeModel::where('id', 1)->first();
				    $last_code = $getcode->disposal_checkout_code;
			      }
			    else
				  {
					 $getcode = $result->disposal_checkout_code; 
					 $last_code = ++$getcode;
				  }
		 
		$get_asset_all= DB::table('tbl_asset_disposal_request')->select('tbl_asset_disposal_request.*')->where('is_disposal', '=', '0')->orderBy('id','desc')->get();
		$user_id=Session::get('user_id');
		$login_user= DB::table('tbl_user')
	 	 ->select('tbl_user.id','tbl_user.first_name','tbl_user.last_name','tbl_user.created_at')
		 ->where('tbl_user.id', '=', $user_id)  
		 ->get()->first(); 
		return view('Field_Services.add_disposal_checkout',compact('last_code','get_data','login_user','get_asset_all','user_id')); 
	}
	public function reloded_data($id){
	 
		$get_asset_all= DB::table('tbl_asset_disposal_request')->select('tbl_asset_disposal_request.*')->where('is_disposal', '=', '0')->orderBy('id','desc')->get();
		$asset= DB::table('tbl_asset_master')->select('tbl_asset_master.*')->orderBy('id','desc')->get();
		$user_id=Session::get('user_id');
		$login_user= DB::table('tbl_user')
		  ->select('tbl_user.id','tbl_user.first_name','tbl_user.last_name','tbl_user.created_at')
		 ->where('tbl_user.id', '=', $user_id)  
		 ->get()->first();
		 
		$get_data  =DB::table('tbl_asset_disposal_request')	
			->leftJoin('tbl_user', 'tbl_asset_disposal_request.requested_by', '=', 'tbl_user.id')
	         ->select('tbl_asset_disposal_request.*','tbl_user.first_name')
			 ->where('tbl_asset_disposal_request.id', '=',$id)->get()->first();
      
	  //dd($get_data);
	 
		    $get_data_details  =DB::table('tbl_asset_disposal_request_details')	  
		     ->leftJoin('tbl_asset_master', 'tbl_asset_disposal_request_details.asset_id', '=', 'tbl_asset_master.id')
		     
		      ->select('tbl_asset_disposal_request_details.*','tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_asset_disposal_request_details.asset_id')
			  ->where('tbl_asset_disposal_request_details.header_id','=', $id)
			  ->where('tbl_asset_disposal_request_details.is_disposal_checkout','=', '0')
			  ->get()->all();
			  
			   
			  //dd($get_data_details->expected_disposal_date);
			  
			  return view('Field_Services.add_disposal_checkout',compact('get_data','get_data_details','login_user','get_asset_all','asset')); 
	}
	  
	
	public function save(Request $request)
	{
		DB::beginTransaction();
		try{ 
			$current = Carbon::now();
			$user_id=Session::get('user_id');
			$login_user= DB::table('tbl_user')
				->select('tbl_user.id','tbl_user.first_name','tbl_user.last_name','tbl_user.created_at')
				->where('tbl_user.id', '=', $user_id)  
				->get()->first(); 
		 
		 
		          $data3=array(
							'disposal_request_no'       =>  $request->disposal_request_no,
							'requested_date'            =>  $request->requested_date,
							'entered_by'                =>  $user_id,
							'entered_date'              =>  $request->entered_date,
							'requested_by'              =>  $request->requested_by,
							'disposal_request_date'     =>  $request->disposal_request_date, 
							'disposal_remark'           =>  $request->disposal_remark, 
							'created_at'                =>  $current,
							'company_id'                =>  Session::get('company_id'),
							'updated_user'              =>  Session::get('user_id'),
							 ); 
				 
			$header_id =DB::table('tbl_disposal_checkout_header')->insertGetId($data3);
			 	 
				$pre = DB::table('tbl_asset_disposal_request as header')
					->leftJoin('tbl_asset_disposal_request_details as details','header.id','=','details.header_id')
					->select('details.*')
					->where('header.id',$request->disposal_request_no)
					->where('details.is_disposal_checkout',0)
					->get();
				 
				 
				  if(count($pre) < count($request->asset_m))    
				   {
					  DB::table('tbl_asset_disposal_request')
					   ->where('id', $request->disposal_request_no) 
					   ->update(['is_disposal' => '0']); 
				   }  
				  else if(count($pre) == count($request->asset_m)) 
					{ 
					  DB::table('tbl_asset_disposal_request')
					   ->where('id', $request->disposal_request_no)
					   ->update(['is_disposal' => '1']); 
					 } 
					 
			   foreach($request['asset_m'] as $key => $n)
			      {  
					  DB::table('tbl_asset_disposal_request_details')
		              ->where('asset_id',$request->asset_m[$key])
					  ->update(['is_disposal_checkout' => '1']); 
					  
					  DB::table('tbl_asset_master')  
				      ->where('id', $request->asset_m[$key])
				      ->update(['status' => 'disposed']);
				   
					 $data2=array(
					 'asset_id'                  => $request->asset_m[$key ],
					 'header_id'                 => $header_id,
					 'asset_tag_no'          	 => $request->asset_tag[$key ],
					 'date_of_purchase'			 => $request->date_of_purchase[$key ],
					 'age_of_asset'   		  	 => $request->asset_of_age[$key ],
					 'check_out_date'    	   	 => $request->check_out_date[$key ],
					 'disposal_check_out_note'   => $request->disposal_check_out_note[$key ], 
					 'created_at'    			 => $current,
					 'company_id'                => Session::get('company_id'),
					 'created_user'              => Session::get('user_id'),
					 );
					  
					 DB::table('tbl_disposal_checkout_details')->insert($data2); 
				  
			}

			DB::commit();
			return redirect(route('asset_disposal_checkout_list'))->with('successMessage',' Disposal Check Out Added Successfully');
         		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('asset_disposal_checkout_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
				 }
				else
				 {
					return redirect(route('asset_disposal_checkout_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('asset_disposal_checkout_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }
			 
		}

		 public function view($id)
		 {
			$current = Carbon::now(); 
			$get_data = DB::table('tbl_disposal_checkout_header') 
		   ->leftjoin('tbl_user as user1','tbl_disposal_checkout_header.requested_by','=','user1.id')
		   ->leftjoin('tbl_user as user2','tbl_disposal_checkout_header.entered_by','=','user2.id')
		   ->leftjoin('tbl_asset_disposal_request','tbl_disposal_checkout_header.disposal_request_no','=','tbl_asset_disposal_request.id')
		  
			->select('tbl_disposal_checkout_header.*',
			'tbl_disposal_checkout_header.disposal_request_no','tbl_disposal_checkout_header.disposal_request_date','tbl_disposal_checkout_header.disposal_remark','user2.first_name as user_n1','user1.last_name as user_n22','user1.first_name as user_n2','tbl_asset_disposal_request.disposal_request_no'
			) 
		
			->where('tbl_disposal_checkout_header.id',$id)->get()->first();   
			// dd($get_data);

			if (!is_object($get_data)) {
				return redirect(route('asset_disposal_checkout_list'))->with('successMessage', "No Record Found");
				  } 

			$get_data1 = DB::table('tbl_disposal_checkout_header') 
		   ->select(
		 
			'tbl_disposal_checkout_header.requested_date' 
			)  
			->where('tbl_disposal_checkout_header.id',$id)->get()->first();   
		 // dd($get_data);
		
			$get_details = DB::table('tbl_disposal_checkout_details') 
		  ->leftjoin('tbl_asset_master','tbl_disposal_checkout_details.asset_id','=','tbl_asset_master.id')
			// 	->leftjoin('tbl_asset_disposal_code','tbl_disposal_checkout_details.asset_condition','=','tbl_asset_disposal_code.id')
			//  ->leftjoin('tbl_asset_disposal_code as tbl_disposal1','tbl_disposal_checkout_details.method_of_disposal','=','tbl_disposal1.id')
		    
			->select('tbl_disposal_checkout_details.*','tbl_disposal_checkout_details.asset_tag_no','tbl_disposal_checkout_details.date_of_purchase','tbl_disposal_checkout_details.age_of_asset',
			'tbl_asset_master.asset_code','tbl_asset_master.asset_description' )
			->where('tbl_disposal_checkout_details.header_id',$id)->get()->all(); 
		  // dd($get_details);  
			return view('Field_Services.asset_disposal_checkout_view',compact('get_data','get_details','get_data1'));  
		}

 }