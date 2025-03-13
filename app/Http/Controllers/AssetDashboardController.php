<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetClassModel;
use App\Models\AssetCategoryModel;
use App\Models\AssetMasterModel;
use App\Models\SendforRepairModel;

use Illuminate\Support\Facades\DB;

class AssetDashboardController extends Controller
{
     public function index(){

          $asset_total= AssetMasterModel::select(DB::raw('count(id) AS id'))->get()->first();
          $asset_value= AssetMasterModel::select(DB::raw('sum(purchase_cost) AS purchase_cost'))->get()->first();
          $asset_net_book= AssetMasterModel::select(DB::raw('sum(net_book_value) AS net_book_value'))->get()->first();
          $send_for_repaire= SendforRepairModel::select(DB::raw('sum(repair_cost) AS repair_cost'))->get()->first();
          
          $asset_class= AssetMasterModel::select(DB::raw('count(tbl_asset_class.id) AS id'),DB::raw('sum(tbl_asset_master.purchase_cost) AS purchase_cost'),'tbl_asset_class.asset_class_name')
          ->leftjoin('tbl_asset_class','tbl_asset_master.asset_class','=','tbl_asset_class.id')
          ->groupBy('tbl_asset_class.id')
          ->get();
  
          $chartData = [];
          foreach ($asset_class as $item) {
              $chartData[] = ['xArray' => $item->asset_class_name, 'valueArray' => $item->purchase_cost ,'yArray' => $item->id];
          }

          $asset_categ= AssetMasterModel::select(DB::raw('count(tbl_assets_category.id) AS id'),DB::raw('sum(tbl_asset_master.purchase_cost) AS purchase_cost'),'tbl_assets_category.category_name')
          ->leftjoin('tbl_assets_category','tbl_asset_master.asset_category_id','=','tbl_assets_category.id')
          ->groupBy('tbl_assets_category.id')
          ->get();
     
          $categchartData1 = [];
          foreach ($asset_categ as $catgery) {
              $categchartData1[] = ['xArray' => $catgery->category_name, 'valueArray' => $catgery->purchase_cost ,'yArray' => $catgery->id];
          }
         
           
        return view('Dashboard.asset_dashboard',compact('asset_total','asset_value','asset_net_book','send_for_repaire','chartData','categchartData1'));
     } 
 
}
