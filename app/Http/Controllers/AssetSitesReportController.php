<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetCategoryModel; 
use App\Models\SitesModels;
use App\Models\AssetLocationModel;
use App\Models\EmployeesModel; 
use App\Models\AssetMasterModel;

class AssetSitesReportController extends Controller
{
     public function index(){
            $site=SitesModels::where('status','=','active')->get();
            $categary=AssetCategoryModel::where('status','=','active')->get();
            $all_site=array();
            $all_categary=array();
            foreach($site as $key=> $loc){

                $all_site[$key] = $loc->id; 
               }
         
          $locId=implode(",",$all_site);

          foreach($categary as $key=> $cat){

            $all_categary[$key] = $cat->id; 
		 
	      }
     
           $catId=implode(",",$all_categary);

        return view('Field_Services.asset_sites_report_list',compact('site','categary','catId','locId'));

     } 

     public function get_data_sites($asset_location_id,$asset_category_id)
     {
              
               $get_data=AssetMasterModel::select('tbl_asset_master.id','tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_asset_master.serial_number','tbl_asset_master.assigned_date','tbl_asset_master.brand','tbl_asset_master.manufacturer','tbl_asset_master.purchase_date','tbl_asset_master.purchase_cost','tbl_asset_master.deprecation_start_date','tbl_asset_master.accum_deprecation','tbl_asset_master.asset_life','tbl_asset_master.status','tbl_sites.site_name','tbl_asset_category.asset_category_code','tbl_asset_location.location_name','tbl_asset_category.asset_category_name','tbl_supplier.supplier_code','tbl_supplier.supplier_name')
                 ->leftjoin('tbl_sites','tbl_asset_master.site','=','tbl_sites.id')
                 ->leftjoin('tbl_asset_location','tbl_asset_master.location','=','tbl_asset_location.id')
                 ->leftjoin('tbl_asset_category','tbl_asset_master.asset_category_id','=','tbl_asset_category.id')
                 ->leftJoin('tbl_supplier','tbl_asset_master.supplier_id','=','tbl_supplier.id')
                 ->whereIn('tbl_asset_master.site',explode(",",$asset_location_id))
                 ->whereIn('tbl_asset_master.asset_category_id',explode(",",$asset_category_id))
                 ->get();

          
             
             $html = '<table class="table table-striped table-bordered">';
             $html .= '<thead><tr>
                           
                            <th style="min-width: 60px;" >Count</th>
                            <th style="min-width: 105px;" >Asset Code</th>
                            <th style="min-width: 190px;">Asset Description</th>
                            <th style="min-width: 182px;">Asset Category</th>
                            <th style="min-width: 105px;">Serial No#</th> 
                            <th style="min-width: 142px;">Allocation Date</th>
                            <th style="min-width: 190px;">Site Name</th>
                            <th style="min-width: 105px;">Status</th>
                           </tr></thead>';
             $html .= '<tbody>';
             
             $itemCount = 0;
             foreach ($get_data as $key=> $row) {
                   $serial_no=$key + 1;
                  $itemCount+=$row['purchase_cost'];
                 $html .= '<tr>
                    
                     <td class="text-right">' .$serial_no. '</td> 
                     <td class="text-right">' . $row['asset_code'] . '</td> 
                     <td class="text-left">' . $row['asset_description'] . '</td> 
                     <td class="text-left">' . $row['asset_category_name'] . '</td> 
                     <td class="text-right">' . $row['serial_number'] . '</td> '; 
                     if($row['assigned_date']==''){
                        $html .= ' <td style="text-align:right;">' .date("d-m-Y", strtotime($row['assigned_date'])) . '</td> ';
                        }else{
                          $html .= '  <td style="text-align:right;">' .date("d-m-Y", strtotime($row['assigned_date']))  . '</td> ';
                        }
                        $html .= ' 
                     <td class="text-right">' . $row['site_name'] . '</td> 
                     <td class="text-right">' . ucfirst($row['status']) . '</td>  
                    
                 </tr>';
             }
             $html .= '<tr>
                      <th style="min-width: 155px; font-weight: bold;" class="font-weight-bold text-right" colspan="7">Total</th>
                      <th style="min-width: 105px; font-weight: bold;" class="font-weight-bold text-right">'.number_format($itemCount,2).'</th> 
                  </tr>';
             $html .= '</tbody>';
             $html .= '</table>';

             // return view('table', ['html' => $html]);
             $return['html'] = $html;
                   echo json_encode($return);die;

     }

}
