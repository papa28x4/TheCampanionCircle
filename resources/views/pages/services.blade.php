@extends('layouts.app')

@section('title', 'Services | The Companion Circle')

@section('content')
  <section class="page" id="page-services" data-name="Our services"
    data-title="Our Services | Companionship for Older People in Coventry"
    data-desc="One-to-one companionship, home visits, telephone befriending, accompanied outings and social activities for older people across Coventry."
    data-path="services/">
    <div class="wrap section">
      <p class="eyebrow">Our services</p>
      <h1>Companionship services in Coventry</h1>
      <p class="lead">Flexible, friendly support built around what a person actually wants. Mix and change arrangements as life changes — there is no rigid package.</p>

      <div class="auto-grid" style="margin-top:44px">
        <article class="card">
          <h3>One-to-one companionship</h3>
          <p>A regular visit from the same companion, at the same time each week or fortnight. Conversation, shared hobbies, a walk, a puzzle, or simply someone to sit with.</p>
          <p><strong>Suits:</strong> people who spend a lot of time alone and would value a familiar face.</p>
          <a class="card-link" href="{{ route('individual-companionship') }}">More detail <span aria-hidden="true">→</span></a>
        </article>
        <article class="card">
          <h3>Friendly home visits</h3>
          <p>Company in your own home. A cup of tea, a chat, looking through photographs, listening to the radio together.</p>
          <p><strong>Suits:</strong> people who prefer not to go out, or who find travel difficult.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire <span aria-hidden="true">→</span></a>
        </article>
        <article class="card">
          <h3>Telephone companionship</h3>
          <p>A friendly phone call at an agreed time. Usually weekly, around 20–30 minutes, with the same person each time.</p>
          <p><strong>Suits:</strong> people who are housebound, live at a distance, or simply prefer the phone.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire <span aria-hidden="true">→</span></a>
        </article>
        <article class="card">
          <h3>Social activities</h3>
          <p>Small group gatherings — coffee mornings, games, crafts, music, lunches and gentle walks. See the activities page for what is coming up.</p>
          <p><strong>Suits:</strong> people who would like to meet others locally.</p>
          <a class="card-link" href="{{ route('activities') }}">See activities <span aria-hidden="true">→</span></a>
        </article>
        <article class="card">
          <h3>Accompanied walks and outings</h3>
          <p>A stroll, a garden centre, a museum, a favourite café or a place with happy memories. We travel with you and stay with you.</p>
          <p><strong>Suits:</strong> people who want to get out more but would rather not go alone.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire <span aria-hidden="true">→</span></a>
        </article>
        <article class="card">
          <h3>Shopping companionship</h3>
          <p>Company for the weekly shop or a browse around the market, plus help carrying bags home.</p>
          <p><strong>Suits:</strong> people who find shopping tiring or lonely.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire <span aria-hidden="true">→</span></a>
        </article>
        <article class="card">
          <h3>Appointment accompaniment</h3>
          <p>Someone to travel with you and wait with you at a GP, hospital, dentist or optician appointment.</p>
          <p><strong>Note:</strong> we do not provide medical advice, interpret clinical information or make decisions on your behalf.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire <span aria-hidden="true">→</span></a>
        </article>
        <article class="card">
          <h3>Hobbies, games and conversation</h3>
          <p>Card games, jigsaws, knitting, gardening, music, local history, cooking together — or a good natter about nothing in particular.</p>
          <p><strong>Suits:</strong> anyone who wants company with a purpose.</p>
          <a class="card-link" href="{{ route('contact') }}">Enquire <span aria-hidden="true">→</span></a>
        </article>
      </div>

      <div class="notice" style="margin-top:48px">
        <p><strong>Important:</strong> The Companion Circle provides companionship only. We do not provide regulated personal care, nursing care, medication support or medical services, and we are not registered with the Care Quality Commission. If you need regulated care, please speak to Coventry City Council's adult social care team or your GP, and we will happily point you in the right direction.</p>
      </div>

      <h2>What does it cost?</h2>
      <p>Charges depend on the type and length of companionship, how often it happens and travel. We will always explain any costs clearly and in writing before anything begins, and there is never a charge for an initial conversation.</p>
      <p>If cost is a worry, please still get in touch — we would rather have the conversation than have someone miss out.</p>

      <div class="btn-row" style="margin-top:30px">
        <a class="btn btn-primary" href="{{ route('contact') }}">Request companionship</a>
        <a class="btn btn-outline" href="{{ route('faqs') }}">Frequently asked questions</a>
      </div>
    </div>
  </section>
@endsection