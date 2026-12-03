@extends('layouts.app')
@section('title', 'Riverpoint')
@section('meta_description', 'Riverpoint\'s Agency Extra is the local business record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Shanghai · Local business</p>
<h1>Agency Extra</h1>
<p>Riverpoint\'s Agency Extra is the local business record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Riverpoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Riverpoint keeps</h2>
<p class="lede">These six books are the operating record for Agency Extra. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Agency Extra</h3><p>Job title, Booked for, Charge, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Agency Extra</h3><p>Account, Phone, City, Credit ok</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Riverpoint</h3><p>Reference, Currency, Late fee, Money note</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Shanghai</h3><p>Badge, Language, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Agency Extra</h3><p>Supplier contact, Minimum order, Contract until, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Riverpoint</h3><p>Entry, Happened, Time, Location</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Riverpoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@agency-extra.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@agency-extra.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
