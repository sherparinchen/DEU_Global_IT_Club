<?php include 'header.php'; ?>

<style>
  /* =====================================
       ABOUT PAGE BLUE THEME + MODERN UI
     ===================================== */

  :root {
    --blue-dark: #0a1e3f;
    --blue-mid: #1d4e89;
    --blue-light: #4fa3ff;
    --blue-soft: #e5f1ff;
  }

  .about-card {
    background: #ffffff;
    border: none;
    border-radius: 18px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.12);
    padding: 35px;
    animation: fadeIn 0.6s ease;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .about-title {
    font-weight: 800;
    color: var(--blue-dark);
    margin-bottom: 25px;
    border-left: 5px solid var(--blue-light);
    padding-left: 12px;
  }

  .about-text {
    font-size: 1.05rem;
    color: #333;
    line-height: 1.7;
    margin-bottom: 20px;
  }

  .about-img {
    width: 100%;
    max-width: 550px;
    border-radius: 14px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.18);
    margin-bottom: 25px;
    transition: 0.3s ease;
  }

  .about-img:hover {
    transform: scale(1.02);
  }

  @media (max-width: 576px) {
    .about-card {
      padding: 25px;
    }
  }
</style>


<div class="about-card my-4">

  <h3 class="about-title">About Us</h3>

  <div class="text-center">
    <img src="assets/images/global_it.webp" alt="DEU Global IT Club" class="about-img">
  </div>

  <p class="about-text">
    DEU Global IT Club is a vibrant and diverse student community dedicated to empowering individuals who are passionate 
    about technology. Since our founding, we have aimed to create a collaborative environment where developers, designers, 
    innovators, and tech enthusiasts can come together to learn, build, and grow.
  </p>

  <p class="about-text">
    Our mission is to inspire students to explore software development, cybersecurity, data science, artificial intelligence, 
    UI/UX design, and many other areas of technology. We regularly organize workshops, seminars, coding challenges, tech talks, 
    community projects, and events with industry professionals.
  </p>

  <p class="about-text">
    Whether you are an experienced programmer or just beginning your tech journey, our club offers resources, mentorship, 
    and a supportive network to help you achieve your goals. We value creativity, inclusivity, and continuous learning—qualities 
    that prepare students for real-world opportunities in the global tech landscape.
  </p>

  <p class="about-text">
    Join us and become part of a community that fosters innovation, encourages leadership, and pushes the boundaries of technology. 
    Together, we build, create, and shape the future.
  </p>

</div>

<?php include 'footer.php'; ?>
