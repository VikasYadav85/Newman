<div class="container ">

<h5> <i style="color:#00b5e6;" class="fas fa-light fa-align-left"></i> Company details </h5>
<p>Provide the name and site of the main office.</p>

<div class="row">
<div  class="col-md-12 offset-md-2 text-center">
<form class="form-horizontal text-center" action="/action_page.php" method="post">

<div class="form-row form-group text-center">
    <label class="control-label col-sm-2" for="company">Company<span style="color:red;" >*</span></label>
    <div class="col-sm-5">
    <input type="text" class="form-control" name="copany" id="company" >
    </div>
</div>

<div class="form-row form-group">
    <label class="control-label col-sm-2" for="email">Country<span style="color:red;" >*</span></label>
    <div class="col-sm-5">
    <select class="mb-2 form-control" name="country" id="country" > 
   
   </select>
    </div>
</div>

<div class="form-row form-group">
    <label class="control-label col-sm-2" for="address">Address<span style="color:red;" >*</span></label>
    <div class="col-sm-5">
    <input type="text" class="form-control" name="address" id="address" >
    </div>
</div>



<div class="form-row form-group">
    <label class="control-label col-sm-2" for="apt_suite">Apt/Suite</label>
    <div class="col-sm-5">
    <input type="text" class="form-control" name="apt_suite" id="apt_suite" >
    </div>
</div>

<div class="form-row form-group">
    <label class="control-label col-sm-2" for="citye">City<span style="color:red;" >*</span></label>
    <div class="col-sm-5">
    <input type="text" class="form-control" name="city" id="city" >
    </div>
</div>

<div class="form-row form-group">
    <label class="control-label col-sm-2" for="state">State<span style="color:red;" >*</span></label>
    <div class="col-sm-5">
    <select class="mb-2 form-control" name="state" id="state" > 
   
   </select>
    </div>
</div>

<div class="form-row form-group">
    <label class="control-label col-sm-2" for="postal_code">Postal Code<span style="color:red;" >*</span></label>
    <div class="col-sm-5">
    <input type="text" class="form-control" name="postal_code" id="postal_code" >
    </div>
</div>

<div class="form-group">
    <div class="col-sm-offset-1 col-sm-8">
    <button type="company_submit" class="btn btn-outline-primary">Submit</button>
    </div>
</div>
</form>

</div>
</div>



</div>


<script>

    // var jq = $.noConflict();
    // jq(document).ready(function(){

	//     $('#country').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	// 	$('#state').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
       
    //     get_country(); 
    //     get_state(); 

    // });
    // alert("hello");


    // function get_country()
    // {
    //   jq.ajax({
    //     url: "{{ URL('get_asset_company_country/') }}",       
    //     type:"GET",
    //     success:function(respons)
    //     {
    //     if(respons)
    //     {
    //       jq('#country').html(respons);
    //       $('#country').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    //       $('#country')[0].sumo.reload();  
    //     }
    //   }
    // });
    // } 

    // function get_state()
    // {
    //   jq.ajax({
    //     url: "{{ URL('get_asset_company_state/') }},       
    //     type:"GET",
    //     success:function(respons)
    //     {
    //     if(respons)
    //     {
    //       jq('#state').html(respons);
    //       $('#state').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    //       $('#state')[0].sumo.reload();  
    //     }
    //   }
    // });
    // } 



</script>
















