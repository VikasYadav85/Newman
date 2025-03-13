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
        <div class="float-container">

		  <div class="float-child">
			<img src="{{asset('/public/images/logos/elitesotlab.png')}}"   alt="Elite SoftLab  height="50px">
		  </div>
		  
		  <div class="float-child">
		    <table>
			  <tr><td style="font-size:14px;"><strong>Address: </strong></td><td style="font-size:14px;">{{$get_data->address}}</td></tr>
			  <tr><td style="font-size:14px;"><strong>Tel: </strong></td><td style="font-size:14px;">{{$get_data->contact_no}}</td></tr>
			  <tr><td style="font-size:14px;"><strong>Email: </strong></td><td style="font-size:14px;">{{$get_data->email}}</td></tr>
			  <tr><td style="font-size:14px;"><strong>TIN No: </strong></td><td style="font-size:14px;"> {{$get_data->tin_no}}</td></tr>
			</table>
			
		  </div>
  
         </div>
		 <br>
		 <br>
		 <br>
		 <br>
		 <br>
		 <br>
		 <br>
		 
		 
		 
		<center> <div><h1>Counter Sales</h1></div></center>
		
      <table style="border-collapse: collapse; width:100%;" border="1px solid">
		  <tr>
		    <td> 
			   <table style="border-collapse: collapse; width:100%;"> 
			     <tr><td style="font-size:14px;"><strong>Distributor: </strong></td><td style="font-size:14px;">{{$get_data->customer_code}}-{{$get_data->customer_name}}</td></tr>
				 <tr><td style="font-size:14px;"><strong>Warehouse: </strong></td><td style="font-size:14px;">{{$get_data->warehouse_code}}-{{$get_data->warehouse_name}}</td></tr>
			     <tr><td style="font-size:14px;"><strong>Address: </strong></td><td style="font-size:14px;">{{$get_data->address}}</td></tr>
			     <tr><td style="font-size:14px;"><strong>TIN No: </strong></td><td style="font-size:14px;">{{$get_data->tin_no}}</td></tr>
			     <tr><td style="font-size:14px;"><strong>Telphone: </strong> </td><td style="font-size:14px;">{{$get_data->contact_no}}</td></tr>
			     <tr><td style="font-size:14px;"><strong>Email: </strong></td><td style="font-size:14px;">{{$get_data->email}}</td></tr>
			   </table>
			</td> 
			
		
			<td>
			   <table style="border-collapse: collapse; width:100%;"> 
			     <tr>
				   <td style="font-size:14px;"><strong>Counter Sales Number: </strong></td>
					<td style="font-size:14px;">{{$get_data->counter_sales_no}}</td>
				  </tr>
                  <tr>				  
					<td style="font-size:14px;" ><strong>Date: </strong></td>
					<td style="font-size:14px;">{{date("d M Y", strtotime($get_data->created_at))}}</td>
				 
				 </tr>
				
			     <tr><td style="font-size:14px;"><strong>Comment: </strong></td><td style="font-size:14px;">{{$get_data->remark}}</td></tr>
			     
			   </table>
			
			</td>
		  </tr>
		</table>	
			
		<table style="border-collapse: collapse; width:100%;" border="1px solid">
		  <thead>
			<tr>
				<th style="width:3%; text-align: center;">Sr.No </th>
				<th style="width:15%; text-align: center;">Material Code </th>
				<th style="width:15%; text-align: center;">Material Name </th>
				<th style="width:7%; text-align: center;">UOM</th>
				<th style="width:5%; text-align: center;">Qty</th>
				<th style="width:10%; text-align: center;">Unit Price</th>
				<th style="width:8%; text-align: center;">Discount</th>
				<th style="width:8%; text-align: center;">Vat</th>
				<th style="width:10%; text-align: center;">Net Amount</th>
				<th style="width:12%; text-align: center;">Total</th>     
			</tr>
		
		 <tbody id="dynmic_row">
		  
		  @foreach($get_data_details as $key=> $details)
		   
		    <tr id="row_0">
			<td style="font-size:14px;">{{$key+1}}</td>
			
			<td style="width: 15%; font-size:14px;" id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->mat_code}} 
			 </label>
			</td>

			<td style="width: 15%; font-size:14px;" id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly> {{$details->material_name}} 
			 </label>
			</td>
			
			
			<td id="uitem_0"   style="width: 7%; font-size:14px;">
			 <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$details->unit_notation}}</label>
			</td>
									
		    <td id="qitem_0" style="width: 5%; font-size:14px;">
		    <center> <label readonly value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2" required="">{{$details->quantity}}
		     </label> </center>
		    </td>
		
		    <td id="pitem_0" style="width: 10%; font-size:14px;">
		     <label style="float:right" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2">{{number_format($details->unite_price,2)}}
		      </label> 
		    </td>
		
			<td id="ditem_0" style="width: 8%; font-size:14px;">
			<label style="float:right" value="" readonly id="discount_0" type="text" name="discount[]" class=" font-weight-bold ml-2">{{number_format($details->discount,2)}}
			 </label> 
			</td>
			
			<td id="vitem_0" style="width: 8%; font-size:14px;">
			<label style="float:right" value="" readonly id="vat_0" type="text" name="vat[]" class=" font-weight-bold ml-2" required="">{{number_format($details->vat,2)}}
			 </label> 
			</td>
			 
			<td id="naitem_0" style="width: 10%; font-size:14px;">
			<label style="float:right" value="" readonly id="net_amount_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2 net_amount">{{number_format($details->net_amount,2)}}
			 </label> 
			</td>
			
			<td id="titem_0" style="width: 12%; font-size:14px;">
			 <label  style="float:right" value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{number_format($details->total,2)}}
			 </label> 
			</td>
			
	        </tr>
			
				   
		   @endforeach
			
		  </tbody>
	     </thead>
        </table>
       <br>
	   <table style="width: 50%; float:right;" border="1">
				@php
				$space=" ";
				@endphp 
          <tr>
            <td  class="bg-faded" style="width: 50%; background-color: #dfe2e8; padding:3px; font-size:15px;"><strong>Gross Amount:</strong></td>
            <td id="gross_amount_total" style="width: 50%; padding:3px; font-size:15px;">{{$get_data->currency_notation}} {{$space}} {{number_format($get_data->total_gross,2)}}</td>
          </tr>
          <tr>
            <td class="bg-faded" style="width: 50%; background-color: #dfe2e8; padding:3px; font-size:15px;"><strong>VAT Amount:</strong></td>
            <td id="vat_amount_total"  style="width: 50%; padding:3px; font-size:15px;">{{$get_data->currency_notation}} {{$space}} {{number_format($get_data->total_vat,2)}}</td>
          </tr> 
		  
		  <tr>
            <td class="bg-faded" style="width: 50%; background-color: #dfe2e8; padding:3px;"> <strong>Net
            Discount:</strong></td>
            <td id="vat_amount_total"  style="width: 50%; padding:3px; font-size:15px;">{{$get_data->currency_notation}} {{$space}} {{number_format($get_data->total_discount,2)}}</td>
          </tr> 
		  <tr>
            <td class="bg-faded" style="width: 50%; background-color: #dfe2e8; padding:3px; font-size:15px;"><strong>Net Total:</strong></td>
            <td style="width: 50%; padding:3px; font-size:15px;">{{$get_data->currency_notation}} {{$space}} {{number_format($get_data->net_total_amount,2)}}  <span class="font-weight-bold ml-1" id="discount_amount_total"></span></td>
          </tr> 
           <tr>
            <td class="bg-faded" style="width: 50%; background-color: #dfe2e8; padding:3px; font-size:15px;"><strong>Invoice Total:</strong></td>
            <td id="invoice_amount_total"  style="width: 50%; padding:3px; font-size:15px;">{{$get_data->currency_notation}} {{$space}} {{number_format($get_data->total_invoice_value,2)}}</td>
          </tr> 
          </table> 
	    <!--container-->
	 <br>
	 <br>
	 <br>
	 <br>
	 <br>
	 <br>
	 <br>
	 <br>
	 <h3>1) WHAT EXEMPTED.</h3>
	 <h3>2) The above goods are received in good order and condition.</h3>
	 <br>
	 
	 <h4>Generated By:  &nbsp;   &nbsp;  &nbsp;   &nbsp;      &nbsp;   &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;Time:		</h4>
	 <h4>Approved By :    &nbsp;      &nbsp;    &nbsp;  &nbsp;   &nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;Time:      </h4>
	 <hr>
	  <br>
	   
	<hr>	
	 <h3> <center>"Thank For The Sales</center>
       <center> Please Keep This Document for Future Reference"	</center>				
     </h3>
     <hr>
</body>    <!--app-main__outer-->
</html>

		   