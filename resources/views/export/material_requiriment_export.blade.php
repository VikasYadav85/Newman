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
			 <th style="font-weight: bold;"  class="font-weight-bold ">Material Requirement </th>
			 <th ></th>
			 <th ></th> 
		 </tr>
</table>		 
 
         <table>
		 
			<tr>
				<th >Reference Date</th>
				<th >Reference No.</th>
				<th >Refernece Desciption</th>
				<th >Receipt/Requirement</th>
				<th >Quantity</th> 
			</tr>
			 

@foreach($get_opening_stock as  $key=>$get_opening)
   
	 <tr>		 
	  <td style="text-align:right;" >Opening Balance</td> 
	  <td style="text-align:right;" ></td> 
	  <td style="text-align:right;" ></td> 
	  <td style="text-align:right;" ></td> 
	  <td style="text-align:right;" >{{number_format($get_opening->opening_qty)}}</td> 
	  </tr>		  
	  
	  <?php   $total_opening = $get_opening->opening_qty; ?>	
	 @endforeach
	 <?php   $total_opening_qty =0;
	  $total_opens =0; ?>	
 <?php
$counts1=count($route_order_details);	?>	
		  @if($counts1 >0)
		     
	  @foreach($route_order_details as $key=> $row) 
	    
		<?php $total_opening_qty =  $total_opening;
		$total_open =  ($total_opening_qty - $row->base_qty);?>	
		 <tr>
		  <td style="text-align:right;">{{$row->created_at}}</td>
		  <td style="text-align:right;">{{$row->order_number}}</td> 
		  <td style="text-align:right;">{{$row->customer_name}}</td> 
		  <td style="text-align:right;">{{number_format($row->base_qty)}}</td> 
		  <td style="text-align:right;">{{number_format($total_open)}}</td> 			  
		  </tr> 
		  <?php 	$total_opens = $total_open;
			$total_opening -= $row->base_qty;   ?>	

	  @endforeach	
         @else
		 <?php	$total_opens = $total_opening; ?>
	 @endif


	 
	 <?php  $total_opening_qtys =  0;
		  $total_open_qty =  0;
		  $total_saless =0; ?>	
 <?php
 $counts2=count($sales_order_details);		?>	
		  @if($counts2 >0)
		     
	  @foreach($sales_order_details as $key=> $row) 
	    
		<?php $total_opening_qtys =  $total_opens;
			$total_open_qty =  ($total_opening_qtys - $row->base_qty); ?>	
		 <tr>
		  <td style="text-align:right;">{{$row->created_at}}</td>
		  <td style="text-align:right;">{{$row->company_order_number}}</td> 
		  <td style="text-align:right;">{{$row->customer_name}}</td> 
		  <td style="text-align:right;">{{number_format($row->base_qty)}}</td> 
		  <td style="text-align:right;">{{number_format($total_open_qty)}}</td> 			  
		  </tr> 
		  <?php 	$total_saless = $total_open_qty; 
			 $total_opens -= $row->base_qty;  ?>	

	  @endforeach	
         @else
		 <?php	$total_saless = $total_opens; ?>
	 @endif


	 <?php
	     $total_stock_reservation =  0;
		 $total_stock_reservation_qty =  0;
		 $final_total_stock =0;
		 ?>
	 <?php	 $counts5=count($stock_reservation_details);	 ?>
		 @if($counts5 >0)
		   
		 @foreach($stock_reservation_details as $key=> $row) 
		  		
		 <?php $total_stock_reservation =  $total_saless;
		   $total_stock_reservation_qty =  ($total_stock_reservation - $row->requested_qty); ?>
			$html .= "<tr>
			 <td style="text-align:right;">{{$row->created_at}}</td>
			 <td style="text-align:right;">{{$row->reservation_no}}</td> 
			 <td style="text-align:right;">Stock Reservation</td> 
			 <td style="text-align:right;">{{number_format($row->requested_qty)}}</td> 
			 <td style="text-align:right;">{{number_format($total_stock_reservation_qty)}}</td> 			  
			 ";
			 <?php $final_total_stock = $total_stock_reservation_qty; 
			$total_saless -= $row->requested_qty;	 ?>	 
			@endforeach		
	   @else  
	   <?php $final_total_stock = $total_saless;   ?>
	    @endif



		 
		 <?php    $total_sales_order =  0;
		  $total_sales_qty =  0;
		  $final_total =0; ?>	
		<?php
		 $counts3=count($prodcution_details);	?>	
		  @if($counts3 >0)
		     
	  @foreach($prodcution_details as $key=> $row) 
	    
		<?php  $total_sales_order =  $final_total_stock;
			$total_sales_qty =  ($total_sales_order + $row->qty_to_produced);  ?>	
		 <tr>
		  <td style="text-align:right;">{{$row->created_at}}</td>
		  <td style="text-align:right;">{{$row->production_order}}</td> 
		  <td style="text-align:right;">Production Order</td> 
		  <td style="text-align:right;">{{number_format($row->qty_to_produced)}}</td> 
		  <td style="text-align:right;">{{number_format($total_sales_qty)}}</td> 			  
		  </tr> 
		  <?php 	 $final_total = $total_sales_qty;  
			 $final_total_stock += $row->qty_to_produced;	 ?>	

		  @endforeach	
         @else
		 <?php		$final_total = $final_total_stock;   ?>
		 @endif
		  
		 <tr >
		<th style="background:#d27979; text-align: right; font-weight: bold; " colspan='4' >Available Stock </th> 
			<th style="background:#d27979; text-align: right; font-weight: bold;">{{number_format($final_total)}}</th>
        </tr> 
	  
	 
		</table>