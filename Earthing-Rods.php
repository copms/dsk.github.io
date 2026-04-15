<?php include 'header.php' ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>

<style>
    :root {
        --brand-blue: #1e3a8a;
        --brand-gold: #b48c04;
    }

    .hero-rods {
        background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)),
            url('https://images.unsplash.com/photo-1581092160562-40aa08e78837?q=80&w=2070&auto=format&fit=crop');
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

    .img-frame {
        border: 1px solid #f1f5f9;
        padding: 15px;
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .img-frame img {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 18px;
        transition: transform 0.5s ease;
    }

    .product-row:hover img {
        transform: scale(1.05);
    }

    .content-h3 {
        border-left: 5px solid var(--brand-blue);
        padding-left: 15px;
        font-weight: 800;
        color: var(--brand-blue);
        text-transform: uppercase;
        margin-bottom: 15px;
    }
</style>

<main class="bg-white text-slate-900 font-sans overflow-hidden leading-relaxed">

    <section class="hero-rods h-[65vh] flex items-center justify-center text-white text-center">
        <div class="max-w-5xl mx-auto px-6" data-aos="zoom-out">
            <h4 class="text-yellow-500 font-bold tracking-[0.4em] uppercase text-sm mb-4">Industrial Grounding
                Excellence</h4>
            <h1 class="text-5xl md:text-7xl font-black uppercase tracking-tight mb-6 leading-none">
                Precision <br><span class="text-blue-400">Earthing Rods</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-300 max-w-3xl mx-auto font-light leading-relaxed">
                Engineering high-durability grounding solutions to protect electrical assets and ensure safe fault
                current dissipation.
            </p>
        </div>
    </section>

    <div class="product-container">

       <section class="product-row py-28 border-b">
    <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row items-center gap-20"
        data-aos="fade-up">

        <div class="md:w-1/2">
            <div class="img-frame">
                <img src="img/Copper Bonded rod2.png" alt="Copper Bonded Earth Rod">
            </div>
        </div>

        <div class="md:w-1/2 space-y-6">
            <h2 class="text-4xl font-black text-slate-900 uppercase">
                Copper Bonded <br>
                <span class="text-blue-700">Earth Rod</span>
            </h2>

            <h3 class="content-h3">Technical Specification</h3>

            <p class="text-gray-600 text-lg">
                Our standard Copper Bonded Earth Rods are designed for high-performance grounding in varied soil
                conditions. Manufactured by molecularly bonding 99.9% pure electrolytic copper onto a
                high-tensile steel core, these rods provide the structural strength for deep driving and the
                electrical conductivity of solid copper.
            </p>

            <ul class="space-y-3 font-bold text-slate-800 text-sm uppercase tracking-wide">
                <li><i class="fas fa-check-circle text-blue-600 mr-2"></i> High Tensile Strength for Hard Soils</li>
                <li><i class="fas fa-check-circle text-blue-600 mr-2"></i> Molecularly Bonded Anti-Corrosive Coating</li>
                <li><i class="fas fa-check-circle text-blue-600 mr-2"></i> Low Impedance Current Path</li>
            </ul>

            <!-- TABLE START -->
            <div class="overflow-x-auto mt-6">
                <table class="w-full border border-gray-300 rounded-lg overflow-hidden text-left">
                    
                    <thead class="bg-blue-900 text-white">
                        <tr>
                            <th class="py-3 px-4">Model</th>
                            <th class="py-3 px-4">Length. Mtr.</th>
                            <th class="py-3 px-4">ROD DIA (min) mm</th>
                        </tr>
                    </thead>

                    <tbody class="bg-gray-100 text-gray-700">
                        <tr class="border-t">
                            <td class="py-3 px-4 font-medium">DOK14</td>
                            <td class="py-3 px-4">1,2&3</td>
                            <td class="py-3 px-4">14</td>
                        </tr>

                        <tr class="border-t">
                            <td class="py-3 px-4 font-medium">DOK16</td>
                            <td class="py-3 px-4">1,2&3</td>
                            <td class="py-3 px-4">16</td>
                        </tr>

                        <tr class="border-t">
                            <td class="py-3 px-4 font-medium">DOK19</td>
                            <td class="py-3 px-4">1,2&3</td>
                            <td class="py-3 px-4">19</td>
                        </tr>
                    </tbody>

                </table>
            </div>
            <!-- TABLE END -->

        </div>
    </div>
</section>


      <section class="product-row py-28 border-b">
    <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row items-center gap-20"
        data-aos="fade-up">

        <div class="md:w-1/2">
            <div class="img-frame">
                <img src="img/Pure Solid Copper Earth Rod.png" alt="Pure Copper Earth Rod">
            </div>
        </div>

        <div class="md:w-1/2 space-y-6">
            <h2 class="text-4xl font-black text-slate-900 uppercase">
                Pure Solid <br>
                <span class="text-blue-700">Copper Earth Rod</span>
            </h2>

            <h3 class="content-h3">Ultimate Conductivity</h3>

            <p class="text-gray-600 text-lg">
                For mission-critical infrastructure like data centers and power substations, the Pure Copper
                Earth Rod is the premium choice. These rods are fabricated from solid electrolytic grade copper,
                offering the highest level of corrosion resistance even in aggressive chemical environments and
                the fastest dissipation of fault currents.
            </p>

            <ul class="space-y-3 font-bold text-slate-800 text-sm uppercase tracking-wide">
                <li><i class="fas fa-check-circle text-blue-600 mr-2"></i> 100% Electrolytic Solid Copper</li>
                <li><i class="fas fa-check-circle text-blue-600 mr-2"></i> Unmatched Lifetime Durability</li>
                <li><i class="fas fa-check-circle text-blue-600 mr-2"></i> Best for Highly Corrosive Soil</li>
            </ul>

            <!-- TABLE START -->
            <div class="overflow-x-auto mt-6">
                <table class="w-full border border-gray-300 rounded-lg overflow-hidden text-left">

                    <thead class="bg-blue-900 text-white">
                        <tr>
                            <th class="py-3 px-4">Model</th>
                            <th class="py-3 px-4">Length. Mtr.</th>
                            <th class="py-3 px-4">ROD DIA (min) mm</th>
                        </tr>
                    </thead>

                    <tbody class="bg-gray-100 text-gray-700">
                        <tr class="border-t">
                            <td class="py-3 px-4 font-medium">DOK14</td>
                            <td class="py-3 px-4">1,2&3</td>
                            <td class="py-3 px-4">14</td>
                        </tr>

                        <tr class="border-t">
                            <td class="py-3 px-4 font-medium">DOK16</td>
                            <td class="py-3 px-4">1,2&3</td>
                            <td class="py-3 px-4">16</td>
                        </tr>

                        <tr class="border-t">
                            <td class="py-3 px-4 font-medium">DOK19</td>
                            <td class="py-3 px-4">1,2&3</td>
                            <td class="py-3 px-4">19</td>
                        </tr>
                    </tbody>

                </table>
            </div>
            <!-- TABLE END -->

        </div>
    </div>
</section>

        <section class="product-row py-28 border-b">
            <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row items-center gap-20"
                data-aos="fade-up">
                <div class="md:w-1/2">
                    <div class="img-frame">
                        <img src="img/copper-bonded-4g.webp" alt="4g Copper Bonded Rod">
                    </div>
                </div>
                <div class="md:w-1/2 space-y-6">
                    <h2 class="text-4xl font-black text-slate-900 uppercase">4g Copper Bonded <br><span
                            class="text-blue-700">Earth Rod</span></h2>
                    <h3 class="content-h3">Enhanced Protection</h3>
                    <p class="text-gray-600 text-lg">
                        The 4g series Copper Bonded Earth Rod is engineered for extra-deep grounding requirements. With
                        a thicker copper layer and reinforced core, it is designed to meet the latest global standards
                        for industrial protection. It ensures a stable ground reference for advanced telecommunication
                        and 4G/5G network infrastructure.
                    </p>
                    <ul class="space-y-3 font-bold text-slate-800 text-sm uppercase tracking-wide">
                        <li><i class="fas fa-check-circle text-blue-600 mr-2"></i> Enhanced Copper Thickness (250
                            Microns+)</li>
                        <li><i class="fas fa-check-circle text-blue-600 mr-2"></i> Optimized for Telecom Towers</li>
                        <li><i class="fas fa-check-circle text-blue-600 mr-2"></i> High Fault Current Handling</li>
                    </ul>
                </div>
            </div>
        </section>

       <section class="product-row py-28">
    <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row items-center gap-20"
        data-aos="fade-up">

        <div class="md:w-1/2">
            <div class="img-frame">
                <img src="img/Copper Bonded  th.jpg" alt="Copper Bonded Threaded Rod">
            </div>
        </div>

        <div class="md:w-1/2 space-y-6">
            <h2 class="text-4xl font-black text-slate-900 uppercase">
                Copper Bonded <br>
                <span class="text-blue-700">Threaded Rod</span>
            </h2>

            <h3 class="content-h3">Modular Grounding</h3>

            <p class="text-gray-600 text-lg">
                Threaded rods offer a modular approach to grounding, allowing multiple rods to be joined using
                high-strength couplers. This is ideal for reaching low resistivity layers deep underground. The
                threads are cold-rolled after the copper bonding process to ensure a perfect fit and continuous
                electrical path.
            </p>

            <ul class="space-y-3 font-bold text-slate-800 text-sm uppercase tracking-wide">
                <li><i class="fas fa-check-circle text-blue-600 mr-2"></i> Cold-Rolled Threads for Integrity</li>
                <li><i class="fas fa-check-circle text-blue-600 mr-2"></i> Extendable via Coupling Systems</li>
                <li><i class="fas fa-check-circle text-blue-600 mr-2"></i> Uniform Copper Coating throughout Threads</li>
            </ul>

            <!-- TABLE START -->
            <div class="overflow-x-auto mt-6">
                <table class="w-full border border-gray-300 rounded-lg overflow-hidden text-left">

                    <thead class="bg-blue-900 text-white">
                        <tr>
                            <th class="py-3 px-4">Model</th>
                            <th class="py-3 px-4">Length. Mtr.</th>
                            <th class="py-3 px-4">ROD DIA (min) mm</th>
                        </tr>
                    </thead>

                    <tbody class="bg-gray-100 text-gray-700">
                        <tr class="border-t">
                            <td class="py-3 px-4 font-medium">DOK14</td>
                            <td class="py-3 px-4">1,2&3</td>
                            <td class="py-3 px-4">14</td>
                        </tr>

                        <tr class="border-t">
                            <td class="py-3 px-4 font-medium">DOK16</td>
                            <td class="py-3 px-4">1,2&3</td>
                            <td class="py-3 px-4">16</td>
                        </tr>

                        <tr class="border-t">
                            <td class="py-3 px-4 font-medium">DOK19</td>
                            <td class="py-3 px-4">1,2&3</td>
                            <td class="py-3 px-4">19</td>
                        </tr>
                    </tbody>

                </table>
            </div>
            <!-- TABLE END -->

        </div>
    </div>
</section>

    </div>



</main>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 1000, once: true });</script>

<?php include 'footer.php' ?>