@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Cost Collector

	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('cost_collector_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	<div class="card-body">  
	 <form id="closeForm_save">
	   {{ csrf_field() }}

	 <div class="form-group row">
	  <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" >Production Order </label>
				<select class="form-control" name="production_order" id="production_order" >
					<option value=""></option>
					@foreach($production as $production_data)
					<option value="{{$production_data->id}}">{{$production_data->production_order}}</option>
					@endforeach
                </select>
		   </div>     <!--position-relative form-group-->    
	   </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" >Production Date</label>
		    	<input autocomplete="off"  type="date" id="production_date" name="production_date" class="form-control" value="" readonly>
		   </div>     <!--position-relative form-group-->    
	   </div>

	   <div class="col-md-4"> 
		   <div class="position-relative form-group ">
		      <label class="font-weight-bold ml-2" >Material </label>
			  <input autocomplete="off"  type="text" id="material_id" name="material_id" class="form-control" value="" readonly>
 
	    	</div>       <!--position-relative form-group-->
		</div>
		 
	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" >Routing </label>
				<select class="mb-2 form-control " name="routing_id" id="routing_id" >  
				<option value=""></option>
					@foreach($routing as $routing_data)
					<option value="{{$routing_data->id}}">{{$routing_data->routing_code}} - {{$routing_data->routing_name}}</option>
					@endforeach
				</select>
		   </div>     <!--position-relative form-group-->    
	   </div>
 
 </div> 
     
	<div class="panel panel-footer" style="width: 100%;">
	 <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">	
       <table class="table table-bordered" id="myTable" style="width:100%; overflow-x: auto; ">
        <thead>
         <tr> 
		   <th style="width:14%; text-align: center;">Operation</th>
		   <th style="width: 60%; text-align: center;">Overhead </th>
		   <th  style="width:12%;"id="qty">Quantity</th>
		   <th style="width: 10%; text-align: center;">Price</th>  
		   <th style="min-width: 120px; ">Total</th>    
		 </tr>
	   </thead>
 
	   <tbody id="dynmic_row">
		 <tr>   
			
		 </tr>
	   </tbody>
	   </table>
	 
	   <div class="full-width-box">
    
	   <table class="table  table-bordered float-right auto-width-table">
   
		@php
		$space=" ";
		@endphp
			<tr>
				<td  class="bg-faded">
				<strong class="float-left">Total Amount:{{$space}}</strong>
				</td>
				<td id="" class="font-weight-bold">  
				<span  class="font-weight-bold ml-1 float-right" id="footer_total">0.00</span>
				<input autocomplete="off" value="" id="footer_totali" type="hidden" name="footer_totali" class="form-control">

				</td> 
			</tr>
         </table>
	   </div>
     </div> 
		     
	      <div class="full-width-box text-center">
			 <button id="submit12" name="btnsubmit" class="mt-3 btn btn-primary btn-lg ">Save</button> 
			 <a href="{{route('cost_collector_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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
     jq('#production_order').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     jq('#material_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
     jq('#routing_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
    

	 jq('#production_order').on('change',function(){
         var production_order=jq('#production_order').val();
		 get_production_details_data(production_order);
	 });
 
	 jq('#routing_id').on('change',function(){
         var routing_id=jq('#routing_id').val();
		 get_routing_details_data(routing_id);
		 
	 });

	   function get_production_details_data(production_order)
	    {

			jq.ajax({
				url:"{{URL('get_production_details_data/')}}"+"/"+production_order,
				type:"GET",
				success:function(response){
					jq('#production_date').val(response.production_date);
					jq('#material_id').val(response.material_code +' - '+ response.material_name);
				}
			})
	    }
 
		function get_routing_details_data(routing_id)
	    {

			jq.ajax({
				url:"{{URL('get_routing_details_data/')}}"+"/"+routing_id,
				type:"GET",
				success:function(response){
					     
						var data = jQuery.parseJSON(response);
						jq('#dynmic_row').html(data.html);
				}
			})
	    }

		jq('tbody').delegate('.quantity,.price','keyup',function(){
			var tr=jq(this).parent().parent();
			var quantity=tr.find('.quantity').val();
            var price=tr.find('.price').val();
			var total=(quantity*price);

			var total_value1 = total.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 }
					);

            tr.find('.ltotal').text(total_value1);
            tr.find('.total').val(total);
 
			calculate();
        });


		function calculate(){
			 
			var footer_total=0;

			<!-- total calculation-->
            setTimeout(function(){
                        
                  jq('.total').each(function() {
						var total=jq(this).val()-0;
						footer_total+=total;

                     });

                   var footer_total_value = footer_total.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                    );
					 
                   document.getElementById("footer_total").innerHTML  = footer_total_value;
				   document.getElementById("footer_totali").value = footer_total;
               }, 200);
			}

 
    });
                      
</script> 

<script>
     var jq = $.noConflict();

jq(document).ready(function () {
    jq('#submit12').on('click', function (e) {
        e.preventDefault(); // Prevent default form submission

        let formData = new FormData(jq('#closeForm_save')[0]);

        jq.ajax({
            url: "{{ url('cost_collector_save') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.status == true) {
                    Swal.fire({
                        icon: 'success',
                        title: '' + response.message,
                        showConfirmButton: false,
                        timer: 1000
                    });

                    setTimeout(function(){
                        location.replace("{{ url('cost_collector_list') }}");
                    }, 1000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: '' + response.message,
                        showCancelButton: false,
                        confirmButtonText: 'Ok'
                    });
                }
            },
            error: function (error) {
                console.error('Error:', error);
            }
        });
    });
});



	</script>
 