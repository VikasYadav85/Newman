<?php
namespace App\Http\Controllers;
use App\Models\CustomerModel;
use App\Models\SalesmanModel;
use App\Models\PromotionalPostModel;
use Session;
use Illuminate\Support\Facades\DB;
use Yajra\Datatables\Datatables;
use Illuminate\Http\Request;

class PromotionalPostController extends Controller
 {
   public function list(Request $request)
    { 
	   $current_date=date("Y-m-d");
	
       $where="";		
	   
	   if(count($request->all()) < 1)
	     {
		   $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$current_date."' and '".$current_date."'"; 
	     }
	   
	   if($request->fromdate!='')
	     {
		    $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$request->fromdate."' and '".$request->todate."'"; 
	     }
        
       if($request->salesman!='')
         {
            $where .= "AND salesman.id = '".$request->salesman."'";
         }
		 
	   if($request->customer!='')
		  {
			 $where .= "AND customer.id = '".$request->customer."'";
		  }
         
         $salesman =SalesmanModel::all()->sortByDesc('id')->where('salesman_type_id', '=', '3')->where('status', '=', 'active');
         $for_list = DB::select("SELECT riheader.*,salesman.salesman_name,salesman.salesman_code,customer.customer_code,customer.customer_name,promotion.material_code,promotion.material_name
			
			FROM tbl_promotional_post as riheader
			LEFT JOIN tbl_salesman as salesman on riheader.salesman=salesman.id 
			LEFT JOIN tbl_customer as customer on riheader.customer=customer.id 
			LEFT JOIN tbl_material_master as promotion on riheader.free_material=promotion.id 
			
			
			WHERE riheader.id IS NOT NULL ".$where."ORDER BY ID DESC ");  
			
		return view('Merchandising.promotional_post_list',compact('salesman','for_list')); 
    }
	
	public function promotional_post_list_ajax(Request $request)
     {
	  
		if ($request->ajax()) {
	  $current_date=date("Y-m-d");
	
       $where="";		
	   
	   if(count($request->all()) < 1)
	     {
		   $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$current_date."' and '".$current_date."'"; 
	     }
	   
	   if($request->fromdate!='')
	     {
		    $where .= " AND DATE_FORMAT(riheader.created_at, '%Y-%m-%d') between '".$request->fromdate."' and '".$request->todate."'"; 
	     }
        
       if($request->salesman!='')
         {
            $where .= "AND salesman.id = '".$request->salesman."'";
         }
		 
	   if($request->customer!='')
		  {
			 $where .= "AND customer.id = '".$request->customer."'";
		  }
         
         $salesman =SalesmanModel::all()->sortByDesc('id')->where('salesman_type_id', '=', '3')->where('status', '=', 'active');
		 
		
		 
		 $get_data = DB::select("SELECT riheader.*,salesman.salesman_name,salesman.salesman_code,customer.customer_code,customer.customer_name,promotion.material_code,promotion.material_name
			
			FROM tbl_promotional_post as riheader
			LEFT JOIN tbl_salesman as salesman on riheader.salesman=salesman.id 
			LEFT JOIN tbl_customer as customer on riheader.customer=customer.id 
			LEFT JOIN tbl_material_master as promotion on riheader.free_material=promotion.id 
			WHERE riheader.id IS NOT NULL ".$where."ORDER BY id DESC");  
		 
			  $promotion=array();
			 	foreach($get_data as $key=>$get_filter){
					 
                 $promotion[$key]['date'] = date('d-m-Y',strtotime($get_filter->created_at));
				 $promotion[$key]['material_code']=ucfirst($get_filter->material_code);
                 $promotion[$key]['material_name']=ucfirst($get_filter->material_name);
                 $promotion[$key]['invoice']    = ucfirst($get_filter->invoice);
                 $promotion[$key]['salesman_name']    = ucfirst($get_filter->salesman_name);
                 $promotion[$key]['customer_name'] =   ucfirst($get_filter->customer_name);
                 $promotion[$key]['phone'] =   $get_filter->phone;
                 $promotion[$key]['amount_spend'] =   $get_filter->amount_spend;
                 $promotion[$key]['id'] = $get_filter->id ; 
				}
				 
			  return Datatables::of($promotion)
			  ->addColumn('action', function ($promotion) {
				  $edit_button = '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="" data-target="#view' .$promotion['id'].'"><i class="fas fa-eye" aria-hidden="true"> View</i> </a> </ul>  </div>';
				    

				  return $edit_button;
			  })
			  ->rawColumns(['action'])
			  ->make(true);
					 
				  }
		 
    }
	

   public function get_customername_promotional_filter($id,$warehouse_url)
    { 
	  $salesman_route = DB::table('tbl_salesman')
			->select('tbl_salesman.route_id')
			->where('tbl_salesman.id', '=',$id)
			->get()->first();
		$material =CustomerModel::all()->sortByDesc('id')->where('status', '=', 'active')->where('customer_type', '=', '45')->where('route_id', '=',$salesman_route->route_id);
					
			?>
				<option  value="">     </option>
				<?php
				  foreach($material as $material_name)
					{
						?>
						<option <?php if($material_name->id==$warehouse_url) { echo "selected";} ?> value="<?php echo $material_name->id ?>"  ><?php echo $material_name->customer_code.' - '.$material_name->customer_name ?></option>	
						<?php		
					}
				
						//return response()->json($get_data);
	 }	
 }
