@include('theme_layout/header')
@include('theme_layout/nav')
<meta name="csrf-token" content="{{ csrf_token() }}">
 <style>
		
	.loadering{
		position: absolute;
		top:0px;
		right:0px;
		width:100%;
		height:100%;
		background-color:#978e8e63;
		background-size:115px;
		background-repeat:no-repeat;
		background-position:center;
		z-index:10000000;
	}
 </style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div> Vendor Aging Report </div>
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
		   <label class="font-weight-bold ml-2">Vendor Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <select class="form-control" name="vender_type" id="vender_type">
			   <option value=""></option>
			   <option value="{{$supplier_type->pluck('id')->implode(',')}}">Select All</option> 
			   @foreach($supplier_type as $supplier_type_data)
			     <option value="{{$supplier_type_data->id}}">{{$supplier_type_data->supplier_type_code}} - {{$supplier_type_data->supplier_type_name}}</option>
               @endforeach
			 </select>
		 </div>       <!--position-relative form-group-->
         </div>      <!--app-main__inner-->

		 <div class="col-md-4"> 
		 <div class="position-relative form-group ">
		   <label class="font-weight-bold ml-2">Vendor Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <select class="form-control" name="vendor_name" id="vendor_id">
			   
			 </select>
		 </div>       <!--position-relative form-group-->
         </div>      <!--app-main__inner-->

		</div>       
			 
			 
		 <div class="full-width-box text-center">		
			 <button id="submit" class="mt-3 btn btn-primary btn-lg btnsubmit" name="btnsubmit">Filter</button> 
			 <a href="{{route('vendor_aeging_report')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
         </div>  
		 <img id="img" style="display:none; position: fixed;left: 825px; top: 318px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
		 <form id="" class="" action="{{route('get_vendor_aeging_report_export')}}" method="post"> 
			{{ csrf_field() }}
			<input autocomplete="off" name="vendor_id1" id="vendor_id1" value="" type="hidden">
			<input autocomplete="off" name="vender_type1" id="vender_type1" value="" type="hidden">
			 
			<button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		  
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
     $('#vender_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#vendor_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
      
		$("#vender_type").on('change',function(){
				var vender_type = $('#vender_type').val();
				get_supplier_aeging(vender_type);
               
		});

		function get_supplier_aeging(vender_type)
		 {
              jq.ajax({
                url:"{{URL('get_supplier_aeging')}}"+"/"+vender_type,
				type:"GET",
				success:function(response)
				 {
					jq('#vendor_id').html(response);
					$('#vendor_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
                  
				   $('#vendor_id')[0].sumo.reload();  
				 }
			  });
		 }

			jq("#submit").click(function() {
                   jq('#img').show();

				var vender_type = $('#vender_type').val();
				var vender_id = $('#vendor_id').val();
				jq('#vendor_id1').val(vender_id);
				jq('#vender_type1').val(vender_type);
				if(vender_type && vender_id)
				 {
				    get_report_vendor_aeging(vender_type,vender_id);
			    }else{
					Swal.fire({
			 
						icon: 'warning',
						title: 'Select Required Field',
						showConfirmButton: true,
						timer: 4000
					});
				 }
		    });

		function get_report_vendor_aeging(vender_type,vender_id) {
			var csrfToken = jq('meta[name="csrf-token"]').attr('content');
			jq.ajax({
				url: "{{ url('get_report_vendor_aeging') }}",
				type: "POST",
				data: { 
					vender_type: vender_type,
					vender_id: vender_id,
				_token: csrfToken 
				},
				success: function(response) {
					$('#container').html(response.html);
					var no_data = jq('#no_data').text();
					if (no_data){
						jq('#export').hide();
						jq('#img').show();
					}else{
						jq('#export').show();
						jq('#img').hide();
				}}
			});
		}
 
 
  });
</script>
       




                

