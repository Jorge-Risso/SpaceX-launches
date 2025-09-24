@extends('layouts.app')

@section('content')
<div style="max-width: 800px; margin: 40px auto; font-family: Arial, sans-serif;">
    <h1 style="text-align: center; margin-bottom: 30px;">{{ $launch['name'] ?? 'Lançamento não encontrado' }}</h1>

    <div style="background: #f7f7f7; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
        <p><strong>Data:</strong> {{ \Carbon\Carbon::parse($launch['date_utc'])->format('d/m/Y H:i') }}</p>
        <p><strong>Detalhes:</strong> {{ $launch['details'] ?? 'Sem detalhes.' }}</p>
        <p><strong>Tripulantes:</strong> {{ count($crew) }}</p>
    </div>

    @if(count($crew) > 0)
        <h2 style="margin-top: 30px;">Tripulação</h2>
        <div style="display: flex; flex-wrap: wrap; gap: 15px;">
            @foreach($crew as $member)
                <div style="background:#e9ecef; padding: 15px; border-radius: 6px; width: 180px; text-align:center;">
                    <strong>{{ $member['name'] }}</strong>
                    <p>{{ $member['agency'] }}</p>
                </div>
            @endforeach
        </div>
    @else
        <p style="margin-top: 20px;">Sem tripulação registrada.</p>
    @endif

    <div style="margin-top: 30px; text-align:center;">
        <a href="{{ route('launches.index') }}" style="text-decoration:none; background-color:#007bff; color:white; padding:8px 16px; border-radius:4px;">Voltar</a>
    </div>
</div>
@endsection
