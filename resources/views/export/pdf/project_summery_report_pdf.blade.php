<!doctype html>
<html lang="en">

<head>

  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  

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
			<tr> 
			<td style="font-size:13px;"><b>  {{$get_data->company_name}}</b></td></tr>
             <tr> 
			 <td style="font-size:13px;"><b> {{$get_data->c_address}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Tel: {{$get_data->c_contact_no}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Email: {{$get_data->email_id}}</td></tr>
			  <tr>
			  <td style="font-size:13px;"><b> Tin No: {{$get_data->company_tin_no}}</td></tr>
                        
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
		  
		 <table style="border-collapse: collapse; width:108%; margin: 0px 5px 2px -29px;" border="1px solid">  
			 <tr>    
			 <td style="padding:22px; font-size:15px;">
			 <div class="col-12">
			    <div class="col-md-6 row">
				<center> <h2 style="margin-top: -15px;"> {{$get_data->first_name}} {{$get_data->last_name}} </h2> 
				</div>
				<div class="col-md-6 row">
				<center> <h2 style="margin-top: -15px;"> Project Summery Report </h2> 
				</div>
	  
	         </div>
			  </td> 
         </tr>        
			                 
		 </table>    
	         

		 <table style="border-collapse: collapse; width:108%; margin: -5px 5px 2px -29px" border="1px solid"> 
    	<tr>
		    <td style="width: 52.2%;"> 
			   <table style="border-collapse: collapse; width:100%;"> 
			     
				 <tr><td style="font-size:13px; width:60%; padding:5px"><strong style="margin-right: 43px;">Project Code</strong> <b>:</b> <span style="font-size: 12px; padding:5px;">{{$get_data->project_no}}</span></td></tr>
                <tr><td style="font-size:13px; width:60%; padding:5px"><strong style="margin-right: 39px;">Project Name</strong> <b>:</b> <span style="font-size: 12px; ">{{$get_data->project_title}} </span></td></tr>    
				<tr><td style="font-size:13px; width:60%; padding:5px"><strong style="margin-right: 11px;">Project Start Date.</strong> <b>:</b> <span style="font-size: 12px;  ">{{date("d-m-Y",strtotime($get_data->project_start_date))}}</span></td></tr>
			     <tr><td style="font-size:13px; width:60%; padding:5px"><strong style="margin-right: 19px;">Project End Date</strong> <b>:</b> <span style="font-size: 12px; "> {{date("d-m-Y",strtotime($get_data->project_end_date))}}</span></td></tr>
			     <tr><td style="font-size:13px; width:60%; padding:5px"><strong style="margin-right: 7px;">Project Description</strong> <b>:</b> <span style="font-size: 12px;">{{$get_data->project_description}}</span></td></tr>
				 <tr><td style="font-size:13px; width:60%; padding:5px"><strong style="margin-right: 22px;">Actual End Date</strong> <b>:</b> <span style="font-size: 12px;">{{date("d-m-Y",strtotime($get_data->project_end_date))}}</span></td></tr>
				  
			   </table>                
			</td>   
			<td>
			   <table style="border-collapse: collapse; width:100%;"> 
			    
				<tr>	  
					<td style="font-size:13px; width:100%; padding:3px; " ><strong style="margin-right: 8px;">Project Manager</strong> <b>:</b> <span style="font-size: 12px; padding:3px; ">{{$get_data->project_contact_person}} </span></td>
				 </tr>
				 <tr><td style="font-size:14px; width:100%; padding:3px; "><strong style="margin-right: 27px;">Project Cost</strong> <b>:</b> <span style="font-size: 12px;"> {{number_format($get_data->total_phase_cost,2)}}</span></td></tr>   
				 <tr><td style="font-size:14px; width:100%; padding:3px; "><strong style="margin-right: 15px;">Project Phases</strong> <b>:</b> <span style="font-size: 12px;"> {{$get_data->project_phase}}</span></td></tr>
			     <tr><td style="font-size:13px; width:100%; padding:3px; "><strong style="margin-right: 24px;">Project Status</strong> <b>:</b> <span style="font-size: 12px;">{{$get_data->status}}</span></td></tr> 
				 <tr><td style="font-size:13px; width:100%; padding:3px; "><strong style="margin-right: 77px;">Cost</strong> <b>:</b> <span style="font-size: 12px;">{{number_format($get_data->total_phase_cost,2)}} </span></td></tr> 
				 <tr><td style="font-size:13px; width:100%; padding:3px; "><strong style="margin-right: 53px;">Timeline</strong> <b>:</b> <span style="font-size: 12px;">{{date("d-m-Y",strtotime($get_data->project_end_date))}} </span></td></tr> 
				 <tr><td style="font-size:13px; width:100%; padding:3px; "><strong style="margin-right: 46px;">Resources</strong> <b>:</b> <span style="font-size: 12px;"> </span></td></tr> 
			   </table>    
			</td>
		  </tr>
		</table>

		 	
		<table class="table table-bordered " style="width:108%;    margin: -5px 5px 2px -29px;" border="1px solid" >
		  <thead>
		      <tr>
				<th style="text-align: left; font-size: 13px;">Project Expenses</th>
			  </tr> 
			  <tr>
				<th style="text-align: center; font-size: 13px;">Expense Type</th>
				<th style="text-align: center; font-size: 13px;">Expense Amount</th>
			  </tr>   
			       
		 <tbody id="dynmic_row" > 
			@php 
			   $value_expense=0;
			@endphp
		    @foreach($get_expense as $get_expense_data)
		    <tr id="row">
			  <td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;">{{$get_expense_data->expense_name}} </td>
			  <td style=" font-size:12px; text-align: right; border-right: 2px">{{number_format($get_expense_data->expense_amount,2)}}
			  </td>
            </tr> 
			 @php
              $value_expense +=$get_expense_data->expense_amount;
			 @endphp

			@endforeach
			<tr>
		      <td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00; font-weight: bold"> Total</td> 
			  <td style="font-size:12px; text-align: right; border-right: 2px; font-weight: bold" >{{number_format($value_expense,2)}}</td>
		    </tr>

		    <tr>
			  <td  style="padding: 11px; border-right: 2px solid #ffffff00;"> </td> 
			  <td  ></td>
		    </tr>

		   </tbody>
		  </thead>
	     </table>

		<table class="table table-bordered " style="width:108%;    margin: -5px 5px 2px -29px;" border="1px solid" >
		  <thead>
		      <tr>
				<th style="text-align: left; font-size: 13px;">Supplier Payment	</th>
			  </tr> 
			  <tr>
				<th style="text-align: center; font-size: 13px;">Supplier Name</th>
				<th style="text-align: center; font-size: 13px;">Amount</th>
			  </tr>   
			       
		 <tbody id="dynmic_row"  > 
		    @php 
			   $value_supploier=0;
			@endphp
		    @foreach($project_phase as $key => $project_phase_data)
		    <tr id="row">
			 <td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;">{{$project_phase_data->supplier_name}} </td>
			 <td style=" font-size:12px; text-align: right; border-right: 2px">{{number_format($project_phase_data->paid_amount,2)}}
			 </td>
            </tr> 
			@php
			  $value_supploier +=$project_phase_data->paid_amount;
			@endphp

			@endforeach
			<tr>
		      <td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00; font-weight: bold"> Total</td> 
			  <td style="font-size:12px; text-align: right; border-right: 2px; font-weight: bold" >{{number_format($value_supploier,2)}}</td>
		    </tr>

		    <tr>
			 <td  style="padding: 11px; border-right: 2px solid #ffffff00;"> </td> 
			 <td  ></td>
		    </tr>
		  </tbody>
		  </thead>
	     
        </table>
 
		<table class="table table-bordered " style="width:108%;    margin: -5px 5px 2px -29px;" border="1px solid" >
		  <thead>
		      <tr>
				<th style="text-align: left; font-size: 13px;">Supplier Payment Overdue (Liability)	</th>
			  </tr> 
			  <tr>
				<th style="text-align: center; font-size: 13px;">Supplier Name</th>
				<th style="text-align: center; font-size: 13px;">Amount</th>
			  </tr>   
			       
		 <tbody id="dynmic_row"  > 
		     @php 
			   $value_supploier_overdue=0;
			@endphp

		    @foreach($get_overdue as $key => $grn_data)
		    <tr id="row">
			  <td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;">{{$grn_data->supplier_name}} </td>
			  <td style=" font-size:12px; text-align: right; border-right: 2px">{{number_format($grn_data->amount_outstanding,2)}}
			   </td>
            </tr> 
			@php
              $value_supploier_overdue += $grn_data->amount_outstanding;
            @endphp
			@endforeach
			<tr>
		     <td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00; font-weight: bold"> Total</td> 
			  <td style="font-size:12px; text-align: right; border-right: 2px; font-weight: bold" >{{number_format($value_supploier_overdue,2)}}</td>
		   </tr>

		   <tr>
			 <td  style="padding: 11px; border-right: 2px solid #ffffff00;"> </td> 
			 <td  ></td>
			</tr>
		  </tbody>
		  </thead>
	    </table>
 
		<table class="table table-bordered " style="width:108%;    margin: -5px 5px 2px -29px;" border="1px solid" >
		  <thead>
		      <tr>
				<th style="text-align: left; font-size: 13px;">Project Cost Overview</th>
			  </tr> 
			  <tr>
				<th style="text-align: center; font-size: 13px;">Particular	</th>
				<th style="text-align: center; font-size: 13px;">Amount</th>
			  </tr>   
		 </thead>
			       
		 <tbody id="dynmic_row">
			@php
				$value1 = 0;
				$expense_amount = 0;
				$paid_amount = 0;
				$amount_outstanding = 0;
			@endphp
			@if(count($get_pdf_data) > 0)
			@foreach($get_pdf_data as $get_pdf_data_data)
				<tr id="row">
					<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;">Project Cost</td>
					<td style="font-size:12px; text-align: right; border-right: 2px">{{ number_format($get_pdf_data_data->total_phase_cost, 2) }}</td>
				</tr>
				@php
					$value1 += $get_pdf_data_data->total_phase_cost;
				@endphp
			@endforeach
			@else
			     <tr id="row">
					<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;">Project Cost</td>
					<td style="font-size:12px; text-align: right; border-right: 2px">0.00</td>
				</tr>
            @endif

			@if(count($get_pdf_expense) > 0)
            @foreach($get_pdf_expense as $get_pdf_expense_data)
				<tr id="row">
					<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;">Total Expense</td>
					<td style="font-size:12px; text-align: right; border-right: 2px">{{ number_format($get_pdf_expense_data->expense_amount, 2) }}</td>
				</tr>
				@php
					$expense_amount += $get_pdf_expense_data->expense_amount;
				@endphp
			@endforeach
			@else
			     <tr id="row">
					<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;">Total Expense</td>
					<td style="font-size:12px; text-align: right; border-right: 2px">0.00</td>
				</tr>
            @endif

			@if(count($project_pdf_phase) > 0)

			@foreach($project_pdf_phase as $project_pdf_phase_data)
				<tr id="row">
					<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;">Total Purchase</td>
					<td style="font-size:12px; text-align: right; border-right: 2px">{{ number_format($project_pdf_phase_data->paid_amount, 2) }}</td>
				</tr>
				@php
					$paid_amount += $project_pdf_phase_data->paid_amount;
				@endphp
			@endforeach
			@else
			     <tr id="row">
					<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;">Total Purchase</td>
					<td style="font-size:12px; text-align: right; border-right: 2px">0.00</td>
				</tr>
            @endif

			@if(count($get_pdf_over) > 0)

			@foreach($get_pdf_over as $get_pdf_over_data)
				<tr id="row">
					<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;">Total Liability</td>
					<td style="font-size:12px; text-align: right; border-right: 2px">{{ number_format($get_pdf_over_data->amount_outstanding, 2) }}</td>
				</tr>
				@php
					$amount_outstanding += $get_pdf_over_data->amount_outstanding;
				@endphp
			@endforeach
			@else
			     <tr id="row">
					<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00;">Total Liability</td>
					<td style="font-size:12px; text-align: right; border-right: 2px">0.00</td>
				 </tr>
            @endif

			@php
				$total = $value1 - $expense_amount - $paid_amount - $amount_outstanding;
			@endphp

			<tr>
				<td style="font-size:12px; text-align: left; border-right: 2px solid #ffffff00; font-weight: bold">Total</td>
				<td style="font-size:12px; text-align: right; border-right: 2px; font-weight: bold">{{ number_format($total, 2) }}</td>
			</tr>
			<tr>
				<td style="padding: 11px; border-right: 2px solid #ffffff00;"></td>
				<td></td>
			</tr>
		</tbody>

	     
        </table>
 
</body>    <!--app-main__outer-->
</html>   
                   