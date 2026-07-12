const scheduleData = [
  {
    id: 1,
    title: "Senam Rutin",
    date: "2026-02-03",
    start: "08:30",
    end: "10:00",
    division: "HRD GA & Legal",
    description: "Kegiatan rutin karyawan yang dilakukan dua kali dalam sebulan untuk menjaga kesehatan fisik, kebugaran, serta membangun semangat kebersamaan dan produktivitas kerja."
  },
  {
    id: 2,
    title: "Sosialisasi Training & Refresh Emergency Response Team - Sesi 3",
    date: "2026-02-03",
    start: "14:00",
    end: "17:00",
    division: "HRD GA & Legal",
    description: "Sosialisasi lanjutan Emergency Response Team (ERT) yang bertujuan untuk meningkatkan pemahaman, kesiapsiagaan, dan koordinasi tim dalam menghadapi situasi darurat di lingkungan Easton Park Residence Jatinangor."
  },
  {
    id: 3,
    title: "Maintenance Flood Pump",
    date: "2026-02-03",
    start: "09:30",
    end: "selesai",
    division: "Engineering",
    description: "Pemeriksaan kesiapan dan operasional flood pump sebagai langkah antisipasi terhadap potensi genangan atau banjir."
  },
  {
    id: 4,
    title: "Meeting Audit (Online - Zoom)",
    date: "2026-02-04",
    start: "14:00",
    end: "selesai",
    division: "Finance & Accounting",
    description: "Meeting koordinasi audit secara daring untuk pembahasan awal, klarifikasi data, serta penyelerasan proses audit."
  },
  {
    id: 5,
    title: "Cleaning Kolam Ikan Tower A",
    date: "2026-02-04",
    start: "09:00",
    end: "selesai",
    division: "Tenant Relation & Operasional",
    description: "Pembersihan kolam ikan di Tower A untuk menjaga kebersihan lingkungan, estetika lingkungan, serta menyaman visual area hunian."
  },
  {
    id: 6,
    title: "Cleaning Lampu Gantung Area Swimming Pool",
    date: "2026-02-04",
    start: "09:00",
    end: "selesai",
    division: "Tenant Relation & Operasional",
    description: "Pembersihan lampu gantung di area swimming pool guna menjaga kebersihan, pencahayaaan yang optimal, dan estetika area fasilitas."
  },
  {
    id: 7,
    title: "Release Laporan Bulanan Januari 2026",
    date: "2026-02-05",
    start: "14:00",
    end: "selesai",
    division: "Finance & Accounting",
    description: "Penerbitan laporan kegiatan, operasional, dan keuangan bulanan Januari 2026 sebagai bentuk realisasi pekerjaan bulan Januari dan untuk evaluasi bulan selanjutnya."
  },
  {
    id: 8,
    title: "Maintenance Booster Pump Tower B",
    date: "2026-02-05",
    start: "09:00",
    end: "selesai",
    division: "Engineering",
    description: "Pemeriksaan tekanan dan kinerja booster pump Tower B untuk menjaga distribusi air agar tetap lancar."
  },
  {
    id: 9,
    title: "Maintenance Pompa Kolam Anak & Dewasa",
    date: "2026-02-06",
    start: "09:00",
    end: "selesai",
    division: "Engineering",
    description: "Pemeriksaan fungsi pompa kolam renang guna memastikan sirkulasi air berjalan baik dan kolam aman digunakan oleh penghuni atau pengunjung."
  },
  {
    id: 10,
    title: "Fogging Area Luar Gedung & Warga - Sesi 1",
    date: "2026-02-07",
    start: "09:00",
    end: "selesai",
    division: "Tenant Relation & Operasional",
    description: "Kegiatan rutin yang dilaksanakan sebanyak dua kali dalam sebulan untuk mencegah penyebaran nyamuk dan serangga."
  },
  {
    id: 11,
    title: "Cleaning Tangga Darurat",
    date: "2026-02-07",
    start: "09:00",
    end: "selesai",
    division: "Tenant Relation & Operasional",
    description: "Pembersihan tangga darurat guna menjaga kebersihan serta memastikan jalur evakuasi selalu siap digunakan."
  },
  {
    id: 12,
    title: "Cleaning Tangga Service",
    date: "2026-02-07",
    start: "09:00",
    end: "selesai",
    division: "Tenant Relation & Operasional",
    description: "Pembersihan tangga service guna menjaga kebersihan serta memastikan jalur evakuasi selalu siap digunakan."
  },
  {
    id: 13,
    title: "Cleaning Kolam Ikan Tower C",
    date: "2026-02-07",
    start: "09:00",
    end: "selesai",
    division: "Tenant Relation & Operasional",
    description: "Pembersihan lanjutan kolam ikan Tower C untuk memastikan kondisi kolam tetap bersih dan terawat."
  },
  {
    id: 14,
    title: "Finalisasi Budget Plan 2026",
    date: "2026-02-09",
    start: "09:00",
    end: "selesai",
    division: "Finance & Accounting",
    description: "Penyelesaian revisi perencanaan anggaran tahun 2026 sebagai acuan pengelolaan keuangan dan perencanaan operasional."
  },
  {
    id: 15,
    title: "Pemeriksaan Speaker Ceiling",
    date: "2026-02-09",
    start: "09:00",
    end: "selesai",
    division: "Engineering",
    description: "Pemeriksaan fungsi dan kualitas suara speaker ceiling untuk memastikan sistem audio berfungsi optimal."
  },
  {
    id: 16,
    title: "Meeting Koordinasi Monthly Report Bersama Pengurus P3SRS",
    date: "2026-02-10",
    start: "09:00",
    end: "selesai",
    division: "HRD GA & Legal",
    description: "Meeting rutin bulanan bersama pengurus P3SRS  yang dilaksanakan setiap tanggal 10, membahas evaluasi laporan bulanan, progres kegiatan, serta koordinasi program kerja ke depan."
  },
  {
    id: 17,
    title: "Donor Darah - Bantu Sesama, Sehatkan Tubuh",
    date: "2026-02-11",
    start: "09:00",
    end: "selesai",
    division: "HRD GA & Legal",
    description: "Kegiatan sosial rutin donor darah yang dilaksanakan setiap 3 bulan sekali sebagai bentuk kepedulian terhadap sesama dan dukungan terhadap ketersediaan stok darah melalui partisipasi karyawan dan penghuni."
  },
  {
    id: 18,
    title: "Maintenance Pintu Tangga Darurat",
    date: "2026-02-11",
    start: "09:00",
    end: "selesai",
    division: "Engineering",
    description: "Pemeriksaan kondisi dan fungsi pintu tangga darurat guna mendukung aspek keselamatan gedung."
  },
  {
    id: 19,
    title: "Kamis Bersih",
    date: "2026-02-12",
    start: "09:00",
    end: "selesai",
    division: "HRD GA & Legal",
    description: "Kegiatan rutin karyawan yang dilakukan setiap satu bulan sekali dan bertujuan untuk membersihkan area gedung Easton Park bersama-sama."
  },
  {
    id: 20,
    title: "Meeting Audit (On Site)",
    date: "2026-02-12",
    start: "14:00",
    end: "selesai",
    division: "Finance & Accounting",
    description: "Pertemuan audit secara langsung untuk verifikasi dokumen dan pembahasan lanjutan guna memastikan kelengkapan serta kekurangan laporan keuangan."
  },
  {
    id: 21,
    title: "Maintenance Jendela Shaft Hunian",
    date: "2026-02-13",
    start: "09:00",
    end: "selesai",
    division: "Engineering",
    description: "Pemeriksaan kondisi dan kelayakan jendela shaft hunian untuk memastikan keaman dan fungsi ventilasi."
  },
  {
    id: 22,
    title: "Pencatatan Water Meter Hunian",
    date: "2026-02-16",
    start: "09:00",
    end: "selesai",
    division: "Engineering",
    description: "Pembacaan water meter setiap hunian untuk menghitung jumlah pemakaian air."
  },
  {
    id: 23,
    title: "Release Invoice Bulanan",
    date: "2026-02-21",
    start: "09:00",
    end: "selesai",
    division: "Finance & Accounting",
    description: "Penerbitan invoice bulanan untuk mendukung kelancaran proses penagihan dan arus kas perhimpunan."
  },
  {
    id: 24,
    title: "Fogging Area Luar Gedung & Warga - Sesi 2",
    date: "2026-02-21",
    start: "09:00",
    end: "selesai",
    division: "Tenant Relation & Operasional",
    description: "Kegiatan rutin yang dilaksanakan sebanyak dua kali dalam sebulan untuk mencegah penyebaran nyamuk dan serangga, guna menjaga keberishan serta kenyamanan bagi penghuni dan pengunjung serta sebagai bentuk positif atas hadirnya Easton Park di  lingkuangan warga sekitar."
  },
  {
    id: 25,
    title: "Maintenance PC Engineering & Security Lobby",
    date: "2026-02-21",
    start: "09:00",
    end: "selesai",
    division: "Engineering",
    description: "Pemeriksaan fungsi dan kondisi perangkat PC engineering serta security untuk mendukung kelancaran operasional."
  },
  {
    id: 26,
    title: "Cleaning Ruang Genset & Ruang Trafo",
    date: "2026-02-22",
    start: "09:00",
    end: "selesai",
    division: "Tenant Relation & Operasional",
    description: "Pembersihan ruang genset dan trafo untuk menjaga kebersihan, keamanan, serta mendukung kinerja peralatan kelistrikan."
  },
  {
    id: 27,
    title: "Maintenance PC Customer Service & Finance",
    date: "2026-02-28",
    start: "09:00",
    end: "selesai",
    division: "Engineering",
    description: "Pemeriksaan fungsi dan kondisi perangkat PC customer service dan finance guna memastikan aktivitas administrasi berjalan lancar."
  },
  {
    id: 28,
    title: "Munggahan & Syukuran Masjid Al-Huda",
    date: "2026-02-13",
    start: "09:00",
    end: "selesai",
    division: "Tenant Relation & Operasional",
    description: ""
  },
  {
    id: 29,
    title: "Pesantren Kilat: Kajian bersama Ustadz Ridwan Effendy",
    date: "2026-02-23",
    start: "12:00",
    end: "selesai",
    division: "HRD GA & Legal",
    description: "Sesi kajian ini membahas bab jenazah, mencakup pemahaman tata cara pengurusan jenazah sesuai syariat Islam, mulai dari persiapan hingga pemakaman."
  },
  {
    id: 30,
    title: "Pesantren Kilat: Kajian bersama Ustadz Cece Saefulloh S.Pd.",
    date: "2026-02-24",
    start: "12:00",
    end: "selesai",
    division: "HRD GA & Legal",
    description: "Sesi kajian ini mengangkat tema munakahat, yang membahas hukum dan ketentuan pernikahan dalam Islam, termasuk hak dan kewajiban suami istri serta prinsip membangun rumah tangga yang sakinah."
  },
  {
    id: 1,
    title: "Maintenance Panel Lift A (Harvard)",
    date: "2026-03-04",
    start: "10:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance sistem panel kontrol lift A guna memastikan keamanan operasional dan stabilitas sistem kelistrikan."
  },
  {
    id: 2,
    title: "Cleaning Kaca Jendela Koridor Unit",
    date: "2026-03-04",
    start: "10:00",
    end: "selesai",
    division: "Tenant Relations & Operasional",
    description: "Pembersihan kaca jendela pada koridor unit untuk menjaga kebersihan, kejernihan, serat kenyamanan visual di area Easton Park Residence Jatinangor."
  },
  {
    id: 3,
    title: "Pesantren Kilat Bersama Ust. Cece Saefullah S.Pd.",
    date: "2026-03-04",
    start: "12:00",
    end: "selesai",
    division: "HRD & GA Legal",
    description: "Kajian yang membahas mengenai hukum dan ketentuan pernikahan dalam islam meliputi proses pernikahan, hak dan kewajiban pasangan, khitbah, syarat dan rukun nikah, serta perceraian."
  },
  {
    id: 4,
    title: "Maintenance Panel Lift C (Standford)",
    date: "2026-03-05",
    start: "10:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance sistem panel kontrol lift C guna memastikan keamanan operasional dan stabilitas sistem kelistrikan."
  },
  {
    id: 5,
    title: "Pesantren Kilat Bersama Ust. Ridwan Effendy",
    date: "2026-03-05",
    start: "12:00",
    end: "selesai",
    division: "HRD & GA Legal",
    description: "Kajian yang membahas tata cara pengurusan jenazah sesuai syariat, mulai dari memandikan, mengafani, menyalatkan, hingga proses pemakaman."
  },
  {
    id: 6,
    title: "Closing Report Februari 2026",
    date: "2026-03-05",
    start: "16:00",
    end: "selesai",
    division: "Finance & Accounting",
    description: "Penyusunan laporan penutupan bulan Februari yang mencakup rekapitulasi pemasukan dan pengeluaran serta laporan bulanan keuangan."
  },
  {
    id: 7,
    title: "Cleaning Tangga Service",
    date: "2026-03-07",
    start: "10:00",
    end: "selesai",
    division: "Tenant Relations & Operasional",
    description: "Pembersihan tangga service secara rutin guna memastikan area tetap higienis, aman, dan layak digunakan."
  },
  {
    id: 8,
    title: "Cleaning Tangga Service",
    date: "2026-03-08",
    start: "10:00",
    end: "selesai",
    division: "Tenant Relations & Operasional",
    description: "Pembersihan tangga service secara rutin guna memastikan area tetap higienis, aman, dan layak digunakan."
  },
  {
    id: 9,
    title: "Pesantren Kilat Bersama Ust. Ridwan Effendy",
    date: "2026-03-09",
    start: "12:00",
    end: "selesai",
    division: "HRD & GA Legal",
    description: "Kajian yang membahas tata cara pengurusan jenazah sesuai syariat, mulai dari memandikan, mengafani, menyalatkan, hingga proses pemakaman."
  },
  {
    id: 10,
    title: "Maintenance Jendela Kaca A (Harvard) & C (Stanford)",
    date: "2026-03-09",
    start: "10:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance struktur dan kondisi jendela kaca pada tower A, B, C guna menjaga keamaan, kebersihan, serta estetika bangunan."
  },
  {
    id: 11,
    title: "Cleaning Kaca Jendela Koridor Unit",
    date: "2026-03-09",
    start: "09:00",
    end: "selesai",
    division: "Tenant Relations & Operasional",
    description: "Pembersihan kaca jendela pada koridor unit untuk menjaga kebersihan, kejernihan, serat kenyamanan visual di area Easton Park Residence Jatinangor."
  },
  {
    id: 12,
    title: "Online Meeting dengan KAP Sudrajat & Rekan",
    date: "2026-03-09",
    start: "09:00",
    end: "selesai",
    division: "Finance & Accounting",
    description: "Rapat koordinasi daring bersama auditor untuk membahas finalisasi laporan keuangan audited tahun 2024 & 2025, termasuk proses review serta status persetujuan hasil audit."
  },
  {
    id: 13,
    title: "Pesantren Kilat Bersama Ust. Cece Saefulloh S.Pd.",
    date: "2026-03-10",
    start: "12:00",
    end: "selesai",
    division: "HRD & GA Legal",
    description: "Kajian yang membahasmengenai hukum dan ketentuan pernikahan dalam islam meliputi proses pernikahan, hak dan kewajiban pasangan, khitbah, syarat dan rukun nikah, serta perceraian."
  },
  {
    id: 14,
    title: "Cut Off Utility Komersil",
    date: "2026-03-10",
    start: "09:00",
    end: "selesai",
    division: "Finance & Accounting",
    description: "Pengiriman informasi melalui WhatsApp Blast kepada unit komersil yang memiliki tunggakaan IPL terkait pemberlakuan cut off layanan sebagai bentuk penegasan kebijakan pembayaran."
  },                                                                                                                                                                                                                                                                                                                                  
  {
    id: 15,
    title: "Meeting Koordinasi Monthly Report bersama Pengurus P3SRS",
    date: "2026-03-10",
    start: "14:00",
    end: "selesai",
    division: "HRD & GA Legal",
    description: "Meeting rutin bulanan bersama pengurus P3SRS yang dilaksanakan setiap tanggal 10 dan membahas serta mengevaluasi monthly report, progress kegiatan, serta koordinasi program kerja bulan selanjutnya."
  },
  {
    id: 16,
    title: "Cleaning Kaca Jendela Koridor Unit",
    date: "2026-03-10",
    start: "10:00",
    end: "selesai",
    division: "Tenant Relations & Operasional",
    description: "Pembersihan kaca jendela pada koridor unit untuk menjaga kebersihan, kejernihan, serat kenyamanan visual di area Easton Park Residence Jatinangor."
  },
  {
    id: 17,
    title: "Maintenance Watermeter Hunian Tower C",
    date: "2026-03-11",
    start: "10:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance water meter pada unit hunian tower C guna memastikan akurasi pencatatan penggunaan air."
  },
  {
    id: 18,
    title: "Cleaning Kaca Jendela Koridor Unit",
    date: "2026-03-11",
    start: "10:00",
    end: "selesai",
    division: "Tenant Relations & Operasional",
    description: "Pembersihan kaca jendela pada koridor unit untuk menjaga kebersihan, kejernihan, serat kenyamanan visual di area Easton Park Residence Jatinangor."
  },
  {
    id: 19,
    title: "Pesantren Kilat Bersama Ust. Cece Saefullah S.Pd.",
    date: "2026-03-11",
    start: "12:00",
    end: "selesai",
    division: "HRD & GA Legal",
    description: "Kajian yang membahas mengenai hukum dan ketentuan pernikahan dalam islam meliputi proses pernikahan, hak dan kewajiban pasangan, khitbah, syarat dan rukun nikah, serta perceraian."
  },
  {
    id: 20,
    title: "Buka Bersama Anak Yatim & Panti Jompo",
    date: "2026-03-11",
    start: "15:00",
    end: "selesai",
    division: "HRD GA & Legal",
    description: "Kegiatan kebersamaan karyawan dalam rangka mempererat silaturahmi sekaligus penyerahan donasi kepada anak yatim dan penghuni panti jompo sebagai bentuk kepedulian sosial."
  },
  {
    id: 21,
    title: "Pesantren Kilat Bersama Ust. Ridwan Effendy",
    date: "2026-03-12",
    start: "12:00",
    end: "selesai",
    division: "HRD & GA Legal",
    description: "Kajian yang membahas tata cara pengurusan jenazah sesuai syariat, mulai dari memandikan, mengafani, menyalatkan, hingga proses pemakaman."
  },
  {
    id: 22,
    title: "Maintenance Pressure Reducing Valve",
    date: "2026-03-12",
    start: "09:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance PRV guna menjaga kestabilan tekanan air dan mencegah kerusakan instalasi."
  },
  {
    id: 23,
    title: "Cleaning Tangga Darurat",
    date: "2026-03-14",
    start: "09:00",
    end: "selesai",
    division: "Tenant Relations & Operasional",
    description: "Pembersihan area tangga darurat guna menjaga kebersihan serta memastikan jalur evakuasi bencana kebakaran dan gempa bumi selalu siap digunakan."
  },
  {
    id: 24,
    title: "Cleaning Tangga Darurat",
    date: "2026-03-15",
    start: "09:00",
    end: "selesai",
    division: "Tenant Relations & Operasional",
    description: "Pembersihan area tangga darurat guna menjaga kebersihan serta memastikan jalur evakuasi bencana kebakaran dan gempa bumi selalu siap digunakan."
  },
  {
    id: 25,
    title: "Pesantren Kilat Bersama Ust. Ridwan Effendy",
    date: "2026-03-16",
    start: "12:00",
    end: "selesai",
    division: "HRD & GA Legal",
    description: "Kajian yang membahas tata cara pengurusan jenazah sesuai syariat, mulai dari memandikan, mengafani, menyalatkan, hingga proses pemakaman."
  },
  {
    id: 26,
    title: "Pesantren Kilat Bersama Ust. Cece Saefullah S.Pd.",
    date: "2026-03-17",
    start: "12:00",
    end: "selesai",
    division: "HRD & GA Legal",
    description: "Kajian yang membahas mengenai hukum dan ketentuan pernikahan dalam islam meliputi proses pernikahan, hak dan kewajiban pasangan, khitbah, syarat dan rukun nikah, serta perceraian."
  },
  {
    id: 27,
    title: "Pesantren Kilat Bersama Ust. Cece Saefullah S.Pd.",
    date: "2026-03-18",
    start: "12:00",
    end: "selesai",
    division: "HRD & GA Legal",
    description: "Kajian yang membahas mengenai hukum dan ketentuan pernikahan dalam islam meliputi proses pernikahan, hak dan kewajiban pasangan, khitbah, syarat dan rukun nikah, serta perceraian."
  },
  {
    id: 28,
    title: "Pesantren Kilat Bersama Ust. Ridwan Effendy",
    date: "2026-03-19",
    start: "12:00",
    end: "selesai",
    division: "HRD & GA Legal",
    description: "Kajian yang membahas tata cara pengurusan jenazah sesuai syariat, mulai dari memandikan, mengafani, menyalatkan, hingga proses pemakaman."
  },
  {
    id: 29,
    title: "Cleaning Totem & Kanopi In & Out",
    date: "2026-03-21",
    start: "10:00",
    end: "selesai",
    division: "Tenant Relations & Operasional",
    description: "Pembersihan area signage totem dan kanopi pintu masuk serta keluar gedung untuk menjaga tampilan area depan tetap rapi, representatif, dan profesional."
  },
  {
    id: 30,
    title: "Cleaning Ruang Genset & Ruang Traffo",
    date: "2026-03-22",
    start: "10:00",
    end: "selesai",
    division: "Tenant Relations & Operasional",
    description: "Pembersihan ruang genset dan trafo untuk menjaga kebersihan, keamanan, serta mendukung kinerja peralatan kelistrikan."
  },
  {
    id: 31,
    title: "Maintenance  Blower PUTR 1 dan 2",
    date: "2026-03-26",
    start: "10:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance dan cleaning blower PUTR 1 dan 2 guna memastikan sirkulasi udara dan sistem pendukung berfungsi optimal."
  },
  {
    id: 1,
    title: "Maintenance AC Split 2",
    date: "2026-04-01",
    start: "10:00",
    end: "selesai",
    division: "Engineering",
    description: "Pembersihan filter AC untuk menjaga kualitas udara dan performa."
  },
  {
    id: 2,
    title: "Maintenance Lantai Koridor C",
    date: "2026-04-03",
    start: "10:00",
    end: "selesai",
    division: "Tenant Relation & Operasional",
    description: "Pembersihan ruang panel di seluruh koridor unit untuk menjaga kebersihan serta memastikan area tetap aman dan berfungsi dengan baik."
  },
  {
    id: 3,
    title: "Cleaning Ruang Panel All Koridor Unit.",
    date: "2026-04-04",
    start: "10:00",
    end: "selesai",
    division: "Tenant Relation & Operasional",
    description: "Pembersihan ruang panel di seluruh koridor unit untuk menjaga kebersihan serta memastikan area tetap aman dan berfungsi dengan baik."
  },
  {
    id: 4,
    title: "Cleaning Ruang Panel All Koridor Unit.",
    date: "2026-04-05",
    start: "10:00",
    end: "selesai",
    division: "Tenant Relation & Operasional",
    description: "Pembersihan ruang panel di seluruh koridor unit untuk menjaga kebersihan serta memastikan area tetap aman dan berfungsi dengan baik."
  },
  {
    id: 5,
    title: "Maintenance PC-HEAD TR & PC-STAFF IT",
    date: "2026-04-05",
    start: "10:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance hardware dan software pada perangkat komputer untuk memastikan operasional berjalan dengan lancar. "
  },
  {
    id: 6,
    title: "Maintenance Panel Lift A & C",
    date: "2026-04-06",
    start: "16:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance panel kontrol lift A & C untuk memastikan fungsi berjalan dengan baik."
  },
  {
    id: 7,
    title: "Maintenance Panel Booster Pump A",
    date: "2026-04-07",
    start: "10:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance panel listrik dan instalasi pada sistem pompa."
  },
  {
    id: 8,
    title: "Maintenance Jokey Pump",
    date: "2026-04-08",
    start: "10:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance kestabilan tekanan pada pompa."
  },
  {
    id: 9,
    title: "Meeting Koordinasi Monthly Report All Dept",
    date: "2026-04-08",
    start: "10:00",
    end: "selesai",
    division: "HRD & GA Legal",
    description: "Rapat koordinasi bulanan seluruh departemen untuk membahas laporan kinerja periode Maret 2026."
  },
  {
    id: 10,
    title: "Cleaning Tangga Exit Tower A & C",
    date: "2026-04-11",
    start: "10:00",
    end: "selesai",
    division: "Tenant Relation & Operasional",
    description: "Pembersihan tangga exit pada Tower A dan C guna menjaga kebersihan serta kenyamanan jalur evakuasi."
  },
  {
    id: 11,
    title: "Cleaning Kaca Jendela Koridor Unit",
    date: "2026-04-12",
    start: "10:00",
    end: "selesai",
    division: "Tenant Relation & Operasional",
    description: "Pembersihan tangga exit pada Tower A dan C guna menjaga kebersihan serta kenyamanan jalur evakuasi."
  },
  {
    id: 12,
    title: "Maintenance Sprinkler System",
    date: "2026-04-13",
    start: "09:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance valve dan tekanan pada sistem sprinkler."
  },
  {
    id: 13,
    title: "Senam Rutin Karyawan",
    date: "2026-04-14",
    start: "08:30",
    end: "selesai",
    division: "HRD & GA Legal",
    description: "Kegiatan rutin karyawan yang dilakukan setiap 2 kali dalam sebulan sebagai upaya menjaga kesehatan fisik karyawan, meningkatkan kebugaran serta membangun semangat kebersamaan dan produktivitas di lingkungan kerja."
  },
  {
    id: 14,
    title: "Maintenance Pompa Filtrasi 4",
    date: "2026-04-15",
    start: "09:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance sistem filtrasi untuk menjaga performa sistem."
  },                                                                                                                                                                                                                                                                                                                                  
  {
    id: 15,
    title: "Maintenance Booster Pump A",
    date: "2026-04-15",
    start: "09:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance tekanan dan potensi kebocoran pada sistem pompa."
  },
  {
    id: 16,
    title: "Maintenance Submersible Pump SHOWFU",
    date: "2026-04-16",
    start: "10:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance pompa dab motor untuk memastikan sistem berjalan dengan baik."
  },
  {
    id: 17,
    title: "Maintenance Eletric Pump",
    date: "2026-04-17",
    start: "10:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance motor pompa untuk memastikan kinerja tetap optimal."
  },
  {
    id: 18,
    title: "Maintenance AC Split R Mesin A1 & A2",
    date: "2026-04-17",
    start: "10:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance rutin unit AC untuk menjaga kinerja agar tetap stabil dan optimal."
  },
  {
    id: 19,
    title: "Cleaning Tangga Darurat Tower A & C",
    date: "2026-04-18",
    start: "09:00",
    end: "selesai",
    division: "Tenant Relation & Operational",
    description: "Perawatan dan pembersihan tangga darurat untuk memastikan area tetap bersih dan siap digunakan dalam kondisi darurat."
  },
  {
    id: 20,
    title: "Cleaning Tangga Darurat Tower A & C",
    date: "2026-04-19",
    start: "09:00",
    end: "selesai",
    division: "Tenant Relation & Operational",
    description: "Perawatan dan pembersihan tangga darurat untuk memastikan area tetap bersih dan siap digunakan dalam kondisi darurat."
  },
  {
    id: 21,
    title: "Maintenance PC-AP & PC-HEAD FINANCE",
    date: "2026-04-19",
    start: "09:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance perangkat komputer untuk memastikan operasional berjalan lancar."
  },
  {
    id: 22,
    title: "Maintenance AC Split R Mesin C",
    date: "2026-04-20",
    start: "09:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance berkala AC sebagai bagian dari perawatan preventif."
  },
  {
    id: 23,
    title: "Maintenance Pressure Tank",
    date: "2026-04-20",
    start: "09:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance level tekanan pada tangki."
  },
  {
    id: 24,
    title: "Selasa Bersih",
    date: "2026-04-21",
    start: "09:00",
    end: "selesai",
    division: "HRD & GA Legal",
    description: "Kegiatan rutin karyawan yang dilakukan setiap satu bulan sekali, kegiatan ini bertujuan untuk membersihkan area gedung Easton Park secara bersama-sama."
  },
  {
    id: 25,
    title: "Maintenance Pompa Filtrasi 1,2,3",
    date: "2026-04-21",
    start: "09:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance sistem filtrași untuk memastikan kinerja optimal."
  },
  {
    id: 26,
    title: "Maintenance Pompa Transfer 1",
    date: "2026-04-23",
    start: "09:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance pompa dan aliran untuk memastikan distribusi berjalan lancar."
  },
  {
    id: 27,
    title: "Maintenance Lift Pintu Utama A",
    date: "2026-04-23",
    start: "12:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance fungsi pintu lift untuk memastikan keamanan dan kelancaran."
  },
  {
    id: 28,
    title: "Maintenance Axial Fan Trash Room",
    date: "2026-04-22",
    start: "09:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance aliran udara pada fan di area Trash Room."
  },
  {
    id: 29,
    title: "Maintenance PC-HRD GA LEGAL",
    date: "2026-04-26",
    start: "10:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance perangkat komputer untuk memastikan operasional berjalan lancar."
  },
  {
    id: 30,
    title: "Maintenance Pressurerized Fan A",
    date: "2026-04-29",
    start: "10:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance aliran udara dan kondisi motor pada fan."
  },
  {
    id: 31,
    title: "Maintenance Diesel Pump",
    date: "2026-04-30",
    start: "10:00",
    end: "selesai",
    division: "Engineering",
    description: "Maintenance mesin dan bahan bakar untuk kesiapan operasional."
  },
  {
    id: 32,
    title: "Release Invoice Periode II (April, Mei, Juni)",
    date: "2026-04-30",
    start: "10:00",
    end: "selesai",
    division: "Finance & Accounting",
    description: "Penerbitan invoice periode April–Juni untuk memastikan kelancaran proses penagihan dan arus kas perusahaan."
  },
  {
    id: 34,
    title: "Progres Audit Laporan Keuangan 2025",
    date: "2026-04-22",
    start: "10:00",
    end: "selesai",
    division: "Finance & Accounting",
    description: "Proses audit eksternap KAP untuk memastikan transparansi, akurasi, dan kepatuhan terhadap standar keuangan."
  },
  {
    id: 35,
    title: "Pemutusan Utilitas (Cut Off) Unit Menunggak",
    date: "2026-04-10",
    start: "10:00",
    end: "selesai",
    division: "Finance & Accounting",
    description: "Penonaktifan sementara utilitas pada unit menunggak guna meningkatkan kedisiplinan pembayaran."
  },
  {
    id: 36,
    title: "Sosialisasi Safety Briefing Karyawan",
    date: "2026-04-10",
    start: "14:00",
    end: "selesai",
    division: "HRD GA & Legal",
    description: "Sosialisasi safety briefing karyawan Easton Park Residence Jatinangor dilakukan untuk memastikan seluruh karyawan memahami prosedur keselamatan kerja, sehingga dapat meminimalisir risiko kecelakaan dan menciptakan lingkungan kerja yang aman."
  },
  // MEI 2026 //
  {
  id: 37,
  title: "Maintenance Amplifier & Mic",
  date: "2026-05-01",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Mengetes kualitas output suara, memastikan mikrofon berfungsi dengan baik, membersihkan unit, serta merapikan instalasi kabel."
},
{
  id: 38,
  title: "Maintenance Deepwell Pump Panel",
  date: "2026-05-01",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Mengencangkan terminal kelistrikan, membersihkan panel, memastikan kontaktor bekerja normal, serta mengecek kestabilan tegangan kerja."
},
{
  id: 39,
  title: "Maintenance Warm Generator Set",
  date: "2026-05-01",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Mengontrol kondisi oli mesin, mengisi air radiator jika diperlukan, mengecek kondisi aki, serta menjalankan uji coba (test running) unit."
},
{
  id: 40,
  title: "Maintenance pompa kolam renang dewasa & anak",
  date: "2026-05-01",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Membersihkan strainer, memastikan sirkulasi air berjalan lancar, mengecek tekanan pompa, serta memantau suara dan kinerja motor."
},
{
  id: 41,
  title: "Maintenance Axial Fan 25.2.01, 25.2.02, 22.4.01, 22.4.02",
  date: "2026-05-01",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Membersihkan unit fan, memastikan aliran udara (airflow) lancar, melumasi bearing, serta mengecek getaran motor."
},
{
  id: 42,
  title: "Maintenance Kwh Listrik Hunian",
  date: "2026-05-01",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Mencatat pemakaian meter listrik, memastikan pembacaan normal, membersihkan area meter, serta mengecek instalasi kelistrikan."
},
{
  id: 43,
  title: "Maintenance List Pintu Utama B & C",
  date: "2026-05-01",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Membersihkan area pintu, memastikan list terpasang kuat, merapikan finishing, dan mengecek kondisi fisik"
},
{
  id: 44,
  title: "Maintenance PC-Server File",
  date: "2026-05-01",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Membersihkan perangkat, melakukan backup data secara berkala, memastikan koneksi jaringan stabil, serta mengecek kapasitas server."
},
{
  id: 45,
  title: "Maintenance PC-Cashier",
  date: "2026-05-01",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Membersihkan perangkat, memastikan sistem berjalan normal, mengecek printer, dan mengontrol jaringan"
},
{
  id: 46,
  title: "Cleaning Ruang Genset & Traffo",
  date: "2026-05-02",
  start: "08:30",
  end: "selesai",
  division: "TR & OPS",
  description: "Membersihkan area ruang genset dan trafo, memastikan area bebas dari debu dan kotoran, serta menjaga kerapihan dan keamanan lingkungan kerja."
},
{
  id: 47,
  title: "Cleaning Totem depan Indomart",
  date: "2026-05-03",
  start: "08:30",
  end: "selesai",
  division: "TR & OPS",
  description: "Membersihkan permukaan totem, memastikan tampilan tetap bersih dan terbaca jelas, serta menjaga kerapihan area sekitarnya."
},
{
  id: 48,
  title: "Vouching data audit & Cash Opname Audit Tahun Buku 2025",
  date: "2026-05-04",
  start: "08:30",
  end: "selesai",
  division: "F & A",
  description: "Melakukan pencocokan data transaksi dengan bukti pendukung (vouching), serta melaksanakan cash opname untuk memastikan kesesuaian antara saldo kas fisik dan pencatatan."
},
{
  id: 49,
  title: "Drafting LK 2025 Audited",
  date: "2026-05-07",
  start: "08:30",
  end: "selesai",
  division: "F & A",
  description: "Menyusun draft laporan keuangan tahun 2025 yang telah diaudit sebagai bagian dari proses pelaporan dan evaluasi kinerja keuangan perusahaan."
},
{
  id: 50,
  title: "Maintenance PC-TR & TOKEN",
  date: "2026-05-08",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Membersihkan perangkat, memastikan sistem berjalan normal, mengecek printer, serta mengontrol koneksi jaringan."
},
{
  id: 51,
  title: "Maintenance Warm Generator Set",
  date: "2026-05-08",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Mengontrol oli mesin, mengisi air radiator bila perlu, mengecek aki, dan menjalankan test running unit"
},
{
  id: 52,
  title: "Maintenance Booster Pump B",
  date: "2026-05-08",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Mengecek tekanan pompa, melumasi komponen mekanik, memastikan aliran air normal, serta mengontrol suara mesin."
},
{
  id: 53,
  title: "Maintenance Panel Lift A & C",
  date: "2026-05-08",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Memastikan panel kontrol berfungsi normal, membersihkan panel, mengecek indikator, serta memastikan suplai listrik stabil."
},
{
  id: 54,
  title: "Maintenance Flood Pump 1 & 2",
  date: "2026-05-08",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Mengetes sistem otomatis, memastikan pompa berfungsi dengan baik, membersihkan area sump pit, serta mengecek pelampung level air."
},
{
  id: 55,
  title: "Maintenance Panel Booster Pump B",
  date: "2026-05-08",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Membersihkan panel, mengencangkan kabel wiring, memastikan indikator berfungsi normal, serta mengecek sistem proteksi (overload)."
},
{
  id: 56,
  title: "Maintenance List Pintu Utama B & C",
  date: "2026-05-08",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Membersihkan area pintu, memastikan list terpasang kuat, merapikan finishing, serta mengecek kondisi fisik."
},
{
  id: 57,
  title: "Maintenance Exhaust Fan",
  date: "2026-05-08",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Membersihkan unit fan, memastikan aliran udara lancar, mengecek kondisi motor, serta mengontrol performa exhaust."
},
{
  id: 58,
  title: "Maintenance Kwh Listrik Hunian",
  date: "2026-05-08",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Mencatat pemakaian meter, memastikan pembacaan normal, membersihkan area meter, dan mengecek instalasi"
},
{
  id: 59,
  title: "Meeting Monthly Report Periode April All Dept",
  date: "2026-05-08",
  start: "08:30",
  end: "selesai",
  division: "HRD GA",
  description: "Kegiatan rapat rutin antar departemen untuk membahas laporan kinerja selama periode berjalan. Setiap tim menyampaikan pencapaian, kendala yang dihadapi, serta merumuskan solusi dan rencana tindak lanjut guna meningkatkan kinerja operasional."
},
{
  id: 60,
  title: "Cleaning Tangga Exit A",
  date: "2026-05-09",
  start: "08:30",
  end: "selesai",
  division: "TR & OPS",
  description: "Membersihkan area tangga darurat Exit A, memastikan kebersihan lantai, pegangan, dan sudut area, serta menjaga keamanan dan kenyamanan akses evakuasi."
},
{
  id: 61,
  title: "Cleaning Tangga Exit C",
  date: "2026-05-10",
  start: "08:30",
  end: "selesai",
  division: "TR & OPS",
  description: "Membersihkan area tangga darurat Exit C, memastikan kebersihan dan kerapihan area, serta menjaga fungsi jalur evakuasi tetap optimal."
},
{
  id: 62,
  title: "Reminder Pembayaran IPL",
  date: "2026-05-10",
  start: "08:30",
  end: "selesai",
  division: "F & A",
  description: "Mengirimkan informasi melalui WhatsApp Blast kepada unit yang belum melakukan pembayaran IPL hingga periode II (April–Juni 2026) sebagai pengingat sebelum jatuh tempo."
},
{
  id: 63,
  title: "Cut Off Utility Komersil",
  date: "2026-05-12",
  start: "08:30",
  end: "selesai",
  division: "F & A",
  description: "Mengirimkan pemberitahuan kepada unit komersial yang memiliki tunggakan IPL terkait pemberlakuan penghentian sementara layanan sebagai bentuk penegasan kebijakan pembayaran."
},
{
  id: 64,
  title: "Donor Darah",
  date: "2026-05-12",
  start: "08:30",
  end: "selesai",
  division: "HRD GA",
  description: `Kegiatan donor darah ini dilaksanakan sebagai bentuk kepedulian sosial dan kontribusi nyata dalam membantu ketersediaan stok darah di Unit Donor Darah (UDD) PMI Sumedang. Donor darah tidak hanya bermanfaat bagi penerima, namun juga memberikan manfaat Kesehatan bagi pendonor. Kegiatan ini juga merupakan agenda rutin yang dilaksanakan setiap 3 bulan sekali sebagai bentuk komitmen berkelanjutan untuk mendukung kebutuhan darah dan meningkatkan kesadaran akan pentingnya donor darah. 
Adapun target peserta adalah para pemilik & penghuni, karyawan BM, mitra kerja, pelaku usaha, warga sekitar dan umum.`
},
{
  id: 65,
  title: "Reminder Pembayaran IPL (After Due Date)",
  date: "2026-05-15",
  start: "08:30",
  end: "selesai",
  division: "F & A",
  description: "Mengirimkan pemberitahuan lanjutan kepada unit yang belum melakukan pembayaran IPL setelah melewati tanggal jatuh tempo sebagai tindak lanjut penagihan."
},
{
  id: 66,
  title: "Water Tank A2",
  date: "2026-05-15",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Membersihkan area tangki, memastikan level air dalam kondisi normal, mengecek valve, serta memastikan tidak terdapat kebocoran."
},
{
  id: 67,
  title: "Warm Generator Set",
  date: "2026-05-15",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Mengontrol oli mesin, mengisi air radiator bila perlu, mengecek aki, dan menjalankan test running unit"
},
{
  id: 68,
  title: "TV Media di depan lift A",
  date: "2026-05-15",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Membersihkan unit TV, memastikan tampilan display normal, merapikan kabel HDMI, serta memastikan suplai listrik stabil."
},
{
  id: 69,
  title: "Maintenance Flood Pump 3",
  date: "2026-05-15",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Mengetes sistem otomatis, memastikan pompa bekerja normal, membersihkan area sump pit, serta mengecek pelampung level."
},
{
  id: 70,
  title: "Maintenance Garden Pump",
  date: "2026-05-15",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Memastikan tekanan air stabil, membersihkan jalur distribusi, mengecek potensi kebocoran, serta mengontrol performa pompa."
},
{
  id: 71,
  title: "Maintenance STP 1 & 2",
  date: "2026-05-15",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Membersihkan area kerja, memastikan pompa transfer berfungsi normal, mengecek aerasi blower, serta mengontrol level air."
},
{
  id: 72,
  title: "Maintenance Air Curtain",
  date: "2026-05-15",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Membersihkan filter, memastikan hembusan udara normal, mengecek motor fan, serta merapikan unit."
},
{
  id: 73,
  title: "Maintenance Pintu Tangga Darurat",
  date: "2026-05-15",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Melumasi engsel, memastikan door closer berfungsi normal, mengecek handle, serta memastikan pintu dapat menutup dengan sempurna."
},
{
  id: 74,
  title: "Maintenance Panel Penerangan Koridor",
  date: "2026-05-15",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Mengontrol MCB, mengganti lampu yang mati, membersihkan panel, serta memastikan jalur penerangan berfungsi dengan baik."
},
{
  id: 75,
  title: "Maintenance Panel Distribusi Hunian",
  date: "2026-05-15",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Mengontrol beban listrik, mengencangkan terminal, membersihkan panel, serta memastikan tegangan tetap stabil."
},
{
  id: 76,
  title: "Maintenance Kwh Listrik Hunian",
  date: "2026-05-15",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Mencatat pemakaian meter, memastikan pembacaan normal, membersihkan area meter, dan mengecek instalasi"
},
{
  id: 77,
  title: "Maintenance Pipa Riser",
  date: "2026-05-15",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Memastikan tekanan pipa normal, mengecek sambungan, membersihkan area valve, serta mengontrol potensi kebocoran."
},
{
  id: 78,
  title: "Maintenance PC-RECEIPTIONIST & OFFICE ENG",
  date: "2026-05-15",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Membersihkan perangkat, memastikan sistem berjalan normal, mengecek printer, serta mengontrol jaringan."
},
{
  id: 79,
  title: "Cleaning Tangga Darurat A",
  date: "2026-05-16",
  start: "08:30",
  end: "selesai",
  division: "TR & OPS",
  description: "Membersihkan area tangga darurat, memastikan kebersihan dan keamanan akses evakuasi."
},
{
  id: 80,
  title: "Cleaning Tangga Darurat A",
  date: "2026-05-17",
  start: "08:30",
  end: "selesai",
  division: "TR & OPS",
  description: "Kegiatan rutin yang dilaksanakan sebagai bentuk kepedulian terhadap kebersihan dan kerapihan lingkungan kerja guna menciptakan area yang nyaman dan sehat."
},
{
  id: 81,
  title: "Bersih-bersih Bersama (Selasa Bersih)",
  date: "2026-05-19",
  start: "08:30",
  end: "selesai",
  division: "HRD GA",
  description: "Kegiatan Bersih-Bersih Bersama (Selasa Bersih) merupakan program yang dilaksanakan sebagai bentuk kepedulian terhadap kebersihan dan kerapihan lingkungan kerja."
},
{
  id: 82,
  title: "Release Inovoice Bulanan Komersil",
  date: "2026-04-21",
  start: "08:30",
  end: "selesai",
  division: "F & A",
  description: "Pengiriman Invoice kirim ke unit & via alamat office."
},
{
  id: 83,
  title: "TV Media di depan lift B",
  date: "2026-05-22",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Membersihkan unit TV, memastikan display berfungsi normal, merapikan kabel HDMI, serta memastikan suplai listrik stabil."
},
{
  id: 84,
  title: "Warm Generator Set",
  date: "2026-05-22",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Mengontrol oli mesin, mengisi air radiator bila perlu, mengecek aki, dan menjalankan test running unit"
},
{
  id: 85,
  title: "Maintenance STP 3 & 4",
  date: "2026-05-22",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Membersihkan area kerja, memastikan pompa transfer berfungsi normal, mengecek aerasi blower, serta mengontrol level air."
},
{
  id: 86,
  title: "Maintenance Kwh Listrik Hunian",
  date: "2026-05-22",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Mencatat pemakaian meter, memastikan pembacaan normal, membersihkan area meter, dan mengecek instalasi"
},
{
  id: 87,
  title: "Maintenance Pipa Riser",
  date: "2026-05-22",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Memastikan tekanan pipa normal, mengecek sambungan, membersihkan area valve, dan mengontrol kebocoran"
},
{
  id: 88,
  title: "Maintenance PC-lift access & security basement",
  date: "2026-05-22",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Membersihkan perangkat, memastikan sistem akses normal, mengecek software, dan mengontrol jaringan"
},
{
  id: 89,
  title: "Cleaning kaca kanopi depan lobby",
  date: "2026-05-23",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Membersihkan kaca kanopi, memastikan bebas dari debu dan noda, serta menjaga tampilan area lobby tetap rapi dan representatif."
},
{
  id: 90,
  title: "Senam sehat karyawan",
  date: "2026-05-26",
  start: "08:30",
  end: "selesai",
  division: "ENG",
  description: "Kegiatan Senam Sehat Karyawan merupakan program yang diselenggarakan sebagai upaya untuk menjaga kebugaran dan kesehatan jasmani seluruh karyawan. Dilaksanakan kondisional."
},
  {
    id: 91,
    title: "Cleaning Kaca Kanopi Selatan & Atap Ruang Fitness",
    date: "2026-06-02",
    start: "08:30",
    end: "selesai",
    division: "TR & Operasional",
    description: "Membersihkan kaca kanopi, memastikan bebas dari debu dan noda, serta menjaga tampilan area lobby tetap rapi dan representatif."
  },
  {
    id: 92,
    title: "Maintenance Pompa kolam ikan hias A",
    date: "2026-06-02",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pengecekan tekanan pompa, pembersihan filter dan memastikan aliran air normal"
  },
  {
    id: 93,
    title: "Maintenance Warm Generator Set",
    date: "2026-06-02",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Running test genset, pengecekan level oli, aki dan sistem pendingin"
  },
  {
    id: 94,
    title: "Koordinasi online dengan audit untuk LK 2026",
    date: "2026-06-03",
    start: "08:30",
    end: "selesai",
    division: "Finance",
    description: "Followup drafting audit LK 2025"
  },
  {
    id: 95,
    title: "Collect data untuk closing Mei 2026",
    date: "2026-06-04",
    start: "08:30",
    end: "selesai",
    division: "Finance",
    description: "Collect data tim finance dan rekonsil"
  },
  {
    id: 96,
    title: "Finalisasi data closing Mei 2026",
    date: "2026-06-05",
    start: "08:30",
    end: "selesai",
    division: "Finance",
    description: "Update In out Mei untuk upload BMS"
  },
  {
    id: 97,
    title: "Cleaning Tangga Exit A",
    date: "2026-06-06",
    start: "08:30",
    end: "selesai",
    division: "TR & Operasional",
    description: "Membersihkan area tangga Exit A, memastikan kebersihan lantai, pegangan, dan sudut area, serta menjaga keamanan dan kenyamanan akses evakuasi."
  },
  {
    id: 98,
    title: "Cleaning Tangga Exit C",
    date: "2026-06-07",
    start: "08:30",
    end: "selesai",
    division: "TR & Operasional",
    description: "Membersihkan area tangga Exit C, memastikan kebersihan lantai, pegangan, dan sudut area, serta menjaga keamanan dan kenyamanan akses evakuasi."
  },
  {
    id: 99,
    title: "Maintenance Pompa kolam ikan hias B",
    date: "2026-06-09",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pemeriksaan kondisi pompa dan pembersihan area suction pompa"
  },
  {
    id: 100,
    title: "Maintenance Warm Generator Set",
    date: "2026-06-09",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Running test genset, pengecekan level oli, aki dan sistem pendingin"
  },
  {
    id: 101,
    title: "Maintenance Gondola",
    date: "2026-06-09",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pemeriksaan wire rope, tombol kontrol dan sistem keamanan gondola"
  },
  {
    id: 102,
    title: "Maintenance Panel listrik dalam hunian",
    date: "2026-06-09",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pemeriksaan MCB, terminal kabel dan fungsi panel listrik unit"
  },
  {
    id: 103,
    title: "Maintenance PRV",
    date: "2026-06-09",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pemeriksaan tekanan air dan fungsi Pressure Reducing Valve"
  },
  {
    id: 104,
    title: "Maintenance Blower PUTR 1 dan 2",
    date: "2026-06-09",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pembersihan blower dan pengecekan suara/getaran mesin"
  },
  {
    id: 105,
    title: "Maintenance PC-SECURITY LOBBY",
    date: "2026-06-09",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pemeriksaan fungsi komputer monitoring dan koneksi jaringan"
  },
  {
    id: 106,
    title: "Maintenance PC-CLEANING SERVICE",
    date: "2026-06-09",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pengecekan perangkat komputer dan pembersihan file temporary sistem"
  },
  {
    id: 107,
    title: "Reminder Pembayaran IPL (Sebelum Jatuh Tempo 15 Juni 2026)",
    date: "2026-06-10",
    start: "08:30",
    end: "selesai",
    division: "Finance",
    description: "Mengirimkan informasi melalui WhatsApp Blast kepada unit yang belum melakukan pembayaran IPL hingga periode II (April–Juni 2026) sebagai pengingat sebelum jatuh tempo."
  },
  {
    id: 108,
    title: "Cut Off Utility Komersil",
    date: "2026-06-12",
    start: "08:30",
    end: "selesai",
    division: "Finance",
    description: "Mengirimkan pemberitahuan kepada unit komersial yang memiliki tunggakan IPL terkait pemberlakuan penghentian sementara layanan sebagai bentuk penegasan kebijakan pembayaran."
  },
  {
    id: 109,
    title: "Cleaning Tangga Darurat A",
    date: "2026-06-13",
    start: "08:30",
    end: "selesai",
    division: "TR & Operasional",
    description: "Membersihkan area tangga darurat, memastikan kebersihan dan keamanan akses evakuasi."
  },
  {
    id: 110,
    title: "Cleaning Tangga Darurat C",
    date: "2026-06-14",
    start: "08:30",
    end: "selesai",
    division: "TR & Operasional",
    description: "Membersihkan area tangga darurat, memastikan kebersihan dan keamanan akses evakuasi."
  },
  {
    id: 111,
    title: "Maintenance Male Toilet",
    date: "2026-06-16",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pemeriksaan exhaust fan, lampu dan kebersihan area toilet pria"
  },
  {
    id: 112,
    title: "Maintenance Female Toilet",
    date: "2026-06-16",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pengecekan sanitasi, fungsi flush toilet serta kondisi plumbing"
  },
  {
    id: 113,
    title: "Maintenance Warm Generator Set",
    date: "2026-06-16",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Running test genset, pengecekan level oli, aki dan sistem pendingin"
  },
  {
    id: 114,
    title: "Maintenance Panel Utama Tegangan Rendah (PUTR)",
    date: "2026-06-16",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pemeriksaan indikator panel, pengencangan terminal dan pengecekan arus beban"
  },
  {
    id: 115,
    title: "Maintenance Capacitor Bank",
    date: "2026-06-16",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pemeriksaan kapasitor, kontaktor dan pengecekan faktor daya"
  },
  {
    id: 116,
    title: "Maintenance AC split",
    date: "2026-06-16",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pembersihan filter indoor dan pengecekan suhu pendingin serta pemeriksaan tekanan freon dan fungsi drainase AC"
  },
  {
    id: 117,
    title: "Maintenance Panel Lift A dan C",
    date: "2026-06-16",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pengecekan MCB, indikator panel dan kebersihan panel lift A serta Pemeriksaan sistem kontrol lift C dan pengencangan kabel panel"
  },
  {
    id: 118,
    title: "Maintenance Panel listrik dalam hunian",
    date: "2026-06-16",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pemeriksaan MCB, terminal kabel dan fungsi panel listrik unit"
  },
  {
    id: 119,
    title: "Cleaning Kanopi Orange dan Totem",
    date: "2026-06-20",
    start: "08:30",
    end: "selesai",
    division: "TR & Operasional",
    description: "Membersihkan permukaan totem, memastikan tampilan tetap bersih dan terbaca jelas, serta menjaga kerapihan area sekitarnya."
  },
  {
    id: 120,
    title: "Cleaning Ruang Genset dan Ruang Traffo",
    date: "2026-06-21",
    start: "08:30",
    end: "selesai",
    division: "TR & Operasional",
    description: "Membersihkan area ruang genset dan trafo, memastikan area bebas dari debu dan kotoran, serta menjaga kerapihan dan keamanan lingkungan kerja."
  },
  {
    id: 121,
    title: "Release Invoice IPL Retail Periode Juni 2026",
    date: "2026-06-21",
    start: "08:30",
    end: "selesai",
    division: "Finance",
    description: "Pengiriman Invoice kirim ke unit & via alamat office."
  },
  {
    id: 122,
    title: "Reminder Pembayaran IPL (After Due Date)",
    date: "2026-06-22",
    start: "08:30",
    end: "selesai",
    division: "Finance",
    description: "Mengirimkan pemberitahuan lanjutan kepada unit yang belum melakukan pembayaran IPL setelah melewati tanggal jatuh tempo sebagai tindak lanjut penagihan."
  },
  {
    id: 123,
    title: "Maintenance Transformator Distribusi (Trafo)",
    date: "2026-06-23",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pemeriksaan temperatur trafo dan kondisi kabel terminasi"
  },
  {
    id: 124,
    title: "Maintenance AC split",
    date: "2026-06-23",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pengecekan performa outdoor unit dan arus kompresor"
  },
  {
    id: 125,
    title: "Maintenance Panel listrik dalam hunian",
    date: "2026-06-23",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pemeriksaan MCB, terminal kabel dan fungsi panel listrik unit"
  },
  {
    id: 126,
    title: "Cleaning Kaca Kanopi dan Cutter Area Luar Kolam Renang",
    date: "2026-06-27",
    start: "08:30",
    end: "selesai",
    division: "TR & Operasional",
    description: "Membersihkan kaca kanopi dan area cutter luar kolam renang dari lumut atau kotoran demi menjaga kebersihan lingkungan kolam."
  },
  {
    id: 127,
    title: "Sweeping Sampah Area Top Floor",
    date: "2026-06-28",
    start: "08:30",
    end: "selesai",
    division: "TR & Operasional",
    description: "Melakukan pembersihan berkala dan sweeping sampah di area top floor untuk memastikan saluran air bersih dan bebas dari genangan."
  },
  {
    id: 128,
    title: "Maintenance Kwh Listrik hunian",
    date: "2026-06-29",
    start: "08:30",
    end: "selesai",
    division: "ENG",
    description: "Pencatatan meter listrik dan pengecekan kestabilan tegangan"
  },
{
  id: 129,
  title: "Release Invoice IPL Periode Juli - September 2026",
  date: "2026-07-01",
  start: "08:00",
  end: "selesai",
  division: "Finance",
  description: "Pengiriman Invoice via WhatsApp Blast, email, dan alamat tujuan."
},
{
  id: 130,
  title: "Maintenance Tangki Solar",
  date: "2026-07-01",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan fungsi umum, kondisi fisik tangki solar, serta pembersihan rutin."
},
{
  id: 131,
  title: "Maintenance CCTV Koridor",
  date: "2026-07-01",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan fungsi CCTV koridor, kualitas gambar, koneksi, serta pembersihan kamera."
},
{
  id: 132,
  title: "Maintenance AC Split",
  date: "2026-07-01",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pembersihan filter, pengecekan tekanan refrigeran, kondisi indoor dan outdoor unit, serta fungsi pendinginan."
},
{
  id: 133,
  title: "Maintenance Booster A",
  date: "2026-07-01",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Cek tekanan air, bersihkan strainer/filter, dan cek kebocoran."
},
{
  id: 134,
  title: "Maintenance Panel Booster Pump A",
  date: "2026-07-01",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan panel kontrol Booster Pump A, sambungan listrik, indikator, dan fungsi operasional."
},
{
  id: 135,
  title: "Maintenance Warm Generator Set",
  date: "2026-07-02",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Cek oli, air radiator, accu, dan test run tanpa beban."
},
{
  id: 136,
  title: "Maintenance NVR CCTV Koridor 01 dan 05",
  date: "2026-07-02",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan visual, pengujian fungsi audio/video, serta pembersihan unit NVR CCTV."
},
{
  id: 137,
  title: "Maintenance AC Booster A",
  date: "2026-07-02",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan kondisi AC Booster A, fungsi operasional, serta pembersihan unit."
},
{
  id: 138,
  title: "Maintenance Pompa Transfer 1",
  date: "2026-07-02",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan kondisi pompa, tekanan, kebocoran, dan fungsi operasional."
},
{
  id: 139,
  title: "Maintenance NVR CCTV Koridor 02, 03 dan 04",
  date: "2026-07-03",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan visual, pengujian fungsi audio/video, serta pembersihan unit NVR CCTV."
},
{
  id: 140,
  title: "Maintenance Panel Listrik Dalam Hunian",
  date: "2026-07-03",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan panel listrik, terminal, MCB, dan memastikan sistem kelistrikan hunian berfungsi dengan baik."
},
{
  id: 141,
  title: "Maintenance Pompa Transfer 2",
  date: "2026-07-03",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan kondisi pompa, tekanan, kebocoran, dan fungsi operasional."
},
{
  id: 142,
  title: "Maintenance PC-HEAD TR",
  date: "2026-07-03",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan fungsi umum, kondisi fisik perangkat, pembaruan sistem bila diperlukan, serta pembersihan rutin."
},
{
  id: 143,
  title: "Maintenance PC-STAFF IT",
  date: "2026-07-03",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan fungsi umum, kondisi fisik perangkat, pembaruan sistem bila diperlukan, serta pembersihan rutin."
},
{
  id: 144,
  title: "Maintenance PC-AR",
  date: "2026-07-03",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan fungsi umum, kondisi fisik perangkat, pembaruan sistem bila diperlukan, serta pembersihan rutin."
},
{
  id: 145,
  title: "Maintenance PC-Purchasing",
  date: "2026-07-03",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan fungsi umum, kondisi fisik perangkat, pembaruan sistem bila diperlukan, serta pembersihan rutin."
},
{
  id: 146,
  title: "Maintenance PC-AP",
  date: "2026-07-03",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan fungsi umum, kondisi fisik perangkat, pembaruan sistem bila diperlukan, serta pembersihan rutin."
},
{
  id: 147,
  title: "Maintenance PC-HEAD FINANCE",
  date: "2026-07-03",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan fungsi umum, kondisi fisik perangkat, pembaruan sistem bila diperlukan, serta pembersihan rutin."
},
{
  id: 148,
  title: "Cleaning Ruang Genset dan Traffo",
  date: "2026-07-05",
  start: "08:00",
  end: "selesai",
  division: "TR & OPS",
  description: "Membersihkan area ruang genset dan trafo, memastikan area bebas debu dan kotoran, serta menjaga kerapihan dan keamanan lingkungan kerja."
},
{
  id: 149,
  title: "Maintenance Pipa Filtrasi 1",
  date: "2026-07-07",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan kondisi pipa filtrasi, sambungan, aliran air, serta memastikan tidak terdapat kebocoran."
},
{
  id: 150,
  title: "Maintenance Panel Listrik Dalam Hunian",
  date: "2026-07-07",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan panel listrik, terminal, MCB, dan memastikan sistem kelistrikan hunian berfungsi dengan baik."
},
{
  id: 151,
  title: "Meeting Monthly Report All Dept Periode Juni",
  date: "2026-07-08",
  start: "14:00",
  end: "selesai",
  division: "HRD & GA",
  description: "Meeting terkait monthly report seluruh departemen periode Juni sekaligus pembahasan three monthly report."
},
{
  id: 152,
  title: "Maintenance Pipa Filtrasi 2",
  date: "2026-07-08",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan kondisi pipa filtrasi, sambungan, aliran air, serta memastikan tidak terdapat kebocoran."
},
{
  id: 153,
  title: "Maintenance Pipa Filtrasi 3",
  date: "2026-07-09",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan kondisi pipa filtrasi, sambungan, aliran air, serta memastikan tidak terdapat kebocoran."
},
{
  id: 154,
  title: "Reminder Pembayaran IPL (Sebelum Jatuh Tempo 15 Juli 2026)",
  date: "2026-07-10",
  start: "08:00",
  end: "selesai",
  division: "Finance",
  description: "Mengirimkan informasi melalui WhatsApp Blast kepada unit yang belum melakukan pembayaran IPL periode Juli–September 2026 sebagai pengingat sebelum jatuh tempo."
},
{
  id: 155,
  title: "Cleaning Tangga Exit Tower A",
  date: "2026-07-11",
  start: "08:00",
  end: "selesai",
  division: "TR & OPS",
  description: "Membersihkan area tangga Exit Tower A, memastikan kebersihan lantai, pegangan tangga, dan area sekitar untuk menjaga keamanan jalur evakuasi."
},
{
  id: 156,
  title: "Cleaning Tangga Exit Tower C",
  date: "2026-07-12",
  start: "08:00",
  end: "selesai",
  division: "TR & OPS",
  description: "Membersihkan area tangga Exit Tower C, memastikan kebersihan lantai, pegangan tangga, dan area sekitar untuk menjaga keamanan jalur evakuasi."
},
{
  id: 157,
  title: "Maintenance Heat Detector",
  date: "2026-07-13",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan fungsi heat detector, indikator, sensitivitas sensor, serta pembersihan perangkat."
},
{
  id: 158,
  title: "Maintenance Jockey Pump",
  date: "2026-07-14",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan tekanan, fungsi pompa, panel kontrol, serta memastikan sistem bekerja normal."
},
{
  id: 159,
  title: "Maintenance Pipa Filtrasi 4",
  date: "2026-07-17",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan kondisi pipa filtrasi, sambungan, aliran air, serta memastikan tidak terdapat kebocoran."
},
{
  id: 160,
  title: "Maintenance Elektrik Pump",
  date: "2026-07-17",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan fungsi pompa elektrik, panel kontrol, motor, serta kondisi operasional."
},
{
  id: 161,
  title: "Maintenance Diesel Pump",
  date: "2026-07-17",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan mesin diesel, oli, bahan bakar, aki, serta melakukan test run."
},
{
  id: 162,
  title: "Maintenance Pressure Tank",
  date: "2026-07-17",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan tekanan tangki, valve, pressure gauge, dan memastikan tidak terjadi kebocoran."
},
{
  id: 163,
  title: "Maintenance Panel Listrik Dalam Hunian",
  date: "2026-07-17",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan panel listrik, terminal, MCB, dan memastikan sistem kelistrikan hunian berfungsi dengan baik."
},
{
  id: 164,
  title: "Maintenance Fan Trash Room 1 & 2",
  date: "2026-07-17",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan fungsi exhaust fan, pembersihan baling-baling, motor fan, dan memastikan sirkulasi udara berjalan optimal."
},
{
  id: 165,
  title: "Membuat Surat Undangan dan Sponsorship Kegiatan Donor Darah",
  date: "2026-07-20",
  start: "08:00",
  end: "selesai",
  division: "HRD & GA",
  description: "Membuat dan membagikan surat undangan serta sponsorship kegiatan donor darah kepada tokoh masyarakat dan mitra kerja."
},
{
  id: 166,
  title: "Selasa Bersih",
  date: "2026-07-21",
  start: "08:30",
  end: "selesai",
  division: "HRD & GA",
  description: "Kegiatan bersih-bersih bersama sebagai bentuk kepedulian terhadap kebersihan dan kerapihan lingkungan kerja."
},
{
  id: 167,
  title: "Reminder Pembayaran IPL (After Due Date)",
  date: "2026-07-22",
  start: "08:00",
  end: "selesai",
  division: "Finance",
  description: "Mengirimkan pemberitahuan lanjutan kepada unit yang belum melakukan pembayaran IPL setelah melewati tanggal jatuh tempo."
},
{
  id: 168,
  title: "Maintenance PC-HRD GA LEGAL",
  date: "2026-07-22",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan fungsi umum, kondisi fisik perangkat, pembaruan sistem bila diperlukan, serta pembersihan rutin."
},
{
  id: 169,
  title: "Maintenance PC-Server File",
  date: "2026-07-22",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan fungsi server file, kondisi penyimpanan, performa sistem, serta pembersihan perangkat."
},
{
  id: 170,
  title: "Maintenance PC-Cashier",
  date: "2026-07-22",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan fungsi umum, kondisi fisik perangkat, pembaruan sistem bila diperlukan, serta pembersihan rutin."
},
{
  id: 171,
  title: "Maintenance PC-Token",
  date: "2026-07-22",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan fungsi umum, kondisi fisik perangkat, pembaruan sistem bila diperlukan, serta pembersihan rutin."
},
{
  id: 172,
  title: "Maintenance PC-Office ENG",
  date: "2026-07-22",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan fungsi umum, kondisi fisik perangkat, pembaruan sistem bila diperlukan, serta pembersihan rutin."
},
{
  id: 173,
  title: "Maintenance PC-Security Basement",
  date: "2026-07-22",
  start: "08:00",
  end: "selesai",
  division: "ENG",
  description: "Pemeriksaan fungsi umum, kondisi fisik perangkat, pembaruan sistem bila diperlukan, serta pembersihan rutin."
},
{
  id: 174,
  title: "Cleaning Kaca Kanopi Depan Lobby",
  date: "2026-07-25",
  start: "08:00",
  end: "selesai",
  division: "TR & OPS",
  description: "Membersihkan kaca kanopi depan lobby agar tetap bersih, bening, dan memberikan tampilan yang rapi."
},
{
  id: 175,
  title: "Cleaning Kanopi In dan Out",
  date: "2026-07-26",
  start: "08:00",
  end: "selesai",
  division: "TR & OPS",
  description: "Membersihkan area kanopi jalur masuk dan keluar kendaraan agar tetap bersih, rapi, dan nyaman bagi pengguna."
},
{
  id: 176,
  title: "Cleaning Totem Depan Indomart",
  date: "2026-07-26",
  start: "08:00",
  end: "selesai",
  division: "TR & OPS",
  description: "Membersihkan permukaan totem, memastikan tampilan tetap bersih dan terbaca jelas, serta menjaga kerapihan area sekitarnya."
}
];
