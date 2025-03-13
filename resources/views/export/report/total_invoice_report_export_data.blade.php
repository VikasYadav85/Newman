
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
		<tr style="background:#25258e; color:white;" >
        
			<th style="background:#25258e; color:white;">Invoice Code</th>
			<th style="background:#25258e; color:white;">Invoice Date</th> 
			<th style="background:#25258e; color:white;">Customer Name</th>
			<th style="background:#25258e; color:white;">Source</th>
			@if($v_type1 == '1')
			<th style="background:#25258e; color:white;">Invoice Value</th>
			@endif
			@if($v_type1 == '2')
			<th style="background:#25258e; color:white;">Invoice Quantity</th>
            @endif

		</tr> 
    </thead> 
	<tbody>
		 @php 
		   $total=0;
		 @endphp
         @foreach ($get_invoice as $get_invoice_data)
		   <tr> 
		    <td class='font-weight-bold  text-left'>{{$get_invoice_data->company_invoice_number}}</td>
		    <td class='font-weight-bold  text-left'>{{date("d-m-Y",strtotime($get_invoice_data->created_at))}}</td>
		    <td class='font-weight-bold  text-left'>{{$get_invoice_data->customer_code}} - {{$get_invoice_data->customer_name}}</td>
			<td class='font-weight-bold  text-right'>{{$get_invoice_data->type1}} </td>
		   @if($v_type1 == '1')
		    <td class='font-weight-bold  text-right'>{{number_format($get_invoice_data->total_invoice_value,2)}} </td>
            @endif
			@if($v_type1 == '2')
		    <td class='font-weight-bold  text-right'>{{number_format($get_invoice_data->base_qty,2)}} </td>
            @endif
		   </tr>
		   @if($v_type1 == '1') 
		     @php

			  $total +=$get_invoice_data->total_invoice_value;
			 @endphp

			@endif

		   @if($v_type1 == '2')
		     @php

			 $total +=$get_invoice_data->base_qty;
			 @endphp

		   @endif

		 @endforeach
 
		    <tr>
				  <th class='text-right'></th>
				  <th class='text-right'></th>
				  <th class='text-right'></th>
				  <th class='text-right' scope="col">Total</th>
				  <th class='text-right' scope="col">{{number_format($total,2)}}</th> 
             </tr>
	 </tbody>     
</table>
<br>
