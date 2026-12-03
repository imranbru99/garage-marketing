@extends('layouts.app')
@section('title', 'Boldbarn')
@section('meta_description', 'Nairobi is where Boldbarn put Garage Marketing. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Nairobi · Automotive</p>
<h1>Garage Marketing</h1>
<p>Nairobi is where Boldbarn put Garage Marketing. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Boldbarn</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Boldbarn keeps</h2>
<p class="lede">These six books are the operating record for Garage Marketing. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Garage Marketing</h3><p>Job card, Plate, Due, Handler</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Garage Marketing</h3><p>Account, Contact, Priority, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Boldbarn</h3><p>Reference, Chase on, Money note, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Nairobi</h3><p>Station, Badge, Emergency contact, Shift</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Garage Marketing</h3><p>Supplier SKU, Last cost, Lead days, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Boldbarn</h3><p>Location, Closed, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Boldbarn Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@garage-marketing.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@garage-marketing.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
