<?php
namespace App\Http\Controllers;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use App\Models\MaterialMasterModel;
use App\Models\MaterialCategoryModel;
use App\Models\MaterialCategoryNewModel;
use App\Models\BrandTypeModel;
use App\Models\TypeModel;
use Yajra\Datatables\Datatables;
use App\Models\UnitOfMeasurementModel;
use App\Models\ClientModel;
use App\Models\ManageCodeModel;
use App\Models\MaterialUomModel;
use Illuminate\Support\Facades\DB;
use App\Models\LoginDetailsModels;
use Session;
use Carbon\Carbon;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Http\Response;

class MaterialMasterController extends Controller
 {
  public function list()
   {

/* 	$get_data = DB::table('tbl_material_master')
	->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
	->leftJoin('tbl_type', 'tbl_material_master.material_types_id', '=','tbl_type.id') 
	->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=','tbl_brand_type.id') 

		  
	->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_code','tbl_unit_of_measurement.uom_name', 'tbl_type.type', 'tbl_type.type_code', 'tbl_brand_type.brand_code', 'tbl_brand_type.brand_name')
	->orderBy('id', 'DESC')->get();

foreach($get_data as $mat){

       $alt_packing_size=explode(",",$mat->alt_packing_size);
	   
	   $alt_unit_price=explode(",",$mat->alt_unit_price);
	   
	   $alt_dzn=$alt_unit_price[0]*12;


	   MaterialMasterModel::where("id",$mat->id)->update([
		                                                  "alt_unit_price"=>$alt_unit_price[0].','.$alt_unit_price[1].','.$alt_dzn
	   ]);

	  


	  DB::table('tbl_material_uom')->where("id",$mat->id)->where("uom_id",2)->update([
		"unit_price"=>$alt_dzn
	
	  ]);

	  DB::table('tbl_material_uom')->where("id",$mat->id)->where("uom_id",1)->update([
		"unit_price"=>$alt_unit_price[1]
	
	  ]);

	  DB::table('tbl_material_uom')->where("id",$mat->id)->where("uom_id",3)->update([
		"unit_price"=>$alt_unit_price[0]
	
	  ]);
	  
	  DB::table('tbl_new_price')->where("id",$mat->id)->where("uom_id",2)->update([
		                                                                           "new_price"=>$alt_dzn,
																				   "current_price"=>$alt_dzn
																				 ]);
} */

	    $details = new LoginDetailsModels;
		 $login_details=$details->login_details();
		 $warehouse=explode(",",$login_details['warehouse_id']);
		 $route=explode(",",$login_details['route_id']);
		if($login_details['role']==1)
		{
			  $get_data = DB::table('tbl_material_master')
			  ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			  ->leftJoin('tbl_type', 'tbl_material_master.material_types_id', '=','tbl_type.id') 
			  ->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=','tbl_brand_type.id') 

					
			  ->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_code','tbl_unit_of_measurement.uom_name', 'tbl_type.type', 'tbl_type.type_code', 'tbl_brand_type.brand_code', 'tbl_brand_type.brand_name')
			  ->where('tbl_material_master.material_types_id','=',3)
			  ->orderBy('id', 'DESC')->get();
		}else{
              $get_data = DB::table('tbl_material_master')
			  ->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
			  ->leftJoin('tbl_type', 'tbl_material_master.material_types_id', '=','tbl_type.id') 
			  ->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=','tbl_brand_type.id') 

					
			  ->select('tbl_material_master.*', 'tbl_unit_of_measurement.uom_code','tbl_unit_of_measurement.uom_name', 'tbl_type.type', 'tbl_type.type_code', 'tbl_brand_type.brand_code', 'tbl_brand_type.brand_name')
			  ->orderBy('id', 'DESC')->get();
          
		}			
		
	  return view('Master_Configuration.material_master_list',compact('get_data'));
    }
	 
   public function material_master_list_ajax(Request $request)
    	{

		if ($request->ajax()) {
 
		$role = login_role_info();
		$current_date=date("Y-m-d"); 
	 
	
		$get_data = DB::select("SELECT material_masters.id, material_masters.material_code,
		material_masters.material_name,material_masters.unit_price,
		uom_get.uom_name,uom_get.uom_code ,material_masters.status,material_masters.efris_posted,
		mat_type.type,mat_type.type_code,
		brand_type.brand_code,brand_type.brand_name
		FROM tbl_material_master as material_masters		
		LEFT JOIN tbl_unit_of_measurement as uom_get on material_masters.uom_id=uom_get.id
		LEFT JOIN tbl_type as mat_type on material_masters.material_types_id=mat_type.id	
		LEFT JOIN tbl_brand_type as brand_type on material_masters.brand=brand_type.id
		 
		WHERE material_masters.id IS NOT NULL  ORDER BY id DESC  "); 
		$array_data=array();
		foreach($get_data as $key=>$row){
			$array_data[$key]['type']      				    = $row->type;
		  	$array_data[$key]['material_code']  			= ucfirst($row->material_code);
			$array_data[$key]['material_name'] 	 	    	= ucfirst($row->material_name);
			$array_data[$key]['uom_name'] 	 	            = ucfirst($row->uom_name);
			$array_data[$key]['unit_price'] 	 	        =  number_format($row->unit_price,2);
			$array_data[$key]['brand_name'] 	 	        = ucfirst($row->brand_name); 
			$array_data[$key]['status'] 	 	            = ucfirst($row->status); 
			$array_data[$key]['id']         		        = $row->id;
			$array_data[$key]['efris_posted']         		        = $row->efris_posted;

		} 
		// dd($row);

		return Datatables::of($array_data)
		->addColumn('action', function ($array_data) {
		$edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> 
		<a class="dropdown-item" href="material_master/' .$array_data['id']. '"><i class="fas fa-edit" aria-hidden="true"> Edit</i> </a>
		<a class="dropdown-item" href="material_master_view/' .$array_data['id']. '"><i class="fas fa-eye" aria-hidden="true"> View</i> </a>'; 
		
		/*   if($array_data['efris_posted']=='0'){
			$edit_button .='<a class="dropdown-item" href="material_ifris_details/' .$array_data['id']. '"><i class="fas fa-sync"  aria-hidden="true"> Sync</i> </a>';
		  }  
		  if($array_data['efris_posted']=='1'){
			$edit_button .='<a class="dropdown-item" href="material_ifris_details/' .$array_data['id']. '"><i class="fas fa-upload"  aria-hidden="true"> Update in EFRIS</i> </a>';
		  }  */  
		return $edit_button;
		})
		->rawColumns(['action'])
		->make(true);

		}	
		 
    }
	
	
   public function view($id)
	{    
				  
		$uom =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
		//$get_data=MaterialMasterModel::find($id);
		$mrp_type=DB::table('tbl_mrp_type')->get();

		$get_data = DB::table('tbl_material_master')
		->leftJoin('tbl_unit_of_measurement', 'tbl_material_master.uom_id', '=', 'tbl_unit_of_measurement.id')
		->leftJoin('tbl_material_category', 'tbl_material_master.material_category_id', '=', 'tbl_material_category.id')
		->leftJoin('tbl_material_category_new', 'tbl_material_master.material_category_new_id', '=', 'tbl_material_category_new.id')
		->leftJoin('tbl_type', 'tbl_material_master.material_types_id', '=', 'tbl_type.id')
		->leftJoin('tbl_brand_type', 'tbl_material_master.brand', '=','tbl_brand_type.id') 

		->select('tbl_material_master.*','tbl_unit_of_measurement.uom_code', 'tbl_unit_of_measurement.uom_name','tbl_material_category.category_code','tbl_material_category.category_name','tbl_material_category_new.category_codes','tbl_material_category_new.category_names','tbl_type.type', 'tbl_brand_type.brand_code', 'tbl_brand_type.brand_name')
		->where('tbl_material_master.id',$id)   
		->first();
		if (!is_object($get_data)) { 
			return redirect(route('material_master_list'))->with('successMessage', "No Record Found");
			  } 
		if($get_data->efris_posted==1){
		    $efris="Posted";

		}else{
			$efris="Not Posted";
		}
		 
		 $res = DB::table('tbl_client')->select('tbl_client.max_uom')->first();

		 $uom_details =MaterialUomModel::all()->where('material_id', '=', $id);
		
		return view('Master_Configuration.material_master_view',compact('mrp_type','get_data','res','uom','uom_details','efris'));
	}
	
   public function add()
	{ 
	    $result = DB::table('tbl_material_master')
		  ->select('tbl_material_master.*')->get()->first();
		$material =MaterialCategoryModel::get()->sortByDesc('id')->where('status', '=', 'active');
		$uom =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('uom_type','=',1);
		$alt_uom =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$material_types_id =TypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$material_type_codes =TypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$material_category_new =MaterialCategoryNewModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$res = DB::table('tbl_client')->select('tbl_client.max_uom')->first();	
		
		$mrp_type=DB::table('tbl_mrp_type')->get();
		// dd($mrp_type);
		 // dd($material_category_new);
		return view('Master_Configuration.material_master',compact('mrp_type','material','uom','material_types_id','material_type_codes','res','material_category_new','alt_uom'));
    }
	
   public function edit($id)
	{
		$get_data=MaterialMasterModel::find($id);

		
     if (!is_object($get_data)) { 
	return redirect(route('material_master_list'))->with('successMessage', "No Record Found");
	  } 
		$material =MaterialCategoryModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$uom =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('uom_type','=',1);
		$alt_uom =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$get_uom1 =MaterialMasterModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$material_types_id =TypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$material_type_codes =TypeModel::all()->sortByDesc('id')->where('status', '=', 'active');
		$material_category_new =MaterialCategoryNewModel::all()->sortByDesc('id')->where('status', '=', 'active');
		//$last_code = $get_data->material_code;
		$mrp_type=DB::table('tbl_mrp_type')->get();
	
		$uom_details =MaterialUomModel::all()->where('material_id', '=', $id);
		$res = DB::table('tbl_client')->select('tbl_client.max_uom')->first();
		return view('Master_Configuration.material_master',compact('get_data','material','uom','res','get_uom1','material_types_id','material_type_codes','material_category_new','alt_uom','uom_details','mrp_type'));
		//dd($get_data);
    }
		
   public function save(Request $request)
	{	
	
	  $gl_code = DB::table('tbl_type')->select('gl_code')->where('id',$request->material_types_id)->get()->first();
       $current = Carbon::now();
		// getting uom notation from uom table
		$uom_not = array();
		$i = 0;
		$code = array();
		$codes = array();
		
		$uom_not = DB::table('tbl_unit_of_measurement as uom')->select('uom.unit_notation')->whereIn('id',$request->alt_uom)->get()->all();
		
        foreach($uom_not as $key[$i] => $value){
            
            $code[$i] = $value->unit_notation;
            $i++;
        }
		// $codes = array_reverse($code);
		
        $unit_notation = implode(",",$code);
		// dd($unit_notation);
		//end of getting uom code
		
		$alt_uom    = array();
		$alt_packing_size    = array();
		$alt_unit_price    = array();
		$data=new MaterialMasterModel;
	  
	    $material_images=$request->file('material_image');	   
		   if($material_images)
			 {  
	  
				$filenameWithExt = $request->file('material_image')->getClientOriginalName();
				// Get just filename
				$filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
				// Get just ext
				$extension = $request->file('material_image')->getClientOriginalExtension();
				//Filename to store
				$fileNameToStore = $filename.'_'.time().'.'.$extension;                       
				// Upload Image
				$path = $request->file('material_image')->    storeAs('public/material', $fileNameToStore);
			 }
		   elseif($request->updated_id !='' && $material_images == '')
			 {
				$old_path = MaterialMasterModel::find($request->updated_id);
				$path= $old_path->material_image;
			  }
		  else
			{
				$path = '';
			}		   
		
		  if($request->updated_id)
			{
		
			  foreach($request['alt_uom'] as $key => $n)
				{ 
					$alt_uom[$key] = $request->alt_uom[$key ];
					$alt_packing_size[$key] = $request->alt_packing_size[$key ];
					$alt_unit_price[$key]   =$request->alt_unit_price[$key ];

				}

			  $alt_uoms= implode(",",$alt_uom);
			  $alt_uoms_trim=rtrim($alt_uoms,',');

			  $alt_prices= implode(",",$alt_unit_price);
			  $alt_price_trim=rtrim($alt_prices,',');
			  
			 $data = MaterialMasterModel::find($request->updated_id);	

			 $data->material_types_id        =  $request->material_types_id;
			 $data->material_code            =  $request->material_type_codes;
			 $data->material_name            =  $request->material_name;
			 $data->material_category_new_id =  $request->material_category_new;
			 $data->uom_id                   =  $request->uom;
			 $data->unit_price               =  $request->unit_price;
			 $data->material_category_id     =  $request->material_category;
			 $data->brand                    =  $request->brand;
			 $data->excise                   =  $request->excise_amt;
			 $data->vat                      =  $request->vat;
			 $data->bar_code                 =  $request->bar_code;
			 $data->material_image           =  $path;
			 $data->net_weight               =  $request->net_weight;
			 $data->packing_size             =  $request->packing_size;
			 $data->shelf_life               =  $request->shelf_life;
			 $data->promotional_material     =  $request->promotional_material;
			 $data->sample_material          =  $request->sample_material;
			 $data->commodity_goods_id       =  $request->commodity_goods_id;
			 $data->excise_duty_code         =  $request->excise_duty_code;
			 $data->erp_material_code        =  $request->erp_material_code;
			//
			$data->mrp_type                  =  $request->mrp_type;
			$data->safety_qty                =  $request->safety_qty;
			$data->minimum_Qty               =  $request->minimum_Qty;
			$data->re_order_qty              =  $request->re_order_qty;
			//
			 $data->updated_user             =  Session::get('user_id');
			 $data->company_id               =  Session::get('company_id');
			 $data->status                   =  $request->status;
			
			 $data->alt_uom_name = $unit_notation;
			 $data->alt_uom=$alt_uoms_trim;
			 $data->alt_packing_size=implode(",",$alt_packing_size);
			 $data->alt_unit_price=$alt_price_trim;

			 
			if(isset($gl_code)){
			 $data->gl_code = $gl_code->gl_code;	
			}
			
			
			 $data->save();

			 $get_uom_details=MaterialUomModel::all()->sortByDesc('id')->where('material_id', '=', $request->updated_id);
			 if($get_uom_details!='')   
			{
             MaterialUomModel::where('material_id', '=', $request->updated_id)->delete();
			}
			 foreach($request['alt_uom'] as $key => $n)
			    { 
					$uom_not = DB::table('tbl_unit_of_measurement as uom')->select('uom.unit_notation')->where('id',$request->alt_uom[$key])->get()->first();
					if($request->alt_uom[$key]!='')
					{
					  $data2=array
					   (
						'material_id'     => $request->updated_id,
						'uom'             => $uom_not->unit_notation,
						'uom_id'          => $request->alt_uom[$key],
						'packing_size'    => $request->alt_packing_size[$key ],
						'unit_price'      => $request->alt_unit_price[$key ],
						'created_at'      => $current,
					   );
					 //  dd($data2);
					   DB::table('tbl_material_uom')->insert($data2);
					}

			    }
				
			return redirect(route('material_master_list'))->with('successMessage','Material master updated successfully');
		
	      } 
		else 
		  {
		    DB::beginTransaction();
		    try{

		   foreach($request['alt_uom'] as $key => $n)
			 { 
				$alt_uom[$key] = $request->alt_uom[$key ];
				$alt_packing_size[$key] = $request->alt_packing_size[$key ];
				$alt_unit_price[$key]   =$request->alt_unit_price[$key ];
				
			 }
			
			    $alt_uoms= implode(",",$alt_uom);
				$alt_uoms_trim=rtrim($alt_uoms,',');
				$alt_prices= implode(",",$alt_unit_price);
				$alt_price_trim=rtrim($alt_prices,',');	


				

				
				$data->material_types_id=$request->material_types_id;
				$data->material_code=$request->material_type_code;
				$data->material_name=$request->material_name;
				$data->material_category_new_id=$request->material_category_new;
				$data->uom_id=$request->uom;
				$data->unit_price=$request->unit_price;
			/* 	$data->moving_average_price=$request->unit_price; */
				$data->material_category_id=$request->material_category;
				$data->brand=$request->brand;
				$data->excise=$request->excise_amt;
				$data->vat=$request->vat;
				$data->bar_code=$request->bar_code;
				$data->material_image=$path;
				$data->net_weight=$request->net_weight;
				$data->packing_size=$request->packing_size;
				$data->shelf_life=$request->shelf_life;
				$data->promotional_material=$request->promotional_material;	
				$data->sample_material          =  $request->sample_material;			
				$data->commodity_goods_id       =  $request->commodity_goods_id;
				$data->excise_duty_code         =  $request->excise_duty_code;
				$data->erp_material_code=$request->erp_material_code;
				//
				$data->mrp_type                  =  $request->mrp_type;
				$data->safety_qty                =  $request->safety_qty;
				$data->minimum_Qty               =  $request->minimum_Qty;
				$data->re_order_qty              =  $request->re_order_qty;
			  //
				$data->created_user= Session::get('user_id');
				$data->company_id= Session::get('company_id');
				$data->status=$request->status;					
				$data->alt_uom=$alt_uoms_trim;
				$data->alt_packing_size=implode(",",$alt_packing_size);
				$data->alt_uom_name = $unit_notation;
				$data->alt_unit_price=$alt_price_trim;
				
				if(isset($gl_code)){
					$data->gl_code = $gl_code->gl_code;	
				}
// dd($data); 
				$data->save(); 


				
				foreach($request['alt_uom'] as $key => $n)
			    { 
					$uom_not = DB::table('tbl_unit_of_measurement as uom')->select('uom.unit_notation')->where('id',$request->alt_uom[$key])->get()->first();
					if($request->alt_uom[$key]!='')
					{
					  $data2=array
					   (
						'material_id'     => $data->id,
						'uom'             => $uom_not->unit_notation,
						'uom_id'          => $request->alt_uom[$key],
						'packing_size'    => $request->alt_packing_size[$key ],
						'unit_price'      => $request->alt_unit_price[$key ],
						'created_at'      => $current,
					   );

					   DB::table('tbl_material_uom')->insert($data2);
					}

			    }
				
		
				DB::commit();
				return redirect(route('material_master_list'))->with('successMessage','Material master added successfully');
	
			}

			catch (\Exception $exception)
			 {dd($exception);
				
				DB::rollback();

				if ($exception->getCode() == 23000)
				 {

					return redirect(route('material_master_list'))->with('alertMessage', 'Please Reload The Page And Try Again');
				 }
				else
				 {
					return redirect(route('material_master_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
				 }
				
			 }
		    catch (\Throwable $exception)
			 {
					
				 DB::rollback();
				 return redirect(route('material_master_list'))->with('alertMessage', 'Oops!!!, something went wrong, please try again.' . $exception->getMessage());
			 }

		  }	   	
     } 
	
	public function getUom()
	 {

		// Fetch Employees by Departmentid
		/*$empData['data'] = Employees::orderby("name","asc")
				->select('id','name')
				->where('department',$departmentid)
				->get();*/
				
	    $uom =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
	   // $alt_uom =UnitOfMeasurementModel::all()->sortByDesc('id')->where('status', '=', 'active');
		//dd($uom);
	    return response()->json($uom);

     }
		
    public function get_material_code($id)
	 {
			
		$result =MaterialMasterModel::get()->where('material_types_id','=',$id)->sortByDesc('material_types_id')->first();
		 
	    if($result=='') 
		  {
		  
			$getcode = TypeModel::where('id', $id)->first();
			$last_code = $getcode->material_code;
				
		  }
	    else{
			 $getcode = MaterialMasterModel::get()->where('material_types_id','=',$id)->last();
			 $last_code = ++$getcode->material_code;
			}
			 
          echo $last_code;
			 
	 }
	   
	public function get_material_cat($id,$edit)
	 {
		$result = DB::table('tbl_material_category')
			->select('tbl_material_category.*')
			->when(in_array($id, ['7', '3']), function ($query) {
				return $query->whereIn('material_type_id', ['7', '3']);
			}, function ($query) use ($id) {
				return $query->where('material_type_id', '=', $id);
			})
			->orderBy('id', 'desc')
			->get();
			 
		
		?>
		<option  value="">     </option>
		<?php
		foreach($result as $matcat)
		  {
			?>
			<option value="<?php echo $matcat->id ?>" <?php if($matcat->id == $edit) { echo "selected"; } ?> ><?php echo $matcat->category_code." - ".$matcat->category_name ?></option>	
			<?php		
		   }
		   
	 }
	
	public function get_material_brand($id,$edit)
	 {
			
	    $result =BrandTypeModel::get()->where('material_type','=',$id)->where('status', '=', 'active')->sortByDesc('id');
			
		?>
		<option  value="">     </option>
		<?php
		foreach($result as $brand)
		  {
			?>
			<option value="<?php echo $brand->id ?>" <?php if($brand->id == $edit) { echo "selected"; } ?> ><?php echo $brand->brand_code." - ".$brand->brand_name ?></option>	
			<?php		
		  }
	 } 
	   
			/* public function all_material_ifris_details()
			{   

				$get_data = DB::table('tbl_material_master') 
				->select('tbl_material_master.*','tbl_material_master.id as material_id',
				'tbl_material_master.material_code',
				'tbl_material_master.material_name',
				'tbl_material_master.unit_price as unit_price',
				'tbl_material_master.uom_id',
				'tbl_material_master.status',
				'tbl_material_master.vat') 
				->where('tbl_material_master.unit_price','>', '0')
				->where('tbl_material_master.status','=', 'active')
				->where('tbl_material_master.efris_posted', '0')
				->groupBy('tbl_material_master.id')
				->orderBy('id', 'DESC')->get();
				//dd($get_data);
			   
				$operationType=0;
				$mult_price = 0;
				$mult_dzn_price =0; 
				foreach($get_data as $key=> $value){ 
					//dd($value);
					$get_details = DB::table('tbl_material_uom') 
					->leftJoin('tbl_material_master','tbl_material_uom.material_id','=','tbl_material_master.id')
					->select('tbl_material_uom.*' )  
					->where('tbl_material_uom.material_id','=', $value->id) 
					->get()->all();
				 //  dd( $get_data,$get_details); 
			  	
				  $operationType=0;
				if($value->efris_posted=='0'){ 
				   $operationType='101'; 
				 }else{
				   $operationType='102'; 
			   }
	   
				$mult_price = 0;
				$mult_dzn_price =0;
				$mult_price = round(($get_details[0]->unit_price * $get_details[1]->packing_size),2) ; 
				$mult_dzn_price = round(($get_details[0]->unit_price * $get_details[2]->packing_size),2) ; 

				$goodsUpload = array(0 => array("operationType" => "$operationType", "goodsName" => $value->material_name, "goodsCode" =>  $value->material_code, "measureUnit" => "PP", "unitPrice" => $get_details[0]->unit_price , "currency" => "101", "commodityCategoryId" => "$value->commodity_goods_id", "haveExciseTax" => "102", "stockPrewarning" => "0", "havePieceUnit" => "101","pieceMeasureUnit" => "CT","pieceUnitPrice" => "$mult_price","packageScaledValue" => $get_details[1]->packing_size,"pieceScaledValue" => "1", "haveOtherUnit" => "101", "goodsOtherUnits" => array(array("otherScaled" => "1","otherUnit" => "DZN", "otherPrice" => "$mult_dzn_price", "packageScaled" => "12")))); 

			 
					$result =  $this->make_post('T130', $goodsUpload);
					// dd($result);  
					$resp = json_decode($result);
					if($result!="Partial failure!"){ 
						if(empty($resp)) { 
							DB::table('tbl_material_master')  
							->where('tbl_material_master.status','=', 'active')
							->where('tbl_material_master.material_code','=', $value->material_code)
							->update(['efris_posted' => '1' ]); 
						//	return redirect(route('material_master_list'))->with('successMessage','Synced item in EFRIS successfully');
						}   
					}else{
						$error_store=array
						(
							'enterface_code'     => 'T130',
							'error_massege'      => $result .' '. $value->material_code,
							'tin_no'             => '1015520022',
						);
							DB::table('tbl_efris_log_dashboard')->insert($error_store);  
							return redirect(route('material_master_list'))->with('alertMessage', $result);
						 } 
				}
			 
			} */

			public function all_material_ifris_details()
			{   
				$get_data = DB::table('tbl_material_master') 
				->select('tbl_material_master.*','tbl_material_master.id as material_id',
				'tbl_material_master.material_code',
				'tbl_material_master.material_name',
				'tbl_material_master.unit_price as unit_price',
				'tbl_material_master.uom_id',
				'tbl_material_master.status',
				'tbl_material_master.vat') 
				->where('tbl_material_master.unit_price','>', '0')
				->where('tbl_material_master.status','=', 'active')
				//->where('tbl_material_master.efris_posted', '0')
				->groupBy('tbl_material_master.id')
				->orderBy('id', 'DESC')->get();
				//dd($get_data);
			   
				$operationType=0;
				$mult_price = 0;
				$mult_dzn_price =0; 
				foreach($get_data as $key=> $value){ 
					//dd($value);
					$get_details = DB::table('tbl_material_uom') 
					->leftJoin('tbl_material_master','tbl_material_uom.material_id','=','tbl_material_master.id')
					->select('tbl_material_uom.*' )  
					->where('tbl_material_uom.material_id','=', $value->id) 
					->get()->all();
				//  dd( $get_data,$get_details); 
			  	
				  $operationType=0;
				if($value->efris_posted=='0'){ 
				   $operationType='101'; 
				 }else{
				   $operationType='102'; 
			   }
	   
				$mult_price = 0;
				$mult_dzn_price =0;
				$mult_price = round(($get_details[0]->unit_price * $get_details[1]->packing_size),2) ; 
				$mult_dzn_price = round(($get_details[0]->unit_price * $get_details[2]->packing_size),2) ; 

				$goodsUpload = array(0 => array("operationType" => "$operationType", "goodsName" => $value->material_name, "goodsCode" =>  $value->material_code, "measureUnit" => "PP", "unitPrice" => $get_details[0]->unit_price , "currency" => "101", "commodityCategoryId" => "$value->commodity_goods_id", "haveExciseTax" => "102", "stockPrewarning" => "0", "havePieceUnit" => "101","pieceMeasureUnit" => "CT","pieceUnitPrice" => "$mult_price","packageScaledValue" => $get_details[1]->packing_size,"pieceScaledValue" => "1", "haveOtherUnit" => "101", "goodsOtherUnits" => array(array("otherScaled" => "1","otherUnit" => "DZN", "otherPrice" => "$mult_dzn_price", "packageScaled" => "12")))); 
 
				/* 	if($value->efris_posted=='0'){   
						$operationType='101'; 
					  }else{
						$operationType='102'; 
					}  
				  $alt_packing_size=explode(",",$value->alt_packing_size); 
				  $alt_unit_price=explode(",",$value->alt_unit_price);
				  dd($alt_packing_size);
				$mult_price = round(($alt_unit_price[0] * $alt_packing_size[1]),2) ; 
			 
				$mult_dzn_price = round(($alt_unit_price[0] * $alt_packing_size[2]),2) ;  */
			/* 	$goodsUpload = array(0 => array("operationType" => "$operationType", "goodsName" => $value->material_name, "goodsCode" =>  $value->material_code, "measureUnit" => "PP", "unitPrice" => $get_details[0]->unit_price , "currency" => "101", "commodityCategoryId" => "$value->commodity_goods_id", "haveExciseTax" => "102", "stockPrewarning" => "0", "havePieceUnit" => "101","pieceMeasureUnit" => "CT","pieceUnitPrice" => "$mult_price","packageScaledValue" => $get_details[1]->packing_size,"pieceScaledValue" => "1", "haveOtherUnit" => "101", "goodsOtherUnits" => array(array("otherScaled" => "1","otherUnit" => "DZN", "otherPrice" => "$mult_dzn_price", "packageScaled" => "12"))));  */
				/* MaterialMasterModel::where("id",$value->id)->update([
					'efris_posted' => '1' ]); */
					
					$result =  $this->make_post('T130', $goodsUpload);
					// dd($result);  
					$resp = json_decode($result);
					if(/* $value->efris_posted=='0' && */ $result!="Partial failure!"){ 
						if(empty($resp)) { 
							DB::table('tbl_material_master')  
							->where('tbl_material_master.status','=', 'active')
							->where('tbl_material_master.material_code','=', $value->material_code)
							->update(['efris_posted' => '1' ]); 
						 	//return redirect(route('material_master_list'))->with('successMessage','Synced item in EFRIS successfully');
						}  
					}/* else if($value->efris_posted=='1' && $result!="Partial failure!"){
			  
						if(empty($resp)) {  
						 return redirect(route('material_master_list'))->with('successMessage','Synced item in EFRIS updated successfully ');
						} else {
						 return redirect(route('material_master_list'))->with('alertMessage','EFRIS Error ');
						}
						   
					}  */
					else{
						$error_store=array
						(
							'enterface_code'     => 'T130',
							'error_massege'      => $result .' '. $value->material_code,
							'tin_no'             => '1015520022',
						);
							DB::table('tbl_efris_log_dashboard')->insert($error_store);  
							return redirect(route('material_master_list'))->with('alertMessage', $result);
						 } 
				}
				//dd($result);
				 
			  
			/* 	$result =  $this->make_post('T130', $goodsUpload);
				// dd($result);  
				$resp = json_decode($result);
			// dd($resp); 
				if($result!="Partial failure!"){ 
					if(empty($resp)) { 
						DB::table('tbl_material_master')  
						->where('tbl_material_master.status','=', 'active')
						->where('tbl_material_master.material_code','=', $get_data->material_code)
						->update(['efris_posted' => '1' ]); 
						return redirect(route('material_master_list'))->with('successMessage','Synced item in EFRIS successfully');
					}  
		    	}else{
					$error_store=array
					(
						'enterface_code'     => 'T130',
						'error_massege'      => $result,
						'tin_no'             => '1015520022',
					);
						DB::table('tbl_efris_log_dashboard')->insert($error_store);  
						return redirect(route('material_master_list'))->with('alertMessage', $result);
			     	}  */
					 return redirect(route('material_master_list'))->with('successMessage','Synced item in EFRIS successfully');
			}
		 public function material_ifris_details($id)
		 {  
			//dd($id);
			 $get_data = DB::table('tbl_material_master') 
			 ->select('tbl_material_master.*','tbl_material_master.id as material_id',
			 'tbl_material_master.material_code',
			 'tbl_material_master.material_name',
			 'tbl_material_master.unit_price as unit_price',
			 'tbl_material_master.uom_id',
			 'tbl_material_master.status',
			 'tbl_material_master.vat') 
			 ->where('tbl_material_master.status','=', 'active')
			 ->where('tbl_material_master.id','=', $id)
			 ->groupBy('tbl_material_master.id')
			 ->get()->first();
 
			 $get_details = DB::table('tbl_material_uom') 
			 ->leftJoin('tbl_material_master','tbl_material_uom.material_id','=','tbl_material_master.id')
			 ->select('tbl_material_uom.*' )  
			 ->where('tbl_material_uom.material_id','=', $id) 
			 ->get()->all();
		  //  dd( $get_data,$get_details); 
		if($get_data->unit_price > 0){		
		   $operationType=0;
		 if($get_data->efris_posted=='0'){ 
			$operationType='101'; 
		  }else{
			$operationType='102'; 
		}

		 $mult_price = 0;
		 $mult_dzn_price =0;
		 $mult_price = round(($get_details[0]->unit_price * $get_details[1]->packing_size),2) ; 
		 $mult_dzn_price = round(($get_details[0]->unit_price * $get_details[2]->packing_size),2) ; 
		 $goodsUpload = array(0 => array("operationType" => "$operationType", "goodsName" => $get_data->material_name, "goodsCode" =>  $get_data->material_code, "measureUnit" => "PP", "unitPrice" => $get_details[0]->unit_price , "currency" => "101", "commodityCategoryId" => "$get_data->commodity_goods_id", "haveExciseTax" => "102", "stockPrewarning" => "0", "havePieceUnit" => "101","pieceMeasureUnit" => "CT","pieceUnitPrice" => "$mult_price","packageScaledValue" => $get_details[1]->packing_size,"pieceScaledValue" => "1", "haveOtherUnit" => "101", "goodsOtherUnits" => array(array("otherScaled" => "1","otherUnit" => "DZN", "otherPrice" => "$mult_dzn_price", "packageScaled" => "12")))); 

		     //  dd($goodsUpload); 
		 $result =  $this->make_post('T130', $goodsUpload);
	       // dd($result);  
		   $resp = json_decode($result);
		  // dd($resp); 
		   if($get_data->efris_posted=='0' && $result!="Partial failure!"){ 
			   if(empty($resp)) { 
					DB::table('tbl_material_master')  
					->where('tbl_material_master.status','=', 'active')
					->where('tbl_material_master.id','=', $id)
					->update(['efris_posted' => '1' ]); 
				   return redirect(route('material_master_list'))->with('successMessage','Synced item in EFRIS successfully');
			   } else {
				return redirect(route('material_master_list'))->with('alertMessage','EFRIS Error  ');
			   }
				
		   }else if($get_data->efris_posted=='1' && $result!="Partial failure!"){
			  
			   if(empty($resp)) {  
				return redirect(route('material_master_list'))->with('successMessage','Synced item in EFRIS updated successfully ');
			   } else {
				return redirect(route('material_master_list'))->with('alertMessage','EFRIS Error ');
			   }
				  
		   }else{
				  $error_store=array
				  (
				   'enterface_code'     => 'T130',
				   'error_massege'      => $result,
				   'tin_no'             => '1015520022',
				  );
				     DB::table('tbl_efris_log_dashboard')->insert($error_store);  
					return redirect(route('material_master_list'))->with('alertMessage', $result);
		   } 
		  
		}else{
			return redirect(route('material_master_list'))->with('alertMessage','EFRIS not allowed in price zero');
		}

	}
 
	 public function make_post($interfaceCode, $content)
		 {  
		  $deviceNo = "1015520022_01";
		  $data =  $this->fetchData();
		  $aesKey =  $this->getAESKey();
 
		  $json_content = json_encode($content); //request to get
		  // p($json_content);
		  $isAESEncrypted = openssl_encrypt($json_content, "aes-128-ecb", $aesKey);
 
		  if ($isAESEncrypted) {
			 $data['globalInfo']['interfaceCode'] = $interfaceCode;
			 $data['globalInfo']['deviceNo'] = $deviceNo;
			 $data['data']['content'] = $isAESEncrypted;
			 $data['data']['dataDescription']['codeType'] = "1";
			 $data['data']['dataDescription']['encryptCode'] = "2";
 
			 $privKey = $this->getPrivKey();
			 $isSigned = openssl_sign($isAESEncrypted, $signature, $privKey, OPENSSL_ALGO_SHA1);
			 if ($isSigned) {
				 $b4signature = base64_encode($signature);
				 // var_dump($b64signature); // var_dump
				 $data['data']['signature'] = $b4signature;
			 }
		 }
 
		 $jsonresp = $this->postReq($data);
		 $resp = json_decode($jsonresp);
		// dd($resp);
		 $return_status = $resp->{'returnStateInfo'};
		 $data = $resp->{'data'};
		 $b64enc_content = $data->{'content'};
		 if ($return_status->{'returnCode'} == '00' & $b64enc_content != "") {
			 // decrypt content
			 $content = openssl_decrypt($b64enc_content, "aes-128-ecb", $aesKey);
			 //Log::emergency($content);
			 return $content;
		 }
		 $content = openssl_decrypt($b64enc_content, "aes-128-ecb", $aesKey);
   
		 return $return_status->{'returnMessage'};
	
	 }
  
	 private function fetchData()
	 {
		 date_default_timezone_set("Africa/Nairobi");
 
		 return array("data" => array("content" => "", "signature" => "", "dataDescription" => array("codeType" => "0", "encryptCode" => "1", "zipCode" => "0")), "globalInfo" => array("appId" => "AP04", "version" => "1.1.20191201", "dataExchangeId" => "9230489223014123", "interfaceCode" => "T101", "requestTime" => date("Y-m-d H:i:s"), "requestCode" => "TP", "responseCode" => "TA", "userName" => "admin", "deviceMAC" => "FFFFFFFFFFFF", "deviceNo" => "", "tin" => "1015520022", "brn" => "", "taxpayerID" => "1", "longitude" => "116.397128", "latitude" => "39.916527", "extendField" => array("responseDateFormat" => "dd/MM/yyyy", "responseTimeFormat" => "dd/MM/yyyy HH:mm:ss")), "returnStateInfo" => array("returnCode" => "", "returnMessage" => ""));
 
	 }
 
	 private function getAESKey()
	 {
		 // GET AES KEY
		 $data = $this->fetchData();
		 $deviceNo = "1015520022_01";
		 $tin = "1015520022";
		 $brn = "";
		 $dataExchangeId = $this->guidv4();
 
		 $data['globalInfo']['interfaceCode'] = "T104";
		 $data['globalInfo']['dataExchangeId'] = $dataExchangeId;
		 $data['globalInfo']['deviceNo'] = $deviceNo;
		 $data['globalInfo']['tin'] = $tin;
		 $data['globalInfo']['brn'] = $brn;
		 
		 $resp = $this->postReq($data);
		 //  dd($resp);
		 $jsonresp = json_decode($resp); 
		 $b64content = $jsonresp->{'data'}->{'content'};
		 $content = json_decode(base64_decode($b64content, true)); 
		 $b64passowrdDes = $content->{'passowrdDes'};
		 $passowrdDes = base64_decode($b64passowrdDes); 
		 // read private key
		 $privKey = $this->getPrivKey(); 
		 $isDecrypted = openssl_private_decrypt($passowrdDes, $aesKey, $privKey, OPENSSL_PKCS1_PADDING); 
		  return  base64_decode($aesKey);
		 
	 }
 
	 private function guidv4($data = null)
	 {
		 // Generate 16 bytes (128 bits) of random data or use the data passed into the function.
		 $data = $data ?? random_bytes(16);
		 assert(strlen($data) == 16); 
		 // Set version to 0100
		 $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
		 // Set bits 6-7 to 10
		 $data[8] = chr(ord($data[8]) & 0x3f | 0x80); 
		 // Output the 36 character UUID.
		 return vsprintf('%s%s-%s-%s-%s-%s%s', str_split(bin2hex($data), 4));
	 }
 
	 private function postReq($data)
	   { 
		 $url = 'https://efristest.ura.go.ug/efrisws/ws/taapp/getInformation'; 
		 $curl = curl_init($url); 
		 curl_setopt_array($curl, array(CURLOPT_URL => $url, CURLOPT_RETURNTRANSFER => true, CURLOPT_ENCODING => '', CURLOPT_MAXREDIRS => 10, CURLOPT_TIMEOUT => 0, CURLOPT_SSL_VERIFYHOST => 0, CURLOPT_SSL_VERIFYPEER => 0, CURLOPT_FOLLOWLOCATION => true, CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, CURLOPT_CUSTOMREQUEST => 'POST', CURLOPT_POSTFIELDS => json_encode($data), CURLOPT_HTTPHEADER => array('Content-Type: application/json'),)); 
		 $rst = curl_exec($curl);
		 curl_close($curl); 
		 return $rst;
	 }
 
	 private function fetchUrl()
	 {
		 return "https://efristest.ura.go.ug/efrisws/ws/taapp/getInformation";
	 }
 
	 private function getPrivKey()
	 { 
		 // read private key
		 $pkpath= url('')."/../public/ppk_key/ssevdprivkey.p12";
		 $cert_store = file_get_contents($pkpath);
		 $isRead = openssl_pkcs12_read($cert_store, $cert_info, "1234");
		 return $cert_info['pkey'];
	 }
	   

	 public function material_store_image(Request $request)
	 {
 
		$path = $request->file('file')->getRealPath();
		$data22 = array_map('str_getcsv', file($path));
		$csv_data = array_slice($data22, 0, 2);
		$mat_id = array();

	//  / START purchasing Price UPLOAD /
		 $ctn_name='CAR';
		$dzn_name='DZN';
		$pcs_name='PCS';
		$ctn_id='1';
		$dzn_id='2';
		$pcs_id='3';
	   
		$dzn_size='12';
		$pcs_size='1';
	   foreach($data22 as $key => $details)
	   { 
		   if($key!=0){
				 if(!$details[0]==""){
					   $get_data = DB::table('tbl_material_master')
					   ->select('tbl_material_master.*')
					   ->where('tbl_material_master.material_code',$details[0])
					   ->orderBy('id', 'DESC')->first();
				  
					   if(is_object($get_data)){
						   
						   MaterialMasterModel::where("id",$get_data->id)->update([
								   "unit_price"=>str_replace(',', '', $details[5]),
								   "alt_uom"=>$pcs_id.','.$ctn_id.','.$dzn_id,
								   "alt_uom_name"=>$pcs_name.','.$ctn_name.','.$dzn_name,
								   "alt_packing_size"=>$pcs_size.','.$details[2].','.$dzn_size,
								   "alt_unit_price"=>str_replace(',', '', $details[5]).','.str_replace(',', '', $details[3]).','.str_replace(',', '', $details[4])
								]);
   
								
							   DB::table('tbl_material_uom')->where("id",$get_data->id)->where("uom_id",2)->update([
							   "unit_price"=>str_replace(',', '', $details[4])
						   
							   ]);
					   
							   DB::table('tbl_material_uom')->where("id",$get_data->id)->where("uom_id",1)->update([
							   "unit_price"=>str_replace(',', '', $details[3])
						   
							   ]);
					   
							   DB::table('tbl_material_uom')->where("id",$get_data->id)->where("uom_id",3)->update([
							   "unit_price"=>str_replace(',', '', $details[5])
						   
							   ]);
							 
					   }			
				 }
			 }
		   }	

		  exit;
		
  }
  
 }