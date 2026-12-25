<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Models\ProductItem;
use Illuminate\Http\Request;

class StockSubscriptionController extends ApiController
{
    public function store(Request $request)
    {
        $request->validate([
            'product_item_id' => 'required|exists:product_items,id'
        ]);

        $user = $request->user();

        $existingSubscription = $user->stockSubscriptions()->where('product_item_id', $request->product_item_id)->first();
        $productItem = ProductItem::findOrFail($request->product_item_id);
        if ($productItem->qty > 0) {
            return $this->error(message: 'This product item is already in stock. You cannot subscribe to notifications for it.', code: 400);
        }
        if ($existingSubscription) {
            return $this->error('You are already subscribed to notifications for this product item.', 400);
        }


        $subscription = $user->stockSubscriptions()->create([
            'product_item_id' => $request->product_item_id
        ]);

        return $this->success($subscription, 'Subscription created successfully.');
    }

    public function destroy(int $id)
    {
        $subscription = request()->user()->stockSubscriptions()->find($id);

        if(!$subscription) {
            return $this->error('Subscription not found.', 404);
        }

        $subscription->delete();

        return $this->success(message: 'Subscription deleted successfully.');
    }
}
