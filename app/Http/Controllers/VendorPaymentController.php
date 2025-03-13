<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SupplierModel;
use App\Models\PurchaseOutstandingModel;
use App\Models\ManageCodeModel;
use App\Models\CustomerModel;
use App\Models\BankModel; 
use App\Models\GLMasterModel;
use App\Models\SupplierTypeModel;
use App\Models\FinanceAdvancePayment; 
use App\Exports\PurchaseVendorPaymentExport;
use App\Exports\PurchaseVendorPaymentExportPdf;
use App\Models\LoginDetailsModels;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;

class VendorPaymentController extends Controller
{
  
    public function list(Request $request){
		
		$details = new LoginDetailsModels;
	    $login_details=$details->login_details();
		 
	    $warehouse=explode(",",$login_details['warehouse_id']);
	    $route=explode(",",$login_details['route_id']);
		 
		$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
			'tbl_company.menu_id','tbl_user.company_id')
			->get()->first();

		$suppliers = SupplierModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$supliertype =SupplierTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
       
	    $current_date=date("Y-m-d");	
		$where="";		
		if(count($request->all()) < 1)
		  {
			$where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$current_date."' and '".$current_date."'"; 
		   }
  
		if($request->fromdate!='')
		  {
			$where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$request->fromdate."' and '".$request->todate."'"; 
		  }
	 
		if($request->order_type!='')
		  {
			$where .= "AND riheader.order_type = '".$request->order_type."'";
		  }
		  
		  
	    if($login_details['role']==1)
			{
				$where .= "AND riheader.distributor_id = '".$login_details['distributor_id']."'";
			}
		  
		$result = DB::select("SELECT riheader.id,riheader.vendor_payment_code,riheader.collection_type,riheader.order_type,riheader.created_at
		          FROM vendor_payment_header as riheader					
		          WHERE riheader.id IS NOT NULL ".$where." ORDER BY id DESC");

		$finace = explode(',', $login_user->menu_id);

		if(in_array("22", $finace))
		 { 
		    return view('Finace_Transaction.Account_Payable.finance_vendor_payment_list',compact('suppliers','result','login_details','supliertype'));
 		 }
		else
		 {
            return view('Purchase_Transaction.vendor_payment_list',compact('suppliers','result','login_details','supliertype'));
		 }
    }
	
