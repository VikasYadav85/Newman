
<div class='panel panel-footer' style=' overflow-x: auto; width: 100%;'>
       <table class='table table-bordered' id='myTable' style='width:100%;'>
            <thead>
					<tr style="background:#000000; color:white;">
					    <th style='background:#000000; color:white;'>S.No.</th>
						<th style='background:#000000; color:white;'>Material Code</th>
						<th style='background:#000000; color:white;' class='text-center'>Material Name</th>
						<th style='background:#000000; color:white;' class='text-center'>Packing Size</th>
						
						@foreach($material_uom as $mat_uom)
						    <th style='background:#000000; color:white;' class='text-center'> Old Price {{$mat_uom->unit_notation}} </th>
					    	<th style='background:#000000; color:white;' class='text-center'> New Price {{$mat_uom->unit_notation}} </th>
						@endforeach
					</tr>

					</thead>
                <tbody>
				  @php $alltotal =0;	@endphp
				@foreach($material as $key=> $data)
				<tr>
				    <td class='font-weight-bold text-justify text-left'>{{$key+1}}</td>
					<td class='font-weight-bold text-justify text-left'>{{$data->material_code}}</td>
					<td class='font-weight-bold text-justify text-left'>{{$data->material_name}} </td>

					<?php   $packing_size=DB::table('tbl_material_uom')
			                   ->select('tbl_material_uom.*')->where('material_id', '=',$data->id)
							   ->where('uom_id', '=',1)->first(); 
					  ?>
                        
					  <td class='font-weight-bold text-justify text-left'>{{ isset($packing_size) ? $packing_size->packing_size : '' }} </td>

					   @foreach($material_uom as $mat_uom)
					        <?php   $material_uom_price=DB::table('tbl_material_uom')
			                   ->select('tbl_material_uom.*')->where('material_id', '=',$data->id)
							   ->where('uom_id', '=',$mat_uom->id)->get()->all() ?>
							<?php 
							   $uom_unit_price="0";
                                if(count($material_uom_price)>0 && $material_uom_price[0]->unit_price!=null)
								{
									$uom_unit_price=$material_uom_price[0]->unit_price;
						   
								}else{
									$uom_unit_price="0";
								}
							?>
					        <td style='background:#25258e; color:white;' class='text-center'>   {{$uom_unit_price}} </td>
					    	<td style='background:#25258e; color:white;' class='text-center'> </td>
						@endforeach
					 
			   </tr>
			     
			@endforeach
				     
					
		     </tbody>
	     	
	        <tfoot>

			</tfoot>
	</table>

