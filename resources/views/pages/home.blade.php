@extends('layouts.app')
@section('title', 'Crowngate')
@section('meta_description', 'Open Crowngate when the office in Lagos needs Professional Form Builder handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lagos · Professional services</p>
<h1>Professional Form Builder</h1>
<p>Open Crowngate when the office in Lagos needs Professional Form Builder handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Crowngate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Crowngate keeps</h2>
<p class="lede">These six books are the operating record for Professional Form Builder. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Professional Form Builder</h3><p>Matter, Opened, Hours, Fee</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Professional Form Builder</h3><p>Account, Contact, Reference, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Crowngate</h3><p>Money record, Method, Reference, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lagos</h3><p>Role title, Shift, Hourly rate, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Professional Form Builder</h3><p>Item, Supplier SKU, Pack quantity, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Crowngate</h3><p>Location, What happened, Minutes, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Crowngate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@professional-form-builder.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@professional-form-builder.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
