 

@include('theme_layout/header')
@include('theme_layout/nav') 
 
<div class="app-main__outer">
 <div class="app-main__inner">
   <div class="app-page-title custom_list">
       @if(Session::has('successMessage')) 
          <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
       @endif 
    </div>     <!--app-page-title-->
			  
    <div class="app-page-title" >
     <div class="page-title-wrapper">
      <div class="page-title-heading">
       <div>Distribution Org Structure List</div>
      </div>     <!--page-title-heading-->
         
     <div class="page-title-actions"> 
      <div class="d-inline-block dropdown">
	     <a href="{{route('distribution_org_structure')}}" class="mb-2 mr-2 btn-square btn btn-primary"> <i class="fa fa-plus fa-w-20"></i>Add Distribution Org Structure</a>
	    </div>
	   </div>         <!--page-title-actions-->
    </div>        <!--page-title-wrapper-->
   </div>       <!--app-page-title--> 

		<div class="main-card mb-3 card">
	     <div class="card-body">
        <!-- <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div> -->

        <div class="overflow-visible overflow-x-auto">
           <table class="table table-bordered data-table" style="width:100% !important">
             <thead>
              <tr>
                <th style="width:80px;">Name</th>
                <th style="width:100px;">Parent</th>
                 <th style="width:90px;">Status</th> 
                <th style="width:40px;">Action</th> 
              </tr>
             </thead>
             <tbody>  
             </tbody>
           </table>
        </div>        
       </div>      <!--card-body-->
      </div>     <!--main-card mb-3 card-->
     </div>    <!--app-main__inner-->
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
	 
 <script>
  
  
    var jq = $.noConflict();
      jq(document).ready(function () {
        
        jq(function () {
   
          jq.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': jq('meta[name="csrf-token"]').attr('content')
                }
          })
    
          const table = jq('.data-table').DataTable({
            processing: true,
            serverSide: true,
            ajax:{
                url:"{{ URL('distribution_org_list_ajax/') }}",
                type: 'GET',
                data: function (d){
                    d.purchase_number = jq('#purchase_number').val(),
                    d.fromdate = jq('#fromdate').val()
                  }     
                },
            order: [[ 0 , "desc" ]],
            columns: [
                {data: 'name', name: 'name', "class" : "align_left"},
                {data: 'parent', name: 'parent', "class" : "align_left"},
                {data: 'status', name: 'status', "class" : "align_left"},
                {data: 'action', name: 'action'},
            ]
          });  

          jq("#submit").on('click', function () {
            table.draw();
          });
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
	@endif
	 

	$(".delet_structure").click(function(){
		deleteRow(this);    
		 var del_id=jq(this).attr('value'); 
		   Swal.fire({
			  title: 'Are you sure?',
			  icon: 'warning',
			  showCancelButton: true,
			  confirmButtonColor: '#3085d6',
			  cancelButtonColor: '#d33',
			  confirmButtonText: 'Yes, delete it!'
				}).then((result) => {
					if (result.isConfirmed) {
					delete_record(del_id,this);
					
					Swal.fire(
					  'Deleted!',
					  'Record has been deleted.',
					  'success'
				  )
			    } 
			  })
	       });
          });
   
   function delete_record(delete_id,h){
	   
		 $.ajax({
              url: "{{ URL('distribution_org_structure_del/') }}"+"/" + delete_id,
              type:"GET",
              
          success:function(respons)
          {
			  deleteRow(h); 
			location.reload();
          }
       }); 
     }    
	  
	function deleteRow(r) {
	  var i = r.parentNode.parentNode.rowIndex;
	  document.getElementById("example").deleteRow(i);
	}

</script>
