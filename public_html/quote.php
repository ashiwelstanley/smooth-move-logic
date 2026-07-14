<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<section class="pt-28 max-w-3xl mx-auto px-6">

<h1 class="text-4xl font-bold mb-6" data-aos="fade-up">Request a Quote</h1>

<form action="/forms/quote-handler.php"
      method="POST"
      class="space-y-4"
      data-aos="fade-up">

  <input name="name" placeholder="Full Name"
    class="w-full p-3 border rounded hover:shadow transition">

  <input name="cargo" placeholder="Cargo Type"
    class="w-full p-3 border rounded hover:shadow transition">

  <input name="destination" placeholder="Destination"
    class="w-full p-3 border rounded hover:shadow transition">

  <textarea name="message" placeholder="Details"
    class="w-full p-3 border rounded hover:shadow transition"></textarea>

  <button class="bg-primary text-white px-6 py-3 rounded-lg hover:scale-105 transition">
    Submit Request
  </button>

</form>


<?php if(isset($_GET['success'])): ?>
<div class="p-4 bg-green-100 text-green-700 rounded">
    Request sent successfully. We will contact you shortly.
</div>

<!-- WHATSAPP FALLBACK -->
<div class="mt-6 text-center" data-aos="fade-up">
  <p class="text-sm text-muted">Prefer WhatsApp?</p>

<a href="https://wa.me/2347037369945"
   class="block mt-4 text-center bg-green-500 text-white py-3 rounded">
   Send via WhatsApp instead
</a>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>