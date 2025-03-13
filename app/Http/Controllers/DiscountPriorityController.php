<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\DiscountPriorityModel;
use App\Models\ManageCodeModel;
use Session;
use Illuminate\Support\Facades\DB;


class DiscountPriorityController extends Controller
 {
	
   public function add()
    { 

	// $category = DiscountPriorityModel::get()->where('id',1)->first();
           
    $category = DB::table('tbl_discount as discount')
    ->leftJoin('tbl_discount_priority as priority','discount.id','priority.discount_id')
    ->select(
        
        'priority.priority',
        'discount.from_date',
        'discount.to_date',
        'discount.discount_name',
        'discount.discount_on',
        'discount.id',

        )
    ->where('discount.discount_on',1)
    ->where('discount.status','active')
    ->get();


	$brand = DB::table('tbl_discount as discount')
    ->leftJoin('tbl_discount_priority as priority','discount.id','priority.discount_id')
    ->select(
        
        'priority.priority',
        'discount.from_date',
        'discount.to_date',
        'discount.discount_name',
        'discount.discount_on',
        'discount.id',

        )
    ->where('discount.discount_on',2)
    ->where('discount.status','active')
    ->get();

	$material = DB::table('tbl_discount as discount')
    ->leftJoin('tbl_discount_priority as priority','discount.id','priority.discount_id')
    ->select(
        
        'priority.priority',
        'discount.from_date',
        'discount.to_date',
        'discount.discount_name',
        'discount.discount_on',
        'discount.id',

        )
    ->where('discount.discount_on',3)
    ->where('discount.status','active')
    ->get();


	return view('Master_Configuration.discount_priority',compact('category','brand','material'));

    }
	
	
   public function save(Request $request)
    {	

        // for category
        $key = 0;
        $c = 'start';


        // for brand
        $key1 = 0;
        $b = 'start';

        // for material
        $key2 = 0;
        $m = 'start';

        

        while($c != 'end')
        {

            // for category 
            $c_set = 'category_'.$key;
            $c_priority_set = 'category_priority_'.$key;

            // for brand
            $b_set = 'brand_'.$key;
            $b_priority_set = 'brand_priority_'.$key;

            // for material
            $m_set = 'material_'.$key;
            $m_priority_set = 'material_priority_'.$key;


            if($request->$c_set){

                $get_data = DiscountPriorityModel::select("*")->where('discount_id',$request->$c_set)->get()->first();

                if($get_data != ''){

                    $sql =  DiscountPriorityModel::select("*")->where('discount_id',$request->$c_set)->get()->first();
                    
                    $sql->priority = $request->$c_priority_set;
                    $sql->save();
                    $get_data = '';

                }else{

                    $sql = new DiscountPriorityModel;
                    $sql->priority = $request->$c_priority_set;
                    $sql->discount_id = $request->$c_set;
                    $sql->save();

                }

            }
            else{
                $c = 'end';
            }

            $key++;
        }


        while($b != 'end')
        {

            // for brand
            $b_set = 'brand_'.$key1;
            $b_priority_set = 'brand_priority_'.$key1;


            if($request->$b_set){

                $get_data = DiscountPriorityModel::select("*")->where('discount_id',$request->$b_set)->get()->first();

                if($get_data != ''){

                    $sql =  DiscountPriorityModel::select("*")->where('discount_id',$request->$b_set)->get()->first();
                    
                    $sql->priority = $request->$b_priority_set;
                    $sql->save();
                    $get_data = '';

                }else{

                    $sql = new DiscountPriorityModel;
                    $sql->priority = $request->$b_priority_set;
                    $sql->discount_id = $request->$b_set;
                    $sql->save();

                }

            }
            else{
                $b = 'end';
            }

            $key1++;
        }



        while($m != 'end')
        {


            // for material
            $m_set = 'material_'.$key2;
            $m_priority_set = 'material_priority_'.$key2;


            if($request->$m_set){

                $get_data = DiscountPriorityModel::select("*")->where('discount_id',$request->$m_set)->get()->first();

                if($get_data != ''){

                    $sql =  DiscountPriorityModel::select("*")->where('discount_id',$request->$m_set)->get()->first();
                    
                    $sql->priority = $request->$m_priority_set;
                    $sql->save();
                    $get_data = '';

                }else{

                    $sql = new DiscountPriorityModel;
                    $sql->priority = $request->$m_priority_set;
                    $sql->discount_id = $request->$m_set;
                    $sql->save();

                }

            }
            else{
                $m = 'end';
            }

            $key2++;
        }


        return redirect(route('discount_priority'))->with('successMessage','Updated Successfully');			 	  
    	 
    }


 }
