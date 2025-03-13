 

@include('theme_layout/header')
@include('theme_layout/nav') 
 
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title custom_list">
    
      @if(Session::has('successMessage')) 
          <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
      @endif 
       
    
  </div>     <!--app-page-title-->
			   
		<div class="main-card mb-3 card">
	     <div class="card-body">
        <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>
          </div>      <!--card-body-->
         </div>     <!--main-card mb-3 card-->
        </div>    <!--app-main__inner-->
      @include('theme_layout/footer')	
     </div>    <!--app-main__outer-->
	  <style>
	 .addbtn{
		 margin-right: 14% !important; 
	 }
	 </style>
	 
 <script>

var grid = new Fancy.Grid({
  //config
  renderTo: document.querySelector('#container'),
  paging: true,
  title: ' Grade List  <a href="{{route("grade")}}" class="mb-2 mr-2 btn-square btn btn-outline-info"> <i class="fa fa-plus fa-w-20"></i>  Add Grade</a>',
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
            url: "{{ URL('grade_ajax_list') }}", 
          }
  }, defaults: {
      type: 'string',
      width: 100,
      sortable: true
    },
columns: [{ 
  index: 'Grade_Code',
  width:350,
  locked: true,
  title: ' Grade Code ',
   
 },
{ 
  index: 'name',
  width: 350,
  locked: true,
  title: 'Grade Name',
   
 },
 { 
  index: 'description',
  width: 350,
  locked: true,
  title: 'Description',
   
 },
 {
  index: 'status',
  width:  180,
  title: 'Status',
render: function(o){
      if(o.value == 'Inactive'){
        o.style = {
          color: '#E46B67'
        };
      }
      else{
        o.style = {
          color: '#65AE6E'
        };
      }

      o.value = o.value;

      return o;
    }
  
},
{
    type: 'string',
width: 100,
    title: 'Action',
    render: function(o){
      var data = o.id;
      
      o.value = [ '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"> <a class="dropdown-item" href="grade/' + o.id + '"><i class="fas fa-edit" aria-hidden="true"> Edit </i> </a> </ul>  </div>'

    ].join('');
      
    return o;
    },
    flex: 1
}

]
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
