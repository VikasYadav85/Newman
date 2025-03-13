
<br>
<br>
<br>
<br>
<br>

<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
       <table class='table table-bordered' id='myTable' style='width:100%;'>
        <thead>
					<tr style="background:#25258e; color:white;">
						<th style='background:#25258e; color:white;'>Material Code</th>
						<th style='background:#25258e; color:white;' class='text-center'>Material Discription</th>
						<th style='background:#25258e; color:white;' class='text-center'>UOM</th>
						<th style='background:#25258e; color:white;' class='text-right'>Quantity</th>
                        
					</tr>
				</thead> 
	  
				<tbody>
				  @php
				   $alltotal =0;
				   $allreturn =0;	
			       
				  @endphp
				  @if(count($get_sales_material_wise)>0)
				@foreach($get_sales_material_wise as $key=> $data)
				 
				<tr>
					<td class='font-weight-bold text-justify text-left'>{{$data->mat_code}}</td>
					<td class='font-weight-bold text-justify text-left'>{{$data->material_name}} </td>
					<td class='font-weight-bold text-justify text-left'>PCS </td>
					<td class='font-weight-bold text-justify text-right' style='text-align:right'>{{number_format($data->total,2)}}</td>
                    
			   </tr>
			      @php 
				    $alltotal   += $data->total;
					 
					@endphp
			@endforeach
				     <tr>
						<th class='font-weight-bold text-justify ' style='text-align:left' colspan='3'>Quantity</th>
						<th class='font-weight-bold text-justify ' style='text-align:right'>{{number_format($alltotal,2)}}</th>
					 </tr>
					  
               @else
			       <tr>
                    <td class='font-weight-bold text-justify' style='text-align:center; color:red;' colspan='5'>No Data Found 
					</td>
					</tr>
			   @endif
					
		</tbody>
	  <tfoot>
			</tfoot>
	</table>
<br>
