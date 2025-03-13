<?php

namespace App\Http\Controllers;
//ProjectMaster
use Illuminate\Http\Request;
use App\Models\ProjectMaster;
use App\Models\ManageCodeModel; 
use Session;
use Illuminate\Support\Facades\DB; 
use Carbon\Carbon;
use Illuminate\Http\Response;

class ProjectMasterController extends Controller
{
   
    public function list(){

        $get_data = DB::table('tbl_project_masters')->get();
        
        return view('Project_Master.project_master_list',compact('get_data'));
    }

    public function project_master_list_ajax(Request $request)
			{
		   
		  header('Content-Type: application/json');  
		 
	   $page = $_GET['page'];
			
		if(isset($_GET['limit'])){
				$limit = $_GET['limit'];
			}       
			else{
				$limit = 10;
			}
			  
          $totalCount = 0;
			$start = $page * $limit;
			
			$filter = '';
  
			if(isset($_GET['filter'])){
			  $_filter = urldecode($_GET['filter']);	
			  $_filter = json_decode($_filter);
			  
			  $filterdata = $_filter[0]->value;
			}  else  {
				$filterdata = '';
			}
		 
				$get_data = DB::table('tbl_project_masters')
          ->leftJoin('tbl_project_location','tbl_project_masters.location','=','tbl_project_location.id')
          ->leftJoin('tbl_project_type','tbl_project_masters.project_type','=','tbl_project_type.id')
          ->select('tbl_project_masters.*','tbl_project_location.asset_location_code','tbl_project_location.location_name','tbl_project_type.project_type_name','tbl_project_type.project_type_code')
          ->where(function($query) use ($filterdata) {
          $query->where('tbl_project_masters.project_no', 'like', '%' . $filterdata . '%') 
          ->orWhere('tbl_project_type.project_type_name', 'like', '%' . $filterdata . '%')
          ->orWhere('tbl_project_type.project_type_code', 'like', '%' . $filterdata . '%')
          ->orWhere('tbl_project_location.asset_location_code', 'like', '%' . $filterdata . '%')
          ->orWhere('tbl_project_location.location_name', 'like', '%' . $filterdata . '%')
          ->orWhere('tbl_project_masters.project_start_date', 'like', '%' . $filterdata . '%')
          ->orWhere('tbl_project_masters.project_end_date', 'like', '%' . $filterdata . '%')
          ->orWhere('tbl_project_masters.total_estimate_time', 'like', '%' . $filterdata . '%')
          ->orWhere('tbl_project_masters.status', 'like', '%' . $filterdata . '%') ;
              })
        ->orderBy('id', 'DESC')
        ->take($limit)->skip($start)->get(); 
		
		 $responce="";
			
		    $data = '[ ';
  
			  foreach($get_data as $row){

          if ($row->status =='Completed') {
            $class = 'text-success'; // Change the text color to green for "Active"
          } else if ($row->status =='Hold') {
            $class = 'text-danger'; // Change the text color to red for "Inactive"
          }
          else if ($row->status =='Ongoing') {
            $class = 'text-warning'; // Change the text color to red for "Inactive"
          }
          else if ($row->status =='Upcoming') {
            $class = ''; // Change the text color to red for "Inactive"
          }

				$data .= '{ ';
					
					$data .=  '"id": '.$row->id. ',"project_no": "'. $row->project_no. '","project_title": "'.$row->project_title.'","project_type": "'.ucfirst($row->project_type_name).'","project_start_date": "'.date("d-m-Y",strtotime($row->project_start_date)) . '","project_end_date":"'.date("d-m-Y",strtotime($row->project_end_date)) .'","location_code": "'.$row->asset_location_code.' '.'-'.' '.ucfirst($row->location_name).'","total_estimate_time": "' .ucfirst($row->total_estimate_time) .'","status": "'.ucfirst($row->status).'","class": "'.$class.'"';

					$data .= '},';
					 
				  }
				   
				$data = substr($data, 0, -1); 
			  $totalCount =  DB::table('tbl_project_masters')->count();
		 
				$data .= ']'; 
				$responce .= '{"success":true,';
				$responce .= "\"data\": $data,";
				$responce .= "\"totalCount\": $totalCount";
				$responce .= '}'; 
				echo $responce;	
    }


    public function add(){

        $result = DB::table('tbl_project_masters')->select('tbl_project_masters.project_no','tbl_project_masters.id')->orderBy('id', 'DESC')->get()->first();
        
        if($result=='')
          {
          $getcode = ManageCodeModel::where('id', 1)->first();
          $last_code = $getcode->project_no;
          }
        else
          {
          $getcode = $result->project_no; 
          $last_code = ++$getcode; 
          }
          $project_type = DB::table('tbl_project_type')
          ->select('tbl_project_type.*')->orderBy('id', 'DESC')->get();

          $get_data = DB::table('tbl_project_masters')->get();
          $location = DB::table('tbl_project_location')->get();

        return view('Project_Master.project_master',compact('get_data','last_code','project_type','location'));
    }

    public function edit($id)
     {

          $result = DB::table('tbl_project_masters')->where('id',$id)->get()->first();
  
          $project_type = DB::table('tbl_project_type')
          ->select('tbl_project_type.*')->orderBy('id', 'DESC')->get();
          $location = DB::table('tbl_project_location')->get();
          $details = DB::table('tbl_project_masters_details')->where('header_id',$id)->get();
          
        return view('Project_Master.project_master',compact('project_type','location','result','details'));

     }

