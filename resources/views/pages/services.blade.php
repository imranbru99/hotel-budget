@extends('layouts.app')
@section('title', 'Hotel Budget')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Hotel Budget is the operating desk Rivermill uses in Sao Paulo for hospitality work: customers, stock, money, and the people on the hotel.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Hotel Budget</h3><p>Folio, Room, Arrive, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Hotel Budget</h3><p>Guest, Folio, Nights, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Rivermill</h3><p>Money record, Due, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sao Paulo</h3><p>Person, Hourly rate, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Hotel Budget</h3><p>Supplier, Pack quantity, Next delivery, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Rivermill</h3><p>Entry, Owner, Severity, Minutes</p></div></a></div>
</div></section>
@endsection
