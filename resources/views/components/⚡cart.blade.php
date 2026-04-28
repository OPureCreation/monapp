<?php

use Livewire\Component;

class Cart extends Component
{
    public $items = [];

    public function add($id)
    {
        $product = Product::find($id);

        $this->items[$id] = [
            'id' => $id,
            'name' => $product->name,
            'price' => $product->price,
            'qty' => ($this->items[$id]['qty'] ?? 0) + 1
        ];
    }

    public function remove($id)
    {
        unset($this->items[$id]);
    }

    public function getTotalProperty()
    {
        return collect($this->items)
            ->sum(fn ($i) => $i['price'] * $i['qty']);
    }
}
?>

<div>
    {{-- Live as if you were to die tomorrow. Learn as if you were to live forever. - Mahatma Gandhi --}}
</div>