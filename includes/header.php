<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Global Logistics & Clearing Services</title>
<link rel="icon" type="image/svg+xml" href="/assets/images/favicon.svg">

<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  theme: {
    extend: {
      colors: {
        primary: '#0B2A6F',      // deep logistics blue
        accent: '#F97316',       // trust orange (CTA)
        dark: '#0F172A',
        muted: '#64748B'
      },
      fontFamily: {
        sans: ['Inter', 'system-ui']
      }
    }
  }
}
</script>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
html {
  scroll-behavior: smooth;
}

/* subtle hover lift */
.hover-lift {
  transition: all 0.25s ease;
}
.hover-lift:hover {
  transform: translateY(-4px);
}

.hero-bg {
  position: absolute;
  width: 100%;
  height: 100%;
  object-fit: cover;
  opacity: 0;
  transition: opacity 1s ease-in-out;
}

.hero-bg.active {
  opacity: 1;
}

/* IMAGE */
.story-img {
  position: absolute;
  width: 100%;
  height: 100%;
  object-fit: cover;

  opacity: 0;
  transform: scale(1.08);

  transition: opacity 0.8s ease, transform 1.2s ease;
}

.story-img.active {
  opacity: 1;
  transform: scale(1);
}

/* TEXT */
.story-item {
  opacity: 0;
  transform: translateY(20px);
  transition: all 0.6s ease;
  position: absolute;
}

.story-item.active {
  opacity: 1;
  transform: translateY(0);
  position: relative;
}
</style>

</head>
<body class="bg-white text-slate-800 font-sans">