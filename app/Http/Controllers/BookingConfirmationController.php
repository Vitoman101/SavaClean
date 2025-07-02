<?php

namespace App\Http\Controllers;

use App\Models\BookingAssignment;
use App\Services\CleanerAssignmentService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BookingConfirmationController extends Controller
{
    /**
     * Confirm booking assignment via one-click URL
     */
    public function confirm(string $token): Response
    {
        $assignment = BookingAssignment::where('confirmation_token', $token)
            ->where('status', 'pending')
            ->where('token_expires_at', '>', now())
            ->first();

        if (!$assignment) {
            return response()->view('booking-confirmation.expired');
        }

        // Accept the assignment
        $assignment->accept();
        
        // Update booking status
        $assignment->booking->update(['status' => 'confirmed']);

        return response()->view('booking-confirmation.accepted', [
            'booking' => $assignment->booking,
            'cleaner' => $assignment->cleaner,
        ]);
    }

    /**
     * Reject booking assignment via one-click URL
     */
    public function reject(string $token, Request $request): Response
    {
        $assignment = BookingAssignment::where('confirmation_token', $token)
            ->where('status', 'pending')
            ->where('token_expires_at', '>', now())
            ->first();

        if (!$assignment) {
            return response()->view('booking-confirmation.expired');
        }

        $reason = $request->input('reason', 'No reason provided');

        // Reject the assignment
        $assignment->reject($reason);

        // Add cleaner to rejection list for this booking
        $assignment->booking->addRejectedCleaner($assignment->cleaner_id);

        // Try to reassign to another cleaner
        $assignmentService = new CleanerAssignmentService();
        $newAssignment = $assignmentService->reassignBooking($assignment->booking, $assignment->cleaner);

        if ($newAssignment) {
            // Send notification to new cleaner
            $telegramService = new \App\Services\TelegramNotificationService();
            $telegramService->sendAssignmentNotification($newAssignment);
        }

        return response()->view('booking-confirmation.rejected', [
            'booking' => $assignment->booking,
            'reassigned' => (bool) $newAssignment,
        ]);
    }
}
