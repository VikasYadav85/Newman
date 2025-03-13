
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
			<th style="background:#25258e; color:white;" >Brand</th>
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
	 @php $column_total = array();  @endphp
	 @php  $row_total = 0; @endphp
	 @php  $sum_total = 0; @endphp
	 <tbody>
	 @foreach($final['route'] as $brandi=> $routename ) 
	    <tr>
		    <td class='font-weight-bold  text-left'>{{$routename}}</td>
		     
         @php   $total_base=0;	@endphp
				@foreach($month as $key => $route) 
				  
			   @if(!isset($total_base_sales[$route]))
				  @php $total_base_sales[$route] = 0; @endphp
			   @endif 
				@php
				
		 $total_base_sales[$route] += isset($final['total'][$brandi][$route]) ? $final['total'][$brandi][$route] : 0;
 
		   $alter_date_sale = isset($final['total'][$brandi][$route]) ? $final['total'][$brandi][$route] : 0;  
			$row_total += $alter_date_sale;
				   
				 @endphp
				  
                <td style=" text-align: right; font-weight-bold; " class='font-weight-bold  text-right'> {{number_format($alter_date_sale,2)}} </td>
                @endforeach 
				

			 <th style=" text-align: right; font-weight: bold; " class='font-weight-bold  text-right'>{{number_format($row_total,2)}}</th>
			@php 
			 $sum_total += $row_total;   
			 $row_total = 0;
		    @endphp 
        </tr> 
    @endforeach 
	    <tr >
			<th style="background:#d27979; text-align: left; font-weight: bold;" colspan='1' >Total  </th>
			 
			@foreach($total_base_sales as $key => $col)  
		      <th style="background:#d27979; text-align: right; font-weight: bold;" >{{number_format($col,2)}}</th>
			 @endforeach 
			<th style="background:#d27979; text-align: right; font-weight: bold;">{{number_format($sum_total,2)}}</th>
		 
        </tr> 
	
	 </tbody>   
</table>  
<br>
