<?php include 'header.php'?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>

<style>
    :root { --accent-gold: #b48c04; }
    
    .cert-container {
        transition: all 0.5s cubic-bezier(0.25, 1, 0.5, 1);
        border: 1px solid #eef2f6;
        background: #fff;
    }
    
    .cert-container:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
        border-color: var(--accent-gold);
    }
    
    .cert-frame {
        position: relative;
        overflow: hidden;
        background: #fafafa;
        aspect-ratio: 1 / 1.414; 
    }

    iframe {
        border: none;
    }
</style>

<main class="bg-gray-50 min-h-screen">

    <!-- HEADER -->
    <section class="py-24 bg-slate-900 text-white text-center">
        <div class="max-w-7xl mx-auto px-6" data-aos="fade-down">
            <span class="text-yellow-500 font-bold tracking-[0.2em] uppercase text-xs mb-4 block">
                Compliance & Excellence
            </span>

            <h1 class="text-4xl md:text-6xl font-black uppercase tracking-tight mb-6">
                Our <span class="text-yellow-500">Certifications</span>
            </h1>

            <div class="w-20 h-1 bg-yellow-500 mx-auto mb-8 rounded-full"></div>

            <p class="text-gray-400 max-w-2xl mx-auto text-lg leading-relaxed">
                We maintain strict adherence to international quality and safety benchmarks through continuous auditing and official certification.
            </p>
        </div>
    </section>

    <!-- CERTIFICATES -->
    <section class="py-20 max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">

            <!-- CERTIFICATE 1 -->
            <div class="cert-container rounded-2xl overflow-hidden shadow-sm" data-aos="fade-up">
                <div class="cert-frame p-4">
                    <iframe src="certificates/4048-QCCI 9001 SOFT COPY OF DOKSHAM POWER SOLUTIONS PRIVATE LIMITED.pdf" class="w-full h-full rounded-lg"></iframe>
                </div>
                <!-- <div class="p-6 text-center">
                    <a href="certificates/4048-QCCI 9001 SOFT COPY OF DOKSHAM POWER SOLUTIONS PRIVATE LIMITED.pdf" download class="text-yellow-500 font-semibold hover:underline">
                        Download Certificate
                    </a>
                </div> -->
            </div>

            <!-- CERTIFICATE 2 -->
            <div class="cert-container rounded-2xl overflow-hidden shadow-sm" data-aos="fade-up" data-aos-delay="100">
                <div class="cert-frame p-4">
                    <iframe src="certificates/CPRI Report GI 58mm.pdf" class="w-full h-full rounded-lg"></iframe>
                </div>
                <!-- <div class="p-6 text-center">
                    <a href="certificates/CPRI Report GI 58mm.pdf" download class="text-yellow-500 font-semibold hover:underline">
                        Download Certificate
                    </a>
                </div> -->
            </div>

            <!-- CERTIFICATE 3 -->
            <div class="cert-container rounded-2xl overflow-hidden shadow-sm" data-aos="fade-up" data-aos-delay="200">
                <div class="cert-frame p-4">
                    <iframe src="certificates/CPRI-Doksham-CBR 17mm.pdf" class="w-full h-full rounded-lg"></iframe>
                </div>
                <!-- <div class="p-6 text-center">
                    <a href="certificates/CPRI-Doksham-CBR 17mm.pdf" download class="text-yellow-500 font-semibold hover:underline">
                        Download Certificate
                    </a>
                </div> -->
            </div>

             <!-- CERTIFICATE 4 -->
            <div class="cert-container rounded-2xl overflow-hidden shadow-sm" data-aos="fade-up" data-aos-delay="200">
                <div class="cert-frame p-4">
                    <iframe src="certificates/ITS-Doksham-Leach Test.pdf" class="w-full h-full rounded-lg"></iframe>
                </div>
                <!-- <div class="p-6 text-center">
                    <a href="certificates/ITS-Doksham-Leach Test.pdf" download class="text-yellow-500 font-semibold hover:underline">
                        Download Certificate
                    </a>
                </div> -->
            </div>
             <!-- CERTIFICATE 5 -->
            <div class="cert-container rounded-2xl overflow-hidden shadow-sm" data-aos="fade-up" data-aos-delay="200">
                <div class="cert-frame p-4">
                    <iframe src="certificates/MSME Certificate.pdf" class="w-full h-full rounded-lg"></iframe>
                </div>
                <!-- <div class="p-6 text-center">
                    <a href="certificates/MSME Certificate.pdf" download class="text-yellow-500 font-semibold hover:underline">
                        Download Certificate
                    </a>
                </div> -->
            </div>
             <!-- CERTIFICATE 6 -->
            <div class="cert-container rounded-2xl overflow-hidden shadow-sm" data-aos="fade-up" data-aos-delay="200">
                <div class="cert-frame p-4">
                    <iframe src="certificates/MSME Zed Bronze Certificate.pdf" class="w-full h-full rounded-lg"></iframe>
                </div>
                <!-- <div class="p-6 text-center">
                    <a href="certificates/MSME Zed Bronze Certificate.pdf" download class="text-yellow-500 font-semibold hover:underline">
                        Download Certificate
                    </a>
                </div> -->
            </div>
             <!-- CERTIFICATE 7 -->
            <div class="cert-container rounded-2xl overflow-hidden shadow-sm" data-aos="fade-up" data-aos-delay="200">
                <div class="cert-frame p-4">
                    <iframe src="certificates/CPRI GI Electrode Certificate.pdf" class="w-full h-full rounded-lg"></iframe>
                </div>
                <!-- <div class="p-6 text-center">
                    <a href="certificates/CPRI GI Electrode Certificate.pdf" download class="text-yellow-500 font-semibold hover:underline">
                        Download Certificate
                    </a>
                </div> -->
            </div>
            <!-- CERTIFICATE 8 -->
            <div class="cert-container rounded-2xl overflow-hidden shadow-sm" data-aos="fade-up" data-aos-delay="200">
                <div class="cert-frame p-4">
                    <iframe src="certificates/ITS-Doksham-Resistivity Test.pdf" class="w-full h-full rounded-lg"></iframe>
                </div>
                <!-- <div class="p-6 text-center">
                    <a href="certificates/ITS-Doksham-Resistivity Test.pdf" download class="text-yellow-500 font-semibold hover:underline">
                        Download Certificate
                    </a>
                </div> -->
            </div>

        </div>
    </section>

    <!-- ICON SECTION -->
    <section class="py-16 border-t border-gray-200">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <p class="text-sm text-gray-500 uppercase font-bold tracking-[0.4em] mb-8">
                Accredited By Global Bodies
            </p>

            <div class="flex flex-wrap justify-center items-center gap-12 opacity-40">
                <i class="fas fa-certificate text-5xl"></i>
                <i class="fas fa-stamp text-5xl"></i>
                <i class="fas fa-award text-5xl"></i>
                <i class="fas fa-shield-check text-5xl"></i>
            </div>
        </div>
    </section>

</main>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ 
    duration: 1000, 
    once: true,
    offset: 50 
  });
</script>

<?php include 'footer.php'?>