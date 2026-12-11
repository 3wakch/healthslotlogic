<?php
namespace App\Http\Controllers;
use App\Models\Appointment;
use App\Services\ExpertSystem\InferenceEngine;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function create(): View { return view('appointments.create'); }

    public function store(Request $request, InferenceEngine $engine): View
    {
        $validated = $request->validate([
            'appointment_type' => ['required', 'in:general,specialist'],
            'consultation_type' => ['required', 'in:first,followup'],
            'documents_provided' => ['required', 'boolean'],
            'confirmation_received' => ['required', 'boolean'],
        ], [
            'appointment_type.required' => 'Veuillez sélectionner un type de rendez-vous.',
            'appointment_type.in' => 'Choisissez Général ou Spécialiste.',
            'consultation_type.required' => 'Veuillez préciser le type de consultation.',
            'consultation_type.in' => 'Choisissez Première consultation ou Suivi.',
            'documents_provided.required' => 'Veuillez indiquer si les documents ont été fournis.',
            'documents_provided.boolean' => 'La réponse concernant les documents est invalide.',
            'confirmation_received.required' => 'Veuillez indiquer si le rendez-vous est confirmé.',
            'confirmation_received.boolean' => 'La réponse concernant la confirmation est invalide.',
        ]);
        $facts = $validated;
        $facts['documents_provided'] = filter_var($validated['documents_provided'], FILTER_VALIDATE_BOOLEAN);
        $facts['confirmation_received'] = filter_var($validated['confirmation_received'], FILTER_VALIDATE_BOOLEAN);

        $appointment = Appointment::create($facts);
        $analysis = $engine->analyze($facts);
        $explanation = empty($analysis['activated_rules'])
            ? 'Aucune règle du système expert n’a été activée.'
            : 'Règles activées : '.implode(', ', $analysis['activated_rules']);

        $appointment->inferenceResult()->create([
            'activated_rules' => $analysis['activated_rules'],
            'deductions' => $analysis['deductions'],
            'explanation' => $explanation,
        ]);
        $appointment->load('inferenceResult');

        return view('appointments.result', compact('appointment', 'analysis'));
    }

    public function result(Appointment $appointment, InferenceEngine $engine): View
    {
        $appointment->load('inferenceResult');
        $analysis = $engine->analyze($appointment->only([
            'appointment_type', 'consultation_type', 'documents_provided', 'confirmation_received',
        ]));
        return view('appointments.result', compact('appointment', 'analysis'));
    }

    public function history(): View
    {
        return view('appointments.history', ['appointments' => Appointment::with('inferenceResult')->latest()->paginate(10)]);
    }
}
