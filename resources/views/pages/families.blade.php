@extends('layouts.app')

@section('title', 'Families | The Companion Circle')

@section('content')
  <section class="page" id="page-families" data-name="For families and carers"
    data-title="For Families and Carers | Companionship for a Relative in Coventry"
    data-desc="How to arrange companionship for an elderly parent or relative in Coventry, including consent, what we ask, safeguarding and what to expect."
    data-path="families/">
    <div class="wrap section">
      <p class="eyebrow">For families and carers</p>
      <h1>Arranging companionship for someone you care about</h1>
      <p class="lead">You can enquire on behalf of a parent, relative or friend. We will always work with their consent and involve them in the decisions.</p>

      <div class="split" style="margin-top:48px">
        <div>
          <h2>Starting the conversation</h2>
          <p>Many older people are reluctant to admit they are lonely, and some will say they are perfectly fine when they are not. It often helps to frame companionship as something ordinary rather than something medical: company for a hobby, a regular outing, or someone to go to a group with.</p>
          <p>You do not need to have everything worked out before you contact us. Tell us what you have noticed and what you are worried about, and we will talk through the options.</p>

          <h2 style="margin-top:1.6em">Consent matters</h2>
          <p>We will not make contact with your relative without their agreement. If they have capacity to make their own decisions, the decision is theirs — even if you disagree with it.</p>
          <p>Where someone lacks capacity, we will work sensitively with whoever holds legal authority (for example a lasting power of attorney for health and welfare) and follow best-interest principles. If you are unsure, we can talk it through.</p>
        </div>
        <div>
          <h2>What we will ask you</h2>
          <ul>
            <li>What your relative enjoys and what a good week looks like</li>
            <li>Any mobility, sensory or communication needs we should plan for</li>
            <li>Whether they would prefer visits at home, telephone calls, or getting out</li>
            <li>The best days and times, and the best way to make first contact</li>
            <li>Anything that has not worked before, and why</li>
          </ul>
          <p>Please do not send detailed medical information through the general enquiry form. If there is something important we need to know, we will arrange a private conversation.</p>
          <a class="btn btn-outline" href="{{ route('contact') }}">Make an enquiry</a>
        </div>
      </div>

      <hr class="divider">

      <h2>What happens next</h2>
      <ol class="steps" style="margin-top:26px">
        <li><h3>We talk</h3><p>A short phone call to understand the situation. No charge, no commitment.</p></li>
        <li><h3>We meet</h3><p>Where possible, we meet your relative — with you present if they would like that.</p></li>
        <li><h3>We match</h3><p>We suggest a companion and arrange a low-pressure first introduction.</p></li>
        <li><h3>We check in</h3><p>After a few weeks we ask how it is going, and adjust if needed.</p></li>
      </ol>

      <h2 style="margin-top:1.8em">Keeping everyone safe</h2>
      <p>All companions are recruited through an application process with references, an appropriate DBS check and safeguarding training. Visits are agreed in advance, and there is a named coordinator you can contact if anything feels wrong.</p>
      <p>Our safeguarding policy explains what we do if we have a concern about someone's wellbeing, including when we would need to involve adult social care or the emergency services.</p>
      <div class="btn-row">
        <a class="btn btn-primary" href="{{ route('safeguarding') }}">Read our safeguarding policy</a>
        <a class="btn btn-outline" href="{{ route('faqs') }}">Common questions</a>
      </div>
    </div>
  </section>
@endsection