
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
			<th style="background:#25258e; color:white;" >Customer Segment</th>
			<th style="background:#25258e; color:white;" >Janaury</th>
			<th style="background:#25258e; color:white;" >Febraury</th>
			<th style="background:#25258e; color:white;" >March</th>
			<th style="background:#25258e; color:white;" >April</th>
			<th style="background:#25258e; color:white;" >May</th>
			<th style="background:#25258e; color:white;" >June</th>
			<th style="background:#25258e; color:white;" >July</th>
			<th style="background:#25258e; color:white;" >August</th>
			<th style="background:#25258e; color:white;" >September</th>
			<th style="background:#25258e; color:white;" >October</th>
			<th style="background:#25258e; color:white;" >November</th>
			<th style="background:#25258e; color:white;" >December</th>
			<th style="background:#25258e; color:white;" >Total Sales</th>
			 
		</tr>
		
    </thead>
	 @php $total_base_sales  = array(); @endphp
	 <tbody>
	 @foreach($final['customer_segment'] as $brandi=> $routename ) 
	    <tr>
		    <td class='font-weight-bold  text-left'>{{$routename}}</td>
		     
           @php $total_base=0; @endphp
				@foreach($month as $key => $route) 
				  
				   @if(!isset($total_base_sales[$route])) 
					  @php $total_base_sales[$route] = 0; @endphp
				   @endif
				   
				 
				@php
				
				$alter_date_sale   = isset($final['total_invoice_value'][$brandi][$route]) ? $final['total_invoice_value'][$brandi][$route] : 0; 
				$total_base  += $alter_date_sale;
				$total_base_sales[$route]    += $alter_date_sale;
				  
				  
				 @endphp
				  
                <td style=" text-align: right; font-weight-bold; " class='font-weight-bold  text-right'> {{number_format($alter_date_sale,2)}} </td>
                @endforeach 
				

			 <th style=" text-align: right; font-weight: bold; " class='font-weight-bold  text-right'>{{number_format($total_base,2)}}</th>
            
        </tr>
    @endforeach 
	    <tr >
			<th style="background:#d27979; text-align: left; font-weight: bold;" colspan='1' >Total  </th>
			@php   $total_item = 0; @endphp
			@foreach($month as $key => $route)  
			  @php
			  $total_invoice_value = isset($total_base_sales[$route]) ? $total_base_sales[$route] : 0; 
			   $total_item  += $total_invoice_value;
			  @endphp
		      <th style="background:#d27979; text-align: right; font-weight: bold;" >{{number_format($total_invoice_value,2)}}</th>
			 @endforeach
			 
			 
			<th style="background:#d27979; text-align: right; font-weight: bold;">{{number_format($total_item,2)}}</th>
        </tr> 
	
	 </tbody>   
</table>
<br>
