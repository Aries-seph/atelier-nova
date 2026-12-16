@extends('layouts.app')

@section('title', 'Accueil')

@section('content')

<section class="hero">
    <div class="hero-top">
        <span>STUDIO CRÉATIF INDÉPENDANT</span>
        <span>POINTE-NOIRE · CONGO</span>
    </div>

    <div class="hero-content">
        <p class="eyebrow">L'EXCELLENCE DANS CHAQUE DÉTAIL.</p>

        <h1>
            Nous créons<br>
            des idées qui<br>
            <span>font la différence.</span>
        </h1>

        <div class="hero-bottom">
            <p>
                Nous accompagnons les marques et les entreprises
                dans la création de leur identité et de leur présence digitale.
            </p>

            <a href="{{ route('services') }}" class="dark-button">
                Découvrir nos services ↗
            </a>
        </div>
    </div>

    <div class="hero-number">01 / 03</div>
</section>

<section class="about section-padding">
    <div class="section-label">01 — À PROPOS</div>

    <div class="about-content">
        <h2>
            Nous transformons<br>
            les idées en <span>identités.</span>
        </h2>

        <div class="about-description">
            <p>
                Atelier Nova est un studio créatif spécialisé dans
                la communication visuelle et les solutions digitales.
            </p>

            <p>
                Notre ambition est simple : donner vie à des projets
                qui ont du sens, avec une approche stratégique,
                esthétique et fonctionnelle.
            </p>

            <a href="{{ route('contact') }}" class="text-link">
                Travaillons ensemble ↗
            </a>
        </div>
    </div>
</section>

<section class="services-preview section-padding">
    <div class="section-heading">
        <div>
            <div class="section-label">02 — NOS EXPERTISES</div>
            <h2>Ce que nous faisons.</h2>
        </div>

        <a href="{{ route('services') }}" class="text-link">
            Tous nos services ↗
        </a>
    </div>

    <div class="service-grid">

        <article class="service-card">
            <span>01</span>
            <h3>Identité visuelle</h3>
            <p>
                Création de logos, chartes graphiques et univers
                visuels cohérents pour votre marque.
            </p>
        </article>

        <article class="service-card">
            <span>02</span>
            <h3>Développement web</h3>
            <p>
                Conception de sites web modernes, responsives
                et adaptés à vos objectifs.
            </p>
        </article>

        <article class="service-card">
            <span>03</span>
            <h3>Communication digitale</h3>
            <p>
                Création de contenus et supports de communication
                pour développer votre visibilité.
            </p>
        </article>

    </div>
</section>

<section class="approach section-padding">
    <div class="section-label">03 — NOTRE APPROCHE</div>

    <h2>
        Chaque projet mérite<br>
        une vision <span>singulière.</span>
    </h2>

    <p>
        De la première idée à la réalisation finale, nous privilégions
        l'écoute, la créativité et la précision.
    </p>

    <a href="{{ route('contact') }}" class="light-button">
        Démarrer un projet ↗
    </a>
</section>

<section class="home-contact section-padding">
    <div class="section-label">04 — ET SI ON COMMENÇAIT ?</div>

    <h2>Votre prochaine idée<br>commence ici.</h2>

    <a href="{{ route('contact') }}" class="dark-button">
        Contactez-nous ↗
    </a>
</section>

@endsection