<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Portfolio - Franthesa</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400&display=swap"
        rel="stylesheet">
</head>

<body>
    <nav style="background: #1a1a1a; padding: 10px; text-align: center;">
        <a href="#accueil" style="color: white; margin: 0 10px; text-decoration: none;">Accueil</a>
        <a href="{{ route('projects.index') }}" style="color: #d81b60; margin: 0 10px; text-decoration: none; font-weight: bold;">Gérer Projets</a>
        <a href="{{ route('messages.index') }}" style="color: #d81b60; margin: 0 10px; text-decoration: none; font-weight: bold;">Messages Reçus</a>
    </nav>

    <header class="hero" id="accueil">
        <div class="card">
            <div class="profile">
                <img src="{{ asset('image/photo_2026-03-16_14-14-50.jpg') }}" alt="Franthesa Katekesha">
            </div>
            <h1>Franthesa Katekesha</h1>
            <p class="presentation">Étudiante en informatique & Intelligence Artificielle</p>
            <p class="subtitle">Bienvenue dans mon portfolio</p>
        </div>
    </header>

    <main class="container">
        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 1px solid #c3e6cb;">
                {{ session('success') }}
            </div>
        @endif

        <section id="qui-suis-je">
            <h2>Qui suis-je ?</h2>
            <p>
                Étudiante en informatique, précisément en intelligence artificielle.
                Passionnée par l’apprentissage des nouvelles technologies.
                J’aime trouver des solutions à différents types de problèmes grâce à la technologie.
            </p>
        </section>

        <section id="interets">
            <h2>Centres d’intérêt</h2>
            <div class="skills">
                <div class="skill">✨ Apprendre des nouvelles technologies</div>
                <div class="skill">📸 Découvrir des nouvelles cultures</div>
                <div class="skill">🌿 Design Web</div>
            </div>
        </section>

        <section id="objectifs">
            <h2>Objectifs & Projets</h2>
            <div class="projects">
                @forelse($projects as $project)
                    <div class="project">
                        @if($project->image)
                            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 15px;">
                        @endif
                        <h3>{{ $project->title }}</h3>
                        <p>{{ $project->description }}</p>
                        @if($project->link)
                            <a href="{{ $project->link }}" target="_blank" style="color: var(--primary-pink); text-decoration: none; font-weight: bold; display: block; margin-top: 10px;">Voir le projet →</a>
                        @endif
                    </div>
                @empty
                    <div class="project">
                        <h3>À venir</h3>
                        <p>Restez à l'écoute pour de nouveaux projets passionnants !</p>
                    </div>
                @endforelse
            </div>
        </section>

        <section id="contact">
            <h2>Contactez-moi</h2>
            <form action="{{ route('contact.submit') }}" method="POST">
                @csrf

                <label for="nom">Nom :</label>
                <input type="text" id="nom" name="nom" placeholder="Votre nom" required>

                <label for="email">Email :</label>
                <input type="email" id="email" name="email" placeholder="votre@email.com" required>

                <label for="message">Message :</label>
                <textarea id="message" name="message" rows="5" placeholder="Votre message..." required></textarea>

                <button type="submit">Envoyer le message</button>
            </form>
        </section>
    </main>

    <footer>
        <p>Contact : Franthesatshim@gmail.com</p>
        <p>© 2026 - Portfolio Franthesa</p>
    </footer>

</body>

</html>
