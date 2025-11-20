<?php

namespace App\Events\Backend\Main\Master\Product;

use Illuminate\Queue\SerializesModels;

/**
 * Class PriceUpdated.
 */
class PriceUpdated
{
    use SerializesModels;

    /**
     * @var
     */
    public $product;

    /**
     * @var
     */
    public $old_price;

    /**
     * @param $product
     * @param $old_price
     */
    public function __construct($product, $old_price)
    {
        $this->product = $product;
        $this->old_price = $old_price;
    }
}
