<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetCategoryModel; 
use App\Models\AssignToLocationModel; 
use App\Models\AssetLocationModel;
use App\Models\AssetMasterModel;
use Illuminate\Support\Facades\DB;

class AssetByLocationReportController extends Controller
{
     public function index(){
            $location=AssetLocationModel::where('status','=','active')->get();
            $categary=AssetCategoryModel::where('status','=','active')->get();
            $all_location=array();
            $all_categary=array();
            foreach($location as $key=> $loc){

                $all_location[$key] = $loc->id; 
               }
         
          $locId=implode(",",$all_location);

          foreach($categary as $key=> $cat){

            $all_categary[$key] = $cat->id; 
		 
	      }
     
           $catId=implode(",",$all_categary);

        return view('Field_Services.asset_by_location_report_list',compact('location','categary','catId','locId'));

     } 

     public function get_data_asset_location($asset_location_id,$asset_category_id)
     {
              
               $query=DB::table('tbl_assign_to_location')
               ->select('tbl_assign_to_location.*','tbl_asset_master.supplier_id','tbl_asset_master.asset_category_id','tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_asset_master.serial_number','tbl_asset_master.model_number','tbl_asset_master.assigned_date','tbl_asset_master.manufacturer','tbl_asset_master.purchase_date','tbl_asset_master.purchase_cost','tbl_asset_master.deprecation_start_date','tbl_asset_master.accum_deprecation','tbl_asset_master.asset_life','tbl_asset_master.status','tbl_asset_location.asset_location_code','tbl_asset_location.location_name','tbl_asset_category.asset_category_code','tbl_asset_category.asset_category_name','tbl_supplier.supplier_code','tbl_supplier.supplier_name','tbl_employees.emp_name')
                 ->leftjoin('tbl_asset_location','tbl_assign_to_location.location','=','tbl_asset_location.id')
                 ->leftjoin('tbl_asset_master','tbl_assign_to_location.asset_id','=','tbl_asset_master.id')
                 ->leftjoin('tbl_asset_category','tbl_asset_master.asset_category_id','=','tbl_asset_category.id')
                 ->leftjoin('tbl_employees','tbl_assign_to_location.responsible_person','=','tbl_employees.id')
                 ->leftJoin('tbl_supplier','tbl_asset_master.supplier_id','=','tbl_supplier.id');
                 if($asset_location_id){
                    $query->whereIn('tbl_assign_to_location.location',explode(",",$asset_location_id));
                  }
                // ->whereIn('tbl_asset_master.asset_category_id',explode(",",$asset_category_id))
                $get_data=$query->get();
                // dd($get_data);
                //  $get_datasss=AssetMasterModel::select('tbl_asset_master.id','tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_asset_master.serial_number','tbl_asset_master.model_number','tbl_asset_master.assigned_date','tbl_asset_master.manufacturer','tbl_asset_master.purchase_date','tbl_asset_master.purchase_cost','tbl_asset_master.deprecation_start_date','tbl_asset_master.accum_deprecation','tbl_asset_master.asset_life','tbl_asset_master.status','tbl_asset_location.asset_location_code','tbl_asset_location.location_name','tbl_asset_category.asset_category_code','tbl_asset_category.asset_category_name','tbl_supplier.supplier_code','tbl_supplier.supplier_name')
                //  ->leftjoin('tbl_asset_location','tbl_asset_master.location','=','tbl_asset_location.id')
                //  ->leftjoin('tbl_asset_category','tbl_asset_master.asset_category_id','=','tbl_asset_category.id')
                //  ->leftJoin('tbl_supplier','tbl_asset_master.supplier_id','=','tbl_supplier.id')
                //  ->whereIn('tbl_asset_master.location',explode(",",$asset_location_id))
                //  ->whereIn('tbl_asset_master.asset_category_id',explode(",",$asset_category_id))
                //  ->get();
        // dd($get_data);
            // tbl_assign_to_location  AssignToLocationModel
             
             $html = '<table class="table table-striped table-bordered">';
             $html .= '<thead><tr>
                           
                            <th style="min-width: 60px;" >Count</th>
                            <th style="min-width: 105px;" >Asset Code</th>
                            <th style="min-width: 150px;">Asset Description</th>
                            <th style="min-width: 132px;">Asset Category</th>
                            <th style="min-width: 105px;">Serial No#</th>
                            <th style="min-width: 105px;">Model</th>
                            <th style="min-width: 105px;">Responsible Person</th>
                            <th style="min-width: 142px;">Allocation Date</th>
                            <th style="min-width: 132px;">Location Name</th>
                            <th style="min-width: 105px;">Status</th>
                           </tr></thead>';
             $html .= '<tbody>';
             
             $itemCount = 0;
             foreach ($get_data as $key=> $row) {
                   $serial_no=$key + 1;
                  $itemCount+= $row->purchase_cost;
                 $html .= '<tr>
                    
                     <td class="text-right">' .$serial_no. '</td> 
                     <td class="text-right">' . $row->asset_code . '</td> 
                     <td class="text-left">' . $row->asset_description. '</td> 
                     <td class="text-left">' . $row->asset_category_name . '</td> 
                     <td class="text-right">' . $row->serial_number . '</td> 
                     <td class="text-right">' . $row->model_number . '</td> 
                     <td class="text-right">' . $row->emp_name . '</td>';
                     if($row->assign_date==''){
                        $html .= ' <td style="text-align:right;">' .date("d-m-Y", strtotime($row->assign_date)) . '</td> ';
                        }else{
                          $html .= '  <td style="text-align:right;">' .date("d-m-Y", strtotime($row->assign_date))  . '</td> ';
                        }
                        $html .= '  <td class="text-right">' . $row->location_name . '</td> 
                     <td class="text-right">' . ucfirst($row->status) . '</td>  
                    
                 </tr>';
             }
             $html .= '<tr>
                      <th style="min-width: 155px; font-weight: bold;" class="font-weight-bold text-right" colspan="9">Total</th>
                      <th style="min-width: 105px; font-weight: bold;" class="font-weight-bold text-right">'.number_format($itemCount,2).'</th> 
                  </tr>';
             $html .= '</tbody>';
             $html .= '</table>';

             // return view('table', ['html' => $html]);
             $return['html'] = $html;
                   echo json_encode($return);die;

     }

}
