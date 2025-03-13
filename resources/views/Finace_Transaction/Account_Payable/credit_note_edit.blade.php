@include('theme_layout/header')
@include('theme_layout/nav')


<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
     <div>  
	        {{ request()->route('id') ? 'Edit ' : 'Add '}} Credit Note (Vendor)
     </div>
    </div> <!-- end page title heading -->
           
    <div class="page-title-actions">
     <div class="d-inline-block dropdown">
	   <a href="{{route('finance_credit_note_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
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
	  <form id="material_form" class="" action="{{ route('credit_note_store') }}" method="post" onsubmit="return checkForm(this);">
			{{ csrf_field() }}

		<div class="form-group row"> 
	   <div class="col-md-4">
		<div class="position-relative form-group">
		 
		  <label for="" class="ml-2 font-weight-bold">CN No. </label>
		   <input maxlength="10" name="credit_code" id="credit_code" placeholder="" type="text" value="{{ $get_data->credit_code}}" readonly="readonly" class="form-control" >
		</div>		      <!--position-relative form-group-->									
	   </div>
	   	      <!--col-md-6-->										
		<div class="col-md-4">
		 <div class="position-relative form-group ">
		 
			<label class="font-weight-bold ml-2" for="salesman" class="">CN Date</label>
		  
			<input class="form-control" name="credit_date" id="credit_date" value="{{ $get_data->credit_date}}" type="date" autocomplete="off"> 
			
		     
		 </div>      <!--position-relative form-group-->
	    </div>  

		<div class="col-md-4">  
			<div class="position-relative form-group ">		   		  
			<label class="font-weight-bold ml-2" for="account_division" class="">Account Division<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				
				<select  class="mb-6 form-control" name="account_division" id="account_division" required disable> 
				<option> </option>

				@if(request()->route('id'))
				<option {{ $get_data->account_division == '1' ? 'selected' : ''  }} value="1"> Manufacturing </option>
				<option {{ $get_data->account_division == '2' ? 'selected' : ''  }} value="2"> Export </option>
               @else
			     <option  value="1"> Manufacturing </option>
				 <option  value="2"> Export </option>				
				@endif  
			</select>				
			</div>
			</div> 
			 
	   <div class="col-md-4">
		<div class="position-relative form-group">
		  
		<label for="" class="ml-2 font-weight-bold">Entered By</label>
		 
		   <input  name="entered_by" id="entered_by" placeholder="" type="text" value="{{ucfirst($get_data->first_name)}}" readonly="readonly" class="form-control"> 
		   <input name="entered_by" id="entered_by" value="{{ $user_id }}" type="hidden" autocomplete="off">
		  
	    </div>      <!--position-relative form-group-->
       </div>
	
	  <div class="col-md-8">
		<div class="position-relative form-group">
		  
		<label for="" class="ml-2 font-weight-bold">Remark</label>
		  <input  name="remark" id="remark" placeholder="" type="text" value="{{$get_data->remark}}" class="form-control" required> 
           <input class="form-control" name="start_date" id="start_date" value="{{$financial_year->start_date}}" type="hidden" autocomplete="off"> 			
		   <input class="form-control" name="end_date" id="end_date" value="{{$financial_year->end_date}}" type="hidden" autocomplete="off"> 
		   <input class="form-control" name="financial_book" id="financial_book" value="{{$financial_year->financial_book}}" type="hidden" autocomplete="off"> 			

		 </div>      <!--position-relative form-group-->
       </div>
	   </div>      <!--form-group row-->  
	    
      	<section>

	    <!--for return order-->		
          @php
		  $k='';
		  @endphp	
			 
	 <div class="panel panel-footer">	
	   <table class="table table-bordered" id="myTable">
		<thead>
		 <tr>
		 <th style="min-width:300px; text-align: center;">   Gl Code </th>
	       <th style="min-width: 180px; text-align: center;">Reference</th>
		   <th style="min-width: 180px; text-align: center;">Cost Center</th> 
		   <th style="min-width: 180px; text-align: center;">Debit</th>     
		   <th style="min-width: 180px; text-align: center;">Credit</th>
		   <th  style=""></th>        
		 </tr>
		</thead>
							
		<tbody id="dynmic_row">
		@foreach($get_data_details as $key => $details)
		 <tr id="row_{{$key}}">
		  
           <td style="width: 30%;" id="mitem_1" > 
			 <select type="text" placeholder="{{$key}}" id="get_gl_code_{{$key}}" name="gl_name[]" class="form-control get_gl_code" required>
			 <option value=""></option>
			 @foreach($glmaster as $glmaster1)
			
			 <option {{$details->gl_id == $glmaster1->id ? 'selected' : ''}} value ="{{$glmaster1->id}}">{{$glmaster1->gl_code}} - {{$glmaster1->gl_name}}</option>
			 @endforeach
			 </select> 
			</td>
		    <td id="uitem_1" style="width: 15%;">
		    	<input autocomplete="off" id="post_reference_{{$key}}" type="text"  name="post_reference[]" value="{{ucfirst($details->post_reference)}}" class="form-control">
			</td> 

			<td id="qitem_1" style="width: 15%;">
			<select type="text" id="cost_center_{{$key}}" name="cost_center[]" class="form-control get_cost_center" required>
			<option value=""></option>
				@foreach($cost_center as $cost_center1)
				 <option  {{$details->cost_center_id==$cost_center1->id ? 'selected' : ''}} value ="{{$cost_center1->id}}">{{$cost_center1->cost_center_name}}</option>
				@endforeach
			 </select> 
			</td> 

           <td id="pitem_1">
			  <input {{$details->debit<1 ? 'readonly':''}} autocomplete="off" value="{{$details->debit<1 ? '': $details->debit}}"  id="debit_{{$key}}" type="text" name="debit[]" class="form-control debit" onkeypress='return event.charCode >= 48 && event.charCode <= 57'>
            </td> 
			<td id="titem_1">
			
			 <input {{$details->credit<1 ? 'readonly':''}} autocomplete="off" value="{{$details->credit<1 ? '': $details->credit}}"  id="credit_{{$key}}" type="text" name="credit[]" class="form-control credit" onkeypress='return event.charCode >= 48 && event.charCode <= 57'> 
			</td> 
		  
		  <td>
			<button type="button" class="btn btn-danger font-weight-bold" onclick="deleteRow(this,{{$key}})">
			<i class="fa fa-trash" aria-hidden="true"></i>
			</button>
		  </td>
		 </tr>
	 	 </tr>
						
		 @php
		 $k=$key;
	     @endphp
		 @endforeach
		    <input value="{{$k}}" id="inc1" type="hidden" name="" class="form-control" autocomplete="off">
		    
		</tbody>
	   </table>
				 
		<td>
		 <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
		 <i class="fa fa-plus  text-white " aria-hidden="true" ></i> 
		  ADD
		 </button>
		</td>
      </div>     <!--panel panel-footer-->
	  
			 <!-- hidden fielde-->
      </section>
       
	    <input  autocomplete="off" value="{{$get_data->total_dr}}" id="debit_totali" type="hidden" name="debit_totali" class="form-control ">
		<input  autocomplete="off" value="{{$get_data->total_cr}}" id="credit_totali" type="hidden" name="credit_totali" class="form-control ">
		<input value="{{request()->route('id')}}" id="updated_id" type="hidden" name="updated_id" class="form-control" autocomplete="off">	
		<br>
	
	 <div class="full-width-box">	
	  <table class="table  table-bordered float-right auto-width-table">
		  @php
				  $space=" ";
				  @endphp
	   <tr>
		  <td class="bg-faded">
		  <strong>Total Debit:</strong></td>
		  <td class="font-weight-bold ml-1"  class="bg-white font-weight-bold"> {{$space}} 
			  {{$get_data->currency_notation}} 
			  <span class="font-weight-bold ml-1 "  id="debit_total">{{number_format($get_data->total_dr,2)}}</span></td>
	   </tr>  
	   <tr>
		  <td class="bg-faded">
		  <strong>Total Credit:</strong></td>
		  <td class="font-weight-bold ml-1"  class="bg-white font-weight-bold"> {{$space}} 
			  {{$get_data->currency_notation}} 
			  <span class="font-weight-bold ml-1 "  id="credit_total">{{number_format($get_data->total_cr,2)}}</span></td>
	   </tr>
	   </table>
	   </div>
	   
	    	<div class="full-width-box text-center">		
		    <button id="submit" class="mt-3 btn btn-primary btn-lg btnsubmit" name="btnsubmit">Update</button> 
			<a href="{{route('finance_journal_entry_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>
	  </form>
     </div>     <!--card-body-->
    </div>     <!--main-card mb-3 card-->
   </div>    <!--tab-pane tabs-animation fade show active-->
  </div>    <!--tab-content-->
 </div>     <!--app-main__inner-->
                
    @include('theme_layout/footer')

