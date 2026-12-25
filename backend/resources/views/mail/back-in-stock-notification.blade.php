<x-mail::message>
# Good news! It's back in stock!

Hello {{$user->first_name}},

The item you've been waiting for is now available at Sellora! Don't miss your chance to grab it before it's gone again.

<x-mail::panel>
    **Name:** {{ $productItem->product->name}}
    
    **SKU:** {{ $productItem->sku}}

    **Price:** {{number_format($productItem->price, 2)}}

    **Available Quantity:** {{ $productItem->availableQty()}}

</x-mail::panel>


Don't miss out! Shop now before it sells out again.

<x-mail::button :url="config('app.frontend_url') . 'product' . $productItem->product->slug">
Shop Now
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
