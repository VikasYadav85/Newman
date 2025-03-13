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
				<center> <h2 style="margin-top: -15px;"> Print Attendance </h2></center>  
				</div>
				      
	        </div>
			  </td> 
         </tr>        
			                 
		 </table>    
	 	 	
		  <table class="table table-bordered " style="width:105%; margin: -5px 5px 2px -29px;" border="1px solid" >
		    <thead>
			 <tr>
				<th style="width:8%; text-align: center; font-size: 13px;">Date</th>
				<th style="width:10%; text-align: center; font-size: 13px;">Days</th>
				<th style="width:15%; text-align: center; font-size: 13px;">Employee</th>
				<th style="width:6%; text-align: center; font-size: 13px;">First Half</th>
				<th style="width:6%; text-align: center; font-size: 13px;">Second Half</th> 
			 </tr>   
			</thead>     
		    <tbody id="dynmic_row"> 
			  @foreach($holidays as $key=>$holidays_data)

			  @php
            $status = "";
            $status1 = "";
        @endphp

        @if($holidays_data->First_half === "P") 
            @php
                $status="Present";
            @endphp
        @elseif($holidays_data->First_half === "A") 
            @php
                $status="Absent";
            @endphp
        @elseif($holidays_data->First_half === "L") 
            @php
                $status="Leave";
            @endphp
        @elseif($holidays_data->First_half === "H") 
            @php
                $status="Holiday";
            @endphp
        @endif

        @if($holidays_data->Second_alf === "P") 
            @php
                $status1="Present";
            @endphp
        @elseif($holidays_data->Second_alf === "A") 
            @php
                $status1="Absent";
            @endphp
        @elseif($holidays_data->Second_alf === "L") 
            @php
                $status1="Leave";
            @endphp
        @elseif($holidays_data->Second_alf === "H") 
            @php
                $status1="Holiday";
            @endphp
        @endif

			   <tr> 
				<td style="font-size:12px; text-align: center; border-right: 2px solid #ffffff00;">{{$holidays_data->date}}</td> 
				<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;" >{{$holidays_data->days}}</td> 
				<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;" >{{$holidays_data->emp_code}} -{{$holidays_data->emp_name}}</td>
				<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;" >{{$status}}</td> 
				<td style="font-size:12px; text-align: left; border-left: 2px solid #ffffff00;" >{{$status1}}</td>
			  </tr>  
			  @endforeach
		      <tr> 
				<td style="padding: 11px; border-right: 2px solid #ffffff00;"> </td> 
				<td style="border-right: 2px solid #ffffff00;" ></td> 
				<td style="border-right: 2px solid #ffffff00;" ></td>
				<td style="border-right: 2px solid #ffffff00;" ></td> 
				<td style="font-size:12px; text-align: center; border-left: 2px solid #ffffff00;" ></td>
			  </tr>
		    </tbody>
		  </table>
	 
		   <table style="border-collapse: collapse; width:105%;    margin: -3px 5px 2px -29px; float:left;" border="1px solid" >  
		    <tr>
			 <td class="bg-faded" style=" width:70%; padding: 3px; font-size: 13px;">
			   <strong> Terms & Condition:  </strong><br>
			   <b> 1) </b><br> <b> 2)</b><br><b> </b><br><b> </b><br><br><br>  <br><br>
			 </td>   
		    </tr>      
		   </table>
	 </body>    <!--app-main__outer-->
  </html>   
                  