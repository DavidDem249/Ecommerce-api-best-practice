<?php

namespace Modules\Payment\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePaymentTransactionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'order_id' => ['sometimes', 'exists:orders,id'],
            'user_id' => ['sometimes', 'exists:users,id'],
            'payment_id' => ['sometimes', 'exists:payments,id'],
            'transaction_num' => ['nullable', 'string'],
            'status' => ['sometimes', 'in:pending,completed,failed'],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
