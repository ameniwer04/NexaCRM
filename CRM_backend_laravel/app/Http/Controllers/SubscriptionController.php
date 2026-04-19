<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Subscription;

class SubscriptionController extends Controller
{
   public function clientIndex(Request $request)
{
    $clientId = auth()->user()->clientid;

    $subscriptions = DB::table('subscriptions')
        ->where('subscription_clientid', $clientId)
        ->select([
            'subscription_id',
            'subscription_gateway_product_name as subscription_name',
            'subscription_status',
            'subscription_final_amount as subscription_total',
            'subscription_gateway_interval as subscription_cycle',
            'subscription_date_started as subscription_date',
            'subscription_date_next_renewal as subscription_next_billing_date',
            'subscription_date_ended as subscription_end_date',
            'subscription_description',
        ])
        ->orderBy('subscription_created', 'desc')
        ->get();

    return response()->json($subscriptions);
}
}