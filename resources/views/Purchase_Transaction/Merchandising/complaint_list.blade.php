  @include('theme_layout/header')
 @include('theme_layout/nav')
 <div class="app-main__outer">
 <div class="app-main__inner">
   <div class="app-page-title custom_list">
      </div> 
      
      <div class="app-page-title" >
        <div class="page-title-wrapper">
         <div class="page-title-heading">
          
        <div > 
          Complaint List
          </div>
         </div>     <!--page-title-heading-->
          
        </div>        <!--page-title-wrapper-->
       </div>       <!--app-page-title-->

    <div class="main-card mb-3 card ">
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
		<div class="position-relative form-group"><label for="select_salesman" class="font-weight-bold ml-2"> Merchandising</label> <select class="mb-2 form-control" name="salesman" id="salesman" >
		<option value=""> </option>
       @foreach($salesman as $salesman_name)
	    <option @if(isset($_GET['salesman']) && $_GET['salesman']==$salesman_name->id) @php echo "selected" @endphp @endif value="{{$salesman_name->id}}">{{$salesman_name->salesman_code}} - {{$salesman_name->salesman_name}}</option>
      @endforeach
			  </select>
			</div>
		 </div>
	  </div>
   <div class="form-row">
		   <div class="col-md-12 text-center">
		   
			  <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
			   
			 </div>	
	</div>
 
	 <br>
	 <br>
	 <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>					
        <table class="table table-bordered data-table">
          <thead>
            <tr>
              <th>Ticket Code</th>
              <th>Salesman</th>
              <th>Responsible Person</th>
              <th>Resolution</th>
              <th>Priority</th>
              <th>Timestamp</th>
              <th>Action</th>
             </tr>
           </thead>
           <tbody>
          </tbody>
             </table>
		</div>
	</div>
					
	</div>
	@foreach($for_list as $key=>$data)


			<form action="{{ route('complaint_store') }}" method="post">
		   {{ csrf_field() }}
		  <div class="modal fade mt-5"  id="view{{$key}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
		  <div class="modal-dialog mt-5 "  role="document">
		  <div class="modal-content " >
			
		
		  <div class="modal-header">
			
			<h5 class="modal-title" id="exampleModalLabel">Notes</h5>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button>  
						
			 </div>
				 <div class="modal-body">
				 <h6 class=" text-justify font-weight-bold " >
				   <span>{{$data->note}}</span><hr></h6>

					 <ul class="gallarys">
			 
		  @foreach(explode(',', $data->images) as $path)
	   
		 <a href="{{asset('storage/app/'.($path))}}" data-lightbox="mygallery"><img style="z-index: 1;" class="modal-body" src="{{asset('storage/app/'.($path))}}" width="100px" height="100px"  /></a>
	
	
		@endforeach 

			</ul>
			<br><br>
			<div class="flag_div">
			<div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status</label>
			<select {{$data->status == 'completed' ? 'disabled':'' }} class="mb-2 form-control" name="status" id="status1" required > 
			 <option> </option>
			<option {{ $data->status == 'pending' ? 'selected' : '' }} value ="pending">Pending</option>
			<option {{ $data->status == 'progress' ? 'selected' : '' }} value="progress">Progress</option>
			<option {{ $data->status == 'completed' ? 'selected' : '' }} value="completed">Completed</option>
		 </select>
		 </div>
   @if($data->status == 'completed' )

		   @else
			 <div class="position-relative form-group" id="showcomment"><label for="" class="ml-2 font-weight-bold">Comment:</label>
			<textarea class="form-control border-dark" name="comment" rows="3" id="comment" required></textarea>
		
			   <input type="hidden" value="{{$data->id}}" class="form-control mt-1" name="feedback_id">   
			 </div>
			 
		
			  <div class="text-center">
			 <button class="btn btn-primary text-center mt-2">Submit</button>
			 </div>
			@endif 
			</div>
		</div>
	 </div>
 </div>

</div>
</form> 
@endforeach
</div>
</div>
 
 @include('theme_layout/footer')
  </div> <!--app-main__outer-->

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
              url:"{{ URL('complaint_list_ajax/') }}",
              type: 'GET',
  
              data: function (d){
              d.salesman = jq('#salesman').val(),
              d.fromdate = jq('#fromdate').val(),
              d.todate = jq('#todate').val()
                    }
          },
      
     columns: [
              {data: 'ticket_id', name: 'ticket_id', "class" : "align_left"},
              {data: 'salesman_code', name: 'salesman_code', "class" : "align_left"},
              {data: 'responsible_person', name: 'responsible_person', "class" : "align_left"},
              {data: 'resolution', name: 'resolution', "class" : "align_left"},
              {data: 'priority', name: 'priority', "class" : "align_left"},
              {data: 'status', name: 'status', "class" : "align_left"},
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
  title: 'Complaint List',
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
            url: "{{ URL('complaint_list_ajax') }}", 
          }
  }, defaults: {
      type: 'string',
      width: 100,
      sortable: true
    },
columns: [{ 
          index: 'ticket_code',
          width: 80,
          locked: true,
          title: 'Ticket  Code',
           
         },{
          index: 'salesman',
          width: 200,
          title: 'Salesman'
        },
        
        {
          index: 'responsible_person',
          title: 'Responsible Person',
          width: 150
             
        }, 
        {
          index: 'resolution',
          width: 170,
		  title: 'Resolution'
        }, 
       
	   
		{
          index: 'priority',
          width:  170,
          title: 'Priority',
          
        },
		{
          index: 'timestamp',
          width:  120,
          title: 'Timestamp',
          
        }, 
        	
        {
            type: 'string',
			width: 90,
            title: 'Action',
            render: function(o){
              var data = o.id;
              
              o.value = [ '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item"  class= "mb-2  btn-hover-shine btn btn-shadow btn-success btn-lg " href="" data-toggle="modal" data-target="#view' + o.id + '"><i class="fas fa-eye" aria-hidden="true"> View</i></a></ul>  </div>'

            ].join('');
              
            return o;
            },
            flex: 1
      }  
     
    ]
});
  
 </script> --}}

	
<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.0.0/jquery.magnific-popup.min.js" integrity="sha512-+m6t3R87+6LdtYiCzRhC5+E0l4VQ9qIT1H9+t1wmHkMJvvUQNI5MKKb7b08WL4Kgp9K0IBgHDSLCRJk05cFUYg==" crossorigin="anonymous"></script>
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

  jq('.feedback_details').on('click', function(e){
          var feedbak_id=jq(this).attr('value');
		  
           get_feedbak_details(feedbak_id);	
			
		});



function get_feedbak_details(feedbak_id)
     {
         //alert(city);
         jq.ajax({
              url: "{{ URL('get_feedbak_details_complaint_type/') }}" +"/" + feedbak_id,
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
                 jq('#modal_body_id').html(respons);
            else
				jq('#modal_body_id').html('<center><h2 class="container"> No Feedback  Available</h2></center>');
         
          }
       });
     }	
	 
    


 });


</script>

				

   
                
   
                

		
    			