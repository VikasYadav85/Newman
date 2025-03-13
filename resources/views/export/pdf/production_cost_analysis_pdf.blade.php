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

			@if(isset($get_data->company_logo))
		  <div class="float-child">
			<img src="{{asset('storage/app/'.$get_data->company_logo)}}"   alt="Elite SoftLab"  height="120.px" width="190px">
		  </div>	
		 @else
		  <div class="float-child">
			
			<img src="{{asset('/public/images/logos/sec_photo.jpg')}}"   alt="Elite SoftLab"  height="120.px" width="190px">
		  </div>
		 @endif
		 
			<div class="float-child">
				<table>
					<tr><td style="font-size:13px;"><b> {{$get_data->company_name}}</td></tr>
					<tr><td style="font-size:13px;"><b> {{$get_data->address}}</td></tr>
					<tr><td style="font-size:13px;"><b> Tel {{$get_data->contact_no}}</td></tr>
					<tr><td style="font-size:13px;"><b> Email {{$get_data->email_id}}</td></tr>
					<tr><td style="font-size:13px;"><b> Tin No {{$get_data->company_tin_no}}</td></tr>           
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
			  
			    <div class="col-12">
				  <div class="col-md-6 row">
				    <center> <h2>Production Cost Analysis </h2></center>  
				  </div>   
			    </div>
			    
		<table style="border-collapse: collapse; width:108%; margin: -5px 5px 25px -29px" border="1px solid"> 
    	 <tr>
		    <td style="width: 52.2%;"> 
			   <table style="border-collapse: collapse; width:100%;"> 
			     <tr>
					<td style="font-size:13px; width:60%;">
                      <strong style="margin-right: 15px;">Production No.</strong><b>:</b>
					  <span style="font-size: 12px;">{{$production_cost->production_order}}</span>
					</td>        
			     </tr> 
			     <tr>
					<td style="font-size:13px; width:60%;">
					  <strong style="margin-right:8px;">Production Date</strong><b>:</b>
					  <span style="font-size: 12px; ">{{date("d-m-Y",strtotime($production_cost->production_date))}} </span>
				    </td>
				 </tr>    
				 <tr>
					<td style="font-size:13px; width:60%;">
					   <strong style="margin-right:48px;">Material</strong> <b>:</b> 
					   <span style="font-size: 12px;">{{$production_cost->material_code}} - {{$production_cost->material_name}}</span>
				    </td>
				 </tr>
			     <tr>
					<td style="font-size:13px; width:60%;">
					  <strong style="margin-right:6px;">Production Cost</strong> <b>:</b>
					  <span style="font-size: 12px; ">{{number_format($total,2)}} </span>
				    </td>
				 </tr>
			     <tr>
					<td style="font-size:13px; width:60%;">
					  <strong style="margin-right:29px;">Cost Per Kg</strong> <b>:</b> 
					  <span style="font-size: 12px;">{{number_format($total/$production_cost->produced_qty,2)}}</span>
					</td>
				 </tr>
				 
			   </table>                   
			</td>   
			<td>
			   <table style="border-collapse: collapse; width:100%;"> 
			      <tr>
				     <td style="font-size:13px; width:100%; ">
					   <strong style="margin-right: 39px; ">Planned Quantity</strong> <b>:</b>
					    <span style="font-size: 12px; ">{{number_format($production_cost->qty_to_produced)}}</span>
					 </td>
				  </tr> 
				  <tr>	  
					 <td style="font-size:13px; width:100%;">
					   <strong style="margin-right: 40px;">Product Quantity</strong> <b>:</b>
					   <span style="font-size: 12px;">{{number_format($production_cost->produced_qty)}}</span>
					 </td>
				  </tr>
				    
				  <tr>
					 <td style="font-size:14px; width:100%;">
					   <strong style="margin-right: 2px;">Planned Damaged (%)</strong> <b>:</b>
					   <span style="font-size: 12px;">{{number_format($production_cost->damaged_percentage)}} </span>
					 </td>
				  </tr>
			      <tr>
					 <td style="font-size:13px; width:100%; ">
					   <strong style="margin-right: 21px;">Actual Damaged (%)</strong> <b>:</b>
					   <span style="font-size: 12px;">{{number_format(100 - ($production_cost->produced_qty / $production_cost->qty_to_produced * 100))}} </span>
					 </td>
				  </tr> 
				  <tr>
					 <td style="font-size:13px; width:100%; ">
					   <strong style="margin-right: 37px;">Damaged Amount</strong> <b>:</b> 
					   <span style="font-size: 12px;">{{number_format($production_cost->rejected_qty)}} </span>
					 </td>
				  </tr> 
			   </table>    
			</td>
		  </tr>
		</table>	

	 	 	<!-- <h4>Overhead Cost</h4>  -->
			  <table class="table table-bordered" style="width:108%; margin: -20px 5px 25px -29px;" border="1px solid" >
				<thead>
				  <tr>
					<th style="text-align: center; font-size: 13px; background-color: lightgrey;">Overhead Cost</th>
				  </tr>   
				</thead>  
		      </table>

		    <table class="table table-bordered " style="width:108%; margin: -20px 5px 25px -29px;" border="1px solid" >
		    <thead>
			 <tr>
				<th style="width:2%; text-align: center; font-size: 13px;">S.No</th>
				<th style="width:15%; text-align: center; font-size: 13px;">Overhead Description</th>
				<th style="width:8%; text-align: center; font-size: 13px;">Quantity</th>
				<th style="width:9%; text-align: center; font-size: 13px;">Unit Price</th>
				<th style="width:10%; text-align: center; font-size: 13px;">Amount</th> 
			 </tr>   
			</thead>     
		    <tbody id="dynmic_row"> 
			  @foreach($overhead_cost as $key=>$overhead_cost_data)
               <tr> 
				<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;">{{$key + 1}}</td> 
				<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;" >{{$overhead_cost_data->material_code}} -{{$overhead_cost_data->material_name}}</td> 
				<td style="font-size:12px; text-align: right; border-right: 2px solid #ffffff00;" >{{$overhead_cost_data->quantity}}</td>
				<td style="font-size:12px; text-align: right; border-right: 2px solid #ffffff00;">{{number_format($overhead_cost_data->price,2)}}</td> 
				<td style="font-size:12px; text-align: right; border-left: 2px solid #ffffff00;" >{{number_format($overhead_cost_data->total,2)}}</td>
			  </tr>
			   
			  @endforeach
			  <tr>
				<td style="padding: 11px; border-right: 2px solid #ffffff00;"></td>
				<td style="border-right: 2px solid #ffffff00;" ></td> 
				<td style="border-right: 2px solid #ffffff00;" ></td>
				<td style="border-right: 2px solid #ffffff00; text-align:right;" ><strong>Total</strong></td>
				<td style='font-size:12px; border-left: 2px solid #ffffff00; text-align:right;'>{{number_format($overhead_cost_data->footer_totali,2)}}</td>
			  </tr> 
		      <tr> 
				<td style="padding: 11px; border-right: 2px solid #ffffff00;"> </td> 
				<td style="border-right: 2px solid #ffffff00;" ></td> 
				<td style="border-right: 2px solid #ffffff00;" ></td>
				<td style="border-right: 2px solid #ffffff00;" ></td> 
				<td style="font-size:12px; text-align: center; border-left: 2px solid #ffffff00;" ></td>
			  </tr>
		    </tbody>
		  </table>
		  <!-- <div class="row"><h4>Raw Material Cost</h4> </div> -->
		  <!-- <div class="row" style="background-color: lightgrey; width: 108%; margin: -20px 5px -15px -29px;">
		   <div class="col-md-12 text-justify text-center">
            <h4>Raw Material Cost</h4>
           </div>
          </div> -->
		  <table class="table table-bordered" style="width:108%; margin: -20px 5px 25px -29px;" border="1px solid" >
		    <thead>
			 <tr>
				<th style="text-align: center; font-size: 13px; background-color: lightgrey;">Raw Material Cost</th>
			  </tr>   
			</thead>  
		 </table>
		     

		    
		  <table class="table table-bordered " style="width:108%; margin: -20px 5px 25px -29px;" border="1px solid" >
		    <thead>
			 <tr>
				<th style="width:2%; text-align: center; font-size: 13px;">S.No</th>
				<th style="width:15%; text-align: center; font-size: 13px;">Material Name</th>
				<th style="width:8%; text-align: center; font-size: 13px;">Quantity</th>
				<th style="width:9%; text-align: center; font-size: 13px;">Unit Price</th>
				<th style="width:10%; text-align: center; font-size: 13px;">Amount</th> 
			 </tr>   
			</thead>     
		    <tbody id="dynmic_row"> 
				@php
				  $total=0;
                @endphp
			  @foreach($rawmaterial as $key1=>$rawmaterial_data)
			    @php
				   $rawtotal= $rawmaterial_data->quantity * $rawmaterial_data->unit;
                @endphp
               <tr> 
				<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;">{{$key1 + 1}}</td> 
				<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;" >{{$rawmaterial_data->material_code}} -{{$rawmaterial_data->material_name}}</td> 
				<td style="font-size:12px; text-align: right; border-right: 2px solid #ffffff00;" >{{number_format($rawmaterial_data->quantity,2)}}</td>
				<td style="font-size:12px; text-align: right; border-right: 2px solid #ffffff00;">{{number_format($rawmaterial_data->unit,2)}}</td> 
				<td style="font-size:12px; text-align: right; border-left: 2px solid #ffffff00;" >{{number_format($rawtotal,2)}}</td>
			  </tr>
				   @php
					 $total +=$rawtotal; 
					@endphp 
				@endforeach
				<tr>
					<td style="padding: 11px; border-right: 2px solid #ffffff00;"></td>
					<td style="border-right: 2px solid #ffffff00;" ></td> 
					<td style="border-right: 2px solid #ffffff00;" ></td>
					<td style="border-right: 2px solid #ffffff00; text-align:right;" ><strong>Total</strong></td>
					<td style='font-size:12px; border-left: 2px solid #ffffff00; text-align:right;'>{{number_format($total,2)}}</td>
			    </tr> 
		      <tr> 
				<td style="padding: 11px; border-right: 2px solid #ffffff00;"> </td> 
				<td style="border-right: 2px solid #ffffff00;" ></td> 
				<td style="border-right: 2px solid #ffffff00;" ></td>
				<td style="border-right: 2px solid #ffffff00;" ></td> 
				<td style="font-size:12px; text-align: center; border-left: 2px solid #ffffff00;" ></td>
			  </tr>
		    </tbody>
		  </table>
		  <!-- <h4>Packaging Material Cost</h4> -->

		  <table class="table table-bordered" style="width:108%; margin: -20px 5px 25px -29px;" border="1px solid" >
				<thead>
				  <tr>
					<th style="text-align: center; font-size: 13px; background-color: lightgrey;">Packaging Material Cost</th>
				  </tr>   
				</thead>  
		      </table>


		  <table class="table table-bordered " style="width:108%; margin: -20px 5px 2px -29px;" border="1px solid" >
		    <thead>
			 <tr>
				<th style="width:2%; text-align: center; font-size: 13px;">S.No</th>
				<th style="width:15%; text-align: center; font-size: 13px;">Material Name</th>
				<th style="width:8%; text-align: center; font-size: 13px;">Quantity</th>
				<th style="width:9%; text-align: center; font-size: 13px;">Unit Price</th>
				<th style="width:10%; text-align: center; font-size: 13px;">Amount</th> 
			 </tr>   
			</thead>     
		    <tbody id="dynmic_row"> 
				@php
				  $total=0;
                @endphp
			  @foreach($packagung_mateiral as $key2=>$packagung_mateiral_data)
			   @if($packagung_mateiral_data->material_code)
			    @php
				   $packaging_data = ($packagung_mateiral_data->unit_price * $packagung_mateiral_data->consumed_qty);
                @endphp
               <tr> 
				<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;">{{$key2 + 1}}</td> 
				<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;" >{{$packagung_mateiral_data->material_code}} -{{$packagung_mateiral_data->material_name}}</td> 
				<td style="font-size:12px; text-align: right; border-right: 2px solid #ffffff00;" >{{$packagung_mateiral_data->consumed_qty}}</td>
				<td style="font-size:12px; text-align: right; border-right: 2px solid #ffffff00;">{{number_format($packagung_mateiral_data->unit_price,2)}}</td> 
				<td style="font-size:12px; text-align: right; border-left: 2px solid #ffffff00;" >{{number_format($packaging_data,2)}}</td>
			  </tr>
				   @php
					 $total +=$packaging_data; 
					@endphp 
				@endif
				@endforeach
				<tr>
					<td style="padding: 11px; border-right: 2px solid #ffffff00;"></td>
					<td style="border-right: 2px solid #ffffff00;" ></td> 
					<td style="border-right: 2px solid #ffffff00;" ></td>
					<td style="border-right: 2px solid #ffffff00;  text-align:right; text-bold" ><strong>Total</strong></td>
					<td style='font-size:12px; border-left: 2px solid #ffffff00; text-align:right;'>{{number_format($total,2)}}</td>
			    </tr> 
		      <tr> 
				<td style="padding: 11px; border-right: 2px solid #ffffff00;"> </td> 
				<td style="border-right: 2px solid #ffffff00;" ></td> 
				<td style="border-right: 2px solid #ffffff00;" ></td>
				<td style="border-right: 2px solid #ffffff00;" ></td> 
				<td style="font-size:12px; text-align: center; border-left: 2px solid #ffffff00;" ></td>
			  </tr>
		    </tbody>  
		  </table>
	  
	 </body>    <!--app-main__outer-->
  </html>   
            