@extends('layouts.app')

@section('title', 'Nos services')

@section('content')

<section class="page-hero">
    <div class="section-label">NOS EXPERTISES — 2026</div>

    <h1>
        Des solutions<br>
        pensées pour<br>
        <span>aller plus loin.</span>
    </h1>

    <p>
        Nous combinons créativité, stratégie et technologie
        pour accompagner le développement de vos projets.
    </p>
</section>

<section class="services-list section-padding">

    <article class="service-detail">
        <span class="service-index">01 / IDENTITÉ</span>

        <div>
            <h2>Identité visuelle</h2>
            <p>
                Construire une identité forte et reconnaissable
                qui traduit les valeurs et la personnalité de votre marque.
            </p>

            <ul>
                <li>Création de logo</li>
                <li>Charte graphique</li>
                <li>Supports de communication</li>
                <li>Direction artistique</li>
            </ul>
        </div>
    </article>

    <article class="service-detail">
        <span class="service-index">02 / DIGITAL</span>

        <div>
            <h2>Développement web</h2>
            <p>
                Des expériences web modernes et intuitives,
                conçues pour répondre aux besoins de votre activité.
            </p>

            <ul>
                <li>Sites vitrines</li>
                <li>Sites institutionnels</li>
                <li>Interfaces web</li>
                <li>Intégration responsive</li>
            </ul>
        </div>
    </article>

    <article class="service-detail">
        <span class="service-index">03 / COMMUNICATION</span>

        <div>
            <h2>Communication digitale</h2>
            <p>
                Développer votre présence en ligne avec des contenus
                visuels cohérents et une communication efficace.
            </p>

            <ul>
                <li>Visuels publicitaires</li>
                <li>Création de contenus</li>
                <li>Supports pour réseaux sociaux</li>
                <li>Communication de marque</li>
            </ul>
        </div>
    </article>

</section>

<section class="approach section-padding">
    <div class="section-label">NOTRE ENGAGEMENT</div>

    <h2>Du concept à la<br><span>réalisation.</span></h2>

    <p>
        Nous accordons autant d'importance à la réflexion
        qu'à la qualité du résultat final.
    </p>

    <a href="{{ route('contact') }}" class="light-button">
        Parlons de votre projet ↗
    </a>
</section>

@endsection