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

    <section class="max-w-6xl mx-auto px-4 pb-16 md:pb-24 text-center">
        <img
            src="{{ Vite::asset('resources/images/atelier-workshop.jpg') }}"
            alt="Atelier Fragment : découpe du bois français"
            class="w-full h-auto rounded-lg"
        >
    </section>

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
                    src="{{ Vite::asset('resources/images/atelier-wood.jpg') }}"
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
                    Après une reconversion, d'un emploi de bureau dans l'univers des jeux vidéo vers le métier d'ébéniste, j'ai lancé Fragment en 2026. 
                    L'idée est partie d'un constat simple : le travail du bois est passionnant mais la marqueterie, c'est à dire l'utilisation de feuilles de placage en bois pour créer des motifs appliqués sur des meubles depuis des siècles ou pour créer des oeuvres à part entière, est un art qui n'est pas toujours accesssible. 
                    J'ai également constaté que beaucoup de loirsirs créatifs sont aujourd'hui basés sur des matériaux plastiques ou à usage unique. J'espère offrir une alternative plus durable, à partir d'une matière naturelle.  
                </p>
                <p class="font-sans-soft text-background/80 leading-relaxed">
                    Fragment vous permet donc de créer un vrai objet décoratif en bois, sans avoir besoin de savoir-faire, d'outils spécifiques ou d'atelier. 
                    Vous choisissez un motif, on prépare tout, vous l'assemblez chez vous en jouant avec les essences et les textures du bois. Le résultat est unique.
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
