<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetClassModel;
use App\Models\AssetCategoryModel;
use App\Models\AssetMasterModel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AssetMasterReportExport;
use PDF;
use Carbon\Carbon; 
use Session;

class AssetMasterReportController extends Controller
{
     public function list()
      {
          $asset_class=AssetClassModel::where('status','=','active')->get();
          $asset_category=AssetCategoryModel::where('status','=','active')->get();
          $asset_master=AssetMasterModel::get();
          $all_asset_class=array();
          $all_categary=array();
          foreach($asset_class as $key=> $class){

            $all_asset_class[$key] = $class->id; 
           }
     
        $classId=implode(",",$all_asset_class);
        foreach($asset_category as $key=> $cat){
              $all_categary[$key] = $cat->id; 
 
         }
 
       $catId=implode(",",$all_categary);

        return view('Field_Services.asset_master_report_list',compact('asset_class','asset_category','asset_master','catId','classId'));

      } 
      public function asset_master_data($asset_class_id,$asset_category_id)
       {
              
           $asset_master=AssetMasterModel::whereIn('asset_category_id',explode(",",$asset_category_id))->whereIn('asset_class',explode(",",$asset_class_id))->get();
         
           if(count($asset_master)>0){
            foreach($asset_master as $subreg){
              
              $all_asset_master[] = $subreg->id;
            }
            $assetId=implode(",",$all_asset_master);
          }else{ 
            $assetId = 0;
          } 
          ?>

          	<?php if(count($asset_master) > 0){ ?>
			         <option  value="0" data-value="<?php echo $assetId ?>">Select All</option>
		        <?php } 
        foreach($asset_master as $asset_master_data)
          {
          ?> 
           
            <option value="<?php echo $asset_master_data->id ?>"  ><?php echo $asset_master_data->asset_code.' - '.ucfirst($asset_master_data->asset_description) ?></option>	
            <?php  	   	
          }

       }

       public function asset_master_status($asset_id)
       {
              
           $asset_master=AssetMasterModel::whereIn('id',explode(",",$asset_id))->get();
           
           if(count($asset_master)>0){
            foreach($asset_master as $subreg){
              
              $all_asset_master[] = $subreg->id;
            }
              $assetId=implode(",",$all_asset_master);
          }else{ 
              $assetId = 0;
          } 
          ?>

          	<?php if(count($asset_master) > 0){ ?>
			         <option  value="0" data-value="<?php echo $assetId ?>">Select All</option>
		        <?php } 
        foreach($asset_master as $asset_master_data)
          {
             
          ?> 
           
            <option value="<?php echo $asset_master_data->id ?>"  ><?php echo $asset_master_data->status ?></option>	
            <?php  	   	
          }

       }

