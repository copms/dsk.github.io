<?php include 'header.php' ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>

<style>
    :root {
        --brand-blue: #1e3a8a;
        --brand-green: #10b981;
    }

    .hero-earthing {
        background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)),
            url('https://images.unsplash.com/photo-1581091870627-3f7c8c47c1f2?q=80&w=2070');
        background-size: cover;
        background-position: center;
    }

    .product-row:nth-child(even) {
        background: #f8fafc;
    }

    @media(min-width:768px) {
        .product-row:nth-child(even) .flex-row-toggle {
            flex-direction: row-reverse;
        }
    }

    .img-box {
        border: 1px solid #e2e8f0;
        padding: 15px;
        border-radius: 2rem;
        background: #fff;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
    }

    .img-box img {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 1.5rem;
        transition: 0.5s;
    }

    .product-row:hover img {
        transform: scale(1.05);
    }

    .spec-label {
        border-left: 5px solid var(--brand-green);
        padding-left: 15px;
        font-weight: 900;
        color: var(--brand-blue);
        text-transform: uppercase;
        margin-bottom: 15px;
    }
</style>

<main class="bg-white text-slate-900 overflow-hidden">

    <!-- HERO -->
    <section class="hero-earthing h-[60vh] flex items-center justify-center text-white text-center">
        <div class="max-w-5xl px-6" data-aos="zoom-out">
            <h4 class="text-green-400 tracking-[0.4em] uppercase text-sm mb-4">Grounding Solutions</h4>

            <h1 class="text-5xl md:text-7xl font-black uppercase">
                Earthing Strips <br>
                <span class="text-blue-400">& Plates</span>
            </h1>

            <p class="mt-6 text-gray-300 max-w-2xl mx-auto">
                High-quality GI and Copper earthing strips and plates designed for efficient grounding, safety and
                long-term durability.
            </p>
        </div>
    </section>

    <!-- PRODUCTS -->

    <!-- GI STRIP -->
    <section class="product-row py-24 border-b">
        <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row gap-20 items-center">

            <div class="md:w-1/2">
                <div class="img-box">
                    <img src="img/gi-strips.webp">
                </div>
            </div>

            <div class="md:w-1/2 space-y-6">
                <h2 class="text-4xl font-black uppercase">GI Earthing <span class="text-green-600">Strips</span></h2>

                <h3 class="spec-label">Durable & Cost Effective</h3>

                <p class="text-gray-600 text-lg">
                    GI earthing strips are manufactured using high-quality galvanized iron with a protective zinc
                    coating that prevents corrosion.
                    These strips provide excellent mechanical strength and long service life, making them ideal for
                    residential, commercial and industrial grounding systems.
                </p>

                <ul class="space-y-2 font-bold text-sm uppercase">
                    <li><i class="fas fa-check-circle text-green-500 mr-2"></i> Corrosion Resistant</li>
                    <li><i class="fas fa-check-circle text-green-500 mr-2"></i> Long Life</li>
                    <li><i class="fas fa-check-circle text-green-500 mr-2"></i> Low Cost Solution</li>
                </ul>

            </div>
        </div>
    </section>

    <!-- COPPER STRIP -->
    <section class="product-row py-24 border-b">
        <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row gap-20 items-center">

            <div class="md:w-1/2">
                <div class="img-box">
                    <img src="img/copper strips.webp">
                </div>
            </div>

            <div class="md:w-1/2 space-y-6">
                <h2 class="text-4xl font-black uppercase">Copper Earthing <span class="text-green-600">Strips</span>
                </h2>

                <h3 class="spec-label">High Conductivity</h3>

                <p class="text-gray-600 text-lg">
                    Copper earthing strips offer superior electrical conductivity and ensure low resistance grounding.
                    They are widely used in critical electrical installations such as substations, power plants and data
                    centers where performance is crucial.
                </p>

                <ul class="space-y-2 font-bold text-sm uppercase">
                    <li><i class="fas fa-check-circle text-green-500 mr-2"></i> Excellent Conductivity</li>
                    <li><i class="fas fa-check-circle text-green-500 mr-2"></i> High Durability</li>
                    <li><i class="fas fa-check-circle text-green-500 mr-2"></i> Reliable Performance</li>
                </ul>

            </div>
        </div>
    </section>

    <!-- COPPER PLATE -->
    <section class="product-row py-24 border-b">
        <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row gap-20 items-center">

            <div class="md:w-1/2">
                <div class="img-box">
                    <img src="img/copper-earthing-plate.webp">
                </div>
            </div>

            <div class="md:w-1/2 space-y-6">
                <h2 class="text-4xl font-black uppercase">Copper Earthing <span class="text-green-600">Plates</span>
                </h2>

                <h3 class="spec-label">Premium Grounding</h3>

                <p class="text-gray-600 text-lg">
                    Copper earthing plates provide efficient grounding with excellent conductivity and long-term
                    reliability.
                    These plates are ideal for high-performance grounding systems and ensure safety in modern electrical
                    infrastructure.
                </p>

                <ul class="space-y-2 font-bold text-sm uppercase">
                    <li><i class="fas fa-check-circle text-green-500 mr-2"></i> Low Resistance</li>
                    <li><i class="fas fa-check-circle text-green-500 mr-2"></i> Long Service Life</li>
                    <li><i class="fas fa-check-circle text-green-500 mr-2"></i> Stable Performance</li>
                </ul>

            </div>
        </div>
    </section>

    <!-- GI PLATE -->
    <section class="product-row py-24">
        <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row gap-20 items-center">

            <div class="md:w-1/2">
                <div class="img-box">
                    <img src="img/g-i-earthing-plates.webp">
                </div>
            </div>

            <div class="md:w-1/2 space-y-6">
                <h2 class="text-4xl font-black uppercase">GI Earthing <span class="text-green-600">Plates</span></h2>

                <h3 class="spec-label">Strong & Reliable</h3>

                <p class="text-gray-600 text-lg">
                    GI earthing plates are a cost-effective solution for grounding systems.
                    They provide strong mechanical support and reliable performance in various environmental conditions,
                    making them suitable for general applications.
                </p>

                <ul class="space-y-2 font-bold text-sm uppercase">
                    <li><i class="fas fa-check-circle text-green-500 mr-2"></i> Strong Build</li>
                    <li><i class="fas fa-check-circle text-green-500 mr-2"></i> Economical</li>
                    <li><i class="fas fa-check-circle text-green-500 mr-2"></i> Easy Installation</li>
                </ul>

            </div>
        </div>
    </section>

</main>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
</script>

<?php include 'footer.php' ?>