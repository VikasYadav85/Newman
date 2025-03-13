<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use App\Models\MenuModel;
use App\Models\SubMenuModel;
use App\Exports\PurchaseReturnExport;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use App\Models\CurrencyTypeModel;
use App\Models\WarehouseStockModel;
use App\Models\SalesmanInvoiceModel;
use App\Models\MaterialCategoryModel;
use App\Models\RouteModel;
use App\Models\SupplierModel;
use App\Models\UserModel;
use App\Models\TradingCenterModel;
use App\Models\ManageCodeModel;
use App\Models\CustomerTypeModel;
use App\Models\CustomerModel;
use App\Models\WarehouseModel;
use App\Models\ReasonTypeModel;
use App\Models\MaterialMasterModel;
use App\Models\UnitOfMeasurementModel;
use App\Models\PurchaseReturnModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Session;
use Yajra\Datatables\Datatables;
use App\Models\SupplierTypeModel;
use Illuminate\Http\Response;

class PurchaseReturnController extends Controller
{
   
    public function list(Request $request)
    {
		  $role = login_role_info();
      
      if($role->is_route_access==1)
		   {
         $distibutor=CustomerModel::where('customer_type', '!=', 1)->where('status', '=', 'active')->whereIn('id',explode(",",$role->distributor_id))->get();
		   }
		  else
       {
         $distibutor=CustomerModel::where('customer_type', '!=', 1)->where('status', '=', 'active')->get();
		   }
			   $supliertype =SupplierTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
 
        return view('Purchase_Transaction.purchase_return_list',compact('distibutor','supliertype'));
    }

