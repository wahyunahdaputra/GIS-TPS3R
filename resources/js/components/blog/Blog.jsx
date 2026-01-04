import React, { useState, useEffect } from 'react';
// import "./blog.css"; 

const Blog = () => {
  // --- STATE ---
  const [daftarWarga, setDaftarWarga] = useState([]);
  const [isLoading, setIsLoading] = useState(true);
  const [currentPage, setCurrentPage] = useState(1);
  const [itemsPerPage, setItemsPerPage] = useState(10);
  const [searchQuery, setSearchQuery] = useState("");

  // --- LOGIKA PENGAMBILAN DATA ---
  const fetchDataWarga = async () => {
    setIsLoading(true);
    try {
      const response = await fetch('/api/warga'); 
      const data = await response.json();
      setDaftarWarga(data); 
    } catch (error) {
      console.error("Gagal mengambil data warga:", error);
    } finally {
      setIsLoading(false);
    }
  };

  useEffect(() => {
    fetchDataWarga();
  }, []);

  // --- HANDLER & LOGIKA FILTER ---
  const handleSearchChange = (e) => {
    setSearchQuery(e.target.value);
    setCurrentPage(1); 
  };

  const filteredWarga = daftarWarga.filter(warga =>
    (warga.nama_warga || "").toLowerCase().includes(searchQuery.toLowerCase()) ||
    (warga.alamat || "").toLowerCase().includes(searchQuery.toLowerCase())
  );

  // --- LOGIKA PAGINATION ---
  const totalPages = Math.ceil(filteredWarga.length / itemsPerPage);
  const indexOfLastItem = currentPage * itemsPerPage;
  const indexOfFirstItem = indexOfLastItem - itemsPerPage;
  const currentItems = filteredWarga.slice(indexOfFirstItem, indexOfLastItem);

  // Handler Navigasi
  const handleNext = () => {
    setCurrentPage((prev) => Math.min(prev + 1, totalPages));
  };
  const handlePrev = () => {
    setCurrentPage((prev) => Math.max(prev - 1, 1));
  };
  const handleEntriesChange = (e) => {
    setItemsPerPage(Number(e.target.value));
    setCurrentPage(1); 
  };
  const paginate = (pageNumber) => {
    setCurrentPage(pageNumber);
  };
  
  // --- FUNGSI HELPER PAGINATION (1, 2, ..., Akhir) ---
  const getPageNumbers = () => {
    const pages = [];
    
    // Jika total halaman 4 atau kurang (misal: 1, 2, 3, 4), tampilkan semua
    if (totalPages <= 4) { 
      for (let i = 1; i <= totalPages; i++) {
        pages.push(i);
      }
    } else {
      // Jika total halaman 5 atau lebih, tampilkan format [1, 2, ..., 45]
      pages.push(1);
      pages.push(2);
      pages.push('...');
      pages.push(totalPages);
    }
    return pages;
  };

  // --- TAMPILAN (RENDER) ---
  
  // Tampilan loading
  if (isLoading) {
    return (
      <div className="content py-25 px-2 relative" id="data-warga-loading">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center py-40">
          <div className="flex flex-col justify-center items-center">
            <div 
              className="w-12 h-12 rounded-full animate-spin
                        border-4 border-solid border-green-500 border-t-transparent"
            ></div>
            <p className="text-lg text-gray-600 mt-4">Memuat data warga...</p>
          </div>
        </div>
      </div>
    );
  }

  // Tampilan utama
  return (
    <div className="content py-25 px-2 relative" id="data-warga">
      
      {/* ... (Judul tidak berubah) ... */}
      <div className="max-w-135 text-center mx-auto pb-17.5">
        <h2 className="text-4xl font-bold text-gray-800">Daftar Data Warga</h2>
        <div className="w-24 h-1 bg-green-500 mx-auto mt-6 mb-4"></div>
        <p className="font-normal text-[16px] max-sm:text-[14px] pt-2 text-gray-500">
          Berikut adalah daftar lengkap warga yang berpartisipasi dalam program pengelolaan sampah TPS 3R.
        </p>
      </div>

      {/* Kontainer untuk tabel */}
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {/* ... (Kontrol Tabel tidak berubah) ... */}
        <div className="flex flex-col sm:flex-row justify-between items-center mb-4">
          <div className="flex items-center space-x-2 mb-2 sm:mb-0">
            <label htmlFor="entries" className="text-sm text-gray-600">Tampilkan</label>
            <select 
              id="entries" 
              name="entries" 
              className="border border-gray-300 rounded px-2 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500"
              value={itemsPerPage} 
              onChange={handleEntriesChange} 
            >
              <option value="10">10</option>
              <option value="25">25</option>
              <option value="50">50</option>
            </select>
            <span className="text-sm text-gray-600">entri</span>
          </div>
          <div className="flex items-center space-x-2">
            <label htmlFor="search" className="text-sm text-gray-600">Pencarian:</label>
            <input
              type="text"
              id="search"
              name="search"
              className="border border-gray-300 rounded px-2 py-1 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500"
              placeholder="Cari nama atau blok..."
              value={searchQuery} 
              onChange={handleSearchChange} 
            />
          </div>
        </div>

        {/* ... (Tabel Data tidak berubah) ... */}
        <div className="w-full overflow-x-auto bg-white shadow-md rounded-lg border border-gray-200">
          <table className="min-w-full w-full divide-y divide-gray-200">
            <thead className="bg-gray-50">
              <tr>
                <th scope="col" className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No.</th>
                <th scope="col" className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Warga</th>
                <th scope="col" className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat (Blok)</th>
                <th scope="col" className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">RW</th>
              </tr>
            </thead>
            <tbody className="bg-white divide-y divide-gray-200">
              {currentItems.length > 0 ? (
                currentItems.map((warga, index) => (
                  <tr key={warga.id} className="hover:bg-gray-50">
                    <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{indexOfFirstItem + index + 1}</td>
                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{warga.nama_warga}</td>
                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{warga.alamat}</td>
                    <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{warga.rw}</td>
                  </tr>
                ))
              ) : (
                <tr>
                  <td colSpan="4" className="px-6 py-4 text-center text-sm text-gray-500">
                    {searchQuery ? "Data tidak ditemukan." : "Tidak ada data untuk ditampilkan."}
                  </td>
                </tr>
              )}
            </tbody>
          </table>
        </div>
        {/* --- Akhir Tabel Data --- */}

        {/* --- KONTROL PAGINATION (PERBAIKAN DI SINI) --- */}
        {totalPages > 1 && ( 
          <div className="flex flex-col sm:flex-row justify-between items-center mt-4 gap-4">
            
            {/* Teks Halaman (tetap disembunyikan di mobile) */}
            <span className="text-sm text-gray-700 hidden sm:block"> 
              Halaman <strong>{currentPage}</strong> dari <strong>{totalPages}</strong>
            </span>

            <div className="inline-flex items-center -space-x-px shadow-sm">
              {/* Tombol Sebelumnya */}
              <button
                onClick={handlePrev}
                disabled={currentPage === 1}
                className="relative inline-flex items-center px-4 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                Sebelumnya
              </button>

              {/* --- BAGIAN YANG DIPERBARUI --- */}
              {/* Class 'hidden sm:inline-flex' telah dihapus dari tombol angka */}
              {getPageNumbers().map((page, index) => {

                if (typeof page === 'string') {
                  return (
                    <span key={index} className="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700">
                      ...
                    </span>
                  );
                }
                
                return (
                  <button
                    key={index}
                    onClick={() => paginate(page)}
                    className={`relative inline-flex items-center px-4 py-2 border text-sm font-medium ${
                      currentPage === page 
                      ? 'z-10 bg-green-500 text-white border-green-500' 
                      : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'
                    }`}
                  >
                    {page}
                  </button>
                );
              })}
              {/* --- AKHIR BAGIAN YANG DIPERBARUI --- */}

              {/* Tombol Selanjutnya */}
              <button
                onClick={handleNext}
                disabled={currentPage === totalPages}
                className="relative inline-flex items-center px-4 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                Selanjutnya
              </button>
            </div>
          </div>
        )}
        {/* --- AKHIR KONTROL PAGINATION --- */}

      </div>
    </div>
  );
};

export default Blog;