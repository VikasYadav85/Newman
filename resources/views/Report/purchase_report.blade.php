@include('theme_layout/header')
@include('theme_layout/nav')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div> Purchase Report </div>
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
	 
	 <!-- <form class=""> -->
		 
	  <div class="form-group row"> 	
		<div class="col-md-4"> 
		 <div class="position-relative form-group ">
		   <label class="font-weight-bold ml-2">From Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <input type="date" class="form-control" name="from_date" id="from_date">
		 </div>       <!--position-relative form-group-->
         </div>      <!--app-main__inner-->

		 <div class="col-md-4"> 
		 <div class="position-relative form-group ">
		   <label class="font-weight-bold ml-2">To Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    <input type="date" class="form-control" name="to_date" id="to_date">
			 
		 </div>       <!--position-relative form-group-->
         </div>      <!--app-main__inner-->

		 <div class="col-md-4"> 
		 <div class="position-relative form-group ">
		   <label class="font-weight-bold ml-2">Material Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <select class="form-control" name="material_type" id="material_type">
			   <option value=""></option>
			   @foreach($customer as $customer_data)
			     <option value="{{$customer_data->id}}">{{$customer_data->type_code}} - {{$customer_data->type}}</option>
               @endforeach
			 </select>
		 </div>       <!--position-relative form-group-->
         </div>      <!--app-main__inner-->

		 <div class="col-md-4"> 
		 <div class="position-relative form-group ">
		   <label class="font-weight-bold ml-2">Material<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <select class="form-control" name="material_name" id="material_id">
			  
			 </select>
		 </div>       <!--position-relative form-group-->
         </div>      <!--app-main__inner-->

		</div>       
			 
			 
		 <div class="full-width-box text-center">		
			 <button id="submit" class="mt-3 btn btn-primary btn-lg btnsubmit" name="btnsubmit">Filter</button> 
			 <a href="{{route('purchase_report_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
         </div>  
		 
		 <form id="" class="" action="{{route('get_purchase_report_export')}}" method="post"> 
			{{ csrf_field() }}
			<input autocomplete="off" name="material_id1" id="material_id1" value="" type="hidden">
			<input autocomplete="off" name="from_date1" id="from_date1" value="" type="hidden">
			<input autocomplete="off" name="to_date1" id="to_date1" value="" type="hidden">
			 
			<button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		  
        </form>
		<br>
 
		 <div id="container"></div>
      
	  </div>      <!--card-body-->
     </div>      <!--main-card mb-3 card-->
    </div>      <!--tab-pane tabs-animation fade show active-->
   </div>      <!--tab-content-->
  </div>      <!--app-main__inner-->

@include('theme_layout/footer')
				
<script>

  var jq = $.noConflict();
  jq(document).ready(function(){
     $('#material_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#material_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
      
	 $('#material_type').on('change',function(){
				var material_type = $('#material_type').val();
				get_report_material_data(material_type);
        
	   });
	  
	   function get_report_material_data(material_type)
	    {
			jq.ajax({
                url:"{{URL('get_report_material_data')}}"+"/"+material_type,
				type:"GET",
				success:function(response)
				 {
					jq('#material_id').html(response);
					$('#material_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
					$('#material_id')[0].sumo.reload();  
				 }
			  });
		}
			jq("#submit").click(function() {
				var material_type = $('#material_type').val();
				var material_id = $('#material_id').val();
				var from_date = $('#from_date').val();
				var to_date = $('#to_date').val();
				jq('#material_id1').val(material_id);
				jq('#material_type1').val(material_type);
				jq('#from_date1').val(from_date);
				jq('#to_date1').val(to_date);

				if(material_id && material_type && from_date && to_date)
				 {
					get_report_purchase_data(material_id,material_type,from_date,to_date);
                 }else{
					Swal.fire({
			 
						icon: 'warning',
						title: 'Select Required Field',
						showConfirmButton: true,
						timer: 3000
					});
				 }
		    });

		function get_report_purchase_data(material_id,material_type,from_date,to_date) {
			var csrfToken = jq('meta[name="csrf-token"]').attr('content');
			jq.ajax({
				url: "{{ url('get_report_purchase_data') }}",
				type: "POST",
				data: { 
					material_id: material_id,
					material_type: material_type,
					from_date: from_date,
					to_date: to_date,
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
       




                

