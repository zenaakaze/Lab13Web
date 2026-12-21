(function () {
  'use strict';

  const API_LIST = '/Lab10Web/api/artikel-list.php';

  const section = document.getElementById('artikel-section');
  if (!section) return;

  const isLogin = section.dataset.login === '1';
  const keywordInput = document.getElementById('keyword');
  const perPageSelect = document.getElementById('per-page');
  const sortSelect = document.getElementById('sort');
  const listContainer = document.getElementById('article-list');
  const paginationContainer = document.getElementById('pagination');
  const statusElement = document.getElementById('status');

  let currentPage = 1;
  let debounceTimer = null;
  let requestId = 0; // penanda request terbaru, respons usang diabaikan

  async function loadArticles(page = 1) {
    currentPage = page;
    const thisRequest = ++requestId;
    statusElement.textContent = 'Memuat data...';

    const params = new URLSearchParams({
      q: keywordInput.value.trim(),
      page: String(currentPage),
      per_page: perPageSelect.value,
      sort: sortSelect.value
    });

    try {
      const response = await fetch(`${API_LIST}?${params}`);
      if (!response.ok) {
        throw new Error(`HTTP ${response.status}`);
      }

      const result = await response.json();
      if (thisRequest !== requestId) return; // ada request yang lebih baru
      if (!result.success) {
        throw new Error(result.message || 'Permintaan gagal');
      }

      currentPage = result.pagination.current_page; // server bisa mengoreksi halaman
      renderArticles(result.data);
      renderPagination(result.pagination);
      statusElement.textContent = `${result.pagination.total} data ditemukan.`;
    } catch (error) {
      if (thisRequest !== requestId) return;
      listContainer.textContent = 'Data gagal dimuat.';
      paginationContainer.replaceChildren();
      statusElement.textContent = 'Terjadi kesalahan saat mengambil data.';
      console.error(error);
    }
  }

  function buatTombolHapus(id) {
    const form = document.createElement('form');
    form.method = 'post';
    form.action = '/Lab10Web/artikel/hapus';
    form.style.display = 'inline';

    const hidden = document.createElement('input');
    hidden.type = 'hidden';
    hidden.name = 'id';
    hidden.value = String(id);

    const tombol = document.createElement('button');
    tombol.type = 'submit';
    tombol.textContent = 'Hapus';

    form.addEventListener('submit', (event) => {
      if (!confirm('Yakin hapus artikel ini?')) event.preventDefault();
    });

    form.append(hidden, tombol);
    return form;
  }

  function renderArticles(items) {
    listContainer.replaceChildren();

    if (items.length === 0) {
      listContainer.textContent = 'Data tidak ditemukan.';
      return;
    }

    items.forEach((item) => {
      const article = document.createElement('article');
      const title = document.createElement('h3');
      const excerpt = document.createElement('p');

      // textContent: data dari server tidak pernah diperlakukan sebagai HTML
      title.textContent = item.judul;
      excerpt.textContent =
        item.isi.length > 150 ? item.isi.slice(0, 150) + '...' : item.isi;
      article.append(title, excerpt);

      if (isLogin) {
        const ubah = document.createElement('a');
        ubah.href = `/Lab10Web/artikel/ubah?id=${encodeURIComponent(item.id)}`;
        ubah.textContent = 'Ubah';
        article.append(ubah, ' ', buatTombolHapus(item.id));
      }

      listContainer.append(article);
    });
  }

  function buatTombolHalaman(teks, halaman, nonaktif, aktif) {
    const tombol = document.createElement('button');
    tombol.type = 'button';
    tombol.textContent = teks;
    tombol.disabled = nonaktif;
    if (aktif) tombol.setAttribute('aria-current', 'page');
    tombol.addEventListener('click', () => loadArticles(halaman));
    return tombol;
  }

  function renderPagination(info) {
    paginationContainer.replaceChildren();
    if (info.total_pages <= 1) return;

    paginationContainer.append(
      buatTombolHalaman('Sebelumnya', info.current_page - 1, info.current_page <= 1, false)
    );

    const awal = Math.max(1, info.current_page - 2);
    const akhir = Math.min(info.total_pages, info.current_page + 2);
    for (let i = awal; i <= akhir; i++) {
      paginationContainer.append(
        buatTombolHalaman(String(i), i, i === info.current_page, i === info.current_page)
      );
    }

    paginationContainer.append(
      buatTombolHalaman('Berikutnya', info.current_page + 1, info.current_page >= info.total_pages, false)
    );

    const label = document.createElement('span');
    label.textContent = ` Halaman ${info.current_page} dari ${info.total_pages}`;
    paginationContainer.append(label);
  }

  // Debounce: tunggu 350 ms setelah berhenti mengetik. Kata kunci baru -> halaman 1.
  keywordInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => loadArticles(1), 350);
  });
  perPageSelect.addEventListener('change', () => loadArticles(1));
  sortSelect.addEventListener('change', () => loadArticles(1));

  loadArticles(1); // muat data awal
})();
