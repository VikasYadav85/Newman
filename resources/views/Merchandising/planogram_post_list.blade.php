@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title custom_list">
         <!--page-title-wrapper-->
  </div>         <!--app-page-title-->        
 	
  <div class="app-page-title" >
    <div class="page-title-wrapper">
     <div class="page-title-heading">
      
    <div > 
        Planogram Post List
      </div>
     </div>     <!--page-title-heading-->
         
    </div>        <!--page-title-wrapper-->
   </div>       <!--app-page-title-->  

  <div class="main-card mb-3 card">
   <div class="card-body">
     @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
	   @endif
	   
	       <div class="form-row">
	        <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
		     <label for="select_warehouse" class="font-weight-bold ml-2"> From Date</label>
		      <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	         </div>
			 
	    <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
		 <label for="select_warehouse" class="font-weight-bold ml-2"> To Date</label>
		  <input type="date" class="form-control" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	     </div>
		 
		  <div class="col-md-4">
	      <div class="position-relative form-group"><label for="select_salesman" class="font-weight-bold ml-2">Salesman</label> <select class="mb-2 form-control" name="salesman" id="salesman1">
		   @if(isset($_GET['salesman']))
			 <option value=""> </option>
			@foreach($salesman as $salesman_name)
			 <option {{$_GET['salesman'] == $salesman_name->id ? 'selected' : '' }}  value="{{$salesman_name->id}}">{{$salesman_name->salesman_code}} - {{$salesman_name->salesman_name}}</option>
		    @endforeach
		   @else
		     <option value=""> </option>
		    @foreach($salesman as $salesman_name)
			 <option value="{{$salesman_name->id}}">{{$salesman_name->salesman_code}} - {{$salesman_name->salesman_name}}</option>
		    @endforeach
		   @endif
		  </select>
	     </div>
        </div> <!--col-md-6-->
		 
        </div> 
	 
	   
	   <div class="form-row">
        <div class="col-md-12 text-center"> 
	     <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
	      <!-- <input type="hidden" name="type" value="date" id="search_type">
	       <input type="button" value="Filter" class="btn btn-sm btn-primary listSearchBtn  filter">
	        <button  class="btn btn-sm btn-danger listSearchAllBtn reset">All</button>-->
	       </div>	
		  </div>
		 
					
	 	<input maxlength="125" name="url_route" id="url_route"  type="hidden" value="<?php if(isset($_GET['warehouse']) && isset($_GET['route']) && $_GET['route']!=''){echo $_GET['route']; } else{echo "0";} ?>" class="form-control" autocomplete="off" required>
		<br><br>

		@foreach($for_list as $key=>$data)
			<form action="{{ route('planogram_post_store') }}" method="post">
				{{ csrf_field() }}
			    	<div class="modal fade mt-5"  id="view{{$data->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
			      		<div class="modal-dialog mt-5 "  role="document">
			       		<div class="modal-content " > 
							<div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel">Notes</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
							</button>
							</div><!--modal-header-->
					 
							<div class="modal-body">
		 					<h6 class=" text-justify font-weight-bold " >
		  					<span></span><hr></h6>  
		   					<ul class="gallarys"> 
							@foreach(explode(',', $data->before_image) as $path)
							<div class="row">
							<div class="col-md-4">
							<div class="position-relative form-group">
							<label for="" class="font-weight-bold">Before</label> 
							<a href="{{asset('storage/app/'.($path))}}" data-lightbox="mygallery">
							<img style="z-index: 1;" class="modal-body" src="{{asset('storage/app/'.($path))}}" width="100px" height="100px"  /></a>   </div></div>
							@endforeach 
							@foreach(explode(',', $data->after_image) as $path)
							<div class="col-md-4">
							<div class="position-relative form-group">
							<label for="" class="font-weight-bold">After</label> 
							<a href="{{asset('storage/app/'.($path))}}" data-lightbox="mygallery">
							<img style="z-index: 1;" class="modal-body" src="{{asset('storage/app/'.($path))}}" width="100px" height="100px"  /></a> </div>
							</div>
							</div>
							@endforeach
							</ul>
								
							<br><br>
		  
							<div class="flag_div">
							<div class="position-relative form-group" id="showcomment">
							<label for="" class="ml-2 font-weight-bold">Comment:</label>
							<textarea class="form-control border-dark" name="comment" rows="3" id="comment" readonly>{{$data->comment}}</textarea>
							<input type="hidden" value="{{$data->id}}" class="form-control mt-1" name="feedback_id">   
							</div>
							</div> <!--flag_div-->
		   					</div> <!--modal-body-->

		  				</div> <!--modal-content-->
		 				</div> <!--modal-dialog mt-5-->
					</div> <!--modal fade mt-5-->
	   		</form> 
	  	@endforeach
							       			
	 
	 <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>

		<table class="table table-bordered data-table">
			<thead>
			  <tr>
				<th>Date</th>
				<th>Salesman</th>
				<th>Customer</th>
				<th>Planogram Name</th>
				<th>Shelf Display</th>
			    <th>Action</th>
			   </tr>
			 </thead>
			 <tbody>
			</tbody>
			   </table>

	</div>       <!--card-body-->
	
   </div>        <!--main-card mb-3 card-->
  
  </div>       <!--app-main__inner-->
  
