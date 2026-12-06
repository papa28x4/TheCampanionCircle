@extends('layouts.app')

@section('title', 'FAQs | The Companion Circle')

@section('content')
  <section class="page" id="page-faqs" data-name="Frequently asked questions"
    data-title="Frequently Asked Questions | The Companion Circle Coventry"
    data-desc="Answers to common questions about companionship, costs, matching, checks, safeguarding and volunteering in Coventry."
    data-path="faqs/">
    <div class="wrap section">
      <p class="eyebrow">Frequently asked questions</p>
      <h1>Your questions, answered</h1>
      <p class="lead">If your question is not here, please call us. We would rather answer it directly than have you guess.</p>

      <div style="margin-top:44px">
        <details class="acc">
          <summary>What is companionship, and how is it different from care?</summary>
          <div class="acc-body"><p>Companionship is company: conversation, shared interests, outings and social contact. Care involves support with personal needs such as washing, dressing, medication or mobility — and is regulated. We provide companionship only. If you need regulated care, we will say so and help you find the right service.</p></div>
        </details>

        <details class="acc">
          <summary>Do you provide personal care or medical support?</summary>
          <div class="acc-body"><p>No. Our companions do not provide personal care, administer medication, carry out moving and handling, or give medical advice. We are not registered with the Care Quality Commission and we do not describe ourselves as a care provider.</p></div>
        </details>

        <details class="acc">
          <summary>How much does companionship cost?</summary>
          <div class="acc-body"><p>Charges depend on the type and length of visits, how often they happen and travel. We will always explain costs clearly and in writing before anything starts. There is no charge for an initial conversation, and we will never ask you to commit on the first call.</p></div>
        </details>

        <details class="acc">
          <summary>How do you match people with companions?</summary>
          <div class="acc-body"><p>We look at interests, personality, location, availability and any practical needs such as mobility or language. We then suggest a companion and arrange a low-pressure first meeting. If it does not feel right, we will suggest someone else.</p></div>
        </details>

        <details class="acc">
          <summary>Are your companions checked?</summary>
          <div class="acc-body"><p>Yes. Every companion completes an application, provides references, undergoes an appropriate DBS check and completes safeguarding and boundaries training before being introduced to a member.</p></div>
        </details>

        <details class="acc">
          <summary>Can I arrange companionship for a relative?</summary>
          <div class="acc-body"><p>Yes, and many of our enquiries come from adult children. We will always seek your relative's consent before making contact, unless there are safeguarding concerns. See our <a href="{{ route('families') }}">families and carers page</a>.</p></div>
        </details>

        <details class="acc">
          <summary>My relative has dementia. Can they still have a companion?</summary>
          <div class="acc-body"><p>Often, yes. It depends on the person, their stage of dementia and what kind of support they need. We will talk it through honestly and will not take on an arrangement we cannot do well. We do not provide dementia nursing or personal care.</p></div>
        </details>

        <details class="acc">
          <summary>Where do you operate?</summary>
          <div class="acc-body"><p>We focus on Coventry and its surrounding neighbourhoods. See <a href="{{ route('community') }}">our community page</a> for the areas we currently cover. If you are just outside, ask us — we will be honest about whether we can help.</p></div>
        </details>

        <details class="acc">
          <summary>Can we meet the companion before starting?</summary>
          <div class="acc-body"><p>Yes. We always arrange an introduction before any regular arrangement begins. It is a chance for both sides to ask questions and see how the conversation flows.</p></div>
        </details>

        <details class="acc">
          <summary>What if the companion is not a good fit?</summary>
          <div class="acc-body"><p>Tell us and we will arrange a different introduction. You do not need to explain or apologise. Getting the match right matters more than getting it right first time.</p></div>
        </details>

        <details class="acc">
          <summary>Do you offer telephone companionship?</summary>
          <div class="acc-body"><p>Yes. Telephone companionship is a regular call at an agreed time, usually weekly and around 20–30 minutes, with the same person each time. It suits people who are housebound or prefer not to have visitors.</p></div>
        </details>

        <details class="acc">
          <summary>How do I make a complaint or raise a concern?</summary>
          <div class="acc-body"><p>Call us or email us and ask to speak to the coordinator. We will acknowledge your concern promptly, investigate it and tell you the outcome. Our <a href="{{ route('safeguarding') }}">safeguarding policy</a> sets out how concerns about someone's safety are handled, including when we would involve adult social care or the emergency services.</p></div>
        </details>
      </div>

      <div class="btn-row" style="margin-top:40px">
        <a class="btn btn-primary" href="{{ route('contact') }}">Ask us something else</a>
        <a class="btn btn-outline" href="{{ route('volunteer') }}">Become a volunteer</a>
      </div>
    </div>
  </section>
@endsection