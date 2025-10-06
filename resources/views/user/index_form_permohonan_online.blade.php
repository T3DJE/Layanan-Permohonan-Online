<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Layanan Permohonan Online</title>
    <link rel="stylesheet" href="{{ asset('css/index_form_permohonan_online.css') }}">
</head>

<body>
    <img src="{{ asset('image-content/banner.svg') }}" class="banner-image" />
    <div class="component">
        <div class="top-component">
            <div class="tc_1">
                <p id="title-main">Layanan Permohonan Online</p>
                <p>Dinas Komunikasi Informatika Persandian dan Statistik Kabupaten Kapuas |</p>
                <p>Penyelenggara Bidang E-Goverment</p>
            </div>
            <div class="tc_2">
                <div class="circle"></div>
                <div class="circle"></div>
                <div class="circle"></div>
            </div>
        </div>
        <div class="middle-content">
            <div class="p1-content" id="today-date"></div>
            <div class="p2-content">
                <select id="lang-selector" class="select_language">
                    <option value="id" data-flag="{{ asset('image-content/id.svg') }}">ID</option>
                    <option value="en" data-flag="{{ asset('image-content/en.svg') }}">EN</option>
                </select>
            </div>
        </div>
        <div class="content-component">
            <form action="{{ route('tambah_data_pendaftaran') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="1st-question">
                    <div class="numeric_question">
                        <p>1</p>
                        <p id="q1-title">Jenis Surat Permohonan</p>
                    </div>
                    <div class="title_input_1">
                        <p id="q1-label">Tipe Surat Permohonan</p>
                    </div>
                    <select name="form_tipe_surat_permohonan" class="select_tipe">
                        @foreach ($tipe_surat_permohonan as $item)
                            <option value="{{ $item->id }}">{{ $item->tipe_surat_permohonan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="2nd-question">
                    <div class="numeric_question">
                        <p>2</p>
                        <p id="q2-title">ID Pemohon</p>
                    </div>
                </div>
                <div class="title_input_2" id="">
                    <p id="label-instansi">Instansi Pemohon</p>
                    <p>*</p>
                </div>
                <input type="text" name="instansi_pemohon" id="input-instansi" placeholder="Masukkan Nama Instansi"
                    required />
                <div class="title_input_2" id="">
                    <p id="label-nama">Nama Lengkap</p>
                    <p>*</p>
                </div>
                <input type="text" name="nama_lengkap" id="input-nama" placeholder="Masukkan Nama Lengkap"
                    required />
                <div class="title_input_2" id="">
                    <p id="label-nip">NIP (Nomor Induk Pegawai)</p>
                    <p>*</p>
                </div>
                <input type="text" name="nomor_induk_pegawai" id="input-nip" placeholder="Masukkan NIP" required
                    min="1" max="18" />
                <div class="title_input_2" id="">
                    <p id="label-jabatan">Jabatan</p>
                    <p>*</p>
                </div>
                <input type="text" name="jabatan" id="input-jabatan" placeholder="Masukkan Jabatan" required />
                <div class="title_input_2" id="">
                    <p id="label-telepon">No. Telepon / Whatsapp</p>
                    <p>*</p>
                </div>
                <input type="text" name="nomor_telepon" id="input-telepon" placeholder="Masukkan Nomor Telepon"
                    required />
                <div class="title_input_2" id="">
                    <p id="label-upload">Unggah Surat Permohonan</p>
                    <p>*</p>
                </div>
                <div class="upload-container">
                    <input type="file" name="file_pdf" required class="file" id="file-input" accept=".pdf" style="display: none;" />

                    <div class="drop-area" id="drop-area">
                        <div class="upload-icon">
                            <img src="{{ asset('image-content/upload.svg') }}"/>
                        </div>

                        <div class="upload-text">
                            <p>Seret & lepas berkas</p>
                            <strong>PDF</strong>
                            <p>atau <a id="browse-link">telusuri file</a> di komputer Anda</p>
                        </div>
                    </div>

                    <div class="file-info" id="file-info-display">
                        Berkas terpilih: <span id="file-name"></span>
                    </div>
                </div>
                <p class="warn">* Harap mengisi form dengan lengkap. Setelah data dikirim, pengiriman ulang tidak diperkenankan</p>
                <button type="submit" class="submit" id="btn-submit">Kirim</button>
            </form>
        </div>
    </div>

    <script>
        // translate

        const translations = {
            id: {
                titleMain: "Layanan Permohonan Online",
                q1Title: "Jenis Surat Permohonan",
                q1Label: "Tipe Surat Permohonan",
                q2Title: "ID Pemohon",
                labelInstansi: "Instansi Pemohon",
                labelNama: "Nama Lengkap",
                labelNip: "NIP (Nomor Induk Pegawai)",
                labelJabatan: "Jabatan",
                labelTelepon: "No. Telepon / Whatsapp",
                labelUpload: "Unggah Surat Permohonan",
                btnSubmit: "Kirim",
                placeholderInstansi: "Masukkan Nama Instansi",
                placeholderNama: "Masukkan Nama Lengkap",
                placeholderNip: "Masukkan NIP",
                placeholderJabatan: "Masukkan Jabatan",
                placeholderTelepon: "Masukkan Nomor Telepon"
            },
            en: {
                titleMain: "Online Application Service",
                q1Title: "Type of Application Letter",
                q1Label: "Application Letter Type",
                q2Title: "Applicant ID",
                labelInstansi: "Applicant Institution",
                labelNama: "Full Name",
                labelNip: "Employee ID Number",
                labelJabatan: "Position",
                labelTelepon: "Phone / Whatsapp Number",
                labelUpload: "Upload Application Letter",
                btnSubmit: "Submit",
                placeholderInstansi: "Enter Institution Name",
                placeholderNama: "Enter Full Name",
                placeholderNip: "Enter Employee ID",
                placeholderJabatan: "Enter Position",
                placeholderTelepon: "Enter Phone Number"
            }
        };

        function changeLang(lang) {
            const t = translations[lang];

            document.getElementById('title-main').textContent = t.titleMain;
            document.getElementById('q1-title').textContent = t.q1Title;
            document.getElementById('q1-label').textContent = t.q1Label;
            document.getElementById('q2-title').textContent = t.q2Title;
            document.getElementById('label-instansi').textContent = t.labelInstansi;
            document.getElementById('label-nama').textContent = t.labelNama;
            document.getElementById('label-nip').textContent = t.labelNip;
            document.getElementById('label-jabatan').textContent = t.labelJabatan;
            document.getElementById('label-telepon').textContent = t.labelTelepon;
            document.getElementById('label-upload').textContent = t.labelUpload;
            document.getElementById('btn-submit').textContent = t.btnSubmit;

            document.getElementById('input-instansi').placeholder = t.placeholderInstansi;
            document.getElementById('input-nama').placeholder = t.placeholderNama;
            document.getElementById('input-nip').placeholder = t.placeholderNip;
            document.getElementById('input-jabatan').placeholder = t.placeholderJabatan;
            document.getElementById('input-telepon').placeholder = t.placeholderTelepon;
        }

        //flag

        document.getElementById('lang-selector').addEventListener('change', function() {
            changeLang(this.value);
        });
        const langSelect = document.getElementById('lang-selector');

        function updateFlag() {
            const selectedOption = langSelect.options[langSelect.selectedIndex];
            const flagUrl = selectedOption.getAttribute('data-flag');
            langSelect.style.backgroundImage = `url(${flagUrl})`;
        }
        langSelect.addEventListener('change', updateFlag);
        updateFlag();

        //Day
        function formatTanggalID(date) {
            const hari = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
            const bulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli",
                "Agustus", "September", "Oktober", "November", "Desember"
            ];
            return `${hari[date.getDay()]}, ${date.getDate()} ${bulan[date.getMonth()]} ${date.getFullYear()}`;
        }

        const today = new Date();
        document.getElementById("today-date").textContent = formatTanggalID(today);

        //upload

        const dropArea = document.getElementById('drop-area');
            const fileInput = document.getElementById('file-input');
            const browseLink = document.getElementById('browse-link');
            const fileInfoDisplay = document.getElementById('file-info-display');
            const fileNameSpan = document.getElementById('file-name');
            const saveButton = document.getElementById('save-btn');
            const cancelButton = document.getElementById('cancel-btn');
            let uploadedFile = null;
            /**
             * Mengambil objek File dari input atau drop dan memprosesnya.
             * @param {FileList|File} data
             */
            function processFile(data) {
                let file;
                if (data instanceof FileList) {
                    file = data[0];
                } else {
                    file = data;
                }

                if (!file || file.type !== 'application/pdf') {
                    alert('Hanya berkas PDF (.pdf) yang diperbolehkan.');
                    resetUI();
                    return;
                }
                uploadedFile = file;
                fileNameSpan.textContent = file.name;
                fileInfoDisplay.style.display = 'block';
                saveButton.disabled = false;
                saveButton.classList.add('active');
                dropArea.style.display = 'none';
            }

            function resetUI() {
                uploadedFile = null;
                fileInput.value = '';

                fileNameSpan.textContent = '';
                fileInfoDisplay.style.display = 'none';
                saveButton.disabled = true;
                saveButton.classList.remove('active');
                dropArea.style.display = 'flex';
            }

            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropArea.addEventListener(eventName, preventDefaults, false);
                document.body.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }
            ['dragenter', 'dragover'].forEach(eventName => {
                dropArea.addEventListener(eventName, () => dropArea.classList.add('highlight'), false);
            });
            ['dragleave', 'drop'].forEach(eventName => {
                dropArea.addEventListener(eventName, () => dropArea.classList.remove('highlight'), false);
            });

            dropArea.addEventListener('drop', (e) => {
                let files = e.dataTransfer.files;
                if (files.length) {
                    processFile(files);
                }
            }, false);
            browseLink.addEventListener('click', () => {
                fileInput.click();
            });
            fileInput.addEventListener('change', (e) => {
                if (e.target.files.length) {
                    // e.target.files adalah FileList
                    processFile(e.target.files);
                }
            });
    </script>
</body>

</html>
