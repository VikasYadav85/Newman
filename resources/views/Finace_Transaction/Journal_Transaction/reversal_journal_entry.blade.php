@include('theme_layout/header')
@include('theme_layout/nav')
 

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
     <div>  
	        {{ request()->route('id') ? 'Edit ' : 'Add '}} Reversal Journal  Entry 
     </div>
    </div> <!-- end page title heading -->
           
    <div class="page-title-actions">
     <div class="d-inline-block dropdown">
	   <a href="{{route('finance_reversal_entry_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		<i class="fa fa-arrow-left fa-w-20 text-white"></i> Back
	   </a>
     </div>
    </div> <!-- end page title action -->  
   </div> <!-- end page title wrapper -->
  </div>  <!-- end page app title -->            
		
		
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	  <h5 class="card-title"></h5>
	  <form id="material_form" class="" action="{{ route('reversal_entery_store') }}" method="post" onsubmit="return checkForm(this);">
			{{ csrf_field() }}

		<div class="form-group row"> 
	   <div class="col-md-4">
		<div class="position-relative form-group">
		 
		  <label for="" class="ml-2 font-weight-bold">Reverse JV No.<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <input maxlength="10" name="revers_journal_code" id="revers_journal_code" placeholder="" required type="text" value="{{$last_code}}" readonly="readonly" class="form-control" >
		</div>		      <!--position-relative form-group-->									
	   </div>
	   	
		<div class="col-md-4">
		 <div class="position-relative form-group ">
		    <label class="font-weight-bold ml-2" for="salesman" class="">Reverse JV Date <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    <input class="form-control"  name="return_jv_date" id="return_jv_date" value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" type="date" autocomplete="off" required> 
		 </div>      <!--position-relative form-group-->
	    </div> 

		<div class="col-md-4">
		<div class="position-relative form-group" id="customer_div">
		 <label  class="font-weight-bold mb-2" for="customer_type" class="" >JV No.<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 @if(request()->route('jv_no'))
		 @php 
		    $row2 = date("d M Y", strtotime($get_data->journal_date));
		    @endphp
			<input class="form-control" name="" id="" value="{{$get_data->journal_code }} - {{$row2}}" type="text" autocomplete="off" readonly>
			
		 @else
		  <select required class="mb-2 form-control" name="jv_no" id="jv_no"> 
		  <option value="0"></option>
		     @foreach($jv_no as $jv_number)
			 @php 
		    $row3 = date("d M Y", strtotime($jv_number->journal_date));
		    @endphp
				<option  value="{{$jv_number->id}}">
				{{$jv_number->journal_code}} / {{$row3}}
				</option>
				@endforeach 
		  </select>
		@endif	
		 </div>     <!--position-relative form-group-->
	   </div>
