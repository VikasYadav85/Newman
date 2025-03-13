 
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="card-body">
        <div style="height:calc(100% - 20px);padding: 10px;">   
        <div id="container_1" style="height: 100%;">

        <div class="mb-3 card">
            <div class="card-header card-header-tab-animation">
                <ul class="nav nav-justified">
                    <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-0" class="nav-link">  
                        <i class="fas fa-globe"></i><br>1. Company
                    </a></li>
                    <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">
					<i class="fas fa-light fa-map-marker-alt"></i><br>2. Sites</a></li>
                    <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-2" class="nav-link">
					<i class="fas fa-light fa-map-pin"></i><br>3. Locations</a></li>                    
                    <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-3" class="active nav-link">
					<i class="fas fa-light fa-list-alt"></i><br>4. Categories</a></li>
                    <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-4" class="nav-link">
					<i class="fas fa-database"></i><br>5. Database</a></li>
                    <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-5" class="nav-link">
					<i class="fas fa fa-table"></i><br>6. Table Options</a></li>
                </ul>
            </div>      
            <div class="card-body">
                <div class="tab-content">
				  
 <div class="tab-pane active" id="tab-eg115-0" role="tabpanel">
 <br>
  
        <div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>
         
        </div> 
		</div>
     </div>
    </div>
   </div>
 </div>  
 </div>   
  </div>       <!--app-main__inner-->
  
  
<!--FOR DATA INSERT-->
	   
 <div id="category_form" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display:none"> 
 <div class="modal-dialog">
    <div class="modal-content">
	  <form action="{{route('category_save')}}" method="POST" id="registerForm" onsubmit="return checkForm(this);">  
       <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;  </button>
        <h4 class="modal-title" id="myModalLabel">Category</h4>     
      </div>
	 
      <div class="modal-body">
<!--  <form action="{{route('category_save')}}" method="POST" id="registerForm" onsubmit="return checkForm(this);">   -->
   {{ csrf_field() }}
     
  <div class="position-relative form-group">
  <label for="category" class="ml-2 font-weight-bold">Category</label>
  <br>
  <input type="text" id="category" name="category" value=" {{ request()->route('id') ? $get_data->category : '' }}" class="form-control" >    
 <input autocomplete="off" name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
    </div>
	<div class="position-relative form-group">
   <label for="status" class="ml-2 font-weight-bold">Status</label>
   <select class="mb-2 form-control" name="status" id="status" required > 
    @if(request()->route('id')) 			
	<option value=""> </option>
	<option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
	<option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>		   
    @else 
    <option value=""> </option>
	<option value ="active">Active</option>
	<option value="inactive">Inactive</option> 
	@endif	
   </select>
    </div> 
  <div class="full-width-box text-center mb-3">
  <button name="submit" class="mt-3 btn btn-primary btn-lg" >Save</button>
  <button  data-dismiss="modal" class="mt-3 btn btn-primary btn-lg" >Close</button>
  </div> 
      </div> 
	 
    </div>
  </div> 
</div>
 </form>  
  <!--DATA INSERT MODEL END-->
 
   
@include('theme_layout/footer')	 
<style>
 .addbtn{
	 margin-right: 14% !important; 
 }
</style>  

<script> 
var grid = new Fancy.Grid({
  //config
   
  renderTo: document.querySelector('#container'),
  title: 'Category List  <button data-toggle="modal" data-target="#category_form" class="mb-2 mr-2 btn-square btn btn-outline-info"> <i class="fa fa-upload fa-w-20"></i>Import Category</button>    <button data-toggle="modal" data-target="#category_form" class="mb-2 mr-2 btn-square btn btn-outline-info"> <i class="fa fa-plus fa-w-20"></i>Add New Category</button>    ',
  paging: true,
  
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
            url: "category_ajax_list", 
          }
  }, defaults: {
      type: 'string',
      width: 100,
      sortable: true
    },
columns: [
 
	 
 {
          index: 'category',
          width: 400,
          title: 'Category'
        },
       {
          index: 'status',
          width:  400,
          title: 'Status',
          
        }, 
		
        {
            type: 'string',
			width: 170,   
            title: 'Action',
            render: function(o){
              var data = o.id;
              
              o.value = [ '<div class="dropdown"> <button type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 btn btn-outline-primary "><i class="fas fa-ellipsis-v"></i></button> <ul class="dropdown-menu " style="min-width: 0px;" aria-labelledby="dropdownMenuButton1"><a class="dropdown-item" data-toggle="modal" data-target="#category_form"  href="categories_form/' + o.id + '"> <i class="fas fa-edit" aria-hidden="true"> Edit</i> </a> <a class="dropdown-item"  href="category_del/' + o.id + '" ><i class="fas fa-trash" aria-hidden="true"> Delete</i> </a></ul>  </div>'

            ].join('');  
                 
            return o;
            },  
            flex: 1
      }
     
    ]
});
  
 </script> 

				
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
   <script>
   function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
		}
   
     
   /*  $("#registerForm").submit(function (e) {
	  e.preventDefault()
	  
            let formData = new FormData($('#registerForm')[0])
           $.ajax({
                url:"{{route('category_save')}}",
			    data: formData,
                processData: false, 
				contentType: false,
                type: 'POST',
				success:function(data) {
					 
					 $('#registerForm')['0'].reset();
					 $("#category_form").hide();
				 
                  }
				  
            }); 
			 
			 
        });  */    
 </script>  