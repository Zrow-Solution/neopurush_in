<?php

namespace Modules\Subscriptions\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SubscriptionTransactions extends BaseModel
{
    use HasFactory;

    protected $table = 'subscriptions_transactions';

    protected $fillable = ['subscriptions_id', 'user_id', 'amount', 'tax_data', 'payment_type', 'payment_status', 'transaction_id',  'other_transactions_details'];

    protected static function newFactory()
    {
        return \Modules\Subscriptions\Database\factories\SubscriptionTransactionsFactory::new();
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class, 'subscriptions_id', 'id');
    }

    protected static function booted()
    {
        static::created(function ($txn) {
            if ($txn->payment_type !== 'sabpaisa') {
                return;
            }

            $sub = \Modules\Subscriptions\Models\Subscription::find($txn->subscriptions_id);

            if (!$sub || !empty($sub->merchant_id)) {
                return;
            }

            $pending = \Modules\Subscriptions\Models\Subscription::where('user_id', $txn->user_id)
                ->where('status', 'pending')
                ->where('payment_id', 'like', 'ORD\_%')
                ->where('id', '!=', $sub->id)
                ->orderByDesc('id')
                ->first();

            if ($pending) {
                $sub->update(['merchant_id' => $pending->merchant_id]);
                $pending->delete();   // pending row ka kaam khatam
            }
        });
    }
}
