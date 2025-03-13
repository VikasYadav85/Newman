<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\UserModel;
use App\Models\CompanyModel;
use App\Models\RouteModel;
use App\Models\WarehouseModel;
use App\Models\LoginDetailsModels;
use Illuminate\Support\Facades\DB;
use Session;


class LoginController extends Controller
 {
	
   public function login()
    {
	  return view('login');
    }
	   
   public function logout()
    {
		$user_id=Session::get('user_id');	
		
		UserModel::where(
			'id', '=',$user_id)->update(['is_login'=>'0']);

	     Session::flush();
	     return redirect(route('login'));
    }
	
   public function index(Request $request)
    {
	/* 	$macAddr = exec('getmac');
		dd($macAddr); */
	   $result=UserModel::first()->where(
				'user_name', '=',$request->username)->Where('user_password', '=',md5($request->password))->first();
				
				
		//->Where('status', '=','active')->get();			
		//$user_count=$result->count();
		  if($result=='')
			{
			  return redirect(route('login'))->with('successMessage1','Invalid Username Or Password');
			}
			
		  else
			 
			{
				$current_date = date('Y-m-d');
				
				if($result->status == "active")
			      {
						
				       if($current_date>$result->block_to)
						 {
							
							$vat= DB::table('tbl_company')->select('tbl_company.vat','tbl_company.discount_applied_on')->where('id','=',$result->company_id)->get()->first();

							/* if($result->is_login==0){ */
								Session::put('user_id',$result->id);
								Session::put('user_name',$result->user_name);
								Session::put('company_id',$result->company_id);
								Session::put('company_vat',$vat->vat);
								Session::put('discount_applied_on',$vat->discount_applied_on);
								Session::put('user_profile',$result->user_profile_pic);
	
								$details = new LoginDetailsModels;
								$login_role_details=$details->login_role_details(); 
	
								UserModel::where(
									'id', '=',$result->id)->update(['is_login'=>'1']);
	
								return redirect(route('profile'))->with('successMessage1',''.$result->user_name.' Logged In Successfully');	

						/* 	}else{

								return redirect(route('login'))->with('successMessage1','Your Account Is Already Logged In With Other Device');

							} */

									
						  }
						else
							
						  {							  
							  return redirect(route('login'))->with('successMessage1','Your Profile Is Blocked');
						  }
					}
				  else
					{		
					  return redirect(route('login'))->with('successMessage1','Your Profile Is Inactive');
			        }
			
		      }   
		
      }
 }
 