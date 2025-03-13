<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GLMasterModel;
use App\Models\AccountGroupModel;
use App\Models\AccountSubGroupModel;	
use App\Models\TypeModel;
use App\Models\ExpenseTypeModel;
use App\Models\CustomerModel;	
use App\Models\SupplierModel;
use App\Models\SalesmanModel;
use App\Models\BankModel;
use App\Models\ManageCodeModel;
use App\Models\MaterialMasterModel; 
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;
 
class GLMasterController extends Controller
{
    public function list(Request $request)
	 {
		 
		return view('Account_Setup.gl_master_list');
	 }
	 
	public function gl_master_list_ajax()
	{
	 
		    $get_data = DB::table('tbl_gl_master')
				 ->leftjoin('tbl_account_group','tbl_gl_master.account_group', '=', 'tbl_account_group.id')
				 ->leftjoin('tbl_account_sub_group','tbl_gl_master.account_sub_group', '=', 'tbl_account_sub_group.id')
				 ->select('tbl_gl_master.*','tbl_account_group.group_name','tbl_account_sub_group.sub_account_group')
				 ->orderBy('tbl_gl_master.id','DESC') 
				 ->get();
		 
			$array_data=array();
			foreach($get_data as $key=>$row)
			 {
				$gl= $row->gl_type==1 ? "Profit & Loss" : "Balance Sheet";
			    $account_devision= $row->account_division==1 ? "Manufacturing" : "Export";

				  $array_data[$key]['gl_code']  		= $row->gl_code;
				  $array_data[$key]['gl_name'] 	 	    = ucfirst($row->gl_name);
				  $array_data[$key]['account_sub'] 	    = ucfirst($row->sub_account_group); 
				  $array_data[$key]['account_group'] 	= ucfirst($row->group_name); 
				  $array_data[$key]['gl_type'] 	 	    = $gl; 
				  $array_data[$key]['account_devision'] = $account_devision; 
				  $array_data[$key]['status'] 	 	    = ucfirst($row->status); 
				  $array_data[$key]['id']         		= $row->id;
			 } 
			  
			return Datatables::of($array_data)
			->addColumn('action', function ($array_data) {
			$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
			<a class="dropdown-item" href="gl_master/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>
			<a class="dropdown-item" href="gl_master_view/' .$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>';
			 
			return $edit_button;
			})
			->rawColumns(['action'])
			->make(true);
		  	   
	   }
 
	  public function get_account_sub_group($id,$sub)
	   {
		   
		$data1=AccountSubGroupModel::get()->where('group_id',$id)->where('status', '=', 'active')->all();
		   
		?>
		<option  value=""> </option>
		<?php
		 foreach($data1 as $account_group)
	      {
			?>

			<option <?php if($account_group->id == $sub) echo "selected"; ?> value="<?php echo $account_group->id ?>" > <?php echo ucfirst($account_group->sub_account_group) ?> </option>	

			<?php		
		  } 
	  }  
	public function code($code)
    {  
		
        $result = GLMasterModel::where('account_group', $code)->get()->sortByDesc('id')->first(); 
		
		if($result=='') 
            {
                $getcode = DB::table('tbl_account_group as group')
                ->select('group.group_code')->where('group.id','=',$code)->get();  
                $last_code = $getcode[0]->group_code; 
            }
		else
            {
                $getcode = $result->gl_code;  
                $last_code = ++$getcode;    
				 
            }  
            echo $last_code; 

    }
	
	public function add()
	{  
	    $account_data=AccountGroupModel::get()->where('status', '=', 'active')->all(); 
		return view('Account_Setup.gl_master',compact(/* 'sub_data', */'account_data'/* ,'last_code' */)); 
	}
	
	public function account_get_customer_gl($cust_id)
	{  
	  if($cust_id==0){
		$customer =CustomerModel::all()->sortByDesc('id')->where('customer_type', '!=',[1,2])->where('status', '=', 'active')->where('gl_code', '=', null);
	  }else{
		$customer =CustomerModel::all()->sortByDesc('id')->where('customer_type', '!=',[1,2])->where('status', '=', 'active')->where('id', '=', $cust_id);
	  }
		?>
		<option  value="">     </option>
		<?php
		foreach($customer as $customer)
		  {
			?>
			<option <?php if($cust_id==$customer->id){ echo "selected"; } ?> value="<?php echo $customer->id ?>" data-value = "<?php echo ucfirst($customer->customer_name) ?>"  ><?php echo $customer->customer_code .' - '.$customer->customer_name ?> </option>	
			<?php		
		  } 
		
	}
	

