
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
    <div class="app-main__inner">
        <div class="app-page-title">
            <div class="page-title-wrapper">
                <div class="page-title-heading">
                    <div>      
                        Competitor Promotion List
                    </div>
                </div>      
                <!--page-title-heading-->
                <div class="page-title-actions">
                    <div class="d-inline-block dropdown">
                        <!-- Add your dropdown content here if needed -->
                    </div>      
                    <!--d-inline-block dropdown-->
                </div>      
                <!--page-title-actions-->
            </div>      
            <!--page-title-wrapper-->
        </div> 	
        <div class="main-card mb-3 card">
            <div class="card-body">
                @if(Session::has('successMessage'))
                    <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
                @endif
                <div class="form-row"> 
                    <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
                        <label for="select_warehouse" class="font-weight-bold"> From Date</label>
                        <input type="date" class="form-control fromdate" name="fromdate" id="fromdate" value="{{ isset($_GET['fromdate']) ? $_GET['fromdate'] : date('Y-m-d') }}" autocomplete="off">
                    </div> 
                    <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
                        <label for="select_warehouse" class="font-weight-bold"> To Date</label>
                        <input type="date" class="form-control todate" name="todate"  id="todate"  value="{{ isset($_GET['todate']) ? $_GET['todate'] : date('Y-m-d') }}" autocomplete="off">
                    </div>
                </div>  
                <div class="form-row">
                    <div class="col-md-12 text-center">
                        <button id="submit" class="btn btn-primary mr-2 mb-2 block-element-btn-example">
                            Filter
                        </button> 
                        <div id="filter_loder" style="display:none;width:70px;height:80px;border:0px solid black;position:absolute;top:40%;left:40%;padding:3px;">
                            <img src='https://www.w3schools.com/jquery/demo_wait.gif' width="64" height="64" />
                        </div>  
                    </div>  
                </div>
                <br> 
                <div class="overflow-visible overflow-x-auto">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th style="min-width:auto;">Route</th>
                                <th style="min-width:auto;">Date</th>
                                <th style="min-width:auto;">Salesman</th>
                                <th style="min-width:auto;">Company Name</th>
                                <th style="min-width:auto;">Brand</th>
                                <th style="min-width:auto;">Item Name</th> 
                                <th style="min-width:auto;">Action</th>             
                            </tr>
                        </thead>
                    </table>
                </div>
                <br>
            </div>   
            <!--card-body-->
        </div>      
        <!--main-card mb-3 card-->

        <!-- Modal Section -->
        @foreach($get_data as $key => $data)
        <div class="modal fade mt-5" id="exampleModal{{$key}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog mt-5" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Notes</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>      
                    <!--modal-header-->
                    <div class="modal-body">
                        <p class="mb-0">{{$data->notes}}</p>
                        <hr>
                        <ul class="popup">
                            @foreach(explode(',', $data->complaint_images) as $path)
                                <a href="{{asset('storage/app/'.$path)}}" target="_blank">
                                    <img class="modal-body" src="{{asset('storage/app/'.$path)}}" width="100px" height="100px"/>
                                </a>
                            @endforeach
                        </ul>
                        <hr>
                    </div>      
                    <!--modal-body-->
                </div>      
                <!--modal-content-->
            </div>      
            <!--modal-dialog mt-5-->
        </div>      
        <!--modal fade mt-5--> 
        @endforeach
    </div>      
    <!--app-main__inner-->
</div>   
<!--app-main__outer-->
</div>
@include('theme_layout/footer')


 <style>
	.data-table

{
  width: 100% !important;
}
@media only screen and (max-width:480px) {

  .overflow-x-auto
  {
	overflow: scroll;
  }
 .data-table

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
	 .align_center{
		text-align: center  !important; 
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
            url:"{{ URL('competitor_management_list_ajax/') }}",
            type: 'GET',

            data: function (d){
				     d.fromdate = jq('#fromdate').val(),
				     d.todate = jq('#todate').val(),
				   
					 d.salesman1 = jq('#salesman1').val(),
					  d.route1 = jq('#route1').val()
					// alert(warehouse);
                  } 
        },
		order: [[ 0 , "desc" ]],
	 columns: [
            {data: 'route_name', name: 'route_name', "class" : "align_center"},
            {data: 'created_at', name: 'created_at', "class" : "align_left"},
            {data: 'salesman_name', name: 'salesman_name', "class" : "align_left"},
			{data: 'company_name', name: 'company_name', "class" : "align_center"},
            {data: 'brand', name: 'brand', "class" : "align_center"},
            {data: 'item_name', name: 'item_name', "class" : "align_center"},
			   {
                data: 'action',
                name: 'action',
                orderable: true,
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
 
  
</script>


    <style>
	 .addbtn{
		 margin-right: 14% !important; 
	 }
	</style> 
 

	   <script>

   var jq = $.noConflict();
	jq(document).ready(function(){
		
		@if(count($warehouse)<=1)
			   
			   var distibutor_id= jq('#warehouse_id').val();
		       var url_route=0;
			   get_route(distibutor_id,url_route);
			   get_salesman(distibutor_id,url_route);
		   @endif
	 
	$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#salesman1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	/* $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); */
	
   var fromdate = jq('#fromdate').val();
   var todate = jq('#todate').val();
   //alert(fromdate);
  //  get_datefilter(fromdate,todate);
   $("#warehouse_id").change(function(){
   var warehouse_id = jq('#warehouse_id').val();
   
    $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#warehouse_id')[0].sumo.reload(); 
	   
    var url_salesman=0;
     get_salesman(warehouse_id,url_salesman);
	 get_route(); 
 });
 
	$("#salesman1").change(function(){
   var salesman1 = jq('#salesman1').val();
   
	$('#salesman1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#salesman1')[0].sumo.reload();  
 
	 var url_route=0;
     get_route(salesman1,url_route);
 });
    
 <!--get_material_price-->
  function get_salesman(salesman,url_salesman){
    jq.ajax({
    url: "{{ URL('get_salesman_filter') }}"+"/" +salesman+"/"+url_salesman,       
    type:"GET",
    success:function(respons){
    
           jq('#salesman1').html(respons); 
		   $('#salesman1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		   $('#salesman1')[0].sumo.reload();  
    }
   });
 } 
   <!--get_material_price-->
	function get_route(route,url_route){
		jq.ajax({
		url: "{{ URL('get_routename_filter') }}"+"/" +route+"/"+url_route,       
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
    url: "{{ URL('salesman_invoice_list/') }}",       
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
