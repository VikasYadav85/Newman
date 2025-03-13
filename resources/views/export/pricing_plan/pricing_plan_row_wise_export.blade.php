         <table>
		 
         <thead>
					<tr style="background:#000000; color:white;">
					    <th style='background:#000000; color:white;'>S.No.</th>
						<th style='background:#000000; color:white;'>Material Code</th>
						<th style='background:#000000; color:white;' class='text-center'>Material Description</th>
						<th style='background:#000000; color:white;' class='text-center'>Packing Size</th>
						
						@foreach($material_uom as $mat_uom)
						    <th style='background:#000000; color:white;' class='text-center'> Old Price {{$mat_uom->unit_notation}} </th>
					    	<th style='background:#000000; color:white;' class='text-center'> New Price {{$mat_uom->unit_notation}} </th>
						@endforeach
					</tr>

					</thead>
	       @foreach($get_data_details as $key=>$details1)
		   <tr>
               <td class='font-weight-bold text-justify text-left'>{{$key+1}}</td>
				<td>{{$details1->material_code}}</td>
                <td>{{$details1->material_name}}</td>
                <?php   $uom_id=DB::table('tbl_material_master')
			                   ->select('tbl_material_master.id','tbl_material_master.uom_id')->where('id', '=',$details1->material_id)
							    ->first(); 
				 $packing_size=DB::table('tbl_material_uom')
			                   ->select('tbl_material_uom.*')->where('material_id', '=',$details1->material_id)
							   ->where('uom_id', '=',$uom_id->uom_id)->first(); 
					  ?>
				<td>{{$packing_size->packing_size}}</td>

                @foreach($material_uom as $mat_uom)
                        <td>{{isset($old_price[$details1->material_id][$mat_uom->id]) ?  $old_price[$details1->material_id][$mat_uom->id] :'' }}</td>
                        <td>{{isset($new_price[$details1->material_id][$mat_uom->id]) ?  $new_price[$details1->material_id][$mat_uom->id] :'' }}</td>
			    @endforeach
			   	
	
	       </tr>
			@endforeach
		</table>