	public function account_get_bank_gl($bank_id)
	{  
	  if($bank_id==0){
		$banks =BankModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('gl_code', '=', null);
	  }else{
		$banks =BankModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('id', '=', $bank_id);
	  }
		?>
		<option  value="">     </option>
		<?php
		foreach($banks as $bank)
		  {
			?>
			<option <?php if($bank_id==$bank->id){ echo "selected"; } ?> value="<?php echo $bank->id ?>" data-value = "<?php echo ucfirst($bank->bank_name)  ?>"  ><?php echo $bank->bank_code .' - '.ucfirst($bank->bank_name) ?> </option>	
			<?php		
		  } 
		
	}
	


	public function account_get_supplier_gl($sup_id)
	{  
	  if($sup_id==0){
		 $supplier =SupplierModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('gl_code', '=', null);
	  }else{
		$supplier =SupplierModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('id', '=', $sup_id);
       }
	   
		?>
		<option  value="">     </option>
		<?php
		foreach($supplier as $supplier)
		  {
			?>
			<option <?php if($sup_id==$supplier->id){ echo "selected";} ?> value="<?php echo $supplier->id ?>" data-value = "<?php echo ucfirst($supplier->supplier_name) ?>"  ><?php echo $supplier->supplier_code .' - '.ucfirst($supplier->supplier_name) ?> </option>	
			<?php		
		  } 
		
	}

	public function account_get_material_type_gl($mat_type)
	{  
	  if($mat_type==0){
		$material_type =TypeModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('gl_code', '=', null);
	  }else{
		$material_type =TypeModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('id', '=', $mat_type);
	  }
	   
		?>
		<option  value="">     </option>
		<?php
		foreach($material_type as $material_type)
		  {
			?>
			<option <?php  if($mat_type==$material_type->id){ echo "selected"; } ?> value="<?php echo $material_type->id ?>"  data-value = "<?php echo ucfirst($material_type->type)  ?>" ><?php echo $material_type->type_code .' - '.$material_type->type ?> </option>	
			<?php		
		  } 
		
	}

public function account_get_salesman_gl($sales)
	{  
	  if($sales==0){
		$salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('gl_code', '=', null);
	  }else{
		$salesman =SalesmanModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('id', '=', $sales);
	  }
	   
		?>
		<option  value="">     </option>
		<?php
		foreach($salesman as $salesman)
		  {
			?>
			<option <?php  if($sales==$salesman->id){ echo "selected"; } ?> value="<?php echo $salesman->id ?>"  data-value = "<?php echo ucfirst($salesman->salesman_name)  ?>" ><?php echo $salesman->salesman_code .' - '.$salesman->salesman_name ?> </option>	
			<?php		
		  } 
		
	}

	public function account_get_expense_type_gl($exp_type)
	{  
	  if($exp_type==0){
		$expense_type =ExpenseTypeModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('gl_code', '=', null);
	  }else{
		$expense_type =ExpenseTypeModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('id', '=', $exp_type);
	  }
	   
		?>
		<option  value="">     </option>
		<?php
		foreach($expense_type as $expense_type)
		  {
			?>
			<option <?php  if($exp_type==$expense_type->id){ echo "selected"; } ?> data-value = "<?php echo ucfirst($expense_type->expense_name)  ?>" value="<?php echo $expense_type->id ?>"  ><?php echo $expense_type->expense_code .' - '.ucfirst($expense_type->expense_name) ?> </option>	
			<?php		
		  } 
		
	}



	public function edit($id)
	{
		//dd($id);
		$get_data = DB::table('tbl_gl_master')
            ->leftJoin('tbl_account_group','tbl_gl_master.account_group','=','tbl_account_group.id')
			->select('tbl_gl_master.*','tbl_account_group.group_name')
			->where('tbl_gl_master.id','=',$id)
			->get();
			
		$gl_data=GLMasterModel::find($id); 
			 
		$account_data=AccountGroupModel::get()->where('status', '=', 'active')->all(); 
		   //dd($get_data);   
		return view('Account_Setup.gl_master',compact('gl_data','account_data','get_data'));
	}

