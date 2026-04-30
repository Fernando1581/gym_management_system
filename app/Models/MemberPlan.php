<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MemberPlan extends Model
{
    protected $fillable = [
        'member_id', 
        'membership_plan', 
        'due_date', 
        'status'
    ];
    
    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}