       public function get_data_asset($asset_class_id,$asset_category_id,$asset_id,$asset_status_id)
               {          
                  $get_data=AssetMasterModel::select('tbl_asset_master.*','tbl_asset_master.id','tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_asset_master.serial_number','tbl_asset_master.model_number','tbl_asset_master.brand','tbl_asset_master.assigned_date','tbl_asset_master.manufacturer','tbl_asset_master.purchase_date','tbl_asset_master.purchase_cost','tbl_asset_master.deprecation_start_date','tbl_asset_master.accum_deprecation','tbl_asset_master.asset_life','tbl_asset_master.status','tbl_asset_class.asset_class_code','tbl_asset_class.asset_class_name','tbl_asset_category.asset_category_code','tbl_asset_category.asset_category_name','tbl_supplier.supplier_code','tbl_supplier.supplier_name')
                    ->leftjoin('tbl_asset_class','tbl_asset_master.asset_class','=','tbl_asset_class.id')
                    ->leftjoin('tbl_asset_category','tbl_asset_master.asset_category_id','=','tbl_asset_category.id')
                    ->leftJoin('tbl_supplier','tbl_asset_master.supplier_id','=','tbl_supplier.id')

                    ->whereIn('tbl_asset_master.asset_class',explode(",",$asset_class_id))
                    ->whereIn('tbl_asset_master.asset_category_id',explode(",",$asset_category_id))
                    ->whereIn('tbl_asset_master.id',explode(",",$asset_id))
                    ->whereIn('tbl_asset_master.id',explode(",",$asset_status_id))
                    ->get();
                // dd($get_data);
                
                $html = '<table class="table table-striped table-bordered">';
                $html .= '<thead><tr>
                              
                               <th style="min-width: 60px;" >Count</th>
                               <th style="min-width: 125px;" >Asset Code</th>
                               <th style="min-width: 250px;">Asset Description</th>
                               <th style="min-width: 135px;">Asset Class</th>
                               <th style="min-width: 152px;">Asset Category</th>
                               <th style="min-width: 135px;">Serial No.</th>
                               <th style="min-width: 135px;">Model</th>
                               <th style="min-width: 135px;">Brand</th>
                               <th style="min-width: 155px;">Manufacturer</th>
                               <th style="min-width: 155px;">Supplier</th>
                               <th style="min-width: 125px;">Purchase Date</th>
                               <th style="min-width: 125px;">Purchase Cost</th>
                               <th style="min-width: 140px;">End of Life Date</th>
                               <th style="min-width: 143px;">Acquisition Date</th>
                               <th style="min-width: 155px;">Asset Life (Month)</th>
                               <th style="min-width: 105px;">Status</th>
                              </tr></thead>';
                $html .= '<tbody>';
                
                $itemCount = 0;
                foreach ($get_data as $key=> $row) {
                      $serial_no=$key + 1;
                     $itemCount+=$row['purchase_cost'];
                    $html .= '<tr>
                       
                        <td style="text-align:right;">' .$serial_no. '</td> 
                        <td style="text-align:right;">' . $row['asset_code'] . '</td> 
                        <td style="text-align:left;">' . $row['asset_description'] . '</td> 
                        <td style="text-align:left;">' . $row['asset_class_name']. '</td> 
                        <td style="text-align:left;">' . $row['asset_category_name'] . '</td> 
                        <td style="text-align:left;">' . $row['serial_number'] . '</td> 
                        <td style="text-align:left;">' . $row['model_number'] . '</td> 
                        <td style="text-align:left;">' . $row['brand'] . '</td> 
                        <td style="text-align:left;">' . $row['manufacturer'] . '</td> 
                        <td style="text-align:left;">' . $row['supplier_name'] . '</td> ';
                        if($row['purchase_date']==''){
                          $html .= ' <td style="text-align:left;">' .$row['purchase_date'] . '</td> ';
                          }else{
                            $html .= '  <td style="text-align:left;">' .date("d-m-Y", strtotime($row['purchase_date']))  . '</td> ';
                          }
                        
                          $html .= '   <td style="text-align:right;">' . number_format($row['purchase_cost'],2) . '</td> ';
                        if($row['deprecation_start_date']==''){
                          $html .= ' <td style="text-align:left;">' .$row['deprecation_start_date'] . '</td> ';
                          }else{
                            $html .= '  <td style="text-align:left;">' .date("d-m-Y", strtotime($row['deprecation_start_date']))  . '</td> ';
                          }
                        
                      if($row['aquisition_date']==''){
                        $html .= ' <td style="text-align:left;">' .$row['aquisition_date'] . '</td> ';
                        }else{
                          $html .= '  <td style="text-align:left;">' .date("d-m-Y", strtotime($row['aquisition_date']))  . '</td> ';
                        }
                     $html .= '   <td style="text-align:left;">' . $row['asset_life'] . '</td> 
                        <td style="text-align:left;">' . ucfirst($row['status']) . '</td>  
                       
                    </tr>';
                }
                $html .= '<tr>
                         <th style="min-width: 155px; font-weight: bold;" class="font-weight-bold text-right" colspan="15">Total</th>
                         <th style="min-width: 105px; font-weight: bold;" class="font-weight-bold text-right">'.number_format($itemCount,2).'</th> 
                     </tr>';
                $html .= '</tbody>';
                $html .= '</table>';

                // return view('table', ['html' => $html]);
                $return['html'] = $html;
			          echo json_encode($return);die;

        }

        public function asset_master_pdf(Request $request){
          //  dd($request);
          $get_data=AssetMasterModel::select('tbl_asset_master.*','tbl_asset_master.id','tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_asset_master.serial_number','tbl_asset_master.model_number','tbl_asset_master.brand','tbl_asset_master.assigned_date','tbl_asset_master.manufacturer','tbl_asset_master.purchase_date','tbl_asset_master.purchase_cost','tbl_asset_master.deprecation_start_date','tbl_asset_master.accum_deprecation','tbl_asset_master.asset_life','tbl_asset_master.status','tbl_asset_class.asset_class_code','tbl_asset_class.asset_class_name','tbl_asset_category.asset_category_code','tbl_asset_category.asset_category_name','tbl_supplier.supplier_code','tbl_supplier.supplier_name')
          ->leftjoin('tbl_asset_class','tbl_asset_master.asset_class','=','tbl_asset_class.id')
          ->leftjoin('tbl_asset_category','tbl_asset_master.asset_category_id','=','tbl_asset_category.id')
          ->leftJoin('tbl_supplier','tbl_asset_master.supplier_id','=','tbl_supplier.id')

          ->whereIn('tbl_asset_master.asset_class',explode(",",$request->asset_class2))
          ->whereIn('tbl_asset_master.asset_category_id',explode(",",$request->asset_category2))
          ->whereIn('tbl_asset_master.id',explode(",",$request->asset_id2))
          ->whereIn('tbl_asset_master.id',explode(",",$request->asset_status_id2))
          ->get();
      // dd($get_data);
           $company_details = DB::table('tbl_company')
             ->select('tbl_company.company_name')->where('tbl_company.id',Session::get('company_id'))->first();
           // return view('export.pdf.asset_master_pdf',compact('get_data','company_details'));
            $pdf=PDF::loadView('export.pdf.asset_master_pdf',compact('get_data','company_details')) ->setPaper('letter', 'landscape');
           // dd($pdf);
            return $pdf->download('asset_master.pdf'); 
            // PDF::loadView('invoice')
            // ->setPaper('letter', 'landscape')
            // ->save(public_path('invoice.pdf'));
        }

        public function asset_master_export(Request $request)
	        { 
          return Excel::download(new AssetMasterReportExport($request->asset_class1,$request->asset_category1,$request->asset_id1,$request->asset_status_id1), 'asset_master_report.xlsx'); 
	       }
}
