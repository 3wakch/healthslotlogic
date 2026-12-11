@extends('layouts.app')
@section('title', 'Résultat de la préparation')
@section('content')
<div class="intro"><div class="eyebrow">Résultat · Dossier n°{{ $appointment->id }}</div><h1>Votre liste de préparation</h1><p>{{ $appointment->appointment_type === 'general' ? 'Général' : 'Spécialiste' }} · {{ $appointment->consultation_type === 'first' ? 'Première consultation' : 'Suivi' }} · Créé le {{ $appointment->created_at->locale('fr')->translatedFormat('j F Y') }}</p></div>
<div class="grid"><section class="card"><div class="eyebrow">Étapes administratives suggérées</div><h2>D’après les informations fournies</h2>
@if($appointment->inferenceResult?->deductions)<div class="result-list">@foreach($appointment->inferenceResult->deductions as $item)<div class="result-item"><span class="check">✓</span><div><strong>{{ $item }}</strong></div></div>@endforeach</div>@else<p style="margin-top:15px">Aucun conseil n’a été déduit des faits enregistrés.</p>@endif
<div class="notice"><span>ⓘ</span><div><strong>À usage administratif uniquement</strong>Ces rappels fictifs ne constituent pas un avis médical. Confirmez les documents requis auprès de la clinique.</div></div><div class="button-row"><a class="button" href="{{ route('appointments.create') }}">＋ Nouveau dossier</a><a class="button secondary" href="{{ route('appointments.history') }}">Historique</a></div></section>
<section class="card"><div class="eyebrow">Trace du raisonnement</div><h2>Comment le système a obtenu ce résultat</h2><p>{{ $appointment->inferenceResult?->explanation }}</p><p style="margin-top:10px">Règles activées : {{ $appointment->inferenceResult?->activated_rules ? implode(', ', $appointment->inferenceResult->activated_rules) : 'Aucune' }}</p>
@if(empty($analysis['trace']))<p style="margin-top:18px">Aucune condition de règle n’a été satisfaite.</p>@else<div class="trace">@foreach($analysis['trace'] as $step)<div class="trace-item applied"><strong>{{ $step['rule'] }} · {{ $step['status'] }}</strong><p>{{ $step['condition'] }} → {{ $step['result'] }}</p></div>@endforeach</div>@endif
</section></div>
@endsection
