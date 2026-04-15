<?php include 'header.php'?>


<style>
    :root { --brand-blue: #1e3a8a; --brand-gold: #b48c04; }
    .contact-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid #e2e8f0;
    }
    .input-field {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        outline: none;
        transition: all 0.3s ease;
    }
    .input-field:focus {
        border-color: var(--brand-blue);
        box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
    }
</style>

<main class="bg-gray-50 min-h-screen font-sans">

    <!-- HERO -->
    <section class="bg-slate-900 py-20 text-white text-center">
        <div class="max-w-7xl mx-auto px-6" data-aos="fade-down">
            <h1 class="text-4xl md:text-6xl font-black uppercase tracking-tight mb-4">
                Get In <span class="text-blue-400">Touch</span>
            </h1>
            <p class="text-gray-400 max-w-2xl mx-auto text-lg">
                Have a project in mind? Fill out the form below to contact our team directly via WhatsApp for a quick consultation.
            </p>
        </div>
    </section>

    <!-- FORM -->
    <section class="py-20 max-w-4xl mx-auto px-6 -mt-12">
        <div class="contact-card p-8 md:p-12 rounded-3xl shadow-2xl" data-aos="fade-up">
            
            <form id="waFormProX" class="space-y-6">

                <!-- NAME + PHONE -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">
                            Full Name
                        </label>
                        <input type="text" id="user_name_x1" placeholder="Enter your name" class="input-field" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">
                            Phone Number
                        </label>
                        <input type="tel" id="user_phone_x2" placeholder="Enter your mobile number" class="input-field" required>
                    </div>
                </div>

                <!-- EMAIL + PRODUCT -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">
                            Email Address
                        </label>
                        <input type="email" id="user_email_x3" placeholder="Enter your email" class="input-field" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">
                            Select Product/Service
                        </label>
                        <select id="user_product_x4" class="input-field cursor-pointer" required>
                            <option value="">Choose an option</option>
                            <option value="Earthing Accessories">Earthing Accessories</option>
                            <option value="Copper Bonded Earth Rod">Copper Bonded Earth Rod</option>
                            <option value="Earthing Electrode">Earthing Electrode</option>
                            <option value="Lightning Arrester">Lightning Arrester</option>
                            <option value="Earthing Strip & Plates">Earthing Strip And Earthing Plates</option>
                            <option value="General Query">General Query</option>
                        </select>
                    </div>
                </div>

                <!-- MESSAGE -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">
                        Requirement Details
                    </label>
                    <textarea id="user_msg_x5" rows="4"
                        placeholder="Describe your requirement in detail..."
                        class="input-field" required></textarea>
                </div>

                <!-- BUTTON -->
                <button type="button" onclick="sendToWhatsAppPro()"
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-black py-4 rounded-xl transition-all shadow-lg flex items-center justify-center gap-3 text-lg uppercase tracking-widest">
                    <i class="fab fa-whatsapp text-2xl"></i> Submit via WhatsApp
                </button>

            </form>
        </div>

        <!-- CONTACT INFO -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-16 text-center">
            <div data-aos="fade-up" data-aos-delay="100">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h4 class="font-bold text-slate-800">Call Us</h4>
                <p class="text-gray-500">+91 7874788800</p>
            </div>

            <div data-aos="fade-up" data-aos-delay="200">
                <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-envelope"></i>
                </div>
                <h4 class="font-bold text-slate-800">Email Us</h4>
                <p class="text-gray-500">admin@dokshampower.co.in</p>
            </div>

            <div data-aos="fade-up" data-aos-delay="300">
                <div class="w-12 h-12 bg-yellow-100 text-yellow-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h4 class="font-bold text-slate-800">Visit Us</h4>
                <p class="text-gray-500">Jaipur, India</p>
            </div>
        </div>
    </section>

</main>

<!-- ✅ WHATSAPP SCRIPT (FIXED) -->
<script>
function sendToWhatsAppPro() {

    const name = document.getElementById('user_name_x1').value.trim();
    const phone = document.getElementById('user_phone_x2').value.trim();
    const email = document.getElementById('user_email_x3').value.trim();
    const product = document.getElementById('user_product_x4').value;
    const message = document.getElementById('user_msg_x5').value.trim();

    if (!name || !phone || !email || !product || !message) {
        alert("Please fill all fields!");
        return;
    }

    // 👉 IMPORTANT: Apna number yaha daalo
    const whatsappNumber = "917874788800"; 

    const finalMessage = encodeURIComponent(
        `🔔 New Inquiry\n\n` +
        `👤 Name: ${name}\n` +
        `📞 Phone: ${phone}\n` +
        `📧 Email: ${email}\n` +
        `🛠 Service: ${product}\n\n` +
        `💬 Message: ${message}`
    );

    const url = `https://wa.me/${whatsappNumber}?text=${finalMessage}`;
    window.open(url, '_blank');

    // optional reset
    document.getElementById("waFormProX").reset();
}
</script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ duration: 1000, once: true });
</script>

<?php include 'footer.php'?>