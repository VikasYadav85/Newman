<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AssetReservationModels;
use App\Models\AssetMasterModel;
use App\Models\AssetCategoryModel; 
use App\Models\SitesModels;
use App\Models\AssetLocationModel;
use App\Models\EmployeesModel;
use App\Models\CustomerModel;
use App\Models\CheckOutModel;

class AssetCheckOutReportController extends Controller
{
    public function index(){
        
        return view('Field_Services.asset_by_check_out_report_list');
    }

    public function get_assign_name($id){

               if($id==1){
                $site = SitesModels::where('status','=','active')->OrderBy('id','desc')->get(); 
                
                if(count($site)>0){
                    foreach($site as $sitereg){
                        
                        $all_site[] = $sitereg->id;
                    }
                    $siteId=implode(",",$all_site);
                  }else{
        
                    $siteId = 0;
                   }

                   ?>
		 
                   <?php if(count($site) > 0){ ?>
                       <option  value="0" data-value="<?php echo $siteId ?>">Select All</option>
                   <?php } 
               foreach($site as $site_data)
                 {
                   ?>
                   <option value="<?php echo $site_data->id ?>"><?php echo $site_data->site_code." - ".$site_data->site_name; ?></option>	
                   <?php		
                 }

               }
               if($id==2){
                $employee = EmployeesModel::where('status','=','active')->OrderBy('id','desc')->get();
               
                if(count($employee)>0){
                    foreach($employee as $employeereg){
                        
                        $all_employee[] = $employeereg->id;
                    }
                    $employeeId=implode(",",$all_employee);
                  }else{
        
                    $employeeId = 0;
                   }

                   ?>
		 
                   <?php if(count($employee) > 0){ ?>
                       <option  value="0" data-value="<?php echo $employeeId ?>">Select All</option>
                   <?php } 
                foreach($employee as $employee_data)
                {
                    ?>
                    <option value="<?php echo $employee_data->id ?>"><?php echo $employee_data->emp_code." - ".$employee_data->emp_name; ?></option>	
                    <?php		
                }

               }
               if($id==3){
                $customer = CustomerModel::where('tbl_customer.customer_type',1)->where('status','=','active')->OrderBy('id','desc')->get();
                
                if(count($customer)>0){
                    foreach($customer as $customerreg){
                        
                        $all_customer[] = $customerreg->id;
                    }
                    $customerId=implode(",",$all_customer);
                  }else{
        
                    $customerId = 0;
                   }

                ?>
		 
                <?php if(count($customer) > 0){ ?>
                    <option  value="0" data-value="<?php echo $customerId ?>">Select All</option>
                <?php } 
                foreach($customer as $customer_data)
                  {
                    ?>
                    <option value="<?php echo $customer_data->id ?>"><?php echo $customer_data->customer_code." - ".$customer_data->customer_name; ?></option>	
                    <?php		
                  }
               }
 
    }

    public function get_all_reservation_data(Request $request,$assigned_to_id){
                    
 
                    $query=CheckOutModel::select('tbl_check_out.check_out_date','tbl_check_out.resev_return_date','tbl_check_out.usage_id','tbl_asset_master.id','tbl_asset_master.asset_code','tbl_asset_master.asset_description','tbl_asset_master.serial_number','tbl_asset_master.assigned_date','tbl_asset_category.asset_category_code','tbl_asset_category.asset_category_name','tbl_employees.emp_name','tbl_sites.site_name','tbl_customer.customer_name','emp_checkout_to.emp_name as emp_checkout_name')
                     ->leftjoin('tbl_employees as emp_checkout_to','tbl_check_out.employee_check_out_to_id','=','emp_checkout_to.id')
                     ->leftjoin('tbl_asset_master','tbl_check_out.asset_name','=','tbl_asset_master.id')
                     ->leftjoin('tbl_employees','tbl_check_out.employee_id','=','tbl_employees.id')
                     ->leftjoin('tbl_sites','tbl_check_out.site_id','=','tbl_sites.id')
                     ->leftjoin('tbl_customer','tbl_check_out.customer_id','=','tbl_customer.id')
                     ->leftjoin('tbl_asset_category','tbl_asset_master.asset_category_id','=','tbl_asset_category.id');

                    if($assigned_to_id==1){
                        $query->whereIn('tbl_check_out.site_id',explode(",",$request->all_assign_name_id));
                    }
                    if($assigned_to_id==2){
                        $query->whereIn('tbl_check_out.employee_id',explode(",",$request->all_assign_name_id));
                    }
                    if($assigned_to_id==3){
                         
                        $query->whereIn('tbl_check_out.customer_id',explode(",",$request->all_assign_name_id));
                    }

                    $get_data=$query->get();
 

                    $html = '<table class="table table-striped table-bordered">';
                $html .= '<thead><tr>
                              
                               <th style="min-width: 60px;" >Count</th>
                               <th style="min-width: 125px;" >Asset Code</th>
                               <th style="min-width: 250px;">Asset Description</th>
                               <th style="min-width: 152px;">Asset Category</th>
                               <th style="min-width: 135px;">Serial No#</th>
                               <th style="min-width: 135px;">Check-Out Date</th>
                               <th style="min-width: 135px;">Employee Check-Out To</th>
                               <th style="min-width: 155px;">Expected Return Date</th>
                               <th style="min-width: 155px;">Assigned To</th>
                               <th style="min-width: 125px;">Assigned Name</th>
                               </tr></thead>';
                $html .= '<tbody>';
                
                $itemCount = 0;
                foreach ($get_data as $key=> $row) {
                      $serial_no=$key + 1;

                      if($row->usage_id ==1)
                      {
                      $assign_name =  $row->site_name ;
                      $assign_to='Job Site';
                      }else if($row->usage_id ==2){
                      $assign_name =  $row->emp_name ;
                      $assign_to='Employee';
                      }else{
                      $assign_name =  $row->customer_name ;
                      $assign_to='Customer';
                      }
                     
                    $html .= '<tr>
                       
                        <td style="text-align:right;">' .$serial_no. '</td> 
                        <td style="text-align:right;">' . $row->asset_code  . '</td> 
                        <td style="text-align:left;">' . $row->asset_description  . '</td> 
                        <td style="text-align:left;">' . $row->asset_category_name . '</td> 
                        <td style="text-align:left;">' . $row->serial_number  . '</td> 
                        <td style="text-align:right;">' . date("d-m-Y",strtotime($row->check_out_date )) . '</td> 
                        <td style="text-align:right;">' . $row->emp_checkout_name  . ' </td> 
                        <td style="text-align:right;">' . date("d-m-Y",strtotime($row->resev_return_date )) . '</td> 
                        <td style="text-align:right;">' . $assign_to . ' </td> 
                        <td style="text-align:right;">' . $assign_name . ' </td>  
                       
                      </tr>';
                }
               
                $html .= '</tbody>';
                $html .= '</table>';

                // return view('table', ['html' => $html]);
                $return['html'] = $html;
			          echo json_encode($return);die;
    }
}
