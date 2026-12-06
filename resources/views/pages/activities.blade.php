@extends('layouts.app')

@section('title', 'Activities | The Companion Circle')

@section('content')
  <section class="page" id="page-activities" data-name="Activities and events"
    data-title="Activities and Events for Older People in Coventry"
    data-desc="Coffee mornings, walking groups, arts and crafts, board games and community lunches for older people across Coventry. Accessibility information included."
    data-path="activities/">
    <div class="wrap section">
      <p class="eyebrow">Activities and events</p>
      <h1>Things to do, people to meet</h1>
      <p class="lead">Small, welcoming gatherings across Coventry. No membership, no pressure to stay the whole time, and always someone to sit with if you arrive on your own.</p>

      <div class="notice" style="margin-top:34px">
        <p><strong>Please note:</strong> the listings on this page are <strong>sample templates</strong>. We only publish events, dates, venues and costs once they have been confirmed with the organiser. Live listings will appear here as they are added.</p>
      </div>

      <h2>Types of activity</h2>
      <ul class="pill-list" style="margin-bottom:44px">
        <li>Coffee mornings</li>
        <li>Walking groups</li>
        <li>Arts and crafts</li>
        <li>Board games</li>
        <li>Music and social gatherings</li>
        <li>Community lunches</li>
        <li>Educational activities</li>
      </ul>

      <div class="auto-grid">
        <article class="card event">
          <span class="badge-sample">Sample listing</span>
          <h3>Coffee Morning — Earlsdon</h3>
          <p>A relaxed mid-morning get-together with tea, coffee and biscuits. Come for ten minutes or stay for two hours.</p>
          <dl class="event-meta">
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 11h18"/></svg><dt>Date/time</dt><dd>To be confirmed</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><dt>Venue</dt><dd>Accessible community venue, Earlsdon (to be confirmed)</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><dt>Access</dt><dd>Step-free entrance, accessible toilet, hearing loop</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg><dt>Cost</dt><dd>To be confirmed</dd></div>
          </dl>
          <a class="card-link" href="{{ route('contact') }}">Register your interest <span aria-hidden="true">→</span></a>
        </article>
        
        <article class="card event">
          <span class="badge-sample">Sample listing</span>
          <h3>Gentle Walking Group</h3>
          <p>A slow, flat walk with plenty of benches and a café stop at the end. Suitable for people using walking aids.</p>
          <dl class="event-meta">
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 11h18"/></svg><dt>Date/time</dt><dd>To be confirmed</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><dt>Venue</dt><dd>Park meeting point (to be confirmed)</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><dt>Access</dt><dd>Flat paths, benches, slower pace, no steps</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg><dt>Cost</dt><dd>To be confirmed</dd></div>
          </dl>
          <a class="card-link" href="{{ route('contact') }}">Register your interest <span aria-hidden="true">→</span></a>
        </article>

        <article class="card event">
          <span class="badge-sample">Sample listing</span>
          <h3>Arts, Crafts and Company</h3>
          <p>Bring whatever you are making, or try something new. Materials provided. No experience needed.</p>
          <dl class="event-meta">
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 11h18"/></svg><dt>Date/time</dt><dd>To be confirmed</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><dt>Venue</dt><dd>Community room, Tile Hill (to be confirmed)</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><dt>Access</dt><dd>Step-free, adjustable tables, good lighting</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg><dt>Cost</dt><dd>To be confirmed</dd></div>
          </dl>
          <a class="card-link" href="{{ route('contact') }}">Register your interest <span aria-hidden="true">→</span></a>
        </article>

        
      </div>

      <h2 style="margin-top:56px">How booking works</h2>
      <p>You can register interest by phone, through the enquiry form, or by asking a family member to do it for you. We will confirm the details in writing and tell you exactly where to meet, who will be there and what it will cost. If you need transport or a companion to go with you, say so — we will do what we can.</p>

      <!-- ADMIN DEMO -->
      {{-- <details class="admin-demo" style="margin-top:40px">
        <summary style="cursor:pointer;font-weight:700;color:var(--navy);font-size:1.05rem">Staff demo: manage event listings (illustration only)</summary>
        <p class="hint" style="margin-top:16px">This is a front-end demonstration of the administrator interface. In production it would be protected by staff sign-in, role-based permissions, an audit trail and a secure database. Nothing entered here is saved or published.</p>
        <form id="admin-form" class="form-grid" style="margin-top:18px">
          <div class="field"><label for="a-title">Activity name</label><input id="a-title" name="title" type="text" required></div>
          <div class="field"><label for="a-date">Date and time</label><input id="a-date" name="date" type="text" placeholder="e.g. Tuesday 14 January, 10:30am" required></div>
          <div class="field"><label for="a-venue">Venue</label><input id="a-venue" name="venue" type="text" required></div>
          <div class="field"><label for="a-access">Accessibility information</label><input id="a-access" name="access" type="text"></div>
          <div class="field full"><button class="btn btn-secondary" type="submit">Add event listing</button></div>
        </form>
        <ul class="admin-list" id="admin-list" aria-live="polite"></ul>
      </details> --}}
    </div>
  </section>
@endsection