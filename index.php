<?php
// SISTEMA DE IDIOMAS Y TRADUCCIÓN (PHP BACKEND)
$lang = isset($_GET['lang']) ? $_GET['lang'] : 'it'; 

$translations = [
    'it' => [
        'title' => 'IXIMĀ | Boutique del Cacao Cerimoniale',
        'nav_boutique' => 'Boutique',
        'nav_history' => 'La Storia',
        'nav_process' => 'Il Processo',
        'nav_login' => 'Accedi',
        'nav_cart' => 'Carrello',
        'hero_tagline' => "Prima dell'oggetto, esiste il rituale.",
        
        // HISTORIA
        'history_title' => "Il Filo Conduttore: La Storia Sacra del Cacao",
        'history_subtitle' => "Dalle sue origini, il cacao è stato un ponte tra l'essere umano, l'universo e il divino.",
        'history_points' => [
            [
                'era' => 'Mocayas & Olmecas',
                'title' => 'I Primi Custodi',
                'desc' => "Più di 5.300 anni fa, le prime civiltà mesoamericane scoprirono e iniziarono a coltivare formalmente il sacro Kakaw.",
                'img' => 'https://images.unsplash.com/photo-1628186259453-274794e216e9?q=80&w=800&auto=format&fit=crop'
            ],
            [
                'era' => 'Mayas & Toltecas',
                'title' => 'La Connessione Cosmica',
                'desc' => "Concepito come dono del dio Quetzalcóatl, il cacao fu integrato nella mitologia e nei rituali. Era considerato il centro energetico (Teyola) e un veicolo per la conoscenza di sé (Ximi Ximati).",
                'img' => 'https://images.unsplash.com/photo-1518622177308-f99ba5ab524b?q=80&w=800&auto=format&fit=crop'
            ],
            [
                'era' => 'Mexicas',
                'title' => 'Il Simbolo del Potere',
                'desc' => "Valutata come moneta e bevanda stimolante, il Xocolātl era strettamente riservato all'élite: nobili, sacerdoti e guerrieri.",
                'img' => 'https://images.unsplash.com/photo-1542385078-7561de6e756c?q=80&w=800&auto=format&fit=crop'
            ],
            [
                'era' => 'Attualità',
                'title' => 'La Resistenza Rituale',
                'desc' => "Dopo la colonizzazione europea, che ha spogliato la pianta del suo misticismo per trasformarla in un prodotto di consumo, IXIMĀ nasce con lo scopo di recuperare l'\"anima\" del cacao e restituirgli il suo posto come materia rituale.",
                'img' => 'https://images.unsplash.com/photo-1559525839-b184a4d698c7?q=80&w=800&auto=format&fit=crop'
            ]
        ],

        // GENÉTICA
        'genetics' => [
            'title' => 'Classificazione Genetica del Cacao',
            'subtitle' => 'Esploriamo le tre principali varietà di cacao, ognuna con caratteristiche uniche che definiscono il loro sapore e il loro posto nel mondo del cioccolato.',
            'varieties' => [
                ['name' => 'Criollo', 'desc' => 'Conosciuto per la sua qualità squisita, maggior contenuto di grassi e minor amarezza, ricco di tannini. È delicato nella coltivazione e raro, apprezzato per la sua complessità aromatica.'],
                ['name' => 'Forastero', 'desc' => 'Molto resistente e produttivo, è la varietà più comune, rappresentando l\'80% del cacao mondiale. Ha un profilo di sapore più piatto, ideale per il cioccolato di consumo di massa.'],
                ['name' => 'Trinitario', 'desc' => 'Un ibrido naturale che combina la robustezza del Forastero con la finezza degli aromi del Criollo. Offre un equilibrio tra resistenza e un profilo di sapore sofisticato.']
            ]
        ],

        'boutique_title' => 'La Boutique',
        'add_to_cart' => 'Aggiungi al carrello',
        'process_title' => 'Il Processo',
        'footer_edition' => 'Prima collezione, 2026. Edizione 01/50.<br><span class="inline-block mt-2">Spedizione in tutto il mondo.</span>',
        'footer_terms' => 'Termini & Condizioni',
        'footer_privacy' => 'Privacy Policy',
        'products' => [
            ['title' => 'Contenitore per Cacao', 'desc' => 'Alluminio anodizzato nero opaco. Chiusura ermetica.', 'price' => '€ 85,00', 'img' => 'https://images.unsplash.com/photo-1611162458324-aae1eb4129a4?q=80&w=600&auto=format&fit=crop'],
            ['title' => 'Jícara Naturale', 'desc' => 'Zucca naturale coltivata e curata a mano, senza rivestimenti lucidi.', 'price' => '€ 45,00', 'img' => 'https://images.unsplash.com/photo-1602283995646-cb1e6a71553c?q=80&w=600&auto=format&fit=crop'],
            ['title' => 'Utensili in Legno', 'desc' => 'Molinillo e cucchiaio scolpiti in pregiato legno di noce scuro.', 'price' => '€ 60,00', 'img' => 'https://images.unsplash.com/photo-1596434440656-7ee69e9a1170?q=80&w=600&auto=format&fit=crop']
        ],
        'steps' => [
            'Il cacao si integra nell\'acqua calda (1 misurino = 15 g).',
            'Il movimento attiva la miscela. La consistenza prende forma nel processo.',
            'Si degusta ancora caldo, direttamente dalla Jícara.'
        ]
    ],
    'es-latam' => [
        'title' => 'IXIMĀ | Boutique de Cacao Ceremonial',
        'nav_boutique' => 'Boutique',
        'nav_history' => 'La Historia',
        'nav_process' => 'El Proceso',
        'nav_login' => 'Ingresar',
        'nav_cart' => 'Carrito',
        'hero_tagline' => "Antes del objeto, existe el ritual.",
        
        // HISTORIA
        'history_title' => "El Hilo Conductor: La Historia Sagrada del Cacao",
        'history_subtitle' => "Desde sus orígenes, el cacao ha sido un puente entre el ser humano, el universo y lo divino.",
        'history_points' => [
            [
                'era' => 'Mocayas y Olmecas',
                'title' => 'Los Primeros Custodios',
                'desc' => "Hace más de 5,300 años, las primeras civilizaciones mesoamericanas descubrieron y comenzaron a cultivar formalmente el sagrado Kakaw.",
                'img' => 'https://images.unsplash.com/photo-1628186259453-274794e216e9?q=80&w=800&auto=format&fit=crop'
            ],
            [
                'era' => 'Mayas y Toltecas',
                'title' => 'La Conexión Cósmica',
                'desc' => "Concebido como un regalo del dios Quetzalcóatl, el cacao se integró en la mitología y los rituales. Era considerado el centro energético (Teyola) y un vehículo para el autoconocimiento (Ximi Ximati).",
                'img' => 'https://images.unsplash.com/photo-1518622177308-f99ba5ab524b?q=80&w=800&auto=format&fit=crop'
            ],
            [
                'era' => 'Mexicas',
                'title' => 'El Símbolo de Poder',
                'desc' => "Valorada como moneda y bebida estimulante, el Xocolātl estaba reservado estrictamente para la élite: nobles, sacerdotes y guerreros.",
                'img' => 'https://images.unsplash.com/photo-1542385078-7561de6e756c?q=80&w=800&auto=format&fit=crop'
            ],
            [
                'era' => 'Actualidad',
                'title' => 'La Resistencia Ritual',
                'desc' => "Tras la colonización europea, que despojó a la planta de su misticismo para volverla un producto de consumo masivo, IXIMĀ nace con el propósito de recuperar el \"alma\" del cacao y devolverle su lugar como materia ritual.",
                'img' => 'https://images.unsplash.com/photo-1559525839-b184a4d698c7?q=80&w=800&auto=format&fit=crop'
            ]
        ],

        // GENÉTICA
        'genetics' => [
            'title' => 'Clasificación Genética del Cacao',
            'subtitle' => 'Exploramos las tres principales variedades de cacao, cada una con características únicas que definen su sabor y su lugar en el mundo del chocolate.',
            'varieties' => [
                ['name' => 'Criollo', 'desc' => 'Conocido por su exquisita calidad, mayor contenido de grasa y menor amargor, rico en taninos. Es delicado en cultivo y escaso, valorado por su complejidad aromática.'],
                ['name' => 'Forastero', 'desc' => 'Muy resistente y productivo, es la variedad más común, representando el 80% del cacao mundial. Tiene un perfil de sabor más plano, ideal para chocolate de consumo masivo.'],
                ['name' => 'Trinitario', 'desc' => 'Un híbrido natural que combina la robustez del Forastero con la finura de los aromas del Criollo. Ofrece un equilibrio entre resistencia y un perfil de sabor sofisticado.']
            ]
        ],

        'boutique_title' => 'La Boutique',
        'add_to_cart' => 'Agregar al carrito',
        'process_title' => 'El Proceso',
        'footer_edition' => 'Primera colección, 2026. Edición 01/50.<br><span class="inline-block mt-2">Envíos a todo el mundo.</span>',
        'footer_terms' => 'Términos y Condiciones',
        'footer_privacy' => 'Política de Privacidad',
        'products' => [
            ['title' => 'Contenedor de Cacao', 'desc' => 'Aluminio anodizado negro mate. Cierre hermético.', 'price' => '$ 1,700 MXN', 'img' => 'https://images.unsplash.com/photo-1611162458324-aae1eb4129a4?q=80&w=600&auto=format&fit=crop'],
            ['title' => 'Jícara Natural', 'desc' => 'Calabaza natural cultivada y curada a mano, sin recubrimientos brillantes.', 'price' => '$ 900 MXN', 'img' => 'https://images.unsplash.com/photo-1602283995646-cb1e6a71553c?q=80&w=600&auto=format&fit=crop'],
            ['title' => 'Utensilios de Madera', 'desc' => 'Molinillo y cuchara tallados en fina madera de nogal oscuro.', 'price' => '$ 1,200 MXN', 'img' => 'https://images.unsplash.com/photo-1596434440656-7ee69e9a1170?q=80&w=600&auto=format&fit=crop']
        ],
        'steps' => [
            'El cacao se integra en agua caliente (1 medida = 15 g).',
            'El movimiento activa la mezcla. La textura toma forma en el proceso.',
            'Se bebe aún caliente, directamente de la jícara.'
        ]
    ],
    'es-es' => [
        'title' => 'IXIMĀ | Boutique de Cacao Ceremonial',
        'nav_boutique' => 'Boutique',
        'nav_history' => 'La Historia',
        'nav_process' => 'El Proceso',
        'nav_login' => 'Acceder',
        'nav_cart' => 'Cesta',
        'hero_tagline' => "Antes del objeto, existe el ritual.",
        
        // HISTORIA
        'history_title' => "El Hilo Conductor: La Historia Sagrada del Cacao",
        'history_subtitle' => "Desde sus orígenes, el cacao ha sido un puente entre el ser humano, el universo y lo divino.",
        'history_points' => [
            [
                'era' => 'Mocayas y Olmecas',
                'title' => 'Los Primeros Custodios',
                'desc' => "Hace más de 5,300 años, las primeras civilizaciones mesoamericanas descubrieron y comenzaron a cultivar formalmente el sagrado Kakaw.",
                'img' => 'https://images.unsplash.com/photo-1628186259453-274794e216e9?q=80&w=800&auto=format&fit=crop'
            ],
            [
                'era' => 'Mayas y Toltecas',
                'title' => 'La Conexión Cósmica',
                'desc' => "Concebido como un regalo del dios Quetzalcóatl, el cacao se integró en la mitología y los rituales. Era considerado el centro energético (Teyola) y un vehículo para el autoconocimiento (Ximi Ximati).",
                'img' => 'https://images.unsplash.com/photo-1518622177308-f99ba5ab524b?q=80&w=800&auto=format&fit=crop'
            ],
            [
                'era' => 'Mexicas',
                'title' => 'El Símbolo de Poder',
                'desc' => "Valorada como moneda y bebida estimulante, el Xocolātl estaba reservado estrictamente para la élite: nobles, sacerdotes y guerreros.",
                'img' => 'https://images.unsplash.com/photo-1542385078-7561de6e756c?q=80&w=800&auto=format&fit=crop'
            ],
            [
                'era' => 'Actualidad',
                'title' => 'La Resistencia Ritual',
                'desc' => "Tras la colonización europea, que despojó a la planta de su misticismo para volverla un producto de consumo masivo, IXIMĀ nace con el propósito de recuperar el \"alma\" del cacao y devolverle su lugar como materia ritual.",
                'img' => 'https://images.unsplash.com/photo-1559525839-b184a4d698c7?q=80&w=800&auto=format&fit=crop'
            ]
        ],

        // GENÉTICA
        'genetics' => [
            'title' => 'Clasificación Genética del Cacao',
            'subtitle' => 'Exploramos las tres principales variedades de cacao, cada una con características únicas que definen su sabor y su lugar en el mundo del chocolate.',
            'varieties' => [
                ['name' => 'Criollo', 'desc' => 'Conocido por su exquisita calidad, mayor contenido de grasa y menor amargor, rico en taninos. Es delicado en cultivo y escaso, valorado por su complejidad aromática.'],
                ['name' => 'Forastero', 'desc' => 'Muy resistente y productivo, es la variedad más común, representando el 80% del cacao mundial. Tiene un perfil de sabor más plano, ideal para chocolate de consumo masivo.'],
                ['name' => 'Trinitario', 'desc' => 'Un híbrido natural que combina la robustez del Forastero con la finura de los aromas del Criollo. Ofrece un equilibrio entre resistencia y un perfil de sabor sofisticado.']
            ]
        ],

        'boutique_title' => 'La Boutique',
        'add_to_cart' => 'Añadir a la cesta',
        'process_title' => 'El Proceso',
        'footer_edition' => 'Primera colección, 2026. Edición 01/50.<br><span class="inline-block mt-2">Envíos a todo el mundo.</span>',
        'footer_terms' => 'Términos y Condiciones',
        'footer_privacy' => 'Política de Privacidad',
        'products' => [
            ['title' => 'Contenedor de Cacao', 'desc' => 'Aluminio anodizado negro mate. Cierre hermético.', 'price' => '€ 85,00', 'img' => 'https://images.unsplash.com/photo-1611162458324-aae1eb4129a4?q=80&w=600&auto=format&fit=crop'],
            ['title' => 'Jícara Natural', 'desc' => 'Calabaza natural cultivada y curada a mano, sin recubrimientos brillantes.', 'price' => '€ 45,00', 'img' => 'https://images.unsplash.com/photo-1602283995646-cb1e6a71553c?q=80&w=600&auto=format&fit=crop'],
            ['title' => 'Utensilios de Madera', 'desc' => 'Molinillo y cuchara tallados en fina madera de nogal oscuro.', 'price' => '€ 60,00', 'img' => 'https://images.unsplash.com/photo-1596434440656-7ee69e9a1170?q=80&w=600&auto=format&fit=crop']
        ],
        'steps' => [
            'El cacao se integra en agua caliente (1 medida = 15 g).',
            'El movimiento activa la mezcla. La textura toma forma en el proceso.',
            'Se degusta aún caliente, directamente de la jícara.'
        ]
    ],
    'en' => [
        'title' => 'IXIMĀ | Ceremonial Cacao Boutique',
        'nav_boutique' => 'Boutique',
        'nav_history' => 'The Story',
        'nav_process' => 'The Process',
        'nav_login' => 'Log in',
        'nav_cart' => 'Cart',
        'hero_tagline' => "Before the object, exists the ritual.",
        
        // HISTORIA
        'history_title' => "The Guiding Thread: The Sacred History of Cacao",
        'history_subtitle' => "Since its origins, cacao has been a bridge between humans, the universe, and the divine.",
        'history_points' => [
            [
                'era' => 'Mocayas & Olmecas',
                'title' => 'The First Custodians',
                'desc' => "Over 5,300 years ago, the first Mesoamerican civilizations discovered and began to formally cultivate the sacred Kakaw.",
                'img' => 'https://images.unsplash.com/photo-1628186259453-274794e216e9?q=80&w=800&auto=format&fit=crop'
            ],
            [
                'era' => 'Mayas & Toltecas',
                'title' => 'The Cosmic Connection',
                'desc' => "Conceived as a gift from the god Quetzalcóatl, cacao was integrated into mythology and rituals. It was considered the energetic center (Teyola) and a vehicle for self-knowledge (Ximi Ximati).",
                'img' => 'https://images.unsplash.com/photo-1518622177308-f99ba5ab524b?q=80&w=800&auto=format&fit=crop'
            ],
            [
                'era' => 'Mexicas',
                'title' => 'The Symbol of Power',
                'desc' => "Valued as currency and a stimulating beverage, Xocolātl was strictly reserved for the elite: nobles, priests, and warriors.",
                'img' => 'https://images.unsplash.com/photo-1542385078-7561de6e756c?q=80&w=800&auto=format&fit=crop'
            ],
            [
                'era' => 'Present Day',
                'title' => 'The Ritual Resistance',
                'desc' => "Following European colonization, which stripped the plant of its mysticism to turn it into a mass-market product, IXIMĀ is born with the purpose of recovering the \"soul\" of cacao and restoring its place as a ritual matter.",
                'img' => 'https://images.unsplash.com/photo-1559525839-b184a4d698c7?q=80&w=800&auto=format&fit=crop'
            ]
        ],

        // GENÉTICA
        'genetics' => [
            'title' => 'Genetic Classification of Cacao',
            'subtitle' => 'We explore the three main cacao varieties, each with unique characteristics that define their flavor and place in the chocolate world.',
            'varieties' => [
                ['name' => 'Criollo', 'desc' => 'Known for its exquisite quality, higher fat content, and lower bitterness, rich in tannins. It is delicate to cultivate and scarce, valued for its aromatic complexity.'],
                ['name' => 'Forastero', 'desc' => 'Highly resistant and productive, it is the most common variety, accounting for 80% of global cacao. It has a flatter flavor profile, ideal for mass-market chocolate.'],
                ['name' => 'Trinitario', 'desc' => 'A natural hybrid combining the robustness of Forastero with the fine aromas of Criollo. It offers a balance between resilience and a sophisticated flavor profile.']
            ]
        ],

        'boutique_title' => 'The Boutique',
        'add_to_cart' => 'Add to cart',
        'process_title' => 'The Process',
        'footer_edition' => 'First collection, 2026. Edition 01/50.<br><span class="inline-block mt-2">Worldwide shipping.</span>',
        'footer_terms' => 'Terms & Conditions',
        'footer_privacy' => 'Privacy Policy',
        'products' => [
            ['title' => 'Cacao Container', 'desc' => 'Matte black anodized aluminum. Airtight seal.', 'price' => '$ 95.00', 'img' => 'https://images.unsplash.com/photo-1611162458324-aae1eb4129a4?q=80&w=600&auto=format&fit=crop'],
            ['title' => 'Natural Jícara', 'desc' => 'Hand-cured and cultivated natural gourd, no glossy coatings.', 'price' => '$ 50.00', 'img' => 'https://images.unsplash.com/photo-1602283995646-cb1e6a71553c?q=80&w=600&auto=format&fit=crop'],
            ['title' => 'Wooden Utensils', 'desc' => 'Molinillo and spoon carved from fine dark walnut wood.', 'price' => '$ 65.00', 'img' => 'https://images.unsplash.com/photo-1596434440656-7ee69e9a1170?q=80&w=600&auto=format&fit=crop']
        ],
        'steps' => [
            'Cacao is integrated into hot water (1 scoop = 15 g).',
            'Movement activates the blend. The texture builds in the process.',
            'Sipped while still hot, directly from the Jícara.'
        ]
    ]
];

