
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
			   
			<th style="background:#25258e; color:white;" >Material Code</th>
			<th style="background:#25258e; color:white;" >Material Discription</th>
			<th style="background:#25258e; color:white;" >Amount</th>
			<th style="background:#25258e; color:white;" >Rest Based On Selection</th>
			 
		</tr>
		 
    </thead>
	 @php $total_base_sales  = array(); @endphp
	 <tbody>
	 @foreach($final_data['item'] as $item_id => $item_name) 
	    <tr>
		    <td class='font-weight-bold  text-left'>{{$item_name}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['mat_name'][$item_id]}}</td>
		    <td class='font-weight-bold  text-left'>{{$final_data['amount'][$item_id]}}</td>
		     
           @php $alter_item_sales  = 0; @endphp
				@foreach($agent_id as $name) 
				  
				   @if(!isset($total_alter_sales[$name])) 
					  @php $total_alter_sales[$name] = 0; @endphp
				   @endif
				 @php
				 $alter_item_count = isset($final_data['sales'][$name][$item_id]) ? $final_data['sales'][$name][$item_id] : 0;
				$total_alter_sales[$name]  +=$alter_item_count;
				$alter_item_sales  +=$alter_item_count;
				  @endphp
				 
               <!-- <td style=" text-align: center; "> {{$alter_item_sales}} </td>-->
                @endforeach 
			 <th style=" text-align: center; font-weight: bold; " class='font-weight-bold  text-right'>{{$alter_item_sales}}</th>
             
        </tr>
    @endforeach 
	    <tr >
			<th style="background:#d27979;  text-align: right; font-weight: bold;" colspan='3' >Total</th>
			@php $total_item_alter_sales  = 0; @endphp
			@foreach($agent_id as $name) 
			  @php
				 $item_total_alter_sales = isset($total_alter_sales[$name]) ? $total_alter_sales[$name] :0;
			  $total_item_alter_sales += $item_total_alter_sales;
			  @endphp
		       
			 @endforeach
			 
			 
			<th style="background:#d27979; font-weight: bold; text-align: center;">{{$total_item_alter_sales}}</th>
        </tr> 
	
	 </tbody>   
</table>
<br>
