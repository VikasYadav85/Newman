
<br>
<br>
<br>
<br>
<br>
  
   <table  >
   <thead>
    <tr style="background:#25258e; color:white;">  
       <th style="background:#25258e; color:white;"> Outlet Name</th> 
       <th style="background:#25258e; color:white;"> Owner Name</th> 
       <th style="background:#25258e; color:white;"> Contact No</th> 
       <th style="background:#25258e; color:white;"> Region</th> 
       <th style="background:#25258e; color:white;"> Sub Region</th> 
       <th style="background:#25258e; color:white;"> Customer Category</th> 
       <th style="background:#25258e; color:white;"> Address</th>   
       @foreach($get_data_material as  $rows)  
           <th style="background:#25258e; color:white;"> {{(isset($rows->material_name) ? $rows->material_name : 0)}}</th>  
		   @endforeach
		   @foreach($get_data_group as  $group)  
           <th style="background:#25258e; color:white;"> {{(isset($group->category_name) ? $group->category_name : 0)}}</th>  
		   @endforeach 
		   <th style="background:#25258e; color:white; text-align:right;" class='text-right'> Total</th>   
               </tr>
</thead>
<tbody> 
  
@foreach($get_data as $customer =>$customer_details) 
  <tr>
 <td class='font-weight-bold  text-left'>{{ucfirst($customer_details->customer_name)}}</td>
 <td class='font-weight-bold  text-left'>{{ucfirst($customer_details->owner_name)}}</td> 
 <td class='font-weight-bold  text-left'>{{ucfirst($customer_details->contact_no)}}</td> 
 <td class='font-weight-bold  text-left'>{{ucfirst($customer_details->region_name)}}</td> 
 <td class='font-weight-bold  text-left'>{{ucfirst($customer_details->sub_region_name)}}</td> 
 <td class='font-weight-bold  text-left'>{{ucfirst($customer_details->customer_category_name)}}</td> 
 <td class='font-weight-bold  text-left'>{{ucfirst($customer_details->address)}}</td> 
   
   @foreach($get_data_material as $mat => $material_de) 
      <?php
      $get_material_qty = DB::table('tbl_transaction_invoice_master as transcation_customer') 
      ->select('transcation_customer.customer_name', DB::raw('SUM(transcation_customer.base_qty) as base_qty'),
      'transcation_customer.material_code')
      ->where('transcation_customer.material_code',$material_de->id)
      ->where('transcation_customer.customer_name',$customer_details->customer_id)
      ->groupBy('transcation_customer.material_code')
      ->first();  
     ?>
   
  <td class='font-weight-bold  text-right'>{{(isset($get_material_qty->base_qty) ? $get_material_qty->base_qty : 0 )}}</td> 
       @endforeach 

	   @foreach($get_data_group as  $group) 
      <?php 
	   $get_data_group_loop = DB::table('tbl_transaction_invoice_master as transcation_customer') 
	   ->leftJoin('tbl_material_master', 'transcation_customer.material_code', '=', 'tbl_material_master.id') 
		->select('transcation_customer.customer_name as customer_id','transcation_customer.material_code',
		 DB::raw('SUM(transcation_customer.base_qty) as group_base_qty'),
	   'tbl_material_master.brand','tbl_material_master.material_category_id')
	   ->where('tbl_material_master.material_category_id',$group->material_category_id)
	   ->where('transcation_customer.customer_name',$customer_details->customer_id) 
		->groupBy('tbl_material_master.material_category_id') 
		->first(); 
     ?>
   
  <td class='font-weight-bold  text-right'>{{(isset($get_data_group_loop->group_base_qty) ? $get_data_group_loop->group_base_qty : 0 )}}</td> 
       @endforeach 

  <td class='font-weight-bold  text-right'>{{(isset($customer_details->total_base_qty) ? $customer_details->total_base_qty : 0 )}}</td> 
</tr>
     @endforeach 
	 
</tbody>
 
</table>
<br>
