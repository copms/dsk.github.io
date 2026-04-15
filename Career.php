<?php include 'header.php'?>

<body class="bg-gray-100">

<!-- HERO -->
<section class="bg-blue-900 text-white py-16 text-center">
    <h1 class="text-5xl font-bold">Join Our Team</h1>
    <p class="mt-4 text-lg">Build your future with us 🚀</p>
</section>

<!-- FORM -->
<section class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-lg -mt-10">

    <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">
        Apply for Job
    </h2>

    <form id="careerForm" class="space-y-5">

        <input type="text" id="c_name" placeholder="Full Name"
            class="w-full p-3 border rounded-lg" required>

        <input type="email" id="c_email" placeholder="Email Address"
            class="w-full p-3 border rounded-lg" required>

        <input type="tel" id="c_phone" placeholder="Phone Number"
            class="w-full p-3 border rounded-lg" required>

        <input type="text" id="c_position" placeholder="Position Applying For"
            class="w-full p-3 border rounded-lg" required>

        <textarea id="c_message" placeholder="Your Message"
            class="w-full p-3 border rounded-lg"></textarea>

        <!-- Resume Upload -->
        <div>
            <label class="block mb-2 font-semibold">Upload Resume</label>
            <input type="file" id="c_resume"
                class="w-full p-2 border rounded-lg">
        </div>

        <button type="submit"
            class="w-full bg-blue-900 text-white py-3 rounded-lg font-bold hover:bg-blue-700">
            Apply Now
        </button>

    </form>

</section>

<script>
document.getElementById("careerForm").addEventListener("submit", function(e) {
    e.preventDefault();

    let name = document.getElementById("c_name").value;
    let email = document.getElementById("c_email").value;
    let phone = document.getElementById("c_phone").value;
    let position = document.getElementById("c_position").value;
    let message = document.getElementById("c_message").value;

    let whatsappNumber = "917874788800";

    let text = `Job Application:%0A
Name: ${name}%0A
Email: ${email}%0A
Phone: ${phone}%0A
Position: ${position}%0A
Message: ${message}`;

    let url = `https://wa.me/${whatsappNumber}?text=${text}`;

    window.open(url, "_blank");

    alert("Your details have been sent on WhatsApp!");
});
</script>

<?php include 'footer.php'?>