<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcessSalaryDetails extends Model
{
    use HasFactory;
    protected $table='process_salary_details';

    protected $fillable = [
        'header_id',
        'month',
        'emp_id',
        'total_month_days',
        'total_working_days',
        'earning',
        'basic_pay',
        'total_payment_days',
        'commission',
        'accommodation',
        'total_earning',
        'deduction',
        'penalty',
        'advance',
        'total_payment',
        'total_payee',
        'total_local_service_tax',
        'nssf',
        'employee_p',
        'employer',
        'total_tax_deduction',
        'total_deduction',
        'net_payment',
        'status',
        
    ];

    public function header()
    {
        return $this->belongsTo(ProcessSalary::class);
    }

}
