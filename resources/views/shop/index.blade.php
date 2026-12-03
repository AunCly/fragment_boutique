@extends('layouts.shop')

@section('main-class', 'w-full')

@section('content')
    <section class="relative overflow-hidden">
        <img
            src="{{ Vite::asset('resources/images/h_wood_line_cream_dark_full.png') }}"
            alt=""
            aria-hidden="true"
            class="pointer-events-none select-none absolute inset-0 w-full h-full object-cover opacity-40"
        >

        <div class="relative max-w-6xl mx-auto px-4 py-16 md:py-24 grid grid-cols-1 md:grid-cols-[40%_60%] gap-12 md:gap-16 items-center">
            <div>
                <p class="font-sans-soft text-xs uppercase tracking-widest text-muted-foreground">
                    Atelier français · Kit de marqueterie en bois
                </p>

                <h1 class="font-serif font-normal text-7xl leading-none text-foreground mt-4">
                    Un objet décoratif
                    <br>
                    <span class="text-primary italic">créé par vous.</span>
                </h1>

                <p class="font-sans-soft text-foreground/80 mt-6 leading-relaxed">
                    Choisissez un modèle dans notre collection. Vous recevez un kit complet à assembler chez vous. Le résultat : un objet décoratif en bois, fabriqué de vos mains, à afficher chez vous.
                </p>

                <a
                    href="{{ route('shop.products') }}"
                    class="inline-flex items-center gap-2 mt-8 px-8 py-4 bg-primary text-background font-sans-soft text-sm uppercase hover:opacity-90 transition"
                >
                    Découvrir la collection
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"/>
                        <path d="m13 6 6 6-6 6"/>
                    </svg>
                </a>

                <div class="mt-6">
                    <a
                        href="{{ route('shop.custom') }}"
                        class="inline-block px-8 py-4 border border-transparent hover:border-primary text-foreground font-sans-soft text-sm uppercase tracking-wide transition-colors duration-300"
                    >
                        Créer votre Fragment personnalisé
                    </a>
                </div>
            </div>

            <div>
                <img
                    src="{{ Vite::asset('resources/images/hero-evoli-room.png') }}"
                    alt="Tableau en bois Fragment assemblé, installé dans un intérieur"
                    class="w-full h-auto rounded-lg"
                >
            </div>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-4 py-16 md:py-24">
        <div class="grid grid-cols-1 md:grid-cols-[60%_40%] gap-12 md:gap-16 items-end">
            <div>
                <p class="font-sans-soft text-xs uppercase tracking-widest text-muted-foreground">
                    Collection
                </p>

                <h2 class="font-serif font-normal text-3xl leading-none text-foreground mt-4">
                    Nos Fragments
                </h2>

                <p class="font-sans-soft text-foreground/80 mt-6 leading-relaxed">
                    Chaque Fragment est un tableau en bois à assembler. Choisissez un motif, un format, une option pour le cadre et recevez tout ce qu'il faut pour le réaliser chez vous.
                </p>
            </div>

            <div class="md:text-right">
                <a
                    href="{{ route('shop.products') }}"
                    class="relative inline-flex items-center gap-1 font-sans-soft text-sm text-foreground after:content-[''] after:absolute after:left-0 after:-bottom-1 after:h-px after:w-full after:origin-left after:scale-x-0 after:bg-primary after:transition-transform after:duration-500 hover:after:scale-x-100"
                >
                    Voir toute la collection
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"/>
                        <path d="m13 6 6 6-6 6"/>
                    </svg>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mt-12">
            @foreach($fragments as $fragment)
                <div class="group">
                    @if($fragment['image'])
                        <div class="w-full aspect-square rounded-lg overflow-hidden">
                            <img src="{{ $fragment['image'] }}" alt="{{ $fragment['imageAlt'] }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        </div>
                    @else
                        <div class="w-full aspect-square bg-muted rounded-lg flex items-center justify-center text-muted-foreground font-sans-soft text-sm">Pas d'image</div>
                    @endif
                    <div class="flex items-start justify-between mt-4">
                        <div>
                            <p class="font-serif text-foreground">{{ $fragment['title'] }}</p>
                            <p class="font-sans-soft text-xs text-muted-foreground mt-1">{{ $fragment['category'] }}</p>
                        </div>
                        <p class="font-sans-soft text-sm text-foreground">{{ number_format((float) $fragment['price'], 2, ',', ' ') }} €</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-4 py-16 md:py-24">
        <div class="grid grid-cols-1 md:grid-cols-[60%_40%] gap-12 md:gap-16 md:items-stretch">
            <div>
                <img
                    src="{{ Vite::asset('resources/images/before-after.jpg') }}"
                    alt="Avant / après : une photo transformée en tableau en bois Fragment"
                    class="w-full h-full object-cover rounded-lg"
                >
            </div>

            <div>
                <p class="font-sans-soft text-xs uppercase tracking-widest text-muted-foreground">
                    Personnalisation
                </p>

                <h2 class="font-serif font-normal text-4xl leading-none text-foreground mt-4">
                    Créez votre propre Fragment.
                </h2>

                <p class="font-sans-soft text-foreground/80 mt-6 leading-relaxed">
                   Au lieu de choisir un motif existant de la collection, vous utilisez votre propre image (une photo, un dessin, une création) et nous la transformons en Fragment.
                    <br /> 
                    Vous voyez l'aperçu avant de commander.
                </p>

                <a
                    href="{{ route('shop.custom') }}"
                    class="inline-flex items-center gap-2 mt-8 px-8 py-4 bg-primary text-background font-sans-soft text-sm uppercase hover:opacity-90 transition"
                >
                    Créer mon Fragment
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"/>
                        <path d="m13 6 6 6-6 6"/>
                    </svg>
                </a>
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
                        Comment ça marche
                    </p>

                    <h2 class="font-serif font-normal text-4xl leading-none text-foreground mt-4">
                        Assembler, révéler, exposer
                    </h2>

                    <div class="mt-8 border-t border-[#dbd3c6] divide-y divide-[#dbd3c6]">
                        <div class="flex gap-6 py-6">
                            <span class="font-serif text-2xl text-primary">01</span>
                            <div>
                                <h3 class="font-serif text-lg text-foreground">Choisissez votre Fragment</h3>
                                <p class="font-sans-soft text-foreground/80 text-sm mt-1 leading-relaxed">Sélectionnez un modèle de la collection ou créer un Fragment personnalisé.</p>
                            </div>
                        </div>

                        <div class="flex gap-6 py-6">
                            <span class="font-serif text-2xl text-primary">02</span>
                            <div>
                                <h3 class="font-serif text-lg text-foreground">Recevez votre kit</h3>
                                <p class="font-sans-soft text-foreground/80 text-sm mt-1 leading-relaxed">Un kit complet arrive chez vous : toutes les pièces de bois prédécoupées et adhésives, le support numéroté, le plan de montage, le cadre.</p>
                            </div>
                        </div>

                        <div class="flex gap-6 py-6">
                            <span class="font-serif text-2xl text-primary">03</span>
                            <div>
                                <h3 class="font-serif text-lg text-foreground">Assemblez-le</h3>
                                <p class="font-sans-soft text-foreground/80 text-sm mt-1 leading-relaxed">Placez chaque pièce de bois sur la grille du support, directement à la main ou avec une pince. Aucun outil supplémentaire ni compétence requis. Variez le sens des pièces pour révéler la texture du bois. </p>
                            </div>
                        </div>

                        <div class="flex gap-6 py-6">
                            <span class="font-serif text-2xl text-primary">04</span>
                            <div>
                                <h3 class="font-serif text-lg text-foreground">Exposez votre création</h3>
                                <p class="font-sans-soft text-foreground/80 text-sm mt-1 leading-relaxed">Votre tableau est prêt à être posé ou accroché chez vous. Vous l'avez fait vous-même. Il devient un élément décoratif unique.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <a
                            href="{{ route('shop.how-it-works') }}"
                            class="relative inline-flex items-center gap-1 font-sans-soft text-sm text-foreground after:content-[''] after:absolute after:left-0 after:-bottom-1 after:h-px after:w-full after:origin-left after:scale-x-0 after:bg-primary after:transition-transform after:duration-500 hover:after:scale-x-100"
                        >
                            Plus de détails
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14"/>
                                <path d="m13 6 6 6-6 6"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-[#f6efe4] py-16 md:py-24">
        <div class="max-w-6xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-[40%_60%] gap-12 md:gap-16 items-center">
                <div>
                    <p class="font-sans-soft text-xs uppercase tracking-widest text-muted-foreground">
                        L'atelier
                    </p>

                    <h2 class="font-serif font-normal text-4xl leading-none text-foreground mt-4">
                        Un kit de marqueterie fabriqué artisanalement.
                    </h2>

                    <p class="font-sans-soft text-foreground/80 mt-6 leading-relaxed">
                        Chaque Fragment est préparé dans notre atelier, en Charente, en privilégiant des essences de bois françaises ou européennes : chêne, hêtre, noyer, frêne... Le placage est découpé et assemblé pour vous proposer directement des pièces adhésives faciles à utiliser. 
                        <br />
                        Les cadres sont également fabriqués à l'atelier, à partir de bois massif.
                    </p>

                    <div class="mt-8">
                        <a
                            href="{{ route('shop.workshop') }}"
                            class="relative inline-flex items-center gap-1 font-sans-soft text-sm text-foreground after:content-[''] after:absolute after:left-0 after:-bottom-1 after:h-px after:w-full after:origin-left after:scale-x-0 after:bg-primary after:transition-transform after:duration-500 hover:after:scale-x-100"
                        >
                            En savoir plus
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14"/>
                                <path d="m13 6 6 6-6 6"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <div>
                    <img
                        src="{{ Vite::asset('resources/images/atelier-workshop.jpg') }}"
                        alt="Atelier Fragment : découpe du bois français"
                        class="w-full h-auto rounded-lg"
                    >
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-4 py-16 md:py-24">
        <div class="grid grid-cols-1 md:grid-cols-[60%_40%] gap-12 md:gap-16 items-end">
            <div>
                <p class="font-sans-soft text-xs uppercase tracking-widest text-muted-foreground">
                    Galerie
                </p>

                <h2 class="font-serif font-normal text-3xl leading-none text-foreground mt-4">
                    Des Fragments, chez vous.
                </h2>

                <p class="font-sans-soft text-foreground/80 mt-6 leading-relaxed">
                    Une galerie photo de vos créations, à partir de la collection ou de modèles personnalisés, exposées chez vous.
                </p>
            </div>

            <div class="md:text-right">
                <a
                    href="{{ route('shop.gallery') }}"
                    class="relative inline-flex items-center gap-1 font-sans-soft text-sm text-foreground after:content-[''] after:absolute after:left-0 after:-bottom-1 after:h-px after:w-full after:origin-left after:scale-x-0 after:bg-primary after:transition-transform after:duration-500 hover:after:scale-x-100"
                >
                    Voir la galerie
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"/>
                        <path d="m13 6 6 6-6 6"/>
                    </svg>
                </a>
            </div>
        </div>

        @if ($galleryImages->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 mt-12">
                @foreach ($galleryImages as $image)
                    <div class="group">
                        <div class="w-full aspect-square rounded-lg overflow-hidden">
                            <img
                                src="{{ $image->url }}"
                                alt="{{ $image->alt_text }}"
                                loading="lazy"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                            >
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <div class="max-w-6xl mx-auto px-4">
        <div class="border-t border-[#dbd3c6]"></div>
    </div>

    <section class="max-w-2xl mx-auto px-4 py-16 md:py-24 text-center">
        <h2 class="font-serif font-normal text-5xl leading-none text-foreground">
            Prêt à créer le vôtre ?
        </h2>
        
        <p class="font-sans-soft text-foreground/80 mt-6 leading-relaxed">
            Commandez votre Fragment et profitez d'un nouveau moment de loisir créatif.
        </p>
        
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

            <a
                href="{{ route('shop.custom') }}"
                class="relative inline-flex items-center gap-1 font-sans-soft text-sm text-foreground after:content-[''] after:absolute after:left-0 after:-bottom-1 after:h-px after:w-full after:origin-left after:scale-x-0 after:bg-primary after:transition-transform after:duration-500 hover:after:scale-x-100"
            >
                Créer mon fragment
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"/>
                    <path d="m13 6 6 6-6 6"/>
                </svg>
            </a>
        </div>
    </section>
@endsection
