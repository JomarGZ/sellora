<?php

namespace App\Jobs;

use App\Models\BackInStockSubscription;
use App\Models\Product;
use App\Models\ProductItem;
use App\Notifications\BackInStockNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class NotifyBackInStockJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(Protected ProductItem $productItem)
    {
        
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (!$this->productItem->inStock()) {
            return;
        }

        BackInStockSubscription::with('user')
            ->where('product_item_id', $this->productItem->id)
            ->whereNull('notified_at')
            ->chunkById(100, function ($subscriptions) {
                foreach ($subscriptions as $subscription) {
                    if ($subscription->notified_at) {
                        continue;
                    }
                    $subscription->user->notify(new BackInStockNotification($this->productItem));
                    $subscription->notified_at = now();
                    $subscription->save();
                }
            });
    }
}
