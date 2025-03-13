<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProjectTaskModel;
use App\Models\ProjectMaster;
use App\Models\ManageCodeModel; 
use Session;
use Illuminate\Support\Facades\DB; 
use Carbon\Carbon;
class ProjectTaskController extends Controller
{
    public function index()
     {

        return view('Project_Master.project_task_list');
     }

     public function project_task_list_ajax(Request $request)
      {
      
          header('Content-Type: application/json');  
          
          $page = $_GET['page'];
          
         if(isset($_GET['limit']))
          {
             $limit = $_GET['limit'];
          }       
         else
          {
             $limit = 10;
          }
            
              $totalCount = 0;
          $start = $page * $limit;
          
          $filter = '';
      
          if(isset($_GET['filter']))
           {
              $_filter = urldecode($_GET['filter']);	
              $_filter = json_decode($_filter);
              
              $filterdata = $_filter[0]->value;
           }
          else
           {
              $filterdata = '';
           }
          
       $get_data = DB::table('tbl_project_task_header')
          ->leftJoin('tbl_project_masters','tbl_project_task_header.project_id','=','tbl_project_masters.id')
          ->leftjoin('tbl_project_masters_details','tbl_project_task_header.project_phase_id','=','tbl_project_masters_details.id')
          ->leftjoin('tbl_project_type','tbl_project_masters.project_type','=','tbl_project_type.id')
          ->select('tbl_project_task_header.id','tbl_project_masters.project_no','tbl_project_masters_details.phases_title','tbl_project_masters.project_title','tbl_project_type.project_type_name')
          ->where(function($query) use ($filterdata) {
            $query->where('tbl_project_masters.project_no', 'like', '%' . $filterdata . '%') 
               ->orWhere('tbl_project_masters_details.phases_title', 'like', '%' . $filterdata . '%')
               ->orWhere('tbl_project_masters.project_title', 'like', '%' . $filterdata . '%')
               ->orWhere('tbl_project_type.project_type_name', 'like', '%' . $filterdata . '%');
             })
          ->orderBy('tbl_project_task_header.id', 'DESC')
          ->take($limit)->skip($start)->get(); 
        
       $responce="";
       $data = '[ ';
 
       foreach($get_data as $row)
        {

              $data .= '{ ';
              
              $data .=  '"id": '.$row->id. ',"project_id": "'. $row->project_no. '","project_title": "'.ucfirst($row->project_title) . '","project_type": "'.ucfirst($row->project_type_name) . '","project_phase": "'.ucfirst($row->phases_title) . '"';

              $data .= '},';
          
        }
          
        $data = substr($data, 0, -1); 
        $totalCount =  DB::table('tbl_project_task_header')->count();
      
        $data .= ']'; 
        $responce .= '{"success":true,';
        $responce .= "\"data\": $data,";
        $responce .= "\"totalCount\": $totalCount";
        $responce .= '}'; 
        echo $responce;	
   }

   public function add()
    {
        $project_type = DB::table('tbl_project_masters')
           ->select('tbl_project_masters.*')->get();

        $assign = DB::table('tbl_project_employees')->where('status','active')->get();

        return view('Project_Master.project_task',compact('project_type','assign'));
     
    }

      public function edit($id)
       {

          $result=DB::table('tbl_project_task_header')
          ->select('tbl_project_task_header.*')->where('id',$id)->first();

          $project_type = DB::table('tbl_project_masters')
            ->select('tbl_project_masters.*')->get();
 
          $project_phase = DB::table('tbl_project_task_header')
                ->leftjoin('tbl_project_masters','tbl_project_task_header.project_id','=','tbl_project_masters.id')
                ->leftjoin('tbl_project_masters_details','tbl_project_masters.id','=','tbl_project_masters_details.header_id')
                ->select('tbl_project_masters_details.*')->where('tbl_project_task_header.id',$id)->get(); 

          $details=DB::table('tbl_project_task_details')
              ->select('tbl_project_task_details.*')->where('header_id',$id)->get();

          $assign = DB::table('tbl_project_employees')->where('status','active')->get();

          return view('Project_Master.project_task',compact('project_type','assign','result','project_phase','details'));
      
       }

      public function get_assign_data()
       {
          $assign = DB::table('tbl_project_employees')->where('status','active')->get();

             ?>
               <option  value=""> </option>
             <?php
            foreach($assign as $assign_data)
              {
                 ?>
                  <option value="<?php echo $assign_data->id ?>"> <?php echo $assign_data->emp_code.'-'.$assign_data->emp_name ?> </option>	
                 <?php		
              }

       }

    public function get_project_phase($id)
      {
          $project_phone = DB::table('tbl_project_masters')
            ->leftjoin('tbl_project_masters_details','tbl_project_masters.id','=','tbl_project_masters_details.header_id')
             ->select('tbl_project_masters_details.*')->where('tbl_project_masters.id',$id)->orderBy('id', 'DESC')->get();
            
             
            ?>
              <option  value=""> </option>
              <?php
              foreach($project_phone as $project_phone_data)
                {
                
                ?>
                <option value="<?php echo $project_phone_data->id ?>"> <?php echo $project_phone_data->phases_title ?> </option>	
                <?php		
            }

     }

