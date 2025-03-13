<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FGModel;
use App\Models\ManageCodeModel;
use App\Models\MaterialMasterModel;
use Illuminate\Support\Facades\DB;
use Session;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Response;

class FGStockController extends Controller
{
   public function index()
    {
        return view('Stock_Management.fg_stock_confirmation_list');
    }  

   public function fg_stock_ajax_list(Request $request)
    { 
      $user_id=Session::get('user_id');
      if ($request->ajax()) {
        $role = login_role_info();
        $current_date=date("Y-m-d"); 
            
          $query = DB::table('tbl_fg_header as riheader')
              ->select('riheader.*', 'bill_material.bom_code', 'bill_material.bom_name', 'work_center.work_center_code', 'work_center.work_center_name','order_header.production_order','order_header.fg_status')
              ->leftJoin('tbl_bills_material_header as bill_material', 'riheader.bom_id', '=', 'bill_material.id')
              ->leftJoin('tbl_production_order_header as order_header', 'riheader.production_id', '=', 'order_header.id')
              ->leftJoin('tbl_work_center_header as work_center', 'riheader.working_center_id', '=', 'work_center.id')
              ->whereNotNull('riheader.id')
              ->where('riheader.updated_user','=',$user_id);
              if(count($request->all()) < 1)
              {
                 $query->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$current_date,$current_date]);
              }	
           
              if($request->get('fromdate') != ''){
                 $query->whereBetween(DB::raw("(STR_TO_DATE(riheader.created_at,'%Y-%m-%d'))"),[$request->get('fromdate'),$request->get('todate')]);
              }
              $query->orderByRaw("CASE WHEN riheader.status = 'Pending' THEN 0 ELSE 1 END");
              $get_data=$query->get()->all();
         
           $array_data = array();
           foreach ($get_data as $key => $row) {
              $array_data[$key]['fg_code'] = $row->fg_code;
              $array_data[$key]['production_order'] = $row->production_order;
              $array_data[$key]['bom_code'] = $row->bom_code . ' - ' . ucfirst($row->bom_name);
              $array_data[$key]['work_center_code'] = $row->work_center_code . ' ' . ucfirst($row->work_center_name);
              $array_data[$key]['qty_to_produced'] = $row->qty_to_produced;
              $array_data[$key]['fg_status']       = $row->fg_status;
              $array_data[$key]['status']       = $row->status; 
              $array_data[$key]['id'] = $row->id; 
           } 
       
