@extends('layouts.app')
@section('title', 'Orchardforge')
@section('meta_description', 'Construction Budget is the operating desk Orchardforge uses in Buenos Aires for construction work: customers, stock, money, and the people on the site.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Buenos Aires · Construction</p>
<h1>Construction Budget</h1>
<p>Construction Budget is the operating desk Orchardforge uses in Buenos Aires for construction work: customers, stock, money, and the people on the site.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Orchardforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Orchardforge keeps</h2>
<p class="lede">These six books are the operating record for Construction Budget. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Construction Budget</h3><p>Budget name, Period, Planned, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Construction Budget</h3><p>Account, Contact, City, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Orchardforge</h3><p>Payer, Net, Paid, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Buenos Aires</h3><p>Role title, Phone, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Construction Budget</h3><p>Item, Lead days, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Orchardforge</h3><p>Witness, Cost impact, Visible to the team, Extra note</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Orchardforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@construction-budget.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@construction-budget.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
