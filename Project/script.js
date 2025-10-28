
// Mengambil elemen yang kita butuhkan

const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.ul-navbar');

// Menambahkan 'event listener' 'click' pada hamburger
hamburger.addEventListener('click', () => {
    // Toggle (tambah/hapus) class 'active' pada hamburger
    hamburger.classList.toggle('active');
    
    // Toggle (tambah/hapus) class 'active' pada navMenu
    navMenu.classList.toggle('active');
});
// --- Inisialisasi Slider Trip Populer ---

const tripSlider = new Swiper('.trip-slider', {
    // Opsi
    loop: true, // Membuat slider bisa berputar terus
    slidesPerView: 2, // Tampilkan 1 slide utama
    spaceBetween: 20, // Jarak antar slide
    grabCursor: true, // Ubah kursor jadi 'menggenggam' saat hover
  
    // Pagination (titik-titik di bawah)
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
  
    // Navigation (tombol panah)
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    
    // Pengaturan Responsif (SANGAT PENTING untuk card)
    breakpoints: {
      // Jika lebar layar 768px atau lebih
      768: {
        slidesPerView: 2, // Tampilkan 2 card
        spaceBetween: 30
      },
      // Jika lebar layar 1024px atau lebih
      1024: {
        slidesPerView: 3, // Anda bisa ubah jadi 3 jika muat
        spaceBetween: 30
      }
    }
  });