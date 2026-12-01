@extends('layouts.shop')

@section('main-class', 'w-full')

@section('content')
    <section class="max-w-2xl mx-auto px-4 py-16 md:py-16 text-center">
        <p class="font-sans-soft text-xs uppercase tracking-widest text-muted-foreground">
            Personnalisation · Bientôt disponible
        </p>

        <h2 class="font-serif font-normal text-5xl md:text-6xl leading-snug text-foreground mt-4">
            Votre image, votre Fragment.
        </h2>

        <p class="font-sans-soft text-foreground/80 mt-6 leading-relaxed">
            L'outil créateur Fragment vous permettra de transformer votre propre image (une photo, un dessin, un portrait) pour créer un kit. 
            <br />
            Il est en cours de développement, pour vous le proposer bientôt.
        </p>
    </section>

    <section class="max-w-6xl mx-auto px-4 pb-16 md:pb-24">
        <div class="grid grid-cols-1 md:grid-cols-[60%_40%] gap-12 md:gap-16 md:items-stretch">
            <div>
                <img
                    src="{{ Vite::asset('resources/images/before-after.jpg') }}"
                    alt="Avant / après : une photo transformée en tableau en bois Fragment"
                    class="w-full h-full object-cover rounded-lg"
                >
            </div>

            <div class="flex flex-col justify-center">
                <p class="font-sans-soft text-xs uppercase tracking-widest text-muted-foreground">
                    Le créateur
                </p>

                <h2 class="font-serif font-normal text-4xl leading-none text-foreground mt-4">
                    Un tableau unique, pensé par vous.
                </h2>

                <p class="font-sans-soft text-foreground/80 mt-6 leading-relaxed">
                    Au lieu de choisir un motif de la collection, vous partez de l'image de votre choix. L'outil créateur la transforme en grille, associe une essence à chaque couleur et vous permet de faire des modifications manuelles. Vous obtenez un aperçu de votre Fragment avant de commander.
                </p>

                <p class="font-sans-soft text-foreground/80 mt-4 leading-relaxed">
                    Vous recevez ensuite le kit complet, prêt à assembler chez vous, comme pour n'importe quel Fragment.
                </p>
            </div>
        </div>
    </section>
<!--
    <section class="max-w-6xl mx-auto px-4 pb-16 md:pb-24">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-x-12 gap-y-12">
            <div class="border-t border-[#dbd3c6] pt-8">
                <span class="font-serif text-4xl text-primary">01</span>
                <h3 class="font-serif text-2xl text-foreground mt-4">Importez votre image</h3>
                <p class="font-sans-soft text-foreground/80 text-sm mt-2 leading-relaxed">Une photo de famille, un animal, un paysage, un dessin d'enfant : choisissez l'image que vous voulez transformer.</p>
            </div>

            <div class="border-t border-[#dbd3c6] pt-8">
                <span class="font-serif text-4xl text-primary">02</span>
                <h3 class="font-serif text-2xl text-foreground mt-4">Ajustez votre création</h3>
                <p class="font-sans-soft text-foreground/80 text-sm mt-2 leading-relaxed">Choisissez le format, le cadrage, le niveau de détail puis laissez le créateur associer chaque couleur de l'image à une essence de bois. Retouchez certaines zones et changer d'essences si vous le souhaitez.</p>
            </div>

            <div class="border-t border-[#dbd3c6] pt-8">
                <span class="font-serif text-4xl text-primary">03</span>
                <h3 class="font-serif text-2xl text-foreground mt-4">Visualisez et commandez</h3>
                <p class="font-sans-soft text-foreground/80 text-sm mt-2 leading-relaxed">Découvrez l'aperçu de votre Fragment avant de le commander. Nous préparons ensuite votre kit à l'atelier.</p>
            </div>
        </div>
    </section>
-->
    <section class="bg-[#f9f5ec] py-16 md:py-24">
        <div class="max-w-2xl mx-auto px-4 text-center">
            <p class="font-sans-soft text-xs uppercase tracking-widest text-muted-foreground">
                En attendant
            </p>

            <h2 class="font-serif font-normal text-5xl leading-none text-foreground mt-4">
                Personnalisation sur demande.
            </h2>

            <p class="font-sans-soft text-foreground/80 mt-6 leading-relaxed">
                En attendant le lancement du créateur, n'hésitez pas à nous contacter pour tout projet personnalisé. 
                <br />
                Précisez vos attentes (format, nombre de pièces, ...) et nous reviendrons vers vous avec une proposition de Fragment. 
                <br />
                Découvrez également les modèles de la collection, déjà prêts à être assemblés.
            </p>

            <div class="flex items-center justify-center gap-8 mt-8">
                <a
                    href="{{ route('shop.contact.send') }}"
                    class="inline-flex items-center gap-2 px-8 py-4 bg-primary text-background font-sans-soft text-sm uppercase hover:opacity-90 transition"
                >
                    Nous contacter
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"/>
                        <path d="m13 6 6 6-6 6"/>
                    </svg>
                </a>

                <a
                    href="{{ route('shop.products') }}"
                    class="relative inline-flex items-center gap-1 font-sans-soft text-sm text-foreground after:content-[''] after:absolute after:left-0 after:-bottom-1 after:h-px after:w-full after:origin-left after:scale-x-0 after:bg-primary after:transition-transform after:duration-500 hover:after:scale-x-100"
                >
                    Découvrir la collection
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"/>
                        <path d="m13 6 6 6-6 6"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>
@endsection