<script>
var jq = $.noConflict();
$(".btnsubmit").click(function(){

var cost_center=jq('#cost_center_1').val();

if(cost_center == ''){
	
	Swal.fire({

icon: 'error',
title: 'Please select cost center!',
showConfirmButton: false,

timer: 2000
	})
}


var gl_code=jq('#get_gl_code_1').val();

if(gl_code == ''){
	
	Swal.fire({
   
  icon: 'error',
  title: 'Please select gl code!',
  showConfirmButton: false,

  timer: 2000
	})
}


});
function checkForm(form)
			{ 
				 var start_date=jq('#start_date').val();
				 var end_date=jq('#end_date').val();
				 var debit_totali=jq('#debit_totali').val();
				 var credit_totali=jq('#credit_totali').val();
				 var credit_date=jq('#credit_date').val();
				 var financial_book=jq('#financial_book').val();

	           /*     alert(start_date+' , '+end_date+' , '+credit_date+' , '+financial_book) */
						if(credit_date>=start_date && credit_date<=end_date)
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
	   jq(document).ready(function(){
			 jq("#back").click(function(){
				   window.history.back();
			   }) 
			   <!--Trading Center-->
		$('.get_gl_code').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('.get_cost_center').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

		$('#account_division').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});    

	
		 $('#account_division').change(function(){
            var ac_divisions = $(this).val();              

				get_gl_division_vendor_credt(ac_divisions);
        });

        // Trigger the change event handler on page load
       
	
		});

			
		function get_gl_division_vendor_credt(ac_divisions){
			   jq.ajax({
						url: "{{ URL('get_gl_division_vendor_credt') }}"+'/'+ac_divisions,
						type:"GET",

						 success:function(respons){
						  if(respons)
							{
								jq('#get_gl_code_0').html(respons);
								$('#get_gl_code_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
								$('#get_gl_code_0')[0].sumo.reload(); 
							}
		                 }
		              });
	    	   }
		<!--row calculation-->
		jq('tbody').delegate('.debit,.credit','keyup',function(){
			
		var tr=jq(this).parent().parent();
		var debit=tr.find('.debit').val();
		var credit=tr.find('.credit').val();
	     if(debit!=''){
			tr.find('.credit').prop('readonly', true);
		 }else{
			tr.find('.credit').prop('readonly', false);
		 }

		 if(credit!=''){
			tr.find('.debit').prop('readonly', true);
		 }else{
			tr.find('.debit').prop('readonly', false);
		 }
		   calculate(); 
		});

	

		 function calculate(){
			 var fcredit=0;
			 var fdebit=0;
	
        <!-- total calculation-->
        setTimeout(function(){
                jq('.credit').each(function() {
                  var total=jq(this).val()-0;
			      fcredit+=total;
			 
                     });
                  var total_value = fcredit.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                    );
                   document.getElementById("credit_total").innerHTML  = total_value;
				   document.getElementById("credit_totali").value = fcredit;
                   
               }, 200);

			   <!-- total calculation-->
             setTimeout(function(){
                jq('.debit').each(function() {
                  var total=jq(this).val()-0;
			      fdebit+=total;
			 
                     });
                  var total_value = fdebit.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                    );
                   document.getElementById("debit_total").innerHTML  = total_value;
				   document.getElementById("debit_totali").value = fdebit;
                   
               }, 200);
    } 

