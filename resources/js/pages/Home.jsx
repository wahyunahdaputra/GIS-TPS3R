import React, { useEffect } from 'react'; // <-- Tambahkan import 'useEffect'
import Introduction from "../components/introduction/Introduction";
import Profile from "../components/profile/Profile";
// import WorkProcess from "../components/workProcess/WorkProcess"; // (tetap di-comment)
import Portfolio from "../components/portfolio/Portfolio";
// import WorkTogether from "../components/workTogether/WorkTogether"; // (tetap di-comment)
import Blog from "../components/blog/Blog";
import Profession from "../components/profession/Profession";
// import HappyClients from "../components/happyClients/HappyClients"; // (tetap di-comment)
// import Testimonial from "../components/testimonial/Testimonial"; // (tetap di-comment)
import Contact from "../components/contact/Contact";
import Aduan from "../components/contact/Aduan";
// import "../css/index.css";

const Home = () => {

  // --- LOGIKA UNTUK MENGINGAT POSISI SCROLL ---
  
  useEffect(() => {
    
    // 1. Fungsi untuk MENYIMPAN posisi scroll
    let scrollTimer;
    
    const handleScroll = () => {
      clearTimeout(scrollTimer);
      scrollTimer = setTimeout(() => {
        // Simpan posisi Y (vertikal) ke sessionStorage
        sessionStorage.setItem('scrollPosition', window.scrollY);
      }, 100); // Simpan 100ms setelah scroll berhenti
    };

    // 2. Fungsi untuk MEMUAT posisi scroll
    const loadScrollPosition = () => {
      // Ambil posisi yang tersimpan
      const savedScrollPos = sessionStorage.getItem('scrollPosition');
      
      if (savedScrollPos) {
        // Jika ada, scroll ke posisi tersebut
        window.scrollTo(0, parseInt(savedScrollPos, 10));
      }
    };

    // Panggil 'loadScrollPosition' saat komponen pertama kali dimuat
    loadScrollPosition();

    // Tambahkan event listener untuk 'scroll'
    window.addEventListener('scroll', handleScroll);

    // 3. Cleanup: Hapus listener saat komponen di-unmount
    return () => {
      window.removeEventListener('scroll', handleScroll);
      clearTimeout(scrollTimer);
    };

  }, []); // Array kosong [] berarti efek ini hanya berjalan sekali

  // --- AKHIR LOGIKA SCROLL ---


  return (
    <div className="relative">
      <div className="introduction-profile-background">
        <div className="content">
          <Introduction />
          <Profile />
        </div>
      </div>
      {/* <div className="bg-soft-white pt-30">
        <WorkProcess />
      </div> */}
      <Portfolio />
      {/* <div className="bg-gray-900">
        <WorkTogether />
      </div> */}
      <div className="blog-background">
        <Blog />
      </div>
      {/* <div className="bg-soft-white">
        <Profession />
      </div>
      <HappyClients />
      <Testimonial /> */}
      <div className="bg-soft-white"> 
         <Aduan />
      </div>
      <Contact />
    </div>
  );
};

export default Home;