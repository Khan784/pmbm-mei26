@extends('layouts.app')
@section('title', 'Formulir Pendaftaran Murid Baru')
@section('meta_description', 'Isi formulir pendaftaran murid baru secara online.')

@section('content')
<div class="page-hero">
  <div class="container">
    <div class="breadcrumb">
      <a href="{{ route('home') }}">Beranda</a>
      <span>›</span>
      <span>Formulir Pendaftaran</span>
    </div>
    <h1>Formulir Pendaftaran Murid Baru</h1>
    <p>Isi data berikut dengan benar dan lengkap. Semua field bertanda <span class="req">*</span> wajib diisi.</p>
  </div>
</div>

<div class="container form-page-body">
  <form action="{{ route('murid.store') }}" method="POST" enctype="multipart/form-data" id="formDaftar" novalidate>
    @csrf

    {{-- GLOBAL ERROR --}}
    @if ($errors->any())
      <div class="alert alert-error" id="errorAlert">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <div>
          <strong>Terdapat kesalahan pada form:</strong>
          <ul>
            @foreach ($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    @endif

    {{-- SECTION 1: IDENTITAS --}}
    <div class="form-section">
      <div class="form-section-title">
        <div class="fs-num">1</div>
        <div>
          <h2>Foto & Identitas Murid</h2>
          <p>Data identitas dasar calon murid</p>
        </div>
      </div>
      <div class="form-body">
        <div class="photo-row">
          <div class="photo-upload-area" id="photoArea" onclick="document.getElementById('fotoInput').click()">
            <div id="photoPlaceholder">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
              <span>Klik untuk upload foto</span>
              <small>JPG, PNG — Maks 2MB</small>
            </div>
            <img id="fotoPreview" src="" alt="Preview" style="display:none"/>
          </div>
          <input type="file" name="foto" id="fotoInput" accept="image/*" style="display:none" onchange="previewFoto(event)"/>
          @error('foto') <span class="field-error">{{ $message }}</span> @enderror

          <div class="photo-fields">
            <div class="form-row">
              <div class="form-group @error('nama_lengkap') has-error @enderror">
                <label for="nama_lengkap">Nama Lengkap <span class="req">*</span></label>
                <input type="text" name="nama_lengkap" id="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Masukkan nama lengkap" required/>
                @error('nama_lengkap') <span class="field-error">{{ $message }}</span> @enderror
              </div>
              <div class="form-group @error('nisn') has-error @enderror">
                <label for="nisn">NISN <span class="req">*</span></label>
                <input type="text" name="nisn" id="nisn" value="{{ old('nisn') }}" placeholder="10 digit NISN" maxlength="10" required/>
                @error('nisn') <span class="field-error">{{ $message }}</span> @enderror
              </div>
            </div>
            <div class="form-row">
              <div class="form-group @error('jenis_kelamin') has-error @enderror">
                <label for="jenis_kelamin">Jenis Kelamin <span class="req">*</span></label>
                <select name="jenis_kelamin" id="jenis_kelamin" required>
                  <option value="">— Pilih —</option>
                  <option value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                  <option value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin') <span class="field-error">{{ $message }}</span> @enderror
              </div>
              <div class="form-group @error('kelas') has-error @enderror">
                <label for="kelas">Kelas yang Dituju <span class="req">*</span></label>
                <select name="kelas" id="kelas" required>
                  <option value="">— Pilih Kelas —</option>
                  @foreach (['VII-A','VII-B','VII-C','VII-D','VIII-A','VIII-B','IX-A','IX-B'] as $k)
                    <option value="{{ $k }}" {{ old('kelas') === $k ? 'selected' : '' }}>{{ $k }}</option>
                  @endforeach
                </select>
                @error('kelas') <span class="field-error">{{ $message }}</span> @enderror
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- SECTION 2: DATA DIRI --}}
    <div class="form-section">
      <div class="form-section-title">
        <div class="fs-num">2</div>
        <div>
          <h2>Data Diri</h2>
          <p>Informasi pribadi calon murid</p>
        </div>
      </div>
      <div class="form-body">
        <div class="form-row">
          <div class="form-group @error('tempat_lahir') has-error @enderror">
            <label for="tempat_lahir">Tempat Lahir <span class="req">*</span></label>
            <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir') }}" placeholder="Kota tempat lahir" required/>
            @error('tempat_lahir') <span class="field-error">{{ $message }}</span> @enderror
          </div>
          <div class="form-group @error('tanggal_lahir') has-error @enderror">
            <label for="tanggal_lahir">Tanggal Lahir <span class="req">*</span></label>
            <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required/>
            @error('tanggal_lahir') <span class="field-error">{{ $message }}</span> @enderror
          </div>
        </div>
        <div class="form-row">
          <div class="form-group @error('agama') has-error @enderror">
            <label for="agama">Agama</label>
            <select name="agama" id="agama">
              <option value="">— Pilih —</option>
              @foreach (['Islam'] as $ag)
                <option value="{{ $ag }}" {{ old('agama') === $ag ? 'selected' : '' }}>{{ $ag }}</option>
              @endforeach
            </select>
            @error('agama') <span class="field-error">{{ $message }}</span> @enderror
          </div>
          <div class="form-group @error('asal_sekolah') has-error @enderror">
            <label for="asal_sekolah">Asal Sekolah</label>
            <input type="text" name="asal_sekolah" id="asal_sekolah" value="{{ old('asal_sekolah') }}" placeholder="Nama sekolah asal"/>
            @error('asal_sekolah') <span class="field-error">{{ $message }}</span> @enderror
          </div>
        </div>
        <div class="form-group @error('alamat') has-error @enderror full-width">
          <label for="alamat">Alamat Lengkap <span class="req">*</span></label>
          <textarea name="alamat" id="alamat" rows="3" placeholder="Jalan, No. Rumah, RT/RW, Desa/Kelurahan, Kecamatan, Kota" required>{{ old('alamat') }}</textarea>
          @error('alamat') <span class="field-error">{{ $message }}</span> @enderror
        </div>
      </div>
    </div>

    {{-- SECTION 3: DATA ORTU --}}
    <div class="form-section">
      <div class="form-section-title">
        <div class="fs-num">3</div>
        <div>
          <h2>Data Orang Tua / Wali</h2>
          <p>Informasi kontak orang tua atau wali</p>
        </div>
      </div>
      <div class="form-body">
        <div class="form-row">
          <div class="form-group @error('nama_ayah') has-error @enderror">
            <label for="nama_ayah">Nama Ayah</label>
            <input type="text" name="nama_ayah" id="nama_ayah" value="{{ old('nama_ayah') }}" placeholder="Nama lengkap ayah"/>
            @error('nama_ayah') <span class="field-error">{{ $message }}</span> @enderror
          </div>
          <div class="form-group @error('nama_ibu') has-error @enderror">
            <label for="nama_ibu">Nama Ibu</label>
            <input type="text" name="nama_ibu" id="nama_ibu" value="{{ old('nama_ibu') }}" placeholder="Nama lengkap ibu"/>
            @error('nama_ibu') <span class="field-error">{{ $message }}</span> @enderror
          </div>
        </div>
        <div class="form-row">
          <div class="form-group @error('pekerjaan_ortu') has-error @enderror">
            <label for="pekerjaan_ortu">Pekerjaan Orang Tua</label>
            <input type="text" name="pekerjaan_ortu" id="pekerjaan_ortu" value="{{ old('pekerjaan_ortu') }}" placeholder="Pekerjaan ayah/ibu"/>
            @error('pekerjaan_ortu') <span class="field-error">{{ $message }}</span> @enderror
          </div>
          <div class="form-group @error('telepon') has-error @enderror">
            <label for="telepon">No. Telepon / WhatsApp <span class="req">*</span></label>
            <input type="tel" name="telepon" id="telepon" value="{{ old('telepon') }}" placeholder="08xxxxxxxxxx" required/>
            @error('telepon') <span class="field-error">{{ $message }}</span> @enderror
          </div>
        </div>
      </div>
    </div>

    {{-- PERNYATAAN --}}
    <div class="form-section">
      <div class="form-body">
        <div class="pernyataan">
          <input type="checkbox" id="setuju" required/>
          <label for="setuju">
            Saya menyatakan bahwa semua data yang saya isi adalah <strong>benar dan dapat dipertanggungjawabkan</strong>. Data palsu akan mengakibatkan pembatalan pendaftaran.
          </label>
        </div>
      </div>
    </div>

    {{-- SUBMIT --}}
    <div class="form-submit-row">
      <a href="{{ route('home') }}" class="btn btn-outline">← Kembali</a>
      <button type="submit" class="btn btn-primary btn-lg" id="btnSubmit">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 2L11 13M22 2L15 22 11 13 2 9l20-7z"/></svg>
        Kirim Pendaftaran
      </button>
    </div>
  </form>
</div>

@push('scripts')
<script>
function previewFoto(event) {
  const file = event.target.files[0];
  if (!file) return;
  if (file.size > 2 * 1024 * 1024) {
    alert('Ukuran foto maksimal 2MB.');
    event.target.value = '';
    return;
  }
  const reader = new FileReader();
  reader.onload = function(e) {
    const preview = document.getElementById('fotoPreview');
    preview.src = e.target.result;
    preview.style.display = 'block';
    document.getElementById('photoPlaceholder').style.display = 'none';
  };
  reader.readAsDataURL(file);
}
</script>
@endpush
@endsection
