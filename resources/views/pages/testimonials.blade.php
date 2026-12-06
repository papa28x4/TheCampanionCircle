@extends('layouts.app')

@section('title', 'Testimonials | The Companion Circle')

@section('content')
    <section class="page" id="page-testimonials" data-name="Testimonials"
    data-title="Testimonials | The Companion Circle, Coventry"
    data-desc="Feedback from members, families and volunteers. We only publish genuine testimonials with written permission."
    data-path="testimonials/">
    <div class="wrap section">
        <p class="eyebrow">Testimonials</p>
        <h1>What people tell us</h1>
        <p class="lead">We only publish feedback that is genuine and given with written permission. Everything currently shown on this page is clearly labelled placeholder content, included so the design can be reviewed before real feedback is collected.</p>

        <div class="notice" style="margin-top:30px">
        <p><strong>Please do not treat these quotes as real reviews.</strong> They are sample text for layout purposes only. No ratings, review counts or accreditations have been invented anywhere on this site.</p>
        </div>

        <div class="auto-grid" style="margin-top:36px">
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
        <article class="card quote">
            <span class="badge-sample">Placeholder content</span>
            <blockquote>"Dad was adamant he didn't need anyone. Now he asks me what time his friend is coming."</blockquote>
            <cite>Sample quote — family member, Walsgrave</cite>
        </article>
        </div>

        <hr class="divider">

        <h2>How we collect feedback</h2>
        <p>We ask members, families and volunteers for feedback after the first few weeks and then periodically afterwards. It can be given by phone, in writing or through a short form. We ask separately whether it can be published, and we offer the option of anonymity.</p>
        <p>We never edit a quote to change its meaning, and we never publish feedback about a named person without their explicit agreement.</p>

        <div class="btn-row" style="margin-top:30px">
        <a class="btn btn-primary" href="{{ route('contact') }}">Share your experience</a>
        <a class="btn btn-outline" href="{{ route('safeguarding') }}">Our safeguarding policy</a>
        </div>
    </div>
    </section>
@endsection