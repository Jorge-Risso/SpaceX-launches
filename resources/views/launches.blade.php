@extends('layouts.app')
@section('content')
<div style="max-width: 1000px; margin: 40px auto; font-family: Arial, sans-serif;">
    <h1 style="text-align: center; margin-bottom: 30px;">Lançamentos com Tripulação</h1>

    <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">
        @forelse($launches as $launch)
            <div style="background: #f7f7f7; padding: 20px; border-radius: 8px; width: 250px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                    <img src="{{ $launch['links']['patch']['small'] }}" alt="Patch da missão" style="width:100px; height:100px; object-fit:contain;">
                    <h2 style="font-size: 18px; margin:0;">{{ $launch['name'] ?? 'Nome não encontrado' }}</h2>
                </div>

                <p><strong>Data:</strong> {{ \Carbon\Carbon::parse($launch['date_utc'])->format('d/m/Y H:i') }}</p>
                <p><strong>Tripulantes:</strong> {{ count($launch['crew'] ?? []) }}</p>
                <a href="{{ route('launches.show', $launch['id']) }}" style="display:inline-block; margin-top:10px; text-decoration:none; background-color:#28a745; color:white; padding:6px 12px; border-radius:4px;">Ver detalhes</a>
            </div>
        @empty
            <p style="text-align:center; width:100%;">Nenhum lançamento encontrado.</p>
        @endforelse
    </div>
</div>
@endsection
