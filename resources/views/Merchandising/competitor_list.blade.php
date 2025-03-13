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
        Competitor List
        </div>
       </div>     <!--page-title-heading-->
         
      </div>        <!--page-title-wrapper-->
     </div>       <!--app-page-title-->

   <div class="main-card mb-3 card">
      <div class="card-body">
	@if(Session::has('successMessage'))
	   <div class="alert anish alert-danger mt-3" >
   
	 
			{{ Session::get('successMessage') }}
			</div>
		@endif
                 

    <div class="form-row">
        <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
        <label for="date" class="font-weight-bold ml-2">From Date :</label> 
          <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>"autocomplete="off">
        </div>
        <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
          <label for="date" class="font-weight-bold ml-2">To Date :</label>  
            <input type="date" class="form-control" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
        </div>

				<div class="col-md-4" >
        <div class="position-relative form-group"><label for="select_route" class="font-weight-bold ml-2">Merchandising</label> <select class="mb-2 form-control" name="salesman" id="salesman" >
              <option value=""> </option>
			 @foreach($salesman as $salesman_name)
        <option @if(isset($_GET['salesman']) && $_GET['salesman']==$salesman_name->id) @php echo "selected" @endphp @endif value="{{$salesman_name->id}}">{{$salesman_name->salesman_code}} - {{$salesman_name->salesman_name}}</option>
			 @endforeach
        </select>
        </div>
		 	</div>
										  
        </div> 
		   <div class="form-row">
	   </div>
     <div class="form-row">
      <div class="col-md-12 text-center">
                                   
		 <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
       </div>	
       </div>
						 
	   	<br><br> 
		  <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>
        <table class="table table-bordered data-table">
          <thead>
            <tr>
              <th>Salesman</th>
              <th>Company Name</th>
              <th>Brand</th>
              <th>Item</th>
              <th>Created date</th>
              <th>Action</th>
             </tr>
           </thead>
           <tbody>
          </tbody>
             </table>		 
				</div>  
		</div> 
        </div>
				
<!-- Modal -->
@foreach($get_data as $key =>$data)

<div class="modal fade mt-5"  id="exampleModal{{$data->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
    <div class="modal-dialog mt-5 "  role="document">
        <div class="modal-content " >
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Notes</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="mb-0">{{$data->notes}} </p><hr></hr>
				<ul class="popup">
				@foreach(explode(',', $data->complaint_images) as $path) 
				<a href="{{asset('storage/app/'.($path))}}" target="_blank" data-lightbox="mygallery"><img class="modal-body" src="{{asset('storage/app/'.($path))}}" width="100px" height="100px"/></a>
				@endforeach
				</ul>
				<hr></hr>
            </div>
		</div>
    </div>
</div>
@endforeach

				

@include('theme_layout/footer')
 </div>    <!--app-main__outer-->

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
            url:"{{ URL('competitor_list_ajax/') }}",
            type: 'GET',

            data: function (d){
			      d.salesman = jq('#salesman').val(),
			      d.fromdate = jq('#fromdate').val(),
			      d.todate = jq('#todate').val()
                  }
        },
		
	 columns: [
            {data: 'salesman_code', name: 'salesman_code', "class" : "align_left"},
            {data: 'customer_name', name: 'customer_name', "class" : "align_left"},
            {data: 'brand', name: 'brand', "class" : "align_left"},
            {data: 'item_name', name: 'item_name', "class" : "align_left"},
            {data: 'created_at', name: 'created_at', "class" : "align_left"},
            {data: 'action', name: 'action'}, 
            
		 ]
    });

    $("#submit").on('click', function () {
table.draw();
   
 });
 
  });
 
</script>

   		
<script>

var jq = $.noConflict();

jq(document).ready(function(){
  jq('#salesman').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	var fromdate = jq('#fromdate').val();
	var todate = jq('#todate').val();
 
jq("#warehouse_stock1").change(function(){
var warehouse = jq('#warehouse_stock1').val();
//alert(warehouse);
get_salesman(warehouse);

});
 
function get_salesman(warehouse)
{

jq.ajax({
url: "{{ URL('get_salesman_name_filter/') }}" +"/" + warehouse,
type:"GET",

success:function(respons)
{
if(respons)
{
jq('#salesmanname').html(respons);
} 

}
});
}

 jq("#mybtn").click(function(){


 jq('.toast').toast('show');

});

window.setTimeout(function() {
        jq(".toast").fadeTo(500, 0).slideUp(500, function(){
        Jq(this).remove(); 
       });
},6000);

 jq('.popup').magnificPopup({
  	    type:'image',
  	    delegate:'a',
  	    gallery :{enabled:true}
  });
});
</script>


				

   
                


