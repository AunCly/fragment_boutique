@extends('layouts.shop')

@section('main-class', 'w-full')

@section('content')
    <section class="max-w-2xl mx-auto px-4 py-16 md:py-16 text-center">
        <p class="font-sans-soft text-xs uppercase tracking-widest text-muted-foreground">
            L'atelier
        </p>

        <h2 class="font-serif font-normal text-5xl md:text-6xl leading-snug text-foreground mt-4">
            Un atelier français qui <span class="italic">travaille le bois.</span>
        </h2>

        <p class="font-sans-soft text-foreground/80 mt-6 leading-relaxed">
            Les kits de marqueterie Fragment sont fabriqués artisanalement dans notre atelier situé en Charente, à Angoulême.
        </p>
    </section>

<!--
    <section class="max-w-6xl mx-auto px-4 pb-16 md:pb-24 text-center">
        <img
            src="{{ Vite::asset('resources/images/atelier-workshop.jpg') }}"
            alt="Atelier Fragment : découpe du bois français"
            class="w-full h-auto rounded-lg"
        >
    </section>
-->
    <section class="max-w-6xl mx-auto px-4 pb-16 md:pb-24">
        <div class="grid grid-cols-1 md:grid-cols-[40%_60%] gap-12 md:gap-16 items-center">
            <div>
                <p class="font-sans-soft text-xs uppercase tracking-widest text-muted-foreground">
                    La matière
                </p>

                <h2 class="font-serif font-normal text-4xl leading-none text-foreground mt-4">
                    Du bois, avec toutes ses nuances, qui rendent uniques vos créations.
                </h2>

                <p class="font-sans-soft text-foreground/80 mt-6 leading-relaxed">
                    Les pièces adhésives sont fabriquées à partir de feuilles de placage en bois. Nous privilégions des essences françaises ou européennes comme le chêne, le hêtre, le noyer ou encore le frêne. Chaque essence a sa couleur et chaque feuille sa propre texture — c'est ce qui donne du relief à chaque création, une fois assemblée. Pour proposer plus de couleurs, nous pouvons également utilisé du bois teinté par nos fournisseurs.
                    <br /><br />                    
                    Les cadres sont également fabriqués artisanalement dans notre atelier, à partir de bois massif.
                </p>
            </div>

            <div>
                <img
                    src="{{ Vite::asset('resources/images/atelier_placage.JPG') }}"
                    alt="Essences de bois français utilisées pour les tableaux Fragment"
                    class="w-full aspect-[3/2] object-cover rounded-lg"
                >
            </div>
        </div>
    </section>

    <section class="bg-[#f9f5ec] py-16 md:py-24">
        <div class="max-w-6xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-16 items-center">
                <div>
                    <img
                        src="{{ Vite::asset('resources/images/atelier-hands.jpg') }}"
                        alt="Mains façonnant un tableau en bois Fragment dans l'atelier"
                        class="w-full h-auto rounded-lg"
                    >
                </div>

                <div>
                    <p class="font-sans-soft text-xs uppercase tracking-widest text-muted-foreground">
                        La fabrication
                    </p>

                    <h2 class="font-serif font-normal text-4xl leading-none text-foreground mt-4">
                        Chaque kit est fabriqué artisanalement.
                    </h2>

                    <p class="font-sans-soft text-foreground/80 mt-6 leading-relaxed">
                        Le placage de bois est travaillé puis assemblé avec son support adhésif avant d'être découpé au laser, par essence, pour vous proposez des plaquettes de 25 à 100 pièces. 
                        <br /> 
                        Le support est également gravé pour chaque modèle : une grille avec des numéros correspondant aux différentes couleurs/essences de bois. 
                        <br />
                        En parallèle, nos cadres sont fabriqués sur mesure pour chaque taille de Fragment disponible.
                        <br />
                        Le kit est ensuite assemblé sur place et envoyé, avec son plan de montage et sa notice.
                    </p>

                    <div class="grid grid-cols-3 gap-6 mt-10">

                        <div class="border-t border-[#dbd3c6] pt-4">
                            <p class="font-serif text-2xl text-primary">100%</p>
                            <p class="font-sans-soft text-xs uppercase tracking-widest text-muted-foreground mt-1">Fabriqué en France</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-primary py-16 md:py-24">
        <div class="max-w-3xl mx-auto px-4 text-left">
            <p class="font-sans-soft text-xs uppercase tracking-widest text-background/70">
                Le créateur
            </p>

            <h2 class="font-serif font-normal text-3xl md:text-4xl leading-snug text-background mt-4">
                « Je voulais rendre accessible la marqueterie en bois, permettre à chacun de créer avec cette matière »
            </h2>

            <div class="mt-6 space-y-4">
                <p class="font-sans-soft text-background/80 leading-relaxed">
                   Après plusieurs années dans l'univers du jeu vidéo, derrière un bureau, j'ai choisi de me reconvertir dans un métier plus proche de la matière : l'ébénisterie. 
                   C'est en découvrant le travail du bois que je me suis intéressé à la marqueterie, une technique qui consiste à assembler de fines feuilles de bois pour créer des motifs et des compositions décoratives.
                    J'ai rapidement eu envie de rendre cette pratique plus accessible. La marqueterie demande généralement du savoir-faire, des outils et un espace de travail adapté. 
                    Je souhaitais aussi proposer une autre approche des loisirs créatifs, en privilégiant une matière naturelle et durable plutôt que les matériaux plastiques souvent utilisés.
                    <br /><br />
                    C'est ainsi qu'est né Fragment, en 2026.
                </p>
                <p class="font-sans-soft text-background/80 leading-relaxed">
                   Le principe est simple : vous choisissez un motif, je prépare tout le nécessaire et vous assemblez les fragments de bois chez vous, un à un. Pas besoin d'expérience, d'outils spécifiques ou d'atelier.
                    Au fil de l'assemblage, les nuances et les textures du bois donnent vie à une composition unique. Vous obtenez un véritable objet décoratif en bois, que vous aurez plaisir à assembler et à exposer.
                </p>
            </div>

            <p class="font-sans-soft text-background/70 italic mt-6">
                — Mathieu, fondateur de Fragment
            </p>
        </div>
    </section>

    <section class="max-w-2xl mx-auto px-4 py-16 md:py-24 text-center">
        <h2 class="font-serif font-normal text-5xl leading-none text-foreground">
            Choisissez votre Fragment.
        </h2>

        <div class="flex items-center justify-center gap-8 mt-8">
            <a
                href="{{ route('shop.products') }}"
                class="inline-flex items-center gap-2 px-8 py-4 bg-primary text-background font-sans-soft text-sm uppercase hover:opacity-90 transition"
            >
                Découvrir la collection
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"/>
                    <path d="m13 6 6 6-6 6"/>
                </svg>
            </a>

        </div>
    </section>
@endsection