<!--
	   <div class="col-md-4">
		 <div class="position-relative form-group ">
		 
			<label class="font-weight-bold ml-2" for="salesman" class="">JV Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  
			<input class="form-control" name="journal_date" id="journal_date" value="{{ request()->route('jv_no') ? $get_data->journal_date : ''}}" type="date" autocomplete="off"> 
			
		     
		 </div>      
	    </div>  --> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		<label for="" class="ml-2 font-weight-bold"> Reversal By</label>
		 <input  name="reverse_by" id="reverse_by" placeholder="" type="text" value="{{ucfirst($login_user->first_name)}}" readonly="readonly" class="form-control"> 
		   <input name="reverse_by" id="reverse_by" value="{{ $user_id }}" type="hidden" autocomplete="off">
		   <input class="form-control" name="jv_no" id="jv_no" value="{{ request()->route('jv_no') ? $get_data->id : ''}}" type="hidden" autocomplete="off"> 
			<input class="form-control" name="journal_date" id="journal_date" value="{{ request()->route('jv_no') ? $get_data->journal_date : ''}}" type="hidden" autocomplete="off" >
 
		 </div>      <!--position-relative form-group-->
      </div>
	
	  <div class="col-md-4">
		<div class="position-relative form-group">
		  
		<label for="" class="ml-2 font-weight-bold">Reason <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input  name="remark" id="remark" placeholder="" type="text" value="" class="form-control" required> 
             <input class="form-control" name="start_date" id="start_date" value="{{isset($financial_year->start_date) ? $financial_year->start_date : ''}}" type="hidden" autocomplete="off"> 			
		   <input class="form-control" name="end_date" id="end_date" value=" {{isset($financial_year->end_date) ? $financial_year->end_date : ''}}" type="hidden" autocomplete="off"> 			
		   <input class="form-control" name="financial_book" id="financial_book" value=" {{isset($financial_year->financial_book) ? $financial_year->financial_book : ''}}" type="hidden" autocomplete="off"> 			
		
		 </div>      <!--position-relative form-group-->
       </div>
	</div>
	@if(request()->route('jv_no'))
      	<section>

	    <!--for return order-->		
          @php
		  $k='';
		  @endphp	
			 
	 <div class="panel panel-footer" >	
	   <table class="table table-bordered" id="myTable">
		<thead>
		 <tr>
		 <th style="min-width:300px; text-align: left;">Gl Code</th>
	       <th style="min-width: 200px; text-align: left;">Reference</th>
		   <th style="min-width: 210px; text-align: left;">Cost Center</th> 
		   <th style="min-width: 200px; text-align: right;">Debit</th>     
		   <th style="min-width: 200px; text-align: right;">Credit</th>
		        
		 </tr>
		</thead>
							
		<tbody id="dynmic_row">
		

		@foreach($get_data_details as $key => $details)
		 <tr id="row_{{$key}}">
		  
           <td style="width: 30%; text-align:left;" id="mitem_1" > 
		   <label style="text-align:left;" class="lprice font-weight-bold ml-2" id="orderlprice_{{$key}}" for="comment">{{$details->gl_code}} - {{$details->gl_name}} 
		   </label>
		   <input class="form-control" name="gl_id[]" id="gl_id" value="{{$details->gl_id}}" type="hidden" autocomplete="off"> 
			</td>
		    <td id="uitem_1" style="width: 15%; text-align:left;">
			<label style="text-align:left;" class="lprice font-weight-bold ml-2" id="orderlprice_{{$key}}" for="comment"> {{$details->post_reference}}
				 </label>
				 <input class="form-control" name="post_reference[]" id="post_reference" value="{{$details->post_reference}}" type="hidden" autocomplete="off"> 
			</td> 

			<td id="qitem_1" style="width: 15%; text-align:left;">
			   <label style="text-align:left;" class="lprice font-weight-bold ml-2" id="orderlprice_{{$key}}" for="comment">{{$details->cost_center_name}}
				 </label>
				 <input class="form-control" name="cost_center_id[]" id="cost_center_id" value="{{$details->cost_center_id}}" type="hidden" autocomplete="off"> 
			</td> 

           <td id="pitem_1" style="text-align:right;">
		   <label style="text-align:right;" class="lprice font-weight-bold ml-2" id="orderlprice_{{$key}}" for="comment">{{number_format($details->credit,2)}}
				 </label>
				 <input class="form-control" name="debit[]" id="debit" value="{{$details->credit}}" type="hidden" autocomplete="off"> 
            </td> 
			<td id="titem_1" style="text-align:right;">
			
			<label style="text-align:right;" class="lprice font-weight-bold ml-2" id="orderlprice_{{$key}}" for="comment">{{number_format($details->debit,2)}}
				 </label>
				 <input class="form-control" name="credit[]" id="credit" value="{{$details->debit}}" type="hidden" autocomplete="off"> 
			</td> 
		  
		 
		 
	 	 </tr>
						
		 @php
		 $k=$key;
	     @endphp
		 @endforeach
		    <input value="{{$k}}" id="inc1" type="hidden" name="" class="form-control" autocomplete="off">
		    
		</tbody>
	   </table>
	
      </div>     <!--panel panel-footer-->
	 </section>
     
	    <input  autocomplete="off" value="{{$get_data->total_cr}}" id="debit_totali" type="hidden" name="debit_totali" class="form-control ">
		<input  autocomplete="off" value="{{$get_data->total_dr}}" id="credit_totali" type="hidden" name="credit_totali" class="form-control ">
		<input value="{{request()->route('id')}}" id="updated_id" type="hidden" name="updated_id" class="form-control" autocomplete="off">	
		<br>
	
	
	 <div class="full-width-box">	
	  <table class="table  table-bordered float-right auto-width-table">
		  @php
				  $space=" ";
				  @endphp
	   <tr>
		  <td class="bg-faded">
		  <strong class="float-left">Total Debit:{{$space}} ({{$get_data->currency_notation}} )</strong></td>
		  <td class="font-weight-bold ml-1"  class="bg-white font-weight-bold"> 
			  
			  <span class="font-weight-bold ml-1 float-right"  id="debit_total">{{number_format($get_data->total_cr,2)}}</span></td>
	   </tr>  
	   <tr>
		  <td class="bg-faded">
		  <strong class="float-left">Total Credit:{{$space}}({{$get_data->currency_notation}})</strong></td>
		  <td class="font-weight-bold ml-1"  class="bg-white font-weight-bold">  
			   
			  <span class="font-weight-bold ml-1 float-right "  id="credit_total">{{number_format($get_data->total_dr,2)}}</span></td>
	   </tr>
	   </table>
	   </div>
	   
	    	<div class="full-width-box text-center">		
		    <button id="submit" class="mt-3 btn btn-primary btn-lg btnsubmit" name="btnsubmit">save</button> 
			<a href="{{route('finance_journal_entry_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>
	   @endif 
	  </form>
	  </div>     <!--card-body-->
    </div>     <!--main-card mb-3 card-->
   </div>    <!--tab-pane tabs-animation fade show active-->
  </div>    <!--tab-content-->
 </div> 
 

  @include('theme_layout/footer')
