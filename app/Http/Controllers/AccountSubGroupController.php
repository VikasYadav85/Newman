<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccountSubGroupModel;
use App\Models\AccountGroupModel;
use App\Models\AccountTypeModel;

use App\Models\ManageCodeModel;
use Session;
use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;

class AccountSubGroupController extends Controller
{
    // 
    public function list()
    { 
        $get_data = AccountSubGroupModel::all()->sortByDesc('id'); 
        return view('Account_Setup.account_sub_group_list',compact('get_data')); 
    }
 
   /*  public function code($code)
    { 
        $result = AccountSubGroupModel::where('group_id', $code)->get()->sortByDesc('id')->first();
 
		if($result=='')
            {
                $getcode = DB::table('tbl_account_group as group')
                ->select('group.group_code')->where('group.id','=',$code)->get(); 
                $last_code = $getcode[0]->group_code;
                
            }
		else
            {
                $getcode = $result->sub_code; 
                $last_code = ++$getcode;
                
            } 

            echo $last_code;

    } */



    public function add()
    { 
		$result = AccountSubGroupModel::get()->sortByDesc('id')->first(); 
		if($result=='')
            {
                $getcode = ManageCodeModel::where('id', 1)->first(); 
                $last_code = $getcode->account_subgroup_code;
            }
		else
            {
                $getcode = $result->sub_code; 
                $last_code = ++$getcode; 
            }  
             
        $information =AccountGroupModel::where('status','=','active')->get();
		// dd($information);

		return view('Account_Setup.account_sub_group',compact('information','last_code'));

    }

    public function edit($id)
	{
		
		// $get_data=AccountSubGroupModel::find($id);

		$get_data = DB::table('tbl_account_sub_group')
            ->leftJoin('tbl_account_group','tbl_account_sub_group.group_id','=','tbl_account_group.id')
			->select('tbl_account_sub_group.*','tbl_account_group.group_name')
			->where('tbl_account_sub_group.id','=',$id)
			->get();
        // dd($get_data);
		$information =AccountGroupModel::get();
 
		// dd($get_data, $information);
		
		return view('Account_Setup.account_sub_group',compact('get_data','information'));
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
		
        $data=new AccountSubGroupModel;			
		if($request->updated_id) 
		  {

			$data = AccountSubGroupModel::find($request->updated_id);
			$data->group_id           = $request->account_group;
			$data->sub_code           = $request->group_code;
			if($request->type)
			{
			$data->type               = $request->type;
			}
			$data->sub_account_group  = $request->sub_account_group;
			$data->updated_user       = $user_id;  
			$data->company_id         = $login_user->company_id;
			$data->status             = $request->status;
			$data->save();
			return redirect(route('account_sub_group_list'))->with('successMessage','Account Sub Group Updated Successfully');
			
		  } 
	    else 
	      {
			DB::beginTransaction();
		 try{

			$data->group_id            = $request->account_group;
			$data->sub_code            = $request->group_code;
			$data->sub_account_group   = $request->sub_account_group;
			if($request->type)
			{
			$data->type                = $request->type;
			}
			$data->created_user        = $user_id;  
			$data->company_id          = $login_user->company_id;
			$data->status              = $request->status;
			$data->save();

			
			DB::commit();
			return redirect(route('account_sub_group_list'))->with('successMessage','Account Sub Group Added Successfully');
            
		 }

		catch (\Exception $exception)
		 {
			
			DB::rollback();

			if ($exception->getCode() == 23000)
			 {
				return redirect(route('account_sub_group_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
			 }
			else
			 {
				return redirect(route('account_sub_group_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }
			
		 }
		catch (\Throwable $exception)
		 {
				
			 DB::rollback();
			 return redirect(route('account_sub_group_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
		 }


	  }	
 
    }

	public function ajax_list()
	{
	   
	  $get_data = DB::table('tbl_account_sub_group')
		  ->leftJoin('tbl_account_group','tbl_account_sub_group.group_id','=','tbl_account_group.id')
		  ->leftJoin('tbl_account_type','tbl_account_sub_group.type','=','tbl_account_type.id')
		  ->select(
			  'tbl_account_sub_group.id',
			  'tbl_account_sub_group.sub_code',
			  'tbl_account_sub_group.sub_account_group',
			  'tbl_account_sub_group.type',
			  'tbl_account_sub_group.status',
		  
		  'tbl_account_group.group_name','tbl_account_type.type')
		  ->orderBy('tbl_account_sub_group.id','DESC')
		  ->get();
		  $warehouse_stock=array();
		  foreach($get_data as $key=>$get_filter)
		   {

				$warehouse_stock[$key]['group_name']        = $get_filter->group_name;
				$warehouse_stock[$key]['sub_code']          = $get_filter->sub_code;
				$warehouse_stock[$key]['sub_account_group']       =$get_filter->sub_account_group;
				$warehouse_stock[$key]['type']         =         $get_filter->type;
				$warehouse_stock[$key]['status']           = $get_filter->status;
				$warehouse_stock[$key]['id']               = $get_filter->id;

		  }     

		return Datatables::of($warehouse_stock)
			->addColumn('action', function ($warehouse_stock) {
				$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="account_sub_group/' .$warehouse_stock['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a></ul> </div>';
				 
				return $edit_button;  
			})
		->rawColumns(['action'])
		->make(true);
	
		
	   $totalCount =  DB::table('tbl_account_sub_group')->count();
   
    }
 
   public function get_type($group_id,$j)
   {
     //dd($j); 
		// $result = AccountTypeModel::where('id',$group_id)->get()->first();
        
		$result = DB::table('tbl_account_type')
	    ->leftJoin('tbl_account_group', 'tbl_account_type.group_id', '=', 'tbl_account_group.id')
        ->select('tbl_account_type.*','tbl_account_group.group_name')
        ->where('tbl_account_type.group_id',$group_id)
		->where('tbl_account_group.type','=','1')
        ->get();

	 //dd($get_data); 
		foreach($result as $data)
		{
			?>
			<option <?php if($data->id == $j) echo "selected"; ?> value="<?php echo $data->id ?>" > <?php echo $data->type ?> </option>
			<?php

		}


   }


}
