<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactSubmissionController
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate(['name' => ['required', 'string', 'max:120'], 'email' => ['required', 'email:rfc', 'max:190'], 'subject' => ['required', 'string', 'max:190'], 'message' => ['required', 'string', 'max:10000']]);
        $message = ContactMessage::create([...$validated, 'ip_address' => $request->ip(), 'user_agent' => $request->userAgent()]);
        return response()->json(['data' => ['id' => $message->id, 'status' => 'received']], 201);
    }
}
