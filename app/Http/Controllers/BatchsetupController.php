<?php

namespace App\Http\Controllers;

use App\Models\Batchsetup;
use Illuminate\Http\Request;
use App\Models\TypeModel;
use App\Models\ManageCodeModel;
use Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Yajra\Datatables\Datatables;
class BatchsetupController extends Controller
{
 

    public function list()
    {
        return view('Manufacturing.batch_setup_list');
    }
    public function batch_setup_ajax_list(Request $request)
    {
     
		ini_set('memory_limit',-1);
     
		if ($request->ajax()) {
			$role = login_role_info();
  
      $currentYear = Carbon::now()->year;

			$query = DB::table('tbl_batchsetups_header')
            ->select('tbl_batchsetups_header.*','tbl_type.type','tbl_type.material_code')
            ->leftJoin('tbl_type', 'tbl_type.id', '=', 'tbl_batchsetups_header.material_type')
            ->orderBy('tbl_batchsetups_header.id', 'desc');
    

      if ($request->year=='') {
    
          $query->whereYear('tbl_batchsetups_header.created_at', '=', $currentYear);
      }
	
			if ($request->year) {
				$query->whereYear('tbl_batchsetups_header.created_at', '=',$request->year);
			}
			$getData = $query->OrderBy('tbl_batchsetups_header.id','Desc')->get();
		

        
			$stockRequests=array();
  
			foreach ($getData as $key => $getFilters) 
			 {
				$stockRequests[$key]['material_type']   = ucfirst($getFilters->material_code).'-'.ucfirst($getFilters->type);
				$stockRequests[$key]['batch_type']      = ucfirst($getFilters->batch_type);
				$stockRequests[$key]['created_at']      = date('d-m-Y',strtotime($getFilters->created_at));
				$stockRequests[$key]['id']              = $getFilters->id;
			 }
				return Datatables::of($stockRequests) 

				->addColumn('action', function ($stockRequests) {
					// Your action column logic here
					$edit_button =   '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">
					<a class="dropdown-item" href="view_batch_setup/' .$stockRequests['id'].  '">
					<i class="fas fa-eye" aria-hidden="true"> View</i> </a><a class="dropdown-item" href="edit_batch_setup/' .$stockRequests['id'].  '">
					<i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>
					';
  
					
					   
					return $edit_button;
				})
				->rawColumns(['action'])
				->make(true);
			
	   }
	



    }


    public function create()
    {
		$last_code=null;
        $get_data = DB::table('tbl_type')
		->orderBy('id', 'DESC')
	    ->select('tbl_type.*')
         ->where('tbl_type.status','active')
		->get();   
		
		$data = DB::table('tbl_batchsetups_header')
              ->leftJoin('tbl_batchsetups_details', 'tbl_batchsetups_header.id', '=', 'tbl_batchsetups_details.header_id')
               ->select('tbl_batchsetups_header.id as header_id','tbl_batchsetups_header.material_type as mat_type','tbl_batchsetups_header.batch_type','tbl_batchsetups_details.*')
               ->get()->all(); 

	$data=array();
		if(!empty($data)){
			
			$result = DB::table('tbl_production_order_header')->select('tbl_production_order_header.batch_number','tbl_production_order_header.id') ->orderBy('id', 'DESC')->get()->first(); 

            if($result=='') 
              {  
                $getcode = DB::table('tbl_batchsetups_details')->select('tbl_batchsetups_details.batch_input_field as batch_number','tbl_batchsetups_details.id') ->orderBy('id', 'asc')->get()->first(); 
                $last_code = $getcode->batch_number;
              }
            else
              {
                 $getcode = $result->batch_number; 
                 $last_code = ++$getcode; 
              }

		}

        return view('Manufacturing.add_batch_setup',compact('get_data','data','last_code'));

        
    }
    public function index()
    {
		$last_code=null;
        $get_data = DB::table('tbl_type')
		->orderBy('id', 'DESC')
	    ->select('tbl_type.*')
         ->where('tbl_type.status','active')
		->get();   
		
		$data = DB::table('tbl_batchsetups_header')
              ->leftJoin('tbl_batchsetups_details', 'tbl_batchsetups_header.id', '=', 'tbl_batchsetups_details.header_id')
               ->select('tbl_batchsetups_header.id as header_id','tbl_batchsetups_header.material_type as mat_type','tbl_batchsetups_header.batch_type','tbl_batchsetups_details.*')
               ->get()->all(); 

	
		if(!empty($data)){
			
			$result = DB::table('tbl_production_order_header')->select('tbl_production_order_header.batch_number','tbl_production_order_header.id') ->orderBy('id', 'DESC')->get()->first(); 

            if($result=='') 
              {  
                $getcode = DB::table('tbl_batchsetups_details')->select('tbl_batchsetups_details.batch_input_field as batch_number','tbl_batchsetups_details.id') ->orderBy('id', 'asc')->get()->first(); 
                $last_code = $getcode->batch_number;
              }
            else
              {
                 $getcode = $result->batch_number; 
                 $last_code = ++$getcode; 
              }

		}

        return view('Manufacturing.batch_setup',compact('get_data','data','last_code'));

        
    }

 
  

