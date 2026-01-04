import person from "../../assets/images/tentangg.png";
// import { FontAwesomeIcon } from "@fortawesome/react-fontawesome";
// import { faDownload } from "@fortawesome/free-solid-svg-icons";
// import SocialMedia from "../common/socialMedia/SocialMedia";

const Profile = () => {
  return (
    <div
      className={`relative mx-4 xxl:mx-0.5 -bottom-20 lg:-bottom-20 z-10 rounded-2xl bg-white drop-shadow-2xl max-xl:mb-5 shadow-white xl:p-28 lg:p-20 md:p-16 sm:p-10 p-4`}
      id="profile"
    >
      <div className="flex max-md:flex-col justify-between items-center gap-6">
        {/* Profile image */}
        <div className="max-sm:w-full w-[33rem]">
          <h2
            className={`text-2xl xxs:text-3xl sm:text-4xl lg:text-[38px] text-[min(24px,38px)] max-md:text-center font-semibold mb-8`}
          >
            Tentang Sistem
          </h2>
          <div
            className={`text-xs xs:text-[16px] lg:text-lg font-normal max-md:text-center text-gray-600`}
          >
            <p className={`text-justify`}>
            GO 3R KAMBU adalah sistem informasi berbasis geospasial inovatif yang dirancang untuk merevolusi pengelolaan sampah di Perumahan Dosen UHO. 
            Dengan mengintegrasikan konsep 3R (Reduce, Reuse, Recycle) dan teknologi pemetaan digital, kami menciptakan sistem yang transparan, efisien, 
            dan partisipatif bagi seluruh warga dan pengelola TPS 3R Kambu.
            </p>
            <h3 className="text-xl font-semibold text-gray-700 pt-4 mb-2">Fitur Utama Sistem:</h3>
                        <ul className="list-disc list-inside space-y-2 text-left text-md">
                            <li><strong>Pemantauan Real-Time:</strong> Lacak status pengambilan sampah di rumah Anda melalui peta interaktif berbasis WebGIS.</li>
                            <li><strong>Rute Optimal untuk Petugas:</strong> Efisiensi waktu dan sumber daya bagi pengelola TPS 3R.</li>
                            <li><strong>Dashboard Kontrol Terpusat:</strong> Manajemen data warga, lokasi, sampah, dan histori pengangkutan.</li>
                            <li><strong>Akses Multi-Perangkat:</strong> Mudah diakses dari komputer, tablet, maupun smartphone.</li>
                        </ul>
          </div>
          {/* <div className="mt-8 flex max-md:justify-center">
            <a
              className="btn xxs:btn-lg px-6 max-xs:px-2 xxs:py-3 btn-primary text-xs xxs:text-[14px] sm:text-[16px]"
              href="#!"
            >
              My Projects
            </a>
          </div> */}
        </div>
        <div className="xxl:max-w-106 w-auto h-auto xxl:max-h-126">
          <div className="w-full h-full object-fill overflow-hidden rounded-xl">
            <img
              className="bg-soft-white h-[120%] object-cover"
              src={person}
              alt=""
            />
          </div>
          {/* Social media section
          <div className="relative bottom-9">
            <div className="flex justify-center">
              <div className="px-6 max-w-66 py-3 z-50 text-center bg-white rounded-[4px] center shadow-2xl drop-shadow-2xl shadow-white">
                <SocialMedia />
              </div>
            </div>
          </div> */}
        </div>
      </div>
    </div>
  );
};

export default Profile;
