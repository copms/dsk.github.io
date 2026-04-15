<?php include 'header.php'?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>

<style>
    :root { --accent: #b48c04; --dark: #1e293b; }
    /* Alternate layouts: Every even section reverses the row direction */
    section:nth-child(even) .product-alternate { flex-direction: row-reverse; }
    .feature-list i { color: var(--accent); margin-right: 10px; }
    .image-hover { transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1); }
    .image-container:hover .image-hover { transform: scale(1.08); }
    .gradient-bg { background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); }
</style>

<main class="bg-white text-gray-800">

    <section class="py-20 gradient-bg border-b">
        <div class="max-w-7xl mx-auto px-6 text-center" data-aos="zoom-in">
            <h1 class="text-4xl md:text-6xl font-black text-slate-900 mb-4 uppercase tracking-tighter">
                Premium <span class="text-yellow-600">Earthing Accessories</span>
            </h1>
            <div class="w-24 h-1.5 bg-yellow-600 mx-auto mb-6"></div>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto font-medium">
                Engineered for excellence, our lightning protection components ensure maximum conductivity and structural integrity. We provide high-end solutions designed to meet international safety standards for industrial and residential infrastructure.
            </p>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 product-alternate flex flex-col md:flex-row items-center gap-12" data-aos="fade-up">
            <div class="md:w-1/2 image-container overflow-hidden rounded-3xl bg-gray-50 border p-8 shadow-sm">
                <img src="img/Earthing Bus Bar.png" alt="Earthing Bus Bar" class="w-full h-auto image-hover">
            </div>
            <div class="md:w-1/2 space-y-5">
                <h2 class="text-3xl font-bold text-slate-800 uppercase tracking-tight">Earthing Bus Bar</h2>
                <p class="text-gray-600 leading-relaxed text-lg">
                    Our Earthing Bus Bar is designed to provide a centralized termination point for multiple grounding conductors. Crafted from high-purity copper, it ensures low-resistance connectivity and simplifies the organization of complex grounding systems. It is an essential component for power distribution boards and telecommunication hubs.
                </p>
                <div class="feature-list space-y-2 font-semibold text-gray-700">
                    <div><i class="fas fa-shield-alt"></i> Heavy-duty electrolytic copper plating</div>
                    <div><i class="fas fa-check-circle"></i> Multiple pre-drilled connection points</div>
                    <div><i class="fas fa-bolt"></i> Optimized for low-impedance grounding</div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-slate-50 border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-6 product-alternate flex flex-col md:flex-row items-center gap-12" data-aos="fade-up">
            <div class="md:w-1/2 image-container overflow-hidden rounded-3xl bg-white border p-8 shadow-sm">
                <img src="img/Earthing Rod Clamp.png" alt="Earthing Rod Clamp" class="w-full h-auto image-hover">
            </div>
            <div class="md:w-1/2 space-y-5">
                <h2 class="text-3xl font-bold text-slate-800 uppercase tracking-tight">Earthing Rod Clamp</h2>
                <p class="text-gray-600 leading-relaxed text-lg">
                    Specifically engineered to provide a high-strength mechanical connection between the earth rod and the grounding cable. This clamp is manufactured from corrosion-resistant alloys, ensuring that the electrical bond remains secure even when buried in moist or aggressive soil conditions. Its robust design prevents loosening due to thermal cycles.
                </p>
                <div class="feature-list space-y-2 font-semibold text-gray-700">
                    <div><i class="fas fa-link"></i> High-torque stainless steel bolts</div>
                    <div><i class="fas fa-check-circle"></i> Superior atmospheric corrosion resistance</div>
                    <div><i class="fas fa-tools"></i> Vibration-proof secure locking mechanism</div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 product-alternate flex flex-col md:flex-row items-center gap-12" data-aos="fade-up">
            <div class="md:w-1/2 image-container overflow-hidden rounded-3xl bg-gray-50 border p-8 shadow-sm">
                <img src="img/earthing Clamps.jpg" alt="Earthing Clamps" class="w-full h-auto image-hover">
            </div>
            <div class="md:w-1/2 space-y-5">
                <h2 class="text-3xl font-bold text-slate-800 uppercase tracking-tight">Earthing Clamps</h2>
                <p class="text-gray-600 leading-relaxed text-lg">
                    Our versatile range of Earthing Clamps is suitable for bonding conductors to water pipes, structural steel, or rebar. These clamps offer a multi-purpose solution for diverse industrial grounding requirements. Each unit is tested for mechanical pull-out strength and electrical continuity to ensure long-term system reliability.
                </p>
                <div class="feature-list space-y-2 font-semibold text-gray-700">
                    <div><i class="fas fa-project-diagram"></i> Versatile fit for various pipe diameters</div>
                    <div><i class="fas fa-check-circle"></i> Rapid installation and inspection design</div>
                    <div><i class="fas fa-industry"></i> Certified for heavy industrial applications</div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-slate-50 border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-6 product-alternate flex flex-col md:flex-row items-center gap-12" data-aos="fade-up">
            <div class="md:w-1/2 image-container overflow-hidden rounded-3xl bg-white border p-8 shadow-sm">
                <img src="img/Test Link Box.webp" alt="Test Link Box" class="w-full h-auto image-hover">
            </div>
            <div class="md:w-1/2 space-y-5">
                <h2 class="text-3xl font-bold text-slate-800 uppercase tracking-tight">Test Link Box</h2>
                <p class="text-gray-600 leading-relaxed text-lg">
                    The Test Link Box is a critical component for the maintenance of lightning protection systems. It features a removable internal link that allows engineers to disconnect the earth system for periodic resistance testing without affecting the entire network. The enclosure is IP-rated to protect internal connections from dust and moisture.
                </p>
                <div class="feature-list space-y-2 font-semibold text-gray-700">
                    <div><i class="fas fa-vial"></i> Seamless access for maintenance testing</div>
                    <div><i class="fas fa-check-circle"></i> Weatherproof and UV-resistant housing</div>
                    <div><i class="fas fa-lock"></i> Highly durable bolted link connections</div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 product-alternate flex flex-col md:flex-row items-center gap-12" data-aos="fade-up">
            <div class="md:w-1/2 image-container overflow-hidden rounded-3xl bg-gray-50 border p-8 shadow-sm">
                <img src="img/8mm Al Conductor.webp" alt="8mm Al Conductor" class="w-full h-auto image-hover">
            </div>
            <div class="md:w-1/2 space-y-5">
                <h2 class="text-3xl font-bold text-slate-800 uppercase tracking-tight">8mm Al Conductor</h2>
                <p class="text-gray-600 leading-relaxed text-lg">
                    This 8mm Aluminum conductor is the preferred choice for down-conductor systems due to its lightweight nature and high current-carrying capacity. It provides a low-impedance path for lightning discharge energy. Its flexible structure allows for easy routing along building contours while maintaining excellent resistance to oxidative wear.
                </p>
                <div class="feature-list space-y-2 font-semibold text-gray-700">
                    <div><i class="fas fa-dna"></i> High flexibility for complex architectural curves</div>
                    <div><i class="fas fa-check-circle"></i> Premium grade aluminum for high conductivity</div>
                    <div><i class="fas fa-sun"></i> Engineered for long-term outdoor exposure</div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-slate-50 border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-6 product-alternate flex flex-col md:flex-row items-center gap-12" data-aos="fade-up">
            <div class="md:w-1/2 image-container overflow-hidden rounded-3xl bg-white border p-8 shadow-sm">
                <img src="img/Spike Air Terminal Rod1.png" alt="Spike Air Terminal Rod" class="w-full h-auto image-hover">
            </div>
            <div class="md:w-1/2 space-y-5">
                <h2 class="text-3xl font-bold text-slate-800 uppercase tracking-tight">Spike Air Terminal Rod</h2>
                <p class="text-gray-600 leading-relaxed text-lg">
                    Serving as the primary interceptor for lightning strikes, our Spike Air Terminal Rod is designed with an aerodynamic sharp-tip profile to effectively capture discharge energy. It is mounted at the highest points of a structure to divert lightning safely into the down-conductor network, protecting the building from direct strike damage.
                </p>
                <div class="feature-list space-y-2 font-semibold text-gray-700">
                    <div><i class="fas fa-cloud-showers-heavy"></i> Maximum strike interception efficiency</div>
                    <div><i class="fas fa-check-circle"></i> Solid base for high wind-load stability</div>
                    <div><i class="fas fa-mountain"></i> Tinned surface to prevent metal oxidation</div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 product-alternate flex flex-col md:flex-row items-center gap-12" data-aos="fade-up">
            <div class="md:w-1/2 image-container overflow-hidden rounded-3xl bg-gray-50 border p-8 shadow-sm">
                <img src="img/Conductor Holder.jpg" alt="Conductor Holder" class="w-full h-auto image-hover">
            </div>
            <div class="md:w-1/2 space-y-5">
                <h2 class="text-3xl font-bold text-slate-800 uppercase tracking-tight">Conductor Holder</h2>
                <p class="text-gray-600 leading-relaxed text-lg">
                    Our Conductor Holders are essential for securing round or flat conductors to walls and rooftops. They maintain a safe distance between the conductor and the mounting surface, preventing direct thermal transfer during a strike. These holders are manufactured from non-corrosive materials to ensure stability throughout the system's lifespan.
                </p>
                <div class="feature-list space-y-2 font-semibold text-gray-700">
                    <div><i class="fas fa-wrench"></i> Fastening clips for rapid installation</div>
                    <div><i class="fas fa-check-circle"></i> High mechanical stability under stress</div>
                    <div><i class="fas fa-layer-group"></i> UV-stabilized polymer or metallic options</div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-slate-50 border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-6 product-alternate flex flex-col md:flex-row items-center gap-12" data-aos="fade-up">
            <div class="md:w-1/2 image-container overflow-hidden rounded-3xl bg-white border p-8 shadow-sm">
                <img src="img/Expansion Piece.webp" alt="Expansion Piece" class="w-full h-auto image-hover">
            </div>
            <div class="md:w-1/2 space-y-5">
                <h2 class="text-3xl font-bold text-slate-800 uppercase tracking-tight">Expansion Piece</h2>
                <p class="text-gray-600 leading-relaxed text-lg">
                    The Expansion Piece is designed to absorb the thermal expansion and contraction of long conductor runs caused by seasonal temperature fluctuations. By providing a flexible bridge, it prevents the conductor from warping or snapping under mechanical stress, ensuring the electrical path remains continuous and safe year-round.
                </p>
                <div class="feature-list space-y-2 font-semibold text-gray-700">
                    <div><i class="fas fa-expand-alt"></i> Effective stress relief for long conductors</div>
                    <div><i class="fas fa-check-circle"></i> High-tensile flexibility for thermal movement</div>
                    <div><i class="fas fa-snowflake"></i> Reliability in extreme weather conditions</div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 product-alternate flex flex-col md:flex-row items-center gap-12" data-aos="fade-up">
            <div class="md:w-1/2 image-container overflow-hidden rounded-3xl bg-gray-50 border p-8 shadow-sm">
                <img src="img/Universal Connector.jpg" alt="Universal Connector" class="w-full h-auto image-hover">
            </div>
            <div class="md:w-1/2 space-y-5">
                <h2 class="text-3xl font-bold text-slate-800 uppercase tracking-tight">Universal Connector</h2>
                <p class="text-gray-600 leading-relaxed text-lg">
                    This Universal Connector is an all-in-one solution for creating cross, parallel, or T-joints within the grounding network. Its adaptable clamping design allows for the secure bonding of conductors with varying diameters and shapes. Built with stainless steel fasteners, it ensures a maintenance-free and highly conductive junction.
                </p>
                <div class="feature-list space-y-2 font-semibold text-gray-700">
                    <div><i class="fas fa-cubes"></i> Multi-directional joint configuration</div>
                    <div><i class="fas fa-check-circle"></i> Anti-loosening fasteners for secure bonding</div>
                    <div><i class="fas fa-recycle"></i> Durable and high-conductivity alloy build</div>
                </div>
            </div>
        </div>
    </section>

</main>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ duration: 800, offset: 120, once: true });
</script>

<?php include 'footer.php'?>