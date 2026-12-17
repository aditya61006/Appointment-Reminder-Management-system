<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\GoogleCalendarController;
class AppointmentController extends Controller
{
    public function index(Request $request) 
    {
        $search = $request->search;
        $status = $request->status;
        $sort = $request->sort ?? 'created_at';
        $direction = $request->direction ?? 'desc';
        $allowedSorts = [
            'created_at',
            'customer_name',
            'appointment_date',
            'appointment_time',
            'status'
        ];

        if (!in_array($sort, $allowedSorts)) {
            $sort = 'created_at';
        }

        if (!in_array($direction, ['asc','desc'])) {
            $direction = 'desc';
        }

        $appointments = Appointment::query()->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_email', 'like', "{$search}");
                });
            })->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })->orderBy($sort,$direction)->paginate(10)->withQueryString();
            
        return view('admin.appointments.index',compact('appointments'));
    }
    public function create(){
         return view('admin.appointments.create');
    }
    public function store(Request $request)
    {
       $validate = $request->validate([
        'customer_name'=>  'required|string|max:225',
         'customer_email'=> 'required|email',
         'phone'=> 'required|string|max:10',
         'appointment_date'=> 'required|date',
          'appointment_time'=> 'required',
          'description'=> 'nullable|string',
       ]);

       $appointment = Appointment::create($validate); // create query from appointment model 

        $googleCalendar = app(GoogleCalendarController::class);// Google Calendar controller call
        $googleCalendar->createEvent($appointment->id);
        
       return redirect()->route('admin.appointments.index')->with('success','Appointment created successfully');
       

    }

    public function edit($id){
        $appointment = Appointment::findOrFail($id);
        return view('admin.appointments.edit',compact('appointment'));
    }

    public function update(Request $request, $id ){
        $appointment = Appointment::findOrFail($id);

        $validate = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email'=> 'required|email',
            'phone' => 'required|string|max:10',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'status' => 'required|in:pending,completed,cancelled',
            'description' => 'nullable|string',
        ]);

        // error_log($appointment); 
        $appointment->update($validate);
        $googleCalendar = app(GoogleCalendarController::class);// Google Calendar controller call
        $googleCalendar->updateEvent($appointment->id);
        return redirect()->route('admin.appointments.index')->with('success','Appointment update successfully!');
    }

    public function view($id){
        $appointment = Appointment::findOrFail($id);
        return view('admin.appointments.show',compact('appointment'));
    }

    public function delete($id){
        $appointment = Appointment::findOrFail($id);

        $googleCalendar = app(GoogleCalendarController::class);// Google Calendar controller call
        $googleCalendar->deleteEvent($appointment->id);
        
        $appointment->delete();
        return redirect()->route('admin.appointments.index')->with('success','Appointment cancelled successfully!');
    }
}
