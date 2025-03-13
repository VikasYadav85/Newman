<?php

namespace App\Http\Controllers;

use App\Models\project_task_overview;
use Illuminate\Http\Request;
use App\Models\ProjectTaskModel;
use App\Models\ProjectMaster;
use App\Models\ManageCodeModel;
use Illuminate\Support\Facades\DB; 
use Carbon\Carbon;
use Session;

class ProjectTaskOverviewController extends Controller
{
    
    public function index()
     {
        $project_type = DB::table('tbl_project_masters')
          ->select('tbl_project_masters.*')->get();
  
        $project_phase = DB::table('tbl_project_task_header')
          ->leftjoin('tbl_project_masters','tbl_project_task_header.project_id','=','tbl_project_masters.id')
          ->leftjoin('tbl_project_masters_details','tbl_project_masters.id','=','tbl_project_masters_details.header_id')
          ->select('tbl_project_masters_details.phases_title','tbl_project_masters.project_no')->first(); 
    
        $details=DB::table('tbl_project_task_details')
          ->leftjoin('tbl_project_employees','tbl_project_task_details.assign_id','=','tbl_project_employees.id')
          ->select('tbl_project_task_details.*','tbl_project_employees.emp_code','tbl_project_employees.emp_name')->get();
   

        return view('Project_Master.project_overview',compact('project_type','project_phase','details'));

    }

     
    public function get_phasewise_taskdata($project)
    {
             $project_phase = DB::table('tbl_project_task_header')
                 ->leftjoin('tbl_project_masters', 'tbl_project_task_header.project_id', '=', 'tbl_project_masters.id')
                 ->leftjoin('tbl_project_masters_details', 'tbl_project_masters.id', '=', 'tbl_project_masters_details.header_id')
                 ->select('tbl_project_task_header.id','tbl_project_task_header.project_id', 'tbl_project_task_header.project_phase_id', 'tbl_project_masters_details.phases_title','tbl_project_masters.status','tbl_project_masters.project_start_date','tbl_project_masters.project_end_date','tbl_project_masters.total_estimate_time')
                 ->where('tbl_project_task_header.project_id', $project)
                 ->groupBy('tbl_project_task_header.project_phase_id')
                 ->get();
                

               $table = '<table class="table table-bordered">';
               $table .= '<thead >';
               $table .= '<tr >';
               $table .= '<th></th>
                          <th>TASK</th>
                          <th>STATUS</th>
                          <th>ASSIGNED TO</th>
                          <th>START DATE</th>
                          <th>END DATE</th>
                          <th>DURATION in days</th>';
               
               $table .= '</tr>';
               $table .= '</thead>';
               $table .= '<tbody>';

              foreach ($project_phase as $key => $project_phase_data) 
                {
                   $project_details = DB::table('tbl_project_task_details')
                       ->leftjoin('tbl_project_employees', 'tbl_project_task_details.assign_id', '=', 'tbl_project_employees.id')
                       ->select('tbl_project_task_details.*','tbl_project_employees.emp_name')
                       ->where('tbl_project_task_details.header_id', $project_phase_data->id)
                       ->get();

                       if ($project_phase_data->status == "Upcoming")
                        {
                        
                            $class1="#98d7887d";
                        }
                       elseif ($project_phase_data->status == "Ongoing")
                        {
                          
                            $class1="#888ed79e";
                        }
                       elseif ($project_phase_data->status == "Hold")
                        {
                          
                            $class1="#a388d775";
                        }
                       elseif ($project_phase_data->status == "Completed")
                        {
                         
                            $class1="#0aa0cd9e";
                        }

                   $table .= '<tr class="open-modal" data-toggle="modal" data-target="#myModal" style="font-weight:bold" data-id="'.$project_phase_data->id.'" data-phase="'.$project_phase_data->project_phase_id.'">';
                   $table .= '<td>' . $key+1 . '</td>
                              <td>' . $project_phase_data->phases_title . '</td>
                              <td style="background-color: '.$class1.';">' . $project_phase_data->status . '</td>
                              <td> </td>
                              <td>' . date("d-m-Y",strtotime($project_phase_data->project_start_date)) . '</td>
                              <td>' . date("d-m-Y",strtotime($project_phase_data->project_end_date)) . '</td>
                              <td>' . $project_phase_data->total_estimate_time . '</td>';
                   $table .= '</tr>';
                   
                   foreach ($project_details as $detail)
                    {
                       
                           $status = '';
                       if ($detail->status == "1")
                        {
                           $status = "Open";
                           $class="#88d7d399";
                        }
                       elseif ($detail->status == "2")
                        {
                           $status = "Hold";
                           $class="#a388d775";
                        }
                       elseif ($detail->status == "3")
                        {
                           $status = "Closed";
                           $class="#d2d515";
                        }
                       elseif ($detail->status == "4")
                        {
                           $status = "InProgress";
                           $class="#cbd788c4";
                        }

                       $table .= '<tr class="open-modal" data-toggle="modal" data-target="#myModal2" data-id="'.$project_phase_data->id.'" data-phase="'.$project_phase_data->project_phase_id.'"  data-detials_id="'.$detail->id.'">';
                       $table .= '<td></td>
                                  <td>' . $detail->task_title . '</td>
                                  <td style="background-color: '.$class.';">' . $status . '</td>
                                  <td>' . $detail->emp_name . '</td>
                                  <td>' . date("d-m-Y",strtotime($detail->start_date)) . '</td>
                                  <td>' . date("d-m-Y",strtotime($detail->end_date)) . '</td>
                                  <td>' . $detail->duration . '</td>';
                       $table .= '</tr>';
                   }
                   
               }

               $table .= '</tbody>';
               $table .= '</table>';
            
               return response($table);

         }

