@extends('layouts.app')
@section('title', 'Cedarpost')
@section('meta_description', 'Cedarpost\'s Livestock Manager is the agriculture record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Hanoi · Agriculture</p>
<h1>Livestock Manager</h1>
<p>Cedarpost\'s Livestock Manager is the agriculture record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Cedarpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Cedarpost keeps</h2>
<p class="lede">These six books are the operating record for Livestock Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Livestock Manager</h3><p>Tag, Herd, Weight, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Livestock Manager</h3><p>Account, Contact, Credit ok, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Cedarpost</h3><p>Money record, Payer, Tax, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Hanoi</h3><p>Person, Role title, Active, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Livestock Manager</h3><p>Supplier, Supplier SKU, Pack quantity, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Cedarpost</h3><p>Entry, Time, Owner, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Cedarpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@livestock-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@livestock-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
