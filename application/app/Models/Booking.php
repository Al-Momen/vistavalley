<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    public function villa()
    {
        return $this->belongsTo(Villa::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function deposit()
    {
        return $this->hasOne(Deposit::class);
    }

    public function statusBadge($status)
    {
        $html = '';
        if ($this->status == 2) {
            $html = '<span class="badge badge--warning">' . trans('Pending') . '</span>';
        } elseif ($this->status == 1) {
            $html = '<span class="badge badge--success">' . trans('Approved') . '</span>';
        } elseif ($this->status == 3) {
            $html = '<span class="badge badge--success">' . trans('Succeed') . '</span>';
        }elseif ($this->status == 4) {
            $html = '<span class="badge badge--success">' . trans('Succeed') . '</span>';
        } elseif ($this->status == 5) {
            $html = '<span class="badge badge--danger">' . trans('Rejected') . '</span>';
        } else {
            $html = '<span><span class="badge badge badge--secondary">' . trans('Initiated') . '</span></span>';
        }
        return $html;
    }
}
