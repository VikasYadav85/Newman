<?php

namespace App\Http\Controllers;

use App\Models\AssetMasterModel;
use App\Models\AssetProcessModel;
use App\Models\AssetClassModel;
use App\Models\AssetsCategoryModel;
use App\Models\AssetDepreciationModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\Redirect;
class AssetPostsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()   
    {
         $asset = AssetClassModel::get();
        return view('Field_Services.asset_posts_list',compact('asset'));
        
    }
    
    public function get_asset_master_posts_data($id)
    {
          $asset = AssetMasterModel::whereIn('asset_class',explode(",",$id))->get();
           
          if ($asset->isEmpty()) {
            ?>
             <option value=""></option>
             <?php
           }
           else{
           ?>
             <option value=""></option>
             <option value="<?php echo $asset->pluck('id')->implode(',') ?>">Select All</option>
             <?php
             
              foreach($asset as $asset_data)
               {
                 ?>
                 <option value="<?php echo $asset_data->id ?>"><?php echo $asset_data->asset_code ?></option>
                 <?php
               }
       }
    }

    public function get_asset_posts_data($asset,$asset_master,$month_id)
    {
             $currentYear = date('Y');
              $asset_master = AssetProcessModel::with('assetmasterdata:id,asset_code,purchase_cost,asset_class,deprecation_start_date')
                ->select('tbl_asset_process.month','tbl_asset_process.preveous_net_book_value','tbl_asset_process.asset_id','tbl_asset_process.depreciation_apply','tbl_asset_process.solvage','tbl_asset_process.depreciation_percentage','tbl_asset_process.book_value','tbl_asset_process.depreciation_amount','tbl_asset_process.net_book_value')
                ->whereIn('tbl_asset_process.asset_id',explode(",",$asset_master))
                ->whereYear('tbl_asset_process.created_at', $currentYear)
                ->where('tbl_asset_process.month', $month_id)
                ->Where('tbl_asset_process.status','process')
                ->get();   
                 
              $html="";
              $html.="<table class='table table-bordered'>
                    <thead>
                     <tr>
                       <th>Asset</th>
                       <th>Depreciation Start Date</th>
                       <th>Depreciation Apply</th>
                       <th>Depreciation Method</th>
                       <th>Purchase Cost</th>
                       <th>Solvage</th>
                       <th>Netbook Value</th>
                       <th>Depreciation Value</th>
                     </tr>
                    </thead>
                    <tbody>
                   ";
                 foreach($asset_master as $key=> $asset_datas)
                  {
                         
                     $asset_data = AssetDepreciationModel::with('depreciationmethod')
                                ->where('asset_class_id',$asset_datas->assetmasterdata->asset_class)
                                ->get();     
                        
                    foreach($asset_data as $key1=> $asset_master_data)
                     {
                       $deprecation_start_date = isset($asset_datas->assetmasterdata->deprecation_start_date) ? date('d-m-Y', strtotime($asset_datas->assetmasterdata->deprecation_start_date)) : '';
                         $html .="
                         <tr>
                           <td>
                               <input class='form-control asset_master_id' type='hidden' name='asset_master_id' id='asset_master_id' value='".$asset_datas->asset_id."'><input class='form-control month_id' type='hidden' name='month_id' id='month_id' value='".$month_id."'>". $asset_datas->assetmasterdata->asset_code."
                                  </td> 
                            <td>
                             <input class='form-control deprecation_start_date' type='hidden' name='deprecation_start_date' id='deprecation_start_date' value='".$asset_datas->assetmasterdata->deprecation_start_date."'>". $deprecation_start_date."
                            </td>
                           <td>
                             <input class='form-control depreciaton_apply' type='hidden' name='depreciaton_apply' id='depreciaton_apply' value='".$asset_datas->depreciation_apply."'>
                              ".$asset_datas->depreciation_apply."
                           </td>
                           <td>
                             <input class='form-control depreciaton_method' type='hidden' name='depreciaton_method' id='depreciaton_method' value='".$asset_master_data->depreciationmethod->id."'>". $asset_master_data->depreciationmethod->description."
                           </td>
                           <td>
                             <input class='form-control purchase_cost' type='hidden' name='purchase_cost' id='purchase_cost' value='".$asset_datas->assetmasterdata->purchase_cost."'>".number_format($asset_datas->assetmasterdata->purchase_cost,2)."
                           </td>
                           <td>
                             <input class='form-control salvage' type='hidden' name='salvage' id='salvage' value='".$asset_datas->solvage."'>".number_format($asset_datas->solvage,2)."
                           </td>
                           <td>
                             <input class='form-control net_book_value' type='hidden' name='net_book_value' id='net_book_value' value='".$asset_datas->net_book_value."'><input class='form-control preveous_net_book_value' type='hidden' name='preveous_net_book_value' id='preveous_net_book_value' value='".$asset_datas->preveous_net_book_value."'><input class='form-control asset_class_id' type='hidden' name='asset_class_id' id='asset_class_id' value='".$asset_datas->assetmasterdata->asset_class."'>".number_format($asset_datas->net_book_value,2)."
                           </td>
                           <td>
                             <input class='form-control depreciaton_value' type='hidden' name='depreciaton_value' id='depreciaton_value' value='".$asset_datas->depreciation_percentage."'>".$asset_datas->depreciation_percentage."
                           </td>   
                         </tr>";   
                      }
 
                  }   
                  
               $html.="</tbody></table>";
               $table=['html'=>$html];
                 
               return response()->json($table);
            
         } 
 
     public function store(Request $request)
      {
            
              $deprecation_start_date   = explode(",",$request->deprecation_start_date);
              $purchase_cost            = explode(",",$request->purchase_cost);
              $salvage                  = explode(",",$request->salvage);
              $net_book_value           = explode(",",$request->net_book_value);
              $depreciaton_apply        = explode(",",$request->depreciaton_apply);
              $asset_class_id           = explode(",",$request->asset_class_id);
              $asset_master_id          = explode(",",$request->asset_master_id);
              $depreciaton_method       = explode(",",$request->depreciaton_method);
              $depreciaton_value_data   = explode(",",$request->depreciaton_value);
              $month_id                 = explode(",",$request->month_id);
              $preveous_net_book_value  = explode(",",$request->preveous_net_book_value);
           
          DB::beginTransaction();
          try {
                $currentMonth = date('m');
                $user_id=Session::get('user_id');
                $login_user = DB::table('tbl_user')
                  ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
                  ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
                  ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation','tbl_currency_type.id as currency_id',
                  'tbl_company.menu_id','tbl_user.company_id')
                  ->where('tbl_user.id', '=', $user_id)
                  ->first();
                   
                  $processed = DB::table("tbl_asset_process")
                    ->whereIn("tbl_asset_process.month", $month_id)
                    ->whereIn("tbl_asset_process.asset_id", $asset_master_id)
                    ->where("tbl_asset_process.status","process")
                    ->get();
                
                 if(!empty($processed)) 
                  {
                   
                  foreach($processed as $key=>$asset_class_id_data)
                  {
                  if($depreciaton_apply[$key]=='Monthly')
                   {
                      
                      $current_date=Carbon::now();
                       
                         $dataToInsert =array(
                              'updated_at'               => $current_date,
                              'status'                   => 'post',
                                
                         );
                           
                       AssetProcessModel::where("id", $asset_class_id_data->id)->update($dataToInsert);
                     
                       AssetMasterModel::where('id',$asset_master_id[$key])->update(['net_book_value'=> $net_book_value[$key],'preveous_net_book_value'=> $preveous_net_book_value[$key],'process_status'=> 'post']); 
                     
                    }
                  }
                }

                    DB::commit();
                    return ajax_response(true, [], "", "Asset Post Uploaded Successfully", $this->success, "");
                    
          } catch (\Exception $exception) {
                
              DB::rollback();
              return ajax_response(false, [], "", "Oops!!! Something went wrong, please try again", "", "");
          } catch (\Throwable $exception) {
             
              DB::rollback();
              return ajax_response(false, [], "", "Oops!!! Something went wrong, please try again", "", "");
          }
        
    }
}
