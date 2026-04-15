<?php include 'header.php' ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>

<style>
    :root {
        --accent-orange: #f38108;
        --deep-slate: #0f172a;
    }

    .product-section:nth-child(even) {
        background-color: #f8fafc;
    }

    .product-section:nth-child(even) .flex-row-toggle {
        flex-direction: row-reverse;
    }

    .check-list i {
        color: var(--accent-orange);
        margin-right: 12px;
        font-size: 1.2rem;
    }

    .img-box-shadow {
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.1);
    }

    .content-h3 {
        border-left: 4px solid var(--accent-orange);
        padding-left: 15px;
        margin-bottom: 15px;
        font-weight: 800;
        text-transform: uppercase;
        color: var(--deep-slate);
    }
</style>

<main class="bg-white text-slate-900 font-sans leading-relaxed">

    <section class="relative bg-slate-900 py-32 text-white text-center">
        <div
            class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]">
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-6" data-aos="zoom-in">
            <h4 class="text-orange-500 font-bold tracking-[0.3em] uppercase text-xs mb-4">Industrial Safety Solutions
            </h4>
            <h1 class="text-4xl md:text-7xl font-black uppercase tracking-tight mb-6 leading-none">
                Conventional <br><span class="text-orange-500">Lightning Arrester</span>
            </h1>
            <p class="text-gray-400 max-w-3xl mx-auto text-lg md:text-xl font-medium leading-relaxed">
                Our conventional lightning protection systems provide a high-protection shield for buildings and
                infrastructure. These arresters are engineered to attract lightning strikes preferentially and divert
                energy safely to the ground.
            </p>
        </div>
    </section>

    <section class="py-24 bg-white border-b">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">
            <div data-aos="fade-right">
                <h2 class="text-4xl font-black text-slate-900 uppercase mb-6 leading-tight">Advanced Protection
                    <br><span class="text-orange-600">Standards</span></h2>
                <p class="text-gray-600 text-lg mb-6 leading-relaxed">
                    Designed using the Franklin Rod principle, our spike arresters are the first line of defense against
                    atmospheric discharges. By creating a specific zone of protection, they ensure that your equipment,
                    structures, and personnel remain shielded from direct strike damage.
                </p>
                <ul class="space-y-4">
                    <li class="flex items-center gap-3 font-bold text-slate-800">
                        <i class="fas fa-check-circle text-orange-500 text-xl"></i> HIGH TENSILE STRENGTH MATERIALS
                    </li>
                    <li class="flex items-center gap-3 font-bold text-slate-800">
                        <i class="fas fa-check-circle text-orange-500 text-xl"></i> LOW ELECTRICAL RESISTANCE
                    </li>
                    <li class="flex items-center gap-3 font-bold text-slate-800">
                        <i class="fas fa-check-circle text-orange-500 text-xl"></i> WEATHERPROOF COATINGS
                    </li>
                </ul>
            </div>
            <div class="relative" data-aos="fade-left">
                <img src="https://images.unsplash.com/photo-1498084393753-b411b2d26b34?q=80&w=1932&auto=format&fit=crop"
                    class="rounded-3xl shadow-2xl" alt="Lightning Strike Protection">
            </div>
        </div>
    </section>

    <div class="product-container">

        <section class="product-section py-28 border-b">
            <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row items-center gap-20"
                data-aos="fade-up">
                <div class="md:w-1/2">
                    <div class="img-box-shadow rounded-[2rem] overflow-hidden bg-white p-12 border border-gray-100">
                        <img src="img/Pure Copper Spike Lightning Arrester.webp" alt="Pure Copper Spike"
                            class="w-full h-auto transform group-hover:scale-105 transition-all">
                    </div>
                </div>
                <div class="md:w-1/2 space-y-6">
                    <h2 class="text-4xl font-black text-slate-900 uppercase tracking-tight">Pure Copper Spike <br><span
                            class="text-orange-600">Lightning Arrester</span></h2>

                    <h3 class="content-h3">System Overview</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Conventional Lightning Protection systems offer a high-protection shield to buildings,
                        structures, equipment, and personnel. When lightning strikes, it will preferentially strike the
                        spike arrester and be conducted harmlessly to the ground through the wire network, instead of
                        passing through the building where it could cause severe fire hazards or electrocution.
                    </p>

                    <h3 class="content-h3">Air Termination Rods</h3>
                    <p class="text-gray-600 mb-4">
                        The air termination rods are mounted on top of the building to catch the discharge of lightning
                        current from the cloud and safely divert the same to the ground without damaging the structure.
                        We manufacture four specific types of rods:
                    </p>
                    <ul class="grid grid-cols-2 gap-4 font-bold text-slate-700 text-sm mb-6">
                        <li class="flex items-center gap-2"><i class="fas fa-bolt text-orange-500"></i> Aluminum
                            Lightning Rod</li>
                        <li class="flex items-center gap-2"><i class="fas fa-bolt text-orange-500"></i> GI Lightning Rod
                        </li>
                        <li class="flex items-center gap-2"><i class="fas fa-bolt text-orange-500"></i> Copper Lightning
                            Rod</li>
                        <li class="flex items-center gap-2"><i class="fas fa-bolt text-orange-500"></i> Copper Bonded
                            Rod</li>
                    </ul>

                    <h3 class="content-h3">Down Conductor System</h3>
                    <p class="text-gray-600 italic">
                        From the air termination devices on the roof, arresters on the building walls carry the
                        lightning current safely from the point of impact down to the earthing system.
                    </p>
                </div>
            </div>
        </section>

        <section class="product-section py-28 border-b">
            <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row items-center gap-20"
                data-aos="fade-up">
                <div class="md:w-1/2">
                    <div class="img-box-shadow rounded-[2rem] overflow-hidden bg-white p-12 border border-gray-100">
                        <img src="img/Copper Bonded Spike Lightning Arrester.webp" alt="Copper Bonded Spike" class="w-full h-auto">
                    </div>
                </div>
                <div class="md:w-1/2 space-y-6">
                    <h2 class="text-4xl font-black text-slate-900 uppercase tracking-tight">Copper Bonded Spike
                        <br><span class="text-orange-600">Lightning Arrester</span></h2>

                    <h3 class="content-h3">Safety Mechanism</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Our Conventional Lightning Protection systems provide an essential high-protection shield to
                        your buildings and valuable equipment. During a strike, the spike arrester acts as the preferred
                        contact point, ensuring current is diverted safely to the ground via wire conductors, bypassing
                        the building's internal structure to prevent fire and electrocution risks.
                    </p>

                    <h3 class="content-h3">Advanced Air Termination</h3>
                    <p class="text-gray-600 mb-4">
                        Our air termination rods are available in Copper, GI, Aluminum, or Copper Bonded variants. These
                        rods are strategically mounted on building rooftops to intercept lightning current from the
                        clouds and safely ground it, ensuring zero structural damage.
                    </p>

                    <div class="bg-slate-50 p-6 rounded-xl border-l-4 border-slate-900">
                        <h4 class="font-bold text-slate-800 mb-2">Impact Management:</h4>
                        <p class="text-gray-600 text-sm">Arresters installed on building walls facilitate the safe
                            transport of high-voltage current from roof-level air termination devices directly to the
                            dedicated earthing network.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="product-section py-28">
            <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row items-center gap-20"
                data-aos="fade-up">
                <div class="md:w-1/2">
                    <div class="img-box-shadow rounded-[2rem] overflow-hidden bg-white p-12 border border-gray-100">
                        <img src="img/GI Spike.webp" alt="GI Spike Arrester" class="w-full h-auto">
                    </div>
                </div>
                <div class="md:w-1/2 space-y-6">
                    <h2 class="text-4xl font-black text-slate-900 uppercase tracking-tight">GI Spike <br><span
                            class="text-orange-600">Lightning Arrester</span></h2>

                    <h3 class="content-h3">Protection Architecture</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Offering a high-protection shield for industrial and commercial structures, this Conventional
                        Lightning Protection system ensures that strikes are preferentially captured by the spike
                        arrester. This process ensures harmless conduction to the ground, eliminating the risk of
                        structural fires and lethal electrical surges.
                    </p>

                    <h3 class="content-h3">Rooftop Air termination</h3>
                    <p class="text-gray-600 mb-4">
                        The air termination rods (available in GI, Copper, and Aluminum) are mounted at high elevations
                        to intercept cloud-to-ground discharges. We specialize in manufacturing all four major rod types
                        to suit various environmental conditions and building materials.
                    </p>

                    <h3 class="content-h3">Safe Current Routing</h3>
                    <p class="text-gray-600">
                        Our down conductor systems ensure that the lightning current captured on the roof is carried
                        safely across the building walls to the earthing system, preventing any damage to the building's
                        structural integrity or electronic infrastructure.
                    </p>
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