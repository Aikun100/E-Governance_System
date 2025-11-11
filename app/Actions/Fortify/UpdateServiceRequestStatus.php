<?php

namespace App\Actions;

use App\Models\ServiceRequest;
use Illuminate\Support\Facades\DB;
use Lorisleiva\Actions\Action;

class UpdateServiceRequestStatus extends Action
{
    public function handle(ServiceRequest $serviceRequest, string $status, ?string $adminNotes = null): ServiceRequest
    {
        return DB::transaction(function () use ($serviceRequest, $status, $adminNotes) {
            $updates = ['status' => $status];
            
            if ($status === 'under_review' && !$serviceRequest->processed_at) {
                $updates['processed_at'] = now();
            } elseif ($status === 'completed' && !$serviceRequest->completed_at) {
                $updates['completed_at'] = now();
            }

            if ($adminNotes) {
                $updates['admin_notes'] = $adminNotes;
            }

            $serviceRequest->update($updates);

            dispatch(new \App\Jobs\SendStatusUpdateNotification($serviceRequest));

            return $serviceRequest->fresh();
        });
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:pending,under_review,approved,rejected,completed'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('admin');
    }
}