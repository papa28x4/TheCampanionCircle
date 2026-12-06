@extends('layouts.app')

@section('title', 'Accessibility | The Companion Circle')

@section('content')
<section class="page" id="page-accessibility" data-name="Accessibility statement"
  data-title="Accessibility Statement | The Companion Circle Coventry"
  data-desc="Our commitment to accessible web design, targeting WCAG 2.2 AA, and how to tell us if something is difficult to use."
  data-path="accessibility/">
  <div class="wrap section prose">
    <p class="eyebrow">Accessibility</p>
    <h1>Accessibility statement</h1>
    <p>We want this website to be usable by everyone, including people with visual, hearing, motor or cognitive impairments, and people who are not confident with technology.</p>

    <h2>Our target</h2>
    <p>We aim to meet the Web Content Accessibility Guidelines (WCAG) version 2.2 at Level AA. This is an ongoing commitment rather than a one-off achievement.</p>

    <h2>What we have done</h2>
    <ul>
      <li>Used a minimum body text size of 18px with generous line spacing</li>
      <li>Chosen colour combinations with strong contrast</li>
      <li>Made every interactive element reachable and usable by keyboard</li>
      <li>Provided clearly visible focus indicators</li>
      <li>Written meaningful HTML headings and landmarks for screen readers</li>
      <li>Labelled every form field and provided clear, plain-English error messages</li>
      <li>Used large buttons and touch targets of at least 44 by 44 pixels</li>
      <li>Included descriptive alternative text for images, or marked decorative images as decorative</li>
      <li>Respected the operating system's "reduce motion" setting</li>
      <li>Made the layout fully responsive, from small phones to large screens</li>
      <li>Kept the telephone number visible in the header on every page</li>
      <li>Avoided flashing content, autoplay media and complicated menus</li>
    </ul>

    <h2>Known limitations</h2>
    <ul>
      <li>Photography is currently represented by placeholders; alt text will be written for every real image before publication.</li>
      <li>The interactive map on the Contact page uses OpenStreetMap tiles. A text alternative and a directions link are provided alongside it.</li>
      <li>Some third-party embedded content (such as maps) may not fully meet our accessibility standards. We provide equivalent contact information in text form.</li>
      <li>This demonstration site uses JavaScript for page navigation. The production site publishes each page at its own permanent URL.</li>
    </ul>

    <h2>Adjusting your device</h2>
    <p>You can zoom the page using Ctrl and + (or Cmd and + on a Mac). Your browser's settings can also increase text size, change colours and enable high-contrast modes. If you use a screen reader, all content should be announced in a logical order.</p>

    <h2>Tell us if something is difficult</h2>
    <p>If you find any part of this website hard to use, please tell us. We will do our best to fix it and to give you the information you need in another way.</p>
    <p>Email <a href="mailto:enquiries@thecompanioncircle.co.uk">enquiries@thecompanioncircle.co.uk</a> or call <a href="tel:+442476000000">024 7600 0000</a>.</p>

    <h2>Enforcement</h2>
    <p>If you are not satisfied with our response, you can contact the Equality Advisory and Support Service (EASS) for advice about your rights under the Equality Act 2010.</p>

    <p class="hint" style="margin-top:34px">This statement was prepared for a demonstration website and should be reviewed alongside a formal accessibility audit before launch.</p>
  </div>
</section>
@endsection