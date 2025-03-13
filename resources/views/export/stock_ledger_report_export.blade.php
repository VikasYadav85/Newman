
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
			<th style="background:#25258e; color:white;" >UOM</th>
			<th style="background:#25258e; color:white;" >Unit Price</th>
			<th style="background:#25258e; color:white;" >Opening Qty</th>
			<th style="background:#25258e; color:white;" >Receipt Qty</th>
			<th style="background:#25258e; color:white;" >Issued Qty</th>
			<th style="background:#25258e; color:white;" >Closing Qty</th>
			<th style="background:#25258e; color:white;" >Packing Size</th> 
			<th style="background:#25258e; color:white;" >Ctn</th>
			<th style="background:#25258e; color:white;" >Dzn</th>
			<th style="background:#25258e; color:white;" >Pcs</th>
			 
		</tr> 
    </thead> 
	 <tbody> 
	  
			@foreach($final_data['material_code'] as $stock_led=> $material_code ) 	
			<!-- $subtotals = $final_data['opening_qty'][$stock_led] + $final_data['ricipt_qty'][$stock_led] - $final_data['issue_qty'][$stock_led];
			$total = $subtotals;
			$totals = $subtotals/$final_data['packing_sizes'][$stock_led];
			$sum_total = $totals;  -->
			 <tr>
			<td class='font-weight-bold  text-left'>{{$material_code}}</td>
			<td class='font-weight-bold  text-left'>{{$final_data['material_name'][$stock_led]}}</td> 
			<td class='font-weight-bold  text-left'>{{$final_data['unit_notation'][$stock_led]}}</td> 
			<td class='font-weight-bold  text-right'>{{$final_data['unite_price'][$stock_led]}}</td> 
			<td class='font-weight-bold  text-right'>{{round($final_data['opening_qty'][$stock_led])}}</td> 
			<td class='font-weight-bold  text-right'>{{round($final_data['ricipt_qty'][$stock_led])}}</td> 
			<td class='font-weight-bold  text-right'>{{round($final_data['issue_qty'][$stock_led])}}</td> 
			<td class='font-weight-bold  text-right'>{{$subtotals}}</td> 
			<td class='font-weight-bold  text-right'>{{round($final_data['packing_sizes'][$stock_led])}}</td> 
			 
			<td class='font-weight-bold  text-right'>{{round($totals,1)}}</td>
			<td class='font-weight-bold  text-right'>".number_format(abs($totalsss))."</td> 
			<td class='font-weight-bold  text-right'>".$subtotals}}</td> 			
			</tr> 
			  
			@endforeach      
	 </tbody>   
</table>
<br>