     public function save(Request $request)
       {
                
           $current = Carbon::now();
           $user_id=Session::get('user_id'); 
            
           if($request->updated_id)
            { 
             DB::beginTransaction();
             try {
             
               $data3=array
                 ( 
                    
                  'project_id'                 =>  $request->project_typehidden1, 
                  'project_phase_id'           =>  $request->project_phase_typehidden1,
                   'updated_user'              =>  $user_id,
                   'company_id'                =>  $user_id,
                   'updated_at'                =>  $current,
   
                   );
                  DB::table('tbl_project_task_header')->where('id',$request->updated_id)->update($data3);
   
                  $detaildfd= DB::table('tbl_project_task_details')
                  ->where('header_id', $request->updated_id)
                  ->get()->first();
   
                 if($detaildfd!='')   
                 {
                   $detaildfd= DB::table('tbl_project_task_details')
                     ->where('header_id', $request->updated_id)
                     ->delete();   
                   
                 }
   
                  foreach($request['task_title'] as $key => $n)
                   {
                   
                      
                      $data2=array
                            (
                              'header_id'         => $request->updated_id,
                              'task_title'        => $request->task_title[$key],
                              'task_description'  => $request->task_description[$key],
                              'status'            => $request->status[$key],
                              'assign_id'         => $request->assign[$key],
                              'start_date'        => $request->start_date[$key],
                              'end_date'          => $request->end_date[$key], 
                              'duration'          => $request->duration[$key], 
                              'updated_at'        => $current,
                              
                            );
                             
                         DB::table('tbl_project_task_details')->insert($data2); 
                       
                     } 
   
                DB::commit();
                return redirect(route('project_task_list'))->with('successMessage', 'Project Task Updated Successfully');
             }
            catch (\Exception $exception)
             {
                DB::rollback();
                return redirect(route('project_task_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
             }
           }
         else
          { 
            DB::beginTransaction();
           try {
              
                $data3=array
                ( 
                  'project_id'                 =>  $request->project_typehidden1, 
                  'project_phase_id'           =>  $request->project_phase_typehidden1,
                  'created_at'                 =>  $current,
                  'created_user'               =>  $user_id,
                  'company_id'                 =>  $user_id,
      
                );
                  $header_id =DB::table('tbl_project_task_header')->insertGetId($data3);
       
                          foreach($request['task_title'] as $key => $n)
                            {
                              
                                   $data2=array(
                                                  
                                                  'header_id'         => $header_id,
                                                  'task_title'        => $request->task_title[$key],
                                                  'task_description'  => $request->task_description[$key],
                                                  'status'            => $request->status[$key],
                                                  'assign_id'         => $request->assign[$key],
                                                  'start_date'        => $request->start_date[$key],
                                                  'end_date'          => $request->end_date[$key], 
                                                  'duration'          => $request->duration[$key], 
                                                  'created_at'        => $current,
                                               );
                    
                                    DB::table('tbl_project_task_details')->insert($data2);
                           }  
   
                      DB::commit();
                      return redirect(route('project_task_list'))->with('successMessage', 'Project Task Save Successfully');
                  }
                  catch (\Exception $exception)
                   {
                      DB::rollback();
                      return redirect(route('project_task_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                   }
              }
           }
 
     public function view($id)
      {
              $project_type = DB::table('tbl_project_masters')
                  ->select('tbl_project_masters.*')->get();
            
              $project_phase = DB::table('tbl_project_task_header')
                    ->leftjoin('tbl_project_masters','tbl_project_task_header.project_id','=','tbl_project_masters.id')
                    ->leftjoin('tbl_project_masters_details','tbl_project_masters.id','=','tbl_project_masters_details.header_id')
                    ->select('tbl_project_masters_details.phases_title','tbl_project_masters.project_no')->where('tbl_project_task_header.id',$id)->first(); 
              
              $details=DB::table('tbl_project_task_details')
                    ->leftjoin('tbl_project_employees','tbl_project_task_details.assign_id','=','tbl_project_employees.id')
                    ->select('tbl_project_task_details.*','tbl_project_employees.emp_code','tbl_project_employees.emp_name')->where('header_id',$id)->get();
             
              return view('Project_Master.project_task_view',compact('project_type','project_phase','details'));
        
       }

      public function get_phasewise_task($project)
       {
                $project_phase = DB::table('tbl_project_task_header')
                    ->leftjoin('tbl_project_masters', 'tbl_project_task_header.project_id', '=', 'tbl_project_masters.id')
                    ->leftjoin('tbl_project_masters_details', 'tbl_project_masters.id', '=', 'tbl_project_masters_details.header_id')
                    ->select('tbl_project_task_header.id','tbl_project_task_header.project_id', 'tbl_project_task_header.project_phase_id', 'tbl_project_masters_details.phases_title','tbl_project_masters.status','tbl_project_masters.project_start_date','tbl_project_masters.project_end_date','tbl_project_masters.total_estimate_time')
                    ->where('tbl_project_task_header.project_id', $project)
                    ->groupBy('tbl_project_task_header.project_phase_id')
                    ->get();
                   
 
                  $table = '<table class="table table-bordered">';
                  $table .= '<thead>';
                  $table .= '<tr>';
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
  
    public function project_comment_popup($row_id, $phase_id, $detials_id)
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

            $html .= "</div>"; // End the scrollable container

         
              $html .=""; 
              return response($html);
      }

    public function save_review(Request $request,$phase_id,$project_id,$task_id,$comment_name,$user_id)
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
