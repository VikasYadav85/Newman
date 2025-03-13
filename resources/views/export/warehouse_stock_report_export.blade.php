
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	  @if($report_selection==1)
		<tr style="background:#25258e; color:white;" >
            <th style="background:#25258e; color:white;" >Material Code</th>
			<th style="background:#25258e; color:white;" >Material Name</th>
			<th style="background:#25258e; color:white;" >UOM</th>
			<th style="background:#25258e; color:white;" >Available Qty In PCS</th>
			<th style="background:#25258e; color:white;" >Bad Stock</th>
		</tr> 
      @else 
	    <tr style="background:#25258e; color:white;" >
            <th style="background:#25258e; color:white;" >Material Code</th>
			<th style="background:#25258e; color:white;" >Material Name</th>
			<th style="background:#25258e; color:white;" >UOM</th>
			<th style="background:#25258e; color:white;" >Available Qty In PCS</th>
			<th style="background:#25258e; color:white;" >Purchase Price</th>
			<th style="background:#25258e; color:white;" >Selling Price</th>
			<th style="background:#25258e; color:white;" >Packing Size</th> 
			<th style="background:#25258e; color:white;" >Ctn</th>
			<th style="background:#25258e; color:white;" >Dzn</th>
			<th style="background:#25258e; color:white;" >Pcs</th>
		</tr> 
	  @endif
    </thead> 
	 <tbody> 
	 @if($report_selection==1)
	  
	  @foreach($final_data['material_code'] as $brandi=> $material_code )
	 
	    <tr> 
		    <td class='font-weight-bold  text-left'>{{$material_code}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['material_name'][$brandi]}}</td>
			@if($report_selection == 1)
		    <td class='font-weight-bold  text-left'>Psc</td>
			@else
		    <td class='font-weight-bold  text-left'>Car</td>
			@endif
		    <td class='font-weight-bold  text-left'>{{number_format(round($final_data['qty'][$brandi],1))}}</td>
		    <td class='font-weight-bold  text-left'>{{number_format(round($final_data['return_stock'][$brandi],1))}}</td>
		     
        </tr> 
    @endforeach    
	@else
		@foreach($final_data['material_code'] as $brandi=> $material_code )
		
		<?php 
			$ctn=0; 
			$ctn_rem=0; 
			$dzn=0; 
			$dzn_rem=0; 
			$pcs=0; 
			$closing_price = 0;
			$get_packing_size=DB::table('tbl_material_uom')->where("material_id",$final_data['material_id'][$brandi])->where("uom_id",1)->first();
			$pricing_plan=DB::table('tbl_new_price')
				->leftJoin('tbl_pricing_plan','tbl_new_price.header_id','=','tbl_pricing_plan.id')
				->where("tbl_new_price.material_id",$final_data['material_id'][$brandi])->where('tbl_pricing_plan.status','=','active')->where("tbl_new_price.uom_id",3)->first();
			$pack=1;
			if($get_packing_size)
			{
			$pack=$get_packing_size->packing_size; 
			}
			else
			{

			}

			$ctn=intval($final_data['qty'][$brandi]/$pack);

			$ctn_rem=intval($final_data['qty'][$brandi]%$pack);

			if($ctn_rem>=12){
				$dzn=intval($ctn_rem/12);
				$dzn_rem=intval($ctn_rem%12);
				$pcs=$dzn_rem;
			}else{
				$pcs=$ctn_rem;

			}
			
			$moving_price = DB::table('tbl_material_master')->where('id','=',$final_data['material_id'][$brandi])->first();
				
			if($moving_price){
				$current_purchase_price=$moving_price->unit_price;
			if($current_purchase_price){
				$purchase_price = $moving_price->unit_price * $final_data['qty'][$brandi];
			}else{
				$purchase_price = $final_data['unit_price'][$brandi] * $final_data['qty'][$brandi];
				$current_purchase_price=null;
			}
			
			}else{
				$purchase_price = $final_data['unit_price'][$brandi] * $final_data['qty'][$brandi];
				$current_purchase_price=null;
			}
			if($pricing_plan){
				$new_selling_price=$pricing_plan->new_price;
				if($new_selling_price){
				$selling_price=$pricing_plan->new_price * $final_data['qty'][$brandi];
				}else{
					$selling_price=$final_data['new_price'][$brandi] * $final_data['qty'][$brandi];
					$new_selling_price=null;

				}
			}else{
				$selling_price=$final_data['new_price'][$brandi] * $final_data['qty'][$brandi];
				$new_selling_price=null;

			}  
		?>
		<tr>  
			<td class='font-weight-bold  text-left'>{{$material_code}}</td>
			<td class='font-weight-bold  text-left'>{{$final_data['material_name'][$brandi]}}</td>
			@if($report_selection == 1)
			<td class='font-weight-bold  text-left'>Psc</td>
			@else
			<td class='font-weight-bold  text-left'>Car</td>
			@endif
			<td class='font-weight-bold  text-left'>{{number_format(round($final_data['qty'][$brandi],1))}}</td>
			<td class='font-weight-bold  text-left'>{{number_format($purchase_price,2)}}</td>
		    <td class='font-weight-bold  text-left'>{{number_format($selling_price,2)}}</td>
		    <td class='font-weight-bold  text-left'>{{number_format($pack)}}</td>
		    <td class='font-weight-bold  text-left'>{{number_format($ctn)}}</td>
		    <td class='font-weight-bold  text-left'>{{number_format($dzn)}}</td>
		    <td class='font-weight-bold  text-left'>{{number_format($pcs)}}</td>
		</tr> 
	   @endforeach   
	@endif
	
	 </tbody>   
</table>
<br>
   