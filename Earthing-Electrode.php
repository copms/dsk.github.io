<?php include 'header.php' ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>

<style>
    :root {
        --brand-blue: #1e3a8a;
        --brand-orange: #f38108;
    }

    .hero-electrode {
        background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)),
            url('https://images.unsplash.com/photo-1581094288338-2314dddb7ec3?q=80&w=2070&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
    }

    .product-row:nth-child(even) {
        background-color: #f9fafb;
    }

    @media (min-width: 768px) {
        .product-row:nth-child(even) .flex-row-toggle {
            flex-direction: row-reverse;
        }
    }

    .img-container {
        border: 1px solid #e5e7eb;
        padding: 20px;
        border-radius: 30px;
        background: #fff;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
    }

    .img-container img {
        width: 100%;
        height: 450px;
        object-fit: cover;
        border-radius: 20px;
        transition: all 0.5s ease;
    }

    .product-row:hover img {
        transform: scale(1.03);
    }

    .content-label {
        border-left: 5px solid var(--brand-orange);
        padding-left: 15px;
        font-weight: 900;
        color: var(--brand-blue);
        text-transform: uppercase;
        margin-bottom: 20px;
        letter-spacing: 1px;
    }
</style>

<main class="bg-white text-slate-900 font-sans overflow-hidden leading-relaxed">

    <section class="hero-electrode h-[65vh] flex items-center justify-center text-white text-center">
        <div class="max-w-5xl mx-auto px-6" data-aos="zoom-out">
            <h4 class="text-orange-500 font-bold tracking-[0.4em] uppercase text-sm mb-4">Industrial Grounding Solutions
            </h4>
            <h1 class="text-5xl md:text-8xl font-black uppercase tracking-tight mb-6">
                Earthing <br><span class="text-blue-400">Electrodes</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-300 max-w-3xl mx-auto font-light leading-relaxed">
                High-performance pipe-in-pipe and chemical earthing electrodes designed for maintenance-free grounding
                in the most challenging soil conditions.
            </p>
        </div>
    </section>

    <div class="product-container">

        <section class="product-row py-28 border-b">
            <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row items-center gap-20"
                data-aos="fade-up">
                <div class="md:w-1/2">
                    <div class="img-container">
                        <img src="img/GI Earthing Electrode.webp"
                            alt="GI Earthing Electrode">
                    </div>
                </div>
                <div class="md:w-1/2 space-y-6">
                    <h2 class="text-4xl font-black text-slate-900 uppercase leading-tight">GI Earthing <br><span
                            class="text-orange-600">Electrode</span></h2>
                    <h3 class="content-label">Heavy-Duty Galvanized</h3>
                    <p class="text-gray-600 text-lg">
                        Our GI (Galvanized Iron) Earthing Electrodes are manufactured using premium-grade iron pipes
                        with a thick coating of hot-dip galvanization. These electrodes are specifically designed for
                        industrial sites where massive current dissipation is required. The pipe-in-pipe technology
                        ensures a larger surface area for grounding, providing high structural strength and durability
                        against moisture.
                    </p>
                    <ul class="space-y-4 font-bold text-slate-800 text-sm uppercase tracking-wider">
                        <li><i class="fas fa-check-circle text-orange-500 mr-2"></i> Hot-Dip Galvanized for Rust
                            Prevention</li>
                        <li><i class="fas fa-check-circle text-orange-500 mr-2"></i> Ideal for Rural and Industrial
                            Grids</li>
                        <li><i class="fas fa-check-circle text-orange-500 mr-2"></i> Cost-Effective with Long Life Span
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="product-row py-28 border-b">
            <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row items-center gap-20"
                data-aos="fade-up">
                <div class="md:w-1/2">
                    <div class="img-container">
                        <img src="img/Copper Bonded Electrode1.webp"
                            alt="Copper Bonded Earthing Electrode">
                    </div>
                </div>
                <div class="md:w-1/2 space-y-6">
                    <h2 class="text-4xl font-black text-slate-900 uppercase leading-tight">Copper Bonded <br><span
                            class="text-orange-600">Electrode</span></h2>
                    <h3 class="content-label">Advanced Molecular Bonding</h3>
                    <p class="text-gray-600 text-lg">
                        This electrode features high-tensile steel pipes with a molecularly bonded coating of 99.9% pure
                        electrolytic copper. By combining the mechanical strength of steel with the superior
                        conductivity of copper, these electrodes provide an excellent low-resistance path for fault
                        currents, making them perfect for telecommunication and electronic hubs.
                    </p>
                    <ul class="space-y-4 font-bold text-slate-800 text-sm uppercase tracking-wider">
                        <li><i class="fas fa-check-circle text-orange-500 mr-2"></i> 250+ Microns Copper Bonding</li>
                        <li><i class="fas fa-check-circle text-orange-500 mr-2"></i> Excellent Current Dissipation
                            Capacity</li>
                        <li><i class="fas fa-check-circle text-orange-500 mr-2"></i> Maintenance-Free Solution</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="product-row py-28 border-b">
            <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row items-center gap-20"
                data-aos="fade-up">
                <div class="md:w-1/2">
                    <div class="img-container">
                        <img src="img/Pure Copper Electrode1.png"
                            alt="Pure Copper Earthing Electrode">
                    </div>
                </div>
                <div class="md:w-1/2 space-y-6">
                    <h2 class="text-4xl font-black text-slate-900 uppercase leading-tight">Pure Copper <br><span
                            class="text-orange-600">Electrode</span></h2>
                    <h3 class="content-label">The Ultimate Conductivity</h3>
                    <p class="text-gray-600 text-lg">
                        Designed for critical safety in environments with high electrical sensitivity, our Pure Copper
                        Earthing Electrodes are the gold standard. Fabricated from 100% solid electrolytic grade copper,
                        they offer the highest corrosion resistance in highly acidic or alkaline soils. These are the
                        preferred choice for data centers, hospitals, and nuclear power plants.
                    </p>
                    <ul class="space-y-4 font-bold text-slate-800 text-sm uppercase tracking-wider">
                        <li><i class="fas fa-check-circle text-orange-500 mr-2"></i> 100% Pure Solid Copper Construction
                        </li>
                        <li><i class="fas fa-check-circle text-orange-500 mr-2"></i> Zero Degradation over Decades</li>
                        <li><i class="fas fa-check-circle text-orange-500 mr-2"></i> Compliant with UL and IEC Standards
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="product-row py-28">
            <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row items-center gap-20"
                data-aos="fade-up">
                <div class="md:w-1/2">
                    <div class="img-container">
                        <img src="img/Mobile-Earthing-Electrode.jpg"
                            alt="Mobile Earthing Electrode">
                    </div>
                </div>
                <div class="md:w-1/2 space-y-6">
                    <h2 class="text-4xl font-black text-slate-900 uppercase leading-tight">Mobile Earthing <br><span
                            class="text-orange-600">Electrode</span></h2>
                    <h3 class="content-label">Portable Safety</h3>
                    <p class="text-gray-600 text-lg">
                        Mobile Earthing Electrodes are specialized portable grounding systems for temporary
                        installations such as mobile towers, military camps, or outdoor events. These are designed for
                        quick deployment and easy retrieval, providing immediate protection against electrical surges
                        and lightning strikes on the move.
                    </p>
                    <ul class="space-y-4 font-bold text-slate-800 text-sm uppercase tracking-wider">
                        <li><i class="fas fa-check-circle text-orange-500 mr-2"></i> Compact and Easy to Transport</li>
                        <li><i class="fas fa-check-circle text-orange-500 mr-2"></i> Quick Installation and
                            Retrievability</li>
                        <li><i class="fas fa-check-circle text-orange-500 mr-2"></i> Reliable Temporary Surge Protection
                        </li>
                    </ul>
                </div>
            </div>
        </section>

    </div>



</main>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
</script>

<?php include 'footer.php' ?>