<script>
var jq = $.noConflict();
	function checkForm(form)
			{ 

				 var start_date=jq('#start_date').val();
				 var end_date=jq('#end_date').val();
				 var debit_totali=jq('#debit_totali').val();
				 var credit_totali=jq('#credit_totali').val();
				 var journal_date=jq('#journal_date').val();
				 var financial_book=jq('#financial_book').val();

	               
if(journal_date>=start_date && journal_date<=end_date)
{
 
	if(financial_book==1){

		if(debit_totali==credit_totali){
		return true;
	   
	  }else{

			Swal.fire({
				icon: 'error',
				title: 'Debit & Credit should be the same',
				})
			return false;

		}

	}else{
		Swal.fire({
			icon: 'error',
			title: ' The Financial Book For This Year is Closed',
			})
		return false;

	}
	
}else{

	 Swal.fire({
			icon: 'error',
			title: 'The Date is not under the financial year',
			})

	return false;

} 
			}
function checkForm(form)
			{  
				  var journal_date=jq('#journal_date').val();
				  var return_jv_date=jq('#return_jv_date').val();
				 
		if(journal_date <= return_jv_date){
		return true;
	   
	  }else{

			Swal.fire({
				icon: 'error',
				title: 'Reversal date not sposed to lesser than lournal date',
				})
			return false;

		} 
}
  

	   jq(document).ready(function(){
			 jq("#back").click(function(){
				   window.history.back();
			   }) 
			   <!--Trading Center-->
		$('#jv_no').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('.get_cost_center').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

	
		});
		function myFunction() {
      var outstanding1=jq('#return_jv_date').val();
      var paid_now1=jq('#journal_date').val();
	 alert()
	   if((paid_now1) < (outstanding1))
		 {
			 Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Enter Amount Greater Than Outstanding!',
				})
		    
	       document.getElementById("submit").disabled = true;
		 }
		 else
		 {
		  document.getElementById("submit").disabled = false;
	     }
        }
		
	
		$('#jv_no').change(function(){
           var jv_no = $('#jv_no').val();
		   var return_jv_date = jq('#return_jv_date').val();
	
		    location.replace("{{ URL('reversal_entry/') }}"+"/"+jv_no+'/'+return_jv_date); 
	
			
        });
</script>	

