@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	    <div>
		{{ request()->route('id') ? 'Edit ' : 'Add ' }} Salesman Type
		</div>
	</div> <!--page-title-heading-->
	
	    <div class="page-title-actions">		 
		 <div class="d-inline-block dropdown">
		  <a href="{{route('salesman_type_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 	 
		 </div>
	    </div>
   </div> <!--page-title-wrapper-->
  </div>    <!--app-page-title-->         
					 
        <div class="tab-content">
	     <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		  <div class="main-card mb-3 card">
		   <div class="card-body"><!--<h5 class="card-title">Vehicle Brand Management</h5>-->
			<form class="" onsubmit="return checkForm(this);"
            id="" action="{{ route('salesman_type_store') }}" method="post">
			 {{ csrf_field() }}
			  <div class="form-row">
			   <div class="col-md-4">
				<div class="position-relative form-group"><label for="salesman_type_code" class="ml-2 font-weight-bold">Salesman Type Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input maxlength="20" name="salesman_type_code" id="salesman_type_code" placeholder=" " value="{{ $last_code }}" readonly="readonly" type="text" class="form-control" required></div>
			   </div>
			   
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="saleman_type_name" class="ml-2 font-weight-bold">Salesman Type Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input autocomplete="off" maxlength="120" name="saleman_type_name" id="saleman_type_name" placeholder=" "  value="{{ request()->route('id') ? $get_data->salesman_type_name : '' }}" type="Text" class="form-control" required>
		  <input autocomplete="off" name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
		 </div>
		</div>
		
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><select class="mb-2 form-control" name="status" id="status" required> 	
	      @if(request()->route('id')) 		
		   <option value="">   </option>
		   <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
		   <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>	   
		  @else 
		   <option value="">   </option>
		   <option value ="active">Active</option>
		   <option value="inactive">Inactive</option>
	      @endif	 
		  </select>
		 </div>
	    </div> <!--col-md-4-->
       </div> <!--form-row-->

	   <div class="form-row" id="accordion1">
         <div class="col-md-12">
          @foreach($menu as $key => $menu_name)
		  @php 
		      $menu_n='Mobile Menu';
			  $cls='';
		  @endphp
		  @if(request()->route('id')) 	
		    @php  $cls='show'; @endphp
		  @endif
		  @php $menu_n='Mobile Menu'; @endphp

           <div id="accordion" class="accordion-wrapper mb-3">
            <div class="card">
             <div id="headingOne" class="card-header">
              <button value="{{$key}}" id="{{$menu_name->id}}" type="button" data-toggle="collapse" data-target="#menu{{$key}}" aria-expanded="true" aria-controls="collapseOne" class="text-left m-0 p-0 btn btn-link btn-block menu_id">
              <h5 class="m-0 p-0">{{$menu_n}}</h5>
             </button>
           </div>
		   
        <div data-parent="#accordion" id="menu{{$key}}"  aria-labelledby="headingOne" class="collapse {{$cls}}">
        <div class="card-body">

		<table style="width: 100%;"  class="table table-hover table-striped table-bordered"> 
          <thead>
         
		   <tr>
		   
			<th class="text-justify text-center">Mobile Menu</th>
            <th class="text-justify text-center">Permission <input  class="applyAllrow" value="1" type="checkbox" name="" id="applyAllrow" autocomplete="off" onclick="allchecked1('mobile')"></th>
        
       
           </tr>
          </thead>		   
			<tbody>
		  @foreach($mobile_menu as $key => $menu_name)
		  <tr>
				<td>
		          {{$menu_name->menu_name}}
                </td>
                @if(request()->route('id')) 	
				<td>
		          <input {{($menu_name->id==$menu_name->mobile_menu_id) ? 'checked':''}} class="mobile" value="<?php echo $menu_name->id; ?>" type="checkbox" name="mobile_menu[<?php echo $menu_name->id; ?>]" id="view<?php echo $key; ?>" autocomplete="off">
                </td>
			  @else
			    <td>
		          <input  class="mobile" value="<?php echo $menu_name->id; ?>" type="checkbox" name="mobile_menu[<?php echo $menu_name->id; ?>]" id="view<?php echo $key; ?>" autocomplete="off">
                </td>
			  
			  @endif
           </tr>		
		  @endforeach	
		</tbody>
		</table>

       </div>
      </div>
     </div>
    </div>
	
	@break
   @endforeach	
  </div>
 </div>

   <div class="form-row" id="accordion1">
         <div class="col-md-12">
          @foreach($menu as $key => $menu_name)
		  @php $menu_n='Customer Action'; @endphp
           <div id="accordion" class="accordion-wrapper mb-3">
            <div class="card">
             <div id="headingOne" class="card-header">
              <button value="{{$key}}" id="{{$menu_name->id}}" type="button" data-toggle="collapse" data-target="#cust{{$key}}" aria-expanded="true" aria-controls="collapseOne" class="text-left m-0 p-0 btn btn-link btn-block menu_id">
              <h5 class="m-0 p-0">{{$menu_n}}</h5>
             </button>
           </div>
        <div data-parent="#accordion" id="cust{{$key}}"  aria-labelledby="headingOne" class="collapse {{$cls}}">
        <div class="card-body">
		<table style="width: 100%;"  class="table table-hover table-striped table-bordered"> 
          <thead>
         
		   <tr>
			<th class="text-justify text-center">Customer Menu Action</th>
            <th class="text-justify text-center">Permission <input  class="all_cust_row" value="1" type="checkbox" name="" id="all_cust_row" autocomplete="off" onclick="all_cust('customer')"></th>
        
       
           </tr>
          </thead>		   
			<tbody>
		  @foreach($customer_menu_action as $key => $menu_name)
		  <tr>
				<td>
		          {{$menu_name->menu_name}}
                </td>
				@if(request()->route('id')) 
				<td>
		          <input {{($menu_name->id==$menu_name->customer_action_id) ? 'checked':''}} class="customer" value="<?php echo $menu_name->id; ?>" type="checkbox" name="cust_act[<?php echo $menu_name->id; ?>]" id="view<?php echo $key; ?>" autocomplete="off">
                </td>
			 @else
			    <td>
		          <input class="customer" value="<?php echo $menu_name->id; ?>" type="checkbox" name="cust_act[<?php echo $menu_name->id; ?>]" id="view<?php echo $key; ?>" autocomplete="off">
                </td>
			@endif	
			 
           </tr>		
		  @endforeach	
		</tbody>
		</table>
       </div>
      </div>
     </div>
    </div>
	
	@break
   @endforeach	
  </div>
 </div>
				   
		<div class="full-width-box text-center">
		  @if(request()->route('id'))
		   <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button>   
		  @else
		   <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
		  @endif
		    <a href="{{route('salesman_type_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>			
	      </form>
         </div> <!--form-row-->
        </div>	 <!--card-body-->	
	   </div>	<!--main-card mb-3 card-->  
      </div> <!--tab-pane tabs-animation fade show active-->
     </div> <!--tab-content-->
    </div> <!--app-main__inner-->
 @include('theme_layout/footer') 
 <script>
 function checkForm(form)
  {
     
    form.btnsubmit.disabled = true;
    return true;
  }

</script>

<script type="text/javascript">

	function allchecked1(menu)
      {
        jq('.applyAllrow').change(function () {

            jq('.'+menu).prop('checked', jq(this).prop("checked"));

         });
	   
       }

	  function all_cust(menu)
      {
        jq('.all_cust_row').change(function () {

            jq('.'+menu).prop('checked', jq(this).prop("checked"));

         });
	   
       }

	  jq(document).ready(function(){
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

});
	</script>