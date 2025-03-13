
<br>
<br>
<br>
<br>
<br>
  <table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
            <th style="background:#25258e; color:white;" >Material Code</th>
			<th style="background:#25258e; color:white;" >Material Name</th>
			<th style="background:#25258e; color:white;" >Brand</th>
			<th style="background:#25258e; color:white;" >Material Group</th>
			<th style="background:#25258e; color:white;" >Uom</th>
			 @if($report_selection==1)
			  <th style="background:#25258e; color:white;" > Warehouse Qty (PCS)</th>
			 @else 
			  <th style="background:#25258e; color:white;" > Warehouse Qty (CTN)</th>
			  <th style="background:#25258e; color:white;"  > Purchase Price</th> 
			  <th style="background:#25258e; color:white;"  > Selling Price</th> 
             @endif
	        @foreach($agent_name as $warehouse)
			 @if($report_selection==1)
		      <th style="background:#25258e; color:white;"  > {{$warehouse}} (PCS)</th> 
			 @else 
			  <th style="background:#25258e; color:white;"  > {{$warehouse}} (CTN)</th> 
			 @endif
			
		    @endforeach
			 <th style="background:#25258e; color:white;" >Total</th>
		</tr>  
    </thead> 
	<tbody> 
	 
	  @if($report_selection==1)
	   @foreach($final_data['material_id'] as $mat=> $material_id )
	 
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{$final_data['material_code'][$mat]}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['material_name'][$mat]}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['brand_name'][$mat]}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['category_name'][$mat]}}</td>
		    <td class='font-weight-bold  text-left'>{{($final_data['unit_notation'][$mat]==1?:'Pcs')}}</td>
		    <td class='font-weight-bold  text-left'>{{number_format($final_data['qty1'][$mat])}}</td>
		     
			@php 
			 $total=0;	

			@endphp
			 @foreach($get_data1 as $key=> $route) 
		       
			    @php
			    $get_route_w = DB::select("SELECT sum(qty) as route_w_qty, sum(bad_qty) as bad_q FROM `tbl_route_warehouse_stock` 
				where item_id=".$material_id." and route_warehouse_id=".$route->id."  group by item_id ");
				@endphp
				 
				@if(isset($get_route_w[0]))
			     
				  <td class='font-weight-bold  text-right '>{{number_format($get_route_w[0]->route_w_qty)}}</td> 
				  @php

				    $total += $get_route_w[0]->route_w_qty;
				  @endphp

				@else 
					
				  <td class='font-weight-bold  text-right '>0</td> 
				  
				@endif
				 
		@endforeach
	 
		 <td class='font-weight-bold  text-left'>{{number_format(round(($total + $final_data['qty1'][$mat]),1))}}</td>
			 
		</tr>
    @endforeach    
	 @else 
	 @foreach($final_data['material_id'] as $mat=> $material_id )
	  <?php 
		    $moving_price=DB::table('tbl_material_master')->where('id','=',$final_data['material_id'][$mat])->first();
		    $pricing_plan=DB::table('tbl_new_price')
				->leftJoin('tbl_pricing_plan','tbl_new_price.header_id','=','tbl_pricing_plan.id')
				->where("tbl_new_price.material_id",$final_data['material_id'][$mat])->where('tbl_pricing_plan.status','=','active')->where("tbl_new_price.uom_id",3)->first();	
		
			if($moving_price){
				$current_purchase_price=$moving_price->unit_price;
			if($current_purchase_price){
				$purchase_price = $moving_price->unit_price * $final_data['qty'][$mat];
			}else{
				$purchase_price = $final_data['unit_price'][$mat] * $final_data['qty'][$mat];
				$current_purchase_price=null;
			}
			
			}else{
				$purchase_price = $final_data['unit_price'][$mat] * $final_data['qty'][$mat];
				$current_purchase_price=null;
			}
			if($pricing_plan){
				$new_selling_price=$pricing_plan->new_price;
				if($new_selling_price){
				$selling_price=$pricing_plan->new_price * $final_data['qty'][$mat];
				}else{
					$selling_price=$final_data['new_price'][$mat] * $final_data['qty'][$mat];
					$new_selling_price=null;

				}
			}else{
				$selling_price=$final_data['new_price'][$mat] * $final_data['qty'][$mat];
				$new_selling_price=null;

			}
	  ?>
	 <tr> 
		  <td class='font-weight-bold  text-left'>{{$final_data['material_code'][$mat]}}</td>
		  <td class='font-weight-bold  text-left'>{{$final_data['material_name'][$mat]}}</td>
		  <td class='font-weight-bold  text-left'>{{$final_data['brand_name'][$mat]}}</td>
		  <td class='font-weight-bold  text-left'>{{$final_data['category_name'][$mat]}}</td>
		  <td class='font-weight-bold  text-left'>{{($final_data['unit_notation'][$mat]==2?:'Car')}}</td>
		  <td class='font-weight-bold  text-left'>{{number_format(round($final_data['qty1'][$mat],1))}}</td>
		  <td class='font-weight-bold  text-left'>{{number_format($purchase_price,2)}}</td>
		  <td class='font-weight-bold  text-left'>{{number_format($selling_price,2)}}</td>
		    @php 
			 $total=0;	 

			@endphp
		@foreach($get_data1 as $key=> $route) 
		      @php
			    $get_route_w = DB::select("SELECT sum(qty) as route_w_qty, sum(bad_qty) as bad_q, tbl_material_uom.packing_size FROM `tbl_route_warehouse_stock` 
				 LEFT JOIN tbl_material_uom on tbl_route_warehouse_stock.item_id = tbl_material_uom.material_id 
			     where item_id=".$material_id." and tbl_material_uom.uom_id = '2' and route_warehouse_id=".$route->id."  group by item_id ");
				 @endphp
				 
				@if(isset($get_route_w[0])) 
			    
				<td class='font-weight-bold  text-left'>{{number_format(round($get_route_w[0]->route_w_qty/$get_route_w[0]->packing_size,1))}}</td> 
				    @php

				     $total += ($get_route_w[0]->route_w_qty/$get_route_w[0]->packing_size);
					@endphp

				@else 
					
					 <td class='font-weight-bold  text-left'>0</td> 
				  @endif
					
			  
	        @endforeach 
		   <td class='font-weight-bold  text-left'>{{number_format(round(($total + $final_data['qty1'][$mat]),1))}}</td>
		
	 </tr> 
 @endforeach 

 @endif
	
	 </tbody>   
</table>
<br>