     public function view($id)
     {

          $result = DB::table('tbl_project_masters')
            ->select('tbl_project_masters.*','tbl_project_location.asset_location_code','tbl_project_location.location_name','tbl_project_type.project_type_name','tbl_project_type.project_type_code')
            ->leftJoin('tbl_project_location','tbl_project_masters.location','=','tbl_project_location.id')
            ->leftJoin('tbl_project_type','tbl_project_masters.project_type','=','tbl_project_type.id')
            ->where('tbl_project_masters.id',$id)->get()->first();
   
          $details = DB::table('tbl_project_masters_details')->where('header_id',$id)->get();
           
        return view('Project_Master.project_master_view',compact('result','details'));

     }


    public function save(Request $request)
     {
         
        $current = Carbon::now();
        $user_id=Session::get('user_id'); 
         
        if($request->updated_id)
         { 
          DB::beginTransaction();
          try {
           $sum = array_sum($request->estimate_cost_phase);
          
           if ($request->hasFile('file'))
            {
              $file = $request->file('file');
              $fileName = time() . '_' . $file->getClientOriginalName();
              $file->storeAs('public/images', $fileName); // Move the file to the public/images directory
            }
           else
            {
              $fileName='null';
            }

            $data3=array
              ( 
                 
                'project_no'                =>  $request->project_no, 
                'project_type'              =>  $request->project_type,
                'project_title'             =>  $request->project_title, 
                'project_description'       =>  $request->project_description,
                'project_estimation'        =>  $request->project_estimation,
                'project_contact_person'    =>  $request->project_contact_person,
                'project_contact_contact'   =>  $request->project_contact_contact,
                'location'                  =>  $request->location,
                'project_start_date'        =>  $request->project_start_date,
                'project_end_date'          =>  $request->project_end_date,
                'total_estimate_time'       =>  $request->total_estimate_time,
                'status'                    =>  $request->status,
                'project_phase'             =>  $request->project_phases,
                'upload_file'               =>  $fileName,
                'total_phase_cost'          =>  $sum,
                'updated_user'              =>  $user_id,
                'company_id'                =>  $user_id,
                'updated_at'                =>  $current,

                );

               DB::table('tbl_project_masters')->where('id',$request->updated_id)->update($data3);

               $detaildfd= DB::table('tbl_project_masters_details')
               ->where('header_id', $request->updated_id)
               ->get()->first();

              if($detaildfd!='')   
              {
                $detaildfd= DB::table('tbl_project_masters_details')
                  ->where('header_id', $request->updated_id)
                  ->delete();   
                
              }

               foreach($request['phases'] as $key => $n)
                {
                
                   
                   $data2=array
                         (
                            'header_id'         => $request->updated_id,
                            'estimate_time'     => $request->estimate_time_phase[$key],
                            'start_date'        => $request->start_date_phashe[$key],
                            'end_date'          => $request->end_date_phashe[$key],
                            'estimate_cost'     => $request->estimate_cost_phase[$key],
                            'phase'             => $request->phases[$key], 
                            'phases_title'      => $request->phases_title[$key], 
                            'updated_at'        => $current,
                           
                         );
           
                      DB::table('tbl_project_masters_details')->insert($data2); 
                    
                  } 

             DB::commit();
             return redirect(route('project_master_list'))->with('successMessage', 'Project Master Updated Successfully');
          }
         catch (\Exception $exception)
          {
             DB::rollback();
             return redirect(route('project_master_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
          }
        }
      else
       { 
         DB::beginTransaction();
        try {
          
          $sum = array_sum($request->estimate_cost_phase);

           if ($request->hasFile('file')) {
              $file = $request->file('file');
              $fileName = time() . '_' . $file->getClientOriginalName();
              $file->storeAs('public/images', $fileName); // Move the file to the public/images directory
           }else{
            $fileName='null';
           }
        
          $data3=array
          ( 
            'project_no'                 =>  $request->project_no, 
            'project_type'               =>  $request->project_type,
            'project_title'              =>  $request->project_title, 
            'project_description'        =>  $request->project_description,
            'project_estimation'         =>  $request->project_estimation,
            'project_contact_person'     =>  $request->project_contact_person,
            'project_contact_contact'    =>  $request->project_contact_contact,
            'location'                   =>  $request->location,
            'project_start_date'         =>  $request->project_start_date,
            'project_end_date'           =>  $request->project_end_date,
            'total_estimate_time'        =>  $request->total_estimate_time,
            'status'                     =>  $request->status,
            'project_phase'              =>  $request->project_phases,
            'total_phase_cost'           =>  $sum,
            'created_at'                 =>  $current,
            'created_user'               =>  $user_id,
            'company_id'                 =>  $user_id,
            'upload_file'                =>  $fileName,

          );
         
           $header_id =DB::table('tbl_project_masters')->insertGetId($data3);
    
                       foreach($request['phases'] as $key => $n)
                         {
                           
                                $data2=array(
                                               
                                               'header_id'         => $header_id,
                                               'estimate_time'     => $request->estimate_time_phase[$key],
                                               'start_date'        => $request->start_date_phashe[$key],
                                               'end_date'          => $request->end_date_phashe[$key],
                                               'estimate_cost'     => $request->estimate_cost_phase[$key],
                                               'phase'             => $request->phases[$key],
                                               'phases_title'      => $request->phases_title[$key], 
                                               'created_at'        => $current,
                                            );
                 
                                 DB::table('tbl_project_masters_details')->insert($data2);
                        }  

                   DB::commit();
                   return redirect(route('project_master_list'))->with('successMessage', 'Project Master Save Successfully');
               }
               catch (\Exception $exception)
                {
                   
                   DB::rollback();
                   if ($exception->getCode() == 23000)
                    {
                      return redirect(route('project_master_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
                    }
                    else
                    {
                      return redirect(route('project_master_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.');

                    }
                }
         }
   
    }

}
