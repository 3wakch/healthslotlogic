<?php
namespace App\Services\ExpertSystem;
class Rules { public function all(): array { return [
 ['id'=>'R1','name'=>'Documents manquants','when'=>'Rendez-vous confirmé ET documents manquants','condition'=>fn($f)=>$f['confirmation_received'] && !$f['documents_provided'],'deduction'=>'Le patient doit apporter les documents manquants.'],
 ['id'=>'R2','name'=>'Première consultation','when'=>'Première consultation','condition'=>fn($f)=>$f['consultation_type']==='first','deduction'=>'Le patient doit apporter une pièce d’identité.'],
 ['id'=>'R3','name'=>'Suivi spécialiste','when'=>'Rendez-vous spécialiste ET suivi ET confirmé','condition'=>fn($f)=>$f['appointment_type']==='specialist' && $f['consultation_type']==='followup' && $f['confirmation_received'],'deduction'=>'Le patient devrait vérifier que son dossier administratif précédent est disponible.'],
]; } }
