import React, { useState } from 'react';
import Swal from 'sweetalert2';

const AduanForm = () => {
  const [isLoading, setIsLoading] = useState(false);
  const [formData, setFormData] = useState({
    nama_warga: '',
    blok_rumah: '',
    isi_aduan: '',
    gambar: null
  });

  const handleChange = (e) => {
    setFormData({ ...formData, [e.target.name]: e.target.value });
  };

  const handleFileChange = (e) => {
    if (e.target.files && e.target.files[0]) {
        setFormData({ ...formData, gambar: e.target.files[0] });
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setIsLoading(true);

    const dataToSend = new FormData();
    dataToSend.append('nama_warga', formData.nama_warga);
    dataToSend.append('blok_rumah', formData.blok_rumah);
    dataToSend.append('isi_aduan', formData.isi_aduan);
    if (formData.gambar) {
        dataToSend.append('gambar', formData.gambar);
    }

    try {
      const response = await fetch('/api/pengaduan', {
        method: 'POST',
        headers: { 'Accept': 'application/json' },
        body: dataToSend
      });

      const result = await response.json();

      if (!response.ok) {
        if (response.status === 422) {
            let errorMessages = Object.values(result.errors).flat().join('<br>');
            throw new Error(errorMessages || 'Lengkapi data aduan.');
        }
        throw new Error(result.message || 'Gagal mengirim aduan.');
      }

      Swal.fire({
        title: "Terkirim!",
        text: "Aduan Anda telah diterima petugas.",
        icon: "success",
        confirmButtonColor: "#10B981",
      });

      // Reset Form
      setFormData({ nama_warga: '', blok_rumah: '', isi_aduan: '', gambar: null });
      document.getElementById('bukti_aduan').value = "";

    } catch (error) {
      Swal.fire({
        title: "Gagal!",
        html: error.message,
        icon: "error",
        confirmButtonColor: "#EF4444",
      });
    } finally {
      setIsLoading(false);
    }
  };

  // UBAH: focus:border-red-500 MENJADI focus:border-green-500
  const inputClass = "w-full bg-transparent border-b border-[#C4C4C4] py-3 placeholder:text-[#C4C4C4] text-[#132238] focus:outline-none focus:border-green-500 transition-colors";

  return (
    <form onSubmit={handleSubmit} className="flex flex-col gap-6 mt-6" encType="multipart/form-data">
      
      {/* Nama */}
      <input
        type="text"
        name="nama_warga"
        value={formData.nama_warga}
        onChange={handleChange}
        placeholder="Nama Anda...*"
        required
        className={inputClass}
      />

      {/* Blok */}
      <input
        type="text"
        name="blok_rumah"
        value={formData.blok_rumah}
        onChange={handleChange}
        placeholder="Blok Rumah (Cth: Blok A/5)...*"
        required
        className={inputClass}
      />

      {/* Isi Aduan */}
      <textarea
        name="isi_aduan"
        value={formData.isi_aduan}
        onChange={handleChange}
        placeholder="Tuliskan keluhan atau laporan Anda secara detail...*"
        required
        rows="4"
        className={`${inputClass} resize-none`}
      ></textarea>

      {/* Upload Foto / Kamera */}
      <div className="mt-2">
        <label className="block text-sm font-medium text-gray-600 mb-2">
            Bukti Foto (Kamera/Galeri)
        </label>
        <div className="relative">
            <input
                type="file"
                id="bukti_aduan"
                name="gambar"
                accept="image/*" 
                capture="environment" 
                onChange={handleFileChange}
                // UBAH: Nuansa file input jadi hijau (green-50, green-700, dll)
                className="block w-full text-sm text-gray-500
                    file:mr-4 file:py-2.5 file:px-4
                    file:rounded-full file:border-0
                    file:text-sm file:font-semibold
                    file:bg-green-50 file:text-green-700
                    hover:file:bg-green-100
                    cursor-pointer border border-gray-200 rounded-lg p-2"
            />
            <p className="text-[10px] text-gray-400 mt-1 italic">
                *Di HP: Klik untuk langsung buka Kamera atau pilih dari Galeri.
            </p>
        </div>
      </div>

      {/* Tombol Kirim */}
      <div className="mt-2">
        <button
          type="submit"
          disabled={isLoading}
          // UBAH: bg-red-500 jadi bg-green-500, hover jadi green-600
          className={`w-full flex items-center justify-center gap-2.5 bg-green-500 text-white py-3.5 px-8 rounded-full font-semibold transition-all duration-300 hover:bg-green-600 hover:shadow-lg ${isLoading ? 'opacity-70 cursor-not-allowed' : ''}`}
        >
          {isLoading ? 'Mengirim...' : 'Kirim Aduan'}
          {!isLoading && (
             <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth={2} stroke="currentColor" className="w-5 h-5">
               <path strokeLinecap="round" strokeLinejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
             </svg>
          )}
        </button>
      </div>

    </form>
  );
};

export default AduanForm;