<!-- reset value-->
<!--total calculation-->
<!--end calculation -->
<!--add row -->inc1
        var i=jq('#inc1').val();
		jq('.addRow').on('click',function(){
		i++;
		addRow(i);
		});

		$('#get_gl_code_1').change(function(){
            var element = $(this).find('option:selected'); 
	    	var gl_name = element.attr("gl_name");
			$('#glname_1').text(gl_name);
		/* reset_value1(i);
		calculate();  */

        });
		
		function addRow(value){
		
		var tr='<tr id="row_'+value+'">'+
		'<td style="width: 30%;" id="mitem_'+value+'" ><select type="text" id="get_gl_code_'+value+'" name="gl_name[]" class="form-control get_gl_code" required><option value=""></option> </select></td>'+

        '<td id="uitem_'+value+'" style="width: 15%;"><input autocomplete="off" id="post_reference_'+value+'" type="text"  name="post_reference[]" value="" class="form-control"></td> '+

		'<td id="qitem_'+value+'" style="width: 15%;"><select type="text" id="cost_center_'+value+'" name="cost_center[]" class="form-control get_cost_center" required><option value=""></option> </select> </td> '+

        '<td id="pitem_'+value+'"><input autocomplete="off" value=""  id="debit_'+value+'" type="text" name="debit[]" class="form-control debit" onkeypress="return event.charCode >= 48 && event.charCode <= 57"> </td> '+
        '<td id="titem_'+value+'"><input autocomplete="off" value=""  id="credit_'+value+'" type="text" name="credit[]" class="form-control credit" onkeypress="return event.charCode >= 48 && event.charCode <= 57"> </td>  '+

        '<td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
		jq('#dynmic_row').append(tr);
          
		const gl_credit_note=[];
		  var a=0;

		jq('.get_gl_code').each(function() {
                  gl_credit_note[a]=jq(this).val();
			      a++;
			 
                     });
 var ac_division = jq('#account_division').val();
		//alert(ac_division);
		get_gl(value,ac_division,gl_credit_note); 
		get_cost_center(value);

		$('#get_gl_code_'+value+'').change(function(){
			var element = $(this).find('option:selected'); 
	    	var gl_name = element.attr("gl_name");
			$('#glname_'+value+'').text(gl_name);
		
		});

		
		};
