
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
			<th style="background:#25258e; color:white;">Item</th>
			<th style="background:#25258e; color:white;">Qty</th>
			<th style="background:#25258e; color:white;">Invoice Value</th>
			<th style="background:#25258e; color:white;">Return Value</th>
			<th style="background:#25258e; color:white;">Sales Value</th>
			  
		</tr> 
    </thead> 
	<tbody>
		 @php 
		   $total=0;
		   $total1=0;
		   $total2=0;
		 @endphp
         @foreach ($result as $get_invoice_data)
		   <tr> 
		    <td class='font-weight-bold  text-left'>{{$get_invoice_data->company_invoice_number}}</td>
		    <td class='font-weight-bold  text-left'>{{date("d-m-Y",strtotime($get_invoice_data->created_at))}}</td>
		    <td class='font-weight-bold  text-left'>{{$get_invoice_data->material_code}} - {{$get_invoice_data->material_name}}</td>
			<td class='font-weight-bold  text-right'>{{(isset($get_invoice_data->base_qty) ? $get_invoice_data->base_qty : '0')}} </td>
			<td class='font-weight-bold  text-right'>{{($get_invoice_data->record_type === 'Invoice' ? number_format($get_invoice_data->total, 2) : '0.00')}} </td>
			<td class='font-weight-bold  text-right'>{{($get_invoice_data->record_type === 'Return' ? number_format($get_invoice_data->total, 2) : '0.00')}} </td>
			<td class='font-weight-bold  text-right'>{{($get_invoice_data->record_type === 'Sale' ? number_format($get_invoice_data->total, 2) : '0.00')}} </td>
		  
		   </tr>

		    @if($get_invoice_data->record_type == 'Invoice') 
			  @php
				$total +=$get_invoice_data->total;
		      @endphp

			@endif
					 
			@if($get_invoice_data->record_type == 'Return') 
			   @php
                 $total1 +=$get_invoice_data->total;
			   @endphp

		    @endif
				
			@if($get_invoice_data->record_type == 'Sale') 
			  @php

				$total2 +=$get_invoice_data->total;
		      @endphp
            @endif
  
		 @endforeach
 
		    <tr>
				  <th class='text-right'></th>
				  <th class='text-right'></th>
				  <th class='text-right'></th>
				  <th class='text-right' scope="col">Total</th>
				  <th class='text-right' scope="col">{{number_format($total,2)}}</th> 
				  <th class='text-right' scope="col">{{number_format($total1,2)}}</th> 
				  <th class='text-right' scope="col">{{number_format($total2,2)}}</th> 
             </tr>
	 </tbody>     
</table>
<br>
