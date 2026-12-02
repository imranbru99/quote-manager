@extends('layouts.app')

@section('title', 'Quotecard')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lisbon</p>
        <h1>Quotecard</h1>
        <p>Quotecard is a quote number, a client, an amount, and whether they accepted.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Quotes</a>
        </div>
        <ul><li><strong>Number</strong> — stored on each Quote Manager record.</li><li><strong>Client</strong> — stored on each Quote Manager record.</li><li><strong>Amount</strong> — stored on each Quote Manager record.</li><li><strong>Accepted</strong> — stored on each Quote Manager record.</li></ul>
    </div>
</section>
@endsection