         public function get_projectdetails_taskdata($project)
          {
                 
                   $result = DB::table('tbl_project_masters')
                      ->select('tbl_project_masters.*','tbl_project_location.asset_location_code','tbl_project_location.location_name','tbl_project_type.project_type_name','tbl_project_type.project_type_code')
                      ->leftJoin('tbl_project_location','tbl_project_masters.location','=','tbl_project_location.id')
                      ->leftJoin('tbl_project_type','tbl_project_masters.project_type','=','tbl_project_type.id')
                      ->leftjoin('tbl_project_task_header', 'tbl_project_masters.id', '=', 'tbl_project_task_header.project_id')
                      ->where('tbl_project_task_header.project_id',$project)->get()->first();

                   if ($result)
                    {
                        $details = DB::table('tbl_project_masters_details')->where('header_id', $result->id)->get();
                     
                        $response = [
                            'result' => $result,
                            'details' => $details,
                        ];
                     
                        return response()->json($response);
                    }
                   else
                    {
                        $response = [
                            'result' => '',
                            'details' => '',
                        ];
                        return response()->json($response);
                    }
          }

          public function get_grn_taskdata($project)
          {
            
            $get_data =DB::table('tbl_good_receipt_note_header')				
                ->leftJoin('tbl_supplier', 'tbl_good_receipt_note_header.supplier_id', '=', 'tbl_supplier.id')
                ->leftJoin('tbl_purchase_order_header', 'tbl_good_receipt_note_header.purchase_order_id', '=', 'tbl_purchase_order_header.id')
                ->leftjoin('tbl_project_masters', 'tbl_good_receipt_note_header.project_master', '=', 'tbl_project_masters.id')
                ->select('tbl_good_receipt_note_header.id','tbl_good_receipt_note_header.grn_code','tbl_good_receipt_note_header.created_at','tbl_good_receipt_note_header.total_grn_value','tbl_supplier.supplier_name','tbl_supplier.supplier_code','tbl_purchase_order_header.purchase_order_number','tbl_purchase_order_header.created_at as po_date','tbl_purchase_order_header.id as po_id')->where('tbl_good_receipt_note_header.project_master', '=',$project)->get();
		  
                  
                $table = '<table class="table table-bordered">';
                $table .= '<thead >';
                $table .= '<tr>';
                $table .= ' 
                           <th>PO Number</th>
                           <th>GRN No</th>
                           <th>PO Date</th>
                           <th>GRN Date</th>
                           <th>Supplier</th>
                           <th>Total Value</th>
                           ';
                
                $table .= '</tr>';
                $table .= '</thead>';
                $table .= '<tbody>';
 
               foreach ($get_data as $key => $grn_data) 
                 {
                     
                    $table .= '<tr class="open-modal1" data-toggle="modal" data-target="#myModalgrn" data-id1="'.$grn_data->id.'" data-poid="'.$grn_data->po_id.'">';
                    $table .= '<td>'.  $grn_data->purchase_order_number . ' </td>
                               <td> '. $grn_data->grn_code . '</td>
                               <td> '. date("d-m-Y",strtotime($grn_data->po_date)) . '</td>
                               <td> '. date("d-m-Y",strtotime($grn_data->created_at)) . ' </td>
                               <td> '. $grn_data->supplier_code .'-'. $grn_data->supplier_name. '</td>
                               <td style="text-align:right;"> '. number_format($grn_data->total_grn_value,2) . '</td>';
                    $table .= '</tr>';
                     
                }
 
                $table .= '</tbody>';
                $table .= '</table>';
             
                return response($table);
          }


