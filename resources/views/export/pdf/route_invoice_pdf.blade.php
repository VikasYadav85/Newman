<!doctype html>
<html lang="en">

<head>
   <link src="http://maxcdn.bootstrapcdn.com/font-awesome/4.1.0/css/font-awesome.min.css" rel="stylesheet">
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
     float: right;
     
   }
   .float-child3 {
      float: right;
	  padding: 20px;

    }
   .order{
	margin:51px -51px 51px -51px;
   }
   .table-bordered {
	
    table-layout: fixed;
	width:130%;
	  border-collapse: collapse;  
    word-wrap:break-word;   
	 
	   }
 
  </style>  
   
</head>
<body>
        <div class="float-container">
          <div class="float-child">
			 <table>
				<tr><td style="font-size:17px;"><b>{{$get_data->company_name}}.</b></td></tr>
				<tr><td style="font-size:14px;">{{ucfirst($get_data->com_address)}}</td></tr>
				<tr><td style="font-size:14px;"><img src="{{asset('/public/smartphone.png')}}" height="13px" width="13px">{{$get_data->com_contact}}</td></tr>
				<tr><td style="font-size:14px;"><img src="{{asset('/public/email.png')}}" height="13px" width="13px">
{{$get_data->com_email}}</td></tr>
			 </table>
	      </div>
        </div>
		 
		 <div class="float-child3">
		   <table>
			    <tr>
					<td style="font-size:17px;">
					@if($get_data->tin_no)
					<center> <h2 > Tax Invoice </h2> 
					@else
					<center> <h2 > Sale Invoice </h2> 
					@endif
					</td>
				</tr>
		   </table>
         </div>
		 <br>
		 <br>
		 <br>
		 <br>
		 <br>
		 <br>
		  
		 <hr></hr>
		  
		 <div class="float-container">
 
			<div class="float-child">
			
				<table>
				<tr><td style="font-size:17px;"><b>BILL TO :</b></td></tr>
				<tr><td style="font-size:14px;">{{ucfirst($get_data->customer_name)}}</td></tr>
				<tr><td style="font-size:14px;">{{ucfirst($get_data->address)}}  {{ucfirst($get_data->city_name)}}  {{ucfirst($get_data->country_name)}}</td></tr>
				<tr><td style="font-size:14px;"><img src="{{asset('/public/smartphone.png')}}" height="13px" width="13spx">{{$get_data->contact_no}}</td></tr>
				</table>

			</div>  

			<div class="float-child3">
			
			<table>
				<tr>
					<th >Invoice # : </th>
					<td style="font-size:14px;">{{($get_data->invoice_number)}}</td>
				</tr>
				<tr>
					<th >Invoice Date : </th>
					<td style="font-size:14px;">{{date("d-m-Y", strtotime($get_data->invoice_date))}}</td>
				</tr>
				 
				</table>

			</div>

			</div>
			 
             <br><br><br><br><br><br>
			 
		 	@php $space= '' ; @endphp
		<table class="table table-bordered " style="width:108%; margin: -5px 5px 2px -29px;" border="1px solid" >
		<thead>
			<tr style="background-color: #d9d9d9;">
				<th style="width:43%; text-align: center; font-size: 13px;">ITEM</th>
				<th style="width:15%; text-align: center; font-size: 13px;">QTY</th> 
				<th style="width:25%; text-align: center; font-size: 13px;">PRICE</th> 
				<th style="width:25%; text-align: center; font-size: 13px;">TOTAL</th>     
			</tr>    
		</thead>  
		<tbody id="dynmic_row"  > 
		@foreach($get_data_details as $key=> $details)
		      <tr id="row_0">
				<td class="col" style=" font-size:12px; text-align: left; border-right: 2px solid #ffffff00;" id="mitem_0">
				<label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->mat_code}} - {{$details->material_name}} </label>
				</td>
				 	 	
				<td id="pitem_0" style=" font-size:12px; text-align: right; border-right: 2px solid #ffffff00;">
				<label value="" readonly id="price_0" type="text" name="quantity[]" class=" font-weight-bold ml-2">{{$details->quantity}} {{$details->unit_notation}}</label> 
				</td>		
				<td id="ditem_0" style=" font-size:12px; text-align: right; border-right: 2px solid #ffffff00;">
				<label value="" readonly id="discount_0" type="text" name="price[]" class=" font-weight-bold ml-2">{{$details->currency_notation}}  {{number_format($details->unite_price,2)}}</label> 
				</td>			  
				  
				<td id="vitem_0" style="font-size:12px; text-align: right; border-left:2px solid #ffffff00">
				<label value="" readonly id="vat_0" type="text" name="total[]" class=" font-weight-bold ml-2" required="">{{$details->currency_notation}}  {{number_format($details->total,2)}}</label> 
				</td> 
	          </tr> 
		   @endforeach
		     <tr> 
				<td style="padding: 11px; border-right: 2px solid #ffffff00;"></td> 
				<td style="border-right: 2px solid #ffffff00;"></td>
				<td style="border-right: 2px solid #ffffff00;"></td>
				<td style="border-left: 2px solid #ffffff00;"></td> 
			 </tr>
		  </tbody>
        </table>
 
		<div class="float-container">
          <div class="float-child2">
			<table>
				<tr>
					<td style="font-size:15px;">Total Amount</td>
					<td style="font-size:15px;">{{$get_data->currency_notation}} {{$space}} {{number_format($get_data->footer_total,2)}}</td>
			    </tr>
				<tr>
					<td style="font-size:15px;">Basic Amount</td>
					<td style="font-size:15px;">{{$get_data->currency_notation}} {{$space}} {{number_format($get_data->total_gross,2)}}</td>
				</tr>
				<tr>
					<td style="font-size:15px;">Discount</td>
					<td style="font-size:15px;">{{$get_data->currency_notation}} {{$space}} {{number_format($get_data->total_discount,2)}}</td>
				</tr>
				<tr>
					<td style="font-size:15px;">Net Amount</td>
					<td style="font-size:15px;">{{$get_data->currency_notation}} {{$space}} {{number_format($get_data->net_total_amount,2)}}</td>
				</tr>
				<tr>
					<td style="font-size:15px;">VAT Amount</td>
					<td style="font-size:15px;">{{$get_data->currency_notation}} {{$space}} {{number_format($get_data->total_vat,2)}}</td>
				</tr>
			</table>
           </div>
        </div>
			<br><br><br><br><br><br>
		 
			<table class="table table-bordered " style="width:108%; margin: -5px 5px 2px -29px;">
			 
			   <tr style="background-color: #d9d9d9; ">
			     <th style="font-size:15px;">Gross Amount</th>
			     <th style="font-size:15px;">{{$get_data->currency_notation}} {{$space}} {{number_format($get_data->total_invoice_value,2)}} </th>
			   </tr>
			 
			 </table>
	        
		<table style="width:100%; text-align:center">
			<tr><td><b style="">Thank You For Your Business</b> </td> </tr>
		</table> 
</body>    
</html>   
                   