<!--end add row -->


 <!-- reseting Value-->
    	 function reset_value1(row){
			document.getElementById('price_'+row+'').value ='';
		
			document.getElementById('total_'+row+'').value ='';
		 
			document.getElementById('qty_'+row+'').value ='';
		   
		 
			<!--for lebel-->
			document.getElementById('lprice_'+row+'').innerHTML='';
		   
			document.getElementById('ltotal_'+row+'').innerHTML='';
				
		     }


<!-- get_gl -->
function get_gl(value,ac_division,gl_credit_note){
			   jq.ajax({
						url: "{{ URL('finance/get_gl_c') }}"+'/'+ac_division+'/'+gl_credit_note,
						type:"GET",

						 success:function(respons){
						  if(respons)
							{
								jq('#get_gl_code_'+value+'').html(respons);
								$('#get_gl_code_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
								$('#get_gl_code_'+value+'')[0].sumo.reload(); 
							}
		                 }
		              });
	    	   }
		 

	 <!--get_cost center-->
		function get_cost_center(value){
			
			  jq.ajax({
						url: "{{ URL('finance/get_cost_center') }}",
						type:"GET",

						 success:function(respons){
						
							if(respons)
							{
							jq('#cost_center_'+value+'').html(respons);
							$('#cost_center_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
							$('#cost_center_'+value+'')[0].sumo.reload(); 
							}
		                }
		             });
	    	   }

		
		<!-- Deleting row-->
		function deleteRow(r,row) {

		if(row==1){
			Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
		
		  }
		else{

		var i = r.parentNode.parentNode.rowIndex;
		document.getElementById("myTable").deleteRow(i);
		}
		  calculate();
		 
		}
</script>	

