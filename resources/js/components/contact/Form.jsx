import React, { useState } from 'react';
import Swal from 'sweetalert2';

const Form = () => {
  const [isLoading, setIsLoading] = useState(false);
  const [formData, setFormData] = useState({
    nama_warga: '',
    alamat: '',
    no_hp: '',
    latitude: '',
    longitude: '',
    gambar: null // State khusus untuk file
  });

  // Handler untuk input teks biasa
  const handleChange = (e) => {
    setFormData({ ...formData, [e.target.name]: e.target.value });
  };

  // Handler khusus untuk input file
  const handleFileChange = (e) => {
    setFormData({ ...formData, gambar: e.target.files[0] });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setIsLoading(true);

    // Gunakan FormData untuk mengirim file
    const dataToSend = new FormData();
    dataToSend.append('nama_warga', formData.nama_warga);
    dataToSend.append('alamat', formData.alamat);
    dataToSend.append('no_hp', formData.no_hp);
    dataToSend.append('latitude', formData.latitude);
    dataToSend.append('longitude', formData.longitude);
    if (formData.gambar) {
        dataToSend.append('gambar', formData.gambar);
    }

    try {
      const response = await fetch('/api/warga/register', {
        method: 'POST',
        headers: {
           'Accept': 'application/json',
           // Jangan set 'Content-Type' secara manual saat menggunakan FormData,
           // browser akan mengaturnya otomatis dengan boundary yang benar.
        },
        body: dataToSend
      });

      const result = await response.json();

      if (!response.ok) {
        // Tangani validasi error dari Laravel
        if (response.status === 422) {
            let errorMessages = Object.values(result.errors).flat().join('<br>');
            throw new Error(errorMessages || 'Periksa kembali isian Anda.');
        }
        throw new Error(result.message || 'Terjadi kesalahan saat mengirim data.');
      }

      // Sukses
      Swal.fire({
        title: "Berhasil!",
        text: "Pendaftaran layanan berhasil dikirim.",
        icon: "success",
        confirmButtonColor: "#10B981",
      });

      // Reset form
      setFormData({
        nama_warga: '', alamat: '', no_hp: '', latitude: '', longitude: '', gambar: null
      });
      // Reset input file secara manual karena dia tidak controlled component sepenuhnya
      document.getElementById('gambar_input').value = "";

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

  // Class untuk input agar seragam
  const inputClass = "w-full bg-transparent border-b border-[#C4C4C4] py-3 placeholder:text-[#C4C4C4] text-[#132238] focus:outline-none focus:border-green-500 transition-colors";

  return (
    <form onSubmit={handleSubmit} className="flex flex-col gap-6 mt-10" encType="multipart/form-data">
      <label className="block text-md font-medium text-gray-600">
            Satu langkah lagi untuk bergabung! Silakan isi data yang diperlukan di bawah ini.
      </label>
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

      {/* Alamat */}
      <input
        type="text"
        name="alamat"
        value={formData.alamat}
        onChange={handleChange}
        placeholder="Blok Rumah (Cth: Blok X/1)...*"
        required
        className={inputClass}
      />

      {/* Latitude & Longitude (Dua kolom sejajar) */}
      <div className="flex flex-col sm:flex-row gap-6">
        <div className="w-full">
           <input
            type="text"
            name="latitude"
            value={formData.latitude}
            onChange={handleChange}
            placeholder="Latitude (Cth: -4.012311)...*"
            required
            className={inputClass}
          />
        </div>
        <div className="w-full">
           <input
            type="text"
            name="longitude"
            value={formData.longitude}
            onChange={handleChange}
            placeholder="Longitude (Cth: 122.55611)...*"
            required
            className={inputClass}
          />
        </div>
      </div>
      <p className="text-xs text-gray-400 -mt-4 italic">
        *Tips: Anda bisa mendapatkan koordinat dari Google Maps dengan cara klik kanan pada lokasi rumah Anda.
      </p>

      {/* No HP */}
      <input
        type="tel"
        name="no_hp"
        value={formData.no_hp}
        onChange={handleChange}
        placeholder="No. WhatsApp/HP...*"
        required
        className={inputClass}
      />

      {/* --- KOLOM BARU: FOTO RUMAH --- */}
      <div className="mt-2">
        <label className="block text-sm font-medium text-gray-600 mb-2">
            Foto Depan Rumah*
        </label>
        <input
            type="file"
            id="gambar_input"
            name="gambar"
            accept="image/png, image/jpeg, image/jpg"
            onChange={handleFileChange}
            required
            className="block w-full text-sm text-gray-500
                file:mr-4 file:py-2.5 file:px-4
                file:rounded-full file:border-0
                file:text-sm file:font-semibold
                file:bg-green-50 file:text-green-700
                hover:file:bg-green-100
                cursor-pointer"
        />
        <p className="text-xs text-gray-400 mt-1">Format: JPG, PNG. Maks: 5MB.</p>
      </div>

      {/* Tombol Submit */}
      <div className="mt-4">
        <button
          type="submit"
          disabled={isLoading}
          className={`flex items-center justify-center gap-2.5 bg-green-500 text-white py-3.5 px-8 rounded-full font-semibold transition-all duration-300 hover:bg-green-600 hover:shadow-lg ${isLoading ? 'opacity-70 cursor-not-allowed' : ''}`}
        >
          {isLoading ? 'Mengirim...' : 'Daftar Layanan'}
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

export default Form;