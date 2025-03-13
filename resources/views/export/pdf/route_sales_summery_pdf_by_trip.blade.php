<!doctype html>
<html lang="en">

<head>
  <style>
    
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
            <!-- <div class="float-child">
			  <img src=" "   alt="Elite SoftLab"  height="120.px" width="190px">
		     </div>	
		     <div class="float-child">
			   <img src=" "   alt="Elite SoftLab"  height="120.px" width="190px">
		     </div> -->
		  <!-- <div class="float-child">
		     <table>
			   <tr> 
				    <td style="font-size:13px;"><b>  </b></td></tr>
					<tr> 
					<td style="font-size:13px;"><b> </td></tr>
					<tr>
					<td style="font-size:13px;"><b> Tel: </td></tr>
					<tr>
					<td style="font-size:13px;"><b> Email: </td></tr>
					<tr>
					<td style="font-size:13px;"><b> Tin No:  </td></tr>
							
			 </table>
			  
		    </div> -->
        </div>
		  
		 <table style="border-collapse: collapse; width:105%; margin: 0px 5px 2px -29px; background-color:#000000" border="1px solid">  
			 <tr>    
			 <td style="padding:30px; font-size:15px;">
			 <div class="col-12">
  
				<div class="col-md-6 row">
				<center> <h2 style="margin-top: -15px; color:white;">Trip Summary Report </h2> 
				</div>

				<div class="col-md-6 row">
				 <div class="col-12" >
                  <div class="col-md-6">
				    <p style="margin: -15px 50px 0px 10px; font-size: 14px; color:white;"> <b> Delivery Salesman : </b>
					 <span style="font-size: 14px; color:white;">{{$sales_id_name}} </span></p> 
				   
					  <p style="margin: 0px 60px 0px 10px; font-size: 14px; color:white;"> <b> Trip : </b>
					  <span style="font-size: 14px; color:white;"> {{$trip_code_name}} </span>
					   
					  <p style="margin: 0px 60px 0px 10px; font-size: 14px; color:white;"> <b> End Date : </b>
					  <span style="font-size: 14px; color:white;"> {{date("d-m-Y",strtotime($end_time_name))}} </span>
				    </p>    
				  
				   </div> 
				   <div class="col-md-6" style="margin: -120px 0px 0px 370px;">
				    <p style="margin: -15px 50px 0px 10px; font-size: 14px; color:white;"> <b> Route : </b>
					 <span style="font-size: 14px; color:white;">{{$route_id_name}} </span></p> 
				     
					  <p style="margin: 0px 60px 0px 10px; font-size: 14px; color:white;"> <b> Start Date : </b>
					  <span style="font-size: 14px; color:white;"> {{date("d-m-Y",strtotime($start_time_name))}} </span>
					  
				    </p>    
				  
				   </div>

                 </div>          
			    </div>   
               </div>
			  </td> 
            </tr>        
		 </table>     
	   
		<table class="table table-bordered " style="width:105%; margin: -5px 5px 2px -29px;" border="1px solid" >
		  <thead>
			<tr style="background-color:#f2f2f2;">
				<th style="text-align: center; font-size: 13px;">Brand Name</th>
				@foreach($brand as $key => $brand_names)
				<th style="text-align: left; font-size: 13px;">{{$brand_names->brand_name}}</th>
				@endforeach
				    
				<th style="text-align: center; font-size: 13px;">Total Invoice</th>     
			</tr>
			<tr>
			  <?php 
				 $total=0;
				 $final_value=array();
				 $brand_ids=array();
			     
			   ?>
				<th style="text-align: left; font-size: 13px;">Invoice Value</th>
				@foreach($total_invoice as $keys=> $total_invoice_name)
				<?php
				 
					$final_value[$total_invoice_name->brand_id] =$total_invoice_name->total_value;
			        $total +=$total_invoice_name->total_value;
                 ?>    
			    @endforeach
 
				@foreach($brand as $key => $brand_names) 
				<?php
				  $brand_ids[$key]=$brand_names->id;
				  $brand_invoice =isset($final_value[$brand_names->id]) ? $final_value[$brand_names->id] : '0.00';
				 
                  ?>     
				 
				<td style="text-align: right; font-size: 12px;">{{number_format($brand_invoice,2)}}</td>
                @endforeach    
				 <th style="text-align: right; font-size: 12px;">{{number_format($total,2)}} </th>   
			  </tr> 
			  <tr>   
			  <?php 
				 $total_return_value=0;
				 $brand_id=array();
				 $final_data=array();
				 ?>

				<th style="text-align: left; font-size: 13px;">Return Value</th>
				@foreach($total_return as $total_keyss=> $total_return_name )
				<?php
				 
				  $final_data[$total_return_name->brand_id]=$total_return_name->total_value;
				  $total_return_value +=$total_return_name->total_value;
                 ?>           
			    @endforeach
				@foreach($brand as $key => $brand_names)
				<?php
				  $brand_id[$key]=$brand_names->id;
				  $brand_return=isset($final_data[$brand_names->id]) ? $final_data[$brand_names->id] : '0.00';
                 ?>     
				
                 
				   <td style="text-align: right; font-size: 12px;">{{number_format($brand_return,2) }}</td>
				   
				@endforeach 
				  
				 <th style="text-align: right; font-size: 12px;">{{number_format($total_return_value,2)}}</th>     
			   </tr>    
              </thead>    
	        </table>
		 
		<table class="table table-bordered " style="width:105%; margin: -4px 5px 2px -29px;" border="1px solid" >
		  <thead>
			<tr>
			  <?php 
				 $total_value=0;
				 $total_values=array();
				 $total_value1=0;
				 $total_values1=array();
			   ?>   
				<th style="  text-align: left; font-size: 13px;">Sales For Period</th>
				@foreach($total_invoice as $keys=> $total_invoice_name)
				<?php 
			 
				$total_values[$total_invoice_name->brand_id]=$total_invoice_name->total_value;
				$total_value +=$total_invoice_name->total_value;
				  ?> 
				 @endforeach

				 @foreach($total_return as $total_keyss=> $total_return_name )
				 <?php 
				 
				   $total_values1[$total_return_name->brand_id]=$total_return_name->total_value;
				   $total_value1 +=$total_return_name->total_value;
				  ?> 
				 @endforeach

                  @foreach($brand as $key => $brand_names)
                   
				   <?php 
				    $brand_id[$key]=$brand_names->id;
					$brand_return_data=isset($total_values1[$brand_names->id]) ? $total_values1[$brand_names->id] : '0.00';

					$brand_ids[$key]=$brand_names->id;
					$brand_invoice_data=isset($total_values[$brand_names->id]) ? $total_values[$brand_names->id] : '0.00';

                    $sales_period  =($brand_invoice_data)-($brand_return_data);
                    $total_sales_periad  =($total_value)-($total_value1) ;
				  ?> 
				<th style="  text-align: right; font-size: 12px;">{{number_format(abs($sales_period),2)}}</th>
				 @endforeach
				 <th style="text-align: right; font-size: 12px;">{{number_format(abs($total_sales_periad),2)}}</th>     
               </tr>    
			 </thead>   
	       </table>

		<table class="table table-bordered " style="width:105%; margin: -4px 5px 2px -29px;" border="1px solid" >
		  <thead>
			 <tr style="background-color:#e6e6e6;">
			    <th style="text-align: center; font-size: 13px; width:5%;">S.N</th>
				<th style="text-align: center; font-size: 13px; width:25%;">Field Expenses</th>
				<th style="text-align: center; font-size: 13px; width:50%;">Expense Description </th>
				<th style="text-align: center; font-size: 13px; width:20%;">Total Expense</th>
			 </tr>
			 </thead>
	         <tbody id="dynmic_row" > 
			 
			 @foreach($expense as $key=>$expense_name)

		      <tr>
			    <td style=" text-align: right; font-size: 12px; width:5%;">{{ $loop->iteration }}.</td> 
				<td style="text-align: left; font-size: 12px; width:25%;" >{{$expense_name->expense_name}}</td>
				<td style="text-align: left; font-size: 12px; width:50%;" >{{$expense_name->comment}}</td>
				<td style="text-align: right; font-size: 12px; width:20%;" >{{number_format($expense_name->expense_amount_value,2)}}</td>
			 </tr>
			     
			 @endforeach
			 <tr>
			     <td style="height:18px;"> </td> 
				 <td style="height:18px;" > </td>
				 <td style="height:18px;" > </td>
				 <td style="height:18px;" > </td>
			 </tr>
			</tbody>
        </table>
	 
		<table class="table table-bordered" style="width:105%; margin: -4px 5px 2px -29px;" border="1px solid" >
		  <thead>
			 <tr>
				<?php
				   $total_expense=0;
				 ?>
				 <th style="text-align: left; font-size: 13px;">Total Expenses</th>
				 <th style="text-align: left; font-size: 13px;"> </th>
				@foreach($expense as $keys=>$expense_namess)
				 <?php
				   $total_expense +=$expense_namess->expense_amount_value;
				  ?>
				@endforeach
				 <th style="text-align: right; font-size: 12px;">{{number_format($total_expense,2)}}</th>     
			  </tr>      
			 </thead>
	     </table>

		<table class="table table-bordered" style="width:105%; margin: -4px 5px 2px -29px;" border="1px solid" >
		  <thead>
			<?php 
			  $net_sale=0;
			  $net_sale=($total_sales_periad)+($total_expense);
             ?>

			<tr>
				<th style="text-align: left; font-size: 13px;">Net Sales</th>
				<th style="text-align: left; font-size: 13px;"> </th>
				<td style="text-align: right; font-size: 12px;">{{number_format(abs($net_sale),2)}}</td>     
			</tr>    
		   </thead>
	     </table>

		<table class="table table-bordered " style="width:105%;    margin: -4px 5px 2px -29px;" border="1px solid" >
		  <thead>
			<tr>
				 <th style="text-align: left; font-size: 13px;">Debt Collection</th>
				 <th style="text-align: left; font-size: 13px;"> </th>
				 <td style="text-align: right; font-size: 12px;">{{number_format($dept_collection,2)}}</td>   
			
			</tr>
		  </thead>
	     </table>

		<table class="table table-bordered " style="width:105%;    margin: -4px 5px 2px -29px;" border="1px solid" >
		  <thead>
			<tr>
				<?php
				
                  $total_collection=0;
                  $total_collection=(abs($net_sale))+($dept_collection);
				?>
				<th style="text-align: left; font-size: 13px;">Total Collection</th>
				<th style="text-align: left; font-size: 13px;"> </th>
				<td style="text-align: right; font-size: 12px;">{{number_format($total_collection,2)}}</td>     
			</tr>  
		   </thead>
	     </table>

		<table class="table table-bordered " style="width:105%;    margin: -4px 5px 2px -29px;" border="1px solid" >
		  <thead>
			<tr style="background-color:#e6e6e6;">
				<th style="text-align: left; font-size: 13px;">Less Actual Collection</th>
				 
				<th style="text-align: left; font-size: 13px;"> </th>
				<th style="text-align: left; font-size: 13px;"> </th>     
			</tr>
		   </thead>
	     </table>

		<table class="table table-bordered " style="width:105%;    margin: -4px 5px 2px -29px;" border="1px solid" >
		  <thead>
			<tr>
				<th style="text-align: left; font-size: 13px;">Bank Deposit</th>
				<th style="  text-align: left; font-size: 13px;"> </th>
				<td style="text-align: right; font-size: 12px;">{{number_format($bank_deposit,2)}}</td>
   
			</tr>   
		  </thead>
	     </table>

		<table class="table table-bordered " style="width:105%;    margin: -4px 5px 2px -29px;" border="1px solid" >
		  <thead>
			<tr>
				<th style="  text-align: left; font-size: 13px;">Credit Sales (New Sales)</th>
				<th style="  text-align: left; font-size: 13px;"> </th>
				<td style="  text-align: right; font-size: 12px;"> {{number_format($credit_sales_coll_data,2)}} </td>     
			</tr>
		  </thead>
	    </table>

		<table class="table table-bordered " style="width:105%;    margin: -4px 5px 2px -29px;" border="1px solid" >
		  <thead>
			<tr>
				<th style="  text-align: left; font-size: 13px;">Cash Deposit</th>
				<th style="  text-align: left; font-size: 13px;"> </th>
				<td style="  text-align: right; font-size: 12px;">{{number_format($cash_deposit,2)}}</td> 
			</tr>
		  </thead>
	     </table>

		<table class="table table-bordered " style="width:105%; margin: -4px 5px 2px -29px;" border="1px solid" >
		  <thead>
			<tr>
				<th style="  text-align: left; font-size: 13px;">Received Cheque</th>
				<th style="  text-align: left; font-size: 13px;"> </th>
	
				<td style="  text-align: right; font-size: 12px;">{{number_format($recieve_check,2)}}</td>  
				
			</tr>
		   </thead>
	     </table>

		<table class="table table-bordered " style="width:105%;    margin: -4px 5px 2px -29px;" border="1px solid" >
		  <thead>
			<tr>
				<?php
                  $to_tal=($bank_deposit)+($cash_deposit)+($recieve_check);
				 ?>
				<th style="  text-align: left; font-size: 13px;">Total</th>
				<th style="  text-align: left; font-size: 13px;"> </th>
				<th style="  text-align: right; font-size: 12px;">{{number_format($to_tal,2)}}</th>     
			</tr>
		   </thead>
	     </table>

         <table class="table table-bordered " style="width:105%; margin: -4px 5px 2px -29px;" border="1px solid" >
		  <thead>
			<tr style="background-color:#e6e6e6;">
			  <?php 
                  $excess =($total_collection)-($to_tal);
			    ?>
				<th style="  text-align: left; font-size: 13px;">Excess (-) OR Shortage (+)</th>
				<th style="  text-align: center; font-size: 13px;"> </th>
				<th style="  text-align: right; font-size: 12px;">{{number_format(abs($excess),2)}}</th>     
			</tr>    
		   </thead> 
	     </table>
		</td>
	   </tr>
     </table>     
	 <br><br>   
	<div class="col-12">
	  <p style="text-align:center; margin-top: -4px;"><b>"Please Keep This Document for Future Reference"</p>
	</div>
</body>    <!--app-main__outer-->
</html>      
                  