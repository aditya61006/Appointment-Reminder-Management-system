<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Reminder;
use Illuminate\Http\Request;

class ReminderController extends Controller
{
    public function index(Request $request){
        $reminders = Reminder::with('appointment')->latest()->get();
        return view('admin.reminders.index',compact('reminders'));
    }

    public function create($appointment_id){
        $appointment = Appointment::where('status','pending')->findOrFail($appointment_id);
        return view('admin.reminders.create',compact('appointment'));

    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'reminder_types' => 'required|array|min:1',
            'reminder_types.*' => 'required|in:15_minutes,30_minutes,1_hour,1_day',
            'message' => 'nullable|string',
        ]);

        $appointment = Appointment::where('status', 'pending')
            ->findOrFail($validated['appointment_id']);

        $appointmentDateTime = \Carbon\Carbon::parse(
            $appointment->appointment_date . ' ' . $appointment->appointment_time
        );

        foreach ($validated['reminder_types'] as $type) {

            $reminderAt = $appointmentDateTime->copy();

            switch ($type) {
                case '15_minutes':
                    $reminderAt->subMinutes(15);
                    break;

                case '30_minutes':
                    $reminderAt->subMinutes(30);
                    break;

                case '1_hour':
                    $reminderAt->subHour();
                    break;

                case '1_day':
                    $reminderAt->subDay();
                    break;
            }

            if ($reminderAt->isPast()) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'reminder_types' => 'One or more selected reminder times have already passed.'
                    ]);
            }

            $exists = Reminder::where('appointment_id', $appointment->id)
                ->where('reminder_type', $type)
                ->exists();

            if ($exists) {
                return back()->withInput()->withErrors([
                        'reminder_types' => "The {$type} reminder already exists for this appointment."
                    ]);
            }

            Reminder::create([
                'appointment_id' => $appointment->id,
                'reminder_type' => $type,
                'reminder_at' => $reminderAt,
                'message' => $validated['message'] ?? null,
                'status' => 'pending',
            ]);
        }

        return redirect()
            ->route('admin.reminders.index')
            ->with('success', 'Reminders created successfully!');
    }
}

