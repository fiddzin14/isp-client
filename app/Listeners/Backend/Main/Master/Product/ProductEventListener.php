<?php

namespace App\Listeners\Backend\Main\Master\Product;

use App\Models\Main\ProductPriceHistory\ProductPriceHistory;

/**
 * Class ProductEventListener.
 */
class ProductEventListener
{
    /**
     * @var string
     */
    private $history_slug = 'Product';

    /**
     * @param $event
     */
    public function onPriceUpdated($event)
    {
        if ($event->old_price != $event->product->price) {
            //Insert history
            $hist = new ProductPriceHistory();
            $hist->product = $event->product->product_code;
            $hist->old_price = $event->old_price;
            $hist->new_price = $event->product->price;
            $hist->created_by = auth()->user()->id;
            $hist->save();
        }
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param \Illuminate\Events\Dispatcher $events
     */
    public function subscribe($events)
    {
        $events->listen(
            \App\Events\Backend\Main\Master\Product\PriceUpdated::class,
            'App\Listeners\Backend\Main\Master\Product\ProductEventListener@onPriceUpdated'
        );
    }
}
