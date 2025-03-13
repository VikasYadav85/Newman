@include('theme_layout/header')
@include('theme_layout/nav')
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  <div>Aeging Report </div>
	</div>      <!--page-title-heading-->
                              
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 	 
	  <div class="form-group row"> 	
		<div class="col-md-4"> 
		 <div class="position-relative form-group ">
		   <label class="font-weight-bold ml-2">Customer<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <select class="form-control" name="customer_name" id="customer_id">
			    <option value=""></option>
			    <option value="{{$customer->pluck('id')->implode(',')}}">Select All</option> 
			   @foreach($customer as $customer_data)
			    <option value="{{$customer_data->id}}">{{$customer_data->customer_code}} - {{$customer_data->customer_name}}</option>
               @endforeach
			 </select>
		 </div>       <!--position-relative form-group-->
        </div>      <!--app-main__inner-->
 
	   </div>       
			  
		 <div class="full-width-box text-center">		
			 <button id="submit" class="mt-3 btn btn-primary btn-lg btnsubmit" name="btnsubmit">Filter</button> 
			 <a href="{{route('aeging1to90_report_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
         </div>  
		 
		 <form action="{{route('get_aeging1to90_report_export_data')}}" method="post"> 
		  {{ csrf_field() }}
		   <input autocomplete="off" name="customer1" id="customer1" value="" type="hidden">
		   <button id="export" style="display:none; float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg">
		     Export XLS</button>
		  
        </form>  
		<br>
 
		 <div id="container">  </div>
      
	  </div>      <!--card-body-->
     </div>      <!--main-card mb-3 card-->
    </div>      <!--tab-pane tabs-animation fade show active-->
   </div>      <!--tab-content-->
  </div>      <!--app-main__inner-->

@include('theme_layout/footer')
				
<script>

  var jq = $.noConflict();
  jq(document).ready(function(){
     $('#customer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
      
			jq("#submit").click(function() {
				var customer = $('#customer_id').val();
				jq('#customer1').val(customer);
				if(customer)
				 {
					get_report_aeging1to90_data(customer);
			    }else{
					Swal.fire({
			 
						icon: 'warning',
						title: 'Select Required Field',
						showConfirmButton: true,
						timer: 4000
					});
				 }
		    });

		function get_report_aeging1to90_data(customer) {
			var csrfToken = jq('meta[name="csrf-token"]').attr('content');
			jq.ajax({
				url: "{{ url('get_report_aeging1to90_data') }}",
				type: "POST",
				data: { 
				customer: customer,
				_token: csrfToken 
				},
				success: function(response) {
					$('#container').html(response.html);
					var no_data = jq('#no_data').text();
					if (no_data)
						jq('#export').hide();
					else
						jq('#export').show();
				}
			});
		}
  
  });
</script>
       




                

