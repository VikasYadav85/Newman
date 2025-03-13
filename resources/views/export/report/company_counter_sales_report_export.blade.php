
<br>
<br>
<br>
<br>
<br> 
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
        @if($report_type == 1)
			<th style="background:#25258e; color:white;" >Counter Sales No</th>
			<th style="background:#25258e; color:white;" >Invoice Date</th>
		
			<th style="background:#25258e; color:white;" >Customer Name</th>
			<th style="background:#25258e; color:white;" >Invoice Value</th>
			<th style="background:#25258e; color:white;" >Payment Status</th>
		@elseif($report_type == 2)
			<th style="background:#25258e; color:white;" >Counter Sales No</th>
			<th style="background:#25258e; color:white;" >Invoice Date</th>
			
			<th style="background:#25258e; color:white;" >Material Code</th>
			<th style="background:#25258e; color:white;" >Material Name</th>
			<th style="background:#25258e; color:white;" >Unit</th>
			<th style="background:#25258e; color:white;" >Unit Price</th>
			<th style="background:#25258e; color:white;" >Quantity</th>
			   <th style="background:#25258e; color:white;" >Total Value</th>
			
		@endif

		</tr>
		
    </thead>
	@php $total_base_sales  = array(); @endphp
	<tbody>

	@if($report_type == 1)

	@foreach($agent_id as $agent)
	
	<?php 
	    $payment_status1='';
			   $count= DB::table('tbl_route_invoice_header')->select('tbl_route_invoice_header.id')->where('tbl_route_invoice_header.warehouse_id','=',$wre[$agent])->get()->first();
				
				
				if(empty($count))
				{
					$payment_status1="Fully Paid";
				}else{
					$payment_status1="Fully Paid";
				}
				
	?>

	    <tr>

		    <td class='font-weight-bold  text-left'>{{$counter_number[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$date[$agent]}}</td>		    
		    <td class='font-weight-bold  text-left'>{{$customers[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$total[$agent]}}</td>
			<td class='font-weight-bold  text-left'>{{$payment_status1}}</td>
            		    
        </tr>

    @endforeach 

	@elseif($report_type == 2)

	@foreach($agent_id as $agent)

	    <tr>

			<td class='font-weight-bold  text-left'>{{$counter_number[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$date[$agent]}}</td>
			  <td class='font-weight-bold  text-left'>{{$material_c[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$material_d[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$unit[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$unit_price[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$quantity[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$total[$agent]}}</td>
		  
 

        </tr>

	
	@endforeach 
	<tr>
	<th style='background:#d27979; width:18%; font-weight: bold; text-align:right ' class='font-weight-bold text-right' colspan='7'>Total </th>
	<th style='background:#d27979; width:18%; font-weight: bold; text-align:left' class='font-weight-bold text-left' >{{number_format($final_total,2)}}</th>


	</tr>

	@endif
	
	 </tbody>   
</table>
<br>
