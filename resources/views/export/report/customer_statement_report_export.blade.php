
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	    
		<tr style="background:#25258e; color:white;" >
			<th style="background:#25258e; color:white;" >Customer</th>
			  
			@foreach($agent_name as $column_name)
			 
			   <th style="background:#25258e; color:white; " >{{ $column_name }}</th>
			@endforeach
			 
			<th style="background:#25258e; color:white;">Total Outstanding </th>
			  
		</tr>
		  
    </thead>
	 @php $total_alter_sales = array(); @endphp
	 <tbody>
	 @foreach($final_data['cust'] as $item_id => $item_name) 
	    <tr>
		    <td class='font-weight-bold  text-left'>{{$item_name}}</td>
			 
            @php $alter_item_sales = 0; @endphp
		        
				@foreach($agent_id as $name) 
				 
				   @if(!isset($total_alter_sales[$name])) 
					  @php $total_alter_sales[$name] = 0; @endphp
				   @endif
				   
				@php
				  
				  $alter_item_count = isset($final_data['sales'][$name][$item_id]) ? $final_data['sales'][$name][$item_id] : 0;
				  $alter_item_sales  +=$alter_item_count;
				  $total_alter_sales[$name]+= $alter_item_count;
				   
				 @endphp  
				 
                <td> {{$alter_item_count}} </td>
                @endforeach 
				  
			 <th class='font-weight-bold  text-right'>{{$alter_item_sales}}</th>
            
        </tr>
    @endforeach 
	    <tr>   
			<th style="background:#d27979"  >Total Outstanding </th>
			@php $total_item_alter_sales = 0; @endphp
			@foreach($agent_id as $name) 
			  @php
				 $item_total_alter_sales = isset($total_alter_sales[$name]) ? $total_alter_sales[$name] : 0;
			     $total_item_alter_sales += $item_total_alter_sales;
			  @endphp
		      <th style="background:#d27979" >{{$item_total_alter_sales}}</th>
			 @endforeach
			 
			 
			<th style="background:#d27979">{{$total_item_alter_sales}}</th>
        </tr> 
	       
	 </tbody>   
</table>
<br>
