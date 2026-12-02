@extends('layouts.app')
@section('title', 'Bolddesk')
@section('meta_description', 'Temperature Log at Bolddesk is how a Istanbul kitchen opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Istanbul · Restaurant</p>
<h1>Temperature Log</h1>
<p>Temperature Log at Bolddesk is how a Istanbul kitchen opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Bolddesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Bolddesk keeps</h2>
<p class="lede">These six books are the operating record for Temperature Log. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Temperature Log</h3><p>Ticket, Table, Covers, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Temperature Log</h3><p>Guest, Favourite dish, Usual covers, Guest note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Bolddesk</h3><p>Money record, Net, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Istanbul</h3><p>Person, Phone, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Temperature Log</h3><p>Supplier, Last cost, Supplier contact, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Bolddesk</h3><p>Entry, Follow up, Closed, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Bolddesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@temperature-log.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@temperature-log.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
