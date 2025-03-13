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
class AssetProcessController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()   
    {
         $asset = AssetClassModel::get();
        return view('Field_Services.asset_process_list',compact('asset'));
        
    }
    
    public function get_asset_master_data($id)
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

    public function get_asset_process_data($asset,$asset_master,$month_id)
    {  
             
              $asset_master = AssetMasterModel::select('tbl_asset_master.id','tbl_asset_master.asset_code','tbl_asset_master.asset_class','tbl_asset_master.purchase_cost','tbl_asset_master.deprecation_start_date','tbl_asset_master.salvage','tbl_asset_master.net_book_value')
                      ->leftJoin('tbl_asset_process', function($join) use ($month_id) {
                      $join->on('tbl_asset_master.id', '=', 'tbl_asset_process.asset_id')
                          ->where('tbl_asset_process.month', $month_id);
                      })
                      ->whereIn('tbl_asset_master.id',explode(",",$asset_master))
                      ->whereNotExists(function ($query) {
                        $query->select(DB::raw(1))
                            ->from('tbl_asset_process as pa')
                            ->whereColumn('pa.id', 'tbl_asset_process.id')
                            ->where('pa.status', 'post');
                        })
                        ->where(function ($query) {
                            $query->whereNull('tbl_asset_process.status')
                            ->orWhere('tbl_asset_process.status','process');
                        })
                      ->whereNotNull('tbl_asset_master.deprecation_start_date')
                      ->where('tbl_asset_master.status','!=','Disposed')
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
                         
                     $asset_data = AssetDepreciationModel::with('depreciationmethod')->where('asset_class_id',$asset_datas->asset_class)
                         ->get(); 
                    
                    foreach($asset_data as $key1=> $asset_master_data)
                     {
                       $deprecation_start_date = isset($asset_datas->deprecation_start_date) ? date('d-m-Y', strtotime($asset_datas->deprecation_start_date)) : '';
                         $html .="
                         <tr>
                           <td>
                               <input class='form-control asset_master_id' type='hidden' name='asset_master_id' id='asset_master_id' value='".$asset_datas->id."'><input class='form-control month_id' type='hidden' name='month_id' id='month_id' value='".$month_id."'>". $asset_datas->asset_code."
                                  </td>
                            <td>
                             <input class='form-control deprecation_start_date' type='hidden' name='deprecation_start_date' id='deprecation_start_date' value='".$asset_datas->deprecation_start_date."'>". $deprecation_start_date."
                            </td>
                           <td>
                             <input class='form-control depreciaton_apply' type='hidden' name='depreciaton_apply' id='depreciaton_apply' value='".$asset_master_data->depreciaton_apply."'>
                              ".$asset_master_data->depreciaton_apply."
                           </td>
                           <td>
                             <input class='form-control depreciaton_method' type='hidden' name='depreciaton_method' id='depreciaton_method' value='".$asset_master_data->depreciationmethod->id."'>". $asset_master_data->depreciationmethod->description."
                           </td>
                           <td>
                             <input class='form-control purchase_cost' type='hidden' name='purchase_cost' id='purchase_cost' value='".$asset_datas->purchase_cost."'>".number_format($asset_datas->purchase_cost,2)."
                           </td>
                           <td>
                             <input class='form-control salvage' type='hidden' name='salvage' id='salvage' value='".$asset_datas->salvage."'>".number_format($asset_datas->salvage,2)."
                           </td>
                           <td>
                             <input class='form-control net_book_value' type='hidden' name='net_book_value' id='net_book_value' value='".$asset_datas->net_book_value."'><input class='form-control asset_class_id' type='hidden' name='asset_class_id' id='asset_class_id' value='".$asset_datas->asset_class."'>".number_format($asset_datas->net_book_value,2)."
                           </td>
                           <td>
                             <input class='form-control depreciaton_value' type='hidden' name='depreciaton_value' id='depreciaton_value' value='".$asset_master_data->depreciaton_value."'>".$asset_master_data->depreciaton_value."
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
           
          DB::beginTransaction();
          try {
                 $todate=Carbon::now();

                $currentMonth = date('m');
                $currentYear = date('Y');
                $currentMonth12 = ltrim($currentMonth, '0');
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
                    ->where("tbl_asset_process.status",'=','process')
                    ->get();
                    $asset_master_data=[];
                   if(!empty(array_filter($asset_master_id, 'strlen'))) 
                    {
                     $asset_master_data = array_diff($asset_master_id, $processed->pluck('asset_id')->toArray());
                    }  
                    $uniquemonth = array_unique($month_id);
                  
               if($currentYear && $uniquemonth[0] <= $currentMonth12)
                {
                 if(!empty($asset_master_data)) 
                  {
                    
                      $curreent_days1 = cal_days_in_month(CAL_GREGORIAN, $currentMonth12, $currentYear);
                      $select_days1 = cal_days_in_month(CAL_GREGORIAN, $uniquemonth[0], $currentYear);

                  if($select_days1 <=$curreent_days1) 
                   {
                  foreach($asset_master_data as $key=>$asset_class_id_data)
                  {
                  if($depreciaton_apply[$key]=='Monthly')
                   {
                      $month=$month_id[$key];
                      $year = date('Y');
                      $num_days1 = cal_days_in_month(CAL_GREGORIAN, $month, $year);
 
                          $net_book_value_data  = isset($net_book_value[$key]) ? intval($net_book_value[$key]) : 0;
                          $depreciaton_values   = isset($depreciaton_value_data[$key]) ? intval($depreciaton_value_data[$key]) : 0;
                          $depreciation_per_day = $net_book_value_data * $depreciaton_values / (100 * 365);
                          $current_month        = $num_days1 * $depreciation_per_day;
                          $net_book_valuess     = $net_book_value_data - $current_month;

                         $dataToInsert =array(
                              'book_value'               => $net_book_value_data,
                              'depreciation_amount'      => $current_month,
                              'net_book_value'           => $net_book_valuess,
                              'asset_id'                 => $asset_master_id[$key],
                              'depreciation_apply'       => $depreciaton_apply[$key],
                              'solvage'                  => $salvage[$key],
                              'depreciation_percentage'  => $depreciaton_values,
                              'preveous_net_book_value'  => $net_book_value_data,
                              'company_id'               => $login_user->company_id,
                              'created_user'             => $user_id,
                              'created_at'               => $todate,
                              'month'                    => $month_id[$key],
                                
                         );
                           
                       AssetProcessModel::insertGetId($dataToInsert);
                       
                    }
                  }

                    DB::commit();
                    return ajax_response(true, [], "", "Asset Process Uploaded Successfully", $this->success, "");
                }
                else{
                  DB::rollback();
                  return ajax_response(false, [], "", "Unable To Process Of This Month",'',"");
                } 
                  }
                 
                else{
                  
                  $asset_master = AssetProcessModel::whereIn('month', $month_id)
                    ->whereIn('asset_id', $asset_master_id)
                      ->whereNotExists(function ($query) {
                          $query->select(DB::raw(1))
                              ->from('tbl_asset_process as pa')
                              ->whereColumn('pa.id', 'tbl_asset_process.id')
                              ->where('pa.status', 'post');
                      })
                      ->where(function ($query) {
                          $query->whereNull('tbl_asset_process.status')
                          ->orWhere('tbl_asset_process.status','process');
                      })
                      ->get();  
               
              if($asset_master->isNotEmpty())
               {   
  
                $recordsToUpdate12 = $asset_master->filter(function ($record1) use ($asset_master_id) {
                    return in_array($record1->asset_id, $asset_master_id);
                });
                 
              if(count($recordsToUpdate12) > 0)
               {
                $curreent_days1 = cal_days_in_month(CAL_GREGORIAN, $currentMonth12, $currentYear);
                $select_days1 = cal_days_in_month(CAL_GREGORIAN, $uniquemonth[0], $currentYear);

                if($select_days1 <=$curreent_days1) 
                {

               foreach($recordsToUpdate12 as $key=>$asset_class_id_data)
                {

                  if($depreciaton_apply[$key]=='Monthly')
                   {
                      $month=$month_id[$key];
                 
                      $year = date('Y');
                      $num_days1 = cal_days_in_month(CAL_GREGORIAN, $month, $year);
 
                          $net_book_value_data  = isset($net_book_value[$key]) ? intval($net_book_value[$key]) : 0;
                          $depreciaton_values   = isset($depreciaton_value_data[$key]) ? intval($depreciaton_value_data[$key]) : 0;
                          $depreciation_per_day = $net_book_value_data * $depreciaton_values / (100 * 365);
                          $current_month        = $num_days1 * $depreciation_per_day;
                          $net_book_valuess     = $net_book_value_data - $current_month;

                         $dataToInsert =array(
                              'book_value'               => $net_book_value_data,
                              'depreciation_amount'      => $current_month,
                              'net_book_value'           => $net_book_valuess,
                              'asset_id'                 => $asset_master_id[$key],
                              'depreciation_apply'       => $depreciaton_apply[$key],
                              'solvage'                  => $salvage[$key],
                              'depreciation_percentage'  => $depreciaton_values,
                              'preveous_net_book_value'  => $net_book_value_data,
                              'company_id'               => $login_user->company_id,
                              'created_user'             => $user_id,
                              'updated_at'               => $todate,
                              'month'                    => $month_id[$key],
                                
                         );
                           
                       AssetProcessModel::where("id", $asset_class_id_data->id)->update($dataToInsert);
                      
                 }
               }
              }
                 DB::commit();
                 return ajax_response(true, [], "", "Asset Process Uploaded Successfully", $this->success, "");
              }
              else{
                DB::rollback();
                return ajax_response(false, [], "", "Unable To Process Of This Month",'',"");
              } 
             }
             else
             {
                   DB::rollback();
                   return ajax_response(false, [], "", "Asset Process Of This Month Already Posted",'',"");
             }
            }
          }
          else{
            DB::rollback();
            return ajax_response(false, [], "", "Future Month Not Allowed", "", "");
          }
             
          } catch (\Exception $exception) {
                
              DB::rollback();
              return ajax_response(false, [], "", "Oops!!! Something went wrong, please try again", "", "");
          } catch (\Throwable $exception) {
             
              DB::rollback();
              return ajax_response(false, [], "", "Oops!!! Something went wrong, please try again", "", "");
          }
        
    }
}
