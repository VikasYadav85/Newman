<!doctype html>
<html lang="en">

<head>
  <style>
    .float-container {
     
    
     }

  .float-child {
    width: 46%;
    float: left;
    padding: 20px;
	 
    
   }
   
   .float-container2 {
      border: 3px solid #fff;
       padding: 20px;
     }

  .float-child2 {
     width: 40%;
     float: left;
     border: 1px solid ;
   }
   
  </style>
</head>
<body>
         
		 <br>
		 <br>
		 <br>
		 <br> 
		 
		<center> <div><h1> Material Requirment</h1></div></center>
		 
<table style="border-collapse: collapse; width:100%;" border="1px solid">
	  <tr>
		<td style="width:60%;"> 
		   <table style="border-collapse: collapse; width:100%;">  
			   <tr>
				<td style="font-size:14px; width:30%;"><strong>Material :</strong></td>
				<td style="font-size:14px; width:80%;">{{$material_details->material_code}} - {{ucfirst($material_details->material_name)}}</td>
				</tr> 
				<tr>
				<td style="font-size:14px; width:30%;"><strong>To Date :</strong></td>
				<td style="font-size:14px; width:80%;">{{date("d M Y",strtotime($todate))}}</td>
				</tr>
				<tr>
				<td style="font-size:14px; width:30%;"><strong>Material Group :</strong></td>
				<td style="font-size:14px; width:80%;">{{$material_details->category_code}} - {{$material_details->category_name}}</td>
				</tr>
			  
		   </table>
		</td> 
		 
		<td style="width:40%;">
		   <table style="border-collapse: collapse; width:100%;">     
		   <tr>
			<td style="font-size:14px; width:60px;"><strong>From Date :</strong> </td>
			<td style="font-size:14px; width:70px;">{{date("d M Y",strtotime($fromdate))}}</td>
			</tr> 
			   
			 <tr>
				<td style="font-size:14px; width:60px;"><strong>Material Type :</strong> </td>
				<td style="font-size:14px; width:70px;">{{$material_details->type_code}} - {{$material_details->type}}</td>
			</tr> 
			 
			 <tr>
				<td style="font-size:14px; width:60px;">. </td>
				<td style="font-size:14px; width:70px;"> </td>
			</tr> 
		   </table> 
		</td>
	  </tr>
	</table>
