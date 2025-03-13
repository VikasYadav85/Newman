<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccountTypeModel;
use App\Models\ManageCodeModel;
use App\Models\AccountGroupModel;

use Session;
use Illuminate\Support\Facades\DB; 
use Yajra\Datatables\Datatables;

class AccountTypeController extends Controller
{
    //

    public function list()
    {

        $get_data = AccountTypeModel::all()->sortByDesc('id');

        return view('Account_Setup.account_type_list',compact('get_data'));

    }



    public function add()
    {

        $group =AccountGroupModel::where('status','=','active')->get();

		return view('Account_Setup.account_type',compact('group'));

    }

    public function edit($id)
	{

		$type = DB::table('tbl_account_type')
	    ->leftJoin('tbl_account_group', 'tbl_account_type.group_id', '=', 'tbl_account_group.id')
        ->select('tbl_account_type.*','tbl_account_group.id','tbl_account_group.group_name')
        ->where('tbl_account_type.id',$id)
        ->get();


        $group = AccountGroupModel::where('status','=','active')->get();

        // dd($type, $group);
		
		return view('Account_Setup.account_type',compact('type','group'));
	}


    public function store(Request $request)
    {
        // dd($request);
		$user_id=Session::get('user_id');
		$login_user = DB::table('tbl_user')
		->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
		->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
		->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
		'tbl_company.menu_id','tbl_user.company_id')
		->where('tbl_user.id', '=', $user_id)
		->get()->first();

        $data=new AccountTypeModel;			
		if($request->updated_id) 
		  {
			$data = AccountTypeModel::find($request->updated_id);

			$data->group_id=$request->group;
			$data->type=$request->type;
			$data->updated_user=$user_id;  
            $data->company_id=$login_user->company_id;
			 
			$data->status=$request->status;
			$data->save();

			return redirect(route('account_type_list'))->with('successMessage','Account Type Updated Successfully');

		  } 
	    else 
	      {
			$data->group_id = $request->group;
			$data->type = $request->type;
			$data->created_user=$user_id;  
			$data->company_id=$login_user->company_id;
			 
			$data->status=$request->status;
			$data->save();

			return redirect(route('account_type_list'))->with('successMessage','Account Type Added Successfully');
		  }	



    }


    public function ajax_list()
	  {
	    	 
	      $get_data = DB::table('tbl_account_type')
            ->leftJoin('tbl_account_group','tbl_account_type.group_id','=','tbl_account_group.id')
			->select('tbl_account_type.*','tbl_account_group.group_name')
			->orderBy('tbl_account_type.id','DESC')->get();
			$warehouse_stock=array();
			foreach($get_data as $key=>$get_filter)
			 {
				  

				  $warehouse_stock[$key]['group_name']        = $get_filter->group_name;
				  $warehouse_stock[$key]['type']         = $get_filter->type;
				  $warehouse_stock[$key]['status']           = $get_filter->status;
				  $warehouse_stock[$key]['id']               = $get_filter->id;
  
			}     

		  return Datatables::of($warehouse_stock)
			  ->addColumn('action', function ($warehouse_stock) {
				  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="account_type/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a></ul> </div>';
				   
				  return $edit_button;  
			  })
		  ->rawColumns(['action'])
		  ->make(true);
		  
   }
}
