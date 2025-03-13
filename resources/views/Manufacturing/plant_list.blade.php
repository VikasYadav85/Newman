@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner"> 
 <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div>     
			Plant List 
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a  class="mt-3 btn btn-primary btn-lg text-white" href="{{route('add_plant')}}">  
	  <i  class="fa fa-plus fa-w-20 text-right">
	  </i> Add Plant</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div> 
  		
  <div class="main-card mb-3 card">
  
   <div class="card-body">
     @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
       @elseif(Session::has('alertMessage'))
			<input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">	
		  @endif 
 
	<div class="form-row"> 
	 <div class="col-md-4">
	  <div class="position-relative form-group ">
	   <label class="font-weight-bold" for="status" class="">Plant</label>
	    <select class="mb-2 form-control status1" name="plant" id="plant" required>  
		    <option value=""></option>
		      @foreach($plant as $plants)
	         <option value="{{$plants->id}}">{{$plants->plant_code}} - {{$plants->plant_name}}</option>
			  @endforeach
	      </select>
	  </div>       <!--position-relative form-group-->
	 </div>  
	  
	</div>        <!--form-row-->

	   <div class="form-row">
	     <div class="col-md-12 text-center">
		  <button id="submit" class="btn btn-primary mr-2 mb-2 block-element-btn-example">
                                                    Filter</button> 
		 <div id="filter_loder" style="display:none;width:70px;height:80px;border:0px solid black;position:absolute;top:40%;left:40%;padding:3px;"><img src='https://www.w3schools.com/jquery/demo_wait.gif' width="64" height="64" />
		 </div>  
		 </div>  
	    </div>
 		 
  <br> 


  <div class="overflow-visible">
		<table class="table table-bordered data-table" id="tbl_list">
				<thead id="df">
				 
					<tr>
						<th style="min-width:20%;">Plant Code</th>
						<th style="min-width:20%;">Plant Name</th>
						<th style="min-width:25%;">Plant Address</th>
						<th style="min-width:18%;">Plant Incharge </th>
						<th style="min-width:15%;">Status</th>
						<th style="min-width:10%;">Action</th>
						 
					</tr>
				 </thead>
				 <tbody>
				</tbody>
           </table>
    </div>
	 <br>
	</div>       <!--card-body-->
	
   </div>        <!--main-card mb-3 card-->
  
  </div>       <!--app-main__inner-->
  
@include('theme_layout/footer')	
</div>    <!--app-main__outer-->

  <style>
       
	#tbl_list

  {
    width: 100% !important;
  }
@media only screen and (max-width:480px) {
.dropdown-menu {
  
}
    .overflow-x-auto
    {
      overflow: scroll;
    }
	#tbl_list

  {
    width: 100% !important;
  }
}
	 .align_right{
		text-align: right  !important; 
	 }
	 .align_left{
		text-align: left  !important; 
	 }
	 
	 </style>
   

   <script type="text/javascript">
  $(function () {

	$.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    })
 
	const table = $('.data-table').DataTable({
		processing: true,
        serverSide: true,
        ajax:{
            url:"{{ URL('plant_list_ajax') }}",
            type: 'GET',

            data: function (d){
				      d.plant_names = jq('#plant').val() 
					  
                  } 
        },
      
	 columns: [
            {data: 'plant_code', name: 'plant_code', "class" : "align_left",orderable: false},
            {data: 'plant_name', name: 'plant_name', "class" : "align_left",orderable: false},
            {data: 'plant_address', name: 'plant_address', "class" : "align_left",orderable: false},
		    {data: 'plant_incharge', name: 'plant_incharge', "class" : "align_left",orderable: false},
            {data: 'status', name: 'status', "class" : "align_left",orderable: false},
             {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: true
            },
		 ]
    });

	
	$("#submit").on('click', function () {
	 table.draw(); 
    });

   // var fromdate = jq('#fromdate').val();
  // var todate = jq('#todate').val();
	 
    
  });

  function get_route_warehouse_details(warehouse)
     {
		 //alert(city);
		 jq.ajax({
		      url: "{{ URL('get_route_warehouse_details/') }}" +"/" + warehouse,
              type:"GET",
              
          success:function(respons)
          {
            
				 jq('#accordion1').html(respons);
				jq('#accordion1').show(); 
			
         
          }
       });
     }
	 function get_outlet_warehouse_details(warehouse)
     {
		 //alert(city);
		 jq.ajax({
		      url: "{{ URL('get_outlet_warehouse_details/') }}" +"/" + warehouse,
              type:"GET",
              
          success:function(respons)
          {
            
				 jq('#accordion2').html(respons);
				 jq('#accordion2').show(); 
			
         
          }
       });
     }

  
</script>

</div>    <!--app-main__outer-->
    <style>
	 .addbtn{
		 margin-right: 14% !important; 
	 }
	 </style>
 
 
					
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
	   
	    
	   
	$('#plant').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
   var fromdate = jq('#fromdate').val();
   var todate = jq('#todate').val();
    
  //  get_datefilter(fromdate,todate);
   $("#warehouse_id").change(function(){
   var warehouse_id = jq('#warehouse_id').val();
   
    $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#warehouse_id')[0].sumo.reload();  

    var url_route=0;
     get_route(warehouse_id,url_route);
 });
    
 <!--get_material_price-->
   function get_route(route,url_route){
	   //alert(route);
    jq.ajax({
    url: "{{ URL('route_order_routename_filter') }}"+"/" +route+"/"+url_route,       
    type:"GET",
    success:function(respons){
    
           jq('#route1').html(respons); 
		   $('#route1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		   $('#route1')[0].sumo.reload();  
    }
   });
 }
   
function get_datefilter(fromdate,todate){

    jq.ajax({
    url: "{{ URL('asset_work_order_list/') }}",       
    type:"GET",
    data:{fromdate:fromdate,
    todate:todate },
    success:function(respons){
    
            if(respons){
            
              jq('#example').html(respons);
            }
         }
       });
     } 
});

</script> 	
    		  
