<?php

namespace App\Presentations\ControllPanel\Requests;

use Illuminate\Foundation\Http\FormRequest;
class CreateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id' => 'required|integer|exists:clients,id',
            'pickupLocation' => 'required|string|max:255',
            'pickupLatitude' => 'required|numeric',
            'pickupLongitude' => 'required|numeric',
            'dropoffLocation' => 'required|string|max:255',
            'dropoffLatitude' => 'required|numeric',
            'dropoffLongitude' => 'required|numeric',
        ];
    }
}
