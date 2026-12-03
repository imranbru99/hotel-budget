@extends('layouts.app')
@section('title', 'Rivermill')
@section('meta_description', 'Hotel Budget is the operating desk Rivermill uses in Sao Paulo for hospitality work: customers, stock, money, and the people on the hotel.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sao Paulo · Hospitality</p>
<h1>Hotel Budget</h1>
<p>Hotel Budget is the operating desk Rivermill uses in Sao Paulo for hospitality work: customers, stock, money, and the people on the hotel.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Rivermill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Rivermill keeps</h2>
<p class="lede">These six books are the operating record for Hotel Budget. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Hotel Budget</h3><p>Folio, Room, Arrive, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Hotel Budget</h3><p>Guest, Folio, Nights, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Rivermill</h3><p>Money record, Due, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sao Paulo</h3><p>Person, Hourly rate, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Hotel Budget</h3><p>Supplier, Pack quantity, Next delivery, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Rivermill</h3><p>Entry, Owner, Severity, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Rivermill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@hotel-budget.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@hotel-budget.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
