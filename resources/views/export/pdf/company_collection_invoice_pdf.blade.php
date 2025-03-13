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
        <div class="float-container">

		  <div class="float-child">
			<img src="{{asset('/public/images/logos/sec_photo.jpg')}}"   alt="Elite SoftLab"  height="120.px" width="190px">
		  </div>
		 
		  <div class="float-child">
		 
		    <table>
			<tr><td style="font-size:13px;"><b>{{$get_data->company_name}} </b></td></tr>
			  <tr>
			  <td style="font-size:13px;"><b>{{$get_data->com_address}}</b> </td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Tel: </b>{{$get_data->com_tin_no}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Email: </b>{{$get_data->com_email}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> TIN No: </b>{{$get_data->com_contact}}</td></tr>     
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
		 <br>
		 <br>
		 
		 
		 <table style="border-collapse: collapse; width:105%; margin: 0px 5px 2px -29px;" border="1px solid">  
			 <tr>    
			 <td style="padding:22px; font-size:15px;">
			 <div class="col-12">
				<div class="col-md-6 row">
				<center> <h2 style="margin-top: -15px;"> Invoice Collection </h2> 
				</div>
				      
	        </div>
			  </td> 
         </tr>        
			                 
		 </table>    
	        
      <table style="border-collapse: collapse; width:105%; margin: -5px 5px 2px -29px" border="1px solid"> 
    	<tr>
			<td style="width: 52.2%;"> 
				<table style="border-collapse: collapse; width:100%;"> 
				<tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 17px;">Customer Name </strong> <b>: </b><span style="font-size: 12px; ">{{$get_data->customer_name}} </span> </td> </tr>
				<tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 45px;">Warehouse </strong> <b>: </b><span style="font-size: 12px; "> {{$get_data->warehouse_name}} </span> </td> </tr>
				<tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 67px;">Address</strong> <b>: </b><span style="font-size: 12px;  ">{{$get_data->address}}, {{$get_data->city_name}}, {{$get_data->country_name}}</span></td></tr>
				<tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 74px;">Tin No</strong> <b>: </b>  <span style="font-size: 12px; ">{{$get_data->tin_no}}</span></td></tr>    
				<tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 60px;">Telphone</strong> <b>: </b><span style="font-size: 12px;  ">{{$get_data->contact_no}}</span></td></tr>
				<tr><td style="font-size:13px; width:60%;"><strong style="margin-right: 77px;">Email</strong> <b>: </b><span style="font-size: 12px;  ">{{$get_data->email}}</span></td></tr>
				</table>                
			</td>                 
			<td>
			   <table style="border-collapse: collapse; width:100%;"> 
				<tr><td style="font-size:13px;"><strong style="margin-right: 40px;">Collection Number</strong> <b>:</b> <span style="font-size: 12px;">{{$get_data->collection_number}}</span></td></tr>
				<tr><td style="font-size:13px; width:100%;" ><strong style="margin-right: 49px;">Collection Date</strong> <b>:</b> <span style="font-size: 12px;">{{date("d M Y", strtotime($get_data->created_at))}}</span></td></tr>
				<tr><td style="font-size:13px; width:100%;" ><strong style="margin-right: 29px;">Collection Type</strong> <b>:</b> <span style="font-size: 12px;">{{$get_data->collection_type == 1 ? "Cash" :($get_data->collection_type == 2 ? "Cheque" :($get_data->collection_type == 3 ? "Transfer" :($get_data->collection_type == 4 ? "Credit Note" : "Advance Payment")))}}</span></td></tr>
				@if($get_data->collection_type=='3')
				<tr><td style="font-size:13px;"><strong style="margin-right: 40px;">Bank Name</strong> <b>:</b> <span style="font-size: 12px;">{{$get_data->bank_name}}</span></td></tr>
				<tr><td style="font-size:13px;"><strong style="margin-right: 40px;">Branch Name</strong> <b>:</b> <span style="font-size: 12px;">{{$get_data->branch_no}}</span></td></tr>
				<tr><td style="font-size:13px;"><strong style="margin-right: 40px;">Account Number</strong> <b>:</b> <span style="font-size: 12px;">{{$get_data->account_no}}</span></td></tr>
				@elseif($get_data->collection_type=='2')
				<tr><td style="font-size:13px;"><strong style="margin-right: 40px;">Cheque Date</strong> <b>:</b> <span style="font-size: 12px;">{{$get_data->cheque_date}}</span></td></tr>
				<tr><td style="font-size:13px;"><strong style="margin-right: 40px;">Cheque Number</strong> <b>:</b> <span style="font-size: 12px;">{{$get_data->cheque_no}}</span></td></tr>
				@endif		
				<tr><td style="font-size:13px;"><strong style="margin-right: 40px;">Customer Type</strong> <b>:</b> <span style="font-size: 12px;">{{$get_data->customer_type_id==1? 'Manufacturer':'Distributor'}}</span></td></tr>
				@if($get_data->customer_type_id==2)
				<tr><td style="font-size:13px;"><strong style="margin-right: 40px;">Distributor</strong> <b>:</b> <span style="font-size: 12px;">{{$get_data->dist_code}} - {{$get_data->dist_name}}</span></td></tr>
				@endif
			</table>   
			</td>
		  </tr>
		</table>	
		 
		 	@php $space= '' ; @endphp
		<table class="table table-bordered " style="width:105%; margin: -5px 5px 2px -29px;" border="1px solid" >
		<thead>
			<tr>
				<th style="width:6%; text-align: center; font-size: 13px;">Sr.No </th>
				<th style="width:25%; text-align: center; font-size: 13px;">Invoice Number</th>
				<th style="width:9%; text-align: center; font-size: 13px;">  Outstanding Debit </th>
				<th style="width:10%; text-align: center; font-size: 13px;">Outstanding Credit</th> 
				<th style="width:12%; text-align: center; font-size: 13px;">Paid Amount</th>
				<th style="width:15%; text-align: center; font-size: 13px;">Credit Amount</th>   
			</tr>    
		</thead>  
		<tbody id="dynmic_row"  > 
		@foreach($get_data_details as $key=> $details)
		    <tr id="row_0">
				<td style="font-size:12px; text-align: center; border-right: 2px solid #ffffff00;" >{{$key+1}}</td>
				<td class="col" style=" font-size:12px; text-align: center; border-right: 2px solid #ffffff00;" id="mitem_0">
				<label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->invoice_no}} </label>
				</td>	
				<td id="uitem_0"   style=" font-size:12px; text-align: center; border-right: 2px solid #ffffff00;">
				<label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{number_format($details->outstanding_dr,2)}}</label>
				</td>				
				<td id="pitem_0" style=" font-size:12px; text-align: center; border-right: 2px solid #ffffff00;">
				<label value="" readonly id="price_0" type="text" name="quantity[]" class=" font-weight-bold ml-2">{{number_format($details->outstanding_cr,2)}}</label> 
				</td>		
				<td id="ditem_0" style=" font-size:12px; text-align: center; border-right: 2px solid #ffffff00;">
				<label value="" readonly id="discount_0" type="text" name="price[]" class=" font-weight-bold ml-2">{{number_format($details->paid_amt,2)}}</label> 
				</td>			
				<td id="vitem_0" style=" font-size:12px; text-align: center; border-left:2px solid #ffffff00">
				<label value="" readonly id="vat_0" type="text" name="discount[]" class=" font-weight-bold ml-2" required="">{{number_format($details->credit_amt,2)}}</label> 
				</td> 
			
	        </tr> 
		   @endforeach
		   <tr> 
			<td style="padding: 11px; border-right: 2px solid #ffffff00;"></td> 
			<td style="border-right: 2px solid #ffffff00;" ></td>
			<td style="border-right: 2px solid #ffffff00;" ></td>
			<td style="border-right: 2px solid #ffffff00;" > </td> 
			<td style="border-right: 2px solid #ffffff00;"></td>
			<td style="border-left: 2px solid #ffffff00;"></td>
		
          	</tr>
		  </tbody>
        </table>
		
		   <table style="border-collapse: collapse; width:105%;    margin: -3px 5px 2px -29px; float:left;" border="1px solid" >  
		   @php
		$space=" ";
		@endphp 
		   <tr>
			<td style="">
			<table style="border-collapse: collapse; width:100%;" >  
			 <tr>
			 <td class="bg-faded" style=" width:70%; padding: 3px; font-size: 13px;"> <strong> Terms & Condition:  </strong><br> <b> 1) </b>WHT Tax Exempted<br> <b> 2) </b> The above goods are received in good order and condition.<br><b> </b><br><br><br>  
			  </td>   
			  </tr>      
			         
		 </table>
	  </td>
	 
	   </tr>
     </table>     

		  <br><br><br><br><br><br>  
	      
		<table style="border-collapse: collapse; width:105%; margin: -11px 5px 2px -29px; " border="1px solid">  
			 <tr>    
			 <td style="padding:58px; font-size:15px;">
			   <div class="col-12"> 
				<div class="col-md-6 row">
				 <p style="margin: -48px 0px 0px 50px; font-size: 13px;"> <b> Created By : </b> </p> 
				 <p style="margin: -16px 0px 0px 420px; font-size: 13px;"> <b>   </b></p> 
				</div>
				</div>

				<div class="col-md-6 row">
				 <p style="margin: -25px 0px 0px 50px; font-size: 13px;"> <b> Created Date : </b>    </p> 
				  <p style="margin: -16px 0px 0px 420px; font-size: 13px;"> <b> Signature By : </b> 
				  </p> 
				</div>    
               </div> 
               </td>       
           </tr>  
        </table>            
		<table style="width:100%; text-align:center">
		<tr><td><b style="">"Thank You For The Collection"</b> </td> </tr>
			<br>	
     
		</table> 
</body>    <!--app-main__outer-->
</html>   
                    