@extends('layouts.app')

@section('title', 'About | The Companion Circle')

@section('content')
<section class="page" id="page-about" data-name="About us"
  data-title="About Us | The Companion Circle, Coventry"
  data-desc="Meet The Companion Circle — a Coventry-based companionship organisation built on friendship, dignity and community. Learn our values and how we work."
  data-path="about/">
  <div class="wrap section">
    <p class="eyebrow">About us</p>
    <h1>Friendship, dignity and a proper cup of tea</h1>
    <p class="lead">The Companion Circle is a working brand name for a Coventry-based companionship organisation. We exist to reduce loneliness and social isolation among older people by connecting them with friendly companions, social activities and community opportunities.</p>

    <div class="split" style="margin-top:48px">
      <div>
        <h2>Why we exist</h2>
        <p>Retirement, bereavement, reduced mobility and grown-up children moving away can all shrink a person's world. It often happens gradually, and it is easy to hide.</p>
        <p>We believe companionship is not a luxury or an add-on. Regular, friendly contact is part of what makes life feel worth looking forward to. Our role is simple: to find the right person, introduce them carefully, and then get out of the way and let a genuine friendship form.</p>

        <h2 style="margin-top:1.6em">What we are — and what we are not</h2>
        <p>We provide <strong>companionship</strong>: conversation, shared interests, company at home, accompanied outings and help getting to social activities.</p>
        <p>We are <strong>not</strong> a regulated care provider. We do not provide personal care, nursing, medication administration, moving and handling, or medical advice. If you or your relative need that kind of support, we will be honest about it and help you find the right service.</p>
      </div>
      <figure class="ph">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="12" cy="12" r="9"/><path d="M12 8v4M12 16h.01"/>
        </svg>
        <figcaption>
          <strong>Photograph placeholder</strong>
          Authentic image needed: a companion and an older person walking together outdoors, both engaged and at ease.
        </figcaption>
      </figure>
    </div>

    <hr class="divider">

    <h2>Our values</h2>
    <div class="auto-grid" style="margin-top:26px">
      <article class="card"><h3>Respect and dignity</h3><p>We support people to make their own choices, at their own pace. We never patronise and we never take over.</p></article>
      <article class="card"><h3>Friendship first</h3><p>This is a relationship, not a task list. We match on interests and personality, not just postcode.</p></article>
      <article class="card"><h3>Reliability</h3><p>If we say we will call on Tuesday, we call on Tuesday. Consistency is what builds trust.</p></article>
      <article class="card"><h3>Community</h3><p>We work with the groups, venues and people already doing good things across Coventry.</p></article>
      <article class="card"><h3>Safety</h3><p>Rigorous recruitment, clear boundaries, safeguarding training and a straightforward way to raise a concern.</p></article>
      <article class="card"><h3>Independence</h3><p>We are there to widen someone's world, not to make them dependent on us.</p></article>
    </div>

    <hr class="divider">

    <div class="abt split">
      <div>
        <h2>Our companions</h2>
        <p>Every companion goes through an application process, provides references, completes an appropriate DBS check and finishes our safeguarding and boundaries training before being introduced to a member.</p>
        <p>We match people carefully — shared interests, a similar sense of humour, practical considerations such as travel and availability. If a match is not right, we will change it. Nobody has to explain themselves or apologise.</p>
        <a class="btn btn-outline" href="{{ route('safeguarding') }}">Our safeguarding commitment</a>
      </div>
      {{-- <div>
        <h2>Working locally</h2>
        <p>We focus on Coventry and the neighbourhoods where our members live. That local focus means shorter journeys, familiar faces and better connections to community groups.</p>
        <div class="btn-row"><a class="btn btn-primary" href="{{ route('community') }}">Our community in Coventry</a></div>
      </div> --}}
    </div>
  </div>
</section>
@endsection



