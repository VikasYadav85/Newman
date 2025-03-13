<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\StockLedgerReportModel;
use App\Models\WarehouseStockModel;
use Carbon\Carbon;
 

class StockLedgerReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stock:ledgerreport'; 

	
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This is inset in table';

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
		
	 $current = Carbon::now();
	    $ware_stocks= DB::table('tbl_warehouse_stock')
        ->leftjoin('tbl_warehouse','tbl_warehouse_stock.warehouse_id','=','tbl_warehouse.id')  
        ->leftjoin('tbl_material_master','tbl_warehouse_stock.material_id','=','tbl_material_master.id')  
		->select('tbl_warehouse_stock.warehouse_id',
		'tbl_warehouse_stock.id',
		'tbl_warehouse.warehouse_name',
		'tbl_warehouse.id as wid',
		'tbl_warehouse.distributor as distributor_id',
		'tbl_material_master.unit_price',
		'tbl_warehouse_stock.*') 
        ->get()->all();
		 
		 $final = array();
		 
	     foreach($ware_stocks  as $key =>$w_idss){ 
		      $final[$w_idss->wid]['warehuse'] = $w_idss->wid;
		      $final[$w_idss->wid]['material_ids'][$key]  = $w_idss->material_id;
		      $final[$w_idss->wid]['unit_prices'][$key]  = $w_idss->unit_price;
		      $final[$w_idss->wid]['material_stocks'][$key]  = $w_idss->qty;
		      $final[$w_idss->wid]['region_ids']  = $w_idss->region;
		      $final[$w_idss->wid]['subregion_ids']  = $w_idss->subregion;
			    $final[$w_idss->wid]['distributors']  = $w_idss->distributor_id;
		      $final[$w_idss->wid]['material_types'][$key]  = $w_idss->material_type;
		      $final[$w_idss->wid]['material_groups'][$key]  = $w_idss->material_category_id;
		      $final[$w_idss->wid]['uom'][$key]  = $w_idss->uom_id;
		    //  $final[$w_idss->wid]['stock_price_total'][$key]  = $w_idss->material_category_id;
		    //  $final[$w_idss->wid]['total_price_d'][$key]  = $w_idss->material_category_id;
		  
		 }
		  
	         
		  foreach($final as $key =>$header){ 
		   
		
			  $data2=array( 
             'stock_price' => null,  
			 'warehouse_id' =>  $header['warehuse'],
			 'region_id' => $header['region_ids'],
			 'subregion_id' => $header['subregion_ids'],      
			 'distributors_id' => $header['distributors'],      
			  'created_at' => $current, 
          );   
	   $header_id =DB::table('tbl_stock_ledger_header')->insertGetId($data2); 
	   
		  
			$total = 0;
			  foreach($header['material_ids'] as $key => $details) 
			    {  
				  $subtotals = $header['material_stocks'][$key] * $header['unit_prices'][$key];
				  $total += $subtotals;
			      			
			    $data3=array( 
					  'material_id' => $header['material_ids'][$key],
					     
						'header_id'     => $header_id, 
					 'material_type'           => $header['material_types'][$key],
					 'material_group'   => $header['material_groups'][$key],
					 'total_price'           => $subtotals,
					 'material_stock'         => $header['material_stocks'][$key],
					 'unite_price'      => $header['unit_prices'][$key],
					 'uom_id'      => $header['uom'][$key],
					 'created_at' => $current,	   			 
					 );		 
	             DB::table('tbl_stock_ledger_details')->insert($data3);
				

		       }


				DB::table('tbl_stock_ledger_header')
				->where('warehouse_id', $header['warehuse'])
				->where('id',$header_id)
				->update([
				'stock_price' => $total  
				]); 
				  
				  

		   }   
			 
      }
}