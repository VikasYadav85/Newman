<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\GLMasterModel;   
use App\Models\OpeningBalanceFYModel;
use App\Models\FinancialYearModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Session;

class DailyClosingBalanceUpdateCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'closing:balance';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $financial_year =FinancialYearModel::all()->sortByDesc('id')->where('status', '=', 'active')->first();
         
            $now = Carbon::now();
            $date=date_create($now);
            date_sub($date,date_interval_create_from_date_string("1 days"));
            $yesterday= date_format($date,"Y-m-d"); 

            $gl= GLMasterModel::where('status','active')->get(); 
            foreach($gl as $gl_details){
                 
                  $journal_details = DB::table('tbl_journal_entry_details')
                  ->select('credit','debit','id','gl_id')
                 
                  ->where('tbl_journal_entry_details.gl_id',$gl_details->id)->where('is_approve', '1')->whereDate('created_at', '=', $yesterday) ;
                
                  $reversal_details = DB::table('tbl_reversal_journal_entry_details')->select('credit','debit','id','gl_id')->where('gl_id',$gl_details->id)->where('is_approve', '1')
                  ->whereDate('created_at', '=', $yesterday);
      
                  $debit_vendor_details = DB::table('tbl_debit_note_vendor_details')->select('credit','debit','id','gl_id')->where('gl_id',$gl_details->id)->where('is_approve', '1')
                  ->whereDate('created_at', '=', $yesterday);
      
                  $credit_note_vendors_details = DB::table('tbl_debit_not_customer_details')->select('credit','debit','id','gl_id')->where('gl_id',$gl_details->id)->where('is_approve', '1')->whereDate('created_at', '=', $yesterday);
      
                  $debit_customer_details = DB::table('tbl_credit_note_detail')->select('credit','debit','id','gl_id')->where('gl_id',$gl_details->id)->where('is_approve', '1')
                  ->whereDate('created_at', '=', $yesterday);
 
                  $bank_posting_details = DB::table('tbl_bank_posting_details')->select('credit','debit','id','gl_id')->where('gl_id',$gl_details->id)->where('is_approve', '1')
                  ->whereDate('created_at', '=', $yesterday);

                  $reverse_bank_details = DB::table('tbl_reverse_bank_posting_details')->select('credit','debit','id','gl_id')->where('gl_id',$gl_details->id)->where('is_approve', '1')
                  ->whereDate('created_at', '=', $yesterday);

                  $credit_note_debit_details = DB::table('tbl_credit_note_customer_details')->select('credit','debit','id','gl_id')->where('gl_id',$gl_details->id)->where('is_approve', '1')
                  ->whereDate('created_at', '=', $yesterday) 
                  ->unionAll($reverse_bank_details)
                  ->unionAll($bank_posting_details)
                  ->unionAll($journal_details)
                  ->unionAll($reversal_details)
                  ->unionAll($debit_vendor_details)
                  ->unionAll($credit_note_vendors_details)
                  ->unionAll($debit_customer_details)
                  ->get(); 
      
                  $total_credit=0;
                  $total_debit=0; 
                  $opening_balance1=OpeningBalanceFYModel::select('tbl_opening_balance_f_y.nu_open_amount','tbl_opening_balance_f_y.ch_open_type')
                  ->whereDate('created_at',$yesterday) 
                  ->where('gl_id',$gl_details->id)->first();
      
                 if($opening_balance1!=''){
                    $opening_balance=$opening_balance1->nu_open_amount;
                    $accounttype=$opening_balance1->ch_open_type;
                  }else{
                      $opening_balance=0;
                      $accounttype='Cr';
                  }
      
                  foreach($credit_note_debit_details as $jv_details){
                      if($jv_details->debit>0){
                          if($accounttype=='Cr'){
                             $clb = $opening_balance-$jv_details->debit;
                             $accounttype=($clb>0 ? 'Cr':'Dr');
                          }else{
                             $clb = $opening_balance+$jv_details->debit;
                             
                          }
                      }
                      else{
                            if($accounttype=='Cr'){
                              $clb = $opening_balance+$jv_details->credit;
                             
                         }else{
                               $clb = $opening_balance-$jv_details->credit;
                               $accounttype=($clb>0 ? 'Dr':'Cr');
      
                            }
      
                      }
                      
                  
                      $opening_balance=abs($clb);
                  }
                
                        $data = new OpeningBalanceFYModel;	
                        $data->company_code = 1;
                        $data->fin_start_date = $financial_year->start_date;
                        $data->fin_end_date = $financial_year->end_date;
                        $data->gl_id = $gl_details->id;
                        $data->created_by = 1;
                        $data->nu_open_amount = $opening_balance;
                        $data->ch_open_type = $accounttype;
                        $data->save();

                       
               } 
      }
}
