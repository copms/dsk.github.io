<?php include 'header.php'?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>

<style>
    :root { --brand-blue: #1e3a8a; --brand-green: #10b981; }
    .hero-pit {
        background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)), 
                    url('https://images.unsplash.com/photo-1541888946425-d81bb19240f5?q=80&w=2070&auto=format&fit=crop');
        background-size: cover; background-position: center;
    }
    .product-row:nth-child(even) { background-color: #f8fafc; }
    @media (min-width: 768px) {
        .product-row:nth-child(even) .flex-row-toggle { flex-direction: row-reverse; }
    }
    .img-box { 
        border: 1px solid #e2e8f0; 
        padding: 15px; 
        border-radius: 2rem; 
        background: #fff; 
        box-shadow: 0 20px 40px rgba(0,0,0,0.05);
    }
    .img-box img {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 1.5rem;
        transition: transform 0.5s ease;
    }
    .product-row:hover img { transform: scale(1.05); }
    .spec-label { border-left: 5px solid var(--brand-green); padding-left: 15px; font-weight: 900; color: var(--brand-blue); text-transform: uppercase; margin-bottom: 15px; }
</style>

<main class="bg-white text-slate-900 font-sans overflow-hidden leading-relaxed">

    <section class="hero-pit h-[60vh] flex items-center justify-center text-white text-center">
        <div class="max-w-5xl mx-auto px-6" data-aos="zoom-out">
            <h4 class="text-green-400 font-bold tracking-[0.4em] uppercase text-sm mb-4">Industrial Ground Protection</h4>
            <h1 class="text-5xl md:text-8xl font-black uppercase tracking-tight mb-6 leading-tight">
                Earth Pit <br><span class="text-blue-400">Covers</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-300 max-w-3xl mx-auto font-light leading-relaxed">
                High-load bearing inspection chambers designed to protect earthing terminations while providing easy access for testing and maintenance.
            </p>
        </div>
    </section>

    <div class="product-container">

        <section class="product-row py-28 border-b">
            <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row items-center gap-20" data-aos="fade-up">
                <div class="md:w-1/2">
                    <div class="img-box">
                        <img src="img/Polymer Earth Pit Cover Small & Medium1.png" alt="Polymer Earth Pit Cover Small Medium">
                    </div>
                </div>
                <div class="md:w-1/2 space-y-6">
                    <h2 class="text-4xl font-black text-slate-900 uppercase tracking-tight">Polymer Earth Pit Cover <br><span class="text-green-600">Small & Medium</span></h2>
                    <h3 class="spec-label">Light to Medium Duty</h3>
                    <p class="text-gray-600 text-lg leading-relaxed">
                        Our Small and Medium sized Polymer Earth Pit Covers are manufactured from high-impact polypropylene. These are specifically designed for residential and light commercial earthing pits. Their lightweight nature allows for quick installation while providing excellent resistance to chemicals and heavy environmental wear.
                    </p>
                    <ul class="space-y-3 font-bold text-slate-800 text-sm uppercase tracking-wider">
                        <li><i class="fas fa-check-circle text-green-500 mr-2"></i> UV Stabilized Material</li>
                        <li><i class="fas fa-check-circle text-green-500 mr-2"></i> Easy Locking Mechanism</li>
                        <li><i class="fas fa-check-circle text-green-500 mr-2"></i> Non-Corrosive and Eco-Friendly</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="product-row py-28 border-b">
            <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row items-center gap-20" data-aos="fade-up">
                <div class="md:w-1/2">
                    <div class="img-box">
                        <img src="img/Polymer Earth Pit Cover Large & Extra Large1.png" alt="Polymer Earth Pit Cover Large">
                    </div>
                </div>
                <div class="md:w-1/2 space-y-6">
                    <h2 class="text-4xl font-black text-slate-900 uppercase tracking-tight">Polymer Earth Pit Cover <br><span class="text-green-600">Large & Extra Large</span></h2>
                    <h3 class="spec-label">Industrial Load Capacity</h3>
                    <p class="text-gray-600 text-lg leading-relaxed">
                        For heavy industrial environments and high-traffic zones, we offer Large and Extra Large polymer covers. These inspection chambers are reinforced to handle significant axial loads. The XL model provides ample space for multiple cable terminations and large busbar connections, ensuring a professional housing for complex grounding systems.
                    </p>
                    <ul class="space-y-3 font-bold text-slate-800 text-sm uppercase tracking-wider">
                        <li><i class="fas fa-check-circle text-green-500 mr-2"></i> High Load Bearing Strength (up to 5 Tons)</li>
                        <li><i class="fas fa-check-circle text-green-500 mr-2"></i> Spacious Interior for Multiple Connections</li>
                        <li><i class="fas fa-check-circle text-green-500 mr-2"></i> Anti-Slip Top Surface Design</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="product-row py-28">
            <div class="max-w-7xl mx-auto px-6 flex-row-toggle flex flex-col md:flex-row items-center gap-20" data-aos="fade-up">
                <div class="md:w-1/2">
                    <div class="img-box">
                        <img src="img/Concrete Earth Pit Cover1.png" alt="Concrete Earth Pit Cover">
                    </div>
                </div>
                <div class="md:w-1/2 space-y-6">
                    <h2 class="text-4xl font-black text-slate-900 uppercase tracking-tight">Concrete Earth Pit <br><span class="text-green-600">Cover</span></h2>
                    <h3 class="spec-label">Extreme Durability</h3>
                    <p class="text-gray-600 text-lg leading-relaxed">
                        Our Concrete Earth Pit Covers are the traditional choice for maximum structural stability. Pre-cast with high-strength reinforced concrete, these covers are virtually indestructible and ideal for areas with heavy machinery traffic, such as power plants and refineries. They offer total protection for the earth electrode against mechanical impact.
                    </p>
                    <ul class="space-y-3 font-bold text-slate-800 text-sm uppercase tracking-wider">
                        <li><i class="fas fa-check-circle text-green-500 mr-2"></i> Reinforced Steel Mesh Core</li>
                        <li><i class="fas fa-check-circle text-green-500 mr-2"></i> Highest Compressive Strength</li>
                        <li><i class="fas fa-check-circle text-green-500 mr-2"></i> Permanent Installation Solution</li>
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

<?php include 'footer.php'?>