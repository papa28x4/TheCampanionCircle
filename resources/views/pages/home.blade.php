@extends('layouts.app')

@section('title', 'Home | The Companion Circle')

@section('content')
  <section class="page" id="page-home" data-name="Home"
  data-title="The Companion Circle | Elderly Companionship in Coventry"
  data-desc="Friendly companionship, home visits, telephone befriending and social activities for older people across Coventry. Bringing friendship, care and connection."
  data-path="">

  <!-- HERO -->
  <div class="hero">
    <div class="wrap hero-grid px-0">
      <div>
        <p class="eyebrow">Coventry &amp; surrounding areas</p>
        <h1>Friendship Makes Life Better. Let's Make It Happen in Coventry.</h1>
        <p class="lead">Helping older people enjoy meaningful companionship, friendly conversations and a stronger connection to their local community.</p>
        <div class="btn-row">
          <a class="btn btn-primary" href="{{ route('contact')}}">Find a Companion</a>
          <a class="btn btn-outline" href="{{ route('families') }}">Arrange Support for a Loved One</a>
        </div>
        <div class="hero-trust">
          <span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
            Companions checked and trained
          </span>
          <span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-4.4-7-9a4 4 0 0 1 7-2.7A4 4 0 0 1 19 12c0 4.6-7 9-7 9z"/></svg>
            Friendship, not personal care
          </span>
          <span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            Flexible visiting times
          </span>
        </div>
      </div>

      <div>
        <!-- Replace this illustration with an authentic photograph:
             alt text example: "Two older people sitting together at a table, smiling
             and talking over a cup of tea in a bright living room." -->
        <svg class="hero-art" viewBox="0 0 640 520" role="img" aria-labelledby="heroArtTitle heroArtDesc">
          <title id="heroArtTitle">Illustration of two people sharing a cup of tea and a conversation</title>
          <desc id="heroArtDesc">A warm, sunlit room with two people seated at a table with mugs of tea, a plant and a cat nearby.</desc>
          <rect width="640" height="520" rx="30" fill="#EFE4D2"/>
          <!-- window -->
          <rect x="382" y="52" width="198" height="152" rx="14" fill="#CFE0CB"/>
          <path d="M481 52v152M382 128h198" stroke="#FBF7EF" stroke-width="9"/>
          <circle cx="430" cy="90" r="17" fill="#E9C46A"/>
          <!-- plant -->
          <path d="M98 336c-16-48 4-88 34-102 10 34 4 76-16 102z" fill="#6E8F6E"/>
          <path d="M114 340c26-40 64-50 92-42-16 32-54 50-84 54z" fill="#7FA37F"/>
          <path d="M80 340h86l-11 80H90z" fill="#B98A5E"/>
          <!-- rug -->
          <ellipse cx="320" cy="472" rx="252" ry="38" fill="#E6D6B8"/>
          <!-- table -->
          <ellipse cx="330" cy="430" rx="204" ry="44" fill="#D8C09B"/>
          <ellipse cx="330" cy="420" rx="204" ry="44" fill="#EBD9BB"/>
          <!-- left figure -->
          <path d="M196 418c0-64 26-98 62-98s62 34 62 98z" fill="#4A6B52"/>
          <circle cx="258" cy="288" r="44" fill="#E8C4A2"/>
          <path d="M214 280c0-27 20-46 44-46s44 19 44 46c-14-11-28-15-44-15s-30 4-44 15z" fill="#D8D3CA"/>
          <path d="M214 280c1 15 5 23 10 27-11-2-15-13-10-27z" fill="#D8D3CA"/>
          <path d="M306 280c-1 15-5 23-10 27 11-2 15-13 10-27z" fill="#D8D3CA"/>
          <!-- right figure -->
          <path d="M338 418c0-60 24-94 58-94s58 34 58 94z" fill="#16324F"/>
          <circle cx="396" cy="290" r="42" fill="#8D5A3B"/>
          <path d="M354 284c0-25 19-43 42-43s42 18 42 43c-12-11-26-15-42-15s-30 4-42 15z" fill="#2E2A28"/>
          <!-- arms -->
          <path d="M212 358q38 26 74 34" stroke="#E8C4A2" stroke-width="21" fill="none" stroke-linecap="round"/>
          <path d="M440 354q-24 24-44 40" stroke="#8D5A3B" stroke-width="21" fill="none" stroke-linecap="round"/>
          <!-- mugs -->
          <rect x="284" y="384" width="46" height="36" rx="9" fill="#FBF7EF"/>
          <path d="M330 393h9a10 10 0 0 1 0 20h-9" fill="none" stroke="#FBF7EF" stroke-width="6"/>
          <rect x="362" y="390" width="42" height="30" rx="9" fill="#C9A227"/>
          <!-- steam -->
          <path d="M300 372c-6-8 6-12 0-20M318 372c-6-8 6-12 0-20M378 378c-5-7 5-10 0-17" stroke="#C4B79E" stroke-width="4" fill="none" stroke-linecap="round"/>
          <!-- cat -->
          <ellipse cx="516" cy="440" rx="36" ry="19" fill="#C08B5C"/>
          <circle cx="548" cy="424" r="15" fill="#C08B5C"/>
          <path d="M538 414l-3-12 11 6zM556 414l4-12-11 6z" fill="#C08B5C"/>
          <path d="M488 442c-14-6-20-20-16-30" stroke="#C08B5C" stroke-width="8" fill="none" stroke-linecap="round"/>
        </svg>
        <p class="sr-only">Photograph placeholder: replace with an authentic image of an older person enjoying a conversation with a companion.</p>
      </div>
    </div>
  </div>

  <!-- WELCOME -->
  <div class="section band-white">
    <div class="wrap split px-0">
      <div>
        <p class="eyebrow">Welcome</p>
        <h2>A friendly face, a good conversation, and a reason to look forward to the week.</h2>
        <p>Loneliness among older people is common, and it is often quiet. A chat over a cup of tea, a walk to the shops, or someone to sit alongside at a community group can make an ordinary week feel very different.</p>
        <p>The Companion Circle connects older people in Coventry with friendly, reliable companions who share their interests and respect their independence. We are a companionship organisation — not a care agency and not a medical service. We focus on friendship, conversation, shared hobbies and getting out and about.</p>
        <p>Whether you are looking for company for yourself, or trying to arrange support for a parent or relative, we will listen carefully and take things at your pace.</p>
        <a class="btn btn-primary" href="{{ route('about') }}">More about who we are</a>
      </div>
      <figure class="ph">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m3 17 5-4 4 3 3-2 6 4"/>
        </svg>
        <figcaption>
          <strong>Photograph placeholder</strong>
          Authentic image needed: an older person and a companion laughing together at a kitchen table. Show diversity of age, ethnicity and mobility.
        </figcaption>
      </figure>
    </div>
  </div>

  <!-- SERVICES -->
  <div class="section">
    <div class="wrap px-0">
      <div class="section-head">
        <p class="eyebrow">Our services</p>
        <h2>Companionship shaped around the person</h2>
        <p class="lead">Every arrangement is different. These are the kinds of companionship our members ask for most often — mix and match whatever suits.</p>
      </div>

      <div class="auto-grid">
        <article class="card">
          <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20.5S4 16 4 10.6A4.6 4.6 0 0 1 12 7a4.6 4.6 0 0 1 8 3.6c0 5.4-8 9.9-8 9.9z"/></svg></div>
          <h3>One-to-one companionship</h3>
          <p>A regular visit from the same friendly person, built around conversation and shared interests.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire about this <span aria-hidden="true">→</span></a>
        </article>

        <article class="card">
          <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/><path d="M9 21v-7h6v7"/></svg></div>
          <h3>Friendly home visits</h3>
          <p>Company at home — a chat, a cup of tea, a shared crossword or simply someone to be with.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire about this <span aria-hidden="true">→</span></a>
        </article>

        <article class="card">
          <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6.5 3h3l1.5 4.5-2 1.5a12 12 0 0 0 6 6l1.5-2L21 14.5v3a2.5 2.5 0 0 1-2.7 2.5A17.5 17.5 0 0 1 3.5 5.7 2.5 2.5 0 0 1 6.5 3z"/></svg></div>
          <h3>Telephone companionship</h3>
          <p>A friendly call at an agreed time each week — ideal for people who prefer company from home.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire about this <span aria-hidden="true">→</span></a>
        </article>

        <article class="card">
          <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 11h18"/></svg></div>
          <h3>Social activities</h3>
          <p>Small, welcoming groups — coffee mornings, games afternoons, music and crafts.</p>
          <a class="card-link" href="{{ route('activities') }}">See activities <span aria-hidden="true">→</span></a>
        </article>

        <article class="card">
          <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20c0-5 3-8 8-8s8 3 8 8"/><circle cx="12" cy="7" r="4"/></svg></div>
          <h3>Accompanied walks and outings</h3>
          <p>A stroll in the park, a trip to a garden centre or a visit to a favourite place, together.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire about this <span aria-hidden="true">→</span></a>
        </article>

        <article class="card">
          <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8h14l-1.4 11a2 2 0 0 1-2 1.8H8.4a2 2 0 0 1-2-1.8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg></div>
          <h3>Shopping companionship</h3>
          <p>Company for the weekly shop, a browse around the market or help carrying bags home.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire about this <span aria-hidden="true">→</span></a>
        </article>

        <article class="card">
          <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 11h6M9 15h4"/></svg></div>
          <h3>Appointment accompaniment</h3>
          <p>Someone to travel with you and keep you company at a GP, hospital or dentist appointment.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire about this <span aria-hidden="true">→</span></a>
        </article>

        <article class="card">
          <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="3"/><circle cx="9" cy="9" r="1.2" fill="currentColor"/><circle cx="15" cy="9" r="1.2" fill="currentColor"/><circle cx="9" cy="15" r="1.2" fill="currentColor"/><circle cx="15" cy="15" r="1.2" fill="currentColor"/></svg></div>
          <h3>Hobbies, games and conversation</h3>
          <p>Card games, jigsaws, knitting, gardening, music, local history — whatever you enjoy.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire about this <span aria-hidden="true">→</span></a>
        </article>
      </div>
    </div>
  </div>

  <!-- WHY CHOOSE US -->
  <div class="section band-sage">
    <div class="wrap split px-0">
      <div>
        <p class="eyebrow">Why choose us</p>
        <h2>Warmth, reliability and respect — every visit</h2>
        <p class="lead">Companionship only works when it feels safe, consistent and genuinely friendly. These are the commitments we build everything around.</p>
        <a class="btn btn-primary" href="{{ route('safeguarding') }}">Read our safeguarding approach</a>
      </div>
      <ul class="feature-list">
        <li>
          <span class="tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
          <div><strong>Respect and dignity</strong><p>We support independence and choice. We never take over, and we never talk down.</p></div>
        </li>
        <li>
          <span class="tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
          <div><strong>Friendly, reliable companions</strong><p>Consistency matters. You will get to know the same person, at the same time, each week.</p></div>
        </li>
        <li>
          <span class="tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
          <div><strong>Personalised matching</strong><p>We match on interests, personality, location and the kind of company you enjoy.</p></div>
        </li>
        <li>
          <span class="tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
          <div><strong>A safeguarding commitment</strong><p>Recruitment checks, references, DBS where appropriate, training and clear reporting routes.</p></div>
        </li>
        <li>
          <span class="tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
          <div><strong>Rooted in Coventry</strong><p>We know the city, its neighbourhoods and the groups and places that bring people together.</p></div>
        </li>
        <li>
          <span class="tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
          <div><strong>Flexible arrangements</strong><p>Weekly, fortnightly or occasional. Longer visits, short calls or a day out — your choice.</p></div>
        </li>
      </ul>
    </div>
  </div>

  <!-- HOW IT WORKS -->
  <div class="section band-white">
    <div class="wrap px-0">
      <div class="section-head">
        <p class="eyebrow">How it works</p>
        <h2>Four simple steps to getting started</h2>
        <p class="lead">No complicated forms, no pressure. Most people start with a phone call.</p>
      </div>
      <ol class="steps">
        <li><h3>Get in touch</h3><p>Call us or fill in the short enquiry form. You can ask a relative or friend to do this with you.</p></li>
        <li><h3>Tell us about your needs and interests</h3><p>We'll ask what you enjoy, when you'd like company and anything that would help us get the match right.</p></li>
        <li><h3>We assess suitability and arrange an introduction</h3><p>We check that companionship is the right kind of support, then suggest a companion and arrange a first meeting.</p></li>
        <li><h3>Begin enjoying meaningful companionship</h3><p>If everyone is happy, we agree a regular pattern and keep checking in as things settle.</p></li>
      </ol>
      <div class="btn-row" style="margin-top:36px">
        <a class="btn btn-primary" href="{{ route('contact') }}">Start with an enquiry</a>
        <a class="btn btn-outline" href="{{ route('faqs') }}">Read common questions</a>
      </div>
    </div>
  </div>

  <!-- ACTIVITIES PREVIEW -->
  <div class="section band-cream2">
    <div class="wrap px-0">
      <div class="section-head">
        <p class="eyebrow">Activities</p>
        <h2>Come along and meet people nearby</h2>
        <p class="lead">Small, friendly gatherings across Coventry. Everything is designed to be easy to join, with no pressure to stay the whole time.</p>
      </div>

      <div class="auto-grid">
        <article class="card event">
          <span class="badge-sample">Sample listing</span>
          <h3>Coffee Morning</h3>
          <dl class="event-meta">
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 11h18"/></svg><dt>Date</dt><dd>To be confirmed</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><dt>Venue</dt><dd>Accessible community venue, Earlsdon</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><dt>Time</dt><dd>Mid-morning, 90 minutes</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 12h16M12 4v16"/></svg><dt>Access</dt><dd>Step-free, hearing loop, quiet corner</dd></div>
          </dl>
          <p class="hint">This is a template listing. Real events, dates and venues will be published once confirmed by the organiser.</p>
          <a class="card-link" href="{{ route('contact') }}">Register your interest <span aria-hidden="true">→</span></a>
        </article>

        <article class="card event">
          <span class="badge-sample">Sample listing</span>
          <h3>Gentle Walking Group</h3>
          <dl class="event-meta">
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 11h18"/></svg><dt>Date</dt><dd>To be confirmed</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><dt>Venue</dt><dd>War Memorial Park area (meeting point TBC)</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><dt>Time</dt><dd>Weekday mornings, 45 minutes</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 12h16M12 4v16"/></svg><dt>Access</dt><dd>Flat paths, benches, slower pace</dd></div>
          </dl>
          <p class="hint">This is a template listing. Real events, dates and venues will be published once confirmed by the organiser.</p>
          <a class="card-link" href="{{ route('contact') }}">Register your interest <span aria-hidden="true">→</span></a>
        </article>

        <article class="card event">
          <span class="badge-sample">Sample listing</span>
          <h3>Games &amp; Company Afternoon</h3>
          <dl class="event-meta">
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 11h18"/></svg><dt>Date</dt><dd>To be confirmed</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><dt>Venue</dt><dd>Community room, Tile Hill</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><dt>Time</dt><dd>Afternoons, 2 hours</dd></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 12h16M12 4v16"/></svg><dt>Access</dt><dd>Step-free, large-print boards available</dd></div>
          </dl>
          <p class="hint">This is a template listing. Real events, dates and venues will be published once confirmed by the organiser.</p>
          <a class="card-link" href="{{ route('contact') }}">Register your interest <span aria-hidden="true">→</span></a>
        </article>
      </div>

      <div class="btn-row" style="margin-top:34px">
        <a class="btn btn-secondary" href="{{ route('activities') }}">See all activities</a>
      </div>
    </div>
  </div>

  <!-- FAMILY SUPPORT -->
  <div class="section band-white">
    <div class="wrap split px-0">
      <div>
        <p class="eyebrow">For families and carers</p>
        <h2>Worried about a parent who lives alone?</h2>
        <p>Many of our enquiries come from adult children who live far away, or who simply cannot be there as often as they would like. You can enquire on behalf of a relative — we will always ask for their consent before we make contact, unless there are safeguarding concerns.</p>
        <p>We will talk through what your relative enjoys, what a good week looks like for them, and whether companionship is the right fit. If they need regulated personal care or nursing support, we will say so honestly and help point you towards appropriate services.</p>
        <div class="btn-row">
          <a class="btn btn-primary" href="{{ route('families') }}">Support for a loved one</a>
          <a class="btn btn-outline" href="{{ route('contact') }}">Talk to our team</a>
        </div>
      </div>
      <figure class="ph">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M17 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9.5" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/>
        </svg>
        <figcaption>
          <strong>Photograph placeholder</strong>
          Authentic image needed: an adult daughter sitting with her father, both relaxed and smiling.
        </figcaption>
      </figure>
    </div>
  </div>

  <!-- VOLUNTEER -->
  <div class="section band-navy">
    <div class="wrap split px-0">
      <div>
        <p class="eyebrow" style="color:#E4C978">Volunteer with us</p>
        <h2>Could you spare an hour a week?</h2>
        <p>Our companions are ordinary people who are good at listening. If you can offer regular, reliable company — and you enjoy a proper conversation — you could make a real difference to someone's week.</p>
        <p>You do not need care experience. You will need references, an appropriate DBS check and to complete our safeguarding training before you are matched.</p>
        <div class="btn-row">
          <a class="btn btn-secondary" href="{{ route('volunteer') }}">Become a volunteer</a>
          <a class="btn btn-ghost-light" href="{{ route('contact') }}">Ask us a question</a>
        </div>
      </div>
      <ul class="feature-list">
        <li><span class="tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><div><strong style="color:#fff">Choose your hours</strong><p style="color:#EDE6D8">An hour a week or a few hours a month — we work around you.</p></div></li>
        <li><span class="tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><div><strong style="color:#fff">Local and supported</strong><p style="color:#EDE6D8">A named coordinator, clear boundaries and someone to call if you are unsure.</p></div></li>
        <li><span class="tick" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span><div><strong style="color:#fff">Real training</strong><p style="color:#EDE6D8">Safeguarding, boundaries, listening skills and dementia awareness basics.</p></div></li>
      </ul>
    </div>
  </div>

  <!-- TESTIMONIALS -->
  <div class="section">
    <div class="wrap px-0">
      <div class="section-head">
        <p class="eyebrow">Testimonials</p>
        <h2>What people tell us</h2>
        <p class="lead">The quotes below are clearly labelled placeholders. We only publish genuine feedback where we have written permission, and we never invent reviews.</p>
      </div>
      <div class="auto-grid">
        <article class="card quote">
          <span class="badge-sample">Placeholder content</span>
          <blockquote>"I look forward to Tuesdays now. We do the crossword and put the world to rights. It's the highlight of my week."</blockquote>
          <cite>Sample quote — member, Earlsdon</cite>
        </article>
        <article class="card quote">
          <span class="badge-sample">Placeholder content</span>
          <blockquote>"Knowing someone is checking in on Mum, and that she's actually enjoying it, has taken a weight off my shoulders."</blockquote>
          <cite>Sample quote — family member, Binley</cite>
        </article>
        <article class="card quote">
          <span class="badge-sample">Placeholder content</span>
          <blockquote>"I wanted to do something useful after retiring. The training was thorough and I never feel on my own."</blockquote>
          <cite>Sample quote — volunteer, Foleshill</cite>
        </article>
      </div>
      <div class="btn-row" style="margin-top:34px">
        <a class="btn btn-outline" href="{{ route('testimonials') }}">Read more about our feedback</a>
      </div>
    </div>
  </div>

  <!-- FINAL CTA -->
  <div class="section band-sage">
    <div class="wrap px-0" style="text-align:center">
      <h2 style="max-width:24ch;margin-inline:auto">Everyone Deserves Friendship and Connection.</h2>
      <p class="lead" style="margin-inline:auto">Get in touch today. There is no obligation and no pressure — just a friendly conversation about what might help.</p>
      <div class="btn-row" style="justify-content:center">
        <a class="btn btn-primary" href="{{ route('contact') }}">Request Companionship</a>
        <a class="btn btn-outline" href="tel:+442476000000">Speak to Our Team</a>
      </div>
    </div>
  </div>
  </section>
@endsection