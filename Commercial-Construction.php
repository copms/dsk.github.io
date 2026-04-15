<?php include 'header.php'?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>

<style>
    :root { --brand-blue: #1e3a8a; --brand-gold: #b48c04; }
    .hero-gradient {
        background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)), 
                    url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=2070&auto=format&fit=crop');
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

    <section class="hero-gradient h-[70vh] flex items-center justify-center text-white text-center">
        <div class="max-w-5xl mx-auto px-6" data-aos="zoom-out">
            <h4 class="text-yellow-500 font-bold tracking-[0.4em] uppercase text-sm mb-4">Building the Future</h4>
            <h1 class="text-5xl md:text-7xl font-black uppercase tracking-tight mb-6">
                Commercial <span class="text-blue-400">Construction</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
                Delivering world-class infrastructure and architectural excellence. From high-rise corporate towers to expansive industrial complexes, we build with precision, safety, and innovation.
            </p>
            <div class="mt-10 flex flex-wrap justify-center gap-4">
                <a href="#services" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-10 rounded-sm transition-all uppercase text-sm tracking-widest">Our Expertise</a>
                <a href="contact.php" class="border-2 border-white hover:bg-white hover:text-slate-900 text-white font-bold py-4 px-10 rounded-sm transition-all uppercase text-sm tracking-widest">Get a Quote</a>
            </div>
        </div>
    </section>

    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">
            <div data-aos="fade-right">
                <h2 class="text-4xl font-black text-slate-900 uppercase">Revolutionizing <br>Commercial Spaces</h2>
                <div class="accent-line"></div>
                <p class="text-gray-600 text-lg leading-relaxed mb-6">
                    Our commercial construction division specializes in creating functional, sustainable, and aesthetically stunning environments. We understand that a commercial building is more than just a structure; it is the cornerstone of your business operations.
                </p>
                <p class="text-gray-600 text-lg leading-relaxed mb-8">
                    By integrating advanced project management with cutting-edge engineering, we ensure every project is delivered on time, within budget, and to the highest international quality standards.
                </p>
                <ul class="space-y-4 font-bold text-slate-800">
                    <li><i class="fas fa-check-circle text-blue-600 mr-3"></i> Advanced Structural Engineering</li>
                    <li><i class="fas fa-check-circle text-blue-600 mr-3"></i> Sustainable Green Building Practices</li>
                    <li><i class="fas fa-check-circle text-blue-600 mr-3"></i> End-to-End Project Management</li>
                </ul>
            </div>
            <div class="grid grid-cols-2 gap-4" data-aos="fade-left">
                <img src="https://images.unsplash.com/photo-1503387762-592dea58ef21?q=80&w=1931&auto=format&fit=crop" class="rounded-lg shadow-xl translate-y-8" alt="Construction site">
                <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?q=80&w=2070&auto=format&fit=crop" class="rounded-lg shadow-xl" alt="Architecture">
            </div>
        </div>
    </section>

    <section id="services" class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16" data-aos="fade-up">
                <h3 class="text-blue-600 font-bold tracking-widest uppercase text-xs mb-2">Our Capabilities</h3>
                <h2 class="text-4xl font-black text-slate-900 uppercase">Commercial Services</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="service-card bg-white p-10 border-b-4 border-transparent shadow-sm rounded-xl" data-aos="fade-up">
                    <div class="text-blue-600 text-4xl mb-6"><i class="fas fa-city"></i></div>
                    <h4 class="text-xl font-bold mb-4 uppercase">Corporate Offices</h4>
                    <p class="text-gray-500 leading-relaxed">Designing and constructing modern office spaces that foster productivity and reflect corporate identity through innovative architecture.</p>
                </div>

                <div class="service-card bg-white p-10 border-b-4 border-transparent shadow-sm rounded-xl" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-blue-600 text-4xl mb-6"><i class="fas fa-shopping-cart"></i></div>
                    <h4 class="text-xl font-bold mb-4 uppercase">Retail & Malls</h4>
                    <p class="text-gray-500 leading-relaxed">Developing expansive retail environments and shopping complexes with a focus on high foot-traffic durability and luxury aesthetics.</p>
                </div>

                <div class="service-card bg-white p-10 border-b-4 border-transparent shadow-sm rounded-xl" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-blue-600 text-4xl mb-6"><i class="fas fa-industry"></i></div>
                    <h4 class="text-xl font-bold mb-4 uppercase">Industrial Hubs</h4>
                    <p class="text-gray-500 leading-relaxed">Providing heavy-duty construction for warehouses, factories, and logistics centers tailored to complex operational needs.</p>
                </div>

                <div class="service-card bg-white p-10 border-b-4 border-transparent shadow-sm rounded-xl" data-aos="fade-up">
                    <div class="text-blue-600 text-4xl mb-6"><i class="fas fa-hotel"></i></div>
                    <h4 class="text-xl font-bold mb-4 uppercase">Hospitality</h4>
                    <p class="text-gray-500 leading-relaxed">Building world-class hotels and resorts that combine structural integrity with sophisticated interior finishing.</p>
                </div>

                <div class="service-card bg-white p-10 border-b-4 border-transparent shadow-sm rounded-xl" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-blue-600 text-4xl mb-6"><i class="fas fa-hospital"></i></div>
                    <h4 class="text-xl font-bold mb-4 uppercase">Institutional</h4>
                    <p class="text-gray-500 leading-relaxed">Specialized construction for hospitals, universities, and government facilities requiring strict compliance and safety features.</p>
                </div>

                <div class="service-card bg-white p-10 border-b-4 border-transparent shadow-sm rounded-xl" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-blue-600 text-4xl mb-6"><i class="fas fa-hard-hat"></i></div>
                    <h4 class="text-xl font-bold mb-4 uppercase">Civil Works</h4>
                    <p class="text-gray-500 leading-relaxed">Extensive civil engineering services including foundation work, drainage systems, and large-scale pavement solutions.</p>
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