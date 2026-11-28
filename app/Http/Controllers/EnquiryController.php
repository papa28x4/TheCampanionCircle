<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Mail\NewEnquiry;
use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EnquiryController extends Controller
{
    public function store(StoreEnquiryRequest $request): JsonResponse
    {
        // Silent honeypot drop (in case the request rule is relaxed)
        if ($request->filled('website')) {
            return response()->json([
                'message' => 'Thank you — your enquiry has been received.',
            ], 201);
        }

        $data = $request->safe()->except(['website']);
        $data['consent']    = $request->boolean('consent');
        $data['ip_address'] = $request->ip();
        $data['user_agent'] = substr((string) $request->userAgent(), 0, 255);

        $enquiry = Enquiry::create($data);

        try {
            Mail::to(config('enquiries.notify_address'))->send(new NewEnquiry($enquiry));
        } catch (Throwable $e) {
            // Never fail the user because of a mail transport issue — log it instead.
            report($e);
            Log::warning('Enquiry notification email failed', [
                'enquiry_id' => $enquiry->id,
                'error'      => $e->getMessage(),
            ]);
        }

        return response()->json([
            'message' => 'Thank you — your enquiry has been received. We will be in touch shortly.',
            'id'      => $enquiry->id,
        ], 201);
    }
}