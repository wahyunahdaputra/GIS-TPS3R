import React from "react";
import { faBullhorn, faCamera, faShieldHalved } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/react-fontawesome";
import AduanForm from "./AduanForm"; 

const infoData = [
  {
    icon: faBullhorn,
    title: "Layanan Pengaduan",
    description: "Laporkan masalah sampah di lingkungan Anda.",
  },
  {
    icon: faCamera,
    title: "Bukti Real-time",
    description: "Sertakan foto langsung dari lokasi kejadian.",
  },
  {
    icon: faShieldHalved,
    title: "Respon Cepat",
    description: "Laporan langsung masuk ke sistem admin.",
  },
];

const InfoItem = ({ item }) => (
  <div className="flex items-start gap-4 mb-6">
    {/* UBAH: bg-red-100 text-red-500 MENJADI bg-green-100 text-green-500 */}
    <div className="w-12 h-12 flex items-center justify-center rounded-full bg-green-100 text-green-500 shrink-0">
      <FontAwesomeIcon icon={item.icon} className="text-xl" />
    </div>
    <div>
      <h4 className="font-semibold text-[#132238] text-lg">{item.title}</h4>
      <p className="text-sm text-gray-500">{item.description}</p>
    </div>
  </div>
);

const Aduan = () => {
  return (
    // Background section tetap mengikuti parent di Home.jsx (bg-soft-white)
    <div className="relative z-10 px-2 my-20 pt-20 pb-20" id="pengaduan">
      <div
        // UBAH: border-red-500 MENJADI border-green-500
        className="content p-4 md:p-10 lg:p-22 bg-white rounded-2xl shadow-[0px_0px_90px_9px_rgba(0,_0,_0,_0.1)]  border-t-4 border-green-500"
      >
        <div className="flex flex-col lg:flex-row justify-between gap-10">
          
          {/* Bagian Kiri: Info */}
          <div className="lg:w-5/12">
            <div>
              <p className="text-[35px] font-semibold text-[#132238] leading-tight">
                {/* UBAH: text-red-500 MENJADI text-green-500 */}
                Layanan Pengaduan Warga
              </p>
              <p className="text-md md:text-lg pt-4 font-normal text-gray-500 mb-8">
                Sampah anda bau dan tertumpuk atau keterlambatan penjemputan? 
                Laporkan segera melalui formulir ini. Petugas kami akan segera menindaklanjuti.
              </p>
            </div>
            
            <div className="hidden lg:block mt-8">
              {infoData.map((item, index) => (
                <InfoItem item={item} key={index} />
              ))}
            </div>
          </div>

          {/* Bagian Kanan: Form */}
          <div className="lg:w-6/12 w-full">
            <div className="bg-gray-50 p-6 md:p-8 rounded-2xl border border-gray-100">
                <p className="text-2xl font-semibold text-[#132238] mb-2">
                  Formulir Aduan
                </p>
                <AduanForm />
            </div>
            
            <div className="lg:hidden mt-10">
               {infoData.map((item, index) => (
                <InfoItem item={item} key={index} />
              ))}
            </div>
          </div>

        </div>
      </div>
    </div>
  );
};

export default Aduan;