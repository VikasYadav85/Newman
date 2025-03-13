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
   .order{
	margin:50px -50px 50px -50px;
   }
   .table-bordered {
	
    table-layout: fixed;
	width:100%;
	  border-collapse: collapse;  
    word-wrap:break-word;   
	 
	   }
 
  </style>   
</head>
<body>
        
		 
		 <table style="border-collapse: collapse; width:105%; margin: -3px 5px -3px -29px;" border="1px solid">  
			 <tr>    
			 <td style="padding:15px; font-size:23px;">
			 <div class="col-12">
				<div class="col-md-6 row">
				<center> <h2 style="margin-top: -15px;"> Work Order </h2> 
				</div>
				      
	        </div>
			  </td> 
         </tr>        
			                 
		 </table>     
	 	
		 
         <table style="border-collapse: collapse; width:105%; margin: -2px 29px -2px -29px;" border="1px solid">
		  <tr>
		 
		    <td style="width: 52.2%;"> 
			   <table style="border-collapse: collapse; width:100%;"> 
			   <tr><td style="font-size:14px; width:60%;"><strong style="margin-right:35px;">Work Order No</strong> <b>:</b> <span style="font-size: 15px; ">{{$get_data->work_order_no}}</span></td></tr> 

                <tr><td style="font-size:14px; width:60%;"><strong style="margin-right: 23px;">Work Order Date</strong> <b>:</b> <span style="font-size: 15px; ">{{date("d M Y",strtotime($get_data->work_order_date))}}</span></td></tr>  

				<tr><td style="font-size:14px; width:60%;"><strong style="margin-right: 54px;">Work Status</strong> <b>:</b> <span style="font-size: 15px; ">{{$get_data->status}}</span></td>
				</tr>

			     <tr><td style="font-size:14px; width:60%;"><strong style="margin-right: 8px;">Expected Start Date</strong> <b>:</b> <span style="font-size: 15px; ">{{date("d M Y",strtotime($get_data->expected_start_date))}}  </span></td></tr>

			     <tr><td style="font-size:14px; width:60%;"><strong style="margin-right:16px;">Expected End Date</strong> <b>:</b> <span style="font-size: 15px;">{{date("d M Y",strtotime($get_data->expected_end_date))}}  </span></td></tr>

				 <tr><td style="font-size:14px; width:60%;"><strong style="margin-right: 63px;">Technician</strong> <b>:</b> <span style="font-size: 15px;"> {{$get_data->emp_code}} - {{$get_data->emp_name}}</span></td></tr>

				 <tr><td style="font-size:14px; width:60%;"><strong style="margin-right: 43px;">Work Manual</strong> <b>:</b> <span style="font-size: 15px;"> {{$get_data->work_manual}}</span></td></tr>

				 <tr><td style="font-size:14px; width:60%;"><strong style="margin-right: 22px;">Work Description</strong> <b>:</b> <span style="font-size: 15px;">{{$get_data->work_description}} </span></td>
				</tr>
				 
			   </table>    
			</td> 
			    
		
			<td>
			<table style="border-collapse: collapse; width:100%;"> 
			     <tr><td style="font-size:14px;"><strong style="margin-right: 9px;">Maintenance Request No. </strong> <b>:</b> <span style="font-size: 15px;">{{$get_data->maintance_code}}</span></td></tr>

				<tr><td style="font-size:14px; width:100%;" ><strong style="margin-right: 3px;">Maintenance Request Date</strong> <b>:</b> <span style="font-size: 15px;">{{date("d M Y",strtotime($get_data->maintenance_request_date))}} </span></td></tr>

				 <tr><td style="font-size:14px; width:100%;" ><strong style="margin-right: 114px;">Priority</strong> <b>:</b> <span style="font-size: 15px;">{{$get_data->priority}}</span></td></tr>

				 <tr><td style="font: size 14px; width: 85%;"><strong style="margin-right: 23px;">Asset Description</strong> <b>:</b> <span style="font-size: 15px;">{{$get_data->asset_code}} - {{$get_data->asset_description}}</span></td>
				</tr>

				<tr><td style="font-size:14px; width:100%;" ><strong style="margin-right: 107px;">Location</strong> <b>:</b> <span style="font-size: 15px;">{{$get_data->asset_location_code}} - {{$get_data->location_name}}</span></td></tr>

				<tr><td style="font-size:14px; width:100%;"><strong style="margin-right: 102px;"> Customer</strong> <b>:</b> <span style="font-size: 15px;">{{$get_data->customer_code}} - {{$get_data->c_name}} </span></td></tr>

				<tr><td style="font-size:13px; width:100%;">.<strong style="margin-right: 37px;"> </strong> <b></b> <span style="font-size: 15px;"> </span></td></tr>
				<tr><td style="font-size:13px; width:100%;">.<strong style="margin-right: 37px;"> </strong> <b></b> <span style="font-size: 15px;"> </span></td></tr>
			   </table>  
			</td>
		  </tr>
		</table>
             
		<br>	
		<table class="table table-bordered " style="width:105%;    margin: 1px 5px 2px -29px;" border="1px solid" >
		  <thead>
			<tr>
				<th id="mt" style="width:54%;  text-align: center; font-size: 14px;">Service and Labour Description</th>
				<th id="um" style="width:21%; text-align: center; font-size: 14px;">Hours</th>
				<th id="qt" style="width:23%; text-align: center; font-size: 14px;"> Rate</th> 
				<th style="width:14%;  text-align: center; font-size: 14px;">Amount</th>
			</tr>
		 </thead>
		    
	            
		<tbody id="dynmic_row"> 
		@foreach($get_data_labour_and_service as $key=> $labour_details)
		
		  <tr id="row_0">

			<td id="servicelabour_0" style="text-align: left;" >
			<label type="text" id="service_labour_0" name="service_labour[]" class="form-control service_labour" value ="" required="" readonly>{{ucfirst($labour_details->service_labour)}}</label> 
			</td> 

			<td id="hourse_0"  style="text-align: right;">
			<label type="text" id="hours_0" name="hours[]" class="form-control hours" value ="" required="" readonly>{{number_format($labour_details->hours)}}</label> 
			</td>

			<td id="rates_0"  style="text-align: right;">
			<label type="text" id="rate_0" name="rate[]" class="form-control rate" value ="" required="" readonly>{{number_format($labour_details->rate,2)}}</label> 
			</td>

			<td id="serviceamount_0" style="text-align: right;">
			<label type="text" id="service_amount_text_0" name="service_amount[]" class="form-control service_amount" value ="" required="" readonly>{{number_format($labour_details->service_amount,2)}}</label> 
			</td>
		</tr>
	   	@endforeach
		 <tr id="row_0">
             <td style="width:40%; border-right: 2px solid #ffffff00;"> </td>
             <td style="width:40%; border-right: 2px solid #ffffff00;"> </td>
             <td style="width:30%; border-right: 2px solid #ffffff00;"> </td>
	        <td style="width:70%;">

	          <table class="table table-bordered" border="1px solid" style="width:100%; margin:-2px 0 -2px 2px">
			    <thead>
				<tr>

				<td class="bg-faded" style="width:70%; background-color: #dfe2e8; padding:8px;  font-size: 14px; text-align:left;">
				<strong class="float-left">Labour Total</strong>
			    </td>
				<td id="service_labour_total" style="width:40%; padding:4px; font-size: 12px; text-align: right;"><b>{{number_format($get_data->service_labour_total,2)}}</b></td>

				</tr>
				<tr>

	            </tr> 

				</thead>

			  </table>
	</td>

		  </tr>	
		 </tbody>
		  
		</table>  

      <br>
		<table class="table table-bordered " style="width:105%;    margin: 1px 5px 2px -29px;" border="1px solid" >
		  <thead>
			<tr>
			   <th id="mt" style="width:54%;  text-align: center; font-size: 14px;">Spare Part
			    </th>
				<th id="um" style="width:21%; text-align: center; font-size: 14px;">Quantity</th>
				<th id="qt" style="width:23%; text-align: center; font-size: 14px;">Price Per Unit</th> 
				<th style="width:14%;  text-align: center; font-size: 14px;">Amount</th>
			</tr>
		 </thead>
		    
	            
		<tbody id="dynmic_row"> 
		@foreach($get_data_spare_part_details as $key=> $spare_details)

		  <tr id="row_0">
			<td id="servicelabour_0" style="text-align: left;">
			<label type="text" id="service_labour_0" name="service_labour[]" class="form-control service_labour" value ="" required="" readonly>{{$spare_details->spare_code}} - {{ucfirst($spare_details->spare_name)}}</label> 
			</td> 

			<td id="hourse_0" style="text-align: right;">
			<label type="text" id="hours_0" name="hours[]" class="form-control hours" value ="" required="" readonly>{{number_format($spare_details->quantity)}}</label> 
			</td>

			<td id="rates_0" style="text-align: right;">
			<label type="text" id="rate_0" name="rate[]" class="form-control rate" value ="" required="" readonly>{{number_format($spare_details->price_per_unite,2)}}</label> 
			</td>

			<td id="serviceamount_0" style="text-align: right;">
			<label type="text" id="service_amount_text_0" name="service_amount[]" class="form-control service_amount" value ="" required="" readonly>{{number_format($spare_details->spare_amunt,2)}}</label> 
			</td>
		</tr>
	   @endforeach
		 <tr id="row_0">
             <td style="width:40%; border-right: 2px solid #ffffff00;"> </td>
             <td style="width:40%; border-right: 2px solid #ffffff00;"> </td>
             <td style="width:30%; border-right: 2px solid #ffffff00;"> </td>
	        <td style="width:70%;">

	          <table class="table table-bordered" border="1px solid" style="width:100%; margin:-2px 0 -2px 2px">
			    <thead>
				<tr>

				<td class="bg-faded" style="width:70%; background-color: #dfe2e8; padding:8px;  font-size: 14px; text-align:left;">
				<strong class="float-left">Material Total</strong>
			    </td>
				<td id="service_labour_total" style="width:40%; padding:4px; font-size: 12px; text-align: right;"><b>{{number_format($get_data->spare_material_total,2)}}</b></td>

				</tr>
				<tr>

			    <td class="bg-faded" style="width:70%; background-color: #dfe2e8; padding:8px;  font-size: 14px; text-align:left;">
				<strong class="float-left">Total Maintenance Cost</strong>
			    </td>
				<td id="service_labour_total" style="width:40%; padding:4px; font-size: 12px; text-align: right;"><b>{{number_format($get_data->maintaence_cost_total,2)}}</b></td>

	            </tr> 

				</thead>

			  </table>
	</td>

		  </tr>	

		 </tbody>
		  
		</table> 

	  
</body>    
</html>   
         