	public function view($id)
	{
		
   $get_data=DB::table('tbl_gl_master')
   ->leftjoin('tbl_account_group','tbl_gl_master.account_group','=','tbl_account_group.id')
   ->leftjoin('tbl_account_sub_group','tbl_gl_master.account_sub_group','=','tbl_account_sub_group.id')
   ->leftJoin('tbl_customer','tbl_gl_master.customer_gl','=','tbl_customer.id')
   ->leftJoin('tbl_supplier','tbl_gl_master.supplier_gl','=','tbl_supplier.id')
   ->leftJoin('tbl_type','tbl_gl_master.material_type_gl','=','tbl_type.id')
   ->leftJoin('tbl_bank','tbl_gl_master.bank_gl','=','tbl_bank.id')
   ->leftJoin('tbl_expense_type','tbl_gl_master.expense_type_gl','=','tbl_expense_type.id')
   ->select(
   'tbl_gl_master.*',
   'tbl_account_sub_group.sub_account_group',
   'tbl_account_group.group_name',
   'tbl_customer.customer_code',
   'tbl_customer.customer_name',
   'tbl_supplier.supplier_code',
   'tbl_supplier.supplier_name',
   'tbl_type.type_code',
   'tbl_type.type',
   'tbl_bank.bank_code',
   'tbl_bank.bank_name',
   'tbl_expense_type.expense_code',
   'tbl_expense_type.expense_name'
   ) 
   ->where('tbl_gl_master.id',$id)
   ->first();

if (!is_object($get_data)) {
	return redirect(route('gl_master_list'))->with('successMessage', "No Record Found");
	  } 
	   return view('Account_Setup.gl_master_view',compact('get_data'));
	}


	public function save(Request $request){ 
		 
		    $user_id=Session::get('user_id');
			$login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
				'tbl_company.menu_id','tbl_user.company_id')
				->where('tbl_user.id', '=', $user_id)
				->get()->first();

		 $data=new GLMasterModel; 

		if($request->updated_id) 
		  {
			$data = GLMasterModel::find($request->updated_id);
			$data->gl_code=$request->gl_code;
			$data->gl_name=$request->gl_name;
			$data->account_group=$request->account_group;
			$data->account_sub_group=$request->account_sub_group;
			$data->account_division=$request->account_division;
			$data->gl_type=$request->gl_type;
			$data->updated_user= Session::get('user_id');
  			$data->company_id=$login_user->company_id;
            $data->status=$request->status;
            $data->save();
			return redirect(route('gl_master_list'))->with('successMessage','GL Master Updated Successfully');
		  } 
	    else 
	      {

			DB::beginTransaction();
		  try{

			$data->gl_code=$request->gl_code;
			$data->gl_name=$request->gl_name;
			$data->account_group=$request->account_group;
			$data->account_division=$request->account_division;
			$data->account_sub_group=$request->account_sub_group;
			$data->gl_type=$request->gl_type;
			$data->general_ledger=$request->general_ledger; 
			$data->budget_check=$request->budget_check; 
			
			$data->created_user= Session::get('user_id');
			$data->company_id=$login_user->company_id;
			if($request->customer_gl=='1'){
				$customer = new CustomerModel; 
				$customer = CustomerModel::where("id",$request->customer_drp)->update(['gl_code'=> $request->gl_code]);
				$data->customer_gl=$request->customer_drp;
			}
			else if($request->supplier_gl=='1'){
				SupplierModel::where("id",$request->supplier_drp)->update(['gl_code' => $request->gl_code]);
				$data->supplier_gl=$request->supplier_drp;

			}
			else if($request->material_type_gl=='1'){
				  TypeModel::where("id",$request->material_type_drp)->update(['gl_code' => $request->gl_code]);
				  MaterialMasterModel::where("material_types_id",$request->material_type_drp)->update(['gl_code' => $request->gl_code]);
				  $data->material_type_gl=$request->material_type_drp;
			
			}
			else if($request->salesman_gl=='1'){
				SalesmanModel::where("id",$request->salesman_drp)->update(['gl_code' => $request->gl_code]);
				$data->salesman_gl=$request->salesman_drp;
		  
		  }
			else if($request->expense_type_gl=='1'){
				ExpenseTypeModel::where("id",$request->expense_type_drp)->update(['gl_code' => $request->gl_code]);
				$data->expense_type_gl=$request->expense_type_drp;
		  
		  }
		  else if($request->bank_gl=='1'){
			BankModel::where("id",$request->bank_drp)->update(['gl_code' => $request->gl_code]);
			$data->bank_gl=$request->bank_drp;
	  
	  }
		 
		    $data->status=$request->status;
			 
			$data->save();
			 

			
			DB::commit();
			return redirect(route('gl_master_list'))->with('successMessage','GL Master Added Successfully');
           
					
		}

		catch (\Exception $exception)
		 {
			
			DB::rollback();

			if ($exception->getCode() == 23000)
			 {
				return redirect(route('gl_master_list'))->with('alertMessage', "Please Reload The Page And Try Again");
			 }
			else
			 {
				return redirect(route('gl_master_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }
			
		 }
		catch (\Throwable $exception)
		 {
				
			 DB::rollback();
			 return redirect(route('gl_master_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
		 }

		  }
			    
	}
}
