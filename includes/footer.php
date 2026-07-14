<style>
html {
  scroll-behavior: smooth;
}
</style>

<footer class="bg-blue-900 text-white mt-20">
  <div class="max-w-6xl mx-auto px-6 py-10 grid md:grid-cols-3 gap-8">

    <div>
      <h3 class="font-bold mb-2">Smoothmovelogistics</h3>
      <p class="text-sm text-blue-100">
        Clearing, forwarding, and global cargo solutions.
      </p>
    </div>

    <div>
      <h3 class="font-bold mb-2">Quick Links</h3>
      <ul class="text-sm space-y-1">
        <li><a href="/">Home</a></li>
        <li><a href="/services.php">Services</a></li>
        <li><a href="/quote.php">Quote</a></li>
      </ul>
    </div>

    <div>
      <h3 class="font-bold mb-2">Contact</h3>
      <p class="text-sm">Lagos, Nigeria</p>
      <p class="text-sm">+234 703 736 9945</p>
    </div>

  </div>

  <div class="text-center text-xs py-4 border-t border-blue-800">
    © <?php echo date("Y"); ?> Smoothmovelogistics. All rights reserved.
  </div>
</footer>

<a href="https://wa.me/2347037369945"
   class="fixed bottom-5 right-5 bg-green-500 text-white p-4 rounded-full shadow-lg
          hover:scale-110 transition"
   data-aos="fade-left">
   WA
</a>

<!--<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 700,
    once: true,
    offset: 100
  });
</script>
-->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
AOS.init({
  duration: 650,
  once: true,
  offset: 80
});
</script>

<script>
const images = document.querySelectorAll('.hero-bg');
let index = 0;

setInterval(() => {
  images[index].classList.remove('active');
  index = (index + 1) % images.length;
  images[index].classList.add('active');
}, 3000);
</script>


<script>
const section = document.getElementById('story-section');
const images = document.querySelectorAll('.story-img');
const texts = document.querySelectorAll('.story-item');

let current = 0;

window.addEventListener('scroll', () => {

  const rect = section.getBoundingClientRect();
  const windowHeight = window.innerHeight;

  // progress based on section visibility
  let progress = (windowHeight - rect.top) / (rect.height + windowHeight);

  progress = Math.max(0, Math.min(1, progress));

  const index = Math.floor(progress * images.length);

  if (index !== current && index < images.length) {

    images[current].classList.remove('active');
    texts[current].classList.remove('active');

    images[index].classList.add('active');
    texts[index].classList.add('active');

    current = index;
  }

});
</script>

</body>
</html>