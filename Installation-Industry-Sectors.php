<?php include 'header.php'?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>

<style>
    :root { --brand-blue: #1e3a8a; --brand-gold: #b48c04; }
    .hero-installation {
        background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)), 
                    url('https://images.unsplash.com/photo-1581094794329-c8112a89af12?q=80&w=2070&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
    }
    .sector-card {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border-bottom: 4px solid transparent;
    }
    .sector-card:hover {
        transform: translateY(-12px);
        border-color: var(--brand-blue);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }
    .accent-line {
        width: 60px;
        height: 4px;
        background: var(--brand-blue);
        margin: 1.5rem 0;
    }
    .bg-grid {
        background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
        background-size: 20px 20px;
    }
</style>

<main class="bg-white text-slate-900 font-sans overflow-hidden">

    <section class="hero-installation h-[70vh] flex items-center justify-center text-white text-center">
        <div class="max-w-5xl mx-auto px-6" data-aos="zoom-out">
            <h4 class="text-yellow-500 font-bold tracking-[0.4em] uppercase text-sm mb-4">Precision Deployment</h4>
            <h1 class="text-5xl md:text-7xl font-black uppercase tracking-tight mb-6">
                Industry <span class="text-blue-400">Installation Sectors</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed font-light">
                Providing specialized installation services across diverse industrial, commercial, and infrastructure sectors with a focus on safety, reliability, and global compliance.
            </p>
            <div class="mt-10">
                <a href="#sectors" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-10 rounded-sm transition-all uppercase text-sm tracking-widest">Explore Sectors</a>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">
            <div data-aos="fade-right">
                <h2 class="text-4xl font-black text-slate-900 uppercase">Diverse Solutions <br>For Every Industry</h2>
                <div class="accent-line"></div>
                <p class="text-gray-600 text-lg leading-relaxed mb-6 font-medium">
                    Our installation teams are trained to operate in complex and high-risk environments. We understand that every sector has unique technical requirements and safety protocols.
                </p>
                <p class="text-gray-600 text-lg leading-relaxed mb-8">
                    From deep-earth grounding in heavy industrial zones to aesthetic lightning protection in commercial skyscrapers, we provide end-to-end installation expertise that guarantees operational longevity.
                </p>
                <div class="grid grid-cols-2 gap-6 font-bold text-slate-800">
                    <div class="flex items-center gap-2"><i class="fas fa-check-double text-blue-600"></i> Compliance Ready</div>
                    <div class="flex items-center gap-2"><i class="fas fa-check-double text-blue-600"></i> Certified Technicians</div>
                    <div class="flex items-center gap-2"><i class="fas fa-check-double text-blue-600"></i> Safety First Approach</div>
                    <div class="flex items-center gap-2"><i class="fas fa-check-double text-blue-600"></i> Modern Equipment</div>
                </div>
            </div>
            <div class="relative" data-aos="fade-left">
                <img src="https://images.unsplash.com/photo-1516937941344-00b4e0337589?q=80&w=2070&auto=format&fit=crop" class="rounded-3xl shadow-2xl" alt="Industrial Installation">
                
            </div>
        </div>
    </section>

    <section id="sectors" class="py-24 bg-slate-50 bg-grid">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <div class="mb-16" data-aos="fade-up">
                <h3 class="text-blue-600 font-bold tracking-widest uppercase text-xs mb-2">Market Segments</h3>
                <h2 class="text-4xl font-black text-slate-900 uppercase">Key Verticals We Serve</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <div class="sector-card bg-white p-10 shadow-sm rounded-2xl group" data-aos="fade-up">
                    <div class="text-blue-600 text-5xl mb-6 group-hover:scale-110 transition-transform"><i class="fas fa-oil-can"></i></div>
                    <h4 class="text-xl font-bold mb-4 uppercase text-slate-800">Oil & Gas</h4>
                    <p class="text-gray-500 leading-relaxed">Highly specialized grounding and explosion-proof installations for refineries, storage terminals, and offshore rigs.</p>
                </div>

                <div class="sector-card bg-white p-10 shadow-sm rounded-2xl group" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-blue-600 text-5xl mb-6 group-hover:scale-110 transition-transform"><i class="fas fa-bolt"></i></div>
                    <h4 class="text-xl font-bold mb-4 uppercase text-slate-800">Power & Energy</h4>
                    <p class="text-gray-500 leading-relaxed">Comprehensive electrical protection systems for substations, thermal power plants, and renewable solar parks.</p>
                </div>

                <div class="sector-card bg-white p-10 shadow-sm rounded-2xl group" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-blue-600 text-5xl mb-6 group-hover:scale-110 transition-transform"><i class="fas fa-hospital-alt"></i></div>
                    <h4 class="text-xl font-bold mb-4 uppercase text-slate-800">Healthcare Facilities</h4>
                    <p class="text-gray-500 leading-relaxed">Installing ultra-sensitive earthing for critical medical equipment, MRIs, and emergency backup systems.</p>
                </div>

                <div class="sector-card bg-white p-10 shadow-sm rounded-2xl group" data-aos="fade-up">
                    <div class="text-blue-600 text-5xl mb-6 group-hover:scale-110 transition-transform"><i class="fas fa-server"></i></div>
                    <h4 class="text-xl font-bold mb-4 uppercase text-slate-800">Data Centers</h4>
                    <p class="text-gray-500 leading-relaxed">Protecting mission-critical digital infrastructure with low-impedance grounding and advanced surge protection.</p>
                </div>

                <div class="sector-card bg-white p-10 shadow-sm rounded-2xl group" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-blue-600 text-5xl mb-6 group-hover:scale-110 transition-transform"><i class="fas fa-warehouse"></i></div>
                    <h4 class="text-xl font-bold mb-4 uppercase text-slate-800">Logistics & Warehousing</h4>
                    <p class="text-gray-500 leading-relaxed">Large-scale installation projects for expansive logistic hubs, distribution centers, and storage facilities.</p>
                </div>

                <div class="sector-card bg-white p-10 shadow-sm rounded-2xl group" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-blue-600 text-5xl mb-6 group-hover:scale-110 transition-transform"><i class="fas fa-building"></i></div>
                    <h4 class="text-xl font-bold mb-4 uppercase text-slate-800">Commercial Real Estate</h4>
                    <p class="text-gray-500 leading-relaxed">End-to-end installation services for luxury hotels, high-rise apartments, and corporate office complexes.</p>
                </div>

            </div>
        </div>
    </section>

   
</main>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ duration: 1000, once: true });
</script>

<?php include 'footer.php'?>