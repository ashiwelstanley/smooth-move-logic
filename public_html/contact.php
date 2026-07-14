<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<section class="pt-28 max-w-3xl mx-auto px-6">

  <h1 class="text-4xl font-bold mb-6">Contact Us</h1>

  <form class="space-y-4" action="/forms/quote-handler.php" method="POST">

    <input type="text" name="name" placeholder="Name"
      class="w-full p-3 border rounded">

    <input type="email" name="email" placeholder="Email"
      class="w-full p-3 border rounded">

    <textarea name="message" placeholder="Message"
      class="w-full p-3 border rounded"></textarea>

    <button class="bg-blue-600 text-white px-6 py-3 rounded">
      Send Message
    </button>

  </form>

</section>

<?php include 'includes/footer.php'; ?>