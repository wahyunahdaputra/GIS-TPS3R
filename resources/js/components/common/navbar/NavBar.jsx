import { useEffect, useState } from "react";
import logo from "../../../assets/logo-tps.png";
import { Link } from "react-scroll";
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faUser } from '@fortawesome/free-solid-svg-icons';

// navItems (menu utama)
const navItems = [
  { id: 1, name: "Beranda", url: "introduction" },
  { id: 2, name: "Tentang", url: "profile" },
  { id: 3, name: "Peta", url: "peta" },
  { id: 4, name: "Daftar Warga", url: "data-warga" },
  { id: 5, name: "Daftar Layanan", url: "contact" },
];

const handleMenuClick = () => {
  if (document.activeElement instanceof HTMLElement) {
    document.activeElement.blur();
  }
};

// --- 1. INI MENU UNTUK DESKTOP ---
// (Menggunakan style rounded-lg horizontal Anda)
const desktopMenu = navItems.map((item) => (
  <li key={item.id} onMouseDown={(e) => e.preventDefault()}>
    <Link
      onClick={handleMenuClick}
      to={item.url.toLowerCase()}
      smooth={true}
      duration={1000}
      spy={true}
      offset={-140}
      activeStyle={{
        backgroundColor: "#22c55e",
        color: "white",
      }}
      className={`text-gray-700 hover:bg-green-400 hover:text-white px-5 py-3 mx-1 rounded-lg transition-colors cursor-pointer`}
    >
      {item.name}
    </Link>
  </li>
));

// --- 2. INI MENU BARU UNTUK MOBILE ---
// (Menggunakan style default DaisyUI agar full-width)
const mobileMenu = navItems.map((item) => (
  <li key={item.id} onMouseDown={(e) => e.preventDefault()}>
    <Link
      onClick={handleMenuClick}
      to={item.url.toLowerCase()}
      smooth={true}
      duration={1000}
      spy={true}
      offset={-140}
      activeStyle={{
        backgroundColor: "#22c55e",
        color: "white",
      }}
      // Hapus 'px-5', 'mx-1', 'rounded-lg' agar menjadi full-width
      className={`pl-4 rounded-lg hover:bg-green-400 hover:text-white`}
    >
      {item.name}
    </Link>
  </li>
));

const NavBar = () => {
  const [position, setPosition] = useState(0);

  useEffect(() => {
    const handleScroll = () => {
      setPosition(window.scrollY);
    };
    window.addEventListener("scroll", handleScroll);
    return () => {
      window.removeEventListener("scroll", handleScroll);
    };
  }, []);

  return (
    <div
      className={`sticky top-0 ${
        position > 50
          ? "bg-soft-white border-b border-gray-300"
          : "bg-white border-white"
      } z-50 transition-all duration-1000`}
    >
      <div className="navbar flex justify-between items-center mx-auto content">
        
        {/* === BAGIAN KIRI: LOGO === */}
        <Link
          href="#introduction"
          to={`introduction`}
          smooth={true}
          duration={900}
          className="flex items-center border-0"
        >
          <img src={logo} className="h-20 sm:h-14 rounded-2xl" alt="logo" />
        </Link>

        {/* === BAGIAN KANAN: MENU & TOMBOL === */}
        <div className="flex items-center">
          
          {/* 1. Menu Desktop (Gunakan 'desktopMenu') */}
          <ul className="hidden lg:flex menu menu-horizontal text-[16px] font-medium md:shrink-0">
            {desktopMenu}
          </ul>

          {/* 2. Tombol Admin Login (Desktop) */}
          <p className="hidden lg:inline-flex ml-2"> 
            <a
              className="btn btn-sm xs:btn-md sm:btn-lg rounded-lg text-[16px] bg-green-400 hover:bg-green-600 text-white border-0"
              href="/admin/login"
            >
              Admin Login
              <FontAwesomeIcon icon={faUser} />
            </a>
          </p>

          {/* 3. Hamburger Menu (Mobile) */}
          <div className="dropdown dropdown-end lg:hidden"> 
            <div tabIndex={0} role="button" className="btn btn-ghost">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                className="h-5 w-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  strokeWidth="2"
                  d="M4 6h16M4 12h8m-8 6h16"
                />
              </svg>
            </div>

            <div 
              tabIndex={0}
              className={`dropdown-content rounded-box z-1 mt-3 w-lvw p-2 shadow bg-white`}
            >
              {/* Menu <ul> (Gunakan 'mobileMenu') */}
              <ul className="pl-4 menu font-medium flex-nowrap text-black w-full">
                {mobileMenu}
              </ul>
              
              {/* --- PERBAIKAN TOMBOL --- */}
              {/* 'p-2' (padding) dan 'pl-4' (padding kiri) memberi jarak */}
              <div className="p-2 pl-4"> 
                <a
                  href="/admin/login"
                  className="btn btn-sm rounded-lg text-sm bg-green-400 hover:bg-green-600 text-white border-0 inline-flex items-center" 
                >
                  Admin Login
                  <FontAwesomeIcon icon={faUser} className="ml-2"/>
                </a>
              </div>
              {/* --- AKHIR PERBAIKAN --- */}
            </div>
          </div>
        </div>
        {/* --- Akhir Bagian Kanan --- */}

      </div>
    </div>
  );
};

export default NavBar;