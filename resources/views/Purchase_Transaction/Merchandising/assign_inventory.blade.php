@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Assign Back Inventory
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20">
	  </i> Back</a> 
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	 <form id="assignmaterial_form" class="" action="{{ route('assign_inventory_store') }}" method="post" onsubmit="return checkForm(this);"

>
			{{ csrf_field() }}
	  <div class="form-group row"> 	
	  @include('Common_dropdown.commonDropdown', ['type' => 'customer', 'customerdata' => $customer])      
		 </div>    
		  
<!--  add row -->
	<section> 		
	   <div class="panel panel-footer" >
		<table class="table table-bordered" id="myTable4" style="table-layout: fixed;">
		 <thead>
		  <tr>
			<th style="width:55%; text-align: center;">Material </th>
			<th style="width:30%; text-align: center;">UOM</th>	
			<th >Action</th>
          </tr>
		 </thead>
							  
		 <tbody id="dynmic_row">
		  <tr id="row_0">
			<td style="width: 50%;" id="mitem_0" > 
			 <select type="text" id="get_material_0" name="material_name[]" class="form-control" required="">
			 <option value=""></option>
			 @foreach($material as $material_name)
			 <option value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}</option>
			 @endforeach
			 </select> 
			</td>
			<td id="uitem_0" style="width: 30%;">
			 <select  id="uom_0" name="uom[]" class="form-control"> 
			 <option value=""></option> </select> 
			</td> 
			<td>
			 <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,0)">
			  <i class="fa fa-trash" aria-hidden="true" ></i></button>
			</td> 
		   </tr>
	      </tbody> 
        </table>
					 
		    <td>
			   <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			   <i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
		    </td> 
			
       </div>      <!--panel panel-footer-->
        </section>
		

<!--  End add row -->	

		
	   <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Update</button> 
			@else
			<button id="submit" class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Save</button> 
			@endif
			<a href="{{route('assign_inventory_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>      <!--row-->
	 </form>
	   
	   
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
 <script>
	 function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}


		var jq = $.noConflict();

		jq(document).ready(function(){
			 jq("#back").click(function(){
				   window.history.back();
			   }) 
			   <!--Trading Center-->
		$('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		
		$('#customer').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 
   });

<!-- reset value-->
<!--total calculation-->
<!--end calculation -->
<!--add row -->
		var i=0;
		jq('.addRow').on('click',function(){
		i++;
		addRow(i);
		});

		$('#get_material_0').change(function(){
		var material_id1 = jq('#get_material_0').val();

		var row=0;
		get_material_details(material_id1,row);
		});
		function addRow(value){
		
		var tr='<tr id="row_'+value+'">'+
		'<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'" name="material_name[]" class="form-control get_material" required=""></td>'+

		'<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control"><option value=""></option></select> </td>'+

		' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
		jq('#dynmic_row').append(tr);


		get_material(value);

		jq('#get_material_'+value+'').click(function(){
			
		var material_id = jq('#get_material_'+value+'').val();
		get_material_details(material_id,value);

		setTimeout(function(){
		var uom_id = jq('#uom_'+value+'').val();

		reset_value1(value);
		 
		get_material_price(uom_id,material_id,value);
		get_material_alt_packing_size(uom_id,material_id,value);

		}, 1000);
		});
		
<!--get_material_price-->
		function get_material_price(uom_id1,material_id1,row){
			
		jq.ajax({
		url: "{{ URL('get_material_price2') }}"+"/" +uom_id1+'/'+material_id1,
		type:"GET",

		success:function(respons){
		
		if(respons)
		{
		//document.getElementById('price_'+row+'').value =respons;
		 // document.getElementById('lprice_'+row+'').innerHTML  = new Intl.NumberFormat('en-IN', { minimumFractionDigits: 2 }).format(respons);
		}
		}
		});
		}
		jq('#uom_'+value+'').change(function(){
			
		var uom_id = jq('#uom_'+value+'').val();
		var material_id = jq('#get_material_'+value+'').val();
		
		reset_value1(value); 
		
		get_material_price(uom_id,material_id,value);
		get_material_alt_packing_size(uom_id,material_id1,value);

		});
		};
<!--end add row -->
<!--get_material_uom-->
	function get_material_details(material_id1,row){
		
		jq.ajax({
		url: "{{ URL('get_material_detailsUom3/') }}"+"/" +material_id1+'/'+row,
		type:"GET",

		success:function(respons)
		{
		if(respons)
		{
		jq('#uom_'+row+'').html(respons);
		}
		 }
		  });
		}

<!--get_material_name-->
		function get_material(value){ 
		jq.ajax({
		url: "{{ URL('get_material2/') }}",
		type:"GET",

		success:function(respons){
		
		if(respons)
		{
		jq('#get_material_'+value+'').html(respons);
		 $('#get_material_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 $('#get_material_'+value+'')[0].sumo.reload(); 
		}
		 }
		  });
		 }
		<!-- Deleting row-->
		function deleteRow(r,row) {

		if(row==0){
			Swal.fire({
				  icon: 'error',
				  title: 'you can not remove first row!',
				})
		
		}
		else{

		var i = r.parentNode.parentNode.rowIndex;
		document.getElementById("myTable4").deleteRow(i);
		}
		calculate();
		}

</script>
       
