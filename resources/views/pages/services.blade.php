@extends('layouts.app')
@section('title', 'Construction Budget')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Construction Budget is the operating desk Orchardforge uses in Buenos Aires for construction work: customers, stock, money, and the people on the site.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Construction Budget</h3><p>Budget name, Period, Planned, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Construction Budget</h3><p>Account, Contact, City, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Orchardforge</h3><p>Payer, Net, Paid, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Buenos Aires</h3><p>Role title, Phone, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Construction Budget</h3><p>Item, Lead days, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Orchardforge</h3><p>Witness, Cost impact, Visible to the team, Extra note</p></div></a></div>
</div></section>
@endsection
