<?php

namespace App\Actions;

use App\Models\Service;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CreateServiceRequest
{
    public function handle(User $user, Service $service, array $formData, ?string $details = null): ServiceRequest
    {
        // Validate the input
        $validator = Validator::make([
            'form_data' => $formData,
            'details' => $details,
        ], [
            'form_data' => ['required', 'array'],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validator->fails()) {
            throw new \Illuminate\Validation\ValidationException($validator);
        }

        return DB::transaction(function () use ($user, $service, $formData, $details) {
            $serviceRequest = ServiceRequest::create([
                'user_id' => $user->id,
                'service_id' => $service->id,
                'details' => $details,
                'form_data' => $formData,
                'status' => 'pending',
                'submitted_at' => now(),
            ]);

            // If you have notification job, uncomment this
            // dispatch(new \App\Jobs\SendServiceRequestNotification($serviceRequest));

            return $serviceRequest;
        });
    }
}