  public function get_phasewise_popdatagrn($id,$po_id)
    { 
          
        $get_details = DB::table('tbl_good_receipt_note_details')
             ->leftJoin('tbl_good_receipt_note_header', 'tbl_good_receipt_note_details.header_id', '=', 'tbl_good_receipt_note_header.id')
             ->leftJoin('tbl_material_master', 'tbl_good_receipt_note_details.material_id', '=', 'tbl_material_master.id')
             ->leftJoin('tbl_unit_of_measurement', 'tbl_good_receipt_note_details.uom', '=', 'tbl_unit_of_measurement.id')
             ->select('tbl_good_receipt_note_details.total','tbl_material_master.material_code','tbl_material_master.material_name','tbl_good_receipt_note_details.material_id','tbl_unit_of_measurement.unit_notation')   
             ->where('tbl_good_receipt_note_details.header_id', $id)
             ->groupBy('tbl_material_master.id')
             ->get();
 
        $get_pudetails = DB::table('tbl_purchase_order_details')
              ->leftJoin('tbl_material_master', 'tbl_purchase_order_details.material_id', '=', 'tbl_material_master.id')
              ->leftJoin('tbl_purchase_order_header','tbl_purchase_order_details.header_id', '=', 'tbl_purchase_order_header.id')
              ->select('tbl_purchase_order_details.total as po_total','tbl_purchase_order_details.material_id')   
              ->where('tbl_purchase_order_details.header_id', $po_id)
              ->groupBy('tbl_material_master.id')
              ->get();
             
           $table = '<table class="table table-bordered">';
           $table .= '<thead >';
           $table .= '<tr >';
           $table .= ' 
                      <th>Material Code </th>
                      <th>Material Name</th>
                      <th>UOM</th>
                      <th>PO Qty</th>
                      <th>GRN Qty</th>';
           
           $table .= '</tr>';
           $table .= '</thead>';
           $table .= '<tbody>';

          foreach ($get_details as $key => $get_details_data) 
            {
              $matching_po_data = $get_pudetails->firstWhere('material_id', $get_details_data->material_id);
              
               $table .= '<tr>';
               $table .= '<td>'.$get_details_data->material_code.' </td>
                          <td>'.$get_details_data->material_name.'</td>
                          <td>'.$get_details_data->unit_notation.'</td>
                          <td>'.number_format($matching_po_data->po_total).'</td>
                          <td style="text-align:right;">'.number_format($get_details_data->total).'</td>';
               $table .= '</tr>';
                
           }

           $table .= '</tbody>';
           $table .= '</table>';
        
           return response($table);

       
   }

