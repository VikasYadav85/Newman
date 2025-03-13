<?php

namespace App\Http\Controllers;
use App\Models\CountryTypeModel;
use App\Models\WarehouseModel;

use Illuminate\Http\Request;

class AssetCompanyController extends Controller
{
    //
   
    public function get_country()
	{
		$country =CountryTypeModel::all()->sortByDesc('id')->where('status', '=', 'active');

	   	 
		
        ?>
		<option  value="">     </option>

        <?php

		foreach($country as $country_name)
		  {
			?>
			  <option value="<?php echo $country_name->id ?>"  ><?php echo $country_name->country_code.' - '.ucfirst($country_name->country_name) ?></option>	
		    <?php 	
		  }
	 } 
}
