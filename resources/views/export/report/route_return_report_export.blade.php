
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
		<th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Material Code</th>
<th style="background:#25258e; color:white;" class='text-justify tfont-weight-bold  text-center'>Material Name</th>
			
			@foreach($agent_name as $column_name)
			   <th style="background:#25258e; color:white; " >{{ $column_name }}</th>
			@endforeach
			
			<th style="background:#25258e; color:white;">Total  Sales</th>
		</tr>
		
    </thead>
	 @php $total_base_sales  = array(); @endphp
	 <tbody>
	 @foreach($final_data['item'] as $item_id => $item_name) 
	    <tr>
		<td class='font-weight-bold  text-left'>{{$item_name}}</td>
			<td class='font-weight-bold  text-left'>{{$final_data['mat_name'][$item_id]}}</td>
			
           @php $base_item_sales  = 0; @endphp
				@foreach($agent_id as $name) 
				  
				   @if(!isset($total_base_sales[$name])) 
					  @php $total_base_sales[$name] = 0; @endphp
				   @endif
				   
				 
				@php
				
				  $base_item_count = isset($final_data['base'][$name][$item_id]) ? $final_data['base'][$name][$item_id] : 0;
				  $total_base_sales[$name]    += $base_item_count;
				  $base_item_sales +=$base_item_count;
				  
				  
				 @endphp
				 
                <td style=" text-align: center; "> {{$base_item_count}} </td>
                @endforeach 
				
			 <th style=" text-align: center; font-weight: bold; " class='font-weight-bold  text-right'>{{$base_item_sales}}</th>
            
        </tr>
    @endforeach 
	    <tr >
		<th style="background:#d27979; text-align: right; font-weight: bold;" colspan='2' >Total Sales </th>

			@php $total_item_base_sales  = 0; @endphp
			@foreach($agent_id as $name) 
			  @php
				 $item_total_base_sales  = isset($total_base_sales[$name]) ? $total_base_sales[$name] : 0;
			 	 $total_item_base_sales  += $item_total_base_sales;
			  @endphp
		      <th style="background:#d27979; text-align: center; font-weight: bold;" >{{$item_total_base_sales}}</th>
			 @endforeach
			 
			 
			<th style="background:#d27979; text-align: center; font-weight: bold;">{{$total_item_base_sales}}</th>
        </tr> 
	
	 </tbody>   
</table>
<br>
