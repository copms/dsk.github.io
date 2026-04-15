<?php include 'header.php' ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>

<style>
    :root {
        --brand-blue: #1e3a8a;
        --brand-gold: #b48c04;
    }

    .hero-ese {
        background: linear-gradient(rgba(15, 23, 42, 0.85), rgba(15, 23, 42, 0.85)),
            url('https://images.unsplash.com/photo-1498084393753-b411b2d26b34?q=80&w=1932&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
    }

    .product-section:nth-child(even) {
        background-color: #f9fafb;
        border-y: 1px solid #e5e7eb;
    }

    .product-section:nth-child(even) .flex-row-toggle {
        flex-direction: row-reverse;
    }

    .content-h3 {
        border-left: 5px solid var(--brand-blue);
        padding-left: 20px;
        margin-bottom: 20px;
        font-weight: 900;
        text-transform: uppercase;
        color: var(--brand-blue);
        font-size: 1.3rem;
        letter-spacing: 1px;
    }

    .model-tag {
        display: inline-block;
        background: #1e3a8a;
        color: #ffffff;
        padding: 6px 16px;
        border-radius: 4px;
        font-weight: 800;
        font-size: 0.8rem;
        margin-bottom: 1.5rem;
        letter-spacing: 2px;
    }

    .img-frame {
        box-shadow: 0 30px 70px rgba(0, 0, 0, 0.12);
        border-radius: 2.5rem;
        background: #fff;
        padding: 15px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        transition: transform 0.5s ease;
    }

    .img-frame:hover {
        transform: scale(1.02);
    }

    .img-frame img {
        width: 100%;
        height: 500px;
        object-fit: cover;
        border-radius: 2rem;
    }

    .tech-list li {
        margin-bottom: 12px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-weight: 600;
        color: #334155;
    }

    .tech-list i {
        color: var(--brand-blue);
        margin-top: 4px;
    }
</style>

<main class="bg-white text-slate-900 font-sans leading-relaxed">

    <section class="hero-ese h-[70vh] flex items-center justify-center text-white text-center">
        <div class="max-w-5xl mx-auto px-6" data-aos="zoom-out">
            <h4 class="text-blue-400 font-bold tracking-[0.5em] uppercase text-sm mb-4">The Pinnacle of Active Safety
            </h4>
            <h1 class="text-5xl md:text-8xl font-black uppercase tracking-tight mb-8 leading-none">
                ESE <span class="text-yellow-500">Lightning Arrester</span>
            </h1>
            <p class="text-lg md:text-2xl text-gray-300 max-w-4xl mx-auto leading-relaxed font-light">
                Advanced Early Streamer Emission (ESE) systems engineered to intercept lightning strikes at a distance,
                ensuring an expanded zone of safety for critical infrastructure and high-value assets.
            </p>
        </div>
    </section>

    <section class="py-24 bg-blue-900 text-white">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-20 items-center">
            <div data-aos="fade-right">
                <h2 class="text-4xl font-black uppercase mb-8 leading-tight">NFC 17-102 <br><span
                        class="text-blue-400">Technical Standards</span></h2>
                <p class="text-gray-400 text-lg mb-6 leading-relaxed">
                    The ESE (Early Streamer Emission) system is a revolutionary advancement over traditional Franklin
                    rods. It utilizes the naturally occurring atmospheric electric field during a thunderstorm to
                    generate an "Upward Streamer."
                </p>
                <p class="text-gray-400 text-lg mb-8 leading-relaxed">
                    By releasing this streamer microseconds before any other surrounding object, the arrester creates a
                    preferred point of impact. This "Time Advantage" allows the lightning strike to be intercepted far
                    above the structure, significantly increasing the radius of protection (Rp) for expansive sites like
                    solar parks, stadiums, and industrial complexes.
                </p>
                <div class="flex gap-10">
                    <div>
                        <p class="text-4xl font-black text-yellow-500">120m</p>
                        <p class="text-xs uppercase tracking-widest font-bold">Max Radius</p>
                    </div>
                    <div>
                        <p class="text-4xl font-black text-yellow-500">100%</p>
                        <p class="text-xs uppercase tracking-widest font-bold">Autonomous</p>
                    </div>
                </div>
            </div>
            <div class="relative" data-aos="fade-left">
                <div class="bg-white/5 p-10 rounded-3xl border border-white/10 backdrop-blur-md">
                    <h4 class="text-2xl font-bold mb-6 flex items-center gap-3"><i
                            class="fas fa-microchip text-yellow-500"></i> Operation Cycle</h4>
                    <p class="text-gray-300 text-sm mb-6">Our systems follow a strict 3-stage operation cycle to
                        guarantee reliability:</p>
                    <ul class="space-y-6 text-sm">
                        <li class="flex gap-4">
                            <span
                                class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center shrink-0">1</span>
                            <p><b>Energy Accumulation:</b> The device captures ambient energy from the atmospheric field
                                as the storm approaches.</p>
                        </li>
                        <li class="flex gap-4">
                            <span
                                class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center shrink-0">2</span>
                            <p><b>High-Voltage Triggering:</b> An internal circuit senses the spike in voltage and
                                triggers the ion emission.</p>
                        </li>
                        <li class="flex gap-4">
                            <span
                                class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center shrink-0">3</span>
                            <p><b>Upward Leader Emission:</b> The streamer is sent upwards to intercept the lightning
                                strike mid-air.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <div class="product-container">

        <section class="product-section py-32">
            <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row items-center gap-20"
                data-aos="fade-up">
                <div class="md:w-1/2">
                    <div class="img-frame">
                        <img src="img/Safe Shade1.png"
                            alt="Thunderstroke Protector">
                    </div>
                </div>
                <div class="md:w-1/2 space-y-6">
                    <span class="model-tag">PREMIUM INDUSTRIAL SERIES</span>
                    <h2 class="text-4xl font-black text-slate-900 uppercase tracking-tight">Safe Shade  <br><span
                            class="text-blue-700">AAA-SS</span></h2>
                    <h3 class="content-h3">High-Frequency Performance</h3>
                    <p class="text-gray-600 text-lg leading-relaxed">
                        The Safe Shade Protector series represents our most robust ESE solution for heavy industrial
                        zones. The <b>AAA-SS</b> is specifically designed for vast environments, offering the
                        maximum possible streamer advance time. The <b>AAA-SS</b> is highly efficient for
                        medium-sized commercial infrastructure, ensuring that sensitive electronic systems remain
                        shielded from atmospheric discharges.
                    </p>
                    <ul class="tech-list text-sm">
                        <li><i class="fas fa-check-circle"></i> Manufactured from high-grade 316L Stainless Steel for
                            extreme durability.</li>
                        <li><i class="fas fa-check-circle"></i> Tested for extreme peak currents exceeding 200kA.</li>
                        <li><i class="fas fa-check-circle"></i> Advanced ion-generation technology for reliable strike
                            capture.</li>
                    </ul>
                </div>
            </div>
        </section>
<section class="product-section py-32">
    <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row items-center gap-20"
        data-aos="fade-up">

        <!-- IMAGE -->
        <div class="md:w-1/2">
            <div class="img-frame">
                <img src="img/Strike counter1.png" alt="Strike Counter">
            </div>
        </div>

        <!-- CONTENT -->
        <div class="md:w-1/2 space-y-6">
            <span class="model-tag">PRECISION SHIELD SERIES</span>

            <h2 class="text-4xl font-black text-slate-900 uppercase tracking-tight">
                Strike Counter
            </h2>

            <h3 class="content-h3">ESE Lightning Arrester Counter</h3>

            <!-- TECHNICAL INFO -->
            <div class="space-y-4 text-gray-700 text-sm leading-relaxed">
               

                <p class="text-gray-600 text-lg leading-relaxed">
                    The Lightning Strike Counter is produced to count the lightning strike discharges that goes
                    through the conductor down to the ground. The counter is to be installed on the down conductor.
                    It can whether be installed serial or parallel. The device consists of electronical parts.
                </p>

                <p class="text-gray-600 text-lg leading-relaxed">
                    No maintenance required. Do not try to unscrew or uninstall the equipment as this will cause damage
                    and will break down the product guarantee conditions. The device is a high technology product and
                    conforms the working and laboratory test conditions.
                </p>
            </div>

            <!-- SPECIFICATIONS -->
            <div class="space-y-3 text-gray-700 text-sm">
                <h4 class="text-xl font-bold text-slate-900">SPECIFICATIONS</h4>

                <ul class="space-y-2">
                    <li><strong>Dimensions:</strong> 173x82x44 mm</li>
                    <li><strong>Weight:</strong> 740 gr.</li>
                    <li><strong>Temperature Range:</strong> -20 to +50 °C</li>
                    <li><strong>Counter:</strong> 6 digits analog re-settable</li>
                    <li><strong>Protection:</strong> IP 65 (IEC529)</li>
                    <li><strong>Starting Threshold:</strong> From 1 to 100 kA in 8/20 wave</li>
                    <li><strong>Min. Time Between 2 Discharges:</strong> 100 ms</li>
                    <li><strong>Connection:</strong> Ø8 - 30x2 - 30x3 available</li>
                    <li><strong>Current Sensitivity:</strong> Min. 350 A to 100 kA</li>
                    <li><strong>Strike Counter Display:</strong> 1-999999 (6 Digit not re-settable)</li>
                </ul>
            </div>

        </div>
    </div>
</section>
        <!-- <section class="product-section py-32">
            <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row items-center gap-20"
                data-aos="fade-up">
                <div class="md:w-1/2">
                    <div class="img-frame">
                        <img src="https://images.unsplash.com/photo-1544724569-5f546fa66235?q=80&w=2070&auto=format&fit=crop"
                            alt="Aiyra Smart Series">
                    </div>
                </div>
                <div class="md:w-1/2 space-y-6">
                    <span class="model-tag">SMART INTERCEPTION SERIES</span>
                    <h2 class="text-4xl font-black text-slate-900 uppercase tracking-tight">Aiyra-30 <br><span
                            class="text-blue-700">& Aiyra-15</span></h2>
                    <h3 class="content-h3">Intelligent Protection</h3>
                    <p class="text-gray-600 text-lg leading-relaxed">
                        The Aiyra series combines smart interception with a minimal aesthetic footprint. The
                        <b>Aiyra-30</b> and <b>Aiyra-15</b> are perfect for institutional buildings such as schools,
                        hospitals, and residential towers. These models provide a reliable safety radius while being
                        lightweight and easy to integrate with any building’s architectural down-conductor system.
                    </p>
                    <ul class="tech-list text-sm">
                        <li><i class="fas fa-check-circle"></i> Optimized for urban and metropolitan lightning
                            protection needs.</li>
                        <li><i class="fas fa-check-circle"></i> High structural integrity during intense electrical
                            discharge.</li>
                        <li><i class="fas fa-check-circle"></i> Quick-fit installation base for reduced project
                            timelines.</li>
                    </ul>
                </div>
            </div>
        </section> -->

        <!-- <section class="product-section py-32">
            <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row items-center gap-20"
                data-aos="fade-up">
                <div class="md:w-1/2">
                    <div class="img-frame">
                        <img src="https://images.unsplash.com/photo-1516937941344-00b4e0337589?q=80&w=2070&auto=format&fit=crop"
                            alt="Barq Heavy Duty">
                    </div>
                </div>
                <div class="md:w-1/2 space-y-6">
                    <span class="model-tag">HEAVY-DUTY DISCHARGE SERIES</span>
                    <h2 class="text-4xl font-black text-slate-900 uppercase tracking-tight">Barq-60 <br><span
                            class="text-blue-700">& Barq-30</span></h2>
                    <h3 class="content-h3">Industrial Strength</h3>
                    <p class="text-gray-600 text-lg leading-relaxed">
                        The Barq series is engineered for the most extreme conditions. Whether it is a remote
                        telecommunication tower, an open solar farm, or a mining site, the <b>Barq-60</b> and
                        <b>Barq-30</b> models are built to handle massive peak currents. Their robust discharge capacity
                        ensures that energy is moved to the grounding system with zero side-flashing risk to nearby
                        equipment.
                    </p>
                    <ul class="tech-list text-sm">
                        <li><i class="fas fa-check-circle"></i> Designed for high-exposure and high-risk geographical
                            locations.</li>
                        <li><i class="fas fa-check-circle"></i> Superior electrical continuity and thermal stability.
                        </li>
                        <li><i class="fas fa-check-circle"></i> Extended lifespan even in harsh weather and aggressive
                            climates.</li>
                    </ul>
                </div>
            </div>
        </section> -->

    </div>



</main>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
</script>

<?php include 'footer.php' ?>