        public function get_expense_taskdata($project)
         {
               
            $get_data=DB::table('tbl_project_expenses') 
                 ->leftJoin('tbl_expense_type', 'tbl_project_expenses.project_type_id', '=', 'tbl_expense_type.id')
                 ->leftJoin('tbl_user', 'tbl_project_expenses.created_user', '=',   'tbl_user.id') 
                 ->select('tbl_project_expenses.id','tbl_project_expenses.expense_date','tbl_project_expenses.remark','tbl_project_expenses.expense_amount','tbl_expense_type.expense_name','tbl_expense_type.expense_code','tbl_user.first_name','tbl_user.last_name')
                 ->where('tbl_project_expenses.supplier_id', '=',$project)
                 ->get();  

            $get_image=DB::table('tbl_project_expenses') 
                 ->select('tbl_project_expenses.expense_image','tbl_project_expenses.id')
                 ->where('tbl_project_expenses.status', '=','Approved')
                 ->where('tbl_project_expenses.supplier_id', '=',$project)
                 ->get(); 
                 $value=0;
                $table = '<table class="table table-bordered">';
                $table .= '<thead >';
                $table .= '<tr >';
                $table .= ' 
                           <th>Expense Type</th>
                           <th>Expense Date</th>
                           <th>Expense Remark</th>
                           <th>Created By</th>
                           <th>Expense Amount</th>
                           <th>Document View</th>
                           ';
                
                $table .= '</tr>';
                $table .= '</thead>';
                $table .= '<tbody>';
 
               foreach ($get_data as $key => $expense_data) 
                 {
                    $matching_image = $get_image->firstWhere('id', $expense_data->id);
                     
                    $image = $matching_image ? asset('storage/app/public/images/'.$matching_image->expense_image) : '';
                    $table .= '<tr>';
                    $table .= '<td>'.$expense_data->expense_code.'-'.$expense_data->expense_name.' </td>
                               <td>'.date("d-m-Y",strtotime($expense_data->expense_date)).' </td>
                               <td> '.$expense_data->remark.'</td>
                               <td> '.$expense_data->first_name.'  '.$expense_data->last_name.'</td>
                               <td style="text-align:right;"> '.number_format($expense_data->expense_amount,2).'</td>
                               <td style="text-align:right;">
                                <a href="'.$image.'" data-lightbox="image" > <img src="'.$image.'" style="height: 10px; width: 100px;">
                                     </a>
                               </td>'
                               ;
                    $table .= '</tr>';
                     
                    $value +=$expense_data->expense_amount;
                }
                  
                $table .= '<tr style="font-weight:bold">';
                $table .= '<td colspan="4" class="text-right">Total</td>
                           <td class="text-right" >'.number_format($value,2).' </td>';
                $table .= '</tr>';
                
                $table .= '</tbody>';
                $table .= '</table>';
             
                return response($table);

                 
         }
 
