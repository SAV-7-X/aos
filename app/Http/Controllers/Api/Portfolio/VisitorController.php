<?php

namespace App\Http\Controllers\Api\Portfolio;

use App\Http\Controllers\Controller;
use App\Jobs\ContactMailJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class VisitorController extends Controller
{
    public function checkVisitor(Request $request)
    {
        try {
            if ($request->id == null) {
                return response()->json([
                    'message' => 'Visitor ID is required',
                    'data' => []
                ], 400);
            }

            $visitor = DB::table('visitors')->where('id', $request->id)->first();

            if (!$visitor) {
                return response()->json([
                    'message' => 'Visitor not found',
                    'data' => []
                ], 404);
            }

            return response()->json([
                'message' => 'Visitor data retrieved successfully',
                'data' => [
                    'id' => $visitor->id,
                    'name' => $visitor->name ?? '',
                    'ip_address' => $visitor->ip_address ?? '',
                    'company_name' => $visitor->company_name ?? '',
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'An error occurred while processing your request',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function addVisitor(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'ip_address' => 'nullable|ip',
                'company_name' => 'nullable|string|max:255',
            ]);

            $id = DB::table('visitors')->insertGetId([
                'name' => $validated['name'],
                'ip_address' => $validated['ip_address'] ?? null,
                'company_name' => $validated['company_name'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'message' => 'Visitor added successfully',
                'data' => ['id' => $id]
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Failed to add visitor',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function mail(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255', 
                'email' => 'required|email',
                'subject' => 'required|string|max:255',
                'message' => 'required|string',
            ]);
            

            dispatch(new ContactMailJob(
                $validated['name'],
                $validated['email'],
                $validated['subject'],
                $validated['message']
            ));
           

            return response()->json([
                'message' => 'Email sent successfully',
                'data' => [
                    'email' => $validated['email'],
                    'subject' => $validated['subject'],
                    'message' => $validated['message'],
                ]
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Failed to send email',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
