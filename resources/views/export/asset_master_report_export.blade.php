<br>
<br>						
<br>
<br>
<br>
<?php
 							
							?>
				      <table> 
						 <tr> 
						  <th ></th>
						<th ></th>
						<th > 	</th>
					 <th style="font-weight: bold; text-align:right;" class="height: 1000px;"><h2>Company Name:</h2></th> 
						 <th style="font-weight: bold; text-align:left;" class="height: 1000px;">{{$company_details->company_name}}</th> 
						<th > </th>
						<th ></th>
						<th ></th> 
						<th ></th> 
						<th > </th> 
						<th > </th> 
						<th > </th> 
						<th > </th> 
						<th > </th> 
						<th ></th>  
						</tr> 
						</table>
						  <table> 
						 <tr>
						 <th></th>
						<th></th>
						<th ></th>
					 	<th ></th>
						 <th  style="font-weight: bold; text-align:left;" class="height: 1000px;"><h3>Asset Register <!-- Asset Master Report--></h3></th>
						<th ></th>
						<th ></th>
						<th ></th>
						<th ></th> 
						<th > </th> 
						<th > </th> 
						<th > </th> 
						<th > </th> 
						<th > </th> 
						<th ></th> 
						</tr>
						</table>
						 
 
         <table>
		 
			<tr>
				<th style="font-weight: bold;">Count</th>
				<th style="font-weight: bold;">Asset Description</th>
				<th style="font-weight: bold;">Asset Class	</th>
				<th style="font-weight: bold;">Asset Category	</th>
				<th style="font-weight: bold;">Serial No.</th>
				<th style="font-weight: bold;">Model</th>
				<th style="font-weight: bold;">Brand</th>
				<th style="font-weight: bold;">Manufacturer</th>     
				<th style="font-weight: bold;">Supplier</th> 
				<th style="font-weight: bold;">Purchase Date</th> 
				<th style="font-weight: bold;">Purchase Cost</th> 
				<th style="font-weight: bold;">End of Life Date</th> 
				<th style="font-weight: bold;">Acquisition Date</th> 
				<th style="font-weight: bold;">Asset Life (Month)</th> 
				<th style="font-weight: bold;">Status</th> 
			</tr>
			<?php
 $itemCount = 0;
 ?>
	       @foreach($get_data as $key => $assets)
		    <?php
		   			 $serial_no=$key + 1;
					 
                     $itemCount+=$assets->purchase_cost;
					 ?>
					 
		   <tr>  
					  
				<td style="text-align:right;">{{$serial_no}}</td>
				<td style="text-align:left;">{{$assets->asset_code}} - {{$assets->asset_description}}</td>
				<td style="text-align:left;">{{$assets->asset_class_name}}</td>
				<td style="text-align:left;">{{$assets->asset_category_name}}</td>
				<td style="text-align:left;">{{$assets->serial_number}}</td>	
				<td style="text-align:right;">{{$assets->model_number}}</td>	
				<td style="text-align:right;">{{$assets->brand}}</td>	
				<td style="text-align:right;">{{$assets->manufacturer}}</td> 	
				<td style="text-align:right;">{{$assets->supplier_name}}</td> 

				<?php if($assets->purchase_date==''){ ?>
				<td style="text-align:right;"> {{$assets->purchase_date}}</td>
		     	<?php	}else{ ?>
					<td style="text-align:right;"> {{date("d-M-Y", strtotime($assets->purchase_date))}}</td>
			    <?php	} ?>

				<td style="text-align:right;">{{number_format($assets->purchase_cost,2)}}</td>

				<?php if($assets->deprecation_start_date==''){ ?>
				<td style="text-align:right;"> {{$assets->deprecation_start_date}}</td>
		     	<?php	}else{ ?>
					<td style="text-align:right;"> {{date("d-M-Y", strtotime($assets->deprecation_start_date))}}</td>
			    <?php	} ?>

				<?php if($assets->aquisition_date==''){ ?>
				<td style="text-align:right;"> {{$assets->aquisition_date}}</td>
		     	<?php	}else{ ?>
					<td style="text-align:right;"> {{date("d-M-Y", strtotime($assets->aquisition_date))}}</td>
			    <?php	} ?> 
				 
				<td style="text-align:right;">{{$assets->asset_life}}</td>	
				<td style="text-align:right;">{{ucfirst($assets->status)}}</td>	 
	
	       </tr>
 			
			@endforeach
				<tr>
				<td style="min-width: 105px; font-weight: bold; text-align:right;"  class="font-weight-bold " colspan="14">Total</td>
                         <td style="min-width: 105px; font-weight: bold; text-align:right;" class="font-weight-bold ">{{number_format($itemCount,2)}}</td>
		       </tr>
		</table>
		 
