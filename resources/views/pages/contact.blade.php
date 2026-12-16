@extends('layouts.app')

@section('title', 'Contact')

@section('content')

<section class="page-hero contact-hero">
    <div class="section-label">ENTRONS EN CONTACT</div>

    <h1>
        Une idée en tête ?<br>
        <span>Parlons-en.</span>
    </h1>

    <p>
        Vous avez un projet, une question ou une collaboration
        en tête ? Nous serions ravis d'en discuter.
    </p>
</section>

<section class="contact-section section-padding">

    <div class="contact-info">
        <div class="section-label">NOS COORDONNÉES</div>

        <h2>Faisons connaissance.</h2>

        <div class="contact-item">
            <span>EMAIL</span>
            <a href="mailto:contact@ateliernova.com">
                contact@ateliernova.com
            </a>
        </div>

        <div class="contact-item">
            <span>LOCALISATION</span>
            <p>Pointe-Noire, République du Congo</p>
        </div>

        <div class="contact-item">
            <span>DISPONIBILITÉ</span>
            <p>Du lundi au vendredi</p>
        </div>
    </div>

    <div class="contact-form">
        <h2>Parlez-nous de votre projet.</h2>

        <form action="#" method="POST">

            <div class="form-group">
                <label for="name">Votre nom</label>
                <input type="text" id="name" name="name"
                    placeholder="Nom complet" required>
            </div>

            <div class="form-group">
                <label for="email">Votre adresse email</label>
                <input type="email" id="email" name="email"
                    placeholder="exemple@email.com" required>
            </div>

            <div class="form-group">
                <label for="subject">Sujet</label>
                <input type="text" id="subject" name="subject"
                    placeholder="Objet de votre demande" required>
            </div>

            <div class="form-group">
                <label for="message">Votre message</label>
                <textarea id="message" name="message" rows="5"
                    placeholder="Décrivez votre projet..." required></textarea>
            </div>

            <button type="submit" class="dark-button">
                Envoyer le message ↗
            </button>

        </form>
    </div>

</section>

@endsection