         public function get_payment_taskdata($project)
         {
               $get_data =DB::table('vendor_payment_header')
                ->leftJoin('tbl_supplier','vendor_payment_header.supplier_id','=','tbl_supplier.id')
                ->leftJoin('tbl_purchase_outstanding','vendor_payment_header.supplier_id','=','tbl_purchase_outstanding.supplier_id')
                ->leftJoin('vendor_payment_details','vendor_payment_header.id','=','vendor_payment_details.header_id')
                ->select('vendor_payment_header.vendor_payment_code','vendor_payment_header.vendor_date','tbl_supplier.supplier_name','tbl_supplier.supplier_code','vendor_payment_header.total_pay_outstanding','vendor_payment_header.collection_type')
                ->where('vendor_payment_details.project_master','=',$project)->get(); 
                
                
                $value1=0;
                $table = '<table class="table table-bordered">';
                $table .= '<thead >';
                $table .= '<tr >';
                $table .= ' 
                           <th>Payment No</th>
                           <th>Payment Date</th>
                           <th>Supplier Name</th>
                           <th>Mode Of Payment</th>
                           <th>Payment Amount</th>
                           ';
                
                $table .= '</tr>';
                $table .= '</thead>';
                $table .= '<tbody>';
 
               foreach ($get_data as $key => $payment_data) 
                 {
                    $collection='';

                     if($payment_data->collection_type=='1'){
                         $collection='Cash';
                     }
                     if($payment_data->collection_type=='2'){
                        $collection='Cheque';

                     }
                     if($payment_data->collection_type=='3'){
                        $collection='Transfer';

                     }
                     if($payment_data->collection_type=='4'){
                        $collection='Credit Note';

                     }

                    $table .= '<tr>';
                    $table .= '<td>'.$payment_data->vendor_payment_code.' </td>
                               <td>'.date("d-m-Y",strtotime($payment_data->vendor_date)).' </td>
                               <td> '.$payment_data->supplier_code.'-'.$payment_data->supplier_name.'</td>
                               <td> '.$collection.'</td>
                               <td style="text-align:right;"> '.number_format($payment_data->total_pay_outstanding,2).'</td>';
                    $table .= '</tr>';
                     
                    $value1 +=$payment_data->total_pay_outstanding;
                  }
                    
                  $table .= '<tr style="font-weight:bold">';
                  $table .= '<td colspan="4" class="text-right">Total</td>
                             <td class="text-right">'.number_format($value1,2).' </td>';
                  $table .= '</tr>';

                $table .= '</tbody>';
                $table .= '</table>';
             
                return response($table);

         }
 

