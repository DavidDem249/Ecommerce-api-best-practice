<?php

namespace App\Modules\Payment\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Order\Models\Order;
use Modules\Payment\Models\Payment;
use Modules\User\Models\User;

class PaymentTransaction extends Model
{
    /** @use HasFactory<\Database\Factories\PaymentTransactionFactory> */
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'payment_id',
        'transaction_num',
        'status',
    ];

    /**
     * Une transaction appartient à une commande.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Une transaction appartient à un utilisateur.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Une transaction appartient à un paiement.
     */
    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}
