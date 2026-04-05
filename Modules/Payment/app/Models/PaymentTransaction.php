<?php

namespace Modules\Payment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Order\Models\Order;
use Modules\User\Models\User;

// use Modules\Payment\Database\Factories\PaymentTransactionFactory;

class PaymentTransaction extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'order_id',
        'user_id',
        'payment_id',
        'transaction_num',
        'status',
    ];

    // protected static function newFactory(): PaymentTransactionFactory
    // {
    //     // return PaymentTransactionFactory::new();
    // }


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
