const API_URL = '/Lab10Web/api/artikel.php';

// Header untuk request tulis (POST/PATCH/DELETE)
const HEADER_TULIS = {
  'Content-Type': 'application/json',
  'X-Requested-With': 'XMLHttpRequest'
};

function tampilPesan(teks) {
  const pesan = document.getElementById('pesan-api');
  if (pesan) pesan.textContent = teks;
}

async function loadArtikel() {
  const container = document.getElementById('daftar-artikel');
  container.textContent = 'Memuat data...';

  try {
    const response = await fetch(API_URL);
    if (!response.ok) {
      throw new Error(`HTTP ${response.status}`);
    }

    const result = await response.json();
    if (!result.success) {
      throw new Error(result.message || 'Gagal mengambil data');
    }

    container.replaceChildren();

    if (result.data.length === 0) {
      container.textContent = 'Belum ada artikel.';
      return;
    }

    result.data.forEach((artikel) => {
      const item = document.createElement('article');
      const judul = document.createElement('h3');
      const isi = document.createElement('p');
      const btnUbah = document.createElement('button');
      const btnHapus = document.createElement('button');

      // textContent -> data ditampilkan sebagai teks, bukan HTML (aman dari XSS)
      judul.textContent = artikel.judul;
      isi.textContent = artikel.isi;

      btnUbah.type = 'button';
      btnUbah.textContent = 'Ubah';
      btnUbah.addEventListener('click', () => ubahArtikel(artikel));

      btnHapus.type = 'button';
      btnHapus.textContent = 'Hapus';
      btnHapus.addEventListener('click', () => hapusArtikel(artikel.id));

      item.append(judul, isi, btnUbah, ' ', btnHapus);
      container.appendChild(item);
    });
  } catch (error) {
    container.textContent = 'Gagal memuat data: ' + error.message;
    console.error(error);
  }
}

async function kirimPerubahan(url, options) {
  const response = await fetch(url, options);
  const result = await response.json();
  if (!response.ok) {
    throw new Error(result.message || `HTTP ${response.status}`);
  }
  return result;
}

async function ubahArtikel(artikel) {
  const judulBaru = prompt('Judul baru:', artikel.judul);
  if (judulBaru === null) return;
  const isiBaru = prompt('Isi baru:', artikel.isi);
  if (isiBaru === null) return;

  tampilPesan('Menyimpan perubahan...');
  try {
    const result = await kirimPerubahan(`${API_URL}?id=${artikel.id}`, {
      method: 'PATCH',
      headers: HEADER_TULIS,
      body: JSON.stringify({ judul: judulBaru.trim(), isi: isiBaru.trim() })
    });
    tampilPesan(result.message);
    await loadArtikel();
  } catch (error) {
    tampilPesan('Gagal: ' + error.message);
  }
}

async function hapusArtikel(id) {
  if (!confirm('Yakin hapus artikel ini?')) return;

  tampilPesan('Menghapus...');
  try {
    const result = await kirimPerubahan(`${API_URL}?id=${id}`, {
      method: 'DELETE',
      headers: HEADER_TULIS
    });
    tampilPesan(result.message);
    await loadArtikel();
  } catch (error) {
    tampilPesan('Gagal: ' + error.message);
  }
}

// Kirim form tanpa reload (POST)
function pasangForm() {
  const form = document.getElementById('form-artikel');
  if (!form) return;

  form.addEventListener('submit', async (event) => {
    event.preventDefault();

    const payload = {
      judul: document.getElementById('judul').value.trim(),
      isi: document.getElementById('isi').value.trim()
    };

    tampilPesan('Mengirim data...');
    try {
      const result = await kirimPerubahan(API_URL, {
        method: 'POST',
        headers: HEADER_TULIS,
        body: JSON.stringify(payload)
      });
      tampilPesan(result.message);
      form.reset();
      await loadArtikel();
    } catch (error) {
      tampilPesan('Gagal: ' + error.message);
    }
  });
}

document.addEventListener('DOMContentLoaded', () => {
  pasangForm();
  loadArtikel();
});
