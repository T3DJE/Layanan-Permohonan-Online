<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Layanan Permohonan Online</title>
    <link rel="stylesheet" href="{{ asset('css/form_permohonan_online.css') }}">
    <link rel="icon" href="{{ asset('image-content/diskominfologo.png') }}" type="image/png">
</head>

<body>
    <div id="loading-overlay">
        <div id="loading-text">Selamat Datang di Layanan Permohonan Online</div>
        <div class="spinner"></div>
    </div>
    <img src="{{ asset('image-content/banner.svg') }}" alt="banner.svg" class="o-content-banner">
    <div class="main-content">
        <div class="first-content">
            <div class="content-header">
                <div class="content-header-title">
                    <p>Layanan Permohonan Online</p>
                    <p>Dinas Komunikasi Informatika Persandian dan Statistik Kabupaten Kapuas |</p>
                    <p>Penyelenggara Bidang E-Goverment</p>
                </div>
                <div class="content-header-circle">
                    <div class="circle"></div>
                    <div class="circle"></div>
                    <div class="circle"></div>
                </div>
            </div>
        </div>
        <div class="second-content">
            <div class="content-date" id="today-date"></div>
        </div>
        <div class="third-content">
            <div class="content-form">
                <form action="{{ route('tambah_data_pendaftaran') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="content-form-number">
                        <p>1</p>
                        <p>Jenis Surat Permohonan</p>
                    </div>

                    <div class="content-form-item">
                        <label for="fname-select-type">Tipe Surat Permohonan <span
                                class="content-form-item-asterik">*</span></label>
                        <select name="form_tipe_surat_permohonan" id="fname-select-type"
                            class="content-form-select-type">
                            @foreach ($tipe_surat_permohonan as $item)
                                <option value="{{ $item->id }}">{{ $item->tipe_surat_permohonan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="content-form-number">
                        <p>2</p>
                        <p>ID Pemohon</p>
                    </div>

                    <div class="content-form-item">
                        <label for="fname-input-nama-instansi">Nama Instansi <span
                                class="content-form-item-asterik">*</span></label>
                        <input type="text" name="instansi_pemohon" id="fname-input-nama-instansi"
                            placeholder="Masukkan Nama Instansi" required />
                    </div>

                    <div class="content-form-item">
                        <label for="fname-input-nama-lengkap">Nama Lengkap <span
                                class="content-form-item-asterik">*</span></label>
                        <input type="text" name="nama_lengkap" id="fname-input-nama-lengkap"
                            placeholder="Masukkan Nama Lengkap" required />
                    </div>

                    <div class="content-form-item">
                        <label for="fname-input-nomor-induk_pegawai">NIP (Nomor Induk Pegawai)</label>
                        <input type="text" name="nomor_induk_pegawai" id="fname-input-nomor-induk_pegawai"
                            placeholder="Masukkan Nomor Induk Pegawai" min="1" max="18" required />
                    </div>

                    <div class="content-form-item">
                        <label for="fname-input-jabatan">Jabatan <span
                                class="content-form-item-asterik">*</span></label>
                        <input type="text" name="jabatan" id="fname-input-jabatan" placeholder="Masukkan Jabatan"
                            required />
                    </div>

                    <div class="content-form-item">
                        <label for="fname-input-nomor-telepon">No. Telepon / Whatsapp <span
                                class="content-form-item-asterik">*</span></label>
                        <input type="text" name="nomor_telepon" id="fname-input-nomor-telepon"
                            placeholder="Masukkan Nomor Telepon" required />
                    </div>

                    <div class="content-form-item">
                        <label for="fname-input-unggah-surat-permohonan">Unggah Surat Permohonan <span
                                class="content-form-item-asterik">*</span></label>
                    </div>

                    <div class="upload-container">
                        <input type="file" name="file_pdf" required class="file" id="file-input" accept=".pdf"
                            style="display: none;" />

                        <div class="drop-area" id="drop-area">
                            <div class="upload-icon">
                                <img src="{{ asset('image-content/upload.svg') }}" />
                            </div>

                            <div class="upload-text">
                                <p>Seret & lepas berkas</p>
                                <strong>PDF</strong>
                                <p>atau <a id="browse-link">telusuri file</a> di komputer Anda</p>
                            </div>
                        </div>

                        <div class="file-info" id="file-info-display">
                            Berkas terpilih: <span id="file-name"></span>
                            <span id="remove-file"
                                style="cursor:pointer; color:#135296; font-weight:bold; margin-left:15px;">✖</span>
                        </div>
                    </div>


                    <p class="content-form-text-warning">* Harap mengisi form dengan lengkap. Setelah data dikirim,
                        pengiriman ulang tidak
                        diperkenankan</p>
                        <div class="g-recaptcha" data-sitekey="6Le79N8rAAAAAKbtoThKcLhtf5mAiIPN9_aSTb31"></div>
                    <button type="submit" class="content-form-button-submit">Kirim</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <script>
        //Overlay
        window.addEventListener('DOMContentLoaded', () => {
                setTimeout(() => {
                    const overlay = document.getElementById('loading-overlay');
                    overlay.classList.add('hidden');
                    setTimeout(() => overlay.style.display = 'none', 500);
                }, 1000);
            });

        //Day Js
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
        const removeFileBtn = document.getElementById('remove-file');
        let uploadedFile = null;

        function processFile(data) {
            let file = data instanceof FileList ? data[0] : data;
            if (!file || file.type !== 'application/pdf') {
                alert('Hanya berkas PDF (.pdf) yang diperbolehkan.');
                resetUI();
                return;
            }
            uploadedFile = file;
            fileNameSpan.textContent = file.name;
            fileInfoDisplay.style.display = 'block';
            dropArea.style.display = 'none';
        }

        function resetUI() {
            uploadedFile = null;
            fileInput.value = '';
            fileNameSpan.textContent = '';
            fileInfoDisplay.style.display = 'none';
            dropArea.style.display = 'flex';
        }
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, e => {
                e.preventDefault();
                e.stopPropagation();
            }, false);
        });
        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.add('highlight'), false);
        });
        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.remove('highlight'), false);
        });
        dropArea.addEventListener('drop', e => {
            if (e.dataTransfer.files.length) processFile(e.dataTransfer.files);
        });
        browseLink.addEventListener('click', () => fileInput.click());
        fileInput.addEventListener('change', e => {
            if (e.target.files.length) processFile(e.target.files);
        });
        removeFileBtn.addEventListener('click', resetUI);
    </script>
</body>

</html>
