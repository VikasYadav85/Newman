
<br>
<br>
<br>
<br>
<br>
<table>
    <thead>
	
		<tr style="background:#25258e; color:white;" >
        
                <th style='min-width:150px; text-align:left;' class='text-left'> Material Code</th>
                <th style='min-width:150px; text-align:left;' class='text-left'> Material Name</th> 
                <th style='min-width:150px; text-align:left;' class='text-left'> Brand</th> 
                <th style='min-width:150px; text-align:left;' class='text-left'> Material Group</th> 
                <th style='min-width:150px; text-align:left;' class='text-left'> UOM </th> 
                <th style='min-width:150px; text-align:right;' class='text-right'> Van Stock</th> 
                <th style='min-width:150px; text-align:right;' class='text-right'> Warehouse Stock</th> 
                <th style='min-width:150px; text-align:right;' class='text-right'> Transit Stock</th> 
                <th style='min-width:150px; text-align:right;' class='text-right'> Total Stock</th>  
                <th style='min-width:150px; text-align:right;' class='text-right'> Bad Stock</th>
			 
			 
		</tr> 
    </thead> 
	 <tbody> 
	 
    @if($report_selection==1){
	@foreach($final_data['material_code'] as $brandi=> $material_code )
	 
	    <tr> 

        <td class='font-weight-bold  text-left'>{{$material_code}}</td>
        <td class='font-weight-bold  text-left'>{{$final_data['material_name'][$brandi]}}</td> 
        <td class='font-weight-bold  text-left'>{{$final_data['brand'][$brandi]}}</td> 
        <td class='font-weight-bold  text-left'>{{$final_data['material_group'][$brandi]}}</td> 
        <td class='font-weight-bold  text-left'>{{$final_data['uom'][$brandi] == 1 ? '' :'Pcs'}}</td> 
        <td class='font-weight-bold  text-right'>{{$final_data['v_stock'][$brandi]}}</td> 
        <td class='font-weight-bold  text-right'>{{$final_data['w_stock'][$brandi]}}</td> 
        <td class='font-weight-bold  text-right'>{{$final_data['t_stock'][$brandi]}}</td> 
        <td class='font-weight-bold  text-right'>{{$final_data['total_stock'][$brandi]}}</td> 
        <td class='font-weight-bold  text-right'>{{$final_data['return_stock'][$brandi]}}</td>
		     
        </tr> 
    @endforeach    
	@else
	@foreach($final_data['material_code'] as $brandi=> $material_code )
	 
	    <tr> 
        <td class='font-weight-bold  text-left'>{{$material_code}}</td>
        <td class='font-weight-bold  text-left'>{{$final_data['material_name'][$brandi]}}</td> 
        <td class='font-weight-bold  text-left'>{{$final_data['brand'][$brandi]}}</td> 
        <td class='font-weight-bold  text-left'>{{$final_data['material_group'][$brandi]}}</td>
        <td class='font-weight-bold  text-left'>{{($final_data['uom'][$brandi] == 2 ? '' : 'Car')}}</td> 
        <td class='font-weight-bold  text-right'>{{$final_data['v_stock'][$brandi]}}</td> 
        <td class='font-weight-bold  text-right'>{{$final_data['w_stock'][$brandi]}}</td> 
        <td class='font-weight-bold  text-right'>{{$final_data['t_stock'][$brandi]}}</td> 
        <td class='font-weight-bold  text-right'>{{$final_data['total_stock'][$brandi]}}</td>
        <td class='font-weight-bold  text-right'>{{round($final_data['return_stock'][$brandi],1)}}</td>
		  
	    </tr> 
    @endforeach 
    @endif
	
	 </tbody>   
</table>
<br>
