<?php

namespace App\Actions;

use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Lorisleiva\Actions\Action;

class CreateServiceRequest extends Action
{
    public function handle(User $user, Service $service, array $formData, ?string $details = null): ServiceRequest
    {
        return DB::transaction(function () use ($user, $service, $formData, $details) {
            $serviceRequest = ServiceRequest::create([
                'user_id' => $user->id,
                'service_id' => $service->id,
                'details' => $details,
                'form_data' => $formData,
                'status' => 'pending',
                'submitted_at' => now(),
            ]);

            // Dispatch notification job
            dispatch(new \App\Jobs\SendServiceRequestNotification($serviceRequest));

            return $serviceRequest;
        });
    }

    public function rules(): array
    {
        return [
            'form_data' => ['required', 'array'],
            'details' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function authorize(): bool
    {
        return auth()->check();
    }
}