<?php

namespace App\Http\Controllers;
use App\Models\EmailConfigurationModel;
use Session;
use DB;

use Illuminate\Http\Request;

class EmailConfigurationController extends Controller
 {
   public function save(Request $request)
	{	
	
	  $data=new EmailConfigurationModel;
	  $get_data=EmailConfigurationModel::get()->first();
	  
	  if($get_data!='')
		{
			$data=EmailConfigurationModel::find($request->updated_id);
			$get_data->email=$request->email;
			$get_data->host_name=$request->host_name;
			$get_data->port=$request->port;
			$get_data->authentication=$request->authentication;
			$get_data->password=$request->password;
			$get_data->ntlm=$request->ntlm;
			$get_data->domain=$request->domain;
			$get_data->username=$request->username;
			$get_data->use_ssl=$request->use_ssl;
			$get_data->tls=$request->tls;
			$get_data->company_id= Session::get('user_id');
				$get_data->update_user= Session::get('user_id');
			$get_data->save();
			return redirect(route('email_configuration'))->with('successMessage','Email Configuration Updated Successfully');
		}
	  else
	    {
			$data->email=$request->email;
			$data->host_name=$request->host_name;
			$data->port=$request->port;
			$data->authentication=$request->authentication;
			$data->password=$request->password;
			$data->ntlm=$request->ntlm;
			$data->domain=$request->domain;
			$data->username=$request->username;
			$data->use_ssl=$request->use_ssl;
			$data->company_id= Session::get('user_id');
				$data->created_user= Session::get('user_id');
			$data->tls=$request->tls;
			$data->save();
			
	        return redirect(route('email_configuration'))->with('successMessage','Email Configuration Inserted Successfully');
	    }			
    	
	}
	
	 public function add()
	  { 
	  
	  $get_data=DB::table('tbl_email_configuration')
    ->select("tbl_email_configuration.*")
	->get()
	->first();
	$get_data=EmailConfigurationModel::get()->first();
	  
	  
		return view('System_Configuration.email_configuration',compact('get_data'));
	  }
 }
