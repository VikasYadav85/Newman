
<br>
<br>
<br>
<br>
<br>

<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
       <table class='table table-bordered' id='myTable' style='width:100%;'>
        <thead>
					<tr style="background:#25258e; color:white;">
						<th style='background:#25258e; color:white;'>Material Code</th>
						<th style='background:#25258e; color:white;' class='text-center'>Material Discription</th>
						<th style='background:#25258e; color:white;' class='text-center'>UOM</th>
						<th style='background:#25258e; color:white;' class='text-right'>Invoice Quantity</th>
                        <th style='background:#25258e; color:white;' class='text-right'>Return Quantity</th>
						<th style='background:#25258e; color:white;' class='text-right'>Sales Quantity</th>
						 
					</tr>
				</thead> 
	  
				<tbody>
				  @php
					$alltotal =0;	
					$returntotal =0;	
					$final_data =0;
					$total_sales=array();
				  @endphp

				  @if(count($get_sales_material_wise)>0)
				@foreach($get_sales_material_wise as $key=> $material_data)
				<?php
				       
					   $query=DB::table("tbl_return_sales_header as h")
							->select(DB::raw("SUM(d.base_qty) as total1"),'item.id','h.region','h.subregion','h.route_id','h.warehouse_id','h.customer_id') 
							->leftjoin('tbl_return_sales_details as d','h.id','=','d.header_id')
							->leftjoin('tbl_material_master as item','d.material_id','=','item.id')
							->where('item.id',$material_data->item_id)
							->where('h.status','=','approved');
							 
							if ($from && $to) {
								$query->whereBetween(DB::raw("(STR_TO_DATE(h.created_at,'%Y-%m-%d'))"),[$from,$to]);
								}  
							  if ($region) {
									  $query->whereIn('h.region', explode(",",$region));
								}
							  if ($sub_region) {
									  $query->whereIn('h.subregion', explode(",",$sub_region));
								}
							  if ($route) {
									  $query->whereIn('h.route_id', explode(",",$route));
								}
							  if ($warehouse) {
									  $query->whereIn('h.warehouse_id', explode(",",$warehouse));
								}
							  if ($customer) {
									$query->whereIn('h.customer_id',explode(",",$customer));
							  }
							$get_return_sales_material_wise=$query->groupBy('d.material_id')->first(); 
					 
						if($get_return_sales_material_wise!=''){
						
							$return_qty = $get_return_sales_material_wise->total1;
							
						}else{
						
							$return_qty = 0;
							}
						
						$total_sales= $material_data->total - $return_qty;

				   ?>
				<tr>
					<td class='font-weight-bold text-justify text-left'>{{$material_data->mat_code}}</td>
					<td class='font-weight-bold text-justify text-left'>{{$material_data->material_name}} </td>
					<td class='font-weight-bold text-justify text-left'>PCS </td>
					<td class='font-weight-bold text-justify text-right' style='text-align:right'>{{number_format($material_data->total,2)}}</td>
                    <td class='font-weight-bold text-justify text-right' style='text-align:right'>{{number_format($return_qty,2)}}</td>
					<td class='font-weight-bold text-justify text-right' style='text-align:right'>{{number_format($total_sales,2)}}</td>
					 
			   </tr>
			      @php 
				        $alltotal      += $material_data->total;		
                        $returntotal   += $return_qty;		
                        $final_data     = abs(($returntotal)-($alltotal));	
					@endphp
			@endforeach
				     <tr>
						<th class='font-weight-bold text-justify ' style='text-align:left' colspan='3'>Total</th>
						<th class='font-weight-bold text-justify ' style='text-align:right'>{{number_format($alltotal,2)}}</th>
                        <th class='font-weight-bold text-justify ' style='text-align:right'>{{number_format($returntotal,2)}}</th>
						<th class='font-weight-bold text-justify ' style='text-align:right'>{{number_format($final_data,2)}}</th>
					 </tr>
					  
               @else
			       <tr>
                    <td class='font-weight-bold text-justify' style='text-align:center; color:red;' colspan='5'>No Data Found 
					</td>
					</tr>
			   @endif
					
		</tbody>
	  <tfoot>
			</tfoot>
	</table>
<br>
