
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >

        @if($report_type == 1)
			<th style="background:#25258e; color:white;" >Stock Request No.</th>
			<th style="background:#25258e; color:white;" > Stock Request Date  </th>
			<th style="background:#25258e; color:white;" > Total Value</th>
			<th style="background:#25258e; color:white;" > Status </th>

		@elseif($report_type == 2)
			<th style="background:#25258e; color:white;" >Stock Request No.</th>
			<th style="background:#25258e; color:white;" > Stock Request Date </th>
			<th style="background:#25258e; color:white;" > Route No. </th>

			<th style="background:#25258e; color:white;" >Material Code</th>
			<th style="background:#25258e; color:white;" >Material Description</th>
			<th style="background:#25258e; color:white;" >Unit</th>
			<th style="background:#25258e; color:white;" >Unit Price</th>

			<th style="background:#25258e; color:white;" > Quantity</th>
			<th style="background:#25258e; color:white;" > Total Value </th>
		@endif

		</tr>
		
    </thead>
	@php $total_base_sales  = array(); @endphp
	<tbody>

	@if($report_type == 1)

	@foreach($agent_id as $agent)

	    <tr>
		
		    <td class='font-weight-bold  text-left'>{{$order_number[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$load_date[$agent]}}</td>
		    <td class='font-weight-bold  text-left' style='text-align: right;'>{{number_format($total_value[$agent],2)}}</td>
		    <td class='font-weight-bold  text-left'>{{ucfirst($status[$agent])}}</td>
            
        </tr>

    @endforeach 

	@elseif($report_type == 2)

	@foreach($agent_id as $agent)

	    <tr>
		
			<td class='font-weight-bold  text-left'>{{$order_number[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$load_date[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$route_c[$agent]}} - {{$route_n[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$material_c[$agent]}}</td>
		    <td class='font-weight-bold  text-left'>{{$material_d[$agent]}}</td>

		    <td class='font-weight-bold  text-left'>{{$unit[$agent]}}</td>
		    <td class='font-weight-bold  text-left' style='text-align: right;'>{{number_format($unit_price[$agent],2)}}</td>
		    <td class='font-weight-bold  text-left'>{{$quantity[$agent]}}</td>

		    <td class='font-weight-bold  text-left' style='text-align: right;'>{{number_format($total[$agent],2)}}</td>


        </tr>

		
	@endforeach
	<tr>
	<th style='background:#d27979; width:18%; font-weight: bold; text-align:right ' class='font-weight-bold text-right' colspan='8'>Total</th>
	<th style='background:#d27979; width:18%; font-weight: bold; text-align:left' class='font-weight-bold text-right'>{{number_format($final_total,2)}}</th>


	</tr>

	@endif
	
	 </tbody>   
</table>
<br>
