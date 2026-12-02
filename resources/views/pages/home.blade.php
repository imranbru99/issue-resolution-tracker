@extends('layouts.app')

@section('title', 'Resolvelog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Colombo</p>
        <h1>Resolvelog</h1>
        <p>Resolvelog tracks an issue from opened to closed, with the fix and the owner.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Resolved</a>
        </div>
        <ul><li><strong>Issue</strong> — stored on each Issue Resolution Tracker record.</li><li><strong>Opened</strong> — stored on each Issue Resolution Tracker record.</li><li><strong>Fix</strong> — stored on each Issue Resolution Tracker record.</li><li><strong>Owner</strong> — stored on each Issue Resolution Tracker record.</li><li><strong>Closed</strong> — stored on each Issue Resolution Tracker record.</li></ul>
    </div>
</section>
@endsection
