@extends('layouts.app')
@section('title', 'Quietloft')
@section('meta_description', 'Quietloft keeps Salon White Label on one screen so a salon and wellness team in Dubai can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dubai · Salon and wellness</p>
<h1>Salon White Label</h1>
<p>Quietloft keeps Salon White Label on one screen so a salon and wellness team in Dubai can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quietloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quietloft keeps</h2>
<p class="lede">These six books are the operating record for Salon White Label. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Salon White Label</h3><p>Service, Stylist, Retail added, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Salon White Label</h3><p>Account, Contact, Opened, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quietloft</h3><p>Payer, Net, Paid, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dubai</h3><p>Role title, Phone, Skill, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Salon White Label</h3><p>Item, Lead days, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quietloft</h3><p>Witness, Cost impact, Extra note, Happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quietloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@salon-white-label.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@salon-white-label.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
