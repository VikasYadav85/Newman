<?php

namespace App\Http\Controllers; 
use Illuminate\Http\Request;
use App\Models\SupplierModel;
use App\Models\CustomerModel;
use App\Models\ManageCodeModel;
use App\Models\PurchaseOutstandingModel;
use App\Models\SupplierTypeModel;
use App\Models\LoginDetailsModels;
use App\Exports\PurchaseInvoiceVerificationExport;
use App\Exports\PurchaseInvoiceVerificationExportPdf;
use Yajra\Datatables\Datatables;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Session;
use Illuminate\Http\Response;
  


class PurchaseInvoiceVerificationController extends Controller
{
    
    public function list(Request $request){
		 
	 $delivery_date=date("Y-m-d");	
	  $where="";		
	  if(count($request->all()) < 1)
		{
		  $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$delivery_date."' and '".$delivery_date."'"; 
		}
		if($request->fromdate!='')
		  {
			$where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$request->fromdate."' and '".$request->todate."'"; 
		  }
  
	  if($request->order_type!='')
		{
		  $where .= "AND riheader.order_type = '".$request->order_type."'";  
		}
		  
	   $distibutor=SupplierModel::all()->sortByDesc('id')
	    ->where('status', '=', 'active');

		$supliertype =SupplierTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
	   
	   	$get_data = DB::select("SELECT riheader.*, 
			supplier.supplier_code,supplier.supplier_name,currency.currency_notation,
			header.purchase_order_number,custmer.customer_code,custmer.customer_name,
			warehouse.warehouse_code,warehouse.warehouse_name 
			
			FROM tbl_invoice_verification_header as riheader		
			LEFT JOIN tbl_supplier as supplier on riheader.supplier_id=supplier.id
			LEFT JOIN tbl_currency_type as currency on riheader.currency_id=currency.id 
			LEFT JOIN tbl_purchase_order_header as header on riheader.purchase_order_id=header.id 
			LEFT JOIN tbl_customer as custmer on header.distributor_id=custmer.id 
			LEFT JOIN tbl_warehouse as warehouse on header.warehouse_id=warehouse.id 
			WHERE riheader.id IS NOT NULL ".$where." ");
	    
        return view('Purchase_Transaction.invoice_verification_list',compact('get_data','distibutor','supliertype'));
		 
    }
	
	 public function invoice_verification_list_ajax(Request $request)
		{


	if ($request->ajax()) {
 
	  $role = login_role_info();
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
		   
		 if($role->is_route_access==1)
		 {
			 
			 $where .= "AND riheader.distributor_id in(".$role->distributor_id.")";
		 }
		 $get_data = DB::select("SELECT riheader.*, 
	  		supplier.supplier_code,supplier.supplier_name,currency.currency_notation,
	  		header.purchase_order_number,custmer.customer_code,custmer.customer_name,
	  		warehouse.warehouse_code,warehouse.warehouse_name 
			FROM tbl_invoice_verification_header as riheader		
	  		LEFT JOIN tbl_supplier as supplier on riheader.supplier_id=supplier.id
	  		LEFT JOIN tbl_currency_type as currency on riheader.currency_id=currency.id 
	  		LEFT JOIN tbl_purchase_order_header as header on riheader.purchase_order_id=header.id 
	  		LEFT JOIN tbl_customer as custmer on header.distributor_id=custmer.id 
	  		LEFT JOIN tbl_warehouse as warehouse on header.warehouse_id=warehouse.id 
	  		WHERE riheader.id IS NOT NULL ".$where." ORDER BY id DESC ");
         
		 $invoice=array();
			  foreach($get_data as $key=>$get_filter){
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

			  $invoice[$key]['invoice_code']=$get_filter->invoice_code;
			  $invoice[$key]['date']=date('d M Y H:i A',strtotime($get_filter->created_at));
			  $invoice[$key]['order_type']=$order_type;
			  $invoice[$key]['supplier']=$get_filter->supplier_name;
			 
			  $invoice[$key]['warehouse_name']    =$get_filter->warehouse_name;
			  $invoice[$key]['total_invoice_value'] =   $get_filter->currency_notation .' '.  number_format($get_filter->total_invoice_value,2) ;
			  $invoice[$key]['purchase_order_number'] =   $get_filter->purchase_order_number;
			  $invoice[$key]['id'] = $get_filter->id ; 
			 }
			  
		   return Datatables::of($invoice)
		   ->addColumn('action', function ($invoice) {
			   $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="invoice_verification_view/' .$invoice['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" href="invoice_verification_export/' .$invoice['id']. '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a><a class="dropdown-item" href="invoice_verification_export_pdf/'.$invoice['id']. '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a></ul>  </div>';
				 

			   return $edit_button;
		   })
		   ->rawColumns(['action'])
		   ->make(true);
			}
	    
    }
	
	public function view($id){
		  
	 $get_data= DB::table('tbl_invoice_verification_header')
	 ->leftjoin('tbl_supplier','tbl_invoice_verification_header.supplier_id','=','tbl_supplier.id')
	 ->leftjoin('tbl_purchase_order_header as header','tbl_invoice_verification_header.purchase_order_id','=','header.id')
	 ->leftjoin('tbl_customer','header.distributor_id','=','tbl_customer.id')
	 ->leftjoin('tbl_warehouse','header.warehouse_id','=','tbl_warehouse.id')
	 ->leftJoin('tbl_user as us', 'tbl_invoice_verification_header.created_user', '=', 'us.id')
	 ->leftjoin('tbl_good_receipt_note_header','tbl_invoice_verification_header.grn_id','=','tbl_good_receipt_note_header.id')
	 ->leftJoin('tbl_currency_type', 'tbl_good_receipt_note_header.currency_id', '=', 'tbl_currency_type.id')
	 ->select('tbl_invoice_verification_header.*','tbl_supplier.supplier_code','tbl_supplier.supplier_name','tbl_customer.customer_code','tbl_customer.customer_name','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','header.purchase_order_number','tbl_good_receipt_note_header.grn_code','tbl_invoice_verification_header.invoice_code','tbl_currency_type.currency_notation','us.first_name')  
	 ->where('tbl_invoice_verification_header.id', '=',$id)
	 ->get()->first();
	 $order_type='';  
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

	 if (!is_object($get_data)) {
		return redirect(route('invoice_verification_list'))->with('successMessage', "No Record Found");
		  } 
	  $grn_datas=explode(",",$get_data->grn_id);
        
        $grn=DB::table('tbl_good_receipt_note_header as header')
        ->select('header.grn_code')
        ->whereIn('header.id',$grn_datas)  
        ->get();

		$i = 0;
        $code = array();
        foreach($grn as $key[$i] => $g_code){
            
            $code[$i] = $g_code->grn_code;
            $i++;
        }

        $grn_code = implode(",",$code);
         
		$get_data_details= DB::table('tbl_invoice_verification_details')
		->leftJoin('tbl_material_master', 'tbl_invoice_verification_details.material_id', '=', 'tbl_material_master.id')
		->leftJoin('tbl_unit_of_measurement', 'tbl_invoice_verification_details.uom', '=', 'tbl_unit_of_measurement.id')
		->select('tbl_invoice_verification_details.*','tbl_material_master.material_code','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_invoice_verification_details.quantity','tbl_invoice_verification_details.unit_price','tbl_invoice_verification_details.discount','tbl_invoice_verification_details.vat','tbl_invoice_verification_details.net_amount','tbl_invoice_verification_details.total')
		->where('tbl_invoice_verification_details.header_id', '=', $id)->get()->all();
		 
		return view('Purchase_Transaction.invoice_verification_view',compact('get_data','get_data_details','grn_datas','grn_code','order_type'));
	 
	}
  
    public function add(Request $request){
	
		$details = new LoginDetailsModels;
		$login_details=$details->login_details();
		$warehouse=explode(",",$login_details['warehouse_id']);
		$route=explode(",",$login_details['route_id']);
			
        $detail = array();
        $material = array();
        $grn_id =array();
        $footerdetail = array();
        
        $user_id=Session::get('user_id');	
        $result = DB::table('tbl_invoice_verification_header as header')
        ->select('header.invoice_code','header.id')->get()->sortByDesc('id')->first();
        
        if($result=='')
        {
        $getcode = ManageCodeModel::where('id', 1)->first();
        $last_code = $getcode->invoice_verification_code;
        }
        
        else
        {
        $getcode = $result->invoice_code; 
        $last_code = ++$getcode;
            
        }
      
        $multipl_grn=0;

        if($request->grn_id){
            $multipl_grn=implode(",",$request->grn_id);

  
        $detail = DB::table('tbl_good_receipt_note_header as header')
                        ->leftJoin('tbl_good_receipt_note_details as details','header.id','=','details.header_id')
                        ->leftJoin('tbl_material_master','details.material_id','=','tbl_material_master.id')
                        ->leftJoin('tbl_unit_of_measurement as uom','details.uom','=','uom.id')
                        ->select(DB::raw('SUM(details.quantity) as quantity'),'tbl_material_master.*','uom.unit_notation',
                                'details.header_id','details.material_id','details.uom','details.unite_price',
                                DB::raw('SUM(details.order_qty) as order_qty'),
                                DB::raw('SUM(details.pending_qty) as pending_qty'),
                                
                                DB::raw('SUM(details.gross_total) as gross_total'),
                                DB::raw('SUM(details.vat) as vat'),
                                DB::raw('SUM(details.base_qty) as base_qty'),
                                DB::raw('SUM(details.net_amount) as net_amount'),
                                DB::raw('SUM(details.discount) as discount'),
                                DB::raw('SUM(details.total) as total'))
                        ->groupBy('details.material_id')
                        ->whereIn('header.id', $request->grn_id)
                        ->get();
        
                        $footerdetail = DB::table('tbl_good_receipt_note_header as header')
                       
                        ->select(DB::raw('SUM(header.total_gross) as total_gross'),
                                 DB::raw('SUM(header.total_vat) as total_vat'),
                                DB::raw('SUM(header.net_total_amount) as net_total_amount'),
                                
                                DB::raw('SUM(header.total_grn_value) as total_grn_value'),
                                )
                        ->groupBy('header.purchase_order_id')
                        ->whereIn('header.id', $request->grn_id)
                        ->get();
        
                $material = DB::table('tbl_good_receipt_note_header as header')
                        ->leftJoin('tbl_good_receipt_note_details','header.id','=','tbl_good_receipt_note_details.header_id')
                        ->leftJoin('tbl_material_master','tbl_good_receipt_note_details.material_id','=','tbl_material_master.id')
                        ->select('tbl_material_master.*')
                        ->where('header.id','=',$request->grn_id)
                        ->get();
         
        }
		
       
        $login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
			->where('tbl_user.id', '=', $user_id)
			->get()->first();
		
			$supplier_manufacturer =DB::table('tbl_supplier')
			->select('tbl_supplier.id','tbl_supplier.supplier_code','tbl_supplier.supplier_name')
			->where('supplier_type_id', 1)
			->where('status', '=', 'active')
			->get()->first();

		$suppliers =SupplierModel ::all()->sortByDesc('id')->where('status', '=', 'active');
        
		$supliertype =SupplierTypeModel::get()->sortByDesc('id')->where('status', '=', 'active');

       // $distributor_id=CustomerModel::where('status', '=', 'active')->where('customer_type','=',2)->get();
		$role=login_role_info();
			if($role->is_route_access==1) 
			{
				$distributor_id=CustomerModel::where('customer_type', '=', 2)->where('status', '=', 'active')->whereIn('id',explode(",",$role->distributor_id))->get();
			}
			else{
				$distributor_id=CustomerModel::where('customer_type', '=', 2)->where('status', '=', 'active')->get();
			}
		    
 
        return view('Purchase_Transaction.invoice_verification',compact('suppliers','detail','material','last_code','multipl_grn','login_user','footerdetail','distributor_id','login_details','supplier_manufacturer','supliertype'));
    }


    public function get_purchase_order($supplier_id,$purchase_id,$flag){
	
		 $details = new LoginDetailsModels;
	     $login_details=$details->login_details();
	     $warehouse=explode(",",$login_details['warehouse_id']);
	     $route=explode(",",$login_details['route_id']);
        
/* 	if($flag==1){
		
		
				$data = DB::table('tbl_purchase_order_header as p_header') 
					->leftJoin('tbl_good_receipt_note_header as g_header','p_header.id','=','g_header.purchase_order_id')
					->leftJoin('tbl_customer','p_header.distributor_id','=','tbl_customer.id')
					->select('p_header.*','tbl_customer.customer_name','tbl_customer.customer_code') 
					->where('p_header.distributor_id',$supplier_id)
					->where('g_header.is_invoice',0)
					->where('g_header.order_type',1)
					->where('g_header.order_type',1)
					->groupBy('p_header.id')
					->get();
                    ?>
                    <option  value="">     </option>
                    <?php
                      foreach($data as $datas)
                        {
                            ?>
                            <option <?php if($datas->id==$purchase_id){ echo "selected";} ?> value="<?php echo $datas->id ?>"  ><?php echo $datas->purchase_order_number .'('. $datas->customer_code .' - '. $datas->customer_name ?>)</option>	
                            <?php		
                        }

				
      }
	  else{ */
		  
		$data = DB::table('tbl_supplier')
			->leftJoin('tbl_purchase_order_header as p_header','tbl_supplier.id','=','p_header.supplier_id')
			->leftJoin('tbl_good_receipt_note_header as g_header','p_header.id','=','g_header.purchase_order_id')
			->select('p_header.*','tbl_supplier.supplier_code','tbl_supplier.supplier_name')
			->where('g_header.is_invoice',0)
		    ->where('tbl_supplier.id',$supplier_id)
			->where('g_header.order_type',$flag)
		    ->groupBy('p_header.id')
			->get();
		 
			?>
			<option value=""></option>
			<?php
			  foreach($data as $datas)
				{
					?>
					<option <?php if($datas->id==$purchase_id){ echo "selected";} ?> value="<?php echo $datas->id ?>"  ><?php echo $datas->purchase_order_number .'('. $datas->supplier_code .' - '. $datas->supplier_name ?>)</option>	
					<?php		
				}

					
		  
	  }
	/* } */
    public function get_purchase_grn($purchase_order_id,$grn_id){

        $grn = explode(",",$grn_id);

        $data = DB::table('tbl_purchase_order_header')
                    ->leftJoin('tbl_good_receipt_note_header','tbl_purchase_order_header.id','=','tbl_good_receipt_note_header.purchase_order_id')
                    ->select('tbl_good_receipt_note_header.id','tbl_good_receipt_note_header.grn_code')
                    ->where('is_invoice','=', '0')
                    ->where('tbl_good_receipt_note_header.purchase_order_id','=',$purchase_order_id)
                    ->get();

                    
                        foreach($data as $datas)
                        {
                            ?>
                            <option <?php if($datas->id==in_array($datas->id,$grn)){ echo "selected";} ?> value="<?php echo $datas->id ?>"  ><?php echo $datas->grn_code ?></option>	
                            
                            <?php		
                        }
                       
    }

  public function save(Request $request)
	{
		ini_set('memory_limit', '-1');
		$current = Carbon::now();
		$user_id=Session::get('user_id');
        $grn_id =array(); 
        $get_cust =DB::table('tbl_purchase_order_header')
			->leftJoin('tbl_purchase_order_header as purchase', 'tbl_purchase_order_header.id', '=', 'purchase.id')		
			->leftJoin('tbl_supplier', 'tbl_purchase_order_header.supplier_id', '=', 'tbl_supplier.id')		
			->select('purchase.supplier_id','purchase.warehouse_id','purchase.delivery_date','purchase.currency_id','purchase.purchase_order_number','purchase.supplier_id','tbl_supplier.tin_no as tin_number','purchase.remark','purchase.distributor_id','purchase.project_master','purchase.cost_center_id') 
			->where('tbl_purchase_order_header.id', '=', $request->purchase_order_id)
			->first();
		  
       	$user_id=Session::get('user_id');

        $login_user = DB::table('tbl_user')
			->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
			->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
			->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
			'tbl_company.menu_id','tbl_user.company_id','tbl_user.company_id')
			->where('tbl_user.id', '=', $user_id)
			->first();


		DB::beginTransaction();
		try{


		$affected  =  DB::table('tbl_purchase_order_header')
			->where('id',$request->purchase_order_id)
			->update(['status' => '7']);

		 
		// if($request->order_type==2){

		// 	$supplier_id=$request->supplier_id;
			
		// }else{

			$supplier_id=$get_cust->supplier_id;

		// }

        $data3=array
        (
            'supplier_id'               => $supplier_id,
            'order_type'                => $request->order_type,
            'grn_id'                    => $request->multipl_grn,
            'invoice_code'              => $request->invoice_code,
            'purchase_order_id'         => $request->purchase_order_id,
            'project_master'            => $get_cust->project_master,
            'distributor_id'            => $get_cust->distributor_id,
            'warehouse_id'              => $get_cust->warehouse_id,
            'delivery_date'             => $get_cust->delivery_date,
            'remark'                    => $get_cust->remark,
            'currency_id'               => $login_user->currency_id,
            'total_gross'               => $request->gross_amount_total,
            'total_vat'                 => $request->vat_amount_total,
            'net_total_amount'          => $request->net_total_amount,
            'total_discount'            =>  0,
            'total_invoice_value'       => $request->total_invoice_value,
			'created_user'              => $user_id,
			'company_id'                => $login_user->company_id,
			'cost_center_id'            =>$get_cust->cost_center_id ? $get_cust->cost_center_id:null,
         
        );
    
        $header_id = DB::table('tbl_invoice_verification_header')->insertGetID($data3);
        
        $pending=0;
        $is_pending=0;

		foreach($request['material_name1'] as $key => $n)
		{
			
			$data2=array(

				'material_id'   => $request->material_name1[$key ],
				'header_id'     => $header_id,
				'uom'           => $request->uom[$key ],
				'quantity'      => $request->hquantity1[$key ],
				'unit_price'    => $request->price1[$key ],
				'gross_total'   => $request->gross1[$key ],
				'vat'           => $request->vat[$key ],
				'net_amount'    => $request->net_amount[$key ],
				'discount'      => 0,
				'total'         => $request->total1[$key ],
				'order_qty'     => $request->hquantity1[$key ],
				'pending_qty'   => $pending,
				'base_qty'      => $request->hquantity1[$key ],

			);
				
			DB::table('tbl_invoice_verification_details')->insert($data2);
		}

		$grn_id = explode(',',$request->multipl_grn);


		//getting credit days of supplier
		// if($request->order_type==1)
		// {
		// 	$supplier_creditdays = DB::table('tbl_customer')
		// 	->select('tbl_customer.credit_days')->where('tbl_customer.id', '=',  $get_cust->distributor_id)->get()->first();
			
		// }
		// else{

			$supplier_creditdays = DB::table('tbl_supplier')
			->select('tbl_supplier.credit_days')->where('tbl_supplier.id', '=', $supplier_id)->get()->first();
		// }
                    
		//adding credit days with current date
		$current_date=date("Y-m-d");  

		$date=date_create($current_date);

		date_add($date,date_interval_create_from_date_string(" ".$supplier_creditdays->credit_days." days")); 
		$due_date= date_format($date,"Y-m-d");
                    
		foreach($grn_id as $grn){
			$affected  =  DB::table('tbl_good_receipt_note_header')
			->where('id',$grn)
			->update(['is_invoice' => 1]);
		}

		$check_invoice =  DB::table('tbl_good_receipt_note_header')
		->where('purchase_order_id',$request->purchase_order_id)
		->where('is_invoice',0)
		->get()->first();

		if(empty($check_invoice))
		{
			DB::table('tbl_purchase_order_header')
			->where('id',$request->purchase_order_id)
			->update(['status' => '2']);
		}

		$data=new PurchaseOutstandingModel;
		$data->invoice_number=$request->invoice_code;
		$data->supplier_id= $supplier_id;
		$data->distributor_id= $get_cust->distributor_id;
		$data->order_type= $request->order_type;
		$data->amount_paid=0;
		$data->amount_outstanding=$request->total_invoice_value;
		$data->invoice_id=$header_id;
		$data->invoice_amount= $request->total_invoice_value;
		$data->due_date=$due_date;
		$data->grn_id = $request->multipl_grn;
		$data->save();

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
					->where('supplier_gl','=', $supplier_id)
					->first();
			// dd($gl_master->id);
			if($gl_master!=''){
				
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
				$total_amount_debit =0;
				$total_amount_debit = $request->gross_amount_total + $request->vat_amount_total + $request->net_total_amount ;
				//dd($total_amount_debit , $request->total_invoice_value);
				$total_debit 	= 0;
				$total_credit 	= 0;

				//finance tbl j entery insert   
				$data6=array(
					'journal_code'       	=>  $last_codess,
					'journal_date'       	=>  $j_e_date,
					'remark'				=>  $get_cust->remark,
					'currency'           	=>  $login_user->currency_id,
					'company_id'         	=>  $login_user->company_id, 
					'total_dr'       		=>  $total_amount_debit, 
					'total_cr'          	=>  $request->total_invoice_value,
					'created_at'         	=>  $current,
					'entered_by'         	=>  $user_id,
					'approved_by'         	=>  $user_id, 
					'approved_date'			=>  $j_e_date,
					'status'		        =>	'approved',
					'transaction_code' 	    =>  $request->invoice_code,
					'transaction_id'		=>	$header_id,
					'transaction_source' 	=>  'Purchase Invoice',
			        'created_user'          =>  $user_id,

				); 


				$header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   


				
				//updated in credit tbl 
				DB::table('tbl_invoice_verification_header')
				->where('id',$header_id)  
				->update(['jv_id'		  => $header,
				'journal_entry_code'       =>  $last_codess,
				'journal_entry_date'       =>   $j_e_date]); 
				if($request->total_invoice_value>0){
				$data7=array(
				'header_id'   	 =>  $header, 
				'gl_id'		 	 =>   $gl_master->id,
				'credit' 		 =>  $request->total_invoice_value ,
				'created_at'      =>  $current, 
				'is_approve'  => '1',
				'cost_center_id' => $get_cust->cost_center_id ? $get_cust->cost_center_id : null,
				'post_reference'  => $request->invoice_code .'/'. $j_e_date .'/'. 'Purchase Invoice',
				); 

				DB::table('tbl_journal_entry_details')->insert($data7);

				$total_credit += $request->total_invoice_value;
			}

				if($request->gross_amount_total>0){

					$data8=array(
						'header_id'      	=>  $header, 
						'gl_id'		     	=>  156,
						'debit'         	=>  $request->gross_amount_total , 
						'created_at'     	=>  $current, 
						'is_approve' 	=> 	'1',
						'cost_center_id' => $get_cust->cost_center_id ? $get_cust->cost_center_id : null,
						'post_reference' 	=> 	$request->invoice_code .'/'. $j_e_date .'/'. 'Purchase Invoice',
					); 

					DB::table('tbl_journal_entry_details')->insert($data8);

					$total_debit += $request->gross_amount_total;


				}

				if($request->vat_amount_total>0){

					$data8=array(
						'header_id'      	=>  $header, 
						'gl_id'		    	=>  26,
						'debit'         	=>  $request->vat_amount_total , 
						'created_at'     	=>  $current, 
						'is_approve' 	=> 	'1',
						'cost_center_id' => $get_cust->cost_center_id ? $get_cust->cost_center_id : null,
						'post_reference' 	=> 	$request->invoice_code .'/'. $j_e_date .'/'. 'Purchase Invoice',
					); 

					DB::table('tbl_journal_entry_details')->insert($data8);

					$total_debit += $request->vat_amount_total;	

				}

				if($request->net_total_amount>0){

				$data8=array(
					'header_id'      	=>  $header, 
					'gl_id'		     	=>  68,
					'debit'         	=>  $request->net_total_amount,  
					'created_at'     	=>  $current, 
					'is_approve' 	=> 	'1',
					'cost_center_id' => $get_cust->cost_center_id ? $get_cust->cost_center_id : null,
					'post_reference' 	=> 	$request->invoice_code .'/'. $j_e_date .'/'. 'Purchase Invoice',
				); 

				DB::table('tbl_journal_entry_details')->insert($data8);

				$total_debit += $request->net_total_amount;	

			}
				 
				 if($total_debit && $total_credit){
					
					DB::commit();
					return redirect(route('invoice_verification_list'))->with('successMessage',$request->invoice_code.' '.'Invoice saved successfully');


				}else{
					DB::rollback();
					return redirect(route('invoice_verification'))->with('alertMessage','Invoice not saved because Debit and Credit value is not same!');
				}
 

			}else{
				DB::rollback();
				return redirect(route('invoice_verification_list'))->with('alertMessage',"Oops!!!, Material doesn't have GL.");
			} 

		}else{
			DB::rollback();
			return redirect(route('invoice_verification'))->with('alertMessage',"Oops!!!,finance something went wrong, please try again.");
		}
		}
		else
		{
			DB::rollback();
			return redirect(route('invoice_verification'))->with('alertMessage',"The current date is NOT within the financial year");

		}
		
		}catch (\Exception $exception) {
			 dd($exception);
			DB::rollback();
			
				if ($exception->getCode() == 23000)
				 {
					return redirect(route('invoice_verification'))->with('alertMessage',"Please Reload The Page And Try Again");
				 }
				else
				 {
					return redirect(route('invoice_verification'))->with('alertMessage',"Oops!!!, exception something went wrong, please try again.");
                 }

		}catch (\Throwable $exception) {
			dd($exception);

			DB::rollback();
			return redirect(route('invoice_verification'))->with('alertMessage',"Oops!!!, throwable something went wrong, please try again.");

		}
		           
    }
	
	public function invoice_verification_export($id)
	 {
		return Excel::download(new PurchaseInvoiceVerificationExport($id),'invoice_verification.xlsx');
		 
	 } 
	  public function invoice_verification_export_pdf($id)
	 {
		  
		 $user_id=Session::get('user_id');
		   $get_data =DB::table('tbl_invoice_verification_header')
			->leftJoin('tbl_supplier as supplier', 'tbl_invoice_verification_header.supplier_id', '=', 'supplier.id')
			->leftJoin('tbl_customer','tbl_invoice_verification_header.distributor_id','=','tbl_customer.id')
			->leftJoin('tbl_currency_type', 'tbl_invoice_verification_header.currency_id', '=', 'tbl_currency_type.id')
			->leftJoin('tbl_country', 'supplier.country_id', '=', 'tbl_country.id')
		    ->leftJoin('tbl_city', 'supplier.city_id', '=', 'tbl_city.id')
            ->leftJoin('tbl_user', 'tbl_invoice_verification_header.created_user', '=', 'tbl_user.id')

		   ->leftJoin('tbl_purchase_order_header', 'tbl_invoice_verification_header.purchase_order_id', '=', 'tbl_purchase_order_header.id')
		   ->leftJoin('tbl_good_receipt_note_header', 'tbl_invoice_verification_header.grn_id', '=', 'tbl_good_receipt_note_header.id')
		   ->leftJoin('tbl_company', 'tbl_invoice_verification_header.company_id', '=', 'tbl_company.id')
		  ->select('tbl_invoice_verification_header.*', 'supplier.supplier_name','supplier.address','supplier.email_id','supplier.contact_number',
		  'supplier.supplier_code','tbl_purchase_order_header.purchase_order_number','tbl_good_receipt_note_header.grn_code',
		  'tbl_currency_type.currency_notation','tbl_customer.address','tbl_customer.email','tbl_customer.contact_no','tbl_company.company_name','tbl_company.address as com_address','tbl_company.company_logo','tbl_company.email_id as com_email','tbl_company.contact_no as com_contact','tbl_company.company_tin_no','tbl_country.country_name','tbl_city.city_name','tbl_user.first_name')
		  ->where('tbl_invoice_verification_header.id', '=',$id)->get()->first();    
		
		$get_data_details =DB::table('tbl_invoice_verification_details')
		  ->leftJoin('tbl_material_master', 'tbl_invoice_verification_details.material_id', '=', 'tbl_material_master.id')
		  ->leftJoin('tbl_unit_of_measurement', 'tbl_invoice_verification_details.uom', '=', 'tbl_unit_of_measurement.id')
          ->select('tbl_invoice_verification_details.*','tbl_material_master.material_name', 
		  'tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.unit_notation',
		  'tbl_invoice_verification_details.quantity','tbl_invoice_verification_details.unit_price',
		  'tbl_invoice_verification_details.vat','tbl_invoice_verification_details.net_amount',
		  'tbl_invoice_verification_details.total','tbl_invoice_verification_details.discount')
		  ->where('tbl_invoice_verification_details.header_id', '=', $id)->get()->all();
		 
		  $pdf=PDF::loadView('export.pdf.purchase_invoice_verification_export_pdf',compact('get_data','get_data_details'));
		 
		  return $pdf->download('invoice_verification.pdf');
		 
	 }

	 public function get_supplier_type_invoice($id)
	 {
			
		   $supplier_name = SupplierModel::activeWithType($id)->get();
			 
		   if($supplier_name){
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
	  
}
