<?php include 'header.php'?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>

<style>
    :root { --brand-blue: #1e3a8a; --brand-gold: #b48c04; }
    .hero-survey {
        background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)), 
                    url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?q=80&w=2070&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
    }
    .service-card {
        transition: all 0.4s ease;
    }
    .service-card:hover {
        transform: translateY(-10px);
        border-color: var(--brand-blue);
    }
    .accent-line {
        width: 60px;
        height: 4px;
        background: var(--brand-blue);
        margin: 1.5rem 0;
    }
</style>

<main class="bg-white text-slate-900 font-sans">

    <section class="hero-survey h-[70vh] flex items-center justify-center text-white text-center">
        <div class="max-w-5xl mx-auto px-6" data-aos="zoom-out">
            <h4 class="text-yellow-500 font-bold tracking-[0.4em] uppercase text-sm mb-4">Precision Analysis</h4>
            <h1 class="text-5xl md:text-7xl font-black uppercase tracking-tight mb-6">
                Professional <span class="text-blue-400">Site Surveys</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                Comprehensive site evaluations and technical assessments to ensure project feasibility, safety compliance, and structural integrity from the ground up.
            </p>
            <div class="mt-10 flex flex-wrap justify-center gap-4">
                <a href="#details" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-10 rounded-sm transition-all uppercase text-sm tracking-widest">Our Methodology</a>
                <a href="contact.php" class="border-2 border-white hover:bg-white hover:text-slate-900 text-white font-bold py-4 px-10 rounded-sm transition-all uppercase text-sm tracking-widest">Book a Survey</a>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white" id="details">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">
            <div data-aos="fade-right">
                <h2 class="text-4xl font-black text-slate-900 uppercase">Foundation for <br>Successful Projects</h2>
                <div class="accent-line"></div>
                <p class="text-gray-600 text-lg leading-relaxed mb-6">
                    A professional site survey is the most critical first step in any construction or technical installation. Our team utilizes advanced diagnostic tools to map out every variable of your location.
                </p>
                <p class="text-gray-600 text-lg leading-relaxed mb-8">
                    We provide detailed reports on soil conditions, topography, existing utilities, and environmental risks. This data-driven approach eliminates hidden costs and prevents technical failures during the execution phase.
                </p>
                <ul class="space-y-4 font-bold text-slate-800">
                    <li><i class="fas fa-check-circle text-blue-600 mr-3"></i> Topographical & Land Mapping</li>
                    <li><i class="fas fa-check-circle text-blue-600 mr-3"></i> Risk & Feasibility Assessments</li>
                    <li><i class="fas fa-check-circle text-blue-600 mr-3"></i> Utility & Infrastructure Identification</li>
                </ul>
            </div>
            <div class="grid grid-cols-2 gap-4" data-aos="fade-left">
                <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?q=80&w=2070&auto=format&fit=crop" class="rounded-lg shadow-xl translate-y-8" alt="Survey Equipment">
                <img src="https://images.unsplash.com/photo-1541975040043-967f9b01421f?q=80&w=2070&auto=format&fit=crop" class="rounded-lg shadow-xl" alt="Technical Mapping">
            </div>
        </div>
    </section>

    <section id="services" class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <h3 class="text-blue-600 font-bold tracking-widest uppercase text-xs mb-2">Our Capabilities</h3>
                <h2 class="text-4xl font-black text-slate-900 uppercase">Survey Services</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="service-card bg-white p-10 border-b-4 border-transparent shadow-sm rounded-xl" data-aos="fade-up">
                    <div class="text-blue-600 text-4xl mb-6"><i class="fas fa-mountain"></i></div>
                    <h4 class="text-xl font-bold mb-4 uppercase">Geotechnical Analysis</h4>
                    <p class="text-gray-500 leading-relaxed">Evaluating soil stability, composition, and load-bearing capacity to design safe and long-lasting foundations.</p>
                </div>

                <div class="service-card bg-white p-10 border-b-4 border-transparent shadow-sm rounded-xl" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-blue-600 text-4xl mb-6"><i class="fas fa-map-marked-alt"></i></div>
                    <h4 class="text-xl font-bold mb-4 uppercase">Topographical Mapping</h4>
                    <p class="text-gray-500 leading-relaxed">Detailed mapping of natural and man-made features to provide an accurate 3D model of the project area.</p>
                </div>

                <div class="service-card bg-white p-10 border-b-4 border-transparent shadow-sm rounded-xl" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-blue-600 text-4xl mb-6"><i class="fas fa-network-wired"></i></div>
                    <h4 class="text-xl font-bold mb-4 uppercase">Utility Identification</h4>
                    <p class="text-gray-500 leading-relaxed">Locating underground pipes, electrical lines, and fiber optics to avoid costly damage during excavation.</p>
                </div>

                <div class="service-card bg-white p-10 border-b-4 border-transparent shadow-sm rounded-xl" data-aos="fade-up">
                    <div class="text-blue-600 text-4xl mb-6"><i class="fas fa-building"></i></div>
                    <h4 class="text-xl font-bold mb-4 uppercase">Structural Audits</h4>
                    <p class="text-gray-500 leading-relaxed">Comprehensive inspection of existing structures to assess current health and reinforcement needs.</p>
                </div>

                <div class="service-card bg-white p-10 border-b-4 border-transparent shadow-sm rounded-xl" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-blue-600 text-4xl mb-6"><i class="fas fa-leaf"></i></div>
                    <h4 class="text-xl font-bold mb-4 uppercase">Environmental Study</h4>
                    <p class="text-gray-500 leading-relaxed">Analyzing surrounding ecological factors to ensure your project complies with local environmental regulations.</p>
                </div>

                <div class="service-card bg-white p-10 border-b-4 border-transparent shadow-sm rounded-xl" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-blue-600 text-4xl mb-6"><i class="fas fa-bolt"></i></div>
                    <h4 class="text-xl font-bold mb-4 uppercase">Electrical Site Study</h4>
                    <p class="text-gray-500 leading-relaxed">Specialized soil resistivity testing and lightning risk assessments to design custom protection systems.</p>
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