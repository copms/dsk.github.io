<?php include 'header.php'?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>

<style>
    :root { --primary-gold: #b48c04; }
    
    /* Smooth transition for card lift effect */
    .blog-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .blog-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    /* Zoom effect on the image when hovering the card */
    .blog-card:hover .blog-img {
        transform: scale(1.1);
    }
    
    /* Custom tag styling */
    .read-more-tag {
        background-color: var(--primary-gold);
        backdrop-filter: blur(4px);
    }
</style>

<main class="bg-gray-50 min-h-screen">

    <section class="bg-slate-900 py-24 text-white text-center">
        <div class="max-w-7xl mx-auto px-6" data-aos="fade-down">
            <span class="text-yellow-500 font-bold tracking-widest uppercase text-sm mb-3 block">Insights & Updates</span>
            <h1 class="text-4xl md:text-6xl font-black uppercase tracking-tighter mb-4">
                Our Latest <span class="text-yellow-500">Blogs</span>
            </h1>
            <p class="text-gray-400 max-w-2xl mx-auto text-lg">
                Explore professional articles on lightning protection, high-quality earthing accessories, and the latest industrial engineering trends.
            </p>
        </div>
    </section>

    <section class="py-20 max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

            <div class="blog-card bg-white rounded-3xl overflow-hidden border border-gray-100 group shadow-sm" data-aos="fade-up">
                <div class="relative overflow-hidden h-64">
                    <a href="blog-detail.php" class="read-more-tag absolute top-5 left-5 z-10 text-white text-[10px] font-black uppercase px-5 py-2 rounded-lg tracking-widest hover:bg-slate-800 transition-colors">
                        Read More <i class="fas fa-arrow-right ml-2 text-[8px]"></i>
                    </a>
                    <img src="blog1.jpg" alt="Lightning Safety" class="blog-img w-full h-full object-cover transition-transform duration-700">
                </div>
                <div class="p-8">
                    <h3 class="text-2xl font-extrabold text-slate-800 leading-tight group-hover:text-yellow-600 transition-colors">
                        Advanced Lightning Protection Techniques for 2026
                    </h3>
                </div>
            </div>

            <div class="blog-card bg-white rounded-3xl overflow-hidden border border-gray-100 group shadow-sm" data-aos="fade-up" data-aos-delay="100">
                <div class="relative overflow-hidden h-64">
                    <a href="blog-detail.php" class="read-more-tag absolute top-5 left-5 z-10 text-white text-[10px] font-black uppercase px-5 py-2 rounded-lg tracking-widest hover:bg-slate-800 transition-colors">
                        Read More <i class="fas fa-arrow-right ml-2 text-[8px]"></i>
                    </a>
                    <img src="blog2.jpg" alt="Earthing Components" class="blog-img w-full h-full object-cover transition-transform duration-700">
                </div>
                <div class="p-8">
                    <h3 class="text-2xl font-extrabold text-slate-800 leading-tight group-hover:text-yellow-600 transition-colors">
                        Why High-Purity Copper is Essential for Earthing Bus Bars
                    </h3>
                </div>
            </div>

            <div class="blog-card bg-white rounded-3xl overflow-hidden border border-gray-100 group shadow-sm" data-aos="fade-up" data-aos-delay="200">
                <div class="relative overflow-hidden h-64">
                    <a href="blog-detail.php" class="read-more-tag absolute top-5 left-5 z-10 text-white text-[10px] font-black uppercase px-5 py-2 rounded-lg tracking-widest hover:bg-slate-800 transition-colors">
                        Read More <i class="fas fa-arrow-right ml-2 text-[8px]"></i>
                    </a>
                    <img src="blog3.jpg" alt="Maintenance" class="blog-img w-full h-full object-cover transition-transform duration-700">
                </div>
                <div class="p-8">
                    <h3 class="text-2xl font-extrabold text-slate-800 leading-tight group-hover:text-yellow-600 transition-colors">
                        Maintenance Checklist for Industrial Grounding Systems
                    </h3>
                </div>
            </div>

            <div class="blog-card bg-white rounded-3xl overflow-hidden border border-gray-100 group shadow-sm" data-aos="fade-up">
                <div class="relative overflow-hidden h-64">
                    <a href="blog-detail.php" class="read-more-tag absolute top-5 left-5 z-10 text-white text-[10px] font-black uppercase px-5 py-2 rounded-lg tracking-widest hover:bg-slate-800 transition-colors">
                        Read More <i class="fas fa-arrow-right ml-2 text-[8px]"></i>
                    </a>
                    <img src="blog4.jpg" alt="Safety Standards" class="blog-img w-full h-full object-cover transition-transform duration-700">
                </div>
                <div class="p-8">
                    <h3 class="text-2xl font-extrabold text-slate-800 leading-tight group-hover:text-yellow-600 transition-colors">
                        Understanding International Safety Standards for Lightning Rods
                    </h3>
                </div>
            </div>

        </div>
    </section>

</main>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ 
    duration: 800, 
    once: true,
    offset: 100 
  });
</script>

<?php include 'footer.php'?>