@include('theme_layout/header')
@include('theme_layout/nav')
 
<div class="app-main__outer">
 <div class="app-main__inner">
 <div class="app-page-title">
        <div class="page-title-wrapper">
        <div class="page-title-heading"> 
        <div>  
        Assign Task List
        </div> 
        </div>
        <div class="page-title-actions"> 
        <div class="d-inline-block dropdown">
        <a href="{{route('assign_task_add')}}" class="mt-3 btn btn-primary btn-lg">Assign Task</a> 
        </div>
        </div>  
        </div>
        </div> 
       @if(Session::has('successMessage')) 
		  <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		
      @else
		  <input id="toster_id" type="hidden" value="{{ Session::get('alertMessage') }}">		

		 @endif
  <div class="main-card mb-3 card">
   <div class="card-body">
<!-- date filte-->
    <div class="form-row">
     <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
	  <label for="select_warehouse" class="font-weight-bold mb-2"> From Date</label>
      <input type="date" class="form-control" name="valied_from" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	     </div>      <!--"col-md-6  date position-relative form-group"-->

	 <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
	  <label for="select_warehouse" class="font-weight-bold mb-2"> To Date</label>
	   <input type="date" class="form-control" name="valied_to"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	 </div>      <!--col-md-6  date position-relative form-group-->
   @if(count($data)>1)
   
   <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
	  <label for="select_warehouse" class="font-weight-bold mb-2"> Merchandiser</label>
    <select class="mb-2 form-control route" name="merchandiser_id" id="merchandiser"  >  
    <option> </option>
				    @if(request()->route('id'))
                    @foreach($data as $customer)
                    <option value="
                    {{$customer->id}}" {{$customer->id==$result->merchandiser_id ? 'selected' : ''}}>{{$customer->customer_code}}-{{$customer->customer_name}}</option>
                    @endforeach
					@else
					@foreach($data as $customer)
					<option value="{{$customer->id}}">{{$customer->customer_code}}-{{$customer->customer_name}}</option>
					@endforeach 
					@endif
          </select>
           </div> 
        
        @else 
        
          <input  maxlength="120" readonly name="merchandiser_id" id="merchandiser"  type="hidden" class="form-control" value="{{isset($data[0]->id) ? $data[0]->id : ''}}" autocomplete="off" required>
	 @endif
   </div>   
    <!--form-row-->
	     <div class="form-row">
	     <div class="col-md-12 text-center">
		  <button id="submit" class="btn btn-primary mr-2 mb-2 block-element-btn-example">Filter</button> 
		 <div id="filter_loder" style="display:none;width:70px;height:80px;border:0px solid black;position:absolute;top:40%;left:40%;padding:3px;"><img src='https://www.w3schools.com/jquery/demo_wait.gif' width="64" height="64" />
		 </div>  
		 </div>  
	    </div>  <!--form-row-->								 
       <br>
	 
        <br>
        <table style="width:100%;" class="table table-bordered data-table" >
		    <thead>
		  	 <tr>
			   <th style="width:133px;">Code</th>
			   <th style="width:133px;">Merchandiser</th>
			   <th style="325.889px;">From</th> 
			   <th style="width: 105px;">To</th>  
			   <th>Action</th> 
				</tr> 
				</thead> 
				<tbody>
				</tbody>
      </table>
		   </br>
   </div>      <!--card-body-->
  </div>       <!--main-card mb-3 card-->
 </div>      <!--app-main__inner-->
	
@include('theme_layout/footer')
</div>	<!--app-main__outer-->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
  .addbtn{
    margin-right: 14% !important; 
  }
  .align_left{
  text-align: left !important; 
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
              url:"{{ URL('asset_task_list_ajax') }}",
              type: 'GET',

              data: function (d){
                d.valied_from = jq('#fromdate').val(),
                d.valied_to = jq('#todate').val(),
                d.merchandiser_id = jq('#merchandiser').val(),
                d.manufacturer_customer = jq('#manufacturer_customer_id').val(),
                d.assign_task_code = jq('#assign_task_code').val()
                
              }
          },
          "order": [0, 'desc'],
    columns: [
              {data: 'assign_task_code', name: 'assign_task_code', "class" : "align_left"},
              {data: 'merchandiser_id', name: 'merchandiser_id'},
              {data: 'valied_from', name: 'valied_from', "class" : "align_left"},
              {data: 'valied_to', name: 'valied_to', "class" : "align_left"},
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
    $('#merchandiser').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    });
  </script>			
