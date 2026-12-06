@extends('layouts.app')

@section('title', 'Individual-Companionship | The Companion Circle')

@section('content')
  <section class="page" id="page-individual-companionship" data-name="Individual companionship"
    data-title="Individual Companionship | One-to-One Friendship in Coventry"
    data-desc="What one-to-one companionship looks like, how we match companions, and what happens on a typical visit. Coventry-based, companionship only."
    data-path="individual-companionship/">
    <div class="wrap section">
      <p class="eyebrow">Individual companionship</p>
      <h1>One-to-one companionship, at your pace</h1>
      <p class="lead">For many people, the best part of the week is a familiar knock at the door and someone who already knows how they take their tea.</p>

      <div class="split" style="margin-top:48px">
        <div>
          <h2>What it involves</h2>
          <p>You are matched with one companion who visits at an agreed time — usually weekly or fortnightly, for an hour or two. The visit is yours to shape. Some people want conversation and nothing else. Others want to get out, play cards, cook, garden or work through a pile of old photographs.</p>
          <p>There is no checklist to get through and no report to write. It is company.</p>

          <h2 style="margin-top:1.6em">A typical visit</h2>
          <ul>
            <li>A cup of tea and a catch-up about the week</li>
            <li>Something shared — a crossword, a walk, a game, a bit of gardening</li>
            <li>Practical companionship if it helps: a short trip to the shops, posting a letter, a lift to a group</li>
            <li>A check that everything is okay at home, and a note to us if something is not</li>
          </ul>
          <p>Companions do not provide personal care, administer medication, do housework or handle money. They are there for company.</p>
        </div>
        <figure class="ph">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 20.5S4 16 4 10.6A4.6 4.6 0 0 1 12 7a4.6 4.6 0 0 1 8 3.6c0 5.4-8 9.9-8 9.9z"/>
          </svg>
          <figcaption>
            <strong>Photograph placeholder</strong>
            Authentic image needed: two people playing cards or doing a jigsaw together, both concentrating and enjoying it.
          </figcaption>
        </figure>
      </div>

      <hr class="divider">

      <h2>How we match people</h2>
      <div class="auto-grid-sm" style="margin-top:26px">
        <div class="card"><h3>Interests</h3><p>Shared hobbies, background, humour or outlook. The best matches usually have something to talk about from the first minute.</p></div>
        <div class="card"><h3>Personality</h3><p>Quiet and steady, or chatty and lively. We listen to what kind of company feels comfortable.</p></div>
        <div class="card"><h3>Practicalities</h3><p>Location, travel, availability and mobility, so visits actually happen reliably.</p></div>
        <div class="card"><h3>Boundaries</h3><p>Clear expectations on both sides about what companionship includes — and what it does not.</p></div>
      </div>

      <h2 style="margin-top:1.8em">If it is not quite right</h2>
      <p>Tell us. A match that does not click is not a failure — it is just a match that did not click. We will arrange a different introduction without any awkwardness, and you will not be asked to justify yourself.</p>

      <div class="btn-row" style="margin-top:30px">
        <a class="btn btn-primary" href="{{ route('contact') }}">Enquire about one-to-one companionship</a>
        <a class="btn btn-outline" href="{{ route('services') }}">See all services</a>
      </div>
    </div>
  </section>
@endsection