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
			<br>
			<br>
 
		 <table style="border-collapse: collapse; width:105%; margin: 0px 5px 2px -29px;" border="1px solid">  
			 <tr>    
			 <td style="padding:22px; font-size:15px;">
			 <div class="col-12">
				<div class="col-md-6 row">
				<center> <h2 style="margin-top: -15px;"> Daily Production FG </h2></center>  
				</div>
				      
	        </div>
			  </td> 
         </tr>        
			                 
		 </table>    
	 	 	
		  <table class="table table-bordered " style="width:105%; margin: -5px 5px 2px -29px;" border="1px solid" >
		    <thead>
			 <tr>
				<th style="width:8%; text-align: center; font-size: 13px;">Production Order No.</th>
				<th style="width:8%; text-align: center; font-size: 13px;">Fg No.</th>
				<th style="width:8%; text-align: center; font-size: 13px;">Production Date</th>
				<th style="width:8%; text-align: center; font-size: 13px;">Fg Date</th>
				<th style="width:15%; text-align: center; font-size: 13px;">Material</th>
				<th style="width:4%; text-align: center; font-size: 13px;">Unit</th>
				<th style="width:8%; text-align: center; font-size: 13px;">Confirm Quantity</th> 
			 </tr>   
			</thead>     
		    <tbody id="dynmic_row"> 
			  @foreach($production as $production_data)
               <tr> 
				<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;">{{$production_data->production_order}}</td> 
				<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;">{{$production_data->fg_code}}</td> 
				<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;" >{{date('d-m-Y',strtotime($production_data->production_date))}}</td> 
				<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;" >{{date('d-m-Y',strtotime($production_data->created_at))}}</td>  
				<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;" >{{$production_data->material_code}} -{{$production_data->material_name}}</td>
				<td style="font-size:12px; text-align: right; border-right: 2px solid #ffffff00;" >{{$production_data->unit_notation}}</td> 
				<td style="font-size:12px; text-align: right; border-left: 2px solid #ffffff00;" >{{number_format($production_data->confirm_qty,)}}</td>
			  </tr>  
			  @endforeach
		      <tr> 
				<td style="padding: 11px; border-right: 2px solid #ffffff00;"> </td> 
				<td style="border-right: 2px solid #ffffff00;" ></td> 
				<td style="border-right: 2px solid #ffffff00;" ></td>
				<td style="border-right: 2px solid #ffffff00;" ></td> 
				<td style="border-right: 2px solid #ffffff00;" ></td> 
				<td style="border-right: 2px solid #ffffff00;" ></td> 
				<td style="font-size:12px; text-align: center; border-left: 2px solid #ffffff00;" ></td>
			  </tr>
		    </tbody>
		  </table>
	  
	 </body>    <!--app-main__outer-->
  </html>   
                  