<br>
		 
		<table style="border-collapse: collapse; width:100%;" border="1px solid">
		  <thead>
			<tr>
				<th style="width:10%; text-align: center;">Reference Date</th>
				<th style="width:10%; text-align: center;">Reference No. </th>
				<th style="width:25%; text-align: center;">Refernece Desciption</th>
				<th style="width:15%; text-align: center;">Receipt/Requirement</th>
				<th style="width:10%; text-align: center;">Quantity</th>     
			</tr>
		
		 <tbody id="dynmic_row">
		  
		  @foreach($get_opening_stock as $key=> $details)
		   
		    <tr id="row_0">
			 
			<td style="width: 15%; font-size:14px;" id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly> Opening Balance 
			 </label>
			</td>
 
			<td id="uitem_0"   style="width: 7%; font-size:14px;">
			 <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly> </label>
			</td>
				  
		    <td id="pitem_0" style="width: 10%; font-size:14px;">
		     <label style="float:right" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2"> 
		      </label> 
		    </td>
		   
			<td id="naitem_0" style="width: 10%; font-size:14px;">
			<label style="float:right" value="" readonly id="net_amount_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2 net_amount"> 
			 </label> 
			</td>
			
			<td id="titem_0" style="width: 12%; font-size:14px;">
			 <label  style="float:right" value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{number_format($details->opening_qty)}}
			 </label> 
			</td>			
	        </tr>
			<?php $total_opening = $details->opening_qty; ?>					   
		  @endforeach
		  <?php 
		    $total_opening_qty =0;
		    $total_opens =0; 
		  ?>	
          <?php
            $counts1=count($route_order_details);	?>	
	  @if($counts1 >0)		     
	   @foreach($route_order_details as $key=> $row) 	    
		<?php $total_opening_qty =  $total_opening;
		$total_open =  ($total_opening_qty - $row->base_qty);?>			 
		  <tr id="row_0">			 
			 <td style="width: 15%; font-size:14px;" id="mitem_0">
			  <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>  {{$row->created_at}}
			  </label>
			 </td>
  
			 <td id="uitem_0"   style="width: 7%; font-size:14px;">
			  <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$row->order_number}} </label>
			 </td>
				   
			 <td id="pitem_0" style="width: 10%; font-size:14px;">
			  <label style="float:right" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2"> 
			  {{$row->customer_name}} </label> 
			 </td>
			
			 <td id="naitem_0" style="width: 10%; font-size:14px;">
			 <label style="float:right" value="" readonly id="net_amount_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2 net_amount"> {{number_format($row->base_qty)}}
			  </label> 
			 </td>
			 
			 <td id="titem_0" style="width: 12%; font-size:14px;">
			  <label  style="float:right" value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{number_format($total_open)}}
			  </label> 
			 </td>			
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
         $counts2=count($sales_order_details);	
	  	?>	
		  @if($counts2 >0)
		     
	  @foreach($sales_order_details as $key=> $row) 
	    
		<?php $total_opening_qtys =  $total_opens;
			$total_open_qty =  ($total_opening_qtys - $row->base_qty); ?>	
		 
		  <tr id="row_0">			 
			 <td style="width: 15%; font-size:14px;" id="mitem_0">
			  <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>  {{$row->created_at}}
			  </label>
			 </td>
  
			 <td id="uitem_0"   style="width: 7%; font-size:14px;">
			  <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$row->company_order_number}} </label>
			 </td>
				   
			 <td id="pitem_0" style="width: 10%; font-size:14px;">
			  <label style="float:right" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2"> 
			  {{$row->customer_name}} </label> 
			 </td>
			
			 <td id="naitem_0" style="width: 10%; font-size:14px;">
			 <label style="float:right" value="" readonly id="net_amount_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2 net_amount"> {{number_format($row->base_qty)}}
			  </label> 
			 </td>
			 
			 <td id="titem_0" style="width: 12%; font-size:14px;">
			  <label  style="float:right" value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{number_format($total_open_qty)}}
			  </label> 
			 </td>			
			 </tr>
		  <?php 	$total_saless = $total_open_qty; 
			 $total_opens -= $row->base_qty;  ?>
	  @endforeach	
         @else
		 <?php	$total_saless = $total_opens; ?>
	 @endif


	 <?php  $total_stock_reservation =  0;
		 $total_stock_reservation_qty =  0;
		 $final_total_stock =0; ?>	
      <?php
         $counts5=count($stock_reservation_details);	
	  	?>	
		  @if($counts5 >0)
		     
	  @foreach($stock_reservation_details as $key=> $row) 
	    
		<?php $total_stock_reservation =  $total_saless;
		   $total_stock_reservation_qty =  ($total_stock_reservation - $row->requested_qty);  ?>	
		 
		  <tr id="row_0">			 
			 <td style="width: 15%; font-size:14px;" id="mitem_0">
			  <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>  {{$row->created_at}}
			  </label>
			 </td>
  
			 <td id="uitem_0"   style="width: 7%; font-size:14px;">
			  <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$row->reservation_no}} </label>
			 </td>
				   
			 <td id="pitem_0" style="width: 10%; font-size:14px;">
			  <label style="float:right" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2"> 
			  Stock Reservation </label> 
			 </td>
			
			 <td id="naitem_0" style="width: 10%; font-size:14px;">
			 <label style="float:right" value="" readonly id="net_amount_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2 net_amount"> {{number_format($row->requested_qty)}}
			  </label> 
			 </td>
			 
			 <td id="titem_0" style="width: 12%; font-size:14px;">
			  <label  style="float:right" value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{number_format($total_stock_reservation_qty)}}
			  </label> 
			 </td>			
			 </tr>
		  <?php 	$final_total_stock = $total_stock_reservation_qty; 
			$total_saless -= $row->requested_qty; ?>
	  @endforeach	
         @else
		 <?php	$final_total_stock = $total_saless;  ?>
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
		 
		  <tr id="row_0">			 
			 <td style="width: 15%; font-size:14px;" id="mitem_0">
			  <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>  {{$row->created_at}}
			  </label>
			 </td>
  
			 <td id="uitem_0"   style="width: 7%; font-size:14px;">
			  <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$row->production_order}} </label>
			 </td>
				   
			 <td id="pitem_0" style="width: 10%; font-size:14px;">
			  <label style="float:right" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2"> 
			  Production Order </label> 
			 </td>
			
			 <td id="naitem_0" style="width: 10%; font-size:14px;">
			 <label style="float:right" value="" readonly id="net_amount_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2 net_amount"> {{number_format($row->qty_to_produced)}}
			  </label> 
			 </td>
			 
			 <td id="titem_0" style="width: 12%; font-size:14px;">
			  <label  style="float:right" value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{number_format($total_sales_qty)}}
			  </label> 
			 </td>			
			 </tr>

		  <?php 
		             $final_total = $total_sales_qty; 
			         $final_total_stock += $row->qty_to_produced;	
		   ?>	

		  @endforeach	
         @else
		 <?php		$final_total = $final_total_stock;   ?>
		 @endif
		  
		 <tr >
		<th style="background:#d27979; text-align: right; font-weight: bold; " colspan='4' >Available Stock </th> 
			<th style="background:#d27979; text-align: right; font-weight: bold;">{{number_format($final_total)}}</th>
        </tr> 

 
		  </tbody>
	     </thead>
        </table>
      
	    
</body>    <!--app-main__outer-->
</html>

		   