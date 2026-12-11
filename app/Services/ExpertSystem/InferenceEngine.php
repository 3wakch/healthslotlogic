<?php
namespace App\Services\ExpertSystem;

class InferenceEngine
{
    public function analyze(array $facts): array
    {
        $activatedRules = [];
        $deductions = [];
        $trace = [];

        // Rule 1: confirmed appointment with documents still missing.
        if ($facts['confirmation_received'] && ! $facts['documents_provided']) {
            $activatedRules[] = 'R1';
            $deductions[] = 'Le patient doit apporter les documents manquants.';
            $trace[] = ['rule' => 'R1', 'condition' => 'Rendez-vous confirmé ET documents manquants', 'status' => 'Activée', 'result' => 'Apporter les documents manquants.'];
        }

        // Rule 2: first consultation.
        if ($facts['consultation_type'] === 'first') {
            $activatedRules[] = 'R2';
            $deductions[] = 'Le patient doit apporter une pièce d’identité.';
            $trace[] = ['rule' => 'R2', 'condition' => 'Première consultation', 'status' => 'Activée', 'result' => 'Apporter une pièce d’identité.'];
        }

        // Rule 3: confirmed specialist follow-up.
        if ($facts['appointment_type'] === 'specialist'
            && $facts['consultation_type'] === 'followup'
            && $facts['confirmation_received']) {
            $activatedRules[] = 'R3';
            $deductions[] = 'Le patient devrait vérifier que son dossier administratif précédent est disponible.';
            $trace[] = ['rule' => 'R3', 'condition' => 'Rendez-vous spécialiste ET suivi ET confirmé', 'status' => 'Activée', 'result' => 'Vérifier la disponibilité du dossier administratif précédent.'];
        }

        return ['activated_rules' => $activatedRules, 'deductions' => $deductions, 'trace' => $trace];
    }
}
