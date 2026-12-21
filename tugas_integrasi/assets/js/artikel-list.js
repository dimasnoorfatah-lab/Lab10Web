(() => {
  'use strict';
  const root = document.getElementById('article-browser');
  if (!root) return;

  const endpoint = root.dataset.endpoint;
  const keywordInput = root.querySelector('#article-keyword');
  const perPageInput = root.querySelector('#article-per-page');
  const sortInput = root.querySelector('#article-sort');
  const list = root.querySelector('#article-list');
  const pagination = root.querySelector('#article-pagination');
  const status = root.querySelector('#article-status');
  let currentPage = 1;
  let debounceTimer = null;
  let activeController = null;
  let requestNumber = 0;

  function makeButton(label, page, disabled = false, current = false) {
    const button = document.createElement('button');
    button.type = 'button';
    button.textContent = label;
    button.disabled = disabled;
    if (current) button.setAttribute('aria-current', 'page');
    button.addEventListener('click', () => loadArticles(page));
    return button;
  }

  function renderArticles(items) {
    list.replaceChildren();
    if (!items.length) {
      const empty = document.createElement('p');
      empty.className = 'article-empty';
      empty.textContent = 'Data tidak ditemukan.';
      list.append(empty);
      return;
    }
    items.forEach((item) => {
      const card = document.createElement('article');
      card.className = 'article-result';
      const title = document.createElement('h3');
      const content = document.createElement('p');
      const meta = document.createElement('small');
      title.textContent = item.judul ?? '(Tanpa judul)';
      content.textContent = item.isi ?? '';
      meta.textContent = `Status: ${item.status ?? '-'} · Tag: ${item.tag || '-'}`;
      card.append(title, content, meta);
      list.append(card);
    });
  }

  function renderPagination(info) {
    pagination.replaceChildren();
    if (!info.total_pages) return;
    pagination.append(makeButton('Sebelumnya', info.current_page - 1, !info.has_previous));
    // Batasi jumlah tombol nomor yang ditampilkan agar navigasi tetap ringkas.
    const start = Math.max(1, info.current_page - 2);
    const end = Math.min(info.total_pages, info.current_page + 2);
    if (start > 1) {
      pagination.append(makeButton('1', 1));
      if (start > 2) {
        const dots = document.createElement('span'); dots.textContent = '…'; pagination.append(dots);
      }
    }
    for (let number = start; number <= end; number++) {
      pagination.append(makeButton(String(number), number, false, number === info.current_page));
    }
    if (end < info.total_pages) {
      if (end < info.total_pages - 1) {
        const dots = document.createElement('span'); dots.textContent = '…'; pagination.append(dots);
      }
      pagination.append(makeButton(String(info.total_pages), info.total_pages));
    }
    pagination.append(makeButton('Berikutnya', info.current_page + 1, !info.has_next));
  }

  async function loadArticles(page = 1) {
    currentPage = page;
    const thisRequest = ++requestNumber;
    if (activeController) activeController.abort();
    activeController = new AbortController();
    const params = new URLSearchParams({
      q: keywordInput.value.trim(),
      page: String(currentPage),
      per_page: perPageInput.value,
      sort: sortInput.value
    });
    status.textContent = 'Memuat data artikel…';
    status.setAttribute('aria-busy', 'true');
    list.setAttribute('aria-busy', 'true');
    try {
      const response = await fetch(`${endpoint}?${params.toString()}`, {
        headers: { Accept: 'application/json' },
        signal: activeController.signal
      });
      const result = await response.json();
      if (thisRequest !== requestNumber) return;
      if (!response.ok || !result.success) throw new Error(result.message || `HTTP ${response.status}`);
      currentPage = result.pagination.current_page;
      renderArticles(result.data);
      renderPagination(result.pagination);
      status.textContent = `${result.pagination.total} artikel ditemukan · Halaman ${result.pagination.current_page} dari ${result.pagination.total_pages || 0}.`;
    } catch (error) {
      if (error.name === 'AbortError') return;
      if (thisRequest !== requestNumber) return;
      list.replaceChildren();
      pagination.replaceChildren();
      status.textContent = 'Data gagal dimuat. Periksa koneksi server, lalu coba lagi.';
      console.error('Gagal memuat artikel:', error);
    } finally {
      if (thisRequest === requestNumber) {
        status.removeAttribute('aria-busy');
        list.removeAttribute('aria-busy');
      }
    }
  }

  keywordInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    status.textContent = 'Menunggu input pencarian…';
    debounceTimer = setTimeout(() => loadArticles(1), 350);
  });
  perPageInput.addEventListener('change', () => loadArticles(1));
  sortInput.addEventListener('change', () => loadArticles(1));
  loadArticles(1);
})();
