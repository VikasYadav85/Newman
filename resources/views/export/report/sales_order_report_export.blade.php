
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
        @if($report_type == 1)
			<th style="background:#25258e; color:white;" >Order No.</th>
			<th style="background:#25258e; color:white;" > Order Date</th>
			<th style="background:#25258e; color:white;" >Customer Name</th>
			<th style="background:#25258e; color:white;" >Invoice Value</th>
			<th style="background:#25258e; color:white;" >Order Status</th>
		@elseif($report_type == 2)
			<th style="background:#25258e; color:white;" >Order No.</th>
			<th style="background:#25258e; color:white;" > Order Date</th>
			<th style="background:#25258e; color:white;" >Customer Name</th>

			<th style="background:#25258e; color:white;" >Material Code</th>
			<th style="background:#25258e; color:white;" >Material Description</th>
			<th style="background:#25258e; color:white;" >Unit</th>
			<th style="background:#25258e; color:white;" >Unit Price</th>
			<th style="background:#25258e; color:white;" >Order Qty</th>

			<th style="background:#25258e; color:white;" >Total Value</th>
			<th style="background:#25258e; color:white;" >Delivered Qty</th>
			<th style="background:#25258e; color:white;" >Delivered Value</th>
			<th style="background:#25258e; color:white;" >Pending Qty</th>
			<th style="background:#25258e; color:white;" >Order Status</th>
		@endif

		</tr>
		
    </thead>
	@php $total_base_sales  = array(); @endphp
	<tbody>

	@if($report_type == 1)

	@foreach($get_data1 as $key=>$details)

	      <tr>
		    <td class='font-weight-bold  text-left'>{{$details->order_number}}</td>
		    <td class='font-weight-bold  text-left'>{{date("d M Y g:i A",strtotime($details->created_at))}}</td>
		    <td class='font-weight-bold  text-left'>{{$details->customer_code}} - {{$details->customer_name}}</td>
		    <td class='font-weight-bold  text-right'>{{number_format($details->total,2)}}</td>
		    <td class='font-weight-bold  text-left'>{{($details->status == 0 ? 'Pending' : ($details->status == 1 ? 'Delivered' : ($details->status == 2 ? 'Invoice' : ($details->status == 3 ? 'Completed' : ($details->status == 5 ? 'Partially GRN' : ($details->status == 6 ? 'GRN Completed' : ($details->status == 7 ? 'Partially Invoice' : '') ) )) ) ))}} </td>
          </tr>

    @endforeach 

	@elseif($report_type == 2)

	@foreach($get_data1 as $key=>$details)

	      <tr>
		    <td class='font-weight-bold  text-left'>{{$details->order_number}}</td>
		    <td class='font-weight-bold  text-left'>{{date("d M Y g:i A",strtotime($details->created_at))}}</td>
		    <td class='font-weight-bold  text-left'>{{$details->customer_code}} - {{$details->customer_name}}</td>
		    <td class='font-weight-bold  text-left'>{{$details->material_code}}</td>
		    <td class='font-weight-bold  text-left'>{{$details->material_name}}</td>
		    <td class='font-weight-bold  text-left'>{{$details->unit_notation}}</td>
		    <td class='font-weight-bold  text-right'>{{number_format($details->unite_price,2)}}</td>
		    <td class='font-weight-bold  text-right'>{{number_format($details->quantity)}}</td>
            <td class='font-weight-bold  text-right'>{{number_format($details->total,2)}}</td>
			<td class='font-weight-bold  text-right'>{{number_format($details->quantity)}}</td>
			<td class='font-weight-bold  text-right'>{{number_format($details->total,2)}}</td> 
			<td class='font-weight-bold  text-right'>0</td>
		    <td class='font-weight-bold  text-right'>{{($details->status == 0 ? 'Pending' : ($details->status == 1 ? 'Delivered' : ($details->status == 2 ? 'Invoice' : ($details->status == 3 ? 'Completed' : ($details->status == 5 ? 'Partially GRN' : ($details->status == 6 ? 'GRN Completed' : ($details->status == 7 ? 'Partially Invoice' : '') ) )) ) ))}} </td>
          </tr>
 
	@endforeach
	<tr>
	<th style='background:#d27979; width:18%; font-weight: bold; text-align:right ' class='font-weight-bold text-right' colspan='12'>Total</th>
	<th style='background:#d27979; width:18%; font-weight: bold; text-align:left' class='font-weight-bold text-right'>{{number_format($final_total,2)}}</th>
 
	</tr>

	@endif
	
	 </tbody>   
</table>
<br>