	public function purchase_return_list_ajax(Request $request)
		{
		 if ($request->ajax())
      {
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
       
       $where .= "AND riheader.customer_id in(".$role->distributor_id.")";
     }

			$get_data = DB::select("SELECT riheader.*, customer.customer_code,customer.customer_name,warehouse.warehouse_code,
                warehouse.warehouse_name,currency.currency_notation
                FROM tbl_purchase_return_header as riheader
                LEFT JOIN tbl_customer as customer on riheader.customer_id=customer.id
                LEFT JOIN tbl_warehouse as warehouse on riheader.warehouse_id=warehouse.id
                LEFT JOIN tbl_currency_type as currency on riheader.currency_id=currency.id 
                WHERE riheader.id IS NOT NULL ".$where."  ORDER BY id DESC");
		  
		  $return=array();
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

           $is_deliver='';
					 
					 if($get_filter->is_deliver==0)
					  {
						  $is_deliver='Pending'; 
              $class ='text-warning fw-bolder';
					  }
					 else if($get_filter->is_deliver==1)
					  {
						  $is_deliver='Delivered';
              $class ='text-success fw-bolder';
					  }
            if($get_filter->status=='Pending')
					  {
              $class1 ='text-warning fw-bolder';
					  }
            if($get_filter->status=='Approved')
					  {
              $class1 ='text-success fw-bolder';
					  }

                 $return[$key]['purchase_return_code']=$get_filter->purchase_return_code;
				         $return[$key]['pu_return_date'] = date("d-m-Y",strtotime($get_filter->pu_return_date));
				         $return[$key]['order_type']=$order_type;
                 $return[$key]['customer_name']=$get_filter->customer_name; 
                 $return[$key]['warehouse_name']    =$get_filter->warehouse_name;
                 $return[$key]['total_order_value'] =   $get_filter->currency_notation .' '.  number_format($get_filter->total_order_value,2) ;
                 $return[$key]['status'] = $get_filter->status ; 
                 $return[$key]['is_deliver'] = $is_deliver ; 
                 $return[$key]['class_name']   = $class;
                 $return[$key]['class_names']   = $class1;

                 $return[$key]['id'] = $get_filter->id ; 
				}
				 
			  return Datatables::of($return)
			  ->addColumn('action', function ($return)
         {
				   $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="purchase_return_view/' .$return['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> <a class="dropdown-item" href="purchase_return_export/' .$return['id']. '"><i class="fas fa-download" aria-hidden="true"> Export </i> </a><a class="dropdown-item" href="purchase_return_pdf/'.$return['id']. '"><i class="fas fa-download" aria-hidden="true"> PDF </i> </a></ul>  </div>';
				   return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
		 	}
    }
 
    public function add()
     {
		   
      $role=login_role_info();
      $user_id=Session::get('user_id');	  
		  $result = DB::table('tbl_purchase_return_header')
		        ->select('tbl_purchase_return_header.purchase_return_code','tbl_purchase_return_header.id')->get()->sortByDesc('id')->first();
		 
		if($result=='')
		  {
			   $getcode = ManageCodeModel::where('id', 1)->first();
			   $last_code = $getcode->purchase_return_code;
		  }
		else
		  { 
			  $getcode = $result->purchase_return_code; 
			  $last_code = ++$getcode;
		  }
			 
      if($role->is_route_access==1)
				{
          $distibutor =CustomerModel::where('status', '=', 'active')->OrderByDesc('id')->where('customer_type','=',2)->whereIn('id',explode(",",$role->distributor_id))->get();
				}
			else
        {
          $distibutor =CustomerModel::where('status', '=', 'active')->OrderByDesc('id')->where('customer_type','=',2)->get();
				}
 
		    $supplier_name =SupplierModel ::all()->sortByDesc('id')->where('supplier_type_id', '!=', 1)->where('status', '=', 'active');
		    $supplier_manufacturer =SupplierModel ::where('supplier_type_id', 1)->where('status', '=', 'active')->get()->first();
        $supliertype =SupplierTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
        $warehouse =WarehouseModel::all()->sortByDesc('id')->where('status', '=', 'active');
 
		   
			  $material =MaterialMasterModel::orderBy('material_name')->where('status', '=', 'active')->where('unit_price', '>', 0)->where('material_types_id', '=',3)->get();
								  
			  $login_user = DB::table('tbl_user')
          ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
          ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
          ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
          ->where('tbl_user.id', '=', $user_id)
          ->get()->first();
				  
        return view('Purchase_Transaction.purchase_return',compact('supplier_manufacturer','last_code','distibutor','material','login_user','supplier_name','supliertype','warehouse'));
    }

    public function get_supplier_purchase_return($id)
	   {
 
         $supplier_name = SupplierModel::activeWithType($id)->get();
        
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

     public function get_material_purchase_return($warehouse)
	     {
            $material =MaterialMasterModel::orderBy('material_name')->where('status', '=', 'active')->where('unit_price', '>', 0)->where('material_types_id', '=',3)->where('warehouse_id',$warehouse)->get();
                 
            ?>
              <option  value="">     </option>
            <?php
            foreach($material as $material_name)
              {
              ?>
                <option value="<?php echo $material_name->id ?>"  ><?php echo $material_name->material_code.' - '.$material_name->material_name ?></option>	
              <?php		
              }
      
      }

    public function get_counter_sells_outlet_warehouse_list($distibutor)
      { 
          $outlet_warehouse=WarehouseModel::all()->sortByDesc('id')->where('warehouse_type','=',1)->where('status', '=', 'active')->where('distributor','=',$distibutor); 
          ?>
            <option  value=""> </option>
          <?php 
          foreach($outlet_warehouse as $warehouse_name)
              {
            ?>
                <option value="<?php echo $warehouse_name->id ?>"  ><?php echo $warehouse_name->warehouse_code.' - '.$warehouse_name->warehouse_name ?></option>	
            <?php		
            } 
      }
		 public function order_get_supplier_tin($id)
	    { 
          $supplier_tin = DB::table('tbl_supplier')
              ->leftJoin('tbl_payment_term', 'tbl_supplier.payment_term', '=', 'tbl_payment_term.id')
              ->select('tbl_supplier.tin_number','tbl_supplier.payment_term as payment_term_id', 'tbl_payment_term.payment_term','tbl_payment_term.payment_code')
              ->where('tbl_supplier.id', '=', $id)->where('tbl_supplier.status', '=', 'active')->first();
            
          echo $supplier_tin->tin_number.'-'.$supplier_tin->payment_term_id.'-'.$supplier_tin->payment_term.'-'.$supplier_tin->payment_code;
          exit; 
	 
	   } 

    public function save(Request $request)
     {
      ini_set('memory_limit', '-1');
      
      $material_name        =explode(",",$request->material_name);
      $uom                  =explode(",",$request->uom);
      $quantity             =explode(",",$request->quantity);
      $price                =explode(",",$request->price);
      $packing_size         =explode(",",$request->packing_size);
      $pricing_plan         =explode(",",$request->pricing_plan);
      $vat                  =explode(",",$request->vat);
      $net_amount           =explode(",",$request->net_amount);
      $discount             =explode(",",$request->discount);
      $discount_id          =explode(",",$request->discount_id);
      $gross                =explode(",",$request->gross);
      $total                =explode(",",$request->total);
      $discount_type        =explode(",",$request->discount_type);
      $isvat                =explode(",",$request->isvat);
      $excise               =explode(",",$request->excise);
      $isexcise             =explode(",",$request->isexcise);

      $current = Carbon::now();
      $user_id=Session::get('user_id');			
      $login_user = DB::table('tbl_user')
              ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
              ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
              ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_user.company_id','tbl_currency_type.id as currency_id')
              ->where('tbl_user.id', '=', $user_id)
              ->get()->first();
   
	  if($request->updated_id){
       
        $current = Carbon::now();
        $user_id=Session::get('user_id');			

         $warehouse_id=16;
         $date = str_replace('/', '-', $request->delevery_date);
         $newDate = date("d-m-Y", strtotime($date));
         $salesman_id=2;
         
  
            $detail= DB::table('tbl_purchase_return_detail')
              ->where('header_id', $request->updated_id)
              ->get()->first();
          
          if($detail!='')   
          {
                $detail= DB::table('tbl_purchase_return_detail')
                ->where('header_id', $request->updated_id)
                ->delete();                
           }
               $date = str_replace('/', '-', $request->delevery_date);
        $newDate = date("d-m-Y", strtotime($date));

        $data3=array
        ( 
          'total_gross'               =>  $request->gross_amount_totali,
          'total_order_value'         =>  $request->invoice_amount_totali,
          'updated_user'              =>  $user_id,
          
        );
		  
             DB::table('tbl_purchase_return_header')->where('id',$request->updated_id)->update($data3);
             foreach($request['material_name1'] as $key => $n)
             {
              if($request->quantity1[$key ]!='')
                {
                 $data2=array
                       (
                       'material_id'      => $request->material_name1[$key],
                       'header_id'        => $request->updated_id,
                       'uom_id'           => $request->uom1[$key],
                       'unite_price'      => $request->price1[$key],
                       'gross_total'      => $request->gross1[$key],
                       'total'            => $request->total1[$key],
                       'quantity'         => $request->quantity1[$key],
                       'return_type_id'   => $request->return_type[$key],
                       'resion_id'        => $request->resion[$key],
                       'base_qty'         => $request->opacking_size[$key],
					             'return_type_id'   => $request->return_type,
                       'created_at'       => $current,
                       'created_user'     => $user_id,
                       );
                    DB::table('tbl_purchase_return_detail')->insert($data2); 
                  } 
               }
          
               return redirect(route('return_ordepurchase_return_listr_list'))->with('successMessage',$request->purchase_return_code.' '.'Order Updated Successfully');
             
      }
      else{

         
        $current = Carbon::now();
				$user_id=Session::get('user_id');			
				$login_user = DB::table('tbl_user')
              ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
              ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
              ->select('tbl_user.id', 'tbl_company.currency_id','tbl_user.company_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id')
              ->where('tbl_user.id', '=', $user_id)
              ->get()->first();

        $date = str_replace('/', '-', $request->delivery_date);
        $newDate = date("d-m-Y", strtotime($date));
        $supplier_payemnt_term = null;

        // if($request->order_type==1)
        //  {
        //    $supplier_id=$request->supplier_namea;
          
        //  }
        // else
        //  {
           $supplier_id=$request->supplier_name;
		       $supplier_payemnt_term=$request->payment_term1;
        //  }
 
        DB::beginTransaction();
			  try{ 

        $data3=array   
        ( 
          'purchase_return_code'      =>  $request->purchase_return_code,
          'pu_return_date'            =>  $request->pu_return_date, 
		      'order_type'					      =>  $request->order_type,
          'currency_id'               =>  $login_user->currency_id,
          'delevary_date'             =>  $request->delivery_date,
          'customer_id'               =>  $request->distributor,
          'supplier_id'               =>  $supplier_id,
          'remark'                    =>  $request->comment,
          'warehouse_id'              =>  $request->warehouse,
          'total_gross'               =>  $request->gross_amount_totali,
          'total_excise'              =>  $request->excise_totali,
          'payment_term'              =>  $supplier_payemnt_term,
          'total_vat'                 =>  $request->vat_amount_totali, 
          'total_order_value'         =>  $request->invoice_amount_totali,
          'total_discount'            =>  $request->discount_amount_totali,
          'created_at'                =>  $current,
          'created_user'              =>  $user_id,
          'company_id'                =>  $login_user->company_id,
          'return_type_id'            =>  $request->return_type,
        ); 
        
        $header_id =DB::table('tbl_purchase_return_header')->insertGetId($data3);

        if(count($material_name)>0)
		      {
			    
			   foreach($material_name as $key => $n)
			     {
					
				  if($quantity[$key ]!='')
			  
				    {
					 $data2=array(
                  'material_id'      => $material_name[$key ],
                  'header_id'        => $header_id,
                  'uom_id'           => $uom[$key ],
                  'unite_price'      => $price[$key ],
                  'gross_total'      => $gross[$key ],
                  'vat'              => $vat[$key ],
                  'total'            => $total[$key ],
                  'excise_amount'    => $excise[$key ],
                  'quantity'         => $quantity[$key ],
                  'base_qty'         => $packing_size[$key ],
                  'discount'         => $discount[$key ],
                  'discount_id'      => $discount_id[$key ],
                  'return_type_id'   => $request->return_type,
                  'created_at'       => $current,
					     ); 
          
                DB::table('tbl_purchase_return_detail')->insert($data2);
              } 
           }
          }
        
              DB::commit();
              return ajax_response(true, [],'', $request->purchase_return_code . ' Return Order Save Successfully', $this->success);           
                    
            }
          
            catch (\Exception $exception) {
                
              DB::rollback();
              if ($exception->getCode() == 23000)
               {
                  return ajax_response(false, [], '', "Please Reload The Page And Try Again",'');  
               }
              else
               {
                  return ajax_response(false, [],'', "Something went wrong, please try again: ", $this->unauthorized );

               }
               
            } catch (\Throwable $exception) {
              
              DB::rollback();
            
              return ajax_response(false, [], '', "Something went wrong, please try again" . $this->unauthorized);
            }
    }
    }
 
    public function edit($id)
     {

          $user_id=Session::get('user_id');
          $order_data = DB::table('tbl_purchase_return_header')
              ->leftJoin('tbl_customer', 'tbl_purchase_return_header.customer_id', '=', 'tbl_customer.id') 
              ->where('tbl_purchase_return_header.id','=',$id)
              ->select('tbl_purchase_return_header.*','tbl_customer.customer_code','tbl_customer.customer_name as cust_name')
              ->get()->first();
          
          $distributer = DB::table('tbl_customer')
              ->where('tbl_customer.id','=',$order_data->distribution_type_id)
              ->select('tbl_customer.id as cst_id', 'tbl_customer.customer_code','tbl_customer.customer_name')
              ->get()->first();
             
          $warehouse=DB::table('tbl_warehouse')
              ->where('tbl_warehouse.id','=',$order_data->warehouse_id)  
              ->select('tbl_warehouse.id', 'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name')
              ->get()->first();
			 
          $material =MaterialMasterModel::orderBy('material_name')->where('status', '=', 'active')->get();
          $login_user = DB::table('tbl_user')
              ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
              ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
              ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
              ->where('tbl_user.id', '=', $user_id)
              ->get()->first();		   
                   						
		      $get_data_details =DB::table('tbl_purchase_return_detail')	  
              ->leftJoin('tbl_material_master', 'tbl_purchase_return_detail.material_id', '=', 'tbl_material_master.id')
              ->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_return_detail.uom_id', '=', 'tbl_unit_of_measurement.id')
              ->select('tbl_purchase_return_detail.*','tbl_material_master.material_name','tbl_unit_of_measurement.unit_notation','tbl_material_master.vat as material_vat','tbl_material_master.excise as material_excise')->  where('tbl_purchase_return_detail.header_id', '=', $id)->get()->all();

		      $reason =ReasonTypeModel::all()->sortByDesc('id');
		      $get_data =DB::table('tbl_purchase_return_header')		
		          ->select('tbl_purchase_return_header.*')->where('tbl_purchase_return_header.id', '=',$id)->get()->first();

        return view('Company_Transaction.return_order_edit',compact('order_data','warehouse','material','login_user','get_data_details','reason','get_data','distributer'));
    }
 
    public function view($id)
     {
 
        $user_id=Session::get('user_id');
        $get_data =DB::table('tbl_purchase_return_header')
            ->leftJoin('tbl_supplier', 'tbl_purchase_return_header.supplier_id', '=', 'tbl_supplier.id')
            ->leftJoin('tbl_customer', 'tbl_purchase_return_header.customer_id', '=', 'tbl_customer.id')
            ->leftJoin('tbl_warehouse', 'tbl_purchase_return_header.warehouse_id', '=', 'tbl_warehouse.id')
            ->leftJoin('tbl_customer_type', 'tbl_purchase_return_header.distribution_type_id', '=', 'tbl_customer_type.id')
            ->leftJoin('tbl_currency_type', 'tbl_purchase_return_header.currency_id', '=', 'tbl_currency_type.id')
            ->leftJoin('tbl_user', 'tbl_purchase_return_header.approved_by', '=', 'tbl_user.id')
            ->leftJoin('tbl_user as u', 'tbl_purchase_return_header.cancel_by', '=', 'u.id')
            ->leftJoin('tbl_user as us', 'tbl_purchase_return_header.created_user', '=', 'us.id')
            ->select('tbl_purchase_return_header.*','tbl_customer.customer_name','tbl_customer.customer_code',
            'tbl_warehouse.warehouse_name','tbl_warehouse.warehouse_code','tbl_customer_type.customer_type_name','tbl_customer_type.customer_type_code','tbl_currency_type.currency_notation','tbl_supplier.supplier_name','tbl_supplier.supplier_code','tbl_user.first_name','u.first_name as name','us.first_name as f_nam')->where('tbl_purchase_return_header.id', '=',$id)->get()->first();
            $order_type=''; 
            if($get_data->return_type_id==1){
              $return_type_data='Good Return';
            }elseif($get_data->return_type_id==2){
                  $return_type_data='Bad Return';
            }else{
              $return_type_data='';

            }

        if(!is_object($get_data))
         {
             return redirect(route('purchase_return_list'))->with('successMessage', "No Record Found");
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

        $distributer = DB::table('tbl_customer')
            ->where('tbl_customer.id','=',$get_data->distribution_type_id)
            ->select('tbl_customer.id as cst_id', 'tbl_customer.customer_code','tbl_customer.customer_name')
            ->get()->first();
       
        $get_data_details =DB::table('tbl_purchase_return_detail')
            ->leftJoin('tbl_material_master', 'tbl_purchase_return_detail.material_id', '=', 'tbl_material_master.id')
            ->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_return_detail.uom_id', '=', 'tbl_unit_of_measurement.id')
            ->leftJoin('tbl_reason_type', 'tbl_purchase_return_detail.resion_id', '=', 'tbl_reason_type.id')
            ->select('tbl_purchase_return_detail.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_reason_type.reasion_type as reason_name', 'tbl_unit_of_measurement.unit_notation',)->where('tbl_purchase_return_detail.header_id', '=', $id)->get()->all();
       
        $login_user = DB::table('tbl_user')
            ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
            ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
            ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
            ->where('tbl_user.id', '=', $user_id)
            ->get()->first();			  
   
        $reason =ReasonTypeModel::all()->sortByDesc('id');

        return view('Purchase_Transaction.purchase_return_view',compact('get_data','get_data_details','login_user','reason','distributer','order_type','return_type_data'));
    }
 
   public function get_resions($id)
    {
        
       $reason =ReasonTypeModel::all()->sortByDesc('id')->where('return_type', '=', $id);
    
       foreach($reason as $key=>$data)
         {
               
           ?>
           <option   value ="<?php echo $data->id; ?>" ><?php echo $data->reasion_type; ?></option>
           <?php
    
         }
      }
     
    public function get_material_purchase()
     {
        $material =MaterialMasterModel::orderBy('material_name')->where('status', '=', 'active')->where('unit_price', '>', 0)->where('material_types_id', '=',3)->get();
           
       ?>
           <option  value="">     </option>
       <?php
       foreach($material as $material_name)
         {
           ?>
             <option value="<?php echo $material_name->id ?>"  ><?php echo $material_name->material_code.' - '.$material_name->material_name ?></option>	
           <?php		
         }
      }
 
    public function get_material_detailsUom1($id,$row)
     {
           $uom12 =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
           $material_master = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN     tbl_unit_of_measurement as t2 ON find_in_set(t2.id, 
           t1.alt_uom) WHERE t1.`id`='.$id.'');
           
           $get_material_price=MaterialMasterModel::find($id);
           $alt_unit_price = explode(",",$get_material_price->alt_unit_price);
            
           $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($id);
   
           foreach($material_master as $key=>$data)
             {
   
                ?>
                   <option  <?php if($data->id == $material->uom)  echo 'selected'; ?> value ="<?php echo $data->id; ?>" ><?php echo $data->unit_notation; ?></option>
                <?php
    
             }
    }
 
    public function get_material_price($id,$val)
     {
       
        $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
        $alt_uom = explode(",",$material->alt_uom);
        $key = array_search($id, $alt_uom);
        $alt_unit_price = explode(",",$material->alt_unit_price);

        echo $alt_unit_price[$key];
          
     }


    public function material_alt_packing_size($id,$val)
     {
   
        $material=MaterialMasterModel::get()->sortByDesc('id')->first()->find($val);	
        $alt_uom = explode(",",$material->alt_uom);
        $key = array_search($id, $alt_uom);
        $alt_alt_packing_size = explode(",",$material->alt_packing_size);

        echo $alt_alt_packing_size[$key];
  
     }
 
  public function purchase_return_export($id) 
   {
       return Excel::download(new PurchaseReturnExport($id), 'purchase_return_export.xlsx');
   }


	public function purchase_return_pdf($id)
	 {
		   $user_id=Session::get('user_id');
		   $get_data = DB::table('tbl_purchase_return_header')
		         ->leftjoin('tbl_customer','tbl_purchase_return_header.customer_id','=','tbl_customer.id')
		         ->leftJoin('tbl_supplier', 'tbl_purchase_return_header.supplier_id', '=', 'tbl_supplier.id')
		         ->leftJoin('tbl_company', 'tbl_purchase_return_header.company_id', '=', 'tbl_company.id')
             ->leftjoin('tbl_warehouse','tbl_purchase_return_header.warehouse_id','=','tbl_warehouse.id')
		         ->leftjoin('tbl_currency_type','tbl_purchase_return_header.currency_id','=','tbl_currency_type.id')
             ->leftJoin('tbl_user', 'tbl_purchase_return_header.created_user', '=', 'tbl_user.id')
		         ->leftJoin('tbl_user as u', 'tbl_purchase_return_header.approved_by', '=', 'u.id')
		         ->leftJoin('tbl_city', 'tbl_supplier.city_id', '=', 'tbl_city.id')		
             ->select( 'tbl_customer.*','tbl_purchase_return_header.*', 'tbl_customer.customer_name','tbl_customer.customer_code','tbl_customer.address as addressh','tbl_customer.contact_no','tbl_customer.email','tbl_supplier.address','tbl_supplier.email_id','tbl_supplier.contact_number','tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_currency_type.currency_notation','tbl_user.first_name','u.first_name as user','tbl_city.city_name','tbl_company.company_name','tbl_company.address as com_address', 'tbl_company.company_logo','tbl_company.email_id as com_email','tbl_company.contact_no as com_contact','tbl_company.company_tin_no','tbl_supplier.supplier_name')
				     ->where('tbl_purchase_return_header.id','=',$id)
				     ->get()->first();
	
			 $get_data_details =DB::table('tbl_purchase_return_detail')
            ->leftJoin('tbl_material_master', 'tbl_purchase_return_detail.material_id', '=', 'tbl_material_master.id')
            ->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_return_detail.uom_id', '=', 'tbl_unit_of_measurement.id')
            ->leftJoin('tbl_reason_type', 'tbl_purchase_return_detail.resion_id', '=', 'tbl_reason_type.id')
            ->select('tbl_purchase_return_detail.*','tbl_material_master.material_name','tbl_material_master.material_code','tbl_unit_of_measurement.unit_notation', 'tbl_reason_type.reasion_type','tbl_reason_type.return_type')
              ->where('tbl_purchase_return_detail.header_id','=',$id)
            ->get()->all();
		
		   $pdf=PDF::loadView('export.pdf.purchase_return_pdf',compact('get_data','get_data_details'));
		  
		  return $pdf->download('purchase_return_pdf.pdf');
       
	 }

   public function p_return_approval($id)
     { 
        
          $current = Carbon::now()->format('Y-m-d H:i:s'); 
          $user_id=Session::get('user_id');
          $login_user = DB::table('tbl_user')
            ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
            ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
            ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
            'tbl_company.menu_id','tbl_user.company_id')
            ->where('tbl_user.id', '=', $user_id)
            ->get()->first();

        DB::beginTransaction();
        try{   

              $get_data = DB::table('tbl_purchase_return_header')
                  ->where('tbl_purchase_return_header.id', '=', $id)
                  ->update([  'status'         => 'Approved',
                    'approved_date'  => $current,
                    'approved_by'    => $user_id 
                    ]);  

         /*  $get_data = DB::table('tbl_purchase_return_header')
                ->leftjoin('tbl_customer','tbl_purchase_return_header.customer_id','=','tbl_customer.id')
                ->leftJoin('tbl_supplier', 'tbl_purchase_return_header.supplier_id', '=', 'tbl_supplier.id')
                ->leftjoin('tbl_warehouse','tbl_purchase_return_header.warehouse_id','=','tbl_warehouse.id')
                ->leftjoin('tbl_currency_type','tbl_purchase_return_header.currency_id','=','tbl_currency_type.id')
                ->select( 'tbl_purchase_return_header.*', 'tbl_customer.customer_name','tbl_customer.customer_code',
                'tbl_customer.address as addressh','tbl_customer.contact_no','tbl_customer.email',
                'tbl_supplier.address','tbl_supplier.email_id','tbl_supplier.contact_number',
                'tbl_warehouse.warehouse_code','tbl_warehouse.warehouse_name','tbl_purchase_return_header.supplier_id',
                'tbl_currency_type.currency_notation' )
                ->where('tbl_purchase_return_header.id','=',$id)
                ->get()->first();
      
             $get_data_details =DB::table('tbl_purchase_return_detail') 
                ->leftJoin('tbl_material_master', 'tbl_purchase_return_detail.material_id', '=', 'tbl_material_master.id')
                ->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_return_detail.uom_id', '=', 'tbl_unit_of_measurement.id')
                ->leftJoin('tbl_reason_type', 'tbl_purchase_return_detail.resion_id', '=', 'tbl_reason_type.id')

                ->select('tbl_purchase_return_detail.*','tbl_material_master.material_name','tbl_material_master.material_code',
                'tbl_unit_of_measurement.unit_notation', 'tbl_reason_type.reasion_type','tbl_purchase_return_detail.header_id','tbl_reason_type.return_type')
                ->where('tbl_purchase_return_detail.header_id','=',$id)
                ->get()->all(); */
      //      dd($get_data);

    /*   // Stock movment warehouse
         if($get_data->order_type==2)
          {   
           // stock operation
         foreach($get_data_details as $key=> $details)
          { 
            $stock = DB::table('tbl_warehouse_stock')
                ->where('tbl_warehouse_stock.warehouse_id','=',$get_data->warehouse_id)
                ->where('tbl_warehouse_stock.material_id','=',$details->material_id)
                ->get()->all();
            //  dd($stock);
            $count=count($stock);
             if($count>0)
              {
              if($stock[0]->qty >= $details->base_qty)
               { 
                  // increamenting from 2nd warehouse
                    $query = DB::table('tbl_warehouse_stock')
                    ->where('warehouse_id', $get_data->warehouse_id)
                    ->where('material_id','=',$details->material_id);
                    $query->decrement('qty',$details->base_qty); 
               }
            else
             {
                DB::rollback();
                return redirect(route('purchase_return_list'))->with('alertMessage',"Oops!!!, Stock not available please contact user.");
              // break;  
             } 
           }
          }
         }
        else  
         {
          foreach($get_data_details as $key=> $details)
           { 
              $stock = DB::table('tbl_warehouse_stock')
                ->where('tbl_warehouse_stock.warehouse_id','=',$get_data->warehouse_id)
                ->where('tbl_warehouse_stock.material_id','=',$details->material_id)
                ->get()->all(); 
        
               $count=count($stock);
          if($count>0)
           {
             if($stock[0]->qty >= $details->base_qty)
              { 
                // increamenting from 2nd warehouse
                  $query = DB::table('tbl_warehouse_stock')
                  ->where('warehouse_id', $get_data->warehouse_id)
                  ->where('material_id','=',$details->material_id);
                  $query->decrement('qty',$details->base_qty); 
              }
            else
             {
                DB::rollback();
                return redirect(route('purchase_return_list'))->with('alertMessage',"Oops!!!, Stock not available please contact user.");
                // break;
             } 
            }
           }
          }
             // end stock movment warehouse 

             //finance data store in explode  Company_wise_menu()
            $finace = explode(',', $login_user->menu_id);  
    
            //finance junral entry data store 

          if(in_array("22", $finace))
            {   
              $material_gl = DB::table('tbl_gl_master')
                ->leftJoin('tbl_supplier','tbl_gl_master.supplier_gl','=', 'tbl_supplier.id')
                ->select('tbl_gl_master.id','tbl_gl_master.supplier_gl') 
                ->where('supplier_gl','=', $get_data->supplier_id)
                ->first();
               // dd($material_gl->id);

          if($material_gl!='')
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
            
            $total_vat_gross_amount = 0 ;
            $total_vat_gross_amount = $get_data->total_gross + $get_data->total_vat ;
            $total_debit 	= 0;
            $total_credit 	= 0;

             //dd($total_vat_gross_amount);
            //finance tbl j entery insert   
            $data6=array(
                    'journal_code'              =>  $last_codess,
                    'journal_date'              =>  $j_e_date,
                    'remark'			              =>  $get_data->remark,
                    'currency'                  =>  $login_user->currency_id,
                    'company_id'                =>  $login_user->company_id, 
                    'total_dr'         	        =>  $total_vat_gross_amount, 
                    'total_cr'                  =>  $get_data->total_order_value,
                    'created_at'                =>  $current,
                    'entered_by'                =>  $user_id,
                    'approved_by'               =>  $user_id, 
                    'approved_date'			        =>  $j_e_date,
                    'status'		                =>  'approved',
                    'purchase_return_code'   		=>  $get_data->purchase_return_code,
                    'purchase_return_id'	    	=>	$get_data->id,
                    'transaction_source' 	      =>	'Purchase Return',
              );
    
            $header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
    
            //updated in credit tbl 
            DB::table('tbl_purchase_return_header')
              ->where('id',$get_data->id)  
              ->update(['jv_id'		  => $header,
              'journal_entry_code'       =>  $last_codess,
              'journal_entry_date'       =>   $j_e_date]); 
      
            if($get_data->total_gross>0)
             {
                $data7=array(
                      'header_id'   	 	=>  $header, 
                      'gl_id'		 	 	    =>  196,
                      'credit' 		 	    =>  $get_data->total_gross,
                      'created_at'      =>  $current, 
                      'cost_center_id' 	=> 	'1',
                      'is_approve'  	  => 	'1',
                      'post_reference'  => 	$get_data->purchase_return_code .'/'. $j_e_date .'/'. 'Purchase Return ', 
                ); 
                  DB::table('tbl_journal_entry_details')->insert($data7);
                  $total_debit += $get_data->total_gross; 
             }
            

            if($get_data->total_vat>0)
             {
                $data7=array( 
                  'header_id'   	 	  =>  $header, 
                  'gl_id'		 	      	=>  45,
                  'credit' 		       	=>  $get_data->total_vat,
                  'created_at'      	=>  $current, 
                  'cost_center_id' 	  => 	'1',
                  'is_approve'  	    => 	'1',
                  'post_reference'  	=> 	$get_data->purchase_return_code .'/'. $j_e_date .'/'. 'Purchase Return ', 
                );  
                 DB::table('tbl_journal_entry_details')->insert($data7);
                 $total_debit += $get_data->total_vat; 
             }
            

            if($get_data->total_order_value>0)
              {

                  $data8=array(
                  'header_id'        =>  $header, 
                  'gl_id'		         =>  $material_gl->id,
                  'debit'            =>  $get_data->total_order_value,
                  'created_at'       =>  $current, 
                  'cost_center_id' 	 =>  '1',
                  'is_approve'       =>  '1',
                  'post_reference'   =>  $get_data->purchase_return_code .'/'. $j_e_date .'/'. 'Purchase Return ',
                  );  
                     DB::table('tbl_journal_entry_details')->insert($data8); 
                     $total_credit += $get_data->total_order_value; 
              }
            if($total_debit != $total_credit)
             {
                DB::rollback();
                return redirect(route('purchase_return_list'))->with('alertMessage','Return not save because Debit and Credit value is not same!');
             }
            else
             {
                 DB::commit();
                 return redirect(route('purchase_return_list'))->with('successMessage','Return Saved Successfully');
             }
    
            }
          else
           {
              DB::rollback();
              return redirect(route('purchase_return_list'))->with('alertMessage',"Oops!!!, Supplier doesn't have GL.");
            }  

          }
          else
           {
              DB::rollback();
              return redirect(route('purchase_return_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");
           } */
             
              DB::commit();
              return redirect(route('purchase_return_list'))->with('successMessage','Purchase Order Approved Successfully');
                         
            }
            catch (\Exception $exception)
             {
                DB::rollback();
                return redirect(route('purchase_return_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");
             }
            catch (\Throwable $exception)
             {
                DB::rollback();
                return redirect(route('purchase_return_list'))->with('alertMessage',"Oops!!!, something went wrong, please try again.");
             }
           
            /* 
              return redirect(route('purchase_return_list'))->with('successMessage','Purchase Order Approved Saved Successfully');
                  */
    } 
     
   
    public function cancel_p_return(Request $request) 
     {
  
        $current = Carbon::now()->format('Y-m-d H:i:s'); 
        $user_id=Session::get('user_id');	
        DB::table('tbl_purchase_return_header')
          ->where('id', $request->route_id)
          ->update([
              'status'       		 => 'Rejected',
              'cancel_by'    		   => $user_id,
              'cancel_date'  		   => $current, 
            'rejected_reason'      => $request->reason_name
            ]);

        return redirect(route('purchase_return_list'))->with('successMessage','Status Rejected Successfully');
      }


      public function get_return_type_material_data($return_type_id){
           
        $query = MaterialMasterModel::select('tbl_material_master.material_code','tbl_material_master.material_name','tbl_material_master.id')
        ->leftjoin('tbl_warehouse_stock','tbl_material_master.id','=','tbl_warehouse_stock.material_id')
        ->where('tbl_material_master.status', '=', 'active');
        if($return_type_id==2){
               $query->where('tbl_warehouse_stock.return_stock','>',0);
               $query->orderBy('tbl_material_master.material_name');
        }
        if($return_type_id==1){
         $query->orderBy('tbl_material_master.material_name');
         }
        $material =$query->groupBy('tbl_warehouse_stock.material_id')->get();
         
        ?>
      <option value=""> </option>
     <?php
     foreach($material as $material_name)
      {
        ?>
        <option value="<?php echo $material_name->id ?>"  ><?php echo $material_name->material_code.' - '.$material_name->material_name ?>
        </option>	
        <?php		
      }
 }

 public function get_available_stock_material_data($material_id,$return_type_id,$warehouse){
              
         $stockColumn = ($return_type_id == 1) ? 'qty' : 'return_stock';

       $get_data = DB::table('tbl_warehouse_stock')
         ->select(DB::raw("sum(tbl_warehouse_stock.{$stockColumn}) as stock_total"))
         ->where('material_id', '=', $material_id)
         ->where('warehouse_id', '=', $warehouse)
         ->groupBy('tbl_warehouse_stock.material_id')
         ->get()->all();

     return count($get_data) > 0 ? $get_data[0]->stock_total : 0;
          
   }

 public function check_availbl_stock_purchase_return($warehouse,$id,$val,$return_type_id)
  { 
      $stockColumn = ($return_type_id == 1) ? 'qty' : 'return_stock';
      
     $get_data = DB::table('tbl_warehouse_stock')
         ->select(DB::raw("sum(tbl_warehouse_stock.{$stockColumn}) as stock_total"))
         ->where('warehouse_id', '=', $warehouse)
         ->where('material_id', '=', $val)
         ->groupBy('tbl_warehouse_stock.warehouse_id', 'tbl_warehouse_stock.material_id')
         ->get()
         ->all();

     return count($get_data) > 0 ? $get_data[0]->stock_total : 0;

  }
 }
