<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccountGroupModel;
use App\Models\ManageCodeModel;
use Session;
use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class AccountGroupController extends Controller
{
    //
 
    public function list()
    {

        $get_data = AccountGroupModel::all()->sortByDesc('id');

        return view('Account_Setup.account_group_list',compact('get_data'));

    }
  
    public function add()
    {

        $result =AccountGroupModel::get()->sortByDesc('id')->first();

		if($result=='')
            {
                $getcode = ManageCodeModel::where('id', 1)->first();
                $last_code = $getcode->account_group_code;
            }
		else
            {
                $getcode = $result->group_code; 
                $last_code = ++$getcode;
            } 

			return view('Account_Setup.account_group',compact('last_code'));

    }

    public function edit($id)
	{
		$get_data=AccountGroupModel::find($id);

		if (!is_object($get_data)) {
			return redirect(route('account_group_list'))->with('successMessage', "No Record Found");
			  }
		return view('Account_Setup.account_group',compact('get_data'));
	}


    public function store(Request $request)
    {
         
		$user_id=Session::get('user_id');
		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
			'tbl_company.menu_id','tbl_user.company_id')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
		
        $data=new AccountGroupModel;			
		if($request->updated_id) 
		  {
			$data = AccountGroupModel::find($request->updated_id);
			$data->group_code=$request->group_code;
			$data->group_name=$request->group_name;
			$data->updated_user=$user_id;  
            $data->company_id=$login_user->company_id;
			if($request->type)
			{
				$data->type=$request->type;
			}
			 
			$data->status=$request->status;
			$data->save();
			return redirect(route('account_group_list'))->with('successMessage','Account Group Updated Successfully');
		  } 
	    else 
	      {
			DB::beginTransaction();
		   try{

			$data->group_code=$request->group_code;
			$data->group_name=$request->group_name;
			$data->created_user=$user_id;  
            $data->company_id=$login_user->company_id;
			 
			if($request->type)
			{ 
				$data->type=$request->type;
			}
			$data->status=$request->status;
			$data->save();
			
			DB::commit();
			return redirect(route('account_group_list'))->with('successMessage','Account Group Added Successfully');
           		
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {
					return redirect(route('account_group_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
				 }
				else
				 {
					return redirect(route('account_group_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('account_group_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		  }	



    }


    public function ajax_list()
	  {
	    	   
	      $get_data = DB::table('tbl_account_group') 
			->select('tbl_account_group.*')
			->orderBy('tbl_account_group.id','DESC')->get();

			$warehouse_stock=array();
			foreach($get_data as $key=>$get_filter)
			 {
				   

				  $warehouse_stock[$key]['group_code']        = $get_filter->group_code;
				  $warehouse_stock[$key]['group_name']       = $get_filter->group_name;
				  $warehouse_stock[$key]['status']           = $get_filter->status;
				  $warehouse_stock[$key]['id']               = $get_filter->id;
  
			}     

		  return Datatables::of($warehouse_stock)
			  ->addColumn('action', function ($warehouse_stock) {
				  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="account_group/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a> </ul> </div>';
				   
				  return $edit_button;  
			  })
		  ->rawColumns(['action'])
		  ->make(true);
		  }
  
}
