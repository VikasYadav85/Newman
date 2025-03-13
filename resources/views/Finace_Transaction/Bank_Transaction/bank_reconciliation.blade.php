@include('theme_layout/header')
@include('theme_layout/nav')
	
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Bank Reconciliation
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
	 @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
	 @elseif(Session::has('alertMessage'))
		 <input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
	 @endif 
	 <form id="material_form" class="" action="{{ route('bank_reconciliation_store') }}" method="post" onsubmit="return checkForm(this);">
			{{ csrf_field() }}
			
	  <div class="form-group row"> 	
	   <div class="col-md-4"> 
		<div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="route" class="">Bank Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <select class="form-control" name="bank_name" id="bank_id">
                 <option ></option>
				 @foreach($bank as $bank_name)
				  <option value="{{$bank_name->id}}" gl_id="{{$bank_name->gl_id}}"> {{$bank_name->bank_code}} - {{$bank_name->bank_name}} </option>
                @endforeach
             </select>
		 </div>       <!--position-relative form-group-->
		</div>       
							   
		<div class="col-md-4">
		 <div class="position-relative form-group ">
		 
			<label class="font-weight-bold ml-2" for="salesman" class="">From Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  
			<input class="form-control" name="from_date" id="from_date" value="" type="date" autocomplete="off" required> 
			
		     
		 </div>      <!--position-relative form-group-->
	    </div> 

		<div class="col-md-4">
		 <div class="position-relative form-group ">
		 
			<label class="font-weight-bold ml-2" for="salesman" class="">To Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  
			<input class="form-control" name="to_date" id="to_date" value="" type="date" autocomplete="off" required> 
			
		     
		 </div>      <!--position-relative form-group-->
	    </div> 

        <div class="col-md-4">
		 <div class="position-relative form-group ">
		 	<label class="font-weight-bold ml-2" for="salesman" class="">Transaction<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <select class="form-control" name="transaction_name" id="transaction_id">
                 <option ></option>
                 <option value="debit">Debit</option>
                 <option value="credit">Credit</option>
             </select>
		 </div>      <!--position-relative form-group-->
	    </div>	
		
	   </div>      <!--form-group row-->
			 
						
	   <div class="mb-5" > 
		  <h5><p class="font-weight-bold float-right"></bold></p></h5>
	   </div>  
       <!--  add row -->
		<section> 
		<div class="panel panel-footer" >
       
		<div id="container">
        </div>
			
       </div>      <!--panel panel-footer-->
        </section>
 
      <!--  End add row -->	
    <br>
		 
	   <div class="full-width-box text-center">		
			@if(request()->route('id'))
			<button class="mt-3 btn btn-primary btn-lg btnsubmit" name="btnsubmit">Update</button> 
			@else 
			<button id="submit" class="mt-3 btn btn-primary btn-lg btnsubmit" name="btnsubmit">Save</button> 
			@endif
			<a href="{{route('bank_reconciliation_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>      <!--row-->
	 </form>
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->

@include('theme_layout/footer')
				
<script>

  var jq = $.noConflict();
  jq(document).ready(function(){
     $('#bank_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#transaction_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

	 $('#transaction_id').on('change',function(){
        var transaction=$(this).val();
		var gl_id = $('#bank_id option:selected').attr('gl_id');
	    var from_date=$('#from_date').val();
        var to_date=$('#to_date').val();
 
		get_all_transaction(transaction,gl_id,from_date,to_date);
	 });

	 function get_all_transaction(transaction,gl_id,from_date,to_date)
	  {
         jq.ajax({
			url:"{{('get_all_transaction')}}"+"/"+transaction+"/"+gl_id+"/"+from_date+"/"+to_date,
			type:'GET',
		    success:function(response){
				     var data = jQuery.parseJSON(response);
					 $('#container').html(data.html);
					 
					 $('.reconcile').on('change', function () {
						var total = 0;
						var overallTotal = 0;
						var checkbox = $(this);
						var isChecked = checkbox.is(':checked');
						var row = checkbox.closest('.row');  
  
						$("table > tbody > tr").each(function () {
							var $tr = $(this);
							var checkbox = $tr.find(".reconcile");
                            var isChecked = checkbox.prop('checked') ? 1 : 0;
                            $tr.find(".checkvalue").val(isChecked);

							var amount = parseFloat($tr.find(".amount1").val());
						  
							if (!isNaN(amount)) {
								var rowTotal = 0;

								if (isChecked == 1) {
									rowTotal = amount;
								} else {
									rowTotal = 0;
								}

								$tr.find(".gettotal").val(rowTotal);

								overallTotal += rowTotal;
							}
						 
						});
 
						$("#total").val(overallTotal);
						$("#debit_total").text(overallTotal.toLocaleString( undefined, 
                     { minimumFractionDigits: 2 }));
                    });

			}
		 })
	  }
 
	  @if(Session::has('successMessage'))
	   var toster=jq('#toster_id').val();
       if(toster!=''){
			Swal.fire({
				   
				  icon: 'success',
				  title: ''+toster,
				  showConfirmButton: false,
				  timer: 2000
				})
	      }
		  
		  {{ Session::forget('successMessage') }}
		  
		  @elseif(Session::has('alertMessage'))
			var toster=jq('#toster_id').val();
			if(toster != ''){
			Swal.fire({
			 
			icon: 'warning',
			title: ''+toster,
			showConfirmButton: false,
			timer: 4000
			})
			}
			{{ Session::forget('alertMessage') }}

		@endif 
		
  });
</script>
       




                