      return Datatables::of($array_data)
       ->addColumn('action', function ($array_data) {
          $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">  
           <a class="dropdown-item" href="fg_stock_confirmation_view/'.$array_data['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i>
         </a>';
            
         $edit_button .=' </ul>  </div>';

        return $edit_button;
      })
      ->rawColumns(['action'])
      ->make(true); 

      }	
     
    }
   
      public function view($id)
        {
            $get_data=DB::table('tbl_fg_header as riheader')
                ->select('riheader.*','bill_material.product_description','bill_material.bom_code','bill_material.bom_name', 'work_center.work_center_code', 'work_center.work_center_name','order_header.production_order')
                ->leftJoin('tbl_bills_material_header as bill_material', 'riheader.bom_id', '=', 'bill_material.id')
                ->leftJoin('tbl_production_order_header as order_header', 'riheader.production_id', '=', 'order_header.id')
                ->leftJoin('tbl_work_center_header as work_center', 'riheader.working_center_id', '=', 'work_center.id')
                ->where('riheader.id',$id)->first();

            $material =MaterialMasterModel::where('status', '=', 'active')->where('id', $get_data->product_description)->first();
            
            $confirm_details=DB::table('tbl_fg_details')
                  ->leftJoin('tbl_material_master', 'tbl_fg_details.product_id', '=', 'tbl_material_master.id')
                  ->leftJoin('tbl_unit_of_measurement', 'tbl_fg_details.uom_id', '=', 'tbl_unit_of_measurement.id')
                  ->select('tbl_fg_details.*','tbl_material_master.material_code','tbl_material_master.material_name', 'tbl_unit_of_measurement.unit_notation')
                  ->where('tbl_fg_details.header_id',$id)->get();
                
            return view('Stock_Management.fg_stock_confirmation_view',compact('get_data','material','confirm_details'));
        }

        public function approval($id)
         {
          $user_id=Session::get('user_id'); 
          $current = Carbon::now();
          $login_user = DB::table('tbl_user')
            ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
            ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
            ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
            'tbl_company.menu_id','tbl_user.company_id')
            ->where('tbl_user.id', '=', $user_id)
            ->first();
            DB::beginTransaction();
              try
               { 
               
                $company_details=Company_details();

                     $data=array(
                           'status'         => 'Approved',
                           'approved_date'  => $current,
                           'approved_by'    => $user_id,
                         );

                     $header=DB::table('tbl_fg_header')->where("id", $id)->update($data);

                     $get_data_details =DB::table('tbl_fg_details') 
                        ->leftJoin('tbl_material_master', 'tbl_fg_details.product_id', '=', 'tbl_material_master.id')
                        ->leftJoin('tbl_unit_of_measurement', 'tbl_fg_details.uom_id', '=', 'tbl_unit_of_measurement.id') 
                        ->select('tbl_fg_details.*','tbl_material_master.material_name','tbl_material_master.material_code',
                        'tbl_unit_of_measurement.unit_notation')
                        ->where('tbl_fg_details.header_id', '=', $id)
                        ->get();
                     
                     $final_array_finsh_good = []; 

                      if(count($get_data_details)>0)
                      {
                        
                        foreach($get_data_details as $key=> $details)
                         {
                            
                            $warehouse=DB::table('tbl_warehouse')->where('warehouse_type',0)->first();

                          
                            $material_gl_grs= DB::table('tbl_material_master')
                            ->leftJoin('tbl_type','tbl_material_master.material_types_id','=', 'tbl_type.id')
                            ->leftJoin('tbl_gl_master','tbl_type.gl_code','=', 'tbl_gl_master.gl_code')
                            ->select('tbl_material_master.id','tbl_material_master.uom_id', 'tbl_material_master.material_category_id', 
                            'tbl_material_master.material_types_id','tbl_type.gl_code','tbl_gl_master.id as gl_id')
                            ->where('tbl_material_master.id', '=', $details->product_id)
                            ->first();
      
                            $material_gl_stock_goods= DB::table('tbl_material_master')
                            ->leftJoin('tbl_type','tbl_material_master.material_types_id','=', 'tbl_type.id')
                            ->leftJoin('tbl_gl_master','tbl_type.gr_ir_gl','=', 'tbl_gl_master.gl_code')
                            ->select('tbl_material_master.id','tbl_material_master.uom_id',  'tbl_material_master.material_category_id', 
                            'tbl_material_master.material_types_id','tbl_gl_master.id as fg_gr_gl_id','tbl_type.gr_ir_gl',)
                            ->where('tbl_material_master.id','=',$details->product_id) 
                            ->first();
 
                            $moving_prices = DB::table('tbl_warehouse_stock')
                            ->select('tbl_warehouse_stock.warehouse_id','tbl_warehouse_stock.material_id','tbl_warehouse_stock.moving_average_price')
                            ->where('tbl_warehouse_stock.warehouse_id','=',$warehouse->id)
                            ->where('tbl_warehouse_stock.material_id','=',$details->product_id)
                            ->first();
                              
                            $materil_prices = DB::table('tbl_material_master') 
                            ->select('tbl_material_master.id','tbl_material_master.unit_price')
                            ->where('tbl_material_master.id','=',$details->product_id)
                            ->first();
                            if($company_details->moving_average_price=='1'){ 
                             
                                  if($moving_prices && $moving_prices->moving_average_price !=''){
                                    $current_moving_prices=$moving_prices->moving_average_price;
                                  }else{
                                    $current_moving_prices=$materil_prices->unit_price;
                                  }
                              
                            }else{
                              $current_moving_prices=$materil_prices->unit_price;
                            }
                             
                            if($company_details->moving_average_price=='1'){  
                              $data33=array(
                      
                                'gl_id' 	=> $material_gl_stock_goods->fg_gr_gl_id,
                                'credit'    => $current_moving_prices* $details->confirm_qty,
                                'debit'     => 0,
                                'mat_id'     => $details->product_id,
                                'mat_code'     => $details->material_code,
                              ); 
                             
                              $data43=array(
                      
                                'gl_id'    	=> $material_gl_grs->gl_id,
                                'debit'    	=> $current_moving_prices* $details->confirm_qty, 
                                'credit'   	=> 0,
                                'mat_id'     => $details->product_id,
                                'mat_code'     => $details->material_code,

                              );  
                             
                              array_push($final_array_finsh_good ,$data33,$data43);
                                            
                            }else{
                              $data33=array(
                      
                                'gl_id' 	=> $material_gl_stock_goods->fg_gr_gl_id,
                                'credit'    => $current_moving_prices* $details->confirm_qty,
                                'debit'     => 0,
                                'mat_id'     => $details->product_id,
                                'mat_code'     => $details->material_code,

                              ); 
                             
                              $data43=array(
                      
                                'gl_id'    	=> $material_gl_gr->gl_id,
                                'debit'    	=> $current_moving_prices* $details->confirm_qty, 
                                'credit'   	=> 0,
                                'mat_id'     => $details->product_id,
                                'mat_code'     => $details->material_code,

                              );  
                             
                              array_push($final_array_finsh_good ,$data33,$data43);
                              
                            }
                                
                                  
                                  
                                 




                            $stock = DB::table('tbl_warehouse_stock')
                              ->where('tbl_warehouse_stock.warehouse_id','=',$warehouse->id)
                              ->where('tbl_warehouse_stock.material_id','=',$details->product_id)
                              ->get();
                              $count=count($stock);

                                if($count>0)
                                 {
                                     
                                      // increamenting
                                        $query = DB::table('tbl_warehouse_stock')
                                        ->where('warehouse_id',$warehouse->id)
                                        ->where('material_id','=',$details->product_id); 
                                        $query->increment('qty',$details->confirm_qty);

                                        $moving_price = DB::table('tbl_warehouse_stock')
                                        ->where('warehouse_id', $warehouse->id)
                                        ->where('material_id','=',$details->product_id)->first();
                                      
                                        $materil_price = DB::table('tbl_material_master') 
                                        ->select('tbl_material_master.id','tbl_material_master.unit_price')
                                        ->where('tbl_material_master.id','=',$details->product_id)
                                        ->first(); 

                                          $current_inventory=round($materil_price->unit_price*$details->confirm_qty,2)+$moving_price->inventory_value;
                                          $current_moving_price=round($current_inventory/$moving_price->qty,2);
                                            
                                            if($company_details->moving_average_price=='1'){

                                            DB::table('tbl_material_master')
                                            ->where('tbl_material_master.id','=',$details->product_id)
                                            ->update(
                                              [
                                                'moving_average_price' => $current_moving_price,
                                                'inventory_value' => $current_inventory,
                                              ]);

                                              
                                              DB::table('tbl_warehouse_stock')
                                              ->where('warehouse_id', $warehouse->id)
                                              ->where('material_id','=',$details->product_id)
                                              ->update(
                                                [
                                                  'moving_average_price' => $current_moving_price,
                                                  'inventory_value' => $current_inventory,
                                                ]);
                                                                          
                                                $moving_average_prices=array(
                                                  'source'                 => 'FG Confirmation',
                                                  'is_opening_stock'       => '0',
                                                  'warehouse_id'           => $warehouse->id,
                                                  'item_id'                => $details->product_id,
                                                  'qty'                    => $details->confirm_qty,
                                                  'current_stock'          => $moving_price->qty,
                                                  'operation'              => 'increament',
                                                  'header_id'              => $header,
                                                  'standard_price'         => $materil_price->unit_price,
                                                  'last_moving_price'      => $moving_price->moving_average_price,
                                                  'current_moving_price'   => $current_moving_price,
                                                  'last_inventory_value'   => $moving_price->inventory_value,
                                                  'current_inventory_value'=> $current_inventory,
                                                  'date'                   => $current,
                                                  'created_at'             => $current,
                                                  );
                                  
                                                  DB::table('tbl_moving_average_price')->insert($moving_average_prices);		
                                            }
                                    
                                 }
                                 else{
                                        $mater=DB::table('tbl_material_master')->where('id',$details->product_id)->first();
                                      
                                          $data2=array(
                                              
                                              'material_id'             => $details->product_id,
                                              'batch_number'            => $details->batch_number,
                                              'manufacturing_date'      => $details->manufucturing_date,
                                              'expiry_date'             => $details->expiry_date,
                                              'qty'                     => $details->confirm_qty,
                                              'region'                  => $warehouse->region,
                                              'subregion'               => $warehouse->sub_region,
                                              'warehouse_id'            => $warehouse->company_warehouse,
                                              'material_category_id'    => $mater->material_category_id,
                                              'uom_id'                  => $mater->uom_id,
                                              'material_type'           => $mater->material_types_id,
                                              'company_id'              => $warehouse->company_id,
                                              'created_user'            => $user_id,
                                              
                                          );
            
                                          DB::table('tbl_warehouse_stock')->insert($data2);

                                 }
                               
                              } 
                           }
                           $get_data_in_popup_details_main = DB::table('tbl_fg_details') 
                           ->leftJoin('tbl_material_master', 'tbl_fg_details.product_id', '=', 'tbl_material_master.id')
                           ->leftJoin('tbl_unit_of_measurement', 'tbl_fg_details.uom_id', '=', 'tbl_unit_of_measurement.id') 
                           ->select('tbl_fg_details.id','tbl_fg_details.header_id','tbl_material_master.material_name','tbl_material_master.material_code',
                           'tbl_unit_of_measurement.unit_notation')
                           ->where('tbl_fg_details.header_id', '=', $id)
                           ->get(); // Removed ->all() here as it's unnecessary
                       $final_array = []; 
                       $header_ids = [];

                            foreach ($get_data_in_popup_details_main as $get_data_in_popup) {
                                $header_ids[] = $get_data_in_popup->id;
                            }

                            $get_details = DB::table('tbl_popup_material_details')
                                ->leftJoin('tbl_material_master', 'tbl_popup_material_details.material_id', '=', 'tbl_material_master.id')
                                ->select('tbl_popup_material_details.material_id', DB::raw('SUM(tbl_popup_material_details.qty) as total_qty'), 'tbl_material_master.material_code')
                                ->whereIn("tbl_popup_material_details.header_id", $header_ids)
                                ->groupBy("tbl_popup_material_details.material_id")
                                ->get();
                               // dd($get_details, $header_ids);
                       
                              
                             if (count($get_details)>0) {
                       
                                 foreach ($get_details as $key1=>$get_details_material) {
                                  $warehouse=DB::table('tbl_warehouse')->where('warehouse_type',0)->first();
                                
                                     $material_gl_gr= DB::table('tbl_material_master')
                                     ->leftJoin('tbl_type','tbl_material_master.material_types_id','=', 'tbl_type.id')
                                     ->leftJoin('tbl_gl_master','tbl_type.gl_code','=', 'tbl_gl_master.gl_code')
                                     ->select('tbl_material_master.id','tbl_material_master.uom_id', 'tbl_material_master.material_category_id', 
                                     'tbl_material_master.material_types_id','tbl_type.gl_code','tbl_gl_master.id as gl_id')
                                     ->where('tbl_material_master.id', '=', $get_details_material->material_id)
                                     ->get()->first();
               
                                     $material_gl_stock_good= DB::table('tbl_material_master')
                                     ->leftJoin('tbl_type','tbl_material_master.material_types_id','=', 'tbl_type.id')
                                     ->leftJoin('tbl_gl_master','tbl_type.gr_ir_gl','=', 'tbl_gl_master.gl_code')
                                     ->select('tbl_material_master.id','tbl_material_master.uom_id',  'tbl_material_master.material_category_id', 
                                     'tbl_material_master.material_types_id','tbl_gl_master.id as fg_gr_gl_id','tbl_type.gr_ir_gl',)
                                     ->where('tbl_material_master.id','=',$get_details_material->material_id) 
                                     ->get()->first();

                                     $moving_price = DB::table('tbl_warehouse_stock')
                                     ->select('tbl_warehouse_stock.warehouse_id','tbl_warehouse_stock.material_id','tbl_warehouse_stock.moving_average_price')
                                     ->where('tbl_warehouse_stock.warehouse_id','=',$warehouse->id)
                                     ->where('tbl_warehouse_stock.material_id','=',$get_details_material->material_id)
                                     ->get()->first();

                                     $materil_price = DB::table('tbl_material_master') 
                                     ->select('tbl_material_master.id','tbl_material_master.unit_price')
                                     ->where('tbl_material_master.id','=',$get_details_material->material_id)
                                     ->get()->first();
                                     if($company_details->moving_average_price=='1'){ 
                                      
                                       if($moving_prices && $moving_price->moving_average_price !=''){
                                         $current_moving_price=$moving_price->moving_average_price;
                                       }else{
                                         $current_moving_price=$materil_price->unit_price;
                                       }
                                     
                                     }else{
                                       $current_moving_price=$materil_price->unit_price;
                                     }
                                       
                                     $moving_average_prices=array(
                                       'source'                 => 'FG Confirmation',
                                       'is_opening_stock'       => '0',
                                       'warehouse_id'           => $warehouse->id,
                                       'item_id'                => $get_details_material->material_id,
                                       'qty'                    => $get_details_material->total_qty,
                                       'current_stock'          => $get_details_material->total_qty,
                                       'operation'              => 'decrement',
                                       'header_id'              => $get_data_in_popup->id,
                                       'standard_price'         => $materil_price->unit_price,
                                       'last_moving_price'      => null,
                                       'current_moving_price'   =>$current_moving_price,
                                       'last_inventory_value'   => null,
                                       'current_inventory_value'=> round($current_moving_price*$get_details_material->total_qty,2),
                                       'date'                   => $current,
                                       'created_at'             => $current,
                                       );
                                       DB::table('tbl_moving_average_price')->insert($moving_average_prices);
                             
                                     $data1=array(
                             
                                       'gl_id' 	=> $material_gl_stock_good->fg_gr_gl_id,
                                       'credit'    => $current_moving_price* $get_details_material->total_qty,
                                       'debit'     => 0,
                                       'mat_id'     => $get_details_material->material_id,
                                       'mat_codes'     => $get_details_material->material_code,

                                     ); 
                                    
                                     $data2=array(
                             
                                       'gl_id'    	=> $material_gl_gr->gl_id,
                                       'debit'    	=> $current_moving_price* $get_details_material->total_qty, 
                                       'credit'   	=> 0,
                                       'mat_id'     => $get_details_material->material_id,
                                       'mat_codes'     => $get_details_material->material_code,

                                     );  
                                    
                                     array_push($final_array ,$data2,$data1);

                               
                                    $stock1 = DB::table('tbl_warehouse_stock')
                                    ->where('tbl_warehouse_stock.warehouse_id','=',$warehouse->id)
                                    ->where('tbl_warehouse_stock.material_id','=',$get_details_material->material_id)
                                    ->get()->all(); 

                                   $count1=count($stock1);
                                  
                                     if($count1>0)
                                      {
                                         if($stock1[0]->qty >= $get_details_material->total_qty)
                                          { 
                                           // Decrement
                                             $query = DB::table('tbl_warehouse_stock')
                                             ->where('warehouse_id',$warehouse->id)
                                             ->where('material_id','=',$get_details_material->material_id); 
                                             $query->decrement('qty',$get_details_material->total_qty);
                                            
                                          }
                                         else
                                          {
                                             DB::rollback();
                                             return redirect()->back()->with('alertMessage', 'Oops!!!, Packaging Stock not available please contact user.');
                                                                                     
                                          }  
                                      }
                                      else{
                                         
                                              DB::rollback();
                                             return redirect()->back()->with('alertMessage', 'Oops!!!, Packaging Stock not available please contact user.');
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
                  if(in_array("22", $finace)){ 
                  $get_data = DB::table('tbl_fg_header')
                  ->where('tbl_fg_header.id', '=', $id)->first(); 

                  //finsh good finace start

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
                  $total_debit 	= 0;
                  $total_credit 	= 0;
                  $total_debitsf 	= 0;
                  $total_creditsf 	= 0;
                  $total_debitfinsh	=  0;
                  $total_creditfinsh =  0;

                  foreach($final_array_finsh_good as $k => $final_finsh){ 
                    $total_debitsf	+=  $final_finsh['debit'];
                    $total_creditsf	+=  $final_finsh['credit']; 
                  }
    
              //finance tbl j entery insert  
                $data6=array(
                'journal_code'      	=>	$last_codess,
                'journal_date'      	=>  $j_e_date,				 
                'currency'          	=> 	$login_user->currency_id,
                'company_id'        	=>  $login_user->company_id, 
                'total_dr'       		  =>  $total_debitsf, 
                'total_cr'          	=>  $total_creditsf,
                'created_at'        	=> 	$current,
                'entered_by'        	=> 	$user_id,
                'approved_by'     	  =>  $user_id, 
                'approved_date'			  =>  $j_e_date,
                'status'		          =>	'approved',
                'transaction_code'   	=> 	$get_data->fg_code,
                'transaction_id'			=>	$get_data->id,
                'transaction_source' 	=>	'FG Confirmation(Finish Good)', 
                ); 
                $header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
              
              //updated in credit tbl 
              DB::table('tbl_fg_header')
              ->where('id',$get_data->id)  
              ->update(['jv_id'          => $header, 
              'journal_entry_code'       => $last_codess,
              'journal_entry_date'       => $j_e_date]); 
            foreach($final_array_finsh_good as $k => $finalfinsh){
                  
              $data88=array( 
                'header_id'   	 	  =>  $header, 
                'gl_id'		 	 	      => 	$finalfinsh['gl_id'] ,
                'debit' 		 	      =>  $finalfinsh['debit'] ,
                'credit' 		 	      =>  $finalfinsh['credit'] , 
                'created_at'      	=>  $current,
                'cost_center_id'  	=> 	null,
                'is_approve' 		    =>  '1',
                'post_reference'  	=>  $finalfinsh['mat_code'] .'/'. $get_data->fg_code .'/'. $j_e_date .'/'. 'FG Confirmation(Finish Good)',
              ); 
               
            $total_debitfinsh	+=  $finalfinsh['debit'];
            $total_creditfinsh	+=  $finalfinsh['credit'];

              DB::table('tbl_journal_entry_details')->insert($data88);
            }
          if(("$total_debitfinsh")!=("$total_creditfinsh")){
            DB::rollback();
            return redirect(route('fg_stock_confirmation_list'))->with('alertMessage','FG not save because Debit and Credit value is not same!');	
        
          }
        //finsh good finace end
      
        //packaging finance start
        //gl master customer id get in data insert   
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
          $total_debit 	= 0;
          $total_credit 	= 0;
          $total_debits 	= 0;
          $total_credits 	= 0;

          foreach($final_array as $k => $final){ 
            $total_debits	+=  $final['debit'];
            $total_credits	+=  $final['credit']; 
          }
      
          //finance tbl j entery insert  
            $data6=array(
            'journal_code'      	=>	$last_codess,
            'journal_date'      	=>  $j_e_date,				 
            'currency'          	=> 	$login_user->currency_id,
            'company_id'        	=>  $login_user->company_id, 
            'total_dr'       		  =>  $total_debits, 
            'total_cr'          	=>  $total_credits,
            'created_at'        	=> 	$current,
            'entered_by'        	=> 	$user_id,
            'approved_by'     	  =>  $user_id, 
            'approved_date'			  =>  $j_e_date,
            'status'		          =>	'approved',
            'transaction_code'   	=> 	$get_data->fg_code,
            'transaction_id'			=>	$get_data->id,
            'transaction_source' 	=>	'FG Confirmation(Packaging Material)', 
            ); 
            $header =DB::table('tbl_journal_entry_header')->insertGetId($data6);   
          
            //updated in credit tbl 
            DB::table('tbl_fg_header')
            ->where('id',$get_data->id)  
            ->update(['jv_id'          => $header, 
            'journal_entry_code'       => $last_codess,
            'journal_entry_date'       => $j_e_date]); 
           //  dd($final_array);
            foreach($final_array as $k => $final){
             
              $data7=array( 
                'header_id'   	 	  =>  $header, 
                'gl_id'		 	 	      => 	$final['gl_id'] ,
                'debit' 		 	      =>  $final['debit'] ,
                'credit' 		      	=>  $final['credit'] , 
                'created_at'      	=>  $current,
                'cost_center_id'  	=> 	null,
                'is_approve' 		    =>  '1',
                'post_reference'  	=>  $final['mat_codes'] .'/'. $get_data->fg_code .'/'. $j_e_date .'/'. 'FG Confirmation(Packaging Material)',
              );
             
              $total_debit	+=  $final['debit'];
              $total_credit	+=  $final['credit'];
    
              DB::table('tbl_journal_entry_details')->insert($data7);
            }

            //packging finance end
            if(("$total_debit")==("$total_credit")){
              DB::commit();
            return redirect(route('fg_stock_confirmation_list'))->with('successMessage','FG Approved Successfully');
          
            }else{
            DB::rollback();
            return redirect(route('fg_stock_confirmation_list'))->with('alertMessage','FG not save because Debit and Credit value is not same!');			
            }     
  
            DB::commit();
            return redirect(route('fg_stock_confirmation_list'))->with('successMessage','FG Approved Successfully');
            
            }
            else{
            DB::commit();
              return redirect(route('fg_stock_confirmation_list'))->with('successMessage','FG Approved Successfully');  
            }
          }
          else
          {
            DB::rollback();
            return redirect(route('fg_stock_confirmation_list'))->with('alertMessage', 'The current date is NOT within the financial year'); 
      
          }
      //finance end

            DB::commit();
            return redirect(route('fg_stock_confirmation_list'))->with('successMessage','FG Approved Successfully');
            }
          catch (\Exception $exception)
          {
            
              DB::rollback();
              \Log::error($exception->getMessage()); // Log the exception message
              if ($exception->getCode() == 23000)
              {
                return redirect(route('fg_stock_confirmation_list'))->with('alertMessage', 'Please Reload The Page And Try Again'); 
              }
              else
              {
                return redirect(route('fg_stock_confirmation_list'))->with('alertMessage', 'Something Went Wrong Please Try Again: ' . $exception->getMessage());
              }
            
          }
          catch (\Throwable $exception)
          {
              DB::rollback();
              \Log::error($exception->getMessage()); // Log the exception message
              return redirect(route('fg_stock_confirmation_list'))->with('alertMessage', 'Something Went Wrong Please Try Again: ' . $exception->getMessage());
          }
     }
  
          public function get_material_popup_stock_data($id,$header_id)
           {
              
            $material12 =DB::table('tbl_popup_material_details')
              ->leftJoin('tbl_fg_details', 'tbl_popup_material_details.header_id', '=', 'tbl_fg_details.id')
              ->leftJoin('tbl_material_master', 'tbl_popup_material_details.material_id', '=', 'tbl_material_master.id')
              ->leftJoin('tbl_unit_of_measurement', 'tbl_popup_material_details.uom_id', '=', 'tbl_unit_of_measurement.id')
              ->select('tbl_popup_material_details.qty','tbl_unit_of_measurement.unit_notation','tbl_material_master.material_code','tbl_material_master.material_name')
              ->where('tbl_fg_details.product_id',$id)
              ->where('tbl_popup_material_details.header_id',$header_id)
              ->get();
   
              return response($material12);
      
           }
      }
