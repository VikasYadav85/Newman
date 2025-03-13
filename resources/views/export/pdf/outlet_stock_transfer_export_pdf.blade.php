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
		 
		   
		 
		<center> <div><h1>Stock Transfer</h1></div></center>
		
      <table style="border-collapse: collapse; width:100%;" border="1px solid">
		  <tr>
		    <td> 
			   <table style="border-collapse: collapse; width:100%;"> 
			     <tr><td style="font-size:14px;"><strong>Distributor: </strong></td><td style="font-size:14px;">{{$get_data->customer_name}}</td></tr>
				  <tr>
				   <td style="font-size:14px;"><strong>Warehouse: </strong></td>
					<td style="font-size:14px;">{{$get_data->warehouse_code}}-{{$get_data->warehouse_name}}</td>
				  </tr>
				    <tr>
				   <td style="font-size:14px;"><strong>Outlet Warehouse: </strong></td>
					<td style="font-size:14px;">{{$get_data->outlet_code}}-{{$get_data->outlet_name}}</td>
				  </tr>
			     <tr><td style="font-size:14px;"><strong>Address: </strong></td><td style="font-size:14px;">{{$get_data->address}}</td></tr>
			     <tr><td style="font-size:14px;"><strong>TIN No: </strong></td><td style="font-size:14px;">{{$get_data->tin_no}}</td></tr>
			     <tr><td style="font-size:14px;"><strong>Telphone: </strong> </td><td style="font-size:14px;">{{$get_data->contact_no}}</td></tr>
			     <tr><td style="font-size:14px;"><strong>Email: </strong></td><td style="font-size:14px;">{{$get_data->email}}</td></tr>
			   </table>
			</td> 
		 
			<td>
			   <table style="border-collapse: collapse; width:100%;"> 
			   
				  <tr>
				   <td style="font-size:14px;"><strong>Reason: </strong></td>
					<td style="font-size:14px;">{{$get_data->reason_type == '1' ? 'Good Reason'  : 'Bad Reason'}}</td>
				  </tr>
				   <tr>
				   <td style="font-size:14px;"><strong>Transfer Reason: </strong></td>
					<td style="font-size:14px;">{{$get_data->reason_code}}-{{$get_data->r_name}}</td>
				  </tr>
				   <tr>
				   <td style="font-size:14px;"><strong>Transfer Number: </strong></td>
					<td style="font-size:14px;">{{$get_data->outlet_stock_transfer_code}}</td>
				  </tr>
                  <tr>				  
					<td style="font-size:14px;" ><strong>Transfer Date: </strong></td>
					<td style="font-size:14px;">{{date("d M Y ", strtotime($get_data->date))}}</td> 
				 </tr>				  
			     <tr><td style="font-size:14px;"><strong>Remark: </strong></td><td style="font-size:14px;">{{$get_data->remark}}</td></tr>
			     
			   </table>
			
			</td>
		  </tr>
		</table>	
			
		<table style="border-collapse: collapse; width:100%;" border="1px solid">
		  <thead>
			<tr>
				<th style="width:3%; text-align: center;">Sr.No </th>
				<th style="width:22%; text-align: center;">Material Code</th>
				<th style="width:22%; text-align: center;">Material Name</th>

				<th style="width:7%; text-align: center;">UOM</th>
				<th style="width:5%; text-align: center;">Available Qty</th>
				<th style="width:10%; text-align: center;">Transfer Qty</th>
				<th style="width:8%; text-align: center;">Balance Qty</th>
			</tr>
		
		 <tbody id="dynmic_row">
		  
		  @foreach($get_data_details as $key=> $details)
		   
		    <tr id="row_0">
			<td style="font-size:14px;">{{$key+1}}</td>
			
			<td style="width: 22%; font-size:14px;" id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_code}}  
			 </label>
			</td>

			<td style="width: 22%; font-size:14px;" id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_name}} 
			 </label>
			</td>
			
			
			<td id="uitem_0"   style="width: 10%; font-size:14px;">
			 <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$details->unit_notation}}</label>
			</td>
									
		    <td id="qitem_0" style="width: 18%; font-size:14px;">
		     <label readonly value=""  style="float:right" id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2" required="">{{$details->available_stock}}
		     </label> 
		    </td>
		 
			<td id="vitem_0" style="width: 18%; font-size:14px;">
			<label style="float:right" value="" readonly id="vat_0" type="text" name="vat[]" class=" font-weight-bold ml-2" required="">{{$details->stock_qty}}
			 </label> 
			</td> 
			 <td id="pitem_0" style="width: 18%; font-size:14px;">
		     <label style="float:right" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2">{{ $details->balance_qty }}
		      </label> 
		    </td>
	        </tr> 
		   @endforeach 
		  </tbody>
	     </thead>
        </table>
       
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
	 <h3> <center>"Please Keep This Document for Future Reference"	</center>				
     </h3>
     <hr>
</body>    <!--app-main__outer-->
</html>

		   