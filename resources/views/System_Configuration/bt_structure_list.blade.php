@include('theme_layout/header')
@include('theme_layout/nav')



<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
	 <div class="page-title-icon">
	 
		<i class="pe-7s-medal icon-gradient bg-tempting-azure">
		</i>
		
	 </div>     <!--page-title-icon-->
	 
	 <div>  Business Territory Structure  
		@if(Session::has('successMessage')) 
		  <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
		 @endif                                  
	 </div>
    
	</div>     <!--page-title-heading-->
    
	<div class="page-title-actions">                               
     <div class="d-inline-block dropdown">
	  <div class="page-title-actions">                                 
	   <div class="d-inline-block dropdown">
	   
		<a href="{{route('bt_structure')}}" class="mt-3 btn btn-primary btn-lg" id="abcd"> 
		<i class="fa fa-plus fa-w-20"></i> Add BT Structure</a>
		
	   </div>     <!--d-inline-block dropdown-->
	  </div>      <!--page-title-actions-->
	  
	  <div tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu dropdown-menu-right">
		<ul class="nav flex-column">
		<li class="nav-item">
		<a class="nav-link">
		<i class="nav-link-icon lnr-inbox"></i>
			<span>
				Inbox
			</span>
		<div class="ml-auto badge badge-pill badge-secondary">86</div>
		</a>
		</li>
		<li class="nav-item">
		<a class="nav-link">
		<i class="nav-link-icon lnr-book"></i>
			<span>
				Book
			</span>
		<div class="ml-auto badge badge-pill badge-danger">5</div>
		</a>
		</li>
		<li class="nav-item">
		<a class="nav-link">
		<i class="nav-link-icon lnr-picture"></i>
			<span>
				Picture
			</span>
		</a>
		</li>
		<li class="nav-item">
		<a disabled class="nav-link disabled">
		<i class="nav-link-icon lnr-file-empty"></i>
			<span>
					File Disabled
			</span>
		</a>
		</li>
		</ul>
		
	   </div>     <!--dropdown-menu dropdown-menu-right-->
	  </div>     <!--d-inline-block dropdown-->
     </div>     <!--page-title-actions-->
    </div>     <!--page-title-wrapper-->
   </div>      <!--app-page-title--> 
	

   <div class="main-card mb-3 card">
    <div class="card-body">

	 <table style="width: 100%;" id="example" class="table table-hover table-striped table-bordered">
      <thead>
	   <tr>                                    
		<th style="width: 1%;">S.No.</th> 
		<th class="text-left" style="width: 30%;">Name</th>
		<th class="text-left" style="width: 30%;">Parent</th>
		<th style="width: 20%;">Action</th>                                   
	   </tr>
      </thead>
	  
	  <tbody>
		@php($count=1)

		@foreach($get_data as $data)
		 
	   <tr> 
		<td><b>{{$count++}}</td> 
		<td class="font-weight-bold  text-left">{{ucfirst($data->name)}}</td>
		<td class="font-weight-bold  text-left">{{ucfirst($data->parent)}}</td>	 
		<td>									
		  <a class= "mb-2 mr-2 btn-hover-shine btn btn-shadow btn-success btn-lg" href=" {{ URL::to('bt_structure/'.$data->id)}}">
		  <i class="fas fa-edit" aria-hidden="true"></i> </a>
		  
		  
		   <button value="{{$data->id}}" class= "mb-2 mr-2 btn-hover-shine btn btn-danger btn-lg font-weight-bold delet_structure">
		   <i class="fa fa-trash text-white" aria-hidden="true" ></i> </button> 
		  
		   
		</td>                                    
	   </tr>	
  
		@endforeach                               
      </tbody>
      <tfoot>                               
      </tfoot>
     </table>
	 
    </div>     <!--card-body-->
   </div>       <!--main-card mb-3 card-->   
  </div>     <!--app-main__inner-->		

  <div id="myModal" class="modal fade" role="dialog" style="margin-top: 10%; margin-left: 6%;">
   <div class="modal-dialog modal-lg">


   </div>     <!--modal-dialog modal-lg-->	
  </div>     <!--modal fade-->
  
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
	
@endif

$(".delet_structure").click(function(){
     var del_id=$(this).val();
	 
			 Swal.fire({
					  title: 'Are you sure?',
					  icon: 'warning',
					  showCancelButton: true,
					  confirmButtonColor: '#3085d6',
					  cancelButtonColor: '#d33',
					  confirmButtonText: 'Yes, delete it!'
						}).then((result) => {
							if (result.isConfirmed) {
						    delete_record(del_id);
							deleteRow(this);
							Swal.fire(
							  'Deleted!',
							  'Record has been deleted.',
							  'success'
							)
						  }
						  
						})
	  });

   });
   
   function delete_record(delete_id){
		 $.ajax({
              url: "{{ URL('bt_structure_del/') }}"+"/" + delete_id,
              type:"GET",
              
          success:function(respons)
          {
			  
			  
          }
       }); 
     }
	 
	 
function deleteRow(r) {
  var i = r.parentNode.parentNode.rowIndex;
  document.getElementById("example").deleteRow(i);
}
   
	
</script>