<?php
namespace App\Http\Controllers;
use App\Models\Appointment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', ['appointmentCount' => Appointment::count(), 'recentAppointments' => Appointment::latest()->take(5)->get()]);
    }
}
