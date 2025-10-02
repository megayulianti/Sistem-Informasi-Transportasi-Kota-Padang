<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css"
      rel="stylesheet" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link
      href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css"
      rel="stylesheet" />

    <link rel="stylesheet" href="style.css" />
    <title>Trans Padang</title>
  </head>
  <body>
    <nav>
      <div class="nav__header">
        <div class="nav__logo">
          <a href="#" class="logo">Trans Padang </a>
        </div>
        <div class="nav__menu__btn" id="menu-btn">
          <i class="ri-menu-line"></i>
        </div>
      </div>
      <ul class="nav__links" id="nav-links">
        <li><a href="#home">HOME</a></li>
        <li><a href="#rute">RUTE</a></li>
        <li><a href="#halte">HALTE</a></li>
      </ul>
    </nav>

    <header id="home">
      <div class="header__container">
        <div class="header__content">
          <p>Trans Padang</p>
          <h1>Where Every Bus Ride Feels Magical!</h1>
          <div class="header__btns">
          </div>
        </div>
        <div class="header__image">
          <img src="img/bus.png" alt="header" />
        </div>
      </div>
    </header>


<section class="section__container journey__container" id="halte">
  <h2 class="section__header">Daftar Halte</h2>
  <p class="section__description">
    List halte bus terbaru yang tersedia
  </p>

  <div class="table-responsive">
    <table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse: collapse;">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Halte</th>
          <th>Lokasi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($haltes as $halte)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $halte->nama_halte }}</td>
            <td>
              @if(isset($halte->lokasi['lat'], $halte->lokasi['lng']))
                <a href="https://www.google.com/maps?q={{ $halte->lokasi['lat'] }},{{ $halte->lokasi['lng'] }}"
                   target="_blank"
                   style="color:blue; text-decoration:underline;">
                   Lihat di Maps
                </a>
              @else
                -
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>



<section class="section__container journey__container" id="rute">
  <h2 class="section__header">Daftar Rute</h2>
  <p class="section__description">
    List rute perjalanan bus
  </p>

  <div class="table-responsive">
    <table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse: collapse;">
      <thead>
        <tr>
          <th>No</th>
          <th>Halte Asal</th>
          <th>Halte Tujuan</th>
          <th>Estimasi Waktu</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($rutes as $rute)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $rute->halte_asal }}</td>
            <td>{{ $rute->halte_tujuan }}</td>
            <td>{{ $rute->estimasi_waktu }} Menit</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</section>






    <footer id="contact">
      <div class="section__container footer__container">
        <div class="footer__col">
          <div class="footer__logo">
            <a href="#" class="logo">Trans Padang</a>
          </div>
          <p>
            Explore the world with ease and excitement through our all-in-one
            bus travel platform. Your journey begins here — where smooth
            planning meets unforgettable road experiences.
          </p>
          <ul class="footer__socials">
            <li>
              <a href="#!"><i class="ri-facebook-fill"></i></a>
            </li>
            <li>
              <a href="#!"><i class="ri-instagram-line"></i></a>
            </li>
            <li>
              <a href="#!"><i class="ri-youtube-line"></i></a>
            </li>
          </ul>
        </div>
        <div class="footer__col">
          <h4>Quick Links</h4>
          <ul class="footer__links">
            <li><a href="#">Home</a></li>
            <li><a href="#">Halte</a></li>
            <li><a href="#">Rute</a></li>
          </ul>
        </div>
        <div class="footer__col">
          <h4>Contact Us</h4>
          <ul class="footer__links">
            <li>
              <a href="#">
                <span><i class="ri-phone-fill"></i></span>+91 12345 67890
              </a>
            </li>
            <li>
              <a href="#">
                <span><i class="ri-record-mail-line"></i></span>
                Trans Padang
              </a>
            </li>
            <li>
              <a href="#">
                <span><i class="ri-map-pin-2-fill"></i></span> Padang, Indonesia
              </a>
            </li>
          </ul>
        </div>
        <div class="footer__col">
          <h4>Subscribe</h4>
          <form action="#!">
            <input type="text" placeholder="Enter your email" />
            <button class="btn">Subscribe</button>
          </form>
        </div>
      </div>
      <div class="footer__bar">
        Copyright © 2025 Code Mega. All rights reserved.
        <p>
          Distributed by
          <a
            class="text-white"

            target="_blank"
            >mega yulianti</a
          >
        </p>
      </div>
    </footer>

    <script src="https://unpkg.com/scrollreveal"></script>
    <script src="main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
  </body>
</html>
