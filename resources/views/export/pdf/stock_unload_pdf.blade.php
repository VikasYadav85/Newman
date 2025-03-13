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
			 <!-- <tr><td style="font-size:14px;"><strong>Address: </strong></td><td style="font-size:14px;"> </td></tr>-->
			  <tr><td style="font-size:14px;"><strong>Tel    : </strong></td><td style="font-size:14px;">{{$get_data[0]->contact_number}} </td></tr>
			 <!-- <tr><td style="font-size:14px;"><strong>Email  : </strong></td><td style="font-size:14px;"> </td></tr>
			  <tr><td style="font-size:14px;"><strong>TIN No : </strong></td><td style="font-size:14px;">  </td></tr>-->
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
		 
		 
		 
		<center> <div><h1>Stock Unload</h1></div></center>
		
      <table style="border-collapse: collapse; width:100%;" border="1px solid">
		  <tr>
		    <td> 
			   <table style="border-collapse: collapse; width:50%;"> 
			     <tr><td style="font-size:14px;"><strong>Salesman: </strong></td><td style="font-size:14px;">{{$get_data[0]->salesman_code}}-{{ucfirst($get_data[0]->salesman_name)}}</td></tr>
			     <tr><td style="font-size:14px;"><strong>Route : </strong></td><td style="font-size:14px;">{{$get_data[0]->route_code}}-{{ucfirst($get_data[0]->route_name)}}</td></tr>
			     <tr><td style="font-size:14px;"><strong>Warehouse : </strong></td><td style="font-size:14px;">{{$get_data[0]->warehouse_code}}-{{ucfirst($get_data[0]->warehouse_name)}}</td></tr>
			      
			   </table>
			</td> 
			
		
			<td>
			   <table style="border-collapse: collapse; width:100%;"> 
			    <tr>
			     <td style="font-size:14px;"><strong>Unload Number:</strong></td>
					<td style="font-size:14px;">{{$get_data[0]->unload_code}}</td>
				  </tr>
			     <tr>
				   <td style="font-size:14px;"><strong>Unload Date:</strong></td>
					<td style="font-size:14px;">{{date("d M Y ",strtotime($get_data[0]->created_at))}}</td>
				  </tr> 
				  <tr>
				   <td style="font-size:14px;"><strong>Unload Time:</strong></td>
					<td style="font-size:14px;">{{$get_data[0]->unload_time}}</td>
				  </tr> 
				 
				  
				  
			   </table>
			
			</td>
		  </tr>
		</table>
			 <!-- 	<br>	    
     <div style="float:right; color: red;"> 
		<strong> Unload No:  #{{$get_data[0]->unload_code}}</strong>
	   </div> 
			<br>-->
			 
		<table style="border-collapse: collapse; width:100%;" border="1px solid">
		  <thead>
			<tr>
				<th style="width:3%; text-align: center;">Sr.No </th>
				<th style="width:30%; text-align: center;">Material Code</th>
				<th style="width:30%; text-align: center;">Material Name</th>
				<th style="width:7%; text-align: center;">UOM</th>
				<th style="width:5%; text-align: center;">Qty</th>  
				<th style="width:5%; text-align: center;">Unit Price</th>  
				<th style="width:5%; text-align: center;">Total</th>  
			</tr>
		
		 <tbody id="dynmic_row">
		 
		  @foreach($get_data_details as $key=> $details)
		   
		    <tr id="row_0">
			<td style="font-size:14px;">{{$key+1}}</td>
			
			<td style="width: 40%; font-size:14px;" id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_code}} 
			 </label>  
			</td>

			<td style="width: 40%; font-size:14px;" id="mitem_0">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_name}} 
			 </label>  
			</td>
			
			
			<td id="uitem_0"   style="width: 30%; font-size:14px;">
			 <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$details->unit_notation}}</label>
			</td>
									
		    <td id="qitem_0" style="width: 30%; font-size:14px; ">
		     <label style="float:right; "readonly value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2" required="">{{$details->quantity}}
		     </label> 
		    </td> 
			 <td id="qitem_0" style="width: 30%; font-size:14px; ">
		     <label style="float:right; "readonly value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2" required="">{{number_format($details->unite_price,2)}}
		     </label> 
		    </td> 
			 <td id="qitem_0" style="width: 30%; font-size:14px; ">
		     <label style="float:right; "readonly value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2" required="">{{number_format($details->total,2)}}
		     </label> 
		    </td> 
			
			
			
	        </tr>
			
				   
		   @endforeach
			
		  </tbody>
	     </thead>
        </table>
       <br>
	 
	    <!--container-->
	 <br>
	 <br>
	 <br>
	 <br>
	 <br>
	 <br>
	 <br>
	 <br>
	 <h3>1) WHT EXEMPTED.</h3>
	 <h3>2) The above goods are received in good order and condition.</h3>
	 <br>
	 
	 <h4>Generated By:  &nbsp;   &nbsp;  &nbsp;   &nbsp;      &nbsp;   &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;Time:		</h4>
	 <h4>Approved By :    &nbsp;      &nbsp;    &nbsp;  &nbsp;   &nbsp; &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;Time:      </h4>
	 <hr>
	  <br>
	   
	<hr>	
	 <h3> <center>"Thank For The Order</center>
       <center> Please Keep This Document for Future Reference"	</center>				
     </h3>
     <hr>
</body>    <!--app-main__outer-->
</html>

		   