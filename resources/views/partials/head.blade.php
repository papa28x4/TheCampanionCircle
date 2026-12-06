<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'The Companion Circle | Elderly Companionship in Coventry')</title>
    <meta name="description" content="Friendly companionship, home visits, telephone befriending and social activities for older people across Coventry. Bringing friendship, care and connection.">
    <link rel="canonical" href="https://www.thecompanioncircle.org.uk/">
    <meta name="theme-color" content="#16324F">
    <link rel="icon" type="image/x-icon" href="/images/favicon.png">

    <!-- Open Graph / social -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="The Companion Circle">
    <meta property="og:locale" content="en_GB">
    <meta property="og:title" content="The Companion Circle | Elderly Companionship in Coventry">
    <meta property="og:description" content="Friendly companionship, home visits, telephone befriending and social activities for older people across Coventry.">
    <meta property="og:url" content="https://www.thecompanioncircle.org.uk/">
    <meta property="og:image" content="https://www.thecompanioncircle.org.uk/assets/og-image.jpg">
    <meta property="og:image:alt" content="Two people sharing a cup of tea and a conversation">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600;700&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Leaflet — interactive map on the Contact page -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">

    @stack('head')
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">


    <x-structured-data path="organization.json" />
</head>
