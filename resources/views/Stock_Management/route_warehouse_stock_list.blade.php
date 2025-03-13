@include('theme_layout/header')
@include('theme_layout/nav')
 
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
       <div>Route Warehouse Stock List </div>
    </div>     <!--page-title-heading-->
       
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->

   </div>        <!--page-title-wrapper-->
  </div>       <!--app-page-title-->            
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"> 
	    @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
        @elseif(Session::has('alertMessage'))
		 <input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		@endif 
 
	   <div class="form-group row"> 
	      
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="asset_c" class="ml-2 font-weight-bold">Route</label>
		   <select class="form-control" name="route" id="route_id" required>
			<option value=""></option>
			  @foreach($get_data as $data) 
			   <option value="{{$data->id}}">{{$data->route_code}} - {{$data->route_name}}</option>
			  @endforeach
		   </select>
		 </div>
		</div>
       </div>    
        
	  <div class="full-width-box text-center">
		<button id="filter" class="mt-3 btn btn-primary btn-lg">Filter</button>
		<a href="{{route('route_warehouse_stock_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>  
	  </div>

	  <br><br> 
        <div class="full-width-box text-center mt-3 mb-3">
         <div class="col-md-12 text-right"> 
            <button id="submitdd" class="mt-3 btn btn-primary btn-lg" style="display:none;">PDF</button>
         </div>
        </div>	  
  
      <div id="report_data">
      </div>

	 </div>  
	 <!--card-body--> 
	 
	</div>      <!--main-card mb-3 card--> 
	</div>      <!--main-card mb-3 card--> 
   </div>      <!--tab-pane tabs-animation fade show active--> 
  </div>     <!--tab-content--> 
 </div>     <!--app-main__inner--> 
 </div>     <!--app-main__inner-->     

@include('theme_layout/footer') 
 
<script>
 
   var jq = $.noConflict();
	
   jq(document).ready(function(){
    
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

		$('#route_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 
		jq("#submitdd").click(function(){ 
           var route = jq('#route_id').val();
        
         get_route_warehouse_stock_pdf(route);
      });

    
      function get_route_warehouse_stock_pdf(route) 
       {
      
          jq.ajax({
            url: "{{ URL('get_route_warehouse_stock_pdf/') }}"+"/"+route,      
            type:"GET",
			xhrFields: {
                responseType: 'blob'
            },
            success: function(response){
                var blob = new Blob([response]);
                var link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = "route_warehouse_stock_pdf.pdf";
                link.click();
            },   
          });
       }

	   jq("#filter").click(function(){ 
           var route = jq('#route_id').val();
           get_route_warehouse_stock_pdf_list(route);
      });

    
      function get_route_warehouse_stock_pdf_list(route) 
       {
      
          jq.ajax({
            url: "{{ URL('get_route_warehouse_stock_pdf_list/') }}"+"/"+route,      
            type:"GET",
             success: function(response){
				   $('#submitdd').show();
                  $('#report_data').html(response)
              },  
          });
       }

 });
   		
</script>	
 


    

	

