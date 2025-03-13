<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserModel;
use Illuminate\Support\Facades\DB;
use Session;

class HtmlPageController extends Controller
{
    public function list(){
		
		$login_user_details_id =array();
		$login_user_id=Session::get('user_id');
		
		 $login_user_details=DB::table('tbl_user')
		        ->leftJoin('tbl_user_role', 'tbl_user.user_role', '=', 'tbl_user_role.id')
				->where('tbl_user.id','=', $login_user_id)  
				->select('tbl_user.*', 'tbl_user_role.role_name')
				->get()->first();
		
		
		return view('Device_Management.profile',compact('login_user_details'));
	}


		
public function reset(Request $request)
{ 
	
		$user_id=Session::get('user_id');

			$result=UserModel::where('id', '=', $user_id)
			->Where('user_password', '=',md5($request->Current_password))
			->first();  
	    	 if(isset($result->user_password)){
				$result->user_password =md5($request->confirm_password);	
				

				$result->save();
				return ajax_response(true, [],'', "Password Updated Successfully", $this->success);

	    	 }
			 else
			 {
				return ajax_response(false, [],'', "You have Entered Incorrect Current Password", $this->unauthorized );


			 }	


}
}
