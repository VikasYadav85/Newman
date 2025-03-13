<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\AssignTasklistModel;
use App\Models\ManageCodeModel;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use Session;
use Illuminate\Http\Response;

class AssignTasklistController extends Controller
{
  //list page//
     public function list()
        {
          $role=login_role_info();
       
          if($role->is_route_access==1)
          {
           $data=DB::table('tbl_customer')
           ->select('tbl_customer.*')
           ->where('tbl_customer.customer_type','=',45)
           ->whereIn('tbl_customer.route_id',explode(",",$role->route_id))
           ->orderBy('id', 'desc')
           ->get();
           
          }
          else{
           $data=DB::table('tbl_customer')
           ->select('tbl_customer.*')
           ->where('tbl_customer.customer_type','=',45)
           ->orderBy('id', 'desc')
           ->get();
          }
        $get_data =AssignTasklistModel::get()->sortByDesc('id')->first(); 
        
        return view('Merchandising.assign_task_list',compact('data','get_data'));
        }
   
       //edit//
         public function edit($id)    
         {
            $result=AssignTasklistModel::find($id);
            $select=explode(',',$result->task);//selected data explode//
            $role=login_role_info();
          
         if($role->is_route_access==1)
         {
          $data=DB::table('tbl_customer')
          ->select('tbl_customer.*')
          ->where('tbl_customer.customer_type','=',45)
          ->whereIn('tbl_customer.route_id',explode(",",$role->route_id))
          ->get();
        
         }
         else{
          $data=DB::table('tbl_customer')
          ->select('tbl_customer.*')
          ->where('tbl_customer.customer_type','=',45)
          ->get();
         }
         $status=DB::table('tbl_assign_task')->select('tbl_assign_task.*')
        ->where('status','active')
        ->get();
         
		     $get_data='';
      
           return view('Merchandising.assign_task_add',compact('result','data','get_data','select','status'));
           }
       //list
      public function asset_task_list_ajax(Request $request)
       {
              $role=login_role_info();
           if ($request->ajax()) { 
       
		        $where="";	
            if(count($request->all()) < 1)
              {
                $where .= " AND DATE_FORMAT(tbl_assign_task_list.created_at, '%Y-%m-%d') between '".$current_date. "'and'".$current_date."'"; 
              }	  
		
             if($request->valied_to!='')
              {
                $where.= " AND DATE_FORMAT(tbl_assign_task_list.created_at, '%Y-%m-%d') <= '".$request->valied_to."' and  DATE_FORMAT(tbl_assign_task_list.valied_from, '%Y-%m-%d') >= '".$request->valied_from."'"; 
                }
        
            if($request->merchandiser_id!='')
          
              {
              $where .= " AND tbl_assign_task_list.merchandiser_id = '".$request->merchandiser_id."'";
              }

            if($role->is_route_access==1)
              {
                $where .= " AND customer.route_id in(".$role->route_id.")";
              }

            $get_data = DB::select("SELECT tbl_assign_task_list.* FROM tbl_assign_task_list 
                     left join tbl_customer as customer on tbl_assign_task_list.merchandiser_id=customer.id
		                WHERE tbl_assign_task_list.id IS NOT NULL ".$where."  ORDER BY id DESC");
            $array_data=array();
            foreach($get_data as $key=>$row){
            $array_data[$key]['assign_task_code'] = $row->assign_task_code;
            $array_data[$key]['valied_from']    	= date("d-m-Y ",strtotime($row->valied_from));
            $array_data[$key]['valied_to']  			= date("d-m-Y ",strtotime($row->valied_to))  ;
            $array_data[$key]['merchandiser_id'] 	= $row->merchandiser_id;
            $array_data[$key]['id']         			= $row->id;
           } 
   
          return Datatables::of($array_data)                            
          ->addColumn('action', function ($array_data) {
          $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button><ul class="dropdown-menu "style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="assign_task_add/'.$array_data['id'].'"><i class="fas fa-edit" aria-hidden="true"> Edit </i> </a> </ul></div>';
          return $edit_button;
          })
          ->rawColumns(['action'])
          ->make(true);    
          }	
          }

          public function add()
          {
            $get_data =AssignTasklistModel::get()->sortByDesc('id')->first();
            if($get_data=='')
            {
            $getcode = ManageCodeModel::where('id', 1)->first();
            $last_code = $getcode->assign_task_code;     
            }
            else
            {
            $getcode = $get_data->assign_task_code; 
            $last_code = ++$getcode; 
            }

            $role=login_role_info();
          
            if($role->is_route_access==1)
            {
              $data=DB::table('tbl_customer')
              ->select('tbl_customer.*')
              ->where('tbl_customer.customer_type','=',45)
              ->whereIn('tbl_customer.route_id',explode(",",$role->route_id))
              ->orderBy('id', 'desc')
              ->get();
            }
            else{
              $data=DB::table('tbl_customer')
              ->select('tbl_customer.*')
              ->where('tbl_customer.customer_type','=',45)
              ->orderBy('id', 'desc')
              ->get();
              // dd($data);
            }
                
            $select=array();
            $status=DB::table('tbl_assign_task')->select('tbl_assign_task.*')
            ->where('status','active')
            ->get();
            return view('Merchandising.assign_task_add',compact('last_code','data','status','select'));
        }

        public function save(Request $request)
          {	      
               
               if(!empty($request->add_task))
                 {
                     $task=implode(",",$request->task);
                 }else{
                     $task="0";
                 }
                
               if(!empty($request->merchandiser_id))
                 {
                     $merchant=implode(",",$request->merchandiser_id);
                 }else{
                     $merchant="0";
                 }
            if($request->updated_id){  
              
                  $data=AssignTasklistModel::find($request->updated_id);   
                  $data->valied_from=$request->valied_from;
                  $data->valied_to=$request->valied_to;
                  $data->merchandiser_id=$merchant;
                  $data->assign_task_code=$request->assign_task_code;
                  $data->task=$task;  
                  $data->company_id= Session::get('company_id');
                  $data->updated_user= Session::get('user_id');   
                  $data->save();
                  
                return redirect(route('assign_task_list'))->with('successMessage','Data Updated Successfully');
            }else{

              DB::beginTransaction();
		          try{

                  $data=new AssignTasklistModel;
                  $data->valied_from=$request->valied_from;
                  $data->valied_to=$request->valied_to;
                  $data->merchandiser_id=$merchant;
                  $data->assign_task_code=$request->assign_task_code;
                  $data->task=$task;    
                  $data->company_id= Session::get('company_id');
                  $data->created_user= Session::get('user_id');  

                  $data->save(); 
                  
                  DB::commit(); 
                  return redirect(route('assign_task_list'))->with('successMessage','Data save Successfully');
                  }

                  catch (\Exception $exception)
                  {
                    
                    DB::rollback();

                    if ($exception->getCode() == 23000)
                    {
                      return redirect(route('assign_task_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
                      
                    }
                    else
                    {
                    

                      return redirect(route('assign_task_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                    }
                    
                  }
                    catch (\Throwable $exception)
                  {
                      
                    DB::rollback();
                    return redirect(route('assign_task_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                  }
 
            } 
             
       }     
}
