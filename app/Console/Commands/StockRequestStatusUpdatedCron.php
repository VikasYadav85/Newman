<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\GLMasterModel;   
use App\Models\OpeningBalanceFYModel;
use App\Models\FinancialYearModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Session;

class StockRequestStatusUpdatedCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stockrequest:stockrequestupdated';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $check_approval_pending =DB::table('tbl_route_salesmanload_header')
        ->select('id', 'status')
        ->whereIn('status', ['approved', 'pending']) 
        ->get();
         // dd($check_approval_pending);
               // $current = Carbon::now()->format('Y-m-d H:i:s');  
                   foreach($check_approval_pending as $check_status)
                      { 

                        if($check_status->status =='pending'){
                            DB::table('tbl_route_salesmanload_header')->where('tbl_route_salesmanload_header.id', $check_status->id)
                            ->update(["status"=>'deleted_load']);
                           }else{
                            if($check_status->status =='approved'){
                            $stock_reserve=DB::table('tbl_stock_reserve')
                            ->where('header_id', $check_status->id)
                            ->get()->all();
                            //'Deleted Load'
                            
                            if($stock_reserve){
                                    foreach($stock_reserve as $key => $n)
                                    {	
                                        
                                        $query = DB::table('tbl_warehouse_stock')
                                        ->where('warehouse_id', $stock_reserve[$key]->warehouse_id)
                                        ->where('material_id','=',$stock_reserve[$key]->item_id)
                                        ->get()->all();
                                        $count=count($query);

                                        if($count>0)
                                        {
                                            // incrementing main warehouse stock
                                            $query = DB::table('tbl_warehouse_stock')
                                            ->where('warehouse_id', $stock_reserve[$key]->warehouse_id)
                                            ->where('material_id','=',$stock_reserve[$key]->item_id); 
                                            $query->increment('qty',$stock_reserve[$key]->base_qty);
                                        } 
                                    } 
                                    DB::table('tbl_stock_reserve')
                                    ->where('header_id', $check_status->id)
                                    ->delete();
                                    DB::table('tbl_route_salesmanload_header')->where('tbl_route_salesmanload_header.id', $check_status->id)
                                      ->update(["status"=>'deleted_load']);
                                  }
                                }
                             }
                    }
         
      }
}
