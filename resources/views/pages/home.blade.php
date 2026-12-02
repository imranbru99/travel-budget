@extends('layouts.app')

@section('title', 'Trippurse')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Osaka</p>
        <h1>Trippurse</h1>
        <p>Tripurse is the money planned for one trip, split into fare, stay, and food.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Trips</a>
        </div>
        <ul><li><strong>Trip</strong> — stored on each Travel Budget record.</li><li><strong>Fare</strong> — stored on each Travel Budget record.</li><li><strong>Stay</strong> — stored on each Travel Budget record.</li><li><strong>Food</strong> — stored on each Travel Budget record.</li><li><strong>Note</strong> — stored on each Travel Budget record.</li></ul>
    </div>
</section>
@endsection