    public function create_save(Request $request)
    {
 
        DB::beginTransaction();  
		try{

		 $user_id=Session::get('user_id'); 
         $current = Carbon::now();

		if($request->updated_id)
         {

           
/* 			$data3 = array(
                'material_type' => $request->materealtype,
                'batch_type' => $request->alphanumeric,
                'created_user' => $user_id,
                'created_at' => $current,
            );
     
            $header_id = DB::table('tbl_batchsetups_header')->insertGetId($data3); */

            DB::table('tbl_batchsetups_details')->where('header_id', $request->updated_id)->delete();
            
            foreach ($request['status'] as $key => $n) {
                $data2 = array(
                    'header_id' => $request->updated_id,
                    'particulars' => $key + 1,
                    'batch_input_field' => isset($request['input_field'][$key]) ? $request['input_field'][$key] : null,
                    'status' => isset($request['status'][$key]) ? $request['status'][$key] : null,
                    'created_at' => $current,
                );
                
            
                DB::table('tbl_batchsetups_details')->insert($data2);
            }
            
            
 
		}else{


            $check_material_type = DB::table('tbl_batchsetups_header')
            ->select('tbl_batchsetups_header.id as header_id','tbl_batchsetups_header.material_type as mat_type')
            ->where('tbl_batchsetups_header.material_type',$request->materealtype)
            ->first(); 
    
            if($check_material_type){
            return redirect(route('batch_setup_list'))->with('successMessage', 'Batch Already created by this Material Type');
            }

				$data3=array(

						'material_type'  =>  $request->materealtype,
						'batch_type'     =>  $request->alphanumeric,
						'created_user'   =>  $user_id, 
				        'created_at'     =>  $current,
				
					);

			   $header_id =DB::table('tbl_batchsetups_header')->insertGetId($data3);
			
               foreach ($request['status'] as $key => $n) {
                $data2 = array(
                    'header_id' => $header_id,
                    'particulars' => $key + 1,
                    'batch_input_field' => isset($request['input_field'][$key]) ? $request['input_field'][$key] : null,
                    'status' => isset($request['status'][$key]) ? $request['status'][$key] : null,
                    'created_at' => $current,
                );
            
                DB::table('tbl_batchsetups_details')->insert($data2);
            }
            
 
		      }
 
                DB::commit();
                return redirect(route('batch_setup_list'))->with('successMessage', 'Batch Setup Updated Successfully');
            	
			}

			catch (\Exception $exception)
			 {
				dd($exception);
				DB::rollback();
                return redirect(route('batch_setup_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				  
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
                 return redirect(route('batch_setup_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }


    }
    


    public function save(Request $request)
    {

        DB::beginTransaction(); 
		try{

		 $user_id=Session::get('user_id'); 
         $current = Carbon::now();

		 $data = DB::table('tbl_batchsetups_header')
               ->leftJoin('tbl_batchsetups_details', 'tbl_batchsetups_header.id', '=', 'tbl_batchsetups_details.header_id')
               ->select('tbl_batchsetups_header.id as header_id','tbl_batchsetups_header.material_type as mat_type','tbl_batchsetups_header.batch_type','tbl_batchsetups_details.*')
               ->get()->all(); 

               $check_material_type = DB::table('tbl_batchsetups_header')
               ->select('tbl_batchsetups_header.id as header_id','tbl_batchsetups_header.material_type as mat_type')
               ->where('tbl_batchsetups_header.material_type',$request->materealtype)
               ->first(); 

           if($check_material_type){
              return redirect(route('batch_setup_list'))->with('successMessage', 'Batch Already created by this Material Type');
           }

		if(!empty($data))
         {

			$data3=array(
				'material_type'  =>  $request->materealtype,
				'batch_type'     =>  $request->alphanumeric,
				'created_user'   =>  $user_id, 
		        'created_at'     =>  $current,
		
			);
 
		    $header_id =DB::table('tbl_batchsetups_header')->where('id',$data[0]->header_id)->update($data3);

			 DB::table('tbl_batchsetups_details')->where('header_id',$data[0]->header_id)->delete();
		
			foreach($request['input_field'] as $key => $n)
			 { 

					$data2=array( 
						'header_id'         => $header_id,
						'particulars'       => $key+1,
						'batch_input_field' => $request->input_field[$key],
						'status'            => $request->status[$key], 
						'created_at'        => $current,
					);
			
				DB::table('tbl_batchsetups_details')->insert($data2); 
			 }
 
		}else{

				$data3=array(

						'material_type'  =>  $request->materealtype,
						'batch_type'     =>  $request->alphanumeric,
						'created_user'   =>  $user_id, 
				        'created_at'     =>  $current,
				
					);

			   $header_id =DB::table('tbl_batchsetups_header')->insertGetId($data3);
			
			  foreach($request['input_field'] as $key => $n)
				{ 

					$data2=array( 
                        'header_id'          => $header_id,
                        'particulars'        => $key+1,
                        'batch_input_field'  => $request->input_field[$key],
                        'status'             => $request->status[$key], 
                        'created_at'         => $current,
					);
			
					DB::table('tbl_batchsetups_details')->insert($data2); 
				}
 
		      }
 
                DB::commit();
                return redirect(route('batch_setup'))->with('successMessage', 'Batch Setup Updated Successfully');
            	
			}

			catch (\Exception $exception)
			 {
				
				DB::rollback();
                return redirect(route('batch_setup'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				  
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
                 return redirect(route('batch_setup'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }


    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Batchsetup  $batchsetup
     * @return \Illuminate\Http\Response
     */
    public function view_batch_setup($id)
    {
		$get_data = DB::table('tbl_type')
		->orderBy('id', 'DESC')
	    ->select('tbl_type.*')
         ->where('tbl_type.status','active')
		->get();   
      
		$data = DB::table('tbl_batchsetups_header')
             
               ->select('tbl_batchsetups_header.id as header_id','tbl_batchsetups_header.material_type as mat_type','tbl_batchsetups_header.batch_type')
               ->where('tbl_batchsetups_header.id',$id)
               ->first(); 
			$detailsdata= DB::table('tbl_batchsetups_details')->where('header_id',$id)->get();
     
            return view('Manufacturing.view_batch_setup',compact('get_data','data','detailsdata'));

				


    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Batchsetup  $batchsetup
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $last_code=null;
        $get_data = DB::table('tbl_type')
		->orderBy('id', 'DESC')
	    ->select('tbl_type.*')
         ->where('tbl_type.status','active')
		->get();   
		
		$data = DB::table('tbl_batchsetups_header')
              ->leftJoin('tbl_batchsetups_details', 'tbl_batchsetups_header.id', '=', 'tbl_batchsetups_details.header_id')
               ->select('tbl_batchsetups_header.id as header_id','tbl_batchsetups_header.material_type as mat_type','tbl_batchsetups_header.batch_type','tbl_batchsetups_details.*')
               ->where('tbl_batchsetups_header.id',$id)
               ->get()->all(); 

	
		if(!empty($data)){
			
			$result = DB::table('tbl_production_order_header')->select('tbl_production_order_header.batch_number','tbl_production_order_header.id') ->orderBy('id', 'DESC')->get()->first(); 

            if($result=='') 
              {  
                $getcode = DB::table('tbl_batchsetups_details')->select('tbl_batchsetups_details.batch_input_field as batch_number','tbl_batchsetups_details.id') ->orderBy('id', 'asc')->get()->first(); 
                $last_code = $getcode->batch_number;
              }
            else
              {
                 $getcode = $result->batch_number; 
                 $last_code = ++$getcode; 
              }

		}

        return view('Manufacturing.add_batch_setup',compact('get_data','data','last_code'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Batchsetup  $batchsetup
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Batchsetup $batchsetup)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Batchsetup  $batchsetup
     * @return \Illuminate\Http\Response
     */
    public function destroy(Batchsetup $batchsetup)
    {
        //
    }
}
