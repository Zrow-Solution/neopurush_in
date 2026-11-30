<?php

namespace App\Http\Controllers\Subscription;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        // Base query
        $query = DB::table('subscriptions')
            ->select(
                'subscriptions.*',
                'users.first_name',
                'users.last_name',
                'users.email',
                'users.mobile',
                'users.file_url as user_image',
                'plan.name as plan_name',
                'plan.duration_value',
                'plan.duration as duration_type',
                'subscriptions_transactions.payment_type',
                'subscriptions_transactions.transaction_id'
            )
            ->leftJoin('users', 'users.id', '=', 'subscriptions.user_id')
            ->leftJoin('plan', 'plan.id', '=', 'subscriptions.plan_id')
            ->leftJoin('subscriptions_transactions', 'subscriptions_transactions.subscriptions_id', '=', 'subscriptions.id');

        // Apply date filters if provided
        if ($request->has('from_date') && !empty($request->from_date)) {
            $fromDate = Carbon::parse($request->from_date)->startOfDay();
            $query->where('subscriptions.created_at', '>=', $fromDate);
        }

        if ($request->has('to_date') && !empty($request->to_date)) {
            $toDate = Carbon::parse($request->to_date)->endOfDay();
            $query->where('subscriptions.created_at', '<=', $toDate);
        }

        // Get filtered subscriptions
        $subscriptions = $query->orderBy('subscriptions.id', 'desc')
            ->paginate(25)
            ->withQueryString();

        // Pass filter values back to view
        $filters = [
            'from_date' => $request->from_date,
            'to_date' => $request->to_date
        ];

        return view('subscription.subscription', compact('subscriptions', 'filters'));
    }

    public function setMerchant(Request $request)
    {
        $request->validate([
            'id'      => 'required|integer|exists:subscriptions,id',
            'enabled' => 'required|boolean',
        ]);

        $query = DB::table('subscriptions')->where('id', $request->id);

        if ($request->boolean('enabled')) {
            $updated = $query->whereNull('merchant_id')
                ->update(['merchant_id' => 'ZROW2']);
            $value = 'ZROW2';
        } else {
            $updated = $query->where('merchant_id', 'ZROW2')
                ->update(['merchant_id' => null]);
            $value = null;
        }

        return response()->json([
            'success'     => $updated > 0,
            'merchant_id' => $value,
        ]);
    }
}
