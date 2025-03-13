@include('theme_layout/header')
@include('theme_layout/nav')
	
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>  
		    
			Bank Reconciliation View
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	 <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route('bank_reconciliation_list')}}">  
	  <i class="fa fa-arrow-left fa-w-20 text-white">
	  </i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	 <form >
		 
	  <div class="form-group row"> 	
	   <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="route" class="">Bank Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <input class="form-control" name="from_date" id="from_date" value="{{$get_data->bank_code}} - {{$get_data->bank_name}}" type="text" autocomplete="off" readonly> 
		 
		 </div>       <!--position-relative form-group-->
		</div>       
							   
		<div class="col-md-4">
		 <div class="position-relative form-group ">
		 
			<label class="font-weight-bold ml-2" for="salesman" class="">From Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  
			<input class="form-control" name="from_date" id="from_date" value="{{$get_data->from_date}}" type="date" autocomplete="off" readonly> 
			
		     
		 </div>      <!--position-relative form-group-->
	    </div> 

		<div class="col-md-4">
		 <div class="position-relative form-group ">
		 
			<label class="font-weight-bold ml-2" for="salesman" class="">To Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  
			<input class="form-control" name="to_date" id="to_date" value="{{$get_data->to_date}}" type="date" autocomplete="off" readonly> 
			
		     
		 </div>      <!--position-relative form-group-->
	    </div> 

        <div class="col-md-4">
		 <div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="salesman" class="">Transaction<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <input class="form-control" name="transaction_name" id="transaction_name" value="{{ucfirst($get_data->transaction_type)}}" type="text" autocomplete="off" readonly> 
 
		 </div>      <!--position-relative form-group-->
	    </div>	
		
	   </div>      <!--form-group row-->
			 
						
	   <div class="mb-5" > 
		  <h5><p class="font-weight-bold float-right"></bold></p></h5>
	   </div>  
       <!--  add row -->

		<section> 
		<div class="panel panel-footer" >
          <table class="table table-bordered" id="myTable" style="width:100%;">
			<thead>
				<tr> 
					<th style="min-width:300px; text-align: center;">Transaction No</th>
					<th style="min-width: 200px; text-align: center;">Transaction Date</th>
					<th style="min-width: 210px; text-align: center;">Transaction Type</th> 
					<th style="min-width: 145px; text-align: center;">Amount</th>     
					<th style="min-width: 145px; text-align: center;">Reconcile</th>     
							
				</tr>

			</thead> 
		
	   	 <tbody id="dynmic_row">
			@foreach($get_details as $get_details_data)
		  <tr id="row_1">
			<td style="width: 30%;" id="mitem_1" > 
			  <input type="text" id="transaction_no_" name="transaction_no[]" class="form-control transaction_no" value="{{$get_details_data->journal_code}}" readonly> 
			</td>
			<td id="uitem_1" style="width: 15%;">
			   <input type="text" id="transaction_date_" name="transaction_date[]" class="form-control transaction_date" value="{{$get_details_data->transaction_date}}" readonly>
			</td> 

			<td id="qitem_1" style="width: 15%;">
			   <input autocomplete="off" value="{{$get_details_data->transaction_type}}" id="transaction_type_" type="text" name="transaction_type[]" class="form-control transaction_type" readonly>
			</td> 
			<td id="pitem_1">
			   <input autocomplete="off" value="{{number_format($get_details_data->amount,2)}}" id="amount_" type="text" name="amount[]" class="form-control amount" readonly>
           </td> 
			<td id="titem_1">
			  <input type="checkbox" disabled value="{{$get_details_data->reconcile}}" id="reconcile_" name="reconcile[]" class="reconcile"
					@if ($get_details_data->reconcile == 1)
						checked
					@endif
					>
             </td>  
			 
		   </tr>
		   @endforeach
	      </tbody> 
        </table>

       </div>      <!--panel panel-footer-->

	   <div class="full-width-box">
			  <table class="table table-bordered float-right auto-width-table">
				  <tr>
					  <td class="bg-faded">
						  <strong class="float-left">Total </strong>
					  </td>
					  <td class="font-weight-bold">
						  <span class="font-weight-bold ml-1 float-right" id="debit_total">{{number_format($get_data->total,2)}}</span>
					  </td>
				  </tr>
			  </table>
		  </div>

        </section>
 
      <!--  End add row -->	
      
	 </form>
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->

@include('theme_layout/footer')
 
<!-- <script>
var checkbox = $("reconcile");

// Check the checkbox if the value is 1, uncheck it if the value is 0
if (value === 1) {
    checkbox.prop('checked', true);
} else {
    checkbox.prop('checked', false);
}
	</script> -->