	 public function vendor_payment_list_ajax(Request $request)
		{
			
		if ($request->ajax())
		 {
			$details = new LoginDetailsModels;
			$login_details=$details->login_details();
			$warehouse=explode(",",$login_details['warehouse_id']);
			$route=explode(",",$login_details['route_id']);
			
			$current_date=date("Y-m-d");	
		// 	$where="";		
		// if(count($request->all()) < 1)
		//   {
		// 	$where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$current_date."' and '".$current_date."'"; 
		//   }	  
		// if($request->fromdate!='')
		//   {
		// 	$where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$request->fromdate."' and '".$request->todate."'"; 
		//   }
			 
		// if($request->order_type!='')
		//   {
		// 	$where .= "AND riheader.order_type = '".$request->order_type."'";
			 
		//   }
		   
	 	$login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
			'tbl_company.menu_id','tbl_user.company_id')
		    ->get()->first();

			$finace = explode(',', $login_user->menu_id);
            
			// if(in_array("22", $finace))
			//  { 
		        $query = DB::table('vendor_payment_header as riheader')
						->select('riheader.id', 'riheader.vendor_payment_code', 'riheader.collection_type', 'riheader.total_pay_outstanding',
								'riheader.order_type', 'riheader.created_at', 'riheader.vendor_date')
						->where('riheader.is_finace','0');

					if(count($request->all()) < 1) {
						$query->whereDate('riheader.created_at', $current_date);
					}

					if($request->fromdate != '' && $request->todate != '') {
						$query->whereDate('riheader.created_at', '>=', $request->fromdate)
								->whereDate('riheader.created_at', '<=', $request->todate);
					}

					if($request->order_type != '') {
						$query->where('riheader.order_type', $request->order_type);
					}

					$get_data = $query->get();
			//  }
			// else
			//  {
				 
		        // $get_data = DB::select("SELECT riheader.id,riheader.vendor_payment_code,riheader.collection_type,riheader.total_pay_outstanding,
			    //     riheader.order_type,riheader.created_at,riheader.vendor_date
				// 	FROM vendor_payment_header as riheader	 
				// 	WHERE riheader.is_finace = '0'  ".$where."  ORDER BY id DESC");
			// 	$query = DB::table('vendor_payment_header as riheader')
			// 			->select('riheader.id', 'riheader.vendor_payment_code', 'riheader.collection_type', 'riheader.total_pay_outstanding',
			// 					'riheader.order_type', 'riheader.created_at', 'riheader.vendor_date')
			// 			->where('riheader.is_finace','0');

			// 		if(count($request->all()) < 1) {
			// 			$query->whereDate('riheader.created_at', $current_date);
			// 		}

			// 		if($request->fromdate != '' && $request->todate != '') {
			// 			$query->whereDate('riheader.created_at', '>=', $request->fromdate)
			// 					->whereDate('riheader.created_at', '<=', $request->todate);
			// 		}

			// 		if($request->order_type != '') {
			// 			$query->where('riheader.order_type', $request->order_type);
			// 		}

			// 		$get_data = $query->get();
			//  }
            
		   $warehouse_stock=array();
			 	foreach($get_data as $key=>$get_filter)
				 {
					$order_type='';
					 
					if($get_filter->order_type==1)
					{
						$order_type='Manufacturer'; 
					}
					else if($get_filter->order_type==2)
					{
						$order_type='Service Provider';
					}
					else if($get_filter->order_type==3)
					{
						$order_type='Local Supplier';
					}
					else if($get_filter->order_type==4)
					{
						$order_type='Import Supplier';
					}

					 $collection_type='';
					 
	  				 if($get_filter->collection_type==1)
	  				 {
	  					 $collection_type='Cash'; 
	  				 }
	  				 else if($get_filter->collection_type==2)
	  				 {
	  					 $collection_type='Cheque';
	  				 }
	  				 else if($get_filter->collection_type==3)
	  				 {
	  					 $collection_type='Transfer';
	  				 }
	  				 else if($get_filter->collection_type==4)
	  				 {
	  					 $collection_type='Credit Note';
	  				 }

					$warehouse_stock[$key]['vendor_payment_code']=$get_filter->vendor_payment_code;
					$warehouse_stock[$key]['vendor_date']=date("d-m-Y", strtotime ($get_filter->vendor_date)); 
					$warehouse_stock[$key]['created_at']=date("d M Y g:i A", strtotime ($get_filter->created_at)); 
					$warehouse_stock[$key]['order_type']=$order_type;
					$warehouse_stock[$key]['collection_type'] =$collection_type;
					$warehouse_stock[$key]['total_pay_outstanding'] =number_format($get_filter->total_pay_outstanding,2); 
					$warehouse_stock[$key]['id'] = $get_filter->id ; 
				 }
				  
			  return Datatables::of($warehouse_stock)
			  ->addColumn('action', function ($warehouse_stock)
			    {
				  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="vendor_payment_view/' .$warehouse_stock['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" href="vendor_payment_export/' .$warehouse_stock['id']. '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a><a class="dropdown-item" href="vendor_payment_export_pdf/'.$warehouse_stock['id']. '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a></ul>  </div>';
				     
				  return $edit_button;
			   })
			  ->rawColumns(['action'])
			  ->make(true);
            }
	     }

    public function add()
	  {
		
		$details = new LoginDetailsModels;
	    $login_details=$details->login_details();
	    $warehouse=explode(",",$login_details['warehouse_id']);
	    $route=explode(",",$login_details['route_id']);

        $result = DB::table('vendor_payment_header')
		  ->select('vendor_payment_header.vendor_payment_code','vendor_payment_header.id')->get()->sortByDesc('id')->first();
	 
		if($result=='')
	     {
			$getcode = ManageCodeModel::where('id', 1)->first();
			$last_code = $getcode->purchase_collection_code;
		 }
	    else
		 {
			 $getcode = $result->vendor_payment_code; 
			 $last_code = ++$getcode;
		 }

		 $role=login_role_info();
		 if($role->is_route_access==1)
		 {
			 $distributor_id=DB::table('tbl_customer')
			 ->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id')
			 ->where('status','=','active')->where('customer_type','=',2)->whereIn('id',explode(",",$role->distributor_id))
			 ->orderBy('id','desc')
			 ->get();
			  
		 }
		 else{
			 $distributor_id=DB::table('tbl_customer')
			 ->select('tbl_customer.customer_code','tbl_customer.customer_name','tbl_customer.id')
			 ->where('status','=','active')->where('customer_type','=',2)
			 ->orderBy('id','desc')
			 ->get();
		 }

	 
		 $suppliers =SupplierModel ::all()->sortByDesc('id')->where('supplier_type_id', '!=', 1)->where('status', '=', 'active');
		 
         $supliertype =SupplierTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
         
		 $supplier_manufacturer =DB::table('tbl_supplier')
			->select('tbl_supplier.id','tbl_supplier.supplier_code','tbl_supplier.supplier_name')
			->where('supplier_type_id', 1)
			->where('status', '=', 'active')
			->get()->first();
         
			if($supplier_manufacturer)
			 {
				$code=$supplier_manufacturer->supplier_code;
				$name=$supplier_manufacturer->supplier_name;
			 }
			else
			 {
				$code='';
				$name='';
			 }
			 
        $outstanding = DB::table('tbl_purchase_outstanding')
			->select(DB::raw('sum(tbl_purchase_outstanding.amount_outstanding)'))
			->select('tbl_purchase_outstanding.invoice_id')
			->select('tbl_purchase_outstanding.due_date')
			->select('tbl_purchase_outstanding.due_date')
			->select('tbl_purchase_outstanding.invoice_amount')
			->select('tbl_purchase_outstanding.created_at')
			->get();

		$gl_bank = DB::table('tbl_gl_master')
			->select('tbl_gl_master.id','tbl_gl_master.gl_code','tbl_gl_master.gl_name') 
			->Where('tbl_gl_master.account_sub_group', 5) 
			->where('status', '=', 'active')
			->get()->all();
		 
		$gl_banks1 =DB::table('tbl_gl_master')
			->select('tbl_gl_master.id','tbl_gl_master.gl_code','tbl_gl_master.gl_name') 
			->Where('tbl_gl_master.account_sub_group', 5) 
			->where('status', '=', 'active')
			->get()->all();
	     
		$gl_bankss =DB::table('tbl_gl_master')
			->select('tbl_gl_master.id','tbl_gl_master.gl_code','tbl_gl_master.gl_name') 
			->Where('tbl_gl_master.account_sub_group', 5) 
			->where('status', '=', 'active')
			->get()->all();
	 
	    $login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
			'tbl_company.menu_id','tbl_user.company_id')
			->get()->first();

		$finace = explode(',', $login_user->menu_id);

		if(in_array("22", $finace))
		 { 
		    return view('Finace_Transaction.Account_Payable.finance_vendor_payment',compact('gl_bankss','gl_banks1','gl_bank','suppliers','last_code','login_details','supplier_manufacturer','code','name','supliertype','distributor_id'));
		 }
		else
		 {
            return view('Purchase_Transaction.vendor_payment',compact('gl_bankss','gl_banks1','gl_bank','suppliers','last_code','login_details','supplier_manufacturer','code','name','supliertype','distributor_id'));
         }
    }

    public function save(Request $request)
      { 	
		   
			ini_set('memory_limit', '-1');
			$invoice_number          =explode(",",$request->invoice_number);
			$out_id                  =explode(",",$request->out_id);
			$outstanding             =explode(",",$request->outstanding);
			$paid_ammount            =explode(",",$request->paid_ammount);
			$paid_now                =explode(",",$request->paid_now);
			$advance_payment_store   =explode(",",$request->advance_payment_store);
			$supplier_id             =explode(",",$request->supplier_id);
			$due_date                =explode(",",$request->due_date);
			$invoice_id              =explode(",",$request->invoice_id);
			$project_master          =explode(",",$request->project_master);
			$total_outstanding       =explode(",",$request->total_outstanding);
			
			$cost_center_id=DB::table('tbl_invoice_verification_header')->where('invoice_code', $invoice_number )->first();

			$user_id=Session::get('user_id');			
			$login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
				'tbl_company.menu_id','tbl_user.company_id')
				->where('tbl_user.id', '=', $user_id)
				->first();
		   
			if($request->order_type==2)
			 {
				$supplier   = $request->supplier;
			 }
			else
			 {
				$supplierss = explode(',', $supplier_id[0]);
				$supplier   = $supplierss[0];
			 }  
		 
			 
			$total_credit1= array();
			$count=0;
			$count1=0;
			$flag='';
		
			$current = Carbon::now();
			$flag='';		 
			$user_id=Session::get('user_id');	
		
		  DB::beginTransaction();
		  try{
				
				$data3=array
				(
					'supplier_id'            =>  $supplier,
					'distributor_id'         =>  $request->distributor_id1,
					'order_type'             =>  $request->order_type,
					'vendor_payment_code'    =>  $request->collection_number,
					'collection_type'        =>  $request->collection_type,
					'cheque_no'              =>  $request->cheque_number,
					'cheque_date'            =>  $request->cheque_date,
					'bank_name'              =>  $request->bank_name,
					'account_no'             =>  $request->account_number,
					'branch_name'            =>  $request->branch_name,
					'remark'				 =>  $request->remark,
					'created_at'             =>  $current,
					'created_user'           =>  $user_id,
					'vendor_date'			 =>  $request->vendor_date,
					'company_id'             =>  $login_user->company_id, 
					'cost_center_id'             => $cost_center_id->cost_center_id ? $cost_center_id->cost_center_id:null, 

				
				);
				 
			    $header_id =DB::table('vendor_payment_header')->insertGetId($data3);
				$total_pay_outs_amount = 0;
  
		foreach ($outstanding as $key => $n)
		 {
			 
			if ($paid_now[$key] != 0)
			 {
				 
				if ($advance_payment_store[$key] > 0)
				 {
					$advance_amounts = $advance_payment_store[$key];
					$paid_now[$key]=$advance_amounts;
				 }    
				else
				 {
					$advance_amounts = 0;   
				 }
		 
				$data = PurchaseOutstandingModel::find($out_id[$key]);
		     
				if($data)
				 {
					$data->increment('amount_paid', $paid_now[$key]);
					$data->decrement('amount_outstanding', $paid_now[$key]);
					$data->save();
		
					$s = $data->amount_outstanding;
		          
					$data2 = [
						'due_date' => $due_date[$key],
						'header_id' => $header_id,
						'invoice_number' => $invoice_number[$key],
						'invoice_id' => $invoice_id[$key],
						'project_master' => $project_master[$key],
						'outstanding_amt' => $data->amount_outstanding,
						'total_outstanding' => $total_outstanding[$key],
                        'paid_amount' => $paid_now[$key],
						'advance_amount' => $advance_amounts,
						'created_at' => $current,
					];
					  
					DB::table('vendor_payment_details')->insert($data2);
		
					$total_pay_outs_amount += $paid_now[$key];
					 
					DB::table('vendor_payment_header')
						->where('id', $header_id)
						->update(['total_pay_outstanding' => $total_pay_outs_amount]);
		             
					if ($s < 1)
					 {
					 
						PurchaseOutstandingModel::find($out_id[$key])->delete();
					 }
				}  
			}
		}  
		
				
		if($request->advance_zero==null)
		{
			//dd($request->advance_zero);  
	 
		}
	   else
		{ 
			  
			if($request->order_type==2)
			 {
				$supplier=$request->supplier;
			 }
			else
			 {
				$supplierss = explode(',', $supplier_id[0]);
				$supplier= $supplierss[0];
			 } 
			 
			 $advancePayments = DB::table('tbl_finance_advance_payment')
			 ->select('id', 'supplier_id', 'adv_amount')
			 ->where('adv_amount', '>', 0)
			 ->where('is_advance_zero', '=', '0')
			->where('supplier_id', $supplier)
			 ->get();
		 
		 $amountremove = 0;
		 
		 foreach ($advancePayments as $payment) {
			 $amountLeft = $advance_amounts; // Assuming $advance_amounts is defined somewhere
		 
			 $supplier_payment = DB::table('tbl_finance_advance_payment')
				 ->select('adv_amount')
				 ->where('adv_amount', '>', 0)
				 ->where('is_advance_zero', '=', '0')
				 ->where('id', $payment->id)
				 ->first();
		 
			 if ($supplier_payment->adv_amount <= $amountLeft) {
				 // Calculate the difference between the remaining advance amount and the current supplier amount
				 $difference = $amountLeft - $supplier_payment->adv_amount;
		 
				 DB::table('tbl_finance_advance_payment')
				     //->where('adv_amount', '>', 0)
					->where('id', $payment->id)
					 ->update(['adv_amount' => 0, 'is_advance_zero' => '1']);
					 
				 // Update the remaining amount
				 $amountremove = $difference;  
				 $amountLeft = $difference;  
				 
				 
			 } else {
				$amount_check = abs($amountremove);
				if($amount_check > 0){
					$difference2 = ($supplier_payment->adv_amount - abs($amountremove)); // Calculate the difference to subtract

				}else{
					$difference2 = (($supplier_payment->adv_amount) - ($amountLeft)); // Calculate the difference to subtract

				}
			 
				if($difference2 > 0) {
					DB::table('tbl_finance_advance_payment')
					->where('adv_amount', '>', 0)
						->where('id', $payment->id)
						->update(['adv_amount' => $difference2]);
				}else{
					DB::table('tbl_finance_advance_payment')
					//->where('adv_amount', '>', 0)
					->where('id', $payment->id)
					->update(['adv_amount' => 0, 'is_advance_zero' => '1']);
				}
				$amountLeft = $difference2;  
			 } 
		 }
		
		 
	   }  
			  
			   $current_now=Carbon::now();
			   $financial_year = financial_year();
				 
			   $financial_dates = $current_now->between($financial_year->start_date, $financial_year->end_date);
			   
             if($financial_dates){
			  //finance data store in explode  Company_wise_menu() 
			  $finace = explode(',', $login_user->menu_id);  
			  
			  //finance junral entry data store 
				 if(in_array("22", $finace))
				  { 
					
					$gl_master = DB::table('tbl_gl_master')
						->leftJoin('tbl_supplier','tbl_gl_master.supplier_gl','=', 'tbl_supplier.id')
						->select('tbl_gl_master.id','tbl_gl_master.supplier_gl') 
						->where('supplier_gl','=', $supplier)
						->first();
					 
					//gl master customer id get in data insert 
					if($gl_master!='')
					 { 
						 $result = DB::table('tbl_journal_entry_header')
						   ->select('tbl_journal_entry_header.*')->get()->sortByDesc('id')->first(); 
		 
						 if($result=='')
							 {
							 $getcode = ManageCodeModel::where('id', 1)->first();
							 $last_codess = $getcode->journal_code;
							 }
						 else  
							 {
							 $getcode = $result->journal_code; 
							 $last_codess = ++$getcode;
							 }
							 
							 $j_e_date=date("Y-m-d");  
							 $date=date_create($j_e_date);
		
					  //get paid amount 
							 
						 $total_invoic_amount = 0;
						 foreach($outstanding as $key => $n)
						  {
							  if($paid_now[$key]!=0)
							   { 
					     	      $total_invoic_amount +=$paid_now[$key];
							   }
						  }	

							$total_debit = 0;
							$total_credit= 0;
							 
					 //finance tbl j entery insert   
					 if($total_invoic_amount>0)
					  {
							$data6=array(
								'journal_code'     		 	 =>  $last_codess,
								'journal_date'     			 =>  $j_e_date,
								'remark'					 =>	 $request->remark,
								'currency'          		 =>  $login_user->currency_id,
								'company_id'        		 =>  $login_user->company_id, 
								'total_dr'       			 =>  $total_invoic_amount, 
								'total_cr'          		 =>  $total_invoic_amount,
								'created_at'        		 =>  $current,
								'entered_by'        		 =>  $user_id,
								'approved_by'        		 =>  $user_id,
								'approved_date'				 =>  $j_e_date,
								'status'		   			 =>	 'approved',
								'transaction_code'           =>  $request->collection_number,
								'transaction_id'		     =>	 $header_id,
								'transaction_source'         =>	 'Vendor Collection',
								'created_user'               =>  $user_id,
                               );
						  
					        $header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
					   
					  if($request->collection_type==1)
						{
							$gl_bank_cash=$request->gl_bank;
						}
					  else if($request->collection_type==2)
						{
							$gl_bank_cash =$request->gl_banks;
						}
					  else
					    {
							$gl_bank_cash =$request->gl_bankss;
						}  
						 
					  //updated in credit tbl 
					  DB::table('vendor_payment_header')
						->where('id',$header_id)  
						->update(['jv_id'          => $header, 
						'bank_gl'                  => $gl_bank_cash, 
						 'is_finace'               =>  '1', 
						'journal_entry_code'       => $last_codess,
						'journal_entry_date'       => $j_e_date]);
						
						$list_name = 'Vendor Collection' ;

						$data7=array(
							'header_id'      =>  $header, 
							'gl_id'		     =>  $gl_master->id,
							'debit' 		 =>  $total_invoic_amount,
							'created_at'     =>  $current, 
							'is_approve'     =>  '1',
							'cost_center_id' =>  null,
							'post_reference' =>  $request->collection_number .'/'. $j_e_date .'/'. $list_name,
						); 
						  
						$total_credit= $total_invoic_amount;
					    DB::table('tbl_journal_entry_details')->insert($data7);
		 
						$data8=array(
							'header_id'      =>  $header, 
							'gl_id'		     =>  $gl_bank_cash,
							'credit'         =>  $total_invoic_amount ,  
							'created_at'     =>  $current, 
							'is_approve'     =>  '1',
							'cost_center_id' =>  null,
							'post_reference' =>  $request->collection_number .'/'. $j_e_date .'/'. $list_name,
						 ); 
						  
						$total_debit= $total_invoic_amount;

						DB::table('tbl_journal_entry_details')->insert($data8);
					 }
					 
					if($total_debit != $total_credit)
					 {
						DB::rollback();
						return ajax_response(false, [],'', 'Invoice not saved because Debit and Credit value is not same!', $this->unauthorized );

					 }
					else
					 {
						 
						DB::commit();
						return ajax_response(true, [],'', $request->company_invoice_number.' '.'Invoice Saved Successfully', $this->success);           

					 }
		   		  }
				}   
				}
				else
				{
					DB::rollback();
					return ajax_response(false, [],'', "The current date is NOT within the financial year", $this->unauthorized );
		
				}
			  }
			  catch (\Exception $exception)
			  {
				  
				 DB::rollback();
				 if ($exception->getCode() == 23000) {
					 return ajax_response(false, [], '', "Please Reload The Page And Try Again",'');  
				 }else{
					 return ajax_response(false, [],'', 'Oops!!!, something went wrong, please try again.', $this->unauthorized );
 
				 }
			  }
			 catch (\Throwable $exception)
			  {
				  
				 DB::rollback();
				 return ajax_response(false, [],'', 'Oops!!!, something went wrong, please try again.', $this->unauthorized );
			  } 
          }

	 public function get_supplier_data($supplier_type)
	  {
        
		  $supplier_name = SupplierModel::activeWithType($supplier_type)->get();
			 
		  if($supplier_name)
		   {
				?> 
				<option value=""></option>  
				<?php
			foreach($supplier_name as $supplier_name_data)
			 {
				?>
				<option value="<?php echo $supplier_name_data->id ?>"><?php echo $supplier_name_data->supplier_code.'-'.$supplier_name_data->supplier_name ?></option>
				<?php 
			 }
		  }
	  }
   
          
	public function supplier_outstanding_details($supplier_id,$flag,$vendor_date)
	  {
	

			$details = new LoginDetailsModels;
			$login_details=$details->login_details();
			$warehouse=explode(",",$login_details['warehouse_id']);
			$route=explode(",",$login_details['route_id']);

			$login_user = DB::table('tbl_user')
				->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
				->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
				->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
				'tbl_company.menu_id','tbl_user.company_id')
				->get()->first();
		   
				$suppliers = SupplierModel::activeWithType($flag)->get();
				$supliertype =SupplierTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
			 
				$supplier_manufacturer =DB::table('tbl_supplier')
					->select('tbl_supplier.id','tbl_supplier.supplier_code','tbl_supplier.supplier_name')
					->where('supplier_type_id', 1)
					->where('status', '=', 'active')
					->get()->first();
	
				if($supplier_manufacturer)
				 {
					$code=$supplier_manufacturer->supplier_code;
					$name=$supplier_manufacturer->supplier_name;
				 }
				else
				 {
					$code='';
					$name='';
				 }
	
				$total_outstanding =PurchaseOutstandingModel::where('supplier_id',$supplier_id)->where('order_type',$flag)->sum('amount_outstanding');
	           
				$advance_total = DB::table('tbl_finance_advance_payment')
					->leftJoin('tbl_supplier', 'tbl_finance_advance_payment.supplier_id', '=', 'tbl_supplier.id') 
					->select('tbl_finance_advance_payment.id', 'tbl_finance_advance_payment.supplier_id', 'tbl_supplier.supplier_name',
							'tbl_finance_advance_payment.fin_advance_paym_code', 'tbl_finance_advance_payment.adv_date', 'tbl_finance_advance_payment.is_advance_zero',
							DB::raw('SUM(tbl_finance_advance_payment.adv_amount) as adv_amount'))
					->where('tbl_finance_advance_payment.supplier_id', $supplier_id) 
					->where('tbl_finance_advance_payment.status', 'approved')
					->where('tbl_finance_advance_payment.is_advance_zero', '0') 
				    ->first();
	           
					  
				$total_outstanding_details =DB::table('tbl_purchase_outstanding')
					->leftJoin('tbl_supplier','tbl_purchase_outstanding.supplier_id','=','tbl_supplier.id')
					->leftJoin('tbl_invoice_verification_header','tbl_purchase_outstanding.invoice_id','=','tbl_invoice_verification_header.id')
					->select('tbl_purchase_outstanding.*','tbl_supplier.supplier_name','tbl_invoice_verification_header.project_master')
					->where('tbl_purchase_outstanding.supplier_id',$supplier_id)
					->where('tbl_purchase_outstanding.order_type',$flag)
					->get(); 
			    
				$result = DB::table('vendor_payment_header')
				   ->select('vendor_payment_header.*')->get()->sortByDesc('id')->first();
				if($result=='')
				 {
					$getcode = ManageCodeModel::where('id', 1)->first();
					$last_code = $getcode->purchase_collection_code;
				 }
				else
				 {
					$getcode = $result->vendor_payment_code; 
					$last_code = ++$getcode;
				 }
		  /*   } */


			$gl_bank = DB::table('tbl_gl_master')
			->select('tbl_gl_master.id','tbl_gl_master.gl_code','tbl_gl_master.gl_name') 
			->Where('tbl_gl_master.account_sub_group', 5) 
			->where('status', '=', 'active')
		    ->get()->all();
		

			$gl_banks1 =GLMasterModel::all()->sortByDesc('id')->Where('bank_gl', '>', 0)->where('status', '=', 'active');
			$gl_bankss =GLMasterModel::all()->sortByDesc('id')->Where('bank_gl', '>', 0)->where('status', '=', 'active');
			 
			$role=login_role_info();
			if($role->is_route_access==1)
			 {
				$distributor_id=CustomerModel::where('status','=','active')->where('id',explode(",",$role->distributor_id))->where('customer_type','=',2)->get();
			 }
			else
			 {
				$distributor_id=CustomerModel::where('status','=','active')->where('customer_type','=',2)->get();
             }

			$finace = explode(',', $login_user->menu_id);

			if(in_array("22", $finace))
			 { 
				return view('Finace_Transaction.Account_Payable.finance_vendor_payment',compact('advance_total','gl_bankss','gl_banks1','gl_bank','total_outstanding','total_outstanding_details','suppliers','last_code','login_details','supplier_manufacturer','supliertype','code','name','distributor_id'));
			 }
			else
			 {
                return view('Purchase_Transaction.vendor_payment',compact('advance_total','gl_bankss','gl_banks1','gl_bank','total_outstanding','total_outstanding_details','suppliers','last_code','login_details','supplier_manufacturer','supliertype','code','name','distributor_id'));
             } 
        }  

         public function view($id)
			{
		         $get_data =DB::table('vendor_payment_header')
					->leftJoin('tbl_supplier','vendor_payment_header.supplier_id','=','tbl_supplier.id')
					->leftJoin('tbl_customer','vendor_payment_header.distributor_id','=','tbl_customer.id')
					->leftJoin('tbl_purchase_outstanding','vendor_payment_header.supplier_id','=','tbl_purchase_outstanding.supplier_id')
					->leftJoin('tbl_user as us', 'vendor_payment_header.created_user', '=', 'us.id')
					->leftJoin('tbl_gl_master','vendor_payment_header.bank_gl','=','tbl_gl_master.id')
					->select('vendor_payment_header.*','tbl_supplier.supplier_name','tbl_supplier.supplier_code','tbl_customer.customer_name','tbl_purchase_outstanding.invoice_number','us.first_name','tbl_gl_master.gl_name','tbl_gl_master.gl_code')
					->where('vendor_payment_header.id','=',$id)->get()->first(); 
				 
					if (!is_object($get_data))
					 {
						return redirect(route('finance_vendor_payment_list'))->with('successMessage', "No Record Found");
					 } 

					if (!is_object($get_data))
					 {
						return redirect(route('vendor_payment_list'))->with('successMessage', "No Record Found");
					 } 
 
					if($get_data->order_type==1)
					 {
						$order_type='Manufacturer'; 
					 }
					else if($get_data->order_type==2)
					 {
						$order_type='Service Provider';
					 }
					else if($get_data->order_type==3)
					 {
						$order_type='Local Supplier';
					 }
					else if($get_data->order_type==4)
					 {
						$order_type='Import Supplier';
					 }

				    $get_data_details = DB::table('vendor_payment_details')
					      ->select('vendor_payment_details.*')
					      ->where('vendor_payment_details.header_id','=',$id)->get()->all(); 

                 return view('Purchase_Transaction.vendor_payment_view',compact('get_data','get_data_details','order_type'));
            }
	
	public function vendor_payment_export($id)
	 {
		return Excel::download(new PurchaseVendorPaymentExport($id),'vendor_payment.xlsx');
		 
	 } 
	 
	  public function vendor_payment_export_pdf($id)
	   {
		   
	     $get_data =DB::table('vendor_payment_header')
		    ->leftJoin('tbl_supplier as supplier', 'vendor_payment_header.supplier_id', '=', 'supplier.id') 
		    ->leftJoin('tbl_customer','vendor_payment_header.distributor_id','=','tbl_customer.id')
		    ->leftJoin('tbl_company', 'vendor_payment_header.company_id', '=', 'tbl_company.id')
		    ->leftJoin('tbl_country', 'supplier.country_id', '=', 'tbl_country.id')
		    ->leftJoin('tbl_city', 'supplier.city_id', '=', 'tbl_city.id')
			->leftJoin('tbl_user', 'vendor_payment_header.created_user', '=', 'tbl_user.id')
		    ->select('vendor_payment_header.*','supplier.supplier_name','supplier.address','supplier.email_id','supplier.contact_number','supplier.supplier_code','vendor_payment_header.collection_type','vendor_payment_header.vendor_payment_code','supplier.tin_no','tbl_customer.address','tbl_customer.email','tbl_customer.contact_no','tbl_company.company_name','tbl_company.company_logo','tbl_company.address as com_address','tbl_company.email_id as com_email','tbl_company.contact_no as com_contact','tbl_company.company_tin_no','tbl_city.city_name','tbl_user.first_name')->where('vendor_payment_header.id', '=',$id)->get()->first(); 
			 
		 $get_data_details =DB::table('vendor_payment_details')
			->select('vendor_payment_details.invoice_number','vendor_payment_details.total_outstanding','vendor_payment_details.outstanding_amt','vendor_payment_details.paid_amount')
			->where('vendor_payment_details.header_id', '=', $id)->get()->all();
		 
		 $pdf=PDF::loadView('export.pdf.purchase_vendor_payment_export_pdf',compact('get_data','get_data_details'));
		 
		 return $pdf->download('vendor_payment.pdf');
		 
	 }

	 public function get_bank_acount_no($bank_acount)
	  {
 
		$gl_masters = DB::table('tbl_gl_master') 
			->leftJoin('tbl_bank', 'tbl_gl_master.gl_code', '=', 'tbl_bank.gl_code')
			->select('tbl_gl_master.gl_code','tbl_gl_master.id','tbl_bank.id as bank_id')
			->where('tbl_gl_master.id', '=', $bank_acount)
			->get()->first();
	 	 
		$banks_id = explode(",",$gl_masters->bank_id);
		 
		$get_bank =BankModel::where('id',$banks_id)->where('status', '=', 'active')->get()->first();
			echo  $get_bank->bank_account_number;
			exit; 
		 	 
	  }

	 public function get_bank_acount_nos($bank_acount)
	    {
		 
		$gl_masters = DB::table('tbl_gl_master') 
			->leftJoin('tbl_bank', 'tbl_gl_master.gl_code', '=', 'tbl_bank.gl_code')
			->select('tbl_gl_master.gl_code','tbl_gl_master.id','tbl_bank.id as bank_id')
			->where('tbl_gl_master.id', '=', $bank_acount)
			->get()->first();
	 	 
		$banks_id = explode(",",$gl_masters->bank_id);
		 
	    $get_bank =BankModel::where('id',$banks_id)->where('status', '=', 'active')->get()->first();
	   
		   echo  $get_bank->bank_name;
		   exit; 	
		 
	 }
	  
}
