<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUS_TRANSITIONS = [
        'pendiente' => ['pagado', 'cancelado'],
        'pagado' => ['preparando', 'enviado', 'cancelado'],
        'preparando' => ['enviado', 'cancelado'],
        'enviado' => ['entregado'],
        'entregado' => [],
        'cancelado' => [],
    ];

    public function allowedStatuses(): array
    {
        return [$this->status, ...self::STATUS_TRANSITIONS[$this->status]];
    }

    public function updateStatusDetails(array $data): void
    {
        \Illuminate\Support\Facades\DB::transaction(function () use ($data) {
            $order = self::query()->lockForUpdate()->findOrFail($this->id);

            if (!in_array($data['status'], $order->allowedStatuses(), true)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'status' => 'La transición de estado solicitada no está permitida.',
                ]);
            }

            if ($data['status'] === 'cancelado' && $order->status !== 'cancelado') {
                foreach ($order->items()->orderBy('product_id')->get() as $item) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }

            $order->update($data);
        });
    }

    protected $fillable = [
        'user_id',
        'client_id',
        'address_id',
        'total',
        'status',
        'carrier',
        'tracking_number',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_items')
            ->withPivot('quantity', 'unit_price', 'subtotal');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}