import React, { useState, useEffect } from 'react';
import person from "../../assets/images/beranda.png";
import "./introduction.css";
import InformationSummary from "./InformationSummary";

// 1. Kita kembalikan data statis ini sebagai data awal
const initialSummaryData = [
  {
    id: 1,
    title: "Jumlah Pelanggan",
    description: "447", // Data awal
  },
  {
    id: 2,
    title: "Angkutan Harian",
    description: "70%", // Data awal
  },
  {
    id: 3,
    title: "Jumlah Armada",
    description: "1", // Data awal
  },
];

const Introduction = () => {
  // 2. Masukkan data awal tadi ke useState
  const [informationSummaryData, setInformationSummaryData] = useState(initialSummaryData);

  // 3. useEffect tetap berjalan untuk mengambil data baru
  useEffect(() => {
    // Ganti URL ini dengan URL API Laravel Anda
    const apiUrl = 'http://localhost:8000/api/dashboard-summary'; 

    fetch(apiUrl)
      .then((response) => response.json())
      .then((data) => {
        // Data di state akan diperbarui dengan data baru dari API
        setInformationSummaryData(data); 
      })
      .catch((error) => {
        console.error('Error fetching summary data:', error);
        // Jika fetch gagal, komponen akan tetap menampilkan data awal
      });
  }, []); // Array kosong [] berarti useEffect ini hanya berjalan sekali

  return (
    <div
      className="flex max-lg:flex-col items-center justify-center gap-10 md:gap-20 pt-10 lg:pt-20 lg:mb-20 px-4"
      id="introduction"
    >
      <div
        className={`max-w-134 w-full h-full max-lg:mx-auto aspect-[536/636] relative`}
      >
        <img
          className={`shadow-2xl shadow-gray-200 w-full h-full absolute bottom-0 object-cover bg-white rounded-3xl`}
          src={person}
          alt="person"
        />
      </div>
      <div className="w-full flex flex-col justify-between max-lg:text-center">
        <div className="pt-13 me-31.5 w-full lg:w-auto transition-all duration-500">
            <h1 className="text-4xl sm:text-5xl xl:text-6xl font-bold text-gray-800">
                GO 3R KAMBU
            </h1>
          <p className="text-xs xxs:text-lg lg:text-[18px] my-6 text-justify">
            GO 3R KAMBU merupakan platform berbasis WebGIS yang dikembangkan untuk mendukung pengelolaan sampah secara optimal di wilayah TPS 3R Kambu, khususnya di Perumahan Dosen Universitas Halu Oleo (UHO). 
            Website ini mengusung konsep Reduce-Reuse-Recycle (3R) dengan memanfaatkan teknologi pemetaan digital.
          </p>
          <p className="text-xs xxs:text-lg lg:text-[18px] my-6 text-justify">
            Yuk pantau status sampah rumahmu. sudah diangkut atau belum? Semua bisa dicek dengan mudah di GO 3R KAMBU!
          </p>
          <p className="text-center lg:text-start">
            <a
              className="btn=primary bg-green-500 hover:bg-green-600 text-white font-semibold py-3 px-6 inline-flex items-center gap-2 rounded-lg"
              href="#peta"
            >
              Cek Status Sampah
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={2} stroke="currentColor" className="w-5 h-5">
                  <path strokeLinecap="round" strokeLinejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
              </svg>
            </a>
          </p>
        </div>
        <div className="mx-auto lg:mx-0 relative">
          <div className="grid max-xxs:grid-flow-col grid-cols-3 w-fit mt-10 gap-1">
            
            {/* 4. Tidak perlu 'isLoading', langsung map data dari state */}
            {informationSummaryData.map((item) => (
              <InformationSummary key={item.id} item={item} />
            ))}

          </div>
        </div>
      </div>
    </div>
  );
};

export default Introduction;