// Fallback
if (!array_key_exists($lang, $translations)) {
    $lang = 'it';
}

$t = $translations[$lang]; 

$lang_names = [
    'it' => 'IT',
    'en' => 'EN',
    'es-latam' => 'ES (LATAM)',
    'es-es' => 'ES (ES)'
];
$current_lang_name = $lang_names[$lang];

// ICONOS GEOMÉTRICOS SVG (Criollo, Forastero, Trinitario)
$genetic_icons = [
    // Criollo: Pureza y Origen (Círculos concéntricos)
    '<svg class="w-12 h-12 mb-6 text-[#8C7846] opacity-90 transition-transform duration-700 group-hover:scale-110 group-hover:rotate-[45deg]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.2">
        <circle cx="12" cy="12" r="9" />
        <circle cx="12" cy="12" r="3" />
        <path d="M12 3v6M12 15v6M3 12h6M15 12h6" opacity="0.3"/>
    </svg>',
    
    // Forastero: Solidez y Tierra (Rombos concéntricos)
    '<svg class="w-12 h-12 mb-6 text-[#8C7846] opacity-90 transition-transform duration-700 group-hover:scale-110 group-hover:rotate-[45deg]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.2">
        <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" />
        <rect x="9" y="9" width="6" height="6" transform="rotate(45 12 12)" />
    </svg>',
    
    // Trinitario: Híbrido y Equilibrio (Círculos entrelazados)
    '<svg class="w-12 h-12 mb-6 text-[#8C7846] opacity-90 transition-transform duration-700 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.2">
        <circle cx="8.5" cy="12" r="6" />
        <circle cx="15.5" cy="12" r="6" />
    </svg>'
];
?>
<!DOCTYPE html>
<html lang="<?= substr($lang, 0, 2) ?>" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $t['title'] ?></title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Abril+Fatface&family=Caveat:wght@500;700&display=swap" rel="stylesheet">
    
    <style>
        @font-face {
            font-family: 'Mongolian Baiti';
            src: local('Mongolian Baiti'), serif;
        }
        @font-face {
            font-family: 'Neue Haas Grotesk Display Pro';
            src: local('Neue Haas Grotesk Display Pro'), local('Helvetica Neue'), Arial, sans-serif;
        }

        :root {
            --black-6: #101820;
            --warm-ivory: #D2C8B9;
            --cacao-deep: #483426;
            --metallic-gold: rgb(140, 120, 70); 
            --pure-white: #FFFFFF;
        }

        body {
            background-color: var(--pure-white);
            color: var(--black-6);
            font-family: 'Neue Haas Grotesk Display Pro', sans-serif;
            overflow-x: hidden;
        }

        h1, h2, h3, .font-classic, .logo-text-standard {
            font-family: 'Mongolian Baiti', serif;
        }

        .font-hero-massive {
            font-family: 'Abril Fatface', serif;
            letter-spacing: -0.02em;
            color: var(--black-6);
            will-change: transform; 
        }
        
        .font-hero-tagline {
            font-family: 'Caveat', cursive;
        }

        .metallic-text-gold {
            background: linear-gradient(to right, #B09B68, #8C7846, #6B5A33);
            -webkit-background-clip: text;
            color: transparent;
        }

        .bas-relief-light {
            background-color: #F9F8F6;
            box-shadow: inset 3px 3px 6px rgba(0,0,0,0.1), inset -3px -3px 6px rgba(255,255,255,1);
            border-radius: 50%;
        }

        .parallax-img-container {
            position: absolute;
            top: -10%; 
            left: -5%;
            width: 110%; 
            height: 120%;
            background-image: url('https://images.unsplash.com/photo-1551030173-122aabc4489c?q=80&w=2000&auto=format&fit=crop'); 
            background-size: cover;
            background-position: center;
            will-change: transform; 
            transform: scale(1.05); 
        }

        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 1.2s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body class="antialiased selection:bg-[#8C7846] selection:text-[#ffffff]">

    <!-- NAVIGAZIONE -->
    <nav id="main-nav" class="fixed top-0 left-0 w-full z-50 flex justify-between items-center px-8 py-6 bg-white/90 backdrop-blur-md shadow-sm border-b border-gray-100 transition-all duration-700 -translate-y-full opacity-0 pointer-events-none">
        
        <div class="logo-text-standard text-2xl tracking-[0.2em] uppercase text-[#101820] cursor-pointer w-1/4 font-bold">
            Iximā
        </div>

        <div class="hidden md:flex space-x-10 text-xs tracking-widest uppercase text-[#483426] opacity-90 absolute left-1/2 transform -translate-x-1/2 font-semibold">
            <a href="#boutique" class="hover:text-[#8C7846] transition-colors"><?= $t['nav_boutique'] ?></a>
            <a href="#manifesto" class="hover:text-[#8C7846] transition-colors"><?= $t['nav_history'] ?></a>
            <a href="#processo" class="hover:text-[#8C7846] transition-colors"><?= $t['nav_process'] ?></a>
        </div>
        
        <div class="flex space-x-6 md:space-x-8 text-xs tracking-widest uppercase text-[#483426] opacity-90 items-center w-1/4 justify-end font-semibold">
            
            <div class="relative group cursor-pointer">
                <div class="flex items-center gap-1 hover:text-[#8C7846] transition-colors pb-1">
                    <span><?= $current_lang_name ?></span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>
                <div class="absolute right-0 mt-0 pt-2 w-40 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-right z-50">
                    <div class="bg-white border border-gray-100 shadow-lg rounded-sm py-2 flex flex-col text-left">
                        <a href="?lang=it" class="px-4 py-2 hover:bg-[#F9F8F6] hover:text-[#8C7846] transition-colors <?= $lang == 'it' ? 'text-[#8C7846]' : '' ?>">Italiano</a>
                        <a href="?lang=en" class="px-4 py-2 hover:bg-[#F9F8F6] hover:text-[#8C7846] transition-colors <?= $lang == 'en' ? 'text-[#8C7846]' : '' ?>">English</a>
                        <a href="?lang=es-latam" class="px-4 py-2 hover:bg-[#F9F8F6] hover:text-[#8C7846] transition-colors <?= $lang == 'es-latam' ? 'text-[#8C7846]' : '' ?>">Español (LATAM)</a>
                        <a href="?lang=es-es" class="px-4 py-2 hover:bg-[#F9F8F6] hover:text-[#8C7846] transition-colors <?= $lang == 'es-es' ? 'text-[#8C7846]' : '' ?>">Español (ES)</a>
                    </div>
                </div>
            </div>

            <a href="#" class="hidden md:block hover:text-[#8C7846] transition-colors"><?= $t['nav_login'] ?></a>
            
            <a href="#" class="hover:text-[#8C7846] transition-colors flex items-center gap-2">
                <span><?= $t['nav_cart'] ?></span>
                <span class="w-5 h-5 rounded-full border border-[#483426] flex items-center justify-center text-[10px]">0</span>
            </a>
        </div>
    </nav>

    <!-- SEZIONE HERO -->
    <header id="hero-section" class="relative pt-12 pb-16 px-4 md:px-8 flex flex-col items-center bg-white min-h-screen overflow-hidden">
        <div class="z-10 w-full flex justify-center mb-6 md:mb-10 relative">
            <h1 id="massive-title" class="text-center text-[18vw] md:text-[14vw] leading-[0.8] font-hero-massive tracking-tight select-none">
                Iximā<sup class="text-[6vw] md:text-[4vw] align-top relative top-[2vw] md:top-[1.5vw] opacity-80">&reg;</sup>
            </h1>
        </div>

        <div class="relative w-full max-w-[96%] md:max-w-[92%] h-[65vh] md:h-[70vh] rounded-[2rem] md:rounded-[4rem] overflow-hidden shadow-[0_20px_50px_rgba(16,24,32,0.15)] z-20">
            <div id="parallax-bg" class="parallax-img-container"></div>
            <div class="absolute inset-0 bg-black/20"></div>

            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                <p class="font-hero-tagline text-3xl md:text-5xl text-white opacity-95 drop-shadow-md tracking-wide">
                    <?= $t['hero_tagline'] ?>
                </p>
            </div>
        </div>
    </header>

    <!-- MANIFESTO & HISTORIA -->
    <section id="manifesto" class="py-32 px-6 bg-[#FCFBFA]">
        <div class="max-w-4xl mx-auto text-center reveal mb-32">
            <div class="w-16 h-16 rounded-full border border-[#D2C8B9] mx-auto mb-8 flex items-center justify-center">
                <div class="w-2 h-2 rounded-full bg-[#8C7846]"></div>
            </div>
            <h2 class="text-3xl md:text-4xl metallic-text-gold mb-6 tracking-[0.1em] uppercase font-bold">
                <?= $t['history_title'] ?>
            </h2>
            <p class="text-xl leading-relaxed text-[#483426] font-light">
                <?= $t['history_subtitle'] ?>
            </p>
        </div>

        <div class="max-w-6xl mx-auto space-y-24 md:space-y-32">
            <?php foreach($t['history_points'] as $index => $point): ?>
            <?php $isEven = $index % 2 == 0; ?>
            <div class="flex flex-col <?= $isEven ? 'md:flex-row' : 'md:flex-row-reverse' ?> items-center gap-12 md:gap-20 reveal">
                
                <div class="w-full md:w-1/2">
                    <div class="relative aspect-square md:aspect-[4/3] rounded-[2rem] overflow-hidden shadow-xl">
                        <img src="<?= $point['img'] ?>" alt="<?= $point['title'] ?>" class="w-full h-full object-cover transition-transform duration-1000 hover:scale-105">
                        <div class="absolute inset-0 bg-[#483426] mix-blend-color opacity-10"></div>
                    </div>
                </div>

                <div class="w-full md:w-1/2 text-center <?= $isEven ? 'md:text-left' : 'md:text-right' ?>">
                    <span class="text-xs font-bold tracking-[0.2em] uppercase text-[#8C7846] mb-4 block">
                        <?= $point['era'] ?>
                    </span>
                    <h3 class="text-3xl md:text-5xl font-classic text-[#101820] mb-6">
                        <?= $point['title'] ?>
                    </h3>
                    <p class="text-[#483426] font-light text-lg leading-relaxed opacity-90">
                        <?= $point['desc'] ?>
                    </p>
                </div>
                
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- GENÉTICA DEL CACAO (Diseño Flotante Invisible) -->
    <section id="genetica" class="py-40 px-6 bg-white border-t border-gray-100">
        <div class="max-w-7xl mx-auto">
            <div class="max-w-4xl mx-auto text-center reveal mb-24">
                <h2 class="text-3xl md:text-4xl metallic-text-gold mb-6 tracking-[0.1em] uppercase font-bold">
                    <?= $t['genetics']['title'] ?>
                </h2>
                <p class="text-lg md:text-xl leading-relaxed text-[#483426] font-light">
                    <?= $t['genetics']['subtitle'] ?>
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-16 md:gap-12 reveal">
                <?php foreach($t['genetics']['varieties'] as $index => $variety): ?>
                <div class="flex flex-col items-center p-4 group transition-transform duration-700 hover:-translate-y-4">
                    
                    <!-- Renderizamos el icono SVQ correspondiente por el Index (0, 1 o 2) -->
                    <?= $genetic_icons[$index] ?>
                    
                    <h3 class="text-2xl font-classic text-[#101820] mb-5 text-center font-bold tracking-widest uppercase">
                        <?= $variety['name'] ?>
                    </h3>
                    
                    <!-- Línea separadora sutil -->
                    <div class="w-12 h-[1px] bg-[#8C7846] mx-auto mb-6 opacity-30 group-hover:opacity-100 transition-opacity duration-500"></div>
                    
                    <p class="text-[#483426] font-light text-[15px] leading-relaxed text-center opacity-80 max-w-[18rem]">
                        <?= $variety['desc'] ?>
                    </p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- BOUTIQUE -->
    <section id="boutique" class="py-32 px-6 bg-[#FCFBFA] border-t border-gray-100">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-3xl md:text-4xl text-center metallic-text-gold mb-24 tracking-[0.15em] uppercase font-bold"><?= $t['boutique_title'] ?></h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-16 md:gap-12">
                <?php foreach($t['products'] as $index => $item): ?>
                <div class="flex flex-col items-center text-center group reveal" style="transition-delay: <?= $index * 150 ?>ms;">
                    <div class="w-56 h-56 rounded-full mb-10 bg-white shadow-[0_15px_30px_rgba(0,0,0,0.05)] border border-[#D2C8B9] border-opacity-40 flex items-center justify-center overflow-hidden relative transition-transform duration-700 group-hover:scale-105 cursor-pointer">
                        <img src="<?= $item['img'] ?>" alt="<?= $item['title'] ?>" class="w-full h-full object-cover">
                        <div class="absolute inset-0 w-full h-full rounded-full border-[1.5px] border-[#483426] border-opacity-10 scale-90"></div>
                    </div>
                    
                    <h3 class="text-xl font-classic text-[#101820] font-bold mb-2 tracking-widest uppercase"><?= $item['title'] ?></h3>
                    <p class="text-[#483426] opacity-80 font-light max-w-[16rem] text-sm leading-relaxed mb-6">
                        <?= $item['desc'] ?>
                    </p>
                    
                    <div class="mt-auto flex flex-col items-center gap-3 w-full">
                        <span class="text-md tracking-widest font-semibold text-[#101820]"><?= $item['price'] ?></span>
                        <button class="text-xs uppercase tracking-widest border-b border-[#D2C8B9] pb-1 hover:text-[#8C7846] hover:border-[#8C7846] transition-colors text-[#483426] font-bold">
                            <?= $t['add_to_cart'] ?>
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- IL PROCESSO -->
    <section id="processo" class="py-40 px-6 bg-white border-t border-gray-100">
        <div class="max-w-4xl mx-auto">
            <h2 class="text-3xl md:text-4xl text-center metallic-text-gold mb-20 tracking-[0.15em] uppercase font-bold"><?= $t['process_title'] ?></h2>
            
            <div class="space-y-16">
                <?php foreach($t['steps'] as $i => $step): ?>
                <div class="flex flex-col md:flex-row items-center md:items-start gap-6 md:gap-12 reveal text-center md:text-left">
                    <span class="font-classic text-5xl text-[#D2C8B9] font-bold">0<?= $i + 1 ?></span>
                    <div class="flex-1 w-full border-b border-[#D2C8B9] pb-8 pt-2">
                        <p class="text-lg md:text-2xl text-[#101820] font-light tracking-wide">
                            <?= $step ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-[#FCFBFA] pt-32 pb-16 px-6 text-center border-t border-gray-100">
        <div class="reveal">
            <div class="w-32 h-32 mx-auto mb-16 bas-relief-light flex items-center justify-center">
                <div class="w-16 h-16 rounded-full border border-gray-200 shadow-[0_2px_10px_rgba(0,0,0,0.05)] flex items-center justify-center bg-[#FCFBFA]">
                    <div class="w-4 h-4 rounded-full bg-[#8C7846] shadow-inner"></div>
                </div>
            </div>
            
            <h2 class="font-classic text-3xl text-[#101820] mb-6 uppercase tracking-[0.2em] font-bold">Iximā</h2>
            
            <div class="space-y-2 mb-8">
                <p class="text-xs text-[#483426] opacity-70 font-semibold tracking-[0.15em] uppercase">
                    <?= $t['footer_edition'] ?>
                </p>
            </div>
            
            <div class="flex justify-center gap-6 text-xs tracking-widest text-[#8C7846] mb-10 uppercase font-bold">
                <a href="#" class="hover:text-[#101820] transition-colors"><?= $t['footer_terms'] ?></a>
                <a href="#" class="hover:text-[#101820] transition-colors"><?= $t['footer_privacy'] ?></a>
            </div>

            <a href="https://www.ixima-cacao.com" class="text-xs tracking-widest text-[#D2C8B9] hover:text-[#101820] transition-colors duration-300 uppercase font-bold">
                www.ixima-cacao.com
            </a>
        </div>
    </footer>

    <!-- JS -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            
            const nav = document.getElementById("main-nav");
            const heroSection = document.getElementById("hero-section");
            
            window.addEventListener("scroll", () => {
                const triggerHeight = heroSection.offsetHeight * 0.4; 
                
                if (window.scrollY > triggerHeight) {
                    nav.classList.remove("-translate-y-full", "opacity-0", "pointer-events-none");
                    nav.classList.add("translate-y-0", "opacity-100", "pointer-events-auto");
                } else {
                    nav.classList.add("-translate-y-full", "opacity-0", "pointer-events-none");
                    nav.classList.remove("translate-y-0", "opacity-100", "pointer-events-auto");
                }
            });

            const massiveTitle = document.getElementById("massive-title");
            const parallaxBg = document.getElementById("parallax-bg");

            window.addEventListener("scroll", () => {
                let scrollY = window.scrollY;
                if (massiveTitle) massiveTitle.style.transform = `translateY(${scrollY * 0.3}px)`;
                if (parallaxBg) parallaxBg.style.transform = `translateY(${scrollY * 0.15}px) scale(1.05)`;
            });

            const reveals = document.querySelectorAll(".reveal");
            const revealOptions = {
                threshold: 0.15,
                rootMargin: "0px 0px -50px 0px"
            };

            const revealOnScroll = new IntersectionObserver(function(entries, observer) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("active");
                        observer.unobserve(entry.target);
                    }
                });
            }, revealOptions);

            reveals.forEach(reveal => {
                revealOnScroll.observe(reveal);
            });
        });
    </script>
</body>
</html>