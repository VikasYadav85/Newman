<?php

namespace App\Http\Controllers;

use App\Models\Hr_employees;
use Illuminate\Http\Request;
use App\Models\EmployeesModel; 
use App\Models\ManageCodeModel; 
use App\Models\CityTypeModel;  
use Session;
use Illuminate\Support\Facades\DB; 
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class HrEmployeesController extends Controller
{
    public function list()
    {  
        return view('Hr_payroll.employe.employees_list');   
    } 
	 
    
	public function hr_employees_master_list_ajax(Request $request) { 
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
              $get_data = DB::table('hr_employees')
                  ->leftjoin('tbl_asset_location','hr_employees.location','=','tbl_asset_location.id')
                  ->leftjoin('h_rdepartments','hr_employees.department','=','h_rdepartments.id')
                  ->leftjoin('designations','hr_employees.position','=','designations.id')
                  ->select('hr_employees.*','tbl_asset_location.location_name','h_rdepartments.name as dep_name','designations.name as position_name')
                  ->where(function($query) use ($filterdata) {
                  $query->where('hr_employees.emp_code', 'like', '%' . $filterdata . '%')
                  ->orWhere('hr_employees.emp_id', 'like', '%' . $filterdata . '%')
                  ->orWhere('hr_employees.emp_name', 'like', '%' . $filterdata . '%')
                  ->orWhere('hr_employees.emp_code', 'like', '%' . $filterdata . '%')
                  ->orWhere('hr_employees.country_id', 'like', '%' . $filterdata . '%')
                  ->orWhere('hr_employees.city_id', 'like', '%' . $filterdata . '%')
                  ->orWhere('hr_employees.company_mob_no', 'like', '%' . $filterdata . '%')
                  ->orWhere('h_rdepartments.name', 'like', '%' . $filterdata . '%')
                  ->orWhere('designations.name', 'like', '%' . $filterdata . '%')
                  ->orWhere('hr_employees.status', 'like', '%' . $filterdata . '%'); 
                  })  
                  ->orderBy('id', 'DESC')
                  ->take($limit)->skip($start)->get();  
           $responce="";    
              $data = '[ '; 
                foreach($get_data as $row){ 
                  $data .= '{ '; 
                      $data .=  '"id": '. $row->id . ',"emp_name": "'. $row->emp_id .' - '. $row->emp_name . '","position": "'. ucfirst($row->position_name). '" ,"department": "'. ucfirst($row->dep_name). '"  ,"company_mob_no": "'. $row->company_mob_no. '" ,"status": "' .ucfirst($row->status) .'"';  
                      $data .= '},';   
                    }   
                  $data = substr($data, 0, -1); 
               $totalCount =  DB::table('hr_employees')->count();
           
                  $data .= ']'; 
                  $responce .= '{"success":true,';
                  $responce .= "\"data\": $data,";
                  $responce .= "\"totalCount\": $totalCount";
                  $responce .= '}';
                   
                  echo $responce;	
      }
      public function add()
       { 
           $emp_details =Hr_employees::get();
           $result =Hr_employees::get()->sortByDesc('id')->first();
         //   dd($result);
          if($result=='')
           {
              $getcode = ManageCodeModel::where('id', 1)->first(); 
              $last_code = $getcode->employees_code; 
              $emp_id_code = $getcode->emp_id; 
           }
          else
           {
              $getcode = $result->emp_code;    
              $emp_idcode = $result->emp_id; 
              $last_code = ++$getcode; 
              $emp_id_code = ++$emp_idcode; 
           } 

          $country = DB::table('tbl_country')->select('tbl_country.*')->where('status','=','active')->OrderByDesc('id')->get();
          $location = DB::table('tbl_asset_location')->select('tbl_asset_location.*')->where('status','=','active')->OrderByDesc('id')->get();
          $position = DB::table('designations')->select('designations.*')->where('status','=','active')->OrderByDesc('id')->get();
          $department = DB::table('h_rdepartments')->select('h_rdepartments.*')->where('status','=','active')->OrderByDesc('id')->get();
         
          $hr_document = DB::table('tbl_hr_document')->select('tbl_hr_document.*')->where('status','=','active')->OrderByDesc('id')->get();
          $hr_family = DB::table('tbl_hr_family')->select('tbl_hr_family.*')->where('status','=','active')->OrderByDesc('id')->get();
          $hr_education = DB::table('tbl_hr_education')->select('tbl_hr_education.*')->where('status','=','active')->OrderByDesc('id')->get();

          $grades = DB::table('grades')->select('grades.id','grades.name','grades.Grade_Code')->where('status','=','active')->OrderByDesc('id')->get();

          $reporting_shift = DB::table('tbl_shift_schedule')->select('tbl_shift_schedule.id','tbl_shift_schedule.shift_code','tbl_shift_schedule.shift_name')->where('status','=','active')->OrderByDesc('id')->get();
       
          return view('Hr_payroll.employe.add_employees',compact('emp_details','last_code','country','location','department','position','emp_id_code','hr_document','hr_family','hr_education','grades','reporting_shift'));
       }

        
   
   public function get_documents()
       {
    
     $hr_document = DB::table('tbl_hr_document')->select('tbl_hr_document.*')->where('status','=','active')->OrderByDesc('id')->get();
        
     ?>
     <option  value="">     </option>
     <?php
     foreach($hr_document as $hr_documents)
       {
        ?>
        <option value="<?php echo $hr_documents->id ?>"  ><?php echo $hr_documents->document_name ?></option>	
        <?php		
       }
      
   }
  
   public function get_familys()
         {

         $hr_family = DB::table('tbl_hr_family')->select('tbl_hr_family.*')->where('status','=','active')->OrderByDesc('id')->get();
         
      ?>
      <option  value="">     </option>
      <?php
      foreach($hr_family as $hr_familys)
         {
         ?>
         <option value="<?php echo $hr_familys->id ?>"  ><?php echo $hr_familys->family_name ?></option>	
         <?php		
         }      
      }

      public function get_educations()
         {

            $hr_education = DB::table('tbl_hr_education')->select('tbl_hr_education.*')->where('status','=','active')->OrderByDesc('id')->get();

      ?>
      <option  value="">     </option>
      <?php
      foreach($hr_education as $hr_educations)
         {
         ?>
         <option value="<?php echo $hr_educations->id ?>"  ><?php echo $hr_educations->education_name ?></option>	
         <?php		
         }      
      } 

      public function get_emp_courses_edit($qualification,$for_edit)
      {
       //  dd($qualification,$for_edit); 
         
        if($for_edit =='0'){ 
        
         $course = DB::table('tbl_hr_education_course')->select('tbl_hr_education_course.id','tbl_hr_education_course.education_name','tbl_hr_education_course.education_course','tbl_hr_education_course.status')->where('tbl_hr_education_course.status','=','active')->where('tbl_hr_education_course.education_name','=',$qualification)->get();
         
         ?>
         <option  value="">     </option>
        <?php
        foreach($course as $course) 
          {
           
            ?>  
              <option value="<?php echo $course->id ?>"  ><?php echo $course->education_course ?></option>	
            <?php  	   	 
          }
          
         }else{
            $course = DB::table('tbl_hr_education_course')->select('tbl_hr_education_course.id','tbl_hr_education_course.education_name','tbl_hr_education_course.education_course','tbl_hr_education_course.status')->where('tbl_hr_education_course.id','=',$for_edit)->get();
         
          

            foreach($course as $courses) 
           {
             ?>   
            <option <?php if($courses->id==$for_edit){ echo "selected"; } ?> value="<?php echo $courses->id ?>"  ><?php echo $courses->education_course ?></option>
             <?php  	   	 
           }
         }
      }    

      
      public function get_emp_courses($qualification)
      {
          $course = DB::table('tbl_hr_education_course')->select('tbl_hr_education_course.id','tbl_hr_education_course.education_name','tbl_hr_education_course.education_course','tbl_hr_education_course.status')->where('tbl_hr_education_course.status','=','active')->where('tbl_hr_education_course.education_name','=',$qualification)->get();
         
          ?>
          <option  value="">     </option>
         <?php
         foreach($course as $course) 
           {
             ?>  
               <option value="<?php echo $course->id ?>"  ><?php echo $course->education_course ?></option>	
             <?php  	   	 
           }
      }    

      public function hr_get_emp_city($country,$for_edit)
       {
          $city=CityTypeModel::all()->sortByDesc('id')->where('country_id',$country)->where('status', '=', 'active');     
          ?>
           <option  value="">     </option>
          <?php
          foreach($city as $city) 
            {
              ?>  
                <option <?php if($city->id==$for_edit){ echo "selected"; } ?> value="<?php echo $city->id ?>"  ><?php echo $city->city_code.' - '.ucfirst($city->city_name) ?></option>	
              <?php  	   	 
            }
       }       
       
      public function edit($id)
         {         
           $emp_details =Hr_employees::get();

          $get_data=Hr_employees::find($id); 
      
          if (!is_object($get_data))
           {
              return redirect(route('hr_employees_list'))->with('successMessage', "No Record Found");
           } 
          $country_edit=DB::table('tbl_country')->select('tbl_country.*')->where('status','=','active')->OrderByDesc('id')->get();
          $location_edit = DB::table('tbl_asset_location')->select('tbl_asset_location.*')->where('status','=','active')->OrderByDesc('id')->get();	
          $position = DB::table('designations')->select('designations.*')->where('status','=','active')->OrderByDesc('id')->get();
          $department_edit = DB::table('h_rdepartments')->select('h_rdepartments.*')->where('status','=','active')->OrderByDesc('id')->get();
          $hr_document = DB::table('tbl_hr_document')->select('tbl_hr_document.*')->where('status','=','active')->OrderByDesc('id')->get();
          $hr_family = DB::table('tbl_hr_family')->select('tbl_hr_family.*')->where('status','=','active')->OrderByDesc('id')->get();
          $hr_education = DB::table('tbl_hr_education')->select('tbl_hr_education.*')->where('status','=','active')->OrderByDesc('id')->get();
          $grades = DB::table('grades')->select('grades.id','grades.name','grades.Grade_Code')->where('status','=','active')->OrderByDesc('id')->get();

          $reporting_shift = DB::table('tbl_shift_schedule')->select('tbl_shift_schedule.id','tbl_shift_schedule.shift_code','tbl_shift_schedule.shift_name')->where('status','=','active')->OrderByDesc('id')->get();

          $document_details = DB::table('tbl_hr_document_details')
				->leftJoin('tbl_hr_document', 'tbl_hr_document_details.document_id', '=', 'tbl_hr_document.id')
          ->select('tbl_hr_document_details.*','tbl_hr_document.document_name')
          ->where('tbl_hr_document_details.header_id',$id)
          ->get();

          $family_details = DB::table('tbl_hr_family_details')
          ->leftJoin('tbl_hr_family', 'tbl_hr_family_details.relationship_id', '=', 'tbl_hr_family.id')
          ->select('tbl_hr_family_details.*','tbl_hr_family.family_name')
          ->where('tbl_hr_family_details.header_id',$id)
          ->get();

        $educatioin_details = DB::table('tbl_hr_education_details')
        ->leftJoin('tbl_hr_education', 'tbl_hr_education_details.qualification_id', '=', 'tbl_hr_education.id')
        ->select('tbl_hr_education_details.*','tbl_hr_education.education_name')
        ->where('tbl_hr_education_details.header_id',$id)
        ->get();
 
          return view('Hr_payroll.employe.employees_edit',compact('emp_details','hr_document','hr_family','hr_education','get_data','country_edit','location_edit','department_edit','position','document_details','family_details','educatioin_details','grades','reporting_shift')); 
         }
      
    public function del($id)
     {
        $data= Hr_employees::find($id)->delete();
        return redirect(route('hr_employees_list'))->with('successMessage','Employee Deleted Successfully'); 
     }

	public function view($id)
   { $grades = DB::table('grades')->select('grades.id','grades.name','grades.Grade_Code')->where('status','=','active')->OrderByDesc('id')->get();

      $reporting_shift = DB::table('tbl_shift_schedule')->select('tbl_shift_schedule.id','tbl_shift_schedule.shift_code','tbl_shift_schedule.shift_name')->where('status','=','active')->OrderByDesc('id')->get();
       
      $get_data=DB::table('hr_employees')
        ->leftjoin('tbl_asset_location','hr_employees.location','=','tbl_asset_location.id')
        ->leftjoin('tbl_asset_department','hr_employees.department','=','tbl_asset_department.id')
        ->leftjoin('tbl_country','hr_employees.country_id','=','tbl_country.id')
        ->leftjoin('tbl_city','hr_employees.city_id','=','tbl_city.id')
        ->select('hr_employees.*','tbl_asset_location.location_name','tbl_asset_department.name as dep_name','tbl_country.country_name','tbl_city.city_name')
        ->where('hr_employees.id','=',$id)
        ->first();  

        $document_details = DB::table('tbl_hr_document_details')
        ->leftJoin('tbl_hr_document', 'tbl_hr_document_details.document_id', '=', 'tbl_hr_document.id')
         ->select('tbl_hr_document_details.*','tbl_hr_document.document_name')
         ->where('tbl_hr_document_details.header_id',$id)
         ->get();
 
         $family_details = DB::table('tbl_hr_family_details')
         ->leftJoin('tbl_hr_family', 'tbl_hr_family_details.relationship_id', '=', 'tbl_hr_family.id')
         ->select('tbl_hr_family_details.*','tbl_hr_family.family_name')
         ->where('tbl_hr_family_details.header_id',$id)
         ->get();

      $educatioin_details = DB::table('tbl_hr_education_details')
      ->leftJoin('tbl_hr_education', 'tbl_hr_education_details.qualification_id', '=', 'tbl_hr_education.id')
      ->leftJoin('tbl_hr_education_course', 'tbl_hr_education_details.courses', '=', 'tbl_hr_education_course.id')
      ->select('tbl_hr_education_details.*','tbl_hr_education.education_name','tbl_hr_education_course.education_course')
      ->where('tbl_hr_education_details.header_id',$id)
      ->get();

      if (!is_object($get_data)) 
       {
          return redirect(route('hr_employees_list'))->with('successMessage', "No Record Found");
       } 
      return view('Hr_payroll.employe.employees_view',compact('grades','reporting_shift','get_data','document_details','family_details','educatioin_details')); 
	  }  
   

    public function save(Request $request){ 
      // dd($request);
      $current = Carbon::now();

      
      $result =DB::table('tbl_user')->get()->sortByDesc('id')->first();
      if($result=='')
       {
          $getcode = 'SDV00001'; 
         
        
       }
      else
       {
         $getcode =$result->user_code; 
          $last_code = ++$getcode; 
  
       } 
// dd($last_code);
        $company_id = Session::get('company_id');
        $user_id    = Session::get('user_id');
       
        $save        = new Hr_employees; 

       $image=$request->file('image'); 
          if($image)
           {   
              $filenameWithExt = $request->file('image')->getClientOriginalName();
              $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
              $extension = $request->file('image')->getClientOriginalExtension();
              $fileNameToStore = $filename.'_'.time().'.'.$extension;                       
              $path = $request->file('image')->storeAs('public/HR_emp_image', $fileNameToStore); 
             
           } 
          elseif($request->updated_id !='' && $image == '')
           {
              $old_path = Hr_employees::find($request->updated_id);
              $path= $old_path->image;   
           }
          else
           {
              $path = '';
           }

          if($request->updated_id)
            {
              DB::beginTransaction();
             try{

               //  $save = Hr_employees::find($request->updated_id); 
               //  $save->emp_id   			      = $request->emp_id;
               //  $save->emp_name   			    = $request->emp_name;
               //  $save->emp_address   		    = $request->emp_address;
               //  $save->country_id   		    = $request->country;
               //  $save->city_id   			      = $request->city;
               //  $save->company_mob_no   	  = $request->company_mob_no;
               //  $save->personal_mob_no   	  = $request->personal_mob_no;
               //  $save->email_id   			    = $request->email_id;
               //  $save->password   			    = $request->password;
               //  $save->gender   			      = $request->gender;
               //  $save->image   				      = $path;
               //  $save->dob   				        = $request->dob;
               //  $save->hire_date   			    = $request->hire_date;
               //  $save->leave_date   		    = $request->leave_date; 
               //  $save->location   			    = $request->location; 
               //  $save->position   			    = $request->position; 
               //  $save->department   		    = $request->department; 
          
               //  $save->Reporting_Supervisor   			    = $request->Reporting_Supervisor; 
               //  $save->bank_name   			    = $request->bank_name; 
               //  $save->bank_account   		    = $request->bank_account; 
               //  $save->labour_rate_hourly   = $request->labour_rate_hourly; 
               //  $save->billing_rate_hourly  = $request->billing_rate_hourly; 
               //  $save->status            	  = $request->status;
               //  $save->grade_id            	  = $request->grade_id;
               //  $save->company_id           = $company_id;
               //  $save->updated_user         = $user_id;
               //  $save->save();
  
              // dd($request);

              $data1=array( 				 
               'emp_code'          	  => $request->emp_code,
               'emp_id'  			      => $request->emp_id,
               'emp_name'   			    => $request->emp_name,
               'emp_address'   		    => $request->emp_address,
               'country_id'   		    => $request->country,
               'city_id'   			      => $request->city,
               'company_mob_no'   	  => $request->company_mob_no,
               'personal_mob_no'      => $request->personal_mob_no,
               'email_id'   			    => $request->email_id,
               'password'   			    => $request->password,
               'gender'   			      => $request->gender,
               'image'   				      => $path,
               'dob'   				        => $request->dob,
               'hire_date'   			    => $request->hire_date,
               'leave_date'   		    => $request->leave_date, 
               'location'   			    => $request->location, 
               'position'   			    => $request->position, 
               'department'   		    => $request->department, 
               'Reporting_Supervisor'   			    => $request->Reporting_Supervisor, 
               'reporting_shift'   			    => $request->reporting_shift,
               'bank_name'   			    => $request->bank_name, 
               'bank_account'   		    => $request->bank_account, 
              // 'labour_rate_hourly'   => $request->labour_rate_hourly, 
              // 'billing_rate_hourly'  => $request->billing_rate_hourly, 
               'status'            	  => $request->status,  
               'grade_id'            	  => $request->grade_id,  
               'company_id'           => $company_id,
               'updated_user'         => $user_id,
              );
               // dd($data1); 
              DB::table('hr_employees')->where('id',$request->updated_id)->update($data1);

             $user =array(
              
               'emp_id' =>$request->emp_id,
              'email_id' =>$request->email_id,
              'user_type' =>2,
              'user_name' =>$request->emp_id,
              'user_role' =>29,
              'employee_id' =>$request->updated_id,
              'email' =>$request->email_id,
              'company_id'           => $company_id,
              'user_password' =>md5($request->password),
              'password' =>md5($request->password)
            );     
            // dd($user);       
            DB::table('tbl_user')->where('emp_id',$request->emp_id)->update($user);


            $detaildfd= DB::table('tbl_hr_document_details')
            ->where('header_id', $request->updated_id)
            ->get()->first();
           
            if($detaildfd!='')   
            {
               $detaildfd= DB::table('tbl_hr_document_details')
                  ->where('header_id', $request->updated_id)
                  ->delete();                   
            }
           
            $detaildfde= DB::table('tbl_hr_family_details')
            ->where('header_id', $request->updated_id)
            ->get()->first();
               if($detaildfde!='')   
               {
                  $detaildfde= DB::table('tbl_hr_family_details')
                     ->where('header_id', $request->updated_id)
                     ->delete(); 
               }
               $detaildfdlt= DB::table('tbl_hr_education_details')
               ->where('header_id', $request->updated_id)
               ->get()->first();
               if($detaildfdlt!='')   
               {
                $detaildfdlt= DB::table('tbl_hr_education_details')
               ->where('header_id', $request->updated_id)
               ->delete(); 
               }
           
 
         foreach($request['document'] as $key => $n)
                   {	
                     
                        $paths = 'NULL'; 
                                    
                   $data2=array
                           (
                            'document_id'      => $request->document[$key],
                            'header_id'        => $request->updated_id,
                            'document_no'           => $request->document_no[$key],
                            'issue_date'      => $request->issue_date[$key ],
                            'valid_date'      => $request->valid_date[$key ],
                            'document_file'    => $paths, 
                            'created_at'       => $current,
                            'created_user'     => $user_id,
                           );
                          // dd($data2);
                         
                     DB::table('tbl_hr_document_details')->insert($data2); 						    
                }
               
         foreach($request['relationship'] as $key1 => $n1)
                 {						 
                   $data3=array
                           (
                            'relationship_id'      => $request->relationship[$key1],
                            'header_id'        => $request->updated_id,
                            'person_name'           => $request->person_name[$key1],
                            'family_dob'      => $request->family_dob[$key1],
                            'contact_no'      => $request->contact_no[$key1],
                            'family_email_id'            => $request->family_email_id[$key1], 
                            'created_at'       => $current,
                            'created_user'     => $user_id,
                           );	
                         //  dd($data3);								 
                     DB::table('tbl_hr_family_details')->insert($data3); 						    
                }

      foreach($request['qualification'] as $key2 => $n2)
                { 
                   $data4=array
                           (
                            'qualification_id'      => $request->qualification[$key2],
                            'header_id'        => $request->updated_id,
                            'college'           => $request->college[$key2],
                            'year_passing'      => $request->year_passing[$key2],
                            'passing_grade'      => $request->passing_grade[$key2],
                            'courses'            => $request->courses[$key2], 
                            'created_at'       => $current,
                            'created_user'     => $user_id,
                           );		
                          // dd($data4);							 
                     DB::table('tbl_hr_education_details')->insert($data4); 						    
                }

                DB::commit();
                return redirect(route('hr_employees_list'))->with('successMessage','HR Employee Updated Successfully');	
              
            }

            catch (\Exception $exception)
             {
    
                DB::rollback();
 
                    return redirect(route('hr_employees_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                 
             }
            catch (\Throwable $exception)
             {
                 
      
                 DB::rollback();
                 return redirect(route('hr_employees_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
             }
 
          }
        else
         {  
              DB::beginTransaction();
             try{

               $data1=array( 				 
                  'emp_code'          	  => $request->emp_code,
                  'emp_id'  			      => $request->emp_id,
                  'emp_name'   			    => $request->emp_name,
                  'emp_address'   		    => $request->emp_address,
                  'country_id'   		    => $request->country,
                  'city_id'   			      => $request->city,
                  'company_mob_no'   	  => $request->company_mob_no,
                  'personal_mob_no'      => $request->personal_mob_no,
                  'email_id'   			    => $request->email_id,
                  'password'   			    => $request->password,
                  'gender'   			      => $request->gender,
                  'image'   				      => $path,
                  'dob'   				        => $request->dob,
                  'hire_date'   			    => $request->hire_date,
                  'leave_date'   		    => $request->leave_date, 
                  'location'   			    => $request->location, 
                  'position'   			    => $request->position, 
                  'department'   		    => $request->department, 
                  'Reporting_Supervisor'   			    => $request->Reporting_Supervisor, 
               'reporting_shift'   			    => $request->reporting_shift,
                  'bank_name'   			    => $request->bank_name, 
                  'bank_account'   		    => $request->bank_account, 
                  'labour_rate_hourly'   => $request->labour_rate_hourly, 
                  'billing_rate_hourly'  => $request->billing_rate_hourly, 
                  'status'            	  => $request->status,  
                  'grade_id'            	  => $request->grade_id,  
                  'company_id'           => $company_id,
                  'created_user'         => $user_id,
                 );
               //  dd($data1); 
                $header_id =DB::table('hr_employees')->insertGetId($data1);

                $user =array(
                  'user_code'   =>$last_code,
                  'emp_id' =>$request->emp_id,
                  'user_type' =>2,
                  'user_name' =>$request->emp_id,
                  'user_role' =>29,
                  'employee_id' =>$header_id,
                  'email_id' =>$request->email_id,
                  'email' =>$request->email_id,
                  'company_id'           => $company_id,
                  'user_password' =>md5($request->password),
                  'password' =>md5($request->password)
               );     
               //dd($user);       
               DB::table('tbl_user')->insertGetId($user);
              
            foreach($request['document'] as $key => $n)
				      	 {	
                        $filenameWithExt = $request->document_file[$key]->getClientOriginalName();
                        $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
                        $extension = $request->document_file[$key]->getClientOriginalExtension();
                        $fileNameToStore = $filename.'_'.time().'.'.$extension;                       
                        $paths = $request->document_file[$key]->storeAs('public/HR_emp_image', $fileNameToStore); 
                         					 
							 $data2=array
									   (
										 'document_id'      => $request->document[$key],
										 'header_id'        => $header_id,
										 'document_no'           => $request->document_no[$key],
										 'issue_date'      => $request->issue_date[$key ],
										 'valid_date'      => $request->valid_date[$key ],
										 'document_file'    => $paths, 
										 'created_at'       => $current,
										 'created_user'     => $user_id,
									   );
                            //  dd($data2);
									 
						      DB::table('tbl_hr_document_details')->insert($data2); 						    
						 }

            foreach($request['relationship'] as $key1 => $n1)
					     {						 
							 $data3=array
									   (
										 'relationship_id'      => $request->relationship[$key1],
										 'header_id'        => $header_id,
										 'person_name'           => $request->person_name[$key1],
										 'family_dob'      => $request->family_dob[$key1],
										 'contact_no'      => $request->contact_no[$key1],
										 'family_email_id'            => $request->family_email_id[$key1], 
										 'created_at'       => $current,
										 'created_user'     => $user_id,
									   );									 
						      DB::table('tbl_hr_family_details')->insert($data3); 						    
						 }

         foreach($request['qualification'] as $key2 => $n2)
					    { 
							 $data4=array
									   (
										 'qualification_id'      => $request->qualification[$key2],
										 'header_id'        => $header_id,
										 'college'           => $request->college[$key2],
										 'year_passing'      => $request->year_passing[$key2],
										 'passing_grade'      => $request->passing_grade[$key2],
										 'courses'            => $request->courses[$key2], 
										 'created_at'       => $current,
										 'created_user'     => $user_id,
									   );									 
						      DB::table('tbl_hr_education_details')->insert($data4); 						    
						 }
                  // $save->emp_code          	  = $request->emp_code;
                  // $save->emp_id   			      = $request->emp_id;
                  // $save->emp_name   			    = $request->emp_name;
                  // $save->emp_address   		    = $request->emp_address;
                  // $save->country_id   		    = $request->country;
                  // $save->city_id   			      = $request->city;
                  // $save->company_mob_no   	  = $request->company_mob_no;
                  // $save->personal_mob_no      = $request->personal_mob_no;
                  // $save->email_id   			    = $request->email_id;
                  // $save->password   			    = $request->password;
                  // $save->gender   			      = $request->gender;
                  // $save->image   				      = $path;
                  // $save->dob   				        = $request->dob;
                  // $save->hire_date   			    = $request->hire_date;
                  // $save->leave_date   		    = $request->leave_date; 
                  // $save->location   			    = $request->location; 
                  // $save->position   			    = $request->position; 
                  // $save->department   		    = $request->department; 
                  // $save->id_proof   			    = $request->id_proof; 
                  // $save->id_number   			    = $request->id_number; 
                  // $save->expiry_date   		    = $request->expiry_date; 
                  // $save->labour_rate_hourly   = $request->labour_rate_hourly; 
                  // $save->billing_rate_hourly  = $request->billing_rate_hourly; 
                  // $save->status            	  = $request->status;  
                  // $save->company_id           = $company_id;
                  // $save->created_user         = $user_id;
                  // $save->save();
 
                   

                  DB::commit();
                  return redirect(route('hr_employees_list'))->with('successMessage','HR Employee Added Successfully');	
                 
              }
  
              catch (\Exception $exception)
               {
                  dd($exception);
                  DB::rollback();
                  if ($exception->getCode() == 23000)
                   {

                      return redirect(route('hr_employees_list'))->with('alertMessage', "Please Reload The Page And Try Again"); 
                   }
                  else
                   {
               
    
                      return redirect(route('hr_employees_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
                   }
                  
               }
              catch (\Throwable $exception)
               {
                   

                      
                   DB::rollback();
                   return redirect(route('hr_employees_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
               }
  
          } 
      }

      
}