 public function project_comment_popuptask($row_id, $phase_id, $detials_id)
  { 
         
       $project_popup_headers = DB::table('tbl_project_task_header')
           ->leftjoin('tbl_user', 'tbl_project_task_header.created_user', '=', 'tbl_user.id')
           ->select('tbl_project_task_header.id', 'tbl_project_task_header.*', 'tbl_user.first_name',  'tbl_user.last_name','tbl_user.user_profile_pic')   
           ->where('tbl_project_task_header.id', $row_id)
           ->get()->first();

       $project_popup_details = DB::table('tbl_project_task_details')
           ->leftjoin('tbl_project_employees', 'tbl_project_task_details.assign_id', '=', 'tbl_project_employees.id')
           ->select('tbl_project_task_details.id', 'tbl_project_task_details.task_title', 'tbl_project_task_details.task_description', 'tbl_project_task_details.assign_id', 'tbl_project_employees.emp_name','tbl_project_employees.image')
           ->where('tbl_project_task_details.header_id', $row_id)
           ->where('tbl_project_task_details.id', $detials_id)
           ->get()->first();

       $user_id=Session::get('user_id');
       $login_user = DB::table('tbl_user')
           ->leftJoin('tbl_company', 'tbl_user.company_id', '=', 'tbl_company.id')
           ->leftJoin('tbl_currency_type', 'tbl_company.currency_id', '=', 'tbl_currency_type.id')
           ->select('tbl_user.id', 'tbl_company.currency_id','tbl_currency_type.currency_notation')
           ->where('tbl_user.id', '=', $user_id)
           ->get()->first();	

     
     if($project_popup_headers->user_profile_pic!='')
      {
         $img_path_user = asset('storage/app/'.($project_popup_headers->user_profile_pic));
      }
     else
      {
         $img_path_user = asset('/public/images/logos/elitesotlab.png');
      }

     if($project_popup_details->image!='')
      {
         $img_path_assign = asset('storage/app/'.($project_popup_details->image));
      }
     else
      {
         $img_path_assign = asset('/public/images/logos/elitesotlab.png'); 
      }
      $img_message_logo = asset('/public/images/logos/Chat Bubble.png');
       $html = "";
  
       $html .="<form id='form_return' method='post'>
                <div class='section-section123'>
              <input class='input-header123 text-bold' value='".ucfirst($project_popup_details->task_title)."' placeholder='Heading' />
              <input class='input-para123' value='".ucfirst($project_popup_details->task_description)."' placeholder='Title' />

              <div class='sub-inner-section123'>
                <div class='created-by123'>
                  <img src='$img_path_assign' />
                  <div class='sub-inner-section-about'>
                    <p>CREATED BY</p>
                    <p>".ucfirst($project_popup_headers->first_name)."</p>
                  </div>
                </div>

                <div class='assign-by123'>
                  <p>Assign To</p>
                  <p>".ucfirst($project_popup_details->emp_name)."</p>
                </div>

           </div> 
           </div>  ";

           $html .= "  
           <div class='form-group123'>
            <input id='phase_id'  type='hidden' class='phase_id' name='phase_id' value='$project_popup_headers->project_phase_id'  'autocomplete='off'>
            <input id='project_id' type='hidden' class='project_id' name='project_id' value='$project_popup_headers->project_id'  'autocomplete='off'>
            <input id='task_id' class='task_id' type='hidden' name='task_id' value='$project_popup_details->id'  'autocomplete='off'>
            <input id='rowid' class='rowid' type='hidden' name='rowid' value='$row_id'  'autocomplete='off'>
            <input id='user_id' class='user_id' type='hidden' name='user_id' value='$user_id' 'autocomplete='off'>
            <img src='$img_message_logo' class='fa fa-user' />
            <textarea id='comment_name' name='comment_name' class='text-area123 comment_name' placeholder='Enter Comment here'></textarea>
           
           </div>
           </form>";

           
       $comment_details = DB::table('project_task_overviews')
         ->leftjoin('tbl_user', 'project_task_overviews.created_by', '=', 'tbl_user.id')
         ->select('project_task_overviews.created_at','project_task_overviews.id', 'project_task_overviews.task_id','project_task_overviews.created_by', 'project_task_overviews.comment', 'project_task_overviews.phase_id', 'project_task_overviews.project_id','tbl_user.first_name','tbl_user.last_name','tbl_user.user_profile_pic')
         ->where('project_task_overviews.task_id',  $project_popup_details->id)
         ->get();
       
       $count_comment_details = DB::table('project_task_overviews')
           ->select('project_task_overviews.id')
           ->where('project_task_overviews.task_id',  $project_popup_details->id)
           ->count();
 
        $html .="   
            <div class='send-section123'>
                 <p>COMMENTS <b>($count_comment_details)</b></p>
                 <a id='savedata' type='submit' class='btn submit2'>Send</a> 
            </div>";

        
       $html .= "<div class='mt-3' style='max-height: 25vh; overflow-x: hidden;'>";  

         foreach ($comment_details as $detail) {
             if ($detail->user_profile_pic != '') {
                 $img_path_user_comment = asset('storage/app/' . $detail->user_profile_pic);
             } else {
                 $img_path_user_comment = asset('/public/images/logos/elitesotlab.png');
             }

             $startDate = Carbon::parse($detail->created_at);
             $endDate = Carbon::now();
             $difference = $startDate->diffForHumans($endDate);
 
            $html .= "
                  <div class='comment-section123'>
                  <div class='comment-sub-section'>
                  <div>
                    <img src='".$img_path_user_comment."' />
                    <p class='dropdox'>".$detail->first_name. " " . $detail->last_name . "</p>
                  </div>
                  <p class='about-comment123'>$difference</p>
                </div>
                <p class='comment-para123'>". $detail->comment ."</p>
              </div>";      
         }

         $html .= "</div>"; 
 
           $html .=""; 
           return response($html);
   }

    public function save_reviewtask(Request $request,$phase_id,$project_id,$task_id,$comment_name,$user_id)
    {

            DB::table('project_task_overviews')
                ->insert([
                        'project_id'  => $project_id,
                        'phase_id'    => $phase_id,
                        'task_id'     => $task_id,
                        'created_by'  => $user_id,
                        'comment'     => $comment_name,           
                ]);
        
    }
    
     
}