@include('theme_layout/footer')
 </div><!--app-main__outer-->

 <style>
	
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
			  url:"{{ URL('planogram_post_ajax_list/') }}",
			  type: 'GET',
  
			  data: function (d){
					d.salesman = jq('#salesman1').val(),
					d.fromdate = jq('#fromdate').val(),
					d.todate = jq('#todate').val()
					}
		  },
		  
	   columns: [
			  {data: 'fdate', name: 'fdate', "class" : "align_left"},
			  {data: 'salesman_code', name: 'salesman_code', "class" : "align_left"},
			  {data: 'customer_code', name: 'customer_code', "class" : "align_left"},
			  {data: 'planogram_n', name: 'planogram_n', "class" : "align_left"},
			  {data: 'name', name: 'name', "class" : "align_left"},
			  {data: 'action', name: 'action'}, 
			  
		   ]
	  });
  
	  $("#submit").on('click', function () {
  table.draw();
	 
   });
   
	});
   
  </script>

    {{-- <style>
	 .addbtn{
		 margin-right: 14% !important; 
	 }
	 </style> 

<script>

var grid = new Fancy.Grid({
  //config
  
 
  renderTo: document.querySelector('#container'),
  paging: true,
  title: 'Planogram Post List ',
  renderTo: 'container',
 
  height: 500,
  trackOver: true,
   
tbar: [{
      type: 'search',
      width: 350,
      emptyText: 'Search',
      paramsMenu: false,
      paramsText: 'Parameters'
    }],
cellTrackOver: true, 

  paging: {
    pageSize: 20,
    pageSizeData: [5,10,20,50]
  },
  data: {
        remoteSort: true,
        remoteFilter: true,
        remotePage: true,
          proxy: { 
            url: "{{ URL('planogram_post_ajax_list') }}", 
          }
  }, defaults: {
      type: 'string',
      width: 100,
      sortable: true
    },
columns: [{ 
          index: 'date',
          width: 80,
          locked: true,
          title: 'Date',
           
         },{
          index: 'salesman',
          width: 220,
          title: 'Salesman'
        },
        
        {
          index: 'customer',
          title: 'Customer',
          width: 240
           
        }, 
        {
          index: 'planogram_name',
          width: 200,
          title: 'Planogram Name'
        }, 
       
	   
		{
          index: 'shelf_display',
          width:  170,
          title: 'Shelf Display',
          
        },

        {
            type: 'string',
			width: 100,
            title: 'Action',
            render: function(o){
				var data = o.id;


				o.value = [ '	<div class="dropdown"><button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1">  <a class="dropdown-item"  class= "mb-2  btn-hover-shine btn btn-shadow btn-success btn-lg " href="" data-toggle="modal" data-target="#view'+ o.id +'" ><i class="fas fa-eye" aria-hidden="true"> View</i></a>  </ul> </div>'

            ].join('');
              
            return o;
            },
            flex: 1
      }
     
    ]
});
  
 </script>  --}}
 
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
	@endif   
	 $('#salesman1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
 });


</script>	

















































